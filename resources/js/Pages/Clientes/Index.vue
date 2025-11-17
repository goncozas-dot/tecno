<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link } from '@inertiajs/vue3';

defineProps({
  clientes: Array
});
</script>

<template>
  <AuthenticatedLayout>
    <div class="p-6">
      <h2 class="text-2xl font-bold mb-6">Listado de Clientes</h2>

      <Link href="/clientes/create" class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">
        + Nuevo Cliente
      </Link>

      <table class="table-auto w-full border">
        <thead>
          <tr class="bg-gray-200">
            <th class="px-4 py-2">Nombre</th>
            <th class="px-4 py-2">Email</th>
            <th class="px-4 py-2">Teléfono</th>
            <th class="px-4 py-2">Acciones</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="c in clientes" :key="c.id">
            <td class="border px-4 py-2">{{ c.nombre }}</td>
            <td class="border px-4 py-2">{{ c.email }}</td>
            <td class="border px-4 py-2">{{ c.telefono }}</td>
            <td class="border px-4 py-2 space-x-2">
              <Link :href="`/clientes/${c.id}/edit`" class="bg-yellow-500 text-white px-3 py-1 rounded">Editar</Link>
              <Link
                :href="`/clientes/${c.id}`"
                method="delete"
                as="button"
                preserve-scroll
                class="bg-red-600 text-white px-3 py-1 rounded"
                >
                Eliminar
              </Link>

            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </AuthenticatedLayout>
</template>
