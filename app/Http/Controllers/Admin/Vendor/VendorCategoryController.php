<?php

namespace App\Http\Controllers\Admin\Vendor;

use App\Contracts\Repositories\DeliveryManRepositoryInterface;
use App\Contracts\Repositories\DeliveryZipCodeRepositoryInterface;
use App\Contracts\Repositories\OrderRepositoryInterface;
use App\Contracts\Repositories\OrderTransactionRepositoryInterface;
use App\Contracts\Repositories\ProductRepositoryInterface;
use App\Contracts\Repositories\ReviewRepositoryInterface;
use App\Contracts\Repositories\ShippingAddressRepositoryInterface;
use App\Contracts\Repositories\ShopCategoryRepositoryInterface;
use App\Contracts\Repositories\ShopRepositoryInterface;
use App\Contracts\Repositories\StockClearanceProductRepositoryInterface;
use App\Contracts\Repositories\StockClearanceSetupRepositoryInterface;
use App\Contracts\Repositories\TranslationRepositoryInterface;
use App\Contracts\Repositories\VendorWalletRepositoryInterface;
use App\Contracts\Repositories\WithdrawRequestRepositoryInterface;
use App\Enums\ExportFileNames\Admin\Vendor as VendorExport;
use App\Enums\ExportFileNames\Admin\VendorCategory as AdminVendorCategory;
use App\Enums\ViewPaths\Admin\Vendor;
use App\Enums\ViewPaths\Admin\VendorCategory;
use App\Enums\WebConfigKey;
use App\Events\VendorRegistrationEvent;
use App\Events\WithdrawStatusUpdateEvent;
use App\Exports\VendorCategoryExport;
use App\Exports\VendorListExport;
use App\Exports\VendorWithdrawRequest;
use App\Exports\VendorOrderListExport;
use App\Http\Controllers\BaseController;
use App\Http\Requests\Admin\VendorAddRequest;
use App\Http\Requests\Admin\VendorCategoryAddRequest;
use App\Http\Requests\Admin\VendorCategoryUpdateRequest;
use App\Services\ShopService;
use App\Services\vendorCategoryService;
use App\Traits\CommonTrait;
use App\Traits\EmailTemplateTrait;
use App\Traits\PaginatorTrait;
use App\Traits\PushNotificationTrait;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class VendorCategoryController extends BaseController
{
    use PaginatorTrait;
    use PushNotificationTrait;

    public function __construct(
        private readonly ShopCategoryRepositoryInterface     $shopCategoryRepo,
        private readonly VendorCategoryService               $vendorCategoryService,
        private readonly TranslationRepositoryInterface      $translationRepo,

    )
    {
    }

    /**
     * @param Request|null $request
     * @param string|null $type
     * @return View
     * Index function is the starting point of a controller
     */
    public function index(Request|null $request, string $type = null): View
    {
        return $this->getListView($request);
    }

    public function getListView(Request $request): View
    {
        $categories = $this->shopCategoryRepo->getListWhere(orderBy: ['id'=>'desc'], searchValue: $request->get('searchValue'), filters: ['position' => 0], dataLimit: getWebConfig(name: 'pagination_limit'));
        $languages = getWebConfig(name: 'pnc_language') ?? null;
        $defaultLanguage = $languages[0];
        return view(VendorCategory::LIST[VIEW], [
            'categories' => $categories,
            'languages' => $languages,
            'defaultLanguage' => $defaultLanguage,
        ]);
    }

    public function getAddView(Request $request): View
    {
        return view(Vendor::ADD[VIEW]);
    }

    public function add(VendorCategoryAddRequest $request): RedirectResponse
    {
        try {
            $this->shopCategoryRepo->getFirstWhere(params: ['name' => $request['name']]);
            Toastr::success(translate('Vendor_Category_added_successfully'));
            return back();
        } catch (\Exception $e) {
            Toastr::error(translate($e->getMessage()));
            return back();
        }
    }
    public function getUpdateView(string|int $id): View|RedirectResponse
    {
        $category = $this->shopCategoryRepo->getFirstWhere(params:['id'=>$id]);
        $languages = getWebConfig(name: 'pnc_language') ?? null;
        $defaultLanguage = $languages[0];
        return view(VendorCategory::UPDATE[VIEW], [
            'category' => $category,
            'languages' => $languages,
            'defaultLanguage' => $defaultLanguage,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $category = $this->shopCategoryRepo->getFirstWhere(params:['id'=>$request['id']]);
        $dataArray = $this->vendorCategoryService->getUpdateData(request:$request, data: $category);
        $this->shopCategoryRepo->update(id:$request['id'], data:$dataArray);
        $this->translationRepo->update(request:$request, model:'App\Models\ShopCategory', id:$request['id']);
        Toastr::success(translate('vendor_category_updated_successfully'));
        return redirect()->route('admin.vendors.category.list');
    }
    public function getExportList(Request $request): BinaryFileResponse
    {
        $categories = $this->shopCategoryRepo->getListWhere(orderBy: ['id'=>'desc'], searchValue: $request->get('searchValue'), filters: ['position' => 0], dataLimit: 'all');
        $active = $categories->where('home_status',1)->count();
        $inactive = $categories->where('home_status',0)->count();
        return Excel::download(new VendorCategoryExport([
            'categories' => $categories,
            'title' => 'category',
            'search' => $request['searchValue'],
            'active' => $active,
            'inactive' => $inactive,
        ]), AdminVendorCategory::CATEGORY_LIST_XLSX
        );
    }
    public function delete(Request $request): RedirectResponse
    {
        $this->shopCategoryRepo->delete(params: ['id'=>$request['id']]);
        Toastr::success(translate('deleted_successfully'));
        return redirect()->back();
    }
}