<div class="card">
    <div class="card-body">
        <form action="{{ url()->current() }}" method="GET">
            <input type="hidden" value="{{ $request->input('status') }}" name="status">
            <div class="row gx-2">
                <div class="col-12">
                    <h4 class="mb-3">{{ translate('filter_Products') }}</h4>
                </div>

                <div class="col-sm-6 col-lg-4 col-xl-4">
                    <div class="form-group">
                        <label for="name" class="title-color">{{ translate('category') }}</label>
                        <select class="js-select2-custom form-control action-get-request-onchange" name="category_id"
                                data-url-prefix="{{ url('/vendor/products/get-categories?parent_id=') }}"
                                data-element-id="sub-category-select"
                                data-element-type="select">
                            <option value="{{ old('category_id') }}" selected
                                    disabled>{{ translate('select_category') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category['id'] }}"
                                    {{ $request->input('category_id') == $category['id'] ? 'selected' : '' }}>
                                    {{ $category['defaultName'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-4 col-xl-4">
                    <div class="form-group">
                        <label for="name" class="title-color">{{ translate('sub_Category') }}</label>
                        <select class="js-select2-custom form-control action-get-request-onchange" name="sub_category_id"
                                id="sub-category-select"
                                data-url-prefix="{{ url('/vendor/products/get-categories?parent_id=') }}"
                                data-element-id="sub-sub-category-select"
                                data-element-type="select">
                            <option value="{{$request->input('sub_category_id') != null ? $request->input('sub_category_id') : null}}"
                                    selected {{$request->input('sub_category_id') != null ? '' : 'disabled'}}>{{$request->input('sub_category_id') != null ? $subCategory['defaultName']: translate('select_Sub_Category') }}</option>
                        </select>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-4">
                    <div class="form-group">
                        <label for="name" class="title-color">{{ translate('sub_Sub_Category') }}</label>
                        <select class="js-select2-custom form-control" name="sub_sub_category_id"
                                id="sub-sub-category-select">
                            <option value="{{$request->input('sub_sub_category_id') != null ? $request->input('sub_sub_category_id') : null}}"
                                    selected {{$request->input('sub_sub_category_id') != null ? '' : 'disabled'}}>{{$request->input('sub_sub_category_id') != null ? $subSubCategory['defaultName'] : translate('select_Sub_Sub_Category') }}</option>
                        </select>
                    </div>
                </div>
                <div class="col-12">
                    <div class="d-flex gap-3 justify-content-end">
                        <input type="hidden" name="component" value="{{ $component ?? '' }}">
                        <input type="hidden" name="product_type" value="{{ $product_type ?? '' }}">
                        <input type="hidden" name="type" value="{{ $type ?? '' }}">
                        
                        @if($component === 'sourcing')
                            <a href="{{ route('vendor.sourcing.wholesale', ['component' => 'sourcing', 'product_type' => 'wholesale', 'type' => 'all']) }}"
                                class="btn btn-secondary px-5">
                                {{ translate('reset') }}
                            </a>
                        @else
                            <a href="{{ route('vendor.products.list', ['type'=>$type]) }}"
                            class="btn btn-secondary px-5">
                                {{ translate('reset') }}
                            </a>
                        @endif

                        <button type="submit" class="btn btn--primary px-5 action-get-element-type">
                            {{ translate('show_data') }}
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>