<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Resources\V2\UserResource;

class UserController extends Controller
{
    public function index()
    {
        $users = User::get(['name', 'email', 'id']);
        return UserResource::collection($users);
    }
}

