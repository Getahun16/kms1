<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import { Button } from '../../components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '../../components/ui/card';
import { Separator } from '../../components/ui/separator';
import { User, Edit, ArrowLeft, Mail, Phone, Badge, Globe, Fingerprint, MapPin, Users } from 'lucide-vue-next';
import AppLayout from '../../layouts/AppLayout.vue';
import { type BreadcrumbItem } from '../../types';

interface Membership {
  id: number;
  full_name: string;
  date_of_birth: string;
  email: string;
  phone_number: string;
  gender: string;
  occupation: string;
  id_type: string;
  id_number: string;
  issued_authority: string;
  issued_place: string;
  issued_date: string;
  expiry_date: string;
  address_type: string;
  nationality: string;
  city: string;
  district_or_wereda: string;
  district_or_wereda_number: string;
  father_name: string;
  mother_name: string;
  grandfather_name: string;
  created_at: string;
  updated_at: string;
}

interface Response<T> {
  data: T;
}

const props = defineProps<{
  membership: Response<Membership>;
}>();

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'System', href: route('dashboard') },
  { title: 'Memberships', href: route('membership.index') },
  { title: 'Membership Details', href: '#' },
];
</script>

<template>
  <Head title="Membership Details" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="container mx-auto px-4 py-8 max-w-6xl">
      <!-- Header Section -->
      <div class="flex items-center justify-between mb-8">
        <div class="flex items-center gap-4">
          <Link :href="route('membership.index')"
            class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-10 w-10">
            <ArrowLeft class="h-4 w-4" />
          </Link>
          <div>
            <h1 class="text-3xl font-bold tracking-tight">{{ props.membership.data.full_name }}</h1>
            <p class="text-muted-foreground">Membership Details</p>
          </div>
        </div>
        <div class="flex items-center gap-2">
          <Link :href="route('membership.edit', { membership: props.membership.data.id })">
            <Button class="gap-2">
              <Edit class="h-4 w-4" />
              Edit
            </Button>
          </Link>
        </div>
      </div>

      <!-- Main Content Grid -->
      <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        <!-- Basic Information Card -->
        <Card>
          <CardHeader>
            <CardTitle class="flex items-center gap-2">
              <User class="h-5 w-5 text-primary" />
              Basic Information
            </CardTitle>
          </CardHeader>
          <CardContent class="space-y-4">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2 text-sm font-medium text-muted-foreground">
                <Badge class="h-4 w-4" />
                Full Name
              </div>
              <span class="font-mono text-sm">{{ props.membership.data.full_name }}</span>
            </div>
            <Separator />
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2 text-sm font-medium text-muted-foreground">
                <Mail class="h-4 w-4" />
                Email
              </div>
              <span class="font-mono text-sm">{{ props.membership.data.email }}</span>
            </div>
            <Separator />
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2 text-sm font-medium text-muted-foreground">
                <Phone class="h-4 w-4" />
                Phone Number
              </div>
              <span class="font-mono text-sm">{{ props.membership.data.phone_number }}</span>
            </div>
            <Separator />
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2 text-sm font-medium text-muted-foreground">
                <Globe class="h-4 w-4" />
                Nationality
              </div>
              <span class="font-mono text-sm">{{ props.membership.data.nationality }}</span>
            </div>
            <Separator />
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2 text-sm font-medium text-muted-foreground">
                <Badge class="h-4 w-4" />
                Gender
              </div>
              <span class="font-mono text-sm">{{ props.membership.data.gender }}</span>
            </div>
            <Separator />
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2 text-sm font-medium text-muted-foreground">
                <Badge class="h-4 w-4" />
                Date of Birth
              </div>
              <span class="font-mono text-sm">{{ props.membership.data.date_of_birth }}</span>
            </div>
          </CardContent>
        </Card>

        <!-- Identification Card -->
        <Card>
          <CardHeader>
            <CardTitle class="flex items-center gap-2">
              <Fingerprint class="h-5 w-5 text-primary" />
              Identification
            </CardTitle>
          </CardHeader>
          <CardContent class="space-y-4">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2 text-sm font-medium text-muted-foreground">
                ID Type
              </div>
              <span class="font-mono text-sm">{{ props.membership.data.id_type }}</span>
            </div>
            <Separator />
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2 text-sm font-medium text-muted-foreground">
                ID Number
              </div>
              <span class="font-mono text-sm">{{ props.membership.data.id_number }}</span>
            </div>
            <Separator />
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2 text-sm font-medium text-muted-foreground">
                Issued Authority
              </div>
              <span class="font-mono text-sm">{{ props.membership.data.issued_authority }}</span>
            </div>
            <Separator />
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2 text-sm font-medium text-muted-foreground">
                Issued Place
              </div>
              <span class="font-mono text-sm">{{ props.membership.data.issued_place }}</span>
            </div>
            <Separator />
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2 text-sm font-medium text-muted-foreground">
                Issued Date
              </div>
              <span class="font-mono text-sm">{{ props.membership.data.issued_date }}</span>
            </div>
            <Separator />
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2 text-sm font-medium text-muted-foreground">
                Expiry Date
              </div>
              <span class="font-mono text-sm">{{ props.membership.data.expiry_date }}</span>
            </div>
          </CardContent>
        </Card>

        <!-- Address Card -->
        <Card>
          <CardHeader>
            <CardTitle class="flex items-center gap-2">
              <MapPin class="h-5 w-5 text-primary" />
              Address
            </CardTitle>
          </CardHeader>
          <CardContent class="space-y-4">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2 text-sm font-medium text-muted-foreground">
                Address Type
              </div>
              <span class="font-mono text-sm">{{ props.membership.data.address_type }}</span>
            </div>
            <Separator />
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2 text-sm font-medium text-muted-foreground">
                City
              </div>
              <span class="font-mono text-sm">{{ props.membership.data.city }}</span>
            </div>
            <Separator />
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2 text-sm font-medium text-muted-foreground">
                District / Wereda
              </div>
              <span class="font-mono text-sm">{{ props.membership.data.district_or_wereda }}</span>
            </div>
            <Separator />
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2 text-sm font-medium text-muted-foreground">
                District / Wereda Number
              </div>
              <span class="font-mono text-sm">{{ props.membership.data.district_or_wereda_number }}</span>
            </div>
          </CardContent>
        </Card>

        <!-- Family Card -->
        <Card>
          <CardHeader>
            <CardTitle class="flex items-center gap-2">
              <Users class="h-5 w-5 text-primary" />
              Family
            </CardTitle>
          </CardHeader>
          <CardContent class="space-y-4">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2 text-sm font-medium text-muted-foreground">
                Father's Name
              </div>
              <span class="font-mono text-sm">{{ props.membership.data.father_name }}</span>
            </div>
            <Separator />
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2 text-sm font-medium text-muted-foreground">
                Mother's Name
              </div>
              <span class="font-mono text-sm">{{ props.membership.data.mother_name }}</span>
            </div>
            <Separator />
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2 text-sm font-medium text-muted-foreground">
                Grandfather's Name
              </div>
              <span class="font-mono text-sm">{{ props.membership.data.grandfather_name }}</span>
            </div>
          </CardContent>
        </Card>
      </div>
    </div>
  </AppLayout>
</template>