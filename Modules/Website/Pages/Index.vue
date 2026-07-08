<template>
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>
    <div v-if="isLoading" class="lazy-loading" style="height: 100vh">
        <div class="spinner"></div>
    </div>
    <div class="page-wrapper">
        <div class="content container-fluid">
            <div class="page-header">
                <div class="content-page-header d-flex justify-content-between">
                    <h5>Setting Website Page</h5>
                </div>
            </div>
            <div v-if="$page.props.flash.success" class="alert alert-success">
                {{ $page.props.flash.success }}
            </div>
            <div v-if="$page.props.flash.error" class="alert alert-danger">
                {{ $page.props.flash.error }}
            </div>
            <form @submit.prevent="submitForm">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="meta_title">Meta Title</label>
                            <input
                                type="text"
                                class="form-control"
                                id="meta_title"
                                v-model="form.meta_title"
                                placeholder="Masukkan meta title"
                            />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="meta_description"
                                >Meta Description</label
                            >
                            <textarea
                                class="form-control"
                                id="meta_description"
                                v-model="form.meta_description"
                                placeholder="Masukkan meta description"
                            ></textarea>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="favicon">Favicon</label>
                    <input
                        type="file"
                        class="form-control"
                        id="favicon"
                        @change="handleFileChange($event, 'favicon')"
                    />
                </div>
                <div class="form-group">
                    <label for="lp_artikel">LP Artikel</label>
                    <input
                        type="text"
                        class="form-control"
                        id="lp_artikel"
                        v-model="form.lp_artikel"
                        placeholder="Masukkan LP artikel"
                    />
                </div>
                <div class="form-group">
                    <label for="lp_logo">LP Logo</label>
                    <input
                        type="file"
                        class="form-control"
                        id="lp_logo"
                        @change="handleFileChange($event, 'lp_logo')"
                    />
                </div>
                <div class="form-group">
                    <label for="lp_kontak">LP Kontak</label>
                    <input
                        type="text"
                        class="form-control"
                        id="lp_kontak"
                        v-model="form.lp_kontak"
                        placeholder="Masukkan LP kontak"
                    />
                </div>
                <button type="submit" class="btn btn-primary mt-4">
                    Simpan
                </button>
            </form>
        </div>
    </div>
</template>

<script>
import { Inertia } from "@inertiajs/inertia";

export default {
    props: ["setting"],
    data() {
        return {
            isLoading: false,
            form: {
                meta_title: this.setting.meta_title || "",
                meta_description: this.setting.meta_description || "",
                favicon: this.setting.favicon || null,
                lp_artikel: this.setting.lp_artikel || "",
                lp_logo: this.setting.lp_logo || null,
                lp_kontak: this.setting.lp_kontak || "",
            },
        };
    },
    computed: {},
    watch: {},
    methods: {
        handleFileChange(event, field) {
            this.form[field] = event.target.files[0];
        },
        submitForm() {
            // Kirim data ke server menggunakan Inertia
            Inertia.post("/website", this.form);
        },
    },
    mounted() {
        Inertia.on("start", () => {
            this.isLoading = true;
        });

        Inertia.on("finish", () => {
            this.isLoading = false;
        });
    },
};
</script>
