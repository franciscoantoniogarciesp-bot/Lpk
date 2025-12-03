<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket De Compra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .ticket-header, .ticket-footer {
            text-align: center;
            margin-bottom: 20px;
        }
        .ticket-header h2 {
            font-size: 2em;
            margin-bottom: 10px;
        }
        .ticket-footer h4 {
            font-size: 1.2em;
        }
        .table td, .table th {
            text-align: center;
        }
    </style>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">
        <!-- Header del ticket -->
        <div class="ticket-header">
            <h2>🧾 Ticket de Compra</h2>
            <a href="Carrito.php" class="btn btn-secondary mb-3">← Volver</a>
        </div>

        <?php
        session_start(); // Iniciar sesión para usar $_SESSION

        // Verificar si hay productos en la sesión
        if (isset($_SESSION['productos_seleccionados']) && !empty($_SESSION['productos_seleccionados'])) {

            // Recuperar los productos seleccionados de la sesión
            $productos_seleccionados = $_SESSION['productos_seleccionados'];

            // Datos del ticket
            $fecha = date('Y-m-d');
            $hora = date('H:i:s');
            $direccion = "Av Lopez Portillo, Ecatepec De Morelos, MX";
            $Sucursal = "Papelería LA GUERA";

            echo "<div class='ticket-details'>";
            echo "<h4>Fecha: $fecha</h4>";
            echo "<h5>Hora: $hora</h5>";
            echo "<h4>Sucursal: $Sucursal</h4>";
            echo "<h5>Dirección: $direccion</h5>";

            // Tabla con los productos del ticket
            echo '<table class="table table-bordered mt-4">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Opción</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>';

            $total = 0;

            // Mostrar los productos en el ticket
            foreach ($productos_seleccionados as $producto) {
                echo "<tr>
                        <td>{$producto['nombre']}</td>
                        <td>{$producto['cantidad']}</td>
                        <td>{$producto['opcion']}</td>
                        <td>$ {$producto['subtotal']} MXN</td>
                    </tr>";
                $total += $producto['subtotal'];
            }

            echo "</tbody></table>";

            // Mostrar el total
            echo "<h4 class='mt-3'>💰 Total a pagar: <strong>$$total MXN</strong></h4>";
            echo "</div>";

        } else {
            // Si no hay productos en el ticket
            echo '<div class="alert alert-warning">⚠ No hay productos en el ticket.</div>';
        }
        ?>

        <!-- Footer del ticket -->
        <div class="ticket-footer">
            <h4>Gracias por tu compra en Papelería LA GUERA</h4>
        </div>
    </div>
</div>

</body>
</html>
