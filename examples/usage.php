<?php

require __DIR__.'/../vendor/autoload.php';

use Amarruda\NumerosPorExtenso\NumerosPorExtenso;

$np = new NumerosPorExtenso;

// Exemplos de uso
echo $np->porExtenso(5).PHP_EOL;           // cinco
echo $np->porExtenso(21).PHP_EOL;          // vinte e um
echo $np->porExtenso(105).PHP_EOL;         // cento e cinco
echo $np->porExtenso(1234).PHP_EOL;        // um mil, duzentos e trinta e quatro
echo $np->porExtenso(1.25).PHP_EOL;        // um ponto dois cinco
echo $np->porExtenso(100).PHP_EOL;        // cem
echo $np->porExtenso(1000).PHP_EOL;       // mil
echo $np->porExtenso(1000000).PHP_EOL;    // um milhão

// exemplo com gênero feminino
echo $np->porExtenso(1, 'f').PHP_EOL;      // uma
