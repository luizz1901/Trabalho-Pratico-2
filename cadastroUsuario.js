$(document).ready(function() {

    var idUsuario = $("input[name='id']").val();
    var configuracaoRemote;

    if (idUsuario) {
        configuracaoRemote = {
            url: "../php/validacaoRemotaNomeUsuario.php",
            type: "post",
            data: {
                id: function() {
                    return idUsuario;
                }
            }
        };
    } else {
        configuracaoRemote = {
            url: "../php/validacaoRemotaNomeUsuario.php",
            type: "post"
        };
    }

    $("#formulario1").validate({
        rules: {
            nome: {
                required: true,
                remote: configuracaoRemote 
            },
            senha: {
                required: true
            }
        },
        messages: {
            nome: {
                required: "Preencha esse campo",
                remote: "Este nome de usuário já está cadastrado!"
            },
            senha: {
                required: "Preencha esse campo"
            }
        }
    });

});