<?php
namespace app\Repositories;
use App\Models\PhoneNumber;

class PhoneNumberRepository
{
    public function filter(array $filters)
    {
        return PhoneNumber::when($filters['country'] ?? null, function ($query, $country) {
                $query->where('country', $country);
            })
            ->when($filters['state'] ?? null, function ($query, $state) {
                $query->where('state', $state);
            })
            ->paginate(5);
    }
}
