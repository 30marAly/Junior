<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Task;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Status;
use Illuminate\Database\Eloquent\SoftDeletes;


class TaskController extends Controller
{

    use AuthorizesRequests;


    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
    $status = $request->query('status');
    $from   = $request->query('from'); 
    $to     = $request->query('to');
    $search = $request->query('search');

    $tasks = auth()->user()
                   ->tasks()
                   ->status($status)
                   ->dueDate($from, $to)
                   ->search($search)
                   ->latest()
                   ->get();

    $statuses = \App\Models\Status::all();

    return view('dashboard', compact('tasks', 'status', 'from', 'to', 'search', 'statuses'));

}



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $statuses = Status::all();
        return view('tasks.create', compact('statuses'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)   
    {
        $data = $request->validated();                 

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')
                                          ->store('attachments', 'public');
        }

        $data['user_id'] = auth()->id();

        Task::create($data);

        return redirect()->route('dashboard')
                         ->with('success', 'Task created successfully.');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        $this->authorize('update', $task);
        $statuses = Status::all();
        return view('tasks.edit', compact('task', 'statuses'));

    }



    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task)  
    {
        $this->authorize('update', $task);

        $data = $request->validated();                

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')
                                          ->store('attachments', 'public');
        }

        $task->update($data);

        return redirect()->route('dashboard')->with('success', 'Task updated!');

    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        $task->delete();
        return redirect()->route('dashboard')->with('success', 'Task deleted successfully.');
    }

}
