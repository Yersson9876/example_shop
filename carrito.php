<?php

    session_start();

    

    $mensaje="";



    if(isset($_POST['btnAccion'])){

        switch($_POST['btnAccion']){

            case 'Agregar':



                //Desencriptamos datos ID

                if(is_string(openssl_decrypt($_POST['id'],COD,KEY))){

                    $ID=openssl_decrypt($_POST['id'],COD,KEY);

                    $mensaje.="OK ID correcto:".$ID."<br/>";

                }else{

                    $mensaje.="Upss... ID correcto";

                }



                //Desencriptamos datos NOMBRE

                if(is_string(openssl_decrypt($_POST['nombre'],COD,KEY))){

                    $NOMBRE=openssl_decrypt($_POST['nombre'],COD,KEY);

                    $mensaje.="OK Nombre correcto:".$NOMBRE."<br/>";

                }else{

                    $mensaje.="Upss... ID correcto ";

                }



                //Desencriptamos datos PESO

                if(is_numeric(openssl_decrypt($_POST['peso'],COD,KEY))){

                    $PESO=openssl_decrypt($_POST['peso'],COD,KEY);

                    $mensaje.="OK peso correcto:".$PESO."<br/>";

                }else{

                    $mensaje.="Upss... peso correcto ";

                }



                //Desencriptamos datos Precio

                if(is_numeric(openssl_decrypt($_POST['precio'],COD,KEY))){

                    $PRECIO=openssl_decrypt($_POST['precio'],COD,KEY);

                    $mensaje.="OK cantidad correcto:".$PRECIO."<br/>";

                }else{

                    $mensaje.="Upss... cantidad correcto ";

                }

                //Desencriptamos datos LINK

                if(is_string(openssl_decrypt($_POST['link'],COD,KEY))){

                    $LINK=openssl_decrypt($_POST['link'],COD,KEY);

                    $mensaje.="OK link correcto:".$LINK."<br/>";

                }else{
                    $mensaje.="Upss... link correcto ";
                }

                //Desencriptamos datos IMG

                if(is_string(openssl_decrypt($_POST['img'],COD,KEY))){

                    $IMG=openssl_decrypt($_POST['img'],COD,KEY);

                    $mensaje.="OK img correcto:".$IMG."<br/>";
                }else{
                    $mensaje.="Upss... img correcto ";
                }



                 //***Validamos si el carrito esta vacio */

                    if (!isset($_SESSION['CARRITO'])) {

                        $producto=array(

                            'ID'=>$ID,

                            'NOMBRE'=>$NOMBRE,

                            'PESO'=>$PESO,

                            'PRECIO'=>$PRECIO,

                            'LINK'=>$LINK,

                            'IMG'=>$IMG,

                        );

                        $_SESSION['CARRITO'][0]=$producto;

                        $mensaje="El juego ".$NOMBRE." fue agregado";

                    }else{

                        $idProductos=array_column($_SESSION['CARRITO'],"ID");

                        if (in_array($ID,$idProductos)) {

                            echo "<script>alert('".$NOMBRE." ya esta en tu lista');</script>";

                        } else {

                            $numeroProductos=count($_SESSION['CARRITO']);

                            $producto=array(

                                'ID'=>$ID,

                                'NOMBRE'=>$NOMBRE,

                                'PESO'=>$PESO,

                                'PRECIO'=>$PRECIO,

                                'LINK'=>$LINK,

                                'IMG'=>$IMG,

                            );

                            $_SESSION['CARRITO'][$numeroProductos]=$producto;

                            $mensaje="El juego ".$NOMBRE." fue agregado";

                        } 

                    }

                //************************/

                //$mensaje=print_r($_SESSION,true);

                $mensaje="El juego ".$NOMBRE." fue agregado";

            break;



            case "Eliminar":

                    if(is_string(openssl_decrypt($_POST['id'],COD,KEY))){

                        $ID=openssl_decrypt($_POST['id'],COD,KEY);



                        foreach($_SESSION['CARRITO'] as $indice=>$producto){

                            if($producto['ID']==$ID){

                                unset($_SESSION['CARRITO'][$indice]);

                            }   

                        }

                    }else{

                        $mensaje.="Upss... ID incorrecto ".$ID."<br/>";

                    }

            

            break;

        }

    }

?>