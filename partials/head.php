<?php
declare(strict_types=1);
$pageTitle = $pageTitle ?? 'Hearth & Pantry — Recipe & Ingredient Finder';
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= e($pageTitle) ?></title>

  <!-- Tailwind CSS CDN (with forms & container-queries plugins) configured with exact Stitch tokens -->
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    globalThis.tailwind = globalThis.tailwind || {};
    globalThis.tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            'accent': '#C85A32',
            'success': '#2E6B45',
            'warning': '#A6631B',
            'light-primary': '#9F3C16',
            'light-on-primary': '#FFFFFF',
            'light-primary-container': '#BF542C',
            'light-on-primary-container': '#FFFBFF',
            'light-secondary': '#87503E',
            'light-on-secondary': '#FFFFFF',
            'light-secondary-container': '#FDB69E',
            'light-on-secondary-container': '#794533',
            'light-tertiary': '#006578',
            'light-on-tertiary': '#FFFFFF',
            'light-tertiary-container': '#008097',
            'light-on-tertiary-container': '#F9FDFF',
            'light-error': '#BA1A1A',
            'light-on-error': '#FFFFFF',
            'light-error-container': '#FFDAD6',
            'light-on-error-container': '#93000A',
            'light-background': '#FFF8F6',
            'light-on-background': '#241916',
            'light-surface': '#FFF8F6',
            'light-surface-dim': '#EAD6D0',
            'light-surface-bright': '#FFF8F6',
            'light-surface-container-lowest': '#FFFFFF',
            'light-surface-container-low': '#FFF1ED',
            'light-surface-container': '#FFE9E3',
            'light-surface-container-high': '#F9E4DE',
            'light-surface-container-highest': '#F3DED8',
            'light-on-surface': '#241916',
            'light-surface-variant': '#FBDCD2',
            'light-on-surface-variant': '#57423B',
            'light-outline': '#8A726A',
            'light-outline-variant': '#DEC0B7',
            'light-inverse-surface': '#3A2E2A',
            'light-inverse-on-surface': '#FFEDE8',
            'light-inverse-primary': '#FFB59C',
            'light-shadow': '#000000',
            'light-scrim': '#000000',
            'dark-primary': '#FFB59C',
            'dark-on-primary': '#5C1900',
            'dark-primary-container': '#E46F45',
            'dark-on-primary-container': '#230500',
            'dark-secondary': '#FDB69E',
            'dark-on-secondary': '#4F2414',
            'dark-secondary-container': '#6B3A28',
            'dark-on-secondary-container': '#E9A58E',
            'dark-tertiary': '#72D4EE',
            'dark-on-tertiary': '#003641',
            'dark-tertiary-container': '#329DB6',
            'dark-on-tertiary-container': '#001116',
            'dark-error': '#FFB4AB',
            'dark-on-error': '#690005',
            'dark-error-container': '#93000A',
            'dark-on-error-container': '#FFDAD6',
            'dark-background': '#1B110E',
            'dark-on-background': '#F3DED8',
            'dark-surface': '#1B110E',
            'dark-surface-dim': '#1B110E',
            'dark-surface-bright': '#433632',
            'dark-surface-container-lowest': '#150C09',
            'dark-surface-container-low': '#241916',
            'dark-surface-container': '#281D1A',
            'dark-surface-container-high': '#332724',
            'dark-surface-container-highest': '#3F322E',
            'dark-on-surface': '#F3DED8',
            'dark-surface-variant': '#57423B',
            'dark-on-surface-variant': '#DEC0B7',
            'dark-outline': '#A58B83',
            'dark-outline-variant': '#57423B',
            'dark-inverse-surface': '#F3DED8',
            'dark-inverse-on-surface': '#3A2E2A',
            'dark-inverse-primary': '#A23E18',
            'dark-shadow': '#000000',
            'dark-scrim': '#000000',
          },
          borderRadius: {
            'sm': '4px',
            'DEFAULT': '8px',
            'md': '12px',
            'lg': '16px',
            'xl': '20px',
            'full': '9999px',
          },
          spacing: {
            'gutter-xs': '4px',
            'gutter-sm': '8px',
            'gutter-md': '16px',
            'gutter-lg': '24px',
            'gutter-xl': '32px',
            'section': '48px',
            'page-margin': '32px',
          },
          fontFamily: {
            'display': ['"Crimson Pro"', 'Georgia', 'serif'],
            'headline': ['"Crimson Pro"', 'Georgia', 'serif'],
            'title': ['Commissioner', 'system-ui', 'sans-serif'],
            'body': ['Commissioner', 'system-ui', 'sans-serif'],
            'label': ['Commissioner', 'system-ui', 'sans-serif'],
            'mono': ['"Spline Sans Mono"', 'monospace'],
          },
          fontSize: {
            'display-lg': ['44px', { lineHeight: '50px', letterSpacing: '-0.5px', fontWeight: '600' }],
            'display-lg-mobile': ['32px', { lineHeight: '38px', letterSpacing: '-0.25px', fontWeight: '600' }],
            'headline-lg': ['36px', { lineHeight: '42px', letterSpacing: '-0.25px', fontWeight: '600' }],
            'headline-lg-mobile': ['28px', { lineHeight: '34px', letterSpacing: '-0.2px', fontWeight: '600' }],
            'headline-md': ['26px', { lineHeight: '32px', letterSpacing: '0px', fontWeight: '600' }],
            'headline-sm': ['22px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '600' }],
            'title-lg': ['18px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '600' }],
            'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0.1px', fontWeight: '600' }],
            'body-lg': ['17px', { lineHeight: '30px', letterSpacing: '0px', fontWeight: '400' }],
            'body-md': ['15px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
            'body-sm': ['13px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '400' }],
            'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '600' }],
            'label-md': ['13px', { lineHeight: '18px', letterSpacing: '0.2px', fontWeight: '500' }],
            'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.25px', fontWeight: '500' }],
            'mono-sm': ['13px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '500' }],
          },
          transitionDuration: {
            'state-change': '120ms',
            'surface-enter': '220ms',
            'surface-exit': '150ms',
          },
          transitionTimingFunction: {
            'state-change': 'ease-out',
            'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
            'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
          },
        },
      },
    };
  </script>

  <!-- Google Fonts: Crimson Pro, Commissioner, Spline Sans Mono & Material Symbols Outlined -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Commissioner:wght@400;500;600&family=Crimson+Pro:wght@600;700&family=Spline+Sans+Mono:wght@500&display=swap"
    rel="stylesheet"
  />
  <link
    href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block"
    rel="stylesheet"
  />

  <script>
    (function () {
      const saved = localStorage.getItem('hp-theme');
      if (saved === 'dark') {
        document.documentElement.classList.add('dark');
      }
    })();
  </script>

  <style>
    .material-symbols-outlined {
      display: inline-block;
      width: 1em;
      height: 1em;
      line-height: 1 !important;
      box-sizing: content-box;
      overflow: hidden;
      white-space: nowrap;
      direction: ltr;
      vertical-align: middle;
    }
    dialog::backdrop {
      background: rgba(0, 0, 0, 0.42);
    }
    dialog[open] {
      animation: surfaceEnter 220ms cubic-bezier(0.2, 0, 0, 1);
    }
    @keyframes surfaceEnter {
      from {
        opacity: 0;
        transform: translateY(8px) scale(0.99);
      }
      to {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }
    @keyframes cardEnter {
      from {
        opacity: 0;
        transform: translateY(10px) scale(0.985);
      }
      to {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }
    @keyframes cardExit {
      from {
        opacity: 1;
        transform: scale(1) translateY(0);
      }
      to {
        opacity: 0;
        transform: scale(0.95) translateY(-6px);
      }
    }
    @keyframes cardNewGlow {
      0% {
        box-shadow: 0 0 0 0 rgba(159, 60, 22, 0.35);
      }
      70% {
        box-shadow: 0 0 0 8px rgba(159, 60, 22, 0);
      }
      100% {
        box-shadow: 0 0 0 0 rgba(159, 60, 22, 0);
      }
    }
    .card-enter {
      animation: cardEnter 240ms cubic-bezier(0.2, 0, 0, 1) both;
      animation-delay: min(calc(var(--card-index, 0) * 35ms), 210ms);
    }
    .card-exit {
      animation: cardExit 180ms cubic-bezier(0.3, 0, 1, 1) forwards;
      pointer-events: none;
    }
    .card-new {
      animation: cardEnter 260ms cubic-bezier(0.2, 0, 0, 1) both, cardNewGlow 1.1s ease-out 180ms;
    }
    .recipe-card-hover {
      transition: transform 180ms ease-out, box-shadow 180ms ease-out, border-color 150ms ease-out;
    }
    .recipe-card-hover:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 24px -10px rgba(36, 25, 22, 0.16);
    }
    .dark .recipe-card-hover:hover {
      box-shadow: 0 10px 24px -10px rgba(0, 0, 0, 0.45);
    }
    @media (prefers-reduced-motion: reduce) {
      .card-enter, .card-exit, .card-new, dialog[open] {
        animation: none !important;
      }
      .recipe-card-hover, .recipe-card-hover img {
        transition: none !important;
        transform: none !important;
      }
    }
  </style>
</head>
<body class="min-h-screen overflow-x-hidden bg-light-surface text-light-on-surface dark:bg-dark-surface dark:text-dark-on-surface font-body antialiased selection:bg-light-secondary-container selection:text-light-on-surface">
  <div class="min-h-screen flex flex-col bg-light-surface dark:bg-dark-surface">
