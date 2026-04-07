<?php

class GestorPDO extends Connection
{

    public function __construct()
    {
        parent::__construct();
    }

    public function listar()
    {
        $consulta = "SELECT * FROM flotaVehiculos";
        $rtdo = $this->conn->query($consulta);
        $arrayVehiculos = [];
        while ($value = $rtdo->fetch(PDO::FETCH_ASSOC)) {
            if ($value['tipoVehiculo'] == "Coche") {
                $vehiculo = new Coche($value['marca'], $value['modelo'], $value['matricula'], $value['precioDia'], $value['numeroPuertas'], $value['tipoCombustible'], $value['id']);
            } else {
                $vehiculo = new Motocicleta($value['marca'], $value['modelo'], $value['matricula'], $value['precioDia'], $value['cilindrada'], $value['incluyeCasco'], $value['id']);
            }

            $arrayVehiculos[] = $vehiculo;
        }
        return $arrayVehiculos;
    }
    public function agregar($vehiculo)
    {
        try {
            if ($vehiculo instanceof Coche) {
                $sql = "INSERT INTO flotaVehiculos (tipoVehiculo, marca, modelo, matricula, precioDia, numeroPuertas, tipoCombustible) VALUES (:tipoVehiculo, :marca, :modelo, :matricula, :precioDia, :numeroPuertas, :tipoCombustible)";
                $stmt = $this->conn->prepare($sql);
                $stmt->bindValue(':tipoVehiculo', "Coche");
                $stmt->bindValue(':marca', $vehiculo->getMarca());
                $stmt->bindValue(':modelo', $vehiculo->getModelo());
                $stmt->bindValue(':matricula', $vehiculo->getMatricula());
                $stmt->bindValue(':precioDia', $vehiculo->getPrecioDia());
                $stmt->bindValue(':numeroPuertas', $vehiculo->getNumeroPuertas());
                $stmt->bindValue(':tipoCombustible', $vehiculo->getTipoCombustible());
            } else {
                $sql = "INSERT INTO flotaVehiculos (tipoVehiculo, marca, modelo, matricula, precioDia, cilindrada, incluyeCasco) VALUES (:tipoVehiculo, :marca, :modelo, :matricula, :precioDia, :cilindrada, :incluyeCasco)";
                $stmt = $this->conn->prepare($sql);
                $stmt->bindValue(':tipoVehiculo', "Motocicleta");
                $stmt->bindValue(':marca', $vehiculo->getMarca());
                $stmt->bindValue(':modelo', $vehiculo->getModelo());
                $stmt->bindValue(':matricula', $vehiculo->getMatricula());
                $stmt->bindValue(':precioDia', $vehiculo->getPrecioDia());
                $stmt->bindValue(':cilindrada', $vehiculo->getCilindrada());
                $stmt->bindValue(':incluyeCasco', $vehiculo->getIncluyeCasco());
            }
            // Ejecutamos
            return $stmt->execute();

        } catch (PDOException $e) {
            //código que quiera para mostrar
            return false;
        }
    }

    public function buscar($id)
    {
        $sql = "SELECT * FROM flotaVehiculos WHERE id=$id";
        $stmt = $this->conn->query($sql);

        while ($value = $stmt->fetch(PDO::FETCH_ASSOC)) {
            if ($value['tipoVehiculo'] == "Coche") {
                $vehiculo = new Coche($value['marca'], $value['modelo'], $value['matricula'], $value['precioDia'], $value['numeroPuertas'], $value['tipoCombustible'], $value['id']);
            } else {
                $vehiculo = new Motocicleta($value['marca'], $value['modelo'], $value['matricula'], $value['precioDia'], $value['cilindrada'], $value['incluyeCasco'], $value['id']);
            }
            return $vehiculo;
        }
    }

    public function actualizar($vehiculo)
    {
        try {
            if ($vehiculo instanceof Coche) {
                $sql = "UPDATE flotaVehiculos SET tipoVehiculo=:tipoVehiculo, marca=:marca, modelo=:modelo, matricula=:matricula, precioDia=:precioDia, numeroPuertas=:numeroPuertas, tipoCombustible=:tipoCombustible WHERE id = :id";
                $stmt = $this->conn->prepare($sql);
                $stmt->bindValue(':id', $vehiculo->getId());
                $stmt->bindValue(':tipoVehiculo', "Coche");
                $stmt->bindValue(':marca', $vehiculo->getMarca());
                $stmt->bindValue(':modelo', $vehiculo->getModelo());
                $stmt->bindValue(':matricula', $vehiculo->getMatricula());
                $stmt->bindValue(':precioDia', $vehiculo->getPrecioDia());
                $stmt->bindValue(':numeroPuertas', $vehiculo->getNumeroPuertas());
                $stmt->bindValue(':tipoCombustible', $vehiculo->getTipoCombustible());
            } else {
                $sql = "UPDATE flotaVehiculos SET tipoVehiculo=:tipoVehiculo, marca=:marca, modelo=:modelo, matricula=:matricula, precioDia=:precioDia, cilindrada=:cilindrada, incluyeCasco=:incluyeCasco WHERE id = :id";
                $stmt = $this->conn->prepare($sql);
                $stmt->bindValue(':id', $vehiculo->getId());
                $stmt->bindValue(':tipoVehiculo', "Coche");
                $stmt->bindValue(':marca', $vehiculo->getMarca());
                $stmt->bindValue(':modelo', $vehiculo->getModelo());
                $stmt->bindValue(':matricula', $vehiculo->getMatricula());
                $stmt->bindValue(':precioDia', $vehiculo->getPrecioDia());
                $stmt->bindValue(':cilindrada', $vehiculo->getCilindrada());
                $stmt->bindValue(':incluyeCasco', $vehiculo->getIncluyeCasco());
            }
            // Ejecutamos
            return $stmt->execute();

        } catch (PDOException $e) {
            die("Error de la base de datos al actualizar: " . $e->getMessage());
        }
    }

    public function eliminar($id)
    {
        $sql = "DELETE FROM flotaVehiculos WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }
    // operaciones de gestión de usuarios
    public function registrarUsuario(Usuario $usuario)
    {
        try {
            $sql = "INSERT INTO Usuario (email, password) VALUES (:email, :password)";
            $stmt = $this->conn->prepare($sql);

            // Usamos los getters del objeto
            $stmt->bindValue(':email', $usuario->getEmail());
            $stmt->bindValue(':password', $usuario->getPassword());

            return $stmt->execute();

        } catch (PDOException $e) {
            echo $e->getMessage() . $e->getCode();
        }
    }
    public function buscarUsuarioPorEmail($email)
    {
        $sql = "SELECT * FROM Usuario WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':email', $email);
        $stmt->execute();

        $value = $stmt->fetch(PDO::FETCH_ASSOC);

        // Si encontró algo, creamos y devolvemos el objeto Usuario
        if ($value) {
            return new Usuario($value['email'], $value['password'], $value['id']);
        }
        // Si no existe, devolvemos false o null
        return false;
    }
}
