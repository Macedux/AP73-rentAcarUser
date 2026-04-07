<?php
class Motocicleta extends Vehiculo {
    private $cilindrada;
    private $incluyeCasco;

    public function __construct($marca, $modelo, $matricula, $precioDia, $cilindrada, $incluyeCasco, $id=0) {
        parent::__construct($id, $marca, $modelo, $matricula, $precioDia);
        $this->cilindrada = $cilindrada;
        $this->incluyeCasco = $incluyeCasco;
    }

    public function calcularAlquiler($dias) {
        $costeBase = parent::calcularAlquiler($dias);
        if ($this->incluyeCasco) {
            return $costeBase + 10;
        }
        return $costeBase;
    }
    

    /**
     * Get the value of cilindrada
     */
    public function getCilindrada()
    {
        return $this->cilindrada;
    }

    /**
     * Set the value of cilindrada
     */
    public function setCilindrada($cilindrada): self
    {
        $this->cilindrada = $cilindrada;

        return $this;
    }

    /**
     * Get the value of incluyeCasco
     */
    public function getIncluyeCasco()
    {
        return $this->incluyeCasco;
    }

    /**
     * Set the value of incluyeCasco
     */
    public function setIncluyeCasco($incluyeCasco): self
    {
        $this->incluyeCasco = $incluyeCasco;

        return $this;
    }
}
?>