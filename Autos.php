<?php
// MARCAS Y MODELOS DEFINIDOS EN PHP
$autos = [
    "Toyota" => ["Corolla", "Camry", "Yaris", "Hilux", "RAV4"],
    "Honda"  => ["Civic", "Accord", "CR-V", "HR-V", "Fit"],
    "Lexus"  => ["IS", "ES", "RX", "NX", "GX"],
    "Nissan" => ["Versa", "Sentra", "Altima", "March", "X-Trail"]
];

// Marca seleccionada
$marcaSeleccionada = $_POST['marca'] ?? "";
$modelos = [];

if ($marcaSeleccionada && isset($autos[$marcaSeleccionada])) {
    $modelos = $autos[$marcaSeleccionada];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Marcas y Modelos de Autos</title>
<style>
    body {
        font-family: Arial;
        background: #f4f4f4;
        padding: 40px;
    }
    .contenedor {
        width: 380px;
    }
    img {
        width: 100%;
        border-radius: 10px;
        margin-bottom: 15px;
    }
    form, ul {
        background: white;
        padding: 20px;
        border-radius: 8px;
        margin-top: 15px;
    }
    select, button {
        width: 100%;
        padding: 10px;
        margin-top: 10px;
    }
</style>
</head>
<body>

<div class="contenedor">

    <!-- IMAGEN AGREGADA -->
    <img src="https://tse3.mm.bing.net/th/id/OIP.tkbohYsYXVik4CigIj4gPwHaEK?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Autos">

    <h2>🚗 Selecciona una marca</h2>

    <form method="POST">
        <select name="marca" required>
            <option value="">-- Selecciona una marca --</option>
            <?php foreach ($autos as $marca => $listaModelos): ?>
                <option value="<?= $marca ?>"
                    <?= ($marcaSeleccionada === $marca) ? 'selected' : '' ?>>
                    <?= $marca ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Ver modelos</button>
    </form>

    <?php if (!empty($modelos)): ?>
        <h3>📋 Modelos de <?= htmlspecialchars($marcaSeleccionada) ?></h3>
        <ul>
            <?php foreach ($modelos as $modelo): ?>
                <li><?= htmlspecialchars($modelo) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

</div>

</body>
</html>
