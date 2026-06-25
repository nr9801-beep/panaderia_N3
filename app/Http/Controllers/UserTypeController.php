<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserTypeRequest;
use App\Http\Requests\UpdateUserTypeRequest;
use App\Models\UserType;

class UserTypeController extends Controller
{
    public function index()
    {
        $userTypes = UserType::all();

        return view(
            'user_types.index',
            compact('userTypes')
        );
    }

    public function create()
    {
        $userType = new UserType();

        return view(
            'user_types.create',
            compact('userType')
        );
    }

    public function store(StoreUserTypeRequest $request)
    {
        UserType::create($request->validated());

        return redirect()
            ->route('user-types.index')
            ->with('success', 'Tipo de usuario registrado exitosamente.');
    }

    public function show(string $id)
    {
        $userType = UserType::findOrFail($id);

        return view(
            'user_types.show',
            compact('userType')
        );
    }

    public function edit(string $id)
    {
        $userType = UserType::findOrFail($id);

        return view(
            'user_types.edit',
            compact('userType')
        );
    }

    public function update(UpdateUserTypeRequest $request, string $id)
    {
        $userType = UserType::findOrFail($id);

        $userType->update($request->validated());

        return redirect()
            ->route('user-types.index')
            ->with('success', 'Tipo de usuario actualizado.');
    }

    public function destroy(string $id)
    {
        $userType = UserType::findOrFail($id);

        $userType->delete();

        return redirect()
            ->route('user-types.index')
            ->with('success', 'Tipo de usuario eliminado correctamente.');
    }
}

//?vercion anterior

// namespace App\Http\Controllers;

// use App\Http\Requests\StoreUserTypeRequest;
// use App\Http\Requests\UpdateUserTypeRequest;
// use Illuminate\Http\Request;
// use App\Models\UserType;

// class UserTypeController extends Controller
// {
//     public function index() {
//         $userType = UserType::all();
//         return view('user_type.index', compact('userType'));
//     }

//     public function create() {
//         $userType = new UserType();
//         return view('user_type.create', compact('userType'));
//     }

//     public function store(StoreUserTypeRequest $request) {
//         UserType::create($request->validated());
//         return redirect()->route('user_type.index')->with('success',' el tipo de usuario se registrado exitosamente.');
//     }

//     public function show(string $id) {
//         $userType = UserType::findOrFail($id);
//         return view('user_type.show', compact('userType'));
//     }

//     public function edit(string $id) {
//         $userType = UserType::findOrFail($id);
//         return view('user_type.edit', compact('userType'));
//     }

//     public function update(UpdateUserTypeRequest $request, string $id) {
//         $userType = UserType::findOrFail($id);
//         $userType->update($request->validated());
//         return redirect()->route('user_type.index')->with('success','el tipo de usuario se actualizado.');
//     }

//     public function destroy(string $id) {
//         $userType = UserType::findOrFail($id);
//         $userType->delete();
//         return redirect()->route('user_type.index')->with('success','el tipo de susuario se  eliminado correctamente.');
//     }
// }
