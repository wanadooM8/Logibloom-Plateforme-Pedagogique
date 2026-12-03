<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import { home } from '@/routes';
</script>

<style>
    .home-button {
        position: fixed;
        z-index: 20;
        bottom: 1.5rem;
        left: 1.5rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 2.75rem;
        padding: 0.5rem 1rem;
        border: 1px solid #a78bfa;
        border-radius: 0.5rem;
        background: #f4f6fb;
        color: #5b21b6;
        font-size: 0.875rem;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 0.5rem 1.5rem rgb(0 0 0 / 18%);
        transition: background-color 150ms ease, color 150ms ease;
    }

    .home-button:hover { background: #ede9fe; }
    .home-button:focus-visible { outline: 2px solid #c4b5fd; outline-offset: 3px; }

    @media (max-width: 640px) {
        .home-button { bottom: 1rem; left: 1rem; }
    }
</style>
