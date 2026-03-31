<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { LayoutDashboard, Users, Clock, ShieldCheck } from 'lucide-vue-next';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
});
</script>

<template>
    <Head title="Bienvenue - Gestion RH" />

    <div class="min-h-screen bg-white">
        <!-- Navigation -->
        <nav class="flex items-center justify-between p-6 lg:px-8 border-b">
            <div class="flex items-center gap-2">
                <div class="bg-indigo-600 p-2 rounded-lg text-white">
                    <LayoutDashboard :size="24" />
                </div>
                <span class="text-xl font-bold tracking-tight">Gestion_RH</span>
            </div>
            
            <div class="flex gap-4">
                <Link v-if="$page.props.auth.user" :href="route('dashboard')" class="text-sm font-semibold text-gray-900">Tableau de bord</Link>
                <template v-else>
                    <Link :href="route('login')" class="text-sm font-semibold text-gray-900 hover:text-indigo-600 transition">Connexion</Link>
                    <Link :href="route('register')" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm font-semibold hover:bg-indigo-500 transition">S'inscrire</Link>
                </template>
            </div>
        </nav>

        <!-- Hero Section -->
        <main>
            <div class="relative px-6 pt-14 lg:px-8">
                <div class="mx-auto max-w-2xl py-20 text-center">
                    <h1 class="text-5xl font-bold tracking-tight text-gray-900 sm:text-6xl">
                        Optimisez votre <span class="text-indigo-600">Capital Humain</span>
                    </h1>
                    <p class="mt-6 text-lg leading-8 text-gray-600">
                        Une solution complète pour gérer vos employés, contrats et absences avec la puissance de Laravel 12 et Vue.js.
                    </p>
                    <div class="mt-10 flex items-center justify-center gap-x-6">
                        <Link :href="route('register')" class="rounded-md bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition">
                            Commencer maintenant
                        </Link>
                    </div>
                </div>

                <!-- Features Grid -->
                <div class="mx-auto mt-16 max-w-7xl px-6 sm:mt-20 lg:px-8">
                    <div class="grid grid-cols-1 gap-8 sm:grid-cols-3">
                        <div class="p-8 border rounded-2xl hover:border-indigo-600 transition group">
                            <Users class="text-indigo-600 mb-4" />
                            <h3 class="font-bold text-gray-900">Gestion Employés</h3>
                            <p class="text-sm text-gray-500 mt-2">Centralisez toutes les données de vos collaborateurs en un seul lieu.</p>
                        </div>
                        <div class="p-8 border rounded-2xl hover:border-indigo-600 transition">
                            <Clock class="text-indigo-600 mb-4" />
                            <h3 class="font-bold text-gray-900">Suivi du Temps</h3>
                            <p class="text-sm text-gray-500 mt-2">Gérez les présences et les congés en quelques clics.</p>
                        </div>
                        <div class="p-8 border rounded-2xl hover:border-indigo-600 transition">
                            <ShieldCheck class="text-indigo-600 mb-4" />
                            <h3 class="font-bold text-gray-900">Sécurité & Rôles</h3>
                            <p class="text-sm text-gray-500 mt-2">Contrôlez les accès grâce à un système de permissions robuste (SOLID).</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>