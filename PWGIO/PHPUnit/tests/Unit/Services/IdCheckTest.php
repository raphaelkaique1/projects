<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Test;
use App\Services\IdCheck;

class IdCheckTest extends TestCase
{
    #[Test]
    public function it_validate_an_id(): void
    {
        $userInfo = ['cpf' => '108.251.466-74'];

        // given id check service
        $idCheck = new IdCheck();

        // when validate is called
        $result = $idCheck->validate(data: $userInfo);

        // then assert id is valid
        $this->assertTrue(condition: $result);
    }
}
