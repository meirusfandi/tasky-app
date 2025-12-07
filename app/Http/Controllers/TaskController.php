<?php
namespace App\Http\Controllers;

use App\UseCases\Task\CreateTask;
use App\UseCases\Task\UpdateTask;
use App\UseCases\Task\DeleteTask;
use App\UseCases\Task\ReorderTasks;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use App\Interfaces\Repositories\TaskRepositoryInterface;

class TaskController extends BaseController
{
    public function __construct(
        private TaskRepositoryInterface $taskRepo,
        private CreateTask $createTask,
        private UpdateTask $updateTask,
        private DeleteTask $deleteTask,
        private ReorderTasks $reorderTasks
    ){}

    public function index(Request $request)
    {
        $projectId = $request->query('project_id');
        $projects = Project::all();
        $tasks = $this->taskRepo->all($projectId ? (int)$projectId : null);
        return view('tasks.index', compact('tasks','projects','projectId'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'project_id' => 'nullable|exists:projects,id'
        ]);
        $this->createTask->execute($data);
        return redirect()->route('tasks.index')->with('success','Task created');
    }

    public function edit($id)
    {
        $task = $this->taskRepo->find($id);
        return response()->json($task);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'project_id' => 'nullable|exists:projects,id'
        ]);
        $this->updateTask->execute((int)$id, $data);
        return redirect()->route('tasks.index')->with('success','Task updated');
    }

    public function destroy($id)
    {
        $this->deleteTask->execute((int)$id);
        return redirect()->route('tasks.index')->with('success','Task deleted');
    }

    public function reorder(Request $request)
    {
        $ordered = $request->input('ordered', []);
        // expected ordered = [id1, id2, id3 ...]
        $this->reorderTasks->execute($ordered);
        return response()->json(['status' => 'ok']);
    }
}
