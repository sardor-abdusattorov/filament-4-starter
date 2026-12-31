<?php

use App\Models\SiteSettings;
use App\Models\SiteTranslation;

it('serves settings and translations through the helpers', function (): void {
    $setting = SiteSettings::query()->create(['name' => 'phone', 'value' => '100', 'is_published' => true]);
    SiteTranslation::query()->create([
        'category' => 'header',
        'key' => 'menu_about',
        'value' => ['en' => 'About', 'ru' => 'О нас', 'uz' => 'Biz haqimizda'],
        'is_published' => true,
    ]);

    expect(site_setting('phone'))->toBe('100')
        ->and(translator('header', 'menu_about', locale: 'ru'))->toBe('О нас');

    $setting->update(['value' => '200']);

    expect(site_setting('phone'))->toBe('200');
});

it('shows the new text in every language after an edit', function (): void {
    $translation = SiteTranslation::query()->create([
        'category' => 'header',
        'key' => 'menu_about',
        'value' => ['en' => 'About', 'ru' => 'О нас', 'uz' => 'Biz haqimizda'],
        'is_published' => true,
    ]);

    $texts = fn (): array => array_map(
        fn (string $locale): string => translator('header', 'menu_about', locale: $locale),
        ['en', 'ru', 'uz'],
    );

    expect($texts())->toBe(['About', 'О нас', 'Biz haqimizda']);

    $translation->update(['value' => ['en' => 'Company', 'ru' => 'Компания', 'uz' => 'Kompaniya']]);

    expect($texts())->toBe(['Company', 'Компания', 'Kompaniya']);
});
