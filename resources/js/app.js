import { createInertiaApp } from "@inertiajs/vue3";
import { configureEcho } from "@laravel/echo-vue";

configureEcho({
    broadcaster: "reverb",
});

const appName = import.meta.env.VITE_APP_NAME || "Laravel";

createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
});
