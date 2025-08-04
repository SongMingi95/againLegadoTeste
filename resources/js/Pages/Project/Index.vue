<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { onMounted, reactive } from 'vue';

const props = defineProps({
    projects: Object,
    formData: Object,
    countItems: Number,
    all_tags: Array,
});

const user = usePage().props.auth?.user;
const hasItems = props.countItems !== 0;

const form = reactive({
    isFavorite: 0,
    selectedTags: [],
    ...props.formData
})

function isAuthor(project) {
    if (!user) return false;
    return project.authors.some(author => author.user_id === user.id);
}

function setFavorites() {
    form.isFavorite = (+form.isFavorite + 1) % 2;
    submitForm();
}

function toggleTag(tagId) {
    const index = form.selectedTags.indexOf(tagId.toString());
    if (index === -1) {
        form.selectedTags.push(tagId.toString());
    } else {
        form.selectedTags.splice(index, 1);
    }
    submitForm();
}

function submitForm() {
    router.get(route('project.index'), {
        ...form,
        tags: form.selectedTags.join(','),
        page: 1
    });
}

function isTagSelected(tagId) {
    return form.selectedTags.includes(tagId.toString());
}
</script>

<template>
    <Head title="Projetos" />

    <AuthenticatedLayout>
        <div class="container mx-auto px-4 py-8">
            <div class="flex justify-between">
                <div class="mb-6">
                    <Link :href="route('project.create')"
                        class="inline-flex items-center px-4 py-2 bg-purple-800 text-white rounded hover:bg-blue-700 transition-colors">
                        Criar Novo Projeto
                    </Link>
                </div>
                
                <div class="flex items-center gap-2">
                    <span class="text-gray-300">Tags:</span>
                    <div class="flex flex-wrap gap-2 mt-2 mb-2">
                        <span
                            v-for="tag in props.all_tags"
                            :key="tag.id"
                            class="text-xs px-3 py-1 rounded-full bg-purple-600 text-white hover:cursor-pointer"
                            @click="toggleTag(tag.id)">
                            {{ tag.name }}
                            <div v-if="isTagSelected(tag.id)" class="inline">×</div>
                        </span>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="text-white hover:cursor-pointer">
                    <input type="checkbox" :checked="+form.isFavorite == 1" @change="setFavorites" />
                    Favoritos
                </label>
            </div>

            <ul class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <li v-for="project in projects.data" :key="project.id"
                    class="relative group border-2 border-purple-800 rounded-lg overflow-hidden shadow-md transition-all duration-300">

                    <Link :href="route('project.show', project.slug)" class="block h-full">
                        <!-- Imagem -->
                        <img
                            :src="project.image ? `/storage/${project.image}` : '/storage/project-images/default-project.jpg'"
                            alt="Imagem do Projeto"
                            class="w-full h-48 object-cover"
                        />

                        <!-- Conteúdo oculto inicialmente -->
                        <div
                            class="absolute inset-0 bg-black bg-opacity-80 text-white p-4 overflow-y-auto opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10">
                            <h2 class="text-xl font-semibold text-purple-400 mb-2">
                                Título: {{ project.title }}
                            </h2>

                            <p class="mb-3">
                                <span class="text-purple-400">Descrição:</span> {{ project.description }}
                            </p>

                            <p class="text-sm mb-2">
                                <span class="inline-block bg-green-100 text-green-800 px-2 py-1 rounded-full">
                                    {{ project.status }}
                                </span>
                            </p>

                            <p class="text-sm mb-3">
                                <span class="text-purple-400">Criado em:</span>
                                {{ new Date(project.created_at).toLocaleDateString() }}
                            </p>

                            <div class="border-t pt-2 mt-2">
                                <p class="text-sm">Autores:</p>
                                <div class="flex flex-wrap gap-2 mt-1">
                                    <span v-for="author in project.authors" :key="author.id"
                                        class="bg-blue-100 text-blue-800 text-xs px-3 py-1 rounded-full">
                                        {{ author.name }}
                                    </span>
                                </div>
                            </div>

                            <div class="border-t pt-2 mt-2">
                                <p class="text-sm">Tags:</p>
                                <div v-if="project.tags.length > 0" class="flex flex-wrap gap-2 mt-1">
                                    <span v-for="tag in project.tags" :key="tag.id"
                                        class="text-xs px-3 py-1 rounded-full"
                                        :style="{ backgroundColor: `${tag.color}20`, color: tag.color }">
                                        {{ tag.name }}
                                    </span>
                                </div>
                                <div v-else class="text-sm text-gray-400 mt-1">Sem tags</div>
                            </div>

                            <div class="border-t pt-2 mt-2">
                                <p class="text-sm">Avaliação Média:</p>
                                <div class="mt-1">
                                    <span v-if="project.feedbacks_avg_rating"
                                        class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full">
                                        {{ Math.round(project.feedbacks_avg_rating * 10) / 10 }} ★
                                    </span>
                                    <span v-else class="text-gray-400 text-sm">Sem avaliações</span>
                                </div>
                            </div>
                        </div>
                    </Link>

                    <!-- Botão de editar -->
                    <div v-if="isAuthor(project)" class="absolute top-2 right-2 z-20">
                        <Link :href="route('project.edit', project.slug)"
                            class="px-2 py-1 bg-yellow-600 text-white rounded hover:bg-yellow-700 text-xs">
                            Editar
                        </Link>
                    </div>
                </li>
            </ul>

            <!-- Paginação -->
            <div v-if="hasItems" class="mt-8 flex justify-center">
                <nav class="flex items-center gap-1">
                    <Link 
                        v-for="(link, index) in projects.links"
                        :key="index"
                        :href="link.url || '#'"
                        :class="{
                            'px-4 py-2 rounded-md': true,
                            'bg-purple-600 text-white': link.active,
                            'bg-white text-gray-700 hover:bg-gray-100': !link.active && link.url,
                            'text-gray-400 cursor-not-allowed': !link.url
                        }"
                        v-html="link.label"
                        preserve-state
                    />
                </nav>
            </div>
            <div v-else class="mt-4 text-center text-gray-400 text-sm">
                Sem registros.
            </div>
        </div>
    </AuthenticatedLayout>
</template>
