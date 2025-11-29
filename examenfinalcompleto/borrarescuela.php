<?php
    require_once 'conexion.php';
    $idesc = $_GET['idesc'];
    $sql = 'DELETE FROM escuela WHERE idescuela = :idesc';
    $ps = $cn->prepare($sql);
    $ps->bindParam(':idesc', $idesc);
    $ps->execute();
    header('Location: cargarescuelas.php');
?>


/* ====== cargarspecialidades.php ====== */
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Especialidades</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div>
        <h1>Módulo de Especialidades</h1>
        <hr>
        <a href="guardarspecialidad.php">Crear Nuevo</a>
        <?php
            require_once 'conexion.php';
            $sql = 'SELECT * FROM especialidad';
            $ps = $cn->prepare($sql);
            $ps->execute();
            $filas = $ps->fetchAll();
        ?>
        <table border='1'>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>IdEscuela</th>
                    <th>Modificar</th>
                    <th>Borrar</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    foreach($filas as $f){
                ?> 
                <tr>
                    <td><?=$f[0]?></td>
                    <td><?=$f[1]?></td>
                    <td><?=$f[2]?></td>
                    <td><a href="modificarespecialidad.php?idesp=<?=$f[0]?>">Modificar</a></td>
                    <td><a href="borrarespecialidad.php?idesp=<?=$f[0]?>">Borrar</a></td>
                </tr>
                <?php
                    }       
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>