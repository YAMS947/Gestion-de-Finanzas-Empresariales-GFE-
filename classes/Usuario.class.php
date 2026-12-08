<?php

$usuLocal;
$passLocal;

class Usuario{
    private $usu;
    private $pass;

    function __construct($nom="", $pwd=""){
        $this-> usu = $nom;
        $this-> pass = $pwd;
    }

    function login(){
        $cuenta = json_decode(
            file_get_contents("../config/usuario.json"),
            true
        );

        if($this->usu == $cuenta['usuario']){
            if ($this->pass == $cuenta['password']){
                echo("Bienvenido, cargando página...");
                http_response_code(201);
                session_start();
                $_SESSION['usu'] = $this->usu;
                header("refresh:5; url=../index.php");
                die();
            }
            else{
                header("refresh:0; url=../inicio-sesion.php");
                die();
            }
        }
        else{
            header("refresh:0; url=../inicio-sesion.php");
            die();
        }
    }

    function logout(){
        session_start();
        session_destroy();
        header("refresh:0; url=../inicio-sesion.php");
        die();
    }

    /* Intente hacer el registro, los comentarios de abajo los escribi antes de la versión final de entrega, así que
    el sitio que le entrego tiene el proceso de registro a medias, fallo en sobreescribir el archivo json, puede que sea
    un problema con la manera en que se ejcuta el sitio con xampp, o que llame mal a la función, lo cual no parece ser
    la situación, pero no lo descarto*/
    function register(){
        /* Investigue esto con la IA, ya que no encontraba una manera de crear un registro de sesión sin una base de datos, 
        ya que no llegamos a ese punto en clases.
        Lo hago porque en el moodle indico que se necesitaba el registro, así que decidí simularlo así, al cabo el json
        ya lo habíamos visto antes, solo investigue como se utilizaba uno con php.
        Tampoco se esta simulando la base de datos, ya que unicamente dos valores que se remplazan y no se crean 
        nuevas entradas */
        $json = [
            "usuario" => $this->usu,
            "password" => $this->pass
        ];

        file_put_contents(
            "../config/usuario.json",
            json_encode($json)
        );
        die();
    }
}

?>