<script setup lang="ts">
import AnimatedButton from '@/components/AnimatedButton.vue'
import { Button } from '@/components/ui/button'
import { Checkbox } from '@/components/ui/checkbox'
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogHeader,
  DialogTitle,
  DialogTrigger,
} from '@/components/ui/dialog'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Separator } from '@/components/ui/separator'
</script>

<template>
  <Dialog>
    <DialogTrigger as-child>
      <AnimatedButton>Sign Up Here</AnimatedButton>
    </DialogTrigger>
    
    <DialogContent class="p-8 z-101">
      <DialogHeader class="space-y-1 items-center text-center">
        <DialogTitle class="text-2xl font-bold">Create an account</DialogTitle>
        <DialogDescription>
          Enter your details below to create your account
        </DialogDescription>
      </DialogHeader>

      <form @submit.prevent class="grid gap-5 py-4">
        
        <div class="grid grid-cols-2 gap-4">
          <div class="grid gap-2">
            <Label for="firstName" class="font-semibold text-sm">First Name</Label>
          <Input id="firstName" placeholder="Michael" class="bg-slate-50 border-none focus-visible:ring-2 focus-visible:ring-[#A855F7] focus-visible:ring-offset-0" />
          </div>
          <div class="grid gap-2">
            <Label for="lastName" class="font-semibold text-sm">Last Name</Label>
            <Input id="lastName" placeholder="Johnson" class="bg-slate-50 border-none focus-visible:ring-2 focus-visible:ring-[#A855F7] focus-visible:ring-offset-0 " />
          </div>
          <div class="grid gap-2">
            <Label for="phone" class="font-semibold text-sm">Phone</Label>
            <Input id="phone" placeholder="(415) 444-5555" class="bg-slate-50 border-none focus-visible:ring-2 focus-visible:ring-[#A855F7] focus-visible:ring-offset-0 " />
          </div>
          <div class="grid gap-2">
            <Label for="email" class="font-semibold text-sm">Email</Label>
            <Input id="email" type="email" placeholder="your.email@example.com" class="bg-slate-50 border-none focus-visible:ring-2 focus-visible:ring-[#A855F7] focus-visible:ring-offset-0 " />
          </div>
        </div>

        <div class="grid gap-2 text-left">
          <Label for="password" class="font-semibold text-sm">Password</Label>
          <Input id="password" type="password" placeholder="••••••••" class="bg-slate-50 border-none focus-visible:ring-2 focus-visible:ring-[#A855F7] focus-visible:ring-offset-0 " />
        </div>

        <div class="flex items-center space-x-2 py-1">
          <Checkbox id="terms" />
          <label for="terms" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">
            I agree to the <a href="#" class="text-indigo-600 hover:underline">Terms of Service</a>
          </label>
        </div>

        <Button type="submit" class="w-full h-12 bg-black text-white hover:bg-zinc-800">
          Create Account
        </Button>

        <div class="relative">
          <div class="absolute inset-0 flex items-center">
            <Separator />
          </div>
          <div class="relative flex justify-center text-xs uppercase">
            <span class="bg-background px-2 text-muted-foreground">Or sign up with</span>
          </div>
        </div>

        <Button variant="outline" class="h-12 border-slate-200">
          <span class="font-bold">G</span>
        </Button>
      </form>

      <div class="text-center text-sm">
        Already have an account? 
        <a href="#" class="font-semibold text-indigo-600 hover:underline">Sign in</a>
      </div>
    </DialogContent>
  </Dialog>
</template>