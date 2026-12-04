<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
      
            <div id="right">

                <button type="button" class="alternar"
                     onclick="document.getElementById('completas').classList.toggle('fechada'); this.innerHTML = this.innerHTML.trim() == '&#xf105;' ? '&#xf107;' : '&#xf105;'">
                    &#xf105;
                </button>

                <h2>Tarefas concluidas</h2>


                <form action="/" method="GET">
                    <input type="text" id="searchComplete" name="searchComplete" placeholder="Busque uma tarefa..." value="{{ request('searchComplete') }}">
                    <button type="submit" class="buscar">Buscar</button>
                    @if (request('searchComplete'))
                        <button type="button" class="limpar" onclick="window.location.href='/'">Limpar</button>
                    @endif
                </form>
                
                    <div id="completas">
                        @forelse ($complete as $task)
                            <div class="umacompleta">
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
                                        <h3>Data de conclusão</h3>
                                        <p class="dataconcluida">{{ $task->complete_in?->format('d/m/Y') }}</p>
                                    </div>
                                    <div class="conteudo">
                                        <h3>Prazo</h3>
                                        <p class="data">{{ $task->date?->format('d/m/Y')}}</p>
                                    </div>
                                    <form action="/tasks/{{ $task->id }}" method="post">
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
                                    Você não tem tarefas concluidas.
                                @endif
                                </p>
                        @endforelse
                    </div>
                </div>
        
</body>
</html>