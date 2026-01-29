<?php 

    include 'global/config.php';

    include 'global/conexion.php';

    include 'carrito.php';

    include 'templates/cabecera.php';

?>



        <br>

        <?php 

            if ($mensaje!="") {?>

                <div class="alert alert-success">

                    <?php echo $mensaje?>

                    <a href="mostrarCarrito.php" class="badge badge-success">Ver Lista</a>

                </div>            

            

        <?php }?>

        <div class="row">

            <!------Consulta-MYSQL------>

                <?php

                    $sentencia=$pdo->prepare("SELECT *,ROUND((peso+upd),2)pesototal, 10 as precio  FROM `nx` ORDER BY `nombre`");

                    $sentencia->execute();

                    $listaProductos=$sentencia->fetchAll(PDO::FETCH_ASSOC);

                    //print_r($listaProductos);

                ?>

            <!----Fin-Consulta-MYSQL---->



            <!--------Listar-Productos-PHP--------------->

            <?php foreach($listaProductos as $producto){?>

                <!-----------------------Producto------------------------>

                    <div class="col-xs-6 col-md-3">

                        <div class="card">

                            <img



                                title="<?php echo $producto['nombre'];?>" 

                                alt="<?php echo $producto['nombre'];?>"

                                class="card-img-top img-fluid rounded" 

                                src="https://<?php echo $producto['link'];?>.<?php echo $producto['img'];?>"

                                

                                data-toggle="popover"

                                data-trigger="hover"

                                data-content="Descripción muy pronto"



                            >

                            <div class="card-body">

                                <span><center><?php echo $producto['nombre'];?></center></span>

                                <h5 class="card-title">

                                    <?php if($producto['pesototal']>=1){

							            echo $producto['pesototal']; echo ' GB'; 

						                }else{

							                $mb=$producto['pesototal']*1000;

							                echo $mb; echo ' MB';

                                        } ?>

                                </h5>

                                <!-- <p class="card-text"><a href="https://ec.nintendo.com/apps/<?php echo $producto['title_id'];?>/US">Descripcion</a></p> -->

                                

                                <form action="" method="post">

                                    <input type="hidden" name="id" id="id"            value="<?php echo openssl_encrypt($producto['title_id'],COD,KEY);?>">

                                    <input type="hidden" name="nombre" id="nombre"    value="<?php echo openssl_encrypt($producto['nombre'],COD,KEY);?>">

                                    <input type="hidden" name="peso" id="peso"        value="<?php echo openssl_encrypt($producto['pesototal'],COD,KEY);?>">

                                    <input type="hidden" name="precio" id="precio" value="<?php echo openssl_encrypt($producto['precio'],COD,KEY);?>">

                                    <input type="hidden" name="link" id="link" value="<?php echo openssl_encrypt($producto['link'],COD,KEY);?>">

                                    <input type="hidden" name="img" id="img" value="<?php echo openssl_encrypt($producto['img'],COD,KEY);?>">

                                    <button class="btn btn-primary" name="btnAccion" value="Agregar" type="submit">

                                        Agregar a tu lista

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                <!---------------------Fin-Producto---------------------->

            <?php 

                }

            ?>        

        </div>



    </div>



    <script>

        $(function () {

            $('[data-toggle="popover"]').popover()

        });

    </script>





<?php 

    include 'templates/pie.php';

?>