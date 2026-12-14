<!-- Logo simplifié en SVG : remplace-le par ton vrai fichier de logo si tu l'as. -->
<script lang="ts">
    let { size = 'md' }: { size?: 'md' | 'lg' } = $props();
</script>

<div class="logo {size}">
    <svg viewBox="0 0 64 56" aria-hidden="true" focusable="false">
        <circle cx="32" cy="27" r="13" fill="#f6c04e" />
        <path d="M2 30c12-2 22 0 30 6 8-6 18-8 30-6l-4 20c-10-2-18-1-26 4-8-5-16-6-26-4z" fill="#1f9a85" />
        <path d="M32 5l21 8-21 8-21-8z" fill="var(--lb-brand)" />
        <path d="M20 18v6c0 3 24 3 24 0v-6l-12 5z" fill="var(--lb-brand)" />
        <path d="M51 14v9" stroke="var(--lb-brand)" stroke-width="2" stroke-linecap="round" />
    </svg>
    <span>LogiBloom</span>
</div>

<style>
    .logo {
        display: inline-flex;
        align-items: center;
        gap: 0.9rem;
        color: var(--lb-brand);
        font-weight: 800;
        letter-spacing: -0.02em;
    }
    .md svg { width: 3.4rem; }
    .md span { font-size: 2.1rem; }
    .lg svg { width: clamp(4.5rem, 9vw, 7rem); }
    .lg span { font-size: clamp(2.4rem, 5vw, 4.2rem); }
</style>
