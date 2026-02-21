<?php

namespace App\Providers;

use App\Models\Alerte;
use App\Services\AlerteDetectionService;
use App\Services\GeoSurveillanceService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Enregistrer les services IA comme singletons
        $this->app->singleton(AlerteDetectionService::class, function ($app) {
            return new AlerteDetectionService();
        });

        $this->app->singleton(GeoSurveillanceService::class, function ($app) {
            return new GeoSurveillanceService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Partager les alertes non lues avec toutes les vues
        View::composer('*', function ($view) {
            $alertesNonLues = Alerte::where('statut', 'nouvelle')->count();
            $dernieresAlertes = Alerte::where('statut', 'nouvelle')
                ->with(['station', 'animal'])
                ->orderBy('date_detection', 'desc')
                ->limit(5)
                ->get();

            $view->with('alertesNonLues', $alertesNonLues);
            $view->with('dernieresAlertes', $dernieresAlertes);
        });
    }
}
