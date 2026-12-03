<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    // Halaman awal wajib login -> tamu diarahkan ke /login
    public function test_tamu_diarahkan_ke_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/login');
    }
}
