<!DOCTYPE html>
<html>
<head>
    <title>Inicio </title>
    <link rel="stylesheet" href="{{ asset('css/vista_inicio.css') }}">
    <style>
        a { margin-right: 1rem; }
    </style>
</head>
<nav class="barra">
    <a href="{{ route('inicio') }}" style="margin-right:1rem;">Inicio</a>
    <a href="{{ route('acerca') }}" style="margin-right:1rem;">Acerca de</a>
    <a href="{{ route('contacto.form') }}">Contacto</a>
</nav>
<body>
   <div class="contenido">
    <h1>Bienvenido!</h1>
    <h2>aca te explicamos por que Laravel puede trabajar con vistas sin necesidad de usar base de datos</h2>
    <h3>Laravel puede trabajar con vistas sin base de datos porque el framework separa la lógica de presentación (vistas) de la lógica de acceso a datos (modelos), permitiendo que la capa de presentación funcione de manera independiente. Las vistas solo se encargan de renderizar la interfaz de usuario, y la información que muestran puede provenir de diversas fuentes, no solo de una base de datos, como el uso de APIs, archivos o la configuración del entorno</h3>
</div>
 <img class="imagen-inicio" src="https://picperf.io/https://laravelnews.s3.amazonaws.com/images/laravel-featured.png" alt="LogoLaravel">

    <footer class="pie-de-pagina">
    <p>&copy; 2025 realizado por Miguel</p>
  </footer>
</body>
</html>