<?php

namespace App\Http\Controllers;

use App\Events\UserUpdated;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Resources\UserResource;
use App\Http\Requests\Users\StoreRequest;
use App\Http\Requests\Users\UpdateRequest;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::search($request)->paginate(10);

        return inertia('User/Index', [
            'users' => UserResource::collection($users),
            'search' => request('search') ?? ''
        ]);
    }

    public function create()
    {
        return inertia('User/Create');
    }

    public function store(StoreRequest $request, User $user)
    {
        $user->fill($request->validated());
        $user->save();

        $user->addresses()->createMany($request->addresses);

        return redirect()->route('users.index');
    }

    public function show(User $user)
    {
        $user->load('addresses');

        return inertia('User/Show', [
            'user' => UserResource::make($user)
        ]);
    }

    public function edit(User $user)
    {
        $user->load('addresses');

        return inertia('User/Edit', [
            'user' => UserResource::make($user)
        ]);
    }

    public function update(UpdateRequest $request, User $user)
    {
        $user->fill($request->validated());
        $user->save();

        $user->addresses()->syncMany($request->addresses);

        broadcast(new UserUpdated($user->fresh('addresses')));

        return redirect()->route('users.index');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->back();
    }
}
