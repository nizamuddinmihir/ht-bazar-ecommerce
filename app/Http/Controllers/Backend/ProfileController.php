<?php

namespace App\Http\Controllers\Backend;

use App\Enums\FixedRole;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Repositories\User\UserInterface;
use App\Http\Requests\Profile\UpdateRequest;
use App\Http\Requests\Profile\PasswordUpdateRequest;

class ProfileController extends Controller
{
    protected $repo;

    public function __construct(UserInterface $repo)
    {
        $this->repo = $repo;
    }

    public function profile()
    {

        if (auth()->user()->role->slug == FixedRole::Customer->value || auth()->user()->role->slug == FixedRole::Reseller->value) {

            return redirect()->route('dashboard')->with('success', 'Welcome');
        }

        $user = auth()->user();
        return view('backend.profile.profile', compact('user'));
    }

    public function profileEdit()
    {

        if (auth()->user()->role->slug == FixedRole::Customer->value || auth()->user()->role->slug == FixedRole::Reseller->value) {

            return redirect()->route('dashboard')->with('danger', 'Sorry Your Profile is not Edited');
        }

        $user = auth()->user();
        return view('backend.profile.profile-update', compact('user'));
    }

    public function passwordEdit()
    {

        if (auth()->user()->role->slug == FixedRole::Customer->value || auth()->user()->role->slug == FixedRole::Reseller->value) {

            return view('customer.change-password');
        }

        $user = auth()->user();
        return view('backend.profile.password-update', compact('user'));
    }

    public function profileUpdate(UpdateRequest $request)
    {
        $result = $this->repo->profileUpdate($request);

        if ($result['status']) {
            return redirect()->route('profile')->with('success', $result['message']);
        }
        return  redirect()->route('profile.update')->with('danger', $result['message'])->withInput();
    }

    public function passwordUpdate(PasswordUpdateRequest $request)
    {
        $result = $this->repo->passwordUpdate($request);
        if ($result['status']) {

            if (auth()->user()->role->slug == FixedRole::Customer->value || auth()->user()->role->slug == FixedRole::Reseller->value) {
                return redirect()->route('dashboard')->with('success', $result['message']);

            } 
            return redirect()->route('profile')->with('success', $result['message']);
        }
        return redirect()->back()->withInput()->with('danger', $result['message']);
    }
}
