<?php

test('public landing page exposes indexable SEO metadata and canonical URL', function (): void {
    $this->get(route('landing'))
        ->assertOk()
        ->assertSee('name="robots" content="index, follow"', false)
        ->assertSee('rel="canonical"', false)
        ->assertSee('property="og:title"', false)
        ->assertSee('application/ld+json', false);
});

test('authentication pages are excluded from search indexing', function (): void {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('name="robots" content="noindex, nofollow"', false);
});

test('sitemap contains only the public landing page and is served as XML', function (): void {
    $this->get(route('sitemap'))
        ->assertOk()
        ->assertHeader('content-type', 'application/xml; charset=UTF-8')
        ->assertSee('<urlset', false)
        ->assertSee('<loc>'.url('/').'</loc>', false)
        ->assertDontSee('/dashboard', false);
});
