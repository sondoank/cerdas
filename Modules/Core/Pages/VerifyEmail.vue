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
                            <h1>Verify Your Email Address</h1>
                            <p class="account-subtitle">
                                Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn't receive the email, we will gladly send you another.
                            </p>

                            <div v-if="verificationLinkSent" class="alert alert-success mb-4">
                                A new verification link has been sent to the email address you provided during registration.
                            </div>

                            <form @submit.prevent="resendVerification">
                                <button type="submit" class="btn btn-primary w-100 mb-3" :disabled="form.processing">
                                    Resend Verification Email
                                </button>
                                
                                <button type="button" @click="openEmail" class="btn btn-outline-secondary w-100" v-if="emailProviderUrl">
                                    <i class="fas fa-envelope me-2"></i> Open Email App
                                </button>
                            </form>

                            <div class="text-center mt-4">
                                <a href="#" @click.prevent="logout" class="text-muted">Log Out</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import Swal from 'sweetalert2';

const props = defineProps({
    status: String,
});

const form = useForm({});
const page = usePage();

const verificationLinkSent = computed(() => props.status === 'verification-link-sent');

const emailProviderUrl = computed(() => {
    const email = page.props.auth?.user?.email;
    if (!email) return null;

    const domain = email.split('@')[1];

    if (domain.includes('gmail.com')) return 'https://mail.google.com/';
    if (domain.includes('yahoo.com')) return 'https://mail.yahoo.com/';
    if (domain.includes('outlook.com') || domain.includes('hotmail.com') || domain.includes('live.com')) return 'https://outlook.live.com/mail/';
    
    return `mailto:`;
});

const openEmail = () => {
    if (emailProviderUrl.value) {
         window.open(emailProviderUrl.value, '_blank');
    }
};

const resendVerification = () => {
    form.post('/email/verification-notification', {
        onSuccess: () => {
            Swal.fire({
                title: 'Sent!',
                text: 'A new verification link has been sent to your email address.',
                icon: 'success',
                confirmButtonText: 'OK'
            });
        },
    });
};

const logout = () => {
    useForm({}).post('/logout'); // Assuming logout route is POST /logout
};
</script>
