<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Storage;

use App\Models\Task;

class TasksController extends Controller
{

    public function index(Request $request){

        $tasks = Task::orderByDesc('id')->get();

        $searchPending = $request->query('searchPending');
        $searchComplete = $request->query('searchComplete');

        $pending = collect();
        $complete = collect();
        
        
        $buscar = $request->query('buscar');

    if (Auth::check()) {

        $pending = Task::where('user_id', Auth::id())
            ->where('complete', false)
            ->when($buscar, function ($query) use ($buscar) {
                $query->where('title', 'like', "%{$buscar}%");
            })
            ->get();

        $complete = Task::where('user_id', Auth::id())
            ->where('complete', true)
            ->when($buscar, function ($query) use ($buscar) {
                $query->where('title', 'like', "%{$buscar}%");
            })
            ->orderByDesc('complete_in')
            ->get();

            } else {

        $pending = Task::where('complete', false)
            ->when($buscar, function ($query) use ($buscar) {
                $query->where('title', 'like', "%{$buscar}%");
            })
            ->get();

        $complete = Task::where('complete', true)
            ->when($buscar, function ($query) use ($buscar) {
                $query->where('title', 'like', "%{$buscar}%");
            })
            ->get();
            }
           

        return view('tarefas', compact('complete', 'pending'));
    }

    public function store(Request $request){

        $task = new Task;

            $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'nullable|string',
            'date' => 'date_format:Y-m-d|after_or_equal:today|before_or_equal:2999-12-31',
            'hours' => 'required|integer|min:0|max:999',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20048',
            'priority' => 'required|in:Alta,Media,Baixa'],
            [
            'title.required' => 'O nome é obrigatorio',
            'date.after_or_equal' => 'A data não pode ser anterior a hoje.',
            'date.date_format' => 'Informe uma data válida',
            'hours.requerired' => 'Informe uma hora estimada',
            'priority.required' =>'Selecione uma prioridade'
            
             
        ]);

        $task->title = $request->title;
        $task->description = $request->description ?? '';
        $task->date = $request->date;
        $task->user_id = Auth::id();
        $task->priority =  $request->priority;
        $task->estimated_hours = (int) $request->hours * 60;
        
        if ($request->hasFile('image')) {
            $task->image_path = $request->file('image')->store('images', 'public');
        }

        $task -> save();

        return redirect('/mine')->with('msg', 'Nova tarefa criada com sucesso!');
    }

    public function destroy(Task $task){

        $task->delete();

        abort_if($task->user_id !== Auth::id(), 403);

        return redirect('/mine');

    }

    public function complete(Task $task){
        $task->complete = true;

        abort_if($task->user_id !== Auth::id(), 403);

        $task->complete_in = today();

        $task->save();

        return redirect('/mine') ->with('msg', 'Tarefa concluida!');
    }

    public function update(Request $request, Task $task){

        abort_if($task->user_id !== Auth::id(), 403);

    $request->validateWithBag('edit', [
        'title' => 'required|string|max:100',
        'description' => 'nullable|string',
        'date' => 'date_format:Y-m-d|after_or_equal:today|before_or_equal:2999-12-31',
        'hours' => 'required|integer|min:0|max:999',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20048',
        'priority' => 'required|in:Alta,Media,Baixa'
    ], [
        'title.required' => 'O nome é obrigatório',
        'date.after_or_equal' => 'A data não pode ser anterior a hoje.',
        'date.date_format' => 'Informe uma data válida',
        'hours.required' => 'Informe uma hora estimada',
        'image.image' => 'A imagem deve conter um arquivo válido',
        'priority.required' => 'Selecione uma prioridade'
    ]);

    $task->title = $request->title;
    $task->description = $request->description ?? '';
    $task->date = $request->date;
    $task->priority = $request->priority;
    $task->estimated_hours = (int) $request->hours * 60;

    if ($request->hasFile('image')) {

        $imagemAntiga = $task->image_path;
        $task->image_path = $request->file('image')->store('images', 'public');
    }

    $task->save();

    if (isset($imagemAntiga) && $imagemAntiga) {
        Storage::disk('public')->delete($imagemAntiga);
    }

        return redirect('/mine')->with('msg', 'Tarefa Editada!');
    }

    public function progress(Request $request, Task $task){

    abort_if($task->user_id !== Auth::id(), 403);

    $request->validate(['progress' => 'required|integer|between:0,100']);

    $task->progress = $request->progress;
    $task->save();

    return redirect('/');
    }

    public function mine() {

    $searchPending = request('searchPending');
    $searchComplete = request('searchComplete');

    $pending = Task::where('user_id', Auth::id())
        ->where('complete', false)
        ->when($searchPending, function ($query, $searchPending) {
            $query->where(function ($q) use ($searchPending) {
                $q->where('title', 'like', "%{$searchPending}%")
                  ->orWhere('description', 'like', "%{$searchPending}%");
            });
        })
        ->orderByDesc('id')
        ->get();

    $complete = Task::where('user_id', Auth::id())
        ->where('complete', true)
        ->when($searchComplete, function ($query, $searchComplete) {
            $query->where(function ($q) use ($searchComplete) {
                $q->where('title', 'like', "%{$searchComplete}%")
                  ->orWhere('description', 'like', "%{$searchComplete}%");
            });
        })
        ->orderByDesc('id')
        ->get();

    return view('mine', compact('pending', 'complete'));
    }

    public  function create() {
        return view('create');
    }
}
