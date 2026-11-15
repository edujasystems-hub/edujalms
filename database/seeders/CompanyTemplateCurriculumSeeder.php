<?php

namespace Database\Seeders;

use App\Models\ClassGroup;
use App\Models\Company;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\EmployeeGroup;
use App\Models\Lesson;
use App\Models\Tutor;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class CompanyTemplateCurriculumSeeder extends Seeder
{
    /**
     * Seed production-ready curriculum template for 1 company:
     * 1. Company Core Values (Budaya Perusahaan & Nilai Inti)
     * 2. Employee Onboarding (Orientasi & Alur Kerja Karyawan Baru)
     * 3. Divisi IT (Information Technology: Secure Coding, Git Flow, Cloud & Incident Response)
     * 4. Divisi FAT (Finance, Accounting & Tax: Cash Flow, Reimbursement & Tax Compliance)
     * 5. Divisi Operasional (Operations: SOP Alur Kerja, SLA, Kaizen 5S & Manajemen Vendor)
     */
    public function run(): void
    {
        // 1. Resolve Company (PT Nusantara Digital Solusindo - NDS)
        $company = Company::where('code', 'NDS')->first()
            ?? Company::first()
            ?? Company::create([
                'name' => 'PT Nusantara Digital Solusindo',
                'code' => 'NDS',
                'industry' => 'Teknologi Informasi & Telekomunikasi',
                'email' => 'corporate@nusantaradigital.id',
                'phone' => '+62 21 555 1234',
                'address' => 'Gedung Cyber 2, Lt. 18, Jl. H.R. Rasuna Said, Jakarta Selatan',
                'logo_url' => 'https://images.unsplash.com/photo-1599305445671-ac291c95aaa9?w=160&auto=format&fit=crop&q=80',
                'is_active' => true,
            ]);

        // 2. Resolve Tutors & Users
        $tutorSiti = Tutor::where('email', 'siti.rahmawati@eduja.academy')->first() ?? Tutor::first();
        $tutorBudi = Tutor::where('email', 'budi.santoso@eduja.academy')->first() ?? Tutor::first();
        $tutorRian = Tutor::where('email', 'rian.adiputra@eduja.academy')->first() ?? Tutor::first();
        $admin = User::where('role', 'admin')->first();
        $employee = User::where('email', 'employee@corporate.lms')->first() ?? User::where('role', 'employee')->first();

        // 3. Create Class Groups / Categories
        $groupCoreOnboarding = ClassGroup::firstOrCreate(
            ['slug' => 'company-culture-core-onboarding'],
            [
                'name' => 'Company Culture & Core Onboarding',
                'description' => 'Fondasi utama seluruh insan perusahaan: internalisasi nilai luhur NDS, kode etik bisnis, dan program orientasi karyawan baru.',
                'badge_color' => 'indigo',
                'icon' => 'shield-check',
                'is_active' => true,
            ]
        );

        $groupDivisionalIT = ClassGroup::firstOrCreate(
            ['slug' => 'it-software-engineering-academy'],
            [
                'name' => 'IT & Software Engineering Academy',
                'description' => 'Standar rekayasa perangkat lunak enterprise: secure coding, git flow, arsitektur microservices, dan keandalan sistem cloud.',
                'badge_color' => 'blue',
                'icon' => 'cpu',
                'is_active' => true,
            ]
        );

        $groupDivisionalFAT = ClassGroup::firstOrCreate(
            ['slug' => 'fat-excellence-track'],
            [
                'name' => 'Finance, Accounting & Tax (FAT) Excellence',
                'description' => 'Standar tata kelola perbendaharaan: matriks persetujuan anggaran, prosedur reimbursement kas, dan kepatuhan perpajakan.',
                'badge_color' => 'emerald',
                'icon' => 'file-spreadsheet',
                'is_active' => true,
            ]
        );

        $groupDivisionalOps = ClassGroup::firstOrCreate(
            ['slug' => 'operations-field-service-excellence'],
            [
                'name' => 'Operations & Field Service Excellence',
                'description' => 'Keunggulan operasional lapangan: manajemen alur kerja SOP, pemenuhan SLA layanan klien, manajemen vendor, dan budaya Kaizen 5S.',
                'badge_color' => 'amber',
                'icon' => 'layers',
                'is_active' => true,
            ]
        );

        // 4. Create Employee Groups for Division Mapping
        $empGroupAll = EmployeeGroup::firstOrCreate(
            ['code' => 'NDS-ALL-STAFF'],
            [
                'company_id' => $company->id,
                'name' => 'Seluruh Insan NDS (All Staff)',
                'description' => 'Seluruh karyawan tetap, kontrak, dan probation di PT Nusantara Digital Solusindo',
                'badge_color' => 'indigo',
                'is_active' => true,
            ]
        );

        $empGroupIT = EmployeeGroup::firstOrCreate(
            ['code' => 'NDS-DIV-IT'],
            [
                'company_id' => $company->id,
                'name' => 'Divisi Information Technology (IT)',
                'description' => 'Software engineers, DevOps, QA, Data & Infrastructure Squad',
                'badge_color' => 'blue',
                'is_active' => true,
            ]
        );

        $empGroupFAT = EmployeeGroup::firstOrCreate(
            ['code' => 'NDS-DIV-FAT'],
            [
                'company_id' => $company->id,
                'name' => 'Divisi Finance, Accounting & Tax (FAT)',
                'description' => 'Tim tata kelola perbendaharaan, kas, akuntansi, dan kepatuhan perpajakan',
                'badge_color' => 'emerald',
                'is_active' => true,
            ]
        );

        $empGroupOps = EmployeeGroup::firstOrCreate(
            ['code' => 'NDS-DIV-OPS'],
            [
                'company_id' => $company->id,
                'name' => 'Divisi Operasional & Layanan',
                'description' => 'Tim penjaminan mutu alur kerja lapangan, logistik, dan SLA layanan klien',
                'badge_color' => 'amber',
                'is_active' => true,
            ]
        );

        // Attach class groups to employee groups (automatic access propagation)
        $adminId = $admin ? $admin->id : 1;
        $empGroupAll->classGroups()->syncWithoutDetaching([$groupCoreOnboarding->id => ['assigned_at' => now(), 'assigned_by' => $adminId]]);
        $empGroupIT->classGroups()->syncWithoutDetaching([$groupDivisionalIT->id => ['assigned_at' => now(), 'assigned_by' => $adminId]]);
        $empGroupFAT->classGroups()->syncWithoutDetaching([$groupDivisionalFAT->id => ['assigned_at' => now(), 'assigned_by' => $adminId]]);
        $empGroupOps->classGroups()->syncWithoutDetaching([$groupDivisionalOps->id => ['assigned_at' => now(), 'assigned_by' => $adminId]]);

        if ($employee) {
            $empGroupAll->employees()->syncWithoutDetaching([$employee->id => ['assigned_at' => now(), 'assigned_by' => $adminId]]);
            $empGroupIT->employees()->syncWithoutDetaching([$employee->id => ['assigned_at' => now(), 'assigned_by' => $adminId]]);
            $employee->classGroups()->syncWithoutDetaching([
                $groupCoreOnboarding->id => ['assigned_at' => now(), 'assigned_by' => $adminId],
                $groupDivisionalIT->id => ['assigned_at' => now(), 'assigned_by' => $adminId],
                $groupDivisionalFAT->id => ['assigned_at' => now(), 'assigned_by' => $adminId],
                $groupDivisionalOps->id => ['assigned_at' => now(), 'assigned_by' => $adminId],
            ]);
        }

        // =========================================================================
        // TEMPLATE 1: COMPANY CORE VALUES
        // =========================================================================
        $courseCoreValues = Course::updateOrCreate(
            ['slug' => 'budaya-organisasi-dan-nilai-inti-perusahaan'],
            [
                'class_group_id' => $groupCoreOnboarding->id,
                'tutor_id' => $tutorSiti->id,
                'company_id' => $company->id,
                'title' => 'Budaya Organisasi & Nilai Inti Perusahaan (Core Values)',
                'short_description' => 'Pahami dan internalisasikan 5 Nilai Inti NDS: Integritas, Inovasi, Kolaborasi, Keunggulan, dan Fokus Pelanggan.',
                'description' => 'Budaya kerja adalah DNA kesuksesan korporasi. Melalui kursus ini, setiap insan NDS dibekali pemahaman mendalam tentang filosofi 5 Nilai Inti perusahaan, panduan perilaku harian (Do’s and Don’ts), serta penerapan etika bisnis, anti-gratifikasi, dan sistem pelaporan pelanggaran (Whistleblowing System).',
                'level' => 'beginner',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=600&auto=format&fit=crop&q=80',
                'estimated_duration_hours' => 2.5,
                'points' => 250,
                'competency_impact' => [
                    'Komunikasi' => 35,
                    'Kepemimpinan' => 30,
                    'Pemecahan Masalah' => 20,
                ],
                'status' => 'published',
                'due_date' => Carbon::now()->addDays(30),
            ]
        );

        // Modul 1 Core Values
        $ccvM1 = CourseModule::updateOrCreate(
            ['slug' => 'ccv-modul-1-menghidupkan-5-nilai-inti'],
            [
                'course_id' => $courseCoreValues->id,
                'title' => 'Modul 1: Menghidupkan 5 Nilai Inti NDS (Living The Core Values)',
                'description' => 'Filosofi 5 pilar budaya kerja NDS dan panduan perilaku nyata (Do\'s & Don\'ts) saat berinteraksi dengan rekan kerja dan klien.',
                'sort_order' => 1,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'ccv-m1-pre-test'],
            [
                'course_id' => $courseCoreValues->id,
                'course_module_id' => $ccvM1->id,
                'title' => 'Pre-Test: Pemahaman Awal Budaya & Nilai Inti NDS',
                'description' => 'Uji wawasan awal Anda mengenai prinsip dan prioritas budaya kerja di PT Nusantara Digital Solusindo.',
                'sort_order' => 1,
                'duration_minutes' => 10,
                'points' => 30,
                'content_type' => 'pre_test',
                'passing_score' => 70,
                'quiz_questions' => [
                    [
                        'id' => 'ccv_m1_pre_1',
                        'question' => 'Apa tujuan utama penetapan Nilai Inti (Core Values) dalam budaya korporasi NDS?',
                        'options' => [
                            'Sebagai pajangan formalitas di dinding kantor',
                            'Sebagai kompas moral dan pedoman standar perilaku seluruh karyawan dalam mengambil keputusan bisnis',
                            'Hanya untuk memenuhi syarat berkas audit tahunan',
                            'Mengurangi jam istirahat dan fleksibilitas karyawan',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'Core Values berfungsi sebagai fondasi moral dan kompas perilaku saat berinteraksi dengan rekan kerja, mitra, maupun pelanggan.',
                    ],
                    [
                        'id' => 'ccv_m1_pre_2',
                        'question' => 'Ketika menghadapi dilema antara merilis fitur secara cepat namun belum teruji keamanannya vs menunda rilis demi validasi integritas data pelanggan, nilai apa yang harus diprioritaskan?',
                        'options' => [
                            'Inovasi tanpa batas tanpa peduli resiko',
                            'Integritas dan Kepercayaan Pelanggan (Customer Trust)',
                            'Kecepatan semata agar target pribadi tercapai',
                            'Menghindari tanggung jawab dan membiarkan bug terjadi',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'Integritas dan perlindungan data pelanggan selalu mengungguli kecepatan rilis yang mengorbankan standar mutu.',
                    ],
                ],
                'is_preview' => false,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'ccv-m1-filosofi-5-pilar'],
            [
                'course_id' => $courseCoreValues->id,
                'course_module_id' => $ccvM1->id,
                'title' => 'Makna Filosofis 5 Pilar Nilai Inti NDS',
                'description' => 'Membedah nilai Integrity, Relentless Innovation, Radical Collaboration, Customer Centricity, dan Passion for Excellence.',
                'sort_order' => 2,
                'duration_minutes' => 15,
                'points' => 50,
                'content_type' => 'video',
                'video_url' => 'https://www.youtube.com/watch?v=aircAruvnKk',
                'content_text' => "### 5 Pilar Utama Nilai Inti NDS

Setiap langkah dan inovasi di PT Nusantara Digital Solusindo dilandasi oleh 5 pilar nilai:

1. **Integrity First (Integritas Utama)**: Bertindak jujur, transparan, dan menjunjung etika tertinggi bahkan ketika tidak ada yang melihat.
2. **Relentless Innovation (Inovasi Tiada Henti)**: Berani menantang status quo, bereksperimen dengan teknologi baru, dan belajar dari kegagalan secara cepat.
3. **Radical Collaboration (Kolaborasi Bermakna)**: Meruntuhkan sekat ego sektoral antar divisi, saling mendukung, dan mendahulukan kesuksesan bersama.
4. **Customer Centricity (Fokus pada Pelanggan)**: Mendengarkan suara pengguna akhir dengan empati mendalam untuk menghadirkan solusi bernilai nyata.
5. **Passion for Excellence (Gairah Keunggulan)**: Selalu memberikan standar mutu terbaik (quality over mediocrity) dalam setiap baris kode, dokumen, maupun layanan.",
                'is_preview' => true,
                'due_date' => Carbon::now()->addDays(14),
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'ccv-m1-dos-and-donts'],
            [
                'course_id' => $courseCoreValues->id,
                'course_module_id' => $ccvM1->id,
                'title' => 'Panduan Perilaku Utama: Do’s and Don’ts Tiap Nilai Inti',
                'description' => 'Contoh tindakan terpuji dan perilaku terlarang dalam interaksi kerja harian di kantor maupun remote.',
                'sort_order' => 3,
                'duration_minutes' => 20,
                'points' => 50,
                'content_type' => 'text',
                'content_text' => "### Panduan Praktis Perilaku Karyawan

#### 1. Integritas (Integrity First)
- **Do**: Mengakui kesalahan secara terbuka jika terjadi bug/salah input dan segera menawarkan solusi perbaikan.
- **Don't**: Menutupi kelalaian, memalsukan data absensi/laporan keuangan, atau memanipulasi metrik performa.

#### 2. Kolaborasi (Radical Collaboration)
- **Do**: Berbagi dokumentasi dan pengetahuan teknis secara terbuka di wiki internal untuk kemudahan rekan kerja.
- **Don't**: Menimbun informasi (information gatekeeping) atau menyalahkan departemen lain saat target bersama terhambat.",
                'attachments' => [
                    [
                        'name' => 'Buku_Saku_Nilai_Inti_NDS.pdf',
                        'url' => 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf',
                        'size' => '2.1 MB',
                        'type' => 'pdf',
                    ],
                ],
                'is_preview' => false,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'ccv-m1-post-test'],
            [
                'course_id' => $courseCoreValues->id,
                'course_module_id' => $ccvM1->id,
                'title' => 'Post-Test: Evaluasi Penerapan 5 Nilai Inti',
                'description' => 'Uji pemahaman akhir mengenai penerapan 5 nilai inti NDS dalam studi kasus bisnis nyata.',
                'sort_order' => 4,
                'duration_minutes' => 15,
                'points' => 50,
                'content_type' => 'post_test',
                'passing_score' => 70,
                'quiz_questions' => [
                    [
                        'id' => 'ccv_m1_post_1',
                        'question' => 'Seorang rekan menemukan celah pada sistem absensi kantor yang memungkinkan clock-in palsu. Tindakan apa yang mencerminkan nilai Integritas dan Kolaborasi?',
                        'options' => [
                            'Memanfaatkan celah tersebut bersama tim untuk datang terlambat',
                            'Melaporkan celah sistem secara proaktif ke tim HRD dan IT agar segera diperbaiki demi kebaikan bersama',
                            'Mendiamkannya agar tidak dicap ikut campur urusan orang lain',
                            'Menjual informasi celah tersebut ke departemen lain',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'Melaporkan celah demi perbaikan bersama mencerminkan kejujuran (Integritas) dan kepedulian terhadap kemajuan perusahaan (Kolaborasi).',
                    ],
                    [
                        'id' => 'ccv_m1_post_2',
                        'question' => 'Bagaimana wujud nyata penerapan nilai \'Fokus Pelanggan (Customer Centricity)\' bagi staf divisi back-office yang tidak berhadapan langsung dengan klien luar?',
                        'options' => [
                            'Merasa tidak perlu peduli dengan kepuasan pelanggan akhir',
                            'Memperlakukan departemen internal lain sebagai pelanggan internal dengan memberikan layanan yang cepat, akurat, dan solutif',
                            'Hanya mengerjakan tugas jika diawasi manajer divisi',
                            'Menolak membantu departemen lain bila tidak tertulis di deskripsi kerja',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'Insan back-office mendukung kepuasan pelanggan eksternal dengan memberikan pelayanan prima kepada pelanggan internal (rekan kerja lintas divisi).',
                    ],
                ],
                'is_preview' => false,
            ]
        );

        // Modul 2 Core Values
        $ccvM2 = CourseModule::updateOrCreate(
            ['slug' => 'ccv-modul-2-etika-bisnis-dan-wbs'],
            [
                'course_id' => $courseCoreValues->id,
                'title' => 'Modul 2: Etika Bisnis, Anti-Gratifikasi & Whistleblowing System (WBS)',
                'description' => 'Kepatuhan anti-suap, pencegahan konflik kepentingan, dan mekanisme pelaporan kecurangan secara aman dan terlindungi.',
                'sort_order' => 2,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'ccv-m2-pre-test'],
            [
                'course_id' => $courseCoreValues->id,
                'course_module_id' => $ccvM2->id,
                'title' => 'Pre-Test: Pemahaman Etika Kerja & Kepatuhan Gratifikasi',
                'description' => 'Evaluasi awal mengenai batasan penerimaan hadiah dan prosedur pelaporan pelanggaran.',
                'sort_order' => 1,
                'duration_minutes' => 10,
                'points' => 30,
                'content_type' => 'pre_test',
                'passing_score' => 70,
                'quiz_questions' => [
                    [
                        'id' => 'ccv_m2_pre_1',
                        'question' => 'Manakah di bawah ini yang dikategorikan sebagai gratifikasi ilegal yang berpotensi memicu konflik kepentingan?',
                        'options' => [
                            'Air mineral dan snack saat meeting bersama rekanan di ruang rapat kantor',
                            'Tiket liburan mewah ke luar negeri yang diberikan vendor menjelang penentuan pemenang tender',
                            'Brosur dan blocknote berlogo seminar teknologi publik',
                            'Kue ulang tahun dari sesama rekan satu tim divisi',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'Fasilitas tiket liburan dari vendor saat proses tender memiliki potensi kuat mempengaruhi objektivitas dan independensi keputusan.',
                    ],
                    [
                        'id' => 'ccv_m2_pre_2',
                        'question' => 'Apa perlindungan mendasar yang dijamin oleh Whistleblowing System (WBS) NDS bagi pelapor yang beritikad baik?',
                        'options' => [
                            'Kenaikan gaji instan tanpa evaluasi kinerja',
                            'Kerahasiaan identitas penuh (anonimitas) dan perlindungan dari pembalasan (non-retaliation)',
                            'Pemberian saham perusahaan secara cuma-cuma',
                            'Pembebasan dari seluruh tugas harian kantor',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'Kerahasiaan identitas dan perlindungan dari ancaman pembalasan adalah pilar utama integritas sistem pelaporan pelanggaran.',
                    ],
                ],
                'is_preview' => false,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'ccv-m2-anti-suap-konflik-kepentingan'],
            [
                'course_id' => $courseCoreValues->id,
                'course_module_id' => $ccvM2->id,
                'title' => 'Kebijakan Anti-Suap, Batasan Hadiah Bisnis & Pencegahan Konflik Kepentingan',
                'description' => 'Prinsip Zero Tolerance terhadap suap, batasan nominal cinderamata formal, dan deklarasi benturan kepentingan.',
                'sort_order' => 2,
                'duration_minutes' => 20,
                'points' => 50,
                'content_type' => 'text',
                'content_text' => "### Kebijakan Anti-Korupsi & Gratifikasi NDS

1. **Zero Tolerance on Bribery**: Tidak ada kompromi terhadap segala bentuk suap, kickback, atau pelicin dalam hubungan dengan instansi pemerintah maupun swasta.
2. **Batasan Hadiah Bisnis (Hospitality)**: Merchandise formal perusahaan (seperti kalender, payung berlogo) diperbolehkan selama bernilai di bawah Rp 300.000 dan tidak terkait proses tender aktif.
3. **Deklarasi Konflik Kepentingan**: Karyawan yang memiliki hubungan keluarga inti dengan pemilik vendor rekanan wajib menyatakan deklarasi secara tertulis ke HR Compliance dan mengundurkan diri dari tim pengadaan proyek tersebut.",
                'pdf_url' => 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf',
                'is_preview' => false,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'ccv-m2-whistleblowing-system'],
            [
                'course_id' => $courseCoreValues->id,
                'course_module_id' => $ccvM2->id,
                'title' => 'Protokol & Kanal Pelaporan Pelanggaran Etik (Whistleblowing) NDS',
                'description' => 'Alur pengaduan, investigasi independen komite audit, dan jaminan perlindungan hak saksi pelapor.',
                'sort_order' => 3,
                'duration_minutes' => 15,
                'points' => 50,
                'content_type' => 'audio',
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3',
                'content_text' => "### Kanal Resmi WBS NDS
- Email Rahasia: `wbs@nusantaradigital.id`
- Hotline Enkripsi: `+62 811 0000 9999` (Tersedia opsi pesan anonim)
- Surat Tertutup: Ditujukan langsung kepada Ketua Komite Audit & Kepatuhan NDS.",
                'is_preview' => false,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'ccv-m2-post-test'],
            [
                'course_id' => $courseCoreValues->id,
                'course_module_id' => $ccvM2->id,
                'title' => 'Post-Test: Sertifikasi Kepatuhan Etika Bisnis NDS',
                'description' => 'Evaluasi kelulusan modul etika bisnis, batasan hadiah, dan pelaporan pelanggaran.',
                'sort_order' => 4,
                'duration_minutes' => 15,
                'points' => 50,
                'content_type' => 'post_test',
                'passing_score' => 70,
                'quiz_questions' => [
                    [
                        'id' => 'ccv_m2_post_1',
                        'question' => 'Sebuah vendor rekanan mengirimkan parcel elektronik bernilai Rp 5.000.000 langsung ke alamat rumah pribadi Anda menjelang pengumuman perpanjangan kontrak. Tindakan mana yang wajib diambil?',
                        'options' => [
                            'Menyimpannya diam-diam karena dikirim ke rumah pribadi',
                            'Menolak dengan sopan atau melaporkan dan menyerahkan barang tersebut ke Tim Kepatuhan / HRD NDS untuk diproses sesuai SOP gratifikasi',
                            'Membagikan barang tersebut ke tetangga tanpa lapor',
                            'Meminta vendor menggantinya dengan voucher tunai',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'Penerimaan hadiah bernilai material wajib dilaporkan dan ditolak/diserahkan ke Tim Kepatuhan untuk menjaga independensi profesional.',
                    ],
                    [
                        'id' => 'ccv_m2_post_2',
                        'question' => 'Kapan seorang karyawan berhak dan wajib menggunakan kanal Whistleblowing System (WBS)?',
                        'options' => [
                            'Saat memiliki perselisihan personal tentang selera musik rekan kerja',
                            'Saat menemukan bukti kuat terjadinya kecurangan keuangan, penipuan data, korupsi, atau pelecehan di lingkungan kerja',
                            'Hanya jika diperintahkan oleh direktur utama',
                            'Saat merasa menu makan siang di kantin kurang bervariasi',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'WBS dirancang khusus untuk penanganan pelanggaran berat seperti fraud keuangan, korupsi, kebocoran rahasia, atau diskriminasi/pelecehan.',
                    ],
                ],
                'is_preview' => false,
            ]
        );

        // =========================================================================
        // TEMPLATE 2: EMPLOYEE ONBOARDING
        // =========================================================================
        $courseOnboarding = Course::updateOrCreate(
            ['slug' => 'program-onboarding-orientasi-karyawan-baru'],
            [
                'class_group_id' => $groupCoreOnboarding->id,
                'tutor_id' => $tutorSiti->id,
                'company_id' => $company->id,
                'title' => 'Program Onboarding & Orientasi Karyawan Baru NDS',
                'short_description' => 'Panduan lengkap 30 hari pertama: struktur organisasi, ekosistem kerja digital, benefit, tata tertib, dan evaluasi probation.',
                'description' => 'Selamat datang di keluarga besar PT Nusantara Digital Solusindo! Program onboarding terstruktur ini dirancang untuk memastikan masa transisi Anda berjalan mulus. Pelajari alur birokrasi yang ramping, setup perangkat dan tools kolaborasi digital, hak dan kewajiban ketenagakerjaan, serta tips sukses melewati masa percobaan 3 bulan.',
                'level' => 'beginner',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?w=600&auto=format&fit=crop&q=80',
                'estimated_duration_hours' => 3.0,
                'points' => 250,
                'competency_impact' => [
                    'Komunikasi' => 30,
                    'Manajemen Proyek' => 25,
                    'Keahlian Teknis' => 25,
                ],
                'status' => 'published',
                'due_date' => Carbon::now()->addDays(14),
            ]
        );

        // Modul 1 Onboarding
        $onbM1 = CourseModule::updateOrCreate(
            ['slug' => 'onb-modul-1-pengenalan-dan-ekosistem-digital'],
            [
                'course_id' => $courseOnboarding->id,
                'title' => 'Modul 1: Pengenalan Perusahaan & Ekosistem Kerja Digital',
                'description' => 'Peta divisi, jajaran pimpinan, konfigurasi perangkat, email korporat, Slack, Jira, dan kebijakan keamanan ISO 27001.',
                'sort_order' => 1,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'onb-m1-pre-test'],
            [
                'course_id' => $courseOnboarding->id,
                'course_module_id' => $onbM1->id,
                'title' => 'Pre-Test: Ekosistem & Tools Kerja Digital NDS',
                'description' => 'Uji pengetahuan awal seputar platform kolaborasi dan alur koordinasi harian karyawan.',
                'sort_order' => 1,
                'duration_minutes' => 10,
                'points' => 30,
                'content_type' => 'pre_test',
                'passing_score' => 70,
                'quiz_questions' => [
                    [
                        'id' => 'onb_m1_pre_1',
                        'question' => 'Jalur komunikasi digital resmi apa yang digunakan di NDS untuk percakapan harian dan koordinasi proyek squad?',
                        'options' => [
                            'SMS konvensional',
                            'Slack (channel resmi departemen) dan Google Workspace',
                            'Aplikasi perpesanan santai tanpa enkripsi kantor',
                            'Surat edaran pos fisik',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'Slack dan Google Workspace adalah platform komunikasi resmi yang terintegrasi dengan sistem keamanan SSO perusahaan.',
                    ],
                    [
                        'id' => 'onb_m1_pre_2',
                        'question' => 'Siapa pihak pertama yang harus dihubungi jika karyawan mengalami kendala akses akun SSO atau perangkat laptop inventaris kantor?',
                        'options' => [
                            'Satpam resepsionis gedung',
                            'IT Helpdesk & Asset Management Team NDS',
                            'Klien luar',
                            'Toko komputer mall terdekat',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'IT Helpdesk menangani provisioning akun, kredensial SSO, serta kendala teknis perangkat inventaris resmi.',
                    ],
                ],
                'is_preview' => false,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'onb-m1-sambutan-dan-struktur'],
            [
                'course_id' => $courseOnboarding->id,
                'course_module_id' => $onbM1->id,
                'title' => 'Selamat Datang di NDS: Visi Perusahaan & Peta Struktur Organisasi',
                'description' => 'Sambutan Direksi, sejarah perjalanan bisnis NDS, dan peran strategis masing-masing divisi.',
                'sort_order' => 2,
                'duration_minutes' => 15,
                'points' => 50,
                'content_type' => 'video',
                'video_url' => 'https://www.youtube.com/watch?v=k48k1q6d_gU',
                'content_text' => "### Struktur Organisasi NDS
- **Chief Executive Officer (CEO)**: Kepemimpinan strategis arah bisnis korporasi.
- **Chief Technology Officer (CTO)**: Membawahi divisi IT, Engineering, dan Infrastructure.
- **Chief Financial Officer (CFO)**: Membawahi divisi Finance, Accounting & Tax (FAT).
- **Chief Operating Officer (COO)**: Membawahi divisi Operasional Lapangan, Logistik, dan Fulfillment Layanan.
- **Chief People Officer (CPO)**: Membawahi People & Culture, Talent Development, dan General Affairs.",
                'is_preview' => true,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'onb-m1-setup-tools-digital'],
            [
                'course_id' => $courseOnboarding->id,
                'course_module_id' => $onbM1->id,
                'title' => 'Panduan Setup Akun Kerja: Google Workspace, Slack, Jira & Akses VPN Kantor',
                'description' => 'Konfigurasi autentikasi 2FA, instalasi sertifikat keamanan VPN, dan konvensi penamaan channel kerja.',
                'sort_order' => 3,
                'duration_minutes' => 20,
                'points' => 50,
                'content_type' => 'text',
                'content_text' => "### Checklist Setup 3 Hari Pertama:
1. **Google Workspace**: Aktifkan Passkey / Google Authenticator pada akun `@nusantaradigital.id`.
2. **Slack Workspace**: Pasang foto profil profesional dan cantumkan Nama - Posisi - Divisi. Bergabunglah ke channel `#general`, `#announcements`, dan channel divisi masing-masing.
3. **Jira & Confluence**: Akses dashboard project board squad untuk memantau tiket sprint mingguan.
4. **Corporate VPN**: Gunakan software OpenVPN Client saat bekerja di luar kantor (WFA) untuk mengakses repositori dan server database internal.",
                'pdf_url' => 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf',
                'is_preview' => false,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'onb-m1-post-test'],
            [
                'course_id' => $courseOnboarding->id,
                'course_module_id' => $onbM1->id,
                'title' => 'Post-Test: Penguasaan Ekosistem Kerja Digital NDS',
                'description' => 'Evaluasi standar keamanan informasi dan kelancaran penggunaan tools kolaborasi perusahaan.',
                'sort_order' => 4,
                'duration_minutes' => 15,
                'points' => 50,
                'content_type' => 'post_test',
                'passing_score' => 70,
                'quiz_questions' => [
                    [
                        'id' => 'onb_m1_post_1',
                        'question' => 'Sesuai standar ISO 27001 di NDS, apa kewajiban setiap karyawan terhadap kata sandi dan autentikasi dua faktor (2FA)?',
                        'options' => [
                            'Menulis kata sandi di sticky notes dan menempelkannya di monitor laptop',
                            'Wajib mengaktifkan 2FA (TOTP/Passkey) dan tidak membagikan kredensial login kepada siapa pun termasuk rekan kerja',
                            'Menggunakan kata sandi yang sama persis dengan tanggal lahir',
                            'Menonaktifkan penguncian layar laptop saat ditinggal makan siang',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'Penggunaan 2FA dan larangan berbagi kredensial adalah pilar perlindungan perimeter keamanan identitas korporat.',
                    ],
                    [
                        'id' => 'onb_m1_post_2',
                        'question' => 'Apa yang wajib dilakukan segera jika laptop inventaris kantor atau ID Card akses gedung hilang atau dicuri?',
                        'options' => [
                            'Menunggu sampai minggu depan untuk melihat apakah ketemu sendiri',
                            'Segera melapor ke IT Helpdesk dan HR General Affairs dalam waktu < 2 jam agar akun dan akses fisik dapat dibekukan secara remote',
                            'Membeli laptop baru tanpa memberitahu siapa pun',
                            'Mencari sendiri tanpa lapor pihak perusahaan',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'Pelaporan instan memampukan tim IT melakukan remote wipe untuk mencegah kebocoran data sensitif perusahaan.',
                    ],
                ],
                'is_preview' => false,
            ]
        );

        // Modul 2 Onboarding
        $onbM2 = CourseModule::updateOrCreate(
            ['slug' => 'onb-modul-2-regulasi-dan-evaluasi-kinerja'],
            [
                'course_id' => $courseOnboarding->id,
                'title' => 'Modul 2: Regulasi Ketenagakerjaan, Benefit, dan Evaluasi Kinerja (OKR)',
                'description' => 'Ketentuan jam kerja hybrid, hak cuti, asuransi kesehatan, serta mekanisme penilaian masa probation dan OKR.',
                'sort_order' => 2,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'onb-m2-pre-test'],
            [
                'course_id' => $courseOnboarding->id,
                'course_module_id' => $onbM2->id,
                'title' => 'Pre-Test: Tata Tertib & Benefit Ketenagakerjaan',
                'description' => 'Cek pemahaman awal mengenai aturan masa percobaan dan kerangka penilaian kinerja.',
                'sort_order' => 1,
                'duration_minutes' => 10,
                'points' => 30,
                'content_type' => 'pre_test',
                'passing_score' => 70,
                'quiz_questions' => [
                    [
                        'id' => 'onb_m2_pre_1',
                        'question' => 'Berapa durasi masa percobaan (probation period) standar bagi karyawan kontrak menuju tetap di NDS?',
                        'options' => [
                            '1 minggu',
                            '3 bulan (90 hari kalender)',
                            '2 tahun',
                            'Tidak ada masa percobaan',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'Masa percobaan berlangsung selama 3 bulan untuk mengevaluasi keselarasan budaya, kinerja teknis, dan komunikasi kerja.',
                    ],
                    [
                        'id' => 'onb_m2_pre_2',
                        'question' => 'Kerangka kerja apa yang digunakan NDS untuk menetapkan dan menyelaraskan sasaran target kerja triwulanan?',
                        'options' => [
                            'Metode tebak-tebakan tanpa metrik',
                            'OKR (Objectives and Key Results)',
                            'Catatan tangan informal',
                            'Instruksi lisan harian',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'NDS menggunakan framework OKR untuk memastikan prioritas individu sejalan dengan target strategis korporasi.',
                    ],
                ],
                'is_preview' => false,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'onb-m2-tata-tertib-dan-benefit'],
            [
                'course_id' => $courseOnboarding->id,
                'course_module_id' => $onbM2->id,
                'title' => 'Tata Tertib Kerja: Fleksibilitas Jam, Hak Cuti Karyawan & Asuransi Kesehatan',
                'description' => 'Ketentuan jam kerja 40 jam/minggu, core hours 10.00-16.00 WIB, jatah cuti 12 hari/tahun, dan asuransi rawat inap.',
                'sort_order' => 2,
                'duration_minutes' => 20,
                'points' => 50,
                'content_type' => 'text',
                'content_text' => "### Ringkasan Kebijakan SDM NDS
- **Jam Kerja**: Model Hybrid (3 hari WFO, 2 hari WFA) dengan total 40 jam kerja/minggu. Core hours di mana seluruh rapat tim dijadwalkan adalah pukul 10.00 – 16.00 WIB.
- **Fasilitas Kesehatan**: BPJS Ketenagakerjaan (JKK, JKM, JHT, JP), BPJS Kesehatan, dan asuransi swasta rawat inap (Inpatient & Rawat Jalan cashless).
- **Pengajuan Izin & Sakit**: Jika sakit lebih dari 1 hari kerja, wajib melampirkan Surat Keterangan Dokter resmi melalui portal HRIS.",
                'is_preview' => false,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'onb-m2-siklus-okr-dan-probation'],
            [
                'course_id' => $courseOnboarding->id,
                'course_module_id' => $onbM2->id,
                'title' => 'Siklus Penilaian Kinerja: OKR Triwulanan, One-on-One, dan Evaluasi Probation',
                'description' => 'Tahapan evaluasi probation bulan ke-1 hingga ke-3, sesi rutin 1-on-1 dengan atasan, dan skor achievement OKR.',
                'sort_order' => 3,
                'duration_minutes' => 20,
                'points' => 50,
                'content_type' => 'text',
                'content_text' => "### Tips Sukses Melewati Masa Probation:
1. **Bulan ke-1 (Learn & Absorb)**: Pahami proses bisnis, selesaikan kurikulum LMS ini, dan bangun hubungan kerja positif dengan tim squad.
2. **Bulan ke-2 (Execute & Deliver)**: Mulai mengambil tanggung jawab mandiri pada tiket tugas / deliverable yang terukur.
3. **Bulan ke-3 (Lead & Align)**: Tunjukkan inisiatif perbaikan proses dan selenggarakan sesi presentasi akhir probation bersama People Lead dan Head of Department.",
                'is_preview' => false,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'onb-m2-post-test'],
            [
                'course_id' => $courseOnboarding->id,
                'course_module_id' => $onbM2->id,
                'title' => 'Post-Test: Pemahaman Hak, Kewajiban & Target Kinerja',
                'description' => 'Evaluasi akhir mengenai regulasi cuti, jam kerja, dan parameter kelulusan masa percobaan.',
                'sort_order' => 4,
                'duration_minutes' => 15,
                'points' => 50,
                'content_type' => 'post_test',
                'passing_score' => 70,
                'quiz_questions' => [
                    [
                        'id' => 'onb_m2_post_1',
                        'question' => 'Kapan seorang karyawan berhak mulai mengajukan cuti tahunan berbayar (paid annual leave)?',
                        'options' => [
                            'Sejak hari pertama masuk kantor tanpa batas',
                            'Setelah menyelesaikan masa kerja minimal 12 bulan secara terus-menerus, atau secara proporsional sesuai ketentuan manajerial setelah lolos masa probation',
                            'Hanya pada hari libur nasional',
                            'Tidak pernah boleh mengambil cuti tahunan',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'Berdasarkan regulasi ketenagakerjaan dan Peraturan Perusahaan NDS, hak cuti tahunan timbul setelah masa kerja 12 bulan atau proporsional pasca kelulusan probation.',
                    ],
                    [
                        'id' => 'onb_m2_post_2',
                        'question' => 'Faktor penentu utama apa yang dievaluasi dalam rapat komite People Review untuk menentukan kelulusan masa probation?',
                        'options' => [
                            'Jumlah postingan media sosial',
                            'Kecapaian target Key Results OKR, penguasaan kompetensi teknis, serta keselarasan perilaku dengan Core Values NDS',
                            'Kedekatan personal dengan atasan semata',
                            'Waktu kedatangan paling pagi tanpa hasil kerja nyata',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'Kelulusan didasarkan pada perpaduan objektif antara hasil kerja terukur (Key Results) dan integritas perilaku (Core Values).',
                    ],
                ],
                'is_preview' => false,
            ]
        );

        // =========================================================================
        // TEMPLATE 3: DIVISI IT (INFORMATION TECHNOLOGY)
        // =========================================================================
        $courseIT = Course::updateOrCreate(
            ['slug' => 'it-engineering-standards-security-devops'],
            [
                'class_group_id' => $groupDivisionalIT->id,
                'tutor_id' => $tutorBudi->id,
                'company_id' => $company->id,
                'title' => 'IT Engineering Standards: Security, Architecture & DevOps',
                'short_description' => 'Standar rekayasa perangkat lunak enterprise: Git Flow, secure coding, Zero Trust, CI/CD automated pipeline, dan mitigasi insiden P1.',
                'description' => 'Divisi teknologi adalah tulang punggung operasional NDS. Kursus spesialisasi ini membekali engineer, developer, QA, dan DevOps dengan standar baku penulisan kode berkualitas tinggi, strategi branching Git (trunk-based with PR review), prinsip Zero Trust security, automasi pipeline deployment, serta tata cara penanganan insiden darurat produksi.',
                'level' => 'intermediate',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=600&auto=format&fit=crop&q=80',
                'estimated_duration_hours' => 4.0,
                'points' => 300,
                'competency_impact' => [
                    'Keahlian Teknis' => 45,
                    'Literasi Data & AI' => 30,
                    'Pemecahan Masalah' => 25,
                ],
                'status' => 'published',
                'due_date' => Carbon::now()->addDays(30),
            ]
        );

        // Modul 1 IT
        $itM1 = CourseModule::updateOrCreate(
            ['slug' => 'it-modul-1-secure-coding-dan-git-flow'],
            [
                'course_id' => $courseIT->id,
                'title' => 'Modul 1: Secure Coding & Git Workflow Standards',
                'description' => 'Trunk-based development, konvensi conventional commits, code review checklist, dan mitigasi celah OWASP Top 10.',
                'sort_order' => 1,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'it-m1-pre-test'],
            [
                'course_id' => $courseIT->id,
                'course_module_id' => $itM1->id,
                'title' => 'Pre-Test: Standar Pengembangan & Version Control',
                'description' => 'Uji pemahaman dasar mengenai aturan branching git, protected branch, dan pencegahan vulnerability.',
                'sort_order' => 1,
                'duration_minutes' => 10,
                'points' => 30,
                'content_type' => 'pre_test',
                'passing_score' => 70,
                'quiz_questions' => [
                    [
                        'id' => 'it_m1_pre_1',
                        'question' => 'Dalam standar Git workflow NDS, cabang branch mana yang dilindungi (protected) dan dilarang keras menerima direct push tanpa melalui Pull Request (PR)?',
                        'options' => [
                            'Semua feature branch lokal',
                            'Branch `main` dan `staging`',
                            'Branch dokumentasi pribadi',
                            'Branch eksperimen sandbox',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'Branch main dan staging wajib dilindungi untuk menjamin setiap perubahan kode melalui audit review dan automated test.',
                    ],
                    [
                        'id' => 'it_m1_pre_2',
                        'question' => 'Manakah praktik penanganan query database yang paling aman untuk mencegah celah kerentanan SQL Injection?',
                        'options' => [
                            'Menggabungkan string input pengguna langsung ke query (string concatenation)',
                            'Menggunakan Prepared Statements dan Parameterized Queries melalui ORM seperti Eloquent',
                            'Menonaktifkan firewall database',
                            'Menyimpan kredensial database di script publik',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'Prepared statements memisahkan instruksi SQL dari data masukan pengguna, meniadakan kemungkinan manipulasi query.',
                    ],
                ],
                'is_preview' => false,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'it-m1-git-branching-strategy'],
            [
                'course_id' => $courseIT->id,
                'course_module_id' => $itM1->id,
                'title' => 'Trunk-Based Development & Git Branching Strategy NDS',
                'description' => 'Format penamaan branch, standarisasi commit messages, dan alur integrasi cepat ke release pipeline.',
                'sort_order' => 2,
                'duration_minutes' => 22,
                'points' => 50,
                'content_type' => 'video',
                'video_url' => 'https://www.youtube.com/watch?v=1x8_wT7k8U8',
                'content_text' => "### Aturan Branching NDS:
- `feature/<ticket-id>-<short-desc>`: Untuk fitur baru.
- `bugfix/<ticket-id>-<short-desc>`: Untuk perbaikan bug non-kritis.
- `hotfix/<ticket-id>-<short-desc>`: Dibuat langsung dari `main` untuk insiden kritis P1.
- Syarat merge: Minimal 1 review approval dari Tech Lead / Senior Engineer dan seluruh CI pipeline berstatus green (lulus).",
                'is_preview' => true,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'it-m1-code-review-dan-sonarqube'],
            [
                'course_id' => $courseIT->id,
                'course_module_id' => $itM1->id,
                'title' => 'Panduan Code Review, Static Analysis (SonarQube) & Penulisan Unit Test',
                'description' => 'Kriteria kelayakan kode: maintainability, efisiensi algoritma N+1 query, dan ambang batas minimum test coverage 80%.',
                'sort_order' => 3,
                'duration_minutes' => 25,
                'points' => 50,
                'content_type' => 'text',
                'content_text' => "### Checklist Saat Mereview Pull Request:
1. **Security**: Tidak ada hardcoded credentials/API keys. Selalu gunakan `config()` atau env vars.
2. **Performance**: Hindari N+1 query dengan eager loading (`with()`). Pastikan kolom relasi memiliki index di database.
3. **Quality Gate**: SonarQube score minimal Grade A, 0 Blocker/Critical issues, dan test coverage >= 80%.",
                'is_preview' => false,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'it-m1-post-test'],
            [
                'course_id' => $courseIT->id,
                'course_module_id' => $itM1->id,
                'title' => 'Post-Test: Kepatuhan Standar Code Quality & Git NDS',
                'description' => 'Evaluasi pemahaman seputar review kode, penanganan secrets kredensial, dan mitigasi celah keamanan.',
                'sort_order' => 4,
                'duration_minutes' => 15,
                'points' => 50,
                'content_type' => 'post_test',
                'passing_score' => 70,
                'quiz_questions' => [
                    [
                        'id' => 'it_m1_post_1',
                        'question' => 'Di mana file kredensial environment (.env), database password, dan third-party API secret keys wajib disimpan dalam siklus CI/CD NDS?',
                        'options' => [
                            'Di-commit langsung ke repository publik GitHub',
                            'Dikelola secara terpusat melalui Secret Manager / Vault / CI/CD Protected Variables yang terenkripsi',
                            'Ditulis di dalam baris komentar kode',
                            'Dikirim via email tanpa enkripsi',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'Menyimpan secrets di vault atau protected environment variables mencegah paparan kredensial sensitif pada repositori kode.',
                    ],
                    [
                        'id' => 'it_m1_post_2',
                        'question' => 'Apa yang harus dilakukan developer jika automated static analysis (SonarQube) mendeteksi "Security Vulnerability Blocker" pada Pull Request yang diajukan?',
                        'options' => [
                            'Memaksa merge dengan tombol bypass',
                            'Memperbaiki celah keamanan tersebut sebelum PR disetujui dan dimerge ke staging',
                            'Menonaktifkan scanner keamanan secara sepihak',
                            'Menghapus unit test yang gagal',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'Vulnerability berstatus Blocker tidak boleh masuk ke codebase dan wajib diselesaikan pada iterasi branch yang bersangkutan.',
                    ],
                ],
                'is_preview' => false,
            ]
        );

        // Modul 2 IT
        $itM2 = CourseModule::updateOrCreate(
            ['slug' => 'it-modul-2-cloud-devops-dan-incident-response'],
            [
                'course_id' => $courseIT->id,
                'title' => 'Modul 2: Cloud Infrastructure, CI/CD Pipeline & Incident Response (P1/P2)',
                'description' => 'Arsitektur Kubernetes, Zero Trust, deployment bertahap (Canary), SLA on-call, dan penyelenggaraan Blameless Post-Mortem.',
                'sort_order' => 2,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'it-m2-pre-test'],
            [
                'course_id' => $courseIT->id,
                'course_module_id' => $itM2->id,
                'title' => 'Pre-Test: Cloud Deployment & Incident Handling',
                'description' => 'Uji pemahaman awal mengenai kriteria severity insiden produksi dan arsitektur Zero Trust.',
                'sort_order' => 1,
                'duration_minutes' => 10,
                'points' => 30,
                'content_type' => 'pre_test',
                'passing_score' => 70,
                'quiz_questions' => [
                    [
                        'id' => 'it_m2_pre_1',
                        'question' => 'Apa kriteria utama insiden operasional teknologi berkategori P1 (Severity 1 / Critical)?',
                        'options' => [
                            'Tampilan tombol warna kurang pas di browser lawas',
                            'Layanan inti produksi (core service) mati total, transaksi bisnis pelanggan berhenti, atau terjadi pelanggaran kebocoran data aktif',
                            'Dokumentasi internal belum di-update',
                            'Koneksi printer kantor lambat',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'Insiden P1 mengindikasikan dampak finansial atau operasional masif yang melumpuhkan layanan utama perusahaan.',
                    ],
                    [
                        'id' => 'it_m2_pre_2',
                        'question' => 'Apa esensi dari konsep Zero Trust Architecture dalam jaringan sistem NDS?',
                        'options' => [
                            'Mencurigai semua karyawan tanpa alasan',
                            'Tidak pernah berasumsi aman berdasarkan perimeter jaringan; setiap akses wajib diautentikasi, diotorisasi, dan dienkripsi terus-menerus (Never trust, always verify)',
                            'Menutup seluruh akses internet selamanya',
                            'Menghapus sistem logging aktivitas',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'Zero Trust memastikan perimeter keamanan melekat pada tiap request dan resource, bukan sekadar letak jaringan IP.',
                    ],
                ],
                'is_preview' => false,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'it-m2-cicd-kubernetes-deployment'],
            [
                'course_id' => $courseIT->id,
                'course_module_id' => $itM2->id,
                'title' => 'Arsitektur Microservices, Kubernetes & Alur Otomasi CI/CD Pipeline',
                'description' => 'Containerization Docker, helm charts, rolling update tanpa downtime, dan automated health checks.',
                'sort_order' => 2,
                'duration_minutes' => 30,
                'points' => 50,
                'content_type' => 'text',
                'content_text' => "### Siklus CI/CD NDS:
1. **Lint & Test**: PHPStan, Pest/PHPUnit, ESLint, dan Prettier berjalan otomatis saat commit di-push.
2. **Build & Scan**: Docker multi-stage build mengkompilasi image dan Trivy memindai celah CVE pada dependencies.
3. **Deployment**: Kubernetes cluster menerapkan Rolling Update dengan pod autoscaling (HPA) saat beban trafik meningkat.",
                'is_preview' => false,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'it-m2-incident-response-war-room'],
            [
                'course_id' => $courseIT->id,
                'course_module_id' => $itM2->id,
                'title' => 'Protokol Tanggap Darurat: SOP On-Call, Incident War Room & Blameless Post-Mortem',
                'description' => 'Mekanisme paging PagerDuty, pembentukan War Room Slack/Meet, peran Incident Commander, dan analisis 5-Whys.',
                'sort_order' => 3,
                'duration_minutes' => 25,
                'points' => 50,
                'content_type' => 'text',
                'content_text' => "### Alur Respon Insiden Kritis:
- **T+0m**: Alert P1 terdeteksi oleh Datadog/Grafana -> Notifikasi terkirim ke on-call primary engineer.
- **T+15m**: On-call engineer melakukan acknowledgment dan mengaktifkan Incident War Room.
- **T+30m**: Komunikasi berkala (Status Page) diperbarui oleh Comms Lead untuk memberitahu stakeholder bisnis.
- **T+24h pasca pemulihan**: Penyelenggaraan sesi Blameless Post-Mortem untuk merumuskan tiket tindakan preventif.",
                'is_preview' => false,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'it-m2-post-test'],
            [
                'course_id' => $courseIT->id,
                'course_module_id' => $itM2->id,
                'title' => 'Post-Test: Penanganan Gangguan Produksi & Deployment',
                'description' => 'Evaluasi batas SLA penanganan insiden darurat dan sasaran utama laporan post-mortem.',
                'sort_order' => 4,
                'duration_minutes' => 15,
                'points' => 50,
                'content_type' => 'post_test',
                'passing_score' => 70,
                'quiz_questions' => [
                    [
                        'id' => 'it_m2_post_1',
                        'question' => 'Dalam standar SLA NDS untuk insiden kategori P1, berapa batas waktu maksimal respon awal (acknowledgment) dari tim On-Call Engineer?',
                        'options' => [
                            '15 menit sejak alert berbunyi',
                            '2 hari kerja',
                            'Tergantung jam kerja kantor',
                            'Tidak ada batasan waktu',
                        ],
                        'correct_answer' => 0,
                        'explanation' => 'Respon awal maksimal 15 menit krusial untuk mencegah dampak kerugian meluas ke ribuan transaksi pengguna.',
                    ],
                    [
                        'id' => 'it_m2_post_2',
                        'question' => 'Apa tujuan utama penyelenggaraan sesi Blameless Post-Mortem setelah insiden produksi berhasil dipulihkan?',
                        'options' => [
                            'Mencari siapa yang bersalah untuk dipotong gajinya',
                            'Mengidentifikasi akar penyebab kegagalan sistem (root cause) dan menyusun aksi perbaikan preventif agar insiden serupa tidak terulang',
                            'Formalitas administratif tanpa tindak lanjut nyata',
                            'Menghapus riwayat log insiden',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'Budaya blameless berfokus pada kelemahan arsitektur/proses sistem, bukan menghukum individu, demi perbaikan berkelanjutan.',
                    ],
                ],
                'is_preview' => false,
            ]
        );

        // =========================================================================
        // TEMPLATE 4: DIVISI FAT (FINANCE, ACCOUNTING & TAX)
        // =========================================================================
        $courseFAT = Course::updateOrCreate(
            ['slug' => 'fat-operational-standards-finance-tax'],
            [
                'class_group_id' => $groupDivisionalFAT->id,
                'tutor_id' => $tutorSiti->id,
                'company_id' => $company->id,
                'title' => 'FAT Operational Standards: Financial Governance, Cash Flow & Tax Compliance',
                'short_description' => 'Tata kelola perbendaharaan korporat: matriks approval anggaran, reimbursement, kepatuhan PPh/PPN, dan rekonsiliasi tutup buku bulanan.',
                'description' => 'Pengelolaan keuangan yang sehat dan transparan adalah prasyarat keberlangsungan bisnis NDS. Kursus ini dirancang untuk tim FAT dan pimpinan divisi agar menguasai tata kelola arus kas, prosedur pengajuan dana muka operasional, verifikasi keabsahan bukti pengeluaran, pemotongan pajak PPh 21/23/Final, pelaporan e-Faktur PPN, serta checklist tutup buku bulanan (Month-End Closing).',
                'level' => 'intermediate',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=600&auto=format&fit=crop&q=80',
                'estimated_duration_hours' => 3.5,
                'points' => 300,
                'competency_impact' => [
                    'Keahlian Teknis' => 40,
                    'Pemecahan Masalah' => 30,
                    'Manajemen Proyek' => 20,
                ],
                'status' => 'published',
                'due_date' => Carbon::now()->addDays(30),
            ]
        );

        // Modul 1 FAT
        $fatM1 = CourseModule::updateOrCreate(
            ['slug' => 'fat-modul-1-tata-kelola-kas-dan-reimbursement'],
            [
                'course_id' => $courseFAT->id,
                'title' => 'Modul 1: Tata Kelola Kas, Budgeting & Prosedur Reimbursement',
                'description' => 'Matriks limit persetujuan anggaran, kas kecil (metode imprest), kelayakan bukti pengeluaran, dan klaim dinas.',
                'sort_order' => 1,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'fat-m1-pre-test'],
            [
                'course_id' => $courseFAT->id,
                'course_module_id' => $fatM1->id,
                'title' => 'Pre-Test: Tata Kelola Keuangan & Kas Kecil (Petty Cash)',
                'description' => 'Uji pemahaman awal seputar syarat bukti struk klaim biaya dan metode pengelolaan kas kecil kantor.',
                'sort_order' => 1,
                'duration_minutes' => 10,
                'points' => 30,
                'content_type' => 'pre_test',
                'passing_score' => 70,
                'quiz_questions' => [
                    [
                        'id' => 'fat_m1_pre_1',
                        'question' => 'Apa syarat utama keabsahan dokumen bukti pengeluaran (kuitansi/struk/invoice) untuk klaim reimbursement karyawan?',
                        'options' => [
                            'Cukup tulisan tangan di kertas robekan tanpa rincian',
                            'Wajib melampirkan struk/invoice asli bertanggal, rincian barang/jasa jelas, stempel resmi (jika ada), dan disetujui atasan sesuai batas otorisasi',
                            'Bisa menggunakan estimasi perkiraan pribadi tanpa nota',
                            'Cukup penyampaian lisan kepada kasir',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'Bukti pengeluaran asli dan rincian transaksi valid adalah bukti fisik utama kepatuhan audit internal dan eksternal.',
                    ],
                    [
                        'id' => 'fat_m1_pre_2',
                        'question' => 'Metode pencatatan apa yang digunakan untuk mengelola Kas Kecil (Petty Cash) operasional di NDS?',
                        'options' => [
                            'Metode Imprest (Dana Tetap)',
                            'Metode tanpa pencatatan pembukuan',
                            'Menggunakan dana pribadi staf tanpa penggantian',
                            'Mencatat sekali dalam setahun',
                        ],
                        'correct_answer' => 0,
                        'explanation' => 'Metode Imprest menetapkan saldo kas kecil tetap dan pengisian kembali dilakukan sebesar total pengeluaran yang telah diverifikasi.',
                    ],
                ],
                'is_preview' => false,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'fat-m1-matriks-otorisasi-keuangan'],
            [
                'course_id' => $courseFAT->id,
                'course_module_id' => $fatM1->id,
                'title' => 'Matriks Otorisasi Keuangan (Approval Matrix) & Pengendalian Anggaran Divisi',
                'description' => 'Tingkatan wewenang persetujuan belanja, alokasi budget OPEX/CAPEX, dan pencegahan overspend.',
                'sort_order' => 2,
                'duration_minutes' => 20,
                'points' => 50,
                'content_type' => 'video',
                'video_url' => 'https://www.youtube.com/watch?v=jC4v5AS4RIM',
                'content_text' => "### Batas Otorisasi Pengeluaran NDS:
- **Team Lead**: Pengeluaran operasional s.d. Rp 5.000.000.
- **Head of Department**: Pengeluaran operasional Rp 5.000.001 s.d. Rp 50.000.000.
- **Chief Financial Officer / CEO**: Pengeluaran di atas Rp 50.000.000 atau seluruh belanja modal (CAPEX).",
                'is_preview' => true,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'fat-m1-sop-reimbursement-dan-klaim'],
            [
                'course_id' => $courseFAT->id,
                'course_module_id' => $fatM1->id,
                'title' => 'SOP Klaim Biaya Operasional, Perjalanan Dinas & Verifikasi Invoice Rekanan',
                'description' => 'Formulir pengajuan klaim online, batas plafon hotel/transportasi, dan checklist kelengkapan dokumen vendor.',
                'sort_order' => 3,
                'duration_minutes' => 25,
                'points' => 50,
                'content_type' => 'text',
                'content_text' => "### Kelengkapan Berkas Invoice Vendor:
1. Invoice tagihan asli bertanda tangan & bermeterai (bila nilai > Rp 5 jt).
2. Faktur Pajak elektronik (e-Faktur) dengan NPWP NDS yang valid.
3. Berita Acara Serah Terima (BAST) yang ditandatangani user pemesan.
4. Salinan Purchase Order (PO) yang telah disetujui.",
                'attachments' => [
                    [
                        'name' => 'Template_Form_Reimbursement_NDS.xlsx',
                        'url' => '#',
                        'size' => '340 KB',
                        'type' => 'excel',
                    ],
                ],
                'is_preview' => false,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'fat-m1-post-test'],
            [
                'course_id' => $courseFAT->id,
                'course_module_id' => $fatM1->id,
                'title' => 'Post-Test: Verifikasi Dokumen Keuangan & Kontrol Anggaran',
                'description' => 'Uji pemahaman tentang batas waktu settlement cash advance dan penanganan invoice bermasalah.',
                'sort_order' => 4,
                'duration_minutes' => 15,
                'points' => 50,
                'content_type' => 'post_test',
                'passing_score' => 70,
                'quiz_questions' => [
                    [
                        'id' => 'fat_m1_post_1',
                        'question' => 'Berapa batas waktu maksimal penyerahan laporan pertanggungjawaban (settlement) setelah karyawan kembali dari perjalanan dinas atau mencairkan dana muka (cash advance)?',
                        'options' => [
                            'Maksimal 5 hari kerja setelah kegiatan dinas selesai',
                            'Boleh 6 bulan kemudian',
                            'Kapan saja saat ingat',
                            'Tidak perlu dipertanggungjawabkan jika dana tunai telah habis',
                        ],
                        'correct_answer' => 0,
                        'explanation' => 'Batas 5 hari kerja memastikan saldo kas tidak menggantung dan laporan keuangan bulanan tetap akurat.',
                    ],
                    [
                        'id' => 'fat_m1_post_2',
                        'question' => 'Apa tindakan yang wajib dilakukan staf Finance jika menemukan tagihan invoice rekanan yang nomor rekening tujuannya berbeda dengan data kontrak resmi?',
                        'options' => [
                            'Langsung mentransfer dana ke rekening baru tersebut',
                            'Menahan pembayaran sementara dan meminta Surat Konfirmasi Perubahan Rekening bertanda tangan direksi rekanan di atas meterai',
                            'Menghapus tagihan tanpa konfirmasi',
                            'Mentransfer setengah nominal tagihan',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'Verifikasi rekening mencegah risiko penipuan (business email compromise) atau pengalihan dana ilegal.',
                    ],
                ],
                'is_preview' => false,
            ]
        );

        // Modul 2 FAT
        $fatM2 = CourseModule::updateOrCreate(
            ['slug' => 'fat-modul-2-pajak-dan-tutup-buku'],
            [
                'course_id' => $courseFAT->id,
                'title' => 'Modul 2: Kepatuhan Pajak Korporat & Month-End Closing Cycle',
                'description' => 'Mekanisme withholding tax PPh 21/23/4(2), e-Faktur PPN, rekonsiliasi GL kas vs bank, dan jadwal closing H+3.',
                'sort_order' => 2,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'fat-m2-pre-test'],
            [
                'course_id' => $courseFAT->id,
                'course_module_id' => $fatM2->id,
                'title' => 'Pre-Test: Pemahaman Perpajakan Korporat (PPh & PPN)',
                'description' => 'Cek wawasan dasar seputar tarif pemotongan PPh jasa dan batas waktu penerbitan e-Faktur PPN.',
                'sort_order' => 1,
                'duration_minutes' => 10,
                'points' => 30,
                'content_type' => 'pre_test',
                'passing_score' => 70,
                'quiz_questions' => [
                    [
                        'id' => 'fat_m2_pre_1',
                        'question' => 'Berapakah tarif standar pemotongan Pajak Penghasilan (PPh) Pasal 23 atas imbalan jasa manajemen atau jasa teknik bagi rekanan badan usaha ber-NPWP?',
                        'options' => [
                            '2% dari jumlah bruto tidak termasuk PPN',
                            '15% dari total penjualan',
                            '0% (bebas pajak)',
                            '25% tarif tunggal',
                        ],
                        'correct_answer' => 0,
                        'explanation' => 'Tarif PPh Pasal 23 atas jasa teknik, jasa manajemen, dan konsultan adalah 2% bagi rekanan yang memiliki NPWP.',
                    ],
                    [
                        'id' => 'fat_m2_pre_2',
                        'question' => 'Kapan batas waktu maksimal penerbitan dan persetujuan Faktur Pajak Keluaran (e-Faktur PPN) pada aplikasi DJP?',
                        'options' => [
                            'Paling lambat tanggal 15 bulan berikutnya setelah bulan penyerahan BKP/JKP',
                            'Satu tahun setelah transaksi',
                            'Tidak perlu diterbitkan faktur',
                            'Kapan saja sebelum pemeriksaan pajak dimulai',
                        ],
                        'correct_answer' => 0,
                        'explanation' => 'Sesuai regulasi PER-03/PJ/2022, Faktur Pajak wajib diunggah dan disetujui paling lambat tanggal 15 bulan berikutnya.',
                    ],
                ],
                'is_preview' => false,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'fat-m2-regulasi-pajak-pph-ppn'],
            [
                'course_id' => $courseFAT->id,
                'course_module_id' => $fatM2->id,
                'title' => 'Panduan Pemotongan PPh 21, PPh 23, PPh Final 4(2) & Ketentuan e-Faktur Pajak',
                'description' => 'Mekanisme withholding tax korporat, penerbitan Bukti Potong elektronik (e-Bupot), dan e-Faktur.',
                'sort_order' => 2,
                'duration_minutes' => 30,
                'points' => 50,
                'content_type' => 'pdf',
                'pdf_url' => 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf',
                'content_text' => "### Ringkasan Withholding Tax:
- **PPh 21**: Pajak penghasilan atas gaji, upah, honorarium karyawan dan tenaga ahli.
- **PPh 23**: Pemotongan 2% atas jasa sewa alat dan jasa teknik/manajemen; 15% atas dividen/bunga/royalti.
- **PPh Final 4(2)**: Pemotongan 10% atas sewa tanah dan/atau bangunan kantor.
- **PPN 11%**: Dipungut atas penyerahan jasa/produk digital dan dikreditkan melalui SPT Masa PPN 1111.",
                'is_preview' => false,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'fat-m2-checklist-tutup-buku'],
            [
                'course_id' => $courseFAT->id,
                'course_module_id' => $fatM2->id,
                'title' => 'Checklist Tutup Buku Bulanan (Month-End Closing H+3) & Rekonsiliasi Bank',
                'description' => 'Alur timeline penutupan periode akuntansi, amortisasi prepaid expense, jurnal akrual, dan penyusunan laporan keuangan interim.',
                'sort_order' => 3,
                'duration_minutes' => 25,
                'points' => 50,
                'content_type' => 'text',
                'content_text' => "### Timeline Month-End Closing NDS:
- **H+1**: Cut-off transaksi kas/bank dan pengumpulan seluruh invoice pending.
- **H+2**: Rekonsiliasi bank untuk 5 rekening koran operasional & pencatatan biaya administrasi/bunga bank.
- **H+3**: Posting jurnal depresiasi aset tetap & amortisasi biaya dibayar di muka.
- **H+4**: Finalisasi Neraca (Balance Sheet) & Laporan Laba Rugi (P&L) untuk ditinjau oleh CFO.",
                'is_preview' => false,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'fat-m2-post-test'],
            [
                'course_id' => $courseFAT->id,
                'course_module_id' => $fatM2->id,
                'title' => 'Post-Test: Kepatuhan Regulasi Pajak & Laporan Keuangan',
                'description' => 'Evaluasi kelulusan pemahaman sanksi pajak dan fungsi rekonsiliasi kas bank bulanan.',
                'sort_order' => 4,
                'duration_minutes' => 15,
                'points' => 50,
                'content_type' => 'post_test',
                'passing_score' => 70,
                'quiz_questions' => [
                    [
                        'id' => 'fat_m2_post_1',
                        'question' => 'Apa sanksi administratif perpajakan yang timbul jika perusahaan terlambat menyetorkan PPh Masa atau melaporkan SPT Masa PPN?',
                        'options' => [
                            'Dikenakan sanksi bunga per bulan sesuai tarif KMK serta denda administrasi keterlambatan SPT',
                            'Tidak dikenakan denda apapun',
                            'Mendapat apresiasi dari kantor pajak',
                            'Pengurangan tarif pajak tahun depan',
                        ],
                        'correct_answer' => 0,
                        'explanation' => 'Keterlambatan setor dan lapor memicu bunga berjenjang per bulan dan denda tetap sesuai UU Ketentuan Umum dan Tata Cara Perpajakan (KUP).',
                    ],
                    [
                        'id' => 'fat_m2_post_2',
                        'question' => 'Mengapa rekonsiliasi bank antara buku besar kas (General Ledger) dengan rekening koran bank wajib diselesaikan setiap akhir bulan?',
                        'options' => [
                            'Hanya untuk mengisi waktu luang',
                            'Untuk memastikan tidak ada transaksi yang terlewat, mendeteksi selisih bank charges/bunga, serta mencegah manipulasi catatan kas',
                            'Agar saldo bank terlihat lebih banyak',
                            'Instruksi formalitas tanpa arti',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'Rekonsiliasi bank menjamin integritas saldo kas riil perusahaan dan memastikan seluruh arus kas masuk-keluar tercatat akurat.',
                    ],
                ],
                'is_preview' => false,
            ]
        );

        // =========================================================================
        // TEMPLATE 5: DIVISI OPERASIONAL (OPERATIONS)
        // =========================================================================
        $courseOps = Course::updateOrCreate(
            ['slug' => 'operational-excellence-sop-quality-control'],
            [
                'class_group_id' => $groupDivisionalOps->id,
                'tutor_id' => $tutorRian->id,
                'company_id' => $company->id,
                'title' => 'Operational Excellence: Standard Operating Procedures & Quality Control',
                'short_description' => 'Keunggulan operasional: manajemen alur kerja, SLA layanan klien, mitigasi risiko lapangan, budaya Kaizen 5S, dan audit mitra vendor.',
                'description' => 'Divisi Operasional menggerakkan eksekusi layanan harian yang dirasakan langsung oleh pelanggan NDS. Kursus ini memandu tim operasional, logistik, dan customer fulfillment untuk merancang alur kerja yang efisien (lean operations), menegakkan kepatuhan SLA, menangani eskalasi insiden lapangan, menerapkan 5S di area kerja, serta melakukan audit skor kinerja vendor rekanan.',
                'level' => 'intermediate',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?w=600&auto=format&fit=crop&q=80',
                'estimated_duration_hours' => 3.5,
                'points' => 300,
                'competency_impact' => [
                    'Manajemen Proyek' => 40,
                    'Pemecahan Masalah' => 30,
                    'Komunikasi' => 20,
                ],
                'status' => 'published',
                'due_date' => Carbon::now()->addDays(30),
            ]
        );

        // Modul 1 Ops
        $opsM1 = CourseModule::updateOrCreate(
            ['slug' => 'ops-modul-1-alur-kerja-sop-dan-sla'],
            [
                'course_id' => $courseOps->id,
                'title' => 'Modul 1: Manajemen Alur Kerja Lapangan, SOP & Service Level Agreement (SLA)',
                'description' => 'Eliminasi hambatan kerja (bottleneck), penanganan tiket eskalasi klien, dan keabsahan Berita Acara Serah Terima (BAST).',
                'sort_order' => 1,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'ops-m1-pre-test'],
            [
                'course_id' => $courseOps->id,
                'course_module_id' => $opsM1->id,
                'title' => 'Pre-Test: Pengendalian Mutu & SLA Operasional',
                'description' => 'Uji pemahaman dasar mengenai fungsi komitmen SLA dan standarisasi metode kerja lapangan.',
                'sort_order' => 1,
                'duration_minutes' => 10,
                'points' => 30,
                'content_type' => 'pre_test',
                'passing_score' => 70,
                'quiz_questions' => [
                    [
                        'id' => 'ops_m1_pre_1',
                        'question' => 'Apa esensi dari Service Level Agreement (SLA) dalam penyediaan layanan operasional NDS kepada klien korporat?',
                        'options' => [
                            'Perjanjian informal tanpa komitmen mutu',
                            'Kontrak komitmen terukur mengenai tingkat ketersediaan, kecepatan respon, dan kualitas layanan yang harus dipenuhi',
                            'Perjanjian potongan harga produk',
                            'Dokumen rahasia internal tanpa diketahui klien',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'SLA mengikat komitmen penyedia layanan secara kuantitatif seperti response time dan uptime garansi.',
                    ],
                    [
                        'id' => 'ops_m1_pre_2',
                        'question' => 'Mengapa Standar Operasional Prosedur (SOP) harus didokumentasikan dan dipatuhi oleh seluruh tim pelaksana lapangan?',
                        'options' => [
                            'Menambah ketebalan lemari arsip',
                            'Menjamin konsistensi mutu, keselamatan kerja, serta meminimalkan variasi kesalahan manusia dalam eksekusi tugas',
                            'Agar pekerjaan berjalan lebih lambat',
                            'Hanya untuk syarat perizinan pemerintah',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'SOP menyelaraskan metode kerja sehingga hasil akhir stabil dan berstandar tinggi terlepas dari siapa staf pelaksananya.',
                    ],
                ],
                'is_preview' => false,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'ops-m1-eliminasi-bottleneck'],
            [
                'course_id' => $courseOps->id,
                'course_module_id' => $opsM1->id,
                'title' => 'Manajemen Alur Kerja Operasional & Eliminasi Hambatan Proses (Bottlenecks)',
                'description' => 'Penerapan prinsip Lean Operations, identifikasi 8 Pemborosan (Wastes), dan visualisasi alur tiket.',
                'sort_order' => 2,
                'duration_minutes' => 20,
                'points' => 50,
                'content_type' => 'video',
                'video_url' => 'https://www.youtube.com/watch?v=XU0llRltyFM',
                'content_text' => "### 8 Pemborosan Operasional (DOWNTIME):
1. **Defects**: Kesalahan data order yang memerlukan pengerjaan ulang.
2. **Overproduction**: Memproduksi melebihi permintaan klien.
3. **Waiting**: Personel lapangan menunggu konfirmasi izin masuk gedung.
4. **Non-utilized Talent**: Mengabaikan gagasan inovasi dari tim lini depan.",
                'is_preview' => true,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'ops-m1-eskalasi-tiket-bast'],
            [
                'course_id' => $courseOps->id,
                'course_module_id' => $opsM1->id,
                'title' => 'Matriks Eskalasi Keluhan Klien, Tiket Layanan & Mitigasi Risiko Lapangan',
                'description' => 'Prosedur eskalasi L1/L2/L3, penyusunan Berita Acara Serah Terima (BAST), dan standar keselamatan kerja (K3).',
                'sort_order' => 3,
                'duration_minutes' => 25,
                'points' => 50,
                'content_type' => 'text',
                'content_text' => "### Matriks Eskalasi Tiket Pelanggan:
- **Tier 1 (Customer Care Desk)**: Respon awal < 15 menit, penanganan keluhan umum & informasi status.
- **Tier 2 (Field Technical Specialist)**: Penanganan langsung di lokasi klien dalam waktu < 2 jam.
- **Tier 3 (Operations Lead / Management)**: Intervensi manajerial jika terjadi kendala material atau penolakan BAST.",
                'pdf_url' => 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf',
                'is_preview' => false,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'ops-m1-post-test'],
            [
                'course_id' => $courseOps->id,
                'course_module_id' => $opsM1->id,
                'title' => 'Post-Test: Eksekusi Standar Pelayanan & Penanganan Insiden',
                'description' => 'Evaluasi respon proaktif saat SLA terancam dan keabsahan hukum BAST operasional.',
                'sort_order' => 4,
                'duration_minutes' => 15,
                'points' => 50,
                'content_type' => 'post_test',
                'passing_score' => 70,
                'quiz_questions' => [
                    [
                        'id' => 'ops_m1_post_1',
                        'question' => 'Ketika sistem peringatan dini mendeteksi waktu pemenuhan order pelanggan berisiko melampaui batas SLA (amber alert), tindakan proaktif apa yang harus segera diambil?',
                        'options' => [
                            'Mengabaikannya dan berharap pelanggan tidak sadar',
                            'Melakukan re-alokasi kapasitas personel lapangan dan mengirimkan notifikasi status transparan kepada pelanggan',
                            'Mematikan sistem tiket',
                            'Menyalahkan divisi lain',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'Eskalasi kapasitas dan komunikasi proaktif mencegah pelanggaran SLA resmi serta menjaga reputasi perusahaan.',
                    ],
                    [
                        'id' => 'ops_m1_post_2',
                        'question' => 'Dokumen apa yang menjadi bukti hukum serah terima resmi atas pemenuhan pekerjaan lapangan antara NDS dan pihak klien?',
                        'options' => [
                            'Percakapan telepon singkat',
                            'Berita Acara Serah Terima (BAST) bertanda tangan kedua belah pihak dengan rincian checklist pekerjaan',
                            'Pesan suara informal',
                            'Kartu nama staf',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'BAST adalah dokumen primer sah yang membuktikan pekerjaan telah diterima sesuai spesifikasi teknis dan menjadi dasar penerbitan invoice.',
                    ],
                ],
                'is_preview' => false,
            ]
        );

        // Modul 2 Ops
        $opsM2 = CourseModule::updateOrCreate(
            ['slug' => 'ops-modul-2-kaizen-5s-dan-manajemen-vendor'],
            [
                'course_id' => $courseOps->id,
                'title' => 'Modul 2: Penerapan Kaizen / 5S & Evaluasi Kinerja Mitra Vendor',
                'description' => 'Budaya 5S (Ringkas, Rapi, Resik, Rawat, Rajin), audit area kerja, dan Vendor Performance Scorecard berkala.',
                'sort_order' => 2,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'ops-m2-pre-test'],
            [
                'course_id' => $courseOps->id,
                'course_module_id' => $opsM2->id,
                'title' => 'Pre-Test: Konsep 5S & Manajemen Kemitraan Vendor',
                'description' => 'Uji pemahaman awal seputar prinsip Seiri dan pengawasan kinerja vendor pihak ketiga.',
                'sort_order' => 1,
                'duration_minutes' => 10,
                'points' => 30,
                'content_type' => 'pre_test',
                'passing_score' => 70,
                'quiz_questions' => [
                    [
                        'id' => 'ops_m2_pre_1',
                        'question' => 'Apa fokus utama dari pilar pertama "Seiri" (Ringkas) dalam metodologi 5S di lingkungan kerja operasional?',
                        'options' => [
                            'Mengecat ulang dinding kantor',
                            'Memisahkan barang yang masih diperlukan dari yang tidak diperlukan, serta menyingkirkan barang yang tidak terpakai dari area kerja',
                            'Menumpuk semua kardus di lorong',
                            'Menghafal nama-nama rekan kerja',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'Seiri mengeliminasi barang tidak terpakai sehingga area kerja bebas dari gangguan dan risiko bahaya fisik.',
                    ],
                    [
                        'id' => 'ops_m2_pre_2',
                        'question' => 'Mengapa evaluasi berkala terhadap kinerja mitra vendor pihak ketiga (3PL/Logistik) sangat krusial bagi operasional NDS?',
                        'options' => [
                            'Untuk memutus kontrak semua vendor tanpa alasan',
                            'Menjaga keandalan rantai pasok, kepatuhan harga kontrak, serta standar keselamatan yang selaras dengan ekspektasi klien',
                            'Menggantikan tugas manajer operasional',
                            'Formalitas tahunan semata',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'Kinerja buruk vendor pihak ketiga berdampak langsung terhadap kepuasan pelanggan NDS; audit berkala menjamin SLA rantai pasok terpenuhi.',
                    ],
                ],
                'is_preview' => false,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'ops-m2-praktik-5s-kaizen'],
            [
                'course_id' => $courseOps->id,
                'course_module_id' => $opsM2->id,
                'title' => 'Praktik 5S di Area Kerja: Ringkas, Rapi, Resik, Rawat, dan Rajin',
                'description' => 'Metodologi 5S untuk memangkas waktu pencarian barang, tata letak visual management, dan standardisasi kebersihan.',
                'sort_order' => 2,
                'duration_minutes' => 25,
                'points' => 50,
                'content_type' => 'text',
                'content_text' => "### 5 Prinsip Budaya Kerja Ramping (5S):
1. **Seiri (Ringkas)**: Singkirkan barang yang tidak digunakan dalam 30 hari terakhir dengan Red Tag.
2. **Seiton (Rapi)**: Tempatkan barang sesuai frekuensi pemakaian dan beri label visual yang jelas.
3. **Seiso (Resik)**: Bersihkan peralatan kerja secara berkala sekaligus sebagai media inspeksi dini kerusakan.
4. **Seiketsu (Rawat)**: Standarisasikan prosedur 3S pertama ke dalam checklist harian.
5. **Shitsuke (Rajin)**: Jadikan kepatuhan standar sebagai kebiasaan mandiri tanpa perlu diawasi terus-menerus.",
                'is_preview' => false,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'ops-m2-vendor-scorecard'],
            [
                'course_id' => $courseOps->id,
                'course_module_id' => $opsM2->id,
                'title' => 'Vendor Performance Scorecard: Audit Kualitas, Ketepatan Waktu & Kepatuhan Kontrak',
                'description' => 'Metrik penilaian mitra vendor: On-Time In-Full (OTIF), Defect Rate, Billing Accuracy, dan Response Time.',
                'sort_order' => 3,
                'duration_minutes' => 25,
                'points' => 50,
                'content_type' => 'text',
                'content_text' => "### Bobot Penilaian Vendor:
- **On-Time Delivery (OTD)**: 40% bobot.
- **Service Quality & SLA Fulfillment**: 30% bobot.
- **Akurasi Faktur & Administrasi**: 15% bobot.
- **Kecepatan Respons Penanganan Keluhan**: 15% bobot.
- Kategori evaluasi: Hijau (> 85%), Kuning (70-84%), Merah (< 70% memicu Corrective Action Request).",
                'attachments' => [
                    [
                        'name' => 'Formulir_Audit_Vendor_NDS.xlsx',
                        'url' => '#',
                        'size' => '280 KB',
                        'type' => 'excel',
                    ],
                ],
                'is_preview' => false,
            ]
        );

        Lesson::updateOrCreate(
            ['slug' => 'ops-m2-post-test'],
            [
                'course_id' => $courseOps->id,
                'course_module_id' => $opsM2->id,
                'title' => 'Post-Test: Penguasaan Budaya Kaizen & Pengawasan Vendor',
                'description' => 'Evaluasi kelulusan konsep perbaikan berkelanjutan Kaizen dan mitigasi vendor di bawah standar performa.',
                'sort_order' => 4,
                'duration_minutes' => 15,
                'points' => 50,
                'content_type' => 'post_test',
                'passing_score' => 70,
                'quiz_questions' => [
                    [
                        'id' => 'ops_m2_post_1',
                        'question' => 'Bagaimana prinsip Kaizen (perbaikan berkesinambungan bertahap) diterapkan dalam aktivitas operasional harian?',
                        'options' => [
                            'Menunggu perintah direksi baru bergerak',
                            'Mendorong tim pelaksana lapangan mengidentifikasi inefisiensi kecil setiap hari dan melakukan perbaikan proses secara konsisten',
                            'Melarang segala bentuk perubahan metode kerja',
                            'Mengabaikan masukan dari staf lapangan',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'Kaizen memberdayakan tim lini depan untuk mengusulkan dan mengeksekusi penyempurnaan alur kerja secara berkelanjutan.',
                    ],
                    [
                        'id' => 'ops_m2_post_2',
                        'question' => 'Jika seorang mitra vendor pengiriman logistik memperoleh skor performa di bawah standar merah (< 70%) selama dua bulan berturut-turut, langkah korektif apa yang wajib diambil?',
                        'options' => [
                            'Menaikkan bayaran vendor tersebut',
                            'Menerbitkan Surat Peringatan (Corrective Action Request), membekukan alokasi order, dan mencari opsi vendor pengganti jika tidak ada perbaikan',
                            'Mendiamkannya tanpa tindakan',
                            'Membayar seluruh tagihan tanpa verifikasi lapangan',
                        ],
                        'correct_answer' => 1,
                        'explanation' => 'Tindakan tegas melalui Surat Peringatan dan pengalihan alokasi order melindungi kontinuitas SLA operasional perusahaan.',
                    ],
                ],
                'is_preview' => false,
            ]
        );

        // 5. Seed active sample progress for John Hendrawan in Course Core Values & Onboarding
        if ($employee) {
            DB::table('course_user')->updateOrInsert(
                ['user_id' => $employee->id, 'course_id' => $courseCoreValues->id],
                [
                    'status' => 'in_progress',
                    'progress_percent' => 50,
                    'last_accessed_at' => now()->subHours(1),
                    'created_at' => now()->subDays(5),
                    'updated_at' => now()->subHours(1),
                ]
            );

            // Mark pre-test and lesson 1 completed in module 1
            $firstLesson = $ccvM1->lessons()->first();
            if ($firstLesson) {
                DB::table('lesson_user')->updateOrInsert(
                    ['user_id' => $employee->id, 'lesson_id' => $firstLesson->id],
                    [
                        'course_id' => $courseCoreValues->id,
                        'is_completed' => true,
                        'points_earned' => 30,
                        'completed_at' => now()->subDays(2),
                        'created_at' => now()->subDays(2),
                        'updated_at' => now()->subDays(2),
                    ]
                );
            }
        }
    }
}
