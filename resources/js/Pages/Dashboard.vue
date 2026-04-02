<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3'; // Regroupement des imports
import Button from 'primevue/button';
import Calendar from 'primevue/calendar'; 
import Textarea from 'primevue/textarea';
import Dropdown from 'primevue/dropdown';
import Tag from 'primevue/tag'; // <--- IMPORTANT : Import manquant

const props = defineProps({
    attendance: Object,
    myLeaves: Array // <--- IMPORTANT : Déclaration manquante
    , stats: Object
});

// --- Fonctions Pointage ---
const checkIn = () => {
    router.post(route('attendance.checkIn'), {}, { preserveScroll: true });
};

const checkOut = () => {
    router.post(route('attendance.checkOut'), {}, { preserveScroll: true });
};

// --- Logique des Congés ---
const leaveForm = useForm({
    type: 'Congé payé',
    start_date: null,
    end_date: null,
    reason: '',
});

const getStatusSeverity = (status) => { // <--- IMPORTANT : Fonction manquante
    switch (status) {
        case 'approuvé': return 'success';
        case 'rejeté': return 'danger';
        case 'en_attente': return 'warning';
        default: return 'info';
    }
};

const submitLeave = () => {
    const formatDate = (date) => {
        if (!date) return null;
        const d = new Date(date);
        return d.getFullYear() + '-' + 
               String(d.getMonth() + 1).padStart(2, '0') + '-' + 
               String(d.getDate()).padStart(2, '0');
    };

    const payload = {
        ...leaveForm.data(),
        start_date: formatDate(leaveForm.start_date),
        end_date: formatDate(leaveForm.end_date),
    };

    router.post(route('leaves.store'), payload, {
        onSuccess: () => leaveForm.reset(),
        preserveScroll: true
    });
};

const leaveTypes = [
    { name: 'Congé payé', value: 'Congé payé' },
    { name: 'Maladie', value: 'Maladie' },
    { name: 'Permission exceptionnelle', value: 'Permission' },
    { name: 'Récupération', value: 'Récupération' }
];

const today = new Date();
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Dashboard</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg p-6">

                    <div class="bg-indigo-50 p-4 rounded-lg shadow-sm border border-indigo-100">
                        <div class="text-indigo-600 font-bold uppercase text-xs mb-1">Solde de congés</div>
                        <div class="text-2xl font-black text-indigo-900">
                            {{ stats.remainingLeaves }} <span class="text-sm font-normal text-indigo-500">jours</span>
                        </div>
                    </div>
                    
                    <div class="text-center mb-10 pb-10 border-b">
                        <h3 class="text-lg font-bold mb-4">Pointage du jour</h3>
                        <div v-if="!attendance">
                            <p class="mb-4 text-gray-500">Cliquez pour enregistrer votre arrivée.</p>
                            <Button label="Pointer l'Arrivée" icon="pi pi-sign-in" severity="success" @click="checkIn" />
                        </div>
                        <div v-else-if="attendance && !attendance.check_out">
                            <p class="mb-4 text-green-600 font-semibold">Arrivée enregistrée à : {{ attendance.check_in }}</p>
                            <Button label="Pointer le Départ" icon="pi pi-sign-out" severity="danger" @click="checkOut" />
                        </div>
                        <div v-else>
                            <p class="text-blue-600 font-bold">Travail terminé. Bonne soirée !</p>
                            <p class="text-sm text-gray-500">Entrée : {{ attendance.check_in }} | Sortie : {{ attendance.check_out }}</p>
                        </div>
                    </div>

                    <div class="mb-10 pb-10 border-b">
                        <h3 class="text-lg font-bold mb-4 text-gray-700 uppercase tracking-wider text-center">
                            <i class="pi pi-send mr-2"></i>Demander un congé
                        </h3>
                        <form @submit.prevent="submitLeave" class="space-y-4 max-w-xl mx-auto">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="flex flex-col gap-2">
                                    <label class="font-semibold">Type de congé</label>
                                    <Dropdown v-model="leaveForm.type" :options="leaveTypes" optionLabel="name" optionValue="value" />
                                </div>
                                <div class="flex flex-col gap-2">
                                    <label class="font-semibold">Motif</label>
                                    <Textarea v-model="leaveForm.reason" rows="1" autoResize />
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="flex flex-col gap-2">
                                    <label class="font-semibold">Date de début</label>
                                    <Calendar v-model="leaveForm.start_date" :minDate="today" dateFormat="yy-mm-dd" showIcon />
                                </div>
                                <div class="flex flex-col gap-2">
                                    <label class="font-semibold">Date de fin</label>
                                    <Calendar v-model="leaveForm.end_date" :minDate="leaveForm.start_date || today" :disabled="!leaveForm.start_date" dateFormat="yy-mm-dd" showIcon />
                                </div>
                            </div>
                            <div class="text-center mt-4">
                                <Button type="submit" label="Envoyer la demande" icon="pi pi-check" :loading="leaveForm.processing" class="w-full md:w-auto" />
                            </div>
                        </form>
                    </div>

                    <div>
                        <h3 class="text-lg font-bold mb-4 text-gray-700 text-center uppercase">Mes dernières demandes</h3>
                        <div v-if="myLeaves && myLeaves.length > 0" class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead>
                                    <tr class="border-b text-gray-500">
                                        <th class="py-2">Type</th>
                                        <th class="py-2">Dates</th>
                                        <th class="py-2 text-center">Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="leave in myLeaves" :key="leave.id" class="border-b">
                                        <td class="py-3 font-medium">{{ leave.type }}</td>
                                        <td class="py-3">Du {{ leave.start_date }} au {{ leave.end_date }}</td>
                                        <td class="py-3 text-center">
                                            <Tag :value="leave.status.toUpperCase()" :severity="getStatusSeverity(leave.status)" />
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <p v-else class="text-center text-gray-400 italic">Aucune demande effectuée.</p>
                    </div>

                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>