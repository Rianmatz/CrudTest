<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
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
    
    <div id="middle">
        <h2>Editando tarefa: {{ $task->title }}</h2>
        <div id="criar">
            <form action="/tasks/{{ $task->id }}" method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="duo">
                    <label for="title">Nome</label>
                    <input type="text" name="title" id="title"
                           value="{{ old('title', $task->title) }}">
                    @error('title', 'edit')
                        <span class="errors">{{ $message }}</span>
                    @enderror
                </div>
                <div class="duo">
                    <label for="date">Prazo</label>
                    <input type="date" name="date" id="date"
                           value="{{ old('date', $task->date?->format('Y-m-d')) }}">
                    @error('date', 'edit')
                        <span class="errors">{{ $message }}</span>
                    @enderror
                </div>
                <div class="duo">
                    <label for="priority">Prioridade</label>
                    <select name="priority" id="priority">
                        @foreach (['Alta', 'Media', 'Baixa'] as $valor)
                            <option value="{{ $valor }}"
                                @selected(old('priority', $task->priority) == $valor)>
                                {{ $valor }}
                            </option>
                        @endforeach
                    </select>
                    @error('priority', 'edit')
                        <span class="errors">{{ $message }}</span>
                    @enderror
                </div>
                <div class="duo">
                    <label for="hours">Tempo estimado (horas)</label>
                    <input type="number" name="hours" id="hours"
                           min="0" max="999"
                           value="{{ old('hours', intdiv($task->estimated_hours ?? 0, 60)) }}">
                    @error('hours', 'edit')
                        <span class="errors">{{ $message }}</span>
                    @enderror
                </div>
                <div class="duo">
                    <label for="image">Trocar imagem</label>
                    @if ($task->image_path)
                        <img src="{{ asset('storage/' . $task->image_path) }}"
                             alt="Imagem atual" width="120">
                    @endif
                    <input type="file" name="image" id="image" class="image"
                           accept="image/png,image/jpeg,image/webp">
                    @error('image', 'edit')
                        <span class="errors">{{ $message }}</span>
                    @enderror
                </div>
                <button type="submit" class="salvar">Salvar alterações</button>
            </form>
        </div>
    </div>

</body>
</html>