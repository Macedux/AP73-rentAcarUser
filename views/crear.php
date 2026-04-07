<!DOCTYPE html>
<html>
<head>
    <title>Crear Vehículo</title>
</head>
<body>
    <h1>Crear Vehículo</h1>

    <form method="POST">
        Tipo:<br>
        <select name="tipo" required>
            <option value="Coche">Coche</option>
            <option value="Motocicleta">Motocicleta</option>
        </select><br><br>

        Marca:<br>
        <input type="text" name="marca" required><br><br>

        Modelo:<br>
        <input type="text" name="modelo" required><br><br>

        Matrícula:<br>
        <input type="text" name="matricula" required><br><br>

        Precio/día:<br>
        <input type="number" name="precioDia" required><br><br>

        Número de puertas:<br>
        <input type="number" name="numeroPuertas"><br><br>

        Tipo de Combustible:<br>
        <input type="text" name="tipoCombustible"><br><br>

        Cilindrada:<br>
        <input type="number" name="cilindrada"><br><br>

        Incluye Casco:<br>
        <select name="incluyeCasco">
            <option value="null">-</option>
            <option value="1">Sí</option>
            <option value="0">No</option>
        </select><br><br>

        <button type="submit">Guardar</button>
    </form>

    <br>
    <a href="index.php">Volver</a>
</body>
</html>