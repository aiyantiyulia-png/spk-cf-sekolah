<?php

namespace Database\Seeders;

use App\Models\NarrativeTemplate;
use App\Models\Recommendation;
use Illuminate\Database\Seeder;

class NarrativeTemplateSeeder extends Seeder
{
    public function run(): void
    {
        NarrativeTemplate::truncate();

        $kuliah = Recommendation::where('code', 'kuliah')->first();
        $bekerja = Recommendation::where('code', 'bekerja')->first();
        $wirausaha = Recommendation::where('code', 'wirausaha')->first();

        $templates = [

            // =====================================================
            // OPENING - KULIAH
            // =====================================================

            [
                'recommendation_id' => $kuliah->id,
                'type' => 'opening',
                'content' => "Halo, {siswa}. Terima kasih telah menyelesaikan seluruh asesmen ini dengan sungguh-sungguh. Berdasarkan jawaban yang kamu berikan, sistem menunjukkan bahwa jalur {rekomendasi} memiliki tingkat kesesuaian yang paling tinggi. Hasil ini disusun dari berbagai indikator yang kamu isi dan dapat menjadi salah satu bahan pertimbangan dalam menentukan langkah setelah lulus sekolah."
            ],

            [
                'recommendation_id' => $kuliah->id,
                'type' => 'opening',
                'content' => "Halo, {siswa}. Menentukan pilihan setelah lulus memang membutuhkan banyak pertimbangan. Dari jawaban yang kamu berikan selama asesmen, terlihat adanya kecenderungan yang mengarah pada pilihan {rekomendasi}. Rekomendasi ini bukan keputusan mutlak, melainkan gambaran yang dapat membantumu memahami pilihan yang mungkin paling sesuai saat ini."
            ],

            [
                'recommendation_id' => $kuliah->id,
                'type' => 'opening',
                'content' => "Terima kasih telah mengikuti asesmen ini, {siswa}. Hasil yang diperoleh menunjukkan bahwa beberapa jawabanmu memiliki keterkaitan yang lebih kuat dengan indikator yang mendukung pilihan untuk melanjutkan pendidikan melalui jalur {rekomendasi}. Semoga hasil ini dapat menjadi awal untuk mempertimbangkan rencana masa depanmu secara lebih matang."
            ],

            [
                'recommendation_id' => $kuliah->id,
                'type' => 'opening',
                'content' => "Halo, {siswa}. Setiap siswa memiliki pertimbangan yang berbeda ketika memikirkan kehidupan setelah lulus. Berdasarkan jawabanmu, sistem melihat adanya kecenderungan yang lebih dekat dengan pilihan {rekomendasi}. Hasil ini diharapkan dapat membantu kamu melihat salah satu alternatif yang sesuai dengan kondisi dan pilihan yang kamu tunjukkan selama asesmen."
            ],

            [
                'recommendation_id' => $kuliah->id,
                'type' => 'opening',
                'content' => "Halo, {siswa}. Asesmen ini dirancang untuk membantu memahami kecenderungan pilihan setelah lulus berdasarkan jawaban yang kamu berikan. Dari hasil perhitungan, jalur {rekomendasi} menjadi rekomendasi dengan tingkat keyakinan tertinggi. Gunakan hasil ini sebagai bahan pertimbangan bersama informasi lain yang kamu miliki."
            ],

            [
                'recommendation_id' => $kuliah->id,
                'type' => 'opening',
                'content' => "Halo, {siswa}. Jawaban yang kamu berikan menunjukkan adanya beberapa indikator yang lebih banyak mengarah pada pilihan {rekomendasi}. Meskipun setiap orang memiliki perjalanan yang berbeda, hasil ini dapat menjadi gambaran awal dalam menyusun rencana pendidikan maupun karier setelah menyelesaikan sekolah."
            ],

            [
                'recommendation_id' => $kuliah->id,
                'type' => 'opening',
                'content' => "Terima kasih telah meluangkan waktu mengikuti asesmen ini, {siswa}. Berdasarkan keseluruhan jawabanmu, sistem memberikan rekomendasi {rekomendasi} karena terdapat kecenderungan yang sesuai dengan indikator-indikator yang digunakan dalam proses penilaian. Semoga hasil ini dapat memberikan sudut pandang baru sebelum kamu mengambil keputusan."
            ],

            [
                'recommendation_id' => $kuliah->id,
                'type' => 'opening',
                'content' => "Halo, {siswa}. Tidak ada satu pilihan yang selalu paling baik untuk semua orang. Oleh karena itu, asesmen ini membantu melihat kecenderungan berdasarkan jawabanmu. Hasil yang diperoleh menunjukkan bahwa jalur {rekomendasi} menjadi pilihan yang paling sesuai dengan indikator yang muncul selama proses penilaian."
            ],

            [
                'recommendation_id' => $kuliah->id,
                'type' => 'opening',
                'content' => "Halo, {siswa}. Hasil asesmen ini menunjukkan adanya kecenderungan yang mengarah pada pilihan {rekomendasi}. Kecenderungan tersebut berasal dari kombinasi beberapa aspek yang kamu isi selama asesmen, sehingga hasil ini dapat dijadikan salah satu referensi dalam mempertimbangkan langkah berikutnya setelah lulus."
            ],

            [
                'recommendation_id' => $kuliah->id,
                'type' => 'opening',
                'content' => "Halo, {siswa}. Memilih langkah setelah lulus merupakan proses yang memerlukan pertimbangan dari berbagai sisi. Berdasarkan jawaban yang kamu berikan, sistem merekomendasikan jalur {rekomendasi} sebagai pilihan dengan tingkat kesesuaian tertinggi. Semoga hasil ini dapat membantumu mengenali pilihan yang paling sesuai dengan kondisi saat ini."
            ],

            // =====================================================
            // OPENING - BEKERJA
            // =====================================================

            [
                'recommendation_id' => $bekerja->id,
                'type' => 'opening',
                'content' => "Halo, {siswa}. Terima kasih telah menyelesaikan asesmen ini dengan baik. Berdasarkan jawaban yang kamu berikan, sistem menunjukkan bahwa jalur {rekomendasi} memiliki tingkat kesesuaian yang paling tinggi. Hasil ini menunjukkan adanya kecenderungan yang mengarah pada kesiapan untuk mulai mempertimbangkan dunia kerja sebagai langkah setelah lulus."
            ],

            [
                'recommendation_id' => $bekerja->id,
                'type' => 'opening',
                'content' => "Halo, {siswa}. Memilih untuk langsung memasuki dunia kerja merupakan salah satu pilihan yang sama baiknya dengan pilihan lainnya. Berdasarkan hasil asesmen, jawabanmu lebih banyak selaras dengan indikator yang mendukung jalur {rekomendasi}. Gunakan hasil ini sebagai bahan pertimbangan sebelum menentukan keputusan akhir."
            ],

            [
                'recommendation_id' => $bekerja->id,
                'type' => 'opening',
                'content' => "Terima kasih telah mengikuti seluruh proses asesmen, {siswa}. Dari jawaban yang kamu berikan, sistem menemukan kecenderungan yang lebih dekat dengan jalur {rekomendasi}. Hal ini menunjukkan bahwa beberapa aspek yang kamu isi memiliki keterkaitan dengan kesiapan untuk mulai mengenal dan memasuki dunia kerja."
            ],

            [
                'recommendation_id' => $bekerja->id,
                'type' => 'opening',
                'content' => "Halo, {siswa}. Setiap orang memiliki rencana yang berbeda setelah menyelesaikan pendidikan di sekolah. Berdasarkan hasil asesmen ini, jalur {rekomendasi} menjadi rekomendasi dengan tingkat keyakinan tertinggi. Semoga hasil ini dapat membantumu melihat salah satu pilihan yang sesuai dengan jawaban yang telah kamu berikan."
            ],

            [
                'recommendation_id' => $bekerja->id,
                'type' => 'opening',
                'content' => "Halo, {siswa}. Asesmen ini dirancang untuk membantu melihat kecenderungan pilihan setelah lulus berdasarkan jawaban yang kamu berikan. Dari hasil perhitungan, jalur {rekomendasi} muncul sebagai rekomendasi utama. Gunakan hasil ini sebagai salah satu referensi sebelum menentukan langkah selanjutnya."
            ],

            [
                'recommendation_id' => $bekerja->id,
                'type' => 'opening',
                'content' => "Halo, {siswa}. Berdasarkan jawabanmu, terdapat beberapa indikator yang lebih banyak mengarah pada pilihan {rekomendasi}. Rekomendasi ini bukan merupakan keputusan mutlak, melainkan gambaran mengenai pilihan yang saat ini paling sesuai dengan kecenderungan jawabanmu."
            ],

            [
                'recommendation_id' => $bekerja->id,
                'type' => 'opening',
                'content' => "Terima kasih telah meluangkan waktu mengikuti asesmen ini, {siswa}. Hasil yang diperoleh menunjukkan bahwa jawabanmu memiliki hubungan yang cukup kuat dengan indikator yang mendukung jalur {rekomendasi}. Semoga hasil ini dapat menjadi salah satu bahan pertimbangan dalam menyusun rencana setelah lulus."
            ],

            [
                'recommendation_id' => $bekerja->id,
                'type' => 'opening',
                'content' => "Halo, {siswa}. Memasuki dunia kerja merupakan pilihan yang membutuhkan persiapan dan pertimbangan yang matang. Berdasarkan jawaban yang kamu berikan, sistem melihat adanya kecenderungan yang mengarah pada jalur {rekomendasi}. Hasil ini dapat menjadi gambaran awal sebelum kamu mengambil keputusan."
            ],

            [
                'recommendation_id' => $bekerja->id,
                'type' => 'opening',
                'content' => "Halo, {siswa}. Hasil asesmen ini menunjukkan bahwa beberapa jawabanmu memiliki keterkaitan yang lebih kuat dengan indikator yang digunakan untuk merekomendasikan jalur {rekomendasi}. Semoga hasil ini membantumu mengenali salah satu pilihan yang dapat dipersiapkan mulai dari sekarang."
            ],

            [
                'recommendation_id' => $bekerja->id,
                'type' => 'opening',
                'content' => "Halo, {siswa}. Menentukan langkah setelah lulus merupakan proses yang memerlukan berbagai pertimbangan. Berdasarkan hasil yang diperoleh dari asesmen ini, jalur {rekomendasi} menjadi rekomendasi dengan tingkat keyakinan tertinggi. Gunakan hasil ini sebagai bahan diskusi bersama orang tua maupun Guru BK agar keputusan yang diambil semakin matang."
            ],

            // =====================================================
            // OPENING - WIRAUSAHA
            // =====================================================

            [
                'recommendation_id' => $wirausaha->id,
                'type' => 'opening',
                'content' => "Halo, {siswa}. Terima kasih telah mengikuti asesmen ini dengan sungguh-sungguh. Berdasarkan jawaban yang kamu berikan, sistem menunjukkan bahwa jalur {rekomendasi} memiliki tingkat kesesuaian yang paling tinggi. Hasil ini menunjukkan adanya kecenderungan yang mengarah pada pilihan untuk mengembangkan usaha setelah lulus."
            ],

            [
                'recommendation_id' => $wirausaha->id,
                'type' => 'opening',
                'content' => "Halo, {siswa}. Setiap orang memiliki cara yang berbeda dalam mempersiapkan masa depannya. Berdasarkan hasil asesmen ini, jawabanmu lebih banyak selaras dengan indikator yang mendukung jalur {rekomendasi}. Gunakan hasil ini sebagai salah satu bahan pertimbangan sebelum menentukan pilihan yang akan diambil."
            ],

            [
                'recommendation_id' => $wirausaha->id,
                'type' => 'opening',
                'content' => "Terima kasih telah menyelesaikan seluruh asesmen, {siswa}. Dari jawaban yang kamu berikan, sistem menemukan kecenderungan yang lebih dekat dengan jalur {rekomendasi}. Hal ini menunjukkan adanya ketertarikan terhadap beberapa aspek yang berkaitan dengan aktivitas berwirausaha."
            ],

            [
                'recommendation_id' => $wirausaha->id,
                'type' => 'opening',
                'content' => "Halo, {siswa}. Memilih jalur wirausaha merupakan salah satu alternatif yang dapat dipertimbangkan setelah lulus sekolah. Berdasarkan jawabanmu selama asesmen, sistem memberikan rekomendasi {rekomendasi} karena terdapat beberapa indikator yang mendukung pilihan tersebut."
            ],

            [
                'recommendation_id' => $wirausaha->id,
                'type' => 'opening',
                'content' => "Halo, {siswa}. Hasil asesmen ini menunjukkan bahwa jawaban yang kamu berikan memiliki keterkaitan yang cukup kuat dengan indikator yang digunakan untuk merekomendasikan jalur {rekomendasi}. Semoga hasil ini dapat membantumu melihat salah satu peluang yang dapat dipersiapkan sejak sekarang."
            ],

            [
                'recommendation_id' => $wirausaha->id,
                'type' => 'opening',
                'content' => "Halo, {siswa}. Asesmen ini dirancang untuk membantu memahami kecenderungan pilihan setelah lulus berdasarkan jawaban yang kamu berikan. Dari hasil perhitungan, jalur {rekomendasi} menjadi rekomendasi utama. Gunakan hasil ini sebagai salah satu referensi dalam menyusun rencana masa depan."
            ],

            [
                'recommendation_id' => $wirausaha->id,
                'type' => 'opening',
                'content' => "Terima kasih telah meluangkan waktu mengikuti asesmen ini, {siswa}. Berdasarkan keseluruhan jawabanmu, sistem melihat adanya kecenderungan yang mengarah pada jalur {rekomendasi}. Hasil ini dapat menjadi bahan pertimbangan sebelum menentukan langkah yang akan diambil setelah lulus."
            ],

            [
                'recommendation_id' => $wirausaha->id,
                'type' => 'opening',
                'content' => "Halo, {siswa}. Menentukan pilihan setelah lulus merupakan proses yang membutuhkan pertimbangan yang matang. Berdasarkan hasil asesmen, jalur {rekomendasi} muncul sebagai rekomendasi dengan tingkat keyakinan tertinggi. Semoga hasil ini membantumu melihat salah satu pilihan yang sesuai dengan kondisi saat ini."
            ],

            [
                'recommendation_id' => $wirausaha->id,
                'type' => 'opening',
                'content' => "Halo, {siswa}. Jawaban yang kamu berikan selama asesmen menunjukkan adanya beberapa indikator yang lebih dekat dengan jalur {rekomendasi}. Hasil ini bukan merupakan keputusan akhir, tetapi dapat menjadi gambaran awal dalam mempertimbangkan pilihan setelah lulus sekolah."
            ],

            [
                'recommendation_id' => $wirausaha->id,
                'type' => 'opening',
                'content' => "Halo, {siswa}. Setiap keputusan membutuhkan informasi dan pertimbangan yang baik. Berdasarkan hasil asesmen ini, sistem merekomendasikan jalur {rekomendasi} karena memiliki tingkat kesesuaian yang paling tinggi dengan jawaban yang telah kamu berikan. Gunakan hasil ini sebagai salah satu referensi sebelum mengambil keputusan akhir."
            ],

            // =====================================================
            // REFLECTION
            // =====================================================

            [
                'recommendation_id' => null,
                'type' => 'reflection',
                'content' => "Hasil asesmen ini dapat menjadi kesempatan untuk melihat kembali pilihan yang selama ini kamu pertimbangkan. Cobalah renungkan, apakah rekomendasi ini sejalan dengan minat, pengalaman belajar, dan rencana yang selama ini kamu pikirkan. Tidak ada jawaban yang sepenuhnya benar atau salah, karena keputusan terbaik tetap berasal dari pemahamanmu terhadap dirimu sendiri."
            ],

            [
                'recommendation_id' => null,
                'type' => 'reflection',
                'content' => "Setiap orang memiliki proses yang berbeda dalam menentukan langkah setelah lulus. Hasil yang kamu peroleh hari ini bukanlah penentu masa depan, melainkan gambaran berdasarkan jawaban yang kamu berikan. Gunakan kesempatan ini untuk mempertimbangkan kembali pilihan yang menurutmu paling sesuai dengan kondisi dan tujuan yang ingin dicapai."
            ],

            [
                'recommendation_id' => null,
                'type' => 'reflection',
                'content' => "Mungkin hasil ini sesuai dengan apa yang selama ini kamu bayangkan, atau justru memberikan sudut pandang baru. Apa pun hasilnya, luangkan waktu untuk memikirkan kembali alasan di balik pilihan yang ingin kamu ambil. Semakin kamu memahami alasan tersebut, semakin yakin pula kamu dalam menentukan langkah berikutnya."
            ],

            [
                'recommendation_id' => null,
                'type' => 'reflection',
                'content' => "Jawaban yang kamu berikan selama asesmen menggambarkan kondisi dan pertimbanganmu saat ini. Namun, setiap orang terus belajar dan berkembang. Oleh karena itu, gunakan hasil ini sebagai bahan refleksi untuk mengenali pilihan yang paling sesuai dengan dirimu pada tahap kehidupan yang sedang kamu jalani."
            ],

            [
                'recommendation_id' => null,
                'type' => 'reflection',
                'content' => "Menentukan arah setelah lulus sering kali membutuhkan waktu untuk berpikir dengan tenang. Jika masih ada keraguan, itu adalah hal yang wajar. Hasil asesmen ini dapat menjadi salah satu bahan pertimbangan untuk membantu melihat pilihan yang mungkin paling sesuai berdasarkan jawaban yang telah kamu berikan."
            ],

            [
                'recommendation_id' => null,
                'type' => 'reflection',
                'content' => "Selain melihat hasil rekomendasi, cobalah mengingat kembali kegiatan atau pengalaman yang selama ini paling membuatmu bersemangat untuk belajar maupun berkembang. Menghubungkan pengalaman tersebut dengan hasil asesmen dapat membantumu memahami pilihan yang terasa lebih sesuai."
            ],

            [
                'recommendation_id' => null,
                'type' => 'reflection',
                'content' => "Setiap pilihan memiliki kesempatan dan tantangannya masing-masing. Karena itu, penting untuk tidak hanya melihat hasil rekomendasi, tetapi juga mempertimbangkan kesiapan, minat, dukungan dari lingkungan, serta tujuan yang ingin kamu capai di masa mendatang."
            ],

            [
                'recommendation_id' => null,
                'type' => 'reflection',
                'content' => "Asesmen ini disusun untuk membantu memberikan gambaran awal mengenai pilihan setelah lulus. Namun, keputusan terbaik tetap memerlukan pertimbangan yang menyeluruh. Luangkan waktu untuk berdiskusi dengan orang tua, guru, atau pihak yang kamu percaya agar keputusan yang diambil benar-benar sesuai dengan kebutuhanmu."
            ],

            [
                'recommendation_id' => null,
                'type' => 'reflection',
                'content' => "Terkadang seseorang membutuhkan sudut pandang lain untuk melihat pilihan yang tersedia. Hasil asesmen ini dapat menjadi salah satu cara untuk mengenali kecenderungan yang muncul dari jawabanmu. Selanjutnya, kamulah yang menentukan bagaimana hasil tersebut akan dijadikan bahan pertimbangan."
            ],

            [
                'recommendation_id' => null,
                'type' => 'reflection',
                'content' => "Apa pun rekomendasi yang muncul, ingatlah bahwa setiap perjalanan memiliki prosesnya sendiri. Yang terpenting bukan seberapa cepat kamu mengambil keputusan, tetapi seberapa baik keputusan tersebut dipertimbangkan berdasarkan informasi, pengalaman, dan kesiapan yang kamu miliki."
            ],

            // =====================================================
            // STRENGTH
            // =====================================================

            [
                'recommendation_id' => null,
                'type' => 'strength',
                'content' => "Berdasarkan jawaban yang kamu berikan, terlihat adanya beberapa aspek yang dapat menjadi bekal dalam mempersiapkan langkah setelah lulus. Kesiapan tersebut dapat terus dikembangkan melalui pengalaman belajar, kegiatan di sekolah, maupun aktivitas lain yang mendukung tujuanmu."
            ],

            [
                'recommendation_id' => null,
                'type' => 'strength',
                'content' => "Hasil asesmen ini menunjukkan bahwa terdapat beberapa indikator yang saling mendukung sehingga menghasilkan rekomendasi yang kamu peroleh. Hal tersebut menunjukkan adanya dasar yang cukup baik untuk mulai mempersiapkan pilihan setelah lulus sesuai dengan minat dan pertimbangan yang telah kamu tunjukkan."
            ],

            [
                'recommendation_id' => null,
                'type' => 'strength',
                'content' => "Jawabanmu memperlihatkan adanya kemauan untuk mempersiapkan masa depan secara bertahap. Sikap seperti ini merupakan modal yang baik karena setiap keputusan yang dipersiapkan dengan matang biasanya akan lebih mudah dijalani."
            ],

            [
                'recommendation_id' => null,
                'type' => 'strength',
                'content' => "Selama asesmen, terlihat adanya konsistensi pada beberapa jawaban yang berkaitan dengan rencana setelah lulus. Konsistensi tersebut membantu sistem memberikan rekomendasi yang lebih sesuai dengan kecenderungan pilihanmu saat ini."
            ],

            [
                'recommendation_id' => null,
                'type' => 'strength',
                'content' => "Jawaban yang kamu berikan menunjukkan bahwa kamu telah mulai mempertimbangkan pilihan setelah lulus dengan melihat beberapa aspek yang penting, seperti minat, kesiapan, maupun kondisi yang mendukung. Cara mempertimbangkan beberapa aspek sekaligus merupakan langkah yang baik dalam proses pengambilan keputusan."
            ],

            [
                'recommendation_id' => null,
                'type' => 'strength',
                'content' => "Terlihat bahwa kamu telah memberikan perhatian terhadap beberapa hal yang berkaitan dengan rencana masa depan. Semakin banyak informasi yang kamu miliki mengenai pilihan yang tersedia, semakin mudah pula kamu menentukan langkah yang sesuai dengan kebutuhanmu."
            ],

            [
                'recommendation_id' => null,
                'type' => 'strength',
                'content' => "Hasil asesmen ini menunjukkan adanya kecenderungan yang cukup jelas pada beberapa indikator yang digunakan dalam proses penilaian. Hal tersebut membantu sistem menghasilkan rekomendasi yang memiliki tingkat keyakinan lebih tinggi dibandingkan alternatif lainnya."
            ],

            [
                'recommendation_id' => null,
                'type' => 'strength',
                'content' => "Jawabanmu menunjukkan bahwa kamu telah mulai memikirkan langkah setelah menyelesaikan pendidikan di sekolah. Kesadaran untuk mulai merencanakan masa depan sejak sekarang merupakan hal yang dapat membantu proses pengambilan keputusan menjadi lebih terarah."
            ],

            [
                'recommendation_id' => null,
                'type' => 'strength',
                'content' => "Setiap siswa memiliki pertimbangan yang berbeda dalam menentukan masa depan. Dari jawaban yang kamu berikan, terlihat adanya beberapa indikator yang saling mendukung sehingga sistem dapat memberikan rekomendasi yang sesuai dengan kecenderungan pilihanmu."
            ],

            [
                'recommendation_id' => null,
                'type' => 'strength',
                'content' => "Hasil yang kamu peroleh hari ini menunjukkan bahwa beberapa jawabanmu memiliki keterkaitan yang cukup kuat dengan rekomendasi yang diberikan. Hal ini dapat menjadi salah satu dasar untuk mulai menyusun rencana yang lebih terarah sesuai dengan pilihan yang ingin kamu capai."
            ],

            // =====================================================
            // CHALLENGE
            // =====================================================

            [
                'recommendation_id' => null,
                'type' => 'challenge',
                'content' => "Apa pun pilihan yang nantinya kamu ambil, setiap jalur memiliki proses belajar dan penyesuaiannya masing-masing. Oleh karena itu, penting untuk terus menambah informasi serta mempersiapkan diri agar kamu dapat menghadapi setiap tahap dengan lebih percaya diri."
            ],

            [
                'recommendation_id' => null,
                'type' => 'challenge',
                'content' => "Hasil asesmen ini menunjukkan salah satu kecenderungan pilihan berdasarkan jawabanmu saat ini. Namun, sebelum mengambil keputusan, pastikan kamu juga mempertimbangkan kesiapan diri, dukungan dari lingkungan, serta peluang yang tersedia agar keputusan yang diambil semakin matang."
            ],

            [
                'recommendation_id' => null,
                'type' => 'challenge',
                'content' => "Perjalanan setelah lulus tentu akan menghadirkan berbagai pengalaman baru. Karena itu, tetaplah terbuka untuk belajar, bertanya, dan mencari informasi agar setiap keputusan yang diambil didasarkan pada pertimbangan yang matang, bukan hanya mengikuti keadaan."
            ],

            [
                'recommendation_id' => null,
                'type' => 'challenge',
                'content' => "Terkadang pilihan yang terlihat sesuai tetap membutuhkan usaha untuk dijalani dengan baik. Oleh sebab itu, penting untuk terus mengembangkan kemampuan, memperluas wawasan, dan mempersiapkan diri menghadapi perubahan yang mungkin terjadi di masa depan."
            ],

            [
                'recommendation_id' => null,
                'type' => 'challenge',
                'content' => "Setiap pilihan memiliki tanggung jawab yang berbeda. Semakin baik kamu memahami apa yang akan dihadapi setelah lulus, semakin mudah pula kamu menyiapkan langkah yang sesuai dengan tujuan yang ingin dicapai."
            ],

            [
                'recommendation_id' => null,
                'type' => 'challenge',
                'content' => "Tidak semua rencana dapat berjalan persis seperti yang diharapkan. Oleh karena itu, tetaplah memiliki beberapa alternatif pilihan sehingga apabila kondisi berubah, kamu tetap memiliki arah yang jelas untuk melanjutkan langkah berikutnya."
            ],

            [
                'recommendation_id' => null,
                'type' => 'challenge',
                'content' => "Selain mempertimbangkan hasil asesmen ini, ada baiknya kamu juga mencari informasi dari berbagai sumber mengenai jalur yang ingin dipilih. Semakin banyak informasi yang diperoleh, semakin yakin pula kamu dalam mengambil keputusan."
            ],

            [
                'recommendation_id' => null,
                'type' => 'challenge',
                'content' => "Keputusan setelah lulus bukan hanya tentang memilih tujuan, tetapi juga tentang kesiapan menjalani prosesnya. Oleh karena itu, mulailah mempersiapkan diri secara bertahap sesuai dengan pilihan yang ingin kamu capai."
            ],

            [
                'recommendation_id' => null,
                'type' => 'challenge',
                'content' => "Setiap orang memiliki kondisi dan kesempatan yang berbeda. Karena itu, jangan membandingkan keputusanmu dengan perjalanan orang lain. Fokuslah pada pilihan yang paling sesuai dengan hasil pertimbangan dan kondisi yang kamu miliki saat ini."
            ],

            [
                'recommendation_id' => null,
                'type' => 'challenge',
                'content' => "Hasil rekomendasi ini akan menjadi lebih bermanfaat apabila disertai dengan usaha untuk terus belajar dan mempersiapkan diri. Semakin baik persiapan yang dilakukan, semakin besar pula peluangmu menjalani pilihan tersebut dengan lebih mantap."
            ],

            // =====================================================
            // FUTURE - KULIAH
            // =====================================================

            [
                'recommendation_id' => $kuliah->id,
                'type' => 'future',
                'content' => "Jika kamu ingin mempersiapkan diri menuju pendidikan tinggi, mulailah mencari informasi mengenai jurusan yang sesuai dengan ketertarikanmu. Pelajari mata kuliah yang dipelajari, prospek lulusannya, serta keterampilan yang akan dikembangkan agar pilihanmu benar-benar sesuai dengan tujuan yang ingin dicapai."
            ],

            [
                'recommendation_id' => $kuliah->id,
                'type' => 'future',
                'content' => "Luangkan waktu untuk mengenal berbagai perguruan tinggi yang memiliki program studi sesuai dengan minatmu. Perhatikan persyaratan masuk, biaya pendidikan, jalur seleksi, hingga peluang beasiswa sehingga kamu dapat menyusun persiapan sejak lebih awal."
            ],

            [
                'recommendation_id' => $kuliah->id,
                'type' => 'future',
                'content' => "Mulailah meningkatkan kebiasaan belajar secara bertahap. Tidak perlu langsung sempurna, tetapi membiasakan diri memahami materi secara mandiri akan menjadi bekal yang sangat bermanfaat ketika memasuki dunia perkuliahan."
            ],

            [
                'recommendation_id' => $kuliah->id,
                'type' => 'future',
                'content' => "Apabila kamu telah memiliki jurusan yang diminati, cobalah berbicara dengan guru, alumni, atau mahasiswa yang sedang menempuh jurusan tersebut. Pengalaman mereka dapat membantumu memperoleh gambaran yang lebih nyata mengenai dunia perkuliahan."
            ],

            [
                'recommendation_id' => $kuliah->id,
                'type' => 'future',
                'content' => "Selain mempersiapkan diri secara akademik, mulailah mencari informasi mengenai berbagai peluang beasiswa maupun bantuan pendidikan. Persiapan yang dilakukan lebih awal akan membuka lebih banyak kesempatan di masa mendatang."
            ],

            [
                'recommendation_id' => $kuliah->id,
                'type' => 'future',
                'content' => "Gunakan waktu selama masih berada di sekolah untuk memperkuat kemampuan yang berhubungan dengan jurusan yang ingin dipilih. Langkah kecil yang dilakukan sekarang dapat menjadi bekal ketika menghadapi proses seleksi maupun kegiatan belajar di perguruan tinggi."
            ],

            [
                'recommendation_id' => $kuliah->id,
                'type' => 'future',
                'content' => "Cobalah membuat daftar beberapa pilihan jurusan dan perguruan tinggi yang menurutmu sesuai. Dengan memiliki lebih dari satu alternatif, kamu dapat menyusun rencana yang lebih fleksibel apabila terdapat perubahan kondisi di kemudian hari."
            ],

            [
                'recommendation_id' => $kuliah->id,
                'type' => 'future',
                'content' => "Jangan ragu memanfaatkan layanan bimbingan dari guru BK untuk mendiskusikan pilihan jurusan maupun kampus. Diskusi tersebut dapat membantumu melihat berbagai pertimbangan yang mungkin belum terpikirkan sebelumnya."
            ],

            [
                'recommendation_id' => $kuliah->id,
                'type' => 'future',
                'content' => "Persiapkan diri menghadapi berbagai jalur masuk perguruan tinggi dengan memahami jadwal seleksi, materi yang diujikan, serta dokumen yang perlu disiapkan. Semakin awal kamu merencanakannya, semakin tenang pula proses yang akan dijalani."
            ],

            [
                'recommendation_id' => $kuliah->id,
                'type' => 'future',
                'content' => "Teruslah mengevaluasi pilihanmu seiring bertambahnya informasi dan pengalaman yang kamu peroleh. Tujuan utama bukan sekadar masuk ke perguruan tinggi, tetapi memilih lingkungan belajar yang benar-benar mendukung perkembangan dirimu."
            ],

            // =====================================================
            // FUTURE - BEKERJA
            // =====================================================

            [
                'recommendation_id' => $bekerja->id,
                'type' => 'future',
                'content' => "Apabila kamu berencana langsung bekerja setelah lulus, mulailah mengenali bidang pekerjaan yang sesuai dengan kompetensi yang telah kamu pelajari di sekolah. Semakin baik kamu memahami kebutuhan dunia kerja, semakin mudah pula menentukan tujuan yang ingin dicapai."
            ],

            [
                'recommendation_id' => $bekerja->id,
                'type' => 'future',
                'content' => "Mulailah menyusun Curriculum Vitae (CV) yang berisi pengalaman belajar, kegiatan sekolah, praktik kerja, maupun kemampuan yang kamu miliki. Dokumen sederhana ini akan sangat membantu ketika kamu mulai melamar pekerjaan."
            ],

            [
                'recommendation_id' => $bekerja->id,
                'type' => 'future',
                'content' => "Manfaatkan pengalaman praktik kerja, kegiatan organisasi, maupun proyek yang pernah kamu ikuti sebagai bekal untuk mengenal budaya kerja. Pengalaman tersebut dapat menjadi nilai tambah ketika memasuki dunia kerja."
            ],

            [
                'recommendation_id' => $bekerja->id,
                'type' => 'future',
                'content' => "Cobalah mulai mencari informasi mengenai perusahaan atau bidang industri yang sesuai dengan minatmu. Mengenal lingkungan kerja sejak awal akan membantumu memiliki gambaran yang lebih jelas mengenai pekerjaan yang ingin dituju."
            ],

            [
                'recommendation_id' => $bekerja->id,
                'type' => 'future',
                'content' => "Selain kemampuan teknis, teruslah melatih kemampuan berkomunikasi, bekerja sama, dan bertanggung jawab dalam setiap kesempatan. Kemampuan tersebut menjadi bekal yang penting ketika bekerja di lingkungan profesional."
            ],

            [
                'recommendation_id' => $bekerja->id,
                'type' => 'future',
                'content' => "Mulailah membiasakan diri mencari informasi lowongan pekerjaan dari sumber yang terpercaya. Dengan memahami persyaratan yang sering diminta perusahaan, kamu dapat mempersiapkan diri dengan lebih baik sebelum melamar."
            ],

            [
                'recommendation_id' => $bekerja->id,
                'type' => 'future',
                'content' => "Tidak ada salahnya mulai berlatih menghadapi proses wawancara kerja. Kamu dapat meminta bantuan guru, teman, atau keluarga untuk melakukan simulasi sederhana agar lebih percaya diri ketika kesempatan itu datang."
            ],

            [
                'recommendation_id' => $bekerja->id,
                'type' => 'future',
                'content' => "Jika masih memiliki waktu sebelum lulus, manfaatkan kesempatan tersebut untuk meningkatkan kemampuan yang berhubungan dengan bidang pekerjaan yang kamu minati. Pengetahuan dan keterampilan yang terus berkembang akan menjadi bekal yang berharga."
            ],

            [
                'recommendation_id' => $bekerja->id,
                'type' => 'future',
                'content' => "Bangun kebiasaan untuk datang tepat waktu, menyelesaikan tugas dengan baik, dan menjaga komunikasi yang positif dengan orang lain. Kebiasaan-kebiasaan sederhana tersebut akan sangat bermanfaat ketika memasuki dunia kerja."
            ],

            [
                'recommendation_id' => $bekerja->id,
                'type' => 'future',
                'content' => "Tetaplah terbuka terhadap berbagai kesempatan belajar meskipun nantinya kamu memilih langsung bekerja. Dunia kerja terus berkembang, sehingga kemauan untuk belajar dan meningkatkan kemampuan akan menjadi bekal yang penting dalam perjalanan kariermu."
            ],

            // =====================================================
            // FUTURE - WIRAUSAHA
            // =====================================================

            [
                'recommendation_id' => $wirausaha->id,
                'type' => 'future',
                'content' => "Apabila kamu tertarik menempuh jalur wirausaha, mulailah dengan mengamati kebutuhan di lingkungan sekitarmu. Dari pengamatan sederhana tersebut, kamu dapat belajar mengenali peluang yang mungkin dapat dikembangkan menjadi sebuah usaha."
            ],

            [
                'recommendation_id' => $wirausaha->id,
                'type' => 'future',
                'content' => "Tidak perlu langsung memulai usaha dalam skala besar. Cobalah menyusun ide usaha yang sederhana terlebih dahulu, kemudian pelajari bagaimana cara menjalankannya secara bertahap agar kamu memperoleh pengalaman sebelum mengambil langkah yang lebih besar."
            ],

            [
                'recommendation_id' => $wirausaha->id,
                'type' => 'future',
                'content' => "Apabila di lingkungan keluargamu sudah terdapat usaha, manfaatkan kesempatan tersebut untuk belajar mengenai proses menjalankan usaha sehari-hari. Pengalaman langsung sering kali memberikan pemahaman yang tidak selalu diperoleh dari teori."
            ],

            [
                'recommendation_id' => $wirausaha->id,
                'type' => 'future',
                'content' => "Mulailah mempelajari dasar-dasar pengelolaan keuangan sederhana, seperti mencatat pemasukan, pengeluaran, dan menghitung keuntungan. Kebiasaan tersebut akan sangat membantu apabila suatu saat kamu memutuskan untuk menjalankan usaha sendiri."
            ],

            [
                'recommendation_id' => $wirausaha->id,
                'type' => 'future',
                'content' => "Gunakan pengalaman yang kamu peroleh melalui kegiatan pembelajaran maupun praktik di sekolah sebagai kesempatan untuk melatih kemampuan merencanakan dan mengelola sebuah kegiatan. Pengalaman tersebut dapat menjadi bekal ketika mengembangkan usaha di masa depan."
            ],

            [
                'recommendation_id' => $wirausaha->id,
                'type' => 'future',
                'content' => "Luangkan waktu untuk mencari informasi mengenai pelaku usaha yang bergerak pada bidang yang kamu minati. Dari pengalaman mereka, kamu dapat mempelajari bagaimana menghadapi tantangan, mengambil keputusan, dan mengembangkan usaha secara bertahap."
            ],

            [
                'recommendation_id' => $wirausaha->id,
                'type' => 'future',
                'content' => "Sebelum memulai usaha, biasakan membuat perencanaan sederhana mengenai produk atau jasa yang ingin ditawarkan, siapa calon pelanggan, dan bagaimana cara memperkenalkannya. Perencanaan yang baik akan membantu setiap langkah menjadi lebih terarah."
            ],

            [
                'recommendation_id' => $wirausaha->id,
                'type' => 'future',
                'content' => "Setiap usaha memiliki peluang sekaligus tantangan. Oleh karena itu, teruslah belajar mengenali berbagai kemungkinan yang dapat muncul sehingga setiap keputusan dapat diambil dengan pertimbangan yang lebih matang."
            ],

            [
                'recommendation_id' => $wirausaha->id,
                'type' => 'future',
                'content' => "Jangan ragu mengikuti pelatihan, seminar, atau kegiatan kewirausahaan yang tersedia di sekolah maupun di lingkungan sekitar. Pengalaman tersebut dapat menambah wawasan sekaligus memperluas pengetahuan mengenai dunia usaha."
            ],

            [
                'recommendation_id' => $wirausaha->id,
                'type' => 'future',
                'content' => "Ingatlah bahwa membangun usaha merupakan proses yang memerlukan pembelajaran secara bertahap. Teruslah mengevaluasi setiap pengalaman yang kamu peroleh, karena setiap langkah kecil dapat menjadi bekal untuk mengembangkan usaha yang lebih baik di masa mendatang."
            ],

            // =====================================================
            // MOTIVATION
            // =====================================================

            [
                'recommendation_id' => null,
                'type' => 'motivation',
                'content' => "Tidak apa-apa apabila hari ini kamu belum memiliki semua jawabannya. Menentukan langkah setelah lulus merupakan proses yang membutuhkan waktu, pertimbangan, dan keberanian untuk terus belajar. Yang terpenting adalah tetap membuka diri terhadap informasi baru dan berani mempersiapkan pilihan yang menurutmu paling sesuai."
            ],

            [
                'recommendation_id' => null,
                'type' => 'motivation',
                'content' => "Hasil asesmen ini bukan tentang siapa yang paling hebat atau siapa yang paling siap. Setiap orang memiliki perjalanan yang berbeda. Selama kamu terus belajar, mencari pengalaman, dan mau berkembang, setiap langkah yang kamu ambil akan menjadi bagian dari proses menuju masa depan yang kamu inginkan."
            ],

            [
                'recommendation_id' => null,
                'type' => 'motivation',
                'content' => "Tidak semua keputusan harus diambil dengan terburu-buru. Memberikan waktu untuk memahami pilihan yang tersedia merupakan bagian dari proses mengambil keputusan yang baik. Teruslah mencari informasi, berdiskusi dengan orang-orang yang kamu percaya, dan siapkan dirimu secara bertahap."
            ],

            [
                'recommendation_id' => null,
                'type' => 'motivation',
                'content' => "Masa depan tidak ditentukan hanya oleh satu keputusan yang diambil hari ini, tetapi juga oleh usaha yang terus kamu lakukan setelahnya. Tetaplah menjaga semangat belajar, mengembangkan kemampuan, dan memanfaatkan setiap kesempatan yang datang sebagai pengalaman yang berharga."
            ],

            [
                'recommendation_id' => null,
                'type' => 'motivation',
                'content' => "Apapun pilihan yang nantinya kamu ambil, setiap pengalaman akan memberikan pelajaran yang berharga. Jangan takut untuk terus mencoba, mengevaluasi, dan memperbaiki diri. Proses berkembang berlangsung sedikit demi sedikit, bukan dalam satu langkah besar sekaligus."
            ],

            [
                'recommendation_id' => null,
                'type' => 'motivation',
                'content' => "Ingatlah bahwa setiap orang memiliki titik awal, kesempatan, dan tantangan yang berbeda. Oleh karena itu, fokuslah pada perkembangan dirimu sendiri. Langkah kecil yang dilakukan secara konsisten sering kali memberikan hasil yang lebih berarti dibandingkan perubahan besar yang hanya dilakukan sesaat."
            ],

            [
                'recommendation_id' => null,
                'type' => 'motivation',
                'content' => "Jangan merasa harus segera mengetahui seluruh rencana masa depanmu. Yang lebih penting adalah terus mempersiapkan diri, menambah pengalaman, dan belajar dari setiap kesempatan yang kamu miliki. Seiring waktu, keputusan yang tepat akan menjadi lebih mudah untuk ditentukan."
            ],

            [
                'recommendation_id' => null,
                'type' => 'motivation',
                'content' => "Keberhasilan bukan hanya tentang tujuan yang ingin dicapai, tetapi juga tentang kemauan untuk terus belajar selama proses menjalaninya. Teruslah membangun kebiasaan yang baik, karena kebiasaan tersebut akan menjadi bekal dalam setiap pilihan yang kamu ambil."
            ],

            [
                'recommendation_id' => null,
                'type' => 'motivation',
                'content' => "Tidak ada hasil asesmen yang dapat menggambarkan seluruh potensi seseorang. Hasil ini hanyalah salah satu sumber informasi yang dapat membantumu memahami pilihan yang tersedia. Keputusan akhir tetap berada di tanganmu, didukung oleh usaha, pengalaman, dan pembelajaran yang terus berkembang."
            ],

            [
                'recommendation_id' => null,
                'type' => 'motivation',
                'content' => "Teruslah melihat setiap pengalaman sebagai kesempatan untuk belajar. Baik melalui pendidikan, pekerjaan, maupun kegiatan lainnya, setiap proses yang kamu jalani akan membentuk kemampuan dan pemahaman baru yang bermanfaat untuk perjalananmu di masa depan."
            ],

            // =====================================================
            // MOTIVATION
            // =====================================================

            [
                'recommendation_id' => null,
                'type' => 'motivation',
                'content' => "Tidak apa-apa apabila hari ini kamu belum memiliki semua jawabannya. Menentukan langkah setelah lulus merupakan proses yang membutuhkan waktu, pertimbangan, dan keberanian untuk terus belajar. Yang terpenting adalah tetap membuka diri terhadap informasi baru dan berani mempersiapkan pilihan yang menurutmu paling sesuai."
            ],

            [
                'recommendation_id' => null,
                'type' => 'motivation',
                'content' => "Hasil asesmen ini bukan tentang siapa yang paling hebat atau siapa yang paling siap. Setiap orang memiliki perjalanan yang berbeda. Selama kamu terus belajar, mencari pengalaman, dan mau berkembang, setiap langkah yang kamu ambil akan menjadi bagian dari proses menuju masa depan yang kamu inginkan."
            ],

            [
                'recommendation_id' => null,
                'type' => 'motivation',
                'content' => "Tidak semua keputusan harus diambil dengan terburu-buru. Memberikan waktu untuk memahami pilihan yang tersedia merupakan bagian dari proses mengambil keputusan yang baik. Teruslah mencari informasi, berdiskusi dengan orang-orang yang kamu percaya, dan siapkan dirimu secara bertahap."
            ],

            [
                'recommendation_id' => null,
                'type' => 'motivation',
                'content' => "Masa depan tidak ditentukan hanya oleh satu keputusan yang diambil hari ini, tetapi juga oleh usaha yang terus kamu lakukan setelahnya. Tetaplah menjaga semangat belajar, mengembangkan kemampuan, dan memanfaatkan setiap kesempatan yang datang sebagai pengalaman yang berharga."
            ],

            [
                'recommendation_id' => null,
                'type' => 'motivation',
                'content' => "Apapun pilihan yang nantinya kamu ambil, setiap pengalaman akan memberikan pelajaran yang berharga. Jangan takut untuk terus mencoba, mengevaluasi, dan memperbaiki diri. Proses berkembang berlangsung sedikit demi sedikit, bukan dalam satu langkah besar sekaligus."
            ],

            [
                'recommendation_id' => null,
                'type' => 'motivation',
                'content' => "Ingatlah bahwa setiap orang memiliki titik awal, kesempatan, dan tantangan yang berbeda. Oleh karena itu, fokuslah pada perkembangan dirimu sendiri. Langkah kecil yang dilakukan secara konsisten sering kali memberikan hasil yang lebih berarti dibandingkan perubahan besar yang hanya dilakukan sesaat."
            ],

            [
                'recommendation_id' => null,
                'type' => 'motivation',
                'content' => "Jangan merasa harus segera mengetahui seluruh rencana masa depanmu. Yang lebih penting adalah terus mempersiapkan diri, menambah pengalaman, dan belajar dari setiap kesempatan yang kamu miliki. Seiring waktu, keputusan yang tepat akan menjadi lebih mudah untuk ditentukan."
            ],

            [
                'recommendation_id' => null,
                'type' => 'motivation',
                'content' => "Keberhasilan bukan hanya tentang tujuan yang ingin dicapai, tetapi juga tentang kemauan untuk terus belajar selama proses menjalaninya. Teruslah membangun kebiasaan yang baik, karena kebiasaan tersebut akan menjadi bekal dalam setiap pilihan yang kamu ambil."
            ],

            [
                'recommendation_id' => null,
                'type' => 'motivation',
                'content' => "Tidak ada hasil asesmen yang dapat menggambarkan seluruh potensi seseorang. Hasil ini hanyalah salah satu sumber informasi yang dapat membantumu memahami pilihan yang tersedia. Keputusan akhir tetap berada di tanganmu, didukung oleh usaha, pengalaman, dan pembelajaran yang terus berkembang."
            ],

            [
                'recommendation_id' => null,
                'type' => 'motivation',
                'content' => "Teruslah melihat setiap pengalaman sebagai kesempatan untuk belajar. Baik melalui pendidikan, pekerjaan, maupun kegiatan lainnya, setiap proses yang kamu jalani akan membentuk kemampuan dan pemahaman baru yang bermanfaat untuk perjalananmu di masa depan."
            ],
        ];

        foreach ($templates as $template) {
            NarrativeTemplate::create($template);
        }
    }
}