<?php

namespace App\Http\Controllers\Vendor;

use App\Contracts\Repositories\VendorRepositoryInterface;
use App\Contracts\Repositories\ShopRepositoryInterface;
use App\Contracts\Repositories\ShopCategoryRepositoryInterface;

use App\Enums\ViewPaths\Vendor\BusinessSettings;
use App\Http\Requests\Vendor\ShopRequest;
use App\Http\Controllers\BaseController;
use App\Services\ShopService;
use App\Services\VendorService;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;

class BusinessController extends BaseController
{
    public function __construct(private readonly VendorRepositoryInterface $vendorRepo,private readonly ShopCategoryRepositoryInterface $shopCategoryRepo, private readonly ShopRepositoryInterface $shopRepo, private readonly ShopService $shopService, private readonly VendorService $vendorService)
    {
    }

    /**
     * @param Request|null $request
     * @param string|null $type
     * @return View|Collection|LengthAwarePaginator|callable|RedirectResponse|null
     */
    public function index(?Request $request, string $type = null): View|Collection|LengthAwarePaginator|null|callable|RedirectResponse
    {
        return $this->getView(request: $request, type: $type);
    }

    public function getShopAndVendor(): array
    {
        $shop = $this->shopRepo->getFirstWhere(['seller_id' => auth('seller')->id()]);
        $vendor = $this->vendorRepo->getFirstWhere(params: ['id' => auth('seller')->id()]);

        return [
            'shop' => $shop,
            'vendor' => $vendor,
        ];
    }

    public function canDisplayOrderSettings(): bool
    {
        $minimumOrderAmountStatus = getWebConfig('minimum_order_amount_status');
        $minimumOrderAmountByVendor = getWebConfig('minimum_order_amount_by_seller');
        $freeDeliveryStatus = getWebConfig('free_delivery_status');
        $freeDeliveryResponsibility = getWebConfig('free_delivery_responsibility');
    
        return ($minimumOrderAmountStatus && $minimumOrderAmountByVendor) ||
               ($freeDeliveryStatus && $freeDeliveryResponsibility === 'seller');
    }

    /**
     * @param string|int $id
     * @return View
     */
    public function getUpdateView(): View
    {
        $data = $this->getShopAndVendor();
        $shop = $data['shop'];
        $vendor = $data['vendor'];
        $businessCategories = $this->shopCategoryRepo->getList();
        $canDisplayOrderSetting = $this->canDisplayOrderSettings();

        return view(BusinessSettings::BUSINESS_UPDATE[VIEW], compact('shop', 'businessCategories', 'vendor','canDisplayOrderSetting' ));
    }

    /**
     * @param ShopRequest $request
     * @param string|int $id
     * @return RedirectResponse
     */
    public function update(ShopRequest $request, string|int $id): RedirectResponse
    {
        $shop = $this->shopRepo->getFirstWhere(['id' => $id]);
        if ($request['address'] != $shop['address']) {
            // get latitude and longitude of address with Guzzle and Google Maps geocode API
            $client = new Client(); // GuzzleHttp\Client
            $baseURL = 'https://maps.googleapis.com/maps/api/geocode/json?address=';
            $addressURL = urlencode($request['address']) . '&key=' . env('GOOGLE_MAPS_API_KEY');
            $url = $baseURL . $addressURL;
            $internalreq = $client->request('GET', $url);
            $response = $internalreq->getBody()->getContents();
            $jsonresponse = json_decode($response);

            // info('This is some useful information.');
            // info($response);
            if (isset($jsonresponse->results[0])) {
                // If results exist, set latitude and longitude from the response
                $request['latitude'] = $jsonresponse->results[0]->geometry->location->lat;
                $request['longitude'] = $jsonresponse->results[0]->geometry->location->lng;
            } else {
                // If no results found, set default latitude and longitude
                $request['latitude'] = 50.064192;
                $request['longitude'] = -130.605469;
            }
    
        }

        $this->shopRepo->update(id: $id, data: $this->shopService->getBusinessDataForUpdate(request: $request, shop: $shop));
        Toastr::info(translate('Business_updated_successfully'));
        return redirect()->back();
    }

    public function openToPublic(Request $request, string|int $id): JsonResponse
    {
        $this->shopRepo->update(id: $id, data: ['open_to_public' => $request->get(key: 'open_to_public', default: 0)]);

        Cache::clear();
        return response()->json(
            [
                'status' => true,
                'message' => $request['open_to_public'] ? translate('open_to_public_active_successfully') : translate('open_to_public_inactive_successfully'),
            ],
            status: 200,
        );
    }
}
