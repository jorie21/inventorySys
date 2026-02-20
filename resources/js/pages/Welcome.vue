<script setup lang="ts">
import { ref } from 'vue';
import TopBar from '@/components/TopBar.vue';
import {
  Card,
  CardContent,
  CardHeader,
  CardTitle,
  CardDescription,
} from '@/components/ui/card';
import ModalLogin from '@/pages/auth/Login.vue';
import ModalRegister from '@/pages/auth/Register.vue';
import { features } from '@/constants/features';

const isModalOpen = ref(false);
</script>

<template>
  <TopBar />
  <div class="grid h-screen place-content-center gap-4 text-center">
    <h1 class="font-serif text-7xl leading-none font-light tracking-tight md:text-8xl lg:text-9xl">
      Inventory<br />Refined
    </h1>
    <p class="font-mono text-black/60 uppercase">
      Precision Management for Modern Business
    </p>
    <div class="grid grid-cols-2 gap-2">
      <ModalLogin v-model:open="isModalOpen" />
      <ModalRegister />
    </div>
  </div>

  <!-- Feature Cards Section -->
  <section class="px-6 max-w-6xl  mx-auto">
    <div class="mb-10 text-center">
      <p class="font-mono text-xs uppercase tracking-widest text-black/40">What's inside</p>
    </div>
    <div class="grid grid-rows-4 grid-cols-2 gap-4">
      <Card
        v-for="feature in features"
        :key="feature.title"
        class="group transition-all duration-300 border-black/50 hover:shadow-md hover:-translate-y-0.5"
      >
        <CardHeader>
          <span class="text-2xl text-black/20 group-hover:text-[#A855F7] transition-colors duration-200 mb-1">
            {{ feature.icon }}
          </span>
          <CardTitle class="font-serif font-light tracking-tight">
            {{ feature.title }}
          </CardTitle>
        </CardHeader>
        <CardContent>
          <CardDescription class="font-mono text-xs leading-relaxed">
            {{ feature.description }}
          </CardDescription>
        </CardContent>
      </Card>
    </div>
  </section>
</template>