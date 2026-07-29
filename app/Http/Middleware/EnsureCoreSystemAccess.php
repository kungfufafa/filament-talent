<?php

namespace App\Http\Middleware;

use App\Services\Auth\RoleMapper;
use App\Services\Core\CoreAuthService;
use App\Services\Core\CoreUserSynchronizer;
use Closure;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Symfony\Component\HttpFoundation\Response;

class EnsureCoreSystemAccess
{
    public function __construct(
        protected CoreAuthService $coreAuthService,
        protected CoreUserSynchronizer $coreUserSynchronizer,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->session()->get('core_access_token');

        if (! $request->user() || ! $token) {
            return $this->logoutAndRedirect($request);
        }

        try {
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

            auth()->login($user);
        } catch (ConnectionException | RequestException | \DomainException) {
            return $this->logoutAndRedirect($request);
        }

        return $next($request);
    }

    protected function logoutAndRedirect(Request $request): Response
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('filament.admin.auth.login');
    }
}
