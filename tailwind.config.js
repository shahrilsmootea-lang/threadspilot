import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/View/Components/**/*.php',
        './app/Livewire/**/*.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'biru-utama': '#185FA5',
                'biru-gelap': '#124A82',
                kuning: '#FAC775',
                'biru-tint': '#EAF2FA',
                'teks-gelap': '#16202B',
                'teks-sekunder': '#64748B',
                'teks-muted': '#94A0AF',
                'teks-label': '#374254',
                border: '#E3E8EF',
                'bg-halaman': '#EEF1F5',
                'bg-lembut': '#FAFBFC',
                'bg-toggle': '#F3F5F8',
                hijau: '#1E9E5A',
                'hijau-bg': '#E6F6ED',
                warning: '#B9791F',
                'warning-bg': '#FDF3E3',
            },
            backgroundImage: {
                'gradient-utama': 'linear-gradient(135deg, #185FA5 0%, #124A82 100%)',
            },
            boxShadow: {
                card: '0 4px 24px rgba(22,32,43,0.08)',
            },
            borderRadius: {
                card: '16px',
                'card-sm': '14px',
                btn: '10px',
            },
            borderWidth: {
                1.5: '1.5px',
            },
        },
    },

    plugins: [forms],
};
