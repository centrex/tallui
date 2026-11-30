<?php

declare(strict_types = 1);

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Js;

it('uses its static value and hidden inputs when no wire:model is given', function (): void {
    $html = Blade::render('<x-tallui-tags name="labels" :value="[\'php\', \'laravel\']" />');

    expect($html)
        ->toContain('tags: ' . Js::from(['php', 'laravel']))
        ->toContain('name="labels[]"')
        ->not->toContain('$wire.entangle');
});

it('entangles the tags with the wire:model property', function (): void {
    $html = Blade::render('<x-tallui-tags name="keywords" wire:model="form.search_keywords" />');

    expect($html)
        ->toContain('tags: $wire.entangle(\'form.search_keywords\')')
        ->not->toContain("entangle('form.search_keywords').live")
        ->not->toContain('name="keywords[]"')
        ->not->toContain('wire:model="form.search_keywords"');
});

it('entangles live for wire:model.live', function (): void {
    $html = Blade::render('<x-tallui-tags name="keywords" wire:model.live="keywords" />');

    expect($html)->toContain('tags: $wire.entangle(\'keywords\').live');
});
