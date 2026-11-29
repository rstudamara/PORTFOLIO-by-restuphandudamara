<?php

namespace Tests\Feature;

use Tests\TestCase;

class LocaleTest extends TestCase
{
    public function test_switching_language_sets_cookie_and_translates_page(): void
    {
        $this->get('/lang/id')->assertRedirect()->assertCookie('locale', 'id');

        $this->withCookie('locale', 'id')->get('/')
            ->assertSee('<html lang="id">', false)
            ->assertSee('Tentang Saya');
    }

    public function test_unknown_language_is_rejected(): void
    {
        $this->get('/lang/xx')->assertNotFound();

        // A forged cookie value falls back to the default language.
        $this->withCookie('locale', 'xx')->get('/')->assertSee('About Me');
    }
}
