<?php

namespace App\Services;

class UserService
{

    public function create(array $data)
    {
        try {
        } catch (\Throwable $th) {
            throw new \Exception($th->getMessage(), $th->getCode());
        }
    }
}
