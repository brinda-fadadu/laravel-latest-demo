@extends('layouts.back-end.app')

@section('title', translate('shop_Category'))

@section('content')
    <div class="content container-fluid">
        <div class="mb-3">
            <h2 class="h1 mb-0 d-flex gap-10">
                <img src="{{ dynamicAsset(path: 'public/assets/back-end/img/brand-setup.png') }}" alt="">
                {{ translate('producer_Category') }}
            </h2>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body text-start">
                        <form action="{{ route('admin.vendors.category.add') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <ul class="nav nav-tabs w-fit-content mb-4">
                                @foreach($languages as $lang)
                                    <li class="nav-item text-capitalize">
                                        <span
                                            class="nav-link form-system-language-tab cursor-pointer {{ $lang == $defaultLanguage? 'active':''}}"
                                            id="{{ $lang}}-link">
                                            {{ucfirst(getLanguageName($lang)).'('.strtoupper($lang).')'}}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div>
                                        @foreach($languages as $lang)
                                            <div
                                                class="form-group {{ $lang != $defaultLanguage ? 'd-none':''}} form-system-language-form"
                                                id="{{ $lang}}-form">
                                                <label class="title-color">{{ translate('category_Name') }}
                                                    <span
                                                        class="text-danger">*</span> ({{strtoupper($lang) }})</label>
                                                <input type="text" name="name[]" class="form-control"
                                                       placeholder="{{ translate('new_Category') }}" {{ $lang == $defaultLanguage? 'required':''}}>
                                            </div>
                                            <input type="hidden" name="lang[]" value="{{ $lang}}">
                                        @endforeach
                                    </div>
                                    <div class="form-group">
                                        <label class="title-color">{{ translate('primary_metric') }}<span
                                        class="text-danger">*</span></label>
                                        <input type="text" name="primary_metric" class="form-control"
                                               placeholder="{{ translate('primary_metric') }}">
                                    </div>
                                    <div class="form-group">
                                        <label class="title-color">{{ translate('secondary_metric') }}<span
                                        class="text-danger">*</span></label>
                                        <input type="text" name="secondary_metric" class="form-control"
                                               placeholder="{{ translate('secondary_metric') }}">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group h-75">
                                        <label class="title-color">{{ translate('description') }}<span
                                        class="text-danger">*</span></label>
                                        <textarea name="description" class="form-control h-100" rows="9"
                                                  placeholder="{{ translate('category_description') }}"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap gap-2 justify-content-end">
                                <button type="reset" id="reset"
                                        class="btn btn-secondary">{{ translate('reset') }}</button>
                                <button type="submit" class="btn btn--primary">{{ translate('submit') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-20" id="cate-table">
            <div class="col-md-12">
                <div class="card">
                    <div class="px-3 py-4">
                        <div class="d-flex flex-wrap justify-content-between gap-3 align-items-center">
                            <div class="">
                                <h5 class="text-capitalize d-flex gap-1">
                                    {{ translate('category_list') }}
                                    <span
                                        class="badge badge-soft-dark radius-50 fz-12">{{ $categories->total() }}</span>
                                </h5>
                            </div>
                            <div class="d-flex flex-wrap gap-3 align-items-center">
                                <form action="{{ url()->current() }}" method="GET">
                                    <div class="input-group input-group-custom input-group-merge">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">
                                                <i class="tio-search"></i>
                                            </div>
                                        </div>
                                        <input id="" type="search" name="searchValue" class="form-control"
                                               placeholder="{{ translate('search_by_category_name') }}"
                                               value="{{ request('searchValue') }}">
                                        <button type="submit"
                                                class="btn btn--primary">{{ translate('search') }}</button>
                                    </div>
                                </form>
                                <div class="dropdown">
                                    <a type="button" class="btn btn-outline--primary text-nowrap" href="{{ route('admin.vendors.category.export',['searchValue'=>request('searchValue')]) }}">
                                        <img width="14" src="{{dynamicAsset(path: 'public/assets/back-end/img/excel.png')}}" class="excel" alt="">
                                        <span class="ps-2">{{ translate('export') }}</span>
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="table-responsive">
                        <table
                            class="table table-hover table-borderless table-thead-bordered table-nowrap table-align-middle card-table w-100 text-start">
                            <thead class="thead-light thead-50 text-capitalize">
                            <tr>
                                <th>{{ translate('ID') }}</th>
                                <th class="text-center">{{ translate('icon') }}</th>
                                <th class="text-center">{{ translate('name') }}</th>
                                <th class="text-center">{{ translate('primary meteic') }}</th>
                                <th class="text-center">{{ translate('secondary meteic') }}</th>
                                <th class="text-center">{{ translate('action') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($categories as $key=>$category)
                                <tr>
                                    <td>{{ $category['id'] }}</td>
                                    <td class="text-center">
                                        <img src="{{ getStorageImages(path: $category['icon_full_url'], type: 'shop-category') }}"
                                             alt="{{ $category['name'] }}" class="w-50px h-50px">
                                    </td>
                                    <td class="text-center">
                                        {{ $category['name'] }}
                                    </td>
                                    <td class="text-center">{{ $category['primary_metric'] }}</td>
                                    <td class="text-center">{{ $category['secondary_metric'] }}</td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-10">
                                            <a class="btn btn-outline-info btn-sm square-btn "
                                               title="{{ translate('edit') }}"
                                               href="{{ route('admin.vendors.category.update',[$category['id']]) }}">
                                                <i class="tio-edit"></i>
                                            </a>
                                            <a class="btn btn-outline-danger btn-sm square-btn delete-vendor-category"
                                               title="{{ translate('delete') }}"
                                               id="{{ $category['id'] }}">
                                                <i class="tio-delete"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="table-responsive mt-4">
                        <div class="d-flex justify-content-lg-end">
                            {{ $categories->links() }}
                        </div>
                    </div>
                    @if(count($categories) == 0)
                        @include('layouts.back-end._empty-state',['text'=>'no_category_found'],['image'=>'default'])
                    @endif
                </div>
            </div>
        </div>
    </div>
    <span id="route-admin-vendor-category-delete" data-url="{{ route('admin.vendors.category.delete') }}"></span>
@endsection

@push('script')
    <script src="{{ dynamicAsset(path: 'public/assets/back-end/js/vendor-category.js') }}"></script>
@endpush
