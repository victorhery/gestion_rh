<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({ employee: Object });

const form = useForm({
    name: props.employee.user.name,
    email: props.employee.user.email,
    department: props.employee.department,
    post: props.employee.post,
});

const submit = () => {
    form.put(route('employees.update', props.employee.id));
};
</script>

<template>
    <AuthenticatedLayout>
        <div class="p-6 bg-white rounded-lg shadow">
            <h2 class="text-xl font-bold mb-4">Modifier l'employé : {{ employee.user.name }}</h2>
            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label>Nom Complet</label>
                    <input v-model="form.name" type="text" class="w-full border p-2 rounded" />
                </div>
                <div>
                    <label>Email</label>
                    <input v-model="form.email" type="email" class="w-full border p-2 rounded" />
                </div>
                <div class="flex gap-4">
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Enregistrer</button>
                    <button type="button" @click="$window.history.back()" class="bg-gray-500 text-white px-4 py-2 rounded">Annuler</button>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>