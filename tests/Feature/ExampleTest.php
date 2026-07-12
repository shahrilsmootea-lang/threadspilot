<?php

it('redirects the root to the registration screen', function () {
    $response = $this->get('/');

    $response->assertRedirect('/register');
});
