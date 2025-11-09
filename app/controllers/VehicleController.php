<?php
namespace App\controllers;

use App\models\Vehiculo;
use App\models\Coche;
use App\models\Moto;


class VehicleController {
    
    public function store($vehiculoData): ?array{

        //Leer los vehiculos existentes
        $vehiculos = $this->leervehiculos();

        //Decodificar los datos del formulario
        $datos = json_decode($vehiculoData, true);
        if (!$datos || !isset($datos['tipo'])){
            return $vehiculos;
        }

        //Crear un objeto nuevo según el tipo
        $nuevoVehiculo = null;
        if ($datos['tipo'] === 'coche'){
            $nuevoVehiculo = new Coche(
                $datos['id'],
                $datos['marca'],
                $datos['modelo'],
                $datos['anio'],
                $datos['puertas']
            );
        } elseif ($datos['tipo'] === 'moto'){
            $nuevoVehiculo = new Moto(
                $datos['id'],
                $datos['marca'],
                $datos['modelo'],
                $datos['anio'],
                $datos['sidecar']
            );
        } else{ 
            return $vehiculos;
        }
        
        //Agregar el nuevo vehiculo al array
        $vehiculos[] = $nuevoVehiculo;

        //Guardar todos los vehículos en un fichero JSON
        $archivo = __DIR__ . '/../../recursos/vehiculos_post.json';
        $arrayJson = [];
        foreach ($vehiculos as $vehiculo) {
            $arrayJson[] = $vehiculo->toArray();
        }
        file_put_contents($archivo, json_encode($arrayJson, JSON_PRETTY_PRINT));
        
        // 6. Devolver todos los vehículos para mostrarlos en la vista
        return $vehiculos;

    }

    public function getById($id): ?Vehiculo
    {
        $vehiculos = $this->leerVehiculos();

        foreach ($vehiculos as $vehiculo){
            if ($vehiculo->getId() == $id) {
                return $vehiculo;
            }
        }

        return null;
    }
    
    private function leerVehiculos(){
        
        // Cargamos los datos
        require_once __DIR__ . '/../models/vehiculos_bbdd.php';

        $vehiculos = [];

        //Recorremos el array de vehiculos
        foreach(VEHICULOS as $vehi){
            if ($vehi['tipo'] === 'coche'){
                $vehiculos[] = new Coche(
                    $vehi['id'],
                    $vehi['marca'],
                    $vehi['modelo'],
                    $vehi['anio'],
                    $vehi['puertas']
                );
            } elseif ($vehi['tipo'] === 'moto'){
                $vehiculos[] = new Moto(
                    $vehi['id'],
                    $vehi['marca'],
                    $vehi['modelo'],
                    $vehi['anio'],
                    $vehi['sidecar']
                );
            }
        }

        return $vehiculos;
    }

}



