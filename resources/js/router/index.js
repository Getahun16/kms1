import { createRouter, createWebHistory } from "vue-router";
import { defineAsyncComponent } from "vue";
import { useAuthStore } from "../stores/auth";

// Import Pages
const FrontPage = () => import("../page/FrontPage.vue");
const LoginPage = () => import("../page/LoginPage.vue");
const Dashboard = () => import("../pages/Dashboard.vue");
const EmployeeDashboard = () => import("../page/EmployeeDashboard.vue");
const AdminPage = () => import("../pages/Dashboard.vue");

// Use defineAsyncComponent for placeholders
const AdminEmployees = defineAsyncComponent(() =>
    Promise.resolve({ template: "<div>Admin Employees Page</div>" })
);
const AdminRoles = defineAsyncComponent(() =>
    Promise.resolve({ template: "<div>Admin Roles & Permissions Page</div>" })
);
const AdminReports = defineAsyncComponent(() =>
    Promise.resolve({ template: "<div>Admin Reports Page</div>" })
);
const AdminSkills = defineAsyncComponent(() =>
    Promise.resolve({ template: "<div>Admin Skills Page</div>" })
);
const AdminKnowledge = defineAsyncComponent(() =>
    Promise.resolve({ template: "<div>Admin Knowledge Base Page</div>" })
);
const AdminSystem = defineAsyncComponent(() =>
    Promise.resolve({ template: "<div>Admin System Settings Page</div>" })
);

const routes = [
    {
        path: "/",
        name: "Home",
        component: FrontPage,
        meta: { requiresGuest: false }, // Public page - no auth required
    },
    {
        path: "/login",
        name: "Login",
        component: LoginPage,
        meta: { requiresGuest: true }, // Only for non-authenticated users
    },
    {
        path: "/admin",
        name: "Admin",
        beforeEnter: (to, from, next) => {
            // Check if user is authenticated
            const authStore = useAuthStore();
            if (!authStore.isAuthenticated) {
                // Redirect to login with admin intent
                next({ name: "Login", query: { redirect: "/admin" } });
            } else {
                // Check if user has admin role
                const userRoles =
                    authStore.user?.roles?.map((role) => role.name) || [];
                if (userRoles.includes("Super Admin")) {
                    next();
                } else {
                    // Redirect non-admin users to their appropriate dashboard
                    if (userRoles.includes("HR Manager")) {
                        next("/hr-dashboard");
                    } else if (userRoles.includes("Manager")) {
                        next("/manager-dashboard");
                    } else {
                        next("/employee-dashboard");
                    }
                }
            }
        },
        component: Dashboard,
        meta: { requiresAuth: true, requiresRole: "Super Admin" },
    },
    {
        path: "/admin-dashboard",
        name: "Dashboard",
        component: Dashboard,
        meta: { requiresAuth: true, requiresRole: "Super Admin" },
    },
    {
        path: "/employee-dashboard",
        name: "EmployeeDashboard",
        component: EmployeeDashboard,
        meta: { requiresAuth: true },
    },
    {
        path: "/manager-dashboard",
        name: "ManagerDashboard",
        component: EmployeeDashboard,
        meta: { requiresAuth: true, requiresRole: "Manager" },
    },
    {
        path: "/hr-dashboard",
        name: "HRDashboard",
        component: EmployeeDashboard,
        meta: { requiresAuth: true, requiresRole: "HR Manager" },
    },
    {
        path: "/dashboard",
        name: "Dashboard",
        component: EmployeeDashboard,
        meta: { requiresAuth: true },
    },

    // Admin subroutes
    {
        path: "/admin/employees",
        name: "AdminEmployees",
        component: AdminEmployees,
        meta: { requiresAuth: true, requiresRole: "Super Admin" },
    },
    {
        path: "/admin/roles",
        name: "AdminRoles",
        component: AdminRoles,
        meta: { requiresAuth: true, requiresRole: "Super Admin" },
    },
    {
        path: "/admin/reports",
        name: "AdminReports",
        component: AdminReports,
        meta: { requiresAuth: true, requiresRole: "Super Admin" },
    },
    {
        path: "/admin/skills",
        name: "AdminSkills",
        component: AdminSkills,
        meta: { requiresAuth: true, requiresRole: "Super Admin" },
    },
    {
        path: "/admin/knowledge",
        name: "AdminKnowledge",
        component: AdminKnowledge,
        meta: { requiresAuth: true, requiresRole: "Super Admin" },
    },
    {
        path: "/admin/system",
        name: "AdminSystem",
        component: AdminSystem,
        meta: { requiresAuth: true, requiresRole: "Super Admin" },
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

// Updated navigation guard
router.beforeEach(async (to, from, next) => {
    const authStore = useAuthStore();

    console.log("[Router] Navigating to:", to.fullPath);
    console.log(
        "[Router] Auth initialized:",
        authStore.initialized,
        "Authenticated:",
        authStore.isAuthenticated
    );

    // Wait for auth initialization
    if (!authStore.initialized) {
        const waitForInit = () =>
            new Promise((resolve) => {
                const check = () => {
                    if (authStore.initialized) resolve();
                    else setTimeout(check, 10);
                };
                check();
            });
        await waitForInit();
        console.log("[Router] Waited for auth initialization");
    }

    // Initialize auth if not authenticated
    if (!authStore.isAuthenticated) {
        authStore.initializeAuth();
        console.log(
            "[Router] Called initializeAuth, Authenticated:",
            authStore.isAuthenticated
        );
    }

    // Check if route requires authentication
    if (to.meta.requiresAuth && !authStore.isAuthenticated) {
        console.log(
            "[Router] Route requires auth but user not authenticated, redirecting to login"
        );
        next({ name: "Login", query: { redirect: to.fullPath } });
        return;
    }

    // Redirect authenticated users away from guest-only routes (but allow home page)
    if (
        to.meta.requiresGuest &&
        authStore.isAuthenticated &&
        to.name !== "Home"
    ) {
        console.log(
            "[Router] User authenticated but trying to access guest route, redirecting to dashboard"
        );
        const user = authStore.user;
        const roles = user?.roles || [];

        if (roles.some((role) => role.name === "Super Admin")) {
            next("/admin");
        } else if (roles.some((role) => role.name === "HR Manager")) {
            next("/hr-dashboard");
        } else if (roles.some((role) => role.name === "Manager")) {
            next("/manager-dashboard");
        } else {
            next("/employee-dashboard");
        }
        return;
    }

    // Check role-based access
    if (to.meta.requiresRole && authStore.isAuthenticated) {
        const userRoles = authStore.user?.roles?.map((role) => role.name) || [];
        if (!userRoles.includes(to.meta.requiresRole)) {
            console.log(
                `[Router] User does not have required role: ${to.meta.requiresRole}`
            );
            // Redirect to appropriate dashboard
            if (userRoles.includes("Super Admin")) {
                next("/admin");
            } else if (userRoles.includes("HR Manager")) {
                next("/hr-dashboard");
            } else if (userRoles.includes("Manager")) {
                next("/manager-dashboard");
            } else {
                next("/employee-dashboard");
            }
            return;
        }
    }

    console.log("[Router] Route allowed:", to.fullPath);
    next();
});

export default router;
