<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

    <x-header/>

    <div id= "middle">
                <h2>Criar Nova Tarefa</h2>
                <div id="criar">
                    <form action="/tasks" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="duo">
                            <label for="name">Nome</label>
                            <input type="text" id="name" name="title" value="{{ old('title') }}">
                            <x-input-error for="title"/>
                        </div>
                        <div class="duo">
                            <label for="date">Prazo</label>
                            <input type="date" id="date" name="date" value="{{ old('date') }}">
                            <x-input-error for="date"/>
                        </div>
                        <div class="duo">
                            <label for="priority">Prioridade</label>
                            <select name="priority" id="priority">
                                <option value="Baixa">Baixa</option>
                                <option value="Media">Media</option>
                                <option value="Alta">Alta</option>
                            </select>
                        </div>
                        <div class="duo">
                            <label for="hours">Tempo estimado (H)</label>
                            <input type="number" name="hours" id="hours" min="0" max="999" placeholder="0"
                                value="{{ old('hours') }}">
                                <x-input-error for="hours"/>
                        </div>
                        <div class="duo">
                            <label for="image">Imagem</label>
                            <input type="file" name="image" id="image" class="image" accept="image/png,image/jpeg,image/webp">
                            <x-input-error for="image" />
                        </div>         
                        <input type="submit" value="Criar tarefa" id="criartarefa">
                    </form>
                </div>
            </div>  
</body>
</html>