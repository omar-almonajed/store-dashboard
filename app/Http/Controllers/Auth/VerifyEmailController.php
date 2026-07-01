<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
    /**
     * تفعيل البريد الإلكتروني للمستخدم المُصادق عليه.
     *
     * @param EmailVerificationRequest $request
     * @return RedirectResponse
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        // إذا تم التحقق مسبقًا، لا حاجة لإعادة التحقق
        if (! $request->user()->hasVerifiedEmail()) {
            // تأكيد التحقق وتفعيل الحدث
            $request->user()->markEmailAsVerified();
            event(new Verified($request->user()));
        }

        // إعادة التوجيه إلى لوحة التحكم مع حالة التحقق
        return redirect()->intended(route('dashboard') . '?verified=1');
    }
}
