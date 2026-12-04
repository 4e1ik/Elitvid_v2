<?php

namespace App\Http\Controllers;

use App\Repositories\PageContentRepository;
use App\Services\FlowerService;
use Illuminate\Contracts\View\View;

class FlowerController extends Controller
{
    public function __construct(
        public FlowerService $flowerService,
        public PageContentRepository $pageContentRepository,
    ) {}

    public function index(): View
    {
        $flowers = $this->flowerService->page();
        // страница за последней — несуществующий адрес
        abort_if($flowers->currentPage() > max(1, $flowers->lastPage()), 404);

        return view('elitvid.site.flowers', [
            'flowers' => $flowers,
            'pageContent' => $this->pageContentRepository->getPageContent(page: 'flowers'),
        ]);
    }
}
