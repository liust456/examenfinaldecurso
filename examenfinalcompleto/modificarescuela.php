<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar Escuela</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div>
        <h1>Modificar Escuela</h1>
        <hr>
        <?php
            require_once 'conexion.php';
            $idesc = $_GET['idesc'];
            if($_SERVER['REQUEST_METHOD'] == 'GET'){
                $sql = 'SELECT * FROM escuela WHERE idescuela = :idesc';
                $ps = $cn->prepare($sql);
                $ps->bindParam(':idesc', $idesc);
                $ps->execute();
                $fila = $ps->fetch();
        ?>
        <form action="" method="post">
            <input type="text" name="txtNom" value="<?=$fila[1]?>" placeholder="Ingrese Nombre" required>
            <input type="text" name="txtDes" value="<?=$fila[2]?>" placeholder="Ingrese Descripción" required>
            <br>
            <input type="submit" value="Guardar">
            <a href="cargarescuelas.php">Cancelar</a>
        </form>
        <?php
            }
            if($_POST){
                $nom = $_POST['txtNom'];
                $des = $_POST['txtDes'];
                $sql = 'UPDATE escuela SET nombre = :nom, descripcion = :des WHERE idescuela = :idesc';
                $ps = $cn->prepare($sql);
                $ps->bindParam(':nom', $nom);
                $ps->bindParam(':des', $des);
                $ps->bindParam(':idesc', $idesc);
                $ps->execute();
                header('Location: cargarescuelas.php');
            }
        ?>
    </div>
</body>
</html>
