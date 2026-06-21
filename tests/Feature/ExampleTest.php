<?php

it('redirects guest from root to login', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('login'));
});
