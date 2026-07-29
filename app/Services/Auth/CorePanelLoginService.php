<?php

namespace App\Services\Auth;

use App\Models\User;
use App\Services\Core\CoreAuthService;
use App\Services\Core\CoreUserSynchronizer;
use Filament\Facades\Filament;
use Spatie\Permission\Models\Role;

class CorePanelLoginService
{
    public function __construct(
        protected CoreAuthService $coreAuthService,
        protected CoreUserSynchronizer $coreUserSynchronizer,
    ) {}

    public function authenticate(string $email, string $password, bool $remember = false): User
    {
        $loginPayload = $this->coreAuthService->login($email, $password);
        return $this->finalizeLogin($loginPayload['access_token'], $remember);
    }

    public function authenticateWithOtp(string $phone, string $otp, bool $remember = false): User
    {
        $loginPayload = $this->coreAuthService->verifyOtp($phone, $otp);
        return $this->finalizeLogin($loginPayload['access_token'], $remember);
    }

    protected function finalizeLogin(string $token, bool $remember): User
    {
        $accessPayload = $this->coreAuthService->checkSystemAccess(
            $token,
            (string) config('core.system_code'),
        );

        $user = $this->coreUserSynchronizer->sync($accessPayload['user']);

        if (isset($accessPayload['permissions']) && is_array($accessPayload['permissions'])) {
            $validPermissions = [];
            foreach ($accessPayload['permissions'] as $permissionName) {
                \Spatie\Permission\Models\Permission::findOrCreate($permissionName, 'web');
                $validPermissions[] = $permissionName;
            }
            $user->syncPermissions($validPermissions);
        }

        session()->put('core_access_token', $token);

        Filament::auth()->login($user, $remember);
        session()->regenerate();

        return $user;
    }
}
