<?php
session_start();

// Validar que venga del formulario
if (!isset($_POST['pedido']) || !isset($_POST['metodo'])) {
    header("Location: pagar.php");
    exit();
}

include 'global/config.php';
include 'global/conexion.php';

// Obtener datos del formulario
$numeroPedido = htmlspecialchars($_POST['pedido']);
$email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
$totalPrecio = floatval($_POST['total']);
$cantidadJuegos = intval($_POST['cantidad_juegos']);
$metodo = htmlspecialchars($_POST['metodo']);

// Mapear métodos de pago
$metodoPago = [
    'tarjeta' => 'Tarjeta de Crédito/Débito',
    'paypal' => 'PayPal',
    'transferencia' => 'Transferencia Bancaria',
    'qr' => 'QR Code / Tigo Money'
];

$nombreMetodo = $metodoPago[$metodo] ?? 'Desconocido';

// Información adicional según el método
$infoMetodo = '';
if ($metodo === 'tarjeta') {
    $titular = htmlspecialchars($_POST['titular'] ?? '');
    $tarjeta = htmlspecialchars($_POST['numero_tarjeta'] ?? '');
    $ultimos4 = substr($tarjeta, -4);
    $infoMetodo = $titular . ' | **** **** **** ' . $ultimos4;
} elseif ($metodo === 'transferencia') {
    $infoMetodo = 'Se enviarán los datos bancarios al correo';
} elseif ($metodo === 'qr') {
    $infoMetodo = 'Pago procesado vía QR';
} elseif ($metodo === 'paypal') {
    $infoMetodo = 'Cuenta PayPal verificada';
}

// Guardar el pedido en base de datos (opcional - comentar si no tienes las tablas)
/*
try {
    $sql = "INSERT INTO pedidos (numero_pedido, email, total_precio, cantidad_juegos, metodo_pago, estado, fecha_pedido) 
            VALUES (:numero, :email, :precio, :cantidad, :metodo, 'completado', NOW())";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':numero' => $numeroPedido,
        ':email' => $email,
        ':precio' => $totalPrecio,
        ':cantidad' => $cantidadJuegos,
        ':metodo' => $nombreMetodo
    ]);
    
    $pedidoId = $pdo->lastInsertId();
    
    // Guardar detalle de productos
    $sqlDetalle = "INSERT INTO pedido_detalle (pedido_id, nombre, peso, precio) 
                   VALUES (:pedido_id, :nombre, :peso, :precio)";
    $stmtDetalle = $pdo->prepare($sqlDetalle);
    
    foreach($_SESSION['CARRITO'] as $producto) {
        $stmtDetalle->execute([
            ':pedido_id' => $pedidoId,
            ':nombre' => $producto['NOMBRE'],
            ':peso' => $producto['PESO'],
            ':precio' => $producto['PRECIO']
        ]);
    }
    
} catch (PDOException $e) {
    error_log("Error al guardar pedido: " . $e->getMessage());
}
*/

// Calcular totales
$pesoTotal = array_sum(array_column($_SESSION['CARRITO'], 'PESO'));

include 'templates/cabecera.php';
?>

<!-- Estilos para impresión -->
<style>
    @media print {
        .no-print {
            display: none !important;
        }
        .print-area {
            width: 100%;
            margin: 0;
            padding: 20px;
        }
        body {
            background: white;
        }
        .card {
            border: 1px solid #ddd !important;
            page-break-inside: avoid;
        }
        .jumbotron {
            background: white !important;
            color: black !important;
            border: 2px solid #28a745;
        }
    }
    
    .comprobante-header {
        border-bottom: 3px solid #333;
        padding-bottom: 15px;
        margin-bottom: 20px;
    }
    
    .ticket-style {
        font-family: 'Courier New', monospace;
        background: #f8f9fa;
        padding: 20px;
        border: 2px dashed #333;
        max-width: 600px;
        margin: 20px auto;
    }
</style>

<br>

<!-- Mensaje de Éxito -->
<div class="jumbotron text-center bg-success text-white no-print">
    <h1 class="display-3">
        <i class="fas fa-check-circle"></i> ¡Pago Completado!
    </h1>
    <p class="lead">Tu pedido ha sido procesado exitosamente</p>
    <hr class="my-4 bg-white">
    <p class="mb-0">Número de pedido: <strong><?php echo $numeroPedido; ?></strong></p>
</div>

<!-- Área de impresión -->
<div class="print-area">
    
    <!-- Encabezado del Comprobante -->
    <div class="comprobante-header text-center mb-4">
        <h2><strong>NX GAMES - TIENDA ONLINE</strong></h2>
        <p class="lead mb-0">Nintendo Switch Games</p>
        <small class="text-muted">Comprobante de Compra</small>
    </div>

    <div class="row mt-4">
        <!-- Información del Pedido -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-file-invoice"></i> Detalles del Pedido</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless table-sm">
                        <tr>
                            <td><strong>Número de Pedido:</strong></td>
                            <td class="text-right">
                                <span class="badge badge-info"><?php echo $numeroPedido; ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Fecha:</strong></td>
                            <td class="text-right"><?php echo date('d/m/Y H:i'); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Correo:</strong></td>
                            <td class="text-right text-muted"><?php echo htmlspecialchars($email); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Método de Pago:</strong></td>
                            <td class="text-right"><?php echo $nombreMetodo; ?></td>
                        </tr>
                        <?php if (!empty($infoMetodo)) { ?>
                        <tr>
                            <td colspan="2" class="text-right">
                                <small class="text-muted"><?php echo $infoMetodo; ?></small>
                            </td>
                        </tr>
                        <?php } ?>
                    </table>
                </div>
            </div>
        </div>

        <!-- Resumen Financiero -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-calculator"></i> Resumen Financiero</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless table-sm">
                        <tr>
                            <td><strong>Cantidad de Juegos:</strong></td>
                            <td class="text-right">
                                <span class="badge badge-primary"><?php echo $cantidadJuegos; ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Peso Total:</strong></td>
                            <td class="text-right">
                                <span class="badge badge-secondary"><?php echo number_format($pesoTotal, 2); ?> GB</span>
                            </td>
                        </tr>
                        <tr class="border-top">
                            <td><h5><strong>TOTAL PAGADO:</strong></h5></td>
                            <td class="text-right">
                                <h5 class="text-success">
                                    <strong><?php echo number_format($totalPrecio, 2); ?> Bs.</strong>
                                </h5>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Detalle de Productos -->
    <div class="card mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0"><i class="fas fa-gamepad"></i> Juegos Adquiridos</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover table-sm">
                    <thead class="thead-dark">
                        <tr>
                            <th width="5%">#</th>
                            <th width="45%">Juego</th>
                            <th class="text-center" width="15%">Peso</th>
                            <th class="text-center" width="15%">Precio</th>
                            <th class="text-center no-print" width="20%">Portada</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $contador = 1;
                        foreach($_SESSION['CARRITO'] as $producto) { 
                            $imagenUrl = "https://" . $producto['LINK'] . "." . $producto['IMG'];
                        ?>
                        <tr>
                            <td class="text-center"><?php echo $contador++; ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($producto['NOMBRE']); ?></strong>
                            </td>
                            <td class="text-center"><?php echo number_format($producto['PESO'], 2); ?> GB</td>
                            <td class="text-center"><?php echo number_format($producto['PRECIO'], 2); ?> Bs.</td>
                            <td class="text-center no-print">
                                <img src="<?php echo htmlspecialchars($imagenUrl); ?>" 
                                     alt="<?php echo htmlspecialchars($producto['NOMBRE']); ?>"
                                     class="img-thumbnail"
                                     style="max-width: 50px; max-height: 50px;"
                                     onerror="this.src='https://via.placeholder.com/50x50?text=No+Image'">
                            </td>
                        </tr>
                        <?php } ?>
                        <tr class="table-info font-weight-bold">
                            <td colspan="2" class="text-right"><strong>TOTALES</strong></td>
                            <td class="text-center"><strong><?php echo number_format($pesoTotal, 2); ?> GB</strong></td>
                            <td class="text-center"><strong><?php echo number_format($totalPrecio, 2); ?> Bs.</strong></td>
                            <td class="no-print"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Ticket Estilo Recibo -->
    <div class="ticket-style d-none d-print-block">
        <div class="text-center mb-3">
            <h4>═══════════════════════════</h4>
            <h5>NX GAMES</h5>
            <small>Nintendo Switch Games Store</small>
            <h4>═══════════════════════════</h4>
        </div>
        
        <p><strong>PEDIDO:</strong> <?php echo $numeroPedido; ?></p>
        <p><strong>FECHA:</strong> <?php echo date('d/m/Y H:i'); ?></p>
        <p><strong>EMAIL:</strong> <?php echo htmlspecialchars($email); ?></p>
        <p><strong>PAGO:</strong> <?php echo $nombreMetodo; ?></p>
        
        <hr style="border-top: 1px dashed #333;">
        
        <p><strong>PRODUCTOS ADQUIRIDOS:</strong></p>
        <?php foreach($_SESSION['CARRITO'] as $producto) { ?>
        <div class="mb-2">
            <p class="mb-0"><?php echo htmlspecialchars($producto['NOMBRE']); ?></p>
            <p class="mb-0">
                Peso: <?php echo number_format($producto['PESO'], 2); ?> GB | 
                <?php echo number_format($producto['PRECIO'], 2); ?> Bs.
            </p>
        </div>
        <?php } ?>
        
        <hr style="border-top: 1px dashed #333;">
        
        <p class="text-right mb-0">
            <strong>TOTAL: <?php echo number_format($totalPrecio, 2); ?> Bs.</strong>
        </p>
        
        <div class="text-center mt-3">
            <small>¡Gracias por tu compra!</small><br>
            <small>Los enlaces se enviarán a tu correo</small>
        </div>
    </div>

    <!-- Instrucciones -->
    <div class="card mb-4 border-info no-print">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0"><i class="fas fa-tasks"></i> Próximos Pasos</h5>
        </div>
        <div class="card-body">
            <ol class="mb-0">
                <li class="mb-3">
                    <strong>✉️ Revisa tu correo electrónico</strong><br>
                    <small class="text-muted">Hemos enviado la confirmación y los detalles de descarga a <?php echo htmlspecialchars($email); ?></small>
                </li>
                <li class="mb-3">
                    <strong>⏱️ Espera 24 horas</strong><br>
                    <small class="text-muted">Los enlaces de descarga estarán disponibles en las próximas 24 horas</small>
                </li>
                <li class="mb-3">
                    <strong>📥 Descarga tus juegos</strong><br>
                    <small class="text-muted">Descarga los archivos desde los enlaces enviados a tu correo</small>
                </li>
                <li>
                    <strong>🎮 Instala en tu Nintendo Switch</strong><br>
                    <small class="text-muted">Sigue las instrucciones para instalar los juegos en tu consola</small>
                </li>
            </ol>
        </div>
    </div>

    <!-- Información de Soporte -->
    <div class="alert alert-warning no-print">
        <h6 class="alert-heading">
            <i class="fas fa-life-ring"></i> ¿Necesitas ayuda?
        </h6>
        <p class="mb-0">
            Si tienes algún problema con tu pedido, contacta a nuestro soporte técnico:<br>
            <strong>Email:</strong> soporte@nxgames.com | <strong>WhatsApp:</strong> +591 79512075
        </p>
    </div>

</div>

<!-- Botones de Acción -->
<div class="row mb-5 no-print">
    <div class="col-md-4">
        <button onclick="window.print();" class="btn btn-danger btn-lg btn-block">
            <i class="fas fa-print"></i> Imprimir / Guardar PDF
        </button>
    </div>
    <div class="col-md-4">
        <button onclick="enviarEmail();" class="btn btn-info btn-lg btn-block">
            <i class="fas fa-envelope"></i> Reenviar al Email
        </button>
    </div>
    <div class="col-md-4">
        <a href="index.php" class="btn btn-primary btn-lg btn-block">
            <i class="fas fa-home"></i> Volver al Inicio
        </a>
    </div>
</div>

<!-- Script para funcionalidades -->
<script>
function enviarEmail() {
    alert('Se ha reenviado la confirmación a <?php echo htmlspecialchars($email); ?>');
    // Aquí podrías hacer una llamada AJAX para reenviar el email
}

// Guardar como PDF usando el diálogo de impresión del navegador
function guardarPDF() {
    window.print();
}
</script>

<?php 
// Guardar información del pedido antes de limpiar
$pedidoInfo = [
    'numero' => $numeroPedido,
    'email' => $email,
    'fecha' => date('Y-m-d H:i:s'),
    'productos' => $_SESSION['CARRITO']
];

// Limpiar el carrito después del pago
unset($_SESSION['CARRITO']);

include 'templates/pie.php';
?>