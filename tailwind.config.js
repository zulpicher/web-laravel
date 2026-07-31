import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                // Display face — used sparingly, for page titles / big numbers
                display: ['Sora', ...defaultTheme.fontFamily.sans],
                // Body face — everything else
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                // Utility face — status codes, phone numbers, IDs, timestamps
                mono: ['"JetBrains Mono"', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                // Base surfaces
                base: {
                    DEFAULT: '#12141A', // app background
                    soft: '#0D0F14',    // sidebar / deepest layer
                },
                surface: {
                    DEFAULT: '#1B1E27', // card background
                    hover: '#232733',
                    border: '#2A2E3A',
                },
                // Text
                ink: {
                    DEFAULT: '#E7E9EE', // primary text
                    muted: '#8B92A5',   // secondary text
                    faint: '#565C6C',   // placeholders / disabled
                },
                // Signal accent — "connected" state, primary actions
                signal: {
                    DEFAULT: '#22C58B',
                    soft: '#22C58B1A',
                    hover: '#1CAE7A',
                },
                // Pending / connecting state
                pending: {
                    DEFAULT: '#F5A623',
                    soft: '#F5A6231A',
                },
                // Disconnected / error state
                danger: {
                    DEFAULT: '#EF4444',
                    soft: '#EF44441A',
                },
            },
            boxShadow: {
                card: '0 1px 2px 0 rgba(0,0,0,0.4), 0 1px 3px 0 rgba(0,0,0,0.3)',
            },
            keyframes: {
                'signal-ping': {
                    '0%': { transform: 'scale(1)', opacity: '0.6' },
                    '80%, 100%': { transform: 'scale(2.4)', opacity: '0' },
                },
            },
            animation: {
                'signal-ping': 'signal-ping 1.8s cubic-bezier(0,0,0.2,1) infinite',
            },
        },
    },

    plugins: [forms],
};
