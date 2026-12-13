import js from '@eslint/js';
import globals from 'globals';

export default [
    {
        ignores: ['assets/js/vendor/**', 'node_modules/**'],
    },
    js.configs.recommended,
    {
        files: ['assets/js/**/*.js', 'eslint.config.js'],
        languageOptions: {
            ecmaVersion: 'latest',
            sourceType: 'module',
            globals: {
                ...globals.browser,
                ...globals.node,
            },
        },
        rules: {
            eqeqeq: ['error', 'always'],
            'no-unused-vars': ['error', { argsIgnorePattern: '^_' }],
            'prefer-const': 'error',
        },
    },
];
