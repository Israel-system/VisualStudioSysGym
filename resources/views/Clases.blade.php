<!DOCTYPE html>
<html lang="es"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Catálogo de Clases - GymLogo</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@100..900&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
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
<body class="bg-background-light dark:bg-background-dark font-display text-[#0d1b12] dark:text-gray-200">
<div class="relative flex h-auto min-h-screen w-full flex-col group/design-root overflow-x-hidden">
<header class="sticky top-0 z-50 flex items-center justify-between whitespace-nowrap border-b border-solid border-primary/20 bg-background-light/80 dark:bg-background-dark/80 backdrop-blur-sm px-4 sm:px-10 py-3">
<div class="flex items-center gap-4">
<span class="material-symbols-outlined text-primary text-4xl">fitness_center</span>
<h2 class="text-lg font-bold leading-tight tracking-[-0.015em]">EXTREME BODY</h2>
</div>
<nav class="hidden md:flex items-center gap-9">
<a class="text-sm font-medium leading-normal hover:text-primary transition-colors" href="{{ route('inicio') }}">Inicio</a>
<a class="text-sm font-medium leading-normal hover:text-primary transition-colors" href="{{ route('espacios') }}">Instalaciones</a>
<a class="text-sm font-medium leading-normal text-primary" href="{{ route('clases') }}">Clases</a>
<a class="text-sm font-medium leading-normal hover:text-primary transition-colors" href="{{ route('membresia') }}">Precios</a>
<a class="text-sm font-medium leading-normal hover:text-primary transition-colors" href="{{ route('contacto') }}">Contacto</a>
</nav>
@auth
<div class="flex items-center gap-4">
@if(Auth::user()->isAdmin())
<a href="{{ route('admin.index') }}" class="text-sm font-medium hover:text-primary transition-colors">Panel Admin</a>
@endif
<span class="text-sm text-gray-600 dark:text-gray-400">{{ Auth::user()->name }}</span>
<form action="{{ route('logout') }}" method="POST" class="inline">
@csrf
<button type="submit" class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-red-500 text-white text-sm font-bold leading-normal tracking-[0.015em] hover:opacity-90 transition-opacity">
<span class="truncate">Cerrar Sesión</span>
</button>
</form>
</div>
@else
<a href="{{ route('login.form') }}" class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-[#0d1b12] text-sm font-bold leading-normal tracking-[0.015em] hover:opacity-90 transition-opacity">
<span class="truncate">Únete Ahora</span>
</a>
@endauth
</header>
<main class="flex-grow">
<section class="px-4 py-10 sm:px-8 md:px-16">
<div class="container mx-auto">
<div class="text-center mb-10">
<h1 class="text-4xl sm:text-5xl font-black tracking-tighter mb-4">Encuentra Tu Clase Ideal</h1>
<p class="text-lg text-gray-600 dark:text-gray-400 max-w-3xl mx-auto">Explora nuestro catálogo completo de clases. Filtra por tipo, horario o instructor y encuentra la sesión perfecta para empezar a transformar tu energía hoy mismo.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
<div>
<label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1" for="class-type">Tipo de Clase</label>
<select class="w-full rounded-lg border-gray-300 dark:border-gray-700 bg-background-light dark:bg-background-dark focus:border-primary focus:ring-primary" id="class-type">
<option>Todas</option>
<option>Yoga</option>
<option>HIIT</option>
<option>Spinning</option>
<option>Pilates</option>
<option>Boxeo</option>
</select>
</div>
<div>
<label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1" for="schedule">Horario</label>
<select class="w-full rounded-lg border-gray-300 dark:border-gray-700 bg-background-light dark:bg-background-dark focus:border-primary focus:ring-primary" id="schedule">
<option>Cualquier horario</option>
<option>Mañana (6am - 12pm)</option>
<option>Tarde (12pm - 5pm)</option>
<option>Noche (5pm - 10pm)</option>
</select>
</div>
<div>
<label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1" for="instructor">Instructor</label>
<select class="w-full rounded-lg border-gray-300 dark:border-gray-700 bg-background-light dark:bg-background-dark focus:border-primary focus:ring-primary" id="instructor">
<option>Todos</option>
<option>Ana Martínez</option>
<option>Carlos Rivas</option>
<option>Sofía Gómez</option>
<option>Javier Luna</option>
</select>
</div>
</div>
@if(($clases ?? collect())->isNotEmpty())
@php
$diasSemana = [
    'lunes' => 'Lunes',
    'martes' => 'Martes',
    'miércoles' => 'Miércoles',
    'jueves' => 'Jueves',
    'viernes' => 'Viernes',
    'sábado' => 'Sábado',
    'domingo' => 'Domingo',
];
@endphp
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
@foreach($clases as $clase)
<div class="flex flex-col rounded-xl border border-primary/20 bg-background-light dark:bg-black/20 overflow-hidden group">
<div class="w-full h-48 bg-cover bg-center" style='background-image: url("https://images.unsplash.com/photo-1558611848-73f7eb4001a1?auto=format&fit=crop&w=800&q=80");'></div>
<div class="p-6 flex flex-col flex-grow">
<span class="text-sm font-semibold text-primary mb-1">{{ $clase->tipo ?? 'General' }}</span>
<h3 class="text-xl font-bold mb-2">{{ $clase->nombre }}</h3>
<p class="text-gray-600 dark:text-gray-400 text-sm mb-4 flex-grow">{{ $clase->descripcion ? \Illuminate\Support\Str::limit($clase->descripcion, 180) : 'Clase diseñada para ayudarte a alcanzar tus objetivos con la guía de nuestros coaches.' }}</p>
<div class="flex items-center text-sm text-gray-600 dark:text-gray-400 mb-4 gap-4 flex-wrap">
<div class="flex items-center gap-1.5"><span class="material-symbols-outlined text-base">person</span>{{ $clase->entrenador->nombre ?? 'Equipo Extreme Body' }}</div>
<div class="flex items-center gap-1.5"><span class="material-symbols-outlined text-base">schedule</span>{{ $diasSemana[$clase->dia_semana] ?? ucfirst($clase->dia_semana) }}, {{ \Carbon\Carbon::parse($clase->hora_inicio)->format('H:i') }} - {{ \Carbon\Carbon::parse($clase->hora_fin)->format('H:i') }}</div>
</div>
<a href="{{ route('contacto') }}" class="w-full flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-[#0d1b12] text-sm font-bold leading-normal tracking-[0.015em] hover:opacity-90 transition-opacity">Inscribirse</a>
</div>
</div>
@endforeach
</div>
@else
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
<div class="flex flex-col rounded-xl border border-primary/20 bg-background-light dark:bg-black/20 overflow-hidden group">
<div class="w-full h-48 bg-cover bg-center" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuArJqq0gqjfXpIew2pUD5EK4pqaNcaa3FNHmvMh7nuJJLoPGLjpufJo3o1cmIb5iqwkJrI_vTlRvtPPjgNgnVqg4LurX52XNGUFOfh8z-I56iy-qKpnzd9KAWq-BZ2s3Wn42cmaStKHbQnqBQ7LDM9v_jVss2NnK9YwkXCLGBtvU84TQ3Yu2kvDCfvF94gzhS5Q_9U-c1iYOQusF9ggkzNqfNG-d1fDmCh_tubiO5jci8EAA1dzowCkPbDUIE1bltXQECCM8yrER9g");'></div>
<div class="p-6 flex flex-col flex-grow">
<span class="text-sm font-semibold text-primary mb-1">Yoga</span>
<h3 class="text-xl font-bold mb-2">Yoga Vinyasa Flow</h3>
<p class="text-gray-600 dark:text-gray-400 text-sm mb-4 flex-grow">Conecta cuerpo y mente a través de posturas fluidas sincronizadas con tu respiración. Ideal para mejorar flexibilidad y reducir el estrés.</p>
<div class="flex items-center text-sm text-gray-600 dark:text-gray-400 mb-4 gap-4">
<div class="flex items-center gap-1.5"><span class="material-symbols-outlined text-base">person</span> Ana Martínez</div>
<div class="flex items-center gap-1.5"><span class="material-symbols-outlined text-base">schedule</span> Martes, 9:00 AM</div>
</div>
@endif
<button class="w-full flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-[#0d1b12] text-sm font-bold leading-normal tracking-[0.015em] hover:opacity-90 transition-opacity">Inscribirse</button>
</div>
</div>
<div class="flex flex-col rounded-xl border border-primary/20 bg-background-light dark:bg-black/20 overflow-hidden group">
<div class="w-full h-48 bg-cover bg-center" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuD_rIqOSkxapac1yKJs1jVx8oPZYJiBTm25p-VOEiSo5IuSdvIFJh0QxGTK4fQw6k7fhUwAcT687AUCeXGZZeq3_1lmMOh9cUlV_15LcredXdYQu6tIXTBgtpUN2WLlbYnCMOsqyKUxqKjiMYp3x95gsio31ir00q5hKrVFQxliTW4viZH02FiwMGPHIRF_D45BhF8lQQ6Flk2lLSsuoI8fqo3UVz5E_KAcfYI4n9fLL3fyx6eYSvpFcoWmRS3yLeHILCJaEYPhGbk");'></div>
<div class="p-6 flex flex-col flex-grow">
<span class="text-sm font-semibold text-primary mb-1">HIIT</span>
<h3 class="text-xl font-bold mb-2">Total Body HIIT</h3>
<p class="text-gray-600 dark:text-gray-400 text-sm mb-4 flex-grow">Maximiza la quema de calorías con ráfagas cortas de ejercicio intenso. Un entrenamiento desafiante que mejora tu resistencia cardiovascular.</p>
<div class="flex items-center text-sm text-gray-600 dark:text-gray-400 mb-4 gap-4">
<div class="flex items-center gap-1.5"><span class="material-symbols-outlined text-base">person</span> Carlos Rivas</div>
<div class="flex items-center gap-1.5"><span class="material-symbols-outlined text-base">schedule</span> Lunes, 6:00 PM</div>
</div>
<button class="w-full flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-[#0d1b12] text-sm font-bold leading-normal tracking-[0.015em] hover:opacity-90 transition-opacity">Inscribirse</button>
</div>
</div>
<div class="flex flex-col rounded-xl border border-primary/20 bg-background-light dark:bg-black/20 overflow-hidden group">
<div class="w-full h-48 bg-cover bg-center" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDHHMH92pEQ8UjsTR4tUr4ArJOXKhVXd-AOra_tYD0X9i-6z5rT8mR8gCj-DuUb8isRQez-iLIRZU2FpTt23sIBXu_x2m2au7UxJOV0gbH7mzqg0AlbZUshlQ3x8V6KaNLDPvdCDH2wcl09YKxsAO4MLLzY6G8HJoFnKpy_ZOBQvH9_ztZcnGqqx5pAvVKoZxHGTKE67mLNPyh9pZZeWuC2zQSnAYFyGlUMKksBgVIQrzvicD3T3gu79wFd5HeRkdW2I-mIdnfGJrQ");'></div>
<div class="p-6 flex flex-col flex-grow">
<span class="text-sm font-semibold text-primary mb-1">Spinning</span>
<h3 class="text-xl font-bold mb-2">Rhythm Ride</h3>
<p class="text-gray-600 dark:text-gray-400 text-sm mb-4 flex-grow">Pedalea al ritmo de la música en una clase de ciclismo indoor llena de energía. Fortalece tus piernas y mejora tu capacidad aeróbica.</p>
<div class="flex items-center text-sm text-gray-600 dark:text-gray-400 mb-4 gap-4">
<div class="flex items-center gap-1.5"><span class="material-symbols-outlined text-base">person</span> Sofía Gómez</div>
<div class="flex items-center gap-1.5"><span class="material-symbols-outlined text-base">schedule</span> Miércoles, 7:00 AM</div>
</div>
<button class="w-full flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-[#0d1b12] text-sm font-bold leading-normal tracking-[0.015em] hover:opacity-90 transition-opacity">Inscribirse</button>
</div>
</div>
<div class="flex flex-col rounded-xl border border-primary/20 bg-background-light dark:bg-black/20 overflow-hidden group">
<div class="w-full h-48 bg-cover bg-center" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBXCbz0QuNRKcTn4vTNFnLSeG6y9HIelujH8JGEzRC9hQOmf47Nr1LPXvl_TBAvVhEP_GD1a_N1qyNGNu6m6NJp9EMrROOlYezY4RiSnSwnOpWXwzrXzmqk2kOq-kLGmPnGkF7cHXlLxVKCd-KTVJTRtxHC9DcpxdaTo8gWj-q8EV-SnnNozEUlySS2zxV58Rh2KhQnv60PTl9TxTdCm_D0ydJC3SxBapTUSCoq8RonWG0Doelj8qEGDTx9n0UYblRmQpqF8xJ__nE");'></div>
<div class="p-6 flex flex-col flex-grow">
<span class="text-sm font-semibold text-primary mb-1">Pilates</span>
<h3 class="text-xl font-bold mb-2">Core Pilates</h3>
<p class="text-gray-600 dark:text-gray-400 text-sm mb-4 flex-grow">Fortalece tu "powerhouse" (abdomen, espalda baja y glúteos) con ejercicios controlados que mejoran tu postura y estabilidad.</p>
<div class="flex items-center text-sm text-gray-600 dark:text-gray-400 mb-4 gap-4">
<div class="flex items-center gap-1.5"><span class="material-symbols-outlined text-base">person</span> Ana Martínez</div>
<div class="flex items-center gap-1.5"><span class="material-symbols-outlined text-base">schedule</span> Jueves, 10:00 AM</div>
</div>
<button class="w-full flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-[#0d1b12] text-sm font-bold leading-normal tracking-[0.015em] hover:opacity-90 transition-opacity">Inscribirse</button>
</div>
</div>
<div class="flex flex-col rounded-xl border border-primary/20 bg-background-light dark:bg-black/20 overflow-hidden group">
<div class="w-full h-48 bg-cover bg-center" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBXCbz0QuNRKcTn4vTNFnLSeG6y9HIelujH8JGEzRC9hQOmf47Nr1LPXvl_TBAvVhEP_GD1a_N1qyNGNu6m6NJp9EMrROOlYezY4RiSnSwnOpWXwzrXzmqk2kOq-kLGmPnGkF7cHXlLxVKCd-KTVJTRtxHC9DcpxdaTo8gWj-q8EV-SnnNozEUlySS2zxV58Rh2KhQnv60PTl9TxTdCm_D0ydJC3SxBapTUSCoq8RonWG0Doelj8qEGDTx9n0UYblRmQpqF8xJ__nE");'></div>
<div class="p-6 flex flex-col flex-grow">
<span class="text-sm font-semibold text-primary mb-1">Boxeo</span>
<h3 class="text-xl font-bold mb-2">Box Fit</h3>
<p class="text-gray-600 dark:text-gray-400 text-sm mb-4 flex-grow">Libera el estrés y ponte en forma con esta clase que combina técnicas de boxeo con acondicionamiento físico. No se requiere experiencia.</p>
<div class="flex items-center text-sm text-gray-600 dark:text-gray-400 mb-4 gap-4">
<div class="flex items-center gap-1.5"><span class="material-symbols-outlined text-base">person</span> Javier Luna</div>
<div class="flex items-center gap-1.5"><span class="material-symbols-outlined text-base">schedule</span> Viernes, 7:00 PM</div>
</div>
<button class="w-full flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-[#0d1b12] text-sm font-bold leading-normal tracking-[0.015em] hover:opacity-90 transition-opacity">Inscribirse</button>
</div>
</div>
<div class="flex flex-col rounded-xl border border-primary/20 bg-background-light dark:bg-black/20 overflow-hidden group">
<div class="w-full h-48 bg-cover bg-center" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBXCbz0QuNRKcTn4vTNFnLSeG6y9HIelujH8JGEzRC9hQOmf47Nr1LPXvl_TBAvVhEP_GD1a_N1qyNGNu6m6NJp9EMrROOlYezY4RiSnSwnOpWXwzrXzmqk2kOq-kLGmPnGkF7cHXlLxVKCd-KTVJTRtxHC9DcpxdaTo8gWj-q8EV-SnnNozEUlySS2zxV58Rh2KhQnv60PTl9TxTdCm_D0ydJC3SxBapTUSCoq8RonWG0Doelj8qEGDTx9n0UYblRmQpqF8xJ__nE");'></div>
<div class="p-6 flex flex-col flex-grow">
<span class="text-sm font-semibold text-primary mb-1">Spinning</span>
<h3 class="text-xl font-bold mb-2">Endurance Spin</h3>
<p class="text-gray-600 dark:text-gray-400 text-sm mb-4 flex-grow">Una sesión de ciclismo enfocada en la resistencia, con intervalos largos y sostenidos para mejorar tu capacidad cardiovascular y muscular.</p>
<div class="flex items-center text-sm text-gray-600 dark:text-gray-400 mb-4 gap-4">
<div class="flex items-center gap-1.5"><span class="material-symbols-outlined text-base">person</span> Sofía Gómez</div>
<div class="flex items-center gap-1.5"><span class="material-symbols-outlined text-base">schedule</span> Sábado, 11:00 AM</div>
</div>
<button class="w-full flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-[#0d1b12] text-sm font-bold leading-normal tracking-[0.015em] hover:opacity-90 transition-opacity">Inscribirse</button>
</div>
</div>
</div>
</div>
</section>
</main>
<footer class="bg-gray-100 dark:bg-black/20 text-[#0d1b12] dark:text-gray-300">
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12">
<div class="grid grid-cols-2 md:grid-cols-4 gap-8">
<div class="col-span-2 md:col-span-1">
<div class="flex items-center gap-4">
<span class="material-symbols-outlined text-primary text-4xl">fitness_center</span>
<h2 class="text-lg font-bold">EXTREME BODY</h2>
</div>
<p class="mt-4 text-sm text-gray-600 dark:text-gray-400">Transforma tu energía, transforma tu vida.</p>
</div>
<div>
<h3 class="text-sm font-semibold uppercase tracking-wider">Navegación</h3>
<ul class="mt-4 space-y-2">
<li><a class="text-sm text-gray-600 dark:text-gray-400 hover:text-primary" href="{{ route('espacios') }}">Instalaciones</a></li>
<li><a class="text-sm text-gray-600 dark:text-gray-400 hover:text-primary" href="{{ route('clases') }}">Clases</a></li>
<li><a class="text-sm text-gray-600 dark:text-gray-400 hover:text-primary" href="{{ route('membresia') }}">Precios</a></li>
<li><a class="text-sm text-gray-600 dark:text-gray-400 hover:text-primary" href="{{ route('contacto') }}">Contacto</a></li>
</ul>
</div>
<div>
<h3 class="text-sm font-semibold uppercase tracking-wider">Legal</h3>
<ul class="mt-4 space-y-2">
<li><a class="text-sm text-gray-600 dark:text-gray-400 hover:text-primary" href="#">Términos de Servicio</a></li>
<li><a class="text-sm text-gray-600 dark:text-gray-400 hover:text-primary" href="#">Política de Privacidad</a></li>
</ul>
</div>
<div>
<h3 class="text-sm font-semibold uppercase tracking-wider">Síguenos</h3>
<div class="mt-4 flex space-x-4">
<a class="text-gray-600 dark:text-gray-400 hover:text-primary" href="#">
<svg aria-hidden="true" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path clip-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" fill-rule="evenodd"></path></svg>
</a>
<a class="text-gray-600 dark:text-gray-400 hover:text-primary" href="#">
<svg aria-hidden="true" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.71v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"></path></svg>
</a>
<a class="text-gray-600 dark:text-gray-400 hover:text-primary" href="#">
<svg aria-hidden="true" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path clip-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.024.06 1.378.06 3.808s-.012 2.784-.06 3.808c-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.024.048-1.378.06-3.808.06s-2.784-.012-3.808-.06c-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.048-1.024-.06-1.378-.06-3.808s.012-2.784.06-3.808c.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 016.345 2.525c.636-.247 1.363-.416 2.427-.465C9.793 2.013 10.147 2 12.315 2zm-1.002 6.363a4.733 4.733 0 100 9.467 4.733 4.733 0 000-9.467zM12 15.433a3.433 3.433 0 110-6.866 3.433 3.433 0 010 6.866zm4.878-8.15a1.18 1.18 0 100-2.359 1.18 1.18 0 000 2.359z" fill-rule="evenodd"></path></svg>
</a>
</div>
</div>
</div>
<div class="mt-8 border-t border-primary/20 pt-8 text-center text-sm text-gray-500 dark:text-gray-400">
<p>© 2024 ExtremeBody. Todos los derechos reservados.</p>
</div>
</div>
</footer>
</div>

</body></html>