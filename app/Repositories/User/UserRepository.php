<?php

namespace App\Repositories\User;

use Carbon\Carbon;
use App\Models\Role;
use App\Models\User;
use App\Enums\Status;
use App\Enums\AppEvent;
use App\Enums\ImageSize;
use App\Enums\UserStatus;
use App\Services\MailService;
use App\Services\AlphaSMSService;
use App\Services\WhatsAppService;
use App\Traits\ReturnFormatTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Repositories\User\UserInterface; 
use App\Repositories\Upload\UploadInterface;

class UserRepository implements UserInterface
{
    use ReturnFormatTrait;

    protected $model, $upload, $mailService, $alphaSMSService, $whatsappService;

    public function __construct(User $model, UploadInterface $upload, MailService $mailService, AlphaSMSService $alphaSMSService, WhatsAppService $whatsappService)
    {
        $this->model            = $model;
        $this->upload           = $upload;
        $this->mailService      = $mailService;
        $this->alphaSMSService  = $alphaSMSService;
        $this->whatsappService  = $whatsappService;
    }

    public function all(?int $paginate = null, ?bool $status = null, ?int $role_id = null)
    {
        $query = $this->model::query()->with('role', 'image', 'nid');

        if ($status !== null) $query->where('status', $status);
        if ($role_id !== null) $query->where('role_id', $role_id);

        $query->latest('updated_at');

        $query->with('image');

        if ($paginate !== null) {
            return  $query->paginate($paginate);
        }

        return $query->get();
    }



    public function get($id)
    {
        return $this->model->findOrFail($id);
    }

    public function store($request)
    {
        try {
            $user                       = new User();
            $user->name                 = $request->name;
            $user->email                = $request->email;
            $user->password             = $request->password != '' ? Hash::make($request->password) : Hash::make('123456');
            $user->phone                = $request->phone;
            $user->nid_number           = $request->nid_number;
            $user->nid                  = $this->upload->uploadImage($request->image, 'users', [ImageSize::IMAGE_65x65, ImageSize::IMAGE_371x250]);
            $user->image_id             = $this->upload->uploadImage($request->image, 'users', [ImageSize::IMAGE_65x65, ImageSize::IMAGE_371x250]);
            $user->address              = $request->address;

            $user->gender               =  $request->gender;
            $user->date_of_birth        =  Carbon::parse($request->date_of_birth)->format('Y-m-d');
            $user->about                =  $request->about;

            $user->role_id              = $request->role;
            $user->permissions          = Role::find($user->role_id)->permissions;
            $user->status               = $request->status;
            $user->email_verified_at    = now();

            $user->save();

            return $this->responseWithSuccess(___('alert.successfully_added'), []);
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'), []);
        }
    }

    public function update($request)
    {
        try {
            $user                           = $this->model::find($request->id);
            $user->name                     = $request->name;
            $user->email                    = $request->email;

            if ($request->password != "") {
                $user->password                 = Hash::make($request->password);
            }


            $user->phone                    = $request->phone;

            $user->date_of_birth            =  Carbon::parse($request->date_of_birth)->format('Y-m-d');
            $user->gender                   =  $request->gender;

            $user->nid_number               = $request->nid_number;
            $user->nid                      = $this->upload->uploadImage($request->image, 'users', [ImageSize::IMAGE_65x65, ImageSize::IMAGE_371x250], $user->nid);
            $user->image_id                 = $this->upload->uploadImage($request->image, 'users', [ImageSize::IMAGE_65x65, ImageSize::IMAGE_371x250], $user->image_id);

            $user->address                  = $request->address;
            $user->about                    =  $request->about;

            $user->role_id                  = $request->role;
            $user->permissions              = Role::find($user->role_id)->permissions;
            $previous_status                = $user->status;
            $user->status                   = $request->status;
            $user->suspended_reason         = $request->suspended_reason;

            if ($user->status == UserStatus::ACTIVE) {
                $user->email_verified_at    = now();
                $user->token                = null;
            }

            $user->save();

            if ($previous_status != UserStatus::SUSPENDED && $request->status == UserStatus::SUSPENDED->value) {
                $reason             = $request->suspended_reason;
                $data['user']       = $user;
                $data['order']      = '';
                $data['subject']    = "Your Subscriptions BD Account is Suspended.";
                $data['image']      = asset("uploads/email-images/cancelled.jpg");
                $data['message']    = "Hello, Your Subscriptions BD Account is Suspended due to $reason";

                // send mail
                $this->mailService->sendMail($data);
            }


            return $this->responseWithSuccess(___('alert.successfully_updated'), []);
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'), []);
        }
    }


    public function delete($id)
    {
        try {
            $item  = $this->model::findOrFail($id);

            $this->upload->deleteImage($item->image_id, 'delete');

            $item->delete();

            return $this->responseWithSuccess(___('alert.successfully_deleted'), []);
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'), []);
        }
    }


    public function permissionUpdate($request)
    {
        try {
            $user = $this->model::find($request->id);
            if ($request->permissions !== null) {
                $user->permissions = $request->permissions;
            } else {
                $user->permissions = [];
            }
            $user->save();

            return $this->responseWithSuccess(___('alert.successfully_updated'), []);
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'), []);
        }
    }

    public function profileUpdate($request)
    {
        try {
            $user                   = $this->model::find(auth()->user()->id);
            $user->name             = $request->name;
            $user->date_of_birth    =  Carbon::parse($request->date_of_birth)->format('Y-m-d');
            $user->gender           = $request->gender;
            $user->image_id         = $this->upload->uploadImage($request->image, 'users', [ImageSize::IMAGE_65x65, ImageSize::IMAGE_371x250], $user->image_id);
            $user->address          = $request->address;
            $user->about            = $request->about;
            $user->save();
            return $this->responseWithSuccess(___('alert.successfully_updated'), []);
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'), []);
        }
    }

    public function passwordUpdate($request)
    {
        try {
            $user   = $this->model::find(auth()->user()->id);
            if (Hash::check($request->old_password, $user->password)) {
                $user->password = Hash::make($request->new_password);
                $user->save();
                return $this->responseWithSuccess(___('alert.password_updated'), []);
            }
            return $this->responseWithError(___('alert.old_password_not_match'), []);
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'), []);
        }
    }

    public function passwordReset($request)
    {
        try {
            $user   = $this->model::find($request->user_id);

            if ($user != null && session()->has('token') && session('token') == $request->token) {
                $user->password = Hash::make($request->new_password);
                $user->save();
                return $this->responseWithSuccess(___('alert.password_updated'), []);
            }

            $data['role_id'] = $user->role_id;

            return $this->responseWithError(___('alert.something_went_wrong'), $data);
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'), []);
        }
    }

    public function signup($request)
    {
        // dd($request->all());
        // $phoneWithCountryCode = '+' . $request->country_code . $request->phone;

        try {
            DB::beginTransaction();

            $ip_check = $this->model::where('sign_up_ip', getUserIP())->where('email_verified_at', null)->get();

            if ($ip_check->count() >= 200) {
                return $this->responseWithError(___('alert.too_many_request'), []);
            }

            $user = $this->model::where('email', $request->email)->where('email_verified_at', null)->first();

            if (!$user) {
                $user                   = $this->model;
            }

            $user->name             = $request->name;
            $user->email            = $request->email;
            $user->password         = Hash::make($request->password);
            $user->phone            = $request->phone; // country code already merged in request 
            // $user->phone            = $phoneWithCountryCode;
            // $user->date_of_birth = Carbon::parse($request->date_of_birth)->format('Y-m-d');
            // $user->gender           = $request->gender;

            $user->role_id          = 2;
            $user->permissions      = Role::find($user->role_id)->permissions;

            $user->status           = Status::INACTIVE->value;
            $user->token            = random_int(100000, 999999);


            $user->sign_up_ip       = getUserIP();

            $user->save();

            session(['user_id' => $user->id, 'email' => $user->email, 'password' => $request->password,]);

            $event          = AppEvent::USER_SIGNED_UP;

            // SMS (only if BD)
            if (isBD($user->phone)) {
                $this->alphaSMSService->sendSMS($user->phone, "Your Subscriptions BD OTP is {$user->token}. OTP will expire in 2 minutes.", event: $event);
            }

            // WhatsApp (only if not BD)
            if (!isBD($user->phone)) {
                $this->whatsappService->sendMessage(
                    to: $user->phone,
                    templateName: 'sbd_otp',
                    parameters: [['type' => 'text', 'text' => $user->token]],
                    btnParams: [['type' => 'text', 'text' => $user->token]],
                    event: $event
                );
            }

            $emailData = [
                'order'   => '',
                'user'    => $user,
                'subject' => "Welcome To SUBSCRIPTIONS BD",
                'image'   => asset("uploads/email-images/registration-otp.jpg"),
                'message' => "Use the OTP to Register Subscriptions BD. Your Subscriptions BD OTP is {$user->token}. OTP will expire in 2 minutes.",
            ];

            $this->mailService->sendMail($emailData, event: $event); // Email (always, if open)

            DB::commit();
            return $this->responseWithSuccess(___('alert.registration_successful'), []);
        } catch (\Throwable $th) {
            DB::rollBack();
            return $this->responseWithError(___('alert.something_went_wrong'), []);
        }
    }

    public function verifyToken($request, $purpose)
    {
        try {
            $user     = User::where('id', $request->user_id)->where('token', $request->token)->first();
            if ($user == null) {
                return $this->responseWithError(___('alert.something_went_wrong'), []);
            }

            $user->email_verified_at    = now();
            $user->token                = null;
            $user->status               = Status::ACTIVE;
            $user->save();

            $data['role_id'] = $user->role_id;

            if ($purpose == 'signup') {

                $data['order']   = '';
                $data['user']    = $user;
                $data['subject'] = "Welcome To SUBSCRIPTIONS BD";
                $data['image']   = asset("uploads/email-images/registration-success.jpg");
                $data['message'] = "Dear Customer, Welcome on Board. We are delighted to have you and ready to serve. Get awesome products with good pricing.";

                // email send
                $this->mailService->sendMail($data);
            }


            return $this->responseWithSuccess(___('alert.verified'), $data);
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'), []);
        }
    }

    public function resendToken($request)
    {
        try {
            $user           = $this->get($request->user_id);
            $user->token    = random_int(100000, 999999);
            $user->save();

            $event      = $request->filled('event') ? AppEvent::from($request->event) : AppEvent::SEND_TWO_FA_TOKEN; // Parse and validate event from request

            $message    = "Your Subscriptions BD OTP is {$user->token}. OTP will expired in 2 Minutes";

            $isBD       = isBD($user->phone);

            if ($isBD) $this->alphaSMSService->sendSMS($user->phone, $message, event: $event);

            if (!$isBD) {
                $this->whatsappService->sendMessage(
                    to: $user->phone,
                    templateName: 'sbd_otp',
                    parameters: [['type' => 'text', 'text' => $user->token]],
                    btnParams: [['type' => 'text', 'text' => $user->token]],
                    event: $event
                );
            }

            $emailData = [
                'order'   => '',
                'user'    => $user,
                'subject' => "Subscriptions BD Token",
                'message' => $message,
                'image'   => asset("uploads/email-images/registration-otp.jpg"),
            ];

            $this->mailService->sendMail($emailData, event: $event);

            return $this->responseWithSuccess(___('alert.otp_has_been_sent_again'), []);
        } catch (\Exception $e) {
            return $this->responseWithError(___('alert.something_went_wrong'), []);
        }
    }

    public function passwordResetToken($request)
    {
        try {
            $user           = $this->model::where('email', $request->email)->first();
            $user->token    = random_int(100000, 999999);
            $user->save();

            session(['user_id' => $user->id, 'email' => $user->email]);

            $event      = AppEvent::PASSWORD_RESET;
            $message    = "Your Subscriptions BD OTP is {$user->token}. OTP will expired in 2 Minutes";
            $isBD       = isBD($user->phone);

            if ($isBD) $this->alphaSMSService->sendSMS($user->phone, $message, event: $event);

            if (!$isBD) {
                $this->whatsappService->sendMessage(
                    to: $user->phone,
                    templateName: 'sbd_otp',
                    parameters: [['type' => 'text', 'text' => $user->token]],
                    btnParams: [['type' => 'text', 'text' => $user->token]],
                    event: $event
                );
            }

            $emailData = [
                'order'   => '',
                'user'    => $user,
                'subject' => "Subscriptions BD Password Reset Token",
                'message' => "Hi there. Your Subscriptions BD OTP is $user->token. Please Use OTP to Reset the password. Remember, Always use a strong password,",
                'image'   => asset("uploads/email-images/registration-otp.jpg"),
            ];

            $this->mailService->sendMail($emailData, event: $event);

            return $this->responseWithSuccess(___('alert.otp_mail_send'), []);
        } catch (\Exception $e) {
            return $this->responseWithError(___('alert.something_went_wrong'), []);
        }
    }

    public function search()
    {
        $query = $this->model::query();
        $query->where('status', Status::ACTIVE);

        if (request()->hasAny(['role_id', 'role'])) {
            $query->where(function ($query) {
                $query->where('role_id', request('role_id'));
                $query->orWhereHas('role',  fn($q) => $q->where('slug', request('role')));
            });
        }

        if (request('search')) {
            $query->where(function ($query) {
                $term = request('search');
                $query->where('name', 'like', '%' . $term . '%');
                $query->orWhere('email', 'like', '%' . $term . '%');
                $query->orWhere('phone', 'like', '%' . $term . '%');
            });
        }

        $query->orderBy('name', 'asc');
        $query->select(['id', 'name', 'email', 'phone']);

        $isSelect2  = request('select2') !== null;
        $perPage    = request('paginate', settings('paginate_value'));

        $users      = $isSelect2 ? $query->take($perPage)->get() : $query->paginate($perPage);

        if ($users->isEmpty()) {
            return $this->responseWithError(message: ___('alert.no_user_found'), status_code: 404);
        }

        if ($isSelect2) {
            $users = $users->map(fn($user) => ['id' => $user->id, 'text' => $user->name]);
        }

        return $this->responseWithSuccess(data: $users);
    }


    public function sendTwoFAToken($user_id)
    {
        try {
            $user           = $this->model::find($user_id);
            $user->token    = random_int(100000, 999999);
            $user->save();

            $event          = AppEvent::SEND_TWO_FA_TOKEN;

            if (isBD($user->phone)) {
                $this->alphaSMSService->sendSMS($user->phone, "Your Subscriptions BD OTP is {$user->token}. OTP will expire in 2 minutes.", event: $event);
            }

            if (!isBD($user->phone)) {
                $this->whatsappService->sendMessage(
                    to: $user->phone,
                    templateName: 'sbd_otp',
                    parameters: [['type' => 'text', 'text' => $user->token]],
                    btnParams: [['type' => 'text', 'text' => $user->token]],
                    event: $event
                );
            }

            $emailData = [
                'order'   => '',
                'user'    => $user,
                'subject' => "2FA Token",
                'image'   => asset("uploads/email-images/registration-otp.jpg"),
                'message' => "Use the OTP to login Subscriptions BD. Your Subscriptions BD OTP is {$user->token}. OTP will be expired in 2 Minutes",
            ];

            $this->mailService->sendMail($emailData, event: $event);

            return $this->responseWithSuccess(___('alert.otp_has_been_sent'), []);
        } catch (\Exception $e) {
            return $this->responseWithError(___('alert.something_went_wrong'), []);
        }
    }


    public function noticeUpdate($request)
    {
        try {
            $user               = $this->model::find($request->id);
            $user->order_notice = $request->order_notice;
            $user->save();

            $message = $request->order_notice == 1 ? ___("alert.Order Notice Enabled") : ___("alert.Order Notice Disabled");
            return $this->responseWithSuccess($message);
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }


    public function acceptPolicies($request)
    {
        try {
            $user                   = auth()->user();
            $user->accept_policies  = $request->accept_policies;
            $user->save();

            $message = $request->accept_policies ? ___('alert.policy_accepted') : ___('alert.policy_declined');

            return $this->responseWithSuccess($message);
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }
}
