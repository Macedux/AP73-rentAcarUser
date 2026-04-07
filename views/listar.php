<!DOCTYPE html>
<html>

<head>
    <title>Vehículos</title>
</head>

<body>
    <h1>Flota de Vehículos</h1>
    <div style="background-color: #f0f0f0; padding: 10px; margin-bottom: 20px;">
        <?php if (isset($_SESSION['usuario_id'])): ?>
            Bienvenido, <b><?= $_SESSION['usuarioEmail'] ?></b> |
            <a href="index.php?accion=logout">Cerrar Sesión</a>
        <?php else: ?>
            <a href="index.php?accion=login">Iniciar Sesión</a> |
            <a href="index.php?accion=alta">Registrarse</a>
        <?php endif; ?>
    </div>
    <a href="index.php?accion=crear">Agregar Vehículo</a>


    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Tipo</th>
            <th>Marca</th>
            <th>Modelo</th>
            <th>Matrícula</th>
            <th>Precio/día</th>
            <th>Número de puertas</th>
            <th>Tipo de combustible</th>
            <th>Cilindrada</th>
            <th>Incluye Casco</th>
            <?php if (isset($_SESSION['usuario_id'])): ?>
                <th>Acciones</th>
            <?php endif; ?>

        </tr>

        <?php foreach ($vehiculos as $p): ?>
            <tr>
                <td><?= $p->getId() ?></td>
                <td><?= ($p instanceof Coche) ? "Coche" : "Motocicleta"; ?></td>
                <td><?= $p->getMarca() ?></td>
                <td><?= $p->getModelo() ?></td>
                <td><?= $p->getMatricula() ?></td>
                <td><?= $p->getPrecioDia() ?></td>
                <td><?= ($p instanceof Coche) ? $p->getNumeroPuertas() : "--"; ?></td>
                <td><?= ($p instanceof Coche) ? $p->getTipoCombustible() : "--"; ?></td>
                <td><?= ($p instanceof Motocicleta) ? $p->getCilindrada() : "--"; ?></td>
                <td><?= ($p instanceof Motocicleta) ? $p->getIncluyeCasco() : "--"; ?></td>
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <td>

                        <a href="index.php?accion=editar&id=<?= $p->getId() ?>">Editar</a>
                        |
                        <a href="index.php?accion=eliminar&id=<?= $p->getId() ?>">Eliminar</a>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>

    </table>
</body>

</html>