<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginPanelController extends Controller
{
    public function checkEmail(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        return response()->json([
            'exists' => (bool) $user,
            'email' => $validated['email'],
        ]);
    }

    public function submitPassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if ($user) {
            if (!Auth::attempt([
                'email' => $validated['email'],
                'password' => $validated['password'],
            ], true)) {
                throw ValidationException::withMessages([
                    'password' => 'Mat khau chua dung. Vui long thu lai.',
                ]);
            }

            $request->session()->regenerate();
            $user->refresh();

            return response()->json([
                'status' => 'logged_in',
                'message' => 'Dang nhap thanh cong.',
                'user' => $this->buildUserPayload($user),
            ]);
        }

        $user = User::create([
            'name' => $this->makeDisplayNameFromEmail($validated['email']),
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user, true);
        $request->session()->regenerate();
        $user->refresh();

        return response()->json([
            'status' => 'registered',
            'message' => 'Tao tai khoan thanh cong.',
            'user' => $this->buildUserPayload($user),
        ]);
    }

    protected function buildUserPayload(User $user): array
    {
        return [
            'name' => $user->name,
            'email' => $user->email,
            'account_url' => route('user.hosocanhan'),
            'orders_url' => route('user.donhang'),
        ];
    }

    protected function makeDisplayNameFromEmail(string $email): string
    {
        $localPart = Str::before($email, '@');
        $normalized = preg_replace('/[^a-zA-Z0-9]+/', ' ', $localPart) ?: 'Thanh vien moi';
        $displayName = trim(Str::title($normalized));

        return $displayName !== '' ? $displayName : 'Thanh vien moi';
    }
}
