<?php

namespace App\Providers;

use App\Repositories\AppointmentRepository;
use App\Repositories\Contracts\AppointmentRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\UserRepository;
use App\Services\AppointmentService;
use App\Services\AvailabilityService;
use App\Services\LoyaltyService;
use App\Services\PricingService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Binding de interfaces a implementaciones concretas.
        // Si en el futuro quieres cachear queries, creas CachedUserRepository
        // y solo cambias esta línea.
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(AppointmentRepositoryInterface::class, AppointmentRepository::class);

        // Los Services se registran como singletons: una sola instancia por request.
        // Esto es seguro porque no tienen estado mutable entre llamadas.
        $this->app->singleton(PricingService::class);
        $this->app->singleton(LoyaltyService::class);
        $this->app->singleton(AvailabilityService::class);
        $this->app->singleton(AppointmentService::class);
    }

    public function boot(): void
    {
        // Rate limiting para la API de autenticación: máximo 10 intentos por minuto por IP
        RateLimiter::for('api-auth', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip());
        });

        // Rate limiting general para la API
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}
