<?php

namespace App\Repositories\User;

interface UserInterface
{

    public function all(?int $paginate = null, ?bool $status = null, ?int $role_id = null);

    public function get($id);

    public function store($request);
    public function update($request);
    public function delete($id);


    public function permissionUpdate($request);

    public function profileUpdate($request);
    public function passwordUpdate($request);

    public function passwordReset($request);

    public function signup($request);

    public function verifyToken($request, $purpose);

    public function resendToken($request);

    public function passwordResetToken($request);
    
    
    public function search();
    
    public function sendTwoFAToken($user_id);

    public function noticeUpdate($request);
    
    public function acceptPolicies($request);
}
