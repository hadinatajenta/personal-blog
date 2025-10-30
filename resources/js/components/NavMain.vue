<script setup lang="ts">
import {
    SidebarGroup,
    SidebarGroupLabel,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    SidebarMenuSub,
    SidebarMenuSubButton,
    SidebarMenuSubItem,
} from '@/components/ui/sidebar';
import { urlIsActive } from '@/lib/utils';
import { type NavItem } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';
import { ChevronRight } from 'lucide-vue-next';

defineProps<{
    items: NavItem[];
}>();

const page = usePage();

const isItemActive = (item: NavItem) =>
    urlIsActive(item.href, page.url) ||
    (item.children ?? []).some((child) => urlIsActive(child.href, page.url));

const isChildActive = (child: NavItem) => urlIsActive(child.href, page.url);
</script>

<template>
    <SidebarGroup class="px-2 py-0">
        <SidebarGroupLabel>Platform</SidebarGroupLabel>
        <SidebarMenu>
            <SidebarMenuItem v-for="item in items" :key="item.title">
                <SidebarMenuButton
                    as-child
                    :is-active="isItemActive(item)"
                    :tooltip="item.title"
                >
                    <Link :href="item.href">
                        <component :is="item.icon" />
                        <span>{{ item.title }}</span>
                        <ChevronRight
                            v-if="item.children?.length"
                            class="ml-auto size-4 text-muted-foreground transition-transform duration-200"
                            :class="{
                                'rotate-90 text-sidebar-accent-foreground':
                                    isItemActive(item),
                            }"
                        />
                    </Link>
                </SidebarMenuButton>
                <SidebarMenuSub v-if="item.children?.length">
                    <SidebarMenuSubItem
                        v-for="child in item.children"
                        :key="child.title"
                    >
                        <SidebarMenuSubButton
                            as-child
                            size="sm"
                            :is-active="isChildActive(child)"
                        >
                            <Link :href="child.href">
                                <component
                                    v-if="child.icon"
                                    :is="child.icon"
                                    class="size-3.5 text-muted-foreground"
                                />
                                <span>{{ child.title }}</span>
                            </Link>
                        </SidebarMenuSubButton>
                    </SidebarMenuSubItem>
                </SidebarMenuSub>
            </SidebarMenuItem>
        </SidebarMenu>
    </SidebarGroup>
</template>
