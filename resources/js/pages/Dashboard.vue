<script setup lang="ts">
import AppLayout from "@/layouts/AppLayout.vue";
import { type BreadcrumbItem } from "@/types";
// import { Head } from "@inertiajs/vue3";
import { ref, onMounted } from "vue";
import Chart from "primevue/chart";
import {
    Card,
    CardContent,
    CardHeader,
    CardTitle,
    CardDescription,
} from "@/components/ui/card";

const breadcrumbs: BreadcrumbItem[] = [
    { title: "Dashboard", href: "/dashboard" },
];

interface Statistics {
    memberships: { total: number; trends: Record<string, number> };
    news: { total: number; trends: Record<string, number> };
    partners: { total: number; trends: Record<string, number> };
    donation_accounts: { total: number; trends: Record<string, number> };
    newsletters: { total: number; trends: Record<string, number> };
}

const props = defineProps<{
    statistics: Statistics;
    contentManagementLogo: string;
}>();

const membershipsBarData = ref();
const newsBarData = ref();
const partnersBarData = ref();
const donationAccountsBarData = ref();
const newslettersBarData = ref();
const pieData = ref();
const chartOptions = ref();

const setBarChartData = (
    trends: Record<string, number>,
    label: string,
    colorVar = "--p-cyan-500"
) => {
    const labels = Object.keys(trends);
    const data = Object.values(trends);
    const documentStyle = getComputedStyle(document.documentElement);
    return {
        labels,
        datasets: [
            {
                label,
                data,
                backgroundColor: documentStyle.getPropertyValue(colorVar),
                borderColor: documentStyle.getPropertyValue(colorVar),
            },
        ],
    };
};

const setPieChartData = () => {
    const documentStyle = getComputedStyle(document.body);
    return {
        labels: [
            "Memberships",
            "News",
            "Partners",
            "Donation Accounts",
            "Newsletters",
        ],
        datasets: [
            {
                data: [
                    props.statistics.memberships?.total || 0,
                    props.statistics.news?.total || 0,
                    props.statistics.partners?.total || 0,
                    props.statistics.donation_accounts?.total || 0,
                    props.statistics.newsletters?.total || 0,
                ],
                backgroundColor: [
                    documentStyle.getPropertyValue("--p-cyan-500"),
                    documentStyle.getPropertyValue("--p-orange-500"),
                    documentStyle.getPropertyValue("--p-gray-500"),
                    documentStyle.getPropertyValue("--p-violet-500"),
                    documentStyle.getPropertyValue("--p-green-500"),
                ],
                hoverBackgroundColor: [
                    documentStyle.getPropertyValue("--p-cyan-400"),
                    documentStyle.getPropertyValue("--p-orange-400"),
                    documentStyle.getPropertyValue("--p-gray-400"),
                    documentStyle.getPropertyValue("--p-violet-400"),
                    documentStyle.getPropertyValue("--p-green-400"),
                ],
            },
        ],
    };
};

const setChartOptions = (isPie = false) => {
    const documentStyle = getComputedStyle(document.documentElement);
    const textColor = documentStyle.getPropertyValue("--p-text-color");
    const textColorSecondary = documentStyle.getPropertyValue(
        "--p-text-muted-color"
    );
    const surfaceBorder = documentStyle.getPropertyValue(
        "--p-content-border-color"
    );
    if (isPie) {
        return {
            plugins: {
                legend: {
                    display: true,
                    position: "top", // Place labels at the top
                    labels: {
                        usePointStyle: true,
                        color: textColor,
                        font: {
                            size: 14,
                            weight: "bold",
                        },
                        padding: 16,
                    },
                },
            },
            responsive: true,
            maintainAspectRatio: false,
        };
    }
    return {
        plugins: {
            legend: {
                labels: {
                    color: textColor,
                },
            },
        },
        scales: {
            x: {
                ticks: {
                    color: textColorSecondary,
                },
                grid: {
                    color: surfaceBorder,
                },
            },
            y: {
                beginAtZero: true,
                ticks: {
                    color: textColorSecondary,
                    stepSize: 1,
                    callback: function (value: number) {
                        return Number.isInteger(value) ? value : null;
                    },
                },
                grid: {
                    color: surfaceBorder,
                },
            },
        },
    };
};

onMounted(() => {
    membershipsBarData.value = setBarChartData(
        props.statistics.memberships?.trends || {},
        "Memberships",
        "--p-cyan-500"
    );
    newsBarData.value = setBarChartData(
        props.statistics.news?.trends || {},
        "News",
        "--p-orange-500"
    );
    partnersBarData.value = setBarChartData(
        props.statistics.partners?.trends || {},
        "Partners",
        "--p-gray-500"
    );
    donationAccountsBarData.value = setBarChartData(
        props.statistics.donation_accounts?.trends || {},
        "Donation Accounts",
        "--p-violet-500"
    );
    newslettersBarData.value = setBarChartData(
        props.statistics.newsletters?.trends || {},
        "Newsletters",
        "--p-green-500"
    );
    pieData.value = setPieChartData();
    chartOptions.value = setChartOptions();
});
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout
        :breadcrumbs="breadcrumbs"
        :contentManagementLogo="props.contentManagementLogo"
    >
        {{ contentManagementLogo }}

        <div class="flex flex-col gap-8 p-4">
            <!-- KPI Cards -->
            <div
                class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6 mb-8"
            >
                <Card>
                    <CardHeader>
                        <CardTitle>Memberships</CardTitle>
                        <CardDescription>Total memberships</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="text-3xl font-bold">
                            {{ props.statistics.memberships?.total ?? 0 }}
                        </div>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader>
                        <CardTitle>News</CardTitle>
                        <CardDescription>Total news</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="text-3xl font-bold">
                            {{ props.statistics.news?.total ?? 0 }}
                        </div>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader>
                        <CardTitle>Partners</CardTitle>
                        <CardDescription>Total partners</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="text-3xl font-bold">
                            {{ props.statistics.partners?.total ?? 0 }}
                        </div>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader>
                        <CardTitle>Donation Accounts</CardTitle>
                        <CardDescription
                            >Total donation accounts</CardDescription
                        >
                    </CardHeader>
                    <CardContent>
                        <div class="text-3xl font-bold">
                            {{ props.statistics.donation_accounts?.total ?? 0 }}
                        </div>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader>
                        <CardTitle>Newsletters</CardTitle>
                        <CardDescription>Total newsletters</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="text-3xl font-bold">
                            {{ props.statistics.newsletters?.total ?? 0 }}
                        </div>
                    </CardContent>
                </Card>
            </div>
            <!-- Charts: 2 per row -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="card">
                    <Chart
                        type="bar"
                        :data="membershipsBarData"
                        :options="chartOptions"
                        class="h-[20rem]"
                    />
                </div>
                <div class="card">
                    <Chart
                        type="bar"
                        :data="newsBarData"
                        :options="chartOptions"
                        class="h-[20rem]"
                    />
                </div>
                <div class="card">
                    <Chart
                        type="bar"
                        :data="partnersBarData"
                        :options="chartOptions"
                        class="h-[20rem]"
                    />
                </div>
                <div class="card">
                    <Chart
                        type="bar"
                        :data="donationAccountsBarData"
                        :options="chartOptions"
                        class="h-[20rem]"
                    />
                </div>
                <div class="card">
                    <Chart
                        type="bar"
                        :data="newslettersBarData"
                        :options="chartOptions"
                        class="h-[20rem]"
                    />
                </div>
                <div class="card flex justify-center">
                    <Chart
                        type="pie"
                        :data="pieData"
                        :options="setChartOptions(true)"
                        class="w-full md:w-[30rem]"
                    />
                </div>
            </div>
        </div>
    </AppLayout>
</template>
