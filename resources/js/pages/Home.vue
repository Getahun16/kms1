<script setup lang="ts">
import About from '@/components/About.vue';
import Bio from '@/components/Bio.vue';
import BlogList from '@/components/BlogList.vue';
import Branches from '@/components/Branches.vue';
import Faqs from '@/components/Faqs.vue';
import Footer from '@/components/Footer.vue';
import HeroSlider from '@/components/HeroSlider.vue';
import MissionVision from '@/components/MissionVision.vue';
import Navbar from '@/components/Navbar.vue';
import Partner from '@/components/Partner.vue';
import Services from '@/components/Services.vue';
import type { ServerPaginatedResponse } from '@/types/datatable';

interface Partner {
    id: number;
    name: string;
    logo: string | null;
    logo_path: string | null;
    created_at: string | null;
    updated_at: string | null;
    created_at_formatted: string | null;
    updated_at_formatted: string | null;
}

interface HeroSlide {
    id: number;
    title: string;
    description: string;
    image: string | null;
    created_at: string | null;
    updated_at: string | null;
}

interface News {
    id: number;
    title: string;
    url: string | null;
    content: string;
    image: string | null;
    source: string | null;
    created_at: string | null;
    updated_at: string | null;
}
interface About {
    id: number;
    content: string;
    image: string | null;
}
interface Branch {
    id: number;
    name: string;
    is_main: boolean | null;
    location: string | null;
    map_location: string | null;
    phone: string | null;
}
interface Member {
    id: number;
    title: string | null;
    name: string;
    position: string | null;
    type: string | null;
    branch: string | null;
    branch_id: number | null;
}

interface Bio {
    id: number;
    name: string;
    title: string;
    bio_text: string | null;
    photo: string | null;
    quote: string | null;
}
interface MissionVision {
    id: number;
    type: string;
    description: string;
    created_at: string | null;
    updated_at: string | null;
}

interface FrequentlyAskedQuestion {
    id: number;
    question: string;
    answer: string;
}
interface ContentManagement {
    id: number;
    key: string;
    value: string;
    type: 'image' | 'text';
    is_image: boolean;
    value_url: string | null;
    created_at: string | null;
}

const props = defineProps<{
    partners: ServerPaginatedResponse<Partner>;
    heroSlides: ServerPaginatedResponse<HeroSlide>;
    news: ServerPaginatedResponse<News>;
    abouts: ServerPaginatedResponse<About>;
    branches: ServerPaginatedResponse<Branch>;
    members: ServerPaginatedResponse<Member>;
    bios: ServerPaginatedResponse<Bio>;
    missionVision: ServerPaginatedResponse<MissionVision>;
    frequentlyAskedQuestions: ServerPaginatedResponse<FrequentlyAskedQuestion>;
    contents: ServerPaginatedResponse<ContentManagement>;
}>();
</script>
<template>
    <div class="min-h-screen bg-white">
        <Navbar />
        <HeroSlider :heroSlides="props.heroSlides" />
        <About :abouts="props.abouts" />
        <MissionVision :MissionVision="props.missionVision" />
        <BlogList :news="props.news" />
        <Bio :bios="props.bios" :members="props.members" :branches="props.branches" />
        <Services />
        <Branches :branches="props.branches" />
        <Faqs :frequentlyAskedQuestions="props.frequentlyAskedQuestions" />
        <Partner :partners="props.partners" />
        <Footer :contents="props.contents" />
    </div>
</template>
