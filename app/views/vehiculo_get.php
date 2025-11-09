<?php
if (!isset($vehiculo) || $vehiculo === null): ?>
    <h2> Vehículo no encontrado </h2>
    <p>El ID introducido no coincide con ningún vehículo </p>
<?php else: ?>
    <h2> Datos del Vehículo </h2>
    <ul>
        <li><strong>ID:</strong> <?= $vehiculo->getId() ?></li>
        <li><strong>Marca:</strong> <?= $vehiculo->getMarca() ?></li>
        <li><strong>Modelo:</strong> <?= $vehiculo->getModelo() ?></li>
        <li><strong>Año:</strong> <?= $vehiculo->getAnio() ?></li>

        <?php if ($vehiculo instanceof App\models\Coche): ?>
            <li><strong>Tipo:</strong> Coche</li>
            <li><strong>Puertas:</strong> <?= $vehiculo->getPuertas() ?></li>
        <?php elseif ($vehiculo instanceof App\models\Moto): ?>
            <li><strong>Tipo:</strong> Moto</li>
            <li><strong>Sidecar:</strong> <?= $vehiculo->getSidecar() ? 'Sí' : 'No' ?></li>
        <?php endif; ?>
    </ul>

<?php endif; ?>