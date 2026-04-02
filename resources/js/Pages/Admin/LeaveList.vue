<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import Tag from 'primevue/tag';

const props = defineProps({
    leaves: Array // Reçu du contrôleur
});

// Fonction pour changer le statut (Approuver/Rejeter)
const updateStatus = (id, newStatus) => {
    router.patch(route('admin.leaves.updateStatus', id), {
        status: newStatus
    }, {
        preserveScroll: true
    });
};

const getStatusSeverity = (status) => {
    switch (status) {
        case 'approuvé': return 'success';
        case 'rejeté': return 'danger';
        case 'en_attente': return 'warning';
        default: return 'info';
    }
};
</script>

<template>
    <Head title="Gestion des Congés" />

    <AuthenticatedLayout>
        <div class="bg-white p-6 shadow-sm rounded-lg">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Gestion des Demandes de Congés</h1>
            </div>

            <DataTable :value="leaves" paginator :rows="10" stripedRows class="p-datatable-sm">
                <Column field="user.name" header="Employé" sortable></Column>
                <Column field="type" header="Type"></Column>
                
                <Column header="Période">
                    <template #body="slotProps">
                        <span class="text-sm">
                            Du {{ slotProps.data.start_date }} au {{ slotProps.data.end_date }}
                        </span>
                    </template>
                </Column>

                <Column field="reason" header="Motif"></Column>

                <Column header="Statut">
                    <template #body="slotProps">
                        <Tag :value="slotProps.data.status.toUpperCase()" :severity="getStatusSeverity(slotProps.data.status)" />
                    </template>
                </Column>

                <Column header="Actions">
                    <template #body="slotProps">
                        <div v-if="slotProps.data.status === 'en_attente'" class="flex gap-2">
                            <Button 
                                icon="pi pi-check" 
                                class="p-button-rounded p-button-success p-button-sm" 
                                @click="updateStatus(slotProps.data.id, 'approuvé')"
                                title="Approuver"
                            />
                            <Button 
                                icon="pi pi-times" 
                                class="p-button-rounded p-button-danger p-button-sm" 
                                @click="updateStatus(slotProps.data.id, 'rejeté')"
                                title="Rejeter"
                            />
                        </div>
                        <span v-else class="text-gray-400 text-xs italic">Traité</span>
                    </template>
                </Column>
            </DataTable>
        </div>
    </AuthenticatedLayout>
</template>