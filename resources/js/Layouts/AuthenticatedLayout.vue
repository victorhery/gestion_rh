<script setup>
import { Link } from '@inertiajs/vue3';
import { LayoutDashboard, Users, FileText, Settings, LogOut } from 'lucide-vue-next';
import { ClipboardList } from 'lucide-vue-next';
</script>

<template>
    <div class="flex h-screen bg-gray-100">
        <aside class="w-64 bg-indigo-900 text-white flex flex-col">
            <div class="p-6 text-2xl font-bold border-b border-indigo-800">
                Gestion_RH
            </div>
            
            <nav class="flex-1 p-4 space-y-2">
                <Link :href="route('dashboard')" 
                    :class="{'bg-indigo-800': $page.component === 'Dashboard'}"
                    class="flex items-center gap-3 p-3 rounded-lg hover:bg-indigo-800 transition">
                    <LayoutDashboard :size="20" />
                    <span>Tableau de bord</span>
                </Link>

                <Link v-if="$page.props.auth.user.role !== 'employe'" 
                    :href="route('admin.employees.index')" 
                    :class="{'bg-indigo-800': $page.component === 'Admin/EmployeeList'}"
                    class="flex items-center gap-3 p-3 rounded-lg hover:bg-indigo-800 transition">
                    <Users :size="20" />
                    <span>Gestion Employés</span>
                </Link>
                
                <Link v-if="$page.props.auth.user.role !== 'employe'"
                    :href="route('admin.attendances.index')" 
                    :class="{'bg-indigo-800': $page.component === 'Admin/AttendanceList'}"
                    class="flex items-center gap-3 p-3 rounded-lg hover:bg-indigo-800 transition">
                    <Calendar :size="20" /> <span><i class="pi pi-calendar mr-2"></i>Suivi Présences</span>
                </Link>
                <Link v-if="$page.props.auth.user.role !== 'employe'"
                    :href="route('admin.leaves.index')" 
                    :class="{'bg-indigo-800': $page.component === 'Admin/LeaveList'}"
                    class="flex items-center gap-3 p-3 rounded-lg hover:bg-indigo-800 transition">
                    <ClipboardList :size="20" />
                    <span>Gestion Congés</span>
                </Link>

                <Link :href="route('profile.employee.edit')" 
                    :class="{'bg-indigo-800': $page.component === 'Profile/EmployeeEdit'}"
                    class="flex items-center gap-3 p-3 rounded-lg hover:bg-indigo-800 transition">
                    <FileText :size="20" />
                    <span>Mon Profil RH</span>
                </Link>
            </nav>

            <div class="p-4 border-t border-indigo-800">
                <Link :href="route('logout')" method="post" as="button" class="flex items-center gap-3 p-3 w-full text-left hover:bg-red-600 rounded-lg transition">
                    <LogOut :size="20" />
                    <span>Déconnexion</span>
                </Link>
            </div>
        </aside>

        <main class="flex-1 overflow-y-auto p-8">
            <slot />
        </main>
    </div>
</template>