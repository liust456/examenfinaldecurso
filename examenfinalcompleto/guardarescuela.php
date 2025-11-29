<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inserción de Escuelas</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div>
        <h1>Inserción de Escuelas</h1>
        <hr>
        <form action="" method="post">
            <input type="text" name="txtNom" placeholder="Ingrese Nombre" required>
            <input type="text" name="txtDes" placeholder="Ingrese Descripción" required>
            <br>
            <input type="submit" value="Guardar">
            <a href="cargarescuelas.php">Cancelar</a>
        </form>
    </div>
</body>
</html>

<?php
    require_once 'conexion.php';
    if($_POST){
        $nom = $_POST['txtNom'];
        $des = $_POST['txtDes'];
        $sql = 'INSERT INTO escuela (nombre, descripcion) VALUES (:nom, :des)';
        $ps = $cn->prepare($sql);
        $ps->bindParam(':nom', $nom);
        $ps->bindParam(':des', $des);
        $ps->execute();
        header('Location: cargarescuelas.php');
    }
?>