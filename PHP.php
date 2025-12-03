<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de Papelería</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">

        <h2 class="mb-3">Lista de Productos</h2>
        <p>Selecciona los productos y define la cantidad:</p>

        <form action="Carrito.php" method="POST">

            <?php 
            $productos = [
                "cuaderno" => ["Cuaderno A4 100 hojas", 35, "Tamaño"],
                "bloc" => ["Bloc de notas A5", 5, "Tamaño"],
                "azul" => ["Bolígrafo azul", 10, "Color"],
                "negro" => ["Bolígrafo negro", 10, "Color"],
                "lapiz" => ["Lápiz HB", 4, "Tamaño"],
                "goma" => ["Goma de borrar", 3, "Tamaño"],
                "sacapuntas" => ["Sacapuntas", 6, "Tamaño"],
                "marcador" => ["Marcador permanente", 18, "Color"],
                "resaltador" => ["Resaltador amarillo", 15, "Color"],
                "tijeras" => ["Tijeras", 25, "Tamaño"],
                "pegamento" => ["Pegamento en barra", 20, "Tamaño"],
                "cinta" => ["Cinta adhesiva", 8, "Tamaño"],
                "carpeta" => ["Carpeta con anillas", 28, "Tamaño"],
                "hojas" => ["Hojas sueltas A4", 12, "Tamaño"],
                "calculadora" => ["Calculadora de bolsillo", 50, "Tamaño"],
                "tijeras_costura" => ["Tijeras de costura", 22, "Tamaño"],
                "peg_liquido" => ["Pegamento líquido", 18, "Tamaño"],
                "clips" => ["Clips metálicos (paquete)", 7, "Tamaño"],
                "carp_colg" => ["Carpetas colgantes", 30, "Tamaño"],
                "calc_cient" => ["Calculadora científica", 120, "Tamaño"]
            ];

            foreach ($productos as $id => $prod) {
                echo '
                <div class="row mb-2 align-items-center">
                    <div class="col-7">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="productos['.$id.'][sel]" value="1">
                            <label class="form-check-label">'.$prod[0].' — $'.$prod[1].'.00 MXN</label>
                        </div>
                    </div>';

                // Condicional para el tipo de selección extra (Color, Tamaño, etc.)
                if ($prod[2] == "Color") {
                    echo '<div class="col-5">
                            <select name="productos['.$id.'][opcion]" class="form-control">
                                <option value="azul">Azul</option>
                                <option value="negro">Negro</option>
                                <option value="rojo">Rojo</option>
                            </select>
                        </div>';
                } elseif ($prod[2] == "Tamaño") {
                    echo '<div class="col-5">
                            <select name="productos['.$id.'][opcion]" class="form-control">
                                <option value="pequeño">Pequeño</option>
                                <option value="mediano">Mediano</option>
                                <option value="grande">Grande</option>
                            </select>
                        </div>';
                } else {
                    echo '<div class="col-5">
                            <input type="text" name="productos['.$id.'][opcion]" class="form-control" placeholder="Especificar opción">
                        </div>';
                }

                echo '<div class="col-5">
                        <input type="number" name="productos['.$id.'][cantidad]" class="form-control" placeholder="Cantidad" min="1" value="1">
                    </div>
                </div>';
            }
            ?>

            <button class="btn btn-primary mt-3">Agregar al carrito</button>
        </form>
    </div>
</div>

</body>
</html>
