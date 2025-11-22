<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Contacto </title>
    <link rel="stylesheet" href="{{ asset('css/vista_contacto.css') }}">
</head>
<nav class="barra">
    <a href="{{ route('inicio') }}" style="margin-right:1rem;">Inicio</a>
    <a href="{{ route('acerca') }}" style="margin-right:1rem;">Acerca de</a>
    <a href="{{ route('contacto.form') }}">Contacto</a>
</nav>
<body>
   <div class="contenido">
    <h1>Contacto</h1>
    <h2>Si tienes alguna duda, puedes contactarnos llenando el siguiente formulario con tus datos</h2>
    
    {{-- este es el Formulario --}}
    <form method="POST" action="{{ route('contacto.store') }}">
        @csrf
        <label>Nombre:<br><input type="text" name="nombre" required></label><br><br>
        <label>Correo:<br><input type="email" name="correo" required></label><br><br>
        <label>Mensaje:<br><textarea name="mensaje" required></textarea></label><br><br>
        <button type="submit">Enviar</button>
    </form>
{{-- Mensaje de que los datos se enviaron correctamente --}}
    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    {{-- esto se agrego para mostrar la informacion enviada --}}
    @if(session('ultimo_contacto'))
        <div style="border:1px solid #ccc;padding:1rem;margin-bottom:1rem;">
            <h3>Información enviada:</h3>
            <p><strong>Nombre:</strong> {{ session('ultimo_contacto.nombre') }}</p>
            <p><strong>Correo:</strong> {{ session('ultimo_contacto.correo') }}</p>
            <p><strong>Mensaje:</strong><br>{{ session('ultimo_contacto.mensaje') }}</p>
        </div>
    @endif
</body>
</html>