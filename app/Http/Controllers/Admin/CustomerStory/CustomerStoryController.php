<?php

namespace App\Http\Controllers\Admin\CustomerStory;

use App\Http\Controllers\BaseController;
use App\Contracts\Repositories\CustomerStoryRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Brian2694\Toastr\Facades\Toastr;
use App\Enums\ViewPaths\Admin\CustomerStory;
use App\Enums\WebConfigKey;
use Illuminate\Contracts\View\View;
use App\Services\AdminService;
use App\Models\CustomerStory as CustomerStoryModel;

class CustomerStoryController extends BaseController
{

    public function __construct(
        private readonly CustomerStoryRepositoryInterface $customerStoryRepo,
    )
    {
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request|null $request, string $type = null): View
    {
        return $this->getListView($request);
    }

    public function getListView(Request $request): View
    {
        $customer_stories = $this->customerStoryRepo->getCustomerStoryListWhere(
            orderBy:['id'=>'desc'],
            searchValue: $request['searchValue'],
            relations: ['user'],
            dataLimit:getWebConfig(name: WebConfigKey::PAGINATION_LIMIT)
        );
        return view(CustomerStory::LIST[VIEW], compact('customer_stories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function getAddView(): View
    {
        return view(CustomerStory::ADD[VIEW]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, AdminService $adminService): RedirectResponse
    {
        $this->customerStoryRepo->add($request->all());
        Toastr::success(translate('customer_story_added_successfully'));
        return redirect()->route('admin.customer-story.list');
    }

    /**
     * Feature a customer story
     */
    public function feature($id): RedirectResponse
    {
        if(CustomerStoryModel::where('id',$id)->update(['featured'=>true])){
            Toastr::success(translate('customer_story_featured_successfully'));
            return redirect()->route('admin.customer-story.list');
        } else {
            Toastr::error(translate('customer_story_featured_failed'));
            return redirect()->route('admin.customer-story.list');
        }
    }

    /**
     * Unfeature a featured story
     */
    public function unfeature($id): RedirectResponse
    {
        if(CustomerStoryModel::where('id',$id)->update(['featured'=>false])){
            Toastr::success(translate('customer_story_unfeatured_successfully'));
            return redirect()->route('admin.customer-story.list');
        } else {
            Toastr::error(translate('customer_story_unfeatured_failed'));
            return redirect()->route('admin.customer-story.list');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(CustomerStory $customerStory)
    {
        return $this->getShowView($customerStory);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function getUpdateView(CustomerStory $customerStory): View
    {   
        return view(CustomerStory::UPDATE[VIEW], compact('customerStory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AdminService $adminService): RedirectResponse
    {
        $this->customerStoryRepo->update($request->id, $request->all());
        Toastr::success(translate('customer_story_updated_successfully'));
        return redirect()->route('admin.customer-story.list');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CustomerStory $customerStory)
    {
        if($this->customerStoryRepo->delete(['id' => $customerStory->id])){
            Toastr::success(translate('customer_story_deleted_successfully'));
            return redirect()->route('admin.customer-story.list');
        }
        return back();
    }
}
