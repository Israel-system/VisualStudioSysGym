<!DOCTYPE html>
<html class="light" lang="es"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>EXTREME BODY - Reportes</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@100..900&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 1,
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
<a class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/20 text-text-light dark:text-text-dark" href="{{ route('admin.reportes') }}">
<span class="material-symbols-outlined text-xl">bar_chart</span>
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
<main class="flex-1 flex flex-col">
<header class="flex items-center justify-between whitespace-nowrap border-b border-border-light dark:border-border-dark px-6 py-3 bg-content-light dark:bg-content-dark">
<div class="flex items-center gap-8">
<h2 class="text-text-light dark:text-text-dark text-lg font-bold leading-tight tracking-[-0.015em]">Reportes y Analíticas</h2>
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
<div class="p-6 flex-1 overflow-y-auto">
<div class="bg-content-light dark:bg-content-dark rounded-xl border border-border-light dark:border-border-dark p-6 mb-6">
<h3 class="text-text-light dark:text-text-dark text-xl font-bold leading-tight tracking-[-0.015em] mb-4">Generar Reporte</h3>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
<div>
<label class="block text-sm font-medium text-text-light/80 dark:text-text-dark/80 mb-1" for="reportType">Tipo de Reporte</label>
<select class="form-select w-full rounded-lg border-border-light dark:border-border-dark bg-accent-light dark:bg-accent-dark focus:ring-primary focus:border-primary" id="reportType">
<option>Analítica de Membresías</option>
<option>Asistencia a Clases</option>
<option>Ingresos</option>
<option>Rendimiento de Entrenadores</option>
</select>
</div>
<div>
<label class="block text-sm font-medium text-text-light/80 dark:text-text-dark/80 mb-1" for="dateRange">Rango de Fechas</label>
<select class="form-select w-full rounded-lg border-border-light dark:border-border-dark bg-accent-light dark:bg-accent-dark focus:ring-primary focus:border-primary" id="dateRange">
<option>Últimos 7 días</option>
<option selected="">Últimos 30 días</option>
<option>Últimos 90 días</option>
<option>Rango Personalizado</option>
</select>
</div>
<div>
<label class="block text-sm font-medium text-text-light/80 dark:text-text-dark/80 mb-1" for="format">Formato</label>
<select class="form-select w-full rounded-lg border-border-light dark:border-border-dark bg-accent-light dark:bg-accent-dark focus:ring-primary focus:border-primary" id="format">
<option>Ver en Panel</option>
<option>Exportar como PDF</option>
<option>Exportar como CSV</option>
</select>
</div>
<button class="flex items-center justify-center gap-2 cursor-pointer rounded-lg h-10 bg-primary text-black px-4 text-sm font-bold w-full lg:w-auto">
<span class="material-symbols-outlined regular text-lg">summarize</span>
    Generar
</button>
</div>
</div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
<div class="lg:col-span-2 flex flex-col gap-6 bg-content-light dark:bg-content-dark rounded-xl border border-border-light dark:border-border-dark p-6">
<div class="flex items-center justify-between">
<h3 class="text-text-light dark:text-text-dark text-xl font-bold leading-tight tracking-[-0.015em]">Crecimiento de Membresías</h3>
<div class="flex items-center gap-4 text-sm">
<div class="flex items-center gap-2"><span class="size-2.5 rounded-full bg-primary"></span>Nuevos</div>
<div class="flex items-center gap-2"><span class="size-2.5 rounded-full bg-red-400"></span>Cancelaciones</div>
</div>
</div>
<div class="w-full h-72 bg-accent-light dark:bg-accent-dark rounded-lg flex items-center justify-center">
<p class="text-text-light/50 dark:text-text-dark/50">Área de Gráfica</p>
</div>
</div>
<div class="bg-content-light dark:bg-content-dark rounded-xl border border-border-light dark:border-border-dark p-6">
<h3 class="text-text-light dark:text-text-dark text-xl font-bold leading-tight tracking-[-0.015em] pb-4">Estadísticas de Membresías</h3>
<div class="flex flex-col gap-5">
<div class="flex justify-between items-center">
<p class="font-medium">Nuevos Miembros</p>
<p class="text-lg font-bold">82 <span class="text-sm font-medium text-green-600 dark:text-green-500">(+12%)</span></p>
</div>
<div class="flex justify-between items-center">
<p class="font-medium">Cancelaciones</p>
<p class="text-lg font-bold">15 <span class="text-sm font-medium text-red-500">(-3%)</span></p>
</div>
<div class="flex justify-between items-center">
<p class="font-medium">Renovaciones</p>
<p class="text-lg font-bold">120 <span class="text-sm font-medium text-green-600 dark:text-green-500">(+5%)</span></p>
</div>
<div class="flex justify-between items-center">
<p class="font-medium">Total Activos</p>
<p class="text-lg font-bold">1,234</p>
</div>
<div class="flex justify-between items-center">
<p class="font-medium">Tasa de Conversión</p>
<p class="text-lg font-bold">25%</p>
</div>
</div>
</div>
<div class="lg:col-span-3 bg-content-light dark:bg-content-dark rounded-xl border border-border-light dark:border-border-dark p-6">
<div class="flex items-center justify-between pb-4">
<h3 class="text-text-light dark:text-text-dark text-xl font-bold leading-tight tracking-[-0.015em]">Clases Populares</h3>
<button class="flex items-center gap-2 cursor-pointer rounded-lg h-9 border border-border-light dark:border-border-dark hover:bg-accent-light dark:hover:bg-accent-dark px-3 text-sm font-medium">
    Ver Reporte Completo
    <span class="material-symbols-outlined regular text-base">arrow_forward</span>
</button>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left">
<thead class="border-b border-border-light dark:border-border-dark">
<tr>
<th class="py-2 px-3 text-sm font-semibold text-text-light/70 dark:text-text-dark/70">Nombre de la Clase</th>
<th class="py-2 px-3 text-sm font-semibold text-text-light/70 dark:text-text-dark/70">Entrenador(a)</th>
<th class="py-2 px-3 text-sm font-semibold text-text-light/70 dark:text-text-dark/70 text-center">Asistencia Promedio</th>
<th class="py-2 px-3 text-sm font-semibold text-text-light/70 dark:text-text-dark/70 text-center">Capacidad Ocupada</th>
</tr>
</thead>
<tbody>
<tr class="border-b border-border-light dark:border-border-dark hover:bg-accent-light dark:hover:bg-accent-dark">
<td class="py-3 px-3 font-medium">Circuito HIIT</td>
<td class="py-3 px-3 text-text-light/80 dark:text-text-dark/80">Mark Johnson</td>
<td class="py-3 px-3 text-center">18 / 20</td>
<td class="py-3 px-3">
<div class="w-full bg-accent-dark dark:bg-accent-light/10 rounded-full h-2">
<div class="bg-primary h-2 rounded-full" style="width: 90%"></div>
</div>
</td>
</tr>
<tr class="border-b border-border-light dark:border-border-dark hover:bg-accent-light dark:hover:bg-accent-dark">
<td class="py-3 px-3 font-medium">Yoga Flow</td>
<td class="py-3 px-3 text-text-light/80 dark:text-text-dark/80">Anna Lee</td>
<td class="py-3 px-3 text-center">22 / 25</td>
<td class="py-3 px-3">
<div class="w-full bg-accent-dark dark:bg-accent-light/10 rounded-full h-2">
<div class="bg-primary h-2 rounded-full" style="width: 88%"></div>
</div>
</td>
</tr>
<tr class="border-b border-border-light dark:border-border-dark hover:bg-accent-light dark:hover:bg-accent-dark">
<td class="py-3 px-3 font-medium">CrossFit</td>
<td class="py-3 px-3 text-text-light/80 dark:text-text-dark/80">Mike Ross</td>
<td class="py-3 px-3 text-center">12 / 15</td>
<td class="py-3 px-3">
<div class="w-full bg-accent-dark dark:bg-accent-light/10 rounded-full h-2">
<div class="bg-primary h-2 rounded-full" style="width: 80%"></div>
</div>
</td>
</tr>
<tr class="hover:bg-accent-light dark:hover:bg-accent-dark">
<td class="py-3 px-3 font-medium">Spinning</td>
<td class="py-3 px-3 text-text-light/80 dark:text-text-dark/80">Chloe Davis</td>
<td class="py-3 px-3 text-center">14 / 20</td>
<td class="py-3 px-3">
<div class="w-full bg-accent-dark dark:bg-accent-light/10 rounded-full h-2">
<div class="bg-primary h-2 rounded-full" style="width: 70%"></div>
</div>
</td>
</tr>
</tbody>
</table>
</div>
</div>
</div>
</div>
</main>
</div>

</body></html>
