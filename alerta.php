<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['erro'])) {
    echo '<div class="alert alert-danger mt-3">' . $_SESSION['erro'] . '</div>';
    unset($_SESSION['erro']);
}
if (isset($_SESSION['sucesso'])) {
    echo '<div class="alert alert-success mt-3">' . $_SESSION['sucesso'] . '</div>';
    unset($_SESSION['sucesso']);
}

if (isset($_GET['erro'])) {
    echo '<div class="alert alert-danger mt-3">Algum dos valores não existe!</div>';
}
if (isset($_GET['sucesso'])) {
    echo '<div class="alert alert-success mt-3">Operação realizada com sucesso!</div>';
}
?>