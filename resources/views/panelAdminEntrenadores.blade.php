<!DOCTYPE html>
<html class="light" lang="es"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>EXTREME BODY - Gestión de Entrenadores</title>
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
                    borderRadius: { "DEFAULT": "0.25rem","lg": "0.5rem","xl": "0.75rem","full": "9999px" }
                },
            },
        }
    </script>
</head>
<body class="font-display bg-background-light dark:bg-background-dark text-text-light dark:text-text-dark">
<div class="flex min-h-screen w-full">
<aside class="flex w-64 flex-col border-r border-border-light dark:border-border-dark bg-content-light dark:bg-content-dark p-4">
<div class="flex items-center gap-3 p-3">
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBTsb9ef60QI3Nc20DCAxb0pZB-K_6DetMci0GZsra_pyi7y9LlWuMqB4gZPDHX0LbxxG7-H6iVevfqacx4MAyWb_pCI6XJoLgtJIm9wXlzRmDTczghVqnYVyLe47K_HJYzqRFIDV1cij5sktg-RZauyAPJemYJ50jpCQKDgdoqhOA2MscJyG0gZhVzV5R5looqd1FBoxc_xJ7cIMt8ClCHoI5Emme70RzclnY_cfdCffLh2bQRwdhkxT0Jk5MhZwQupSxZ4A8-i2s");'></div>
<div class="flex flex-col">
<h1 class="text-text-light dark:text-text-dark text-base font-medium leading-normal">EXTREME BODY</h1>
<p class="text-primary/80 dark:text-primary/90 text-sm font-normal leading-normal">Panel Admin</p>
</div>
</div>
<nav class="flex flex-col gap-2 mt-4 flex-grow">
<a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-accent-light dark:hover:bg-accent-dark" href="{{ route('admin.index') }}"><span class="material-symbols-outlined regular text-xl">dashboard</span><p class="text-sm font-medium leading-normal">Panel</p></a>
<a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-accent-light dark:hover:bg-accent-dark" href="{{ route('admin.miembros') }}"><span class="material-symbols-outlined regular text-xl">group</span><p class="text-sm font-medium leading-normal">Miembros</p></a>
<a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-accent-light dark:hover:bg-accent-dark" href="{{ route('admin.clases') }}"><span class="material-symbols-outlined regular text-xl">calendar_month</span><p class="text-sm font-medium leading-normal">Clases</p></a>
<a class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/20 text-text-light dark:text-text-dark" href="{{ route('admin.entrenadores') }}"><span class="material-symbols-outlined text-xl">sports_gymnastics</span><p class="text-sm font-medium leading-normal">Entrenadores</p></a>
<a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-accent-light dark:hover:bg-accent-dark" href="{{ route('admin.reportes') }}"><span class="material-symbols-outlined regular text-xl">bar_chart</span><p class="text-sm font-medium leading-normal">Reportes</p></a>
<a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-accent-light dark:hover:bg-accent-dark" href="{{ route('admin.configuracion') }}"><span class="material-symbols-outlined regular text-xl">settings</span><p class="text-sm font-medium leading-normal">Ajustes</p></a>
</nav>
<div class="flex flex-col gap-1">
<form action="{{ route('logout') }}" method="POST" class="inline">@csrf<button type="submit" class="flex w-full items-center gap-3 px-3 py-2 rounded-lg hover:bg-accent-light dark:hover:bg-accent-dark text-left"><span class="material-symbols-outlined regular text-xl">logout</span><p class="text-sm font-medium leading-normal">Cerrar sesión</p></button></form>
</div>
</aside>
<main class="flex-1 flex flex-col">
<header class="flex items-center justify-between whitespace-nowrap border-b border-border-light dark:border-border-dark px-6 py-3 bg-content-light dark:bg-content-dark">
<div class="flex items-center gap-8"><h2 class="text-text-light dark:text-text-dark text-lg font-bold leading-tight tracking-[-0.015em]">Gestionar Entrenadores</h2></div>
<div class="flex flex-1 items-center justify-end gap-4">
<button onclick="abrirModalEntrenador()" class="flex items-center gap-2 cursor-pointer rounded-lg h-10 bg-primary text-black px-4 text-sm font-bold"><span class="material-symbols-outlined regular text-lg">add</span>Agregar Entrenador</button>
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuD9MXuQU2Y_9lEUqTJSEMYf0HBNjkEj05iUQmvpR07zMLELEOG06AIQwQTC7EC7sUIzjiVqa7XCEDyhSc2Dx0vE8xLIBc7R5utRilEAV2CfCdPUTn6tBZ-RkcZMlc_bnYwK2SunBOj7Ay0KWukxnbWVOl25dZ-XUm7b6yhHm1sjMvL6DLCZLDQ435K0ToVhPC5Ys2u-jmZdo_WrNsQwNl4fl94VVIYy926JJwZvrpm_lTxGLc2iQlW-h7OI9mdeYdcW6nn7_dkPOUg");'></div>
</div>
</header>
<div class="p-6 flex-1 overflow-y-auto">
@if(session('success'))<div class="mb-6 rounded-lg bg-green-100 border border-green-400 text-green-700 px-4 py-3">{{ session('success') }}</div>@endif
@if(session('error'))<div class="mb-6 rounded-lg bg-red-100 border border-red-400 text-red-700 px-4 py-3">{{ session('error') }}</div>@endif
@if(!empty($tablaFaltante))<div class="mb-6 rounded-lg bg-yellow-100 border border-yellow-400 text-yellow-800 px-4 py-3">La tabla <strong>entrenadores</strong> no existe en la base de datos. Ejecuta <code>php artisan migrate</code> o importa <code>BASE_DE_DATOS_SQL.sql</code>.</div>@endif
<div class="bg-content-light dark:bg-content-dark rounded-xl border border-border-light dark:border-border-dark p-6">
<form method="GET" action="{{ route('admin.entrenadores') }}" class="flex flex-col lg:flex-row gap-4 items-center justify-between pb-4">
<div class="flex flex-col md:flex-row gap-4 w-full">
<label class="flex flex-col min-w-40 flex-grow">
<div class="flex w-full flex-1 items-stretch rounded-lg h-10 bg-accent-light dark:bg-accent-dark">
<div class="text-text-light/70 dark:text-text-dark/70 flex items-center justify-center pl-3"><span class="material-symbols-outlined regular text-xl">search</span></div>
<input name="search" class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-text-light dark:text-text-dark focus:outline-0 focus:ring-0 border-none bg-transparent h-full placeholder:text-text-light/70 dark:placeholder:text-text-dark/70 px-2 text-sm" placeholder="Buscar entrenadores..." value="{{ request('search') }}"/>
</div>
</label>
<select name="estado" class="rounded-lg h-10 border border-border-light dark:border-border-dark bg-content-light dark:bg-content-dark px-4 text-sm">
<option value="">Todos los estados</option>
<option value="disponible" @selected(request('estado')==='disponible')>Disponible</option>
<option value="en_clase" @selected(request('estado')==='en_clase')>En clase</option>
<option value="fuera_de_turno" @selected(request('estado')==='fuera_de_turno')>Fuera de turno</option>
</select>
</div>
<button type="submit" class="flex items-center gap-2 cursor-pointer rounded-lg h-10 border border-border-light dark:border-border-dark bg-content-light dark:bg-content-dark px-4 text-sm font-medium hover:bg-accent-light dark:hover:bg-accent-dark"><span class="material-symbols-outlined regular text-lg">filter_list</span>Filtrar</button>
</form>
<div class="overflow-x-auto">
<table class="w-full text-left">
<thead>
<tr class="border-b border-border-light dark:border-border-dark">
<th class="p-4 text-sm font-semibold text-text-light/70 dark:text-text-dark/70">Entrenador</th>
<th class="p-4 text-sm font-semibold text-text-light/70 dark:text-text-dark/70">Especialidades</th>
<th class="p-4 text-sm font-semibold text-text-light/70 dark:text-text-dark/70">Contacto</th>
<th class="p-4 text-sm font-semibold text-text-light/70 dark:text-text-dark/70">Estado</th>
<th class="p-4 text-sm font-semibold text-text-light/70 dark:text-text-dark/70 text-right">Acciones</th>
</tr>
</thead>
<tbody>
@forelse($entrenadores ?? [] as $entrenador)
<tr class="border-b border-border-light dark:border-border-dark">
<td class="p-4">
<div class="flex items-center gap-3">
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10 bg-primary/30"></div>
<div>
<p class="font-semibold">{{ $entrenador->nombre }}</p>
<p class="text-sm text-text-light/70 dark:text-text-dark/70">Ingreso: {{ optional($entrenador->fecha_ingreso)->format('d/m/Y') }}</p>
</div>
</div>
</td>
<td class="p-4 text-sm">
@php $tags = is_array($entrenador->especialidades) ? $entrenador->especialidades : explode(',', $entrenador->especialidades ?? ''); @endphp
<div class="flex flex-wrap gap-1.5">
@foreach(array_filter($tags) as $tag)
<span class="px-2 py-0.5 text-xs font-medium rounded-full bg-primary/20 text-primary-darker">{{ trim($tag) }}</span>
@endforeach
</div>
</td>
<td class="p-4 text-sm">
<p>{{ $entrenador->email }}</p>
<p class="text-text-light/70 dark:text-text-dark/70">{{ $entrenador->telefono }}</p>
</td>
<td class="p-4 text-sm">
@switch($entrenador->estado)
@case('disponible')
<span class="inline-flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-green-500"></span>Disponible</span>
@break
@case('en_clase')
<span class="inline-flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-orange-500"></span>En clase</span>
@break
@default
<span class="inline-flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-gray-500"></span>Fuera de turno</span>
@endswitch
</td>
<td class="p-4 text-right">
<div class="flex justify-end gap-2">
<button type="button" onclick='editarEntrenador(@json($entrenador))' class="p-2 rounded-full hover:bg-accent-light dark:hover:bg-accent-dark"><span class="material-symbols-outlined regular text-lg">edit</span></button>
<form action="{{ route('admin.entrenadores.destroy', $entrenador->id) }}" method="POST" onsubmit="return confirm('¿Eliminar este entrenador?');">@csrf @method('DELETE')<button type="submit" class="p-2 rounded-full hover:bg-red-100 dark:hover:bg-red-900/50 text-red-600 dark:text-red-400"><span class="material-symbols-outlined regular text-lg">delete</span></button></form>
</div>
</td>
</tr>
@empty<tr><td colspan="5" class="p-6 text-center text-text-light/70 dark:text-text-dark/70">No hay entrenadores registrados.</td></tr>@endforelse
</tbody>
</table>
@if(isset($entrenadores) && $entrenadores->hasPages())<div class="mt-4">{{ $entrenadores->withQueryString()->links() }}</div>@endif
</div>
</div>
</div>
</main>
</div>

<div id="modal-entrenador" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
<div class="bg-content-light dark:bg-content-dark rounded-xl p-6 max-w-2xl w-full mx-4 overflow-y-auto max-h-[90vh]">
<div class="flex items-center justify-between mb-4"><h3 class="text-xl font-bold" id="modal-titulo-entrenador">Nuevo Entrenador</h3><button onclick="cerrarModalEntrenador()" class="text-text-light/70 dark:text-text-dark/70"><span class="material-symbols-outlined">close</span></button></div>
<form id="form-entrenador" method="POST">@csrf<input type="hidden" name="_method" id="form-method-entrenador" value="POST">
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
<div><label class="block text-sm font-medium mb-1">Nombre</label><input type="text" name="nombre" id="entrenador-nombre" class="w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark p-2" required></div>
<div><label class="block text-sm font-medium mb-1">Email</label><input type="email" name="email" id="entrenador-email" class="w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark p-2" required></div>
<div><label class="block text-sm font-medium mb-1">Teléfono</label><input type="text" name="telefono" id="entrenador-telefono" class="w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark p-2"></div>
<div><label class="block text-sm font-medium mb-1">Fecha ingreso</label><input type="date" name="fecha_ingreso" id="entrenador-fecha" class="w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark p-2" required></div>
<div><label class="block text-sm font-medium mb-1">Estado</label><select name="estado" id="entrenador-estado" class="w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark p-2" required>
<option value="disponible">Disponible</option>
<option value="en_clase">En clase</option>
<option value="fuera_de_turno">Fuera de turno</option>
</select></div>
<div><label class="block text-sm font-medium mb-1">Especialidades (separadas por coma)</label><input type="text" name="especialidades" id="entrenador-especialidades" class="w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark p-2" placeholder="Yoga, HIIT, Fuerza"></div>
<div class="md:col-span-2"><label class="block text-sm font-medium mb-1">Biografía</label><textarea name="biografia" id="entrenador-biografia" class="w-full rounded-lg border border-border-light dark:border-border-dark bg-background-light dark:bg-background-dark p-2" rows="3"></textarea></div>
</div>
<div class="flex gap-2 mt-6"><button type="submit" class="flex-1 bg-primary text-black px-4 py-2 rounded-lg font-bold">Guardar</button><button type="button" onclick="cerrarModalEntrenador()" class="flex-1 bg-gray-300 dark:bg-gray-700 px-4 py-2 rounded-lg">Cancelar</button></div>
</form>
</div>
</div>

<script>
function abrirModalEntrenador(){document.getElementById('modal-titulo-entrenador').textContent='Nuevo Entrenador';document.getElementById('form-entrenador').action='{{ route("admin.entrenadores.store") }}';document.getElementById('form-method-entrenador').value='POST';document.getElementById('form-entrenador').reset();document.getElementById('modal-entrenador').classList.remove('hidden');}
function editarEntrenador(entrenador){document.getElementById('modal-titulo-entrenador').textContent='Editar Entrenador';document.getElementById('form-entrenador').action='{{ route("admin.entrenadores.update", "__ID__") }}'.replace('__ID__',entrenador.id);document.getElementById('form-method-entrenador').value='PUT';document.getElementById('entrenador-nombre').value=entrenador.nombre||'';document.getElementById('entrenador-email').value=entrenador.email||'';document.getElementById('entrenador-telefono').value=entrenador.telefono||'';document.getElementById('entrenador-fecha').value=(entrenador.fecha_ingreso||'').substring(0,10);document.getElementById('entrenador-estado').value=entrenador.estado||'disponible';document.getElementById('entrenador-especialidades').value=Array.isArray(entrenador.especialidades)?entrenador.especialidades.join(', '):(entrenador.especialidades||'');document.getElementById('entrenador-biografia').value=entrenador.biografia||'';document.getElementById('modal-entrenador').classList.remove('hidden');}
function cerrarModalEntrenador(){document.getElementById('modal-entrenador').classList.add('hidden');}
</script>
</body></html>
<!DOCTYPE html>
<html class="light" lang="es"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Green Gym - Panel Admin - Entrenadores</title>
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
<h1 class="text-text-light dark:text-text-dark text-base font-medium leading-normal">Green Gym</h1>
<p class="text-primary/80 dark:text-primary/90 text-sm font-normal leading-normal">Panel Admin</p>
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
<a class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/20 text-text-light dark:text-text-dark" href="{{ route('admin.entrenadores') }}">
<span class="material-symbols-outlined text-xl">sports_gymnastics</span>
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
<main class="flex-1 flex flex-col">
<header class="flex items-center justify-between whitespace-nowrap border-b border-border-light dark:border-border-dark px-6 py-3 bg-content-light dark:bg-content-dark">
<div class="flex items-center gap-8">
<h2 class="text-text-light dark:text-text-dark text-lg font-bold leading-tight tracking-[-0.015em]">Gestionar Entrenadores</h2>
</div>
<div class="flex flex-1 items-center justify-end gap-4">
<label class="flex flex-col min-w-40 !h-10 max-w-64">
<div class="flex w-full flex-1 items-stretch rounded-lg h-full bg-accent-light dark:bg-accent-dark">
<div class="text-text-light/70 dark:text-text-dark/70 flex items-center justify-center pl-3">
<span class="material-symbols-outlined regular text-xl">search</span>
</div>
<input class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-text-light dark:text-text-dark focus:outline-0 focus:ring-0 border-none bg-transparent h-full placeholder:text-text-light/70 dark:placeholder:text-text-dark/70 px-2 text-base font-normal leading-normal" placeholder="Buscar entrenadores..." value=""/>
</div>
</label>
<button class="flex items-center gap-2 cursor-pointer rounded-lg h-10 bg-primary text-black px-4 text-sm font-bold">
<span class="material-symbols-outlined regular text-lg">add</span>
Agregar Entrenador
</button>
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" data-alt="User avatar image" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuD9MXuQU2Y_9lEUqTJSEMYf0HBNjkEj05iUQmvpR07zMLELEOG06AIQwqTC7EC7sUIzjiVqa7XCEDyhSc2Dx0vE8xLIBc7R5utRilEAV2CfCdPUTn6tBZ-RkcZMlc_bnYwK2SunBOj7Ay0KWukxnbWVOl25dZ-XUm7b6yhHm1sjMvL6DLCZLDQ435K0ToVhPC5Ys2u-jmZdo_WrNsQwNl4fl94VVIYy926JJwZvrpm_lTxGLc2iQlW-h7OI9mdeYdcW6nn7_dkPOUg");'></div>
</div>
</header>
<div class="p-6 flex-1 overflow-y-auto">
<div class="bg-content-light dark:bg-content-dark rounded-xl border border-border-light dark:border-border-dark">
<div class="overflow-x-auto">
<table class="w-full text-left">
<thead>
<tr class="border-b border-border-light dark:border-border-dark">
<th class="p-4 text-sm font-bold text-text-light/70 dark:text-text-dark/70">ENTRENADOR</th>
<th class="p-4 text-sm font-bold text-text-light/70 dark:text-text-dark/70">ESPECIALIDADES</th>
<th class="p-4 text-sm font-bold text-text-light/70 dark:text-text-dark/70">CONTACTO</th>
<th class="p-4 text-sm font-bold text-text-light/70 dark:text-text-dark/70">ESTADO</th>
<th class="p-4 text-sm font-bold text-text-light/70 dark:text-text-dark/70 text-right">ACCIONES</th>
</tr>
</thead>
<tbody>

<!-- ANNA -->
<tr class="border-b border-border-light dark:border-border-dark">
<td class="p-4">
<div class="flex items-center gap-3">
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCfAJa_-oWOcJlF-UD3I9MKKj3WhWHu_8_6f2pTPWhNYpff_kn5LYJUWySQEB7Oq_QxtyCms8YVGAVseiC3I7bxt3BCN1IFY1AKpMEJ1-Fr_TM8iiSqbCNZ4GNdRdIUxKWkAnxAWDf0IxB6ap7OD4cd53VGWG0tmZderA956La03lfKTFvgX2hXSJ6TU7Dau-QBiORUocjG9QDizFeqNthi6a7OiXCJ-oktSzHGE22Ay4Tg4-kKIOvqQz_MwRWk8tEMChpYStH_RTs");'></div>
<div>
<p class="font-semibold">Anna Lee</p>
<p class="text-sm text-text-light/70 dark:text-text-dark/70">Ingreso: 15/02/2021</p>
</div>
</div>
</td>
<td class="p-4">
<div class="flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 text-xs font-medium rounded-full bg-primary/20 text-primary-darker">Yoga</span>
<span class="px-2 py-0.5 text-xs font-medium rounded-full bg-primary/20 text-primary-darker">Pilates</span>
</div>
</td>
<td class="p-4">
<p>annalee@greengym.com</p>
<p class="text-sm text-text-light/70 dark:text-text-dark/70">(123) 456-7890</p>
</td>
<td class="p-4">
<div class="flex items-center gap-2">
<span class="h-2 w-2 rounded-full bg-green-500"></span>
<span class="text-sm">Disponible</span>
</div>
</td>
<td class="p-4">
<div class="flex justify-end gap-2">
<button class="flex items-center justify-center rounded-lg h-9 w-9 bg-accent-light dark:bg-accent-dark hover:bg-accent-hover-light dark:hover:bg-accent-hover-dark">
<span class="material-symbols-outlined regular text-lg">edit</span>
</button>
<button class="flex items-center justify-center rounded-lg h-9 w-9 bg-accent-light dark:bg-accent-dark hover:bg-accent-hover-light dark:hover:bg-accent-hover-dark">
<span class="material-symbols-outlined regular text-lg">calendar_month</span>
</button>
<button class="flex items-center justify-center rounded-lg h-9 w-9 bg-accent-light dark:bg-accent-dark hover:bg-accent-hover-light dark:hover:bg-accent-hover-dark">
<span class="material-symbols-outlined regular text-lg">delete</span>
</button>
</div>
</td>
</tr>

<!-- MARK -->
<tr class="border-b border-border-light dark:border-border-dark">
<td class="p-4">
<div class="flex items-center gap-3">
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCfAJa_-oWOcJlF-UD3I9MKKj3WhWHu_8_6f2pTPWhNYpff_kn5LYJUWySQEB7Oq_QxtyCms8YVGAVseiC3I7bxt3BCN1IFY1AKpMEJ1-Fr_TM8iiSqbCNZ4GNdRdIUxKWkAnxAWDf0IxB6ap7OD4cd53VGWG0tmZderA956La03lfKTFvgX2hXSJ6TU7Dau-QBiORUocjG9QDizFeqNthi6a7OiXCJ-oktSzHGE22Ay4Tg4-kKIOvqQz_MwRWk8tEMChpYStH_RTs");'></div>
<div>
<p class="font-semibold">Mark Johnson</p>
<p class="text-sm text-text-light/70 dark:text-text-dark/70">Ingreso: 10/05/2020</p>
</div>
</div>
</td>
<td class="p-4">
<div class="flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 text-xs font-medium rounded-full bg-primary/20 text-primary-darker">HIIT</span>
<span class="px-2 py-0.5 text-xs font-medium rounded-full bg-primary/20 text-primary-darker">Fuerza</span>
</div>
</td>
<td class="p-4">
<p>mark.j@greengym.com</p>
<p class="text-sm text-text-light/70 dark:text-text-dark/70">(234) 567-8901</p>
</td>
<td class="p-4">
<div class="flex items-center gap-2">
<span class="h-2 w-2 rounded-full bg-orange-500"></span>
<span class="text-sm">En clase</span>
</div>
</td>
<td class="p-4">
<div class="flex justify-end gap-2">
<button class="flex items-center justify-center rounded-lg h-9 w-9 bg-accent-light dark:bg-accent-dark hover:bg-accent-hover-light dark:hover:bg-accent-hover-dark">
<span class="material-symbols-outlined regular text-lg">edit</span>
</button>
<button class="flex items-center justify-center rounded-lg h-9 w-9 bg-accent-light dark:bg-accent-dark hover:bg-accent-hover-light dark:hover:bg-accent-hover-dark">
<span class="material-symbols-outlined regular text-lg">calendar_month</span>
</button>
<button class="flex items-center justify-center rounded-lg h-9 w-9 bg-accent-light dark:bg-accent-dark hover:bg-accent-hover-light dark:hover:bg-accent-hover-dark">
<span class="material-symbols-outlined regular text-lg">delete</span>
</button>
</div>
</td>
</tr>

<!-- CHLOE -->
<tr class="border-b border-border-light dark:border-border-dark">
<td class="p-4">
<div class="flex items-center gap-3">
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCfAJa_-oWOcJlF-UD3I9MKKj3WhWHu_8_6f2pTPWhNYpff_kn5LYJUWySQEB7Oq_QxtyCms8YVGAVseiC3I7bxt3BCN1IFY1AKpMEJ1-Fr_TM8iiSqbCNZ4GNdRdIUxKWkAnxAWDf0IxB6ap7OD4cd53VGWG0tmZderA956La03lfKTFvgX2hXSJ6TU7Dau-QBiORUocjG9QDizFeqNthi6a7OiXCJ-oktSzHGE22Ay4Tg4-kKIOvqQz_MwRWk8tEMChpYStH_RTs");'></div>
<div>
<p class="font-semibold">Chloe Davis</p>
<p class="text-sm text-text-light/70 dark:text-text-dark/70">Ingreso: 22/08/2022</p>
</div>
</div>
</td>
<td class="p-4">
<div class="flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 text-xs font-medium rounded-full bg-primary/20 text-primary-darker">Spinning</span>
<span class="px-2 py-0.5 text-xs font-medium rounded-full bg-primary/20 text-primary-darker">Cardio</span>
</div>
</td>
<td class="p-4">
<p>chloedavis@greengym.com</p>
<p class="text-sm text-text-light/70 dark:text-text-dark/70">(345) 678-9012</p>
</td>
<td class="p-4">
<div class="flex items-center gap-2">
<span class="h-2 w-2 rounded-full bg-green-500"></span>
<span class="text-sm">Disponible</span>
</div>
</td>
<td class="p-4">
<div class="flex justify-end gap-2">
<button class="flex items-center justify-center rounded-lg h-9 w-9 bg-accent-light dark:bg-accent-dark hover:bg-accent-hover-light dark:hover:bg-accent-hover-dark">
<span class="material-symbols-outlined regular text-lg">edit</span>
</button>
<button class="flex items-center justify-center rounded-lg h-9 w-9 bg-accent-light dark:bg-accent-dark hover:bg-accent-hover-light dark:hover:bg-accent-hover-dark">
<span class="material-symbols-outlined regular text-lg">calendar_month</span>
</button>
<button class="flex items-center justify-center rounded-lg h-9 w-9 bg-accent-light dark:bg-accent-dark hover:bg-accent-hover-light dark:hover:bg-accent-hover-dark">
<span class="material-symbols-outlined regular text-lg">delete</span>
</button>
</div>
</td>
</tr>

<!-- MIKE -->
<tr>
<td class="p-4">
<div class="flex items-center gap-3">
<div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCfAJa_-oWOcJlF-UD3I9MKKj3WhWHu_8_6f2pTPWhNYpff_kn5LYJUWySQEB7Oq_QxtyCms8YVGAVseiC3I7bxt3BCN1IFY1AKpMEJ1-Fr_TM8iiSqbCNZ4GNdRdIUxKWkAnxAWDf0IxB6ap7OD4cd53VGWG0tmZderA956La03lfKTFvgX2hXSJ6TU7Dau-QBiORUocjG9QDizFeqNthi6a7OiXCJ-oktSzHGE22Ay4Tg4-kKIOvqQz_MwRWk8tEMChpYStH_RTs");'></div>
<div>
<p class="font-semibold">Mike Ross</p>
<p class="text-sm text-text-light/70 dark:text-text-dark/70">Ingreso: 01/11/2019</p>
</div>
</div>
</td>
<td class="p-4">
<div class="flex flex-wrap gap-1.5">
<span class="px-2 py-0.5 text-xs font-medium rounded-full bg-primary/20 text-primary-darker">CrossFit</span>
<span class="px-2 py-0.5 text-xs font-medium rounded-full bg-primary/20 text-primary-darker">Levantamiento</span>
</div>
</td>
<td class="p-4">
<p>mike.r@greengym.com</p>
<p class="text-sm text-text-light/70 dark:text-text-dark/70">(456) 789-0123</p>
</td>
<td class="p-4">
<div class="flex items-center gap-2">
<span class="h-2 w-2 rounded-full bg-red-500"></span>
<span class="text-sm">Fuera de turno</span>
</div>
</td>
<td class="p-4">
<div class="flex justify-end gap-2">
<button class="flex items-center justify-center rounded-lg h-9 w-9 bg-accent-light dark:bg-accent-dark hover:bg-accent-hover-light dark:hover:bg-accent-hover-dark">
<span class="material-symbols-outlined regular text-lg">edit</span>
</button>
<button class="flex items-center justify-center rounded-lg h-9 w-9 bg-accent-light dark:bg-accent-dark hover:bg-accent-hover-light dark:hover:bg-accent-hover-dark">
<span class="material-symbols-outlined regular text-lg">calendar_month</span>
</button>
<button class="flex items-center justify-center rounded-lg h-9 w-9 bg-accent-light dark:bg-accent-dark hover:bg-accent-hover-light dark:hover:bg-accent-hover-dark">
<span class="material-symbols-outlined regular text-lg">delete</span>
</button>
</div>
</td>
</tr>

</tbody>
</table>
</div>

<div class="flex items-center justify-between p-4 border-t border-border-light dark:border-border-dark">
<p class="text-sm text-text-light/70 dark:text-text-dark/70">Mostrando 1 a 4 de 12 entrenadores</p>
<div class="flex gap-1">
<button class="flex items-center justify-center rounded-lg h-9 w-9 bg-accent-light dark:bg-accent-dark hover:bg-accent-hover-light dark:hover:bg-accent-hover-dark">
<span class="material-symbols-outlined regular text-lg">chevron_left</span>
</button>
<button class="flex items-center justify-center rounded-lg h-9 w-9 bg-accent-light dark:bg-accent-dark hover:bg-accent-hover-light dark:hover:bg-accent-hover-dark">
<span class="material-symbols-outlined regular text-lg">chevron_right</span>
</button>
</div>
</div>

</div>
</div>
</main>
</div>

</body></html>
