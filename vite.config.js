import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                "resources/css/app.css",
                "resources/js/app.js",
                "resources/css/admin/admin.css",
                "resources/css/admin/dashboard.css",
                "resources/css/admin/pharmacies.css",
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
