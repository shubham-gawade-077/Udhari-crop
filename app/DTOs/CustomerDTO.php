<?php

namespace App\DTOs;

class CustomerDTO
{
    public function __construct(
        public readonly string $customer_type,
        public readonly string $category,
        public readonly string $contact_person = '[]',
        public readonly ?string $house_no,
        public readonly ?string $street,
        public readonly ?string $area,
        public readonly ?string $city,
        public readonly ?string $pincode,
        public readonly ?string $state,
        public readonly ?string $country,
        public readonly ?string $gst_number,
        public readonly ?string $pan_number,
        public readonly ?string $business_type,
        public readonly string $alternate_mobiles = '[]',
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            customer_type: $data['customer_type'],
            category: $data['category'],
            contact_person: isset($data['contact_persons']) ? json_encode($data['contact_persons']) : '[]',
            house_no: $data['house_no'] ?? null,
            street: $data['street'] ?? null,
            area: $data['area'] ?? null,
            city: $data['city'] ?? null,
            pincode: $data['pincode'] ?? null,
            state: $data['state'] ?? null,
            country: $data['country'] ?? null,
            gst_number: $data['gst_number'] ?? null,
            pan_number: $data['pan_number'] ?? null,
            business_type: $data['business_type'] ?? null,
            alternate_mobiles: isset($data['contact_numbers']) ? json_encode($data['contact_numbers']) : '[]',
        );
    }

    public function toArray(): array
    {
        return [
            'customer_type' => $this->customer_type,
            'category' => $this->category,
            'contact_person' => $this->contact_person,
            'house_no' => $this->house_no,
            'street' => $this->street,
            'area' => $this->area,
            'city' => $this->city,
            'pincode' => $this->pincode,
            'state' => $this->state,
            'country' => $this->country,
            'gst_number' => $this->gst_number,
            'pan_number' => $this->pan_number,
            'business_type' => $this->business_type,
            'alternate_mobiles' => $this->alternate_mobiles,
        ];
    }
}
