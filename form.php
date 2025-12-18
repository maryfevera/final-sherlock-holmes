<?php
$errores = [];

if(empty($_POST["nombre"])) {
    $errores[] = "El nombre es obligatorio.";
} else {
    $nombre = htmlspecialchars($_POST["nombre"]);
}

if(empty($_POST["email"])) {
    $errores[] = "El correo es obligatorio.";
} else if(!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
    $errores[] = "El correo no es válido.";
} else {
    $email = htmlspecialchars($_POST["email"]);
}

if(count($errores) > 0){
    echo "<h2>Hubo errores:</h2>";
    foreach($errores as $e){
        echo "<p>• $e</p>";
    }
    echo "<a href='index.html'>Volver</a>";
    exit;
}

echo "<h2>¡Formulario enviado correctamente!</h2>";
echo "<p>Nombre: $nombre</p>";
echo "<p>Email: $email</p>";
echo "<a href='index.html'>Volver</a>";
?>