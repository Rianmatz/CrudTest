
function show(tipo) {

    document.getElementById('pendentes').style.display =
        tipo === 'pendentes' ? 'block' : 'none';

    document.getElementById('completas').style.display =
        tipo === 'completas' ? 'block' : 'none';

}

let formularioAtual = null;

function confirmarRemocao(event, formulario) {

    event.preventDefault();

    formularioAtual = formulario;

    document.getElementById('modal-remover').style.display = 'flex';

    return false;
}

document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('modal-remover');

    document.getElementById('cancelar-remocao').onclick = function () {

        modal.style.display = 'none';

        formularioAtual = null;
    };

    document.getElementById('confirmar-remocao').onclick = function () {

        if (formularioAtual) {
            formularioAtual.submit();
        }

    };

});
