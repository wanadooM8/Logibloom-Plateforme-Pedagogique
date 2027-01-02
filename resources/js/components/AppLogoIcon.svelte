<script lang="ts">
    let { size = 'md' }: { size?: 'sm' | 'md' | 'lg' | 'sidebar' } = $props();
</script>

<div class="logo {size}">
    <svg
        class="logo-emblem w-10 h-9 shrink-0"
        viewBox="0 0 88 78"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
        aria-hidden="true"
        focusable="false"
    >
        <path d="M27.5 44C25.5 34.5 31.5 25 44 25C56.5 25 62.5 34.5 60.5 44C56.5 49 49.5 54 44 58.5C38.5 54 31.5 49 27.5 44Z" fill="#F7BE49" />
        <polygon points="44,4 73,15.5 44,26.5 15,15.5" fill="#292673" />
        <path d="M28.5 21.8L27 30C33.5 34.8 39 36.8 44 36.8C49 36.8 54.5 34.8 61 30L59.5 21.8L44 28L28.5 21.8Z" fill="#292673" />
        <path d="M67 17.8V28.5" stroke="#292673" stroke-width="2.2" stroke-linecap="round" />
        <circle cx="67" cy="29.5" r="2" fill="#292673" />
        <path d="M65.2 31C64.6 34.5 64.5 38 67 38C69.5 38 69.4 34.5 68.8 31H65.2Z" fill="#292673" />
        <path d="M8.5 45.5C19.5 46 31.5 51 42.5 60.5C32 53 20 49.2 6.8 49.2L8.5 45.5Z" fill="#13947E" />
        <path d="M79.5 45.5C68.5 46 56.5 51 45.5 60.5C56 53 68 49.2 81.2 49.2L79.5 45.5Z" fill="#13947E" />
        <path d="M4.5 51.8C19 51.8 32 56.2 44 65.5C56 56.2 69 51.8 83.5 51.8L75.5 74.5C63.5 72.5 53 72.8 44 75.2C35 72.8 24.5 72.5 12.5 74.5L4.5 51.8Z" fill="#13947E" />
    </svg>

    <span
        class="logo-wordmark inline-flex items-baseline text-[22px] font-semibold tracking-[-0.015em] leading-none select-none"
        style="color: #292673"
    >
        <span>LogiBl</span>
        <svg
            class="logo-gears w-[34px] h-[22px] mx-[1px] self-center translate-y-[1px] shrink-0"
            viewBox="0 0 46 30"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
            aria-hidden="true"
            focusable="false"
        >
            <g transform="translate(12, 18.5)">
                <g fill="#F7BE49">
                    <rect x="-2" y="-10.5" width="4" height="21" rx="1" />
                    <rect x="-2" y="-10.5" width="4" height="21" rx="1" transform="rotate(45)" />
                    <rect x="-2" y="-10.5" width="4" height="21" rx="1" transform="rotate(90)" />
                    <rect x="-2" y="-10.5" width="4" height="21" rx="1" transform="rotate(135)" />
                    <circle cx="0" cy="0" r="8" />
                </g>
                <circle cx="0" cy="0" r="4.2" fill="#F7F8F9" />
            </g>
            <g transform="translate(32.5, 13.5)">
                <g fill="#F7BE49">
                    <rect x="-2.2" y="-12" width="4.4" height="24" rx="1.1" />
                    <rect x="-2.2" y="-12" width="4.4" height="24" rx="1.1" transform="rotate(45)" />
                    <rect x="-2.2" y="-12" width="4.4" height="24" rx="1.1" transform="rotate(90)" />
                    <rect x="-2.2" y="-12" width="4.4" height="24" rx="1.1" transform="rotate(135)" />
                    <circle cx="0" cy="0" r="9.2" />
                </g>
                <circle cx="0" cy="0" r="4.8" fill="#F7F8F9" />
            </g>
        </svg>
        <span>m</span>
    </span>
</div>

<style>
    .logo {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        color: #292673;
        font-weight: 600;
    }

    .logo-wordmark {
        color: #292673;
    }

    .sm .logo-emblem {
        width: 2.5rem;
        height: auto;
    }

    .sm .logo-gears {
        width: 2.125rem;
        height: auto;
    }

    .sm .logo-wordmark {
        font-size: 1.375rem;
    }

    .md .logo-emblem {
        width: 4rem;
        height: auto;
    }

    .md .logo-gears {
        width: 2.875rem;
        height: auto;
    }

    .md .logo-wordmark {
        font-size: 2.1rem;
    }

    .lg .logo-emblem {
        width: clamp(4.5rem, 9vw, 7rem);
        height: auto;
    }

    .lg .logo-gears {
        width: clamp(2.125rem, 4.25vw, 3rem);
        height: auto;
    }

    .lg .logo-wordmark {
        font-size: clamp(2.4rem, 5vw, 4.2rem);
    }

    .sidebar.logo {
        gap: 0.5rem;
    }

    .sidebar .logo-emblem {
        width: 2.5rem;
        height: auto;
    }

    .sidebar .logo-gears {
        width: 1.75rem;
        height: auto;
    }

    .sidebar .logo-wordmark {
        font-size: 1.25rem;
    }
</style>
