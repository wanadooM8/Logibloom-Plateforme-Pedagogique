<script lang="ts">
    import { getInitials } from '@/lib/initials';

    let { nom, photo }: { nom: string; photo?: string | null } = $props();
</script>

{#if photo}
    <img src={photo} alt="" class="size-9 shrink-0 rounded-full object-cover" />
{:else}
    <span
        class="flex size-9 shrink-0 items-center justify-center rounded-full bg-[#e1f3e9] text-xs font-semibold text-[#087653]"
        aria-hidden="true"
    >
        {getInitials(nom)}
    </span>
{/if}
