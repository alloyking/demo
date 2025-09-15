<?php

namespace App\DTOs;
final class ShipAddress
{
    public function __construct(
        public string $street,
        public string $city,
        public string $state,
        public string $postalCode,
    ) {}
}
