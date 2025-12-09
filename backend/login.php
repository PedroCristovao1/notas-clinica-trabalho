<?php
session_start();

if (isset($_SESSION["logado"])) {
    header("Location: dashboard.php");
    exit;
}

// Exibir página de login ou redirecionar para frontend
header("Location: ../frontend/login.html");
exit;
