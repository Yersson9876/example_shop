<?php
session_start();

if (!isset($_POST['btnAccion']) || empty($_SESSION['CARRITO'])) {
    header("Location: mostrarCarrito.php");
    exit();
}

include 'global/config.php';
include 'global/conexion.php';
include 'templates/cabecera.php';

$email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
$totalPrecio = array_sum(array_column($_SESSION['CARRITO'], 'PRECIO'));
$totalPeso = array_sum(array_column($_SESSION['CARRITO'], 'PESO'));
$numeroPedido = 'NX-' . date('Ymd') . '-' . rand(1000, 9999);

echo '<script>';
echo 'console.log("CARRITO COMPLETO:", ' . json_encode($_SESSION['CARRITO'], JSON_PRETTY_PRINT) . ');';
if (!empty($_SESSION['CARRITO'])) {
    echo 'console.log("PRIMER PRODUCTO:", ' . json_encode($_SESSION['CARRITO'][0], JSON_PRETTY_PRINT) . ');';
    echo 'console.log("CAMPOS DISPONIBLES:", Object.keys(' . json_encode($_SESSION['CARRITO'][0]) . '));';
}
echo '</script>';
?>

<br>
<h2 class="text-center mb-4">
    <i class="fas fa-money-check-alt"></i> Método de Pago
</h2>

<div class="row">
    <!-- Resumen del Pedido y Productos -->
    <div class="col-md-5">
        <!-- Información de Contacto -->
        <div class="card mb-3">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0"><i class="fas fa-envelope"></i> Información de Contacto</h5>
            </div>
            <div class="card-body">
                <p><strong>Número de Pedido:</strong></p>
                <p class="text-info font-weight-bold"><?php echo $numeroPedido; ?></p>
                <hr>
                <p><strong>Correo Electrónico:</strong></p>
                <p class="text-muted"><?php echo htmlspecialchars($email); ?></p>
            </div>
        </div>

        <!-- Resumen del Pedido -->
        <div class="card mb-3">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-calculator"></i> Resumen del Pedido</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless table-sm">
                    <tr>
                        <td><strong>Cantidad de juegos:</strong></td>
                        <td class="text-right"><?php echo count($_SESSION['CARRITO']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Peso total:</strong></td>
                        <td class="text-right"><?php echo number_format($totalPeso, 2); ?> GB</td>
                    </tr>
                    <tr class="border-top pt-2">
                        <td><h5><strong>TOTAL A PAGAR:</strong></h5></td>
                        <td class="text-right"><h5 class="text-success"><strong><?php echo number_format($totalPrecio, 2); ?> Bs.</strong></h5></td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Juegos Seleccionados con Imágenes -->
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-gamepad"></i> Juegos Seleccionados</h5>
            </div>
            <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                <?php foreach($_SESSION['CARRITO'] as $producto) { 
                    $imagenUrl = "https://" . $producto['LINK'] . "." . $producto['IMG'];
                ?>
                <div class="mb-3 pb-3 border-bottom">
                    <div class="row">
                        <div class="col-4">
                            <img src="<?php echo htmlspecialchars($imagenUrl); ?>" 
                                 alt="<?php echo htmlspecialchars($producto['NOMBRE']); ?>"
                                 class="img-fluid rounded"
                                 onerror="this.src='https://via.placeholder.com/80x80?text=No+Image'">
                        </div>
                        <div class="col-8">
                            <p class="mb-1">
                                <strong><?php echo htmlspecialchars($producto['NOMBRE']); ?></strong>
                            </p>
                            <small class="text-muted d-block">
                                <i class="fas fa-weight"></i> <?php echo number_format($producto['PESO'], 2); ?> GB
                            </small>
                            <small class="text-success font-weight-bold">
                                <?php echo number_format($producto['PRECIO'], 2); ?> Bs.
                            </small>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>

    <!-- Métodos de Pago -->
    <div class="col-md-7">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-credit-card"></i> Selecciona tu método de pago</h5>
            </div>
            <div class="card-body">
                <form action="procesar_pago.php" method="post">
                    <input type="hidden" name="pedido" value="<?php echo $numeroPedido; ?>">
                    <input type="hidden" name="email" value="<?php echo $email; ?>">
                    <input type="hidden" name="total" value="<?php echo $totalPrecio; ?>">
                    <input type="hidden" name="cantidad_juegos" value="<?php echo count($_SESSION['CARRITO']); ?>">

                    <!-- Tarjeta de Crédito -->
                    <div class="card mb-3 border-2">
                        <div class="card-body">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="metodo" id="tarjeta" value="tarjeta" checked>
                                <label class="form-check-label" for="tarjeta" style="cursor: pointer;">
                                    <h5 class="mb-2">
                                        <i class="fas fa-credit-card text-primary"></i> Tarjeta de Crédito/Débito
                                    </h5>
                                    <small class="text-muted">Visa, MasterCard, American Express</small>
                                </label>
                            </div>
                            <!-- Campos de Tarjeta (Ocultos inicialmente) -->
                            <div id="campos-tarjeta" class="mt-3">
                                <div class="form-group">
                                    <label for="titular">Titular de la Tarjeta</label>
                                    <input type="text" class="form-control" id="titular" name="titular" placeholder="Juan Pérez">
                                </div>
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label for="numero-tarjeta">Número de Tarjeta</label>
                                            <input type="text" class="form-control" id="numero-tarjeta" name="numero_tarjeta" placeholder="4532 1234 5678 9010" maxlength="19">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="cvv">CVV</label>
                                            <input type="text" class="form-control" id="cvv" name="cvv" placeholder="123" maxlength="4">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="vencimiento">Vencimiento (MM/AA)</label>
                                            <input type="text" class="form-control" id="vencimiento" name="vencimiento" placeholder="12/25" maxlength="5">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="ci">Cédula de Identidad</label>
                                            <input type="text" class="form-control" id="ci" name="ci" placeholder="1234567">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- PayPal -->
                    <div class="card mb-3 border">
                        <div class="card-body">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="metodo" id="paypal" value="paypal">
                                <label class="form-check-label" for="paypal" style="cursor: pointer;">
                                    <h5 class="mb-2">
                                        <i class="fab fa-paypal text-info"></i> PayPal
                                    </h5>
                                    <small class="text-muted">Paga de forma segura con tu cuenta PayPal</small>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Transferencia Bancaria -->
                    <div class="card mb-3 border">
                        <div class="card-body">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="metodo" id="transferencia" value="transferencia">
                                <label class="form-check-label" for="transferencia" style="cursor: pointer;">
                                    <h5 class="mb-2">
                                        <i class="fas fa-university text-warning"></i> Transferencia Bancaria
                                    </h5>
                                    <small class="text-muted">Recibirás los datos bancarios por correo</small>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- QR Code / Tigo Money -->
                    <div class="card mb-4 border">
                        <div class="card-body">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="metodo" id="qr" value="qr">
                                <label class="form-check-label" for="qr" style="cursor: pointer;">
                                    <h5 class="mb-2">
                                        <i class="fas fa-qrcode text-success"></i> QR Code / Tigo Money
                                    </h5>
                                    <small class="text-muted">Escanea y paga al instante con tu teléfono</small>
                                </label>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg btn-block">
                        <i class="fas fa-lock"></i> Proceder al Pago Seguro
                    </button>
                </form>

                <div class="alert alert-info mt-3 mb-0">
                    <i class="fas fa-shield-alt"></i> <strong>Pago 100% seguro.</strong> 
                    Tus datos están protegidos con encriptación SSL.
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script para mostrar/ocultar campos de tarjeta -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const radios = document.querySelectorAll('input[name="metodo"]');
    const camposTarjeta = document.getElementById('campos-tarjeta');
    
    // Mostrar campos de tarjeta por defecto
    camposTarjeta.style.display = 'block';
    
    radios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.value === 'tarjeta') {
                camposTarjeta.style.display = 'block';
            } else {
                camposTarjeta.style.display = 'none';
            }
        });
    });
});
</script>

<?php include 'templates/pie.php'; ?>