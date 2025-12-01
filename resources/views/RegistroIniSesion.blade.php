<!DOCTYPE html>
<html class="light" lang="es">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>EXTREME BODY - Acceso</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@100..900&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<style>
.material-symbols-outlined {
    font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
}
</style>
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
</head>
<body class="font-display bg-background-light dark:bg-background-dark">
<div class="relative flex min-h-screen w-full flex-col group/design-root overflow-x-hidden">
<div class="flex-grow flex items-center justify-center p-4">
<div class="grid grid-cols-1 md:grid-cols-2 max-w-6xl w-full mx-auto overflow-hidden rounded-xl shadow-2xl shadow-gray-500/10">
<!-- Columna Izquierda: Formulario -->
<div class="bg-background-light dark:bg-background-dark p-8 md:p-12 flex flex-col justify-center">
<div class="max-w-md mx-auto w-full">
<header class="flex items-center gap-3 mb-8">
<span class="material-symbols-outlined text-primary text-4xl">fitness_center</span>
<h1 class="text-2xl font-bold text-[#0d1b12] dark:text-white">EXTREME BODY</h1>
</header>
<!-- PageHeading -->
<div class="flex flex-col gap-2 mb-6">
<p class="text-[#0d1b12] dark:text-white text-4xl font-black leading-tight tracking-[-0.033em]">Bienvenido de Nuevo</p>
<p class="text-[#4c9a66] dark:text-gray-300 text-base font-normal leading-normal">Por favor, introduce tus datos para continuar.</p>
</div>
<!-- SegmentedButtons -->
<div class="flex py-3">
<div class="flex h-10 flex-1 items-center justify-center rounded-lg bg-[#e7f3eb] dark:bg-gray-800 p-1">
<label class="flex cursor-pointer h-full grow items-center justify-center overflow-hidden rounded-lg px-2 has-[:checked]:bg-background-light has-[:checked]:dark:bg-background-dark has-[:checked]:shadow-[0_0_4px_rgba(0,0,0,0.1)] has-[:checked]:text-[#0d1b12] has-[:checked]:dark:text-white text-[#4c9a66] dark:text-gray-400 text-sm font-medium leading-normal">
<span class="truncate">Iniciar Sesión</span>
<input checked="" class="invisible w-0" name="auth-toggle" type="radio" value="Iniciar Sesión"/>
</label>
<label class="flex cursor-pointer h-full grow items-center justify-center overflow-hidden rounded-lg px-2 has-[:checked]:bg-background-light has-[:checked]:dark:bg-background-dark has-[:checked]:shadow-[0_0_4px_rgba(0,0,0,0.1)] has-[:checked]:text-[#0d1b12] has-[:checked]:dark:text-white text-[#4c9a66] dark:text-gray-400 text-sm font-medium leading-normal">
<span class="truncate">Registrarse</span>
<input class="invisible w-0" name="auth-toggle" type="radio" value="Registrarse"/>
</label>
</div>
</div>

@if(session('success'))
<div class="mb-4 rounded-lg bg-green-100 border border-green-400 text-green-700 px-4 py-3">
{{ session('success') }}
</div>
@endif

@if($errors->any())
<div class="mb-4 rounded-lg bg-red-100 border border-red-400 text-red-700 px-4 py-3">
<ul class="list-disc list-inside">
@foreach($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif

<!-- Formulario de Login -->
<form id="login-form" action="{{ route('login') }}" method="POST" class="flex flex-col gap-4">
@csrf
<input type="hidden" name="auth-toggle" value="Iniciar Sesión"/>

<!-- Email -->
<div class="flex flex-col">
<label class="flex flex-col min-w-40 flex-1">
<p class="text-[#0d1b12] dark:text-white text-base font-medium leading-normal pb-2">Email</p>
<input name="email" class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-[#0d1b12] dark:text-white focus:outline-0 focus:ring-0 border border-[#cfe7d7] dark:border-gray-600 bg-background-light dark:bg-gray-800/50 focus:border-primary h-14 placeholder:text-[#4c9a66] dark:placeholder:text-gray-500 p-[15px] text-base font-normal leading-normal @error('email') border-red-500 @enderror" placeholder="tu.email@ejemplo.com" value="{{ old('email') }}" required/>
@error('email')
<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
@enderror
</label>
</div>

<!-- Contraseña -->
<div class="flex flex-col">
<label class="flex flex-col min-w-40 flex-1">
<p class="text-[#0d1b12] dark:text-white text-base font-medium leading-normal pb-2">Contraseña</p>
<div class="flex w-full flex-1 items-stretch rounded-lg">
<input name="password" id="password-login" class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden text-[#0d1b12] dark:text-white focus:outline-0 focus:ring-0 border border-[#cfe7d7] dark:border-gray-600 bg-background-light dark:bg-gray-800/50 focus:border-primary h-14 placeholder:text-[#4c9a66] dark:placeholder:text-gray-500 p-[15px] rounded-r-none border-r-0 pr-2 text-base font-normal leading-normal @error('password') border-red-500 @enderror" placeholder="Introduce tu contraseña" type="password" required/>
<button type="button" onclick="togglePassword('password-login')" class="text-[#4c9a66] dark:text-gray-400 flex border border-[#cfe7d7] dark:border-gray-600 bg-background-light dark:bg-gray-800/50 items-center justify-center pr-[15px] rounded-r-lg border-l-0 focus:outline-none focus:border-primary">
<span class="material-symbols-outlined">visibility</span>
</button>
</div>
@error('password')
<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
@enderror
</label>
</div>

<!-- Recordarme + Olvidaste -->
<div class="flex justify-between items-center mt-2" id="login-only">
<label class="flex items-center gap-2 cursor-pointer">
<input name="remember" class="form-checkbox h-4 w-4 rounded border-gray-300 dark:border-gray-600 text-primary focus:ring-primary/50 bg-gray-100 dark:bg-gray-700" type="checkbox"/>
<span class="text-sm text-[#0d1b12] dark:text-gray-300">Recordarme</span>
</label>
<a class="text-sm text-[#4c9a66] hover:text-primary dark:hover:text-primary transition-colors" href="#">¿Olvidaste tu contraseña?</a>
</div>

<!-- Botón principal -->
<button type="submit" id="boton-principal" class="flex min-w-[84px] max-w-full cursor-pointer items-center justify-center overflow-hidden rounded-lg h-12 px-5 bg-primary text-[#0d1b12] text-base font-bold leading-normal tracking-[0.015em] mt-6 hover:opacity-90 transition-opacity">
<span class="truncate">Iniciar Sesión</span>
</button>
</form>

<!-- Formulario de Registro (oculto inicialmente) -->
<form id="register-form" action="{{ route('register') }}" method="POST" class="hidden flex flex-col gap-4">
@csrf
<input type="hidden" name="auth-toggle" value="Registrarse"/>

<!-- Nombre -->
<div class="flex flex-col">
<label class="flex flex-col min-w-40 flex-1">
<p class="text-[#0d1b12] dark:text-white text-base font-medium leading-normal pb-2">Nombre Completo</p>
<input name="name" class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-[#0d1b12] dark:text-white focus:outline-0 focus:ring-0 border border-[#cfe7d7] dark:border-gray-600 bg-background-light dark:bg-gray-800/50 focus:border-primary h-14 placeholder:text-[#4c9a66] dark:placeholder:text-gray-500 p-[15px] text-base font-normal leading-normal @error('name') border-red-500 @enderror" placeholder="Ej. Juan Pérez" value="{{ old('name') }}" required/>
@error('name')
<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
@enderror
</label>
</div>

<!-- Email -->
<div class="flex flex-col">
<label class="flex flex-col min-w-40 flex-1">
<p class="text-[#0d1b12] dark:text-white text-base font-medium leading-normal pb-2">Email</p>
<input name="email" class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-[#0d1b12] dark:text-white focus:outline-0 focus:ring-0 border border-[#cfe7d7] dark:border-gray-600 bg-background-light dark:bg-gray-800/50 focus:border-primary h-14 placeholder:text-[#4c9a66] dark:placeholder:text-gray-500 p-[15px] text-base font-normal leading-normal @error('email') border-red-500 @enderror" placeholder="tu.email@ejemplo.com" value="{{ old('email') }}" required/>
@error('email')
<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
@enderror
</label>
</div>

<!-- Contraseña -->
<div class="flex flex-col">
<label class="flex flex-col min-w-40 flex-1">
<p class="text-[#0d1b12] dark:text-white text-base font-medium leading-normal pb-2">Contraseña</p>
<div class="flex w-full flex-1 items-stretch rounded-lg">
<input name="password" id="password-register" class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden text-[#0d1b12] dark:text-white focus:outline-0 focus:ring-0 border border-[#cfe7d7] dark:border-gray-600 bg-background-light dark:bg-gray-800/50 focus:border-primary h-14 placeholder:text-[#4c9a66] dark:placeholder:text-gray-500 p-[15px] rounded-r-none border-r-0 pr-2 text-base font-normal leading-normal @error('password') border-red-500 @enderror" placeholder="Introduce tu contraseña" type="password" required/>
<button type="button" onclick="togglePassword('password-register')" class="text-[#4c9a66] dark:text-gray-400 flex border border-[#cfe7d7] dark:border-gray-600 bg-background-light dark:bg-gray-800/50 items-center justify-center pr-[15px] rounded-r-lg border-l-0 focus:outline-none focus:border-primary">
<span class="material-symbols-outlined">visibility</span>
</button>
</div>
@error('password')
<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
@enderror
</label>
</div>

<!-- Confirmar contraseña -->
<div class="flex flex-col">
<label class="flex flex-col min-w-40 flex-1">
<p class="text-[#0d1b12] dark:text-white text-base font-medium leading-normal pb-2">Confirmar Contraseña</p>
<input name="password_confirmation" id="password-confirm" class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-[#0d1b12] dark:text-white focus:outline-0 focus:ring-0 border border-[#cfe7d7] dark:border-gray-600 bg-background-light dark:bg-gray-800/50 focus:border-primary h-14 placeholder:text-[#4c9a66] dark:placeholder:text-gray-500 p-[15px] text-base font-normal leading-normal @error('password_confirmation') border-red-500 @enderror" placeholder="Repite tu contraseña" type="password" required/>
@error('password_confirmation')
<p class="mt-1 text-sm text-red-600">{{ $message }}</p>
@enderror
</label>
</div>

<!-- Botón principal -->
<button type="submit" id="boton-register" class="flex min-w-[84px] max-w-full cursor-pointer items-center justify-center overflow-hidden rounded-lg h-12 px-5 bg-primary text-[#0d1b12] text-base font-bold leading-normal tracking-[0.015em] mt-6 hover:opacity-90 transition-opacity">
<span class="truncate">Registrarse</span>
</button>
</form>

<!-- Divisor y botones sociales -->
<div class="relative flex items-center my-4">
<div class="flex-grow border-t border-gray-300 dark:border-gray-700"></div>
<span class="flex-shrink mx-4 text-xs text-gray-500 dark:text-gray-400 uppercase">O continuar con</span>
<div class="flex-grow border-t border-gray-300 dark:border-gray-700"></div>
</div>
<div class="flex flex-col sm:flex-row gap-4">
<button class="flex-1 flex items-center justify-center gap-3 h-12 px-5 rounded-lg border border-[#cfe7d7] dark:border-gray-600 bg-background-light dark:bg-gray-800/50 text-[#0d1b12] dark:text-white hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors" type="button">
<svg aria-hidden="true" class="w-5 h-5" viewbox="0 0 48 48"><path d="M43.611 20.083H42V20H24v8h11.303c-1.649 4.657-6.08 8-11.303 8c-6.627 0-12-5.373-12-12s5.373-12 12-12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4C12.955 4 4 12.955 4 24s8.955 20 20 20s20-8.955 20-20c0-1.341-.138-2.65-.389-3.917z" fill="#FFC107"></path><path d="m6.306 14.691l6.571 4.819C14.655 15.108 18.961 12 24 12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4C16.318 4 9.656 8.337 6.306 14.691z" fill="#FF3D00"></path><path d="M24 44c5.166 0 9.86-1.977 13.409-5.192l-6.19-5.238A11.91 11.91 0 0 1 24 36c-6.627 0-12-5.373-12-12h-8c0 9.045 7.955 20 20 20z" fill="#4CAF50"></path><path d="M43.611 20.083H42V20H24v8h11.303c-.792 2.237-2.231 4.166-4.087 5.571l6.19 5.238C42.012 36.417 44 30.638 44 24c0-1.341-.138-2.65-.389-3.917z" fill="#1976D2"></path></svg>
<span>Google</span>
</button>
<button class="flex-1 flex items-center justify-center gap-3 h-12 px-5 rounded-lg border border-[#cfe7d7] dark:border-gray-600 bg-background-light dark:bg-gray-800/50 text-[#0d1b12] dark:text-white hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors" type="button">
<svg aria-hidden="true" class="w-5 h-5 text-[#1877F2]" fill="currentColor" viewbox="0 0 24 24"><path clip-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" fill-rule="evenodd"></path></svg>
<span>Facebook</span>
</button>
</div>
</form>
</div>
</div>
<!-- Columna Derecha: Imagen Hero -->
<div class="hidden md:flex">
<div class="flex-1 min-h-[480px] flex-col gap-6 bg-cover bg-center bg-no-repeat flex items-center justify-center p-8 text-center" data-alt="Una mujer en ropa deportiva sonriendo y mirando hacia un lado dentro de un gimnasio moderno y luminoso." style="background-image: linear-gradient(rgba(0, 0, 0, 0.2) 0%, rgba(0, 0, 0, 0.5) 100%), url('https://lh3.googleusercontent.com/aida-public/AB6AXuCrAelLHthWMJLSDesnqaEM31EvSf8cVnqXpkgXLeWQummd88Nv3e5qkhjv-Ic0HnZX0aorlDgytcN4nS0WqixufdqMKH4OgQ3oagb2tDpLSQsfh68WnHA9NaY01O7cLQk_k8FytpT66KnoMVopPALBorsSkVOn8OtM827RToecw_TCmv_8zOwapYbbfjIttrRIFmGCbwuH6Ri0dINaE143rQZ15vAlCgoyaCOexB4B1kPg2eLxmDyDD34AQednbzIXZUSaglPauaY');">
<div class="flex flex-col gap-4 max-w-sm">
<h2 class="text-white text-4xl font-black leading-tight tracking-[-0.033em]">Únete a Nuestra Comunidad</h2>
<p class="text-white/90 text-base font-normal leading-normal">Accede a tu cuenta o regístrate para empezar a transformar tu vida y alcanzar tus metas de fitness.</p>
</div>
</div>
</div>
</div>
</div>
</div>

<script>
const radios = document.querySelectorAll('input[name="auth-toggle"]');
const loginForm = document.getElementById('login-form');
const registerForm = document.getElementById('register-form');
const loginOnly = document.getElementById('login-only');

radios.forEach(r => {
    r.addEventListener("change", () => {
        if(r.value === "Registrarse"){
            loginForm.classList.add("hidden");
            registerForm.classList.remove("hidden");
            if(loginOnly) loginOnly.classList.add("hidden");
        } else {
            loginForm.classList.remove("hidden");
            registerForm.classList.add("hidden");
            if(loginOnly) loginOnly.classList.remove("hidden");
        }
    });
});

function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const icon = input.nextElementSibling.querySelector('span');
    if (input.type === 'password') {
        input.type = 'text';
        icon.textContent = 'visibility_off';
    } else {
        input.type = 'password';
        icon.textContent = 'visibility';
    }
}
</script>
</body>
</html>
