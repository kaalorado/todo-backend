<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use App\Http\Resources\TaskResource;
class TaskController extends Controller
{
    
     // Display a listing of the resource.
    
    public function index() {
        $tasks = auth()->user()
            ->tasks()
            ->latest()                                  //Shows newest tasks first.
            ->paginate(10);

        return response()->json([
            'status' => 'success',
            'data' => TaskResource::collection($tasks),  //Transform all paginated tasks using TaskResource
            'meta' => [                                  //extra information about the response
                'current_page' => $tasks->currentPage(),
                'last_page' => $tasks->lastPage(),
                'per_page' => $tasks->perPage(),
                'total' => $tasks->total(),
        ]
    ]);
    }

    
     // Show the form for creating a new resource.
     
    public function create()
    {
        //
    }

    
     // Store a newly created resource in storage.
     
    public function store(Request $request) {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

       $task = auth()->user()->tasks()->create([    //automatiavlly adds user_id
             'title' => $validated['title'],
             'description' => $validated['description'] ?? null,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Task created successfully',
            'data' => new TaskResource($task)
    ], 201);
    }
    
     // Display the specified resource.
     
   public function show($id) {
        $task = auth()->user()->tasks()->findOrFail($id);  //only tasks owned by logged-in user

        return response()->json([
             'status' => 'success',
             'data' => new TaskResource($task)
        ]);
    }
    
     // Show the form for editing the specified resource.
     
    public function edit(Task $task)
    {
        //
    }

    
     // Update the specified resource in storage.
     
   public function update(Request $request, $id) {
        $task = auth()->user()->tasks()->findOrFail($id);  //only tasks owned by logged-in user

        $validated = $request->validate([
             'title' => 'sometimes|required|string|max:255',
             'description' => 'nullable|string',
             'is_completed' => 'boolean'
        ]);

        $task->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Task updated successfully',
            'data' => new TaskResource($task)
        ]);
    }

    
     // Remove the specified resource from storage.
     
    public function destroy($id) {
        $task = auth()->user()->tasks()->findOrFail($id);  // only tasks owned by logged-in user

        $task->delete();

        return response()->json([
             'status' => 'success',
             'message' => 'Task deleted successfully'
         ]);
    }


        // switch a task between complete and not completed
    public function toggle($id) {
         $task = auth()->user()->tasks()->findOrFail($id); // only tasks owned by logged-in user

         $task->is_completed = !$task->is_completed;
         $task->save();

         return response()->json([
             'status' => 'success',
             'message' => 'Task status updated',
             'data' => new TaskResource($task)
        ]);
    }
}
