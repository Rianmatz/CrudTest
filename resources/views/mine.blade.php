<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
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

    <div id="buttons">
        <button type="button" onclick="show('pendentes')">Pendentes</button>
        <button id="comp" type="button" onclick="show('completas')">Completas</button>
    </div>

     @if(session('msg'))

    <h2 id="mensagem">{{ session('msg') }}</h2>

    @endif
        
                <div id="pendentes"
    style="display: {{ request('aba') === 'completas' || request()->has('searchComplete') ? 'none' : 'block' }};">

                    <div class="buscando">
                    
                        <h2>Tarefas Pendentes</h2>
                        <form action="/mine" method="GET">
                            <input type="text" id="searchPending" name="searchPending" placeholder="Busque uma tarefa..." value="{{ request('searchPending') }}">
                            <button type="submit" class="buscar">Buscar</button>
                            @if (request('searchPending'))
                                <button type="button" class="limpar" onclick="window.location.href='/mine'">Limpar</button>
                            @endif
                        </form>
                    </div>

                    <div id="listadas">
                    
                        @forelse ($pending as $task)
                            <div class="umatask">

                            @if ($task->image_path)
                                              <img src="{{ asset('storage/' . $task->image_path) }}" alt="Imagem da tarefa {{ $task->title }}" width="200px">
                                        @endif

                                        <div class="conteudo">
                                            <p class="titulo">{{ $task->title }}</p>
                                        </div>

                                        <div class="conteudo">
                                            <h3>Progresso</h3>
                                            <form class="progresso" action="/tasks/{{ $task->id }}/progress" method="post">
                                            @csrf
                                            @method('PATCH')
                                            <input type="range" name="progress" min="0" max="100"
                                                value="{{ $task->progress }}"
                                                oninput="this.nextElementSibling.textContent = this.value"
                                                onchange="this.form.submit()">
                                                <output>{{ $task->progress }}</output>
                                            </form>
                                        </div>

                                        @if (intdiv($task->estimated_hours ?? 0, 60) > 0)
                                            <div class="conteudo">
                                            <p class="horas">Tempo estimado: {{ intdiv($task->estimated_hours, 60) }}H</p>
                                            </div>
                                        @endif

                                        <div class="conteudo">
                                            <p class="data">Prazo: {{ $task->date?->format('d/m/Y')}}</p>
                                        </div>

                                        <div id="botoes">
                                            <form action="/tasks/{{ $task->id }}/complete" method="post">
                                            @csrf
                                            @method('PATCH')
                                            <input type="submit" class="concluir" value="Concluir">
                                            </form>
                                            <button type="button" onclick="window.location.href='/tasks/{{ $task->id }}/edit'" class="editar">Editar</button>
                                            <form action="/tasks/{{ $task->id }}" method="post">
                                            @csrf
                                            @method('DELETE')
                                            <input type="submit" value="Remover" class="remover">
                                            </form>
                                        </div>

                                        <div class="conteudo">
                                            <p class="prioridade {{ $task->priority }}">
                                                Prioridade:
                                            {{ ($task->priority) }}</p>
                                        </div>          
                            </div>    
                            @empty
                                <p class="vazia">
                                    @if (request('searchPending'))
                                        Nenhuma tarefa encontrada com o nome "{{ request('searchPending') }}".
                                    @else
                                        Você não tem tarefas pendentes.
                                    @endif
                                </p>
                            @endforelse
                </div>
            </div>    


     
   <div id="completas"
    style="display: {{ request('aba') === 'completas' || request()->has('searchComplete') ? 'block' : 'none' }};">

    <div class="buscando">
        <h2>Tarefas Completas</h2>

        <form action="/mine" method="GET">
            <input
                type="text"
                id="searchComplete"
                name="searchComplete"
                placeholder="Busque uma tarefa..."
                value="{{ request('searchComplete') }}"
            >

            <button type="submit" class="buscar">Buscar</button>

            @if (request('searchComplete'))
                <button type="button" class="limpar"
                    onclick="window.location.href='/mine'">
                    Limpar
                </button>
            @endif
        </form>
    </div>

    <div id="listadas">
        @forelse ($complete as $task)
            <div class="umatask">
                    @if ($task->image_path)
                        <img src="{{ asset('storage/' . $task->image_path) }}"
                            alt="Imagem da tarefa {{ $task->title }}">
                    @endif
                    <div class="conteudo">
                        <p class="titulo">{{ $task->title }}</p>
                    </div>
                    <div class="conteudo">
                        <p>Concluída em: {{ $task->complete_in?->format('d/m/Y') ?? 'Não informada' }}</p>
                    </div>
                    <form action="/tasks/{{ $task->id }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <input type="submit" value="Remover" class="removercompleta">
                    </form>
                    <div class="conteudo">
                        <p class="prioridade {{ $task->priority }}">
                            Prioridade:
                            {{ $task->priority }}
                        </p>
                    </div>
        
            </div>
            @empty
                <p class="vazia">
                @if (request('searchComplete'))
                    Nenhuma tarefa encontrada com o nome "{{ request('searchComplete') }}".
                @else
                    Você não tem tarefas completas.
                @endif
                </p>
            @endforelse
    </div>
        
    <script>
    function show(tipo) {
    document.getElementById('pendentes').style.display =
        tipo === 'pendentes' ? 'block' : 'none';

    document.getElementById('completas').style.display =
        tipo === 'completas' ? 'block' : 'none';
}
    </script>

</body>
</html>