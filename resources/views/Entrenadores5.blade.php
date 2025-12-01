<!DOCTYPE html>
<html class="light" lang="es"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>EXTREME BODY - Nuestros Entrenadores de CrossFit</title>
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
<a class="text-sm font-bold leading-normal text-primary" href="{{ route('entrenadores') }}">Entrenadores</a>
<a class="text-sm font-medium leading-normal text-stone-700 hover:text-stone-950 dark:text-stone-300 dark:hover:text-stone-50" href="{{ route('contacto') }}">Contacto</a>
</nav>
<div class="flex items-center gap-2">
<button class="md:hidden flex items-center justify-center p-2 rounded-lg hover:bg-stone-200 dark:hover:bg-stone-800">
<span class="material-symbols-outlined" data-icon="menu">menu</span>
</button>
</div>
</div>
</div>
</header>
<main class="container mx-auto flex max-w-5xl flex-1 flex-col px-4 py-8 sm:py-12 md:py-16">
<div class="flex flex-col items-center justify-center gap-3 p-4 text-center">
<p class="text-4xl font-black leading-tight tracking-[-0.033em] text-stone-900 dark:text-stone-100 sm:text-5xl">Nuestros Expertos en CrossFit</p>
<p class="max-w-xl text-base font-normal leading-normal text-stone-600 dark:text-stone-400">Conoce al equipo de entrenadores que llevarán tu rendimiento de CrossFit al siguiente nivel con su experiencia y dedicación.</p>
</div>
<div class="grid grid-cols-1 gap-6 p-4 sm:grid-cols-2 lg:grid-cols-3 mt-8">
<div class="flex flex-col gap-3 rounded-xl border border-stone-200/80 bg-white/50 p-4 dark:border-stone-800/80 dark:bg-stone-900/50 transition-shadow hover:shadow-lg dark:hover:shadow-primary/10">
<div class="w-full aspect-square bg-cover bg-center rounded-lg" data-alt="Foto de Laura Gómez, especialista en CrossFit" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAl4fSkoOCk77VetbqbJy2t4TNdz6UAgbfBvXMo8tx8NIIhgk-DYzrdreY1o0YogzMLe5EjS-NjfPp12uKyl4PAAKLQMAjqMUKL3beL7AG2BlUVIpRmyzEeYv1vGMulmL6w4FTcLFl2wMWsEB6k2z-NFL8aJ_grgzRa-I3LpF1P5Wvkjfyj2_zCjfS3MBvGOw8xyRp0S76FM9gGIdwlaY-4zyuqX2Z6nNrMLOepyIrotiSEa1lTOalegTlKce17OiONbQRBTrouthw');"></div>
<div>
<p class="text-lg font-bold leading-normal text-stone-900 dark:text-stone-100">Laura Gómez</p>
<p class="text-sm font-medium leading-normal text-primary">Especialista en CrossFit</p>
<p class="mt-2 text-sm font-normal leading-normal text-stone-600 dark:text-stone-400">Apasionada por ayudar a las personas a superar sus límites a través del entrenamiento de alta intensidad.</p>
</div>
</div>
<div class="flex flex-col gap-3 rounded-xl border border-stone-200/80 bg-white/50 p-4 dark:border-stone-800/80 dark:bg-stone-900/50 transition-shadow hover:shadow-lg dark:hover:shadow-primary/10">
<div class="w-full aspect-square bg-cover bg-center rounded-lg" data-alt="Foto de Javier Fernández, entrenador de Halterofilia y CrossFit" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCAh4wAfz6WqSwgNDJD_kmI998I4nvvTjSB0Yidp8cQF37IbrKl9K0a4da8bl3Iiwz6qlTZZTkkz9DiNMjlCAIjJqLS96MqVkgN6drcm7ts-ZDNskxT1qhj_N9jMevP90fy6_hGNq379hyrQfzRcI79EZ5mG60_sROwhmHdc6oNF19fzys982jKZMp8miyHv06HP9TQnKHXs2UR-tfPaUModO8Tgz2TkaqbTQbmxwKloi2lrsvXmqUOEdN73xetam3nxQB1MbZKYdg');"></div>
<div>
<p class="text-lg font-bold leading-normal text-stone-900 dark:text-stone-100">Javier Fernández</p>
<p class="text-sm font-medium leading-normal text-primary">Coach de Halterofilia y CrossFit</p>
<p class="mt-2 text-sm font-normal leading-normal text-stone-600 dark:text-stone-400">Experto en técnica y fuerza, ayudando a atletas a alcanzar su máximo potencial de levantamiento en CrossFit.</p>
</div>
</div>
<div class="flex flex-col gap-3 rounded-xl border border-stone-200/80 bg-white/50 p-4 dark:border-stone-800/80 dark:bg-stone-900/50 transition-shadow hover:shadow-lg dark:hover:shadow-primary/10">
<div class="w-full aspect-square bg-cover bg-center rounded-lg" data-alt="Foto de Sofía Morales, coach de CrossFit Funcional" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuB_5PKoYp9zednZs-e189xRoxz19zggf1T31Tzg5ZGz0qsl8-2oMkVp9Fvp-nUzVyGBqjRTtCY66L7MeEVW3aLXh-iBVLn0MgWeIsLAt92FMg8tBJoVp6fKxXIhJD0dcs_iIVfzsZUIdMwQ_umEWpN3w_Rqt5PnOQsd0F6vk8L7gPZltXZnqCXiXQruSghZ21vVVMrFis3_VV8M16EUSJzpWCRih1r5AK__OOWeBJGkvBfQ8IGuFy3sTp-O40n-rd6tfG9PyK6Jnys');"></div>
<div>
<p class="text-lg font-bold leading-normal text-stone-900 dark:text-stone-100">Sofía Morales</p>
<p class="text-sm font-medium leading-normal text-primary">Coach de CrossFit Funcional</p>
<p class="mt-2 text-sm font-normal leading-normal text-stone-600 dark:text-stone-400">Diseña rutinas dinámicas que mejoran la agilidad y la fuerza, aplicando los principios de CrossFit a la vida diaria.</p>
</div>
</div>
</div>
</main>
<div class="container mx-auto max-w-5xl px-4 py-16 sm:py-24">
<div class="flex flex-col items-center justify-end gap-6 rounded-xl bg-stone-100 p-8 text-center dark:bg-stone-900 md:gap-8 md:p-16">
<div class="flex flex-col gap-2">
<h1 class="max-w-2xl text-3xl font-bold leading-tight tracking-tighter text-stone-900 dark:text-stone-100 md:text-4xl md:font-black">¿Listo para empezar tu transformación?</h1>
<p class="max-w-2xl text-base font-normal leading-normal text-stone-600 dark:text-stone-400">Únete a nosotros y da el primer paso hacia una vida más saludable y fuerte.</p>
</div>
<div class="flex justify-center">
<button class="flex h-12 min-w-[84px] max-w-[480px] grow cursor-pointer items-center justify-center overflow-hidden rounded-lg bg-primary px-5 text-base font-bold leading-normal tracking-[0.015em] text-stone-950 transition-transform hover:scale-105">
<span class="truncate">Inscríbete Ahora</span>
</button>
</div>
</div>
</div>
</div>
<footer class="w-full bg-stone-100 dark:bg-stone-900">
<div class="container mx-auto max-w-5xl px-4 py-8">
<div class="flex flex-col items-center justify-between gap-6 sm:flex-row">
<div class="flex items-center gap-3 text-stone-900 dark:text-stone-100">
<span class="material-symbols-outlined text-primary text-4xl">fitness_center</span>
<h2 class="text-lg font-bold">EXTREME BODY</h2>
</div>
<p class="text-sm text-stone-600 dark:text-stone-400">© 2024 ExtremeBody. Todos los derechos reservados.</p>
</div>
</div>
</footer>
</div>

</body></html>