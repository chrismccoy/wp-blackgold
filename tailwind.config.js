/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './*.php',
    './template-parts/**/*.php',
    './template-pages/**/*.php',
    './inc/**/*.php',
    './assets/js/**/*.js',
  ],

  safelist: [
    'bg-accent',
    'text-ink',
    'font-semibold',
    'bg-white/10',
    'hover:bg-white/20',
    'opacity-50',
  ],

  theme: {
    extend: {
      colors: {
        ink: '#0B0F1A',
        panel: '#121826',
        accent: '#FACC15',
        meta: '#8A97AB',
      },
      fontFamily: {
        sans: ['Inter', 'system-ui', '-apple-system', 'Segoe UI', 'sans-serif'],
        mono: ['JetBrains Mono', 'ui-monospace', 'SFMono-Regular', 'Menlo', 'monospace'],
      },
      maxWidth: {
        content: '72rem',
      },
      typography: (theme) => ({
        blackgold: {
          css: {
            '--tw-prose-body': theme('colors.slate[300]'),
            '--tw-prose-headings': theme('colors.white'),
            '--tw-prose-lead': theme('colors.slate[400]'),
            '--tw-prose-links': theme('colors.accent'),
            '--tw-prose-bold': theme('colors.white'),
            '--tw-prose-counters': theme('colors.meta'),
            '--tw-prose-bullets': theme('colors.accent'),
            '--tw-prose-hr': 'rgb(255 255 255 / 0.1)',
            '--tw-prose-quotes': theme('colors.slate[300]'),
            '--tw-prose-quote-borders': theme('colors.accent'),
            '--tw-prose-captions': theme('colors.meta'),
            '--tw-prose-code': theme('colors.accent'),
            '--tw-prose-pre-code': theme('colors.slate[300]'),
            '--tw-prose-pre-bg': theme('colors.ink'),
            '--tw-prose-th-borders': 'rgb(255 255 255 / 0.1)',
            '--tw-prose-td-borders': 'rgb(255 255 255 / 0.05)',
          },
        },
      }),
    },
  },

  plugins: [require('@tailwindcss/typography')],
};
