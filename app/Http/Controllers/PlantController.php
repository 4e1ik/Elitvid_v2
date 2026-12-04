<?php

namespace App\Http\Controllers;

use App\Repositories\PageContentRepository;
use App\Services\PlantService;
use Illuminate\Contracts\View\View;

class PlantController extends Controller
{
    public function __construct(
        public PlantService $plantService,
        public PageContentRepository $pageContentRepository,
    ) {}

    public function index(): View
    {
        $plants = $this->plantService->page();
        // страница за последней — несуществующий адрес
        abort_if($plants->currentPage() > max(1, $plants->lastPage()), 404);

        return view('elitvid.site.plants', [
            'plants' => $plants,
            'pageContent' => $this->pageContentRepository->getPageContent(page: 'plants'),
        ]);
    }
}
