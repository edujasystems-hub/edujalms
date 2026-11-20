<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import Award from '@lucide/svelte/icons/award';
    import ArrowLeft from '@lucide/svelte/icons/arrow-left';
    import ShieldCheck from '@lucide/svelte/icons/shield-check';
    import ExternalLink from '@lucide/svelte/icons/external-link';

    const honorees = [
        {
            name: "Cloudflare Security Research Team",
            finding: "Edge TLS & HSTS Enforcement Optimization",
            date: "November 2026",
            badge: "Infrastructure",
        },
        {
            name: "Eduja Internal Red Team",
            finding: "TOTP Multi-Factor Authentication & Scraper Labyrinth Tarpit",
            date: "November 2026",
            badge: "Application Core",
        },
    ];
</script>

<AppHead title="Hall of Fame Keamanan - Eduja LMS" />

<div class="min-h-screen bg-slate-50 dark:bg-slate-950 text-foreground flex flex-col">
    <!-- Header -->
    <header class="w-full border-b border-border/80 bg-background/80 backdrop-blur-md sticky top-0 z-40">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <Link href="/" class="flex items-center gap-2">
                <img
                    src="/images/logo.png"
                    alt="Eduja Learning Media"
                    class="h-9 w-auto object-contain"
                />
            </Link>
            <div class="flex items-center gap-3">
                <Link
                    href="/security-policy"
                    class="text-xs text-muted-foreground hover:text-foreground font-medium"
                >
                    Kebijakan Keamanan
                </Link>
                <Link
                    href="/"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-border bg-card hover:bg-muted text-foreground text-xs font-semibold transition-colors"
                >
                    <ArrowLeft class="size-3.5" />
                    <span>Kembali</span>
                </Link>
            </div>
        </div>
    </header>

    <!-- Main -->
    <main class="flex-1 max-w-5xl mx-auto px-4 sm:px-6 py-10 w-full space-y-8">
        <div class="rounded-2xl border border-border bg-card p-6 md:p-8 shadow-xs space-y-4">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800">
                <Award class="size-4" />
                <span>Security Hall of Fame</span>
            </div>
            <h1 class="text-3xl font-extrabold tracking-tight text-foreground">
                Daftar Penghargaan Peneliti Keamanan
            </h1>
            <p class="text-sm text-muted-foreground leading-relaxed">
                Kami menyampaikan apresiasi dan penghargaan setinggi-tingginya kepada para peneliti keamanan dan kontributor etis yang telah membantu memperkuat postur keamanan sistem Eduja LMS dan melindungi data pengguna korporat kami.
            </p>
        </div>

        <!-- Honorees Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            {#each honorees as honoree}
                <div class="p-5 rounded-2xl border border-border bg-card shadow-xs flex items-start gap-4">
                    <div class="size-10 rounded-xl bg-indigo-50 dark:bg-indigo-950/60 border border-indigo-200 dark:border-indigo-800 flex items-center justify-center shrink-0 text-indigo-600">
                        <ShieldCheck class="size-5" />
                    </div>
                    <div class="flex-1 space-y-1">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="text-sm font-bold text-foreground">{honoree.name}</h3>
                            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-muted border border-border/80 text-muted-foreground">
                                {honoree.badge}
                            </span>
                        </div>
                        <p class="text-xs text-muted-foreground">{honoree.finding}</p>
                        <p class="text-[11px] text-muted-foreground/80 pt-1">{honoree.date}</p>
                    </div>
                </div>
            {/each}
        </div>

        <!-- How to get listed -->
        <div class="p-6 rounded-2xl border border-border bg-muted/30 text-center space-y-3">
            <h3 class="text-sm font-bold text-foreground">Ingin berkontribusi pada keamanan Eduja LMS?</h3>
            <p class="text-xs text-muted-foreground max-w-xl mx-auto">
                Temukan kerentanan keamanan sesuai panduan Vulnerability Disclosure Program kami dan kirimkan laporan Anda ke tim keamanan kami.
            </p>
            <Link
                href="/security-policy"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-semibold shadow-xs transition-colors"
            >
                <span>Baca Panduan Pelaporan</span>
                <ExternalLink class="size-3.5" />
            </Link>
        </div>
    </main>

    <!-- Footer -->
    <footer class="w-full border-t border-border/80 bg-background/50 py-6 text-center text-xs text-muted-foreground">
        <p>&copy; 2026 PT Nusantara Digital Solusindo & Eduja Learning Media.</p>
    </footer>
</div>
