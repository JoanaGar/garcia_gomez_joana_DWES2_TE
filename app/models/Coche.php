<?php
namespace App\models;

class Coche extends Vehiculo {
    private int $puertas;

    public function __Construct (int $id, string $marca, string $modelo, int $anio, int $puertas){
        parent::__construct($id, $marca, $modelo, $anio, 'coche');
        $this->puertas = $puertas;
    }

    public function getDatos(): array {
        $datos = parent::getDatos();
        $datos['puertas'] = $this->puertas;
        return $datos;
    }

    public function getPuertas(){
        return $this->puertas;
    }

    public function toArray(): array{
        return [
            'id' => $this->id,
            'marca' => $this->marca,
            'modelo' => $this->modelo,
            'anio' => $this->anio,
            'tipo'=> 'coche',
            'puertas' => $this->puertas,

        ];
    }

}

?>