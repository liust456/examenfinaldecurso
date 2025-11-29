<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inserción de Especialidades</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div>
        <h1>Inserción de Especialidades</h1>
        <hr>
        <form action="" method="post">
            <input type="text" name="txtNom" placeholder="Ingrese Nombre" required>
            <select name="cbxIdEsc">
                <option value="0">Seleccione Escuela</option>
                <?php
                    require_once 'conexion.php';
                    $sql = 'SELECT * FROM escuela';
                    $ps = $cn->prepare($sql);
                    $ps->execute();
                    $filas = $ps->fetchAll();
                    foreach($filas as $f){
                ?>
                <option value="<?=$f[0]?>"><?=$f[1]?></option>
                <?php
                    }
                ?>
            </select>
            <br>
            <input type="submit" value="Guardar">
            <a href="cargarspecialidades.php">Cancelar</a>
        </form>
    </div>
</body>
</html>

<?php
    require_once 'conexion.php';
    if($_POST){
        $nom = $_POST['txtNom'];
        $idesc = $_POST['cbxIdEsc'];
        $sql = 'INSERT INTO especialidad (nombre, idescuela) VALUES (:nom, :idesc)';
        $ps = $cn->prepare($sql);
        $ps->bindParam(':nom', $nom);
        $ps->bindParam(':idesc', $idesc);
        $ps->execute();
        header('Location: cargarspecialidades.php');
    }
?>
