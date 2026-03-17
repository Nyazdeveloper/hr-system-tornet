<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePositionRequest;
use App\Models\Position;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function index()
    {
        return response()->json(Position::withCount('employees')->get());
    }

    public function store(StorePositionRequest $request)
    {
        $position = Position::create($request->validated());

        return response()->json([
            'message'  => 'Position created successfully',
            'position' => $position,
        ], 201);
    }

    public function show(Position $position)
    {
        return response()->json(
            $position->load('employees')
        );
    }

    public function update(Request $request, Position $position)
    {
        $request->validate([
            'name'        => 'sometimes|string|max:255|unique:positions,name,' . $position->id,
            'description' => 'nullable|string',
        ]);

        $position->update($request->all());

        return response()->json([
            'message'  => 'Position updated successfully',
            'position' => $position,
        ]);
    }

    public function destroy(Position $position)
    {
        if ($position->employees()->exists()) {
            return response()->json([
                'message' => 'Cannot delete a position that has employees.',
            ], 422);
        }

        $position->delete();

        return response()->json([
            'message' => 'Position deleted successfully',
        ]);
    }
}