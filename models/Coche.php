<?php
class Coche extends Vehiculo {
    private $numeroPuertas;
    private $tipoCombustible; // diésel, gasolina, eléctrico, híbrido

    public function __construct($marca, $modelo, $matricula, $precioDia, $numeroPuertas, $tipoCombustible, $id=0) {
        parent::__construct($id, $marca, $modelo, $matricula, $precioDia);
        $this->numeroPuertas = $numeroPuertas;
        $this->tipoCombustible = $tipoCombustible;
    }

    public function calcularAlquiler($dias) {
        $costeBase = parent::calcularAlquiler($dias);
        if (strtolower($this->tipoCombustible) === 'eléctrico') {
            return $costeBase * 1.05; 
        }
        return $costeBase;
    }
    public function getNumeroPuertas()
    {
        return $this->numeroPuertas;
    }

    public function setNumeroPuertas($numeroPuertas): self
    {
        $this->numeroPuertas = $numeroPuertas;

        return $this;
    }
    public function getTipoCombustible()
    {
        return $this->tipoCombustible;
    }

    public function setTipoCombustible($tipoCombustible): self
    {
        $this->tipoCombustible = $tipoCombustible;

        return $this;
    }
}
?>