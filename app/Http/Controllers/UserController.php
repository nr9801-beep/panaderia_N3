<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Employee;
use App\Models\UserType;
use Illuminate\Support\Facades\Hash;

use Illuminate\Foundation\Auth\User as AuthUser;

class UserController extends Controller
{
        public function index() {
        $users = User::with('employee,userType')->get();
        return view('users.index', compact('users'));
    }

    public function create() {
        $users = new User();
        $employees = Employee::all();
        $userTypes = UserType::all();
        return view('Users.create', compact('users','employees','userTypes'));
    }

    public function store(StoreUserRequest $request) {
        // UserRequest::create($request->validated());
        // return redirect()->route('Users.index')->with('success', 'usuario registrado exitosamente.');
        $data = $request->validated();
        if ($request->hasFile('Profile_image')) {
            $data['Profile_image'] = $request->file('Profile_imagen')->store('user', 'public');

        }
        $data ['password'] = Hash::make($data['password']);
        User::create($data);

        return redirect()->route('users.index')->with('success','usuario registrado exitosamente.');
    }

    public function show(string $id) {
        $user = User::with('employee,userType')->findOrFail($id);
        return view('Users.show', compact('user'));
    }

    public function edit(string $id) {
        $users =  User::findOrFail( $id );
        $employees = Employee::all();
        $userTypes = UserType::all();
        return view('Users.edit', compact('users','employees','userTypes'));
    }

    public function update(UpdateUserRequest $request, User $user) {
        // $user = User::findOrFail( $id );
        // $user->update($request->validated());
        // return redirect()->route('Users.index')->with('success','usuario actualizado correctamente.');
        $data = $request->validated();
        if ($request->hasFile('profile_image')) {
            if ($user->profile_image) {
                Storage::disk('')->delete($user->profile_image);
            }

            $data ['profile_image'] = $request->file('profile_image')->store('user', 'public');
        }

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset ($data['password']);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success','usuario actualizado corretamente');
    }

    public function destroy(User $id) {
        $user = User::findOrFail($id);
        // $user->delete();
        // return redirect()->route('Users.index')->with('success',' usuario eliminado correctamente.');
        if ($user->profile_image) {
            Storage::disk('public')->delete($user->profile_image);

        }

        $user->delete();
        return redirect()->route('users.index')->with('success','usuario eliminado correctamentes');
    }
}
