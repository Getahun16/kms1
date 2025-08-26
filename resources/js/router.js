// DELETE THIS ENTIRE FILE
import FrontPage from "./pages/FrontPage.vue";
import AdminPage from "./pages/AdminPage.vue";

const routes = [
    { path: "/", component: FrontPage },
    { path: "/admin", component: AdminPage },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

export default router;
