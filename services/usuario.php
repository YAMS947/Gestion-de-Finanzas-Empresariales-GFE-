<?php

    if(!isset($_REQUEST['req'])){
        header("refresh:0; url=../inicio-sesion.php");
        die();
    }

    require_once("../classes/Usuario.class.php");

    switch($_REQUEST['req']){
        case "Iniciar Sesión":
            $logUsuario = new Usuario($_REQUEST["usu"], $_REQUEST["pass"]);
            
            $logUsuario->login();
        break;

        case "Cerrar Sesión":
            $outUsuario = new Usuario();

            $outUsuario->logout();
        break;

        case "Registrar": 
            $regUsuario = new Usuario($_REQUEST["usu"], $_REQUEST["pass"]);
            
            $regUsuario->register();

        default:
            header("refresh:0; url=../inicio-sesion.php");
            die();
        break;
    }
?>