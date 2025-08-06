<?php
 namespace App\Services;
use App\Repositories\PhoneNumberRepository;

 class PhoneNumberService
{
    public function __construct(protected PhoneNumberRepository $repo) {}

    public function getFiltered(array $filters)
    {
        return $this->repo->filter($filters);
    }
}

