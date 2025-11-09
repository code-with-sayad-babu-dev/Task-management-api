<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    /**
     * Display a listing of the tasks for the authenticated user.
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(): AnonymousResourceCollection
    {
        // Retrieve only the tasks belonging to the authenticated user, ordered by creation date
        $tasks = auth()->user()->tasks()->latest()->get(); 
        
        return TaskResource::collection($tasks);
    }

    /**
     * Store a newly created task in storage.
     *
     * @param \App\Http\Requests\StoreTaskRequest $request
     * @return \App\Http\Resources\TaskResource
     */
    public function store(StoreTaskRequest $request): TaskResource
    {
        // Automatically link the task to the authenticated user ID
        $task = auth()->user()->tasks()->create($request->validated());
        
        return new TaskResource($task);
    }

    /**
     * Display the specified task.
     *
     * @param \App\Models\Task $task
     * @return \App\Http\Resources\TaskResource|\Illuminate\Http\JsonResponse
     */
    public function show(Task $task): TaskResource|JsonResponse
    {
        // Authorization Check: Check if the authenticated user is the owner of the task
        if ($task->user_id !== auth()->id()) {
            return response()->json(['message' => 'Authorization Denied. Task not found or unauthorized.'], 403);
        }
        
        return new TaskResource($task);
    }

    /**
     * Update the specified task in storage.
     *
     * @param \App\Http\Requests\UpdateTaskRequest $request
     * @param \App\Models\Task $task
     * @return \App\Http\Resources\TaskResource|\Illuminate\Http\JsonResponse
     */
    public function update(UpdateTaskRequest $request, Task $task): TaskResource|JsonResponse
    {
        // Authorization Check
        if ($task->user_id !== auth()->id()) {
            return response()->json(['message' => 'Authorization Denied. Task not found or unauthorized.'], 403);
        }

        $task->update($request->validated());
        
        return new TaskResource($task);
    }

    /**
     * Remove the specified task from storage.
     *
     * @param \App\Models\Task $task
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Task $task): JsonResponse
    {
        // Authorization Check
        if ($task->user_id !== auth()->id()) {
            return response()->json(['message' => 'Authorization Denied. Task not found or unauthorized.'], 403);
        }

        $task->delete();
        
        // Return 204 No Content for successful deletion
        return response()->json(null, 204);
    }
}
