<script setup>
import { useForm } from '@inertiajs/vue3';
import { useToast } from 'primevue/usetoast';
import InputText from 'primevue/inputtext';
import Button from 'primevue/button';
import Message from 'primevue/message';

const props = defineProps({
    employee: Object
});

const form = useForm({
    matricule: props.employee.matricule || '',
    departement: props.employee.departement || '',
    poste: props.employee.poste || '',
    telephone: props.employee.telephone || '',
    adresse: props.employee.adresse || '',
});

const submit = () => {
    form.patch(route('profile.employee.update'), {
        preserveScroll: true,
        onSuccess: () => { /* Optionnel: notification */ }
    });
};
</script>

<template>
    <div class="max-w-4xl mx-auto py-10 sm:px-6 lg:px-8">
        <div class="bg-white p-6 shadow rounded-lg">
            <h2 class="text-xl font-bold mb-6 text-gray-800 border-b pb-2">Informations Professionnelles</h2>

            <form @submit.prevent="submit" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex flex-col gap-2">
                    <label for="matricule" class="font-semibold">Matricule</label>
                    <InputText id="matricule" v-model="form.matricule" placeholder="Ex: EMP-001" />
                    <small v-if="form.errors.matricule" class="p-error text-red-500">{{ form.errors.matricule }}</small>
                </div>

                <div class="flex flex-col gap-2">
                    <label for="dept" class="font-semibold">Département</label>
                    <InputText id="dept" v-model="form.departement" />
                </div>

                <div class="flex flex-col gap-2">
                    <label for="poste" class="font-semibold">Poste occupé</label>
                    <InputText id="poste" v-model="form.poste" />
                </div>

                <div class="flex flex-col gap-2">
                    <label for="phone" class="font-semibold">Téléphone</label>
                    <InputText id="phone" v-model="form.telephone" />
                </div>

                <div class="md:col-span-2 text-right mt-4">
                    <Button type="submit" label="Enregistrer les modifications" 
                            icon="pi pi-check" :loading="form.processing" class="p-button-primary" />
                </div>
            </form>
        </div>
    </div>
</template>