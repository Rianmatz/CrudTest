@if ($pendente)

<div id="listadas">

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
                            
</div>

@else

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
@endif            