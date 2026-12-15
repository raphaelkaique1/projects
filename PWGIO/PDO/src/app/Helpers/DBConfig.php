<?php

declare(strict_types=1);

namespace App\Helpers;

use App\Helpers\Config;

#[\AllowDynamicProperties]
class DBConfig extends Config
{
    public function __construct(
        private parent $settings,
        private array $required
    ) {
        foreach ($this->required as $element) {
            foreach ($this->settings->prop as $key => $value) {
                if (
                    str_contains(
                        haystack: strtolower(
                            string: str_replace(
                                search: '_',
                                replace: '',
                                subject: $key
                            )
                        ),
                        needle: $element
                    )
                ) {
                    $this->$element = $value;
                }
            }
        }
    }
}