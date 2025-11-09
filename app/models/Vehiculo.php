<?php

namespace App\models;

class Vehiculo {
    protected int $id;
    protected string $marca;
    protected string $modelo;
    protected int $anio;
    protected string $tipo;

    public function __construct(int $id, string $marca, string $modelo, int $anio, string $tipo){
        $this->id = $id;
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->anio = $anio;
        $this->tipo = $tipo;
    }


    public function getDatos(): array {
        return [
            'id' => $this->id,
            'marca' => $this->marca,
            'modelo' => $this->modelo,
            'anio' => $this->anio,
            'tipo' => $this->tipo
        ];
    }

    public function getId(){
        return $this->id;
    }

    public function getMarca(){
        return $this->marca;
    }

    public function getModelo(){
        return $this->modelo;
    }

    public function getAnio(){
        return $this->anio;
    }

    public function getTipo(){
        return $this->tipo;
    }

}

?>