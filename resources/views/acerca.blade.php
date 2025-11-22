<!DOCTYPE html>
<html>
<head>
    <title>Acerca</title>
    <link rel="stylesheet" href="{{ asset('css/vista_acerca.css') }}">
</head>
<nav class="barra">
    <a href="{{ route('inicio') }}" style="margin-right:1rem;">Inicio</a>
    <a href="{{ route('acerca') }}" style="margin-right:1rem;">Acerca de</a>
    <a href="{{ route('contacto.form') }}">Contacto</a>
</nav>
<body>
    <div class="contenido">
    <h1>Acerca de nosotros</h1>
    <ul>
        <li>Esta página fue realizada con fines de aprendizaje</li>
        <li>No somos expertos pero si tenemos muchas ganas de seguir aprendiendo</li>
        <li>Si necesitas ayuda con algo no dudes en contactarnos</li>
    </ul>
    </div>

    <img class="imagen-acerca" src="https://belt.es/wp-content/uploads/2021/08/imagen_blog-1100x605-1-741x486.png" alt="Logoaprendetecnologia">
    <a href="{{ route('inicio') }}">Volver al inicio</a>

     <footer class="pie-de-pagina">
    <p>&copy; 2025 realizado por Miguel</p>
  </footer>

</body>
</html>