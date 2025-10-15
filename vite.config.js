import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
/*import tailwindcss from '@tailwindcss/vite';*/

export default defineConfig({

    server: {
        host: '0.0.0.0', // Expone Vite a toda IP
        port: 5173,      // El puerto por defecto
        hmr: {
            host: 'zenitram.test' /* process.env.VITE_DOMAIN_APP */, // Cambia esto por tu dominio o IP LAN
        }
    },
    plugins: [
        laravel({
            input: [
                'resources/css/app.css', 
                'resources/js/app.js',
                'resources/js/users/index.js'
            ],
            refresh: true,
        })/*,
        tailwindcss(),*/
    ],
});
