<?php

test('the home page redirects to the interviewer sign in', function () {
    $this->get('/')->assertRedirect('/login');
    $this->get('/login')->assertOk()->assertSee('Interviewer Sign In');
    $this->get('/admin/login')->assertOk()->assertSee('Admin Sign In');
});
