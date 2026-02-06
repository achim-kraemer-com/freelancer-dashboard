import { defineConfig } from 'vite'
import path from 'path'

export default defineConfig({
  root: '.',
  base: '/build/',
  build: {
    outDir: 'public/build',
    emptyOutDir: true,
    rollupOptions: {
      input: '/assets/app.js',
      output: {
        entryFileNames: 'app.js',
        assetFileNames: (chunkInfo) => {
          if (chunkInfo.name && chunkInfo.name.endsWith('.css')) return 'app.css'
          return chunkInfo.name || 'asset'
        }
      }
    }
  },
  resolve: {
    alias: {
      '@': path.resolve(__dirname, 'assets')
    }
  }
})
