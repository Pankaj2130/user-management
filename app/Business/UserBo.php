<?php

namespace App\Business;

use App\DataAccess\UserDao;
use Illuminate\Support\Facades\Hash;

class UserBo
{
    protected UserDao $userDao;

    public function __construct(UserDao $userDao)
    {
        $this->userDao = $userDao;
    }

    public function createUser(array $data)
    {
        $data['password'] = Hash::make($data['password']);
        return $this->userDao->create($data);
    }

    public function updateUser($user, array $data)
    {
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }
        return $this->userDao->update($user, $data);
    }
}
