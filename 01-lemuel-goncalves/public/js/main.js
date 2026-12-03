// REDELIMPA.COM - scripts da interface

// Confirmação antes de ações destrutivas: <form data-confirmar="Mensagem">
document.querySelectorAll('form[data-confirmar]').forEach(function (form) {
    form.addEventListener('submit', function (evento) {
        if (!window.confirm(form.dataset.confirmar)) {
            evento.preventDefault();
        }
    });
});

// Contador de caracteres: <textarea data-contador="id-do-elemento" maxlength="...">
document.querySelectorAll('textarea[data-contador]').forEach(function (campo) {
    var saida = document.getElementById(campo.dataset.contador);
    if (!saida) { return; }
    var atualizar = function () { saida.textContent = campo.value.length + '/' + campo.maxLength; };
    campo.addEventListener('input', atualizar);
    atualizar();
});

// Formulário de contato: abre o programa de e-mail do visitante com a mensagem pronta
var formContato = document.getElementById('form-contato');
if (formContato) {
    formContato.addEventListener('submit', function (evento) {
        evento.preventDefault();
        var corpo = 'Nome: ' + formContato.nome.value + '\n\n' + formContato.mensagem.value;
        window.location.href = 'mailto:' + formContato.dataset.email +
            '?subject=' + encodeURIComponent(formContato.assunto.value) +
            '&body=' + encodeURIComponent(corpo);
    });
}
