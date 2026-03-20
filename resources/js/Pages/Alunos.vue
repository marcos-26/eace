<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head } from '@inertiajs/vue3'
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Alunos" />

        <div class="p-6">
            <h1 class="text-2xl font-bold">Página de Alunos</h1>
            <p>Bem Vindo aluno.</p>
        </div>
    </AuthenticatedLayout>
</template>
