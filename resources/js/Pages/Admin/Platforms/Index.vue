<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

defineOptions({ layout: MainLayout });

const props = defineProps({
    platforms: Array
});

const togglePlatform = (platformId) => {
    router.post(route('admin.platforms.toggle', platformId), {}, {
        preserveScroll: true
    });
};

const getTypeColor = (type) => {
    const colors = {
        'marketplace': 'bg-blue-100 text-blue-800',
        'blog': 'bg-purple-100 text-purple-800',
        'social': 'bg-pink-100 text-pink-800',
        'document': 'bg-green-100 text-green-800'
    };
    return colors[type] || 'bg-gray-100 text-gray-800';
};

const getMethodBadge = (method) => {
    const badges = {
        'api': { color: 'bg-green-100 text-green-800', text: 'API' },
        'extension': { color: 'bg-blue-100 text-blue-800', text: 'Extension' },
        'hybrid': { color: 'bg-purple-100 text-purple-800', text: 'Hybrid' }
    };
    return badges[method] || { color: 'bg-gray-100 text-gray-800', text: method };
};
</script>

<template>
    <Head title="Platform Management" />

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-900">Platform Management</h1>
                <p class="mt-2 text-sm text-gray-600">
                    Manage platform profiles, content rules, and integration settings
                </p>
            </div>

            <!-- Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white rounded-lg shadow p-4">
                    <div class="text-sm text-gray-600">Total Platforms</div>
                    <div class="text-2xl font-bold text-gray-900">{{ platforms.length }}</div>
                </div>
                <div class="bg-white rounded-lg shadow p-4">
                    <div class="text-sm text-gray-600">Active</div>
                    <div class="text-2xl font-bold text-green-600">
                        {{ platforms.filter(p => p.is_active).length }}
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow p-4">
                    <div class="text-sm text-gray-600">Extension-based</div>
                    <div class="text-2xl font-bold text-blue-600">
                        {{ platforms.filter(p => p.integration_method === 'extension').length }}
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow p-4">
                    <div class="text-sm text-gray-600">API-based</div>
                    <div class="text-2xl font-bold text-purple-600">
                        {{ platforms.filter(p => p.integration_method === 'api').length }}
                    </div>
                </div>
            </div>

            <!-- Platform List -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Platform
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Type
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Integration
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="platform in platforms" :key="platform.id" class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ platform.platform_name }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ platform.platform_key }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span :class="getTypeColor(platform.platform_type)" 
                                      class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full">
                                    {{ platform.platform_type }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span :class="getMethodBadge(platform.integration_method).color" 
                                      class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full">
                                    {{ getMethodBadge(platform.integration_method).text }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button @click="togglePlatform(platform.id)"
                                        :class="platform.is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'"
                                        class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full cursor-pointer hover:opacity-75">
                                    {{ platform.is_active ? 'Active' : 'Inactive' }}
                                </button>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <Link :href="route('admin.platforms.edit', platform.id)"
                                      class="text-indigo-600 hover:text-indigo-900 mr-3">
                                    Edit
                                </Link>
                                <a :href="`/api/platforms/${platform.platform_key}/recipe`" 
                                   target="_blank"
                                   class="text-gray-600 hover:text-gray-900">
                                    View Recipe
                                </a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
