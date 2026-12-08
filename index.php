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
    <title>GFE Página Principal</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="include/materialize/css/materialize.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/bloques.css">
    <link rel="stylesheet" href="css/menu_hamburguesa.css">
</head>
<body>
    <header class="row">
        <div class="col s3 m3 l3">
        <a href="#"><img src="img/logo.png" alt="" class="header_image"></a>
        </div>
        
        <div class="col s6 m6 l6">
            <a href="#"><div class="header_title ">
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
                <a>
                    <form method="POST" action="services/usuario.php">
                        <input type="submit" value="Cerrar Sesión" name ="req" class="boton_cerrar_sesion">
                    </form>
                </a>   
            </nav>
        </div>

    </header>

    <main class="center-align">

        <h2>Bienvenido </h1>

        <!-- Fila superior -->
        <div class="row">
            <!-- Bloque Entradas -->
            <div class="block col s6, m6, l6">
                <a href="entradas.php"><h3>Entradas</h3></a>

                <!-- Contenedor Principal -->
                <div class="contenedor_principal bloques_index">
                    <div class="contenedor_entradas" id="entrada1">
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

                    <div class="contenedor_entradas" id="entrada2">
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

                    <div class="contenedor_entradas" id="entrada3">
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

                    <div class="contenedor_entradas" id="entrada4">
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

                <a href="entradas.php"><h3>Ver mas</h3></a>
            </div>

            <!-- Bloque Personas -->
            <div class="block col s6, m6, l6">
                <a href="personas.php"><h3>Personas</h3></a>
                
                <!-- Contenedor Principal -->
                <div class="contenedor_principal bloques_index">
                    <div class="contenedor_personas" id="persona1">
                        <div class="row">
                            <div class="col 12 m12 l12">
                                <p id="entrada">Nombre</p>
                                <p id="concepto">Tipo</p>
                                <p id="fecha">Fecha</p>
                            </div>
                        </div>
                    </div>

                    <div class="contenedor_personas" id="persona2">
                        <div class="row">
                            <div class="col 12 m12 l12">
                                <p id="entrada">Nombre</p>
                                <p id="concepto">Tipo</p>
                                <p id="fecha">Fecha</p>
                            </div>
                        </div>
                    </div>

                    <div class="contenedor_personas" id="persona3">
                        <div class="row">
                            <div class="col 12 m12 l12">
                                <p id="entrada">Nombre</p>
                                <p id="concepto">Tipo</p>
                                <p id="fecha">Fecha</p>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="personas.php"><h3>Ver mas</h3></a>
            </div>
        </div>

        <!-- Fila inferior -->
        <div class="row">
            <!-- Bloque Salidas -->
            <div class="block col s6, m6, l6">
                <a href="salidas.php"><h3>Salidas</h3></a>

                <!-- Contenedor Principal -->
                <div class="contenedor_principal bloques_index">
                    <div class="contenedor_salidas" id="salida1">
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
                    <div class="contenedor_salidas" id="salida2">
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
                    <div class="contenedor_salidas" id="salida3">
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

                <a href="salidas.php"><h3>Ver mas</h3></a>
            </div>

            <!-- Bloque Conteo -->
            <div class="block col s6, m6, l6">
                <a href="reportes.php"><h3>Conteo</h3></a>

                <!-- Contenedor Principal -->
                <div class="contenedor_principal bloques_index">
                    <div class="contenedor_entradas" id="conteo_entradas">
                        <div class="row">
                            <div class="col 12 m12 l12">
                                <p id="tipo">Entradas</p>
                                <p id="cantidad">Cantidad</p>
                            </div>
                        </div>
                    </div>

                    <div class="contenedor_salidas" id="conteo_salidas">
                        <div class="row">
                            <div class="col 12 m12 l12">
                                <p id="tipo">Salidas</p>
                                <p id="cantidad">Cantidad</p>
                            </div>
                        </div>
                    </div>

                    <div class="contenedor_personas" id="conteo_empleados">
                        <div class="row">
                            <div class="col 12 m12 l12">
                                <p id="tipo">Empleados</p>
                                <p id="cantidad">Cantidad</p>
                            </div>
                        </div>
                    </div>

                    <div class="contenedor_personas" id="conteo_clientes">
                        <div class="row">
                            <div class="col 12 m12 l12">
                                <p id="tipo">Clientes</p>
                                <p id="cantidad">Cantidad</p>
                            </div>
                        </div>
                    </div>
                    
                </div>

                <a href="reportes.php"><h3>Ver mas</h3></a>
            </div>
        </div>
    </main>

    <footer>
        <p>Derechos reservados a YAMS &copy; 2026.</p>
        <p>Este y más proyectos en <a href="https://github.com/YAMS947">https://github.com/YAMS947</a></p>
    </footer>

</body>
</html>