@props([
    'field','aba','value' => ''
])

<div class="buscando">

    <h1>{{$aba  === 'pendentes' ? 'Tarefas pendentes' : 'Tarefas completas'}}</h1>

    <form action="{{url('/mine')}}" method="GET">

        <input type="text" id="{{$field}}" name="{{$field}}" placeholder="Busque uma tarefa..." value="{{$value}}">
        <input type="hidden" name="aba" value="{{$aba}}">
        <button type="submit" class="buscar">Buscar</button>
         @if ($value)
         <button type="button" class="limpar" onclick="window.location.href='/mine'">Limpar</button>
         @endif

    </form>

</div>