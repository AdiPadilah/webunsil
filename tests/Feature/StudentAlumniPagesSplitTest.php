<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentAlumniPagesSplitTest extends TestCase
{
    use RefreshDatabase;

    public function test_himpunan_mahasiswa_and_ikatan_alumni_have_separate_pages_and_links(): void
    {
        $this->get('/himpunan-mahasiswa')
            ->assertOk()
            ->assertSee('Himpunan Mahasiswa Sipil (HMS)')
            ->assertSee(route('cantilever'), false)
            ->assertSee('Cantilever')
            ->assertDontSee('CANTILEVER')
            ->assertSee('Prakaderisasi Utama HMS: Pembelajaran Desain Jembatan Balsa')
            ->assertDontSee('Sipil Apresiasi Jembatan Balsa')
            ->assertSee('videos/hms/sipil-apresiasi-jembatan-balsa.mp4', false)
            ->assertSee('images/hms-jembatan-balsa-poster.jpg', false)
            ->assertSee('aspect-video')
            ->assertSee('https://www.instagram.com/reel/DKQwpd1ocAm/', false)
            ->assertSee('Aktivitas Himpunan Mahasiswa Sipil')
            ->assertSee('https://unsil.ac.id/category/berita/', false)
            ->assertSee('Tim Joetata (UNDIP)')
            ->assertSee('Kunjungan Ilmiah ke Bendungan Leuwikeris')
            ->assertSee('Strategi Pembangunan Jalan Tol Berkelanjutan')
            ->assertSee('Babak Final National Bridge Design Competition')
            ->assertSee('https://unsil.ac.id/2026/10/23/himpunan-mahasiswa-sipil-universitas-siliwangi-perluas-wawasan-keteknikan-melalui-kunjungan-ilmiah-ke-bendungan-leuwikeris/', false)
            ->assertSee('https://unsil.ac.id/2026/10/20/seminar-nasional-science-2026-himpunan-mahasiswa-sipil-unsil-angkat-strategi-pembangunan-jalan-tol-berkelanjutan/', false)
            ->assertSee('https://unsil.ac.id/2026/10/20/himpunan-mahasiswa-sipil-ft-unsil-selenggarakan-babak-final-national-bridge-design-competition-dalam-ajang-bergengsi-science-2026/', false)
            ->assertDontSee('Wadah Kepemimpinan')
            ->assertDontSee('hms-unsil.jpg')
            ->assertDontSee('https://www.instagram.com/embed.js', false)
            ->assertDontSee('Program &amp; Kegiatan Utama', false)
            ->assertDontSee('SCIENCE UNSIL');

        $this->get('/himpunan-mahasiswa/cantilever')
            ->assertOk()
            ->assertSee('<h1', false)
            ->assertSee('Cantilever')
            ->assertDontSee('CANTILEVER')
            ->assertSee(route('himpunan-mahasiswa'), false)
            ->assertSee('Himpunan Mahasiswa Sipil (HMS)');

        $this->get('/ikatan-alumni')
            ->assertOk()
            ->assertSee('Ikatan Alumni Teknik Sipil')
            ->assertSee('Tracer Study');

        $this->get('/mahasiswa-alumni')
            ->assertOk()
            ->assertSee(route('himpunan-mahasiswa'), false)
            ->assertSee(route('ikatan-alumni'), false)
            ->assertDontSee('#hms')
            ->assertDontSee('#alumni');
    }
}
