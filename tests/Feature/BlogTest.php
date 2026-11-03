<?php

it('shows blog previews on the home page and links to the full blog', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Consejos y cuidados')
        ->assertSee('Ver todos los artículos')
        ->assertSee(route('blog.index'));
});

it('shows all blog posts on the blog page', function () {
    $this->get(route('blog.index'))
        ->assertOk()
        ->assertSee('¿Cada cuánto debería bañar a mi perro?')
        ->assertSee('Patas cuidadas en cualquier época del año');
});
