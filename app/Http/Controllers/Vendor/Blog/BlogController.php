<?php

namespace App\Http\Controllers\Vendor\Blog;

use App\Contracts\Repositories\BlogRepositoryInterface;
use App\Contracts\Repositories\CategoryRepositoryInterface;
use App\Enums\ViewPaths\Vendor\Blog;
use App\Enums\WebConfigKey;
use App\Http\Controllers\BaseController;
use App\Http\Requests\Vendor\CreateBlogRequest;
use App\Traits\FileManagerTrait;
use App\Traits\PaginatorTrait;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

// use App\Services\AdminService;

class BlogController extends BaseController
{
    use PaginatorTrait;
    use FileManagerTrait;

    public function __construct(
        private readonly BlogRepositoryInterface $blogRepo,
        private readonly CategoryRepositoryInterface $categoryRepo,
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
        $blogs = $this->blogRepo->getListWhere(
            orderBy:['id'=>'desc'],
            searchValue: $request['searchValue'],
            relations: ['category'],
            dataLimit:getWebConfig(name: WebConfigKey::PAGINATION_LIMIT),
            owned: ['id' => auth('seller')->id(), 'type' =>'seller']
        );

        return view(Blog::LIST[VIEW], compact('blogs'));
    }

    public function getAddView(): View
    {
        $categories = $this->categoryRepo->getListWhere(filters: ['position' => 0], dataLimit: 'all');
        $tags = $this->blogRepo->getTagList([], [], 'all');

        return view(Blog::ADD[VIEW], compact('categories', 'tags'));
    }

    public function getUpdateView($id): View
    {
        $blog = $this->blogRepo->getFirstWhere(['id' => $id], ['tags', 'categories']);
        $categories = $this->categoryRepo->getListWhere(filters: ['position' => 0], dataLimit: 'all');
        $tags = $this->blogRepo->getTagList([], [], 'all');

        $tag_ids = $blog->tags->pluck('id')->toArray();

        return view(Blog::UPDATE[VIEW], compact('blog', 'categories', 'tags'));
    }   

    public function store(CreateBlogRequest $request){

        $image = $this->getBlogImage($request);
        
        // if ($request['role_id'] == 1) {
        //     Toastr::warning(translate('access_denied'));
        //     return back();
        // }
        $data = [
            'title' => $request->title,
            'slug' => $request->slug,
            'description' => $request->description,
            'categories' => $request->categories,
            'tags' => $request->tags,
            'author' => $request->author,
            'owner_id' => auth('seller')->user()->id,
            'owner_type' => 'seller',
            'image' => json_decode($image, true)[0]['image_name'],
            'status'=>1,
        ];

        $this->blogRepo->add(data: $data);
        Toastr::success(translate('blog_added_successfully'));
        
        return redirect()->route('vendor.blog.list');
    }

    public function update(CreateBlogRequest $request)
    {   
        // if ($request['role_id'] == 1) {
        //     Toastr::warning(translate('access_denied'));
        //     return back();
        // }
        $data = [
            'title' => $request->title,
            'slug' => $request->slug,
            'description' => $request->description,
            'categories' => $request->categories,
            'tags' => $request->tags,
            'author' => $request->author,
            'owner_id' => auth('seller')->user()->id,
            'owner_type' => 'seller',
            'status'=> 1,
        ];

        if($request->file('image')){
            $image = $this->getBlogImage($request);
            $data['image'] = json_decode($image, true)[0]['image_name'];
        }

        $this->blogRepo->update(data: $data, id: $request->id);
        Toastr::success(translate('blog_updated_successfully'));
        
        return redirect()->route('vendor.blog.list');
    }

    public function getBlogImage(object $request): bool|string
    {
        $image = [];
        if (!empty($request->file('image'))) {
            $image[] = [
                'image_name'=>$this->upload('blog/', 'webp', $request->file('image')),
                'storage' => getWebConfig(name: 'storage_connection_type') ?? 'public',
            ];
            $image = json_encode($image);
        } else {
            $image = json_encode([]);
        }

        return $image;
    }

    public function delete($id){
        if($this->blogRepo->delete(['id' => $id])){
            Toastr::success(translate('blog_deleted_successfully'));
            return redirect()->route('vendor.blog.list');
        }
        return back();
    }
}