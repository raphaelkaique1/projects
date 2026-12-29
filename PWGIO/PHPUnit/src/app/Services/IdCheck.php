<?php

declare(strict_types=1);

namespace App\Services;

class IdCheck
{
    public function validate(array $data): bool
    {
        $cpfInquiry = new Datavalid();
        $isCpfValid = $cpfInquiry->verify(cpf: $data['cpf']);

        return $isCpfValid;
    }
}
