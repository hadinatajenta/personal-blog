<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthBase from '@/layouts/AuthLayout.vue';
import { register } from '@/routes';
import { store } from '@/routes/login';
import { request } from '@/routes/password';
import { Form, Head } from '@inertiajs/vue3';
import { LoaderCircle } from 'lucide-vue-next';

defineProps<{
    status?: string;
    canResetPassword: boolean;
    canRegister: boolean;
}>();
</script>

<template>
    <AuthBase>
        <Head title="Log in" />

        <div class="space-y-6">
            <div class="space-y-2">
                <h2 class="text-2xl font-semibold text-white">
                    Selamat datang kembali, builder.
                </h2>
                <p class="text-sm text-white/70">
                    Masuk untuk mengkurasi artikel, menyusun kategori, dan
                    mengelola eksperimen keyword Anda.
                </p>
            </div>

            <div
                v-if="status"
                class="rounded-lg border border-emerald-400/60 bg-emerald-500/10 px-4 py-3 text-sm font-medium text-emerald-200"
            >
                {{ status }}
            </div>

            <Form
                v-bind="store.form()"
                :reset-on-success="['password']"
                v-slot="{ errors, processing }"
                class="space-y-6"
            >
                <div class="grid gap-5">
                    <div class="grid gap-2">
                        <Label for="email" class="text-white/90"
                            >Email address</Label
                        >
                        <Input
                            id="email"
                            type="email"
                            name="email"
                            required
                            autofocus
                            :tabindex="1"
                            autocomplete="email"
                            placeholder="email@example.com"
                            class="h-12 rounded-xl border-white/20 bg-white/10 text-white placeholder:text-white/50 focus-visible:border-sky-300 focus-visible:ring-sky-400/40"
                        />
                        <InputError :message="errors.email" />
                    </div>

                    <div class="grid gap-2">
                        <div class="flex items-center justify-between">
                            <Label for="password" class="text-white/90"
                                >Password</Label
                            >
                            <TextLink
                                v-if="canResetPassword"
                                :href="request()"
                                class="text-xs font-semibold uppercase tracking-wide text-sky-300"
                                :tabindex="5"
                            >
                                Forgot password?
                            </TextLink>
                        </div>
                        <Input
                            id="password"
                            type="password"
                            name="password"
                            required
                            :tabindex="2"
                            autocomplete="current-password"
                            placeholder="********"
                            class="h-12 rounded-xl border-white/20 bg-white/10 text-white placeholder:text-white/50 focus-visible:border-sky-300 focus-visible:ring-sky-400/40"
                        />
                        <InputError :message="errors.password" />
                    </div>

                    <div class="flex items-center justify-between text-white/80">
                        <Label for="remember" class="flex items-center gap-3">
                            <Checkbox
                                id="remember"
                                name="remember"
                                :tabindex="3"
                                class="border-white/30 bg-white/10 data-[state=checked]:bg-sky-400"
                            />
                            <span class="text-sm">Remember me</span>
                        </Label>
                    </div>
                </div>

                <Button
                    type="submit"
                    class="inline-flex h-12 w-full items-center justify-center rounded-xl bg-sky-500 text-sm font-semibold text-white transition hover:bg-sky-400"
                    :tabindex="4"
                    :disabled="processing"
                    data-test="login-button"
                >
                    <LoaderCircle
                        v-if="processing"
                        class="mr-2 h-4 w-4 animate-spin"
                    />
                    Masuk ke dashboard
                </Button>

                <div
                    class="rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white/70"
                >
                    <p>
                        Gunakan akun yang sama untuk mengakses newsletter builder
                        dan report SEO basecamp.
                        <TextLink
                            v-if="canRegister"
                            :href="register()"
                            :tabindex="5"
                            class="ml-2 font-semibold text-sky-300"
                            >Sign up</TextLink
                        >
                    </p>
                </div>
            </Form>
        </div>
    </AuthBase>
</template>
