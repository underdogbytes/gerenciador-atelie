<?php
$module = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? 'index';
$controllerFile = "controllers/{$module}.php";

include 'partials/header.php';
include 'partials/menu.php';

if(file_exists($controllerFile)){
    include $controllerFile;

    $function = "{$module}_{$action}";

    if(function_exists($function)){
        $function();
    } else {
        echo "<p>❌ Ação '$action' não encontrada no módulo '$module'.</p>";
    }
} else {
    echo "<p>❌ Módulo '$module' não encontrado.</p>";
}

include 'partials/footer.php';
