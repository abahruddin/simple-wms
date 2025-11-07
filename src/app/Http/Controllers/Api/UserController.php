<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index() {
        return response()->json(User::all());
    }

    public function show($id) {
        return response()->json(User::findOrFail($id));
    }

    public function store(Request $request) {
        $data = $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:user,email', 
            'password'=>'required|min:6',
            'role'=>'required|in:admin,staff'
        ]);

        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);
        return response()->json($user,201);
    }

    public function update(Request $request, $id) {
        $user = User::findOrFail($id);
        $data = $request->validate([
            'name'=>'sometimes|required',
            'email'=>[
                'sometimes',
                'required',
                'email',
                Rule::unique('user','email')->ignore($id),
            ],
            'password'=>'sometimes|required|min:6',
            'role'=>'sometimes|required|in:admin,staff'
        ]);

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);
        return response()->json($user);
    }

    public function destroy($id) {
        User::destroy($id);
        return response()->json(['message'=>'User berhasil dihapus']);
    }

   
}
