<?php

use Amarruda\NumerosPorExtenso\NumerosPorExtenso;

it('converts a set of numbers to words', function () {
    $np = new NumerosPorExtenso;

    expect($np->porExtenso(0))->toBe('zero');
    expect($np->porExtenso(1))->toBe('um');
    expect($np->porExtenso(5))->toBe('cinco');
    expect($np->porExtenso(21))->toBe('vinte e um');
    expect($np->porExtenso(100))->toBe('cem');
    expect($np->porExtenso(101))->toBe('cento e um');
    expect($np->porExtenso(1234))->toBe('um mil, duzentos e trinta e quatro');
    expect($np->porExtenso('1,25'))->toBe('um ponto dois cinco');
    expect($np->porExtenso(-1))->toBe('menos um');
    expect($np->porExtenso(1, 'f'))->toBe('uma');
});
