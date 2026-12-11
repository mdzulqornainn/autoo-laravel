import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/**
 * Konfigurasi Tailwind AutoOto.
 * Seluruh token (warna, radius, spacing, tipografi, motion) disalin dari
 * desain_stitch/autooto_design_system.md agar tampilan sama dengan desain Stitch.
 *
 * @type {import('tailwindcss').Config}
 */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            colors: {
                'primary': '#5b4fe9',
                'on-primary': '#ffffff',
                'primary-tint': '#eeecfd',
                'on-primary-tint': '#3824c8',
                'background': '#fafafa',
                'on-background': '#1f1f1f',
                'surface': '#ffffff',
                'on-surface': '#1f1f1f',
                'ink': '#1f1f1f',
                'on-ink': '#ffffff',
                'muted': '#5f5e5e',
                'outline': '#e5e2e1',
                // Warna semantik status pengingat servis
                'status-overdue': '#dc2626',
                'status-overdue-bg': '#fee2e2',
                'on-status-overdue-bg': '#991b1b',
                'status-soon': '#b45309',
                'status-soon-bg': '#fef3c7',
                'on-status-soon-bg': '#92400e',
                'status-safe': '#16a34a',
                'status-safe-bg': '#dcfce7',
                'on-status-safe-bg': '#166534',
            },
            borderRadius: {
                'sm': '8px',
                'md': '12px',
                'lg': '18px',
                'xl': '24px',
                'full': '9999px',
            },
            spacing: {
                'gutter-xs': '4px',
                'gutter-sm': '8px',
                'gutter-md': '16px',
                'gutter-lg': '24px',
                'gutter-xl': '32px',
                'section': '80px',
                'page-margin': '32px',
            },
            fontFamily: {
                sans: ['Outfit', ...defaultTheme.fontFamily.sans],
                'display': ['Outfit', 'sans-serif'],
                'step': ['Outfit', 'sans-serif'],
                'headline': ['Outfit', 'sans-serif'],
                'title': ['Outfit', 'sans-serif'],
                'body': ['Outfit', 'sans-serif'],
                'label': ['Outfit', 'sans-serif'],
                'brand': ['Outfit', 'sans-serif'],
            },
            fontSize: {
                'display-lg-light': ['80px', { lineHeight: '84px', letterSpacing: '-2px', fontWeight: '200' }],
                'display-lg-light-mobile': ['32px', { lineHeight: '36px', letterSpacing: '-0.5px', fontWeight: '200' }],
                'display-lg-bold': ['80px', { lineHeight: '84px', letterSpacing: '-2px', fontWeight: '800' }],
                'display-lg-bold-mobile': ['32px', { lineHeight: '36px', letterSpacing: '-0.5px', fontWeight: '800' }],
                'display-md-light': ['56px', { lineHeight: '60px', letterSpacing: '-1.5px', fontWeight: '200' }],
                'display-md-light-mobile': ['28px', { lineHeight: '32px', letterSpacing: '-0.5px', fontWeight: '200' }],
                'display-md-bold': ['56px', { lineHeight: '60px', letterSpacing: '-1.5px', fontWeight: '800' }],
                'display-md-bold-mobile': ['28px', { lineHeight: '32px', letterSpacing: '-0.5px', fontWeight: '800' }],
                'step-number': ['64px', { lineHeight: '68px', letterSpacing: '-2px', fontWeight: '200' }],
                'step-number-mobile': ['32px', { lineHeight: '36px', letterSpacing: '-1px', fontWeight: '200' }],
                'headline-lg': ['32px', { lineHeight: '38px', letterSpacing: '-0.5px', fontWeight: '700' }],
                'headline-md': ['24px', { lineHeight: '30px', letterSpacing: '-0.25px', fontWeight: '600' }],
                'title-lg': ['20px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '600' }],
                'title-md': ['16px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '600' }],
                'body-lg': ['18px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '400' }],
                'body-md': ['15px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
                'body-sm': ['13px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
                'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
                'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.25px', fontWeight: '600' }],
                'label-pill': ['11px', { lineHeight: '14px', letterSpacing: '1.2px', fontWeight: '600' }],
                'brand-wordmark': ['18px', { lineHeight: '20px', letterSpacing: '2.5px', fontWeight: '800' }],
            },
            boxShadow: {
                // Bayangan "ambient diffuse" pengganti border pada kartu
                'card': '0 12px 36px -8px rgba(31, 31, 31, 0.07)',
            },
            transitionDuration: {
                'state-change': '150ms',
                'surface-enter': '240ms',
            },
            transitionTimingFunction: {
                'state-change': 'ease-out',
                'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
            },
        },
    },

    plugins: [forms],
};
