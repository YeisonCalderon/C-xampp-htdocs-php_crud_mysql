<?php include("db.php") ?>
<?php include("includes/header.php") ?>
<?php include("save_dats.php")?>

<div class="container p-4">
    <div class="row">
        <?php if(isset($_SESSION['message'])) { ?>
            <div class="alert alert-<?=$_SESSION['message_type']?> alert-dismissible fade show" role="alert">
            <?= $_SESSION['message'] ?>
             <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php session_unset();} ?>
        <div class="col-md-4">
            <div class="card card-body">
                <form action="save_dats.php"    method="POST">
                    <div class="form-group">
                        <input type="text" name = "nombre" class="form-control" placeholder="nombre">
                    </div>
                    <div class="form-group">
                        <input type="text" name = "apellido" class="form-control" placeholder="apellido">
                    </div>
                    <div class="form-group">
                        <input type="number" name = "ci" class="form-control" placeholder="V-">
                    </div>
                    <div class="form-group">
                        <input type="number" name = "edad" class="form-control" placeholder="edad">
                    </div>
                     <div class="form-group">
                        <input type="text" name = "categoria" class="form-control" placeholder="categoria">
                    </div>
                    <div class="form-group">
                        <input type="text" name = "posicion" class="form-control" placeholder="posicion">
                    </div>
                    <input type="submit" class="btn btn-success btn-block" name = "save" value="Registrar jugador"> 
                </form>
            </div>
        </div>
        <div class="col-md-8">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Ci</th>
                        <th>Edad</th>
                        <th>Categoria</th>
                        <th>Posicion</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT * FROM registro_jugadores";
                    $result_registro = mysqli_query($conn, $query);

                    while($row = mysqli_fetch_array($result_registro)) { ?>
                        <tr>
                            <td><?php echo $row['Nombre']?></td>
                            <td><?php echo $row['Apellido']?></td>
                            <td><?php echo $row['Ci']?></td>
                            <td><?php echo $row['Edad']?></td>
                            <td><?php echo $row['Categoria']?></td>
                            <td><?php echo $row['Posicion']?></td>
                            <td>
                                <a href="edit.php?id=<?php echo $row['id'] ?>" class="btn btn-secondary">Edit</a>

                                <a href="delete_dats.php?id=<?php echo $row['id'] ?>" class="btn btn-danger">Delete</a>
                            </td>
                         
                        </tr>
                   <?php }?>
                        
                </tbody>
            </table>
        </div>
    </div>
</div>


<?php include("includes/footer.php") ?>

    