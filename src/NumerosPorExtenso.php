<?php

declare(strict_types=1);

namespace Amarruda\NumerosPorExtenso;

/**
 * Converte números para sua forma por extenso em português.
 *
 * Observações de compatibilidade:
 * - Projetado para PHP ^7.4 (ver composer.json).
 * - O método retorna string quando a conversão é possível ou false quando
 *   a entrada não é numérica. Use @return string|false na docblock.
 */
class NumerosPorExtenso
{
    /**
     * Converte um número para sua forma por extenso.
     *
     * @param  int|float|string  $numero  Número ou string numérica (aceita vírgula decimal)
     * @param  string  $genero  'm' ou 'f'
     * @return string|false
     */
    public function porExtenso($numero, $genero = 'm')
    {
        $hifen = '-';
        $conjuncao = ' e ';
        $separador = ', ';
        $negativo = 'menos ';
        $decimal = ' ponto ';
        $dicionario = [
            0 => 'zero',
            1 => 'um',
            2 => 'dois',
            3 => 'três',
            4 => 'quatro',
            5 => 'cinco',
            6 => 'seis',
            7 => 'sete',
            8 => 'oito',
            9 => 'nove',
            10 => 'dez',
            11 => 'onze',
            12 => 'doze',
            13 => 'treze',
            14 => 'quatorze',
            15 => 'quinze',
            16 => 'dezesseis',
            17 => 'dezessete',
            18 => 'dezoito',
            19 => 'dezenove',
            20 => 'vinte',
            30 => 'trinta',
            40 => 'quarenta',
            50 => 'cinquenta',
            60 => 'sessenta',
            70 => 'setenta',
            80 => 'oitenta',
            90 => 'noventa',
            100 => 'cento',
            200 => 'duzentos',
            300 => 'trezentos',
            400 => 'quatrocentos',
            500 => 'quinhentos',
            600 => 'seiscentos',
            700 => 'setecentos',
            800 => 'oitocentos',
            900 => 'novecentos',
            1000 => 'mil',
            1000000 => ['milhão', 'milhões'],
            1000000000 => ['bilhão', 'bilhões'],
            1000000000000 => ['trilhão', 'trilhões'],
            1000000000000000 => ['quatrilhão', 'quatrilhões'],
            1000000000000000000 => ['quinquilhão', 'quinquilhões'],
        ];

        if ($genero === 'f') {
            $dicionario[1] = 'uma';
            $dicionario[2] = 'duas';
            $dicionario[200] = 'duzentas';
            $dicionario[300] = 'trezentas';
            $dicionario[400] = 'quatrocentas';
            $dicionario[500] = 'quinhentas';
            $dicionario[600] = 'seiscentas';
            $dicionario[700] = 'setecentas';
            $dicionario[800] = 'oitocentas';
            $dicionario[900] = 'novecentas';
        }

        // Normaliza entrada: aceita "1,25" e outros formatos numéricos em string
        if (is_string($numero)) {
            // aceita vírgula decimal comum em PT-BR
            $numero = str_replace(',', '.', $numero);
        }

        if (! is_numeric($numero)) {
            return false;
        }

        if (($numero >= 0 && (int) $numero < 0) || (int) $numero < 0 - PHP_INT_MAX) {
            trigger_error(
                'esta função só aceita números entre '.PHP_INT_MAX.' à '.PHP_INT_MAX,
                E_USER_WARNING
            );

            return false;
        }

        if ($numero < 0) {
            return $negativo.$this->porExtenso(abs($numero), $genero);
        }

        $string = $fracao = null;

        // Trabalhar com a representação em string apenas para operações de substring
        $numeroStr = (string) $numero;
        if (strpos($numeroStr, '.') !== false) {
            [$numeroStr, $fracao] = explode('.', $numeroStr, 2);
            // ajusta $numero para a parte inteira (como número)
            $numero = is_numeric($numeroStr) ? (int) $numeroStr : $numero;
        }

        switch (true) {
            case $numero < 21:
                $string = $dicionario[$numero];
                break;
            case $numero === 100:
                $string = 'cem';
                break;
            case $numero < 100:
                $dezenas = ((int) ($numero / 10)) * 10;
                $unidades = $numero % 10;
                $string = $dicionario[$dezenas];
                if ($unidades) {
                    $string .= $conjuncao.$dicionario[$unidades];
                }
                break;
            case $numero < 1000:
                $centenas = floor($numero / 100) * 100;
                $resto = $numero % 100;
                $string = $dicionario[$centenas];
                if ($resto) {
                    $string .= $conjuncao.$this->porExtenso($resto, $genero);
                }
                break;
            default:
                $unidade_basica = pow(1000, floor(log($numero, 1000)));
                $numBaseUnits = (int) ($numero / $unidade_basica);
                $resto = $numero % $unidade_basica;
                if ($unidade_basica == 1000) {
                    $string = $this->porExtenso($numBaseUnits, $genero).' '.$dicionario[1000];
                } elseif ($numBaseUnits == 1) {
                    $string = $this->porExtenso($numBaseUnits, $genero).' '.$dicionario[$unidade_basica][0];
                } else {
                    $string = $this->porExtenso($numBaseUnits, $genero).' '.$dicionario[$unidade_basica][1];
                }
                if ($resto) {
                    $string .= $resto < 100 ? $conjuncao : $separador;
                    $string .= $this->porExtenso($resto, $genero);
                }
                break;
        }

        if ($fracao !== null && is_numeric($fracao)) {
            $string .= $decimal;
            $palavras = [];
            foreach (str_split((string) $fracao) as $numero) {
                $palavras[] = $dicionario[$numero];
            }
            $string .= implode(' ', $palavras);
        }

        return $string;
    }
}
