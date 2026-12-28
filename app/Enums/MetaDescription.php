<?php

namespace App\Enums;

use Illuminate\Support\Str;
use Carbon\Carbon;

enum MetaDescription: string
{
    case HOME = 'home';
    case PRODUCT_LIST = 'product_list';
    case EVENT_LIST = 'event_list';
    case EVENT_DETAILS = 'event_details';
    case VENDOR_LIST = 'vendor_list';
    case VENDOR_LIST_TITLE = 'vendor_list_title';
    case VENDOR_TITLE = 'vendor_title';
    case VENDOR_DETAILS = 'vendor_details';
    case PRODUCT_CATEGORY = 'product_category';
    case ACCOUNT_ORDER_DESCRIPTION = 'account_order_description';
    case VENDOR_DESCRIPTION = 'vendor_description';
    case POSTS = 'posts';
    case VENDOR_REGISTRATION = 'vendor_registration';
    case VENDOR_LOGIN = 'vendor_login';
    case CUSTOMER_LOGIN = 'customer_login';
    case CUSTOMER_SIGNUP = 'customer_signup';

    case SHOP_PAGES_TITLE = 'shop_pages_title';
    case SHOP_PAGES_DESCRIPTION = 'shop_pages_description';

    public function description(array $data = []): string
    {
        return __(
            'meta-descriptions.' . $this->value,
            $this->prepareParams($data)
        );
    }

    private function prepareParams(array $data): array
    {
        return match ($this) {
            self::EVENT_DETAILS => [
                'name' => $data['event']['name'] ?? 'this event',
                'date' => Carbon::parse($data['event']['event_date'])->format('F j, Y') ?? '',
                'time' => Carbon::parse($data['event']['event_time'])->format('g:i A') ?? '',
                'location' => $data['event']['location'] ?? '',
                'name' => $data['event']['seller']['f_name'] . " " . $data['event']['seller']['l_name'] ?? '',
            ],

            self::SHOP_PAGES_TITLE, self::SHOP_PAGES_DESCRIPTION => [
                'name' => $data['vendor']['name'] ?? 'this shop',
                'page' => str($data['page'] ?? 'page')->replace('-', ' ')->title(),
            ],

            self::PRODUCT_CATEGORY => [
                'brand' => $data['data']['brand_name'] ?? 'This category',
                'shop' => $data['web']['company_name'] ?? env('APP_URL'),
            ],
            self::PRODUCT_LIST => [
                'name' => $data['name'] ?? '',
            ],
            default => []
        };
    }
}
