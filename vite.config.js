import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';
import path from 'path';

export default defineConfig(({ command }) => ({
	plugins: [react()],
	base: command === 'build' ? './' : '/',
	publicDir: 'src/public',
	server: {
		host: '127.0.0.1',
		port: 5173,
		strictPort: true,
		cors: true,
		hmr: {
			host: '127.0.0.1',
			protocol: 'ws',
			port: 5173,
		},
	},
	build: {
		manifest: true,
		outDir: 'dist',
		rollupOptions: {
			input: {
				main: path.resolve(__dirname, 'src/js/main.js'),
				home: path.resolve(__dirname, 'src/js/home.js'),
				blog: path.resolve(__dirname, 'src/js/blog.js'),
				page: path.resolve(__dirname, 'src/js/page.js'),
				single: path.resolve(__dirname, 'src/js/single.js'),
				page404: path.resolve(__dirname, 'src/js/page404.js'),
			},
			output: {
				entryFileNames: 'js/[name].js',
				chunkFileNames: 'js/[name]-[hash].js',
				assetFileNames: assetInfo => {
					const name = assetInfo.name || '';
					if (name.endsWith('.css')) return 'css/[name][extname]';
					if (/\.(woff2?|ttf|otf|eot)$/.test(name)) return 'fonts/[name][extname]';
					if (/\.(png|jpe?g|gif|svg|webp|avif)$/.test(name)) return 'img/[name][extname]';
					return 'assets/[name][extname]';
				},
			},
		},
	},
}));
