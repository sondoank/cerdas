<template>
    <div class="main-wrapper login-body">
        <div class="login-wrapper">
            <div class="container">
                <div class="loginbox">
                    <div class="login-right">
                        <div class="login-right-wrap">
                            <div class="text-center mb-4">
                                <img src="@assets/logo/logo-preview.png" alt="Logo" class="img-fluid" style="max-height: 60px;">
                            </div>
                            <h1>Lengkapi Profil</h1>
                            <p class="account-subtitle">Mohon lengkapi data diri Anda sebelum melanjutkan.</p>

                            <form @submit.prevent="submitForm">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="input-block mb-3">
                                            <label class="form-control-label">Sapaan <span class="text-danger">*</span></label>
                                            <select class="form-control" v-model="form.sapaan" :class="{ 'is-invalid': form.errors.sapaan }">
                                                <option value="">Pilih</option>
                                                <option value="Bapak">Bapak</option>
                                                <option value="Ibu">Ibu</option>
                                                <option value="Saudara">Saudara</option>
                                                <option value="Saudari">Saudari</option>
                                            </select>
                                            <div class="invalid-feedback">{{ form.errors.sapaan }}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="input-block mb-3">
                                            <label class="form-control-label">Nama Panggilan <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" v-model="form.panggilan" placeholder="Nama Panggilan" :class="{ 'is-invalid': form.errors.panggilan }">
                                            <div class="invalid-feedback">{{ form.errors.panggilan }}</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="input-block mb-3">
                                    <label class="form-control-label">Nama Lengkap</label>
                                    <input type="text" class="form-control" v-model="form.name" disabled>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="input-block mb-3">
                                            <label class="form-control-label">No. Telepon / WhatsApp <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" v-model="form.phone" placeholder="08xxxxxxxxxx" :class="{ 'is-invalid': form.errors.phone }">
                                            <div class="invalid-feedback">{{ form.errors.phone }}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="input-block mb-3">
                                            <label class="form-control-label">Email</label>
                                            <input type="email" class="form-control" v-model="form.email" disabled>
                                        </div>
                                    </div>
                                </div>

                                <div class="input-block mb-3">
                                    <label class="form-control-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                    <select class="form-control" v-model="form.jenis_kelamin" :class="{ 'is-invalid': form.errors.jenis_kelamin }">
                                        <option value="">Pilih</option>
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                    <div class="invalid-feedback">{{ form.errors.jenis_kelamin }}</div>
                                </div>

                                <div class="input-block mb-3">
                                    <label class="form-control-label">Alamat Lengkap <span class="text-danger">*</span></label>
                                    <textarea class="form-control" v-model="form.alamat" rows="3" placeholder="Alamat lengkap..." :class="{ 'is-invalid': form.errors.alamat }"></textarea>
                                    <div class="invalid-feedback">{{ form.errors.alamat }}</div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="input-block mb-3">
                                            <label class="form-control-label">Nama Bank (Opsional)</label>
                                            <input type="text" class="form-control" v-model="form.bank_name" placeholder="Contoh: BCA">
                                            <div class="invalid-feedback">{{ form.errors.bank_name }}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="input-block mb-3">
                                            <label class="form-control-label">No. Rekening (Opsional)</label>
                                            <input type="text" class="form-control" v-model="form.bank_account_no" placeholder="Nomor Rekening">
                                            <div class="invalid-feedback">{{ form.errors.bank_account_no }}</div>
                                        </div>
                                    </div>
                                </div>

                                <button class="btn btn-lg btn-primary w-100" type="submit" :disabled="form.processing">
                                    Simpan Profil
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script setup>
import { useForm, usePage } from '@inertiajs/vue3';
import Swal from 'sweetalert2';

const page = usePage();
const user = page.props.auth.user;

const form = useForm({
    sapaan: user.sapaan || '',
    panggilan: user.panggilan || '',
    name: user.name,
    email: user.email,
    phone: user.phone || '',
    jenis_kelamin: user.jenis_kelamin || '',
    alamat: user.alamat || '',
    bank_name: user.bank_name || '',
    bank_account_no: user.bank_account_no || '',
});

const submitForm = () => {
    form.post('/complete-profile', {
        onSuccess: () => {
            Swal.fire({
                title: 'Berhasil!',
                text: 'Profil Anda telah dilengkapi.',
                icon: 'success',
                confirmButtonText: 'Lanjut ke Dashboard'
            }).then(() => {
                 window.location.href = '/dashboard';
            });
        },
        onError: (errors) => {
             Swal.fire({
                title: 'Error!',
                text: 'Mohon periksa kembali inputan Anda.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    });
};
</script>
