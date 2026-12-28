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
@endpush
