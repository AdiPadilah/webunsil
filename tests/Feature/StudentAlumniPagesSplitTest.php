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
            ->assertSee('Sipil Apresiasi Jembatan Balsa')
            ->assertSee('videos/hms/sipil-apresiasi-jembatan-balsa.mp4', false)
            ->assertSee('images/hms-jembatan-balsa-poster.jpg', false)
            ->assertSee('aspect-video')
            ->assertSee('https://www.instagram.com/reel/DKQwpd1ocAm/', false)
            ->assertDontSee('https://www.instagram.com/embed.js', false)
            ->assertDontSee('Program &amp; Kegiatan Utama', false)
            ->assertDontSee('SCIENCE UNSIL');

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
