<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
  <div class="min-h-screen bg-gray-100">

    <nav class="bg-blue-600 text-white p-4 flex justify-between items-center">
      <div class="font-bold text-lg">TecnoSoluciones S.A.</div>
      <div class="space-x-4">
        <Link href="/dashboard" class="hover:underline">Dashboard</Link>
        <Link href="/clientes" class="hover:underline">Clientes</Link>
        <Link href="/proyectos" class="hover:underline">Proyectos</Link>
        <a href="/reporte-clientes" class="hover:underline">Reporte Clientes</a>
        <a href="/reporte-proyectos" class="hover:underline">Reporte Proyectos</a>
        <Link href="/logout" method="post" as="button" class="hover:underline">Cerrar sesión</Link>
      </div>
    </nav>

    <main class="p-6">
      <slot />
    </main>
  </div>
</template>
