<?php
namespace App\Http\Controllers;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserAuthController extends Controller
{
    //
    function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }
        $success['token'] = $user->createToken("MYAPP")->plainTextToken;
        $success['name'] = $user->name;
        return response()->json(['success' => true, "result" => $success]);
    }
    function signup(Request $request)
    {
        $input = $request->all();
        $input["password"] = bcrypt($input["password"]);
        $user = User::create($input);
        $success['token'] = $user->createToken("MYAPP")->plainTextToken;
        $success['name'] = $user->name;
        return response()->json(['success' => true, "result" => $success, "msg" => "User Registered successfully"]);
    }
    function logout(Request $request)
    {
        return "logout function called";
    }
}
