<?php

namespace App\Contracts\Repositories;

interface ShopGoogleInfoRepositoryInterface extends RepositoryInterface
{
    /**
     * @param array $params
     * @param array $data
     * @return mixed
     */
    public function updateOrCreate(array $params, array $data): mixed;
}
