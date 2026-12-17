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

  
    <header>
    @auth
        <div id="conta">
            <span id="logado">
                Logado em: {{ auth()->user()->name }}
            </span>
        </div>
    @endauth

    <nav>
        @guest
            <a href="/login">Login</a>
            <a href="/register">Cadastrar</a>
        @endguest

        @auth
            <a href="/">Tarefas</a>
            <a href="/create">Criar Tarefas</a>
            <a href="/mine">Minhas Tarefas</a>

            <form action="/logout" method="POST">
                @csrf
                <button type="submit" id="sair">Sair da conta</button>
            </form>
        @endauth
    </nav>
    </header>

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
                        <h1 class="titulo">{{ $task->title }}</h1>
                    </div>

                    @if (intdiv($task->estimated_hours ?? 0, 60) > 0)
                            <div class="conteudo">
                            <p class="horas">Tempo estimado: {{ intdiv($task->estimated_hours, 60) }}H</p>
                            </div>
                    @endif
                    
                    <div class="conteudo">
                        <p class="data">Prazo: {{ $task->date?->format('d/m/Y')}}</p>
                    </div>

                    <div class="conteudo">
                        <p class="criador">Criado por: {{ $task->user?->name ?? 'Sem nome' }}</p>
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