<template>
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>
    <div class="page-wrapper">
        <div class="content container-fluid">
            <div class="page-header">
                <div class="content-page-header">
                    <h5>Edit API Key</h5>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <form @submit.prevent="onSubmit">
                                <div class="form-group mb-3">
                                    <label>Provider</label>
                                    <select v-model="form.provider" class="form-control" required>
                                        <option value="gemini">Gemini (Google)</option>
                                        <option value="openai">OpenAI</option>
                                    </select>
                                </div>
                                <div class="form-group mb-3">
                                    <label>API Key</label>
                                    <input type="text" v-model="form.api_key" class="form-control" required>
                                </div>
                                <div class="form-group mb-3">
                                    <label>Kapasitas (Max Usage)</label>
                                    <input type="number" v-model="form.max_usage" class="form-control" required>
                                    <small class="text-muted" v-if="form.provider === 'gemini'">Gunakan 1500 untuk Gemini Free Tier (Batas Request per Menit).</small>
                                    <small class="text-muted" v-else-if="form.provider === 'openai'">Gunakan estimasi token (misalnya 1.000.000) untuk batas penggunaan OpenAI.</small>
                                </div>
                                <div class="form-group mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" v-model="form.is_active" id="isActive">
                                        <label class="form-check-label" for="isActive">
                                            Aktif
                                        </label>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end">
                                    <button type="button" class="btn btn-secondary me-2" @click="$inertia.visit('/ai-api-key')">Batal</button>
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    props: ['apiKeyData'],
    data() {
        return {
            form: {
                provider: this.apiKeyData?.provider || 'gemini',
                api_key: this.apiKeyData?.api_key || '',
                max_usage: this.apiKeyData?.max_usage || 1500,
                is_active: this.apiKeyData?.is_active ? true : false
            }
        }
    },
    methods: {
        onSubmit() {
            this.$inertia.put(`/ai-api-key/${this.apiKeyData.id}`, this.form);
        }
    }
}
</script>
