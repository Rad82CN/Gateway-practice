<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }
    
    public function showAll()
    {
        $this->authorize('viewAny');

        $users = User::all();

        return UserResource::collection($users);
    }

    public function showOne(User $user)
    {
        $this->authorize('view' , $user);

        return UserResource::make($user);
    }
    
    public function register(RegisterUserRequest $request)
    {
        $this->authorize('create');
        
        $validated = $request->validated();
        $user = User::create($validated);

        return UserResource::make($user);
    }

    public function update(User $user, UpdateUserRequest $request)
    {
        $this->authorize('update', $user);

        $validated = $request->validated();

        $user->update($validated);
        $user->save();

        return response()->json([
            'message' => 'User updated',
            'user' => UserResource::make($user),
        ]);
    }

    public function remove(User $user)
    {
        $this->authorize('delete', $user);
        
        if(!$user) {
            return response()->json(['error' => 'User not found', 404]);
        }
        
        $user->delete();

        return response()->json(['message' => 'User removed successfully']);
    }
}