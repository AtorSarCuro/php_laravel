<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login con Google - Laravel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
<div class="bg-white p-10 rounded-xl shadow-lg text-center">
    <h1 class="text-3xl font-bold mb-8">Mi Aplicación</h1>

    @if (session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if (Auth::check())
        <p class="text-xl mb-6">Hola, <strong>{{ Auth::user()->name }}</strong> (ID: {{ Auth::id() }})</p>
        <p>Debug: Sesión ID = {{ session()->getId() }}</p>
        <p class="text-xl mb-6">Hola, <strong>{{ Auth::user()->name }}</strong></p>
        <img src="{{ Auth::user()->avatar }}" alt="Avatar" class="w-24 h-24 rounded-full mx-auto mb-6">
        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
           class="bg-red-500 hover:bg-red-600 text-white font-bold py-3 px-8 rounded-lg">
            Cerrar Sesión
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
            @csrf
        </form>
    @else
        <p class="mb-8 text-gray-600">Inicia sesión con tu cuenta de Google</p>
        <a href="{{ route('auth.google') }}"
           class="inline-flex items-center bg-white border border-gray-300 rounded-lg shadow-md px-8 py-4 text-gray-700 hover:bg-gray-50 font-medium">
            <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google" class="w-6 h-6 mr-3">
            Iniciar sesión con Google
        </a>
    @endif
</div>
</body>
</html>
