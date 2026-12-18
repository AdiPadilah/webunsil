<?php

namespace Tests\Feature;

use App\Filament\Resources\AdministrasiSurats\AdministrasiSuratResource;
use App\Filament\Resources\AdministrasiSurats\Pages\CreateAdministrasiSurat;
use App\Filament\Resources\AdministrasiSurats\Pages\EditAdministrasiSurat;
use App\Filament\Resources\AdministrasiSurats\Pages\ListAdministrasiSurats;
use App\Filament\Resources\Agendas\AgendaResource;
use App\Filament\Resources\Agendas\Pages\CreateAgenda;
use App\Filament\Resources\Agendas\Pages\EditAgenda;
use App\Filament\Resources\Agendas\Pages\ListAgendas;
use App\Filament\Resources\Articles\ArticleResource;
use App\Filament\Resources\Articles\Pages\CreateArticle;
use App\Filament\Resources\Articles\Pages\EditArticle;
use App\Filament\Resources\Articles\Pages\ListArticles;
use App\Filament\Resources\Bukus\BukuResource;
use App\Filament\Resources\Bukus\Pages\CreateBuku;
use App\Filament\Resources\Bukus\Pages\EditBuku;
use App\Filament\Resources\Bukus\Pages\ListBukus;
use App\Filament\Resources\DefenseSchedules\DefenseScheduleResource;
use App\Filament\Resources\DefenseSchedules\Pages\CreateDefenseSchedule;
use App\Filament\Resources\DefenseSchedules\Pages\EditDefenseSchedule;
use App\Filament\Resources\DefenseSchedules\Pages\ListDefenseSchedules;
use App\Filament\Resources\DokumentasiKerjaPraktiks\DokumentasiKerjaPraktikResource;
use App\Filament\Resources\DokumentasiKerjaPraktiks\Pages\CreateDokumentasiKerjaPraktik;
use App\Filament\Resources\DokumentasiKerjaPraktiks\Pages\EditDokumentasiKerjaPraktik;
use App\Filament\Resources\DokumentasiKerjaPraktiks\Pages\ListDokumentasiKerjaPraktiks;
use App\Filament\Resources\Dosens\DosenResource;
use App\Filament\Resources\Dosens\Pages\CreateDosen;
use App\Filament\Resources\Dosens\Pages\EditDosen;
use App\Filament\Resources\Dosens\Pages\ListDosens;
use App\Filament\Resources\Dosens\Support\CvAutoFiller;
use App\Filament\Resources\Dosens\Support\PdfTextExtractor;
use App\Filament\Resources\FacilityPhotos\FacilityPhotoResource;
use App\Filament\Resources\FacilityPhotos\Pages\CreateFacilityPhoto;
use App\Filament\Resources\FacilityPhotos\Pages\EditFacilityPhoto;
use App\Filament\Resources\FacilityPhotos\Pages\ListFacilityPhotos;
use App\Filament\Resources\HmsActivities\HmsActivityResource;
use App\Filament\Resources\HmsActivities\Pages\CreateHmsActivity;
use App\Filament\Resources\HmsActivities\Pages\EditHmsActivity;
use App\Filament\Resources\HmsActivities\Pages\ListHmsActivities;
use App\Filament\Resources\KerjaPraktiks\KerjaPraktikResource;
use App\Filament\Resources\KerjaPraktiks\Pages\CreateKerjaPraktik;
use App\Filament\Resources\KerjaPraktiks\Pages\EditKerjaPraktik;
use App\Filament\Resources\KerjaPraktiks\Pages\ListKerjaPraktiks;
use App\Filament\Resources\KurikulumItems\KurikulumItemResource;
use App\Filament\Resources\KurikulumItems\Pages\CreateKurikulumItem;
use App\Filament\Resources\KurikulumItems\Pages\EditKurikulumItem;
use App\Filament\Resources\KurikulumItems\Pages\ListKurikulumItems;
use App\Filament\Resources\Laboratoriums\LaboratoriumResource;
use App\Filament\Resources\Laboratoriums\Pages\CreateLaboratorium;
use App\Filament\Resources\Laboratoriums\Pages\EditLaboratorium;
use App\Filament\Resources\Laboratoriums\Pages\ListLaboratoriums;
use App\Filament\Resources\PesertaKerjaPraktiks\Pages\CreatePesertaKerjaPraktik;
use App\Filament\Resources\PesertaKerjaPraktiks\Pages\EditPesertaKerjaPraktik;
use App\Filament\Resources\PesertaKerjaPraktiks\Pages\ListPesertaKerjaPraktiks;
use App\Filament\Resources\PesertaKerjaPraktiks\PesertaKerjaPraktikResource;
use App\Filament\Resources\KemahasiswaanItems\KemahasiswaanResource;
use App\Filament\Resources\KemahasiswaanItems\Pages\CreateKemahasiswaanItem;
use App\Filament\Resources\KemahasiswaanItems\Pages\EditKemahasiswaanItem;
use App\Filament\Resources\KemahasiswaanItems\Pages\ListKemahasiswaanItems;
use App\Filament\Resources\Mitras\MitraResource;
use App\Filament\Resources\Mitras\Pages\CreateMitra;
use App\Filament\Resources\Mitras\Pages\EditMitra;
use App\Filament\Resources\Mitras\Pages\ListMitras;
use App\Filament\Resources\Penelitians\Pages\CreatePenelitian;
use App\Filament\Resources\Penelitians\Pages\EditPenelitian;
use App\Filament\Resources\Penelitians\Pages\ListPenelitians;
use App\Filament\Resources\Penelitians\PenelitianResource;
use App\Filament\Resources\Pengabdians\Pages\CreatePengabdian;
use App\Filament\Resources\Pengabdians\Pages\EditPengabdian;
use App\Filament\Resources\Pengabdians\Pages\ListPengabdians;
use App\Filament\Resources\Pengabdians\PengabdianResource;
use App\Filament\Resources\Prestasis\Pages\CreatePrestasi;
use App\Filament\Resources\Prestasis\Pages\EditPrestasi;
use App\Filament\Resources\Prestasis\Pages\ListPrestasis;
use App\Filament\Resources\Prestasis\PrestasiResource;
use App\Filament\Resources\ProsesPublikasis\Pages\CreateProsesPublikasi;
use App\Filament\Resources\ProsesPublikasis\Pages\EditProsesPublikasi;
use App\Filament\Resources\ProsesPublikasis\Pages\ListProsesPublikasis;
use App\Filament\Resources\ProsesPublikasis\ProsesPublikasiResource;
use App\Filament\Resources\KalenderAkademiks\KalenderAkademikResource;
use App\Filament\Resources\KalenderAkademiks\Pages\CreateKalenderAkademik;
use App\Filament\Resources\KalenderAkademiks\Pages\EditKalenderAkademik;
use App\Filament\Resources\KalenderAkademiks\Pages\ListKalenderAkademiks;
use App\Filament\Resources\KknActivities\KknActivityResource;
use App\Filament\Resources\KknActivities\Pages\CreateKknActivity;
use App\Filament\Resources\KknActivities\Pages\EditKknActivity;
use App\Filament\Resources\KknActivities\Pages\ListKknActivities;
use App\Filament\Resources\SiteSettings\Pages\CreateSiteSetting;
use App\Filament\Resources\SiteSettings\Pages\EditSiteSetting;
use App\Filament\Resources\SiteSettings\Pages\ListSiteSettings;
use App\Filament\Resources\SiteSettings\SiteSettingResource;
use App\Filament\Resources\SkripsiMonitorings\Pages\CreateSkripsiMonitoring;
use App\Filament\Resources\SkripsiMonitorings\Pages\EditSkripsiMonitoring;
use App\Filament\Resources\SkripsiMonitorings\Pages\ListSkripsiMonitorings;
use App\Filament\Resources\SkripsiMonitorings\SkripsiMonitoringResource;
use App\Filament\Resources\TenagaKependidikans\Pages\CreateTenagaKependidikan;
use App\Filament\Resources\TenagaKependidikans\Pages\EditTenagaKependidikan;
use App\Filament\Resources\TenagaKependidikans\Pages\ListTenagaKependidikans;
use App\Filament\Resources\TenagaKependidikans\TenagaKependidikanResource;
use App\Filament\Resources\Users\UserResource;
use App\Filament\Widgets\AnalitikKontenWidget;
use App\Filament\Widgets\KomposisiKontenWidget;
use App\Filament\Widgets\PanduanCepatWidget;
use App\Filament\Widgets\ProdiStatsWidget;
use App\Filament\Widgets\WelcomeHeroWidget;
use App\Models\AdministrasiSurat;
use App\Models\Agenda;
use App\Models\Article;
use App\Models\Buku;
use App\Models\DefenseSchedule;
use App\Models\DokumentasiKerjaPraktik;
use App\Models\Dosen;
use App\Models\FacilityPhoto;
use App\Models\HmsActivity;
use App\Models\KalenderAkademik;
use App\Models\KemahasiswaanItem;
use App\Models\KerjaPraktik;
use App\Models\KknActivity;
use App\Models\KurikulumItem;
use App\Models\Laboratorium;
use App\Models\PesertaKerjaPraktik;
use App\Models\Mitra;
use App\Models\Penelitian;
use App\Models\Pengabdian;
use App\Models\Prestasi;
use App\Models\ProsesPublikasi;
use App\Models\SiteSetting;
use App\Models\SkripsiMonitoring;
use App\Models\TenagaKependidikan;
use App\Models\User;
use Database\Seeders\AgendaSeeder;
use Database\Seeders\ArticleSeeder;
use Database\Seeders\BukuSeeder;
use Database\Seeders\DosenSeeder;
use Database\Seeders\FacilityPhotoSeeder;
use Database\Seeders\KemahasiswaanItemSeeder;
use Database\Seeders\PenelitianSeeder;
use Database\Seeders\PengabdianSeeder;
use Database\Seeders\PrestasiSeeder;
use Database\Seeders\SiteSettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class DynamicContentCmsTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeders_populate_real_data_and_public_pages_render(): void
    {
        Storage::fake('public');

        $this->seed([
            SiteSettingSeeder::class,
            ArticleSeeder::class,
            PenelitianSeeder::class,
            PengabdianSeeder::class,
            BukuSeeder::class,
            PrestasiSeeder::class,
            DosenSeeder::class,
            FacilityPhotoSeeder::class,
            AgendaSeeder::class,
            KemahasiswaanItemSeeder::class,
        ]);

        $this->assertSame(17, Article::count());
        $this->assertSame(1, SiteSetting::count());
        $this->assertSame(37, Penelitian::count());
        $this->assertSame(12, Pengabdian::count());
        $this->assertSame(28, Buku::count());
        $this->assertSame(8, Prestasi::count());
        $this->assertSame(24, Dosen::count());
        $this->assertSame(43, FacilityPhoto::count());
        $this->assertSame(5, Agenda::count());
        $this->assertSame(2, KemahasiswaanItem::count());

        $this->get('/')
            ->assertOk()
            ->assertSee('Program Studi Teknik Sipil')
            ->assertSee('Sorotan Utama')
            ->assertSee('Civil National Expo 2027')
            ->assertDontSee(route('kerja-praktik'), false)
            ->assertSee(route('ruang-komunal-mahasiswa'), false)
            ->assertSee('Ruang Komunal Mahasiswa')
            ->assertSeeInOrder([
                '<span>Kerja Praktik</span>',
                route('alur-pengurusan-kerja-praktik'),
                route('dokumentasi-kerja-praktik'),
            ], false)
            ->assertDontSee(route('daftar-kerja-praktik'), false)
            ->assertSeeInOrder([
                '<span>Skripsi</span>',
                route('alur-pengurusan-skripsi'),
                route('jadwal-sidang-skripsi'),
                route('seminar-proposal'),
                route('seminar-hasil'),
                route('sidang-akhir'),
                '<span>Kelulusan Jalur Publikasi Nasional/International</span>',
                route('alur-kelulusan-jalur-publikasi'),
                route('naskah-akademik-kelulusan-jalur-publikasi'),
                route('informasi-proses-publikasi'),
            ], false)
            ->assertSeeInOrder([
                route('penelitian'),
                route('pengabdian'),
                route('kolaborasi'),
                'https://jurnal.unsil.ac.id/index.php/akselerasi/id',
            ], false)
            ->assertDontSee('/karya-dosen', false)
            ->assertSeeInOrder([
                '<span>Karya Dosen</span>',
                route('buku'),
                route('publikasi'),
            ], false)
            ->assertSeeInOrder([
                route('auditorium'),
                route('ruang-seminar'),
                route('ruang-sidang'),
                route('ruang-rapat'),
            ], false);

        $this->get('/karya-dosen')->assertNotFound();

        $beritaPage1 = $this->get('/berita')->assertOk();
        $beritaPage1->assertDontSee('Berita Sebelumnya');
        $beritaPage1->assertSee('Civil National Expo 2027: Peluang Mahasiswa Teknik Sipil UNSIL Berkompetisi di Lomba Nasional Bidang Teknik Sipil');
        $beritaPage1->assertSee('UNSIL Lepas Peserta KKN Periode 1 T.A. 2026/2027 Secara Daring, Usung Tema Pemberdayaan Masyarakat Desa di Era Industri 4.0');
        $beritaPage1->assertSee('Audit Mutu Internal (AMI) Teknik Sipil oleh Lembaga Penjaminan Mutu dan Pengembangan Pelajaran (LPMPP) UNSIL');
        $beritaPage1->assertSee('Workshop Penguatan Kurikulum Teknik Sipil Berbasis Outcome-Based Education (OBE)');
        $beritaPage1->assertDontSee('Tim Tirta Adhipermana Teknik Sipil UNSIL Menyabet Juara 1');
        $this->assertSame(8, substr_count($beritaPage1->getContent(), '<article class="bg-white rounded-xl'));

        $beritaPage2 = $this->get('/berita?page=2')->assertOk();
        $beritaPage2->assertSee('Workshop Penulisan Artikel Submit to Journal International Q1 (PASTI-Q1) Tahun 2026, Universitas Pakuan, Bogor, 29 September - 2 Oktober 2026');
        $beritaPage2->assertSee('Seminar Studi dan Bekerja di Jepang: Program Beasiswa Studi Jepang di Auditorium Fakultas Teknik UNSIL');
        $beritaPage2->assertSee('kuliah-tamu-bim-2026.jpg', false);
        $beritaPage2->assertDontSee('Pelepasan Calon Wisudawan Sarjana Teknik Sipil');
        $this->assertSame(8, substr_count($beritaPage2->getContent(), '<article class="bg-white rounded-xl'));

        $beritaPage3 = $this->get('/berita?page=3')->assertOk();
        $beritaPage3->assertSee('Tim Tirta Adhipermana Teknik Sipil UNSIL Menyabet Juara 1');
        $this->assertSame(1, substr_count($beritaPage3->getContent(), '<article class="bg-white rounded-xl'));

        $this->get('/berita/detail/civil-national-expo-2027-lomba-nasional-teknik-sipil')
            ->assertOk()
            ->assertSee('Lomba Beton Nasional ke-31')
            ->assertSee('Lomba Analisis Geoteknik')
            ->assertSee('Lomba Analisis Transportasi')
            ->assertSee('linktr.ee/civilnationalexpountar')
            ->assertSee('Arib Putra Widodo')
            ->assertSee('images/civil-national-expo-2027.jpg');

        $this->get('/berita/detail/peluncuran-kkn-unsil-periode-1-tahun-akademik-2026-2027')
            ->assertOk()
            ->assertSee('Prof. Dr. Eng. Ir. Aripin, IPU., ASEAN Eng.')
            ->assertSee('Agianto Ahmad Tahir, S.STP., M.Si.')
            ->assertSee('dr. Uus Supangat, M.KM.')
            ->assertDontSee('images/kkn-2026/banner-tema.jpg')
            ->assertDontSee('images/kkn-2026/zoom-sambutan-lppm.jpg')
            ->assertDontSee('images/kkn-2026/zoom-sambutan-irani.jpg')
            ->assertDontSee('images/kkn-2026/zoom-lppm-mc.jpg')
            ->assertSeeInOrder([
                'images/kkn-2026/poster.jpg',
                'images/kkn-2026/foto-bimbingan-1.jpg',
                'images/kkn-2026/foto-bimbingan-2.jpg',
                'images/kkn-2026/zoom-pimpinan-daerah.jpg',
            ], false)
            ->assertSee('object-position: 50% 62%;')
            ->assertSee('videos/kkn-2026/pelepasan-kkn-1.mp4')
            ->assertSee('videos/kkn-2026/pelepasan-kkn-2.mp4');

        $this->get('/kkn')
            ->assertOk()
            ->assertSee('UNSIL Lepas Peserta KKN Periode 1 T.A. 2026/2027 Secara Daring, Usung Tema Pemberdayaan Masyarakat Desa di Era Industri 4.0')
            ->assertDontSee('Suasana Zoom Meeting pelepasan peserta KKN')
            ->assertDontSee('Pemandu acara Pelepasan Peserta KKN')
            ->assertDontSee('Wilayah Penyerahan')
            ->assertDontSee('Fokus Program Kerja')
            ->assertDontSee('object-bottom')
            ->assertSee('images/kkn-2026/zoom-pimpinan-daerah.jpg')
            ->assertSee('images/kkn-2026/zoom-pelepasan.jpg')
            ->assertDontSee('images/kkn-2026/banner-tema.jpg')
            ->assertDontSee('images/kkn-2026/zoom-sambutan-lppm.jpg')
            ->assertDontSee('images/kkn-2026/zoom-sambutan-irani.jpg')
            ->assertDontSee('images/kkn-2026/zoom-lppm-mc.jpg')
            ->assertSeeInOrder([
                'images/kkn-2026/poster.jpg',
                'images/kkn-2026/foto-bimbingan-1.jpg',
                'images/kkn-2026/foto-bimbingan-2.jpg',
                'images/kkn-2026/zoom-pimpinan-daerah.jpg',
            ], false)
            ->assertSee('object-position: 50% 62%;')
            ->assertSee('videos/kkn-2026/pelepasan-kkn-1.mp4')
            ->assertSee('videos/kkn-2026/pelepasan-kkn-2.mp4');

        $this->get('/berita/detail/audit-mutu-internal-ami-teknik-sipil-lpmpp-unsil-2026')
            ->assertOk()
            ->assertSee('images/ami-lpmpp-2026/foto-1.jpg')
            ->assertSee('images/ami-lpmpp-2026/foto-2.jpg')
            ->assertSee('images/ami-lpmpp-2026/foto-3.jpg')
            ->assertDontSee('Sesi foto bersama jajaran dosen Program Studi S-1 Teknik Sipil')
            ->assertDontSee('Pemeriksaan dan klarifikasi dokumen evaluasi diri')
            ->assertDontSee('tridarma perguruan tinggi—meliputi');

        $this->get('/berita/detail/workshop-penulisan-artikel-jurnal-internasional-q1-pasti-2026')
            ->assertOk()
            ->assertSee('images/workshop-jurnal-q1/foto-1.jpg')
            ->assertSee('images/workshop-jurnal-q1/foto-3.jpg')
            ->assertSee('images/workshop-jurnal-q1/foto-8.jpg')
            ->assertDontSee('saat registrasi peserta Workshop PASTI-Q1 di Bogor.')
            ->assertDontSee('Sesi foto bersama peserta dan pendamping penulisan artikel jurnal internasional kuartil Q1 di panggung ballroom acara.');

        $this->get('/berita/workshop-penulisan-artikel-jurnal-internasional-q1-pasti-2026')
            ->assertOk()
            ->assertSee('Workshop Penulisan Artikel Submit to Journal International Q1 (PASTI-Q1) Tahun 2026, Universitas Pakuan, Bogor, 29 September - 2 Oktober 2026')
            ->assertSee('images/workshop-jurnal-q1/foto-3.jpg')
            ->assertSee('images/workshop-jurnal-q1/foto-8.jpg')
            ->assertDontSee('saat registrasi peserta Workshop PASTI-Q1 di Bogor.');

        $this->get('/berita/detail/seminar-studi-dan-bekerja-di-jepang-ft-unsil-2026')
            ->assertOk()
            ->assertSee('Seminar Studi dan Bekerja di Jepang')
            ->assertSee('Mr. Yokoyama Arata')
            ->assertSee('First Study Osaka, Japan')
            ->assertSee('25 September 2026')
            ->assertSee('images/seminar-jepang-2026/foto-1.jpg')
            ->assertSee('images/seminar-jepang-2026/foto-2.jpg')
            ->assertSee('images/seminar-jepang-2026/foto-3.jpg');

        $this->get('/berita/seminar-internasional-indonesia-taiwan-2026')
            ->assertOk()
            ->assertSee('images/seminar-taiwan/seminar-taiwan-auditorium.jpg')
            ->assertDontSee('Suasana auditorium dipadati mahasiswa Teknik Sipil UNSIL saat pembukaan seminar internasional.')
            ->assertDontSee('moderator Intan Nursikha Rahma');
        $this->get('/publikasi')->assertOk();
        $this->get('/kerja-praktik')
            ->assertOk()
            ->assertSee('Kerja Praktik')
            ->assertSeeInOrder([
                'No',
                'Nama Mahasiswa',
                'NPM',
                'Angkatan',
                'Nama Perusahaan',
                'Dosen Wali',
                'Dosen Penguji',
                'Dosen Pembimbing Lapangan',
                'Waktu Pelaksanaan',
                'Status',
            ]);
        $layananStudent = User::factory()->create([
            'npm' => '217002901',
            'role' => User::ROLE_MAHASISWA,
            'is_active' => true,
            'is_verified' => true,
        ]);

        $this->get('/alur-pengurusan-kerja-praktik')->assertOk();
        $this->get('/daftar-kerja-praktik')->assertRedirect(route('administrasi', ['tab' => 'kp']));
        $this->actingAs($layananStudent, 'layanan');
        $this->get('/dokumentasi-kerja-praktik')
            ->assertOk()
            ->assertSee('Dokumentasi Kerja Praktik')
            ->assertDontSee('Galeri Kerja Praktik')
            ->assertDontSee('Galeri Kegiatan')
            ->assertSee('Angkatan 2023 (0)')
            ->assertSee('Angkatan 2024 (0)')
            ->assertSee('Angkatan 2025 (0)')
            ->assertSee('Angkatan 2026 (0)');

        $kpPhoto2023 = DokumentasiKerjaPraktik::create([
            'angkatan' => '2023',
            'media_type' => 'foto',
            'judul' => 'KP Proyek Jembatan 2023',
            'media_file' => 'images/lab-civil.jpg',
            'caption' => 'Mahasiswa KP Angkatan 2023',
            'is_published' => true,
        ]);
        $kpVideo2024 = DokumentasiKerjaPraktik::create([
            'angkatan' => '2024',
            'media_type' => 'video',
            'judul' => 'Video KP Bendungan 2024',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'caption' => 'Video KP Angkatan 2024',
            'is_published' => true,
        ]);

        $this->get('/dokumentasi-kerja-praktik')
            ->assertOk()
            ->assertSee('lg:grid-cols-3', false)
            ->assertSee('Semua Angkatan (2)')
            ->assertSee('Angkatan 2023 (1)')
            ->assertSee('Angkatan 2024 (1)')
            ->assertSee('Angkatan 2025 (0)')
            ->assertSee('Angkatan 2026 (0)')
            ->assertSee('data-angkatan="2023"', false)
            ->assertSee('data-angkatan="2024"', false)
            ->assertSee('Video Kerja Praktik')
            ->assertSee('https://www.youtube.com/embed/dQw4w9WgXcQ', false);

        $kpPhoto2023->delete();
        $kpVideo2024->delete();
        $this->get('/alur-pengurusan-skripsi')->assertOk()->assertSee('Alur Pengurusan Skripsi');
        $this->get('/fasilitas')
            ->assertOk()
            ->assertSee('images/kelas-1.jpg', false)
            ->assertSee('images/aula-1.jpg', false)
            ->assertSee('images/auditorium-1.jpg', false)
            ->assertSee('images/ruang-seminar-1.jpg', false)
            ->assertSee('images/ruang-sidang-1.jpg', false)
            ->assertSee('images/ruang-komunal-2.jpg', false)
            ->assertSee('Ruang Komunal Mahasiswa');
        $this->get('/ruang-seminar')
            ->assertOk()
            ->assertSee('Galeri Ruang Seminar')
            ->assertDontSee('images/ruang-seminar-2.jpg', false)
            ->assertSee('images/ruang-seminar-1.jpg', false);
        $this->get('/kelas')
            ->assertOk()
            ->assertSee('Galeri Ruang Kelas')
            ->assertDontSee('images/kelas-2.jpg', false)
            ->assertSee('images/kelas-1.jpg', false)
            ->assertSee('images/kelas-3.jpg', false);
        $this->get('/aula')
            ->assertOk()
            ->assertSee('Galeri Ruang Aula')
            ->assertDontSee('Fasilitas &amp; Keunggulan Aula', false)
            ->assertDontSee('Kapasitas 300 Kursi')
            ->assertSee('sm:col-span-2 sm:w-[calc(50%-0.75rem)] sm:mx-auto', false)
            ->assertSee('images/aula-1.jpg', false);
        $this->get('/ruang-sidang')
            ->assertOk()
            ->assertSee('Galeri Ruang Sidang')
            ->assertDontSee('images/ruang-sidang-3.jpg', false)
            ->assertDontSee('images/ruang-sidang-4.jpg', false)
            ->assertSeeInOrder([
                'images/ruang-sidang-1.jpg',
                'images/ruang-sidang-2.jpg',
            ], false);
        $this->get('/ruang-konsentrasi-keahlian')
            ->assertOk()
            ->assertSee('Galeri Konsentrasi Bidang Keahlian (KBK)')
            ->assertSee('images/ruang-kbk-1.jpg', false)
            ->assertSee('images/ruang-kbk-2.jpg', false)
            ->assertDontSee('images/ruang-kbk-3.jpg', false)
            ->assertDontSee('images/ruang-kbk-4.jpg', false);
        $this->get('/ruang-komunal-mahasiswa')
            ->assertOk()
            ->assertSee('Galeri Ruang Komunal Mahasiswa')
            ->assertSee('lg:grid-cols-3', false)
            ->assertDontSee('images/ruang-komunal-1.jpg', false)
            ->assertDontSee('images/ruang-komunal-3.jpg', false)
            ->assertDontSee('images/ruang-komunal-6.jpg', false)
            ->assertDontSee('images/ruang-komunal-7.jpg', false)
            ->assertSeeInOrder([
                'images/ruang-komunal-2.jpg',
                'images/ruang-komunal-4.jpg',
                'images/ruang-komunal-5.jpg',
                'images/ruang-komunal-8.jpg',
                'images/ruang-komunal-9.jpg',
                'images/ruang-komunal-10.jpg',
            ], false);
        $this->get('/kantin')
            ->assertOk()
            ->assertSee('Galeri Kantin')
            ->assertSee('grid-cols-1 sm:grid-cols-2 gap-6', false)
            ->assertDontSee('lg:grid-cols-3', false)
            ->assertSee('images/kantin-1.jpg', false)
            ->assertSee('images/kantin-9.jpg', false)
            ->assertDontSee('images/kantin-2.jpg', false);
        $this->get('/ruang-rapat')
            ->assertOk()
            ->assertSee('Galeri Ruang Rapat')
            ->assertSee('images/ruang-rapat-1.jpg', false)
            ->assertSee('images/ruang-rapat-3.jpg', false)
            ->assertDontSee('images/ruang-rapat-2.jpg', false)
            ->assertDontSee('images/ruang-rapat-4.jpg', false);
        $this->get('/auditorium')
            ->assertOk()
            ->assertSee('Galeri Ruang Auditorium')
            ->assertDontSee('Fasilitas Ruang Seminar &amp; Sidang', false)
            ->assertDontSee('Kapasitas 60–100 Orang')
            ->assertSee('sm:col-span-2 sm:w-[calc(50%-0.75rem)] sm:mx-auto', false)
            ->assertSeeInOrder([
                'images/auditorium-1.jpg',
                'images/auditorium-2.jpg',
                'images/auditorium-3.jpg',
                'images/auditorium-4.jpg',
                'images/auditorium-5.jpg',
            ], false);
        $this->get('/tenaga-kependidikan')
            ->assertOk()
            ->assertSee('Tenaga Kependidikan')
            ->assertSee('Semua Tendik (2)')
            ->assertSee('Pranata Laboratorium (2)')
            ->assertSee('Tazkiatunafs Sholihah, S.T.')
            ->assertSee('Pranata Laboratorium Pendidikan Ahli Pertama')
            ->assertSee('Cucu Saepudin, S.T.')
            ->assertSee('Laboran Teknik Sipil')
            ->assertSeeInOrder(['Cucu Saepudin, S.T.', 'Tazkiatunafs Sholihah, S.T.'])
            ->assertSee('images/tendik/cucu-saepudin.jpg', false)
            ->assertSee('images/tendik/tazkiatunafs-sholihah.jpg', false)
            ->assertSee(route('tenaga-kependidikan.show', 'tazkiatunafs-sholihah'), false)
            ->assertSee(route('tenaga-kependidikan.show', 'cucu-saepudin'), false);

        $this->get('/tenaga-kependidikan/tazkiatunafs-sholihah')
            ->assertOk()
            ->assertSee('Tazkiatunafs Sholihah, S.T.')
            ->assertSee('images/tendik/tazkiatunafs-sholihah.jpg', false)
            ->assertSee('199807272025062013')
            ->assertSee('Bandingan Analisis Gagal Lahan Pada Daerah Irigasi Cimulu')
            ->assertSee('Proyek Bendungan Leuwikeris Paket 4');

        $this->get('/tenaga-kependidikan/cucu-saepudin')
            ->assertOk()
            ->assertSee('Cucu Saepudin, S.T.')
            ->assertSee('Laboran Teknik Sipil')
            ->assertSee('images/tendik/cucu-saepudin.jpg', false)
            ->assertSee('cucusaepudin28@gmail.com')
            ->assertSee('Campuran beton mutu tinggi 55 MPa dengan bahan tambah Sikamen')
            ->assertSee('Gedung Asrama (5 Lantai) Pesantren Al-Idrisiyyah Cisayong')
            ->assertDontSee('3206271907880005')
            ->assertDontSee('Pacihayan');
        $this->actingAs($layananStudent, 'layanan');
        $this->get('/seminar-proposal')->assertOk();
        $this->get('/seminar-hasil')->assertOk();
        $this->get('/sidang-akhir')->assertOk();

        $this->get('/penelitian')
            ->assertOk()
            ->assertSee('Natural Hazards Research')
            ->assertSee('Pemali River Basin')
            ->assertSee('Issue 2 (pp. 449–463), June 2026 (Published Online: 22 October 2025)')
            ->assertSee('Nomor 2, Januari 2026')
            ->assertSee('International Open Access Journal')
            ->assertSee('SINTA · Akses Terbuka')
            ->assertDontSee('Issue 2 (Hlm.')
            ->assertDontSee('Issue 1 (Hlm.')
            ->assertDontSee('SINTA · Open Access')
            ->assertSee('grid-cols-1 gap-4', false)
            ->assertDontSee('md:grid-cols-2', false)
            ->assertSee('id="risetSearchInput"', false)
            ->assertSee('id="risetDosenFilter"', false)
            ->assertSee('Semua Dosen (37)')
            ->assertSee('Andhy Romdani, S.T., M.Eng., Ph.D. (24)')
            ->assertSee('Sri Wanto, S.T., M.T. (13)')
            ->assertSee('Dr. Ir. Empung, S.T., M.T. (5)')
            ->assertSee('Ir. Hendra, S.T., M.Sc. (2)')
            ->assertSee('Dosen UNSIL:')
            ->assertSee('data-filter-dosen="empung"', false)
            ->assertSee('data-filter-dosen="sri-wanto"', false)
            ->assertSee('Bibliometric review of weather-resistant rubber adhesive joints for sustainable infrastructure applications')
            ->assertSee('Seismic Retrofit of Existing Steel Buildings for Resilient and Sustainable Infrastructure: A Comparative Study of X and V-Bracing')
            ->assertSee('Kinerja Aspal Porus Termodifikasi Gilsonite: Penilaian Ketahanan Campuran')
            ->assertSee('Perencanaan Struktur Gedung Serbaguna Menggunakan Elemen Struktur Baja')
            ->assertSee('jurnal-covers/iop_ees.jpg', false)
            ->assertSee('jurnal-covers/e3s_conferences.jpg', false)
            ->assertSee('jurnal-covers/reinforcement_review.png', false)
            ->assertSee('jurnal-covers/snts_yapis_2026.jpg', false)
            ->assertSee('jurnal-covers/jvkt_unm.jpg', false)
            ->assertSee('jurnal-covers/jtera_polteksmi.png', false)
            ->assertSee('jurnal-covers/jri_unwir.jpg', false)
            ->assertSee('jurnal-covers/semnastera_2025.jpg', false)
            ->assertSee('jurnal-covers/semnastera_2024.png', false)
            ->assertSee('jurnal-covers/snts_yapis_2025.jpg', false)
            ->assertSee('jurnal-covers/akselerasi_cover.jpg', false)
            ->assertSee('jurnal-covers/jar_litpam.png', false)
            ->assertSee('jurnal-covers/aip_proceedings.jpg', false)
            ->assertSee('id="risetPagination"', false)
            ->assertSee('const PER_PAGE = 5;', false)
            ->assertSee('SCOPUS (11)')
            ->assertSee('SINTA (18)')
            ->assertSee('Prosiding (8)');

        $this->get('/pengabdian')
            ->assertOk()
            ->assertSee('DHIGANA')
            ->assertSee('Optimalisasi Pekarangan Rumah dengan Kebun Gizi')
            ->assertSee('Khitanan Massal bagi Anak Kurang Mampu')
            ->assertSee('Nomor 1 (Hlm. 156–174), Mei 2026')
            ->assertSee('Nomor 2 (Hlm. 250–258), Desember 2025')
            ->assertSee('Jurnal PkM · Akses Terbuka')
            ->assertDontSee('Optimizing Home Yards')
            ->assertDontSee('Mass Circumcision for Unprosperous Children')
            ->assertDontSee('Issue 2 (Hlm.')
            ->assertDontSee('Issue 2 (pp.')
            ->assertDontSee('Issue 1 (Hlm.')
            ->assertDontSee('Community Service Publication')
            ->assertDontSee('Jurnal PkM · Open Access')
            ->assertSee('grid-cols-1 gap-4', false)
            ->assertDontSee('md:grid-cols-2', false)
            ->assertSee('id="abmasSearchInput"', false)
            ->assertSee('id="abmasDosenFilter"', false)
            ->assertSee('Sri Wanto, S.T., M.T. (3)')
            ->assertSee('Edukasi Keselamatan dan Kesehatan Kerja pada Petugas dan Pemulung di TPA Ciangir')
            ->assertSee('Edukasi Desain Rumah Sederhana Tahan Gempa Berbasis Simulasi SeismoBuild')
            ->assertSee('jurnal-covers/abdimas_galuh.jpg', false)
            ->assertSee('jurnal-covers/jurnal_solma.png', false)
            ->assertSee('jurnal-covers/pengabdian_siliwangi.jpg', false)
            ->assertSee('id="abmasPagination"', false)
            ->assertSee('Jurnal PkM (8)')
            ->assertSee('SINTA (4)');

        $this->get('/buku')
            ->assertOk()
            ->assertSee('Buku Referensi &amp; Monograf (24)', false)
            ->assertSee('Fiksi / Sastra (4)')
            ->assertSee('Drainase Perkotaan')
            ->assertSee('978-634-7526-35-9')
            ->assertSee('Effy Hidayaty')
            ->assertSee('Eris Nur Dirman')
            ->assertSee('drainase-perkotaan.jpg', false)
            ->assertSee('Mekanika Bahan')
            ->assertSee('978-634-7214-53-9')
            ->assertSee('Sri Agustin')
            ->assertSee('Akbar Ela Heka')
            ->assertSee('mekanika-bahan.jpg', false)
            ->assertSee('Teknologi Beton')
            ->assertSee('978-634-7905-78-9')
            ->assertSee('Hermon Frederik Tambunan')
            ->assertSee('Bernaditha Catur Marina')
            ->assertSee('teknologi-beton.jpg', false)
            ->assertSee('Dasar-Dasar Survey dan Pemetaan')
            ->assertSee('978-634-7214-92-8')
            ->assertSee('/storage/buku-covers/dasar-dasar-survey-dan-pemetaan.jpg', false)
            ->assertSee('Manajemen Proyek')
            ->assertSee('978-623-8722-77-8')
            ->assertSee('/storage/buku-covers/manajemen-proyek.jpg', false)
            ->assertSee('Buku Referensi')
            ->assertSee('Monograf')
            ->assertDontSee('Buku Ajar &amp; Non-Fiksi', false)
            ->assertDontSee('>Non-Fiksi<', false)
            ->assertSee('Konstruksi Struktur Jembatan')
            ->assertSee('978-634-7526-24-3')
            ->assertSee('Manajemen Sungai dan Banjir')
            ->assertSee('978-623-8221-10-3')
            ->assertSee('Andhy Romdani, S.T., M.Eng., Ph.D.')
            ->assertSee('Mukhlisin, M. Ridha Al Mustafa, Andi Sahputra Depari, Muhammad Idris Juradi, Ratnah')
            ->assertSee('Muhammad Nadir, Paharuddin, Syatir Suaib, Nur Aulia, Hamriani Ryka, Irwan, Beny Harjadi, Shanti Astri Noviani, Hadi Surya Wibawanto Sunarwadi')
            ->assertDontSee('Dr. Ir. Mukhlisin')
            ->assertDontSee('Ir. Muhammad Nadir')
            ->assertDontSee('Ivana Christine Sembiring Brahmana');

        $this->get('/prestasi-mahasiswa')
            ->assertOk()
            ->assertSee('Tirta Adhipermana')
            ->assertSee('https://unsil.ac.id/2023/11/09/tim-tirta-adhipermana-jurusan-teknik-sipil-universitas-siliwangi-menyabet-juara-1-national-paper-competition-npc-2023/', false)
            ->assertDontSee('Kolaborasi Riset Teknik Sipil UNSIL dalam Penanganan Sedimentasi Segara Anakan')
            ->assertDontSee('Babak Final National Bridge Design Competition dalam Ajang Bergengsi SCIENCE 2026')
            ->assertDontSee('Seminar Nasional SCIENCE 2026 Himpunan Mahasiswa Sipil UNSIL Angkat Strategi Pembangunan Jalan Tol Berkelanjutan')
            ->assertSee('Fahmi Rahmat Amanulloh, Mahasiswa Unsil Berhasil Terbitkan Tiga Jurnal Internasional')
            ->assertSee('object-[center_65%]', false)
            ->assertSee('Radar Tasik')
            ->assertSee('radartasik.id')
            ->assertSee('KIP Kuliah')
            ->assertSee('https://radartasik.id/2025/10/26/fahmi-rahmat-amanulloh-mahasiswa-unsil-berhasil-terbitkan-tiga-jurnal-internasional/', false)
            ->assertSee('Muhammad Raka El Ghifari: Lulusan Teknik Sipil Unsil Taklukkan Dua Jurnal Internasional Bereputasi Scopus')
            ->assertSee('Website UNSIL')
            ->assertSee('unsil.ac.id')
            ->assertSee('The International Journal of River Basin Management')
            ->assertSee('https://unsil.ac.id/2025/08/22/muhammad-raka-el-ghifari-lulusan-teknik-sipil-unsil-taklukkan-dua-jurnal-internasional-bereputasi-scopus/', false)
            ->assertSee('M. Raka El Ghifari, Wisudawan Unsil Tasikmalaya Sukses Tembus Panggung Akademik Dunia')
            ->assertSee('Kabar Tasikmalaya')
            ->assertSee('kabartasikmalaya.pikiran-rakyat.com')
            ->assertSee('https://kabartasikmalaya.pikiran-rakyat.com/kabar-tasikmalaya/pr-3259590696/m-raka-el-ghifari-wisudawan-unsil-tasikmalaya-sukses-tembus-panggung-akademik-dunia', false)
            ->assertSee('Firman Abdurrohman')
            ->assertSee('https://unsil.ac.id/2018/05/17/program-kreatifitas-mahasiswa-pkm-jalur-sutra-bulak-laut/', false)
            ->assertSee('Daftar Delegasi Lomba Mahasiswa')
            ->assertSee('Semua (26)')
            ->assertSee('Balsa Bridge Competition (18)')
            ->assertSee('Lomba AutoCAD (1)')
            ->assertSee('Lomba Tender (4)')
            ->assertSee('Lomba KTI (3)')
            ->assertSee('BEBEN MUHAMMAD ARIFIN')
            ->assertSee('247011111110')
            ->assertSee('PRABU KARTAJASA')
            ->assertSee('PRABU TRIJAYA SILIWANGI')
            ->assertSee('GHIFAR MUZANI FARUQI')
            ->assertSee('PRABU VALERE')
            ->assertSee('Universitas Banten Jaya')
            ->assertSee('SYARAH AZYAN ALILLAH')
            ->assertSee('247011111090')
            ->assertSee('Universitas Gadjah Mada')
            ->assertSee('MELISA NURFADILA')
            ->assertSee('247011111008');

        $this->get('/berita')
            ->assertOk()
            ->assertSee('Seminar Nasional SCIENCE 2026 Himpunan Mahasiswa Sipil UNSIL Angkat Strategi Pembangunan Jalan Tol Berkelanjutan')
            ->assertSee('Babak Final National Bridge Design Competition dalam Ajang Bergengsi SCIENCE 2026');

        $this->get('/berita?page=2')
            ->assertOk()
            ->assertSee('Kolaborasi Riset Teknik Sipil UNSIL dalam Penanganan Sedimentasi Segara Anakan');

        $this->get('/berita/detail/kompetisi-jembatan-nasional-science-2026')
            ->assertOk()
            ->assertSee('https://unsil.ac.id/2026/10/20/himpunan-mahasiswa-sipil-ft-unsil-selenggarakan-babak-final-national-bridge-design-competition-dalam-ajang-bergengsi-science-2026/', false);

        $this->get('/berita/detail/seminar-nasional-science-2026-jalan-tol-berkelanjutan')
            ->assertOk()
            ->assertSee('PT Adhi Karya (Persero) Tbk.')
            ->assertSee('https://unsil.ac.id/2026/10/20/seminar-nasional-science-2026-himpunan-mahasiswa-sipil-unsil-angkat-strategi-pembangunan-jalan-tol-berkelanjutan/', false);

        $this->get('/berita/detail/hathi-fgd-sedimentasi-segara-anakan-teknik-sipil-unsil-2024')
            ->assertOk()
            ->assertSee('10th World Water Forum 2024')
            ->assertSee('https://unsil.ac.id/2024/03/22/pelantikan-pengurus-hathi-cabang-banjar-periode-2024-2027-dan-fgd-penanganan-sedimentasi-segara-anakan-dalam-rangka-hari-air-dunia-ke-32-kerjasama-bbws-citanduy-dengan-jurusan-teknik-sipil-unsil/', false);

        $this->get('/dosen')
            ->assertOk()
            ->assertSee('Andhy Romdani')
            ->assertSee('Rekayasa Sumber Daya Air (6)')
            ->assertSee(route('dosen.indrajathie-aziz'), false);

        $this->get('/dosen/indrajathie-aziz')
            ->assertOk()
            ->assertSee('Indrajathie Aziz, S.T., M.T.')
            ->assertSee('indrajathieaziz@gmail.com')
            ->assertSee('+62 812-2156-8181')
            ->assertSee('https://www.linkedin.com/in/indrajathie', false)
            ->assertSee('Institut Teknologi Nasional (ITENAS) Bandung')
            ->assertSee('Institut Teknologi Bandung (ITB)')
            ->assertSee('Evaluasi Tarif Angkutan Umum Perkotaan (Angkot) Studi Kasus: Kota Bandung')
            ->assertSee('Aria Jasa Reksatama')
            ->assertSee('Karya Alam Selaras Consultant')
            ->assertSee('Program Kota Tanpa Kumuh (KOTAKU)')
            ->assertSee('Manajemen Konstruksi')
            ->assertSee('Akselerasi Jurnal Ilmiah Teknik Sipil')
            ->assertSee('Jurnal SOLMA')
            ->assertSee('SMK Negeri 2 Kota Tasikmalaya');

        $this->get('/dosen/andhy-romdani')
            ->assertOk()
            ->assertSee('Andhy Romdani, S.T., M.Eng., Ph.D.')
            ->assertSee('Lulusan Terbaik Program Pascasarjana Fakultas Teknik')
            ->assertDontSee('Lulusan Terbaik Program Pascasarjana Teknik')
            ->assertDontSee('Bidang Keairan & Kelautan')
            ->assertDontSee('Dasar Rekayasa & Analisis Ilmiah')
            ->assertSee('Manajemen Sungai dan Banjir')
            ->assertSee('6 Hero dan Ancaman Bom di Borobudur')
            ->assertSee('/storage/dosen/andhy-romdani.jpg', false)
            ->assertSeeInOrder([
                'Penghargaan & Rekognisi Kehormatan',
                'Mata Kuliah yang Diampu',
                'Mekanika Fluida',
                'Hidraulika',
                'Irigasi dan Bangunan Air',
                'Rekayasa Sungai',
                'Perencanaan Bendungan',
                'Pengembangan Sumber Daya Air',
                'Teknik Pantai',
                'Perencanaan Pelabuhan',
                'Fisika Teknik',
                'Analisis Numerik',
                'Statistika dan Probabilitas',
                'Rekayasa Lingkungan',
                'Penulisan Ilmiah',
                'Pengalaman Praktis & Industri',
                'Konferensi Internasional',
                'International Reviewer',
                'Journal of Sea Research',
                'Journal of Ocean Engineering',
                'Journal of Continental Shelf',
                'Journal of Coastal Conservation',
                'Journal of Marine Development',
                'Journal of Ocean Dynamics',
                'Journal of Hydrology: Regional Studies',
                'Journal of Natural Hazards Research',
                'Journal of the Transactions on Maritime Science',
                'Pengabdian pada Masyarakat',
                'Pendampingan UMKM Kerajinan Tangan Tasikmalaya',
                'Optimalisasi Pekarangan Rumah dengan Kebun Gizi',
            ])
            ->assertSee('images/jurnal/sea_research.jpg', false)
            ->assertSee('images/jurnal/ocean_engineering.jpg', false)
            ->assertSee('images/jurnal/continental_shelf.jpg', false)
            ->assertSee('images/jurnal/coastal_conservation.png', false)
            ->assertSee('images/jurnal/marine_development.png', false)
            ->assertSee('images/jurnal/ocean_dynamics.jpg', false)
            ->assertSee('images/jurnal/hydrology_regional_studies.jpg', false)
            ->assertSee('images/jurnal/natural_hazards_research.jpg', false)
            ->assertSee('images/jurnal/toms_maritime_science.jpg', false);

        $this->get('/dosen/sri-wanto')
            ->assertOk()
            ->assertSee('Sri Wanto, S.T., M.T.')
            ->assertSee('https://scholar.google.com/citations?user=bhwog9sAAAAJ&amp;hl=en', false)
            ->assertSee('https://sinta.kemdiktisaintek.go.id/authors/profile/6963528', false)
            ->assertSee('13 Karya')
            ->assertSee('3 Kegiatan')
            ->assertSee('Bibliometric review of weather-resistant rubber adhesive joints for sustainable infrastructure applications')
            ->assertSee('Seismic Retrofit of Existing Steel Buildings for Resilient and Sustainable Infrastructure: A Comparative Study of X and V-Bracing')
            ->assertSee('Kinerja Aspal Porus Termodifikasi Gilsonite: Penilaian Ketahanan Campuran')
            ->assertSee('Perencanaan Struktur Gedung Serbaguna Menggunakan Elemen Struktur Baja')
            ->assertSee('Pengabdian pada Masyarakat')
            ->assertSee('Edukasi Desain Rumah Sederhana Tahan Gempa Berbasis Simulasi SeismoBuild')
            ->assertSee('Edukasi Keselamatan dan Kesehatan Kerja pada Petugas dan Pemulung di TPA Ciangir')
            ->assertSee('Konstruksi Struktur Jembatan')
            ->assertSee('978-634-7526-24-3')
            ->assertSee('Research Roadmap')
            ->assertSee('Structural Retrofit')
            ->assertSee('Doctoral Dissertation')
            ->assertSee('Utilization of software and Artificial Intelligence for speed in analysis')
            ->assertSee('/storage/buku-covers/konstruksi-struktur-jembatan.jpg', false)
            ->assertSee('/storage/dosen/sri-wanto.jpg', false);

        $this->get('/dosen/kartika-seinari')
            ->assertOk()
            ->assertSee('Kartika Seinari Manggala, S.T., M.T.')
            ->assertSee('Institut Teknologi Bandung')
            ->assertSee('Konstruksi dan Pemeliharaan Jalan')
            ->assertSee('9786347905208')
            ->assertSee('/storage/dosen/kartika-seinari.jpg', false);

        $this->get('/dosen/shanti-astri-noviani')
            ->assertOk()
            ->assertSee('Shanti Astri Noviani, S.Pd., M.T.')
            ->assertSee('shantinoviani@unsil.ac.id')
            ->assertSee('Building Information Modeling (BIM)')
            ->assertSee('Transportasi Perkerasan Jalan')
            ->assertSee('Timbunan dan Konstruksi Penahan Tanah')
            ->assertSee('5D BIM Application Basic Level Cubicost TBQ')
            ->assertSee('/storage/dosen/shanti-astri-noviani.jpg', false)
            ->assertSeeInOrder([
                'Biografi &amp; Profil Akademik',
                'Pendidikan Formal',
                'Pelatihan &amp; Sertifikasi Perangkat Lunak',
                'Buku ajar dan referensi yang terhubung langsung',
                'Pengalaman Kerja',
                'Riwayat Pengajaran',
                'Pengabdian pada Masyarakat',
                'Daftar penelitian &amp; tersinkron dengan menu Penelitian Admin',
            ], false);

        $this->get('/dosen/muhamad-anugerah')
            ->assertOk()
            ->assertSee('Muhamad Anugerah Ramadhan, S.T., M.T.')
            ->assertSee('Konstruksi dan Pemeliharaan Jalan')
            ->assertSee('Universitas Islam Indonesia (UII)');

        $this->get('/dosen/ridha-al-mustafa')
            ->assertOk()
            ->assertSee('Ir. M. Ridha Al Mustafa, S.T., M.T.')
            ->assertSee('Institut Teknologi Sepuluh Nopember (ITS)')
            ->assertSee('Manajemen Konstruksi')
            ->assertSee('9786347310439');

        $this->get('/dosen/raden-roro-dita')
            ->assertOk()
            ->assertSee('Raden Roro Dita Arviananda, S.Pd., M.Eng.')
            ->assertSee('NUPTK: 4661773674230262')
            ->assertSee('arvianandadita@unsil.ac.id')
            ->assertSee('Kimia Lingkungan')
            ->assertSee('978-634-7526-21-2')
            ->assertSee('Gemini Certified Educator');

        $this->get('/dosen/hidayanto')
            ->assertOk()
            ->assertSee('Hidayanto, S.T., M.T.')
            ->assertSee('Dosen Manajemen Konstruksi')
            ->assertSee('199102082022031006')
            ->assertSee('0LNDvjUAAAAJ')
            ->assertSee('https://scholar.google.co.id/citations?user=0LNDvjUAAAAJ&amp;hl=id&amp;oi=sra', false)
            ->assertSee('Manajemen Konstruksi')
            ->assertSee('Building Information Modelling (BIM)')
            ->assertSee('Institut Teknologi Bandung')
            ->assertSee('Manajemen dan Rekayasa Konstruksi')
            ->assertSee('Satuan Pengawas Internal (SPI)')
            ->assertSeeInOrder([
                'Riwayat Pendidikan Formal',
                'Jabatan Struktural',
                'Ketua Satuan Pengawasan Internal (SPI)',
                'Oktober 2026 – Sekarang',
                'Satuan Pengawasan Internal (SPI)',
                'Agustus 2025 – Oktober 2026',
                'Koleksi Karya Buku',
            ])
            ->assertSee('Certified Practitioner of Internal Audit (CPIA)')
            ->assertSee('Pemanfaatan Model HEC-RAS dan Metode ECLAC dalam Menganalisis Genangan Banjir di Daerah Aliran Sungai Cilamajang')
            ->assertSee('10.29103/tj.v15i1.1207')
            ->assertSee('Implementasi Building Information Modeling (BIM) 5D pada Perencanaan Kampus di Kabupaten Majalengka')
            ->assertSee('10.37058/aks.v7i2.17598')
            ->assertSee('Optimizing Aid Distribution through a Blockchain-Based Precision Donation System to Accelerate Disaster Management at Lazismu in Tasikmalaya Regency')
            ->assertSee('10.36339/je.v10i1.479')
            ->assertSee('Penyediaan Air Bersih Untuk Musim Kemarau di Desa Gunungsari Kecamatan Cikatomas Kabupaten Tasikmalaya')
            ->assertSee('Dasar-Dasar Survey dan Pemetaan')
            ->assertSee('978-634-7214-92-8')
            ->assertSee('/storage/buku-covers/dasar-dasar-survey-dan-pemetaan.jpg', false)
            ->assertSee('Manajemen Proyek')
            ->assertSee('978-623-8722-77-8')
            ->assertSee('/storage/buku-covers/manajemen-proyek.jpg', false)
            ->assertSee('Sandra Melly, Iranita Haryono, Ely Mulyati, Dyah Setyawati, Andi Ibrahim Yunus, Hidayanto, Eddy Jajang Jaya Atmaja, Ulmardi')
            ->assertDontSee('Ir. Eddy Jajang Jaya Atmaja')
            ->assertDontSee('PENGALMAN KERJA');

        $this->get('/dosen/intan-nuriskha')
            ->assertOk()
            ->assertSee('Intan Nuriskha Rachma, S.T., M.T.')
            ->assertSee('Asisten Ahli')
            ->assertSee('NUPTK: 5941771672230312')
            ->assertSee('Institut Teknologi Bandung (ITB)')
            ->assertSee('Universitas Pendidikan Indonesia (UPI)')
            ->assertSee('Fiako Engineering')
            ->assertSee('Institut Teknologi Garut')
            ->assertSee('Desain Elemen Struktur Baja')
            ->assertSee('5D BIM Application Basic Level Cubicost TBQ')
            ->assertSee('Pengaruh Variasi Ketinggian Tekanan Beton Segar Terhadap Ketahanan Formwork pada Struktur Pile Cap Jembatan')
            ->assertSee('10.37058/aks.v6i2.14036')
            ->assertSee('Inovasi Alat Press Batako Semi Manual untuk Meningkatkan Produktivitas dan Kualitas Produk di PD. Sinar Beton')
            ->assertSee('Drainase Perkotaan')
            ->assertSee('Mekanika Bahan')
            ->assertSee('Teknologi Beton')
            ->assertSee('Transportasi Perkerasan Jalan')
            ->assertDontSee('Intitut Teknologi Garut');

        $this->get('/dosen/zakwan-gusnadi')
            ->assertOk()
            ->assertSee('Zakwan Gusnadi, S.T., M.T.')
            ->assertSee('Lektor')
            ->assertSee('NUPTK: 3145774675130183')
            ->assertSee('zakwangusnadi@unsil.ac.id')
            ->assertSee('081312080440')
            ->assertSee('Universitas Katolik Parahyangan (UNPAR)')
            ->assertSee('Universitas Pendidikan Indonesia (UPI)')
            ->assertSee('SMA N 3 Kaur')
            ->assertSee('PT. Global Solusi Konsultan (GSK)')
            ->assertSee('CV. Geotrust')
            ->assertSee('Desain Fondasi Dalam')
            ->assertSee('Sertifikasi Dosen (Serdos)')
            ->assertSee('Flood Mapping Using Res-Q And Machine Learning On Imbalanced Data')
            ->assertSee('12th HATTI National Council Meeting and 27th Annual National Conference on Geotechnical Engineering')
            ->assertSee('HATTI (Himpunan Ahli Teknik Tanah Indonesia)')
            ->assertSee('ADAKSI (Aliansi Dosen ASN Kemendiktisaintek Seluruh Indonesia)');

        $this->get('/berita/dosen-penguji-eksternal-seminar-hasil-disertasi-uns-2026')
            ->assertOk()
            ->assertSee('images/seminar-hasil-uns/foto-1.jpg')
            ->assertSee('images/seminar-hasil-uns/foto-4.jpg')
            ->assertDontSee('Dosen Teknik Sipil UNSIL selaku Penguji Eksternal (Andhy Romdani, S.T., M.Eng., Ph.D.) bersama kandidat doktor (Promovendus Sri Wanto, S.T., M.T.) usai sesi seminar hasil disertasi.')
            ->assertDontSee('Penguji Eksternal dari UNSIL (Andhy Romdani, S.T., M.Eng., Ph.D.) sedang menelaah naskah disertasi sebelum sesi pertanyaan dimulai.');

        $this->get('/dosen/empung')
            ->assertOk()
            ->assertSee('Dr. Ir. Empung, S.T., M.T.')
            ->assertSee('Lektor Kepala')
            ->assertSee('04-2909-6701')
            ->assertSee('Universitas Udayana')
            ->assertSee('PPs-ITB Bandung')
            ->assertSee('Universitas Muhammadiyah Yogyakarta')
            ->assertSee('Wakil Dekan II Fakultas Teknik')
            ->assertSee('Mekanika Fluida / Hidrolika I')
            ->assertSee('Ketua Senat Fakultas Teknik')
            ->assertSee('Rekayasa Sumber Daya Air')
            ->assertSee('Hak Kekayaan Intelektual (HAKI)')
            ->assertSee('Desain Trash-trap Untuk Penanganan Sampah Perkotaan')
            ->assertSee('Operasi Multifungsi Waduk dalam Skala Harian pada Sistem Multi Reservoir')
            ->assertSee('Analisis Parameter Tanah Lempung di Tasikmalaya terhadap Nilai CBR Subgrade dan Tebal Perkerasan di Atasnya')
            ->assertSee('Analisis Dinamika Fluida Turbin Jenis Savonius 3 Bilah pada Bangunan Oscillation Water Column (OWC)')
            ->assertSee('Pelatihan Tatalaksana Bangunan Tahan Gempa bagi Warga Pesantren Al-Khoeriyah dan Pesantren Bahrul Ulum Kota Tasikmalaya, Jawa Barat')
            ->assertSee('Pemali River Basin');

        $dosenIndex = $this->get('/dosen')
            ->assertOk()
            ->assertSee('bg-rose-600/95 text-white', false)
            ->assertSee('bg-[#0B2A4A]/80 text-amber-400', false);

        $dosenGridHtml = strstr($dosenIndex->getContent(), 'id="dosen-grid"');
        $this->assertNotFalse($dosenGridHtml);
        $empungCardHtml = strstr($dosenGridHtml, url('/dosen/empung'));
        $this->assertNotFalse($empungCardHtml);
        $empungSingleCard = explode('</a>', $empungCardHtml)[0];
        $this->assertStringContainsString('bg-[#0B2A4A]/80 text-amber-400', $empungSingleCard);
        $this->assertStringNotContainsString('bg-rose-600/95', $empungSingleCard);

        $dosenIndex
            ->assertSee('Ir. Pengki Irawan, S.TP., M.Si.')
            ->assertSee('Novia Komala Sari, S.Pd., M.T.')
            ->assertSee('Ir. Nina Herlina, Dra., M.T.')
            ->assertSee('Herianto, S.T., M.T.')
            ->assertSee('Ir. Hendra, S.T., M.Sc.')
            ->assertSee('Ir. Fitriana Sarifah, S.T., M.T.');

        foreach ([
            '/dosen/pengki-irawan',
            '/dosen/novia-komala-sari',
            '/dosen/nina-herlina',
            '/dosen/herianto',
            '/dosen/hendra',
            '/dosen/fitriana-sarifah',
        ] as $clearedUrl) {
            $dosenIndex->assertDontSee('href="' . url($clearedUrl) . '"', false);
            $this->get($clearedUrl)->assertNotFound();
        }

        foreach ([
            '/dosen/yusep-ramdani' => ['Dr. Ir. Yusep Ramdani, S.T., M.T.', 'SINTA ID: 6683035', 'Wakil Dekan I Bidang Akademik'],
            '/dosen/rosi-nursani' => ['Rosi Nursani, S.T., M.T.', 'SINTA ID: 6110837', 'dinding geser'],
            '/dosen/syarif-al-huseiny' => ['Mohammad Syarif Al-Huseiny, S.T., M.T.', 'SINTA ID: 6111104', 'Serat Fiber'],
            '/dosen/iman-handiman' => ['Dr. Ir. Iman Handiman, S.T., M.T.', 'SINTA ID: 6790000', 'Metode Broms'],
        ] as $url => $expectations) {
            $resp = $this->get($url)->assertOk();
            foreach ($expectations as $text) {
                $resp->assertSee($text);
            }
            $resp->assertDontSee('Detail perguruan tinggi pendidikan formal masih menunggu konfirmasi CV resmi.');
        }
    }

    public function test_unpublished_records_stay_hidden_and_filament_pages_render(): void
    {
        $user = User::factory()->create();

        Penelitian::create([
            'judul' => 'Draft Penelitian Rahasia',
            'penulis' => 'Dosen Uji',
            'nama_jurnal' => 'Jurnal Uji',
            'index_type' => 'SINTA',
            'tahun' => 2026,
            'is_published' => false,
        ]);

        $active = Penelitian::create([
            'judul' => 'Penelitian Aktif Terbaru',
            'penulis' => 'Dosen Uji',
            'nama_jurnal' => 'Jurnal Uji',
            'index_type' => 'SCOPUS',
            'tahun' => 2026,
            'is_published' => true,
        ]);

        Article::create([
            'title' => 'Draft Berita Rahasia',
            'slug' => 'draft-berita-rahasia',
            'category' => 'Berita',
            'content' => '<p>Draft</p>',
            'published_at' => now(),
            'is_published' => false,
        ]);

        Article::create([
            'title' => 'Berita Aktif Terbaru',
            'slug' => 'berita-aktif-terbaru',
            'category' => 'Berita',
            'content' => '<p>Publik</p>',
            'published_at' => now(),
            'is_published' => true,
        ]);

        $this->get('/berita')
            ->assertOk()
            ->assertSee('Berita Aktif Terbaru')
            ->assertDontSee('Draft Berita Rahasia');

        $this->get('/berita/detail/draft-berita-rahasia')
            ->assertNotFound();

        $this->get('/berita/detail/berita-aktif-terbaru')
            ->assertOk()
            ->assertSee('Berita Aktif Terbaru');

        $this->get('/')
            ->assertOk()
            ->assertSee('Program Studi Teknik Sipil')
            ->assertSee('Sambutan Ketua Program Studi');

        $this->get('/penelitian')
            ->assertOk()
            ->assertSee('Penelitian Aktif Terbaru')
            ->assertDontSee('Draft Penelitian Rahasia');

        $this->assertTrue($user->canAccessPanel(filament()->getDefaultPanel()));

        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Admin Teknik Sipil');

        $this->actingAs($user);
        app()->setLocale('id');

        Livewire::test(WelcomeHeroWidget::class)
            ->assertOk()
            ->assertSee('Selamat Datang, '.$user->name)
            ->assertSee('Buka Website');

        Livewire::test(PanduanCepatWidget::class)
            ->assertOk()
            ->assertSee('Pintasan & Panduan Singkat')
            ->assertSee('Tambah Jadwal Sidang')
            ->assertSee(route('filament.admin.resources.defense-schedules.create'), false)
            ->assertSee('Panduan KP, Skripsi &amp; Publikasi', false)
            ->assertSee('Peserta Kerja Praktik')
            ->assertSee(route('filament.admin.resources.peserta-kerja-praktiks.index'), false)
            ->assertSee('Dokumentasi Kerja Praktik')
            ->assertSee(route('filament.admin.resources.dokumentasi-kerja-praktiks.index'), false)
            ->assertSee('Informasi Proses Publikasi')
            ->assertSee(route('filament.admin.resources.proses-publikasis.index'), false)
            ->assertSee('Himpunan Mahasiswa Sipil (HMS)')
            ->assertSee(route('filament.admin.resources.hms-activities.index'), false)
            ->assertSee('Kurikulum &amp; KBK', false)
            ->assertSee(route('filament.admin.resources.kurikulum-items.index'), false)
            ->assertSee('Laboratorium &amp; Alat Lab', false)
            ->assertSee(route('filament.admin.resources.laboratoriums.index'), false)
            ->assertDontSee('Pengguna &amp; Role', false);

        $this->assertSame('Panduan KP, Skripsi & Publikasi', KerjaPraktikResource::getNavigationLabel());
        $this->assertContains('Ruang Seminar FT', DefenseSchedule::roomSuggestions());
        $this->assertArrayNotHasKey('kerja-praktik', KerjaPraktik::halamanOptions());
        $this->assertArrayNotHasKey('alur-kp-skripsi', KerjaPraktik::halamanOptions());
        $this->assertSame(4, ArticleResource::getNavigationSort());

        $this->actingAs($user)->get('/admin')
            ->assertOk()
            ->assertSee('fi-topbar-nav-groups', false)
            ->assertDontSee('fi-global-search-field', false)
            ->assertSee('Tentang Kami')
            ->assertSee('Akademik')
            ->assertSee('Fasilitas')
            ->assertSee('Riset dan Kolaborasi')
            ->assertSee('Karya Dosen')
            ->assertSee('Mahasiswa dan Alumni');

        $baselinePending = User::query()
            ->where('role', User::ROLE_MAHASISWA)
            ->whereNull('is_verified')
            ->count();

        $pendingStudent = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'npm' => '217002999',
            'is_verified' => null,
        ]);
        $superAdmin = User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]);
        $this->actingAs($superAdmin);

        Livewire::test(PanduanCepatWidget::class)
            ->assertOk()
            ->assertSee('Pengguna &amp; Role', false)
            ->assertSee(UserResource::getUrl(), false);
        $this->assertSame((string) ($baselinePending + 1), UserResource::getNavigationBadge());

        $pendingStudent->update(['is_verified' => true]);
        $expectedRestoredBadge = $baselinePending > 0 ? (string) $baselinePending : null;
        $this->assertSame($expectedRestoredBadge, UserResource::getNavigationBadge());

        $pendingStudent->delete();
        $superAdmin->delete();
        $this->actingAs($user);

        Livewire::test(ProdiStatsWidget::class)
            ->assertOk()
            ->assertSee('Penelitian Dosen')
            ->assertSee('Jadwal Sidang Skripsi')
            ->assertSee(route('filament.admin.resources.defense-schedules.index'), false);

        Livewire::test(AnalitikKontenWidget::class)
            ->assertOk()
            ->assertSee('Analitik Publikasi &amp; Tridharma', false);

        Livewire::test(KomposisiKontenWidget::class)
            ->assertOk()
            ->assertSee('Komposisi Repositori &amp; Sidang', false);

        Livewire::test(CreateSiteSetting::class)
            ->assertOk()
            ->fillForm([
                'mahasiswa_aktif' => 750,
                'akreditasi_peringkat' => 'UNGGUL',
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect(SiteSettingResource::getUrl('index'));

        $setting = SiteSetting::query()->latest('id')->firstOrFail();

        $this->get('/')
            ->assertOk()
            ->assertSee('UNGGUL')
            ->assertSee('data-target="750"', false);

        Livewire::test(ListSiteSettings::class)
            ->assertOk()
            ->assertCanSeeTableRecords([$setting])
            ->assertSee(['Ubah', 'Hapus']);

        Livewire::test(EditSiteSetting::class, ['record' => $setting->getKey()])
            ->assertOk()
            ->fillForm([
                'mahasiswa_aktif' => 825,
            ])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertRedirect(SiteSettingResource::getUrl('index'))
            ->callAction('delete')
            ->assertRedirect(SiteSettingResource::getUrl('index'));

        $this->assertDatabaseMissing('site_settings', ['id' => $setting->getKey()]);

        Livewire::test(ListArticles::class)->assertOk();
        Livewire::test(CreateArticle::class)->assertOk();
        Livewire::test(ListDefenseSchedules::class)->assertOk();
        Livewire::test(CreateDefenseSchedule::class)->assertOk();
        Livewire::test(ListPenelitians::class)
            ->assertOk()
            ->assertCanSeeTableRecords([$active])
            ->assertSee(['Ubah', 'Hapus']);
        Livewire::test(CreatePenelitian::class)->assertOk();
        Livewire::test(EditPenelitian::class, ['record' => $active->getKey()])->assertOk();
        Livewire::test(ListPengabdians::class)->assertOk();
        Livewire::test(CreatePengabdian::class)->assertOk();
        Livewire::test(ListBukus::class)->assertOk();
        Livewire::test(CreateBuku::class)->assertOk();
        Livewire::test(ListPrestasis::class)->assertOk();
        Livewire::test(CreatePrestasi::class)->assertOk();
        Livewire::test(ListDosens::class)->assertOk();
        Livewire::test(CreateDosen::class)->assertOk();
        Livewire::test(ListTenagaKependidikans::class)->assertOk();
        Livewire::test(CreateTenagaKependidikan::class)->assertOk();
        Livewire::test(ListKerjaPraktiks::class)->assertOk();
        Livewire::test(CreateKerjaPraktik::class)->assertOk();
        Livewire::test(ListFacilityPhotos::class)->assertOk();
        Livewire::test(CreateFacilityPhoto::class)->assertOk();
        Livewire::test(ListAgendas::class)->assertOk();
        Livewire::test(CreateAgenda::class)->assertOk();
        Livewire::test(ListMitras::class)->assertOk();
        Livewire::test(CreateMitra::class)->assertOk();
        Livewire::test(ListKemahasiswaanItems::class)->assertOk();
        Livewire::test(CreateKemahasiswaanItem::class)->assertOk();

        Storage::fake('public');

        $sriWanto = Dosen::create([
            'slug' => 'sri-wanto',
            'nama' => 'Sri Wanto, S.T., M.T.',
            'kbk' => 'struktur',
            'profile_route' => 'dosen.sri-wanto',
            'foto' => 'dosen/sri-wanto.jpg',
            'urutan' => 1,
            'is_published' => true,
        ]);

        Livewire::test(EditDosen::class, ['record' => $sriWanto->getKey()])
            ->assertOk()
            ->fillForm([
                'nama' => 'Dr. Sri Wanto, S.T., M.T.',
                'kbk' => 'geoteknik',
                'foto' => UploadedFile::fake()->createWithContent(
                    'sri-wanto-baru.jpg',
                    file_get_contents(public_path('images/dosen/sri-wanto.jpg'))
                ),
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $sriWanto->refresh();
        $this->assertNotSame('dosen/sri-wanto.jpg', $sriWanto->foto);

        $this->get('/dosen')
            ->assertOk()
            ->assertSee('Dr. Sri Wanto, S.T., M.T.')
            ->assertSee($sriWanto->foto_url, false);

        $this->get('/dosen/sri-wanto')
            ->assertOk()
            ->assertSee('Dr. Sri Wanto, S.T., M.T.')
            ->assertSee('Rekayasa Geoteknik')
            ->assertSee($sriWanto->foto_url, false);

        Buku::create([
            'judul' => 'Draft Buku Sri Wanto',
            'penulis' => 'Sri Wanto, S.T., M.T.',
            'penulis_route' => 'dosen.sri-wanto',
            'kategori' => 'non-fiksi',
            'is_published' => false,
        ]);

        Buku::create([
            'judul' => 'Buku Baru Sri Wanto',
            'penulis' => 'Sri Wanto, S.T., M.T.',
            'penulis_route' => 'dosen.sri-wanto',
            'kategori' => 'non-fiksi',
            'tahun' => 2026,
            'is_published' => true,
        ]);

        $this->get('/dosen/sri-wanto')
            ->assertOk()
            ->assertSee('Buku Baru Sri Wanto')
            ->assertDontSee('Draft Buku Sri Wanto');
    }

    public function test_all_admin_resources_support_full_crud_and_sync_public_pages(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $this->actingAs($user);
        app()->setLocale('id');

        // 1. Berita & Pengumuman (Articles) - Create, Create Another, Read, Update, Delete
        Livewire::test(CreateArticle::class)
            ->fillForm([
                'title' => 'Kuliah Umum Struktur Jembatan Baja',
                'slug' => 'kuliah-umum-struktur-jembatan-baja',
                'category' => 'Pengumuman',
                'excerpt' => 'Ringkasan kuliah umum struktur jembatan.',
                'content' => '<p>Konten lengkap kuliah umum struktur jembatan baja.</p>',
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect(ArticleResource::getUrl('index'));

        Livewire::test(CreateArticle::class)
            ->fillForm([
                'title' => 'Kuliah Umum Fondasi Tiang Pancang',
                'slug' => 'kuliah-umum-fondasi-tiang-pancang',
                'category' => 'Berita',
                'excerpt' => 'Ringkasan kuliah umum fondasi.',
                'content' => '<p>Konten lengkap fondasi.</p>',
                'is_published' => true,
            ])
            ->call('create', true)
            ->assertHasNoFormErrors()
            ->assertNoRedirect();

        $articleAnother = Article::where('slug', 'kuliah-umum-fondasi-tiang-pancang')->firstOrFail();
        $articleAnother->delete();

        $article = Article::where('slug', 'kuliah-umum-struktur-jembatan-baja')->firstOrFail();

        $this->get('/berita')->assertOk()->assertSee('Kuliah Umum Struktur Jembatan Baja');
        $this->get('/berita/detail/'.$article->slug)->assertOk()->assertSee('Konten lengkap kuliah umum struktur jembatan baja.');

        Livewire::test(EditArticle::class, ['record' => $article->getKey()])
            ->fillForm(['title' => 'Kuliah Umum Struktur Jembatan Baja (Revisi)'])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertRedirect(ArticleResource::getUrl('index'));

        $this->get('/berita')->assertOk()->assertSee('Kuliah Umum Struktur Jembatan Baja (Revisi)');

        Livewire::test(ListArticles::class)
            ->assertCanSeeTableRecords([$article])
            ->filterTable('category', 'Pengumuman')
            ->assertCanSeeTableRecords([$article])
            ->callTableAction('delete', $article);

        $this->assertDatabaseMissing('articles', ['id' => $article->getKey()]);

        // 2. Buku - Create, Read (catalog + profil dosen Andhy Romdani), Update, Delete
        Livewire::test(CreateBuku::class)
            ->fillForm([
                'judul' => 'Buku Dinamika Gelombang Uji',
                'penulis' => 'Andhy Romdani, S.T., M.Eng., Ph.D.',
                'penulis_route' => 'dosen.andhy-romdani',
                'kategori' => 'non-fiksi',
                'label' => 'Buku Referensi',
                'tahun' => 2026,
                'isbn' => '978-623-0000-11-1',
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect(BukuResource::getUrl('index'));

        $buku = Buku::where('isbn', '978-623-0000-11-1')->firstOrFail();

        $this->get('/buku')->assertOk()->assertSee('Buku Dinamika Gelombang Uji');
        $this->get('/dosen/andhy-romdani')->assertOk()->assertSee('Buku Dinamika Gelombang Uji');

        Livewire::test(EditBuku::class, ['record' => $buku->getKey()])
            ->fillForm(['judul' => 'Buku Dinamika Gelombang Edisi 2'])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertRedirect(BukuResource::getUrl('index'));

        $this->get('/dosen/andhy-romdani')->assertOk()->assertSee('Buku Dinamika Gelombang Edisi 2');

        Livewire::test(ListBukus::class)
            ->assertCanSeeTableRecords([$buku])
            ->callTableAction('delete', $buku);

        $this->assertDatabaseMissing('bukus', ['id' => $buku->getKey()]);

        // 3. Jadwal Sidang Skripsi (DefenseSchedules) - Create, Read, Update, Delete
        Livewire::test(CreateDefenseSchedule::class)
            ->fillForm([
                'type' => 'Sidang Akhir Skripsi',
                'status' => 'Terjadwal',
                'student_name' => 'Rafi Pratama',
                'student_id' => '217011001',
                'title' => 'Analisis Stabilitas Lereng Bendungan Leuwikeris',
                'supervisor_1' => 'Dr. Ir. Empung, S.T., M.T.',
                'supervisor_2' => 'Sri Wanto, S.T., M.T.',
                'examiner_1' => 'Andhy Romdani, S.T., M.Eng., Ph.D.',
                'examiner_2' => 'Ir. Asep Kurnia, M.T.',
                'room' => 'Ruang Sidang FT 1',
                'date_time' => '2026-12-01 09:00:00',
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect(DefenseScheduleResource::getUrl('index'));

        $schedule = DefenseSchedule::where('student_id', '217011001')->firstOrFail();

        $layananStudent = User::factory()->create([
            'npm' => '217002902',
            'role' => User::ROLE_MAHASISWA,
            'is_active' => true,
            'is_verified' => true,
        ]);

        $this->actingAs($layananStudent, 'layanan');

        $this->get('/jadwal-sidang-skripsi')
            ->assertOk()
            ->assertSee('Rafi Pratama')
            ->assertSee('Pembimbing 1: Dr. Ir. Empung, S.T., M.T.')
            ->assertSee('Pembimbing 2: Sri Wanto, S.T., M.T.')
            ->assertSee('Penguji 1: Andhy Romdani, S.T., M.Eng., Ph.D.')
            ->assertSee('Penguji 2: Ir. Asep Kurnia, M.T.')
            ->assertSee('Semua (1)')
            ->assertSee('Sidang Akhir Skripsi (1)')
            ->assertSee('bg-emerald-50 text-emerald-700', false);
        $this->get('/sidang-akhir')
            ->assertOk()
            ->assertSee('Rafi Pratama')
            ->assertSee('Sri Wanto, S.T., M.T.')
            ->assertSee('Penguji 1: Andhy Romdani, S.T., M.Eng., Ph.D.')
            ->assertSee('Penguji 2: Ir. Asep Kurnia, M.T.');

        Livewire::test(EditDefenseSchedule::class, ['record' => $schedule->getKey()])
            ->fillForm(['room' => 'Ruang Seminar Kampus 2', 'status' => 'Selesai'])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertRedirect(DefenseScheduleResource::getUrl('index'));

        $this->actingAs($layananStudent, 'layanan');

        $this->get('/jadwal-sidang-skripsi')
            ->assertOk()
            ->assertSee('Ruang Seminar Kampus 2')
            ->assertSee('Selesai')
            ->assertSee('bg-blue-50 text-blue-700', false);
        $this->get('/sidang-akhir')->assertOk()->assertSee('Ruang Seminar Kampus 2');

        Livewire::test(ListDefenseSchedules::class)
            ->assertOk()
            ->assertSee('Lihat Kalender di Web')
            ->assertCanSeeTableRecords([$schedule])
            ->filterTable('type', 'Sidang Akhir Skripsi')
            ->assertCanSeeTableRecords([$schedule])
            ->filterTable('status', 'Selesai')
            ->assertCanSeeTableRecords([$schedule])
            ->callTableAction('delete', $schedule);

        $this->assertDatabaseMissing('defense_schedules', ['id' => $schedule->getKey()]);

        $scheduleWithoutExaminers = DefenseSchedule::create([
            'student_name' => 'Irma Uji Jadwal',
            'student_id' => '217011098',
            'type' => 'Sidang Akhir Skripsi',
            'title' => 'Analisis Uji Tanpa Penguji',
            'supervisor_1' => 'Dr. Ir. Yusep Ramdani, S.T., M.T.',
            'supervisor_2' => 'Sri Wanto, S.T., M.T.',
            'examiner_1' => null,
            'examiner_2' => null,
            'room' => 'Ruang Seminar FT3-R1',
            'date_time' => '2026-12-09 09:00:00',
            'status' => 'Terjadwal',
        ]);

        Livewire::test(EditDefenseSchedule::class, ['record' => $scheduleWithoutExaminers->getKey()])
            ->fillForm(['status' => 'Ditunda'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Ditunda', $scheduleWithoutExaminers->fresh()->status);

        Livewire::test(ListDefenseSchedules::class)
            ->callTableAction('markCompleted', $scheduleWithoutExaminers);

        $this->assertSame('Selesai', $scheduleWithoutExaminers->fresh()->status);
        $scheduleWithoutExaminers->delete();

        // 4. Dosen & Pengajar - Create (termasuk biodata CV lengkap), Read, Update, Delete
        Storage::fake('public');

        Livewire::test(CreateDosen::class)
            ->fillForm([
                'nama' => 'Ir. Budi Santoso, M.T.',
                'slug' => 'budi-santoso',
                'kbk' => 'transportasi',
                'badge_peran' => 'Lektor Kepala',
                'jabatan_akademik' => 'Kepala Laboratorium Transportasi',
                'nidn' => '0412088501',
                'email' => 'budisantoso@unsil.ac.id',
                'biografi' => "Paragraf pertama biografi Budi Santoso.\n\nParagraf kedua fokus penelitian jalan.",
                'fokus_keahlian' => ['Perkerasan Lentur', 'Transportasi Berkelanjutan'],
                'pendidikan' => [
                    ['jenjang' => 'Magister (S2)', 'periode' => '2014', 'institusi' => 'ITB Bandung', 'prodi' => 'Teknik Jalan Raya', 'predikat' => 'Cum Laude'],
                ],
                'pengalaman_kerja' => [
                    ['tag' => 'Konsultan', 'jabatan' => 'Highway Engineer', 'instansi' => 'PT. Bina Jalan Nusantara', 'periode' => '2016 – 2022', 'lokasi' => 'Bandung', 'deskripsi' => "Merancang geometrik jalan\nSupervisi pengerasan lentur"],
                ],
                'pelatihan' => [
                    ['nama' => 'Sertifikat Ahli Jalan Madya', 'penyelenggara' => 'LPJK', 'tahun' => '2024'],
                ],
                'bagian_tambahan' => [
                    [
                        'judul' => 'Hak Kekayaan Intelektual (HKI)',
                        'subjudul' => 'Paten & Hak Cipta',
                        'ikon' => 'certificate',
                        'items' => [
                            ['judul' => 'Modul Perkerasan Hijau Berkelanjutan', 'tahun' => '2025', 'subjudul' => 'EC0020259911', 'deskripsi' => 'Modul ajar berhak cipta Kemenkumham.'],
                        ],
                    ],
                ],
                'urutan_bagian' => [
                    ['key' => 'biografi', 'judul' => 'Tentang Budi Santoso', 'tampil' => true],
                    ['key' => 'pendidikan', 'judul' => 'Pendidikan & Prestasi', 'tampil' => true],
                    ['key' => 'tambahan', 'tampil' => true],
                    ['key' => 'pengalaman', 'judul' => 'Rekam Jejak Industri', 'tampil' => true],
                    ['key' => 'pelatihan', 'tampil' => false],
                ],
                'cv_file' => UploadedFile::fake()->create('cv-budi.pdf', 120, 'application/pdf'),
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect(DosenResource::getUrl('index'));

        $dosen = Dosen::where('slug', 'budi-santoso')->firstOrFail();
        $this->assertSame(0, $dosen->urutan);

        $this->get('/dosen')
            ->assertOk()
            ->assertSee('Ir. Budi Santoso, M.T.')
            ->assertSee(route('dosen.show', 'budi-santoso'), false)
            ->assertSee('Lihat Biodata Lengkap');

        $this->get('/dosen/budi-santoso')
            ->assertOk()
            ->assertSee('Kepala Laboratorium Transportasi')
            ->assertSee('NIDN: 0412088501')
            ->assertSee('budisantoso@unsil.ac.id')
            ->assertSeeInOrder([
                'Tentang Budi Santoso',
                'ITB Bandung',
                'Cum Laude',
                'Hak Kekayaan Intelektual (HKI)',
                'Modul Perkerasan Hijau Berkelanjutan',
                'Rekam Jejak Industri',
                'PT. Bina Jalan Nusantara',
            ], false)
            ->assertDontSee('Sertifikat Ahli Jalan Madya');

        Livewire::test(EditDosen::class, ['record' => $dosen->getKey()])
            ->fillForm([
                'nama' => 'Dr. Ir. Budi Santoso, M.T.',
                'is_published' => false,
            ])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertRedirect(DosenResource::getUrl('index'));

        $this->get('/dosen/budi-santoso')->assertNotFound();

        Livewire::test(EditDosen::class, ['record' => $dosen->getKey()])
            ->fillForm(['is_published' => true])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertRedirect(DosenResource::getUrl('index'));

        $this->get('/dosen')->assertOk()->assertSee('Dr. Ir. Budi Santoso, M.T.');
        $this->get('/dosen/budi-santoso')->assertOk()->assertSee('Dr. Ir. Budi Santoso, M.T.');

        $dosen->update([
            'pengalaman_kerja' => [
                ['tag' => 'Proyek A', 'deskripsi' => 'Ringkas.', 'gambar' => 'images/event-1.jpg'],
                ['tag' => 'Proyek B', 'deskripsi' => 'Deskripsi lebih panjang untuk memverifikasi posisi foto tetap rata bawah.', 'gambar' => 'images/event-1.jpg'],
            ],
        ]);
        $this->get('/dosen/budi-santoso')
            ->assertOk()
            ->assertSee('grid grid-cols-1 sm:grid-cols-3 gap-3 items-stretch', false)
            ->assertSee('flex flex-col justify-between gap-3', false)
            ->assertSee('object-cover object-top', false);

        Livewire::test(ListDosens::class)
            ->assertCanSeeTableRecords([$dosen])
            ->callTableAction('delete', $dosen);

        $this->assertDatabaseMissing('dosens', ['id' => $dosen->getKey()]);

        // 5. Penelitian - Create, Read, Update, Delete
        Livewire::test(CreatePenelitian::class)
            ->fillForm([
                'judul' => 'Pemodelan Hidrolika Sungai Citanduy',
                'penulis' => 'Andhy Romdani, Sri Wanto',
                'nama_jurnal' => 'Akselerasi: Jurnal Ilmiah Teknik Sipil',
                'tahun' => 2026,
                'index_type' => 'SINTA',
                'index_detail' => 'SINTA 4',
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect(PenelitianResource::getUrl('index'));

        $penelitian = Penelitian::where('judul', 'Pemodelan Hidrolika Sungai Citanduy')->firstOrFail();

        $this->get('/penelitian')->assertOk()->assertSee('Pemodelan Hidrolika Sungai Citanduy');

        Livewire::test(EditPenelitian::class, ['record' => $penelitian->getKey()])
            ->fillForm(['judul' => 'Pemodelan Hidrolika Sungai Citanduy Hilir'])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertRedirect(PenelitianResource::getUrl('index'));

        $this->get('/penelitian')->assertOk()->assertSee('Pemodelan Hidrolika Sungai Citanduy Hilir');

        Livewire::test(ListPenelitians::class)
            ->assertCanSeeTableRecords([$penelitian])
            ->callTableAction('delete', $penelitian);

        $this->assertDatabaseMissing('penelitians', ['id' => $penelitian->getKey()]);

        // 6. Pengabdian Masyarakat - Create, Read, Filter PROCEEDING, Update, Delete
        Livewire::test(CreatePengabdian::class)
            ->fillForm([
                'judul' => 'Pelatihan Konstruksi Tahan Gempa Warga Tasikmalaya',
                'penulis' => 'Sri Wanto, dkk.',
                'nama_jurnal' => 'Prosiding Seminar Nasional Pengabdian',
                'tahun' => 2026,
                'index_type' => 'PROCEEDING',
                'index_detail' => 'Prosiding Nasional',
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect(PengabdianResource::getUrl('index'));

        $pengabdian = Pengabdian::where('judul', 'Pelatihan Konstruksi Tahan Gempa Warga Tasikmalaya')->firstOrFail();

        $this->get('/pengabdian')->assertOk()->assertSee('Pelatihan Konstruksi Tahan Gempa Warga Tasikmalaya');

        Livewire::test(EditPengabdian::class, ['record' => $pengabdian->getKey()])
            ->fillForm(['judul' => 'Pelatihan Rumah Tahan Gempa Desa Mugarsari'])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertRedirect(PengabdianResource::getUrl('index'));

        $this->get('/pengabdian')->assertOk()->assertSee('Pelatihan Rumah Tahan Gempa Desa Mugarsari');

        Livewire::test(ListPengabdians::class)
            ->assertCanSeeTableRecords([$pengabdian])
            ->filterTable('index_type', 'PROCEEDING')
            ->assertCanSeeTableRecords([$pengabdian])
            ->callTableAction('delete', $pengabdian);

        $this->assertDatabaseMissing('pengabdians', ['id' => $pengabdian->getKey()]);

        // 7. Prestasi Mahasiswa - Create, Read (termasuk mahasiswa & penyelenggara), Update, Delete
        Livewire::test(CreatePrestasi::class)
            ->fillForm([
                'judul' => 'Juara 1 Lomba Jembatan Baja Nasional',
                'mahasiswa' => 'Tim Galunggung Sipil',
                'kategori' => 'jembatan',
                'tingkat' => 'Juara 1 Nasional',
                'tahun' => 2026,
                'penyelenggara' => 'ITB Bandung',
                'deskripsi' => 'Merancang model jembatan baja ringan efisiensi tinggi.',
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect(PrestasiResource::getUrl('index'));

        $prestasi = Prestasi::where('judul', 'Juara 1 Lomba Jembatan Baja Nasional')->firstOrFail();

        $this->get('/prestasi-mahasiswa')
            ->assertOk()
            ->assertSee('Juara 1 Lomba Jembatan Baja Nasional')
            ->assertSee('Tim Galunggung Sipil')
            ->assertSee('ITB Bandung');

        Livewire::test(EditPrestasi::class, ['record' => $prestasi->getKey()])
            ->fillForm(['penyelenggara' => 'ITS Surabaya'])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertRedirect(PrestasiResource::getUrl('index'));

        $this->get('/prestasi-mahasiswa')->assertOk()->assertSee('ITS Surabaya');

        $this->get('/prestasi-mahasiswa')
            ->assertOk()
            ->assertSee('Muhamad Nizar Fauzi Raih Juara 1 Desain Logo Dies Natalis UNSIL 2026')
            ->assertSee('Rizal Fahmi Raih Juara 1 Lomba Nasional AutoCAD Competition 2026')
            ->assertSee('Tim “YATRA LAH YA” Raih Juara Harapan 2 National Tidar Paper Competition 2025')
            ->assertSee('Silva Darma Yunani, Nurul Fauziah, Razi Alfa Azkia (Tim YATRA LAH YA)')
            ->assertSee('ajang unjuk kemampuan dan kreativitas mahasiswa dalam bidang desain berbantuan komputer.')
            ->assertSee('bukti kreativitas dan kontribusi mahasiswa dalam bidang desain serta pengembangan identitas institusi.')
            ->assertSee('Inovasi Infrastruktur Transportasi Menuju Mobilitas Ramah Lingkungan')
            ->assertSee('https://www.instagram.com/p/Dg9L27Dz7b-/', false)
            ->assertSee('https://www.instagram.com/p/DhAKgsyznx1/', false)
            ->assertSee('https://www.instagram.com/p/DhA09QiTBQY/', false)
            ->assertSee('items-start', false)
            ->assertSee('sm:flex-nowrap', false)
            ->assertSee('Instagram @sipilunsil');

        Livewire::test(ListPrestasis::class)
            ->assertCanSeeTableRecords([$prestasi])
            ->callTableAction('delete', $prestasi);

        $this->assertDatabaseMissing('prestasis', ['id' => $prestasi->getKey()]);

        // 8. Tenaga Kependidikan - Create, Read, Hide Unpublished, Update, Delete
        TenagaKependidikan::create([
            'nama' => 'Staf Draft Uji',
            'jabatan' => 'Staf Rahasia',
            'bidang' => 'administrasi',
            'is_published' => false,
        ]);

        Livewire::test(CreateTenagaKependidikan::class)
            ->fillForm([
                'nama' => 'Dedi Hermawan, S.Kom.',
                'nip' => '199001012020121001',
                'jabatan' => 'Pranata Laboratorium Komputasi',
                'bidang' => 'laboratorium',
                'email' => 'dedi@unsil.ac.id',
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect(TenagaKependidikanResource::getUrl('index'));

        $tendik = TenagaKependidikan::where('nama', 'Dedi Hermawan, S.Kom.')->firstOrFail();

        $this->get('/tenaga-kependidikan')
            ->assertOk()
            ->assertSee('Dedi Hermawan, S.Kom.')
            ->assertSee('Pranata Laboratorium Komputasi')
            ->assertDontSee('Staf Draft Uji');

        Livewire::test(EditTenagaKependidikan::class, ['record' => $tendik->getKey()])
            ->fillForm(['jabatan' => 'Kepala Teknisi Laboratorium'])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertRedirect(TenagaKependidikanResource::getUrl('index'));

        $this->get('/tenaga-kependidikan')->assertOk()->assertSee('Kepala Teknisi Laboratorium');

        Livewire::test(ListTenagaKependidikans::class)
            ->assertCanSeeTableRecords([$tendik])
            ->callTableAction('delete', $tendik);

        $this->assertDatabaseMissing('tenaga_kependidikans', ['id' => $tendik->getKey()]);

        $this->get('/mahasiswa-alumni')
            ->assertOk()
            ->assertSee('1.191 Alumni');

        $this->get('/')
            ->assertOk()
            ->assertSee('Lihat 6 Laboratorium');

        // 9. Panduan KP & Skripsi - Create (default ke Alur Pengurusan Kerja Praktik), Read, Hide Unpublished, Update, Delete
        KerjaPraktik::create([
            'halaman' => 'alur-kerja-praktik',
            'judul' => 'Draft Panduan KP Rahasia',
            'kategori' => 'informasi',
            'is_published' => false,
        ]);

        Livewire::test(CreateKerjaPraktik::class)
            ->fillForm([
                'judul' => 'Syarat Pengajuan Surat Pengantar Kerja Praktik',
                'kategori' => 'persyaratan',
                'ringkasan' => 'Mahasiswa minimal telah menempuh 90 SKS aktif.',
                'konten' => '<p>Unggah transkrip sementara dan surat permohonan instansi.</p>',
                'tautan_url' => 'https://sipil.unsil.ac.id/panduan-kp',
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect(KerjaPraktikResource::getUrl('index'));

        $kp = KerjaPraktik::where('judul', 'Syarat Pengajuan Surat Pengantar Kerja Praktik')->firstOrFail();
        $this->assertSame('alur-kerja-praktik', $kp->halaman);

        $this->get('/alur-pengurusan-kerja-praktik')
            ->assertOk()
            ->assertSee('Syarat Pengajuan Surat Pengantar Kerja Praktik')
            ->assertSee('Mahasiswa minimal telah menempuh 90 SKS aktif.')
            ->assertDontSee('Draft Panduan KP Rahasia');

        Livewire::test(EditKerjaPraktik::class, ['record' => $kp->getKey()])
            ->fillForm(['judul' => 'Syarat & Alur Surat Pengantar Kerja Praktik'])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertRedirect(KerjaPraktikResource::getUrl('index'));

        $this->get('/alur-pengurusan-kerja-praktik')->assertOk()->assertSee('Syarat &amp; Alur Surat Pengantar Kerja Praktik', false);

        Livewire::test(ListKerjaPraktiks::class)
            ->assertSee('Lihat Alur KP')
            ->assertSee('Lihat Alur Skripsi')
            ->assertSee('Lihat Jalur Publikasi')
            ->assertCanSeeTableRecords([$kp])
            ->callTableAction('delete', $kp);

        $this->assertDatabaseMissing('kerja_praktiks', ['id' => $kp->getKey()]);

        // 9b. Peserta Kerja Praktik - Create, Read, Hide Unpublished, Update, Delete
        PesertaKerjaPraktik::create([
            'nama_mahasiswa' => 'Mahasiswa Draft KP',
            'npm' => '227011000',
            'angkatan' => '2022',
            'nama_perusahaan' => 'PT Draft Konstruksi',
            'dosen_wali' => 'Sri Wanto, S.T., M.T.',
            'dosen_penguji' => 'Ir. M. Ridha Al Mustafa, S.T., M.T.',
            'dosen_pembimbing_lapangan' => 'Budi Santoso, S.T.',
            'waktu_pelaksanaan' => 'Juli – Agustus 2026',
            'status' => 'Terjadwal',
            'is_published' => false,
        ]);

        Livewire::test(CreatePesertaKerjaPraktik::class)
            ->fillForm([
                'nama_mahasiswa' => 'Rizky Pratama Putra',
                'npm' => '227011042',
                'angkatan' => '2022',
                'nama_perusahaan' => 'PT Wijaya Karya (Persero) Tbk',
                'dosen_wali' => 'Sri Wanto, S.T., M.T.',
                'dosen_penguji' => 'Shanti Astri Noviani, S.Pd., M.T.',
                'dosen_pembimbing_lapangan' => 'Ir. Hendra Wijaya',
                'waktu_pelaksanaan' => '1 Juli – 31 Agustus 2026',
                'status' => 'Berlangsung',
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect(PesertaKerjaPraktikResource::getUrl('index'));

        $pesertaKp = PesertaKerjaPraktik::where('npm', '227011042')->firstOrFail();

        $this->get('/kerja-praktik')
            ->assertOk()
            ->assertSee('Rizky Pratama Putra')
            ->assertSee('227011042')
            ->assertSee('2022')
            ->assertSee('PT Wijaya Karya (Persero) Tbk')
            ->assertSee('Sri Wanto, S.T., M.T.')
            ->assertSee('Shanti Astri Noviani, S.Pd., M.T.')
            ->assertSee('Ir. Hendra Wijaya')
            ->assertSee('1 Juli – 31 Agustus 2026')
            ->assertSee('Berlangsung')
            ->assertDontSee('Mahasiswa Draft KP');

        $this->get('/daftar-kerja-praktik')
            ->assertRedirect(route('administrasi', ['tab' => 'kp']));

        $this->actingAs($user, 'web')
            ->get('/administrasi?tab=kp')
            ->assertOk()
            ->assertSee('Daftar Kerja Praktik')
            ->assertSee('kpDosenPenguji', false)
            ->assertSee('kpDosenPembimbingLapangan', false)
            ->assertSee('Rizky Pratama Putra')
            ->assertSee('2022')
            ->assertSee('Ir. Hendra Wijaya')
            ->assertSee('Berlangsung')
            ->assertDontSee('Mahasiswa Draft KP');

        Livewire::test(EditPesertaKerjaPraktik::class, ['record' => $pesertaKp->getKey()])
            ->fillForm([
                'nama_perusahaan' => 'PT Adhi Karya (Persero) Tbk',
                'status' => 'Selesai',
            ])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertRedirect(PesertaKerjaPraktikResource::getUrl('index'));

        $this->actingAs($user, 'web')
            ->get('/administrasi?tab=kp')
            ->assertOk()
            ->assertSee('PT Adhi Karya (Persero) Tbk')
            ->assertSee('Selesai');

        Livewire::test(ListPesertaKerjaPraktiks::class)
            ->assertCanSeeTableRecords([$pesertaKp])
            ->callTableAction('delete', $pesertaKp);

        $this->assertDatabaseMissing('peserta_kerja_praktiks', ['id' => $pesertaKp->getKey()]);

        // 9c. Dokumentasi Kerja Praktik - Create (Foto & Video), Read, Edit, Delete under Akademik
        $this->assertSame('Akademik', DokumentasiKerjaPraktikResource::getNavigationGroup());

        Livewire::test(CreateDokumentasiKerjaPraktik::class)
            ->fillForm([
                'media_type' => 'foto',
                'angkatan' => '2023',
                'judul' => 'Dokumentasi Lapangan Tol Cisumdawu',
                'media_file' => UploadedFile::fake()->image('kp-tol-2023.jpg'),
                'caption' => 'Peninjauan pembesian pier jembatan.',
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect(DokumentasiKerjaPraktikResource::getUrl('index'));

        $dokKp = DokumentasiKerjaPraktik::where('judul', 'Dokumentasi Lapangan Tol Cisumdawu')->firstOrFail();

        $this->get('/dokumentasi-kerja-praktik')
            ->assertOk()
            ->assertSee('Dokumentasi Lapangan Tol Cisumdawu')
            ->assertSee('Angkatan 2023 (1)');

        Livewire::test(EditDokumentasiKerjaPraktik::class, ['record' => $dokKp->getKey()])
            ->fillForm([
                'angkatan' => '2024',
                'caption' => 'Peninjauan pier jembatan diperbarui.',
            ])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertRedirect(DokumentasiKerjaPraktikResource::getUrl('index'));

        $this->get('/dokumentasi-kerja-praktik')
            ->assertOk()
            ->assertSee('Angkatan 2024 (1)')
            ->assertSee('Peninjauan pier jembatan diperbarui.');

        Livewire::test(ListDokumentasiKerjaPraktiks::class)
            ->assertCanSeeTableRecords([$dokKp])
            ->callTableAction('delete', $dokKp);

        $this->assertDatabaseMissing('dokumentasi_kerja_praktiks', ['id' => $dokKp->getKey()]);

        $longCaption = str_repeat('Dokumentasi lapangan lengkap proyek jembatan dan jalan tol. ', 12);
        Livewire::test(CreateDokumentasiKerjaPraktik::class)
            ->fillForm([
                'media_type' => 'video',
                'angkatan' => '2023',
                'judul' => 'Video Lapangan KP MP4',
                'media_file' => UploadedFile::fake()->create('210mcr.mp4', 12000, 'video/mp4'),
                'caption' => $longCaption,
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect(DokumentasiKerjaPraktikResource::getUrl('index'));

        $dokKpVideo = DokumentasiKerjaPraktik::where('judul', 'Video Lapangan KP MP4')->firstOrFail();
        $this->assertSame('video', $dokKpVideo->media_type);
        $this->get('/dokumentasi-kerja-praktik')
            ->assertOk()
            ->assertSee('Video Kerja Praktik')
            ->assertSee('Video Lapangan KP MP4')
            ->assertSee(trim($longCaption))
            ->assertDontSee('line-clamp-2', false)
            ->assertSee('w-[280px]', false)
            ->assertSee('aspect-[9/16]', false)
            ->assertSee('kp-video-player', false)
            ->assertSee('object-contain', false)
            ->assertSee('object-fit: contain !important;', false)
            ->assertDontSee('blur(20px)', false)
            ->assertDontSee('aspect-[4/3]', false)
            ->assertSee('max-w-5xl', false)
            ->assertSee('lg:col-span-7', false)
            ->assertDontSee('aspect-video', false)
            ->assertSee('<video', false)
            ->assertSee('visibilitychange', false)
            ->assertSee('pictureInPictureElement', false)
            ->assertSee('embedSrc', false);
        $dokKpVideo->delete();

        $herminaKpVideo = DokumentasiKerjaPraktik::create([
            'angkatan' => '2023',
            'media_type' => 'video',
            'judul' => 'Tim KP23_RS Hermina Arcamanik',
            'media_file' => 'dokumentasi-kp/kp-tim-23-rs-hermina-arcamanik.mp4',
            'caption' => 'Video dokumentasi kegiatan Kerja Praktik mahasiswa Program Studi S-1 Teknik Sipil UNSIL Angkatan 2023 pada proyek Pembangunan Gedung 3 Rumah Sakit Hermina Arcamanik.',
            'urutan' => 4,
            'is_published' => true,
        ]);

        $this->assertSame(['width' => 1280, 'height' => 720], $herminaKpVideo->videoDimensions());
        $this->assertTrue($herminaKpVideo->isLandscapeVideo());
        $this->get('/dokumentasi-kerja-praktik')
            ->assertOk()
            ->assertSee('Tim KP23_RS Hermina Arcamanik')
            ->assertSee('videos/kp/kp-tim-23-rs-hermina-arcamanik.mp4')
            ->assertSee('aspect-[16/9]', false);
        $herminaKpVideo->delete();

        $patimbanKpVideo = DokumentasiKerjaPraktik::create([
            'angkatan' => '2023',
            'media_type' => 'video',
            'judul' => 'Kelompok KP 16_Jalan Tol Patimban Paket 3 & 4',
            'media_file' => 'dokumentasi-kp/kp-kelompok-16-jalan-tol-patimban.mp4',
            'caption' => 'Video dokumentasi kegiatan Kerja Praktik mahasiswa Program Studi S-1 Teknik Sipil UNSIL Kelompok 16 pada proyek Jalan Tol Patimban Paket 3 & 4.',
            'urutan' => 5,
            'is_published' => true,
        ]);

        $this->assertSame(['width' => 464, 'height' => 832], $patimbanKpVideo->videoDimensions());
        $this->assertFalse($patimbanKpVideo->isLandscapeVideo());
        $this->get('/dokumentasi-kerja-praktik')
            ->assertOk()
            ->assertSee('Kelompok KP 16_Jalan Tol Patimban Paket 3 &amp; 4', false)
            ->assertSee('videos/kp/kp-kelompok-16-jalan-tol-patimban.mp4')
            ->assertSee('aspect-[9/16]', false);
        $patimbanKpVideo->delete();

        $marundaKpVideo = DokumentasiKerjaPraktik::create([
            'angkatan' => '2023',
            'media_type' => 'video',
            'judul' => 'Kelompok 15_Rusun Marunda',
            'media_file' => 'dokumentasi-kp/kp-kelompok-15-rusun-marunda.mp4',
            'caption' => 'Video dokumentasi kegiatan Kerja Praktik mahasiswa Program Studi S-1 Teknik Sipil UNSIL Kelompok 15 pada proyek Rusun Marunda, Cilincing, Jakarta Utara.',
            'urutan' => 6,
            'is_published' => true,
        ]);

        $this->assertSame(['width' => 1280, 'height' => 720], $marundaKpVideo->videoDimensions());
        $this->assertTrue($marundaKpVideo->isLandscapeVideo());
        $this->get('/dokumentasi-kerja-praktik')
            ->assertOk()
            ->assertSee('Kelompok 15_Rusun Marunda')
            ->assertSee('videos/kp/kp-kelompok-15-rusun-marunda.mp4')
            ->assertSee('aspect-[16/9]', false);
        $marundaKpVideo->delete();

        $pamJayaKpVideo = DokumentasiKerjaPraktik::create([
            'angkatan' => '2023',
            'media_type' => 'video',
            'judul' => 'Kelompok 13 PAM JAYA',
            'media_file' => 'dokumentasi-kp/kp-kelompok-13-pam-jaya.mp4',
            'caption' => 'Video dokumentasi kegiatan Kerja Praktik mahasiswa Program Studi S-1 Teknik Sipil UNSIL Kelompok 13 pada proyek PAM JAYA.',
            'urutan' => 7,
            'is_published' => true,
        ]);

        $this->assertSame(['width' => 720, 'height' => 1280], $pamJayaKpVideo->videoDimensions());
        $this->assertFalse($pamJayaKpVideo->isLandscapeVideo());
        $this->get('/dokumentasi-kerja-praktik')
            ->assertOk()
            ->assertSee('Kelompok 13 PAM JAYA')
            ->assertSee('videos/kp/kp-kelompok-13-pam-jaya.mp4')
            ->assertSee('aspect-[9/16]', false);
        $pamJayaKpVideo->delete();

        $cyscKpVideo = DokumentasiKerjaPraktik::create([
            'angkatan' => '2023',
            'media_type' => 'video',
            'judul' => 'Kelompok 2_Proyek Pembangunan Asrama Atlet dan Prasarana Pendukung CYSC',
            'media_file' => 'dokumentasi-kp/kp-angkatan-2023-3.mp4',
            'caption' => 'Video dokumentasi kegiatan Kerja Praktik mahasiswa Program Studi S-1 Teknik Sipil UNSIL Kelompok 2 pada Proyek Pembangunan Asrama Atlet dan Prasarana Pendukung CYSC.',
            'urutan' => 2,
            'is_published' => true,
        ]);

        $this->get('/dokumentasi-kerja-praktik')
            ->assertOk()
            ->assertSee('Kelompok 2_Proyek Pembangunan Asrama Atlet dan Prasarana Pendukung CYSC')
            ->assertSee('videos/kp/kp-angkatan-2023-3.mp4');
        $cyscKpVideo->delete();

        $geneBankKpVideo = DokumentasiKerjaPraktik::create([
            'angkatan' => '2023',
            'media_type' => 'video',
            'judul' => 'Kelompok 19_Proyek Gedung Gene Bank Indonesia',
            'media_file' => 'dokumentasi-kp/kp-kelompok-19-proyek-gedung-gene-bank-indonesia.mp4',
            'caption' => 'Video dokumentasi kegiatan Kerja Praktik mahasiswa Program Studi S-1 Teknik Sipil UNSIL Kelompok 19 pada Proyek Gedung Gene Bank Indonesia.',
            'urutan' => 8,
            'is_published' => true,
        ]);

        $this->assertSame(['width' => 1244, 'height' => 720], $geneBankKpVideo->videoDimensions());
        $this->assertTrue($geneBankKpVideo->isLandscapeVideo());
        $this->get('/dokumentasi-kerja-praktik')
            ->assertOk()
            ->assertSee('Kelompok 19_Proyek Gedung Gene Bank Indonesia')
            ->assertSee('videos/kp/kp-kelompok-19-proyek-gedung-gene-bank-indonesia.mp4')
            ->assertSee('aspect-[16/9]', false);
        $geneBankKpVideo->delete();

        $kelompok3GeneBankKpVideo = DokumentasiKerjaPraktik::create([
            'angkatan' => '2023',
            'media_type' => 'video',
            'judul' => 'Kelompok 3_Gene Bank Indonesia_Brantas Abipraya',
            'media_file' => 'dokumentasi-kp/kp-kelompok-3-gene-bank-indonesia-brantas-abipraya.mp4',
            'caption' => 'Video dokumentasi kegiatan Kerja Praktik mahasiswa Program Studi S-1 Teknik Sipil UNSIL Kelompok 3 pada proyek Gene Bank Indonesia (PT Brantas Abipraya).',
            'urutan' => 9,
            'is_published' => true,
        ]);

        $this->assertSame(['width' => 1280, 'height' => 720], $kelompok3GeneBankKpVideo->videoDimensions());
        $this->assertTrue($kelompok3GeneBankKpVideo->isLandscapeVideo());
        $this->get('/dokumentasi-kerja-praktik')
            ->assertOk()
            ->assertSee('Kelompok 3_Gene Bank Indonesia_Brantas Abipraya')
            ->assertSee('videos/kp/kp-kelompok-3-gene-bank-indonesia-brantas-abipraya.mp4')
            ->assertSee('aspect-[16/9]', false);
        $kelompok3GeneBankKpVideo->delete();

        $gaiaDataCenterKpVideo = DokumentasiKerjaPraktik::create([
            'angkatan' => '2023',
            'media_type' => 'video',
            'judul' => 'Kelompok 1_Gedung GAIA Data Center J.O',
            'media_file' => 'dokumentasi-kp/kp-kelompok-1-gedung-gaia-data-center-jo.mp4',
            'caption' => 'Video dokumentasi kegiatan Kerja Praktik mahasiswa Program Studi S-1 Teknik Sipil UNSIL Kelompok 1 pada proyek Gedung GAIA Data Center J.O.',
            'urutan' => 10,
            'is_published' => true,
        ]);

        $this->assertSame(['width' => 1280, 'height' => 720], $gaiaDataCenterKpVideo->videoDimensions());
        $this->assertTrue($gaiaDataCenterKpVideo->isLandscapeVideo());
        $this->get('/dokumentasi-kerja-praktik')
            ->assertOk()
            ->assertSee('Kelompok 1_Gedung GAIA Data Center J.O')
            ->assertSee('videos/kp/kp-kelompok-1-gedung-gaia-data-center-jo.mp4')
            ->assertSee('aspect-[16/9]', false);
        $gaiaDataCenterKpVideo->delete();

        // 9c. Informasi Proses Publikasi - Create, Hide Unpublished, Read, Update, Delete
        Livewire::test(CreateProsesPublikasi::class)
            ->fillForm([
                'nama_mahasiswa' => 'Rafi Pratama Putra',
                'npm' => '217011045',
                'judul_artikel' => 'Analisis Stabilitas Lereng Ruas Jalan Tasikmalaya-Garut',
                'dosen_pembimbing_1' => 'Andhy Romdani, S.T., M.Eng., Ph.D.',
                'dosen_pembimbing_2' => 'Galih Rahmat Jatnika, S.T., M.T.',
                'dosen_penguji_1' => 'Dr. Ir. Yusep Ramdani, S.T., M.T., IPM., ASEAN Eng.',
                'dosen_penguji_2' => 'Intan Nuriska Rachma, M.T.',
                'konten_berita' => UploadedFile::fake()->image('berita-publikasi.jpg', 800, 450),
                'nama_jurnal' => 'Journal of Civil Engineering Forum',
                'sinta' => 'Sinta 1',
                'scopus' => 'Q2',
                'tanggal_terbit' => '2026-12-17',
                'link' => 'https://jurnal.ugm.ac.id/jcef/article/view/12345',
                'progres' => 'Under Review',
                'status' => 'Diproses',
                'is_published' => false,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect(ProsesPublikasiResource::getUrl('index'));

        $prosesPublikasi = ProsesPublikasi::where('npm', '217011045')->firstOrFail();

        $this->get('/informasi-proses-publikasi')
            ->assertOk()
            ->assertDontSee('Rafi Pratama Putra')
            ->assertDontSee('Nomor Surat');

        Livewire::test(EditProsesPublikasi::class, ['record' => $prosesPublikasi->getKey()])
            ->fillForm([
                'progres' => 'Accepted / LoA',
                'status' => 'Selesai',
                'is_published' => true,
            ])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertRedirect(ProsesPublikasiResource::getUrl('index'));

        $this->get('/informasi-proses-publikasi')
            ->assertOk()
            ->assertSee('Daftar Proses Publikasi Mahasiswa')
            ->assertSee('Rafi Pratama Putra')
            ->assertSee('217011045')
            ->assertSee('Analisis Stabilitas Lereng Ruas Jalan Tasikmalaya-Garut')
            ->assertSee($prosesPublikasi->konten_berita_url, false)
            ->assertSee('Journal of Civil Engineering Forum')
            ->assertSee('Sinta 1')
            ->assertSee('Q2')
            ->assertSee('https://jurnal.ugm.ac.id/jcef/article/view/12345')
            ->assertSee('Accepted / LoA')
            ->assertSee('Selesai')
            ->assertDontSee('Nomor Surat');

        Livewire::test(ListProsesPublikasis::class)
            ->assertCanSeeTableRecords([$prosesPublikasi])
            ->callTableAction('delete', $prosesPublikasi);

        $this->assertDatabaseMissing('proses_publikasis', ['id' => $prosesPublikasi->getKey()]);

        // 10. Galeri Fasilitas - Create, Read, Preserve Seeded Image on Edit, Delete
        $this->seed(FacilityPhotoSeeder::class);

        $seededKantin = FacilityPhoto::where('facility_key', 'kantin')->orderBy('urutan')->firstOrFail();

        Livewire::test(EditFacilityPhoto::class, ['record' => $seededKantin->getKey()])
            ->fillForm(['caption' => 'Area Makan Utama Kantin Teknik'])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertRedirect(FacilityPhotoResource::getUrl('index'));

        $seededKantin->refresh();
        $this->assertSame('images/kantin-1.jpg', $seededKantin->image);
        $this->get('/kantin')->assertOk()->assertSee('Area Makan Utama Kantin Teknik');

        Livewire::test(CreateFacilityPhoto::class)
            ->fillForm([
                'facility_key' => 'aula',
                'title' => 'Foto Aula Uji Baru',
                'image' => UploadedFile::fake()->createWithContent(
                    'aula-baru.jpg',
                    file_get_contents(public_path('images/event-1.jpg'))
                ),
                'caption' => 'Panggung Utama Aula FT',
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect(FacilityPhotoResource::getUrl('index'));

        $aulaPhoto = FacilityPhoto::where('title', 'Foto Aula Uji Baru')->firstOrFail();

        $this->get('/aula')
            ->assertOk()
            ->assertSee('Galeri Ruang Aula')
            ->assertSee('Panggung Utama Aula FT');

        Livewire::test(ListFacilityPhotos::class)
            ->assertSee('Lihat di Web')
            ->assertCanSeeTableRecords([$aulaPhoto])
            ->filterTable('facility_key', 'aula')
            ->assertCanSeeTableRecords([$aulaPhoto])
            ->callTableAction('delete', $aulaPhoto);

        $this->assertDatabaseMissing('facility_photos', ['id' => $aulaPhoto->getKey()]);

        // 11. Portal Layanan Terpadu, Instagram & Tracer Study di SiteSetting
        Livewire::test(CreateSiteSetting::class)
            ->fillForm([
                'layanan_portal_url' => 'https://drive.unsil.ac.id/portal-ta-baru',
                'instagram_url' => 'https://instagram.com/sipilunsil.official',
                'alumni_tracer_url' => 'https://tracer.unsil.ac.id/sipil',
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect(SiteSettingResource::getUrl('index'));

        $this->get('/')
            ->assertOk()
            ->assertSee('@sipilunsil.official');

        $this->get('/ikatan-alumni')
            ->assertOk()
            ->assertSee('https://tracer.unsil.ac.id/sipil', false);

        $mahasiswa = User::factory()->create([
            'npm'         => '217002999',
            'role'        => User::ROLE_MAHASISWA,
            'password'    => 'rahasia123',
            'is_active'   => true,
            'is_verified' => true,
        ]);

        $this->post(route('layanan.login'), [
            'login' => '217002999',
            'password' => 'rahasia123',
        ])->assertRedirect('https://drive.unsil.ac.id/portal-ta-baru');

        $this->get('/layanan')
            ->assertOk()
            ->assertSee('https://drive.unsil.ac.id/portal-ta-baru', false);

        // 12. Agenda Kegiatan - Create, Read di sidebar Berita, Update, Delete
        Livewire::test(CreateAgenda::class)
            ->fillForm([
                'judul' => 'Kuliah Umum Rekayasa Gempa 2027',
                'tanggal_label' => '15 Januari 2027',
                'status' => 'mendatang',
                'lokasi' => 'Auditorium FT UNSIL',
                'subjudul' => 'Pembicara Nasional',
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect(AgendaResource::getUrl('index'));

        $agenda = Agenda::where('judul', 'Kuliah Umum Rekayasa Gempa 2027')->firstOrFail();

        $this->get('/berita')->assertOk()->assertSee('Kuliah Umum Rekayasa Gempa 2027');

        Livewire::test(EditAgenda::class, ['record' => $agenda->getKey()])
            ->fillForm(['status' => 'selesai', 'judul' => 'Kuliah Umum Rekayasa Gempa (Selesai)'])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertRedirect(AgendaResource::getUrl('index'));

        $this->get('/berita')->assertOk()->assertSee('Kuliah Umum Rekayasa Gempa (Selesai)');

        Livewire::test(ListAgendas::class)
            ->assertCanSeeTableRecords([$agenda])
            ->callTableAction('delete', $agenda);

        $this->assertDatabaseMissing('agendas', ['id' => $agenda->getKey()]);

        // 13. Mitra & Kolaborasi - Create, Read di Kolaborasi, Update, Delete
        Livewire::test(CreateMitra::class)
            ->fillForm([
                'nama' => 'PT Adhi Karya (Persero) Tbk',
                'kategori' => 'industri',
                'periode' => '2025 – 2030',
                'deskripsi' => 'Magang industri & kuliah praktisi konstruksi jalan tol.',
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect(MitraResource::getUrl('index'));

        $mitra = Mitra::where('nama', 'PT Adhi Karya (Persero) Tbk')->firstOrFail();

        $this->get('/kolaborasi')
            ->assertOk()
            ->assertSee('PT Adhi Karya (Persero) Tbk')
            ->assertSee('Perjanjian Kerja Sama (PKS) antara FT UNSIL dan FT UNS')
            ->assertSee('images/kolaborasi/pks-ft-unsil-ft-uns/foto-1.jpg')
            ->assertSee('images/kolaborasi/pks-ft-unsil-ft-uns/foto-4.jpg')
            ->assertSee('images/kolaborasi/pks-ft-unsil-ft-uns/foto-6.jpg')
            ->assertSee('images/kolaborasi/pks-ft-unsil-ft-uns/foto-7.jpg')
            ->assertDontSee('images/kolaborasi/pks-ft-unsil-ft-uns/foto-2.jpg')
            ->assertDontSee('images/kolaborasi/pks-ft-unsil-ft-uns/foto-3.jpg')
            ->assertDontSee('images/kolaborasi/pks-ft-unsil-ft-uns/foto-5.jpg')
            ->assertSee('Implementasi PKS antara FT UNSIL dan FT UNS: Penguji Eksternal untuk Sidang Akhir Program S3 UNS (Promovendus Sri Wanto)')
            ->assertSee('images/kolaborasi/implementasi-pks-sidang-s3-uns/foto-1.jpg')
            ->assertSee('images/kolaborasi/implementasi-pks-sidang-s3-uns/foto-3.jpg')
            ->assertSee('images/kolaborasi/implementasi-pks-sidang-s3-uns/foto-4.jpg')
            ->assertSee('images/kolaborasi/implementasi-pks-sidang-s3-uns/foto-5.jpg')
            ->assertDontSee('images/kolaborasi/implementasi-pks-sidang-s3-uns/foto-2.jpg')
            ->assertDontSee('Delegasi Prodi Teknik Sipil FT UNSIL tiba di Fakultas Teknik')
            ->assertDontSee('usai sidang.')
            ->assertSee('openKolaborasiModal(this)', false);

        Livewire::test(EditMitra::class, ['record' => $mitra->getKey()])
            ->fillForm(['periode' => '2026 – 2031'])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertRedirect(MitraResource::getUrl('index'));

        $this->get('/kolaborasi')->assertOk()->assertSee('2026 – 2031');

        Livewire::test(ListMitras::class)
            ->assertCanSeeTableRecords([$mitra])
            ->callTableAction('delete', $mitra);

        $this->assertDatabaseMissing('mitras', ['id' => $mitra->getKey()]);

        // 14. Ikatan Alumni + Alur Skripsi via Panduan KP, Skripsi & Publikasi
        Livewire::test(CreateKemahasiswaanItem::class)
            ->fillForm([
                'bagian' => 'alumni',
                'judul' => 'Forum Alumni Teknik Sipil 2027',
                'deskripsi' => 'Temu alumni dan sharing karier industri konstruksi.',
                'ikon' => 'fa-solid fa-star',
                'warna' => 'blue',
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect(KemahasiswaanResource::getUrl('index'));

        $alumniItem = KemahasiswaanItem::where('judul', 'Forum Alumni Teknik Sipil 2027')->firstOrFail();

        $this->get('/ikatan-alumni')->assertOk()->assertSee('Forum Alumni Teknik Sipil 2027');

        Livewire::test(EditKemahasiswaanItem::class, ['record' => $alumniItem->getKey()])
            ->fillForm(['judul' => 'Forum IKATSI UNSIL 2027'])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertRedirect(KemahasiswaanResource::getUrl('index'));

        $this->get('/ikatan-alumni')->assertOk()->assertSee('Forum IKATSI UNSIL 2027');

        Livewire::test(ListKemahasiswaanItems::class)
            ->assertSee('Lihat di Web')
            ->assertCanSeeTableRecords([$alumniItem])
            ->callTableAction('delete', $alumniItem);

        $this->assertDatabaseMissing('kemahasiswaan_items', ['id' => $alumniItem->getKey()]);

        Livewire::test(CreateKerjaPraktik::class)
            ->fillForm([
                'halaman' => 'alur-skripsi',
                'judul' => 'Tahap Pengajuan Judul Tugas Akhir',
                'kategori' => 'alur',
                'ringkasan' => 'Konsultasikan topik ke koordinator KBK.',
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect(KerjaPraktikResource::getUrl('index'));

        $alurSkripsi = KerjaPraktik::where('judul', 'Tahap Pengajuan Judul Tugas Akhir')->firstOrFail();
        $this->get('/alur-pengurusan-skripsi')->assertOk()->assertSee('Tahap Pengajuan Judul Tugas Akhir');
        $alurSkripsi->delete();
    }

    public function test_cv_pdf_upload_auto_fills_dosen_form_and_supports_gemini(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create();
        $this->actingAs($admin);

        $cvLines = [
            'Dr. Siti Aminah, S.T., M.Eng.',
            'Dosen Tetap Program Studi Teknik Sipil | Lektor',
            'Email: sitiaminah@unsil.ac.id | Telepon: 081234567890',
            'NIDN: 0415098802',
            'ORCID iD: 0009-0001-2345-6789 | SINTA ID: 6123456',
            'PROFIL AKADEMIK',
            'Siti Aminah menekuni bidang Rekayasa Sumber Daya Air, hidrolika sungai, dan pemodelan banjir.',
            'RIWAYAT PENDIDIKAN',
            'Magister (S2) Teknik Sipil - Universitas Gadjah Mada (2015 - 2017)',
            'Sarjana (S1) Teknik Sipil - Institut Teknologi Bandung (2010 - 2014)',
            'PENGALAMAN KERJA',
            'Dosen Program Studi Teknik Sipil - Universitas Siliwangi (2019 - Sekarang)',
            'PELATIHAN',
            'Pemodelan Banjir HEC-RAS 2D - HATHI (2024)',
            'PUBLIKASI ILMIAH',
            'Aminah, S. (2025). Pemodelan Debit Banjir DAS Citanduy Menggunakan HEC-HMS. Jurnal Teknik Hidraulik, 12(1). https://doi.org/10.1000/test.2025',
        ];

        $commands = "BT\n/F1 11 Tf\n50 760 Td\n14 TL\n";
        foreach ($cvLines as $idx => $line) {
            $escaped = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $line);
            $commands .= ($idx === 0 ? "({$escaped}) Tj\n" : "({$escaped}) '\n");
        }
        $commands .= 'ET';

        $compressed = gzcompress($commands);
        $pdf = "%PDF-1.4\n"
            ."1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n"
            ."2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n"
            ."3 0 obj << /Type /Page /Parent 2 0 R /Contents 4 0 R >> endobj\n"
            .'4 0 obj << /Length '.strlen($compressed)." /Filter /FlateDecode >>\nstream\n{$compressed}\nendstream\nendobj\n%%EOF";

        $uploadedPdf = UploadedFile::fake()->createWithContent('cv-siti-aminah.pdf', $pdf);

        $livewire = Livewire::test(CreateDosen::class)
            ->fillForm(['cv_file' => $uploadedPdf]);

        $formState = $livewire->get('data');
        $this->assertSame('Dr. Siti Aminah, S.T., M.Eng.', $formState['nama']);
        $this->assertSame('dr-siti-aminah-st-meng', $formState['slug']);
        $this->assertSame('sitiaminah@unsil.ac.id', $formState['email']);
        $this->assertSame('0415098802', $formState['nidn']);
        $this->assertSame('keairan', $formState['kbk']);
        $this->assertNotEmpty($formState['pendidikan']);
        $this->assertNotEmpty($formState['pengalaman_kerja']);
        $this->assertNotEmpty($formState['pelatihan']);
        $this->assertNotEmpty($formState['publikasi']);

        // Admin merevisi satu kolom lalu menyimpan.
        $livewire
            ->fillForm(['badge_peran' => 'Koordinator Riset Keairan'])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect(DosenResource::getUrl('index'));

        $dosen = Dosen::where('slug', 'dr-siti-aminah-st-meng')->firstOrFail();
        $this->assertSame('Koordinator Riset Keairan', $dosen->badge_peran);
        $this->assertNotNull($dosen->cv_file);

        $this->get('/dosen/dr-siti-aminah-st-meng')
            ->assertOk()
            ->assertSee('Dr. Siti Aminah, S.T., M.Eng.')
            ->assertSee('Koordinator Riset Keairan')
            ->assertSee('Universitas Gadjah Mada')
            ->assertSee('HEC-RAS 2D');

        // Verifikasi jalur Gemini API ketika GEMINI_API_KEY diatur.
        config(['services.gemini.key' => 'test-gemini-key']);
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'status' => 'completed',
                'steps' => [[
                    'type' => 'model_output',
                    'content' => [[
                        'type' => 'text',
                        'text' => json_encode([
                            'nama' => 'Ir. Rahmat Hidayat, M.T.',
                            'kbk' => 'struktur',
                            'email' => 'rahmathidayat@unsil.ac.id',
                            'biografi' => 'Dosen bidang rekayasa struktur tahan gempa.',
                            'pendidikan' => [[
                                'jenjang' => 'Magister (S2)',
                                'periode' => '2018',
                                'institusi' => 'ITS Surabaya',
                                'prodi' => 'Teknik Sipil',
                                'predikat' => 'Cum Laude',
                            ]],
                        ]),
                    ]],
                ]],
            ], 200),
        ]);

        $tmpPdf = tempnam(sys_get_temp_dir(), 'gem_');
        file_put_contents($tmpPdf, $pdf);
        try {
            $geminiResult = app(CvAutoFiller::class)->extractFromPath($tmpPdf, 'application/pdf');
        } finally {
            @unlink($tmpPdf);
        }

        $this->assertSame('gemini', $geminiResult['source']);
        $this->assertSame('Ir. Rahmat Hidayat, M.T.', $geminiResult['fields']['nama']);
        $this->assertSame('struktur', $geminiResult['fields']['kbk']);

        // Verifikasi ekstraktor PDF menangani Type0 Identity-H literal CID dan digit '0' pada bfrange.
        $cmapStream = gzcompress("begincmap\n5 beginbfchar\n<0003> <0020>\n<0024> <0041>\n<0029> <0044>\n<001C> <0049>\nendbfchar\n1 beginbfrange\n<02A1> <02AA> <002E>\nendbfrange\nendcmap");
        $xobjStream = gzcompress("BT\n/F10 24 Tf\n1 0 0 -1 50 40 Tm\n(\x00$) Tj\n20 0 Td\n(\x00\\)) Tj\n20 0 Td\n(\x00\x1C) Tj\n(\x00\x03) Tj\n<02A502A302A402AA> Tj\nET");
        $pageStream = gzcompress("q 1 0 0 -1 0 842 cm\n/X1 Do\nQ");
        $cidPdf = "%PDF-1.4\n"
            ."1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n"
            ."2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n"
            ."3 0 obj << /Type /Page /Parent 2 0 R /Resources << /XObject << /X1 4 0 R >> >> /Contents 5 0 R >> endobj\n"
            .'4 0 obj << /Type /XObject /Subtype /Form /Resources << /Font << /F10 6 0 R >> >> /Length '.strlen($xobjStream)." /Filter /FlateDecode >>\nstream\n{$xobjStream}\nendstream\nendobj\n"
            .'5 0 obj << /Length '.strlen($pageStream)." /Filter /FlateDecode >>\nstream\n{$pageStream}\nendstream\nendobj\n"
            ."6 0 obj << /Type /Font /Subtype /Type0 /Encoding /Identity-H /ToUnicode 7 0 R >> endobj\n"
            .'7 0 obj << /Length '.strlen($cmapStream)." /Filter /FlateDecode >>\nstream\n{$cmapStream}\nendstream\nendobj\n%%EOF";

        $decodedCid = app(PdfTextExtractor::class)->extractFromBinary($cidPdf);
        $this->assertSame('ADI 2017', $decodedCid);

        // Pastikan jalur parser lokal yang diuji tanpa intervensi Gemini fake dari blok sebelumnya.
        config(['services.gemini.key' => '']);

        // Verifikasi format CV gaya Hidayanto (typo PENGALMAN KERJA, Sertifikasi, Pelatihan, BUKU tanpa cover) otomatis terisi dan tertaut.
        $hidayantoLikeLines = [
            'CURRICULUM VITAE',
            'DATA PRIBADI',
            'Nama : RIZKI PRATAMA, S.T., M.T.',
            'NIP : 199203102022031002',
            'e-mail : rizkipratama@unsil.ac.id',
            'Handphone : 081311223344',
            'PENDIDIKAN FORMAL',
            '1. 2015 - 2018 : Program Magister, Fakultas Teknik Sipil dan Lingkungan, Prog. Studi',
            'Manajemen dan Rekayasa Konstruksi, Institut Teknologi Bandung, Bandung, Jawa Barat.',
            'PENGALMAN KERJA',
            '1. 2022 - Sekarang : Dosen Manajemen Konstruksi, Jurusan Teknik Sipil, Fakultas',
            'Teknik, Universitas Siliwangi.',
            'Sertifikasi',
            '1. 2025 - 2028 : Certified Practitioner of Internal Audit (CPIA).',
            'Pelatihan',
            '1. 2026 : Probity Audit',
            'BUKU',
            '1. 2025 - Rekayasa Biaya Konstruksi Modern. Bandung: CV Uji Terbit. ISBN',
            '978-623-9999-01-1.',
        ];
        $hCommands = "BT\n/F1 11 Tf\n50 760 Td\n14 TL\n";
        foreach ($hidayantoLikeLines as $idx => $line) {
            $escaped = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $line);
            $hCommands .= ($idx === 0 ? "({$escaped}) Tj\n" : "({$escaped}) '\n");
        }
        $hCommands .= 'ET';
        $hCompressed = gzcompress($hCommands);
        $hPdf = "%PDF-1.4\n"
            ."1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n"
            ."2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n"
            ."3 0 obj << /Type /Page /Parent 2 0 R /Contents 4 0 R >> endobj\n"
            .'4 0 obj << /Length '.strlen($hCompressed)." /Filter /FlateDecode >>\nstream\n{$hCompressed}\nendstream\nendobj\n%%EOF";

        $hUploaded = UploadedFile::fake()->createWithContent('cv-rizki.pdf', $hPdf);
        $hForm = Livewire::test(CreateDosen::class)->fillForm(['cv_file' => $hUploaded]);
        $hState = $hForm->get('data');

        $this->assertSame('Rizki Pratama, S.T., M.T.', $hState['nama']);
        $this->assertSame('manajemen', $hState['kbk']);
        $this->assertCount(1, $hState['pendidikan']);
        $this->assertSame('Institut Teknologi Bandung', $hState['pendidikan'][array_key_first($hState['pendidikan'])]['institusi']);
        $this->assertCount(1, $hState['pengalaman_kerja']);
        $this->assertCount(2, $hState['pelatihan']);
        $this->assertNotEmpty($hState['bukus'] ?? []);

        $hForm->call('create')->assertHasNoFormErrors();
        $rizki = Dosen::where('slug', 'rizki-pratama-st-mt')->firstOrFail();
        $this->assertTrue($rizki->bukus()->where('isbn', '978-623-9999-01-1')->exists());
        $this->get('/dosen/rizki-pratama-st-mt')
            ->assertOk()
            ->assertSee('Rekayasa Biaya Konstruksi Modern')
            ->assertSee('Certified Practitioner of Internal Audit (CPIA)');
    }

    public function test_dosen_form_manages_books_multi_author_photos_and_docx_cv(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create();
        $this->actingAs($admin);

        // 1. Buat buku bersama (co-author) & tautkan langsung dari form Biodata Dosen.
        $sharedBook = Buku::create([
            'judul' => 'Kimia Lingkungan Co-Author Uji',
            'penulis' => 'Tim Penulis Dosen Teknik Sipil',
            'penulis_route' => 'dosen.raden-roro-dita',
            'kategori' => 'non-fiksi',
            'label' => 'Book Chapter',
            'tahun' => 2026,
            'isbn' => '978-634-7526-99-9',
            'is_published' => true,
        ]);

        $dita = Dosen::create([
            'slug' => 'raden-roro-dita',
            'nama' => 'Raden Roro Dita Arviananda, S.Pd., M.Eng.',
            'kbk' => 'keairan',
            'profile_route' => 'dosen.raden-roro-dita',
            'is_published' => true,
        ]);

        $galih = Dosen::create([
            'slug' => 'galih-rahmat-jatnika',
            'nama' => 'Galih Rahmat Jatnika, M.T.',
            'kbk' => 'keairan',
            'is_published' => true,
        ]);

        // Hubungkan buku milik Bu Dita ke profil Pak Galih langsung lewat EditDosen,
        // sekaligus tambahkan foto proyek, sertifikasi, dan penelitian.
        $sampleImg = file_get_contents(public_path('images/event-1.jpg'));

        Livewire::test(EditDosen::class, ['record' => $galih->getKey()])
            ->fillForm([
                'bukus' => [$sharedBook->getKey()],
                'pengalaman_kerja' => [[
                    'tag' => 'Proyek Lingkungan',
                    'jabatan' => 'Ketua Tim Kajian TPA',
                    'instansi' => 'Pemkot Tasikmalaya',
                    'periode' => '2026',
                    'deskripsi' => 'Evaluasi kualitas air lindi dan penataan zona TPA.',
                    'gambar' => [UploadedFile::fake()->createWithContent('foto-proyek.jpg', $sampleImg)],
                ]],
                'pelatihan' => [[
                    'nama' => 'Ahli K3 Konstruksi BNSP',
                    'penyelenggara' => 'BNSP',
                    'tahun' => '2026',
                    'gambar' => [UploadedFile::fake()->createWithContent('sertifikat-k3.jpg', $sampleImg)],
                ]],
                'publikasi' => [[
                    'jenis' => 'Jurnal Nasional Terakreditasi',
                    'tahun' => '2026',
                    'judul' => 'Evaluasi Drainase Berbasis EPA SWMM 5.2',
                    'gambar' => [UploadedFile::fake()->createWithContent('foto-riset.jpg', $sampleImg)],
                ]],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $galih->refresh();
        $this->assertTrue($galih->bukus()->whereKey($sharedBook->getKey())->exists());

        // Buku co-author tampil di kedua profil dosen sekaligus & link pada /buku aktif.
        $this->get('/dosen/raden-roro-dita')->assertOk()->assertSee('Kimia Lingkungan Co-Author Uji');
        $this->get('/dosen/galih-rahmat-jatnika')
            ->assertOk()
            ->assertSee('Kimia Lingkungan Co-Author Uji')
            ->assertSee('Evaluasi kualitas air lindi')
            ->assertSee('Lihat Sertifikat')
            ->assertSee('Perbesar dokumentasi Evaluasi Drainase Berbasis EPA SWMM 5.2')
            ->assertSee('modal-piagam-dosen');
        $this->get('/buku')->assertOk()->assertSee('Kimia Lingkungan Co-Author Uji');

        // Lepas tautan buku utama lewat EditDosen -> tidak tampil lagi di profil Bu Dita.
        Livewire::test(EditDosen::class, ['record' => $dita->getKey()])
            ->fillForm(['bukus' => []])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get('/dosen/raden-roro-dita')->assertOk()->assertDontSee('Kimia Lingkungan Co-Author Uji');

        // 2. Uji upload file CV .docx langsung di CreateDosen & auto-fill.
        $docxTmp = tempnam(sys_get_temp_dir(), 'cvdocx_');
        $zip = new \ZipArchive();
        $zip->open($docxTmp, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="xml" ContentType="application/xml"/></Types>');
        $zip->addFromString('word/document.xml', '<?xml version="1.0" encoding="UTF-8"?><w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:body>'
            .'<w:p><w:r><w:t>Dr. Hendra Wijaya, M.T.</w:t></w:r></w:p>'
            .'<w:p><w:r><w:t>Dosen Program Studi Teknik Sipil | Email: hendra@unsil.ac.id</w:t></w:r></w:p>'
            .'<w:p><w:r><w:t>PROFIL SINGKAT</w:t></w:r></w:p>'
            .'<w:p><w:r><w:t>Hendra Wijaya fokus meneliti teknik transportasi dan perkerasan aspal ramah lingkungan.</w:t></w:r></w:p>'
            .'<w:p><w:r><w:t>RIWAYAT PENDIDIKAN</w:t></w:r></w:p>'
            .'<w:p><w:r><w:t>S2 – Teknik Transportasi</w:t><w:br/><w:t>Universitas Indonesia</w:t></w:r></w:p>'
            .'</w:body></w:document>');
        $zip->close();
        $docxBytes = (string) file_get_contents($docxTmp);
        @unlink($docxTmp);

        $uploadedDocx = UploadedFile::fake()->createWithContent('cv-hendra.docx', $docxBytes);

        $docxForm = Livewire::test(CreateDosen::class)
            ->fillForm(['cv_file' => $uploadedDocx]);

        $state = $docxForm->get('data');
        $this->assertSame('Dr. Hendra Wijaya, M.T.', $state['nama']);
        $this->assertSame('hendra@unsil.ac.id', $state['email']);
        $this->assertSame('transportasi', $state['kbk']);
        $this->assertStringContainsString('perkerasan aspal', (string) ($state['biografi'] ?? ''));
        $this->assertSame('Universitas Indonesia', $state['pendidikan'][array_key_first($state['pendidikan'])]['institusi']);
        $this->assertSame('Teknik Transportasi', $state['pendidikan'][array_key_first($state['pendidikan'])]['prodi']);

        // 3. Uji PDF 1-kolom Word dengan tabel 2-kolom kecil, baris judul membungkus, & bagian dwibahasa.
        $wordLines = [
            ['x' => 56, 'y' => 780, 'text' => 'Dr. Sari Wulandari, M.T.'],
            ['x' => 56, 'y' => 764, 'text' => 'Dosen Program Studi Teknik Sipil | Fakultas Teknik, Universitas Siliwangi'],
            ['x' => 56, 'y' => 748, 'text' => 'Email: sariwulandari@unsil.ac.id | SINTA ID: 6889900 | ORCID: 0009-0002-1111-2222'],
            ['x' => 56, 'y' => 724, 'text' => 'PROFIL SINGKAT'],
            ['x' => 56, 'y' => 706, 'text' => 'Sari Wulandari adalah dosen tetap Teknik Sipil Universitas Siliwangi yang meneliti manajemen sumber'],
            ['x' => 420, 'y' => 706, 'text' => 'daya air dan'],
            ['x' => 56, 'y' => 692, 'text' => 'drainase perkotaan berkelanjutan di wilayah Priangan Timur secara aktif bersama mahasiswa.'],
            ['x' => 56, 'y' => 668, 'text' => 'RIWAYAT PENDIDIKAN & BIDANG KEAHLIAN'],
            ['x' => 56, 'y' => 652, 'text' => 'Riwayat Pendidikan'],
            ['x' => 310, 'y' => 652, 'text' => 'Bidang Keahlian / Minat Riset'],
            ['x' => 56, 'y' => 636, 'text' => 'S2 - Teknik Lingkungan'],
            ['x' => 310, 'y' => 636, 'text' => "\x95 Pengelolaan Lingkungan"],
            ['x' => 56, 'y' => 622, 'text' => 'Universitas Indonesia'],
            ['x' => 310, 'y' => 622, 'text' => "\x95 Pengolahan Limbah Padat"],
            ['x' => 56, 'y' => 596, 'text' => 'MATA KULIAH YANG DIAMPU'],
            ['x' => 56, 'y' => 580, 'text' => "Rekayasa Lingkungan \x95 Etika Profesi"],
            ['x' => 56, 'y' => 566, 'text' => '& Kewirausahaan'],
            ['x' => 56, 'y' => 540, 'text' => 'PUBLIKASI, PENELITIAN & BUKU PILIHAN'],
            ['x' => 56, 'y' => 524, 'text' => "\x95 Jurnal Nasional Terakreditasi (2026): Evaluasi Sistem Drainase Kota Tasikmalaya Menggunakan"],
            ['x' => 56, 'y' => 510, 'text' => 'Pemodelan EPA SWMM 5.2.'],
            ['x' => 56, 'y' => 484, 'text' => 'PENGABDIAN KEPADA MASYARAKAT PILIHAN'],
            ['x' => 56, 'y' => 468, 'text' => "\x95 2026: Intervensi Keselamatan Kesehatan Kerja (K3) di"],
            ['x' => 56, 'y' => 454, 'text' => 'TPA Ciangir Kota Tasikmalaya.'],
            ['x' => 56, 'y' => 420, 'text' => 'Dr. Sari Wulandari, M.T.'],
            ['x' => 56, 'y' => 404, 'text' => 'ACADEMIC BIOGRAPHY'],
            ['x' => 56, 'y' => 388, 'text' => 'Sari Wulandari is a lecturer at Universitas Siliwangi.'],
        ];

        $wordCommands = "BT\n/F1 10 Tf\n";
        foreach ($wordLines as $wl) {
            $esc = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $wl['text']);
            $wordCommands .= "1 0 0 1 {$wl['x']} {$wl['y']} Tm ({$esc}) Tj\n";
        }
        $wordCommands .= 'ET';
        $wordCompressed = gzcompress($wordCommands);
        $wordPdf = "%PDF-1.4\n"
            ."1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n"
            ."2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n"
            ."3 0 obj << /Type /Page /Parent 2 0 R /Contents 4 0 R >> endobj\n"
            .'4 0 obj << /Length '.strlen($wordCompressed)." /Filter /FlateDecode >>\nstream\n{$wordCompressed}\nendstream\nendobj\n%%EOF";

        $wordTmp = tempnam(sys_get_temp_dir(), 'wordcv_');
        file_put_contents($wordTmp, $wordPdf);
        try {
            $wordExtracted = app(CvAutoFiller::class)->extractFromPath($wordTmp, 'application/pdf');
        } finally {
            @unlink($wordTmp);
        }

        $wf = $wordExtracted['fields'];
        $this->assertSame('Dr. Sari Wulandari, M.T.', $wf['nama']);
        $this->assertStringNotContainsString('Riwayat Pendidikan', (string) ($wf['biografi'] ?? ''));
        $this->assertSame(['Pengelolaan Lingkungan', 'Pengolahan Limbah Padat'], $wf['fokus_keahlian'] ?? []);
        $this->assertSame('Universitas Indonesia', $wf['pendidikan'][0]['institusi'] ?? null);
        $this->assertSame('Teknik Lingkungan', $wf['pendidikan'][0]['prodi'] ?? null);
        $this->assertSame(['Rekayasa Lingkungan', 'Etika Profesi & Kewirausahaan'], $wf['pengajaran'][0]['mata_kuliah'] ?? []);
        $this->assertCount(1, $wf['publikasi'] ?? []);
        $this->assertSame('Evaluasi Sistem Drainase Kota Tasikmalaya Menggunakan Pemodelan EPA SWMM 5.2.', $wf['publikasi'][0]['judul'] ?? null);
        $this->assertCount(1, $wf['pengabdian_list'] ?? []);
        $this->assertSame('Intervensi Keselamatan Kesehatan Kerja (K3) di TPA Ciangir Kota Tasikmalaya.', $wf['pengabdian_list'][0]['judul'] ?? null);
    }

    public function test_public_image_resolution_and_storage_fallback_work_without_synced_storage(): void
    {
        Storage::fake('public');

        $this->assertSame(
            asset('images/dosen/hidayanto.jpg'),
            Dosen::resolvePublicUrl('dosen/hidayanto.jpg')
        );
        $this->assertSame(
            asset('images/buku/dasar-dasar-survey-dan-pemetaan.jpg'),
            Buku::resolvePublicUrl('buku-covers/dasar-dasar-survey-dan-pemetaan.jpg')
        );
        $this->assertSame(
            asset('images/buku/manajemen-konstruksi.jpg'),
            Buku::resolvePublicUrl('buku-covers/manajemen-konstruksi.png')
        );
        $this->assertSame(
            asset('images/seminar-hasil-uns/foto-2.jpg'),
            Article::resolvePublicUrl('articles/seminar-hasil-uns-foto-2.jpg')
        );
        $this->assertSame(
            asset('images/koordinator-prodi.jpg'),
            SiteSetting::resolvePublicUrl('settings/koordinator-prodi.jpg')
        );
        $this->assertSame(
            asset('videos/kp/kp-angkatan-2023-1.mp4'),
            DokumentasiKerjaPraktik::resolvePublicUrl('dokumentasi-kp/kp-angkatan-2023-1.mp4')
        );
        $this->assertSame(
            asset('videos/kp/kp-angkatan-2023-2.mp4'),
            DokumentasiKerjaPraktik::resolvePublicUrl('dokumentasi-kp/kp-angkatan-2023-2.mp4')
        );
        $this->assertSame(
            asset('videos/kp/kp-angkatan-2023-3.mp4'),
            DokumentasiKerjaPraktik::resolvePublicUrl('dokumentasi-kp/kp-angkatan-2023-3.mp4')
        );
        $this->assertSame(
            asset('videos/kp/kp-kelompok-21-flat-mandiri-juanda.mp4'),
            DokumentasiKerjaPraktik::resolvePublicUrl('dokumentasi-kp/kp-kelompok-21-flat-mandiri-juanda.mp4')
        );

        $reel1Kp = new DokumentasiKerjaPraktik(['media_file' => 'dokumentasi-kp/kp-angkatan-2023-1.mp4']);
        $portraitKp = new DokumentasiKerjaPraktik(['media_file' => 'dokumentasi-kp/kp-angkatan-2023-2.mp4']);
        $landscapeKp = new DokumentasiKerjaPraktik(['media_file' => 'dokumentasi-kp/kp-angkatan-2023-3.mp4']);
        $kelompok21Kp = new DokumentasiKerjaPraktik(['media_file' => 'dokumentasi-kp/kp-kelompok-21-flat-mandiri-juanda.mp4']);
        $this->assertFalse($reel1Kp->isLandscapeVideo());
        $this->assertSame(['width' => 720, 'height' => 1280], $reel1Kp->videoDimensions());
        $this->assertTrue($portraitKp->isLandscapeVideo());
        $this->assertTrue($portraitKp->isPaddedLandscapeVideo());
        $this->assertTrue($landscapeKp->isLandscapeVideo());
        $this->assertFalse($landscapeKp->isPaddedLandscapeVideo());
        $this->assertSame(['width' => 1280, 'height' => 720], $landscapeKp->videoDimensions());
        $this->assertTrue($kelompok21Kp->isLandscapeVideo());
        $this->assertFalse($kelompok21Kp->isPaddedLandscapeVideo());

        $this->get('/storage/dosen/hidayanto.jpg')->assertOk();
        $this->get('/storage/buku-covers/dasar-dasar-survey-dan-pemetaan.jpg')->assertOk();
        $this->get('/storage/tidak-ada/file.jpg')->assertNotFound();
        $this->get('/storage/../../.env')->assertNotFound();

        $buku = Buku::create([
            'judul' => 'Manajemen Konstruksi',
            'penulis' => 'Kartika Seinari Manggala',
            'penulis_route' => 'dosen.kartika-seinari',
            'kategori' => 'non-fiksi',
            'label' => 'Buku Referensi',
            'tahun' => 2025,
            'isbn' => '9786347310439',
            'cover' => 'buku-covers/manajemen-konstruksi.png',
            'is_published' => true,
        ]);

        $migration = require database_path('migrations/2026_12_01_094500_sync_public_images_to_storage_and_fix_paths.php');
        $migration->up();

        $this->assertSame('buku-covers/manajemen-konstruksi.jpg', $buku->fresh()->cover);
        $this->assertTrue(Storage::disk('public')->exists('buku-covers/dasar-dasar-survey-dan-pemetaan.jpg'));
        $this->assertTrue(Storage::disk('public')->exists('buku-covers/manajemen-konstruksi.jpg'));
    }

    public function test_completed_agendas_are_hidden_on_home_and_auto_marked_finished(): void
    {
        Storage::fake('public');
        $this->seed([ArticleSeeder::class, AgendaSeeder::class]);

        // Semua agenda seed bertanggal sebelum hari ini => disembunyikan dari blok Agenda Beranda
        $homePastOnly = $this->get('/')->assertOk();
        $homePastOnly->assertDontSee('id="beranda-agenda-section"', false);

        // Agenda yang sudah lewat tanggal otomatis masuk kategori Telah Selesai di sidebar Berita
        $grouped = Agenda::groupedForSidebar();
        $this->assertCount(0, $grouped['upcoming']);
        $this->assertCount(5, $grouped['past']);
        $this->assertSame('selesai', Agenda::where('tanggal_label', '27 November 2026')->firstOrFail()->effective_status);

        // Meskipun disimpan dengan status "mendatang", tanggal yang sudah lewat otomatis tersimpan sebagai "selesai"
        $pastAgenda = Agenda::create([
            'judul' => 'Seminar Infrastruktur Terlewati',
            'tanggal_label' => '10 November 2026',
            'status' => 'mendatang',
            'is_published' => true,
        ]);
        $this->assertSame('selesai', $pastAgenda->fresh()->status);

        // Jika ada agenda mendatang (>= hari ini), kembali tampil di Beranda & tab Mendatang
        $futureDate = now()->addDays(10);
        Article::create([
            'title' => 'Kuliah Tamu Beton Prategang 2027',
            'slug' => 'kuliah-tamu-beton-prategang-2027',
            'category' => 'Agenda',
            'thumbnail' => 'images/workshop-obe.jpg',
            'excerpt' => 'Kuliah tamu rekayasa struktur.',
            'content' => '<p>Detail kuliah tamu.</p>',
            'published_at' => $futureDate,
            'is_published' => true,
        ]);

        Agenda::create([
            'judul' => 'Kuliah Tamu Beton Prategang 2027',
            'tanggal_label' => '15 Januari 2027',
            'status' => 'mendatang',
            'is_published' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('id="beranda-agenda-section"', false)
            ->assertSee('Kuliah Tamu Beton Prategang 2027');

        $groupedWithFuture = Agenda::groupedForSidebar();
        $this->assertCount(1, $groupedWithFuture['upcoming']);
        $this->assertSame('Kuliah Tamu Beton Prategang 2027', $groupedWithFuture['upcoming']->first()->judul);
    }

    public function test_page_headings_and_galih_biodata_stay_aligned_with_navbar(): void
    {
        Storage::fake('public');
        $this->seed(DosenSeeder::class);

        $expectedPageHeadings = [
            '/tentang-kami' => 'Tentang Kami',
            '/visi-misi' => 'Visi Misi Prodi Sipil',
            '/sejarah' => 'Sejarah Program Studi',
            '/dosen' => 'Dosen',
            '/tenaga-kependidikan' => 'Tenaga Kependidikan',
            '/akademik' => 'Akademik',
            '/kurikulum' => 'Kurikulum',
            '/kalender-akademik' => 'Pedoman dan Kalender Akademik',
            '/administrasi' => 'Administrasi Prodi',
            '/administrasi/surat' => 'Arsip Surat',
            '/alur-pengurusan-kerja-praktik' => 'Alur Pengurusan Kerja Praktik',
            '/dokumentasi-kerja-praktik' => 'Dokumentasi Kerja Praktik',
            '/alur-pengurusan-skripsi' => 'Alur Pengurusan Skripsi',
            '/jadwal-sidang-skripsi' => 'Jadwal Sidang Skripsi',
            '/seminar-proposal' => 'Seminar Proposal',
            '/seminar-hasil' => 'Seminar Hasil',
            '/sidang-akhir' => 'Sidang Akhir',
            '/alur-kelulusan-jalur-publikasi' => 'Alur Kelulusan Jalur Publikasi',
            '/naskah-akademik-kelulusan-jalur-publikasi' => 'Naskah Akademik Kelulusan Jalur Publikasi',
            '/informasi-proses-publikasi' => 'Informasi Proses Publikasi',
            '/fasilitas' => 'Fasilitas',
            '/laboratorium' => 'Laboratorium',
            '/kelas' => 'Ruang Kelas',
            '/aula' => 'Ruang Aula',
            '/auditorium' => 'Ruang Auditorium',
            '/ruang-seminar' => 'Ruang Seminar',
            '/ruang-sidang' => 'Ruang Sidang',
            '/ruang-rapat' => 'Ruang Rapat',
            '/ruang-konsentrasi-keahlian' => 'Konsentrasi Bidang Keahlian (KBK)',
            '/ruang-komunal-mahasiswa' => 'Ruang Komunal Mahasiswa',
            '/kantin' => 'Kantin',
            '/riset' => 'Riset dan Kolaborasi',
            '/penelitian' => 'Penelitian',
            '/pengabdian' => 'Pengabdian',
            '/kolaborasi' => 'Kolaborasi',
            '/buku' => 'Buku',
            '/publikasi' => 'Publikasi',
            '/mahasiswa-alumni' => 'Mahasiswa dan Alumni',
            '/prestasi-mahasiswa' => 'Prestasi Mahasiswa',
            '/himpunan-mahasiswa' => 'Himpunan Mahasiswa Sipil (HMS)',
            '/kkn' => 'Kuliah Kerja Nyata (KKN)',
            '/ikatan-alumni' => 'Ikatan Alumni',
        ];

        $layananStudent = User::factory()->create([
            'npm' => '217002903',
            'role' => User::ROLE_MAHASISWA,
            'is_active' => true,
            'is_verified' => true,
        ]);
        $admAdmin = User::factory()->create([
            'email' => 'heading-admin@unsil.ac.id',
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
            'is_verified' => true,
        ]);

        foreach ($expectedPageHeadings as $path => $heading) {
            if ($path === '/administrasi') {
                $this->actingAs($admAdmin, 'web');
            }
            if (in_array(ltrim($path, '/'), \App\Http\Middleware\AutoLogoutLayanan::protectedPaths(), true)) {
                $this->actingAs($layananStudent, 'layanan');
            }

            $html = $this->get($path)->assertOk()->getContent();
            $this->assertSame(1, preg_match('/<h1\b[^>]*>(.*?)<\/h1>/is', $html, $match), "Missing <h1> on {$path}");
            $renderedH1 = html_entity_decode(trim(preg_replace('/\s+/', ' ', strip_tags($match[1]))), ENT_QUOTES);
            $this->assertSame($heading, $renderedH1, "Heading mismatch on {$path}");
        }

        $this->assertMatchesRegularExpression('/<h1\b[^>]*>[\s\S]*?Layanan Terpadu[\s\S]*?<\/h1>/u', view('pages.layanan')->render());
        $this->get('/layanan')->assertOk()->assertSee('Layanan Terpadu');
        $this->actingAs($admAdmin, 'web')
            ->get('/administrasi')
            ->assertOk()
            ->assertSee(route('administrasi'), false)
            ->assertSee('active-nav text-amber-400', false);
        $this->get('/ruang-sidang')->assertDontSee('&amp; Ujian', false);
        $this->get('/dosen/galih-rahmat-jatnika')
            ->assertOk()
            ->assertSee('Galih Rahmat Jatnika')
            ->assertSee('Universitas Indonesia')
            ->assertSee('0009-0004-0383-7057');

        $this->get('/laboratorium')
            ->assertOk()
            ->assertSee('6 Unit Laboratorium Teknik Sipil UNSIL')
            ->assertSee('Laboratorium Komputasi')
            ->assertSee('images/laboratorium/lab-komputasi.jpg', false)
            ->assertSee('Galeri Laboratorium')
            ->assertSee('mesin uji UTM VTS')
            ->assertSee('saluran terbuka (flume) Armfield')
            ->assertSee('pengujian Triaxial, uji sondir')
            ->assertSee('Marshall Test, survei lalu lintas')
            ->assertSee('Building Information Modeling (BIM)')
            ->assertSee('images/laboratorium/lab-struktur-utm-2.jpg', false)
            ->assertSee('images/laboratorium/lab-struktur-loading-frame-wide.jpg', false)
            ->assertDontSee('images/laboratorium/lab-struktur-loading-frame-dosen.jpg', false)
            ->assertSee('images/laboratorium/lab-sda-flume-1.jpg', false)
            ->assertSee('images/laboratorium/lab-geoteknik-triaxial.jpg', false)
            ->assertSee('images/laboratorium/lab-mrk-bim-kelas.jpg', false)
            ->assertSeeInOrder([
                'images/laboratorium/lab-struktur-ruang.jpg',
                'images/laboratorium/lab-sda-flume-1.jpg',
                'images/laboratorium/lab-sda-flume-panel.jpg',
                'images/laboratorium/lab-geoteknik-triaxial.jpg',
                'images/laboratorium/lab-geoteknik-ruang.jpg',
                'images/laboratorium/lab-mrk-bim-kelas.jpg',
            ])
            ->assertDontSee('images/laboratorium/lab-mrk-bim-revit.jpg', false)
            ->assertSee('videos/laboratorium/lab-struktur-loading-frame.mp4', false)
            ->assertSee('videos/laboratorium/lab-struktur-overhead-crane.mp4', false)
            ->assertSee('images/laboratorium/alat-utm-vts.jpg', false)
            ->assertSee('images/laboratorium/alat-kuat-tekan-vts.jpg', false)
            ->assertSee('Flexure Test')
            ->assertDontSee('Kuat Tekan & Lentur VTS')
            ->assertSee('images/laboratorium/alat-loading-frame-krs.jpg', false)
            ->assertSee('images/laboratorium/alat-ultrasonic-cleaner.jpg', false)
            ->assertSee('Shaking Table')
            ->assertDontSee('Ultrasonic Cleaner')
            ->assertSee('images/laboratorium/alat-flume-armfield.jpg', false)
            ->assertSee('images/laboratorium/alat-triaxial-geoteknik.jpg', false)
            ->assertSee('images/laboratorium/alat-sondir-hidrolik.jpg', false)
            ->assertSee('images/laboratorium/alat-core-drill.jpg', false)
            ->assertSee('openLabToolModal(this)', false)
            ->assertSee('flex items-center justify-center', false)
            ->assertSee('line-clamp-2 text-center w-full', false)
            ->assertSee('id="lab-tool-modal"', false)
            ->assertSee('data-facility-showcase', false)
            ->assertSee('data-gallery-track', false)
            ->assertSee('id="facility-gallery-modal"', false)
            ->assertDontSee('Loading Frame KRS —', false)
            ->assertDontSee('Overhead Crane —', false);

        foreach ([
            '/alur-kelulusan-jalur-publikasi',
            '/naskah-akademik-kelulusan-jalur-publikasi',
        ] as $publikasiPath) {
            $this->get($publikasiPath)
                ->assertOk()
                ->assertSee('<span>Kelulusan Jalur Publikasi Nasional/International</span>', false)
                ->assertSee('active-nav text-amber-400', false)
                ->assertSee('Belum ada panduan atau ketentuan yang ditampilkan saat ini.');
        }

        $this->get('/informasi-proses-publikasi')
            ->assertOk()
            ->assertSee('<span>Kelulusan Jalur Publikasi Nasional/International</span>', false)
            ->assertSee('active-nav text-amber-400', false)
            ->assertSeeInOrder([
                'No',
                'Nama',
                'NPM',
                'Judul Artikel',
                'Dosen Pembimbing 1',
                'Dosen Pembimbing 2',
                'Dosen Penguji 1',
                'Dosen Penguji 2',
                'Konten Berita',
                'Nama Jurnal',
                'SINTA',
                'Scopus',
                'Tanggal Terbit',
                'Link',
                'Progres',
                'Status',
            ])
            ->assertDontSee('Nomor Surat')
            ->assertSee('Belum ada data proses publikasi yang ditampilkan saat ini.');
    }

    public function test_remaining_pages_kurikulum_hms_visi_misi_sejarah_crud(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
            'is_verified' => true,
        ]);
        $this->actingAs($admin);
        app()->setLocale('id');

        // 1. Default seeded Kurikulum & HMS records render cleanly
        $this->assertCount(5, KurikulumItem::all());
        $this->assertCount(6, HmsActivity::all());

        $this->get('/himpunan-mahasiswa')
            ->assertOk()
            ->assertSee('Abutment Himpunan Mahasiswa Siliwangi (HMS), Pengabdian kepada Masyarakat')
            ->assertSee('videos/hms/abutment-hms-pengabdian-masyarakat.mp4', false);

        $this->get('/kurikulum')
            ->assertOk()
            ->assertSee('Profil Lulusan')
            ->assertSee('Tujuan Pendidikan (Program Educational Outcomes)')
            ->assertSee('Capaian Lulusan')
            ->assertSee('Ijazah &amp; Syarat Kelulusan', false)
            ->assertSee('Semester I')
            ->assertSee('Gambar Bangunan Teknik Sipil (PS)')
            ->assertSee('Dinamika Struktur dan Teknik Gempa')
            ->assertDontSee('Bidang Keahlian Akademik');

        // Create KurikulumItem (unpublished first)
        Livewire::test(CreateKurikulumItem::class)
            ->assertOk()
            ->fillForm([
                'judul' => 'Rekayasa Infrastruktur Hijau',
                'ikon' => 'fa-solid fa-layer-group',
                'warna' => 'emerald',
                'deskripsi' => 'Fokus infrastruktur berkelanjutan rendah karbon.',
                'keahlian_ringkas' => 'LCA • Green Building',
                'urutan' => 6,
                'is_published' => false,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect(KurikulumItemResource::getUrl('index'));

        $kurikulum = KurikulumItem::where('judul', 'Rekayasa Infrastruktur Hijau')->firstOrFail();

        // Edit & publish KurikulumItem
        Livewire::test(EditKurikulumItem::class, ['record' => $kurikulum->getKey()])
            ->assertOk()
            ->fillForm([
                'judul' => 'Rekayasa Infrastruktur Hijau UNSIL',
                'is_published' => true,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('kurikulum_items', [
            'id' => $kurikulum->id,
            'judul' => 'Rekayasa Infrastruktur Hijau UNSIL',
            'is_published' => true,
        ]);

        Livewire::test(ListKurikulumItems::class)
            ->assertOk()
            ->assertCanSeeTableRecords([$kurikulum])
            ->callTableAction('delete', $kurikulum);

        $this->assertDatabaseMissing('kurikulum_items', ['id' => $kurikulum->id]);

        // 2. Himpunan Mahasiswa (HMS) CRUD
        Livewire::test(CreateHmsActivity::class)
            ->assertOk()
            ->fillForm([
                'jenis' => HmsActivity::JENIS_AKTIVITAS,
                'judul' => 'Kuliah Tamu Teknologi Beton Mutu Tinggi HMS',
                'tag' => 'Kuliah Tamu • HMS 2026',
                'tanggal_label' => '15 November 2026',
                'ringkasan' => 'Seminar mahasiswa HMS bersama praktisi konstruksi nasional.',
                'tautan_label' => 'Baca di Website UNSIL',
                'tautan_url' => 'https://unsil.ac.id/kuliah-tamu-hms',
                'urutan' => 10,
                'is_published' => false,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect(HmsActivityResource::getUrl('index'));

        $hms = HmsActivity::where('judul', 'Kuliah Tamu Teknologi Beton Mutu Tinggi HMS')->firstOrFail();
        $this->get('/himpunan-mahasiswa')->assertOk()->assertDontSee('Kuliah Tamu Teknologi Beton Mutu Tinggi HMS');

        Livewire::test(EditHmsActivity::class, ['record' => $hms->getKey()])
            ->assertOk()
            ->fillForm([
                'judul' => 'Kuliah Tamu Beton Mutu Tinggi HMS UNSIL',
                'is_published' => true,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get('/himpunan-mahasiswa')
            ->assertOk()
            ->assertSee('Kuliah Tamu Beton Mutu Tinggi HMS UNSIL')
            ->assertSee('https://unsil.ac.id/kuliah-tamu-hms', false);

        Livewire::test(ListHmsActivities::class)
            ->assertOk()
            ->assertCanSeeTableRecords([$hms])
            ->callTableAction('delete', $hms);

        $this->assertDatabaseMissing('hms_activities', ['id' => $hms->id]);

        // 3. Visi, Misi & Sejarah CRUD via SiteSetting singleton
        $setting = SiteSetting::firstOrCreate([], SiteSetting::defaults());

        $this->get('/visi-misi')
            ->assertOk()
            ->assertSee('berkelanjutan pada 2028.')
            ->assertSee('Unggul pada 2028 serta pemantapan mutu dan daya saing hingga 2030.')
            ->assertSee('berbasis luaran <em>Outcome-Based Education</em> untuk', false)
            ->assertDontSee('(Outcome-Based Education)')
            ->assertDontSee('pada Tahun 2028')
            ->assertDontSee('pada tahun 2028')
            ->assertDontSee('hingga tahun 2030')
            ->assertDontSee('Unggul tahun 2030')
            ->assertDontSee('Unggul tahun 2028')
            ->assertDontSee('lambat tahun 2028');

        Livewire::test(EditSiteSetting::class, ['record' => $setting->getKey()])
            ->assertOk()
            ->fillForm([
                'visi_teks' => '"Menjadi program studi unggulan infrastruktur berkelanjutan tahun 2030."',
                'visi_deskripsi' => 'Penjelasan visi terbaru dari admin panel.',
                'sejarah_kutipan' => '"Kutipan SK YUS No. 05/Kep/I-1/YUS/1984 terverifikasi."',
                'sejarah_narasi' => "Paragraf pembuka sejarah terbaru Teknik Sipil UNSIL.\n\nParagraf lanjutan era Kampus 2 Mugarsari.",
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get('/visi-misi')
            ->assertOk()
            ->assertSee('Menjadi program studi unggulan infrastruktur berkelanjutan tahun 2030.')
            ->assertSee('Penjelasan visi terbaru dari admin panel.')
            ->assertSee('6 Unsur Makna Visi')
            ->assertSee('5 Tujuan Program Studi Teknik Sipil')
            ->assertSee('Sasaran Strategis Program Studi')
            ->assertSee('Matriks Keterkaitan VMTS Universitas, Fakultas, dan Program Studi')
            ->assertSee('Peta Jalan Pencapaian Unggul 2026–2030')
            ->assertSee('Indikator Kinerja Strategis 2028')
            ->assertSee('Sustainable Infrastructure Engineering');

        $this->get('/sejarah')
            ->assertOk()
            ->assertSee('Kutipan SK YUS No. 05/Kep/I-1/YUS/1984 terverifikasi.')
            ->assertSee('Paragraf pembuka sejarah terbaru Teknik Sipil UNSIL.')
            ->assertSee('Paragraf lanjutan era Kampus 2 Mugarsari.');
    }

    public function test_laboratorium_crud_and_home_preview_sync(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
            'is_verified' => true,
        ]);
        $this->actingAs($admin);
        app()->setLocale('id');

        $this->assertSame(6, Laboratorium::count());
        $this->assertCount(1, FacilityPhoto::galleryFor('ruang-seminar'));

        $this->get('/')
            ->assertOk()
            ->assertSee('Lihat 6 Laboratorium →')
            ->assertSee('Laboratorium Komputasi')
            ->assertSee('images/laboratorium/lab-komputasi.jpg')
            ->assertDontSee('images/gedung-unsil.jpg');

        $this->get('/laboratorium')
            ->assertOk()
            ->assertSee('6 Unit Laboratorium Teknik Sipil UNSIL')
            ->assertSee('images/laboratorium/lab-struktur-utm-2.jpg')
            ->assertSee('images/laboratorium/lab-transportasi-praktikum.jpg')
            ->assertDontSee('images/unsil-seminar-jalan-tol.jpeg')
            ->assertSee('images/laboratorium/alat-utm-vts.jpg')
            ->assertSee('images/laboratorium/alat-core-drill.jpg')
            ->assertSee('openLabToolModal(this)', false);

        Livewire::test(CreateLaboratorium::class)
            ->assertOk()
            ->fillForm([
                'nama' => 'Laboratorium Material Lanjut',
                'slug' => 'lab-material-lanjut',
                'deskripsi' => 'Unit uji material komposit dan struktur inovatif.',
                'urutan' => 7,
                'tampil_beranda' => false,
                'is_published' => false,
                'alat_uji' => [
                    [
                        'judul' => 'Alat Uji Geser Komposit',
                        'gambar' => [UploadedFile::fake()->image('alat-geser.jpg')],
                    ],
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect(LaboratoriumResource::getUrl('index'));

        $lab = Laboratorium::where('slug', 'lab-material-lanjut')->firstOrFail();

        $this->get('/laboratorium')
            ->assertOk()
            ->assertSee('6 Unit Laboratorium Teknik Sipil UNSIL')
            ->assertDontSee('Laboratorium Material Lanjut');

        Livewire::test(EditLaboratorium::class, ['record' => $lab->getKey()])
            ->assertOk()
            ->fillForm([
                'is_published' => true,
                'tampil_beranda' => true,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get('/laboratorium')
            ->assertOk()
            ->assertSee('7 Unit Laboratorium Teknik Sipil UNSIL')
            ->assertSee('Laboratorium Material Lanjut')
            ->assertSee('Alat Uji Geser Komposit')
            ->assertSee('openLabToolModal(this)', false);

        $this->get('/')
            ->assertOk()
            ->assertSee('Lihat 7 Laboratorium →');

        Livewire::test(ListLaboratoriums::class)
            ->assertOk()
            ->assertCanSeeTableRecords([$lab])
            ->callTableAction('delete', $lab);

        $this->assertDatabaseMissing('laboratoriums', ['id' => $lab->id]);
    }

    public function test_kalender_akademik_displays_unsil_calendar_and_pedoman_akademik(): void
    {
        $this->get('/kalender-akademik')
            ->assertOk()
            ->assertSee('Dokumen Kalender Akademik')
            ->assertSee('Tahun akademik aktif berada di bagian paling atas. Gunakan filter untuk arsip tahun sebelumnya.')
            ->assertSee('Keputusan Rektor Nomor 964/UN58/P/2026')
            ->assertSee('Kalender Akademik UNSIL TA 2026/2027')
            ->assertSee('Kalender Akademik UNSIL TA 2016/2017')
            ->assertSee('Dokumen Pedoman Akademik')
            ->assertSee('Peraturan Rektor UNSIL Nomor 8 Tahun 2026 tentang Pedoman Akademik di Universitas Siliwangi')
            ->assertSee('Ditetapkan 11 September 2026 (69 halaman, 22 Bab, 140 Pasal).')
            ->assertDontSee('Menggantikan Peraturan Rektor Nomor 7 dan Nomor 8 Tahun 2023.')
            ->assertSee('documents/kalender-akademik/sk-kalender-akademik-2026-2027.pdf')
            ->assertSee('documents/kalender-akademik/poster-kalender-akademik-2026-2027.png')
            ->assertSee('documents/kalender-akademik/sk-kalender-akademik-2016-2017.pdf')
            ->assertSee('documents/pedoman-akademik/peraturan-rektor-8-tahun-2026-pedoman-akademik-unsil.pdf');

        $this->assertFileExists(public_path('documents/kalender-akademik/sk-kalender-akademik-2026-2027.pdf'));
        $this->assertFileExists(public_path('documents/kalender-akademik/sk-kalender-akademik-2025-2026.pdf'));
        $this->assertFileExists(public_path('documents/kalender-akademik/sk-kalender-akademik-2016-2017.pdf'));
        $this->assertFileExists(public_path('documents/pedoman-akademik/peraturan-rektor-8-tahun-2026-pedoman-akademik-unsil.pdf'));
    }

    public function test_kalender_kkn_homepage_and_hub_pages_sync_with_admin_cms(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
            'is_verified' => true,
        ]);
        $this->actingAs($admin);
        app()->setLocale('id');

        // 1. Kalender & Pedoman Akademik CRUD + Real-Time Sync
        $this->assertSame(12, KalenderAkademik::count());

        Livewire::test(CreateKalenderAkademik::class)
            ->assertOk()
            ->fillForm([
                'kategori' => KalenderAkademik::KATEGORI_KALENDER,
                'tahun_akademik' => '2027/2028',
                'judul' => 'Kalender Akademik UNSIL TA 2027/2028',
                'nomor_dokumen' => 'SK Rektor Terbaru 2027',
                'status_label' => 'Rancangan',
                'is_active' => false,
                'file_pdf' => [UploadedFile::fake()->create('kalender-2027.pdf', 128, 'application/pdf')],
                'urutan' => 0,
                'is_published' => false,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect(KalenderAkademikResource::getUrl('index'));

        $kalender = KalenderAkademik::where('tahun_akademik', '2027/2028')->firstOrFail();

        $this->get('/kalender-akademik')
            ->assertOk()
            ->assertDontSee('Kalender Akademik UNSIL TA 2027/2028');

        Livewire::test(EditKalenderAkademik::class, ['record' => $kalender->getKey()])
            ->assertOk()
            ->fillForm([
                'is_published' => true,
                'is_active' => true,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get('/kalender-akademik')
            ->assertOk()
            ->assertSee('Kalender Akademik UNSIL TA 2027/2028')
            ->assertSee('SK Rektor Terbaru 2027');

        Livewire::test(ListKalenderAkademiks::class)
            ->assertOk()
            ->assertCanSeeTableRecords([$kalender])
            ->callTableAction('delete', $kalender);

        $this->assertDatabaseMissing('kalender_akademiks', ['id' => $kalender->id]);

        // 2. Program KKN CRUD + Pre-Seeded Photo Focus Preservation
        $seededKkn = KknActivity::firstOrFail();
        $this->assertSame(1, KknActivity::count());

        Livewire::test(EditKknActivity::class, ['record' => $seededKkn->getKey()])
            ->assertOk()
            ->fillForm([
                'meta_info' => 'Tasikmalaya, 5 Desember 2026 · Daring LPPM UNSIL',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get('/kkn')
            ->assertOk()
            ->assertSee('Tasikmalaya, 5 Desember 2026 · Daring LPPM UNSIL')
            ->assertSee('images/kkn-2026/foto-bimbingan-1.jpg')
            ->assertSee('object-position: 50% 62%;');

        Livewire::test(CreateKknActivity::class)
            ->assertOk()
            ->fillForm([
                'periode' => 'Periode 2 T.A. 2026/2027',
                'meta_info' => 'Tasikmalaya, 10 Maret 2027',
                'judul' => 'Pembekalan KKN Tematik Infrastruktur Desa 2027',
                'ringkasan' => '<p>Kegiatan pembekalan mahasiswa Teknik Sipil sebelum penerjunan ke lapangan.</p>',
                'urutan' => 2,
                'is_published' => false,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect(KknActivityResource::getUrl('index'));

        $newKkn = KknActivity::where('periode', 'Periode 2 T.A. 2026/2027')->firstOrFail();

        $this->get('/kkn')
            ->assertOk()
            ->assertDontSee('Pembekalan KKN Tematik Infrastruktur Desa 2027');

        Livewire::test(EditKknActivity::class, ['record' => $newKkn->getKey()])
            ->assertOk()
            ->fillForm(['is_published' => true])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get('/kkn')
            ->assertOk()
            ->assertSee('Pembekalan KKN Tematik Infrastruktur Desa 2027');

        Livewire::test(ListKknActivities::class)
            ->assertOk()
            ->assertCanSeeTableRecords([$newKkn])
            ->callTableAction('delete', $newKkn);

        $this->assertDatabaseMissing('kkn_activities', ['id' => $newKkn->id]);

        // 3. SiteSetting (Beranda Hero/Kartu, Lokasi, Footer, Halaman Hub, & Ikatan Alumni)
        $setting = SiteSetting::firstOrCreate([], SiteSetting::defaults());

        Livewire::test(EditSiteSetting::class, ['record' => $setting->getKey()])
            ->assertOk()
            ->fillForm([
                'hero_subjudul' => 'Fakultas Teknik UNSIL Tasikmalaya',
                'lokasi_judul' => 'Kampus 2 Mugarsari FT UNSIL',
                'footer_alamat' => 'Mugarsari Tamansari Tasikmalaya 46196',
                'akademik_bidang_intro' => 'Lima pilar keahlian utama kurikulum OBE Teknik Sipil UNSIL.',
                'riset_kolaborasi_judul' => 'Kolaborasi Riset & Praktisi Industri Terpadu',
                'mahasiswa_alumni_hms_sorotan' => 'Prestasi kejuaraan jembatan balsa, beton nasional, dan PKM.',
                'alumni_judul' => 'Jejaring Alumni Profesional IKATSI UNSIL',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get('/')
            ->assertOk()
            ->assertSee('Fakultas Teknik UNSIL Tasikmalaya')
            ->assertSeeInOrder([
                'Teknik Sipil Unsil Buka Peluang Kerja Sama Beasiswa S2 dan S3 Luar Negeri dengan Kampus Top Taiwan (National Cheng Kung University)',
                '“Mahasiswa Ajaib” dari UNSIL: Fahmi Rahmat Amanulloh Pecahkan Rekor Tembus 3 Jurnal Internasional dan 2 Nasional di Semester 7.',
                'Muhammad Raka El Ghifari, Lulusan Teknik Sipil UNSIL, Menembus 2 Jurnal Internasional Bereputasi Scopus dan Satu Artikel SINTA.',
            ])
            ->assertDontSee('Kerja Sama Beasiswa Taiwan (NCKU)')
            ->assertSee('images/seminar-taiwan-auditorium-group.jpg', false)
            ->assertSee('images/unsil-fahmi-rahmat.jpeg', false)
            ->assertSee('images/unsil-raka-kabar-tasikmalaya.jpg', false)
            ->assertSee('/berita/seminar-internasional-indonesia-taiwan-2026', false)
            ->assertSee('/berita/fahmi-rahmat-el-ghifari-teknik-sipil-scopus', false)
            ->assertSee('/prestasi-mahasiswa', false)
            ->assertDontSee('/berita/muhammad-raka-el-ghifari-lulusan-scopus-teknik-sipil-unsil', false)
            ->assertDontSee('(4 Desember 2026)')
            ->assertDontSee('images/ami-lpmpp-2026/foto-1.jpg', false)
            ->assertDontSee('images/hms-unsil.jpg', false)
            ->assertSee('Dosen Pembimbing Lapangan (DPL) KKN UNSIL Beraksi!')
            ->assertSee('Duta Pengabdian kepada Masyarakat KKN UNSIL')
            ->assertSee('Pelepasan Peserta KKN Periode 1 T.A. 2026/2027')
            ->assertSee('Galih Rahmat Jatnika, M.T., Sri Wanto, M.T., dan Andhy Romdani, Ph.D.')
            ->assertSee('Selamat bertugas Duta Pengabdian, mengaumlah seperti Macan Siliwangi!')
            ->assertSee('images/kkn-2026/dpl-cigalontang-andhy.jpg', false)
            ->assertSee('images/kkn-2026/poster.jpg', false)
            ->assertDontSee('images/kkn-2026/dpl-sukabakti-sriwanto.jpg', false)
            ->assertSee('images/kkn-2026/zoom-pelepasan.jpg', false)
            ->assertSee('/kkn', false)
            ->assertDontSee('images/event-1.jpg', false)
            ->assertSee('Kampus 2 Mugarsari FT UNSIL')
            ->assertSee('Mugarsari Tamansari Tasikmalaya 46196');

        $this->get('/akademik')
            ->assertOk()
            ->assertSee('Lima pilar keahlian utama kurikulum OBE Teknik Sipil UNSIL.')
            ->assertSee('Rekayasa Struktur dan Bahan');

        $this->get('/fasilitas')
            ->assertOk()
            ->assertSee('Sarana Kampus Terpadu')
            ->assertSee('Konsentrasi Bidang Keahlian (KBK)');

        $this->get('/riset')
            ->assertOk()
            ->assertSee('Kolaborasi Riset &amp; Praktisi Industri Terpadu', false)
            ->assertSee('BUMN &amp; Kontraktor Nasional', false);

        $this->get('/mahasiswa-alumni')
            ->assertOk()
            ->assertSee('Prestasi kejuaraan jembatan balsa, beton nasional, dan PKM.');

        $this->get('/ikatan-alumni')
            ->assertOk()
            ->assertSee('Jejaring Alumni Profesional IKATSI UNSIL');

        // 4. Legacy /berita/{slug} Route Synchronizes with DB Article Record
        $this->seed(\Database\Seeders\ArticleSeeder::class);
        $this->get('/berita/pelepasan-calon-wisudawan-teknik-sipil')->assertNotFound();
        $this->get('/berita/kuliah-tamu-bim-infrastruktur-modern')
            ->assertOk()
            ->assertSee('kuliah-tamu-bim-2026.jpg', false)
            ->assertDontSee('lab-civil.jpg', false);

        $taiwanArticle = Article::where('slug', 'seminar-internasional-indonesia-taiwan-2026')->firstOrFail();

        $taiwanArticle->update([
            'title' => 'Seminar Internasional Indonesia - Taiwan NCKU (Edisi Diperbarui Admin)',
        ]);

        $this->get('/berita/seminar-internasional-indonesia-taiwan-2026')
            ->assertOk()
            ->assertSee('Seminar Internasional Indonesia - Taiwan NCKU (Edisi Diperbarui Admin)');

        $taiwanArticle->update(['is_published' => false]);

        $this->get('/berita/seminar-internasional-indonesia-taiwan-2026')->assertNotFound();
    }

    public function test_administrasi_terpadu_modules_sync_two_ways_between_web_and_filament_admin(): void
    {
        $this->seed(\Database\Seeders\DosenSeeder::class);

        // 1. Nav Administrasi sits at the bottom of Akademik dropdown & requires Admin login menu
        $homeHtml = $this->get('/')->assertOk()->getContent();
        $pubPos = strpos($homeHtml, route('informasi-proses-publikasi'));
        $admPos = strpos($homeHtml, route('administrasi'));
        $this->assertNotFalse($pubPos);
        $this->assertNotFalse($admPos);
        $this->assertGreaterThan($pubPos, $admPos);

        $this->get('/administrasi')
            ->assertRedirect(route('administrasi.login'));

        $this->get(route('administrasi.login'))
            ->assertOk()
            ->assertSee('Masuk ke Administrasi')
            ->assertSee('Administrasi Prodi Teknik Sipil');

        $admin = User::factory()->create([
            'email' => 'kaprodi-adm@unsil.ac.id',
            'role' => User::ROLE_ADMIN,
            'password' => 'rahasia123',
            'is_active' => true,
            'is_verified' => true,
        ]);

        // 2. Write endpoints under /administrasi reject guests and non-admin users with 403
        $studentPayload = [
            'nama_mahasiswa' => 'Budi Santoso',
            'npm' => '227011099',
            'angkatan' => '2022',
            'judul_skripsi' => 'Analisis Struktur Baja Tahan Gempa Tasikmalaya',
            'konsentrasi' => 'Struktur',
            'pembimbing_1' => 'Ir. Asep Kurnia',
            'status' => 'Pembimbingan',
        ];

        $this->postJson('/administrasi/students', [
            'nama' => $studentPayload['nama_mahasiswa'],
            'npm' => $studentPayload['npm'],
            'angkatan' => $studentPayload['angkatan'],
        ])->assertForbidden();

        $this->postJson('/administrasi/referensi', [
            'lecturers' => ['Dosen Uji'],
            'concentrations' => ['Struktur'],
        ])->assertForbidden();

        $this->postJson('/administrasi/restore', [
            'students' => [],
            'lecturers' => [],
        ])->assertForbidden();

        $this->postJson('/administrasi/letters', [
            'jenis' => AdministrasiSurat::JENIS_UMUM,
            'penandatangan_nama' => 'Kaprodi Uji',
            'penandatangan_jabatan' => 'Ketua Prodi',
            'kota_terbit' => 'Tasikmalaya',
        ])->assertForbidden();

        $this->postJson('/administrasi/letters/docx', [
            'pages' => [
                ['blocks' => [['type' => 'paragraph', 'text' => 'Uji']]],
            ],
        ])->assertForbidden();

        $this->postJson('/administrasi/kp', [
            'nama' => 'Tamu KP',
            'npm' => '227011099',
            'angkatan' => '2022',
            'perusahaan' => 'PT Uji Konstruksi',
            'dosen_wali' => 'Dosen A',
            'dosen_penguji' => 'Dosen B',
            'waktu' => 'Juli - Agustus 2026',
        ])->assertForbidden();

        $regularUser = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'password' => 'mhs12345',
            'is_active' => true,
            'is_verified' => true,
        ]);
        $this->actingAs($regularUser)
            ->postJson('/administrasi/students', [
                'nama' => 'Non Admin',
                'npm' => '227011000',
                'angkatan' => '2022',
            ])
            ->assertForbidden();

        $this->actingAs($regularUser)
            ->postJson('/administrasi/kp', [
                'nama' => 'Non Admin KP',
                'npm' => '227011001',
                'angkatan' => '2022',
                'perusahaan' => 'PT Uji Konstruksi',
                'dosen_wali' => 'Dosen A',
                'dosen_penguji' => 'Dosen B',
                'waktu' => 'Juli - Agustus 2026',
            ])
            ->assertForbidden();

        $this->actingAs($regularUser)
            ->postJson('/administrasi/letters/docx', [
                'pages' => [
                    ['blocks' => [['type' => 'paragraph', 'text' => 'Non Admin Docx']]],
                ],
            ])
            ->assertForbidden();

        // Non-admin user on web guard cannot access /administrasi and gets redirected to login
        $this->actingAs($regularUser)
            ->get('/administrasi')
            ->assertRedirect(route('administrasi.login'));
        $this->assertGuest('web');

        // 3. Authenticated admin signs in via /administrasi/login and opens full /administrasi modules
        $this->post(route('administrasi.login.submit'), [
            'login' => 'kaprodi-adm@unsil.ac.id',
            'password' => 'rahasia123',
        ])->assertRedirect(route('administrasi'));
        $this->assertAuthenticatedAs($admin, 'web');

        $this->get('/administrasi')
            ->assertOk()
            ->assertSee('Monitoring Skripsi')
            ->assertSee('Surat Prodi Teknik Sipil')
            ->assertDontSee('data-module="invite"', false)
            ->assertSee('Data Mahasiswa')
            ->assertSee('Rekap Dosen')
            ->assertSee('Referensi')
            ->assertSee('Keluar')
            ->assertSee('id="filterAngkatan"', false)
            ->assertSee('<select id="angkatan"', false)
            ->assertSee('<select id="kpAngkatan"', false)
            ->assertDontSee('<input id="angkatan" type="number"', false)
            ->assertDontSee('<input id="kpAngkatan" type="number"', false)
            ->assertSee('availableAngkatanYears', false)
            ->assertSee('id="sortAngkatan"', false)
            ->assertSee('id="studentPagination"', false)
            ->assertSee('STUDENTS_PER_PAGE = 10', false)
            ->assertSee('createdOrderCompare', false)
            ->assertSee('Urutan Asli', false)
            ->assertSee('Terbaru', false)
            ->assertSee('Terlama', false)
            ->assertSee('id="letterAttachment"', false)
            ->assertSee('id="letterNip"', false)
            ->assertSee('id="letterOutputMode"', false)
            ->assertSee('id="downloadLettersDocx"', false)
            ->assertSee('id="generalDownloadDocx"', false)
            ->assertSee('Unduh Word (.docx)')
            ->assertSee('id="letterRoleFilter"', false)
            ->assertSee('id="letterRecipientSearch"', false)
            ->assertSee('id="qStudent"', false)
            ->assertDontSee('id="qYthFilter"', false)
            ->assertSee('id="qPurpose"', false)
            ->assertSee('syncQuickFieldsToGeneralLetter', false)
            ->assertSee('id="generalTemplateSelect"', false)
            ->assertDontSee('data-general-preset="undangan_ujian"', false)
            ->assertSee('data-general-preset="undangan"', false)
            ->assertSee('data-general-preset="izin_survei"', false)
            ->assertSee('data-general-preset="seminar_sidang"', false)
            ->assertSee('Surat Undangan Seminar dan Sidang')
            ->assertDontSee('scheduleInviteAutoSave', false)
            ->assertDontSee('scheduleGeneralAutoSave', false)
            ->assertSee('Isi identitas', false)
            ->assertSee('Data mahasiswa', false)
            ->assertDontSee('Undangan ujian', false)
            ->assertSee('Penyesuaian', false)
            ->assertSee('formatLetterRecipientBlock', false)
            ->assertSee('Ujian Hasil Penelitian', false)
            ->assertSee('198008032015041003', false)
            ->assertSee('Penguji Utama', false)
            ->assertSee('makeCollectiveLetterPage', false)
            ->assertSee('CATATAN:', false)
            ->assertSee('letter-preview-desk', false)
            ->assertSee('renderLetterMetaHeader', false)
            ->assertSee('formatGeneralLetterBody', false)
            ->assertSee('Dosen Pembimbing I', false)
            ->assertSee('Dosen Penguji II', false)
            ->assertSee('kop-surat-unsil.png', false)
            ->assertSee('Andhy Romdani')
            ->assertDontSee('Simpan ke Arsip Admin')
            ->assertDontSee('Muat dari Arsip Surat Prodi...')
            ->assertDontSee('Izin Kerja Praktik (KP)')
            ->assertDontSee('permohonan izin KP/PKL')
            ->assertDontSee('Tersinkron Admin DB')
            ->assertDontSee('Kelola di Admin')
            ->assertDontSee('Mode Pratinjau');

        app()->setLocale('id');

        Livewire::test(CreateSkripsiMonitoring::class)
            ->assertOk()
            ->fillForm($studentPayload)
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect(SkripsiMonitoringResource::getUrl('index'));

        $student = SkripsiMonitoring::where('npm', '227011099')->firstOrFail();

        $this->get('/administrasi')
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('227011099')
            ->assertSee('height: 24mm;', false)
            ->assertSee('Tahun:')
            ->assertSee('Tambah Tahun')
            ->assertSee('Ekspor Rekap CSV')
            ->assertSee('rekapYearCards', false)
            ->assertSee('Rekap Monitoring per Tahun')
            ->assertSee('Perbandingan Beban Dosen per Tahun')
            ->assertDontSee('Tersinkron Admin DB')
            ->assertDontSee('Kelola di Admin');

        Livewire::test(EditSkripsiMonitoring::class, ['record' => $student->getKey()])
            ->assertOk()
            ->fillForm(['tahun' => '2025', 'status' => 'Seminar Proposal', 'penguji_1' => 'Dr. Penguji Satu'])
            ->call('save')
            ->assertHasNoFormErrors();

        Livewire::test(ListSkripsiMonitorings::class)
            ->assertOk()
            ->assertCanSeeTableRecords([$student])
            ->callAction('aturReferensi', data: [
                'lecturers_text' => "Andhy Romdani, S.T., M.Eng., Ph.D.\nDr. Referensi Baru, S.T., M.T.",
                'concentrations_text' => "Struktur\nGeoteknik\nRekayasa Pantai",
            ])
            ->assertHasNoActionErrors();

        $this->get('/administrasi')
            ->assertOk()
            ->assertSee('Dr. Referensi Baru, S.T., M.T.')
            ->assertSee('Rekayasa Pantai')
            ->assertSee('Seminar Proposal')
            ->assertSee('"tahun":"2025"', false);

        // 4. Web JSON API mutations (authenticated admin) persist & reflect back to Admin DB
        $createStudentRes = $this->postJson('/administrasi/students', [
            'nama' => 'Siti Aminah',
            'npm' => '227011101',
            'angkatan' => '2022',
            'tahun' => '2027',
            'judul' => 'Optimasi Drainase Perkotaan Mugarsari',
            'konsentrasi' => 'Rekayasa Pantai',
            'p1' => 'Dr. Referensi Baru, S.T., M.T.',
            'status' => 'Validasi Kelulusan',
        ])->assertOk()->assertJsonPath('student.tahun', '2027');

        $this->assertNotEmpty($createStudentRes->json('student.created_at'));

        $webStudent = SkripsiMonitoring::where('npm', '227011101')->firstOrFail();
        $this->assertSame('Validasi Kelulusan', $webStudent->status);
        $this->assertSame('2027', $webStudent->tahun);

        // Editing Referensi propagates renamed lecturer & concentration across existing student records without keeping removed entries
        $refResponse = $this->postJson('/administrasi/referensi', [
            'lecturers' => [
                'Andhy Romdani, Ph.D.',
                'Dr. Referensi Terbarui, S.T., M.T.',
            ],
            'concentrations' => [
                'Struktur',
                'Geoteknik',
                'Rekayasa Pesisir',
            ],
            'years' => [
                '2024',
                '2025',
                '2026',
                '2027',
            ],
        ])->assertOk();

        $this->assertSame([
            'Andhy Romdani, Ph.D.',
            'Dr. Referensi Terbarui, S.T., M.T.',
        ], $refResponse->json('lecturers'));
        $this->assertSame('Andhy Romdani, Ph.D.', $refResponse->json('default_signer'));
        $this->assertSame([
            'Struktur',
            'Geoteknik',
            'Rekayasa Pesisir',
        ], $refResponse->json('concentrations'));
        $this->assertSame([
            '2027',
            '2026',
            '2025',
            '2024',
        ], $refResponse->json('years'));

        $webStudent->refresh();
        $this->assertSame('Dr. Referensi Terbarui, S.T., M.T.', $webStudent->pembimbing_1);
        $this->assertSame('Rekayasa Pesisir', $webStudent->konsentrasi);

        $this->get('/administrasi')
            ->assertOk()
            ->assertSee('Dr. Referensi Terbarui, S.T., M.T.')
            ->assertSee('value="Andhy Romdani, Ph.D."', false)
            ->assertSee('Rekayasa Pesisir')
            ->assertDontSee('Rekayasa Pantai');

        $this->deleteJson('/administrasi/students/' . $webStudent->id)->assertOk();
        $this->assertDatabaseMissing('skripsi_monitorings', ['id' => $webStudent->id]);

        // Verify /administrasi renders students ordered by urutan ascending (Riska, Amelia, Hani, Gian)
        $orderedSamples = [
            SkripsiMonitoring::create(['nama_mahasiswa' => 'Gian Kasih Maheswari', 'npm' => '237011031', 'angkatan' => '2023', 'urutan' => 4, 'is_published' => true]),
            SkripsiMonitoring::create(['nama_mahasiswa' => 'Amelia Kamilatunnisa', 'npm' => '237011047', 'angkatan' => '2023', 'urutan' => 2, 'is_published' => true]),
            SkripsiMonitoring::create(['nama_mahasiswa' => 'Hani Rusiani', 'npm' => '237011032', 'angkatan' => '2023', 'urutan' => 3, 'is_published' => true]),
            SkripsiMonitoring::create(['nama_mahasiswa' => 'Riska', 'npm' => '23701148', 'angkatan' => '2023', 'urutan' => 1, 'is_published' => true]),
        ];

        $this->get('/administrasi')
            ->assertOk()
            ->assertSeeInOrder([
                'Judul Skripsi',
                'Dosen Pembimbing 1',
                'Dosen Pembimbing 2',
                'Dosen Penguji 1',
                'Dosen Penguji 2',
                'Status Skripsi',
                'Catatan',
            ])
            ->assertSeeInOrder([
                '"nama":"Riska"',
                '"nama":"Amelia Kamilatunnisa"',
                '"nama":"Hani Rusiani"',
                '"nama":"Gian Kasih Maheswari"',
            ], false);

        foreach ($orderedSamples as $sample) {
            $sample->delete();
        }

        // 5. AdministrasiSuratResource CRUD + auto-fill + Arsip sync
        Livewire::test(CreateAdministrasiSurat::class)
            ->assertOk()
            ->fillForm(['jenis' => AdministrasiSurat::JENIS_UNDANGAN])
            ->fillForm([
                'nomor_surat' => 'B/045/UN58.09/EP.00.01/2026',
                'skripsi_monitoring_id' => $student->id,
                'jenis_kegiatan' => 'Seminar Proposal',
                'tanggal_kegiatan' => '2026-12-20',
                'waktu_kegiatan' => '09.00 - 11.00 WIB',
                'tempat_kegiatan' => 'Ruang Sidang FT UNSIL',
                'penandatangan_nama' => 'Andhy Romdani, S.T., M.Eng., Ph.D.',
                'penandatangan_jabatan' => 'Ketua Program Studi Teknik Sipil',
                'kota_terbit' => 'Tasikmalaya',
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect(AdministrasiSuratResource::getUrl('index'));

        $surat = AdministrasiSurat::where('nomor_surat', 'B/045/UN58.09/EP.00.01/2026')->firstOrFail();
        $this->assertSame('Budi Santoso', $surat->nama_mahasiswa);
        $this->assertNotEmpty($surat->penerima_dosen);

        $syncedSchedule = DefenseSchedule::where('administrasi_surat_id', $surat->id)->firstOrFail();
        $this->assertSame('Seminar Proposal', $syncedSchedule->type);
        $this->assertSame('2026-12-20 09:00:00', $syncedSchedule->date_time->format('Y-m-d H:i:s'));
        $this->assertSame('Ruang Sidang FT UNSIL', $syncedSchedule->room);

        $layananSyncUser = User::factory()->create([
            'npm' => '217002988',
            'role' => User::ROLE_MAHASISWA,
            'is_active' => true,
            'is_verified' => true,
        ]);
        $this->actingAs($layananSyncUser, 'layanan');

        $this->get('/jadwal-sidang-skripsi')
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Ruang Sidang FT UNSIL');
        $this->get('/seminar-proposal')
            ->assertOk()
            ->assertSee('Budi Santoso');

        $this->get('/administrasi?tab=invite&surat_id=' . $surat->id)
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Ruang Sidang FT UNSIL');

        // Re-authenticate layanan guard because GET /administrasi triggers AutoLogoutLayanan
        $this->actingAs($layananSyncUser, 'layanan');

        Livewire::test(EditAdministrasiSurat::class, ['record' => $surat->getKey()])
            ->assertOk()
            ->fillForm([
                'waktu_kegiatan' => '13:30 WIB',
                'tempat_kegiatan' => 'Ruang Rapat FT Lantai 2',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $syncedSchedule->refresh();
        $this->assertSame('Ruang Rapat FT Lantai 2', $syncedSchedule->room);
        $this->assertSame('2026-12-20 13:30:00', $syncedSchedule->date_time->format('Y-m-d H:i:s'));
        $this->get('/jadwal-sidang-skripsi')
            ->assertOk()
            ->assertSee('Ruang Rapat FT Lantai 2');

        $webInviteRes = $this->postJson('/administrasi/letters', [
            'jenis' => AdministrasiSurat::JENIS_UNDANGAN,
            'nomor_surat' => 'B/047/UN58.09/EP.00.01/2026',
            'jenis_kegiatan' => 'Ujian Hasil Penelitian',
            'nama_mahasiswa' => 'Rani Kartika',
            'npm' => '227011099',
            'angkatan' => '2022',
            'judul_skripsi' => 'Optimasi Struktur Pelat Lantai Beton Pracetak',
            'tanggal_kegiatan' => '2026-12-22',
            'waktu_kegiatan' => '10:30 WIB',
            'tempat_kegiatan' => 'Ruang Seminar FT3-1E',
            'penerima_dosen' => [
                ['name' => 'Dr. Ir. Iman Handiman, S.T., M.T.', 'roles' => ['Penguji Utama']],
                ['name' => 'Zakwan Gusnadi, S.T., M.T.', 'roles' => ['Penguji']],
                ['name' => 'Ir. Fitriana Sarifah, S.T., M.T.', 'roles' => ['Pembimbing 1']],
                ['name' => 'Intan Nuriskha Rachma, S.T., M.T.', 'roles' => ['Pembimbing 2']],
            ],
            'penandatangan_nama' => 'Andhy Romdani, S.T., M.Eng., Ph.D.',
            'penandatangan_jabatan' => 'Ketua Program Studi Teknik Sipil',
            'kota_terbit' => 'Tasikmalaya',
        ])->assertCreated();

        $webInviteSuratId = (int) $webInviteRes->json('surat.id');
        $webSchedule = DefenseSchedule::where('administrasi_surat_id', $webInviteSuratId)->firstOrFail();
        $this->assertSame('Seminar Hasil', $webSchedule->type);
        $this->assertSame('Dr. Ir. Iman Handiman, S.T., M.T.', $webSchedule->examiner_1);
        $this->assertSame('Zakwan Gusnadi, S.T., M.T.', $webSchedule->examiner_2);
        $this->assertSame('Ir. Fitriana Sarifah, S.T., M.T.', $webSchedule->supervisor_1);

        $this->get('/seminar-hasil')
            ->assertOk()
            ->assertSee('Rani Kartika')
            ->assertSee('Ruang Seminar FT3-1E');

        AdministrasiSurat::findOrFail($webInviteSuratId)->delete();
        $this->assertDatabaseMissing('defense_schedules', ['id' => $webSchedule->id]);

        // Duplicate prevention: same student + stage + date updates existing row, while different purpose creates separate row
        $baseInvitePayload = [
            'jenis' => AdministrasiSurat::JENIS_UNDANGAN,
            'nomor_surat' => '297/UN.58.13.02/UN/2026',
            'jenis_kegiatan' => 'Ujian Proposal Penelitian',
            'nama_mahasiswa' => 'Rijal Fa\'iq Hibatullah',
            'npm' => '227011081',
            'angkatan' => '2022',
            'tanggal_kegiatan' => '2026-12-14',
            'waktu_kegiatan' => '10:30 WIB',
            'tempat_kegiatan' => 'Ruang Seminar FT3-1',
            'penandatangan_nama' => 'Andhy Romdani, S.T., M.Eng., Ph.D.',
            'penandatangan_jabatan' => 'Ketua Program Studi Teknik Sipil',
            'kota_terbit' => 'Tasikmalaya',
        ];
        $firstDupId = (int) $this->postJson('/administrasi/letters', $baseInvitePayload)->assertCreated()->json('surat.id');
        $secondDupId = (int) $this->postJson('/administrasi/letters', array_merge($baseInvitePayload, ['waktu_kegiatan' => '11:00 WIB']))
            ->assertOk()
            ->json('surat.id');
        $this->assertSame($firstDupId, $secondDupId);

        $diffPurposeId = (int) $this->postJson('/administrasi/letters', array_merge($baseInvitePayload, [
            'jenis_kegiatan' => 'Sidang Akhir',
            'tanggal_kegiatan' => '2026-12-28',
        ]))->assertCreated()->json('surat.id');
        $this->assertNotSame($firstDupId, $diffPurposeId);

        AdministrasiSurat::whereIn('id', [$firstDupId, $diffPurposeId])->get()->each->delete();

        $this->postJson('/administrasi/letters', [
            'jenis' => AdministrasiSurat::JENIS_UMUM,
            'nomor_surat' => 'B/046/UN58.09/EP.00.01/2026',
            'perihal' => 'Permohonan Izin Survei Lapangan',
            'kepada' => 'Kepala Dinas PUPR Tasikmalaya',
            'isi_surat' => 'Mohon izin pelaksanaan survei penelitian mahasiswa.',
            'penandatangan_nama' => 'Andhy Romdani, S.T., M.Eng., Ph.D.',
            'penandatangan_jabatan' => 'Ketua Program Studi Teknik Sipil',
            'kota_terbit' => 'Tasikmalaya',
        ])->assertCreated();

        $umumSurat = AdministrasiSurat::where('nomor_surat', 'B/046/UN58.09/EP.00.01/2026')->firstOrFail();

        $dupUmumId = (int) $this->postJson('/administrasi/letters', [
            'jenis' => AdministrasiSurat::JENIS_UMUM,
            'nomor_surat' => 'B/046-ALT/UN58.09/EP.00.01/2026',
            'perihal' => 'Permohonan Izin Survei Lapangan',
            'kepada' => 'Kepala Dinas PUPR Tasikmalaya',
            'isi_surat' => 'Mohon izin pelaksanaan survei penelitian mahasiswa.',
            'penandatangan_nama' => 'Andhy Romdani, S.T., M.Eng., Ph.D.',
            'penandatangan_jabatan' => 'Ketua Program Studi Teknik Sipil',
            'kota_terbit' => 'Tasikmalaya',
        ])->assertOk()->json('surat.id');
        $this->assertSame($umumSurat->id, $dupUmumId);

        $this->postJson('/administrasi/letters', [
            'id' => $umumSurat->id,
            'jenis' => AdministrasiSurat::JENIS_UMUM,
            'nomor_surat' => 'B/046/UN58.09/EP.00.01/2026',
            'perihal' => 'Permohonan Izin Survei Lapangan (Revisi)',
            'kepada' => 'Kepala Dinas PUPR Tasikmalaya',
            'isi_surat' => 'Mohon izin pelaksanaan survei penelitian mahasiswa.',
            'penandatangan_nama' => 'Andhy Romdani, S.T., M.Eng., Ph.D.',
            'penandatangan_jabatan' => 'Ketua Program Studi Teknik Sipil',
            'kota_terbit' => 'Tasikmalaya',
        ])->assertOk()->assertJsonPath('surat.perihal', 'Permohonan Izin Survei Lapangan (Revisi)');

        Livewire::test(ListAdministrasiSurats::class)
            ->assertOk()
            ->assertCanSeeTableRecords([$surat, $umumSurat])
            ->callTableAction('delete', $umumSurat)
            ->callTableAction('delete', $surat);

        $this->assertDatabaseMissing('administrasi_surats', ['id' => $umumSurat->id]);
        $this->assertDatabaseMissing('administrasi_surats', ['id' => $surat->id]);
        $this->assertDatabaseMissing('defense_schedules', ['id' => $syncedSchedule->id]);

        Livewire::test(ListSkripsiMonitorings::class)
            ->assertOk()
            ->callTableAction('delete', $student);

        $this->assertDatabaseMissing('skripsi_monitorings', ['id' => $student->id]);

        // 5b. Daftar Kerja Praktik module inside /administrasi?tab=kp syncs two ways with Filament
        $kpResponse = $this->postJson('/administrasi/kp', [
            'nama' => 'Nadia Putri Pratama',
            'npm' => '227011077',
            'angkatan' => '2022',
            'perusahaan' => 'PT Hutama Karya Infrastruktur',
            'dosen_wali' => 'Sri Wanto, S.T., M.T.',
            'dosen_penguji' => 'Ir. M. Ridha Al Mustafa, S.T., M.T.',
            'dosen_pembimbing_lapangan' => 'Agus Setiawan, S.T.',
            'waktu' => 'Agustus - Oktober 2026',
            'status' => 'Berlangsung',
        ])->assertOk()
            ->assertJsonPath('participant.npm', '227011077')
            ->assertJsonPath('participant.dosen_penguji', 'Ir. M. Ridha Al Mustafa, S.T., M.T.')
            ->assertJsonPath('participant.dosen_pembimbing_lapangan', 'Agus Setiawan, S.T.');

        $kpId = (int) $kpResponse->json('participant.id');
        $kpRecord = PesertaKerjaPraktik::findOrFail($kpId);

        $this->postJson('/administrasi/kp', [
            'id' => $kpId,
            'nama' => 'Nadia Putri Pratama',
            'npm' => '227011077',
            'angkatan' => '2022',
            'perusahaan' => 'PT PP (Persero) Tbk',
            'dosen_wali' => 'Sri Wanto, S.T., M.T.',
            'dosen_penguji' => 'Ir. M. Ridha Al Mustafa, S.T., M.T.',
            'dosen_pembimbing_lapangan' => 'Ir. Ahmad Fauzi',
            'waktu' => 'Agustus - Oktober 2026',
            'status' => 'Selesai',
        ])->assertOk()
            ->assertJsonPath('participant.status', 'Selesai')
            ->assertJsonPath('participant.dosen_pembimbing_lapangan', 'Ir. Ahmad Fauzi');

        $this->get('/administrasi?tab=kp')
            ->assertOk()
            ->assertSee('Daftar Kerja Praktik')
            ->assertSee('Nadia Putri Pratama')
            ->assertSee('PT PP (Persero) Tbk')
            ->assertSee('Ir. Ahmad Fauzi');

        Livewire::test(ListPesertaKerjaPraktiks::class)
            ->assertOk()
            ->assertCanSeeTableRecords([$kpRecord->fresh()]);

        $this->deleteJson('/administrasi/kp/' . $kpId)->assertOk();
        $this->assertDatabaseMissing('peserta_kerja_praktiks', ['id' => $kpId]);

        // 5c. Export Word (.docx) menghasilkan berkas OOXML valid lengkap dengan kop, detail, TTD, dan page break
        $docxRes = $this->post('/administrasi/letters/docx', [
            'filename' => 'Undangan_Sidang_Akhir_Robi_Adriansyah',
            'pages' => [
                [
                    'blocks' => [
                        ['type' => 'kop'],
                        [
                            'type' => 'meta',
                            'rows' => [
                                ['label' => 'Nomor', 'value' => '301/UN.58.13.02/UN/2026'],
                                ['label' => 'Hal', 'value' => 'Undangan Sidang Akhir'],
                                ['label' => 'Lamp.', 'value' => '-'],
                            ],
                            'date_text' => 'Tasikmalaya, 11 Desember 2026',
                        ],
                        [
                            'type' => 'recipient',
                            'items' => [
                                ['kind' => 'line', 'text' => 'Yth. Bapak/Ibu:'],
                                ['kind' => 'list', 'items' => [['text' => 'Ir. Hendra, S.T., M.Sc. (Penguji Utama)']]],
                                ['kind' => 'line', 'text' => 'di tempat'],
                            ],
                        ],
                        ['type' => 'paragraph', 'text' => 'Dengan hormat,', 'justify' => false],
                        ['type' => 'detail_table', 'rows' => [['Nama', ':', 'Robi Adriansyah'], ['NPM', ':', '227011017']]],
                        [
                            'type' => 'signature',
                            'position' => 'Ketua Program Studi Teknik Sipil',
                            'signer' => 'Andhy Romdani, Ph.D.',
                            'nip' => 'NIP. 198008032015041003',
                        ],
                        [
                            'type' => 'catatan',
                            'rows' => [['-', 'Mhs.', ':', 'Pria', ': Jas berdasi']],
                            'extra' => [],
                        ],
                    ],
                ],
                [
                    'blocks' => [
                        ['type' => 'kop'],
                        ['type' => 'paragraph', 'text' => 'Halaman Undangan Individual', 'justify' => false],
                    ],
                ],
            ],
        ])->assertOk();

        $this->assertStringContainsString(
            'wordprocessingml.document',
            (string) $docxRes->headers->get('content-type')
        );
        $docxFile = $docxRes->baseResponse->getFile()->getPathname();
        $zip = new \ZipArchive();
        $this->assertTrue($zip->open($docxFile) === true);
        $docXml = (string) $zip->getFromName('word/document.xml');
        $relsXml = (string) $zip->getFromName('word/_rels/document.xml.rels');
        $kopEntry = $zip->getFromName('word/media/kop-surat-unsil.png');
        $zip->close();

        $this->assertNotFalse($kopEntry);
        $this->assertStringContainsString('301/UN.58.13.02/UN/2026', $docXml);
        $this->assertStringContainsString('Robi Adriansyah', $docXml);
        $this->assertStringContainsString('Andhy Romdani, Ph.D.', $docXml);
        $this->assertStringContainsString('w:before="1360"', $docXml);
        $this->assertStringContainsString('CATATAN:', $docXml);
        $this->assertStringContainsString('<w:br w:type="page"/>', $docXml);
        $this->assertStringContainsString('media/kop-surat-unsil.png', $relsXml);

        $dom = new \DOMDocument();
        $this->assertTrue($dom->loadXML($docXml));

        // 6. Admin dashboard shortcuts include both new resources
        Livewire::test(PanduanCepatWidget::class)
            ->assertOk()
            ->assertSee('Monitoring Skripsi')
            ->assertSee('Surat Administrasi Prodi')
            ->assertSee('Arsip Surat');
    }

    public function test_administrasi_arsip_turunan_pages_render_excel_data_and_filament_sync(): void
    {
        $this->assertSame(106, \App\Models\ArsipSurat::where('kategori', \App\Models\ArsipSurat::KATEGORI_KELUAR)->count());
        $this->assertSame(6, \App\Models\ArsipSurat::where('kategori', \App\Models\ArsipSurat::KATEGORI_MASUK)->count());
        $this->assertSame(3, \App\Models\ArsipSurat::where('kategori', \App\Models\ArsipSurat::KATEGORI_TUGAS)->count());
        $this->assertSame(2, \App\Models\ArsipSurat::where('kategori', \App\Models\ArsipSurat::KATEGORI_KEPUTUSAN)->count());

        $this->get('/')
            ->assertOk()
            ->assertDontSee(route('administrasi.surat'), false)
            ->assertDontSee(route('administrasi.surat-masuk-keluar'), false);

        $navAdmin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
            'is_verified' => true,
        ]);

        $this->actingAs($navAdmin, 'web')
            ->get(route('administrasi'))
            ->assertOk()
            ->assertSee(route('administrasi.surat'), false);

        $this->get(route('administrasi.surat-masuk-keluar'))
            ->assertRedirect(route('administrasi.surat', ['tab' => 'masuk-keluar']));
        $this->get(route('administrasi.surat-tugas'))
            ->assertRedirect(route('administrasi.surat', ['tab' => 'tugas']));
        $this->get(route('administrasi.surat-keputusan'))
            ->assertRedirect(route('administrasi.surat', ['tab' => 'keputusan']));

        $this->get(route('administrasi.surat'))
            ->assertOk()
            ->assertSee('Arsip Surat')
            ->assertSee('Daftar Surat Masuk Teknik Sipil 2026')
            ->assertSee('Daftar Surat Keluar Teknik Sipil 2026')
            ->assertSee('Daftar Surat Tugas Teknik Sipil 2026')
            ->assertSee('Daftar Surat Keputusan Teknik Sipil 2026')
            ->assertSee('019/UN.58.13/HMJ.33.13.2/2026')
            ->assertSee('019_Undangan Orasi Debat.pdf')
            ->assertSee('226/UN.58.13.02/UN/2026')
            ->assertSee('330/UN.58.13.02/PP.08.04/2026')
            ->assertSee('Rizky Fauzan Kuswandin')
            ->assertSee('2975/UN58.13/KR.01/2026')
            ->assertSee('3081/UN.58.13/pp.05.01/2026')
            ->assertSee('3368/UN58.13.KP.05.00/2026')
            ->assertSee('No. 3081 Surat Tugas Akreditasi Program Studi Teknik Sipil 2027.pdf')
            ->assertSee('3176/UN58.13/p/2026')
            ->assertSee('3189/UN.58.13/P/2026')
            ->assertSee('No. 3189 SK Tentang Tim Penyusun Proposal Pendirian Program Studi S2 Teknik Sipil FT UNSIL.pdf');

        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
            'is_verified' => true,
        ]);

        $this->actingAs($admin);

        Livewire::test(\App\Filament\Resources\ArsipSurats\Pages\ListArsipSurats::class)
            ->assertOk()
            ->assertSee('Surat Masuk')
            ->assertSee('Surat Keluar')
            ->assertSee('Surat Tugas')
            ->assertSee('Surat Keputusan');

        Livewire::test(\App\Filament\Resources\ArsipSurats\Pages\CreateArsipSurat::class)
            ->assertOk()
            ->assertSeeInOrder(['No', 'Tanggal', 'Nomor Surat', 'Perihal', 'Atas Nama', 'Tujuan', 'Status', 'Keterangan'])
            ->assertDontSee('Pihak Terkait &amp; Keterangan', false)
            ->fillForm([
                'kategori' => \App\Models\ArsipSurat::KATEGORI_TUGAS,
                'tahun' => 2026,
                'nomor_urut' => 4,
                'tanggal_surat' => '2026-12-15',
                'nomor_surat' => '9999/UN58.13/KR.01/2026',
                'perihal' => 'Surat Tugas Uji Integrasi Admin',
                'status' => 'Selesai',
                'nama_dokumen' => '9999_uji.pdf',
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $created = \App\Models\ArsipSurat::where('nomor_surat', '9999/UN58.13/KR.01/2026')->firstOrFail();

        $this->get(route('administrasi.surat', ['tab' => 'tugas']))
            ->assertOk()
            ->assertSee('9999/UN58.13/KR.01/2026')
            ->assertSee('Surat Tugas Uji Integrasi Admin');

        Livewire::test(\App\Filament\Resources\ArsipSurats\Pages\EditArsipSurat::class, ['record' => $created->id])
            ->fillForm([
                'perihal' => 'Surat Tugas Uji Integrasi Admin (Revisi)',
                'status' => 'Diajukan',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get(route('administrasi.surat', ['tab' => 'tugas']))
            ->assertOk()
            ->assertSee('Surat Tugas Uji Integrasi Admin (Revisi)');

        Livewire::test(\App\Filament\Resources\ArsipSurats\Pages\EditArsipSurat::class, ['record' => $created->id])
            ->callAction(\Filament\Actions\DeleteAction::class);

        $this->assertDatabaseMissing('arsip_surats', ['id' => $created->id]);
    }

    public function test_cantilever_crud_in_filament_syncs_to_public_cantilever_page(): void
    {
        $this->get(route('cantilever'))
            ->assertOk()
            ->assertSee('Cantilever')
            ->assertSee('Belum ada publikasi atau edisi Cantilever yang ditambahkan.');

        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
            'is_verified' => true,
        ]);

        $this->actingAs($admin);

        Livewire::test(PanduanCepatWidget::class)
            ->assertOk()
            ->assertSee('CANTILEVER (HMS)')
            ->assertSee(\App\Filament\Resources\CantileverItems\CantileverItemResource::getUrl(), false);

        Livewire::test(\App\Filament\Resources\CantileverItems\Pages\ListCantileverItems::class)
            ->assertOk();

        Livewire::test(\App\Filament\Resources\CantileverItems\Pages\CreateCantileverItem::class)
            ->fillForm([
                'kategori' => 'edisi',
                'tag' => 'Edisi I • 2026',
                'judul' => 'Buletin Cantilever Edisi Perdana 2026',
                'tanggal_label' => 'Desember 2026',
                'urutan' => 1,
                'ringkasan' => 'Rangkuman inovasi infrastruktur dan aktivitas HMS.',
                'konten' => 'Uraian lengkap buletin ilmiah mahasiswa Teknik Sipil UNSIL.',
                'tautan_label' => 'Baca Selengkapnya',
                'tautan_url' => 'https://sipil.unsil.ac.id/cantilever',
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $created = \App\Models\CantileverItem::where('judul', 'Buletin Cantilever Edisi Perdana 2026')->firstOrFail();

        $this->get(route('cantilever'))
            ->assertOk()
            ->assertSee('Buletin Cantilever Edisi Perdana 2026')
            ->assertSee('Edisi I • 2026')
            ->assertSee('Baca Selengkapnya');

        Livewire::test(\App\Filament\Resources\CantileverItems\Pages\EditCantileverItem::class, ['record' => $created->id])
            ->fillForm([
                'judul' => 'Buletin Cantilever Edisi Perdana (Revisi)',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get(route('cantilever'))
            ->assertOk()
            ->assertSee('Buletin Cantilever Edisi Perdana (Revisi)');

        Livewire::test(\App\Filament\Resources\CantileverItems\Pages\EditCantileverItem::class, ['record' => $created->id])
            ->callAction(\Filament\Actions\DeleteAction::class);

        $this->assertDatabaseMissing('cantilever_items', ['id' => $created->id]);
    }

    public function test_vmts_detail_and_alur_pengurusan_are_editable_via_site_setting_filament_and_sync_to_public_pages(): void
    {
        $this->seed([SiteSettingSeeder::class]);

        $setting = SiteSetting::current();
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
            'is_verified' => true,
        ]);

        $this->actingAs($admin);

        Livewire::test(EditSiteSetting::class, ['record' => $setting->id])
            ->assertOk()
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get(route('visi-misi'))
            ->assertOk()
            ->assertSee('Visi Misi Prodi Sipil')
            ->assertSee('Sustainable Infrastructure Engineering')
            ->assertSee('Target akreditasi Unggul 2028');

        $this->get(route('alur-pengurusan-kerja-praktik'))
            ->assertOk()
            ->assertSee('Alur Pengurusan Kerja Praktik');

        $this->get(route('alur-pengurusan-skripsi'))
            ->assertOk()
            ->assertSee('Alur Pengurusan Skripsi');

        $vmtsDetail = SiteSetting::defaultVmtsDetail();
        $vmtsDetail['indikator'][0]['indikator'] = 'Akreditasi Unggul LAM Teknik (Target Terverifikasi).';

        $alur = [
            'kerja_praktik' => config('alur_pengurusan.kerja_praktik'),
            'skripsi' => config('alur_pengurusan.skripsi'),
        ];
        $alur['kerja_praktik']['ringkasan'] = 'Ringkasan SOP Kerja Praktik terbaru hasil pembaruan Admin Prodi.';
        $alur['skripsi']['ringkasan'] = 'Ringkasan SOP Skripsi terbaru hasil pembaruan Admin Prodi.';

        $kurikulumDetail = SiteSetting::defaultKurikulumDetail();
        $kurikulumDetail['semester_list'][0]['mata_kuliah'][0]['nama'] = 'Pancasila & Bela Negara';
        $kurikulumDetail['semester_list'][0]['mata_kuliah'][0]['kode'] = 'MKU101';

        $setting->update([
            'vmts_detail' => $vmtsDetail,
            'alur_pengurusan' => $alur,
            'kurikulum_detail' => $kurikulumDetail,
        ]);

        $this->get(route('visi-misi'))
            ->assertOk()
            ->assertSee('Akreditasi Unggul LAM Teknik (Target Terverifikasi).');

        $this->get(route('alur-pengurusan-kerja-praktik'))
            ->assertOk()
            ->assertSee('Ringkasan SOP Kerja Praktik terbaru hasil pembaruan Admin Prodi.');

        $this->get(route('alur-pengurusan-skripsi'))
            ->assertOk()
            ->assertSee('Ringkasan SOP Skripsi terbaru hasil pembaruan Admin Prodi.');

        $this->get(route('kurikulum'))
            ->assertOk()
            ->assertSeeInOrder(['No', 'Mata Kuliah', 'Kode Mata Kuliah', 'Jumlah SKS'])
            ->assertSee('Pancasila &amp; Bela Negara', false)
            ->assertSee('MKU101');

        Livewire::test(\App\Filament\Pages\KelolaKurikulum::class)
            ->assertOk()
            ->set('data.kurikulum_detail.semester_list.0.mata_kuliah.0.kode', 'TSI101')
            ->call('save')
            ->assertHasNoErrors();

        $this->get(route('kurikulum'))
            ->assertOk()
            ->assertSee('TSI101');

        Livewire::test(PanduanCepatWidget::class)
            ->assertOk()
            ->assertSee('Kurikulum &amp; Mata Kuliah', false)
            ->assertSee(\App\Filament\Pages\KelolaKurikulum::getUrl(), false);
    }
}
