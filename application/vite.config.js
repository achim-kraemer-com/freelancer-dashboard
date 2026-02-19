import { defineConfig } from 'vite'
import path from 'path'
import { fileURLToPath } from 'url'

const __dirname = path.dirname(fileURLToPath(import.meta.url))

export default defineConfig({
    root: 'assets',           // Source Assets
    publicDir: '../public',   // Symfony Webroot für statische Dateien
    base: '/build/',           // Browser URL für JS/CSS

    build: {
        outDir: '../public/build',
        emptyOutDir: true,
        manifest: true,
        rollupOptions: {
            input: 'app.js',       // relative zu root
            output: {
                entryFileNames: 'app.js',
                assetFileNames: chunk => {
                    if (chunk.name && chunk.name.endsWith('.css')) return 'app.css'
                    return chunk.name || 'asset'
                }
            }
        }
    },

    optimizeDeps: {
        entries: ['app.js']   // relative zu root
    },

    resolve: {
        alias: {
            '@': path.resolve(__dirname, 'assets')
        }
    },

    server: {
        host: true,
        port: 5173,
        strictPort: true,
        hmr: { clientPort: 5173 },

        // Symfony Proxy
        proxy: {
            '^/(?!build|@vite)': {
                target: 'http://apache', // Container-Name Apache
                changeOrigin: true,
                secure: false
            }
        }
    }
})
