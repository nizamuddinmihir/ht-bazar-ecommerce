<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Repositories\Cart\CartInterface;
use App\Repositories\User\UserInterface;
use App\Http\Requests\User\SignupRequest;
use App\Http\Requests\User\TokenVerificationRequest;

class RegisterController extends Controller
{
    private  $userRepo, $cartRepo;

    public function __construct(UserInterface $userRepo, CartInterface $cartRepo)
    {
        $this->userRepo = $userRepo;
        $this->cartRepo = $cartRepo;
    }

    public function signupForm()
    {
        return view('auth.customer.signup');
    }

    public function signup(SignupRequest $request)
    {
        $result = $this->userRepo->signup($request);

        if ($result['status']) {
            return redirect()->route('signup.tokenForm')->with('success', $result['message']);;
        }
        return back()->with('danger', $result['message'])->withInput();
    }

    public function tokenForm()
    {
        $user = $this->userRepo->get(session('user_id'));
        if ($user->email_verified_at == null) {
            return view('auth.register.register_token_form');
        }
        return redirect('/');
    }

    public function verifyToken(TokenVerificationRequest $request)
    {
        $result =  $this->userRepo->verifyToken($request, 'signup');

        if ($result['status']) {
            $sessionId =  session()->getId();
            if (auth()->attempt(['email' => session()->pull('email'), 'password' => session()->pull('password')])) {
                $this->cartRepo->guestCartToUserCart($sessionId);   // guest cart added
                return redirect('/');
            }

            if ($result['data']['role_id'] == 2) {
                return redirect()->route('customerloginForm');
            } else {
                return redirect()->route('login');
            }
        }

        return redirect()->back()->with('danger', $result['message']);
    }
}
