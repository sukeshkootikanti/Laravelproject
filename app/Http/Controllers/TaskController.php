<?php
namespace App\Http\Controllers;
use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $projects = Project::all();
        $project_id = $request->query('project_id');
        $tasks = Task::when($project_id, fn($q) => $q->where('project_id', $project_id))
                     ->orderBy('priority')->get();
        return view('tasks.index', compact('tasks', 'projects', 'project_id'));
    }

    public function store(Request $request)
    {
        $request->validate(['name'=>'required']);
        $maxPriority = Task::max('priority') ?? 0;
        Task::create([
            'name' => $request->name,
            'priority' => $maxPriority + 1,
            'project_id' => $request->project_id
        ]);
        return redirect()->back();
    }

    public function update(Request $request, Task $task)
    {
        $task->update($request->only('name', 'project_id'));
        return redirect()->back();
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->back();
    }

    public function reorder(Request $request)
    {
        foreach ($request->order as $index => $id) {
            Task::where('id', $id)->update(['priority' => $index + 1]);
        }
        return response()->json(['status'=>'success']);
    }
}
