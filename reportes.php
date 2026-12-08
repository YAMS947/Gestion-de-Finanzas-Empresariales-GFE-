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
    <title>GFE Reportes</title>
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="include/materialize/css/materialize.css">
    <link rel="stylesheet" href="css/index.css">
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
        <h2>Reportes</h2>
        
        <div class="row">

            <div class="block col s4 m4 l4">
                <a href="entradas.php"><h3>Registros de Entradas</h3></a>

                <div class="contenedor_principal">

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
                
            </div>

            <div class="block col s4 m4 l4">
                <a href="salidas.php"><h3>Registros de Salidas</h3></a>

                <div class="contenedor_principal">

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

            </div>

            <div class="block col s4 m4 l4">
                <a href="personas.php"><h3>Registros de Personas</h3></a>

                <div class="contenedor_principal">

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

            </div>

        </div>

        <div class="row">

            <div class="block col s4 m4 l4">
                <h3>Conteo</h3>

                <div class="contenedor_principal">
                    <div class="contenedor_interior_base contenedor_color_verde">
                        <div class="contenedor_reportes_inferiores">Entradas:</div>
                        Cantidad
                    </div>

                    <div class="contenedor_interior_base contenedor_color_rojo">
                        <div class="contenedor_reportes_inferiores">Salidas:</div>
                        Cantidad
                    </div>

                    <div class="contenedor_interior_base contenedor_color_azul">
                        <div class="contenedor_reportes_inferiores">Empleados:</div>
                        Cantidad
                    </div>

                    <div class="contenedor_interior_base contenedor_color_azul">
                        <div class="contenedor_reportes_inferiores">Clientes:</div>
                        Cantidad
                    </div>
                </div>

            </div>

            <div class="block col s4 m4 l4">
                <h3>Balance</h3>

                <div class="contenedor_principal">
                    <div class="contenedor_interior_base contenedor_color_verde">
                        <div class="contenedor_reportes_inferiores">Entradas-Salidas:</div>
                        Cantidad
                    </div>

                    <div class="contenedor_interior_base contenedor_color_azul">
                        <div class="contenedor_reportes_inferiores">Empleados:</div>
                        Cantidad
                    </div>

                    <div class="contenedor_interior_base contenedor_color_azul">
                        <div class="contenedor_reportes_inferiores">Clientes:</div>
                        Cantidad
                    </div>
                </div>

            </div>

            <div class="block col s4 m4 l4">
                <h3>Promedio: Mes</h3>

                <div class="contenedor_principal">
                    <div class="contenedor_interior_base contenedor_color_verde">
                        <div class="contenedor_reportes_inferiores">Entradas:</div>
                        Cantidad
                    </div>

                    <div class="contenedor_interior_base contenedor_color_rojo">
                        <div class="contenedor_reportes_inferiores">Salidas:</div>
                        Cantidad
                    </div>

                    <div class="contenedor_interior_base contenedor_color_azul">
                        <div class="contenedor_reportes_inferiores">Empleados:</div>
                        Cantidad
                    </div>

                    <div class="contenedor_interior_base contenedor_color_azul">
                        <div class="contenedor_reportes_inferiores">Clientes:</div>
                        Cantidad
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