<?php

namespace App\Providers;

use App\Models\Servico;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (
            app()->environment('production') ||
            str_starts_with((string) config('app.url'), 'https://') ||
            request()->header('x-forwarded-proto') === 'https'
        ) {
            URL::forceScheme('https');
        }

        View::composer('partials.destaque', function ($view) {
            $total = Servico::count();
            if ($total === 0) {
                $view->with('servicoDestaque', null);

                return;
            }

            $ultimoId = session('ultimo_destaque_id');

            $servicoDestaque = Servico::with('categoria')
                ->withCount('agendamentos')
                ->when($ultimoId && $total > 1, fn ($q) => $q->where('id', '!=', $ultimoId))
                ->inRandomOrder()
                ->first();

            if ($servicoDestaque) {
                session(['ultimo_destaque_id' => $servicoDestaque->id]);
            }

            $maisPopularId = Servico::withCount('agendamentos')
                ->orderByDesc('agendamentos_count')
                ->value('id');

            $view->with([
                'servicoDestaque' => $servicoDestaque,
                'ehMaisPopular' => $servicoDestaque && $servicoDestaque->id === $maisPopularId && $servicoDestaque->agendamentos_count > 0,
            ]);
        });
    }
}
