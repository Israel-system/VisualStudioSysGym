<!DOCTYPE html>
<html class="light" lang="es"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>EXTREME BODY - Nuestras Instalaciones</title>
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
<svg class="h-6 w-6 text-primary" fill="currentColor" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
<path clip-rule="evenodd" d="M39.475 21.6262C40.358 21.4363 40.6863 21.5589 40.7581 21.5934C40.7876 21.655 40.8547 21.857 40.8082 22.3336C40.7408 23.0255 40.4502 24.0046 39.8572 25.2301C38.6799 27.6631 36.5085 30.6631 33.5858 33.5858C30.6631 36.5085 27.6632 38.6799 25.2301 39.8572C24.0046 40.4502 23.0255 40.7407 22.3336 40.8082C21.8571 40.8547 21.6551 40.7875 21.5934 40.7581C21.5589 40.6863 21.4363 40.358 21.6262 39.475C21.8562 38.4054 22.4689 36.9657 23.5038 35.2817C24.7575 33.2417 26.5497 30.9744 28.7621 28.762C30.9744 26.5497 33.2417 24.7574 35.2817 23.5037C36.9657 22.4689 38.4054 21.8562 39.475 21.6262ZM4.41189 29.2403L18.7597 43.5881C19.8813 44.7097 21.4027 44.9179 22.7217 44.7893C24.0585 44.659 25.5148 44.1631 26.9723 43.4579C29.9052 42.0387 33.2618 39.5667 36.4142 36.4142C39.5667 33.2618 42.0387 29.9052 43.4579 26.9723C44.1631 25.5148 44.659 24.0585 44.7893 22.7217C44.9179 21.4027 44.7097 19.8813 43.5881 18.7597L29.2403 4.41187C27.8527 3.02428 25.8765 3.02573 24.2861 3.36776C22.6081 3.72863 20.7334 4.58419 18.8396 5.74801C16.4978 7.18716 13.9881 9.18353 11.5858 11.5858C9.18354 13.988 7.18717 16.4978 5.74802 18.8396C4.58421 20.7334 3.72865 22.6081 3.36778 24.2861C3.02574 25.8765 3.02429 27.8527 4.41189 29.2403Z" fill-rule="evenodd"></path>
</svg>
<h2 class="text-xl font-bold leading-tight tracking-[-0.015em]">GimnasioFit</h2>
</div>
<nav class="hidden items-center gap-8 md:flex">
<a class="text-sm font-medium leading-normal text-stone-700 hover:text-stone-950 dark:text-stone-300 dark:hover:text-stone-50" href="{{ route('inicio') }}">Inicio</a>
<a class="text-sm font-medium leading-normal text-stone-700 hover:text-stone-950 dark:text-stone-300 dark:hover:text-stone-50" href="{{ route('clases') }}">Clases</a>
<a class="text-sm font-medium leading-normal text-stone-700 hover:text-stone-950 dark:text-stone-300 dark:hover:text-stone-50" href="{{ route('membresia') }}">Precios</a>
<a class="text-sm font-bold leading-normal text-primary" href="{{ route('espacios') }}">Instalaciones</a>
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
<main class="container mx-auto flex max-w-7xl flex-1 flex-col px-4 py-8 sm:py-12 md:py-16">
<div class="flex flex-col items-center justify-center gap-3 p-4 text-center">
<h1 class="text-4xl font-black leading-tight tracking-[-0.033em] text-stone-900 dark:text-stone-100 sm:text-5xl">Un Espacio Para Superarte</h1>
<p class="max-w-2xl text-base font-normal leading-normal text-stone-600 dark:text-stone-400">Descubre nuestras modernas instalaciones, diseñadas para ofrecerte la mejor experiencia de entrenamiento en un ambiente motivador y totalmente equipado.</p>
</div>
<div class="mt-12 grid gap-8 md:gap-12">
<div class="grid grid-cols-1 items-center gap-8 rounded-xl bg-white/50 p-6 shadow-sm dark:bg-stone-900/50 md:grid-cols-2 md:p-8">
<div class="w-full aspect-[4/3] rounded-lg bg-cover bg-center" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAxqW_7j4P4d-727StgDE04QY964XvM1bB3jK1sotNLH5HLnyMVlz_tE2PPyDggtVc--hnBM9jN5sy7-2TCJpqNTh7OoYXz7i2X4sckWWm88MUH8fWvNe1kQ81T-zR8GV9b16HOKMlSmEWTcf3zoY8UGbBRLyRCb9AHNEWbWwLIZP-CRqxdcDJ5wubYBCRZLQg1HVHa36OukPLoLfCEvexSaB6iB_bbOW91afa7bF_HvLnuAlovXpRpY_pRD1Kgl_KypMOe8tdf3AQ');"></div>
<div class="flex flex-col gap-4">
<h2 class="text-3xl font-bold tracking-tight text-stone-900 dark:text-stone-100">Sala de Pesas y Musculación</h2>
<p class="text-stone-600 dark:text-stone-400">Nuestra zona de peso libre y máquinas de última generación te proporciona todo lo necesario para construir fuerza, aumentar masa muscular y definir tu cuerpo. Equipada con una amplia variedad de mancuernas, barras olímpicas, racks de potencia y máquinas selectorizadas para trabajar cada grupo muscular.</p>
<div class="flex items-center gap-2 text-primary">
<span class="material-symbols-outlined">check_circle</span>
<span class="font-medium">Equipamiento de alta gama</span>
</div>
<div class="flex items-center gap-2 text-primary">
<span class="material-symbols-outlined">check_circle</span>
<span class="font-medium">Amplio espacio para entrenar</span>
</div>
</div>
</div>
<div class="grid grid-cols-1 items-center gap-8 rounded-xl bg-white/50 p-6 shadow-sm dark:bg-stone-900/50 md:grid-cols-2 md:p-8">
<div class="flex flex-col gap-4 md:order-last">
<h2 class="text-3xl font-bold tracking-tight text-stone-900 dark:text-stone-100">Zona Cardiovascular</h2>
<p class="text-stone-600 dark:text-stone-400">Mejora tu resistencia y salud cardíaca en nuestra completa zona de cardio. Contamos con cintas de correr, elípticas, bicicletas estáticas, remadoras y escaladoras de las mejores marcas para que tus sesiones sean efectivas y entretenidas.</p>
<div class="flex items-center gap-2 text-primary">
<span class="material-symbols-outlined">check_circle</span>
<span class="font-medium">Monitores con conectividad</span>
</div>
<div class="flex items-center gap-2 text-primary">
<span class="material-symbols-outlined">check_circle</span>
<span class="font-medium">Variedad de máquinas</span>
</div>
</div>
<div class="w-full aspect-[4/3] rounded-lg bg-cover bg-center" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAxqW_7j4P4d-727StgDE04QY964XvM1bB3jK1sotNLH5HLnyMVlz_tE2PPyDggtVc--hnBM9jN5sy7-2TCJpqNTh7OoYXz7i2X4sckWWm88MUH8fWvNe1kQ81T-zR8GV9b16HOKMlSmEWTcf3zoY8UGbBRLyRCb9AHNEWbWwLIZP-CRqxdcDJ5wubYBCRZLQg1HVHa36OukPLoLfCEvexSaB6iB_bbOW91afa7bF_HvLnuAlovXpRpY_pRD1Kgl_KypMOe8tdf3AQ');"></div>
</div>
<div class="grid grid-cols-1 items-center gap-8 rounded-xl bg-white/50 p-6 shadow-sm dark:bg-stone-900/50 md:grid-cols-2 md:p-8">
<div class="w-full aspect-[4/3] rounded-lg bg-cover bg-center" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAxqW_7j4P4d-727StgDE04QY964XvM1bB3jK1sotNLH5HLnyMVlz_tE2PPyDggtVc--hnBM9jN5sy7-2TCJpqNTh7OoYXz7i2X4sckWWm88MUH8fWvNe1kQ81T-zR8GV9b16HOKMlSmEWTcf3zoY8UGbBRLyRCb9AHNEWbWwLIZP-CRqxdcDJ5wubYBCRZLQg1HVHa36OukPLoLfCEvexSaB6iB_bbOW91afa7bF_HvLnuAlovXpRpY_pRD1Kgl_KypMOe8tdf3AQ');"></div>
<div class="flex flex-col gap-4">
<h2 class="text-3xl font-bold tracking-tight text-stone-900 dark:text-stone-100">Salones de Clases Dirigidas</h2>
<p class="text-stone-600 dark:text-stone-400">Participa en nuestras clases grupales en salones espaciosos y climatizados. Desde Yoga y Pilates hasta HIIT y Spinning, nuestros estudios están equipados con todo el material necesario para que disfrutes de una experiencia de entrenamiento grupal inigualable.</p>
<div class="flex items-center gap-2 text-primary">
<span class="material-symbols-outlined">check_circle</span>
<span class="font-medium">Sistema de sonido profesional</span>
</div>
<div class="flex items-center gap-2 text-primary">
<span class="material-symbols-outlined">check_circle</span>
<span class="font-medium">Suelos especiales para cada actividad</span>
</div>
</div>
</div>
<div class="grid grid-cols-1 items-center gap-8 rounded-xl bg-white/50 p-6 shadow-sm dark:bg-stone-900/50 md:grid-cols-2 md:p-8">
<div class="flex flex-col gap-4 md:order-last">
<h2 class="text-3xl font-bold tracking-tight text-stone-900 dark:text-stone-100">Vestuarios y Zonas Húmedas</h2>
<p class="text-stone-600 dark:text-stone-400">Relájate antes o después de tu entrenamiento en nuestros vestuarios limpios y modernos. Cuentan con duchas individuales, taquillas de seguridad y una zona de spa con sauna para tu recuperación y bienestar.</p>
<div class="flex items-center gap-2 text-primary">
<span class="material-symbols-outlined">check_circle</span>
<span class="font-medium">Taquillas seguras</span>
</div>
<div class="flex items-center gap-2 text-primary">
<span class="material-symbols-outlined">check_circle</span>
<span class="font-medium">Duchas privadas y sauna</span>
</div>
</div>
<div class="w-full aspect-[4/3] rounded-lg bg-cover bg-center" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAxqW_7j4P4d-727StgDE04QY964XvM1bB3jK1sotNLH5HLnyMVlz_tE2PPyDggtVc--hnBM9jN5sy7-2TCJpqNTh7OoYXz7i2X4sckWWm88MUH8fWvNe1kQ81T-zR8GV9b16HOKMlSmEWTcf3zoY8UGbBRLyRCb9AHNEWbWwLIZP-CRqxdcDJ5wubYBCRZLQg1HVHa36OukPLoLfCEvexSaB6iB_bbOW91afa7bF_HvLnuAlovXpRpY_pRD1Kgl_KypMOe8tdf3AQ');"></div>
</div>
</div>
</main>
<div class="container mx-auto max-w-7xl px-4 py-16 sm:py-24">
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
<div class="container mx-auto max-w-7xl px-4 py-8">
<div class="flex flex-col items-center justify-between gap-6 sm:flex-row">
<div class="flex items-center gap-3 text-stone-900 dark:text-stone-100">
<svg class="h-6 w-6 text-primary" fill="currentColor" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
<path clip-rule="evenodd" d="M39.475 21.6262C40.358 21.4363 40.6863 21.5589 40.7581 21.5934C40.7876 21.655 40.8547 21.857 40.8082 22.3336C40.7408 23.0255 40.4502 24.0046 39.8572 25.2301C38.6799 27.6631 36.5085 30.6631 33.5858 33.5858C30.6631 36.5085 27.6632 38.6799 25.2301 39.8572C24.0046 40.4502 23.0255 40.7407 22.3336 40.8082C21.8571 40.8547 21.6551 40.7875 21.5934 40.7581C21.5589 40.6863 21.4363 40.358 21.6262 39.475C21.8562 38.4054 22.4689 36.9657 23.5038 35.2817C24.7575 33.2417 26.5497 30.9744 28.7621 28.762C30.9744 26.5497 33.2417 24.7574 35.2817 23.5037C36.9657 22.4689 38.4054 21.8562 39.475 21.6262ZM4.41189 29.2403L18.7597 43.5881C19.8813 44.7097 21.4027 44.9179 22.7217 44.7893C24.0585 44.659 25.5148 44.1631 26.9723 43.4579C29.9052 42.0387 33.2618 39.5667 36.4142 36.4142C39.5667 33.2618 42.0387 29.9052 43.4579 26.9723C44.1631 25.5148 44.659 24.0585 44.7893 22.7217C44.9179 21.4027 44.7097 19.8813 43.5881 18.7597L29.2403 4.41187C27.8527 3.02428 25.8765 3.02573 24.2861 3.36776C22.6081 3.72863 20.7334 4.58419 18.8396 5.74801C16.4978 7.18716 13.9881 9.18353 11.5858 11.5858C9.18354 13.988 7.18717 16.4978 5.74802 18.8396C4.58421 20.7334 3.72865 22.6081 3.36778 24.2861C3.02574 25.8765 3.02429 27.8527 4.41189 29.2403Z" fill-rule="evenodd"></path>
</svg>
<h2 class="text-lg font-bold">GimnasioFit</h2>
</div>
<p class="text-sm text-stone-600 dark:text-stone-400">© 2024 GimnasioFit. Todos los derechos reservados.</p>
</div>
</div>
</footer>
</div>

</body></html>