<?php 
    //Función sin parámetros
    function mostrarTituloPag(){
       echo "<h1>Sistema de procesamiento de estudiante</h1>";
    }
    //Función con parámetros
    function Calcularpromedio(){
        $suma = 0;
        $cantidad = 0;
        foreach($notas as $nota){
            $suma += $nota;
            $cantidad++;
        }
        return $suma / $cantidad; //Obtención del promedio  
    }

    //Función secundaria con parámetros
    function AumentoEdad($Edad, $anios){
        return $Edad + $anios;
    }

    //1 ingreso de datos
    $Nombre = "Pepe el Gallo";
    $Edad = 25;
    $notas = [75,99,50,89];
    $imagen = "../Prueba/Data/img/Pepe.jpg"

    //2 verificación de contenido
    $NombreExistente = isset($Nombre);

    //3 Procesamiento de datos
    $ContenidoSeguro1 = htmlspecialchars($Nombre);
    $ContenidoSeguro2 = htmlspecialchars($Edad);
    $ContenidoSeguro3 = htmlspecialchars($notas);
    $ContenidoUrl = urlencode($Nombre);
    $PromedioNotas = Calcularpromedio($notas);
    $EdadFutura = AumentoEdad($Edad, 10);

    //Modificación de datos
    unset($notas[2]);

    //5 Organización de datos
    $estudiante = [
        "Nombre" => $ContenidoSeguro,
        "Edad" => $Edad,
        "Promedio" => $PromedioNotas,
        "EdadFutura" => $EdadFutura,
        "Imagen" => $imagen
    ];

    ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba</title>
    <link rel="stylesheet" href="Prueba.css">
</head>
<body>
    
    <div class = "contenedor">
        <?php
            mostrarTituloPag();
        ?>
        <!-- Info del Estudiante -->
        <div>
            <h2>Información del Estudiante</h2>
            <p><strong>Nombre:</strong> <?php echo $estudiante["Nombre"]; ?></p>
            <p><strong>Edad:</strong> <?php echo $estudiante["Edad"]; ?></p>
            <p><strong>Promedio de Notas:</strong> <?php echo number_format($estudiante["Promedio"], 2); ?></p>
            <p><strong>Edad en 10 años:</strong> <?php echo $estudiante["EdadFutura"]; ?></p>
            <img src="<?php echo $estudiante["Imagen"]; ?>" alt="Imagen del Estudiante" class="esrudiante-img">
        </div>    
        <hr>
        <div>
        <?php
            echo $NombreExistente ? "<p>El nombre del esrudiante existe,</p>" : "<p>El nombre del estudiante no existe.</p>";
        ?>    
        </div>
        <hr>
        <div>
            <!-- Procesamiento -->
            <h4>Procesamiento de Datos</h4>
            <p><strong>Nombre con caracteres especiales convertidos:</strong> <?php echo $ContenidoSeguro1; ?></p>
            <p><strong>Nombre en formato URL:</strong> <?php echo $ContenidoUrl; ?></p>
            <p><strong>Promedio de Notas:</strong> <?php echo number_format( $PromedioNotas, 2) ?></p>
            <p><strong>Edad en 10 años:</strong> <?php echo $EdadFutura; ?></p>
        </div>
        <hr>
        <div>
            <!-- Arreglo de  notas -->
            <h4>Notas del Estudiante</h4>
            <ul>
                <?php
                    foreach($notas as $notas){
                        echo "<li>Nota" . $nota +. "</li>";
                    }
                ?>    
            </ul>
            <hr>
            <!-- Organización de datos --> 
        <div>
            <h4>Datos finales a mostrar</h4>
            <ul>
                <?php
                    foreach($estudiante as $clave => $valor){
                       echo "<li>" . $clave . ": " . $valor . "</li>";
                    }
                ?>    
            </ul>    
        </div>
    </div>
</body>
</html>