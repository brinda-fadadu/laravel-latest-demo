@if (!auth('admin')->check())
    <x-flatpickr::style />
@endif
<form id="form-data" method="GET">
    <h4 class="mb-3">{{ translate('filter_Data') }}</h4>
    <div class="d-flex flex-wrap gap-3 align-items-center text-{{ session('direction') === 'rtl' ? 'right' : 'left' }}">
        <div class="col-sm-6 col-md-3">
            <select class="form-control __form-control" name="date_type" id="date_type">
                @foreach (['this_year', 'this_month', 'this_week', 'today', 'custom_date'] as $type)
                    <option value="{{ $type }}" {{ $date_type === $type ? 'selected' : '' }}>
                        {{ translate($type) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-sm-6 col-md-3" id="from_div">
            <div class="form-floating">
                <x-flatpickr
                             clearable
                             date-format="m/d/Y"
                             placeholder="Start Date"
                             :max-date="today()"
                             :value="$from ?? today()"
                             name="from"
                             id="from_date" />
            </div>
        </div>

        <div class="col-sm-6 col-md-3" id="to_div">
            <div class="form-floating">
                <x-flatpickr
                             clearable
                             date-format="m/d/Y"
                             placeholder="End Date"
                             :max-date="today()->addDay()"
                             :value="$to ?? today()->addDay()"
                             name="to"
                             id="to_date" />
            </div>
        </div>

        @if (isset($actor_id))
            <div class="col-sm-6 col-md-3">
                <select class="js-select2-custom form-control __form-control" name="actor_id" id="actor_id">
                    <option class="text-center"
                            value="all" {{ $actor_id === 'all' ? 'selected' : '' }}>
                        {{ translate('all_User') }}
                    </option>
                    @foreach ($actors as $actor)
                        @if ($actor->causer?->name === null)
                            @continue
                        @endif
                        <option class="text-left text-capitalize"
                                value="{{ $actor->causer_id }}"
                                {{ $actor->causer_id === $actor_id ? 'selected' : '' }}>
                            {{ $actor->causer?->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endif

        @if(isset($log_type))
            <div class="col-sm-6 col-md-3">
                <select class="js-select2-custom form-control __form-control" name="log_type" id="log_type">
                    <option class="text-center"
                            value="all" {{ $log_type === 'all' ? 'selected' : '' }}>
                        {{ translate('all_Log_Type') }}
                    </option>
                    @foreach ($logTypes as $logType)
                        @if ($logType->log_name === null)
                            @continue
                        @endif
                        <option class="text-left text-capitalize"
                                value="{{ $logType->log_name }}"
                            {{ $logType->log_name === $log_type ? 'selected' : '' }}>
                            {{ $logType->log_name }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endif

        <div class="col-sm-6 col-md-3">
            <button type="submit" class="btn btn--primary px-4 w-100" id="formUrlChange"
                    data-action="{{ url()->current() }}">
                {{ translate('filter') }}
            </button>
        </div>
    </div>
</form>
@if (!auth('admin')->check())
    <x-flatpickr::script />
@endif

@push('script')
    <script>
        $('#from_date,#to_date').change(function() {
            let from_date = $('#from_date').val();
            let to_date = $('#to_date').val();
            if (from_date != '') {
                $('#to_date').attr('required', 'required');
            }
            if (to_date != '') {
                $('#from_date').attr('required', 'required');
            }
            if (from_date != '' && to_date != '') {
                const fromDate = new Date(from_date);
                const toDate = new Date(to_date);

                if (fromDate > toDate) {
                    $('#from_date').val('');
                    $('#to_date').val('');
                    toastr.error('Invalid date range!', Error, {
                        CloseButton: true,
                        ProgressBar: true
                    });
                }
            }

        })

        $("#date_type").change(function() {
            let val = $(this).val();
            $('#from_div').toggle(val === 'custom_date');
            $('#to_div').toggle(val === 'custom_date');

            if (val === 'custom_date') {
                $('#from_date').attr('required', 'required');
                $('#to_date').attr('required', 'required');
            } else {
                $('#from_date').val(null).removeAttr('required')
                $('#to_date').val(null).removeAttr('required')
            }
        }).change();
    </script>
@endpush
