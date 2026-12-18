import js from '@eslint/js';
import wordpress from '@wordpress/eslint-plugin';
import prettier from 'eslint-plugin-prettier';

export default [
	js.configs.recommended,
	{
		plugins: {
			'@wordpress': wordpress,
			prettier,
		},
		rules: {
			...wordpress.configs.recommended.rules,
		},
	},
];
