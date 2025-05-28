<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\CreateUserRequest;
use App\Http\Requests\Auth\SearchUserRequest;
use App\Http\Requests\Auth\UpdateUserRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(SearchUserRequest $request)
    {
        $params = $request->validated();

        $data = User::query()
            ->when(Arr::get($params, 'search_word'), function (Builder $query, $word) {
                $query->where(fn ($q) =>
                    $q->where('name', 'like', "%{$word}%")
                        ->orWhere('account', 'like', "%{$word}%")
                        ->orWhere('title', 'like', "%{$word}%")
                );
            })
            ->when(Arr::get($params, 'role_uuid'), function (Builder $query, $uuid) {
                $query->whereHas('role', fn (Builder $query) => $query->where('uuid', $uuid));
            })
            ->when(Arr::has($params, 'enabled'), function (Builder $query) use ($params) {
                $query->where('enabled', Arr::get($params, 'enabled'));
            })
            ->get();

        return $this->responseSuccess($data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateUserRequest $request)
    {
        $data = $request->validated();

        $user = User::query()->create($data);

        return $this->responseSuccess($user);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->validated();

        $user->update($data);

        return $this->responseUpdated($user->toArray());
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return $this->responseSuccess($user);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();

        return $this->responseDeleted();
    }
}
