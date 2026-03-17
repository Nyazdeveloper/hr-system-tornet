<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Mail\EmployeeCreatedMail;
use App\Mail\SalaryChangedMail;
use App\Models\Employee;
use App\Models\EmployeeLog;
use App\Models\Position;
use App\Models\SalaryHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmployeeController extends Controller
{
    // GET /employees — list all or search
    public function index(Request $request)
    {
        $query = Employee::with(['position', 'manager']);

        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->filled('salary')) {
            $query->where('salary', $request->salary);
        }

        return response()->json($query->get());
    }

    // POST /employees — create new employee
    public function store(StoreEmployeeRequest $request)
    {
        if ($request->boolean('is_founder')) {
            if (Employee::where('is_founder', true)->exists()) {
                return response()->json(['message' => 'A founder already exists.'], 422);
            }
        }

        if (!$request->boolean('is_founder') && !$request->filled('manager_id')) {
            return response()->json(['message' => 'A manager is required for non-founder employees.'], 422);
        }

        $employee = Employee::create($request->validated());

        $this->writeLog('created', $employee->id, null, $employee->toArray());

        if ($employee->manager) {
            Mail::to($employee->manager->email)
                ->send(new EmployeeCreatedMail($employee, $employee->manager));
        }

        return response()->json([
            'message'  => 'Employee created successfully',
            'employee' => $employee->load(['position', 'manager']),
        ], 201);
    }

    // GET /employees/{id} — show one employee
    public function show(Employee $employee)
    {
        return response()->json($employee->load(['position', 'manager']));
    }

    // PUT /employees/{id} — update employee
    public function update(UpdateEmployeeRequest $request, Employee $employee)
    {
        $old           = $employee->toArray();
        $salaryChanged = $request->filled('salary') && (float) $request->salary !== (float) $employee->salary;

        if ($salaryChanged) {
            SalaryHistory::create([
                'employee_id' => $employee->id,
                'old_salary'  => $employee->salary,
                'new_salary'  => $request->salary,
                'changed_at'  => now(),       // FIX: was missing — breaks noSalaryChange query
            ]);

            // Notify the employee
            Mail::to($employee->email)
                ->send(new SalaryChangedMail($employee, (float) $employee->salary, (float) $request->salary));

            // FIX: Broadcast salary change to the entire manager chain up to founder
            $chain = $employee->getManagerChain();
            foreach ($chain as $manager) {
                Mail::to($manager->email)
                    ->send(new SalaryChangedMail($employee, (float) $employee->salary, (float) $request->salary));
            }
        }

        $employee->update($request->validated());

        $this->writeLog('updated', $employee->id, $old, $employee->fresh()->toArray());

        return response()->json([
            'message'  => 'Employee updated successfully',
            'employee' => $employee->load(['position', 'manager']),
        ]);
    }

    // DELETE /employees/{id} — delete employee
    public function destroy(Employee $employee)
    {
        if ($employee->subordinates()->exists()) {
            return response()->json(['message' => 'Cannot delete an employee who manages others.'], 422);
        }

        $old = $employee->toArray();
        $employee->delete();

        $this->writeLog('deleted', $old['id'], $old, null);

        return response()->json(['message' => 'Employee deleted successfully']);
    }

    // GET /employees/{id}/hierarchy — names only
    public function hierarchy(Employee $employee)
    {
        $chain   = $employee->getManagerChain();
        $chain[] = $employee;

        return response()->json(collect($chain)->pluck('name'));
    }

    // GET /employees/{id}/hierarchy-with-salary
    public function hierarchyWithSalary(Employee $employee)
    {
        $chain   = $employee->getManagerChain();
        $chain[] = $employee;

        return response()->json(
            collect($chain)->mapWithKeys(fn ($emp) => [$emp->name => $emp->salary])
        );
    }

    // GET /employees/no-salary-change/{months}
    public function noSalaryChange($months)
    {
        $cutoff = now()->subMonths((int) $months);

        // FIX: also include employees who have NEVER had a salary change
        $employees = Employee::with(['position', 'manager'])
            ->where(function ($query) use ($cutoff) {
                $query->whereDoesntHave('salaryHistories')
                      ->orWhereDoesntHave('salaryHistories', function ($q) use ($cutoff) {
                          $q->where('changed_at', '>=', $cutoff);
                      });
            })
            ->get();

        return response()->json($employees);
    }

    // GET /employees/export
    public function export()
    {
        $employees = Employee::with(['position', 'manager'])->get();

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="employees.csv"',
        ];

        $callback = function () use ($employees) {
            $file = fopen('php://output', 'w');

            fputcsv($file, ['id', 'name', 'email', 'salary', 'position', 'manager', 'is_founder', 'created_at']);

            foreach ($employees as $emp) {
                fputcsv($file, [
                    $emp->id,
                    $emp->name,
                    $emp->email,
                    $emp->salary,
                    $emp->position?->name,
                    $emp->manager?->name,
                    $emp->is_founder ? 'yes' : 'no',
                    $emp->created_at,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // POST /employees/import
    public function import(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:csv,txt']);

        $handle   = fopen($request->file('file')->getPathname(), 'r');
        $header   = fgetcsv($handle); // skip header row
        $imported = 0;
        $errors   = [];

        while (($row = fgetcsv($handle)) !== false) {
            try {
                $position = Position::where('name', $row[4])->first();
                $manager  = Employee::where('name', $row[5])->first();

                if (!$position) {
                    $errors[] = "Row skipped — position '{$row[4]}' not found";
                    continue;
                }

                $employee = Employee::updateOrCreate(
                    ['email' => $row[2]],
                    [
                        'name'        => $row[1],
                        'salary'      => $row[3],
                        'position_id' => $position->id,
                        'manager_id'  => $manager?->id,
                        'is_founder'  => $row[6] === 'yes',
                    ]
                );

                // FIX: fire creation email on new records
                if ($employee->wasRecentlyCreated && $employee->manager) {
                    Mail::to($employee->manager->email)
                        ->send(new EmployeeCreatedMail($employee, $employee->manager));
                }

                // FIX: log each import action
                $this->writeLog(
                    $employee->wasRecentlyCreated ? 'created' : 'updated',
                    $employee->id,
                    null,
                    $employee->toArray()
                );

                $imported++;
            } catch (\Exception $e) {
                $errors[] = "Row failed: " . $e->getMessage();
            }
        }

        fclose($handle);

        return response()->json([
            'message' => "{$imported} employees imported successfully",
            'errors'  => $errors,
        ]);
    }

    // Private helper — write to DB log and file log
    // FIX: renamed from log() to writeLog() to avoid shadowing Laravel's log helper
    private function writeLog(string $action, int $entityId, ?array $old, ?array $new): void
    {
        EmployeeLog::create([
            'action'       => $action,
            'entity'       => 'employee',
            'entity_id'    => $entityId,
            'changes'      => ['old' => $old, 'new' => $new],
            'performed_by' => auth()->id(),
        ]);

        Log::channel('employee')->info("Employee {$action}", [
            'entity_id' => $entityId,
            'changes'   => ['old' => $old, 'new' => $new],
        ]);
    }
}