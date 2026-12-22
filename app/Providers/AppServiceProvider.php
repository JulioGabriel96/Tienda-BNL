<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use JeroenNoten\LaravelAdminLte\Events\BuildingMenu;
use App\Services\Menu\MenuService;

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
        Paginator::useBootstrapFour();

        Event::listen(BuildingMenu::class, function ($event) {

            // Aquí incorporaremos nuestro MenuService.
            $moduloService = app(MenuService::class);
            $modulos = $moduloService->mostrarModulos();
            
            foreach($modulos as $modulo) {
                $submenu = [];
                foreach($modulo->modulosHijos as $moduloHijo) {
                    $submenu[] = [
                        'text' => $moduloHijo->nombre,
                        'route' => $moduloHijo->ruta,
                        'icon' => $moduloHijo->icono,
                    ];
                }

                $event->menu->add([
                    'text' => $modulo->nombre,
                    'icon' => $modulo->icono,
                    'route' => $modulo->ruta,
                    'submenu' => $submenu
                ]);
            }
        });
    }
}
