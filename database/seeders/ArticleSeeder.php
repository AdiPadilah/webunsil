<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            static::civilNationalExpo2027ArticleData(),
            static::kknPeluncuran2026ArticleData(),
            static::amiLpmppArticleData(),
            static::seminarJepang2026ArticleData(),
            [
                'title' => 'Workshop Penguatan Kurikulum Teknik Sipil Berbasis Outcome-Based Education (OBE)',
                'slug' => 'workshop-penguatan-kurikulum-obe-2026',
                'category' => 'Agenda',
                'thumbnail' => 'images/workshop-obe.jpg',
                'excerpt' => 'Narasumber: Dr. Eng. Ir. Halwan Alfisa Saifullah, ST., MT., IPU. (UNS) · Jumat, 27 Nov 2026, pukul 08.00 WIB · Kampus 2 Universitas Siliwangi.',
                'content' => '<p>Program Studi S-1 Teknik Sipil Fakultas Teknik Universitas Siliwangi menyelenggarakan Workshop Penguatan Kurikulum Berbasis Outcome-Based Education (OBE) guna meningkatkan kualitas pembelajaran serta menyelaraskan Capaian Pembelajaran Lulusan (CPL) dengan standar akreditasi internasional IABEE.</p><p><strong>Narasumber:</strong> Dr. Eng. Ir. Halwan Alfisa Saifullah, ST., MT., IPU. (Universitas Sebelas Maret)<br><strong>Waktu:</strong> Jumat, 27 November 2026, pukul 08.00 WIB s.d. Selesai<br><strong>Lokasi:</strong> Kampus 2 Universitas Siliwangi Mugarsari</p>',
                'published_at' => Carbon::parse('2026-11-27 08:00:00'),
                'is_published' => true,
            ],
            [
                'title' => 'Dosen Teknik Sipil UNSIL Diundang sebagai Penguji Eksternal Seminar Hasil Disertasi di Pascasarjana FT UNS',
                'slug' => 'dosen-penguji-eksternal-seminar-hasil-disertasi-uns-2026',
                'category' => 'Berita',
                'thumbnail' => 'images/seminar-hasil-uns/foto-2.jpg',
                'excerpt' => 'Pengakuan kompetensi keilmuan dosen UNSIL di tingkat nasional melalui peran sebagai penguji eksternal dalam sidang seminar hasil disertasi Program Doktor Teknik Sipil FT UNS, Surakarta.',
                'content' => '<p>Ketua Program Studi S-1 Teknik Sipil Fakultas Teknik Universitas Siliwangi (UNSIL), <strong>Andhy Romdani, S.T., M.Eng., Ph.D.</strong>, mendapat kepercayaan untuk tampil sebagai <strong>Penguji Eksternal</strong> dalam kegiatan <em>Seminar Hasil Disertasi</em> yang diselenggarakan oleh <strong>Program Studi Pascasarjana Teknik Sipil, Fakultas Teknik, Universitas Sebelas Maret (UNS), Surakarta</strong>, pada Rabu (29/10/2026).</p><p>Seminar Hasil merupakan tahapan krusial dalam proses penyelesaian Program Doktor (S-3), di mana kandidat doktor mempresentasikan hasil penelitian disertasinya di hadapan dewan penguji. Pada kesempatan istimewa ini, disertasi tersebut dipresentasikan oleh <strong>Sri Wanto, S.T., M.T.</strong>, yang juga merupakan dosen di Program Studi Teknik Sipil FT UNSIL yang tengah menempuh studi doktoral di UNS.</p><p>Disertasi yang diseminarkan berjudul <em>"Optimasi Kekuatan Mekanik dan Peningkatan Ketahanan Paparan Cuaca Sambungan Ethylene Propylene Diene Monomer (EPDM) untuk Peningkatan Performa Sambungan Ekspansi Jembatan Kareta"</em>. Penelitian ini berfokus pada inovasi material rekayasa jembatan dan optimasi performa sambungan ekspansi yang sangat aplikatif untuk menunjang keandalan infrastruktur jembatan nasional.</p><p>Keterlibatan pimpinan prodi dan dosen UNSIL dalam sidang doktoral di UNS mencerminkan pengakuan atas kompetensi keilmuan, kepakaran rekayasa, dan rekam jejak riset sivitas akademika Program Studi Teknik Sipil FT UNSIL di tingkat nasional. Hal ini sekaligus mempererat jalinan kolaborasi riset dan akademik antara FT UNSIL dan FT UNS.</p><p>Kegiatan seminar berlangsung secara khidmat di ruang sidang Program Studi Pascasarjana Teknik Sipil FT UNS dan berjalan dengan sukses. Seluruh tim penguji memberikan masukan konstruktif guna penyempurnaan naskah disertasi sebelum melangkah ke tahapan ujian terbuka/promosi doktor.</p><div class="mt-10 pt-8 border-t border-slate-200"><div class="mb-5"><h3 class="text-lg sm:text-xl font-bold text-slate-900 font-heading flex items-center gap-2"><i class="fa-solid fa-images text-blue-600"></i> Dokumentasi Kegiatan</h3><p class="text-xs text-slate-500 mt-1">Rangkaian dokumentasi foto Seminar Hasil Disertasi di FT UNS, 29 Oktober 2026:</p></div><div class="grid grid-cols-1 sm:grid-cols-2 gap-4"><div class="group rounded-xl overflow-hidden border border-slate-200 bg-white shadow-sm hover:shadow-md transition"><div class="aspect-[4/3] overflow-hidden bg-slate-100"><img src="/images/seminar-hasil-uns/foto-1.jpg" alt="Dokumentasi Seminar Hasil Disertasi di FT UNS" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"></div></div><div class="group rounded-xl overflow-hidden border border-slate-200 bg-white shadow-sm hover:shadow-md transition"><div class="aspect-[4/3] overflow-hidden bg-slate-100"><img src="/images/seminar-hasil-uns/foto-2.jpg" alt="Dokumentasi Seminar Hasil Disertasi di FT UNS" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"></div></div><div class="group rounded-xl overflow-hidden border border-slate-200 bg-white shadow-sm hover:shadow-md transition"><div class="aspect-[4/3] overflow-hidden bg-slate-100"><img src="/images/seminar-hasil-uns/foto-3.jpg" alt="Dokumentasi Seminar Hasil Disertasi di FT UNS" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"></div></div><div class="group rounded-xl overflow-hidden border border-slate-200 bg-white shadow-sm hover:shadow-md transition"><div class="aspect-[4/3] overflow-hidden bg-slate-100"><img src="/images/seminar-hasil-uns/foto-4.jpg" alt="Dokumentasi Seminar Hasil Disertasi di FT UNS" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"></div></div></div></div>',
                'published_at' => Carbon::parse('2026-10-29 09:00:00'),
                'is_published' => true,
            ],
            [
                'title' => 'Himpunan Mahasiswa Sipil Universitas Siliwangi Perluas Wawasan Keteknikan melalui Kunjungan Ilmiah ke Bendungan Leuwikeris',
                'slug' => 'kunjungan-ilmiah-bendungan-leuwikeris',
                'category' => 'Berita',
                'thumbnail' => 'images/unsil-kunjungan-leuwikeris.jpeg',
                'excerpt' => 'Rombongan HMS dan dosen Teknik Sipil UNSIL meninjau langsung struktur bendungan, instrumen rembesan, dan sistem pemantauan di Bendungan Leuwikeris bersama tim UPB.',
                'content' => '<p>Ratusan mahasiswa Himpunan Mahasiswa Sipil (HMS) bersama dosen Teknik Sipil UNSIL melaksanakan kunjungan ilmiah ke Proyek Strategis Nasional Bendungan Leuwikeris, Tasikmalaya-Ciamis, untuk mempelajari struktur bendungan urugan batu, terowongan pengelak, dan pelimpah beton bertulang secara langsung di lapangan.</p>',
                'published_at' => Carbon::parse('2026-10-23 09:00:00'),
                'is_published' => true,
            ],
            [
                'title' => 'Seminar Nasional SCIENCE 2026 Himpunan Mahasiswa Sipil UNSIL Angkat Strategi Pembangunan Jalan Tol Berkelanjutan',
                'slug' => 'seminar-nasional-science-2026-jalan-tol-berkelanjutan',
                'category' => 'Berita',
                'thumbnail' => 'images/unsil-seminar-jalan-tol.jpeg',
                'excerpt' => 'Himpunan Mahasiswa Sipil (HMS) FT UNSIL menggelar Seminar Nasional SCIENCE 2026 bertema Sustainable Strategies for Toll Road Construction and Planning bersama PT Adhi Karya (Persero) Tbk.',
                'content' => '<p>Dilansir dari unsil.ac.id (20/10/2026), Himpunan Mahasiswa Sipil (HMS) Fakultas Teknik Universitas Siliwangi menggelar Seminar Nasional SCIENCE 2026 bertema <strong>“Sustainable Strategies for Toll Road Construction and Planning”</strong> di Auditorium Rektorat UNSIL.</p><p>Kegiatan ini dihadiri Wakil Dekan I Dr. Ir. Yusep Ramdani, S.T., M.T., Ketua Program Studi Teknik Sipil Andhy Romdani, S.T., M.Eng., Ph.D., dan menghadirkan narasumber Ir. Darmawan Adi Susanto, S.T., M.T., IPU, ASEAN Eng. dari PT Adhi Karya (Persero) Tbk.</p><p><a href="https://unsil.ac.id/2026/10/20/seminar-nasional-science-2026-himpunan-mahasiswa-sipil-unsil-angkat-strategi-pembangunan-jalan-tol-berkelanjutan/" target="_blank" rel="noopener noreferrer" class="text-[#0070BA] font-semibold hover:underline">Sumber: Website Resmi UNSIL (unsil.ac.id) &rarr;</a></p>',
                'published_at' => Carbon::parse('2026-10-20 08:30:00'),
                'is_published' => true,
            ],
            [
                'title' => 'Babak Final National Bridge Design Competition dalam Ajang Bergengsi SCIENCE 2026',
                'slug' => 'kompetisi-jembatan-nasional-science-2026',
                'category' => 'Berita',
                'thumbnail' => 'images/unsil-final-bridge-competition.jpeg',
                'excerpt' => 'Himpunan Mahasiswa Sipil (HMS) FT UNSIL menyelenggarakan babak final National Bridge Design Competition SCIENCE 2026 di Aula Gedung Teknik Sipil UNSIL.',
                'content' => '<p>Dilansir dari unsil.ac.id (20/10/2026), Himpunan Mahasiswa Sipil (HMS) FT UNSIL menyelenggarakan babak final <strong>National Bridge Design Competition</strong> dalam ajang SCIENCE 2026 di Aula Gedung Teknik Sipil UNSIL, Senin (19/10/2026).</p><p>Kompetisi yang dihadiri Ketua Program Studi Andhy Romdani, Ph.D. dan tiga dosen juri Teknik Sipil UNSIL ini mempertemukan finalis dari Universitas Diponegoro (Tim Joetata &amp; Tim Circle Zenith) serta Universitas Tidar (Tim Eljatar Closingan).</p><p><a href="https://unsil.ac.id/2026/10/20/himpunan-mahasiswa-sipil-ft-unsil-selenggarakan-babak-final-national-bridge-design-competition-dalam-ajang-bergengsi-science-2026/" target="_blank" rel="noopener noreferrer" class="text-[#0070BA] font-semibold hover:underline">Sumber: Website Resmi UNSIL (unsil.ac.id) &rarr;</a></p>',
                'published_at' => Carbon::parse('2026-10-20 08:00:00'),
                'is_published' => true,
            ],
            [
                'title' => 'Seminar Internasional "Bridging Futures: Indonesia - Taiwan Academic Collaboration" di FT UNSIL',
                'slug' => 'seminar-internasional-indonesia-taiwan-2026',
                'category' => 'Agenda',
                'thumbnail' => 'images/seminar-taiwan-auditorium-group.jpg',
                'excerpt' => 'Teknik Sipil Unsil Buka Peluang Kerja Sama Beasiswa S2 dan S3 Luar Negeri dengan Kampus Top Taiwan (National Cheng Kung University)',
                'content' => '<p>Program Studi S-1 Teknik Sipil Fakultas Teknik Universitas Siliwangi (UNSIL) menyelenggarakan seminar internasional bertajuk <strong>"Bridging Futures: Strengthening Indonesia-Taiwan Academic Collaboration"</strong> pada Senin (12/10/2026) di Auditorium Fakultas Teknik UNSIL.</p><p>Kegiatan akademik bertaraf internasional ini diikuti oleh ratusan mahasiswa dan dosen Teknik Sipil UNSIL. Seminar ini bertujuan memperluas wawasan akademik global, mengenalkan kultur penelitian mutakhir di bidang rekayasa infrastruktur, serta membuka jalur beasiswa studi lanjut jenjang Magister (S-2) dan Doktor (S-3) di perguruan tinggi terkemuka di Taiwan.</p><p>Pada seminar ini, hadir sebagai narasumber utama <strong>Yanuar Haryanto, Ph.D.</strong> (Associate Professor Teknik Sipil Universitas Jenderal Soedirman sekaligus <em>Research Affiliate</em> di National Cheng Kung University / NCKU Taiwan dan National Center for Research on Earthquake Engineering / NCREE Taiwan). Beliau membawakan materi bertajuk <em>"Discovering Taiwan: Opportunities, Challenges, and Lasting Memories"</em>.</p><p>Dalam pemaparannya, narasumber membagikan pengalaman nyata selama menjalani riset rekayasa kegempaan di Taiwan, memaparkan peluang beasiswa pemerintah maupun universitas di Taiwan, serta memberikan kiat praktis dalam mempersiapkan portofolio akademik bagi mahasiswa Teknik Sipil UNSIL yang berminat melanjutkan studi ke luar negeri.</p><p>Sesi dilanjutkan dengan diskusi interaktif dan tanya jawab yang disambut antusias oleh para mahasiswa, serta telekonferensi daring untuk memperluas jejaring komunikasi akademik antara sivitas akademika UNSIL dan mitra perguruan tinggi di Taiwan.</p><div class="mt-8 bg-gradient-to-br from-[#0B2A4A] to-[#1a4a7a] rounded-2xl p-6 text-white shadow-xl"><h3 class="text-xs font-black uppercase tracking-wider text-amber-400 mb-4 flex items-center gap-2"><i class="fa-solid fa-chalkboard-user"></i> Profil Narasumber</h3><div class="flex items-start gap-4"><div class="w-14 h-14 rounded-full bg-amber-400/20 border-2 border-amber-400/40 flex items-center justify-center text-amber-400 text-2xl flex-shrink-0"><i class="fa-solid fa-user-tie"></i></div><div class="flex-1"><h4 class="text-lg font-black text-white">Yanuar Haryanto, Ph.D.</h4><p class="text-blue-200 text-xs mt-0.5">Associate Professor - Teknik Sipil, Universitas Jenderal Soedirman</p><div class="mt-3 space-y-1.5 text-xs text-slate-300"><p class="flex items-start gap-2"><i class="fa-solid fa-building-columns text-amber-400 mt-0.5 w-4 flex-shrink-0"></i><span>Research Affiliate &bull; <strong class="text-white">National Cheng Kung University (NCKU)</strong>, Taiwan</span></p><p class="flex items-start gap-2"><i class="fa-solid fa-flask text-amber-400 mt-0.5 w-4 flex-shrink-0"></i><span>Tainan Experimental Technology Division &bull; <strong class="text-white">National Center for Research on Earthquake Engineering (NCREE)</strong>, Taiwan</span></p><p class="flex items-start gap-2"><i class="fa-solid fa-book-open text-amber-400 mt-0.5 w-4 flex-shrink-0"></i><span>Lebih dari <strong class="text-white">30 publikasi ilmiah</strong> di jurnal internasional bereputasi</span></p></div></div></div></div><div class="mt-10 pt-8 border-t border-slate-200"><div class="mb-5"><h3 class="text-lg sm:text-xl font-bold text-slate-900 font-heading flex items-center gap-2"><i class="fa-solid fa-images text-blue-600"></i> Dokumentasi Kegiatan</h3><p class="text-xs text-slate-500 mt-1">Rangkaian dokumentasi foto pelaksanaan Seminar Internasional di Auditorium FT UNSIL:</p></div><div class="grid grid-cols-1 sm:grid-cols-2 gap-4"><div class="group rounded-xl overflow-hidden border border-slate-200 bg-white shadow-sm hover:shadow-md transition"><div class="aspect-[4/3] overflow-hidden bg-slate-100"><img src="/images/seminar-taiwan/seminar-taiwan-auditorium.jpg" alt="Dokumentasi Seminar Internasional di Auditorium FT UNSIL" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"></div></div><div class="group rounded-xl overflow-hidden border border-slate-200 bg-white shadow-sm hover:shadow-md transition"><div class="aspect-[4/3] overflow-hidden bg-slate-100"><img src="/images/seminar-taiwan/seminar-taiwan-presentasi.jpg" alt="Dokumentasi Seminar Internasional di Auditorium FT UNSIL" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"></div></div><div class="group rounded-xl overflow-hidden border border-slate-200 bg-white shadow-sm hover:shadow-md transition"><div class="aspect-[4/3] overflow-hidden bg-slate-100"><img src="/images/seminar-taiwan/seminar-taiwan-tanya-jawab-1.jpg" alt="Dokumentasi Seminar Internasional di Auditorium FT UNSIL" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"></div></div><div class="group rounded-xl overflow-hidden border border-slate-200 bg-white shadow-sm hover:shadow-md transition"><div class="aspect-[4/3] overflow-hidden bg-slate-100"><img src="/images/seminar-taiwan/seminar-taiwan-tanya-jawab-2.jpg" alt="Dokumentasi Seminar Internasional di Auditorium FT UNSIL" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"></div></div><div class="group rounded-xl overflow-hidden border border-slate-200 bg-white shadow-sm hover:shadow-md transition sm:col-span-2"><div class="aspect-[16/9] overflow-hidden bg-slate-100"><img src="/images/seminar-taiwan/seminar-taiwan-banner-layar.jpg" alt="Dokumentasi Seminar Internasional di Auditorium FT UNSIL" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"></div></div></div></div>',
                'published_at' => Carbon::parse('2026-10-12 09:00:00'),
                'is_published' => true,
            ],
            static::pastiQ1ArticleData(),
            [
                'title' => 'Kuliah Tamu Building Information Modelling (BIM) untuk Infrastruktur Modern',
                'slug' => 'kuliah-tamu-bim-infrastruktur-modern',
                'category' => 'Agenda',
                'thumbnail' => 'images/lab-civil.jpg',
                'excerpt' => 'Pakar praktisi BUMN Konstruksi memberikan wawasan penerapan digital twin, 3D modelling, dan kolaborasi BIM 5D di konstruksi modern.',
                'content' => '<p>Program Studi Teknik Sipil UNSIL menyelenggarakan kuliah tamu intensif mengenai implementasi Building Information Modelling (BIM) dalam perencanaan dan pengendalian proyek infrastruktur modern.</p>',
                'published_at' => Carbon::parse('2026-01-08 13:00:00'),
                'is_published' => true,
            ],
            [
                'title' => 'Pelepasan Calon Wisudawan Sarjana Teknik Sipil FT Universitas Siliwangi',
                'slug' => 'pelepasan-calon-wisudawan-teknik-sipil',
                'category' => 'Berita',
                'thumbnail' => 'images/wisuda-unsil.jpg',
                'excerpt' => 'Pelepasan lulusan Sarjana Teknik (S.T.) yang siap berkontribusi pada pembangunan infrastruktur berkelanjutan, industri BUMN, konsultan, dan wirausaha keteknikan.',
                'content' => '<p>Program Studi S-1 Teknik Sipil FT UNSIL melepas calon wisudawan Sarjana Teknik (S.T.) sebagai bagian dari komitmen mencetak insinyur sipil yang profesional dan berwawasan kebangsaan.</p>',
                'published_at' => Carbon::parse('2025-10-24 09:00:00'),
                'is_published' => true,
            ],
            [
                'title' => '"Mahasiswa Ajaib" dari UNSIL: Fahmi Rahmat Amanulloh Tembus 3 Jurnal Scopus & 2 Nasional di Semester 7',
                'slug' => 'fahmi-rahmat-el-ghifari-teknik-sipil-scopus',
                'category' => 'Prestasi',
                'thumbnail' => 'images/unsil-fahmi-rahmat.jpeg',
                'excerpt' => '“Mahasiswa Ajaib” dari UNSIL: Fahmi Rahmat Amanulloh Pecahkan Rekor Tembus 3 Jurnal Internasional dan 2 Nasional di Semester 7.',
                'content' => '<p class="text-base font-medium text-slate-900 leading-relaxed"><strong>Humas UNSIL</strong> &mdash; Di usia akademiknya yang masih muda, Fahmi Rahmat Amanulloh, mahasiswa semester 7 pada Program Studi Teknik Sipil Universitas Siliwangi, menorehkan sejarah luar biasa. Julukan <strong>"Mahasiswa Ajaib Unsil"</strong> kini melekat padanya setelah berhasil mempublikasikan lima karya ilmiah sekaligus sebelum lulus, terdiri dari tiga di jurnal internasional bereputasi Scopus dan dua di jurnal nasional. Prestasi ini menempatkannya sebagai salah satu mahasiswa paling produktif dalam bidang penelitian di tingkat universitas.</p><h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">Daftar Publikasi Jurnal Internasional Scopus:</h3><ul class="list-disc pl-5 space-y-2 text-sm text-slate-700"><li><strong>Journal of Natural Hazards Research (Scopus Q1, Elsevier - 21 Oktober 2025):</strong><br><em>"Does ENSO-driven Climate Variability Increase Coastal Flooding? Insights from the Brebes Coastal Area, Indonesia"</em></li><li><strong>Journal of Water and Climate Change (Scopus Q2, IWA Publishing, United Kingdom - Juli 2024):</strong><br><em>"Morpho-hydrodynamic Processes Impacted by the 2022-extreme La Niña Event and High River Discharge Conditions in the Southern Coastal Area of West Java, Indonesia"</em></li><li><strong>Journal of the Civil Engineering Forum (Scopus Q4, Universitas Gadjah Mada - Mei 2025):</strong><br><em>"The Effectiveness of Groin Modifications to Reduce the Impacts of Indian Ocean Dipole (IOD)-induced Port Siltation in Adapting to Climate Change"</em></li></ul><h3 class="text-lg font-bold text-slate-900 mt-6 mb-2">Publikasi Nasional Terindeks SINTA:</h3><ul class="list-disc pl-5 space-y-2 text-sm text-slate-700"><li><strong>Journal of Medica Hospitalia (Sinta 3, Kemenkes RS. Kariadi Semarang - Juli 2025):</strong><br><em>"Spatial and Temporal Analysis of Gallbladder Stone Cases at dr. Soekardjo Hospital, West Java"</em></li><li><strong>Journal of Omni-Akuatika (Sinta 2, Universitas Jenderal Soedirman - November 2025):</strong><br><em>"Exploring Coastal Green Infrastructure (CGI) to Mitigate Climate Change-Related Disasters in West Java\'s Southern Coast, Indonesia"</em></li></ul><div class="p-5 bg-emerald-50 border-l-4 border-emerald-600 rounded-r-xl my-6"><p class="text-sm font-semibold text-emerald-950 italic">"Prestasi Fahmi adalah bukti nyata bahwa mahasiswa Universitas Siliwangi mampu bersaing di kancah global. Ia menjadi teladan bagi mahasiswa lain tentang bagaimana penelitian yang dilakukan dengan kesungguhan dapat menghasilkan karya ilmiah yang berdampak luas."</p><span class="text-xs text-emerald-800 font-bold block mt-2">&mdash; Andhy Romdani, S.T., M.Eng., Ph.D. (Dosen Pembimbing &amp; Ketua Prodi Teknik Sipil FT UNSIL)</span></div><p>Dalam wawancara singkatnya, Fahmi menyampaikan bahwa keberhasilannya tidak lepas dari bimbingan intensif dan suportif. <em>"Saya berusaha konsisten dan fokus. Semua ini tidak lepas dari bimbingan pak Andhy yang memberi ruang besar untuk ide-ide saya. Beliau dengan sabar membimbing saya dan membuka wawasan kepada saya jika riset itu menyenangkan,"</em> tuturnya dengan rendah hati.</p><p>Kini, nama Fahmi Rahmat Amanulloh menjadi bukti bahwa mahasiswa S-1 Teknik Sipil FT Universitas Siliwangi mampu mencetak bibit unggul kelas dunia yang diakui komunitas akademik internasional.</p>',
                'published_at' => Carbon::parse('2025-10-23 10:00:00'),
                'is_published' => true,
            ],
            [
                'title' => 'Lulusan Teknik Sipil UNSIL Taklukkan Dua Jurnal Internasional Bereputasi Scopus: Muhammad Raka El Ghifari',
                'slug' => 'muhammad-raka-el-ghifari-lulusan-scopus-teknik-sipil-unsil',
                'category' => 'Prestasi',
                'thumbnail' => 'images/unsil-muhammad-raka.jpeg',
                'excerpt' => 'Muhammad Raka El Ghifari membuktikan kualitas riset mahasiswa Teknik Sipil UNSIL melalui dua publikasi Scopus dan satu artikel SINTA sebelum wisuda.',
                'content' => '<p>Muhammad Raka El Ghifari, lulusan S-1 Teknik Sipil Universitas Siliwangi, berhasil menerbitkan dua artikel riset di jurnal internasional terindeks Scopus dan satu artikel SINTA sebelum kelulusannya.</p>',
                'published_at' => Carbon::parse('2025-08-22 10:00:00'),
                'is_published' => true,
            ],
            [
                'title' => 'Seminar Nasional Perdana HATHI: Pemanfaatan Teknologi Modern untuk Pengelolaan Sumber Daya Air Berkelanjutan',
                'slug' => 'seminar-nasional-hathi-sumber-daya-air-berkelanjutan-2024',
                'category' => 'Berita',
                'thumbnail' => 'images/unsil-seminar-hathi-air.jpg',
                'excerpt' => 'HATHI Cabang Banjar bersama Teknik Sipil UNSIL menyelenggarakan seminar nasional yang mempertemukan pakar, akademisi, dan pemangku kebijakan sumber daya air.',
                'content' => '<p>Himpunan Ahli Teknik Hidraulika Indonesia (HATHI) Cabang Banjar bersama Jurusan Teknik Sipil UNSIL menggelar Seminar Nasional Sumber Daya Air Berkelanjutan untuk membahas inovasi pengelolaan air di Priangan Timur.</p>',
                'published_at' => Carbon::parse('2024-06-03 09:00:00'),
                'is_published' => true,
            ],
            [
                'title' => 'Kolaborasi Riset Teknik Sipil UNSIL dalam Penanganan Sedimentasi Segara Anakan',
                'slug' => 'hathi-fgd-sedimentasi-segara-anakan-teknik-sipil-unsil-2024',
                'category' => 'Berita',
                'thumbnail' => 'images/unsil-hathi-segara-anakan.png',
                'excerpt' => 'BBWS Citanduy berkolaborasi dengan Jurusan Teknik Sipil UNSIL dan HATHI Cabang Banjar menggelar Pelantikan Pengurus HATHI 2024–2027 dan FGD Penanganan Sedimentasi Segara Anakan.',
                'content' => '<p>Dilansir dari unsil.ac.id (22/03/2024), Balai Besar Wilayah Sungai (BBWS) Citanduy berkolaborasi dengan Jurusan Teknik Sipil Universitas Siliwangi dan HATHI Cabang Banjar menggelar Pelantikan Pengurus HATHI periode 2024–2027 sekaligus Focus Group Discussion (FGD) bertajuk <strong>“Penanganan Sedimentasi Segara Anakan”</strong> dalam rangka Hari Air Dunia ke-32 di Auditorium Gedung Data Center FT UNSIL.</p><p>Forum strategis ini turut merumuskan solusi teknis penanganan sedimentasi Laguna Segara Anakan dan pengusulannya sebagai <em>pilot project</em> pada <strong>10th World Water Forum 2024</strong> di Bali.</p><p><a href="https://unsil.ac.id/2024/03/22/pelantikan-pengurus-hathi-cabang-banjar-periode-2024-2027-dan-fgd-penanganan-sedimentasi-segara-anakan-dalam-rangka-hari-air-dunia-ke-32-kerjasama-bbws-citanduy-dengan-jurusan-teknik-sipil-unsil/" target="_blank" rel="noopener noreferrer" class="text-[#0070BA] font-semibold hover:underline">Sumber: Website Resmi UNSIL (unsil.ac.id) &rarr;</a></p>',
                'published_at' => Carbon::parse('2024-03-22 09:00:00'),
                'is_published' => true,
            ],
            [
                'title' => 'Tim Tirta Adhipermana Teknik Sipil UNSIL Menyabet Juara 1 National Paper Competition 2023 di Aceh',
                'slug' => 'tim-tirta-adhipermana-juara-1-national-paper-competition-2023',
                'category' => 'Prestasi',
                'thumbnail' => 'images/unsil-tirta-adhipermana-npc.jpeg',
                'excerpt' => 'Menyisihkan 81 peserta dari seluruh Indonesia dalam AISCE 2023 dengan inovasi sumur artesis sebagai solusi krisis air bersih pasca-gempa bumi.',
                'content' => '<p>Tim Tirta Adhipermana Teknik Sipil Universitas Siliwangi berhasil meraih Juara 1 dalam ajang National Paper Competition AISCE 2023 di Aceh dengan mengangkat inovasi sumur artesis untuk ketahanan air bersih pascabencana.</p>',
                'published_at' => Carbon::parse('2023-11-09 10:00:00'),
                'is_published' => true,
            ],
        ];

        foreach ($articles as $data) {
            $source = public_path($data['thumbnail']);
            $relative = str_starts_with($data['thumbnail'], 'images/')
                ? substr($data['thumbnail'], strlen('images/'))
                : basename($data['thumbnail']);
            $target = 'articles/' . str_replace(['/', '\\'], '-', $relative);

            if (is_file($source)) {
                if (! Storage::disk('public')->exists($target)) {
                    Storage::disk('public')->put($target, file_get_contents($source));
                }

                $data['thumbnail'] = $target;
            }

            Article::updateOrCreate(['slug' => $data['slug']], $data);
        }
    }

    /**
     * @return array<int, array{src: string, alt: string, caption: string}>
     */
    public static function pastiQ1Photos(): array
    {
        return [
            [
                'src' => '/images/workshop-jurnal-q1/foto-1.jpg',
                'alt' => 'Dokumentasi Workshop PASTI-Q1 Tahun 2026 di Bogor',
                'caption' => '',
            ],
            [
                'src' => '/images/workshop-jurnal-q1/foto-2.jpg',
                'alt' => 'Dokumentasi Workshop PASTI-Q1 Tahun 2026 di Bogor',
                'caption' => '',
            ],
            [
                'src' => '/images/workshop-jurnal-q1/foto-3.jpg',
                'alt' => 'Dokumentasi Workshop PASTI-Q1 Tahun 2026 di Bogor',
                'caption' => '',
            ],
            [
                'src' => '/images/workshop-jurnal-q1/foto-4.jpg',
                'alt' => 'Dokumentasi Workshop PASTI-Q1 Tahun 2026 di Bogor',
                'caption' => '',
            ],
            [
                'src' => '/images/workshop-jurnal-q1/foto-5.jpg',
                'alt' => 'Dokumentasi Workshop PASTI-Q1 Tahun 2026 di Bogor',
                'caption' => '',
            ],
            [
                'src' => '/images/workshop-jurnal-q1/foto-6.jpg',
                'alt' => 'Dokumentasi Workshop PASTI-Q1 Tahun 2026 di Bogor',
                'caption' => '',
            ],
            [
                'src' => '/images/workshop-jurnal-q1/foto-7.jpg',
                'alt' => 'Dokumentasi Workshop PASTI-Q1 Tahun 2026 di Bogor',
                'caption' => '',
            ],
            [
                'src' => '/images/workshop-jurnal-q1/foto-8.jpg',
                'alt' => 'Dokumentasi Workshop PASTI-Q1 Tahun 2026 di Bogor',
                'caption' => '',
            ],
        ];
    }

    /**
     * @param  array<int, array{src: string, alt: string, caption: string, fit?: string, position?: string}>  $photos
     */
    private static function renderPhotoGallery(string $subtitle, array $photos): string
    {
        $total = count($photos);
        $galleryHtml = implode('', array_map(static function (array $photo, int $index) use ($total): string {
            $src = htmlspecialchars($photo['src'], ENT_QUOTES, 'UTF-8');
            $alt = htmlspecialchars($photo['alt'], ENT_QUOTES, 'UTF-8');
            $caption = trim((string) ($photo['caption'] ?? ''));
            $position = trim((string) ($photo['position'] ?? ''));
            $isFeaturedWide = $total === 3 && $index === 0;
            $cardClass = 'group rounded-xl overflow-hidden border border-slate-200 bg-white shadow-sm hover:shadow-md transition'
                . ($isFeaturedWide ? ' sm:col-span-2' : '');
            $aspectClass = $isFeaturedWide ? 'aspect-[16/9]' : 'aspect-[4/3]';
            $fitClass = ($photo['fit'] ?? 'cover') === 'contain'
                ? 'object-contain bg-slate-50'
                : 'object-cover' . ($position === '' ? ' object-center' : '');
            $styleAttr = $position !== ''
                ? ' style="object-position: ' . htmlspecialchars($position, ENT_QUOTES, 'UTF-8') . ';"'
                : '';
            $captionHtml = $caption !== ''
                ? '<div class="p-3 text-xs text-slate-600 bg-slate-50 border-t border-slate-100 leading-relaxed">'
                    . htmlspecialchars($caption, ENT_QUOTES, 'UTF-8')
                    . '</div>'
                : '';

            return '<div class="' . $cardClass . '">'
                . '<div class="' . $aspectClass . ' overflow-hidden bg-slate-100">'
                . '<img src="' . $src . '" alt="' . $alt . '" class="w-full h-full ' . $fitClass . ' group-hover:scale-105 transition-transform duration-300"' . $styleAttr . '>'
                . '</div>'
                . $captionHtml
                . '</div>';
        }, $photos, array_keys($photos)));

        return '<div class="mt-10 pt-8 border-t border-slate-200">'
            . '<div class="mb-5">'
            . '<h3 class="text-lg sm:text-xl font-bold text-slate-900 font-heading flex items-center gap-2"><i class="fa-solid fa-images text-blue-600"></i> Dokumentasi Kegiatan</h3>'
            . '<p class="text-xs text-slate-500 mt-1">' . htmlspecialchars($subtitle, ENT_QUOTES, 'UTF-8') . '</p>'
            . '</div>'
            . '<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">' . $galleryHtml . '</div>'
            . '</div>';
    }

    /**
     * @return array<string, mixed>
     */
    public static function kknPeluncuran2026ArticleData(): array
    {
        $photos = [
            [
                'src' => '/images/kkn-2026/poster.jpg',
                'alt' => 'Poster Peluncuran KKN UNSIL Gelombang ke-1 Tahun Akademik 2026/2027',
                'caption' => '',
                'fit' => 'contain',
            ],
            [
                'src' => '/images/kkn-2026/foto-bimbingan-1.jpg',
                'alt' => 'Dokumentasi mahasiswa KKN Program Studi Teknik Sipil UNSIL bersama DPL',
                'caption' => '',
                'position' => '50% 62%',
            ],
            [
                'src' => '/images/kkn-2026/foto-bimbingan-2.jpg',
                'alt' => 'Dokumentasi pembekalan KKN Program Studi Teknik Sipil UNSIL',
                'caption' => '',
            ],
            [
                'src' => '/images/kkn-2026/zoom-pimpinan-daerah.jpg',
                'alt' => 'Dokumentasi Pelepasan Peserta KKN Periode 1 T.A. 2026/2027 UNSIL secara daring',
                'caption' => '',
            ],
            [
                'src' => '/images/kkn-2026/zoom-pelepasan.jpg',
                'alt' => 'Zoom Meeting Pelepasan Peserta KKN Periode 1 T.A. 2026/2027 Universitas Siliwangi',
                'caption' => '',
            ],
            [
                'src' => '/images/kkn-2026/zoom-peserta-1.jpg',
                'alt' => 'Peserta KKN UNSIL Periode 1 T.A. 2026/2027 mengikuti pelepasan daring',
                'caption' => '',
            ],
            [
                'src' => '/images/kkn-2026/zoom-peserta-2.jpg',
                'alt' => 'Kelompok mahasiswa KKN UNSIL Periode 1 T.A. 2026/2027 pada sesi Zoom Meeting',
                'caption' => '',
            ],
            [
                'src' => '/images/kkn-2026/dpl-cigalontang-andhy.jpg',
                'alt' => 'Dosen Pembimbing Lapangan KKN UNSIL bersama Kelompok 27 Cigalontang Tasikmalaya',
                'caption' => '',
            ],
            [
                'src' => '/images/kkn-2026/dpl-sukabakti-sriwanto.jpg',
                'alt' => 'Dosen Pembimbing Lapangan KKN UNSIL bersama peserta KKN dan perangkat Desa Sukabakti',
                'caption' => '',
            ],
        ];

        $galleryBlock = static::renderPhotoGallery(
            'Dokumentasi pelepasan peserta KKN Periode 1 T.A. 2026/2027 Universitas Siliwangi:',
            $photos
        );

        $videos = [
            '/videos/kkn-2026/pelepasan-kkn-1.mp4',
            '/videos/kkn-2026/pelepasan-kkn-2.mp4',
        ];

        $videoHtml = implode('', array_map(static function (string $videoSrc): string {
            $src = htmlspecialchars($videoSrc, ENT_QUOTES, 'UTF-8');

            return '<div class="rounded-xl overflow-hidden border border-slate-200 bg-slate-950 shadow-sm aspect-video">'
                . '<video controls preload="metadata" playsinline class="w-full h-full object-contain">'
                . '<source src="' . $src . '" type="video/mp4">'
                . '</video>'
                . '</div>';
        }, $videos));

        $videoBlock = '<div class="mt-8 pt-6 border-t border-slate-200">'
            . '<h3 class="text-lg sm:text-xl font-bold text-slate-900 font-heading flex items-center gap-2 mb-4"><i class="fa-solid fa-video text-blue-600"></i> Video Dokumentasi</h3>'
            . '<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">' . $videoHtml . '</div>'
            . '</div>';

        $content = '<p><strong>Tasikmalaya, 05 Desember 2026</strong> - Universitas Siliwangi (UNSIL) melalui <strong>Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM)</strong> melaksanakan <strong>Pelepasan Peserta Kuliah Kerja Nyata (KKN) Periode 1 Tahun Akademik 2026/2027</strong> secara daring melalui Zoom Meeting. Kegiatan pelepasan ini menjadi penanda dimulainya pengabdian mahasiswa kepada masyarakat di berbagai desa lokasi KKN.</p>'
            . '<p>Pelepasan KKN Periode 1 T.A. 2026/2027 ini mengusung tema <em>&ldquo;Pemberdayaan Masyarakat Desa Melalui KKN Tematik di Era Industri 4.0 untuk Mendukung Pencapaian Tujuan Pembangunan Berkelanjutan (SDGs)&rdquo;</em>. Melalui tema tersebut, mahasiswa diharapkan mampu menghadirkan program-program pemberdayaan yang inovatif, adaptif terhadap perkembangan teknologi, serta relevan dengan kebutuhan dan potensi desa.</p>'
            . '<p>Peserta KKN Periode 1 T.A. 2026/2027 secara resmi dilepas oleh Rektor Universitas Siliwangi <strong>Prof. Dr. Eng. Ir. Aripin, IPU., ASEAN Eng.</strong> kepada Pemerintah Kabupaten Tasikmalaya dan Pemerintah Kota Tasikmalaya. Penyerahan peserta tersebut menjadi bentuk sinergi antara perguruan tinggi dan pemerintah daerah dalam mendukung pembangunan masyarakat desa.</p>'
            . '<p>Mewakili Bupati Tasikmalaya, Kepala Bagian Tata Pemerintahan Setda Kabupaten Tasikmalaya <strong>Agianto Ahmad Tahir, S.STP., M.Si.</strong> menyambut baik kehadiran mahasiswa KKN UNSIL di wilayah Kabupaten Tasikmalaya. Ia menekankan bahwa kolaborasi antara akademisi dan pemerintah desa sangat dibutuhkan untuk mengakselerasi pembangunan di tingkat tapak, terutama dalam mendorong inovasi serta penguatan potensi desa di era digital.</p>'
            . '<p>Sementara itu, Wali Kota Tasikmalaya yang diwakili oleh Staf Ahli Bidang Kemasyarakatan Setda Kota Tasikmalaya <strong>dr. Uus Supangat, M.KM.</strong> menyampaikan apresiasinya atas konsistensi UNSIL dalam menerjunkan mahasiswa ke tengah masyarakat. Ia berharap para peserta KKN mampu beradaptasi dengan karakteristik sosial masyarakat setempat serta menghadirkan program pemberdayaan yang solutif dan berdampak langsung bagi peningkatan kesejahteraan warga Kota Tasikmalaya.</p>'
            . '<p>Kegiatan pelepasan diikuti oleh ribuan peserta dari berbagai kelompok KKN yang tersebar di desa dan kelurahan lokasi KKN, dosen pembimbing lapangan, serta jajaran pimpinan universitas dan LPPM UNSIL. Dalam kesempatan tersebut, peserta dibekali dengan arahan terkait etika pengabdian, strategi pelaksanaan program kerja, serta pentingnya menjaga nama baik almamater selama berada di lokasi KKN.</p>'
            . '<p>Sebagai bagian dari Tri Dharma Perguruan Tinggi, KKN menjadi wadah bagi mahasiswa untuk menerapkan ilmu pengetahuan yang diperoleh di bangku kuliah secara langsung di tengah masyarakat. Melalui kolaborasi dengan pemerintah setempat dan warga, peserta diharapkan mampu mengidentifikasi permasalahan, menggali potensi lokal, serta merumuskan solusi yang berkelanjutan.</p>'
            . '<p>Selama pelaksanaan KKN, mahasiswa akan melaksanakan berbagai program kerja yang berorientasi pada pemberdayaan masyarakat, mulai dari bidang pendidikan, ekonomi, kesehatan, lingkungan, hingga pemanfaatan teknologi digital. Program-program tersebut dirancang untuk mendukung pencapaian Tujuan Pembangunan Berkelanjutan (SDGs) sekaligus meningkatkan kesejahteraan masyarakat.</p>'
            . '<p>Melalui pelaksanaan KKN Periode 1 T.A. 2026/2027, UNSIL berkomitmen menghadirkan program pengabdian masyarakat yang kolaboratif, berdampak, dan berkelanjutan, sekaligus memperkuat peran perguruan tinggi dalam pemberdayaan masyarakat di era Industri 4.0.</p>';

        return [
            'title' => 'UNSIL Lepas Peserta KKN Periode 1 T.A. 2026/2027 Secara Daring, Usung Tema Pemberdayaan Masyarakat Desa di Era Industri 4.0',
            'slug' => 'peluncuran-kkn-unsil-periode-1-tahun-akademik-2026-2027',
            'category' => 'Berita',
            'thumbnail' => 'images/kkn-2026/zoom-pelepasan.jpg',
            'excerpt' => 'Universitas Siliwangi melalui LPPM secara resmi melepas ribuan peserta KKN Periode 1 T.A. 2026/2027 secara daring kepada Pemerintah Kabupaten dan Kota Tasikmalaya dengan tema pemberdayaan desa di era Industri 4.0.',
            'content' => $content . $galleryBlock . $videoBlock,
            'published_at' => Carbon::parse('2026-12-05 15:00:00'),
            'is_published' => true,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function amiLpmppArticleData(): array
    {
        $photos = [
            [
                'src' => '/images/ami-lpmpp-2026/foto-1.jpg',
                'alt' => 'Foto bersama Tim Auditor LPMPP UNSIL dan dosen Teknik Sipil FT UNSIL pada AMI 4 Desember 2026',
                'caption' => '',
            ],
            [
                'src' => '/images/ami-lpmpp-2026/foto-2.jpg',
                'alt' => 'Pembahasan dan verifikasi dokumen mutu akademik AMI Program Studi Teknik Sipil UNSIL',
                'caption' => '',
            ],
            [
                'src' => '/images/ami-lpmpp-2026/foto-3.jpg',
                'alt' => 'Diskusi tim penjaminan mutu Program Studi Teknik Sipil bersama auditor LPMPP UNSIL',
                'caption' => '',
            ],
        ];

        $galleryBlock = static::renderPhotoGallery(
            'Dokumentasi pelaksanaan Audit Mutu Internal (AMI) Program Studi Teknik Sipil bersama LPMPP UNSIL, 4 Desember 2026:',
            $photos
        );

        return [
            'title' => 'Audit Mutu Internal (AMI) Teknik Sipil oleh Lembaga Penjaminan Mutu dan Pengembangan Pelajaran (LPMPP) UNSIL (4 Desember 2026)',
            'slug' => 'audit-mutu-internal-ami-teknik-sipil-lpmpp-unsil-2026',
            'category' => 'Berita',
            'thumbnail' => 'images/ami-lpmpp-2026/foto-1.jpg',
            'excerpt' => 'Program Studi S-1 Teknik Sipil FT UNSIL melaksanakan Audit Mutu Internal (AMI) bersama tim auditor Lembaga Penjaminan Mutu dan Pengembangan Pelajaran (LPMPP) Universitas Siliwangi pada Jumat, 4 Desember 2026.',
            'content' => '<p>Program Studi S-1 Teknik Sipil Fakultas Teknik Universitas Siliwangi (UNSIL) melaksanakan kegiatan <strong>Audit Mutu Internal (AMI)</strong> bersama tim auditor dari <strong>Lembaga Penjaminan Mutu dan Pengembangan Pelajaran (LPMPP) Universitas Siliwangi</strong> pada Jumat (04/12/2026).</p><p>Audit Mutu Internal merupakan agenda evaluasi berkala dalam Sistem Penjaminan Mutu Internal (SPMI) Universitas Siliwangi guna memastikan kesesuaian pelaksanaan tridarma perguruan tinggi (meliputi pendidikan, penelitian, pengabdian kepada masyarakat, serta tata kelola program studi) terhadap standar mutu yang ditetapkan.</p><p>Dalam forum tersebut, tim pengelola Program Studi S-1 Teknik Sipil bersama jajaran dosen memaparkan bukti implementasi pembelajaran berbasis capaian, pelaporan kinerja akademik, dokumentasi kelulusan, serta rencana tindak lanjut perbaikan berkelanjutan (<em>continuous quality improvement</em>).</p><p>Melalui pelaksanaan AMI oleh LPMPP UNSIL, Program Studi Teknik Sipil berkomitmen terus menjaga budaya mutu akademik, meningkatkan efektivitas tata kelola prodi, dan memperkuat kesiapan akreditasi nasional maupun internasional secara berkelanjutan.</p>' . $galleryBlock,
            'published_at' => Carbon::parse('2026-12-04 09:00:00'),
            'is_published' => true,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function pastiQ1ArticleData(): array
    {
        $galleryBlock = static::renderPhotoGallery(
            'Dokumentasi kegiatan Workshop PASTI-Q1 Tahun 2026 di Universitas Pakuan, Bogor (29 September - 2 Oktober 2026):',
            static::pastiQ1Photos()
        );

        return [
            'title' => 'Workshop Penulisan Artikel Submit to Journal International Q1 (PASTI-Q1) Tahun 2026, Universitas Pakuan, Bogor, 29 September - 2 Oktober 2026',
            'slug' => 'workshop-penulisan-artikel-jurnal-internasional-q1-pasti-2026',
            'category' => 'Berita',
            'thumbnail' => 'images/workshop-jurnal-q1/foto-2.jpg',
            'excerpt' => 'Delegasi dosen Teknik Sipil UNSIL mengikuti pendampingan intensif penulisan naskah ilmiah bereputasi global pada program PASTI-Q1 Kemendiktisaintek di Universitas Pakuan, Bogor.',
            'content' => '<p>Dosen sekaligus Ketua Program Studi S-1 Teknik Sipil Fakultas Teknik Universitas Siliwangi (UNSIL), <strong>Andhy Romdani, S.T., M.Eng., Ph.D.</strong>, berhasil lolos seleksi nasional dan terpilih sebagai peserta dalam kegiatan bergengsi <strong>Workshop Penulisan Artikel Submit to Journal International Q1 (PASTI-Q1) Tahun 2026</strong> yang diselenggarakan di Universitas Pakuan, Bogor pada 29 September hingga 2 Oktober 2026.</p><p>Kegiatan ini diinisiasi secara resmi oleh <strong>Direktorat Bina Talenta Penelitian dan Pengembangan, Direktorat Jenderal Riset dan Pengembangan, Kementerian Pendidikan Tinggi, Sains, dan Teknologi (Kemendiktisaintek)</strong> yang bekerja sama dengan <strong>Universitas Pakuan</strong> sebagai mitra pelaksana.</p><p>Program PASTI-Q1 merupakan program akselerasi nasional yang dirancang khusus untuk membina dan mendampingi para akademisi terpilih dari berbagai perguruan tinggi di Indonesia agar mampu menembus publikasi naskah ilmiah pada jurnal internasional bereputasi kuartil tertinggi (Scopus Q1).</p><p>Selama empat hari pelaksanaan intensif, para peserta mendapatkan pendampingan tatap muka (mentoring) langsung dari para editor jurnal internasional ternama dan pakar publikasi global. Materi yang diberikan mencakup teknik penyusunan manuskrip berstandar tinggi, penguatan state-of-the-art dan novelty riset, strategi visualisasi data keteknikan, hingga kiat merespons telaah reviewer (peer review response) secara tepat.</p><p>Keikutsertaan perwakilan dosen Program Studi Teknik Sipil UNSIL dalam forum ini diharapkan dapat memacu peningkatan iklim publikasi ilmiah internasional bereputasi tinggi di lingkungan Fakultas Teknik UNSIL, serta menjadi motivasi bagi dosen muda dan mahasiswa untuk terus berkontribusi dalam riset rekayasa sipil berdaya saing global.</p>' . $galleryBlock,
            'published_at' => Carbon::parse('2026-10-02 09:00:00'),
            'is_published' => true,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function seminarJepang2026ArticleData(): array
    {
        $photos = [
            [
                'src' => '/images/seminar-jepang-2026/foto-1.jpg',
                'alt' => 'Peserta dan narasumber Seminar Studi dan Bekerja di Jepang di Gedung Auditorium Fakultas Teknik UNSIL',
                'caption' => '',
            ],
            [
                'src' => '/images/seminar-jepang-2026/foto-2.jpg',
                'alt' => 'Foto bersama Seminar Studi dan Bekerja di Jepang bersama Mr. Yokoyama Arata di Auditorium Fakultas Teknik UNSIL',
                'caption' => '',
            ],
            [
                'src' => '/images/seminar-jepang-2026/foto-3.jpg',
                'alt' => 'Spanduk resmi Seminar Studi dan Bekerja di Jepang tanggal 25 September 2026 di Auditorium Fakultas Teknik UNSIL',
                'caption' => '',
                'fit' => 'contain',
            ],
        ];

        $galleryBlock = static::renderPhotoGallery(
            'Dokumentasi Seminar Studi dan Bekerja di Jepang di Gedung Auditorium Fakultas Teknik UNSIL, 25 September 2026:',
            $photos
        );

        $content = '<p>Mahasiswa Universitas Siliwangi mengikuti kegiatan <strong>Seminar Studi dan Bekerja di Jepang: Program Beasiswa Studi Jepang</strong> pada <strong>Jumat, 25 September 2026</strong>, mulai pukul <strong>08.00 WIB hingga selesai</strong> di <strong>Gedung Auditorium Fakultas Teknik Universitas Siliwangi</strong>.</p>'
            . '<p>Seminar ini terselenggara melalui kerja sama dengan <strong>Yurinoki</strong> dan menghadirkan narasumber utama <strong>Mr. Yokoyama Arata</strong> (<em>General Manager First Study Osaka, Japan</em>) yang memaparkan informasi mengenai program beasiswa studi serta peluang bekerja di Jepang.</p>'
            . '<p>Kegiatan berlangsung bersama sivitas akademika dan dosen di lingkungan Fakultas Teknik UNSIL serta diikuti secara antusias oleh para peserta yang memenuhi ruang auditorium untuk memperoleh gambaran persiapan studi lanjut dan peluang karier internasional di Jepang.</p>';

        return [
            'title' => 'Seminar Studi dan Bekerja di Jepang: Program Beasiswa Studi Jepang di Auditorium Fakultas Teknik UNSIL',
            'slug' => 'seminar-studi-dan-bekerja-di-jepang-ft-unsil-2026',
            'category' => 'Berita',
            'thumbnail' => 'images/seminar-jepang-2026/foto-2.jpg',
            'excerpt' => 'Program Beasiswa Studi Jepang bersama Mr. Yokoyama Arata (General Manager First Study Osaka, Japan) digelar di Gedung Auditorium Fakultas Teknik UNSIL pada Jumat, 25 September 2026.',
            'content' => $content . $galleryBlock,
            'published_at' => Carbon::parse('2026-09-25 14:00:00'),
            'is_published' => true,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function civilNationalExpo2027ArticleData(): array
    {
        $content = '<p>Program Studi S-1 Teknik Sipil Fakultas Teknik Universitas Siliwangi (UNSIL) mengajak para mahasiswa untuk berpartisipasi aktif pada ajang kompetisi nasional <strong>Civil National Expo 2027</strong> &mdash; <em>Lomba Nasional Bidang Teknik Sipil</em> yang diselenggarakan bersama Universitas Tarumanagara (UNTAR) dan Ikatan Mahasiswa Sipil Tarumanagara (IMASTA).</p>'
            . '<p>Melalui pengumuman resmi akun Instagram Teknik Sipil UNSIL (<strong>@sipilunsil</strong>) pada 10 Desember 2026, mahasiswa Teknik Sipil UNSIL diajak tidak hanya unggul di ruang kelas, tetapi juga membuktikan kapasitas keilmuan dan inovasi rekayasa sipil di panggung kompetisi tingkat nasional dengan membentuk tim beranggotakan maksimal tiga mahasiswa satu kampus serta memilih dosen pembimbing.</p>'
            . '<div class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-5 my-6">'
            . '<h3 class="text-base font-bold text-[#0B2A4A] mt-0 mb-3 flex items-center gap-2"><i class="fa-solid fa-trophy text-emerald-700"></i> Tiga Cabang Kompetisi &amp; Batas Pendaftaran</h3>'
            . '<ul class="list-disc pl-5 space-y-2.5 text-sm text-slate-700 mb-0">'
            . '<li><strong>Lomba Beton Nasional ke-31</strong><br>Tema: <em>Inovasi mix design beton mutu tinggi berbasis AI</em><br>Batas Pendaftaran: <strong>23 Januari 2027</strong></li>'
            . '<li><strong>Lomba Analisis Geoteknik</strong><br>Tema: <em>Inovasi AI untuk fondasi, penurunan, dan stabilitas lereng</em><br>Batas Pendaftaran: <strong>17 Januari 2027</strong></li>'
            . '<li><strong>Lomba Analisis Transportasi</strong><br>Tema: <em>Solusi transportasi umum berbasis Artificial Intelligence</em><br>Batas Pendaftaran: <strong>17 Februari 2027</strong></li>'
            . '</ul>'
            . '</div>'
            . '<div class="rounded-2xl border border-slate-200 bg-white p-5 my-6 shadow-xs">'
            . '<h3 class="text-base font-bold text-[#0B2A4A] mt-0 mb-3 flex items-center gap-2"><i class="fa-solid fa-calendar-check text-[#0070BA]"></i> Ketentuan Tim &amp; Informasi Pendaftaran</h3>'
            . '<ul class="list-disc pl-5 space-y-2 text-sm text-slate-700 mb-0">'
            . '<li><strong>Peserta:</strong> Mahasiswa aktif jenjang D3, D4, atau S1 Teknik Sipil.</li>'
            . '<li><strong>Komposisi Tim:</strong> Maksimal 3 mahasiswa dalam satu tim (satu kampus) dengan bimbingan dosen Teknik Sipil UNSIL.</li>'
            . '<li><strong>Final Seluruh Lomba:</strong> <strong>7 Mei 2027</strong>.</li>'
            . '<li><strong>Panduan &amp; Pendaftaran:</strong> <a href="https://linktr.ee/civilnationalexpountar" target="_blank" rel="noopener noreferrer" class="text-[#0070BA] font-semibold hover:underline">linktr.ee/civilnationalexpountar</a></li>'
            . '<li><strong>Narahubung:</strong> Arib Putra Widodo (WhatsApp: <a href="https://wa.me/6282295516829" target="_blank" rel="noopener noreferrer" class="text-[#0070BA] font-semibold hover:underline">+62 822-9551-6829</a>)</li>'
            . '<li><strong>Sumber Pengumuman:</strong> <a href="https://www.instagram.com/p/DgxZ1nlz_Ku/" target="_blank" rel="noopener noreferrer" class="text-[#0070BA] font-semibold hover:underline">Instagram Resmi @sipilunsil &rarr;</a></li>'
            . '</ul>'
            . '</div>'
            . '<div class="mt-8 pt-6 border-t border-slate-200">'
            . '<h3 class="text-lg sm:text-xl font-bold text-slate-900 font-heading flex items-center gap-2 mb-3"><i class="fa-solid fa-image text-blue-600"></i> Poster Resmi Civil National Expo 2027</h3>'
            . '<div class="rounded-2xl overflow-hidden border border-slate-200 bg-slate-50 p-3 sm:p-4">'
            . '<img src="/images/civil-national-expo-2027.jpg" alt="Poster Resmi Civil National Expo 2027 Lomba Nasional Bidang Teknik Sipil" class="w-full max-w-2xl mx-auto rounded-xl object-contain shadow-sm">'
            . '</div>'
            . '</div>';

        return [
            'title' => 'Civil National Expo 2027: Peluang Mahasiswa Teknik Sipil UNSIL Berkompetisi di Lomba Nasional Bidang Teknik Sipil',
            'slug' => 'civil-national-expo-2027-lomba-nasional-teknik-sipil',
            'category' => 'Berita',
            'thumbnail' => 'images/civil-national-expo-2027-cover.jpg',
            'excerpt' => 'Program Studi Teknik Sipil UNSIL mengajak mahasiswa D3/D4/S1 membentuk tim untuk berkompetisi pada Civil National Expo 2027 UNTAR melalui Lomba Beton Nasional ke-31, Lomba Analisis Geoteknik, dan Lomba Analisis Transportasi.',
            'content' => $content,
            'published_at' => Carbon::parse('2026-12-10 15:47:00'),
            'is_published' => true,
        ];
    }
}
