<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

defineOptions({ layout: MainLayout });

const props = defineProps({
    platform: Object
});

const form = useForm({
    platform_name: props.platform.platform_name,
    is_active: props.platform.is_active,
    content_rules: JSON.stringify(props.platform.content_rules, null, 2),
    field_mapping: JSON.stringify(props.platform.field_mapping, null, 2),
    category_mapping: JSON.stringify(props.platform.category_mapping, null, 2),
    ai_prompt_template: props.platform.ai_prompt_template
});

const submit = () => {
    // Parse JSON fields
    try {
        form.content_rules = JSON.parse(form.content_rules);
        form.field_mapping = JSON.parse(form.field_mapping);
        form.category_mapping = JSON.parse(form.category_mapping);
        
        form.put(route('admin.platforms.update', props.platform.id));
    } catch (e) {
        alert('Invalid JSON format: ' + e.message);
    }
};
</script>

<template>
    <Head :title="`Edit ${platform.platform_name}`" />

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-6">
                <Link :href="route('admin.platforms.index')" 
                      class="text-sm text-gray-600 hover:text-gray-900 mb-2 inline-block">
                    ← Back to Platforms
                </Link>
                <h1 class="text-3xl font-bold text-gray-900">Edit {{ platform.platform_name }}</h1>
                <p class="mt-2 text-sm text-gray-600">
                    Platform Key: <code class="bg-gray-100 px-2 py-1 rounded">{{ platform.platform_key }}</code>
                </p>
            </div>

            <!-- Form -->
            <form @submit.prevent="submit" class="space-y-6">
                <!-- Basic Info -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Basic Information</h2>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Platform Name
                            </label>
                            <input v-model="form.platform_name" 
                                   type="text" 
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div class="flex items-center">
                            <input v-model="form.is_active" 
                                   type="checkbox" 
                                   id="is_active"
                                   class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                            <label for="is_active" class="ml-2 block text-sm text-gray-900">
                                Platform is active
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Content Rules -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Content Rules (JSON)</h2>
                    <textarea v-model="form.content_rules" 
                              rows="10"
                              class="w-full font-mono text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                              placeholder='{"title_max": 70, "description_max": 4096, ...}'></textarea>
                    <p class="mt-2 text-xs text-gray-500">
                        Define content rules like title_max, description_max, tone, etc.
                    </p>
                </div>

                <!-- Field Mapping -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Field Mapping (JSON)</h2>
                    <textarea v-model="form.field_mapping" 
                              rows="10"
                              class="w-full font-mono text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                              placeholder='{"title": {"selector": "input[name=\"title\"]", "type": "input"}, ...}'></textarea>
                    <p class="mt-2 text-xs text-gray-500">
                        Define CSS selectors for form fields (extension-based platforms only)
                    </p>
                </div>

                <!-- Category Mapping -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Category Mapping (JSON)</h2>
                    <textarea v-model="form.category_mapping" 
                              rows="6"
                              class="w-full font-mono text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                              placeholder='{"jasa_website": {"main_category": "Jasa", ...}}'></textarea>
                    <p class="mt-2 text-xs text-gray-500">
                        Map product categories to platform categories
                    </p>
                </div>

                <!-- AI Prompt Template -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">AI Prompt Template</h2>
                    <textarea v-model="form.ai_prompt_template" 
                              rows="12"
                              class="w-full font-mono text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                              placeholder="Generate content for {platform_name}..."></textarea>
                    <p class="mt-2 text-xs text-gray-500">
                        Template for AI content generation. Use variables: {product_name}, {product_description}, {product_price}, etc.
                    </p>
                </div>

                <!-- Actions -->
                <div class="flex justify-end space-x-3">
                    <Link :href="route('admin.platforms.index')"
                          class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                        Cancel
                    </Link>
                    <button type="submit" 
                            :disabled="form.processing"
                            class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50">
                        {{ form.processing ? 'Saving...' : 'Save Changes' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
