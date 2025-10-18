<?php

namespace App\Http\Controllers\Api\V3;

use App\Http\Controllers\Controller;
use App\Http\Resources\V2\UserResource;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::get(['name', 'email','created_at']);
        return UserResource::collection($users);
    }
}

