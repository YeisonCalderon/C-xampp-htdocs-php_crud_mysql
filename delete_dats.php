<?php 
include("db.php");

if(isset($_GET['id'])) {

    $id = $_GET['id'];
    $query = "DELETE FROM registro_jugadores WHERE id = $id";
    $resultado = mysqli_query($conn, $query);
    if(!$resultado){
        die("query failed");
    }

    $_SESSION['mensaje'] = 'Jugador eliminado correctamente';
    $_SESSION['mensaje_type'] = 'danger';
    header('location: index.php');


}



?>