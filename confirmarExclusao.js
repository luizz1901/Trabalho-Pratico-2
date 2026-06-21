$(document).ready(function () {
    $('.btn-excluir').on('click', function () {
        var botao = $(this);
        var idArtista = botao.data('id');

        if (confirm("Tem certeza que deseja excluir este artista/banda?")) {

            $.ajax({
                url: 'excluir.php',
                type: 'GET',
                data: { id: idArtista },
                success: function (resposta) {
                    alert("Artista/Banda excluído com sucesso!"); // Alerta de sucesso
                    botao.closest('tr').fadeOut(400, function () {
                        $(this).remove();
                    });
                },
                error: function () {
                    alert("Erro ao tentar excluir o registro.");
                }
            });

        }
    });
});