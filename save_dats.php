<?php
include("db.php"); 

if (!empty($_POST["save"])){
    if (empty($_POST["nombre"]) or empty($_POST["apellido"]) or empty($_POST["ci"]) or empty($_POST["edad"]) or empty
    ($_POST["categoria"]) or empty($_POST["posicion"])) {
        echo 'Uno de los campos esta vacio';
    } else {
        $nombre = $_POST["nombre"];
        $apellido = $_POST["apellido"];
        $ci = $_POST["ci"];
        $edad = $_POST["edad"];
        $categoria = $_POST["categoria"];
        $posicion = $_POST["posicion"];

        $query  = "INSERT INTO registro_jugadores(Nombre, Apellido, Ci, Edad, Categoria, Posicion) values('$nombre', '$apellido', '$ci', '$edad', '$categoria', '$posicion')";
        $result = mysqli_query($conn, $query);
        if (!$result){
            die("failed query");
        
        }
        $_SESSION['message'] = 'Registro completado';
        $_SESSION['message_type'] = 'success';
        // echo 'guardado';
        header("location: index.php");
        }
        }
        ?>
    