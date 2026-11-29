<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_halaman_awal_mengarahkan_ke_aplikasi(): void
    {
        $this->get('/')->assertRedirect(route('beranda'));
    }
}
