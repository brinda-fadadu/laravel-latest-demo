@extends('layouts.back-end.app')

@section('title', $seller?->shop->name ?? translate('shop_Name'))

@section('content')
    <div class="content container-fluid">
        <div class="mb-3">
            <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
                <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/add-new-seller.png') }}" alt="">
                {{ translate('vendor_details') }}
            </h2>
        </div>
        <div class="page-header border-0  mb-0">
            <div class="js-nav-scroller hs-nav-scroller-horizontal">
                <ul class="nav nav-tabs flex-wrap page-header-tabs">
                    <li class="nav-item">
                        <a class="nav-link "
                            href="{{ route('admin.vendors.view', $seller['id']) }}">{{ translate('shop_overview') }}</a>
                    </li>
                    @if ($seller['status'] != 'pending')
                        <li class="nav-item">
                            <a class="nav-link"
                                href="{{ route('admin.vendors.view', ['id' => $seller['id'], 'tab' => 'order']) }}">{{ translate('order') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link"
                                href="{{ route('admin.vendors.view', ['id' => $seller['id'], 'tab' => 'product']) }}">{{ translate('product') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link"
                                href="{{ route('admin.vendors.view', ['id' => $seller['id'], 'tab' => 'clearance_sale']) }}">{{ translate('clearance_sale_products') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link"
                                href="{{ route('admin.vendors.view', ['id' => $seller['id'], 'tab' => 'setting']) }}">{{ translate('setting') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link"
                                href="{{ route('admin.vendors.view', ['id' => $seller['id'], 'tab' => 'transaction']) }}">{{ translate('transaction') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link"
                                href="{{ route('admin.vendors.view', ['id' => $seller['id'], 'tab' => 'review']) }}">{{ translate('review') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active"
                               href="{{ route('admin.vendors.view',['id'=>$seller['id'], 'tab'=>'shop_pages']) }}">{{translate('shop_pages')}}</a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
    <div class=" m-4 mt-0">
        <div class="">
            @if (!$hasReachedMaxPages)
                <!-- Only show the form if the max pages haven't been reached -->
                <div class="row mb-3">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">{{ translate('add_shop_page') }}</h5>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.vendors.shop-pages.shop-pages-store', ['vendor_id' => $seller->id]) }}" method="post"
                                    id="shop-page-add">
                                    @csrf
                                    <div class="form-group">
                                        <div class="row items-align-center">
                                            <div class="col-md-6 mt-2">
                                                <input type="hidden" id="id" name="id">
                                                <label for="link" class="title-color">{{ translate('title') }}*</label>
                                                <input type="text" name="title" class="form-control" id="title"
                                                    placeholder="{{ translate('enter_title') }}" required>
                                            </div>
                                            <div class="col-md-6 mt-2">
                                                <div class="d-flex gap-10 justify-content-end flex-wrap">
                                                    <button type="submit" id="actionBtn"
                                                        class="btn btn--primary px-4">{{ translate('add_page') }}</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body px-0">
                            <div class="table-responsive">
                                <div class="d-flex gap-2 mb-3 mx-6 items-align-center">
                                    <div>
                                        <div class="mb-3 d-flex gap-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="productFilter"
                                                    id="filterAll" value="all" checked>
                                                <label class="form-check-label" for="filterAll">All</label>
                                            </div>

                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="productFilter"
                                                    id="filterWithoutProduct" value="without_product">
                                                <label class="form-check-label" for="filterWithoutProduct">Shop
                                                    Pages</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="productFilter"
                                                    id="filterWithProduct" value="with_product">
                                                <label class="form-check-label" for="filterWithProduct">Product
                                                    Pages</label>
                                            </div>
                                        </div>

                                    </div>


                                </div>

                                <table
                                    class="table table-hover table-borderless table-thead-bordered table-align-middle card-table w-100 text-start"
                                    id="dataTable">
                                    <thead class="thead-light thead-50 text-capitalize">
                                        <tr>
                                            <th>{{ translate('description') }}</th>
                                            <th>{{ translate('product') }}</th>

                                            <th class="text-center">{{ translate('active_status') }} </th>
                                            <th class="text-center">{{ translate('action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($pages as $key => $page)
                                            <tr id="data-{{ $page->id }}">
                                                <td>{{ $page['description'] }}</td>
                                                <td>{{ $page['product']?->name ?? '-' }}</td>



                                                <td>
                                                    <form
                                                        action="{{ route('admin.vendors.shop-pages.shop-pages-status', ['id' => $page['id']]) }}"
                                                        method="get" id="page-status{{ $page['id'] }}-form"
                                                        class="pages_status_form">
                                                        <label class="switcher mx-auto"
                                                            for="page-status{{ $page['id'] }}">
                                                            <input type="checkbox"
                                                                class="switcher_input toggle-switch-message"
                                                                value="1" id="page-status{{ $page['id'] }}"
                                                                {{ $page['status'] == 1 ? 'checked' : '' }}
                                                                data-modal-id = "toggle-status-modal"
                                                                data-toggle-id = "page-status{{ $page['id'] }}"
                                                                data-on-image = "category-status-on.png"
                                                                data-off-image = "category-status-off.png"
                                                                data-on-title = "{{ translate('want_to_Turn_ON_This_block') . '?' }}"
                                                                data-off-title = "{{ translate('want_to_Turn_OFF_This_block') . '?' }}"
                                                                data-on-message = "<p>{{ translate('if_you_enable_this_block_will_be_shown') }}</p>"
                                                                data-off-message = "<p>{{ translate('if_you_disable_this_block_will_not_be_shown') }}</p>">
                                                            <span class="switcher_control"></span>
                                                        </label>
                                                    </form>
                                                </td>
                                                <td>
                                                    <div class="d-flex justify-content-center gap-10">
                                                        <a class="btn btn-outline--primary btn-sm "
                                                            title="{{ translate('edit') }}"
                                                            href="{{ route('admin.vendors.shop-pages.shop-custom-information', [
                                                                'vendor_id' => $seller->id,
                                                                'id' => $page['id'],
                                                            ]) }}">
                                                            <i class="tio-edit"></i>
                                                        </a>
                                                        @if ($page['type'] === 'shop-custom-page')
                                                            <a type="button"
                                                                class="btn btn-outline--primary btn-xs delete square-btn"
                                                                id="{{ $page['id'] }}">
                                                                <i class="tio-delete"></i>
                                                            </a>
                                                        @endif
                                                        </a>
                                                    </div>
                                                </td>

                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <span id="get-delete" data-confirm="{{ translate('are_you_sure_delete_this_page') . '?' }}"
                data-success="{{ translate('shop_page_deleted_successfully') . '.' }}"
                data-action="{{ route('admin.vendors.shop-pages.shop-page-delete') }}">
            </span>
        </div>
    </div>

    </div>
@endsection

@push('script')
    <script src="{{ dynamicAsset(path: 'public/assets/back-end/vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ dynamicAsset(path: 'public/assets/back-end/vendor/datatables/dataTables.bootstrap4.min.js') }}">
    </script>
    <script src="{{ dynamicAsset(path: 'public/assets/back-end/js/vendor/shop-pages.js') }}"></script>
@endpush
