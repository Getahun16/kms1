<script setup lang="ts">
import NavMain from "@/components/NavMain.vue";

import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from "@/components/ui/sidebar";
import { type NavItem } from "@/types";
// import { Link } from "@inertiajs/vue3";
import {
    BookOpen,
    Building2,
    CreditCard,
    FileText,
    Heart,
    HelpCircle,
    Image,
    Info,
    LayoutGrid,
    Mail,
    MapPin,
    Newspaper,
    Target,
    UserCircle,
    Users,
} from "lucide-vue-next"; // Add more icons

import AppLogo from "./AppLogo.vue";
import NavUser from "./NavUser.vue";

interface ContentManagementProps {
    contentManagementLogo?: string;
}

defineProps<ContentManagementProps>();

const mainNavItems: NavItem[] = [
    {
        title: "Dashboard",
        href: route("dashboard"),
        icon: LayoutGrid,
    },
    {
        title: "News",
        href: route("news.index"),
        icon: Newspaper,
    },
    {
        title: "Mission & Vision",
        href: route("mission-vision.index"),
        icon: Target,
    },
    {
        title: "Hero Slides",
        href: route("hero-slides.index"),
        icon: Image,
    },
    {
        title: "Donation Accounts",
        href: route("donation-accounts.index"),
        icon: CreditCard,
    },
    // {
    //     title: 'Events',
    //     href: route('events.index'),
    //     icon: LayoutGrid,
    // },
    // {
    //     title: 'Blog',
    //     href: route('blog.index'),
    //     icon: FileText,

    // },
    // {
    //     title: 'Service',
    //     href: route('services.index'),
    //     icon: LayoutGrid,
    // },
    {
        title: "Content Management",
        href: route("content.index"),
        icon: FileText,
    },
    {
        title: "About",
        href: route("about.index"), // assumes named route('about.index') exists
        icon: Info,
    },
    {
        title: "FAQs",
        href: route("faqs.index"), // assumes named route('faqs.index') exists
        icon: HelpCircle,
    },
    {
        title: "Membership",
        href: route("membership.index"),
        icon: Heart,
    },

    {
        title: "Newsletters",
        href: route("admin.newsletters.index"), // Inertia route helper
        icon: Mail,
    },
    {
        title: "Partners",
        href: route("admin.partners.index"),
        icon: Building2,
    },
    {
        title: "Contact Us",
        href: route("contact.index"),
        icon: UserCircle,
    },

    //   {
    //     title: 'Work Records',
    //     href: route('works.index'),
    //     icon: Briefcase, // briefcase for work
    // },
    {
        title: "Members",
        href: route("members.index"),
        icon: Users,
    },
    {
        title: "Branches",
        href: route("branches.index"),
        icon: MapPin,
    },
    {
        title: "Bio",
        href: route("bio.index"),
        icon: BookOpen,
    },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="route('dashboard')">
                            <AppLogo
                                :contentManagementLogo="
                                    contentManagementLogo ?? ''
                                "
                            />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
