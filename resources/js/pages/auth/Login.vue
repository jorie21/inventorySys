<script setup lang="ts">
import AnimatedButton from '@/components/AnimatedButton.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Separator } from '@/components/ui/separator';
</script>

<template>
    <Dialog>
        <DialogTrigger as-child>
            <AnimatedButton>Sign In</AnimatedButton>
        </DialogTrigger>

        <DialogContent class="p-8 z-101">
            <DialogHeader class="items-center space-y-1 text-center">
                <DialogTitle class="text-2xl font-bold">Welcome back</DialogTitle>
                <DialogDescription>
                    Sign in to your account to continue
                </DialogDescription>
            </DialogHeader>

            <form @submit.prevent class="grid gap-6 py-4">
                <div class="grid gap-2">
                    <Label for="email" class="text-sm font-semibold"
                        >Email address</Label
                    >
                    <Input
                        id="email"
                        type="email"
                        placeholder="Your Email Address"
                        class="h-12 border-none bg-slate-50 focus-visible:ring-2 focus-visible:ring-[#A855F7] focus-visible:ring-offset-0"
                    />
                </div>

                <div class="grid gap-2 text-left">
                    <Label for="password" class="text-sm font-semibold"
                        >Password</Label
                    >
                    <Input
                        id="password"
                        type="password"
                        placeholder="••••••••"
                        class="h- border-none bg-slate-50 focus-visible:ring-2 focus-visible:ring-[#A855F7] focus-visible:ring-offset-0"
                    />
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <Checkbox id="remember" />
                        <label
                            for="remember"
                            class="text-sm leading-none font-medium peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
                        >
                            Remember me
                        </label>
                    </div>
                    <a
                        href="#"
                        class="text-sm font-medium text-indigo-600 hover:underline"
                        >Forgot password?</a
                    >
                </div>

                <Button
                    type="submit"
                    class="h-12 w-full bg-black text-white hover:bg-zinc-800"
                >
                    Sign in
                </Button>

                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <Separator />
                    </div>
                    <div class="relative flex justify-center text-xs uppercase">
                        <span class="bg-background px-2 text-muted-foreground"
                            >Or continue with</span
                        >
                    </div>
                </div>

                <Button variant="outline" class="h-12 border-slate-200">
                    <span class="font-bold">G</span>
                </Button>
            </form>

            <div class="text-center text-sm">
                Don't have an account?
                <a
                    href="#"
                    class="font-semibold text-indigo-600 hover:underline"
                    >Sign up</a
                >
            </div>
        </DialogContent>
    </Dialog>
</template>
