<?php

it('opens the home page in the default language', function (): void {
    $this->get('/')->assertRedirect('/en');
});
