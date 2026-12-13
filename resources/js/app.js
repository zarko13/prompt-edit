import { createInertiaApp } from "@inertiajs/vue3";
import { configureEcho } from "@laravel/echo-vue";
import Toast from "@/Helpers/Toast";

configureEcho({
    broadcaster: "reverb",
});

const appName = import.meta.env.VITE_APP_NAME || "Laravel";

Toast.init();

createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
});
