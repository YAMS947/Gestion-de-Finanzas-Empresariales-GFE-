<?php

    session_start();
    if(!isset($_SESSION['usu'])){
        header("refresh:0; url=inicio-sesion.php");
        die();
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GFE Registrar Personas</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="include/materialize/css/materialize.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/bloques.css">
    <link rel="stylesheet" href="css/formulario.css">
    <link rel="stylesheet" href="css/botones.css">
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
        <h2>Registro de Personas</h2>

        <div class="row">

            <!-- Bloque de tipos de entrada -->
            <div class="block col s4 m4 l4">
                <div class="contenedor_principal">

                    <div class="contenedor_tipos" id="">
                        <div class="row">
                            <p>Nombre</p>
                        </div>
                    </div>

                    <div class="contenedor_tipos" id="">
                        <div class="row">
                            <p>Nombre</p>
                        </div>
                    </div>

                    <div class="contenedor_tipos" id="">
                        <div class="row">
                            <p>Nombre</p>
                        </div>
                    </div>

                    <div class="contenedor_tipos" id="">
                        <div class="row">
                            <p>Nombre</p>
                        </div>
                    </div>

                    <div class="contenedor_tipos" id="">
                        <div class="row">
                            <p>Nombre</p>
                        </div>
                    </div>

                    <div class="contenedor_boton_añadir_tipo">
                        <div class="boton_añadir_tipo">+</div>
                    </div>
                    
                </div>
            </div>

            <!-- Formulario -->
            <div class="block col s4 m4 l4">
                <form action="#">
                    <div class="contenedor_input">
                    <label>Nombre(s)</label>
                    <input type="text" required>
                    </div>

                    <div class="contenedor_input">
                    <label>Apellido paterno</label>
                    <input type="text" required>
                    </div>
                    
                    <div class="contenedor_input">
                    <label>Apellido materno</label>
                    <input type="text" required>
                    </div>

                    <div class="contenedor_input">
                    <label>Tipo de Persona</label>
                    <input type="text" required>
                    </div>

                    <div class="contenedor_input">
                    <label>Crear cuenta</label>
                    <div>
                        <label class="label_radio">
                            <input type="radio" name="periodica" value="si">
                            <span>Sí</span>
                        </label>
                        <label class="label_radio">
                            <input type="radio" name="periodica" value="no">
                            <span>No</span>
                        </label>
                    </div>
                    </div>

                    <div class="contenedor_input">
                    <label>Usuario</label>
                    <input type="text">
                    </div>

                    <div class="contenedor_input">
                    <label>Contraseña</label>
                    <input type="text">
                    </div>

                    <div class="contenedor_input">
                    <label>Repetir contraseña</label>
                    <input type="text">
                    </div>

                    <input type="submit" value="Registrar" class="boton_principal">
                </form>
            </div>

            <!-- Bloque de registros -->
            <div class="block col s4 m4 l4">
                <div class="contenedor_principal">

                    <div class="contenedor_personas" id="entrada1">
                        <div class="row">
                            <div class="col s6 m6 l6">
                                <p id="entrada">Entrada</p>
                                <p id="concepto">Concepto</p>
                                <p id="fecha">Fecha</p>
                            </div>
                            <div class="col s6 m6 l6">
                                <p id="cantidad">Cantidad</p>
                                <p id="tipo">Tipo</p>
                            </div>
                        </div>
                    </div>

                    <div class="contenedor_personas" id="entrada1">
                        <div class="row">
                            <div class="col s6 m6 l6">
                                <p id="entrada">Entrada</p>
                                <p id="concepto">Concepto</p>
                                <p id="fecha">Fecha</p>
                            </div>
                            <div class="col s6 m6 l6">
                                <p id="cantidad">Cantidad</p>
                                <p id="tipo">Tipo</p>
                            </div>
                        </div>
                    </div>

                    <div class="contenedor_personas" id="entrada1">
                        <div class="row">
                            <div class="col s6 m6 l6">
                                <p id="entrada">Entrada</p>
                                <p id="concepto">Concepto</p>
                                <p id="fecha">Fecha</p>
                            </div>
                            <div class="col s6 m6 l6">
                                <p id="cantidad">Cantidad</p>
                                <p id="tipo">Tipo</p>
                            </div>
                        </div>
                    </div>

                    <div class="contenedor_personas" id="entrada1">
                        <div class="row">
                            <div class="col s6 m6 l6">
                                <p id="entrada">Entrada</p>
                                <p id="concepto">Concepto</p>
                                <p id="fecha">Fecha</p>
                            </div>
                            <div class="col s6 m6 l6">
                                <p id="cantidad">Cantidad</p>
                                <p id="tipo">Tipo</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <footer>
        <p>Derechos reservados a YAMS &copy; 2026.</p>
        <p>Este y más proyectos en <a href="https://github.com/YAMS947">https://github.com/YAMS947</a></p>
    </footer>
</body>
</html>