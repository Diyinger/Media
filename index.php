<?php
function calcularMedia($numeros) {
    return array_sum($numeros) / count($numeros);
}

function calcularDesviacionEstandar($numeros) {
    $media = calcularMedia($numeros);
    $sumatoria = 0;

    foreach ($numeros as $num) {
        $sumatoria += pow($num - $media, 2);
    }

    return sqrt($sumatoria / count($numeros)); // desviación estándar
}

$resultado = "";

if ($_POST) {
    $entrada = $_POST["numeros"] ?? "";
    $numeros = array_map("floatval", explode(",", $entrada));

    if (count($numeros) > 0) {
        $media = calcularMedia($numeros);
        $desviacion = calcularDesviacionEstandar($numeros);
        $resultado = "Numeros Elegidos: $entrada" . "<br>Media: " . round($media, 2) . "<br>Desviación estándar: " . round($desviacion, 2);
    } else {
        $resultado = " Digita al menos un número válido.";
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Media y Desviación Estándar</title>
    <link rel="stylesheet" href="css.css">
</head>

<body>

<div class="container">
    <h2>Calcular Media y Desviación Estándar</h2>
    <form method="POST">
        <label>Ingresa los números separados por coma:</label>
        <input type="text" name="numeros" placeholder="Ejemplo: 10,20,30,40">
        <button type="submit">Calcular</button>
    </form>
    <div class="resultado">
        <h3>Resultado:</h3>
        <p><?php echo $resultado; ?></p>
    </div>
</div>

</body>
</html>
