<template>
    <div class="flex h-screen bg-gray-50">
        <!-- Partie Formulaire -->
        <div class="flex flex-col justify-center w-full max-w-md px-6 bg-white shadow-xl lg:px-12">
            <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Créer un compte</h1>
            <p class="text-gray-500 mb-8">Rejoignez la plateforme Gestion_RH dès aujourd'hui.</p>

            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nom complet</label>
                    <input v-model="form.name" type="text" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" />
                    <div v-if="form.errors.name" class="text-red-600 text-xs mt-1">{{ form.errors.name }}</div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Adresse Email</label>
                    <input v-model="form.email" type="email" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" />
                    <div v-if="form.errors.email" class="text-red-600 text-xs mt-1">{{ form.errors.email }}</div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Mot de passe</label>
                    <input v-model="form.password" type="password" required 
                        class="mt-1 block w-full px-3 py-2 border rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                        :class="{'border-red-500': form.errors.password}" />
                    <!-- AJOUT : Message d'erreur mot de passe -->
                    <div v-if="form.errors.password" class="text-red-600 text-xs mt-1">{{ form.errors.password }}</div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Confirmer le mot de passe</label>
                    <input v-model="form.password_confirmation" type="password" required 
                        class="mt-1 block w-full px-3 py-2 border rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" />
                    <!-- AJOUT : Message d'erreur confirmation -->
                    <div v-if="form.errors.password_confirmation" class="text-red-600 text-xs mt-1">{{ form.errors.password_confirmation }}</div>
                </div>

                <div class="pt-2">
                    <button type="submit" :disabled="form.processing" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500">
                        S'inscrire
                    </button>
                </div>

                <div class="text-center text-sm mt-4">
                    <span class="text-gray-600">Déjà un compte ? </span>
                    <Link :href="route('login')" class="font-medium text-indigo-600 hover:text-indigo-500">Connectez-vous</Link>
                </div>
            </form>
        </div>

        <!-- Partie Image (Identique au Login) -->
        <div class="hidden lg:block flex-1 relative">
            <img class="absolute inset-0 h-full w-full object-cover" src="https://images.unsplash.com/photo-1551836022-d5d88e9218df?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80" alt="RH Register" />
            <div class="absolute inset-0 bg-indigo-900 opacity-20"></div>
        </div>
    </div>
</template>

<script setup>
import { useForm, Link } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    // On utilise form.post et Inertia gère automatiquement les erreurs
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
        onError: (errors) => {
            console.log("Erreurs de validation:", errors);
        }
    });
};
</script>