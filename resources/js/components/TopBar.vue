<script setup lang="ts">
import { ref, onMounted } from 'vue'

const isLoaded = ref(false)

onMounted(() => {
  setTimeout(() => {
    isLoaded.value = true
  }, 100)
})
</script>

<template >
  <header 
    class="border-b border-black/10 w-full z-100 transition-all backdrop-blur-lg bg-white/1 duration-700 fixed" 
    :class="isLoaded ? 'translate-y-0 opacity-100' : '-translate-y-full opacity-0'"
  >
    <div class="max-w-7xl mx-auto px-8 py-6">
      <nav class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 md:gap-0">
        <!-- Logo -->
        <div class="group cursor-pointer">
          <div class="font-serif text-2xl font-light tracking-wider relative">
            StockFlow
            <div class="absolute bottom-[-4px] left-0 w-0 h-px bg-black transition-all duration-[600ms] ease-[cubic-bezier(0.16,1,0.3,1)] group-hover:w-full"></div>
          </div>
        </div>

        <!-- Navigation Links -->
        <div class="flex gap-8 md:gap-12 font-mono text-xs  uppercase tracking-[0.15em]">
          <a href="#" class="group relative text-black no-underline transition-opacity duration-300">
            Platform
            <div class="absolute bottom-[-4px] left-0 w-0 h-[1px] bg-black transition-all duration-[400ms] ease-[cubic-bezier(0.16,1,0.3,1)] group-hover:w-full"></div>
          </a>
          <a href="#" class="group relative text-black no-underline transition-opacity duration-300">
            Solutions
            <div class="absolute bottom-[-4px] left-0 w-0 h-[1px] bg-black transition-all duration-[400ms] ease-[cubic-bezier(0.16,1,0.3,1)] group-hover:w-full"></div>
          </a>
          <a href="#" class="group relative text-black no-underline transition-opacity duration-300">
            Contact
            <div class="absolute bottom-[-4px] left-0 w-0 h-[1px] bg-black transition-all duration-[400ms] ease-[cubic-bezier(0.16,1,0.3,1)] group-hover:w-full"></div>
          </a>
        </div>
      </nav>
    </div>
  </header>
</template>

