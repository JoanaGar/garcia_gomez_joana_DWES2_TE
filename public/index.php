<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\controllers\VehicleController;

$controller = new VehicleController();

if (isset($_GET['id']) && !empty($_GET['id'])){
    $id = $_GET['id'];
    $vehiculo = $controller->getById($id);

    //Carga la vista con los datos del vehículo
    require_once __DIR__ . '/../app/views/vehiculo_get.php';
    exit;

}

if (isset($_POST['jsonPost']) && !empty($_POST['jsonPost'])) {
    $nuevoVehiculo = $_POST['jsonPost'];

    //Llamamos al metodo store de VehicleController
    $vehiculos = $controller->store($nuevoVehiculo);

    //Mostramos todos los vehiculos em la vista vehiculo_post.php
    require_once __DIR__ . '/../app/views/vehiculo_post.php';
    exit;
}

function request(): void
{
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
}

request();
