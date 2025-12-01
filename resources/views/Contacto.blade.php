<!DOCTYPE html>
<html class="light" lang="es"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>EXTREME BODY - Contacto</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@100..900&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<script>
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "primary": "#13ec5b",
            "background-light": "#f6f8f6",
            "background-dark": "#102216",
          },
          fontFamily: {
            "display": ["Lexend", "sans-serif"]
          },
          borderRadius: {
            "DEFAULT": "0.25rem",
            "lg": "0.5rem",
            "xl": "0.75rem",
            "full": "9999px"
          },
        },
      },
    }
  </script>
<style>
    .material-symbols-outlined {
      font-variation-settings:
        'FILL' 0,
        'wght' 400,
        'GRAD' 0,
        'opsz' 24
    }
  </style>
</head>
<body class="font-display bg-background-light dark:bg-background-dark text-stone-900 dark:text-stone-100">
<div class="relative flex min-h-screen w-full flex-col overflow-x-hidden">
<div class="flex-grow">
<header class="sticky top-0 z-10 w-full bg-background-light/80 dark:bg-background-dark/80 backdrop-blur-sm">
<div class="container mx-auto px-4">
<div class="flex items-center justify-between whitespace-nowrap border-b border-solid border-stone-200/50 dark:border-stone-800/50 py-4">
<div class="flex items-center gap-3 text-stone-900 dark:text-stone-100">
<span class="material-symbols-outlined text-primary text-4xl">fitness_center</span>
<h2 class="text-xl font-bold leading-tight tracking-[-0.015em]">EXTREME BODY</h2>
</div>
<nav class="hidden items-center gap-8 md:flex">
<a class="text-sm font-medium leading-normal text-stone-700 hover:text-stone-950 dark:text-stone-300 dark:hover:text-stone-50" href="{{ route('inicio') }}">Inicio</a>
<a class="text-sm font-medium leading-normal text-stone-700 hover:text-stone-950 dark:text-stone-300 dark:hover:text-stone-50" href="{{ route('clases') }}">Clases</a>
<a class="text-sm font-medium leading-normal text-stone-700 hover:text-stone-950 dark:text-stone-300 dark:hover:text-stone-50" href="{{ route('membresia') }}">Precios</a>
<a class="text-sm font-medium leading-normal text-stone-700 hover:text-stone-950 dark:text-stone-300 dark:hover:text-stone-50" href="{{ route('entrenadores') }}">Entrenadores</a>
<a class="text-sm font-bold leading-normal text-primary" href="{{ route('contacto') }}">Contacto</a>
</nav>
<div class="flex items-center gap-2">
@auth
@if(Auth::user()->isAdmin())
<a href="{{ route('admin.index') }}" class="text-sm font-medium text-stone-700 hover:text-stone-950 dark:text-stone-300 dark:hover:text-stone-50">Panel Admin</a>
@endif
<span class="text-sm text-stone-600 dark:text-stone-400">{{ Auth::user()->name }}</span>
<form action="{{ route('logout') }}" method="POST" class="inline">
@csrf
<button type="submit" class="text-sm font-medium text-red-600 hover:text-red-800">Cerrar Sesión</button>
</form>
@else
<a href="{{ route('login.form') }}" class="text-sm font-medium text-stone-700 hover:text-stone-950 dark:text-stone-300 dark:hover:text-stone-50">Iniciar Sesión</a>
@endauth
<div class="flex items-center gap-2">
<button class="md:hidden flex items-center justify-center p-2 rounded-lg hover:bg-stone-200 dark:hover:bg-stone-800">
<span class="material-symbols-outlined" data-icon="menu">menu</span>
</button>
</div>
</div>
</div>
</header>
<main class="container mx-auto max-w-6xl px-4 py-8 sm:py-12 md:py-16">
<div class="flex flex-col items-center justify-center gap-3 text-center">
<p class="text-sm font-bold uppercase tracking-wider text-primary">¿Tienes Preguntas?</p>
<h1 class="text-4xl font-black leading-tight tracking-[-0.033em] text-stone-900 dark:text-stone-100 sm:text-5xl md:text-6xl">Ponte en Contacto</h1>
<p class="max-w-2xl text-base font-normal leading-normal text-stone-600 dark:text-stone-400">Estamos aquí para ayudarte en tu camino hacia el fitness. Rellena el formulario o visítanos. ¡Nos encantará conocerte!</p>
</div>
<div class="mt-12 grid grid-cols-1 gap-12 md:mt-16 lg:grid-cols-5 lg:gap-8">
<div class="flex flex-col gap-8 lg:col-span-2">
<div class="rounded-xl border border-stone-200/80 bg-white/50 p-6 dark:border-stone-800/80 dark:bg-stone-900/50">
<h3 class="text-2xl font-bold text-stone-900 dark:text-stone-100">Información de Contacto</h3>
<p class="mt-2 text-stone-600 dark:text-stone-400">Encuéntranos en nuestra sede o contáctanos por los siguientes medios.</p>
<div class="mt-6 space-y-4">
<div class="flex items-start gap-4">
<div class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary/10 text-primary dark:bg-primary/20">
<span class="material-symbols-outlined">location_on</span>
</div>
<div>
<p class="font-semibold text-stone-800 dark:text-stone-200">Dirección</p>
<p class="text-stone-600 dark:text-stone-400">Calle Ficticia 123, 28080 Madrid</p>
</div>
</div>
<div class="flex items-start gap-4">
<div class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary/10 text-primary dark:bg-primary/20">
<span class="material-symbols-outlined">mail</span>
</div>
<div>
<p class="font-semibold text-stone-800 dark:text-stone-200">Email</p>
<p class="text-stone-600 dark:text-stone-400">hola@gimnasiofit.com</p>
</div>
</div>
<div class="flex items-start gap-4">
<div class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary/10 text-primary dark:bg-primary/20">
<span class="material-symbols-outlined">call</span>
</div>
<div>
<p class="font-semibold text-stone-800 dark:text-stone-200">Teléfono</p>
<p class="text-stone-600 dark:text-stone-400">+34 912 345 678</p>
</div>
</div>
</div>
</div>
<div class="rounded-xl border border-stone-200/80 bg-white/50 p-6 dark:border-stone-800/80 dark:bg-stone-900/50">
<h3 class="text-2xl font-bold text-stone-900 dark:text-stone-100">Síguenos</h3>
<p class="mt-2 text-stone-600 dark:text-stone-400">Mantente al día con nuestras novedades y consejos.</p>
<div class="mt-6 flex items-center gap-4">
<a class="flex h-12 w-12 items-center justify-center rounded-full bg-stone-200/60 text-stone-700 transition-colors hover:bg-primary/20 hover:text-primary dark:bg-stone-800/60 dark:text-stone-300 dark:hover:bg-primary/20" href="#">
<svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5Z"></path></svg>
</a>
<a class="flex h-12 w-12 items-center justify-center rounded-full bg-stone-200/60 text-stone-700 transition-colors hover:bg-primary/20 hover:text-primary dark:bg-stone-800/60 dark:text-stone-300 dark:hover:bg-primary/20" href="#">
<svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M22.46 6c-.77.35-1.6.58-2.46.67.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98-3.56-.18-6.73-1.89-8.84-4.48-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.22-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.521 8.521 0 0 1-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23Z"></path></svg>
</a>
<a class="flex h-12 w-12 items-center justify-center rounded-full bg-stone-200/60 text-stone-700 transition-colors hover:bg-primary/20 hover:text-primary dark:bg-stone-800/60 dark:text-stone-300 dark:hover:bg-primary/20" href="#">
<svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path clip-rule="evenodd" d="M12 2C6.477 2 2 6.477 2 12c0 4.237 2.636 7.855 6.356 9.312-.06-.79-.018-1.705.196-2.522.256-.975 1.536-6.49.153-6.49-.512 0-.896.384-.896.864 0 .512.32.896.704 1.536.128.192.192.32.128.576-.064.256-.192.512-.256.704-.064.256-.448.64-.832.64-1.28 0-2.176-1.792-2.176-3.456 0-1.6.96-2.816 2.56-2.816 1.344 0 2.24.96 2.24 2.048 0 .896-.32 2.112-.512 2.816-.192.768.384 1.344.96 1.344.32 0 .576-.192.768-.384.192-.256.512-.832.64-1.28.192-.512.256-1.024.512-1.6.448-1.152 1.408-2.688 2.88-2.688 2.624 0 4.16 2.368 4.16 4.8 0 2.816-1.472 4.928-3.712 4.928-1.024 0-1.92-.512-2.24-1.152 0 0-.448 1.792-.576 2.176-.192.576-.576 1.28-1.024 1.728.896.256 1.856.384 2.88.384 5.523 0 10-4.477 10-10S17.523 2 12 2Z" fill-rule="evenodd"></path></svg>
</a>
</div>
</div>
</div>
<div class="rounded-xl border border-stone-200/80 bg-white/50 p-6 dark:border-stone-800/80 dark:bg-stone-900/50 sm:p-8 lg:col-span-3">
@if(session('success'))
<div class="mb-6 rounded-lg bg-green-100 border border-green-400 text-green-700 px-4 py-3">
{{ session('success') }}
</div>
@endif

@if($errors->any())
<div class="mb-6 rounded-lg bg-red-100 border border-red-400 text-red-700 px-4 py-3">
<ul class="list-disc list-inside">
@foreach($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif

<form action="{{ route('contacto.store') }}" method="POST" class="space-y-6">
@csrf
<div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
<div>
<label class="block text-sm font-medium text-stone-700 dark:text-stone-300" for="nombre">Nombre</label>
<input class="mt-1 block w-full rounded-lg border-stone-300 bg-stone-100/50 shadow-sm focus:border-primary focus:ring-primary dark:border-stone-700 dark:bg-stone-800/50 dark:text-stone-100 dark:focus:border-primary dark:focus:ring-primary @error('nombre') border-red-500 @enderror" id="nombre" name="nombre" placeholder="Tu nombre" type="text" value="{{ old('nombre') }}"/>
@error('nombre')
<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
@enderror
</div>
<div>
<label class="block text-sm font-medium text-stone-700 dark:text-stone-300" for="email">Email</label>
<input class="mt-1 block w-full rounded-lg border-stone-300 bg-stone-100/50 shadow-sm focus:border-primary focus:ring-primary dark:border-stone-700 dark:bg-stone-800/50 dark:text-stone-100 dark:focus:border-primary dark:focus:ring-primary @error('email') border-red-500 @enderror" id="email" name="email" placeholder="tu@email.com" type="email" value="{{ old('email') }}"/>
@error('email')
<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
@enderror
</div>
</div>
<div>
<label class="block text-sm font-medium text-stone-700 dark:text-stone-300" for="asunto">Asunto</label>
<input class="mt-1 block w-full rounded-lg border-stone-300 bg-stone-100/50 shadow-sm focus:border-primary focus:ring-primary dark:border-stone-700 dark:bg-stone-800/50 dark:text-stone-100 dark:focus:border-primary dark:focus:ring-primary @error('asunto') border-red-500 @enderror" id="asunto" name="asunto" placeholder="Motivo de tu consulta" type="text" value="{{ old('asunto') }}"/>
@error('asunto')
<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
@enderror
</div>
<div>
<label class="block text-sm font-medium text-stone-700 dark:text-stone-300" for="mensaje">Mensaje</label>
<textarea class="mt-1 block w-full rounded-lg border-stone-300 bg-stone-100/50 shadow-sm focus:border-primary focus:ring-primary dark:border-stone-700 dark:bg-stone-800/50 dark:text-stone-100 dark:focus:border-primary dark:focus:ring-primary @error('mensaje') border-red-500 @enderror" id="mensaje" name="mensaje" placeholder="Escribe aquí tu mensaje..." rows="5">{{ old('mensaje') }}</textarea>
@error('mensaje')
<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
@enderror
</div>
<div>
<button class="flex h-12 w-full cursor-pointer items-center justify-center overflow-hidden rounded-lg bg-primary px-5 text-base font-bold leading-normal tracking-[0.015em] text-stone-950 transition-transform hover:scale-105" type="submit">
<span class="truncate">Enviar Mensaje</span>
</button>
</div>
</form>
</div>
</div>
<div class="mt-12 md:mt-16">
<div class="aspect-video w-full overflow-hidden rounded-xl border border-stone-200/80 dark:border-stone-800/80">
<iframe allowfullscreen="" height="100%" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3037.649982496228!2d-3.705886923482701!3d40.41677535565578!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd422880a07a2ef9%3A0x2b4f3f4a3e8c9c7!2sPuerta%20del%20Sol!5e0!3m2!1ses!2ses!4v1703164996489!5m2!1ses!2ses" style="border:0;" width="100%"></iframe>
</div>
</div>
</main>
</div>
<footer class="w-full bg-stone-100 dark:bg-stone-900">
<div class="container mx-auto max-w-5xl px-4 py-8">
<div class="flex flex-col items-center justify-between gap-6 sm:flex-row">
<div class="flex items-center gap-3 text-stone-900 dark:text-stone-100">
<span class="material-symbols-outlined text-primary text-4xl">fitness_center</span>
<h2 class="text-lg font-bold">EXTREME BODY</h2>
</div>
<p class="text-sm text-stone-600 dark:text-stone-400">© 2024 GimnasioFit. Todos los derechos reservados.</p>
</div>
</div>
</footer>
</div>

</body></html>