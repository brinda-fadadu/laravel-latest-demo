<div class="w-100 d-flex flex-wrap gap-3 align-items-center">
    <h4 class="mb-0 mr-auto">
        {{ translate('total_Transactions') }}
        <span class="badge badge-soft-dark radius-50 fz-12">{{ $total }}</span>
    </h4>

    <form action="" method="GET" class="mb-0">
        <div class="input-group input-group-merge input-group-custom">
            <div class="input-group-prepend">
                <div class="input-group-text"><i class="tio-search"></i></div>
            </div>
            <input type="hidden" name="date_type" value="{{ request('date_type') }}">
            <input type="hidden" name="from" value="{{ request('from') }}">
            <input type="hidden" name="to" value="{{ request('to') }}">
            <input type="search" name="search" class="form-control"
                   placeholder="{{ translate($searchPlaceholder) }}"
                   value="{{ request('search') }}" required>
            <button type="submit" class="btn btn--primary">{{ translate('search') }}</button>
        </div>
    </form>

    <div>
        <a href="{{ route($downloadRoute, request()->all()) }}" class="btn btn-outline--primary text-nowrap btn-block">
            <i class="tio-file-text"></i>
            {{ translate('download_PDF') }}
        </a>
    </div>

    <div class="dropdown">
        <a class="btn btn-outline--primary text-nowrap"
           href="{{ route($exportRoute, request()->all()) }}">
            <img width="14" src="{{ dynamicAsset(path: 'public/assets/back-end/img/excel.png') }}" alt="excel"
                 class="excel">
            <span class="ps-2">{{ translate('export') }}</span>
        </a>
    </div>
</div>
