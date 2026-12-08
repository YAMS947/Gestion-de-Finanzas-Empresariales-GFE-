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
    <title>GFE Iniciar Sesión</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="include/materialize/css/materialize.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/botones.css">
    <link rel="stylesheet" href="css/formulario.css">
    <link rel="stylesheet" href="css/bloques.css">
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
            <div class="col s2 m2 l2"></div>
            
            <div class="col s8 m8 l8">
                <div class="contenedor_principal">
                    <h2>Iniciar Sesión</h2>
                    
                    <form method="POST" action="./services/usuario.php">
                        
                        <div class="contenedor_input">
                            <label>Usuario</label>
                            <input type="text" required id="usu" name="usu">
                        </div>

                        <div class="contenedor_input">
                            <label>Contraseña</label>
                            <input type="password" required id="pass" name="pass">
                        </div>

                        <input type="submit" value="Iniciar Sesión" class="boton_principal boton_inicio_sesion" name="req">
                        <br><br>
                     </form>

                     <a href="registro-empresa.php"><h5>Registra tu empresa aquí.</h5></a>
                     <br><br>
                </div>
            </div>

            <div class="col s2 m2 l2"></div>
        </div>
    </main>

    <footer>
        <p>Derechos reservados a YAMS &copy; 2026.</p>
        <p>Este y más proyectos en <a href="https://github.com/YAMS947">https://github.com/YAMS947</a></p>
    </footer>
</body>
</html>