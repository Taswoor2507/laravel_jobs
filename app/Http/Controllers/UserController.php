<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Jobs\SendWelcomeEmail;
use Illuminate\Support\Facades\DB;
class UserController extends Controller
{
    public function register(Request $request)
{
    DB::transaction(function () use ($request) {

        // 1️⃣ User create
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        // 2️⃣ Dispatch email job AFTER commit
        SendWelcomeEmail::dispatch($user)
            ->afterCommit();
    });

    return redirect('/dashboard')->with('success', 'User registered successfully! Welcome email sent.');
}
}
