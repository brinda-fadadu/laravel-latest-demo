<div class="row mt-20">
    <div class="col-md-12">
        <div class="card">
            <div class="px-3 py-4">
                <div class="row align-items-center">
                    <div class="col-lg-4">

                        <form action="{{ url()->current() }}" method="GET">
                            <div class="input-group input-group-custom input-group-merge">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <i class="tio-search"></i>
                                    </div>
                                </div>
                                <input id="datatableSearch_" type="search" name="searchValue"
                                       class="form-control"
                                       placeholder="{{ translate('search_by_Product_Name') }}"
                                       aria-label="Search orders"
                                       value="{{ request('searchValue') }}">
                                <input type="hidden" value="{{ request('status') }}" name="status">
                                <button type="submit" class="btn btn--primary">{{ translate('search') }}</button>
                            </div>
                        </form>
                    </div>
                    <div class="col-lg-8 mt-3 mt-lg-0 d-flex flex-wrap gap-3 justify-content-lg-end">
                        <div class="dropdown">
                            <a type="button" class="btn btn-outline--primary text-nowrap" href="{{ route('vendor.products.export-excel', ['type'=>$type,'brand_id'=>request('brand_id'),'category_id'=>request('category_id'),'sub_category_id'=>request('sub_category_id'),'sub_sub_category_id'=>request('sub_sub_category_id'),'searchValue'=>request('searchValue')]) }}">
                                <img width="14" src="{{dynamicAsset(path: 'public/assets/back-end/img/excel.png')}}" class="excel" alt="">
                                <span class="ps-2">{{ translate('export') }}</span>
                            </a>
                        </div>
                        @if($type != 'new-request' )
                        <a href="{{ route('vendor.products.stock-limit-list') }}" class="btn btn-info">
                            <i class="tio-add-circle"></i>
                            <span class="text">{{ translate('limited_Stocks') }}</span>
                        </a>
                        <a href="{{ route('vendor.products.add') }}" class="btn btn--primary">
                            <i class="tio-add"></i>
                            <span class="text">{{ translate('add_new_product') }}</span>
                        </a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table id="datatable"
                       class="table table-hover table-borderless table-thead-bordered table-nowrap table-align-middle card-table w-100 text-start">
                    <thead class="thead-light thead-50 text-capitalize">
                    <tr>
                        <th>{{ translate('SL') }}</th>
                        <th class="text-capitalize">{{ translate('product_name') }}</th>
                        <th class="text-center text-capitalize">{{ translate('product_type') }}</th>
                        <th class="text-center text-capitalize">{{ translate('unit_price') }}</th>
                        <th class="text-center text-capitalize">{{ translate('verify_status') }}</th>
                        @if($type != 'new-request' )
                        <th class="text-center text-capitalize">{{ translate('active_status') }}</th>
                        @endif
                        <th class="text-center">{{ translate('action') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($products as $key=>$product)
                        <tr>
                            <th scope="row">{{ $products->firstItem()+$key}}</th>
                            <td>
                                <a href="{{ route('vendor.products.view', [$product['id']]) }}"
                                   class="media align-items-center gap-2">
                                    <img src="{{ getStorageImages(path:$product->thumbnail_full_url,type:'backend-product')}}"
                                         class="avatar border object-fit-cover" alt="">
                                <div>
                                    <div class="media-body title-color hover-c1">
                                        {{ Str::limit($product['name'], 20) }}
                                    </div>
                                    @if($product?->clearanceSale)
                                        <div class="badge badge-soft-warning user-select-none">
                                            {{ translate('Clearance_Sale') }}
                                        </div>
                                    @endif
                                </div>
                                </a>
                            </td>
                            <td class="text-center">
                                {{ translate($product['product_type']) }}
                            </td>
                            <td class="text-center">
                                {{setCurrencySymbol(amount: usdToDefaultCurrency(amount: $product['unit_price']), currencyCode: getCurrencyCode()) }}
                            </td>
                            <td class="text-center">
                                @if($product->request_status == 0)
                                    <label class="badge badge-soft-warning">{{translate('pending')}}</label>
                                @elseif($product->request_status == 1)
                                    <label class="badge badge-soft-success">{{translate('approved')}}</label>
                                @elseif($product->request_status == 2)
                                    <label class="badge badge-soft-danger">{{translate('denied')}}</label>
                                @endif
                            </td>
                            @if($type != 'new-request' )
                                <td class="text-center">
                                    @php($productName = str_replace("'",'`',$product['name']))
                                    <form action="{{ route('vendor.products.status-update') }}" method="post" data-from="product-status"
                                          id="product-status{{ $product['id']}}-form" class="admin-product-status-form">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $product['id']}}">
                                        <label class="switcher mx-auto">
                                            <input type="checkbox" class="switcher_input toggle-switch-message"
                                                   name="status"
                                                   id="product-status{{ $product['id'] }}" value="1"
                                                   {{ $product['status'] == 1 ? 'checked' : '' }}
                                                   data-modal-id="toggle-status-modal"
                                                   data-toggle-id="product-status{{ $product['id'] }}"
                                                   data-on-image="product-status-on.png"
                                                   data-off-image="product-status-off.png"
                                                   data-on-title="{{ translate('Want_to_Turn_ON').' '.$productName.' '.translate('status') }}"
                                                   data-off-title="{{ translate('Want_to_Turn_OFF').' '.$productName.' '.translate('status') }}"
                                                   data-on-message="<p>{{ translate('if_enabled_this_product_will_be_available_on_the_website_and_customer_app') }}</p>"
                                                   data-off-message="<p>{{ translate('if_disabled_this_product_will_be_hidden_from_the_website_and_customer_app') }}</p>">
                                            <span class="switcher_control"></span>
                                        </label>
                                    </form>
                                </td>
                            @endif
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    @if($type != 'new-request' )
                                        <a class="btn btn-outline-info btn-sm square-btn"
                                           title="{{ translate('barcode') }}"
                                           href="{{ route('vendor.products.barcode', [$product['id']]) }}">
                                            <i class="tio-barcode"></i>
                                        </a>
                                        <a class="btn btn-outline-info btn-sm square-btn" title="{{ translate('view') }}"
                                           href="{{ route('vendor.products.view', [$product['id']]) }}">
                                            <i class="tio-invisible"></i>
                                        </a>
                                    @endif
                                    <a class="btn btn-outline--primary btn-sm square-btn"
                                       title="{{ translate('edit') }}"
                                       href="{{ route('vendor.products.update',[$product['id']]) }}">
                                        <i class="tio-edit"></i>
                                    </a>
                                    <span class="btn btn-outline-danger btn-sm square-btn delete-data"
                                          title="{{ translate('delete') }}"
                                          data-id="product-{{ $product['id']}}">
                                        <i class="tio-delete"></i>
                                    </span>
                                </div>
                                <form action="{{ route('vendor.products.delete',[$product['id']]) }}"
                                      method="post" id="product-{{ $product['id']}}">
                                    @csrf @method('delete')
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="table-responsive mt-4">
                <div class="px-4 d-flex justify-content-lg-end">
                    {{ $products->links() }}
                </div>
            </div>

            @if(count($products)==0)
                @include('layouts.back-end._empty-state',['text'=>'no_product_found'],['image'=>'default'])
            @endif
        </div>
    </div>
</div>