<x-flatpickr::style />
<div class="card mb-2">
    <div class="card-body">
        <form action="" id="form-data" method="GET">
            <h4 class="mb-3">{{translate('filter_Data')}}</h4>
            <div class="row gx-2 gy-3 align-items-center text-left">
                <div class="col-sm-6 col-md">
                    <div class="input-group input-group-custom input-group-merge">
                        <div class="input-group-prepend">
                            <div class="input-group-text">
                                <i class="tio-search"></i>
                            </div>
                        </div>
                        <input id="datatableSearch_" type="search" name="search"
                                class="form-control"
                                placeholder="{{ translate('search') }}"
                                aria-label="Search orders" value="{{ request('search') }}">
                    </div>
                </div>
                @if (request()->segment(count(request()->segments())) === 'rfqs')
                <div class="col-sm-6 col-md">
                    <div class="form-floating">
                        <select class="js-select2-custom form-control" name="ownership" id="ownership" data-placeholder="{{ translate('select_Ownership') }}">
                            <option value=""></option>
                            <option value="all" {{ request('ownership') === 'all' ? 'selected' : '' }}>{{ translate('all_Requests') }}</option>
                            <option value="my_requests" {{ request('ownership') === 'my_requests' ? 'selected' : '' }}>{{ translate('my_Requests') }}</option>
                            {{-- <option value="not_owned" {{ request('ownership') === 'not_owned' ? 'selected' : '' }}>{{ translate('not_owned') }}</option> --}}
                        </select>
                        <label for="Ownership">{{ translate('Ownership') }}</label>
                    </div>
                </div>
                @endif
                <div class="col-sm-6 col-md" id="to_div">
                    <div class="form-floating">
                        <select class="js-select2-custom form-control" name="type" id="type" data-placeholder="{{ translate('select_Type') }}">
                            <option value=""></option>
                            @foreach(units() as $unit)
                                <option value="{{ $unit }}" {{ request('type') === $unit ? 'selected' : '' }}>
                                    {{ $unit }}
                                </option>
                            @endforeach
                        </select>
                        <label for="type" class="title-color">{{ translate('type') }}</label>
                    </div>
                </div>
                <div class="col-sm-6 col-md" id="to_div">
                    <div class="form-floating">
                        <select class="js-select2-custom form-control" name="status" id="status" data-placeholder="{{ translate('select_Status') }}">
                            <option value=""></option>
                            <option value="posted" {{ request('status') == 'posted' ? 'selected' : '' }}>{{ translate('Posted') }}</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ translate('Pending') }}</option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>{{ translate('Rejected') }}</option>
                        </select>
                        <label for="status" class="title-color">{{ translate('status') }}</label>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-end flex-wrap gap-10 mt-3">
                <a href="{{ url()->current() }}" class="btn btn-secondary px-4">{{ translate('reset') }}</a>
                <button type="submit" class="btn btn--primary px-4 px-md-5">
                    {{ translate('show_Data') }}
                </button>
            </div>
        </form>
    </div>
</div>
<x-flatpickr::script />