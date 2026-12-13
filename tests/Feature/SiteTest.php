<?php

namespace Tests\Feature;

use App\Models\ContactMessage;

class SiteTest extends PortalTestCase
{
    public function test_every_public_page_renders_in_both_languages(): void
    {
        foreach (['mk', 'en'] as $locale) {
            foreach (['/', '/contact', '/contact?property=penthouse', '/services', '/properties', '/about', '/find-a-home', '/list-your-property'] as $url) {
                $this->withCookie('locale', $locale)->get($url)->assertOk()->assertDontSee('app.site');
            }
        }
        $this->get('/reminvest')->assertRedirect(route('login'));
    }

    public function test_contact_form_saves_the_message_and_checks_the_input(): void
    {
        $this->post('/contact', [])->assertSessionHasErrors(['name', 'email', 'topic', 'message']);

        $data = ['name' => 'Ана', 'email' => 'ana@example.com', 'topic' => 'owner', 'message' => 'Здраво'];
        $this->post('/contact', $data)->assertSessionHas('sent');
        $this->assertSame(1, ContactMessage::count());

        $this->post('/contact', $data + ['website' => 'spam'])->assertSessionHas('sent');
        $this->assertSame(1, ContactMessage::count());
    }
}
