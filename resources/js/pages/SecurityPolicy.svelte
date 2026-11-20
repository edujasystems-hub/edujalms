<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import ShieldCheck from '@lucide/svelte/icons/shield-check';
    import ArrowLeft from '@lucide/svelte/icons/arrow-left';
    import Mail from '@lucide/svelte/icons/mail';
    import Lock from '@lucide/svelte/icons/lock';
    import CheckCircle2 from '@lucide/svelte/icons/check-circle-2';
    import AlertTriangle from '@lucide/svelte/icons/alert-triangle';
</script>

<AppHead title="Kebijakan Keamanan & Vulnerability Disclosure - Eduja LMS" />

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
            <Link
                href="/"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-border bg-card hover:bg-muted text-foreground text-xs font-semibold transition-colors"
            >
                <ArrowLeft class="size-3.5" />
                <span>Kembali ke Beranda</span>
            </Link>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-5xl mx-auto px-4 sm:px-6 py-10 w-full space-y-8">
        <!-- Title Banner -->
        <div class="rounded-2xl border border-border bg-card p-6 md:p-8 shadow-xs space-y-4">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-800">
                <ShieldCheck class="size-4" />
                <span>RFC 9116 Compliant Security Policy</span>
            </div>
            <h1 class="text-3xl font-extrabold tracking-tight text-foreground">
                Kebijakan Keamanan & Vulnerability Disclosure Program (VDP)
            </h1>
            <p class="text-sm text-muted-foreground leading-relaxed">
                Di Eduja LMS (PT Nusantara Digital Solusindo), keamanan data korporasi, integritas kurikulum, dan privasi karyawan adalah prioritas tertinggi kami. Kami menyambut baik kolaborasi dengan peneliti keamanan independen untuk mengidentifikasi dan menyelesaikan potensi celah keamanan secara bertanggung jawab.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Channel Kontak -->
            <div class="md:col-span-1 rounded-2xl border border-border bg-card p-5 space-y-4 shadow-xs">
                <h3 class="text-sm font-bold text-foreground flex items-center gap-2">
                    <Mail class="size-4 text-indigo-600" />
                    <span>Saluran Pelaporan</span>
                </h3>
                <p class="text-xs text-muted-foreground leading-relaxed">
                    Kirimkan laporan teknis kerentanan Anda ke tim Security Response kami melalui:
                </p>
                <div class="p-3 rounded-xl bg-muted/50 border border-border/80 text-xs font-medium text-foreground break-all">
                    security@edujalms.com
                </div>
                <div class="space-y-2 text-xs text-muted-foreground">
                    <div class="flex items-center gap-2">
                        <CheckCircle2 class="size-3.5 text-emerald-600 shrink-0" />
                        <span>SLA Respon Awal: &le; 24 jam</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <CheckCircle2 class="size-3.5 text-emerald-600 shrink-0" />
                        <span>Validasi Teknis: &le; 3 hari kerja</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <CheckCircle2 class="size-3.5 text-emerald-600 shrink-0" />
                        <span>Pemberian Penghargaan Hall of Fame</span>
                    </div>
                </div>
            </div>

            <!-- Panduan Riset Aman -->
            <div class="md:col-span-2 space-y-6">
                <!-- Safe Harbor Commitment -->
                <div class="rounded-2xl border border-border bg-card p-6 space-y-3 shadow-xs">
                    <h3 class="text-base font-bold text-foreground flex items-center gap-2">
                        <Lock class="size-4 text-indigo-600" />
                        <span>Komitmen Safe Harbor (Perlindungan Peneliti Etis)</span>
                    </h3>
                    <p class="text-xs text-muted-foreground leading-relaxed">
                        Jika Anda melakukan pengujian keamanan dengan itikad baik (good faith), mematuhi panduan ini, dan tidak mengeksploitasi data sensitif pengguna, kami berkomitmen untuk:
                    </p>
                    <ul class="space-y-1.5 text-xs text-muted-foreground list-disc pl-5">
                        <li>Tidak mengambil tindakan hukum atau melaporkan ke penegak hukum atas aktivitas pengujian yang sah.</li>
                        <li>Bekerja sama secara transparan untuk memahami dan memverifikasi temuan Anda.</li>
                        <li>Mencantumkan nama Anda di halaman <Link href="/security-acknowledgments" class="text-indigo-600 underline font-semibold">Hall of Fame Keamanan</Link> setelah perbaikan berhasil dirilis.</li>
                    </ul>
                </div>

                <!-- Scope -->
                <div class="rounded-2xl border border-border bg-card p-6 space-y-3 shadow-xs">
                    <h3 class="text-base font-bold text-foreground flex items-center gap-2">
                        <CheckCircle2 class="size-4 text-emerald-600" />
                        <span>Ruang Lingkup Pengujian (In-Scope)</span>
                    </h3>
                    <ul class="space-y-1.5 text-xs text-muted-foreground list-disc pl-5">
                        <li>Aplikasi Web Eduja LMS (*.edujalms.com).</li>
                        <li>Autentikasi & Autorisasi (Role Admin, Tutor, Employee, Multi-Factor Authentication).</li>
                        <li>API Endpoints, CSRF/XSS, SQL Injection, dan Broken Access Control (IDOR).</li>
                    </ul>
                </div>

                <!-- Out of Scope -->
                <div class="rounded-2xl border border-amber-500/30 bg-amber-500/5 p-6 space-y-3">
                    <h3 class="text-base font-bold text-amber-900 dark:text-amber-300 flex items-center gap-2">
                        <AlertTriangle class="size-4 text-amber-600" />
                        <span>Aktivitas Dilarang (Out-of-Scope)</span>
                    </h3>
                    <ul class="space-y-1.5 text-xs text-muted-foreground list-disc pl-5">
                        <li>Serangan Denial of Service (DoS / DDoS) terhadap infrastruktur Cloudflare atau origin server.</li>
                        <li>Social Engineering, Phishing, atau serangan fisik terhadap staf dan kantor perusahaan.</li>
                        <li>Perusakan data, pengubahan akun milik pengguna lain tanpa persetujuan, atau pemerasan.</li>
                    </ul>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="w-full border-t border-border/80 bg-background/50 py-6 text-center text-xs text-muted-foreground">
        <p>&copy; 2026 PT Nusantara Digital Solusindo & Eduja Learning Media. Seluruh hak cipta dilindungi.</p>
        <p class="mt-1">
            <a href="/.well-known/security.txt" class="text-indigo-600 underline font-medium">RFC 9116 security.txt</a> &bull;
            <Link href="/security-acknowledgments" class="text-indigo-600 underline font-medium ml-1">Hall of Fame</Link>
        </p>
    </footer>
</div>
