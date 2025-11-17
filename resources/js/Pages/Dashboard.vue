<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

defineProps({
  totalClientes: Number,
  proyectosActivos: Number,
  proyectosEnProgreso: Number,
  proyectosFinalizados: Number,
  ultimosProyectos: Array
});
</script>

<template>
  <AuthenticatedLayout>
    <div>
      <h2 class="text-2xl font-bold mb-6">Resumen del sistema</h2>

      <!-- Tarjetas resumen -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white shadow p-4 rounded">
          <h3 class="text-lg font-semibold">Clientes</h3>
          <p class="text-3xl font-bold text-blue-600">{{ totalClientes }}</p>
        </div>
        <div class="bg-white shadow p-4 rounded">
          <h3 class="text-lg font-semibold">Planificados</h3>
          <p class="text-3xl font-bold text-yellow-500">{{ proyectosActivos }}</p>
        </div>
        <div class="bg-white shadow p-4 rounded">
          <h3 class="text-lg font-semibold">En progreso</h3>
          <p class="text-3xl font-bold text-green-500">{{ proyectosEnProgreso }}</p>
        </div>
        <div class="bg-white shadow p-4 rounded">
          <h3 class="text-lg font-semibold">Finalizados</h3>
          <p class="text-3xl font-bold text-gray-700">{{ proyectosFinalizados }}</p>
        </div>
      </div>

      <!-- Tabla de últimos proyectos -->
      <h3 class="text-xl font-semibold mb-4">Últimos proyectos registrados</h3>
      <table class="table-auto w-full border">
        <thead>
          <tr class="bg-gray-200">
            <th class="px-4 py-2">Nombre</th>
            <th class="px-4 py-2">Cliente</th>
            <th class="px-4 py-2">Estado</th>
            <th class="px-4 py-2">Fechas</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="p in ultimosProyectos" :key="p.id">
            <td class="border px-4 py-2">{{ p.nombre }}</td>
            <td class="border px-4 py-2">{{ p.cliente.nombre }}</td>
            <td class="border px-4 py-2">{{ p.estado }}</td>
            <td class="border px-4 py-2">{{ p.fecha_inicio }} - {{ p.fecha_fin }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </AuthenticatedLayout>
</template>
