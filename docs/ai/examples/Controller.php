<?php

/*
 * ЭТАЛОН СЛОЯ: Controller. Правила — docs/ai/layers.md.
 * Из SevTech: метод = «DTO из Request → один метод сервиса → ответ»; try/catch только для
 * ожидаемых ошибок сценария; сообщение об успехе — человекочитаемое.
 * Отличия Elitvid: ответ — Blade (view / redirect), не JSON; сервис приходит в конструктор,
 * как в CartController. Доступ задаёт маршрут, например:
 *   Route::middleware('deny.roles:viewer')->post('entities', [EntityController::class, 'store'])->name('entities.store');
 */

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateEntityRequest;
use App\Services\Admin\EntityService;

class EntityController extends Controller
{
    public function __construct(
        public EntityService $entityService,
    ) {}

    public function index()
    {
        return view('elitvid.admin.entities.index', [
            'entities' => $this->entityService->page(),
        ]);
    }

    public function store(CreateEntityRequest $request)
    {
        try {
            $this->entityService->create($request->toData());
        } catch (\DomainException $exception) {
            return back()->withInput()->withErrors(['title' => $exception->getMessage()]);
        }

        return redirect()->route('entities.index')->with('success', 'Запись создана.');
    }
}
