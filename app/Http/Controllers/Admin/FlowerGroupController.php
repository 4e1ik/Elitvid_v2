<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FlowerGroupRequest;
use App\Models\FlowerGroup;
use App\Services\Admin\FlowerGroupService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

// Спека 038: группы цветов; список групп — на странице «Цветы» админки.
class FlowerGroupController extends Controller
{
    public function __construct(
        public FlowerGroupService $groupService,
    ) {}

    public function create(): View
    {
        return view('elitvid.admin.flowers.group-form', ['group' => null]);
    }

    public function store(FlowerGroupRequest $request): RedirectResponse
    {
        $this->groupService->create($request->toData());

        return redirect()->route('admin_flowers.index')->with('success', 'Группа добавлена');
    }

    public function edit(FlowerGroup $flowerGroup): View
    {
        return view('elitvid.admin.flowers.group-form', ['group' => $flowerGroup]);
    }

    public function update(FlowerGroupRequest $request, FlowerGroup $flowerGroup): RedirectResponse
    {
        $this->groupService->update($flowerGroup, $request->toData());

        return redirect()->route('admin_flowers.index')->with('success', 'Группа сохранена');
    }

    public function destroy(FlowerGroup $flowerGroup): RedirectResponse
    {
        return $this->groupService->delete($flowerGroup)
            ? redirect()->route('admin_flowers.index')->with('success', 'Группа удалена')
            : redirect()->route('admin_flowers.index')->with('error', 'В группе есть цветы — сначала перенесите или удалите их');
    }
}
