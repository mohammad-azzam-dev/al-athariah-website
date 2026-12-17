<?php

namespace Tests\Feature;

use App\Support\WhatsApp;
use Tests\TestCase;

class WhatsappButtonsTest extends TestCase
{
    public function test_home_page_has_no_whatsapp_links(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringNotContainsString('wa.me', $html);
        $this->assertStringNotContainsString('btn--wa-icon', $html);
    }

    public function test_home_buttons_go_to_the_registration_form(): void
    {
        $form = route('register').'#registration';

        $this->get('/')->assertOk()
            ->assertSee('<a class="btn btn--primary" href="'.$form.'">ابدأ رحلتك</a>', false)
            ->assertSee('<a class="btn btn--primary" href="'.$form.'">كيف أسجّل؟</a>', false);
    }

    public function test_every_register_now_button_goes_to_the_registration_form(): void
    {
        $form = 'href="'.route('register').'#registration"';

        // header «سجّل الآن» + phone menu + footer «التسجيل» on every page
        foreach (['/', '/college', '/school', '/maqra', '/library', '/path', '/register'] as $url) {
            $this->assertGreaterThanOrEqual(3, substr_count($this->get($url)->getContent(), $form), $url);
        }
        // page buttons «سجّل الآن»
        $this->assertSame(5, substr_count($this->get('/college')->getContent(), $form));
        $this->assertSame(5, substr_count($this->get('/school')->getContent(), $form));
        $this->assertSame(4, substr_count($this->get('/maqra')->getContent(), $form));
        // the path finder's register link
        $this->get('/path')->assertSee(json_encode(route('register').'#registration', JSON_UNESCAPED_SLASHES), false);
    }

    public function test_inquiry_and_registration_forms_send_to_whatsapp(): void
    {
        $html = $this->get('/register')->assertOk()->getContent();

        $this->assertSame(2, substr_count($html, 'class="wa-form"'));
        $this->assertSame(2, substr_count($html, 'data-wa="96171121871"'));
        $this->assertStringContainsString('id="inquiryForm"', $html);
        $this->assertStringContainsString('data-intro="السلام عليكم، لدي استفسار عن مجمع دار العلوم الأثرية."', $html);
        $this->assertStringContainsString('id="registration"', $html);
        $this->assertStringContainsString('<h2>نموذج التسجيل</h2>', $html);
        $this->assertStringContainsString('id="registrationForm"', $html);
        $this->assertStringContainsString('data-intro="السلام عليكم، أودّ التسجيل في مجمع دار العلوم الأثرية."', $html);
        // the registration form comes right after the inquiry form
        $this->assertLessThan(strpos($html, 'id="registrationForm"'), strpos($html, 'id="inquiryForm"'));
        $this->assertSame(2, substr_count($html, 'إرسال عبر واتساب'));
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
