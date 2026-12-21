<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>


<body>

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

     @php
        $aba = request('aba', request()->has('searchComplete')
            ? 'completas'
            : 'pendentes');
    @endphp

    <x-header/>

    <div id="buttons">
        <button type="button" onclick="show('pendentes')">Pendentes</button>
        <button id="comp" type="button" onclick="show('completas')">Completas</button>
    </div>

     @if(session('msg'))

    <h2 id="mensagem">{{ session('msg') }}</h2>

    @endif
        
                <div id="pendentes" style="display: {{ $aba === 'pendentes' ? 'block' : 'none' }};">

                    <div class="buscando">
                    
                        <h2>Tarefas Pendentes</h2>

                        <form action="/mine" method="GET">
                            <input type="text" id="searchPending" name="searchPending" placeholder="Busque uma tarefa..." value="{{ request('searchPending') }}">
                            <input type="hidden" name="aba" value="pendentes">
                            <button type="submit" class="buscar">Buscar</button>
                            @if (request('searchPending'))
                                <button type="button" class="limpar" onclick="window.location.href='/mine'">Limpar</button>
                            @endif
                        </form>
                    </div>

                    <div id="listadas">
                    
                        @forelse ($pending as $task)

                            <x-task-card :task="$task" :pendente="true"/>  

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


     
   <div id="completas" style="display: {{ $aba === 'completas' ? 'block' : 'none' }};">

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
            <input type="hidden" name="aba" value="completas">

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
            <x-task-card :task="$task" :pendente="false"/>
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

<script src="{{ asset('tasks.js') }}"></script>

</body>
</html>