<!DOCTYPE html>
<html class="light" lang="es"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>EXTREME BODY - Ajustes</title>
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
<aside class="flex w-64 flex-col border-r border-border-light dark:border-border-dark bg-content-light dark:bg-content-dark p-4">
<div class="flex items-center gap-3 p-3">
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" data-alt="Green Gym Logo" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBTsb9ef60QI3Nc20DCAxb0pZB-K_6DetMci0GZsra_pyi7y9LlWuMqB4gZPDHX0LbxxG7-H6iVevfqacx4MAyWb_pCI6XJoLgtJIm9wXlzRmDTczghVqnYVyLe47K_HJYzqRFIDV1cij5sktg-RZauyAPJemYJ50jpCQKDgdoqhOA2MscJyG0gZhVzV5R5looqd1FBoxc_xJ7cIMt8ClCHoI5Emme70RzclnY_cfdCffLh2bQRwdhkxT0Jk5MhZwQupSxZ4A8-i2s");'></div>
<div class="flex flex-col">
<h1 class="text-text-light dark:text-text-dark text-base font-medium leading-normal">EXTREME BODY</h1>
<p class="text-primary/80 dark:text-primary/90 text-sm font-normal leading-normal">Panel de Administración</p>
</div>
</div>
<nav class="flex flex-col gap-2 mt-4 flex-grow">
<a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-accent-light dark:hover:bg-accent-dark" href="{{ route('admin.index') }}">
<span class="material-symbols-outlined regular text-xl">dashboard</span>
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
<a class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/20 text-text-light dark:text-text-dark" href="{{ route('admin.configuracion') }}">
<span class="material-symbols-outlined text-xl">settings</span>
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
<main class="flex-1 flex flex-col">
<header class="flex items-center justify-between whitespace-nowrap border-b border-border-light dark:border-border-dark px-6 py-3 bg-content-light dark:bg-content-dark">
<div class="flex items-center gap-8">
<h2 class="text-text-light dark:text-text-dark text-lg font-bold leading-tight tracking-[-0.015em]">Ajustes Generales</h2>
</div>
<div class="flex flex-1 items-center justify-end gap-4">
<button class="flex max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 w-10 bg-accent-light dark:bg-accent-dark text-text-light dark:text-text-dark hover:bg-accent-hover-light dark:hover:bg-accent-hover-dark">
<span class="material-symbols-outlined regular text-xl">notifications</span>
</button>
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" data-alt="User avatar image" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuD9MXuQU2Y_9lEUqTJSEMYf0HBNjkEj05iUQmvpR07zMLELEOG06AIQwqTC7EC7sUIzjiVqa7XCEDyhSc2Dx0vE8xLIBc7R5utRilEAV2CfCdPUTn6tBZ-RkcZMlc_bnYwK2SunBOj7Ay0KWukxnbWVOl25dZ-XUm7b6yhHm1sjMvL6DLCZLDQ435K0ToVhPC5Ys2u-jmZdo_WrNsQwNl4fl94VVIYy926JJwZvrpm_lTxGLc2iQlW-h7OI9mdeYdcW6nn7_dkPOUg");'></div>
</div>
</header>
<div class="p-6 flex-1 overflow-y-auto">
<div class="max-w-4xl mx-auto">
<div class="flex flex-col space-y-8">

<!-- Información del Gimnasio -->
<div class="bg-content-light dark:bg-content-dark rounded-xl border border-border-light dark:border-border-dark">
<div class="p-6 border-b border-border-light dark:border-border-dark">
<h3 class="text-lg font-bold">Información del Gimnasio</h3>
<p class="text-sm text-text-light/70 dark:text-text-dark/70 mt-1">Actualiza los datos públicos y la información de contacto del gimnasio.</p>
</div>

<div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
<div>
<label class="text-sm font-medium" for="gym-name">Nombre del Gimnasio</label>
<input class="form-input mt-2 w-full rounded-lg border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark focus:ring-primary focus:border-primary" id="gym-name" type="text" value="Green Gym"/>
</div>

<div>
<label class="text-sm font-medium" for="contact-email">Correo de Contacto</label>
<input class="form-input mt-2 w-full rounded-lg border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark focus:ring-primary focus:border-primary" id="contact-email" type="email" value="contact@greengym.com"/>
</div>

<div class="md:col-span-2">
<label class="text-sm font-medium" for="gym-address">Dirección</label>
<input class="form-input mt-2 w-full rounded-lg border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark focus:ring-primary focus:border-primary" id="gym-address" type="text" value="123 Wellness St, Fitness City, 45678"/>
</div>

<div class="md:col-span-2">
<label class="text-sm font-medium">Logo del Gimnasio</label>
<div class="mt-2 flex items-center gap-4">
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-16" data-alt="Green Gym Logo" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBTsb9ef60QI3Nc20DCAxb0pZB-K_6DetMci0GZsra_pyi7y9LlWuMqB4gZPDHX0LbxxG7-H6iVevfqacx4MAyWb_pCI6XJoLgtJIm9wXlzRmDTczghVqnYVyLe47K_HJYzqRFIDV1cij5sktg-RZauyAPJemYJ50jpCQKDgdoqhOA2MscJyG0gZhVzV5R5looqd1FBoxc_xJ7cIMt8ClCHoI5Emme70RzclnY_cfdCffLh2bQRwdhkxT0Jk5MhZwQupSxZ4A8-i2s");'></div>
<button class="rounded-lg h-10 px-4 border border-border-light dark:border-border-dark text-sm font-bold hover:bg-accent-light dark:hover:bg-accent-dark">Cambiar</button>
<button class="rounded-lg h-10 px-4 text-sm font-medium text-text-light/70 dark:text-text-dark/70 hover:underline">Eliminar</button>
</div>
</div>
</div>

<div class="px-6 py-4 bg-background-light dark:bg-accent-dark/40 rounded-b-xl border-t border-border-light dark:border-border-dark flex justify-end">
<button class="flex items-center justify-center gap-2 cursor-pointer rounded-lg h-10 bg-primary text-black px-4 text-sm font-bold">Guardar Cambios</button>
</div>
</div>

<!-- Notificaciones -->
<div class="bg-content-light dark:bg-content-dark rounded-xl border border-border-light dark:border-border-dark">
<div class="p-6 border-b border-border-light dark:border-border-dark">
<h3 class="text-lg font-bold">Notificaciones</h3>
<p class="text-sm text-text-light/70 dark:text-text-dark/70 mt-1">Gestiona cuándo y cómo recibes notificaciones.</p>
</div>

<div class="p-6 space-y-4">

<div class="flex items-center justify-between">
<div>
<p class="font-medium">Nuevos registros de miembros</p>
<p class="text-sm text-text-light/70 dark:text-text-dark/70">Enviar un correo cuando un nuevo miembro se registre.</p>
</div>
<button class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 bg-primary dark:bg-primary" role="switch" type="button">
<span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out translate-x-5"></span>
</button>
</div>

<div class="flex items-center justify-between">
<div>
<p class="font-medium">Confirmaciones de reserva de clases</p>
<p class="text-sm text-text-light/70 dark:text-text-dark/70">Enviar una notificación por cada nueva reserva.</p>
</div>
<button class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 bg-gray-200 dark:bg-accent-dark" role="switch" type="button">
<span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out translate-x-0"></span>
</button>
</div>

<div class="flex items-center justify-between">
<div>
<p class="font-medium">Renovaciones de membresía</p>
<p class="text-sm text-text-light/70 dark:text-text-dark/70">Notificar a los administradores sobre renovaciones próximas.</p>
</div>
<button class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 bg-primary dark:bg-primary" role="switch" type="button">
<span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out translate-x-5"></span>
</button>
</div>

</div>

<div class="px-6 py-4 bg-background-light dark:bg-accent-dark/40 rounded-b-xl border-t border-border-light dark:border-border-dark flex justify-end">
<button class="flex items-center justify-center gap-2 cursor-pointer rounded-lg h-10 bg-primary text-black px-4 text-sm font-bold">Guardar Cambios</button>
</div>
</div>

<!-- Pagos -->
<div class="bg-content-light dark:bg-content-dark rounded-xl border border-border-light dark:border-border-dark">
<div class="p-6 border-b border-border-light dark:border-border-dark">
<h3 class="text-lg font-bold">Ajustes de Pago</h3>
<p class="text-sm text-text-light/70 dark:text-text-dark/70 mt-1">Configura los métodos de pago y la moneda.</p>
</div>

<div class="p-6">
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div>
<label class="text-sm font-medium" for="payment-gateway">Método de Pago</label>
<select class="form-select mt-2 w-full rounded-lg border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark focus:ring-primary focus:border-primary" id="payment-gateway">
<option selected="">Stripe</option>
<option>PayPal</option>
<option>Square</option>
</select>
</div>

<div>
<label class="text-sm font-medium" for="currency">Moneda</label>
<select class="form-select mt-2 w-full rounded-lg border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark focus:ring-primary focus:border-primary" id="currency">
<option>GBP (£)</option>
<option selected="">USD ($)</option>
<option>EUR (€)</option>
</select>
</div>
</div>
</div>

<div class="px-6 py-4 bg-background-light dark:bg-accent-dark/40 rounded-b-xl border-t border-border-light dark:border-border-dark flex justify-end">
<button class="flex items-center justify-center gap-2 cursor-pointer rounded-lg h-10 bg-primary text-black px-4 text-sm font-bold">Guardar Cambios</button>
</div>
</div>

</div>
</div>
</div>
</main>
</div>

</body></html>
