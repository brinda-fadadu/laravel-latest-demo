<div class="card mb-2">
    <div class="card-body py-2 px-3">
        <form action="" id="form-data" method="GET">
            <h6 class="mb-2">{{ translate('filter_Data') }}</h6>
            <div class="row gx-1 gy-2 text-left">
                <div class="col-sm-6 col-md">
                    <div class="form-group">
                        <label style="visibility: hidden;">&nbsp;</label>
                        <div class="input-group input-group-custom input-group-merge">
                            <div class="input-group-prepend">
                                <div class="input-group-text">
                                    <i class="tio-search"></i>
                                </div>
                            </div>
                            <input id="datatableSearch_" type="search" name="search"
                                class="form-control"
                                placeholder="{{ translate('search') }}"
                                aria-label="Search orders"
                                value="{{ request('search') }}">
                        </div>
                    </div>
                </div>
                @if(auth('seller')->check())
                    <div class="col-sm-6 col-md" id="from_div">
                        <div class="form-group">
                            <label>{{ translate('start_date') }}</label>
                            <x-flatpickr 
                                clearable
                                date-format="m/d/Y" 
                                placeholder="Start Date" 
                                :max-date="today()"
                                :value="$from ?? \Carbon\Carbon::now()->startOfYear()"
                                name="from"
                            />
                        </div>
                    </div>
                    <div class="col-sm-6 col-md" id="from_div">
                        <div class="form-group">
                            <label>{{ translate('end_date') }}</label>
                        
                            <x-flatpickr 
                                clearable
                                date-format="m/d/Y" 
                                placeholder="End Date" 
                                value="{{request('to') ?? null}}"
                                name="to"
                            />
                        </div>
                    </div>
                @endif

                <div class="col-sm-6 col-md">
                    <div class="form-group">
                        <label for="type">{{ translate('type') }}</label>
                        <select class="js-select2-custom form-control form-control" name="type" id="type"
                            data-placeholder="{{ translate('select_Type') }}">
                            <option value=""></option>
                            @foreach(units() as $unit)
                                <option value="{{ $unit }}" {{ request('type') === $unit ? 'selected' : '' }}>
                                    {{ $unit }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-sm-6 col-md">
                    <div class="form-group">
                        <label for="status">{{ translate('status') }}</label>
                        <select class="js-select2-custom form-control form-control" name="status" id="status"
                            data-placeholder="{{ translate('select_Status') }}">
                            <option value="posted" {{ request('status') == 'posted' ? 'selected' : '' }}>{{ translate('Posted') }}</option>
                            <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>{{ translate('Closed') }}</option>
                        </select>
                    </div>
                </div>
            </div>


            <div class="d-flex align-items-center justify-content-end flex-wrap gap-2 mt-2 mb-3">
                <a href="{{ url()->current() }}" class="btn btn-secondary btn-sm px-3">{{ translate('reset') }}</a>
                <button type="submit" class="btn btn--primary btn-sm px-3">
                    {{ translate('show_Data') }}
                </button>
            </div>
        </form>
    </div>
</div>