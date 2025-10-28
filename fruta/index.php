<?php
session_start();

// Manejo de la sesión con dos valores
// 'cliente' => nombre del cliente
// 'pedidos' => array asociativo fruta => cantidad


// Nuevo cliente: anoto en la sesión su nombre y creo su tabla de pedidos vacía
if (isset($_GET['cliente'])) {
    $_SESSION['cliente'] = $_GET['cliente']; //GUARDAMOS EN SESION
    $_SESSION['pedidos'] = []; //ARRAY VACIO para que guarde los alimentos
}

// No hay definido un cliente todavía en la session 
if (!isset($_SESSION['cliente'])) {
    require_once 'bienvenida.php';
    exit(); //DETENER LA EJECUCION
}
function htmlTablaPedidos(): string
{
    $msg = "";

    if(!empty($_SESSION['pedidos'])){
        $msg .= "<table>";
        $msg .= "<tr><th>Fruta</th><th>Cantidad</th></tr>";

        foreach ($_SESSION['pedidos'] as $fruta => $cantidad ){
            $msg .= "<tr>";
            $msg .= "<td>" . htmlspecialchars($fruta) . "</td>";
            $msg .= "<td>" . htmlspecialchars($cantidad) . "</td>";
            $msg .= "</tr>";
        }

        $msg.= "</table>";

 }else {
    $msg = "<p>No hay productos en el pedido</p>";
 }

    return $msg;
}
 


// Proceso las acciones 
if (isset($_POST["accion"])) {

switch ($_POST["accion"]) {
     case " Anotar ":
        // Actualizo la tabla de pedidos en la sesión
        if (isset($_POST['fruta']) && isset($_POST['cantidad'])){
            $fruta = $_POST['fruta'];
            $cantidad = (int)$_POST['cantidad'];


            //vale si existe le guardamos la cantidad por sesion sino la dejamos sin nada 

            if (isset($_SESSION['pedidos'][$fruta])){
                $_SESSION['pedidos'][$fruta] += $cantidad;
            } else {
                $_SESSION['pedidos'][$fruta] = $cantidad;
            }
        }
        break;
    case " Anular ":
        // Vacío la tabla de pedidos en la sesión

        $_SESSION['pedidos'] = [];

        break;
    case " Terminar ":
           // Destruyo la sesión y vuelvo a la página de bienvenida
           $compraRealizada = htmlTablaPedidos(); // revisar ESTO QUE NOS PORRQUE SE PONE BIEN
           require_once 'despedida.php';
           session_destroy();
           exit();
        break;
            

}

$compraRealizada = htmlTablaPedidos();
require_once 'compra.php';

 }
 else {
    
    $compraRealizada = htmlTablaPedidos();
    require_once 'compra.php';
}
// Función axiliar que genera una tabla HTML a partir  la tabla de pedidos
// Almacenada en la sesión
