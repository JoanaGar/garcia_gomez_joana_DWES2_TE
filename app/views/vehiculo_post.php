<?php
// Asegúrate de que $vehiculos existe
if (!isset($vehiculos)) $vehiculos = [];
?>

<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Vehículos almacenados</title>
</head>
<body>
<h1>Vehículos almacenados</h1>

<?php if(!empty($vehiculos)): ?>
    <ul>
    <?php foreach($vehiculos as $v): ?>
        <li>
            ID: <?= $v->getId() ?> | 
            Marca: <?= $v->getMarca() ?> | 
            Modelo: <?= $v->getModelo() ?> | 
            Año: <?= $v->getAnio() ?> | 
            Tipo: <?= get_class($v) === 'App\models\Coche' ? 'Coche' : 'Moto' ?>
            <?php if(get_class($v) === 'App\models\Coche'): ?>
                | Puertas: <?= $v->getPuertas() ?>
            <?php else: ?>
                | Sidecar: <?= $v->hasSidecar() ? 'Sí' : 'No' ?>
            <?php endif; ?>
        </li>
    <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>No hay vehículos almacenados.</p>
<?php endif; ?>

<a href="index.php">Volver</a>
</body>
</html>