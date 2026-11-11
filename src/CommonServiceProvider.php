<?php

namespace LumiteStudios\Common;

use Carbon\CarbonImmutable;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Gate;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Illuminate\Pagination\LengthAwarePaginator;

class CommonServiceProvider extends ServiceProvider
{
    protected string $root = __DIR__.'/..';

    public function boot(): void
    {
        $this->bootDefaults()
            ->bootMacrosStr()
            ->bootMacrosCollection();
    }

    protected function bootDefaults(): static
    {
        Model::automaticallyEagerLoadRelationships();
        Model::shouldBeStrict();
        Model::unguard();
        Date::use(CarbonImmutable::class);
        DB::prohibitDestructiveCommands(app()->isProduction());
        Password::defaults(fn () => Password::min(8)
            ->letters()
            ->mixedCase()
            ->numbers()
            ->symbols()
            ->max(255)
            ->uncompromised());
        Gate::guessPolicyNamesUsing(fn (string $modelClass) => "{$modelClass}Policy");

        return $this;
    }

    protected function bootMacrosStr(): static
    {
        Str::macro('randomAlpha', function (int $amount = 10) {
            return mb_substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz'), 1, $amount);
        });

        Str::macro('obscureEmail', function (?string $email, string $char = '*') {
            return Str::replaceMatches('/(?!^).(?=[^@]+@)/', fn ($matches) => $char, $email);
        });

        return $this;
    }

    protected function bootMacrosCollection(): static
    {
        Collection::macro('paginate', function (int $perPage, ?int $total = null, ?int $page = null, string $pageName = 'page') {
            $page = $page ?: LengthAwarePaginator::resolveCurrentPage($pageName);

            return new LengthAwarePaginator(
                $this->forPage($page, $perPage),
                $total ?: $this->count(),
                $perPage,
                $page,
                [
                    'path' => LengthAwarePaginator::resolveCurrentPath(),
                    'pageName' => $pageName,
                ]
            );
        });

        return $this;
    }
}
