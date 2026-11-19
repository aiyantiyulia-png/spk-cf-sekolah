<?php

namespace Database\Seeders;

use App\Models\Stage;
use App\Models\CriterionCategory;
use App\Models\Criterion;
use App\Models\CriterionValue;
use App\Models\CfRule;
use App\Models\CriterionCfRule;
use App\Models\Recommendation;
use Illuminate\Database\Seeder;

class QuestionnaireLevel1Seeder extends Seeder
{
    /**
     * Standar nilai CF User untuk semua pertanyaan tipe likert.
     * Urutan HARUS dari yang paling positif ke paling negatif.
     */
    private array $likertScale = [
        ['label' => 'Sangat Setuju', 'value' => 1.00],
        ['label' => 'Setuju', 'value' => 0.75],
        ['label' => 'Netral', 'value' => 0.50],
        ['label' => 'Tidak Setuju', 'value' => 0.25],
        ['label' => 'Sangat Tidak Setuju', 'value' => 0.00],
    ];

    public function run(): void
    {
        $stage = Stage::where('order', 1)->first();

        if (!$stage) {
            $this->command->error('Level 1 (Stage) belum ada. Jalankan StageSeeder dulu.');
            return;
        }

        // Bersihkan pertanyaan Level 1 sebelumnya (revisi versi terbaru menggantikan total),
        // cascadeOnDelete di migration otomatis membersihkan criterion_values & cf_rules terkait.
        Criterion::where('stage_id', $stage->id)->delete();

        $categories = CriterionCategory::all()->keyBy('code');
        $recommendations = [
            'bekerja' => Recommendation::where('code', 'bekerja')->first(),
            'kuliah' => Recommendation::where('code', 'kuliah')->first(),
            'wirausaha' => Recommendation::where('code', 'wirausaha')->first(),
        ];

        foreach ($recommendations as $key => $rec) {
            if (!$rec) {
                $this->command->error("Recommendation '{$key}' tidak ditemukan. Jalankan RecommendationSeeder dulu.");
                return;
            }
        }

        $questions = $this->questionnaireData();

        foreach ($questions as $q) {
            $category = $categories->get($q['category']);

            if (!$category) {
                $this->command->warn("Kategori '{$q['category']}' tidak ditemukan, soal no {$q['no']} dilewati.");
                continue;
            }

            $criterion = Criterion::create([
                'stage_id' => $stage->id,
                'criterion_category_id' => $category->id,
                'name' => $q['question'],
                'input_type' => $q['type'], // 'category' atau 'likert'
                'order' => $q['no'],
                'is_active' => true,
            ]);

            if ($q['type'] === 'category') {
                // Tipe kategori/fakta: bobot per pilihan jawaban (cf_rules)
                foreach ($q['answers'] as $index => $answer) {
                    $value = CriterionValue::create([
                        'criterion_id' => $criterion->id,
                        'label' => $answer['label'],
                        'order' => $index + 1,
                    ]);

                    foreach (['bekerja', 'kuliah', 'wirausaha'] as $key) {
                        CfRule::create([
                            'criterion_value_id' => $value->id,
                            'recommendation_id' => $recommendations[$key]->id,
                            'mb' => $answer[$key]['mb'],
                            'md' => $answer[$key]['md'],
                            'reasoning' => $answer[$key]['reasoning'],
                        ]);
                    }
                }
            } else {
                // Tipe likert: bobot 1x per pertanyaan (criterion_cf_rules),
                // diambil dari baris "Sangat Setuju" di file Excel
                $weights = $q['answers'][0];

                foreach (['bekerja', 'kuliah', 'wirausaha'] as $key) {
                    CriterionCfRule::create([
                        'criterion_id' => $criterion->id,
                        'recommendation_id' => $recommendations[$key]->id,
                        'mb' => $weights[$key]['mb'],
                        'md' => $weights[$key]['md'],
                        'reasoning' => $weights[$key]['reasoning'],
                    ]);
                }

                // Buat 5 pilihan jawaban skala Likert standar
                foreach ($this->likertScale as $index => $scale) {
                    CriterionValue::create([
                        'criterion_id' => $criterion->id,
                        'label' => $scale['label'],
                        'order' => $index + 1,
                        'user_cf_value' => $scale['value'],
                    ]);
                }
            }
        }

        $this->command->info('Berhasil menyeeder ' . count($questions) . ' pertanyaan Level 1 (versi revisi) dari Excel.');
    }

    /**
     * Data pertanyaan hasil konversi dari Kuisioner_Level_1.xlsx (Sheet1) — VERSI REVISI.
     */
    private function questionnaireData(): array
    {
    
        return [

    [
        'no' => 1,
        'type' => 'category',
        'category' => 'nilai',
        'question' => 'Berapa kisaran rata-rata nilai rapor Anda untuk mata pelajaran Praktik Kejuruan (Praktik Utama)?',
        'answers' => [
            [
                'label' => 'Sangat Tinggi (>= 90)',
                'bekerja' => ['mb' => 0.85, 'md' => 0.05, 'reasoning' => 'Nilai praktik yang sangat tinggi menunjukkan kesiapan kerja teknis di industri.'],
                'kuliah' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.6, 'md' => 0.05, 'reasoning' => 'Penguasaan praktik memberi modal kuat untuk membuat jasa sendiri.'],
            ],
            [
                'label' => 'Tinggi (83-89)',
                'bekerja' => ['mb' => 0.7, 'md' => 0.1, 'reasoning' => 'Penguasaan materi praktik yang baik menjadi bekal beradaptasi di dunia kerja.'],
                'kuliah' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.45, 'md' => 0.1, 'reasoning' => null],
            ],
            [
                'label' => 'Cukup (76-82)',
                'bekerja' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'kuliah' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
            ],
            [
                'label' => 'Rendah (70-75)',
                'bekerja' => ['mb' => 0.2, 'md' => 0.5, 'reasoning' => null],
                'kuliah' => ['mb' => 0.3, 'md' => 0.1, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.2, 'md' => 0.4, 'reasoning' => null],
            ],
            [
                'label' => 'Sangat Rendah (< 70)',
                'bekerja' => ['mb' => 0.1, 'md' => 0.8, 'reasoning' => null],
                'kuliah' => ['mb' => 0.4, 'md' => 0.1, 'reasoning' => 'Nilai praktik yang kurang memuaskan indikasi perlunya pendalaman teori lanjut.'],
                'wirausaha' => ['mb' => 0.1, 'md' => 0.6, 'reasoning' => null],
            ],
        ],
    ],
    [
        'no' => 2,
        'type' => 'category',
        'category' => 'nilai',
        'question' => 'Berapa kisaran rata-rata nilai rapor Anda untuk mata pelajaran Dasar/Teori Kejuruan?',
        'answers' => [
            [
                'label' => 'Sangat Tinggi (>= 90)',
                'bekerja' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'kuliah' => ['mb' => 0.85, 'md' => 0.05, 'reasoning' => 'Penguasaan teori kejuruan yang mendalam adalah modal utama untuk riset dan perkuliahan.'],
                'wirausaha' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
            ],
            [
                'label' => 'Tinggi (83-89)',
                'bekerja' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'kuliah' => ['mb' => 0.7, 'md' => 0.1, 'reasoning' => 'Pemahaman dasar teori yang baik akan memudahkan adaptasi di perguruan tinggi.'],
                'wirausaha' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
            ],
            [
                'label' => 'Cukup (76-82)',
                'bekerja' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'kuliah' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
            ],
            [
                'label' => 'Rendah (70-75)',
                'bekerja' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'kuliah' => ['mb' => 0.2, 'md' => 0.5, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
            ],
            [
                'label' => 'Sangat Rendah (< 70)',
                'bekerja' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'kuliah' => ['mb' => 0.1, 'md' => 0.8, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
            ],
        ],
    ],
    [
        'no' => 3,
        'type' => 'category',
        'category' => 'nilai',
        'question' => 'Berapa kisaran rata-rata nilai rapor Anda untuk mata pelajaran Matematika dan Bahasa Inggris?',
        'answers' => [
            [
                'label' => 'Sangat Tinggi (>= 90)',
                'bekerja' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'kuliah' => ['mb' => 0.85, 'md' => 0.05, 'reasoning' => 'Logika matematika dan bahasa asing kuat adalah modal vital di dunia akademik.'],
                'wirausaha' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
            ],
            [
                'label' => 'Tinggi (83-89)',
                'bekerja' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'kuliah' => ['mb' => 0.7, 'md' => 0.1, 'reasoning' => 'Kemampuan sains dan bahasa mendukung pemahaman teori kuliah secara efektif.'],
                'wirausaha' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
            ],
            [
                'label' => 'Cukup (76-82)',
                'bekerja' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'kuliah' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
            ],
            [
                'label' => 'Rendah (70-75)',
                'bekerja' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'kuliah' => ['mb' => 0.2, 'md' => 0.5, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
            ],
            [
                'label' => 'Sangat Rendah (< 70)',
                'bekerja' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'kuliah' => ['mb' => 0.1, 'md' => 0.8, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
            ],
        ],
    ],
    [
        'no' => 4,
        'type' => 'category',
        'category' => 'nilai',
        'question' => 'Berapa kisaran rata-rata nilai rapor Anda untuk mata pelajaran Produk Kreatif dan Kewirausahaan (PKK)?',
        'answers' => [
            [
                'label' => 'Sangat Tinggi (>= 90)',
                'bekerja' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'kuliah' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.85, 'md' => 0.05, 'reasoning' => 'Nilai PKK sangat tinggi membuktikan pemahamanmu mengenai ide dan manajemen bisnis.'],
            ],
            [
                'label' => 'Tinggi (83-89)',
                'bekerja' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'kuliah' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.7, 'md' => 0.1, 'reasoning' => 'Hasil baik di mapel PKK menunjukkan potensi bakat bisnis yang patut dikembangkan.'],
            ],
            [
                'label' => 'Cukup (76-82)',
                'bekerja' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'kuliah' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
            ],
            [
                'label' => 'Rendah (70-75)',
                'bekerja' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'kuliah' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.2, 'md' => 0.5, 'reasoning' => null],
            ],
            [
                'label' => 'Sangat Rendah (< 70)',
                'bekerja' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'kuliah' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.1, 'md' => 0.8, 'reasoning' => null],
            ],
        ],
    ],
    [
        'no' => 5,
        'type' => 'likert',
        'category' => 'nilai',
        'question' => 'Saya merasa mudah memahami materi pelajaran atau teori di sekolah, meskipun materi tersebut cukup rumit.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'kuliah' => ['mb' => 0.85, 'md' => 0.05, 'reasoning' => 'Kemampuan menyerap teori kompleks sangat ideal untuk melanjutkan ke perguruan tinggi.'],
                'wirausaha' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
            ],
        ],
    ],
    [
        'no' => 6,
        'type' => 'likert',
        'category' => 'nilai',
        'question' => 'Saya merasa terampil dan menikmati proses belajar saat menggunakan alat praktik atau perangkat lunak kejuruan.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.85, 'md' => 0.05, 'reasoning' => 'Keterampilan praktik yang luar biasa menunjukkan kamu sangat siap diserap industri.'],
                'kuliah' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.6, 'md' => 0.1, 'reasoning' => 'Bakat teknis ini bisa menjadi layanan jasa mandiri bernilai jual tinggi.'],
            ],
        ],
    ],
    [
        'no' => 7,
        'type' => 'likert',
        'category' => 'nilai',
        'question' => 'Saat menghadapi masalah atau tugas yang sulit, saya biasanya mampu menemukan solusi atau jalan keluarnya.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.6, 'md' => 0.1, 'reasoning' => 'Logika yang baik membantu kamu mengatasi kendala teknis di lapangan.'],
                'kuliah' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => 'Pemecahan masalah adalah dasar utama riset perkuliahan.'],
                'wirausaha' => ['mb' => 0.4, 'md' => 0.1, 'reasoning' => 'Berbisnis butuh penyelesaian masalah yang tak terduga.'],
            ],
        ],
    ],
    [
        'no' => 8,
        'type' => 'likert',
        'category' => 'nilai',
        'question' => 'Saya bisa tetap fokus dan sabar saat harus membaca atau menganalisis materi dan dokumen yang cukup panjang.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.1, 'md' => 0.4, 'reasoning' => null],
                'kuliah' => ['mb' => 0.85, 'md' => 0.05, 'reasoning' => 'Ketahanan menelaah dokumen panjang adalah ciri khas kesiapan akademik yang kuat.'],
                'wirausaha' => ['mb' => 0.1, 'md' => 0.3, 'reasoning' => null],
            ],
        ],
    ],
    [
        'no' => 9,
        'type' => 'likert',
        'category' => 'nilai',
        'question' => 'Saya merasa mampu dan cepat belajar secara mandiri (self-learning) jika ada teknologi atau keahlian baru yang perlu dikuasai.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => 'Adaptasi mandiri sangat disukai perusahaan modern.'],
                'kuliah' => ['mb' => 0.6, 'md' => 0.1, 'reasoning' => 'Belajar mandiri memudahkan eksplorasi jurnal ilmiah.'],
                'wirausaha' => ['mb' => 0.4, 'md' => 0.1, 'reasoning' => 'Wirausaha menuntut kamu terus belajar hal baru secara mandiri dengan cepat.'],
            ],
        ],
    ],
    [
        'no' => 10,
        'type' => 'likert',
        'category' => 'minat',
        'question' => 'Saya memiliki rasa percaya diri yang tinggi terhadap keterampilan praktik kejuruan yang telah saya pelajari di SMK.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.85, 'md' => 0.05, 'reasoning' => 'Kepercayaan diri pada skill teknis membuktikan kesiapan mentalmu memasuki dunia kerja.'],
                'kuliah' => ['mb' => 0.1, 'md' => 0.4, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.5, 'md' => 0.1, 'reasoning' => null],
            ],
        ],
    ],
    [
        'no' => 11,
        'type' => 'likert',
        'category' => 'minat',
        'question' => 'Saya merasa yakin bisa mengikuti materi perkuliahan dengan baik, terutama yang membutuhkan pemahaman teori secara mendalam.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'kuliah' => ['mb' => 0.85, 'md' => 0.05, 'reasoning' => 'Keyakinan kuat menghadapi teori adalah indikator utama kesuksesan mahasiswa.'],
                'wirausaha' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
            ],
        ],
    ],
    [
        'no' => 12,
        'type' => 'likert',
        'category' => 'minat',
        'question' => 'Saya merasa memiliki kemampuan yang baik dalam berkomunikasi, mempromosikan sesuatu, atau bernegosiasi dengan orang lain.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.4, 'md' => 0.1, 'reasoning' => 'Kemampuan negosiasi membantu peran manajerial di kantor.'],
                'kuliah' => ['mb' => 0.1, 'md' => 0.3, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.85, 'md' => 0.05, 'reasoning' => 'Bakat promosi dan negosiasi adalah urat nadi utama seorang pengusaha sukses.'],
            ],
        ],
    ],
    [
        'no' => 13,
        'type' => 'likert',
        'category' => 'minat',
        'question' => 'Saya merasa sudah siap secara mental untuk langsung bekerja dan menerima tanggung jawab profesional di perusahaan.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.85, 'md' => 0.05, 'reasoning' => 'Kesiapan mental memikul beban profesional memastikan kamu siap dikontrak kerja.'],
                'kuliah' => ['mb' => 0.1, 'md' => 0.5, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
            ],
        ],
    ],
    [
        'no' => 14,
        'type' => 'likert',
        'category' => 'minat',
        'question' => 'Saya termasuk orang yang berani mengambil risiko dan mampu mencari jalan keluar saat menghadapi situasi yang tidak pasti.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'kuliah' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.85, 'md' => 0.05, 'reasoning' => 'Keberanian menanggung risiko adalah nyawa dari jiwa kewirausahaan sejati.'],
            ],
        ],
    ],
    [
        'no' => 15,
        'type' => 'likert',
        'category' => 'minat',
        'question' => 'Saya merasa percaya diri untuk memimpin dan mengelola teman-teman dalam sebuah tugas atau proyek bersama.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.7, 'md' => 0.1, 'reasoning' => null],
                'kuliah' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.4, 'md' => 0.1, 'reasoning' => 'Jiwa kepemimpinan yang kuat sangat esensial untuk mengelola tim dalam bisnismu.'],
            ],
        ],
    ],
    [
        'no' => 16,
        'type' => 'likert',
        'category' => 'minat',
        'question' => 'Saya merasa mudah bergaul, beradaptasi, dan membangun relasi yang baik dengan lingkungan atau orang-orang baru.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.5, 'md' => 0.1, 'reasoning' => 'Mudah bergaul sangat membantumu membangun relasi karir di dunia kerja.'],
                'kuliah' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.6, 'md' => 0.1, 'reasoning' => 'Networking adalah kunci utama menemukan partner atau pelanggan bisnis.'],
            ],
        ],
    ],
    [
        'no' => 17,
        'type' => 'likert',
        'category' => 'minat',
        'question' => 'Saya meyakini bahwa melanjutkan pendidikan ke perguruan tinggi adalah jalan terbaik untuk meraih karir yang lebih cerah.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.1, 'md' => 0.5, 'reasoning' => null],
                'kuliah' => ['mb' => 0.85, 'md' => 0.05, 'reasoning' => 'Harapan kuat akan jenjang karir berbasis ijazah mencerminkan visi akademis yang matang.'],
                'wirausaha' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
            ],
        ],
    ],
    [
        'no' => 18,
        'type' => 'likert',
        'category' => 'minat',
        'question' => 'Saya merasa langsung bekerja setelah lulus adalah pilihan yang tepat agar saya bisa segera mandiri secara finansial.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.85, 'md' => 0.05, 'reasoning' => 'Target kemandirian finansial yang jelas adalah pendorong terbesar untuk langsung bekerja.'],
                'kuliah' => ['mb' => 0.1, 'md' => 0.5, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.3, 'md' => 0.1, 'reasoning' => null],
            ],
        ],
    ],
    [
        'no' => 19,
        'type' => 'likert',
        'category' => 'minat',
        'question' => 'Saya percaya bahwa membangun usaha sendiri akan memberikan kebebasan waktu dan potensi penghasilan yang lebih menjanjikan.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.1, 'md' => 0.4, 'reasoning' => null],
                'kuliah' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.85, 'md' => 0.05, 'reasoning' => 'Menghargai kebebasan finansial adalah ciri utama visi seorang entrepreneur.'],
            ],
        ],
    ],
    [
        'no' => 20,
        'type' => 'likert',
        'category' => 'minat',
        'question' => 'Saya memiliki ketertarikan yang besar untuk terus belajar dan meraih gelar pendidikan yang lebih tinggi.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.1, 'md' => 0.6, 'reasoning' => null],
                'kuliah' => ['mb' => 0.85, 'md' => 0.05, 'reasoning' => 'Ambisi akademik yang jelas menandakan kesiapan penuh untuk kuliah.'],
                'wirausaha' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
            ],
        ],
    ],
    [
        'no' => 21,
        'type' => 'likert',
        'category' => 'minat',
        'question' => 'Saya lebih termotivasi mengerjakan sesuatu yang hasil dan keuntungan finansialnya bisa langsung terlihat atau dirasakan.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.85, 'md' => 0., 'reasoning' => 'Fokus pada imbal balik nyata mencerminkan motivasimu untuk segera bekerja.'],
                'kuliah' => ['mb' => 0.1, 'md' => 0.5, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => 'Dorongan profit ekonomis adalah bahan bakar yang pas untuk berbisnis.'],
            ],
        ],
    ],
    [
        'no' => 22,
        'type' => 'likert',
        'category' => 'minat',
        'question' => 'Menurut saya, memiliki bisnis atau aset sendiri akan jauh lebih berharga untuk masa depan dibandingkan menjadi karyawan.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.1, 'md' => 0.7, 'reasoning' => null],
                'kuliah' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.85, 'md' => 0.05, 'reasoning' => 'Visimu untuk membangun kepemilikan sangat relevan dengan jalur wirausaha.'],
            ],
        ],
    ],
    [
        'no' => 23,
        'type' => 'likert',
        'category' => 'minat',
        'question' => 'Target utama saya setelah lulus SMK adalah segera mendapatkan pekerjaan dan memiliki penghasilan bulanan yang tetap.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.9, 'md' => 0.0, 'reasoning' => 'Pilihanmu sangat tegas mengarah pada target masuk ke dunia kerja secara langsung.'],
                'kuliah' => ['mb' => 0.1, 'md' => 0.6, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.1, 'md' => 0.5, 'reasoning' => null],
            ],
        ],
    ],
    [
        'no' => 24,
        'type' => 'likert',
        'category' => 'minat',
        'question' => 'Target utama saya setelah lulus adalah fokus melanjutkan kuliah untuk memperdalam ilmu, sebelum nantinya memasuki dunia kerja.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.1, 'md' => 0.7, 'reasoning' => null],
                'kuliah' => ['mb' => 0.9, 'md' => 0.0, 'reasoning' => 'Fokus utamamu yang mengutamakan kedalaman keilmuan sangat ideal untuk masuk perguruan tinggi.'],
                'wirausaha' => ['mb' => 0.1, 'md' => 0.5, 'reasoning' => null],
            ],
        ],
    ],
    [
        'no' => 25,
        'type' => 'likert',
        'category' => 'minat',
        'question' => 'Impian utama saya setelah lulus adalah merintis usaha mandiri atau bahkan bisa membuka lapangan kerja bagi orang lain.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.1, 'md' => 0.6, 'reasoning' => null],
                'kuliah' => ['mb' => 0.1, 'md' => 0.5, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.9, 'md' => 0.0, 'reasoning' => 'Visimu yang jelas untuk mandiri adalah konfirmasi telak memilih jalur kewirausahaan.'],
            ],
        ],
    ],
    [
        'no' => 26,
        'type' => 'likert',
        'category' => 'minat',
        'question' => 'Saya lebih nyaman bekerja dengan sistem yang teratur dan memiliki instruksi atau arahan yang jelas dari pimpinan.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.8, 'md' => 0.1, 'reasoning' => 'Preferensi pada instruksi jelas sangat cocok untuk mengisi formasi pegawai di perusahaan.'],
                'kuliah' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.1, 'md' => 0.6, 'reasoning' => null],
            ],
        ],
    ],
    [
        'no' => 27,
        'type' => 'likert',
        'category' => 'minat',
        'question' => 'Saya lebih menyukai kebebasan dalam mengatur jadwal, menentukan strategi kerja, dan mengembangkan ide-ide saya sendiri.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.1, 'md' => 0.5, 'reasoning' => null],
                'kuliah' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.85, 'md' => 0.05, 'reasoning' => 'Kebebasan berstrategi adalah kebutuhan dasar untuk mengembangkan produk usahamu sendiri.'],
            ],
        ],
    ],
    [
        'no' => 28,
        'type' => 'likert',
        'category' => 'minat',
        'question' => 'Saya bersedia mengorbankan waktu bersantai atau waktu luang saya demi mencapai target karir atau mengembangkan usaha.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'kuliah' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.8, 'md' => 0.05, 'reasoning' => 'Daya juang yang tinggi melebihi jam kerja normal adalah rahasia perintis bisnis tangguh.'],
            ],
        ],
    ],
    [
        'no' => 29,
        'type' => 'likert',
        'category' => 'minat',
        'question' => 'Saya memiliki cita-cita untuk menjadi seorang tenaga ahli, peneliti, atau akademisi di bidang ilmu tertentu.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.2, 'md' => 0.3, 'reasoning' => null],
                'kuliah' => ['mb' => 0.85, 'md' => 0.05, 'reasoning' => 'Ambisi menjadi ahli teori atau akademisi adalah jalur lurus menuju perguruan tinggi.'],
                'wirausaha' => ['mb' => 0.1, 'md' => 0.4, 'reasoning' => null],
            ],
        ],
    ],
    [
        'no' => 30,
        'type' => 'likert',
        'category' => 'eksternal',
        'question' => 'Orang tua atau keluarga saya sangat mendukung dan mendorong saya untuk melanjutkan pendidikan ke perguruan tinggi.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'kuliah' => ['mb' => 0.6, 'md' => 0.0, 'reasoning' => 'Dukungan keluarga memuluskan persiapan mental dan materilmu untuk berkuliah.'],
                'wirausaha' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
            ],
        ],
    ],
    [
        'no' => 31,
        'type' => 'likert',
        'category' => 'eksternal',
        'question' => 'Orang tua atau keluarga saya setuju dan mendukung penuh jika saya memilih untuk langsung bekerja setelah lulus.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.8, 'md' => 0.0, 'reasoning' => 'Restu orang tua meneguhkan pilihanmu untuk segera memasuki angkatan kerja.'],
                'kuliah' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
            ],
        ],
    ],
    [
        'no' => 32,
        'type' => 'likert',
        'category' => 'eksternal',
        'question' => 'Keluarga saya sangat mendukung, bahkan bersedia memfasilitasi atau memberikan modal, jika saya ingin membuka usaha sendiri.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'kuliah' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.6, 'md' => 0.0, 'reasoning' => 'Akses sarana atau dukungan keluarga menjadikan jalanmu merintis usaha jauh lebih ringan.'],
            ],
        ],
    ],
    [
        'no' => 33,
        'type' => 'likert',
        'category' => 'eksternal',
        'question' => 'Secara finansial, kondisi ekonomi keluarga saya saat ini terbilang cukup memadai untuk membiayai studi di perguruan tinggi.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'kuliah' => ['mb' => 0.6, 'md' => 0.0, 'reasoning' => 'Faktor kecukupan finansial adalah greenlight logis untuk mantap memilih kuliah.'],
                'wirausaha' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
            ],
        ],
    ],
    [
        'no' => 34,
        'type' => 'likert',
        'category' => 'eksternal',
        'question' => 'Saya merasa memiliki tanggung jawab dan dorongan yang kuat untuk segera bekerja agar bisa membantu perekonomian keluarga.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.8, 'md' => 0.0, 'reasoning' => 'Desakan kebutuhan keluarga memotivasi secara konkrit untuk segera punya gaji bulanan.'],
                'kuliah' => ['mb' => 0.1, 'md' => 0.5, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => 'Motivasi memperbaiki ekonomi sering melahirkan wirausahawan yang bermental kuat.'],
            ],
        ],
    ],
    [
        'no' => 35,
        'type' => 'likert',
        'category' => 'eksternal',
        'question' => 'Saya memiliki kenalan, kerabat, atau jaringan keluarga di dunia industri yang dapat membantu saya mendapatkan pekerjaan.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.8, 'md' => 0.0, 'reasoning' => 'Akses channel ke dunia industri adalah privilese yang dapat mempercepat serapan kerjamu.'],
                'kuliah' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
            ],
        ],
    ],
    [
        'no' => 36,
        'type' => 'likert',
        'category' => 'eksternal',
        'question' => 'Keluarga saya sudah memiliki usaha yang berjalan, dan saya memiliki kesempatan untuk meneruskan atau mengembangkan bisnis tersebut.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'kuliah' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.6, 'md' => 0.0, 'reasoning' => 'Memiliki usaha existing untuk diteruskan adalah lompatan besar untuk memulai bisnismu.'],
            ],
        ],
    ],
    [
        'no' => 37,
        'type' => 'likert',
        'category' => 'eksternal',
        'question' => 'Lingkungan di sekitar saya (keluarga dan teman-teman) memberikan motivasi dan dukungan positif terhadap pilihan karir saya.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'kuliah' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
            ],
        ],
    ],
    [
        'no' => 38,
        'type' => 'likert',
        'category' => 'eksternal',
        'question' => 'Saya sudah mencari tahu dan memiliki informasi yang jelas mengenai peluang beasiswa atau program kuliah sambil kerja.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
                'kuliah' => ['mb' => 0.6, 'md' => 0.0, 'reasoning' => 'Literasi kuat terkait beasiswa menghilangkan hambatanmu menuju perguruan tinggi.'],
                'wirausaha' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
            ],
        ],
    ],
    [
        'no' => 39,
        'type' => 'likert',
        'category' => 'eksternal',
        'question' => 'Saya memiliki tanggung jawab untuk menjaga keluarga di rumah, sehingga saya lebih memilih karir yang lokasinya tidak terlalu jauh.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.4, 'md' => 0.1, 'reasoning' => 'Kebutuhan dekat dengan keluarga mendorongmu mencari pekerjaan lokal yang stabil.'],
                'kuliah' => ['mb' => 0.1, 'md' => 0.4, 'reasoning' => null],
                'wirausaha' => ['mb' => 0.5, 'md' => 0.1, 'reasoning' => 'Membangun usaha di rumah sangat ideal jika kamu memiliki tanggung jawab merawat keluarga.'],
            ],
        ],
    ],
    [
        'no' => 40,
        'type' => 'likert',
        'category' => 'eksternal',
        'question' => 'Bapak/Ibu Guru di sekolah sering merekomendasikan saya untuk mengikuti perlombaan atau kompetisi keahlian akademik.',
        'answers' => [
            [
                'label' => 'STS - SS',
                'bekerja' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => 'Validasi keahlian dari guru menjadi bukti bahwa kamu sangat siap bersaing di industri.'],
                'kuliah' => ['mb' => 0.6, 'md' => 0.1, 'reasoning' => 'Rekomendasi guru membuktikan kapasitas akademikmu di atas rata-rata untuk masuk kampus unggulan.'],
                'wirausaha' => ['mb' => 0.2, 'md' => 0.2, 'reasoning' => null],
            ],
        ],
    ],
];
    }
}