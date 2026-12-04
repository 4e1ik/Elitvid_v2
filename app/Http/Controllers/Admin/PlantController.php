<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreatePlantRequest;
use App\Http\Requests\UpdatePlantRequest;
use App\Models\Plant;
use App\Services\Admin\PlantService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class PlantController extends Controller
{
    public function __construct(
        public PlantService $plantService,
    ) {}

    public function index(): View
    {
        return view('elitvid.admin.plants.index', ['plants' => $this->plantService->all()]);
    }

    public function create(): View
    {
        return view('elitvid.admin.plants.form', ['plant' => null]);
    }

    public function store(CreatePlantRequest $request): RedirectResponse
    {
        $this->plantService->create($request->toData());

        return redirect()->route('admin_plants.index')->with('success', 'Растение добавлено');
    }

    public function edit(Plant $plant): View
    {
        return view('elitvid.admin.plants.form', ['plant' => $plant->load('product.images')]);
    }

    public function update(UpdatePlantRequest $request, Plant $plant): RedirectResponse
    {
        $this->plantService->update($plant, $request->toData());

        return redirect()->route('admin_plants.index')->with('success', 'Растение сохранено');
    }

    public function destroy(Plant $plant): RedirectResponse
    {
        $this->plantService->delete($plant);

        return redirect()->route('admin_plants.index')->with('success', 'Растение удалено');
    }
}
