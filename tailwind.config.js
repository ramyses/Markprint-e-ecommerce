import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/livewire/livewire/dist/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/Livewire/**/*.php',
    ],

    theme: {
        extend: {
            colors: {
                ink: {
                    DEFAULT: '#0a0a0a',
                    soft: '#161616',
                },
                paper: {
                    DEFAULT: '#f7f4ec',
                    muted: '#ebe6da',
                },
                mark: {
                    yellow: '#ffe600',
                    cyan: '#2ad4ff',
                    magenta: '#ff2d9b',
                    'yellow-hover': '#dec800',
                    'yellow-container': '#fff2a8',
                    'cyan-container': '#dcf5ff',
                    'magenta-container': '#ffecf0',
                },
                success: {
                    DEFAULT: '#15803d',
                    on: '#ffffff',
                },
                warning: {
                    DEFAULT: '#b45309',
                    on: '#ffffff',
                },
                surface: {
                    DEFAULT: '#f7f4ec',
                    container: '#ffffff',
                    muted: '#ebe6da',
                    variant: '#474646',
                },
                outline: {
                    DEFAULT: '#8f8d8d',
                    variant: '#c9c6c5',
                },
            },
            fontFamily: {
                sans: ['Manrope', ...defaultTheme.fontFamily.sans],
                display: ['Syne', ...defaultTheme.fontFamily.sans],
                mono: ['JetBrains Mono', 'ui-monospace', ...defaultTheme.fontFamily.mono],
            },
            borderRadius: {
                sm: '4px',
                DEFAULT: '8px',
                md: '10px',
                lg: '16px',
                xl: '20px',
            },
            maxWidth: {
                store: '1200px',
            },
            transitionDuration: {
                state: '120ms',
                surface: '220ms',
            },
            transitionTimingFunction: {
                surface: 'cubic-bezier(0.2, 0, 0, 1)',
            },
            backgroundImage: {
                'mark-gradient': 'linear-gradient(90deg, #2ad4ff, #ffe600, #ff2d9b)',
                'mark-gradient-br': 'linear-gradient(135deg, #2ad4ff, #ffe600, #ff2d9b)',
            },
        },
    },

    plugins: [forms],
};
