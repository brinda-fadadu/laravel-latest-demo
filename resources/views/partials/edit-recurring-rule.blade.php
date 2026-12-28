<div class="modal fade recurring-rule" id="recurring-rule" tabindex="-1" aria-labelledby="recurring-rule-label"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Recurring Rules</h5>
                    
                    <span class="close-btn" onclick="$('#recurring-rule').modal('hide');">&times;</span>
                </div>
                <div class="modal-body">

                    <div class="card">
                        <div class="card-body">
                            <div class="form-group">
                                <label for="is_recurring" class="title-color">{{ translate('Repeat Every') }}</label>
                                <select name="repeat_every" id="repeat_every" class="form-control">
                                    <option value="day">{{ translate('Day') }}</option>
                                    <option value="week">{{ translate('Week') }}</option>
                                    <option value="month">{{ translate('Month') }}</option>
                                    <option value="year">{{ translate('Year') }}</option>
                                </select>
                            </div>
                            <div class="yearly-options" style="display: none;">
                                <div class="form-group mb-3">
                                    <!-- On (specific month/day) -->
                                    <div class="form-check mb-2 d-flex align-items-center">
                                        <input class="form-check-input mt-0" type="radio" name="yearly_mode" id="yearly_on" value="on" checked>
                                        <label class="form-check-label ml-2" for="yearly_on">{{ translate('On') }}</label>
                                        <div class="d-inline-flex ml-3">
                                            <select name="yearly_on_month" id="yearly_on_month" class="form-control form-control-sm mr-2" style="width:auto;">
                                                @foreach([
                                                    1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'May',6=>'Jun',
                                                    7=>'Jul',8=>'Aug',9=>'Sep',10=>'Oct',11=>'Nov',12=>'Dec'
                                                ] as $mVal=>$mTxt)
                                                    <option value="{{ $mVal }}" {{ $mVal==10?'selected':'' }}>{{ translate($mTxt) }}</option>
                                                @endforeach
                                            </select>
                                            <select name="yearly_on_day" id="yearly_on_day" class="form-control form-control-sm" style="width:auto;">
                                                @for($i=1;$i<=31;$i++)
                                                    <option value="{{ $i }}" {{ $i==9?'selected':'' }}>{{ $i }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                    </div>

                                    <!-- On the (ordinal weekday of month) -->
                                    <div class="form-check d-flex align-items-center">
                                        <input class="form-check-input mt-0" type="radio" name="yearly_mode" id="yearly_on_the" value="on_the">
                                        <label class="form-check-label ml-2" for="yearly_on_the">{{ translate('On the') }}</label>
                                        <div class="d-inline-flex ml-3">
                                            <select name="yearly_ordinal" id="yearly_ordinal" class="form-control form-control-sm mr-2" style="width:auto;" disabled>
                                                <option value="first">{{ translate('First') }}</option>
                                                <option value="second">{{ translate('Second') }}</option>
                                                <option value="third">{{ translate('Third') }}</option>
                                                <option value="fourth">{{ translate('Fourth') }}</option>
                                                <option value="last">{{ translate('Last') }}</option>
                                            </select>
                                            <select name="yearly_weekday" id="yearly_weekday" class="form-control form-control-sm mr-2" style="width:auto;" disabled>
                                                @foreach(['sunday','monday','tuesday','wednesday','thursday','friday','saturday'] as $wd)
                                                    <option value="{{ $wd }}" {{ $wd=='thursday'?'selected':'' }}>{{ translate(ucfirst($wd)) }}</option>
                                                @endforeach
                                            </select>
                                            <span class="align-self-center mr-2 text-muted">{{ translate('of') }}</span>
                                            <select name="yearly_on_the_month" id="yearly_on_the_month" class="form-control form-control-sm" style="width:auto;" disabled>
                                                @foreach([
                                                    1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'May',6=>'Jun',
                                                    7=>'Jul',8=>'Aug',9=>'Sep',10=>'Oct',11=>'Nov',12=>'Dec'
                                                ] as $mVal=>$mTxt)
                                                    <option value="{{ $mVal }}" {{ $mVal==10?'selected':'' }}>{{ translate($mTxt) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- End -->
                                <div class="form-group mb-0">
                                    <label class="title-color d-block mb-1" for="end_type_yearly">{{ translate('End') }}</label>
                                    <div class="d-flex align-items-center">
                                        <select name="end_type_yearly" id="end_type_yearly" class="form-control form-control-sm mr-2" style="width:auto;">
                                            <option value="never" selected>{{ translate('Never') }}</option>
                                            <option value="after">{{ translate('After') }}</option>
                                            <option value="on">{{ translate('On') }}</option>
                                        </select>
                                        <input type="number" name="end_after_yearly" id="end_after_yearly" class="form-control form-control-sm mr-2" style="width:80px;display:none" value="5" min="1">
                                        <span class="text-muted mr-2" id="yearly_occurrences_text" style="display:none">{{ translate('occurrence(s)') }}</span>
                                        <input type="date" name="end_on_date_yearly" id="end_on_date_yearly" class="form-control form-control-sm" style="width:auto;display:none">
                                    </div>
                                </div>
                            </div>
                            <div class="monthly-options" style="display: none;">
                                <div class="form-group mb-3">
                                    <!-- On day -->
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="radio" name="monthly_type" id="monthly_on" value="on" checked>
                                        <label class="form-check-label" for="monthly_on">{{ translate('On day') }}</label>
                                        <div class="d-inline-flex ml-2 align-items-center">
                                            <select name="monthly_day" id="monthly_day" class="form-control form-control-sm mr-2" style="width:auto;">
                                                @for($i=1;$i<=31;$i++)
                                                    <option value="{{ $i }}" {{ $i==9?'selected':'' }}>{{ $i }}</option>
                                                @endfor
                                            </select>
                                            <span class="text-muted">{{ translate('of the month') }}</span>
                                        </div>
                                    </div>

                                    <!-- On the -->
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="monthly_type" id="monthly_on_the" value="on_the">
                                        <label class="form-check-label" for="monthly_on_the">{{ translate('On the') }}</label>
                                        <div class="d-inline-flex ml-2 align-items-center">
                                            <select name="monthly_ordinal" id="monthly_ordinal" class="form-control form-control-sm mr-2" style="width:auto;" disabled>
                                                <option value="first">{{ translate('First') }}</option>
                                                <option value="second" selected>{{ translate('Second') }}</option>
                                                <option value="third">{{ translate('Third') }}</option>
                                                <option value="fourth">{{ translate('Fourth') }}</option>
                                                <option value="last">{{ translate('Last') }}</option>
                                            </select>
                                            <select name="monthly_day_of_week" id="monthly_day_of_week" class="form-control form-control-sm mr-2" style="width:auto;" disabled>
                                                @foreach(['sunday','monday','tuesday','wednesday','thursday','friday','saturday'] as $wd)
                                                    <option value="{{ $wd }}" {{ $wd=='thursday'?'selected':'' }}>{{ translate(ucfirst($wd)) }}</option>
                                                @endforeach
                                            </select>
                                            <span class="text-muted">{{ translate('of the month') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- End -->
                                <div class="form-group mb-0">
                                    <label class="title-color mb-1">{{ translate('End') }}</label>
                                    <div class="d-flex align-items-center">
                                        <select name="end_type" id="end_type" class="form-control form-control-sm mr-2" style="width:auto;">
                                            <option value="never" selected>{{ translate('Never') }}</option>
                                            <option value="after">{{ translate('After') }}</option>
                                            <option value="on">{{ translate('On') }}</option>
                                        </select>
                                        <input type="number" name="end_after_occurrences" id="end_after_occurrences" class="form-control form-control-sm mr-2" style="width:80px;display:none" value="5" min="1">
                                        <span class="text-muted mr-2" id="occurrences_text" style="display:none">{{ translate('occurrence(s)') }}</span>
                                        <input type="date" name="end_on_date" id="end_on_date" class="form-control form-control-sm" style="width:auto;display:none">
                                    </div>
                                </div>
                            </div>
                            <div class="weekly-options" style="display: none;">
                                <div class="form-group mb-3">
                                    <label class="title-color d-block mb-2">{{ translate('On') }}</label>
                                    <div class="d-flex">
                                        @php $days=[['mon','M'],['tue','T'],['wed','W'],['thu','T'],['fri','F'],['sat','S'],['sun','S']]; @endphp
                                        @foreach($days as $d)
                                            <label class="day-pill mr-2 mb-0">
                                                <input type="checkbox" name="weekly_days[]" value="{{ $d[0] }}" {{ $d[0]=='thu'?'checked':'' }}>
                                                <span>{{ $d[1] }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- End -->
                                <div class="form-group mb-0">
                                    <label class="title-color mb-1">{{ translate('End') }}</label>
                                    <div class="d-flex align-items-center">
                                        <select name="end_type_weekly" id="end_type_weekly" class="form-control form-control-sm mr-2" style="width:auto;">
                                            <option value="never">{{ translate('Never') }}</option>
                                            <option value="after" selected>{{ translate('After') }}</option>
                                            <option value="on">{{ translate('On') }}</option>
                                        </select>
                                        <input type="number" name="end_after_weekly" id="end_after_weekly" class="form-control form-control-sm mr-2" style="width:80px;" value="5" min="1">
                                        <span class="text-muted mr-2" id="weekly_occ_text">{{ translate('occurrence(s)') }}</span>
                                        <input type="date" name="end_on_date_weekly" id="end_on_date_weekly" class="form-control form-control-sm" style="width:auto;display:none;">
                                    </div>
                                </div>
                            </div>
                            <div class="daily-options" style="display: none;">
                                <div class="form-group mb-3">
                                    <label class="title-color mb-1">{{ translate('Repeat Every') }}</label>
                                    <div class="d-flex align-items-center">
                                        <input type="number" name="repeat_every_daily" id="repeat_every_daily" class="form-control form-control-sm mr-2" style="width:80px" value="5" min="1">
                                        
                                    </div>
                                </div>
                                <div class="form-group mb-3">
                                    <label class="title-color mb-1">{{ translate('End') }}</label>
                                    <div class="d-flex align-items-center">
                                        <select name="end_type_daily" id="end_type_daily" class="form-control form-control-sm mr-2" style="width:auto">
                                            <option value="never">{{ translate('Never') }}</option>
                                            <option value="after" selected>{{ translate('After') }}</option>
                                            <option value="on">{{ translate('On') }}</option>
                                        </select>
                                        <input type="number" name="end_after_occurrences_daily" id="end_after_occurrences_daily" class="form-control form-control-sm mr-2" style="width:80px" value="5" min="1">
                                        <span class="text-muted mr-2" id="occurrences_text_daily">{{ translate('occurrence(s)') }}</span>
                                        <input type="date" name="end_on_date_daily" id="end_on_date_daily" class="form-control form-control-sm" style="width:auto;display:none">
                                    </div>
                                </div>

                            </div>
                        </div>

                        
                    </div>


                    <div class="row justify-content-end gap-3 mt-3 mx-1">
                        <button type="button"
                                class="btn btn--primary px-5 " onclick="$('#recurring-rule').modal('hide');">{{ translate('save') }}</button>
                    </div>
                </div>

            </div>
        </div>
    </div>


@push('css_or_js')
    <style>
        .day-pill { cursor:pointer; user-select:none; }
        .day-pill input { display:none; }
        .day-pill span{
            display:inline-flex;align-items:center;justify-content:center;
            width:40px;height:40px;border-radius:50%;
            background:#f1f3f5;font-weight:600;font-size:14px;color:#444;
            transition:.15s;border:2px solid transparent;
        }
        .day-pill input:checked + span { background:#0d6efd;color:#fff; }
        .day-pill span:hover { background:#e2e6ea; }
    </style>
@endpush

@push('script')
    <script src="{{ dynamicAsset(path: 'public/assets/back-end/js/vendor/recurring-request.js') }}"></script>
    <script>
        $(document).ready(function() {
            @if(isset($event) && $event->recurring_rule)
                var recurringRule = @json($event->recurring_rule);
                console.log('Recurring Rule:', recurringRule);
                setRecurringRuleValues(recurringRule);
            @endif
        });

        function setRecurringRuleValues(rule) {
            if (!rule) return;

            if (rule.repeat_every) {
                $('#repeat_every').val(rule.repeat_every).trigger('change');
            }

            switch(rule.repeat_every) {
                
                case 'day':
                    if (rule.daily.repeat_every_daily) {
                        $('#repeat_every_daily').val(rule.daily.repeat_every_daily);
                    }
                    if (rule.daily.end.type) {
                        $('#end_type_daily').val(rule.daily.end.type).trigger('change');
                    }
                    if (rule.daily.end.after) {
                        $('#end_after_occurrences_daily').val(rule.daily.end.after);

                        if (rule.daily.end.type === 'after') {
                            $('#end_after_daily').css('display', 'block');
                            $('#daily_occ_text').css('display', 'block');
                        }

                        if (rule.daily.end.type === 'never') {
                            $('#end_after_daily').css('display', 'none');
                        }
                    }
                    if (rule.daily.end.on) {
                        $('#end_on_date_daily').val(rule.daily.end.on);

                        if (rule.daily.end.type === 'on') {
                            $('#end_on_date_daily').css('display', 'block');
                            $('#end_after_daily').css('display', 'none');
                            $('#daily_occ_text').css('display', 'none');
                        } 
                    }
                    break;

                case 'week':
                    if (rule.weekly.days && Array.isArray(rule.weekly.days)) {
                        
                        $('input[name="weekly_days[]"]').prop('checked', false);
                        
                        rule.weekly.days.forEach(function(day) {
                            $('input[name="weekly_days[]"][value="' + day + '"]').prop('checked', true);
                        });
                    }
                    if (rule.weekly.end.type) {
                        $('#end_type_weekly').val(rule.weekly.end.type).trigger('change');
                    }
                    if (rule.weekly.end.after) {
                        $('#end_after_weekly').val(rule.weekly.end.after);
                        if (rule.weekly.end.type === 'after') {
                            $('#end_after_weekly').css('display', 'block');
                            $('#weekly_occ_text').css('display', 'block');
                        }

                        if (rule.weekly.end.type === 'never') {
                            $('#end_after_weekly').css('display', 'none');
                        }
                    }
                    if (rule.weekly.end.on) {
                        $('#end_on_date_weekly').val(rule.weekly.end.on);
                        if (rule.weekly.end.type === 'on') {
                            $('#end_on_date_weekly').css('display', 'block');
                            $('#end_after_weekly').css('display', 'none');
                            $('#weekly_occ_text').css('display', 'none');
                        } 
                    }
                    break;

                case 'month':
                    
                    if (rule.monthly.type) {
                        $('input[name="monthly_type"][value="' + rule.monthly.type + '"]').prop('checked', true);
                        
                        if (rule.monthly.type === 'on' && rule.monthly.day) {
                            $('#monthly_day').val(rule.monthly.day);
                        } else if (rule.monthly.type === 'on_the') {
                            // Enable the on_the fields
                            $('#monthly_ordinal, #monthly_day_of_week').prop('disabled', false);
                            if (rule.monthly.ordinal) {
                                $('#monthly_ordinal').val(rule.monthly.ordinal);
                            }
                            if (rule.monthly.day_of_week) {
                                $('#monthly_day_of_week').val(rule.monthly.day_of_week);
                            }
                        }
                    }
                    if (rule.monthly.end.type) {
                        $('#end_type').val(rule.monthly.end.type).trigger('change');
                    }
                    if (rule.monthly.end.after) {
                        $('#end_after_occurrences').val(rule.monthly.end.after);
                        if (rule.monthly.end.type === 'after') {
                            $('#end_after_occurrences').css('display', 'block');
                            $('#occurrences_text').css('display', 'block');
                        }
                    }
                    if (rule.monthly.end.on) {
                        $('#end_on_date').val(rule.monthly.end.on).trigger('change');
                        if (rule.monthly.end.type === 'on') {
                            $('#end_on_date').css('display', 'block');
                        }
                    }
                    break;

                case 'year':
                    if (rule.yearly.mode) {
                        $('input[name="yearly_mode"][value="' + rule.yearly.mode + '"]').prop('checked', true);

                        if (rule.yearly.mode === 'on') {
                            if (rule.yearly.on_month) {
                                $('#yearly_on_month').val(rule.yearly.on.month);
                            }
                            if (rule.yearly.on_day) {
                                $('#yearly_on_day').val(rule.yearly.on.day);
                            }
                        } else if (rule.yearly.mode === 'on_the') {
                            // Enable the on_the fields
                            $('#yearly_ordinal, #yearly_weekday, #yearly_on_the_month').prop('disabled', false);
                            if (rule.yearly.on_the.ordinal) {
                                $('#yearly_ordinal').val(rule.yearly.on_the.ordinal);
                            }
                            if (rule.yearly.on_the.weekday) {
                                $('#yearly_weekday').val(rule.yearly.on_the.weekday);
                            }
                            if (rule.yearly.on_the.month) {
                                $('#yearly_on_the_month').val(rule.yearly.on_the.month);
                            }
                        }
                    }
                    if (rule.yearly.end.type) {
                        $('#end_type_yearly').val(rule.yearly.end.type).trigger('change');
                    }
                    if (rule.yearly.end.type) {
                        $('#end_after_yearly').val(rule.yearly.end.after);
                        if (rule.yearly.end.type === 'after') {
                            $('#end_after_yearly').css('display', 'block');
                            $('#occurrences_text').css('display', 'block');
                        }
                    }
                    if (rule.yearly.end.type === 'on') {
                        $('#end_on_date_yearly').val(rule.yearly.end.on);

                         if (rule.yearly.end.type === 'on') {
                            $('#end_on_date_yearly').css('display', 'block');
                        }
                    }
                    break;
                default:
                    console.warn('Unknown repeat every type:', rule.repeat_every);
                    break;
            }
        }
    </script>
@endpush
