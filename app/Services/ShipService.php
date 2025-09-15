<?php

namespace App\Services;
use App\Repositories\AddressRepository;

class ShipService
{

    public function __construct(private AddressRepository $addressRepository)
    {}

    public function execute()
    {
        $addresses = $this->addressRepository->get();
        foreach ($addresses as $address) {
            $address->street;
            $address->city;
        }
    }
}
