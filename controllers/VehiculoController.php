<?php

class VehiculoController {

    private $gestor;

    public function __construct($gestor) {
        $this->gestor = $gestor;
    }

    public function index() {
        $vehiculos = $this->gestor->listar();
        include "views/listar.php";
    }

    public function crear() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tipo = $_POST['tipo'];
            $marca = $_POST['marca'];
            $modelo = $_POST['modelo'];
            $matricula = $_POST['matricula'];
            $precioDia = $_POST['precioDia'];
            if ($_POST['tipo']=="Coche"){
                $numeroPuertas = $_POST['numeroPuertas']; 
                $tipoCombustible = $_POST['tipoCombustible']; 
                $vehiculo = new Coche ($marca, $modelo, $matricula, $precioDia, $numeroPuertas, $tipoCombustible);
            }else{
                $cilindrada = $_POST['cilindrada'];
                $incluyeCasco = $_POST['incluyeCasco'];
                $vehiculo = new Motocicleta ($marca, $modelo, $matricula, $precioDia, $cilindrada, $incluyeCasco);
            }
            $this->gestor->agregar($vehiculo);

            header("Location: index.php");
            exit;
        }

        include "views/crear.php";
    }

    public function editar() {
        $id = $_GET['id'] ?? null;
        $vehiculo=($this->gestor->buscar($id));
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $vehiculo->setMarca($_POST['marca']);
            $vehiculo->setModelo($_POST['modelo']);
            $vehiculo->setMatricula($_POST['matricula']);
            $vehiculo->setPrecioDia($_POST['precioDia']);
            if ($vehiculo instanceof Coche){
                $vehiculo->setNumeroPuertas($_POST['numeroPuertas']);
                $vehiculo->setTipoCombustible($_POST['tipoCombustible']);
            }else{
                $vehiculo->setCilindrada($_POST['cilindrada']);
                $vehiculo->setIncluyeCasco($_POST['incluyeCasco']);
            }
            

            $this->gestor->actualizar($vehiculo);
            header("Location: index.php");
            exit;
        }

        include "views/editar.php";
    }

    public function eliminar() {
        $id = $_GET['id'] ?? null;
        $this->gestor->eliminar($id);
        header("Location: index.php");
        exit;
    }
}
