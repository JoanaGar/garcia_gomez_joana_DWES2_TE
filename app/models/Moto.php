<?php
namespace App\models;

class Moto extends Vehiculo {
    private bool $sidecar;

    public function __Construct (int $id, string $marca, string $modelo, int $anio, bool $sidecar){
        parent::__construct($id, $marca, $modelo, $anio, 'moto');
        $this->sidecar = $sidecar;
    }

    public function getDatos(): array {
        $datos = parent::getDatos();
        $datos['sidecar'] = $this->sidecar;
        return $datos;
    }

    public function hasSidecar(): bool {
        return $this->sidecar;
    }

    public function toArray(): array{
        return [
            'id' => $this->id,
            'marca' => $this->marca,
            'marca' => $this->modelo,
            'marca' => $this->anio,
            'tipo'=> 'moto',
            'sidecar' => $this->sidecar

        ];
    }
}

?>