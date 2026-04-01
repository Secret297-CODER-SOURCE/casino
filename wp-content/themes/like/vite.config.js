import { defineConfig } from 'vite';
import { resolve } from 'path';

export default defineConfig(async ({ mode }) => {
  const isProd = mode === 'production';
  const autoprefixer = (await import('autoprefixer')).default;

  return {
    build: {
      outDir: 'dist',
      emptyOutDir: true,
      sourcemap: !isProd,
      // Minify only in production
      minify: isProd ? 'esbuild' : false,
      rollupOptions: {
        input: {
          main:   resolve(__dirname, 'assets/js/app.js'),
          style:  resolve(__dirname, 'assets/scss/app.scss'),
          // vendor: resolve(__dirname, 'src/css/vendor.css'),
        },
        output: {
          entryFileNames: 'js/[name].js',
          chunkFileNames:  'js/[name].js',
          assetFileNames: (info) =>
            info.name.endsWith('.css')
              ? 'css/[name][extname]'
              : 'assets/[name][extname]',
        },
      },
    },
    css: {
      preprocessorOptions: {
        scss: {
          // Variables + mixins available in every SCSS file automatically
          additionalData: `@use "./assets/scss/base/_variables.scss" as *;`,
        },
      },
      postcss: {
        plugins: [autoprefixer],
      },
    },
    // No server block — Docker handles PHP/WP on localhost:8081
  };
});
