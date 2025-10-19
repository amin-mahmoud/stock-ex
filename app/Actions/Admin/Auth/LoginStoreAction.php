<?php
namespace App\Actions\Admin\Auth;

use App\Http\Requests\Admin\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Lorisleiva\Actions\Concerns\AsAction;
use App\Models\Admin; // Import the Admin model

class LoginStoreAction
{
    use AsAction;

    /**
     * @param LoginRequest $request
     * @return RedirectResponse
     */
    public function handle(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');

        // Check if the admin exists
        $admin = Admin::where('email', $credentials['email'])->first();

        if (!$admin) {
            throw ValidationException::withMessages([
                'email' => __('Invalid credentials.'),
            ]);
        }

        // Check if the admin account is active
        if ($admin->is_active != 1) {
            throw ValidationException::withMessages([
                'email' => __('Your admin account is not active.'),
            ]);
        }

        // Attempt to log in
        if (Auth::guard('admin')->attempt($credentials)) {
            return redirect()->route('admin.dashboard');
        } else {
            throw ValidationException::withMessages([
                'email' => __('Invalid credentials.'),
            ]);
        }
    }
}
