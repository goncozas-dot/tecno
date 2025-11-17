<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link } from '@inertiajs/vue3';

defineProps({
  proyectos: Array
});
</script>

<template>
  <AuthenticatedLayout>
    <div class="p-6">
      <h2 class="text-2xl font-bold mb-6">Listado de Proyectos</h2>

      <Link href="/proyectos/create" class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">
        + Nuevo Proyecto
      </Link>

      <table class="table-auto w-full border">
        <thead>
          <tr class="bg-gray-200">
            <th class="px-4 py-2">Nombre</th>
            <th class="px-4 py-2">Cliente</th>
            <th class="px-4 py-2">Estado</th>
            <th class="px-4 py-2">Fechas</th>
            <th class="px-4 py-2">Acciones</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="p in proyectos" :key="p.id">
            <td class="border px-4 py-2">{{ p.nombre }}</td>
            <td class="border px-4 py-2">{{ p.cliente.nombre }}</td>
            <td class="border px-4 py-2">{{ p.estado }}</td>
            <td class="border px-4 py-2">{{ p.fecha_inicio }} - {{ p.fecha_fin }}</td>
            <td class="border px-4 py-2 space-x-2">
              <Link :href="`/proyectos/${p.id}/edit`" class="bg-yellow-500 text-white px-3 py-1 rounded">Editar</Link>
              <Link as="button" method="delete" :href="`/proyectos/${p.id}`" class="bg-red-600 text-white px-3 py-1 rounded">Eliminar</Link>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </AuthenticatedLayout>
</template>
