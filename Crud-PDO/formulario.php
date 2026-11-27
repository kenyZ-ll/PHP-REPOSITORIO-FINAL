<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD DE PRODUCTOS</title>
    <link href="web/default.css" rel="stylesheet" type="text/css" />
</head>
<body>
<div id="container">
    <div id="header">
        <h1>GESTIÓN DE PRODUCTOS versión 1.0 + BD (PDO)</h1>
    </div>
    <div id="content">
        <?php if (!empty($errores)): ?>
            <div class="error">
                <?php foreach ($errores as $e): ?><p><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($prod === false): ?>
            <p class="error">El producto no existe.</p>
            <form method="POST"><input type="submit" name="orden" value="Volver"></form>
        <?php else: ?>
        <form method="POST">
            <table>
                <tr>
                    <td><label for="codigo">Código</label></td>
                    <td><input type="text" id="codigo" name="codigo" maxlength="4"
                               value="<?= htmlspecialchars($prod->codigo) ?>"
                               <?= ($orden != "Nuevo") ? "readonly" : "autofocus" ?>></td>
                </tr>
                <tr>
                    <td><label for="nombre">Nombre</label></td>
                    <td><input type="text" id="nombre" name="nombre" maxlength="30"
                               value="<?= htmlspecialchars($prod->nombre) ?>"
                               <?= ($orden == "Detalles") ? "readonly" : "" ?>></td>
                </tr>
                <tr>
                    <td><label for="stock">Stock</label></td>
                    <td><input type="number" id="stock" name="stock" min="0" max="99999"
                               value="<?= htmlspecialchars($prod->stock) ?>"
                               <?= ($orden == "Detalles") ? "readonly" : "" ?>></td>
                </tr>
                <tr>
                    <td><label for="stock_min">Stock mínimo</label></td>
                    <td><input type="number" id="stock_min" name="stock_min" min="0" max="99999"
                               value="<?= htmlspecialchars($prod->stock_min) ?>"
                               <?= ($orden == "Detalles") ? "readonly" : "" ?>></td>
                </tr>
                <tr>
                    <td><label for="precio">Precio (€)</label></td>
                    <td><input type="number" id="precio" name="precio" min="0" step="0.01"
                               value="<?= htmlspecialchars($prod->precio) ?>"
                               <?= ($orden == "Detalles") ? "readonly" : "" ?>></td>
                </tr>
            </table>

            <div class="botones">
                <?php if ($orden != "Detalles"): ?>
                    <input type="submit" name="orden" value="<?= $orden ?>">
                <?php endif; ?>
                <input type="submit" name="orden" value="Volver">
            </div>
        </form>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
<?php exit(); ?>
