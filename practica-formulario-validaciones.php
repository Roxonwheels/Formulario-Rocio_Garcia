<?php
// Comentarios en PHP
//verificar si se recibio una solicitud POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    //obtener los datos del formulario
    $nombre = $_POST['nombre'];
    $apellidos = $_POST['apellidos'];
    $password = $_POST['password'];
    $gbuscar = $_POST['gbuscar'];
    $mensaje = $_POST['mensaje'];
    $edad = $_POST['edad'];
    $altura = $_POST['altura'];
    $telefono = $_POST["telefono"];
    $email = $_POST['email'];
    $web = $_POST['web'];
    $genero = $_POST['genero'];
    $deporte = $_POST['deporte'];
    $cine = $_POST['cine'];
    $musica = $_POST['musica'];
    $deportes = $_POST['deportes'];
    $address = $_POST['address'];
    $pais = $_POST['pais'];
    $comunidad = $_POST['comunidad'];
    $ciudad = $_POST['ciudad'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $hora_local = $_POST['hora_local'];
    $hora = $_POST['hora'];
    $semana = $_POST['semana'];
    $mes = $_POST['mes'];
    $color = $_POST['color'];
    $oculto = $_POST['oculto'];
    $archivo = isset($_FILES['archivo']) ? $_FILES['archivo']['name'] : 'Ningún archivo';
}

if ($_SERVER[""] == "POST") { 
    // Mostrar los datos recibidos
    echo "Nombre: " . $nombre . "<br>";
    echo "Apellidos: " . $apellidos . "<br>";
    echo "Password: " . $password . "<br>";
    echo "Buscar: " . $gbuscar . "<br>";
    echo "Mensaje: " . $mensaje . "<br>";
    echo "Edad: " . $edad . "<br>";
    echo "Altura: " . $altura . "<br>";
    echo "Telefono: " . $telefono . "<br>";
    echo "Email: " . $email . "<br>";
    echo "Web: " . $web . "<br>";
    echo "Género: " . $genero . "<br>";
    echo "Deporte: " . $deporte . "<br>";
    echo "Cine: " . $cine . "<br>";
    echo "Musica: " . $musica . "<br>";
    echo "Deportes (datalist): " . $deportes . "<br>";
    echo "Vía: " . $via . "<br>";
    echo "Dirección: " . $address . "<br>";
    echo "País: " . $pais . "<br>";
    echo "Comunidad Autónoma: " . $comunidad . "<br>";
    echo "Ciudad: " . $ciudad . "<br>";
    echo "Fecha de nacimiento: " . $fecha_nacimiento . "<br>";
    echo "Fecha y hora local: " . $hora_local . "<br>";
    echo "Hora: " . $hora . "<br>";
    echo "Semana: " . $semana . "<br>";
    echo "Mes: " . $mes . "<br>";
    echo "Color: " . $color . "<br>";
    echo "Campo oculto: " . $oculto . "<br>";
    echo "Archivo: " . $archivo . "<br>";
    }