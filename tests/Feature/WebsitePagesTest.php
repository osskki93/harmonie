<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class WebsitePagesTest extends TestCase
{
    public function test_main_pages_are_accessible(): void
    {
        $this->get(route('home'))->assertOk();
        $this->get(route('services'))->assertOk();
        $this->get(route('about'))->assertOk();
    }

    public function test_booking_link_is_first_contact_action_on_each_device(): void
    {
        foreach (['iPhone', 'iPad', 'Desktop'] as $userAgent) {
            foreach (['home', 'about', 'location'] as $page) {
                $response = $this->withHeaders(['User-Agent' => $userAgent])
                    ->withSession(['locale' => 'en'])
                    ->get(route($page))
                    ->assertOk()
                    ->assertSeeInOrder([
                        'href="https://trea.tw/sjDhPB5QS8cPzJVW9" aria-label="Book an appointment"',
                        'href="https://wa.me/41772571313"',
                        'href="https://instagram.com/mariallop__pmuzurich"',
                    ], false);

                $this->assertSame(3, substr_count($response->getContent(), 'class="contact-icon-btn"'));
            }
        }
    }

    public function test_locale_switch_changes_language(): void
    {
        $this->withHeaders(['User-Agent' => 'iPhone'])
            ->withSession(['locale' => 'de'])
            ->get(route('home'))
            ->assertSee('Unterstreiche deine naturliche Schonheit');

        $this->from(route('home'))
            ->get(route('language.switch', ['locale' => 'en']))
            ->assertRedirect(route('home', ['lang' => 'en']))
            ->assertSessionHas('locale', 'en');

        $this->get(route('home', ['lang' => 'en']))
            ->assertSee('Enhance your natural beauty');
    }

    public function test_invalid_locale_is_rejected(): void
    {
        $this->get('/language/es')->assertNotFound();
    }

    public function test_home_contains_open_graph_metadata(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('property="og:title"', false)
            ->assertSee('property="og:image"', false)
            ->assertSee('name="twitter:card"', false);
    }

    public function test_local_seo_metadata_and_service_content_are_available_on_each_device(): void
    {
        foreach (['iPhone', 'iPad', 'Desktop'] as $userAgent) {
            foreach (['home', 'services', 'about', 'location'] as $page) {
                $response = $this->withHeaders(['User-Agent' => $userAgent])
                    ->withSession(['locale' => 'de'])
                    ->get(route($page, ['device' => 'ignored']))
                    ->assertOk()
                    ->assertSee('<html lang="de">', false)
                    ->assertSee('<title>'.e(__('seo.'.$page.'.title')).'</title>', false)
                    ->assertSee('name="description"', false)
                    ->assertSee('<link rel="canonical" href="'.route($page, ['lang' => 'de']).'">', false)
                    ->assertSee('hreflang="en" href="'.route($page, ['lang' => 'en']).'"', false);

                $this->assertStringContainsString('User-Agent', $response->headers->get('Vary'));
            }

            $this->withHeaders(['User-Agent' => $userAgent])
                ->withSession(['locale' => 'de'])
                ->get(route('services'))
                ->assertSee(__('seo.services_intro'))
                ->assertSee('Dietikon');
        }
    }

    public function test_location_contains_valid_local_business_data(): void
    {
        $response = $this->get(route('location'))->assertOk();
        $this->assertSame(1, preg_match('~<script type="application/ld\\+json">(.*?)</script>~s', $response->getContent(), $matches));
        $business = json_decode($matches[1], true, 512, JSON_THROW_ON_ERROR);

        $this->assertSame('BeautySalon', $business['@type']);
        $this->assertSame('Bleicherweg 64a', $business['address']['streetAddress']);
        $this->assertSame('Zürich', $business['address']['addressLocality']);
    }

    public function test_language_urls_are_indexable_and_switch_the_session_locale(): void
    {
        foreach (['de', 'en', 'es', 'it'] as $locale) {
            $this->withSession(['locale' => 'en'])
                ->get(route('services', ['lang' => $locale]))
                ->assertOk()
                ->assertSee('<html lang="'.$locale.'">', false)
                ->assertSee('<link rel="canonical" href="'.route('services', ['lang' => $locale]).'">', false)
                ->assertSee('<title>'.e(__('seo.services.title')).'</title>', false)
                ->assertSessionHas('locale', $locale);
        }

        $this->from(route('services', ['lang' => 'de']))
            ->get(route('language.switch', ['locale' => 'en']))
            ->assertRedirect(route('services', ['lang' => 'en']));
    }

    public function test_desktop_navigation_exposes_crawlable_page_links(): void
    {
        $response = $this->withHeaders(['User-Agent' => 'Desktop'])->get(route('home'))->assertOk();

        foreach (['home', 'services', 'about', 'location'] as $page) {
            $response->assertSee('href="'.route($page).'" class="computer-page-tab', false);
        }
    }

    public function test_robots_advertises_absolute_sitemap_url(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Sitemap: '.route('sitemap'), false);
    }

    public function test_sitemap_is_available(): void
    {
        $response = $this->get(route('sitemap'))
            ->assertOk()
            ->assertHeader('content-type', 'application/xml')
            ->assertSee('<urlset', false)
            ->assertSee(route('home'), false)
            ->assertSee(route('services'), false)
            ->assertSee(route('about'), false);

        $sitemap = simplexml_load_string($response->getContent());
        $this->assertCount(16, $sitemap->url);
        $urls = [];
        foreach ($sitemap->url as $entry) {
            $urls[] = (string) $entry->loc;
        }
        $this->assertContains(route('services', ['lang' => 'en']), $urls);
    }
}
