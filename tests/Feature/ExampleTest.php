<?php

test('guests are redirected from the admin root to the login page', function () {
    $this->get('/')->assertRedirect('/login');
});
