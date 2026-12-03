<?php

namespace Tests\Feature;

use Illuminate\Routing\Route;
use Tests\TestCase;

/**
 * Реестр маршрутов docs/routes.md совпадает с маршрутами приложения (спека 014, FR-009).
 * Ключ сверки — «метод + адрес». Маршруты пакетов (действие не App\… и не замыкание) не учитываются.
 */
class RouteRegistryTest extends TestCase
{
    public function test_registry_matches_application_routes(): void
    {
        $registry = $this->registryKeys();
        $application = $this->applicationKeys();

        $missing = array_values(array_diff($application, $registry));
        $extra = array_values(array_diff($registry, $application));

        $this->assertSame([], $missing, "Маршруты без записи в docs/routes.md:\n".implode("\n", $missing));
        $this->assertSame([], $extra, "Записи docs/routes.md без маршрута:\n".implode("\n", $extra));
    }

    /**
     * @return list<string>
     */
    private function applicationKeys(): array
    {
        $keys = [];

        foreach (app('router')->getRoutes() as $route) {
            /** @var Route $route */
            $action = $route->getAction('uses');
            // свои маршруты: контроллеры App\…, замыкания и Route::permanentRedirect из routes/*.php
            $own = $action instanceof \Closure
                || (is_string($action) && (str_starts_with($action, 'App\\') || str_contains($action, 'RedirectController')));

            if (! $own) {
                continue;
            }

            $methods = array_diff($route->methods(), ['HEAD']);
            $method = count($methods) > 2 ? 'ANY' : implode('|', $methods);
            $keys[] = $method.' /'.ltrim($route->uri(), '/');
        }

        return array_values(array_unique($keys));
    }

    /**
     * Строки таблиц вида «| GET | /адрес | имя | назначение | доступ |» из docs/routes.md и docs/routes/*.md.
     *
     * @return list<string>
     */
    private function registryKeys(): array
    {
        $files = array_filter([base_path('docs/routes.md'), ...glob(base_path('docs/routes/*.md')) ?: []], 'is_file');
        $keys = [];

        foreach ($files as $file) {
            foreach (file($file) as $line) {
                if (preg_match('/^\|\s*`?([A-Z|]+)`?\s*\|\s*`?(\/[^`|\s]*)`?\s*\|/', $line, $match)) {
                    $keys[] = $match[1].' '.$match[2];
                }
            }
        }

        return array_values(array_unique($keys));
    }
}
