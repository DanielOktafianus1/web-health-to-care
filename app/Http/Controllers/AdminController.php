<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Mail\UserConfirmedMail;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;


class AdminController extends Controller
{
    public function userApproved($id)
    {
        $user = User::findOrFail($id);

        $userConfirmed = $user->update([
            'isActive' => 1,
        ]);

        if ($userConfirmed) {
            if ($userConfirmed) {
                Mail::to($user->email)->send(new UserConfirmedMail($user));
            }
        }

        return back()->with('success', 'User has been confirmed and email sent.');
    }
}
