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