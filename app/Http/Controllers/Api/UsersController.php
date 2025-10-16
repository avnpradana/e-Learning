<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserStoreRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Http\Resources\UserResource;
use App\Models\Users;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UsersController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) ($request->input('per_page', 15));
        $search  = $request->input('search');

        $query = Users::query();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Optional sorting
        $sortBy = $request->input('sort_by', 'created_at');
        $sortDir = $request->input('sort_dir', 'desc');
        if (in_array($sortBy, ['name','email','role','created_at','updated_at']) &&
            in_array(strtolower($sortDir), ['asc','desc'])) {
            $query->orderBy($sortBy, $sortDir);
        }

        $users = $query->paginate($perPage);

        return UserResource::collection($users)
            ->additional([
                'status' => 'success',
                'message' => 'Users fetched successfully',
            ]);
    }

    public function show($id)
    {
        $user = Users::findOrFail($id);
        return (new UserResource($user))
            ->additional([
                'status' => 'success',
                'message' => 'User fetched successfully',
            ]);
    }

    public function store(UserStoreRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $data['password'] = bcrypt($data['password']);

        $user = Users::create($data);

        return (new UserResource($user))
            ->additional([
                'status' => 'success',
                'message' => 'User created successfully',
            ])
            ->response()
            ->setStatusCode(201);
    }

    public function update(UserUpdateRequest $request, $id)
    {
        $user = Users::findOrFail($id);
        $data = $request->validated();

        // handle avatar
        if ($request->hasFile('avatar')) {
            // hapus avatar lama jika ada
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        // password opsional
        if (!empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return (new UserResource($user->fresh()))
            ->additional([
                'status' => 'success',
                'message' => 'User updated successfully',
            ]);
    }

    public function destroy($id)
    {
        $user = Users::findOrFail($id);
        // hapus avatar file jika ada
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }
        $user->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'User deleted successfully',
        ], 200);
    }
}
