<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router, usePage } from '@inertiajs/vue3';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import Tag from 'primevue/tag';
import { ref } from 'vue';

const props = defineProps({
    employees: Array
});

const page = usePage();

// Fonction pour styliser le badge du rôle actuel
const getSeverity = (role) => {
    switch (role) {
        case 'admin': return 'danger';
        case 'rh': return 'warning';
        case 'employe': return 'info';
        default: return null;
    }
};

// Fonction pour mettre à jour le rôle en base de données
const updateRole = (employee) => {
    router.patch(route('admin.users.update-role', employee.user.id), {
        role: employee.user.role
    }, {
        preserveScroll: true,
        onSuccess: () => {
            // Optionnel : Ajouter une notification de succès ici
            console.log("Rôle mis à jour !");
        }
    });
};

// Fonction pour supprimer (SoftDelete)
const deleteEmployee = (employee) => {
    if (confirm(`Voulez-vous vraiment supprimer l'employé ${employee.user.name} ?`)) {
        router.delete(route('admin.employees.destroy', employee.id), {
            preserveScroll: true
        });
    }
};
// Fonction pour déclencher la suppression
const confirmDelete = (id) => {
    if (confirm("Voulez-vous vraiment supprimer cet employé ?")) {
        router.delete(`/admin/employees/${id}`, {
            preserveScroll: true,
            onSuccess: () => {
                // Optionnel : message de succès
            }
        });
    }
};
// Fonction pour rediriger vers la modification
const editEmployee = (employee) => {
    // Redirige vers la page d'édition avec l'ID
    router.get(`/admin/employees/${employee.id}/edit`);
};

</script>

<template>
    <Head title="Liste des Employés" />

    <AuthenticatedLayout>
        <div class="bg-white p-6 shadow-sm rounded-lg">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Répertoire des Employés</h1>
                <div class="flex gap-2">
                    <Button label="Exporter" icon="pi pi-upload" class="p-button-help p-button-sm" />
                </div>
            </div>

            <DataTable :value="employees" paginator :rows="10" tableStyle="min-width: 60rem" stripedRows class="p-datatable-sm">
                <Column field="matricule" header="Matricule" sortable></Column>
                
                <Column header="Nom Complet" sortable field="user.name">
                    <template #body="slotProps">
                        <div class="font-medium text-gray-900">{{ slotProps.data.user.name }}</div>
                    </template>
                </Column>

                <Column field="user.email" header="Email"></Column>
                
                <Column field="departement" header="Département" sortable></Column>

                <Column header="Rôle Actuel">
                    <template #body="slotProps">
                        <Tag :value="slotProps.data.user.role" :severity="getSeverity(slotProps.data.user.role)" />
                    </template>
                </Column>

                <Column header="Modifier Privilèges" v-if="page.props.auth.user.role === 'admin'">
                    <template #body="slotProps">
                        <select 
                            v-model="slotProps.data.user.role" 
                            @change="updateRole(slotProps.data)"
                            class="text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            :disabled="slotProps.data.user.id === page.props.auth.user.id"
                        >
                            <option value="employe">Employé</option>
                            <option value="rh">RH</option>
                            <option value="admin">Admin</option>
                        </select>
                    </template>
                </Column>

                <Column header="Actions">
                    <template #body="slotProps">
                        <div class="flex gap-2">
                            <Button icon="pi pi-pencil" 
                            severity="success" rounded outlined 
                            class="p-button-rounded p-button-info p-button-text"
                            @click="editEmployee(slotProps.data)"
                            size="small" />
                            
                            <Button 
                                icon="pi pi-trash" 
                                severity="danger" 
                                rounded 
                                outlined 
                                size="small"
                                class="p-button-rounded p-button-danger p-button-text"
                                @click="deleteEmployee(slotProps.data)"
                                :disabled="slotProps.data.user.id === page.props.auth.user.id"
                            />
                        </div>
                    </template>
                </Column>
            </DataTable>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
/* Ajustements pour PrimeVue si nécessaire */
:deep(.p-datatable-thead > tr > th) {
    background-color: #f8fafc;
    color: #475569;
}
</style>