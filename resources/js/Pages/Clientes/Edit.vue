<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useForm, Link } from '@inertiajs/vue3';

const props = defineProps({
  cliente: Object
});

const form = useForm({
  nombre: props.cliente.nombre,
  email: props.cliente.email,
  telefono: props.cliente.telefono
});

function submit() {
  form.put(`/clientes/${props.cliente.id}`);
}
</script>

<template>
  <AuthenticatedLayout>
    <div class="p-6 max-w-lg mx-auto">
      <h2 class="text-2xl font-bold mb-6">Editar cliente</h2>

      <form @submit.prevent="submit" class="space-y-4">
        <div>
          <label class="block font-semibold">Nombre</label>
          <input v-model="form.nombre" type="text" class="w-full border rounded px-3 py-2" />
          <span v-if="form.errors.nombre" class="text-red-500 text-sm">{{ form.errors.nombre }}</span>
        </div>

        <div>
          <label class="block font-semibold">Email</label>
          <input v-model="form.email" type="email" class="w-full border rounded px-3 py-2" />
          <span v-if="form.errors.email" class="text-red-500 text-sm">{{ form.errors.email }}</span>
        </div>

        <div>
          <label class="block font-semibold">Teléfono</label>
          <input v-model="form.telefono" type="text" class="w-full border rounded px-3 py-2" />
          <span v-if="form.errors.telefono" class="text-red-500 text-sm">{{ form.errors.telefono }}</span>
        </div>

        <div class="flex space-x-4">
          <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Actualizar</button>
          <Link href="/clientes" class="bg-gray-500 text-white px-4 py-2 rounded">Cancelar</Link>
        </div>
      </form>
    </div>
  </AuthenticatedLayout>
</template>
