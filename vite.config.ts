import react from '@vitejs/plugin-react';
import { copyFileSync } from 'node:fs';
import { defineConfig } from 'vitest/config';

export default defineConfig(({ mode }) => {
  // "single" maakt één los HTML-bestand; zie scripts/single-file.mjs.
  const single = mode === 'single';
  return {
    base: single ? './' : '/de-keeting-community-hub/',
    build: single
      ? { outDir: 'dist-single', assetsInlineLimit: 10_000_000, cssCodeSplit: false, copyPublicDir: false }
      : { outDir: 'dist' },
    plugins: [
      react(),
      {
        // GitHub Pages kent geen routes: 404.html laat de app elke link zelf openen.
        name: 'spa-fallback',
        apply: 'build',
        closeBundle() {
          if (!single) copyFileSync('dist/index.html', 'dist/404.html');
        },
      },
    ],
    test: { environment: 'node' },
  };
});
