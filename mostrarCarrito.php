<?php

include 'global/config.php';

include 'carrito.php';

include 'templates/cabecera.php';

echo '<script>';
echo 'console.log("========== SESIÓN CARRITO ==========");';
echo 'console.log("CARRITO COMPLETO:", ' . json_encode($_SESSION['CARRITO'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . ');';
if (!empty($_SESSION['CARRITO'])) {
    echo 'console.log("CANTIDAD DE PRODUCTOS:", ' . count($_SESSION['CARRITO']) . ');';
    echo 'console.log("PRIMER PRODUCTO:", ' . json_encode($_SESSION['CARRITO'][0], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . ');';
    echo 'console.log("CAMPOS DISPONIBLES:", Object.keys(' . json_encode($_SESSION['CARRITO'][0]) . '));';
    echo 'console.log("=====================================");';
}
echo '</script>';
?>

<br />

<h3>Lista de Cabecera</h3>



<!-- Verifica Si esta Vacio--->

<?php

if (!empty($_SESSION['CARRITO'])) {

?>



    <table class="table table-bordered">

        <tbody>

            <tr>

                <th width="40%">Descripcion</th>

                <th width="15%" class="text-center">Cantidad</th>

                <th width="20%" class="text-center">Precio</th>

                <th width="20%" class="text-center">Total</th>

                <th width="50%" style="visibility: hidden">--</th>

            </tr>



            <?php $precio = 0; ?>

            <?php $total = 0; ?>

            <?php foreach ($_SESSION['CARRITO'] as $indice => $producto) { ?>

                <tr class="table table-striped">

                    <td width="40%"> <?php echo $producto['NOMBRE']; ?> </td>

                    <td width="15%" class="text-center">1</td>

                    <td width="20%" class="text-center"><?php echo $producto['PRECIO']; ?>Bs.</td>

                    <td width="20%" class="text-center"><?php echo $producto['PESO']; ?></td>

                    <td width="5%">

                        <form action="" method="post">

                            <input type="hidden" name="id" id="id" value="<?php echo openssl_encrypt($producto['ID'], COD, KEY); ?>">

                            <button class="btn btn-danger"

                                name="btnAccion"

                                value="Eliminar"

                                type="submit">Eliminar</button>

                        </form>

                    </td>

                </tr>



                <?php $precio = $precio + $producto['PRECIO']; ?>

                <?php $total = $total + $producto['PESO']; ?>

            <?php } ?>



            <tr>

                <td colspan="2" align="right">
                    <h3>Total</h3>
                </td>

                <td align="right">
                    <h3><?php echo number_format($precio); ?>Bs.</h3>
                </td>

                <td align="right">
                    <h3><?php echo number_format($total, 2); ?>GB</h3>
                </td>

                <td style="visibility: hidden">--</td>

            </tr>



            <tr>

                <td colspan="5">

                    <form action="pagar.php" method="post">

                        <div class="alert alert-info">

                            <div class="form-group">

                                <label for="my-input">Correo de Contacto</label>

                                <input id="email" name="email" class="form-control" type="email" placeholder="Tú correo por favor - example@domain.com" required>

                            </div>

                            <small id="emailHelp" class="form-text text-muted">Los productos se enviaran al correo</small>

                        </div>

                        <button class="btn btn-primary btn-lg btn-block" type="submit" name="btnAccion" value="proceder">Proceder</button>

                    </form>

                </td>

            </tr>



        </tbody>

    </table>



<?php

} else {

?>

    <div class="alert alert-success">

        No hay juegos en su lista...

    </div>

<?php

}

?>



<?php

include 'templates/pie.php';

?>