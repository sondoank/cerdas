<template>
    <!-- Main Wrapper -->
    <div class="main-wrapper login-body">
        <div class="login-wrapper">
            <div class="container">
                <div class="row align-items-center">
                    <div class="d-lg-flex col-lg-7 p-0 row justify-content-left">

                        <img src="@assets/logo/login-concept.avif" class="ps-3" alt="">
                    </div>
                    <div class="d-flex col-12 col-lg-5 align-items-center p-sm-5 p-4">
                        <div class=" row justify-content-center">

                        </div>
                        <div class="loginbox" style="max-width: 6000px; justify-content: center; height: 635px;">

                            <div class="login-right">

                                <div class="login-right-wrap">
                                    <div class=" row justify-content-center " style="margin-top: -10px ; ">
                                        <img src="@assets/logo/logo-preview.png" alt="Logo"
                                            style="max-width: 200px; width: 100%; height: auto" />
                                    </div>
                                    <h1 class="mt-4">Lupa Password?</h1>
                                    <p class="account-subtitle">
                                        Masukkan email dan nomor telepon yang terdaftar untuk mendapatkan link reset
                                        password
                                    </p>
                                    <Form @submit="onSubmit" :validation-schema="schema" v-slot="{ errors }">
                                        <div class="input-block mb-3">
                                            <label class="form-control-label">Email</label>
                                            <Field name="email_or_username" type="text" class="form-control" :class="{
                                                'is-invalid': errors.email_or_username,
                                            }" />
                                            <div class="invalid-feedback">
                                                {{ errors.email_or_username }}
                                            </div>
                                            <div class="text-danger" id="email"></div>
                                            <!-- Menampilkan error dari Laravel -->
                                        </div>
                                        <div class="input-block mb-3">
                                            <label class="form-control-label">Phone</label>
                                            <div class="pass-group">
                                                <Field name="phone" class="form-control pass-input mt-2" :class="{
                                                    'is-invalid': errors.phone,
                                                }" />
                                                <div class="invalid-feedback">
                                                    {{ errors.phone }}
                                                </div>
                                                <div class="text-danger" id="phone"></div>
                                                <!-- Menampilkan error dari Laravel -->
                                            </div>
                                        </div>
                                        <button class="btn btn-lg btn-primary w-100" type="submit">
                                            Proses Reset Password
                                        </button>
                                    </Form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Main Wrapper -->
</template>
<script>
import { Form, Field } from "vee-validate";
import { Link } from "@inertiajs/vue3";
import * as Yup from "yup";
import axios from "axios";
export default {
    components: {
        Form,
        Field,
    },
    data() {
        return {
            emailError: "",
            passwordError: "",
        };
    },
    computed: {

    },
    methods: {

        // onSubmit(values) {
        //     this.$inertia.post("/login", values);
        // },
        onSubmit(values) {
            axios.get('/sanctum/csrf-cookie').then(() => {
                this.$inertia.post("/reset-password", values, {
                    onError: (errors) => {
                        if (errors.email_or_username) {
                            document.getElementById("email").innerText = errors.email_or_username;
                        }
                        if (errors.phone) {
                            document.getElementById("phone").innerText = errors.phone;
                        }
                    }
                });
            });
        },
    },
    setup() {
        const schema = Yup.object({
            email_or_username: Yup.string().required(
                "Email or Username is required"
            ),
            phone: Yup.string().required("Phone is required"),
        });
        return {
            schema,
        };
    },
};
</script>
