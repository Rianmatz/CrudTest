<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>

<div id="modal-remover" class="modal-remover">
    <div class="modal-conteudo">
        <h2>Confirmando a remoção</h2>

        <p>Tem certeza de que deseja remover esta tarefa?</p>

        <div class="modal-botoes">
            <button type="button" id="cancelar-remocao">
                Cancelar
            </button>

            <button type="button" id="confirmar-remocao">
                Remover
            </button>
        </div>
    </div>
</div>

<body>

    <x-header/>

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
                                            <form class="progresso" action="/tasks/{{ $task->id }}/progress" method="post">
                                            @csrf
                                            @method('PATCH')
                                            <h3>Progresso: </h3>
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
                                            <p class="data">Prazo: {{ $task->date?->format('d/m/Y')}}</p>
                                            </div>
                                        @endif

                                        <div id="botoes">
                                            <form action="/tasks/{{ $task->id }}/complete" method="post">
                                            @csrf
                                            @method('PATCH')
                                            <input type="submit" class="concluir" value="Concluir">
                                            </form>
                                            <button type="button" onclick="window.location.href='/tasks/{{ $task->id }}/edit'" class="editar">Editar</button>
                                            <form action="/tasks/{{ $task->id }}" method="post"   onsubmit="return confirmarRemocao(event, this)">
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
                    <form action="/tasks/{{ $task->id }}" method="POST"onsubmit="return confirmarRemocao(event, this)">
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

    var formularioAtual = null;

    function confirmarRemocao(event, formulario) {

    event.preventDefault();

    formularioAtual = formulario;

    document.getElementById('modal-remover').style.display = 'flex';

    return false;
    }

    document.getElementById('cancelar-remocao').onclick = function () {
        document.getElementById('modal-remover').style.display = 'none';
        formularioAtual = null;
    };

    document.getElementById('confirmar-remocao').onclick = function () {
        if (formularioAtual) {
        formularioAtual.submit();
        }
    };
</script>

</body>
</html>