<script lang="ts">
    import type { Snippet } from 'svelte';

    let {
        title = '',
        description = 'Eduja Corporate LMS - Solusi Pembelajaran & Manajemen Kompetensi Karyawan Enterprise',
        image = '/images/og-image.png',
        children,
    }: {
        title?: string;
        description?: string;
        image?: string;
        children?: Snippet;
    } = $props();

    const appName = import.meta.env.VITE_APP_NAME || 'Eduja LMS';
    const fullTitle = $derived(title ? `${title} - ${appName}` : appName);
</script>

<svelte:head>
    <title>{fullTitle}</title>
    <meta name="description" content={description} />
    <meta property="og:title" content={fullTitle} />
    <meta property="og:description" content={description} />
    <meta property="og:image" content={image} />
    <meta name="twitter:title" content={fullTitle} />
    <meta name="twitter:description" content={description} />
    <meta name="twitter:image" content={image} />
    {@render children?.()}
</svelte:head>
