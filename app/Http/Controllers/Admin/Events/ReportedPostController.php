<?php

namespace App\Http\Controllers\Admin\Events;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Contracts\Repositories\ReportedPostRepositoryInterface;
use App\Contracts\Repositories\PostsRepositoryInterface;
use App\Enums\ViewPaths\Admin\ReportedPost;
use App\Traits\PaginatorTrait;
use Illuminate\Contracts\View\View;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\RedirectResponse;

class ReportedPostController extends Controller
{
    use PaginatorTrait;

    public function __construct(
        private readonly ReportedPostRepositoryInterface $reportedpostRepo,
        private readonly PostsRepositoryInterface $postsRepo,
        )
    {
    }
    public function index(Request|null $request, string $type = null): View
    {
        return $this->getListView($request);
    }

    public function getListView(Request $request): View
    {
        $reported_posts = $this->reportedpostRepo->getListWhere(
            orderBy:['id'=>'desc'],
            searchValue: $request['searchValue'],
            relations: ['userData'],
            dataLimit: getWebConfig(name: 'pagination_limit')
        );
        return view(ReportedPost::LIST[VIEW], compact('reported_posts'));
    }

    public function reported_post_remove_by_admin($id): RedirectResponse
    {
        $this->postsRepo->update($id, data: ['report_status'=>1]);
        $this->reportedpostRepo->update($id, data: ['status'=>1]);
        Toastr::success(translate('messages.reported_post_removed').'.');
        return redirect()->back();
        
    }
}
