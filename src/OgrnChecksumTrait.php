<?php

namespace Anper\RussianId;

trait OgrnChecksumTrait
{
    private function checksum(string $ogrn, int $div): int
    {
        $remainder = 0;
        $checkDigitIndex = \strlen($ogrn) - 1;

        // Считаем остаток по цифрам, чтобы избежать переполнения на 32-битном PHP.
        for ($i = 0; $i < $checkDigitIndex; $i++) {
            $remainder = ($remainder * 10 + (int) $ogrn[$i]) % $div;
        }

        return $remainder % 10;
    }
}
