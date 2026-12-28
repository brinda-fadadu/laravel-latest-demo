<?php

namespace App\Http\Controllers\Admin\Review;

use App\Contracts\Repositories\ReviewRepositoryInterface;
use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use App\Traits\PaginatorTrait;
use Illuminate\Contracts\View\View;
use App\Enums\ViewPaths\Admin\Review;
use App\Enums\WebConfigKey;

class ReviewController extends BaseController
{
    use PaginatorTrait;

    public function __construct(
        private readonly ReviewRepositoryInterface $reviewRepo,
    )
    {
    }

    /**
     * @param Request|null $request
     * @param string|null $type
     * @return View Index function is the starting point of a controller
     * Index function is the starting point of a controller
     */
    public function index(Request|null $request, string $type = null): View
    {
        return $this->getListView($request);
    }

    public function getListView(Request $request): View
    {
        $reviews = $this->reviewRepo->getListWhere(
            orderBy:['id'=>'desc'],
            searchValue: $request['searchValue'],
            relations: ['product', 'order'],
            dataLimit:getWebConfig(name: WebConfigKey::PAGINATION_LIMIT)
        );
        // return view(Review::LIST[VIEW], compact('reviews'));
    }
}