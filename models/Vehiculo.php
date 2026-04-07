<?php
class Vehiculo {
    protected $id;
    protected $marca;
    protected $modelo;
    protected $matricula;
    protected $precioDia;

    public function __construct($id, $marca, $modelo, $matricula, $precioDia) {
        $this->id = $id;
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->matricula = $matricula;
        $this->precioDia = $precioDia;
    }

    public function calcularAlquiler($dias) {
        return $this->precioDia * $dias; 
    }

    public function getId()
    {
        return $this->id;
    }
    public function setId($id): self
    {
        $this->id = $id;

        return $this;
    }

    public function getMarca()
    {
        return $this->marca;
    }

    public function setMarca($marca): self
    {
        $this->marca = $marca;

        return $this;
    }

    public function getModelo()
    {
        return $this->modelo;
    }

    public function setModelo($modelo): self
    {
        $this->modelo = $modelo;

        return $this;
    }

    public function getMatricula()
    {
        return $this->matricula;
    }

    public function setMatricula($matricula): self
    {
        $this->matricula = $matricula;

        return $this;
    }

    public function getPrecioDia()
    {
        return $this->precioDia;
    }

    public function setPrecioDia($precioDia): self
    {
        $this->precioDia = $precioDia;

        return $this;
    }
}
?>