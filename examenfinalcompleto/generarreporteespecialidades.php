<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>Generar reporte de especialidades</h1>
    <hr>
    <select name="cbxIdEsc" id="cbxIdEsc" onchange="generarreporte();">
        <option value="0">Seleccione Escuela</option>
        <?php
            require_once 'conexion.php';
            $sql='select * from escuela';
            $ps= $cn->prepare($sql);
            $ps->execute();
            $filas= $ps->fetchAll();
            foreach($filas as $f){
        ?>
        <option value="<?=$f[0]?>"><?=$f[1]?></option>
        <!--          id a guardar   texto a mostrar-->
        <?php
            }
        ?>
    </select>
</body>
</html>

<script>
    function generarreporte(){
        idesc=document.getElementById('cbxIdEsc').value;
        window.location.href='reporteespecialidades.php?idesc='+idesc;
    }
</script>