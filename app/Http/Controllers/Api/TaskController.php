<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    protected function sendResponse($data, $message = null, $status = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => $data,
        ], $status);
    }

    protected function sendError($message, $errors = [], $status = 422)
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors'  => $errors,
        ], $status);
    }

    public function index(Request $request)
    {
        $start  = $request->start ?? 0;
        $length = $request->length ?? 10;      

        $query = Task::select(['id', 'title', 'status', 'priority', 'due_date']);
        $totalRecords = Task::count();

        $totalFiltered = $query->count();

        $tasks = $query->skip($start)->take($length)->get();

        return response()->json([
            "draw"            => intval($request->draw),
            "recordsTotal"    => $totalRecords,
            "recordsFiltered" => $totalFiltered,
            "data"            => $tasks
        ]);
    }

    public function show($id)
    {
        $task = Task::findOrFail($id);
        return $this->sendResponse($task, 'Tas', 200);
    }

    public function store(StoreTaskRequest $request)
    {
        $task = Task::create($request->all());

        return $this->sendResponse($task, "Task created successfully", 201);
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $validated = $request->validated();
        $task->update($validated);

        return $this->sendResponse($task, "Task updated successfully");
    }

    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return $this->sendResponse(null, "Task deleted successfully");
    }
}
