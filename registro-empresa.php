<?php

    session_start();
    if(isset($_SESSION['usu'])){
        header("refresh:0; url=index.php");
        die();
    }
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GFE Registrar Empresa</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="include/materialize/css/materialize.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/botones.css">
    <link rel="stylesheet" href="css/formulario.css">
    <link rel="stylesheet" href="css/menu_hamburguesa.css">
</head>
<body>
    <header class="row">
        <div class="col s3 m3 l3">
        <a href="index.php"><img src="img/logo.png" alt="" class="header_image"></a>
        </div>
        
        <div class="col s6 m6 l6">
            <a href="index.php"><div class="header_title ">
                Gestión Financiera Empresarial
            </div></a>
            </div>
        
        <!-- Para el menú de hamburguesa si me apoye con la IA, pero intente hacerlo lo mas 
        simple posible y con elementos que ya conocía. -->
        <div class="menu_container col s3 m3 l3">
            <input type="checkbox" id="menu-toggle">

            <label for="menu-toggle" class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </label>

            <!-- Esta es la unica parte donde uso nav en vez de div, la IA me lo proporiciono así,
            yo usaría div, pero investigue y, aunque funcionen igual, el proposito del nav es mas
            adecuado para lo que se va a usar aquí -->
            <nav class="menu">

                <!-- Esto lo añadi al ultimo ya que en resoluciones mas chicas, el
                 icono del menú desaparece, y de esta manera puedo cerrar el menú
                 aunque no se vea el icono -->
                <label for="menu-toggle" class="cerrar">
                    ✕
                </label>

                <a href="index.php">Inicio</a>
                <a href="entradas.php">Entradas</a>
                <a href="salidas.php">Salidas</a>
                <a href="personas.php">Personas</a>
                <a href="reportes.php">Reportes</a>
                <a href="datos.php">Datos</a>
                <!-- Aquí evito crear una página más para cerrar sesión y manejo la lógica con 
                php -->
                <a href="cerrar_sesion.php">Cerrar Sesión</a>   
            </nav>
        </div>

    </header>

    <main class="center-align">
        <div class="row">
            <div class="col s12 m12 l12">
                <h2>Registrar Empresa</h2>

                <!-- Actualmete el formulario se va a ajustar para funcionar unicamente 
                para el registro de empleados con cuenta sin utilizar elementos que 
                requieran una base de datos.
                Por ende nada mas se van a poner como requeridos el usuario, la contraseña y repetir
                la contraseña. 
                Es probable que repetir la contraseña no se mande para evitar un paso extra en el registro
                pero esta acción todavía no es seguro si se hara o no. -->
                <form method="POST" action="./services/usuario.php">

                    <div class="contenedor_input">
                    <label>Correo CEO</label>
                    <input type="text" id="usu" name="usu" required>
                    </div>

                    <div class="contenedor_input">
                    <label>Contraseña CEO</label>
                    <input type="password" id="pass" name="pass" required>
                    </div>

                    <div class="contenedor_input">
                    <label>Repetir Contraseña</label>
                    <input type="password" required>
                    </div>

                    <div class="contenedor_input">
                    <label>Razón Social</label>
                    <input type="text">
                    </div>

                    <div class="contenedor_input">
                    <label>Nombre Comercial</label>
                    <input type="text">
                    </div>

                    <div class="contenedor_input">
                    <label>RFC</label>
                    <input type="text">
                    </div>

                    <div class="contenedor_input">
                    <label>CURP del Representante</label>
                    <input type="text">
                    </div>

                    <div class="contenedor_input">
                    <label>Número de Escritura Pública</label>
                    <input type="text">
                    </div>

                    <input type="submit" value="Registrar" class="boton_principal">
                </form>

            </div>    
        </div>
    </main>

    <footer>
        <p>Derechos reservados a YAMS &copy; 2026.</p>
        <p>Este y más proyectos en <a href="https://github.com/YAMS947">https://github.com/YAMS947</a></p>
    </footer>
</body>
</html>