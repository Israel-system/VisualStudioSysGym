<!DOCTYPE html>
<html class="light" lang="es"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>EXTREME BODY - Gestión de Clases</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@100..900&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 1,'wght' 400,'GRAD' 0,'opsz' 24; }
        .material-symbols-outlined.regular { font-variation-settings: 'FILL' 0; }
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
                    fontFamily: { "display": ["Lexend", "sans-serif"] },
                    borderRadius: { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" }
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
<a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-accent-light dark:hover:bg-accent-dark" href="{{ route('admin.index') }}"><span class="material-symbols-outlined regular text-xl">dashboard</span><p class="text-sm font-medium leading-normal">Panel</p></a>
<a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-accent-light dark:hover:bg-accent-dark" href="{{ route('admin.miembros') }}"><span class="material-symbols-outlined regular text-xl">group</span><p class="text-sm font-medium leading-normal">Miembros</p></a>
<a class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/20 text-text-light dark:text-text-dark" href="{{ route('admin.clases') }}"><span class="material-symbols-outlined text-xl">calendar_month</span><p class="text-sm font-medium leading-normal">Clases</p></a>
<a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-accent-light dark:hover:bg-accent-dark" href="{{ route('admin.entrenadores') }}"><span class="material-symbols-outlined regular text-xl">sports_gymnastics</span><p class="text-sm font-medium leading-normal">Entrenadores</p></a>
<a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-accent-light dark:hover:bg-accent-dark" href="{{ route('admin.reportes') }}"><span class="material-symbols-outlined regular text-xl">bar_chart</span><p class="text-sm font-medium leading-normal">Reportes</p></a>
<a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-accent-light dark:hover:bg-accent-dark" href="{{ route('admin.configuracion') }}"><span class="material-symbols-outlined regular text-xl">settings</span><p class="text-sm font-medium leading-normal">Ajustes</p></a>
</nav>
<div class="flex flex-col gap-1">
<form action="{{ route('logout') }}" method="POST" class="inline">@csrf<button type="submit" class="flex w-full items-center gap-3 px-3 py-2 rounded-lg hover:bg-accent-light                                                                dark:hover:bg-accent-dark text-left"><span class="material-symbols-outlined regular text-xl">logout</span><p class="text-sm font-medium leading-normal">Cerrar sesión</p></button></form>
</div>
</aside>
<main class="flex-1 flex flex-col">
<header class="flex items-center justify-between whitespace-nowrap border-b border-border-light dark:border-border-dark px-6 py-3 bg-content-light dark:bg-content-dark">
<div class="flex items-center gap-8"><h2 class="text-text-light dark:text-text-dark text-lg font-bold leading-tight tracking-[-0.015em]">Gestión de Clases</h2></div>
<div class="flex flex-1 items-center justify-end gap-4">
<button onclick="abrirModalClase()" class="flex items-center gap-2 cursor-pointer rounded-lg h-10 bg-primary text-black px-4 text-sm font-bold"><span class="material-symbols-outlined regular text-lg">add</span>Nueva Clase</button>
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" data-alt="User avatar image" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuD9MXuQU2Y_9lEUqTJSEMYf0HBNjkEj05iUQmvpR07zMLELEOG06AIQwQTC7EC7sUIzjiVqa7XCEDyhSc2Dx0vE8xLIBc7R5utRilEAV2CfCdPUTn6tBZ-RkcZMlc_bnYwK2SunBOj7Ay0KWukxnbWVOl25dZ-XUm7b6yhHm1sjMvL6DLCZLDQ435K0ToVhPC5Ys2u-jmZdo_WrNsQwNl4fl94VVIYy926JJwZvrpm_lTxGLc2iQlW-h7OI9mdeYdcW6nn7_dkPOUg");'></div>
</div>
</header>
<div class="p-6 flex-1 overflow-y-auto">
@if(session('success'))<div class="mb-6 rounded-lg bg-green-100 border border-green-400 text-green-700 px-4 py-3">{{ session('success') }}</div>@endif
@if(session('error'))<div class="mb-6 rounded-lg bg-red-100 border border-red-400 text-red-700 px-4 py-3">{{ session('error') }}</div>@endif
@if(!empty($tablaFaltante))<div class="mb-6 rounded-lg bg-yellow-100 border border-yellow-400 text-yellow-800 px-4 py-3">La tabla <strong>clases</strong> no existe en la base de datos. Ejecuta <code>php artisan migrate</code> o importa <code>BASE_DE_DATOS_SQL.sql</code>.</div>@endif
<div class="bg-content-light dark:bg-content-dark rounded-xl border border-border-light dark:border-border-dark p-6">
<form method="GET" action="{{ route('admin.clases') }}" class="flex flex-col lg:flex-row gap-4 items-center justify-between pb-4">
<div class="flex flex-col md:flex-row gap-4 w-full">
<label class="flex flex-col min-w-40 flex-grow">
<div class="flex w-full flex-1 items-stretch rounded-lg h-10 bg-accent-light dark:bg-accent-dark">
<div class="text-text-light/70 dark:text-text-dark/70 flex items-center justify-center pl-3"><span class="material-symbols-outlined regular text-xl">search</span></div>
<input name="search" class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-text-light dark:text-text-dark focus:outline-0 focus:ring-0 border-none bg-transparent h-full placeholder:text-text-light/70 dark:placeholder:text-text-dark/70 px-2 text-sm font-normal" placeholder="Buscar por nombre..." value="{{ request('search') }}"/>
</div>
</label>
<select name="tipo" class="rounded-lg h-10 border border-border-light dark:border-border-dark bg-content-light dark:bg-content-dark px-4 text-sm">
<option value="">Todos los tipos</option>
@foreach(($clases ?? collect())->pluck('tipo')->filter()->unique() as $tipo)
<option value="{{ $tipo }}" @selected(request('tipo') === $tipo)>{{ $tipo }}</option>
@endforeach
</select>
</div>
<button type="submit" class="flex items-center gap-2 cursor-pointer rounded-lg h-10 border border-border-light dark:border-border-dark bg-content-light dark:bg-content-dark px-4 text-sm font-medium hover:bg-accent-light dark:hover:bg-accent-dark"><span class="material-symbols-outlined regular text-lg">filter_list</span>Filtrar</button>
</form>
<div class="overflow-x-auto">
<table class="w-full text-left">
<thead>
<tr class="border-b border-border-light dark:border-border-dark">
<th class="p-3 text-sm font-semibold text-text-light/70 dark:text-text-dark/70">Clase</th>
<th class="p-3 text-sm font-semibold text-text-light/70 dark:text-text-dark/70">Instructor</th>
<th class="p-3 text-sm font-semibold text-text-light/70 dark:text-text-dark/70">Horario</th>
<th class="p-3 text-sm font-semibold text-text-light/70 dark:text-text-dark/70">Capacidad</th>
<th class="p-3 text-sm font-semibold text-text-light/70 dark:text-text-dark/70">Estado</th>
<th class="p-3 text-sm font-semibold text-text-light/70 dark:text-text-dark/70 text-right">Acciones</th>
</tr>
</thead>
<tbody>
@forelse($clases ?? [] as $clase)
<tr class="border-b border-border-light dark:border-border-dark">
<td class="p-3"><p class="font-medium">{{ $clase->nombre }}</p><p class="text-xs text-text-light/60 dark:text-text-dark/70">{{ $clase->tipo ?? 'Sin tipo' }}</p></td>
<td class="p-3 text-sm">{{ $clase->entrenador->nombre ?? 'Sin asignar' }}</td>
<td class="p-3 text-sm">{{ ucfirst($clase->dia_semana) }} · {{ \Carbon\Carbon::parse($clase->hora_inicio)->format('H:i') }} - {{ \Carbon\Carbon::parse($clase->hora_fin)->format('H:i') }}</td>
<td class="p-3 text-sm">{{ $clase->capacidad_actual ?? 0 }} / {{ $clase->capacidad_maxima }}</td>
<td class="p-3">@if($clase->activa)<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200">Activa</span>@else<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-200 dark:bg-gray-800 text-gray-700 dark:text-gray-300">Inactiva</span>@endif</td>
<td class="p-3 text-right">
<div class="flex justify-end gap-2">
<button type="button" onclick='editarClase(@json($clase))' class="p-2 rounded-full hover:bg-accent-light dark:hover:bg-accent-dark" title="Editar"><span class="material-symbols-outlined regular text-xl">edit</span></button>
<form action="{{ route('admin.clases.destroy', $clase->id) }}" method="POST" onsubmit="return confirm('¿Eliminar esta clase?');">@csrf @method('DELETE')<button type="submit" class="p-2 rounded-full hover:bg-red-100 dark:hover:bg-red-900/50 text-red-600 dark:text-red-400"><span class="material-symbols-outlined regular text-xl">delete</span></button></form>
</div>
</td>
</tr>
@empty<tr><td colspan="6" class="p-6 text-center text-text-light/70 dark:text-text-dark/70">No hay clases registradas.</td></tr>@endforelse
</tbody>
</table>
@if(isset($clases) && $clases->hasPages())<div class="mt-4">{{ $clases->withQueryString()->links() }}</div>@endif
</div>
</div>
</div>
</main>
</div>

<div id="modal-clase" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
<div class="bg-content-light dark:bg-content-dark rounded-xl p-6 max-w-3xl w-full mx-4 overflow-y-auto max-h-[90vh]">
<div class="flex items-center justify-between mb-4"><h3 class="text-xl font-bold" id="modal-titulo-clase">Nueva Clase</h3><button onclick="cerrarModalClase()" class="text-text-light/70 dark:text-text-dark/70"><span class="material-symbols-outlined">close</span></button></div>
<form id="form-clase" method="POST">@csrf<input type="hidden" name="_method" id="form-method-clase" value="POST">
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<div><label class="block text-sm font-medium mb-1">Nombre</label><input type="text" name="nombre" id="clase-nombre" class="w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark p-2" required></div>
<div><label class="block text-sm font-medium mb-1">Tipo</label><input type="text" name="tipo" id="clase-tipo" class="w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark p-2"></div>
<div class="md:col-span-2"><label class="block text-sm font-medium mb-1">Descripción</label><textarea name="descripcion" id="clase-descripcion" class="w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark p-2" rows="3"></textarea></div>
<div><label class="block text-sm font-medium mb-1">Entrenador</label><select name="entrenador_id" id="clase-entrenador" class="w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark p-2"><option value="">Sin asignar</option>@foreach(($entrenadores ?? collect()) as $entrenador)<option value="{{ $entrenador->id }}">{{ $entrenador->nombre }}</option>@endforeach</select></div>
<div><label class="block text-sm font-medium mb-1">Día</label><select name="dia_semana" id="clase-dia" class="w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark p-2" required>@foreach(['lunes','martes','miércoles','jueves','viernes','sábado','domingo'] as $dia)<option value="{{ $dia }}">{{ ucfirst($dia) }}</option>@endforeach</select></div>
<div><label class="block text-sm font-medium mb-1">Hora inicio</label><input type="time" name="hora_inicio" id="clase-hora-inicio" class="w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark p-2" required></div>
<div><label class="block text-sm font-medium mb-1">Hora fin</label><input type="time" name="hora_fin" id="clase-hora-fin" class="w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark p-2" required></div>
<div><label class="block text-sm font-medium mb-1">Capacidad máxima</label><input type="number" min="1" name="capacidad_maxima" id="clase-capacidad-maxima" class="w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark p-2" required></div>
<div class="flex items-center gap-2"><input type="checkbox" name="activa" id="clase-activa" class="rounded border-border-light dark:border-border-dark"><label class="text-sm font-medium" for="clase-activa">Clase activa</label></div>
</div>
<div class="flex gap-2 mt-6"><button type="submit" class="flex-1 bg-primary text-black px-4 py-2 rounded-lg font-bold">Guardar</button><button type="button" onclick="cerrarModalClase()" class="flex-1 bg-gray-300 dark:bg-gray-700 px-4 py-2 rounded-lg">Cancelar</button></div>
</form>
</div>
</div>

<script>
function abrirModalClase(){document.getElementById('modal-titulo-clase').textContent='Nueva Clase';document.getElementById('form-clase').action='{{ route("admin.clases.store") }}';document.getElementById('form-method-clase').value='POST';document.getElementById('form-clase').reset();document.getElementById('modal-clase').classList.remove('hidden');}
function editarClase(clase){document.getElementById('modal-titulo-clase').textContent='Editar Clase';document.getElementById('form-clase').action='{{ route("admin.clases.update", "__ID__") }}'.replace('__ID__',clase.id);document.getElementById('form-method-clase').value='PUT';document.getElementById('clase-nombre').value=clase.nombre||'';document.getElementById('clase-tipo').value=clase.tipo||'';document.getElementById('clase-descripcion').value=clase.descripcion||'';document.getElementById('clase-entrenador').value=clase.entrenador_id||'';document.getElementById('clase-dia').value=clase.dia_semana||'lunes';document.getElementById('clase-hora-inicio').value=clase.hora_inicio||'';document.getElementById('clase-hora-fin').value=clase.hora_fin||'';document.getElementById('clase-capacidad-maxima').value=clase.capacidad_maxima||10;document.getElementById('clase-activa').checked=Boolean(clase.activa);document.getElementById('modal-clase').classList.remove('hidden');}
function cerrarModalClase(){document.getElementById('modal-clase').classList.add('hidden');}
</script>
</body></html>
{
  "cells": [],
  "metadata": {
    "language_info": {
      "name": "python"
    }
  },
  "nbformat": 4,
  "nbformat_minor": 2
}