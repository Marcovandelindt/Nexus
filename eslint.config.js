import js from '@eslint/js';

export default [
    js.configs.recommended,
    {
        files: ['resources/js/**/*.js'],
        rules: {
            'no-console': 'warn',
            'no-unused-vars': 'error',
            'no-undef': 'error',
        },
        languageOptions: {
            ecmaVersion: 2024,
            sourceType: 'module',
            globals: {
                document: 'readonly',
                window: 'readonly',
                WeakSet: 'readonly',
                console: 'readonly',
            },
        },
    },
    {
        ignores: ['vendor/', 'node_modules/', 'public/build/'],
    },
];
