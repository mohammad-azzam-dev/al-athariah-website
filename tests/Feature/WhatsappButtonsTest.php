<?php

namespace Tests\Feature;

use App\Support\WhatsApp;
use Tests\TestCase;

class WhatsappButtonsTest extends TestCase
{
    private const LINK = 'href="https://wa.me/96171121871?text=';

    public function test_home_buttons_open_whatsapp(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        // only «كيف أسجّل؟» opens WhatsApp
        $this->assertSame(1, substr_count($html, self::LINK));
        $this->assertStringContainsString('كيف أسجّل؟ — تواصل معنا عبر واتساب', $html);
        $this->assertStringNotContainsString('ابدأ رحلتك — تواصل معنا عبر واتساب', $html);
    }

    public function test_start_your_journey_goes_to_the_register_page(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('<a class="btn btn--primary" href="'.route('register').'">ابدأ رحلتك</a>', false);
    }

    public function test_inquiry_form_sends_to_whatsapp(): void
    {
        $this->get('/register')->assertOk()
            ->assertSee('data-wa="96171121871"', false)
            ->assertSee('إرسال عبر واتساب')
            ->assertDontSee('تجهيز الاستفسار');
    }

    public function test_there_is_no_floating_whatsapp_button(): void
    {
        foreach (['/', '/college', '/school', '/maqra', '/library', '/path', '/register'] as $url) {
            $this->get($url)->assertOk()->assertDontSee('wa-float', false);
        }
    }

    public function test_an_empty_or_stale_config_still_uses_the_default_number(): void
    {
        // e.g. a server whose cached config was built from an empty WHATSAPP_NUMBER=
        config(['athariyah.whatsapp.number' => '', 'athariyah.whatsapp.message' => null]);

        $this->assertSame('96171121871', WhatsApp::number());
        $this->assertStringStartsWith('https://wa.me/96171121871?text=', WhatsApp::url());
        $this->get('/register')->assertSee('data-wa="96171121871"', false);
        $this->assertSame(1, substr_count($this->get('/')->getContent(), self::LINK));
    }

    public function test_a_number_in_env_overrides_the_default(): void
    {
        config(['athariyah.whatsapp.number' => '+966 50 000 0000']);

        $this->assertSame('966500000000', WhatsApp::number());
        $this->get('/register')->assertSee('data-wa="966500000000"', false);
    }

    public function test_an_empty_env_value_keeps_the_default_number(): void
    {
        foreach (['', '+961 71 121 871'] as $value) {
            putenv('WHATSAPP_NUMBER='.$value);
            $_ENV['WHATSAPP_NUMBER'] = $_SERVER['WHATSAPP_NUMBER'] = $value;

            $config = require config_path('athariyah.php');

            $this->assertSame('96171121871', $config['whatsapp']['number']);
        }

        putenv('WHATSAPP_NUMBER');
        unset($_ENV['WHATSAPP_NUMBER'], $_SERVER['WHATSAPP_NUMBER']);
    }

    public function test_css_and_js_links_carry_a_version_so_browsers_load_new_files(): void
    {
        $html = $this->get('/register')->getContent();
        $version = filemtime(public_path('js/register.js'));

        $this->assertStringContainsString('js/register.js?v='.$version.'"', $html);
        $this->assertMatchesRegularExpression('#css/base\.css\?v=\d+"#', $html);
        $this->assertDoesNotMatchRegularExpression('#/(css|js)/[a-z]+\.(css|js)"#', $html);
    }
}
