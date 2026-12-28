<?php

namespace App\Contracts\Repositories;

use Illuminate\Database\Eloquent\Collection;

interface RfqRepositoryInterface extends RepositoryInterface
{
    public function getQuotations(int|string $rfqId): Collection;
}
