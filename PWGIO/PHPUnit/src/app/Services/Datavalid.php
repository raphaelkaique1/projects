<?php

declare(strict_types=1);

namespace App\Services;

use InvalidArgumentException;
use LengthException;
use App\Exceptions\CpfException;

class Datavalid
{
    public function verify(string $cpf): bool
    {
        $cpf = \preg_replace(
            pattern: '/\D/i',
            replacement: '',
            subject: $cpf
        );

        null === $cpf
            && throw new InvalidArgumentException(
                message: 'Invalid data format.'
            );

        0 === \strlen(string: $cpf)
            && throw new InvalidArgumentException(
                message: 'Only numbers are accepted.'
            );

        11 !== \strlen(string: $cpf)
            && throw new LengthException(
                message: 'Invalid number of digits.'
            );

        \preg_match(
            pattern: '/^(\d)\1{10}$/',
            subject: $cpf
        )
            && throw new CpfException(
                message: 'Invalid CPF format.'
            );

        $calculateDigit = function (string $base): int {
            $quantity = \strlen(string: $base);
            $sum = 0;

            for ($i = 0; $i < $quantity; $i++) {
                $weight = $quantity + 1 - $i;
                $sum += (int) $base[$i] * $weight;
            }

            $result = $sum % 11;

            return $result < 2 ? 0 : 11 - $result;
        };

        $cpfExtraction = \substr(
            string: $cpf,
            offset: 0,
            length: 9
        );

        $firstDigit = $calculateDigit(base: $cpfExtraction);
        $secondDigit = $calculateDigit(base: "{$cpfExtraction}{$firstDigit}");

        (
            $firstDigit === (int) $cpf[9]
            && $secondDigit === (int) $cpf[10]
        )
            && sleep(seconds: 3);
        
        return (bool) random_int(min: 0, max: 1);
    }
}
