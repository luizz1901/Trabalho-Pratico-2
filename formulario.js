$(document).ready(function() {
    $('#preco').mask('#.##0,00', {reverse: true});

    var urlAction = $("#formulario1").attr("action");
    var configuracaoRemote;

    if (urlAction === "editar.php") {
        configuracaoRemote = {
            url: "../php/validacaoRemotaNomeEditar.php",
            type: "get",
            data: {
                id: function() {
                    return $("input[name='id']").val();
                }
            }
        };
    } else {
        configuracaoRemote = "../php/validacaoRemotaNomeFormulario.php";
    }

    $("#formulario1").validate({
        rules: {
            nome: {
                required: true,
                remote: configuracaoRemote
            },
            descricao: {
                required: true,
                minlength: 50
            },
            preco: {
                required: true
            }
        },
        messages: {
            nome: {
                required: "O campo nome é obrigatório.",
                remote: "Este artista ou banda já está cadastrado!"
            },
            descricao: {
                required: "O campo descrição é obrigatório.",
                minlength: "A descrição deve ter pelo menos 50 caracteres."
            },
            preco: {
                required: "O campo preço é obrigatório."
            }
        }
    });

});