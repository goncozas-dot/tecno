<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useForm, Link } from '@inertiajs/vue3';

const { proyecto, clientes } = defineProps({
  proyecto: Object,
  clientes: Array
});

const form = useForm({
  cliente_id: proyecto.cliente_id,
  nombre: proyecto.nombre,
  descripcion: proyecto.descripcion,
  estado: proyecto.estado,
  fecha_inicio: proyecto.fecha_inicio,
  fecha_fin: proyecto.fecha_fin
});

function submit() {
  form.put(`/proyectos/${proyecto.id}`);
}
</script>

<template>
  <AuthenticatedLayout>
    <div class="p-6 max-w-lg mx-auto">
      <h2 class="text-2xl font-bold mb-6">Editar proyecto</h2>

      <form @submit.prevent="submit" class="space-y-4">
        <div>
          <label class="block font-semibold">Cliente</label>
          <select v-model="form.cliente_id" class="w-full border rounded px-3 py-2">
            <option value="">Seleccione un cliente</option>
            <option v-for="c in clientes" :key="c.id" :value="c.id">{{ c.nombre }}</option>
          </select>
          <span v-if="form.errors.cliente_id" class="text-red-500 text-sm">{{ form.errors.cliente_id }}</span>
        </div>

        <div>
          <label class="block font-semibold">Nombre</label>
          <input v-model="form.nombre" type="text" class="w-full border rounded px-3 py-2" />
          <span v-if="form.errors.nombre" class="text-red-500 text-sm">{{ form.errors.nombre }}</span>
        </div>

        <div>
          <label class="block font-semibold">Descripción</label>
          <textarea v-model="form.descripcion" class="w-full border rounded px-3 py-2"></textarea>
        </div>

        <div>
          <label class="block font-semibold">Estado</label>
          <select v-model="form.estado" class="w-full border rounded px-3 py-2">
            <option value="">Seleccione estado</option>
            <option value="planificado">Planificado</option>
            <option value="en progreso">En progreso</option>
            <option value="finalizado">Finalizado</option>
          </select>
          <span v-if="form.errors.estado" class="text-red-500 text-sm">{{ form.errors.estado }}</span>
        </div>

        <div>
          <label class="block font-semibold">Fecha inicio</label>
          <input v-model="form.fecha_inicio" type="date" class="w-full border rounded px-3 py-2" />
          <span v-if="form.errors.fecha_inicio" class="text-red-500 text-sm">{{ form.errors.fecha_inicio }}</span>
        </div>

        <div>
          <label class="block font-semibold">Fecha fin</label>
          <input v-model="form.fecha_fin" type="date" class="w-full border rounded px-3 py-2" />
          <span v-if="form.errors.fecha_fin" class="text-red-500 text-sm">{{ form.errors.fecha_fin }}</span>
        </div>

        <div class="flex space-x-4">
          <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Actualizar</button>
          <Link href="/proyectos" class="bg-gray-500 text-white px-4 py-2 rounded">Cancelar</Link>
        </div>
      </form>
    </div>
  </AuthenticatedLayout>
</template>
