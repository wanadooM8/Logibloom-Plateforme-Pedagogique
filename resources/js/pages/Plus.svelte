<script module lang="ts">
    import { plus } from '@/routes/professeur';

    export const layout = {
        breadcrumbs: [{ title: 'Plus', href: plus() }],
    };
</script>

<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import ChevronRight from '@lucide/svelte/icons/chevron-right';
    import AppHead from '@/components/AppHead.svelte';
    import { sectionsSecondaires } from '@/lib/navigation';
    import { toUrl } from '@/lib/utils';
</script>

<AppHead title="Plus" />

<div class="flex flex-col gap-6 p-4 md:p-6">
    <div>
        <h1 class="text-[1.75rem] font-bold text-[#16201c]">Plus</h1>
        <p class="text-sm text-[#5b6b63]">Les autres sections</p>
    </div>

    <ul
        class="divide-y divide-[#e5eee9] overflow-hidden rounded-xl border border-[#e5eee9] bg-white"
    >
        {#each sectionsSecondaires as section (section.title)}
            <li>
                <Link
                    href={toUrl(section.href)}
                    class="flex min-h-14 items-center gap-3 px-4 text-sm font-semibold text-[#26332e] hover:bg-[#f2f8f4]"
                >
                    {#if section.icon}
                        <section.icon class="size-5 shrink-0" />
                    {/if}
                    <span class="flex-1">{section.title}</span>
                    <ChevronRight class="size-4 shrink-0" />
                </Link>
            </li>
        {/each}
    </ul>
</div>
