<script lang="ts">
    import type { Snippet } from 'svelte';
    import { Link, page } from '@inertiajs/svelte';
    import AppContent from '@/components/AppContent.svelte';
    import AppShell from '@/components/AppShell.svelte';
    import AppSidebar from '@/components/AppSidebar.svelte';
    import AppSidebarHeader from '@/components/AppSidebarHeader.svelte';
    import EmployeeBottomNav from '@/components/EmployeeBottomNav.svelte';
    import { Toaster } from '@/components/ui/sonner';
    import type { BreadcrumbItem } from '@/types';
    import ShieldAlert from '@lucide/svelte/icons/shield-alert';
    import X from '@lucide/svelte/icons/x';

    let {
        breadcrumbs = [],
        children,
    }: {
        breadcrumbs?: BreadcrumbItem[];
        children?: Snippet;
    } = $props();

    const user = $derived(page.props.auth?.user as any);
    const userRole = $derived((user?.role ?? '').toLowerCase());
    const isAdmin = $derived(
        userRole === 'admin' ||
        user?.email === 'admin@corporate.lms' ||
        user?.email === 'eduja.systems@gmail.com'
    );
    const hasMfa = $derived(Boolean(user?.two_factor_enabled));
    let isMfaDismissed = $state(false);
</script>

<AppShell variant="sidebar">
    <AppSidebar />
    <AppContent
        variant="sidebar"
        class="min-w-0 overflow-x-clip {!isAdmin ? 'pb-24 md:pb-6' : ''}"
    >
        <AppSidebarHeader {breadcrumbs} />
        {#if user && !hasMfa && !isMfaDismissed}
            <div class="px-4 md:px-6 pt-3">
                <div class="p-3 rounded-2xl bg-amber-500/10 border border-amber-500/25 text-amber-900 dark:text-amber-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs shadow-2xs">
                    <div class="flex items-center gap-2.5">
                        <div class="size-7 rounded-xl bg-amber-500/20 flex items-center justify-center shrink-0 text-amber-600 dark:text-amber-400">
                            <ShieldAlert class="size-4" />
                        </div>
                        <div>
                            <span class="font-bold">Keamanan Akun:</span>
                            <span class="text-muted-foreground dark:text-amber-300/80"> Multi-Factor Authentication (MFA / 2FA) belum aktif pada akun Anda.</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 self-end sm:self-auto shrink-0">
                        <Link
                            href="/settings/security"
                            class="px-3 py-1.5 rounded-xl bg-amber-600 hover:bg-amber-500 text-white font-semibold transition-colors text-[11px]"
                        >
                            Aktifkan MFA
                        </Link>
                        <button
                            type="button"
                            onclick={() => (isMfaDismissed = true)}
                            class="p-1 rounded-lg text-muted-foreground hover:text-foreground hover:bg-amber-500/20 transition-colors"
                            title="Tutup pemberitahuan"
                        >
                            <X class="size-3.5" />
                        </button>
                    </div>
                </div>
            </div>
        {/if}
        {@render children?.()}
    </AppContent>
    {#if !isAdmin}
        <EmployeeBottomNav />
    {/if}
    <Toaster />
</AppShell>
