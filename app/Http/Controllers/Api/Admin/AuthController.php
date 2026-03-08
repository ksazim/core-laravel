<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use DB;

class AuthController extends Controller
{
    public function login(Request $request) 
    {
        $validate = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);
        
        $user = User::where('email', $request->email)->first();
     
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Provided Credentials are Incorrect',
                'status'  => 400
            ]);
        }

        $device_name = 'mac';

        $token = $user->createToken($device_name)->plainTextToken;
     
        return response()->json([
            'token' => $token,
            'user'  => $user,
            'message' => 'Login Successfull !',
            'status'  => 200
        ]);
    }

    public function logout() 
    {
        return response()->json(Auth::user());
    }

    public function user(Request $request)
    {
        try {
            $user = User::where('id', $request->user()->id)->first();
        
            return response()->json([
                'user' => $user
            ]);
        } catch(\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Internal Server Error !',
            ]);
        }
    }

    public function changePassword(Request $request) {
        $validate = Validator::make($request->all(), [
            'old_password'            => 'required|min:8',
            'new_password'            => 'required|min:8',
            'password_confirmation'   => 'required_with:new_password|same:new_password'
        ]);

        if($validate->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validate->errors()
            ]);
        }

        $user = User::where('id', auth()->id())->first();

        if (!Hash::check($request->old_password, $user->password)) {
            return response()->json([
                'status'  => 401,
                'message' => 'Password did not match'
            ]);
        } else {
            try {
                $user = User::where('id', auth()->id())->update([
                    'password'      => Hash::make($request->new_password)
                ]);
    
                return response()->json([
                    'status'  => 200,
                    'message' => 'Password Updated successfully'
                ]);
            } catch(\Exception $e) {
                return response()->json([
                    'status'  => 500,
                    'message' => $e
                ]);
            }
        }
    }

    public function updateUser(Request $request)
    {
        try {
            $user = User::find(auth()->id()); 

            $user->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone
            ]);

            return response()->json([
                'message' => "User Info Updated successfully !",
                'status' => 200
            ]);
        } catch(\Exception $e) {
            return response()->json([
                'message' => "Internal Server Error !",
                'status' => 500
            ]);
        }
    }
}
