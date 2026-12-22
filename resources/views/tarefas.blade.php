<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>

    <x-header/>

    <div id="container">

    <form action="/" method="GET">

    <h1>Busque uma tarefa</h1>
    <input type="text" name="buscar" id="buscar" placeholder="buscar..." value="{{ request('buscar') }}">
    
    </form>
    
    </div>

        <h1>Tarefas pendentes recentes</h1>

        <div id="pendentes" class="itenshome">
                 @forelse ($pending as $task)

                <div class="box">
                    @if ($task->image_path)
                    <div class="conteudo">
                        <img
                        src="{{ asset('storage/' . $task->image_path) }}"
                        alt="Imagem da tarefa"
                        class="imagem-tarefa">
                    </div>
                    @endif
                    <div class="conteudo" >
                        <p class="titulo">{{ $task->title }}</p>
                    </div>

                    @if (intdiv($task->estimated_hours ?? 0, 60) > 0)
                            <div class="conteudo">
                            <p class="horas">Tempo estimado: {{ intdiv($task->estimated_hours, 60) }}H</p>
                            <p class="data">Prazo: {{ $task->date?->format('d/m/Y')}}</p>
                            </div>
                    @endif
                    
                    <div class="conteudo">
                        <p class="criador"><em>Criado por: {{ $task->user?->name ?? 'Sem nome' }}</em></p>
                    </div>
                    
                    <div class="conteudo2">
                        <p class="prioridade  {{ $task->priority }}">Prioridade:
                        {{ ($task->priority) }}</p>
                    </div>
                </div>
                @empty
                @if (request('buscar'))
                    <p class="buscado">Nenhuma tarefa encontrada com o nome
                    "{{ request('buscar') }}".</p>
                    @else
                    <p class="buscado">Nenhuma tarefa cadastrada.</p>
                @endif
            @endforelse
    </div>
    
</body>
</html>