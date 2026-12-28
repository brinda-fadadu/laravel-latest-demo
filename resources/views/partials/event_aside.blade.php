<div class="col-lg-3 mb-2 d-md-none d-sm-none d-xs-none">
    <div class="profile-aside-overlay d-lg-none"></div>
    {{-- <div class="__customer-sidebar user-profile-aside" > --}}
        <!--<div class="d-flex justify-content-end d-lg-none">
            <button class="profile-aside-close-btn btn"><i class="tio-clear fs-5"></i></button>
        </div>-->
        <div class="filter-container mt-4">
            {{-- <div class="search-box">
                <input type="text" placeholder="Search">
            </div>

            <div class="selected-filter">
                <span>Lorem Ipsum</span>
                <button class="remove-btn">&times;</button>
            </div> --}}
            <div class="filter-section">
                <div class="filter-title">
                    <span>Filter Options</span>

                </div>

                <div>
                </div>
                
                <form id="eventFilterForm" action="{{ route('events.index') }}" method="GET">
                    <ul class="filter-options">
                        <li>
                            <input type="text" name="search" class="form-control show border border-black" placeholder="Search Events" value="{{ request('search') }}">
                        </li>
                        <li>
                            <input type="radio" name="filter_by" value="all" id="all" class="show"
                                {{ (request('filter_by') == 'all' || request('filter_by') == '') ? 'checked' : '' }} {{ auth('customer')->check() ? '' : 'disabled' }}>
                            <label for="all">All </label>
                        </li>
                        <li>
                            <input type="radio" name="filter_by" value="going" id="going" class="show"
                                {{ request('filter_by') == 'going' ? 'checked' : '' }} {{ auth('customer')->check() ? '' : 'disabled' }}>
                            <label for="going">Going</label>
                        </li>
                        <li>
                            <input type="radio" name="filter_by" value="interested" id="interested" class="show"
                                {{ request('filter_by') == 'interested' ? 'checked' : '' }} {{ auth('customer')->check() ? '' : 'disabled' }}>
                            <label for="interested">Interested</label>
                        </li>
                        <li>
                            <input type="radio" name="filter_by" value="notinterested" id="not_interested"
                                class="show" {{ request('filter_by') == 'notinterested' ? 'checked' : '' }} {{ auth('customer')->check() ? '' : 'disabled' }}>
                            <label for="not_interested">Not Interested</label>
                        </li>

                        <!-- Sorting Options with Radio Buttons -->
                    
                        <div class="filter-title">
                            <span>Sort By:</span>
                        </div>
                        <li>
                            <input type="radio" name="sort_by" value="nearest_first" id="nearest_first" class="show"
                                {{ request('sort_by') == 'nearest_first' ? 'checked' : '' }}>
                            <label for="nearest_first">Nearest First</label>
                        </li>
                        <li>
                            <input type="radio" name="sort_by" value="farthest_first" id="farthest_first" class="show"
                                {{ request('sort_by') == 'farthest_first' ? 'checked' : '' }}>
                            <label for="farthest_first">Farthest First</label>
                        </li>
                        <li>
                            <input type="radio" name="sort_by" value="soonest_first" id="soonest_first" class="show"
                                {{ request('sort_by') == 'soonest_first' ? 'checked' : '' }}>
                            <label for="soonest_first">Soonest First</label>
                        </li>
                        <li>
                            <input type="radio" name="sort_by" value="most_popular" id="most_popular" class="show"
                                {{ request('sort_by') == 'most_popular' ? 'checked' : '' }}>
                            <label for="most_popular">Most Popular</label>
                        </li>
                        <li>
                            <input type="radio" name="sort_by" value="highest_attended" id="highest_attended" class="show"
                                {{ request('sort_by') == 'highest_attended' ? 'checked' : '' }}>
                            <label for="highest_attended">Highest Attended</label>
                        </li>
                        <li>
                            <input type="radio" name="sort_by" value="default" id="default" class="show"
                                {{ request('sort_by') == 'default' || request('sort_by') == '' ? 'checked' : '' }}>
                            <label for="default">Default</label>
                        </li>
                
                        <li>
                            <button type="submit" class="btn bg-black text-white w-100 mt-3">Apply</button>
                        </li>


                    </ul>
                </form>

                  <form id="eventFilterForm1" action="{{ route('events.index') }}" method="GET">
                    <ul class="filter-options">
                        <input type="hidden" name="filter_by" value="near_current_location">
                         <li>
                            <button id="current-location" class="btn btn--primary rounded-10 w-100" type="submit">
                                <i class="fa fa-location-arrow mr-2"></i>{{ translate('Current Location') }}
                            </button>
                        </li>

                    </ul>
                </form>


            </div>
        </div>
    {{-- </div> --}}
</div>


@push('script')
    <script>
        $(document).ready(function() {
            $('#current-location').on('click', function(e) {
                e.preventDefault(); 
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(function(position) {
                        var lat = position.coords.latitude;
                        var lng = position.coords.longitude;
                        $('#eventFilterForm1').append('<input type="hidden" name="lat" value="' + lat + '">');
                        $('#eventFilterForm1').append('<input type="hidden" name="lng" value="' + lng + '">');
                        $('#eventFilterForm1').submit();
                    }, function() {
                        console.log('Unable to retrieve your location.');
                    });
                } else {
                    console.log('Geolocation is not supported by this browser.');
                }
            });
        });
    </script>
    
@endpush
