<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { 
    LayoutGrid, 
    Package, 
    Users, 
    Settings, 
    LogOut,
    
} from 'lucide-vue-next';

import AppLogo from '@/components/AppLogo.vue';
import {
  Sidebar,
  SidebarContent,
  SidebarFooter,
  SidebarHeader,
  SidebarMenu,
  SidebarMenuButton,
  SidebarMenuItem,
  SidebarGroup,
  SidebarGroupLabel
} from '@/components/ui/sidebar';


// Define your navigation items here
const navItems = [
  { title: 'Dashboard', href: '/dashboard', icon: LayoutGrid },
  { title: 'Products', href: '/products', icon: Package },
  { title: 'Suppliers', href: '/suppliers', icon: Users },
];
</script>

<template>
  <Sidebar collapsible="icon" variant="inset" class="border-r">
    <SidebarHeader class="py-4">
      <SidebarMenu>
        <SidebarMenuItem>
          <SidebarMenuButton size="lg" as-child>
            <Link href="/dashboard" class="flex items-center gap-3">
              <div class="flex aspect-square size-8 items-center justify-center rounded-lg bg-black text-white">
                <AppLogo class="size-5" />
              </div>
              <div class="grid flex-1 text-left text-sm leading-tight">
                <span class="truncate font-serif">StockFlow</span>
                <span class="truncate text-xs text-muted-foreground">Pro Management</span>
              </div>
            </Link>
          </SidebarMenuButton>
        </SidebarMenuItem>
      </SidebarMenu>
    </SidebarHeader>

    <SidebarContent>
      <SidebarGroup>
        <SidebarGroupLabel>Platform</SidebarGroupLabel>
        <SidebarMenu>
          <SidebarMenuItem v-for="item in navItems" :key="item.title">
            <SidebarMenuButton as-child tooltip="item.title">
              <Link :href="item.href" class="flex items-center gap-3">
                <component :is="item.icon" class="size-4" />
                <span>{{ item.title }}</span>
              </Link>
            </SidebarMenuButton>
          </SidebarMenuItem>
        </SidebarMenu>
      </SidebarGroup>
    </SidebarContent>

    <SidebarFooter class="border-t p-4">
      <SidebarMenu>
        <SidebarMenuItem>
          <SidebarMenuButton as-child>
            <Link href="/settings" class="flex items-center gap-3">
              <Settings class="size-4" />
              <span>Settings</span>
            </Link>
          </SidebarMenuButton>
        </SidebarMenuItem>
        <SidebarMenuItem>
          <SidebarMenuButton class="text-red-500 hover:text-red-600 hover:bg-red-50">
            <LogOut class="size-4" />
            <span>Logout</span>
          </SidebarMenuButton>
        </SidebarMenuItem>
      </SidebarMenu>
    </SidebarFooter>
  </Sidebar>
</template>