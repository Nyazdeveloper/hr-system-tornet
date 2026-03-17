<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\Position;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EmployeeTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private string $token;
    private Position $position;
    private Employee $founder;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user     = User::factory()->create();
        $this->token    = $this->user->createToken('test')->plainTextToken;
        $this->position = Position::create(['name' => 'Engineer', 'description' => 'Software Engineer']);
        $this->founder  = Employee::create([
            'name'        => 'John Founder',
            'email'       => 'founder@test.com',
            'salary'      => 15000,
            'position_id' => $this->position->id,
            'manager_id'  => null,
            'is_founder'  => true,
        ]);

        Mail::fake();
    }

    private function auth(): array
    {
        return ['Authorization' => 'Bearer ' . $this->token];
    }

 // CRUD Operation Test based on the PDF requirments for CRUD 

    public function test_can_list_employees(): void
    {
        $response = $this->withHeaders($this->auth())->getJson('/api/v1/employees');

        $response->assertStatus(200)
                 ->assertJsonStructure([['id', 'name', 'email', 'salary']]);
    }

    public function test_can_create_employee(): void
    {
        $response = $this->withHeaders($this->auth())->postJson('/api/v1/employees', [
            'name'        => 'Jane Smith',
            'email'       => 'jane@test.com',
            'salary'      => 5000,
            'position_id' => $this->position->id,
            'manager_id'  => $this->founder->id,
        ]);

        $response->assertStatus(201)->assertJsonFragment(['name' => 'Jane Smith']);
        $this->assertDatabaseHas('employees', ['email' => 'jane@test.com']);
    }

    public function test_cannot_create_second_founder(): void
    {
        $response = $this->withHeaders($this->auth())->postJson('/api/v1/employees', [
            'name'        => 'Second Founder',
            'email'       => 'second@test.com',
            'salary'      => 5000,
            'position_id' => $this->position->id,
            'is_founder'  => true,
        ]);

        $response->assertStatus(422)->assertJsonFragment(['message' => 'A founder already exists.']);
    }

    public function test_cannot_create_non_founder_without_manager(): void
    {
        $response = $this->withHeaders($this->auth())->postJson('/api/v1/employees', [
            'name'        => 'No Manager',
            'email'       => 'nomanager@test.com',
            'salary'      => 3000,
            'position_id' => $this->position->id,
            'is_founder'  => false,
        ]);

        $response->assertStatus(422)
                 ->assertJsonFragment(['message' => 'A manager is required for non-founder employees.']);
    }

    public function test_can_show_employee(): void
    {
        $response = $this->withHeaders($this->auth())->getJson('/api/v1/employees/' . $this->founder->id);

        $response->assertStatus(200)->assertJsonFragment(['name' => 'John Founder']);
    }

    public function test_can_update_employee(): void
    {
        $response = $this->withHeaders($this->auth())->putJson('/api/v1/employees/' . $this->founder->id, [
            'name' => 'John Updated',
        ]);

        $response->assertStatus(200)->assertJsonFragment(['name' => 'John Updated']);
    }

    public function test_can_delete_employee(): void
    {
        $employee = Employee::create([
            'name'        => 'To Delete',
            'email'       => 'delete@test.com',
            'salary'      => 3000,
            'position_id' => $this->position->id,
            'manager_id'  => $this->founder->id,
            'is_founder'  => false,
        ]);

        $response = $this->withHeaders($this->auth())->deleteJson('/api/v1/employees/' . $employee->id);

        $response->assertStatus(200);
        $this->assertDatabaseMissing('employees', ['id' => $employee->id]);
    }

    public function test_cannot_delete_employee_with_subordinates(): void
    {
        Employee::create([
            'name'        => 'Subordinate',
            'email'       => 'sub@test.com',
            'salary'      => 3000,
            'position_id' => $this->position->id,
            'manager_id'  => $this->founder->id,
            'is_founder'  => false,
        ]);

        $response = $this->withHeaders($this->auth())->deleteJson('/api/v1/employees/' . $this->founder->id);

        $response->assertStatus(422);
    }

    //Salary Test Section

    public function test_salary_change_creates_history(): void
    {
        $response = $this->withHeaders($this->auth())->putJson('/api/v1/employees/' . $this->founder->id, [
            'salary' => 20000,
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('salary_histories', [
            'employee_id' => $this->founder->id,
            'old_salary'  => 15000,
            'new_salary'  => 20000,
        ]);
    }

    public function test_salary_change_sends_email_to_employee(): void
    {
        $this->withHeaders($this->auth())->putJson('/api/v1/employees/' . $this->founder->id, [
            'salary' => 20000,
        ]);

        Mail::assertSent(\App\Mail\SalaryChangedMail::class, function ($mail) {
            return $mail->hasTo($this->founder->email);
        });
    }

    public function test_salary_change_notifies_manager_chain(): void
    {
        $manager = Employee::create([
            'name'        => 'Mid Manager',
            'email'       => 'midmanager@test.com',
            'salary'      => 8000,
            'position_id' => $this->position->id,
            'manager_id'  => $this->founder->id,
            'is_founder'  => false,
        ]);

        $employee = Employee::create([
            'name'        => 'Regular Employee',
            'email'       => 'regular@test.com',
            'salary'      => 4000,
            'position_id' => $this->position->id,
            'manager_id'  => $manager->id,
            'is_founder'  => false,
        ]);

        $this->withHeaders($this->auth())->putJson('/api/v1/employees/' . $employee->id, [
            'salary' => 5000,
        ]);

        // Employee notified
        Mail::assertSent(\App\Mail\SalaryChangedMail::class, fn ($m) => $m->hasTo($employee->email));
        // Manager notified
        Mail::assertSent(\App\Mail\SalaryChangedMail::class, fn ($m) => $m->hasTo($manager->email));
        // Founder notified
        Mail::assertSent(\App\Mail\SalaryChangedMail::class, fn ($m) => $m->hasTo($this->founder->email));
    }

    public function test_no_salary_history_when_salary_unchanged(): void
    {
        $this->withHeaders($this->auth())->putJson('/api/v1/employees/' . $this->founder->id, [
            'name' => 'Name Only Change',
        ]);

        $this->assertDatabaseMissing('salary_histories', ['employee_id' => $this->founder->id]);
    }

    public function test_can_get_hierarchy(): void
    {
        $manager = Employee::create([
            'name'        => 'Manager',
            'email'       => 'manager@test.com',
            'salary'      => 8000,
            'position_id' => $this->position->id,
            'manager_id'  => $this->founder->id,
            'is_founder'  => false,
        ]);

        $employee = Employee::create([
            'name'        => 'Employee',
            'email'       => 'emp@test.com',
            'salary'      => 4000,
            'position_id' => $this->position->id,
            'manager_id'  => $manager->id,
            'is_founder'  => false,
        ]);

        $response = $this->withHeaders($this->auth())
                         ->getJson('/api/v1/employees/' . $employee->id . '/hierarchy');

        $response->assertStatus(200)
                 ->assertJsonFragment(['John Founder'])
                 ->assertJsonFragment(['Manager'])
                 ->assertJsonFragment(['Employee']);
    }

    public function test_can_get_hierarchy_with_salary(): void
    {
        $response = $this->withHeaders($this->auth())
                         ->getJson('/api/v1/employees/' . $this->founder->id . '/hierarchy-with-salary');

        $response->assertStatus(200)
                 ->assertJsonStructure(['John Founder']);
    }

   //Search 

    public function test_can_search_by_name(): void
    {
        $response = $this->withHeaders($this->auth())->getJson('/api/v1/employees?name=founder');

        $response->assertStatus(200)->assertJsonFragment(['name' => 'John Founder']);
    }

    public function test_can_search_by_salary(): void
    {
        $response = $this->withHeaders($this->auth())->getJson('/api/v1/employees?salary=15000');

        $response->assertStatus(200)->assertJsonFragment(['name' => 'John Founder']);
    }

    public function test_no_salary_change_returns_employees_with_no_history(): void
    {
        $response = $this->withHeaders($this->auth())->getJson('/api/v1/employees/no-salary-change/1');
        $response->assertStatus(200)->assertJsonFragment(['name' => 'John Founder']);
    }

    public function test_no_salary_change_excludes_recently_updated(): void
    {
        $this->withHeaders($this->auth())->putJson('/api/v1/employees/' . $this->founder->id, [
            'salary' => 20000,
        ]);

        $response = $this->withHeaders($this->auth())->getJson('/api/v1/employees/no-salary-change/1');
        $data = $response->json();
        $names = collect($data)->pluck('name')->toArray();
        $this->assertNotContains('John Founder', $names);
    }

    public function test_unauthenticated_request_is_rejected(): void
    {
        $response = $this->getJson('/api/v1/employees');
        $response->assertStatus(401);
    }
}