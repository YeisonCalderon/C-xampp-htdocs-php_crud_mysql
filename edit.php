<?php
include("db.php");

if (isset($_GET['id']));
    $id = $_GET['id'];
    $query = "SELECT * FROM registro_jugadores WHERE id = $id";
    $resultado = mysqli_query($conn, $query);
    if (mysqli_num_rows($resultado) == 1) {
        $row = mysqli_fetch_array($resultado);
        $nombre = $row['Nombre'];
        $apellido = $row['Apellido'];
        $ci = $row['Ci'];
        $edad = $row['Edad'];
        $categoria = $row['Categoria'];
        $posicion = $row['Posicion'];
    }
    if(isset($_POST['update'])){
        $id = $_GET['id'];
        $nombre = $_POST['nombre'];
        $apellido = $_POST['apellido'];
        $ci = $_POST['ci'];
        $edad = $_POST['edad'];
        $categoria = $_POST['categoria'];
        $posicion = $_POST['posicion'];

        $query = "UPDATE registro_jugadores set nombre = '$nombre', Apellido = '$apellido', Ci = '$ci', Edad = '$edad', categoria = '$categoria', posicion = '$posicion'WHERE id = $id";
        mysqli_query($conn, $query);
        $_SESSION['message'] = 'Jugador actualizado correctamente';
        $_SESSION['message_type'] = 'warning';
        header("location: index.php");
    }

?>

<?php include("includes/header.php")?>

<div class="container p-4">
    <div class="row">
        <div class="col-md-4 mx-auto">
            <div class="card card-body">
                <form action="edit.php?id=<?php echo $_GET['id'];?>" method="POST">
                    <div class="form-group">
                        <input type="text" name = "nombre" values
                        ="<?php echo $nombre ?>" class="form-control" placeholder="Editar nombre">
                    </div>
                    <div class="form-group">
                        <input type="text" name = "apellido" values
                        ="<?php echo $apellido ?>" class="form-control" placeholder="Editar apellido">
                    </div>
                    <div class="form-group">
                        <input type="number" name = "ci" values
                        ="<?php echo $ci ?>" class="form-control" placeholder="Editar ci">
                    </div>
                    <div class="form-group">
                        <input type="edad" name = "edad" values
                        ="<?php echo $edad ?>" class="form-control" placeholder="Editar edad">
                    </div>
                    <div class="form-group">
                        <input type="text" name = "categoria" values
                        ="<?php echo $categoria ?>" class="form-control" placeholder="Editar categoria">
                    </div>
                    <div class="form-group">
                        <input type="text" name = "posicion" values
                        ="<?php echo $posicion ?>" class="form-control" placeholder="Editar posicion">
                    </div>
                    <button class="btn btn-success" name="update">Actualizar</button>
                </form>
            </div>        
        </div>
    
    </div>

</div>

<?php include("includes/header.php")?>