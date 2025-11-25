<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Category;
use App\Models\Priority;
use App\Models\User;
use Validator;

class TaskController extends Controller
{
    // Página principal con vista
    public function index()
    {
        $categories = Category::all();
        $priorities = Priority::all();
        $users = User::all();
        return view('tasks.index', compact('categories','priorities','users'));
    }

    // Lista para AJAX
    public function list()
    {
        $tasks = Task::with(['user','category','priority'])->orderBy('created_at','desc')->get();
        return response()->json($tasks);
    }

    // Guardar nueva tarea
    public function store(Request $request)
    {
        $v = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'user_id' => 'required|exists:users,id',
        ]);

        if ($v->fails()) {
            return response()->json(['errors'=>$v->errors()], 422);
        }

        $task = Task::create($request->only(['title','description','user_id','category_id','priority_id','due_date']));
        return response()->json($task->load(['user','category','priority']));
    }

    // Mostrar 1 tarea
    public function show($id)
    {
        $task = Task::with(['user','category','priority'])->findOrFail($id);
        return response()->json($task);
    }

    // Actualizar
    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        $v = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'user_id' => 'required|exists:users,id',
        ]);
        if ($v->fails()) {
            return response()->json(['errors'=>$v->errors()], 422);
        }
        $task->update($request->only(['title','description','user_id','category_id','priority_id','due_date','is_done']));
        return response()->json($task->load(['user','category','priority']));
    }

    // Borrar
    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();
        return response()->json(['message'=>'Tarea eliminada']);
    }
}
