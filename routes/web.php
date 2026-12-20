<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Uri;

$viewForDevice = static function (string $page): string {
    $device = request()->attributes->get('device', 'mobile');

    return $device.'.'.$page;
};

Route::get('/', function () use ($viewForDevice) {
    return view($viewForDevice('main'));
})->name('home');

Route::get('/services', function () use ($viewForDevice) {
    return view($viewForDevice('services'));
})->name('services');

Route::get('/about', function () use ($viewForDevice) {
    return view($viewForDevice('about'));
})->name('about');

Route::get('/location', function () use ($viewForDevice) {
    return view($viewForDevice('location'));
})->name('location');

Route::get('/robots.txt', function () {
    return response("User-agent: *\nDisallow:\nSitemap: ".route('sitemap')."\n", 200, [
        'Content-Type' => 'text/plain; charset=UTF-8',
    ]);
});

Route::get('/sitemap.xml', function () {
    $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

    foreach (['home', 'services', 'about', 'location'] as $page) {
        foreach (['de', 'en', 'es', 'it'] as $locale) {
            $xml .= '<url><loc>'.e(route($page, ['lang' => $locale])).'</loc></url>';
        }
    }

    $xml .= '</urlset>';

    return response($xml, 200, ['Content-Type' => 'application/xml']);
})->name('sitemap');

Route::get('/language/{locale}', function (string $locale) {
    abort_unless(in_array($locale, ['de', 'en', 'es', 'it'], true), 404);

    session(['locale' => $locale]);

    return redirect()->to((string) Uri::of(url()->previous())->withQuery(['lang' => $locale]));
})->name('language.switch');
