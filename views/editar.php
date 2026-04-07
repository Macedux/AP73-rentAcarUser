<!DOCTYPE html>
<html>
<head>
    <title>Editar Vehículo</title>
</head>
<body>
    <h1>Editar Vehículo</h1>

    <form method="POST">
        Marca:<br>
        <input type="text" name="marca" value="<?= $vehiculo->getMarca() ?>" required><br><br>

        Modelo:<br>
        <input type="text" name="modelo" value="<?= $vehiculo->getModelo() ?>" required><br><br>

        Matrícula:<br>
        <input type="text" name="matricula" value="<?= $vehiculo->getMatricula() ?>" required><br><br>

        Precio por día (€):<br>
        <input type="number" step="0.01" name="precioDia" value="<?= $vehiculo->getPrecioDia() ?>" required><br><br>

        <?php if ($vehiculo instanceof Coche): ?>
            Número de Puertas:<br>
            <input type="number" name="numeroPuertas" value="<?= $vehiculo->getNumeroPuertas() ?>" required><br><br>

            Tipo de Combustible:<br>
            <input type="text" name="tipoCombustible" value="<?= $vehiculo->getTipoCombustible() ?>" required><br><br>
        <?php endif; ?>

        <?php if ($vehiculo instanceof Motocicleta): ?>
            Cilindrada (cc):<br>
            <input type="number" name="cilindrada" value="<?= $vehiculo->getCilindrada() ?>" required><br><br>

            Incluye Casco:<br>
            <select name="incluyeCasco" required>
                <option value="0" <?= ($vehiculo->getIncluyeCasco() == 0) ? 'selected' : '' ?>>No</option>
                <option value="1" <?= ($vehiculo->getIncluyeCasco() == 1) ? 'selected' : '' ?>>Sí</option>
            </select><br><br>
        <?php endif; ?>

        <button type="submit">Actualizar Vehículo</button>
    </form>

    <br>
    <a href="index.php">Volver al listado</a>
</body>
</html>