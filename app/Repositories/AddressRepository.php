<?php

namespace App\Repositories;

use App\Models\Address;
use App\DTOs\ShipAddress;

class AddressRepository
{
    /**
     * @return iterable<ShipAddress>
     */
    public function get() : iterable
    {
        return [
            new ShipAddress('123 Main St', 'Austin', 'TX', '73301'),
            new ShipAddress('42 Oak Ave', 'Dallas', 'TX', '75001'),
        ];
    }
}
