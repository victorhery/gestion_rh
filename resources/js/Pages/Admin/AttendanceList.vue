<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Tag from 'primevue/tag';

const props = defineProps({
    attendances: Array
});

// Fonction pour colorer le statut (Présent = Vert, Retard = Rouge)
const getStatusSeverity = (status) => {
    switch (status) {
        case 'présent': return 'success';
        case 'retard': return 'danger';
        case 'absent': return 'warning';
        default: return 'info';
    }
};
</script>

<template>
    <Head title="Suivi des Présences" />

    <AuthenticatedLayout>
        <div class="bg-white p-6 shadow-sm rounded-lg">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Suivi des Présences (Aujourd'hui)</h1>

            <DataTable :value="attendances" paginator :rows="10" stripedRows class="p-datatable-sm">
                <Column field="user.name" header="Employé" sortable></Column>
                
                <Column header="Heure d'arrivée">
                    <template #body="slotProps">
                        <span class="font-mono">{{ slotProps.data.check_in || '--:--' }}</span>
                    </template>
                </Column>

                <Column header="Heure de départ">
                    <template #body="slotProps">
                        <span class="font-mono">{{ slotProps.data.check_out || '--:--' }}</span>
                    </template>
                </Column>

                <Column header="Statut">
                    <template #body="slotProps">
                        <Tag :value="slotProps.data.status.toUpperCase()" :severity="getStatusSeverity(slotProps.data.status)" />
                    </template>
                </Column>

                <Column header="Date">
                    <template #body="slotProps">
                        {{ new Date(slotProps.data.date).toLocaleDateString('fr-FR') }}
                    </template>
                </Column>
            </DataTable>
        </div>
    </AuthenticatedLayout>
</template>