<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\AuthResouurce;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request) {
        $r = $request->validate([
            'name'      => 'required|string',
            'email'     => 'required|string|email|unique:users',
            'password'  => 'required|string',
            'age'       => 'required|integer',
            'address'   => 'required|string',
        ]);
        if ($r) {
            $user = new User();
            $user->name     = $request->name;
            $user->email    = $request->email;
            $user->password = Hash::make($request->password);
            $user->age      = $request->age;
            $user->address  = $request->address;
            $user->save();

            return response()->json([
                'response_code' => 201,
                    'status'        => 'success',
                    'message'       => 'Successfully registered',
            ], 201);
        } else {
            return response()->json([
                'status'        => 'error',
                'message'       => 'registertion failed',
            ], 422);
        }
    }

    public function login(Request $request) {

        $request->validate([
            'email'     => 'required|email',
            'password'  => 'required|string',
        ]);

        $user =  User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            $token = $user->createToken('token_name')->plainTextToken;
            $userInfo = [
                "name" => $user->name,
                "email" => $user->email,
                "address" => $user->address,
                "age" => $user->age,
                "created" => $user->created_at->format('Y M d')
            ];
            return response()->json([
                    'user'        => $userInfo,
                    'token'       => $token,
            ], 200);
        } else {
            return response()->json([
                'status'        => 'error',
                'message'       => 'logged in failed',
            ], 422);
        }
    }

    public function restPassword(Request $request) {
        $request->validate([
            'email'     => 'required|email',
            'password'  => 'required|string',
        ]);

        $user =  User::where('email', $request->email)->first();

        if ($user) {
            $user->update($request->only('password'));
            return new AuthResouurce($user);
        } else {
            return response()->json([
                'message'       => 'This User Is Not Found',
            ], 404);
        }
    }

    public function home(){
        if (Auth::check()) {
            return response()->json([
                'message'       => 'Welcome, this is a protected page that needs an Access Token so that you can view it',
            ], 200);
        } else {
            return response()->json([
                'message'       => 'Unauthorized',
            ], 401);
        }
    }

    public function profile() {
        $user = Auth::user();
        return new AuthResouurce($user);
    }

    public function about() {
        return response()->json([
            'message' => 'This about page',
        ], 200);
    }

    public function logOut(Request $request) {
        $user = $request->user();

        if ($user) {
            $user->tokens()->delete();

            return response()->json([
                'response_code' => 200,
                'status'        => 'success',
                'message'       => 'Successfully logged out',
            ]);
        }

        return response()->json([
            'response_code' => 401,
            'status'        => 'error',
            'message'       => 'User not authenticated',
        ], 401);
    }
}

// namespace App\Http\Controllers\API;

// use App\Http\Controllers\Controller;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Hash;
// use Illuminate\Support\Facades\Log;
// use Illuminate\Validation\ValidationException;
// use App\Models\User;

// class AuthenticationController extends Controller
// {
//     /**
//      * Register a new account.
//      */
//     public function register(Request $request)
//     {
//         try {
//             $validated = $request->validate([
//                 'name'     => 'required|string|min:4',
//                 'email'    => 'required|string|email|max:255|unique:users',
//                 'password' => 'required|string|min:8',
//             ]);

//             $user = User::create([
//                 'name'     => $validated['name'],
//                 'email'    => $validated['email'],
//                 'password' => Hash::make($validated['password']),
//             ]);

//             return response()->json([
//                 'response_code' => 201,
//                 'status'        => 'success',
//                 'message'       => 'Successfully registered',
//             ], 201);
//         } catch (ValidationException $e) {
//             return response()->json([
//                 'response_code' => 422,
//                 'status'        => 'error',
//                 'message'       => 'Validation failed',
//                 'errors'        => $e->errors(),
//             ], 422);
//         } catch (\Exception $e) {
//             Log::error('Registration Error: ' . $e->getMessage());

//             return response()->json([
//                 'response_code' => 500,
//                 'status'        => 'error',
//                 'message'       => 'Registration failed',
//             ], 500);
//         }
//     }

//     /**
//      * Login and return auth token.
//      */
//     public function login(Request $request)
//     {
//         try {
//             $credentials = $request->validate([
//                 'email'    => 'required|email',
//                 'password' => 'required|string',
//             ]);

//             if (!Auth::attempt($credentials)) {
//                 return response()->json([
//                     'response_code' => 401,
//                     'status'        => 'error',
//                     'message'       => 'Unauthorized',
//                 ], 401);
//             }

//             $user = Auth::user();
//             $token = $user->createToken('authToken')->plainTextToken;

//             return response()->json([
//                 'response_code' => 200,
//                 'status'        => 'success',
//                 'message'       => 'Login successful',
//                 'user_info'     => [
//                     'id'    => $user->id,
//                     'name'  => $user->name,
//                     'email' => $user->email,
//                 ],
//                 'token'       => $token,
//                 'token_type'  => 'Bearer',
//             ]);
//         } catch (ValidationException $e) {
//             return response()->json([
//                 'response_code' => 422,
//                 'status'        => 'error',
//                 'message'       => 'Validation failed',
//                 'errors'        => $e->errors(),
//             ], 422);
//         } catch (\Exception $e) {
//             Log::error('Login Error: ' . $e->getMessage());

//             return response()->json([
//                 'response_code' => 500,
//                 'status'        => 'error',
//                 'message'       => 'Login failed',
//             ], 500);
//         }
//     }

//     /**
//      * Get list of users (paginated) — protected route.
//      */
//     public function userInfo()
//     {
//         try {
//             $users = User::latest()->paginate(10);

//             return response()->json([
//                 'response_code'  => 200,
//                 'status'         => 'success',
//                 'message'        => 'Fetched user list successfully',
//                 'data_user_list' => $users,
//             ]);
//         } catch (\Exception $e) {
//             Log::error('User List Error: ' . $e->getMessage());

//             return response()->json([
//                 'response_code' => 500,
//                 'status'        => 'error',
//                 'message'       => 'Failed to fetch user list',
//             ], 500);
//         }
//     }

//     /**
//      * Logout user and revoke tokens — protected route.
//      */
//     public function logOut(Request $request)
//     {
//         try {
//             $user = $request->user();

//             if ($user) {
//                 $user->tokens()->delete();

//                 return response()->json([
//                     'response_code' => 200,
//                     'status'        => 'success',
//                     'message'       => 'Successfully logged out',
//                 ]);
//             }

//             return response()->json([
//                 'response_code' => 401,
//                 'status'        => 'error',
//                 'message'       => 'User not authenticated',
//             ], 401);
//         } catch (\Exception $e) {
//             Log::error('Logout Error: ' . $e->getMessage());

//             return response()->json([
//                 'response_code' => 500,
//                 'status'        => 'error',
//                 'message'       => 'An error occurred during logout',
//             ], 500);
//         }
//     }
// }
