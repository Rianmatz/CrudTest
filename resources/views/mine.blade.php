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

    <div id="left">
        
                <div id="pendentes"
    style="display: {{ request()->has('searchComplete') ? 'none' : 'block' }};">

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
                                <div id="top" >
                                    <div class="itens">
                                        <div class="conteudo" >
                                            <h3>Nome</h3>
                                            <p class="titulo">{{ $task->title }}</p>
                                        </div>
                                        <div class="conteudo">
                                            <h3>Descrição</h3>
                                            <p class="descrição">{{ $task->description}}</p>
                                        </div>
                    
                                        <div class="conteudo">
                                            <h3>Prioridade</h3>
                                            <p class="prioridade {{ $task->priority }}">
                                            {{ ($task->priority) }}</p>
                                        </div>
                                        <div class="conteudo">
                                            <h3>Prazo</h3>
                                            <p class="data">{{ $task->date?->format('d/m/Y')}}</p>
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
                                            <h3>Tempo estimado</h3>
                                            <p class="horas">{{ intdiv($task->estimated_hours, 60) }}H</p>
                                            </div>
                                        @endif
                                        @if ($task->image_path)
                                              <img src="{{ asset('storage/' . $task->image_path) }}" alt="Imagem da tarefa {{ $task->title }}" width="200px">
                                        @endif
                                    </div>
                                    <div class="botoes">
                                        <form action="/tasks/{{ $task->id }}/complete" method="post">
                                        @csrf
                                        @method('PATCH')
                                        <input type="submit" class="concluir" value="Concluir">
                                        </form>
                                        <button type="button" class="editar" onclick="document.getElementById('edit-edit{{ $task->id }}').classList.toggle('aberto')">Editar</button>
                                        <form action="/tasks/{{ $task->id }}" method="post">
                                        @csrf
                                        @method('DELETE')
                                        <input type="submit" value="Remover" class="remover">
                                        </form>
                                    </div>
                                </div>
                                <div id="edit-edit{{ $task->id }}"
                                    class="formulario-editor @if ($errors->edit->any() && old('editing') == $task->id) aberto @endif">
                                <form action="/tasks/{{ $task->id }}" method="post" enctype="multipart/form-data" >
                                    @method('PUT')
                                    @csrf
                                    <input type="hidden" name="editing" value="{{ $task->id }}">
                                <div class="duo">
                                    <label for="title-edit{{ $task->id }}">Nome</label>
                                    <input type="text" name="title" id="title-edit{{ $task->id }}" value="{{ old('editing') == $task->id ? old('title') : ($task->title)}}">
                                    @if (old('editing') == $task ->id)
                                        @error('title', 'edit')  <span class="errors">{{ $message }}</span>
                                        @enderror
                                    @endif
                                </div>
                                <div class="duo">
                                    <label for="description-edit{{ $task->id }}">Descrição</label>
                                    <input type="text" name="description" id="description-edit{{ $task->id }}" value="{{ old('editing') == $task->id ? old('description') : ($task->description)}}">
                                </div>
                                <div class="duo">
                                    <label for="date-edit{{ $task->id }}">Prazo</label>
                                    <input type="date" name="date" id="date-edit{{ $task->id }}" value="{{ old('editing') == $task->id ? old('date') : $task->date?->format('Y-m-d')}}">
                                    @if (old('editing') == $task ->id)
                                        @error('date', 'edit')  <span class="errors">{{ $message }}</span>
                                        @enderror
                                    @endif
                                </div>
                                <div class="duo">
                                    <label for="priority-edit{{ $task->id }}">Prioridade</label>
                                    <select name="priority" id="priority-edit{{ $task->id }}">
                                       @foreach (['Alta' => 'Alta', 'Media' => 'Media', 'Baixa' => 'Baixa'] as $valor => $nome)
                                        <option value="{{ $valor }}"
                                            @selected((old('editing') == $task->id ? old('priority') : $task->priority) == $valor)>
                                            {{ $nome }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @if (old('editing') == $task ->id)
                                       @error('priority', 'edit')
                                        <span class="errors">{{ $message }}</span>
                                        @enderror
                                    @endif
                                </div>
                                <div class="duo">
                                    <label>Tempo estimado:</label>
                                    <input type="number" name="hours" min="0" max="999"
                                            value="{{ old('editing') == $task->id
                                            ? old('hours')
                                            : intdiv($task->estimated_hours ?? 0, 60) }}">
                                    @if (old('editing') == $task->id)
                                        @error('hours', 'edit') <span class="errors">{{ $message }}</span>
                                        @enderror
                                     @endif
                                </div>
                                
                                <div class="duo">

                                <label for="image-edit{{ $task->id }}">Trocar imagem</label>

                                @if ($task->image_path)
                                    <img
                                    src="{{ asset('storage/' . $task->image_path) }}"
                                    alt="Imagem atual"width="120">
                                @endif

                                    <input
                                        type="file"
                                        name="image"
                                        id="image-edit{{ $task->id }}"
                                        accept="image/png,image/jpeg,image/webp">
                                    @error('image', 'edit')
                                     <span class="errors">{{ $message }}</span>
                                    @enderror
                                </div>
                                
                                    <button type="submit" class="editar" >Salvar</button>
                                </form>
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
    style="display: {{ request()->has('searchComplete') ? 'block' : 'none' }};">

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

    @forelse ($complete as $task)

        <div class="umatask">
            <div class="itens">
                <div class="conteudo">
                    <h3>Nome</h3>
                    <p>{{ $task->title }}</p>
                </div>

                <div class="conteudo">
                    <h3>Descrição</h3>
                    <p>{{ $task->description }}</p>
                </div>

                <div class="conteudo">
                    <h3>Prioridade</h3>
                    <p class="prioridade {{ $task->priority }}">
                        {{ $task->priority }}
                    </p>
                </div>

                <div class="conteudo">
                    <h3>Concluída em</h3>
                    <p>{{ $task->complete_in?->format('d/m/Y') ?? 'Não informada' }}</p>
                </div>

                @if ($task->image_path)
                    <img src="{{ asset('storage/' . $task->image_path) }}"
                        alt="Imagem da tarefa {{ $task->title }}"
                        width="200px">
                @endif

                <form action="/tasks/{{ $task->id }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <input type="submit" value="Remover" class="remover">
                </form>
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