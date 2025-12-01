<!DOCTYPE html>

<html class="light" lang="es"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>EXTREME BODY - Panel de Administración</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@100..900&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style>
        .material-symbols-outlined {
            font-variation-settings:
            'FILL' 1,
            'wght' 400,
            'GRAD' 0,
            'opsz' 24;
        }
        .material-symbols-outlined.regular {
             font-variation-settings: 'FILL' 0;
        }
    </style>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              "primary": "#13ec5b",
              "background-light": "#f6f8f6",
              "background-dark": "#102216",
              "content-light": "#ffffff",
              "content-dark": "#1a2c20",
              "text-light": "#0d1b12",
              "text-dark": "#e7f3eb",
              "border-light": "#e7f3eb",
              "border-dark": "#2a3c30",
              "accent-light": "#e7f3eb",
              "accent-dark": "#2a3c30",
              "accent-hover-light": "#cfe7d7",
              "accent-hover-dark": "#3a4c40",
            },
            fontFamily: {
              "display": ["Lexend", "sans-serif"]
            },
            borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
          },
        },
      }
    </script>
</head>
<body class="font-display bg-background-light dark:bg-background-dark text-text-light dark:text-text-dark">
<div class="flex min-h-screen w-full">
<!-- SideNavBar -->
<aside class="flex w-64 flex-col border-r border-border-light dark:border-border-dark bg-content-light dark:bg-content-dark p-4">
<div class="flex items-center gap-3 p-3">
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" data-alt="Green Gym Logo" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBTsb9ef60QI3Nc20DCAxb0pZB-K_6DetMci0GZsra_pyi7y9LlWuMqB4gZPDHX0LbxxG7-H6iVevfqacx4MAyWb_pCI6XJoLgtJIm9wXlzRmDTczghVqnYVyLe47K_HJYzqRFIDV1cij5sktg-RZauyAPJemYJ50jpCQKDgdoqhOA2MscJyG0gZhVzV5R5looqd1FBoxc_xJ7cIMt8ClCHoI5Emme70RzclnY_cfdCffLh2bQRwdhkxT0Jk5MhZwQupSxZ4A8-i2s");'></div>
<div class="flex flex-col">
<h1 class="text-text-light dark:text-text-dark text-base font-medium leading-normal">Green Gym</h1>
<p class="text-primary/80 dark:text-primary/90 text-sm font-normal leading-normal">Panel de Administración</p>
</div>
</div>
<nav class="flex flex-col gap-2 mt-4 flex-grow">
<a class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/20 text-text-light dark:text-text-dark" href="{{ route('admin.index') }}">
<span class="material-symbols-outlined text-xl">dashboard</span>
<p class="text-sm font-medium leading-normal">Panel</p>
</a>
<a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-accent-light dark:hover:bg-accent-dark" href="{{ route('admin.miembros') }}">
<span class="material-symbols-outlined regular text-xl">group</span>
<p class="text-sm font-medium leading-normal">Miembros</p>
</a>
<a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-accent-light dark:hover:bg-accent-dark" href="{{ route('admin.clases') }}">
<span class="material-symbols-outlined regular text-xl">calendar_month</span>
<p class="text-sm font-medium leading-normal">Clases</p>
</a>
<a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-accent-light dark:hover:bg-accent-dark" href="{{ route('admin.entrenadores') }}">
<span class="material-symbols-outlined regular text-xl">sports_gymnastics</span>
<p class="text-sm font-medium leading-normal">Entrenadores</p>
</a>
<a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-accent-light dark:hover:bg-accent-dark" href="{{ route('admin.reportes') }}">
<span class="material-symbols-outlined regular text-xl">bar_chart</span>
<p class="text-sm font-medium leading-normal">Reportes</p>
</a>
<a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-accent-light dark:hover:bg-accent-dark" href="{{ route('admin.configuracion') }}">
<span class="material-symbols-outlined regular text-xl">settings</span>
<p class="text-sm font-medium leading-normal">Ajustes</p>
</a>
</nav>
<div class="flex flex-col gap-1">
<form action="{{ route('logout') }}" method="POST" class="inline">
@csrf
<button type="submit" class="flex w-full items-center gap-3 px-3 py-2 rounded-lg hover:bg-accent-light dark:hover:bg-accent-dark text-left">
<span class="material-symbols-outlined regular text-xl">logout</span>
<p class="text-sm font-medium leading-normal">Cerrar sesión</p>
</button>
</form>
</div>
</aside>

<!-- Main Content -->
<main class="flex-1 flex flex-col">
<!-- TopNavBar -->
<header class="flex items-center justify-between whitespace-nowrap border-b border-border-light dark:border-border-dark px-6 py-3 bg-content-light dark:bg-content-dark">
<div class="flex items-center gap-8">
<h2 class="text-text-light dark:text-text-dark text-lg font-bold leading-tight tracking-[-0.015em]">Panel</h2>
</div>
<div class="flex flex-1 items-center justify-end gap-4">
<label class="flex flex-col min-w-40 !h-10 max-w-64">
<div class="flex w-full flex-1 items-stretch rounded-lg h-full bg-accent-light dark:bg-accent-dark">
<div class="text-text-light/70 dark:text-text-dark/70 flex items-center justify-center pl-3">
<span class="material-symbols-outlined regular text-xl">search</span>
</div>
<input class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-text-light dark:text-text-dark focus:outline-0 focus:ring-0 border-none bg-transparent h-full placeholder:text-text-light/70 dark:placeholder:text-text-dark/70 px-2 text-base font-normal leading-normal" placeholder="Buscar..." value=""/>
</div>
</label>
<button class="flex max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 w-10 bg-accent-light dark:bg-accent-dark text-text-light dark:text-text-dark hover:bg-accent-hover-light dark:hover:bg-accent-hover-dark">
<span class="material-symbols-outlined regular text-xl">notifications</span>
</button>
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" data-alt="User avatar image" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuD9MXuQU2Y_9lEUqTJSEMYf0HBNjkEj05iUQmvpR07zMLELEOG06AIQwqTC7EC7sUIzjiVqa7XCEDyhSc2Dx0vE8xLIBc7R5utRilEAV2CfCdPUTn6tBZ-RkcZMlc_bnYwK2SunBOj7Ay0KWukxnbWVOl25dZ-XUm7b6yhHm1sjMvL6DLCZLDQ435K0ToVhPC5Ys2u-jmZdo_WrNsQwNl4fl94VVIYy926JJwZvrpm_lTxGLc2iQlW-h7OI9mdeYdcW6nn7_dkPOUg");'></div>
</div>
</header>

<!-- Page Content -->
<div class="p-6 flex-1 overflow-y-auto">

@if(session('success'))
<div class="mb-6 rounded-lg bg-green-100 border border-green-400 text-green-700 px-4 py-3">
{{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="mb-6 rounded-lg bg-red-100 border border-red-400 text-red-700 px-4 py-3">
{{ session('error') }}
</div>
@endif

@if(!empty($missingTables))
<div class="mb-6 rounded-lg bg-yellow-100 border border-yellow-400 text-yellow-800 px-4 py-3">
    Las siguientes tablas no existen en la base de datos: <strong>{{ implode(', ', $missingTables) }}</strong>.<br>
    Ejecuta <code>php artisan migrate</code> o importa el archivo <code>BASE_DE_DATOS_SQL.sql</code> para crearlas.
</div>
@endif

<!-- Stats -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
<div class="flex flex-col gap-2 rounded-xl p-6 border border-border-light dark:border-border-dark bg-content-light dark:bg-content-dark">
<p class="text-text-light dark:text-text-dark text-base font-medium leading-normal">Miembros Activos</p>
<p class="text-text-light dark:text-text-dark tracking-light text-3xl font-bold leading-tight">{{ number_format($stats['miembros_activos'] ?? 0) }}</p>
<p class="text-green-600 dark:text-green-500 text-sm font-medium leading-normal">Miembros registrados</p>
</div>

<div class="flex flex-col gap-2 rounded-xl p-6 border border-border-light dark:border-border-dark bg-content-light dark:bg-content-dark">
<p class="text-text-light dark:text-text-dark text-base font-medium leading-normal">Clases Activas</p>
<p class="text-text-light dark:text-text-dark tracking-light text-3xl font-bold leading-tight">{{ number_format($stats['clases_hoy'] ?? 0) }}</p>
<p class="text-green-600 dark:text-green-500 text-sm font-medium leading-normal">Clases programadas</p>
</div>

<div class="flex flex-col gap-2 rounded-xl p-6 border border-border-light dark:border-border-dark bg-content-light dark:bg-content-dark">
<p class="text-text-light dark:text-text-dark text-base font-medium leading-normal">Nuevos Miembros</p>
<p class="text-text-light dark:text-text-dark tracking-light text-3xl font-bold leading-tight">{{ number_format($stats['nuevos_miembros'] ?? 0) }}</p>
<p class="text-green-600 dark:text-green-500 text-sm font-medium leading-normal">Este mes</p>
</div>

<div class="flex flex-col gap-2 rounded-xl p-6 border border-border-light dark:border-border-dark bg-content-light dark:bg-content-dark">
<p class="text-text-light dark:text-text-dark text-base font-medium leading-normal">Entrenadores</p>
<p class="text-text-light dark:text-text-dark tracking-light text-3xl font-bold leading-tight">{{ number_format($stats['entrenadores'] ?? 0) }}</p>
<p class="text-green-600 dark:text-green-500 text-sm font-medium leading-normal">Disponibles</p>
</div>
</div>

<!-- Main Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">

<!-- Left Column -->
<div class="lg:col-span-2 flex flex-col gap-6">

<div class="bg-content-light dark:bg-content-dark rounded-xl border border-border-light dark:border-border-dark p-6">
<div class="flex items-center justify-between pb-4">
<h2 class="text-text-light dark:text-text-dark text-xl font-bold leading-tight tracking-[-0.015em]">Horario de Clases</h2>
<button class="flex items-center gap-2 cursor-pointer rounded-lg h-10 bg-primary text-black px-4 text-sm font-bold">
<span class="material-symbols-outlined regular text-lg">add</span>
Nueva Clase
</button>
</div>

<!-- Calendar -->
<div class="flex min-w-72 flex-1 flex-col gap-0.5">
<div class="flex items-center p-1 justify-between">
<button class="flex size-10 items-center justify-center rounded-full hover:bg-accent-light dark:hover:bg-accent-dark">
<span class="material-symbols-outlined regular text-lg">chevron_left</span>
</button>
<p class="text-text-light dark:text-text-dark text-base font-bold leading-tight flex-1 text-center">Marzo 2024</p>
<button class="flex size-10 items-center justify-center rounded-full hover:bg-accent-light dark:hover:bg-accent-dark">
<span class="material-symbols-outlined regular text-lg">chevron_right</span>
</button>
</div>

<div class="grid grid-cols-7 text-center">
<p class="text-text-light/70 dark:text-text-dark/70 text-xs font-bold uppercase py-3">Dom</p>
<p class="text-text-light/70 dark:text-text-dark/70 text-xs font-bold uppercase py-3">Lun</p>
<p class="text-text-light/70 dark:text-text-dark/70 text-xs font-bold uppercase py-3">Mar</p>
<p class="text-text-light/70 dark:text-text-dark/70 text-xs font-bold uppercase py-3">Mié</p>
<p class="text-text-light/70 dark:text-text-dark/70 text-xs font-bold uppercase py-3">Jue</p>
<p class="text-text-light/70 dark:text-text-dark/70 text-xs font-bold uppercase py-3">Vie</p>
<p class="text-text-light/70 dark:text-text-dark/70 text-xs font-bold uppercase py-3">Sáb</p>

<!-- días iguales, solo numerados -->
… (todo idéntico, solo traducción)

</div>
</div>
</div>
</div>

<!-- Right Column: Today's Classes -->
<div class="bg-content-light dark:bg-content-dark rounded-xl border border-border-light dark:border-border-dark p-6">
<h2 class="text-text-light dark:text-text-dark text-xl font-bold leading-tight tracking-[-0.015em] pb-4">Clases de Hoy</h2>

<div class="flex flex-col gap-4">

<div class="flex items-center gap-4 p-3 rounded-lg bg-accent-light dark:bg-accent-dark">
<div class="flex-shrink-0 w-12 text-center">
<p class="text-sm font-medium text-text-light/80 dark:text-text-dark/80">09:00</p>
<p class="text-xs text-text-light/60 dark:text-text-dark/60">AM</p>
</div>
<div class="w-1 h-10 bg-primary rounded-full"></div>
<div>
<p class="font-semibold">Yoga Flow</p>
<p class="text-sm text-text-light/80 dark:text-text-dark/80">con Anna Lee</p>
</div>
</div>

<div class="flex items-center gap-4 p-3 rounded-lg bg-accent-light dark:bg-accent-dark">
<div class="flex-shrink-0 w-12 text-center">
<p class="text-sm font-medium text-text-light/80 dark:text-text-dark/80">11:00</p>
<p class="text-xs text-text-light/60 dark:text-text-dark/60">AM</p>
</div>
<div class="w-1 h-10 bg-blue-400 rounded-full"></div>
<div>
<p class="font-semibold">Circuito HIIT</p>
<p class="text-sm text-text-light/80 dark:text-text-dark/80">con Mark Johnson</p>
</div>
</div>

<div class="flex items-center gap-4 p-3 rounded-lg bg-accent-light dark:bg-accent-dark">
<div class="flex-shrink-0 w-12 text-center">
<p class="text-sm font-medium text-text-light/80 dark:text-text-dark/80">01:00</p>
<p class="text-xs text-text-light/60 dark:text-text-dark/60">PM</p>
</div>
<div class="w-1 h-10 bg-purple-400 rounded-full"></div>
<div>
<p class="font-semibold">Spinning</p>
<p class="text-sm text-text-light/80 dark:text-text-dark/80">con Chloe Davis</p>
</div>
</div>

<div class="flex items-center gap-4 p-3 rounded-lg bg-accent-light dark:bg-accent-dark">
<div class="flex-shrink-0 w-12 text-center">
<p class="text-sm font-medium text-text-light/80 dark:text-text-dark/80">05:30</p>
<p class="text-xs text-text-light/60 dark:text-text-dark/60">PM</p>
</div>
<div class="w-1 h-10 bg-orange-400 rounded-full"></div>
<div>
<p class="font-semibold">CrossFit</p>
<p class="text-sm text-text-light/80 dark:text-text-dark/80">con Mike Ross</p>
</div>
</div>

<a class="text-center text-sm font-bold text-primary hover:underline mt-2" href="#">Ver todas las clases</a>

</div>
</div>

</div>
</div>

</main>
</div>
</body></html>
