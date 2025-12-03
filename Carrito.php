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
            <a href="carrito.php" class="btn btn-secondary mb-3">← Volver</a>
        </div>

    <?php
session_start(); // Iniciar sesión para usar $_SESSION

// Lista de productos disponibles con precios
$productos = [
    "cuaderno" => ["Cuaderno A4 100 hojas", 35],
    "bloc" => ["Bloc de notas A5", 5],
    "azul" => ["Bolígrafo azul", 10],
    "negro" => ["Bolígrafo negro", 10],
    "lapiz" => ["Lápiz HB", 4],
    "goma" => ["Goma de borrar", 3],
    "sacapuntas" => ["Sacapuntas", 6],
    "marcador" => ["Marcador permanente", 18],
    "resaltador" => ["Resaltador amarillo", 15],
    "tijeras" => ["Tijeras", 25],
    "pegamento" => ["Pegamento en barra", 20],
    "cinta" => ["Cinta adhesiva", 8],
    "carpeta" => ["Carpeta con anillas", 28],
    "hojas" => ["Hojas sueltas A4", 12],
    "calculadora" => ["Calculadora de bolsillo", 50],
    "tijeras_costura" => ["Tijeras de costura", 22],
    "peg_liquido" => ["Pegamento líquido", 18],
    "clips" => ["Clips metálicos (paquete)", 7],
    "carp_colg" => ["Carpetas colgantes", 30],
    "calc_cient" => ["Calculadora científica", 120]
];

// Verificar si se enviaron productos desde el formulario
if (isset($_POST['productos']) && !empty($_POST['productos'])) {

    echo "<h4 class='mb-3'>Productos seleccionados:</h4>";
    echo '<form action="" method="POST">';
    echo '<table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Cantidad</th>
                    <th>Opción</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>';

    $total = 0;
    $productos_seleccionados = false;

    // Guardar los productos seleccionados en $_SESSION
    $productos_seleccionados_arr = [];

    foreach ($_POST['productos'] as $id => $data) {
        if (!isset($data['sel'])) continue; // Si no está seleccionado, saltarlo

        $productos_seleccionados = true;

        $nombre = $productos[$id][0];
        $precio = $productos[$id][1];

        // Tomar cantidad (si no viene, usar 1)
        $cantidad = isset($data['cantidad']) ? intval($data['cantidad']) : 1;
        if ($cantidad < 1) $cantidad = 1;

        // Opción seleccionada (si existe)
        $opcion = isset($data['opcion']) ? $data['opcion'] : 'No especificada';

        $subtotal = $precio * $cantidad;
        $total += $subtotal;

        // Guardar el producto seleccionado en el array para la sesión
        $productos_seleccionados_arr[] = [
            'nombre' => $nombre,
            'precio' => $precio,
            'cantidad' => $cantidad,
            'opcion' => $opcion,
            'subtotal' => $subtotal
        ];

        echo "<tr>
                <td>$nombre</td>
                <td>$$precio MXN</td>
                <td>$cantidad</td>
                <td>$opcion</td>
                <td>$$subtotal MXN</td>
            </tr>";
    }

    echo "</tbody></table>";
    echo "<h4 class='mt-3'>💰 Total a pagar: <strong>$$total MXN</strong></h4>";

    // Guardar los productos seleccionados en la sesión
    $_SESSION['productos_seleccionados'] = $productos_seleccionados_arr;

    // Mostrar botón de generar ticket solo si se seleccionaron productos
    if ($productos_seleccionados) {
        echo '<a href="ticket.php" class="btn btn-success mt-3">Generar Ticket</a>';
    }
} else {
    echo '<div class="alert alert-warning">⚠ No seleccionaste ningún producto.</div>';
}
?>

        <div class="ticket-footer">
            <h4>Gracias por tu compra en Papelería LA GUERA</h4>
        </div>
    </div>
</div>

</body>
</html>
