<?php

test('responses include hardening headers', function () {
    $response = $this->get('/register');

    $response->assertHeader('X-Frame-Options', 'DENY');
    $response->assertHeader('X-Content-Type-Options', 'nosniff');
    $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    $response->assertHeaderMissing('X-Powered-By');

    $csp = $response->headers->get('Content-Security-Policy');
    expect($csp)->toContain("frame-ancestors 'none'");
    expect($csp)->toContain("object-src 'none'");

    // Alpine.js (dipakai meluas dalam app ni) perlukan ini untuk berfungsi —
    // ujian ini pastikan tiada sesiapa tanggalkan tanpa sedar dan pecahkan seluruh UI interaktif.
    expect($csp)->toContain("'unsafe-inline'");
    expect($csp)->toContain("'unsafe-eval'");
});
