<?php
session_start();

if (!isset($_SESSION["logado"])) {
    header("Location: login.php");
    exit;
}

// Redirecionar para o frontend
header("Location: ../frontend/dashboard.html");
exit;
