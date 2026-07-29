<?php

namespace App\Filament\Pages\Auth;

use App\Services\Auth\CorePanelLoginService;
use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use Filament\Auth\Pages\Login;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;

class CoreLogin extends Login
{
    public function authenticate(): ?LoginResponse
    {
        try {
            $this->rateLimit(5);
        } catch (TooManyRequestsException $exception) {
            $this->getRateLimitedNotification($exception)?->send();

            return null;
        }

        $data = $this->form->getState();

        try {
            app(CorePanelLoginService::class)->authenticate(
                $data['email'],
                $data['password'],
                $data['remember'] ?? false,
            );
        } catch (\Throwable) {
            $this->throwFailureValidationException();
        }

        return app(LoginResponse::class);
    }
}
