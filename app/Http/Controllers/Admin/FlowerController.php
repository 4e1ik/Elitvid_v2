<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateFlowerRequest;
use App\Http\Requests\UpdateFlowerRequest;
use App\Models\Flower;
use App\Services\Admin\FlowerGroupService;
use App\Services\Admin\FlowerService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class FlowerController extends Controller
{
    public function __construct(
        public FlowerService $flowerService,
        public FlowerGroupService $groupService,
    ) {}

    public function index(): View
    {
        return view('elitvid.admin.flowers.index', ['flowers' => $this->flowerService->all(), 'groups' => $this->groupService->all()]);
    }

    public function create(): View
    {
        return view('elitvid.admin.flowers.form', ['flower' => null, 'groups' => $this->groupService->all()]);
    }

    public function store(CreateFlowerRequest $request): RedirectResponse
    {
        $this->flowerService->create($request->toData());

        return redirect()->route('admin_flowers.index')->with('success', 'Цветок добавлен');
    }

    public function edit(Flower $flower): View
    {
        return view('elitvid.admin.flowers.form', ['flower' => $flower->load('product.images'), 'groups' => $this->groupService->all()]);
    }

    public function update(UpdateFlowerRequest $request, Flower $flower): RedirectResponse
    {
        $this->flowerService->update($flower, $request->toData());

        return redirect()->route('admin_flowers.index')->with('success', 'Цветок сохранён');
    }

    public function destroy(Flower $flower): RedirectResponse
    {
        $this->flowerService->delete($flower);

        return redirect()->route('admin_flowers.index')->with('success', 'Цветок удалён');
    }
}
