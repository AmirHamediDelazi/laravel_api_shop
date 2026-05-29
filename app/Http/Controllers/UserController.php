<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends ApiController
{
    public function orders(User $user)
    {
        return $this->successResponse(new UserResource($user->load('orders')));
    }

    public function transactions(User $user)
    {
        return $this->successResponse(new UserResource($user->load('transactions')));
    }
}
