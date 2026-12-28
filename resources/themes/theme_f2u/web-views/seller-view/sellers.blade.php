@extends('layouts.front-end.app')

@section('title', request('filter') && request('filter') == 'top-vendors' ? translate('top_Stores') :
translate('all_Stores'))

@push('css_or_js')
    <x-seo-meta
        title="{{ request('filter') && request('filter') == 'top-vendors' ? 'Top Stores' : 'All Stores' }} | {{ $web_config['company_name'] }}"
        description="{{ meta_description('vendor_list') }}"
        image="{{ $web_config['web_logo']['path'] ?? '' }}"
        url="{{ url()->full() }}"
        keywords="vendors, stores, {{ $web_config['company_name'] }}, online shopping, ecommerce, local producers, trusted sellers, community"
        author="{{ $web_config['company_name'] }}"
        site_name="{{ $web_config['company_name'] }}"
        type="website"
        locale="en_US"
    />
<style>
    .store-map-container {
        height: calc(100vh - 150px);
        position: sticky;
        top: 80px;
    }

    #map {
        height: 100%;
        width: 100%;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .price-marker {
        background: white;
        border-radius: 20px;
        padding: 4px 10px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
        font-weight: 600;
        min-width: 65px;
        text-align: center;
        cursor: pointer;
    }

    .price-marker:hover {
        background: #222222;
        color: white;
        transform: scale(1.05);
        z-index: 10;
    }

    .map-fullscreen-btn {
        position: absolute;
        top: 10px;
        right: 10px;
        background: white;
        border-radius: 4px;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 10;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    .map-zoom-controls {
        position: absolute;
        right: 10px;
        top: 60px;
        display: flex;
        flex-direction: column;
        gap: 8px;
        z-index: 10;
    }

    .map-control-btn {
        background: white;
        border-radius: 4px;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        border: none;
    }

    .carousel-dots {
        position: absolute;
        bottom: 10px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 6px;
    }

    .carousel-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background-color: rgba(255, 255, 255, 0.7);
    }

    .carousel-dot.active {
        background-color: #fff;
    }

    @media (max-width: 991px) {
        .store-map-container {
            height: 400px;
            position: relative;
            top: 0;
            margin-bottom: 20px;
        }
    }

    /* Custom marker styles */
    .custom-marker {
        position: relative;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 3px solid;
        display: flex;
        align-items: center;
        justify-content: center;
        background: white;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
    }

    .custom-marker img {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        object-fit: cover;
    }

    .custom-marker.approved {
        border-color: #28a745;
    }

    .custom-marker.pending {
        border-color: #ffc107;
    }

    .custom-marker.rejected {
        border-color: #dc3545;
    }

    .custom-marker.suspended {
        border-color: #6c757d;
    }

    .custom-marker.operational::after {
        content: '';
        position: absolute;
        top: -2px;
        right: -2px;
        width: 8px;
        height: 8px;
        background: #28a745;
        border-radius: 50%;
        border: 2px solid white;
    }

    .custom-marker.closed::after {
        content: '';
        position: absolute;
        top: -2px;
        right: -2px;
        width: 8px;
        height: 8px;
        background: #dc3545;
        border-radius: 50%;
        border: 2px solid white;
    }
</style>
@endpush

@section('content')
<div class="container pb-5 {{ Session::get('direction') === 'rtl' ? 'rtl' : '' }}">
    <!-- Header -->
    <div class="bg-primary-light rounded-10 my-4 p-3 p-sm-4"
        data-bg-img="{{ theme_asset(path: 'assets/front-end/img/media/bg.png') }};background-size: 100%">
        <div class="row g-2 align-items-center">
            <div class="col-lg-5 col-md-12">
                <div class="d-flex flex-column gap-1 text-primary">
                    <h4 class="mb-0 text-start fw-bold text-primary text-uppercase">
                        {{ request('filter') && request('filter') == 'top-vendors' ? translate('top_Stores') : translate('all_Stores') }}
                    </h4>
                    <p class="fs-14 fw-semibold mb-0">
                        {{ translate('Find_your_desired_stores_and_shop_your_favourite_products') }}
                    </p>
                </div>
            </div>
             <div class="col-lg-7 col-md-12">
                <form id="search-form">
                    <!-- Mobile: Stack vertically -->
                    <div class="d-flex flex-column d-md-none gap-2">
                        <button id="current-location" class="btn btn--primary rounded-10 w-100" type="button">
                            <i class="fa fa-location-arrow mr-2"></i>{{ translate('Current Location') }}
                        </button>
                        <select id="state-filter" class="form-control rounded-10">
                            <option value="">{{ translate('Filter by State') }}</option>
                            <option value="AL">Alabama</option>
                            <option value="AK">Alaska</option>
                            <option value="AZ">Arizona</option>
                            <option value="AR">Arkansas</option>
                            <option value="CA">California</option>
                            <option value="CO">Colorado</option>
                            <option value="CT">Connecticut</option>
                            <option value="DE">Delaware</option>
                            <option value="FL">Florida</option>
                            <option value="GA">Georgia</option>
                            <option value="HI">Hawaii</option>
                            <option value="ID">Idaho</option>
                            <option value="IL">Illinois</option>
                            <option value="IN">Indiana</option>
                            <option value="IA">Iowa</option>
                            <option value="KS">Kansas</option>
                            <option value="KY">Kentucky</option>
                            <option value="LA">Louisiana</option>
                            <option value="ME">Maine</option>
                            <option value="MD">Maryland</option>
                            <option value="MA">Massachusetts</option>
                            <option value="MI">Michigan</option>
                            <option value="MN">Minnesota</option>
                            <option value="MS">Mississippi</option>
                            <option value="MO">Missouri</option>
                            <option value="MT">Montana</option>
                            <option value="NE">Nebraska</option>
                            <option value="NV">Nevada</option>
                            <option value="NH">New Hampshire</option>
                            <option value="NJ">New Jersey</option>
                            <option value="NM">New Mexico</option>
                            <option value="NY">New York</option>
                            <option value="NC">North Carolina</option>
                            <option value="ND">North Dakota</option>
                            <option value="OH">Ohio</option>
                            <option value="OK">Oklahoma</option>
                            <option value="OR">Oregon</option>
                            <option value="PA">Pennsylvania</option>
                            <option value="RI">Rhode Island</option>
                            <option value="SC">South Carolina</option>
                            <option value="SD">South Dakota</option>
                            <option value="TN">Tennessee</option>
                            <option value="TX">Texas</option>
                            <option value="UT">Utah</option>
                            <option value="VT">Vermont</option>
                            <option value="VA">Virginia</option>
                            <option value="WA">Washington</option>
                            <option value="WV">West Virginia</option>
                            <option value="WI">Wisconsin</option>
                            <option value="WY">Wyoming</option>
                            <option value="DC">District of Columbia</option>
                        </select>
                        <div class="input-group">
                            <input type="text" class="form-control rounded-10"
                                placeholder="{{ translate('Search_Store') }}" name="shop_name" id="shop-name">
                            <div class="input-group-append">
                                <button class="btn btn--primary rounded-10" type="button" id="btn-search-name">
                                    <i class="tio-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Desktop: Horizontal layout -->
                    <div class="d-none d-md-flex justify-content-end align-items-center gap-2">
                        <div class="flex-grow-1">
                            <button id="current-location-desktop" class="btn btn--primary rounded-10 w-100" type="button">
                                <i class="fa fa-location-arrow mr-2"></i>{{ translate('Current Location') }}
                            </button>
                        </div>
                        <div class="form-group mb-0">
                            <select id="state-filter-desktop" class="form-control rounded-10" style="min-width: 180px;">
                                <option value="">{{ translate('Filter by State') }}</option>
                                <option value="AL">Alabama</option>
                                <option value="AK">Alaska</option>
                                <option value="AZ">Arizona</option>
                                <option value="AR">Arkansas</option>
                                <option value="CA">California</option>
                                <option value="CO">Colorado</option>
                                <option value="CT">Connecticut</option>
                                <option value="DE">Delaware</option>
                                <option value="FL">Florida</option>
                                <option value="GA">Georgia</option>
                                <option value="HI">Hawaii</option>
                                <option value="ID">Idaho</option>
                                <option value="IL">Illinois</option>
                                <option value="IN">Indiana</option>
                                <option value="IA">Iowa</option>
                                <option value="KS">Kansas</option>
                                <option value="KY">Kentucky</option>
                                <option value="LA">Louisiana</option>
                                <option value="ME">Maine</option>
                                <option value="MD">Maryland</option>
                                <option value="MA">Massachusetts</option>
                                <option value="MI">Michigan</option>
                                <option value="MN">Minnesota</option>
                                <option value="MS">Mississippi</option>
                                <option value="MO">Missouri</option>
                                <option value="MT">Montana</option>
                                <option value="NE">Nebraska</option>
                                <option value="NV">Nevada</option>
                                <option value="NH">New Hampshire</option>
                                <option value="NJ">New Jersey</option>
                                <option value="NM">New Mexico</option>
                                <option value="NY">New York</option>
                                <option value="NC">North Carolina</option>
                                <option value="ND">North Dakota</option>
                                <option value="OH">Ohio</option>
                                <option value="OK">Oklahoma</option>
                                <option value="OR">Oregon</option>
                                <option value="PA">Pennsylvania</option>
                                <option value="RI">Rhode Island</option>
                                <option value="SC">South Carolina</option>
                                <option value="SD">South Dakota</option>
                                <option value="TN">Tennessee</option>
                                <option value="TX">Texas</option>
                                <option value="UT">Utah</option>
                                <option value="VT">Vermont</option>
                                <option value="VA">Virginia</option>
                                <option value="WA">Washington</option>
                                <option value="WV">West Virginia</option>
                                <option value="WI">Wisconsin</option>
                                <option value="WY">Wyoming</option>
                                <option value="DC">District of Columbia</option>
                            </select>
                        </div>
                        <div class="input-group" style="max-width: 250px;">
                            <input type="text" class="form-control rounded-10"
                                placeholder="{{ translate('Search_Store') }}" name="shop_name" id="shop-name-desktop">
                            <div class="input-group-append">
                                <button class="btn btn--primary rounded-10" type="button" id="btn-search-name-desktop">
                                    <i class="tio-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    @if (request('filter'))
                    <input type="hidden" name="filter">
                    @endif
                    <!-- Hidden inputs for map bounds -->
                </form>
            </div>
        </div>
    </div>

    <!-- Store count -->
    <div class="d-flex justify-content-between align-items-center mb-3">
       <div class="store-count">
            <span id="store-count-number"></span>
        </div>
        <div class="dropdown">
            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="sortDropdown">
                <a class="dropdown-item" href="{{ route('vendors', array_merge(request()->all(), ['order_by' => 'asc'])) }}">{{ translate('name').' ('.translate('a_to_z').')' }}</a>
                <a class="dropdown-item" href="{{ route('vendors', array_merge(request()->all(), ['order_by' => 'desc'])) }}">{{ translate('name').' ('.translate('z_to_a').')' }}</a>
                <a class="dropdown-item" href="{{ route('vendors', array_merge(request()->all(), ['order_by' => 'rating'])) }}">{{ translate('rating') }}</a>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <div class="row">

        <div class="col-lg-6 order-lg-1 order-2 mt-3">
            <div id="stores-container" class="row"></div>
            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                <div id="map-shops-pagination" class="d-none"></div>
            </div>
        </div>
        <div class="col-lg-6 order-lg-2 order-1">
            <div class="store-map-container">
                <div id="map"></div>
                <div class="map-fullscreen-btn" onclick="toggleFullscreenMap()">
                    <i class="fa fa-expand"></i>
                </div>
                <div class="map-zoom-controls">
                    <button class="map-control-btn" onclick="zoomIn()">
                        <i class="fa fa-plus"></i>
                    </button>
                    <button class="map-control-btn" onclick="zoomOut()">
                        <i class="fa fa-minus"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script src="{{dynamicAsset(path: 'public/assets/back-end/js/toastr.js')}}"></script>
<script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&callback=initMap" async defer></script>
<script>
    let map;
    let markers = [];
    let infoWindow;
    let bounds;
    let mapBoundsChangedTimer;
    let initialBoundsSet = false;
    let isProgrammaticUpdate = false;
    let prevBounds = null;
    let boundsThreshold = 0.0001;

    // Events data
    const events = @json($events ?? []);

    // Ensure modals render above the map in fullscreen
    function getModalContainer() {
        return document.fullscreenElement || document.body;
    }

    // Helper function to get operational status color
    function getOperationalColor(isOperational, isOpenToPublic) {
        if (isOpenToPublic && isOperational) {
            return '#28a745'; // Green for open to public and currently open
        } else if (isOpenToPublic && !isOperational) {
            return '#007bff'; // Blue for open to public but not currently open
        } else {
            return '#6c757d'; // Gray for not open to public
        }
    }

    // Helper function to create category-specific icons with map pin shape
    function createCategoryIcon(borderColor, categoryName, hasEvents = false) {
        const canvas = document.createElement('canvas');
        canvas.width = 50;
        canvas.height = 62; // Increased height for map pin shape
        const ctx = canvas.getContext('2d');

        // Draw map pin shape with border
        ctx.beginPath();
        // Map pin path: top point, rounded top, sides, pointed bottom
        ctx.moveTo(25, 2);
        ctx.quadraticCurveTo(6, 2, 6, 20); // Left side curve
        ctx.lineTo(6, 20);
        ctx.quadraticCurveTo(6, 38, 25, 50); // Left bottom curve
        ctx.lineTo(25, 50);
        ctx.quadraticCurveTo(44, 38, 44, 20); // Right bottom curve
        ctx.lineTo(44, 20);
        ctx.quadraticCurveTo(44, 2, 25, 2); // Right side curve
        ctx.closePath();

        // Fill with white and stroke with border color
        ctx.fillStyle = 'white';
        ctx.fill();
        ctx.strokeStyle = borderColor;
        ctx.lineWidth = 3;
        ctx.stroke();

        // Draw inner circle for category icon - balanced size for consistent icons
        ctx.beginPath();
        ctx.arc(25, 20, 16, 0, 2 * Math.PI);
        ctx.fillStyle = borderColor;
        ctx.fill();
        ctx.strokeStyle = 'white';
        ctx.lineWidth = 2;
        ctx.stroke();

        // Add event indicator if store has events
        if (hasEvents) {
            // Draw small orange circle in top-right corner
            ctx.beginPath();
            ctx.arc(38, 8, 6, 0, 2 * Math.PI);
            ctx.fillStyle = '#ff6b35';
            ctx.fill();
            ctx.strokeStyle = 'white';
            ctx.lineWidth = 2;
            ctx.stroke();

            // Draw calendar icon inside the event indicator
            ctx.fillStyle = 'white';
            ctx.font = '8px Arial';
            ctx.textAlign = 'center';
            ctx.fillText('📅', 38, 11);
        }

        // Draw category-specific icon with better visibility
        drawCategorySymbol(ctx, categoryName, 25, 20); // Pass center coordinates

        return canvas.toDataURL();
    }

    // Function to draw category-specific symbols
    function drawCategorySymbol(ctx, categoryName, centerX = 25, centerY = 20) {
        ctx.fillStyle = 'white';
        ctx.strokeStyle = 'white';
        ctx.lineWidth = 3;

        switch(categoryName.toLowerCase()) {
            case 'farm':
            case 'producer':
                // Draw wheat/plant symbol
                drawWheatSymbol(ctx, centerX, centerY);
                break;
            case 'restaurant':
                // Draw fork and knife
                drawRestaurantSymbol(ctx, centerX, centerY);
                break;
            case 'brewery':
                // Draw beer mug
                drawBeerSymbol(ctx, centerX, centerY);
                break;
            case 'winery':
                // Draw wine glass
                drawWineSymbol(ctx, centerX, centerY);
                break;
            case 'distillery':
                // Draw bottle
                drawBottleSymbol(ctx, centerX, centerY);
                break;
            case 'grocery':
            case 'retailer':
                // Draw shopping cart
                drawShoppingCartSymbol(ctx, centerX, centerY);
                break;
            case 'processor':
            case 'manufacturer':
                // Draw factory/gear
                drawFactorySymbol(ctx, centerX, centerY);
                break;
            case 'distributor':
                // Draw truck
                drawTruckSymbol(ctx, centerX, centerY);
                break;
            case 'craftsman':
                // Draw hammer
                drawHammerSymbol(ctx, centerX, centerY);
                break;
            case 'fishery':
            case 'fisher':
                // Draw fish
                drawFishSymbol(ctx, centerX, centerY);
                break;
            case 'meadery':
                // Draw honey bee
                drawBeeSymbol(ctx, centerX, centerY);
                break;
            case 'farmers market':
            case 'farmers market stand':
                // Draw market stall
                drawMarketSymbol(ctx, centerX, centerY);
                break;
            default:
                // Draw generic store symbol
                drawStoreSymbol(ctx, centerX, centerY);
                break;
        }
    }

    // Helper function to adjust coordinates for new center
    function adjustCoords(x, y, centerX, centerY) {
        const offsetX = centerX - 25; // Original center was 25
        const offsetY = centerY - 20; // Original center was 20
        return { x: x + offsetX, y: y + offsetY };
    }

    // Category-specific drawing functions
    function drawWheatSymbol(ctx, centerX = 25, centerY = 20) {
        // Draw wheat stalks - standardized size
        ctx.beginPath();
        const coords1 = adjustCoords(22, 28, centerX, centerY);
        const coords2 = adjustCoords(22, 12, centerX, centerY);
        const coords3 = adjustCoords(25, 28, centerX, centerY);
        const coords4 = adjustCoords(25, 10, centerX, centerY);
        const coords5 = adjustCoords(28, 28, centerX, centerY);
        const coords6 = adjustCoords(28, 12, centerX, centerY);

        ctx.moveTo(coords1.x, coords1.y);
        ctx.lineTo(coords2.x, coords2.y);
        ctx.moveTo(coords3.x, coords3.y);
        ctx.lineTo(coords4.x, coords4.y);
        ctx.moveTo(coords5.x, coords5.y);
        ctx.lineTo(coords6.x, coords6.y);
        ctx.stroke();

        // Draw wheat heads - standardized size
        ctx.beginPath();
        const head1 = adjustCoords(22, 10, centerX, centerY);
        const head2 = adjustCoords(25, 8, centerX, centerY);
        const head3 = adjustCoords(28, 10, centerX, centerY);

        ctx.arc(head1.x, head1.y, 1.5, 0, 2 * Math.PI);
        ctx.arc(head2.x, head2.y, 1.5, 0, 2 * Math.PI);
        ctx.arc(head3.x, head3.y, 1.5, 0, 2 * Math.PI);
        ctx.fill();
    }

    function drawRestaurantSymbol(ctx, centerX = 25, centerY = 20) {
        // Draw fork - standardized size
        ctx.beginPath();
        const fork1 = adjustCoords(22, 12, centerX, centerY);
        const fork2 = adjustCoords(22, 28, centerX, centerY);
        const fork3 = adjustCoords(21, 12, centerX, centerY);
        const fork4 = adjustCoords(23, 12, centerX, centerY);
        const fork5 = adjustCoords(21, 14, centerX, centerY);
        const fork6 = adjustCoords(23, 14, centerX, centerY);

        ctx.moveTo(fork1.x, fork1.y);
        ctx.lineTo(fork2.x, fork2.y);
        ctx.moveTo(fork3.x, fork3.y);
        ctx.lineTo(fork4.x, fork4.y);
        ctx.moveTo(fork5.x, fork5.y);
        ctx.lineTo(fork6.x, fork6.y);
        ctx.stroke();

        // Draw knife - standardized size
        ctx.beginPath();
        const knife1 = adjustCoords(28, 12, centerX, centerY);
        const knife2 = adjustCoords(29, 14, centerX, centerY);
        const knife3 = adjustCoords(29, 28, centerX, centerY);

        ctx.moveTo(knife1.x, knife1.y);
        ctx.lineTo(knife2.x, knife2.y);
        ctx.lineTo(knife3.x, knife3.y);
        ctx.stroke();
    }

    function drawBeerSymbol(ctx, centerX = 25, centerY = 20) {
        // Draw beer mug - standardized size
        ctx.beginPath();
        ctx.rect(21, 24, 8, 6);
        ctx.stroke();

        // Draw handle
        ctx.beginPath();
        ctx.arc(31, 27, 2, 0, Math.PI);
        ctx.stroke();

        // Draw foam
        ctx.beginPath();
        ctx.arc(25, 20, 2, 0, 2 * Math.PI);
        ctx.fill();
    }

    function drawWineSymbol(ctx, centerX = 25, centerY = 20) {
        // Draw wine glass - standardized size
        ctx.beginPath();
        ctx.moveTo(21, 16);
        ctx.lineTo(29, 16);
        ctx.lineTo(28, 26);
        ctx.lineTo(22, 26);
        ctx.closePath();
        ctx.stroke();

        // Draw stem
        ctx.beginPath();
        ctx.moveTo(25, 26);
        ctx.lineTo(25, 30);
        ctx.stroke();
    }

    function drawBottleSymbol(ctx, centerX = 25, centerY = 20) {
        // Draw bottle - standardized size
        ctx.beginPath();
        ctx.rect(21, 18, 8, 12);
        ctx.stroke();

        // Draw cap
        ctx.beginPath();
        ctx.rect(19, 14, 12, 4);
        ctx.fill();
    }

    function drawShoppingCartSymbol(ctx, centerX = 25, centerY = 20) {
        // Draw cart wheels - standardized size
        ctx.beginPath();
        ctx.arc(22, 30, 2, 0, 2 * Math.PI);
        ctx.arc(28, 30, 2, 0, 2 * Math.PI);
        ctx.stroke();

        // Draw basket - standardized size
        ctx.beginPath();
        ctx.moveTo(19, 18);
        ctx.lineTo(31, 18);
        ctx.lineTo(30, 12);
        ctx.lineTo(20, 12);
        ctx.closePath();
        ctx.stroke();
    }

    function drawFactorySymbol(ctx, centerX = 25, centerY = 20) {
        // Draw factory building - standardized size
        ctx.beginPath();
        ctx.rect(21, 24, 8, 6);
        ctx.stroke();

        // Draw chimney
        ctx.beginPath();
        ctx.rect(25, 20, 2, 4);
        ctx.fill();

        // Draw smoke
        ctx.beginPath();
        ctx.arc(26, 18, 1.5, 0, 2 * Math.PI);
        ctx.arc(27, 16, 1.5, 0, 2 * Math.PI);
        ctx.fill();
    }

    function drawTruckSymbol(ctx, centerX = 25, centerY = 20) {
        // Draw truck body - bigger and clearer
        ctx.beginPath();
        ctx.rect(18, 20, 16, 8);
        ctx.stroke();

        // Draw wheels
        ctx.beginPath();
        ctx.arc(22, 30, 3, 0, 2 * Math.PI);
        ctx.arc(30, 30, 3, 0, 2 * Math.PI);
        ctx.stroke();
    }

    function drawHammerSymbol(ctx, centerX = 25, centerY = 20) {
        // Draw hammer handle - bigger and clearer
        ctx.beginPath();
        ctx.moveTo(22, 15);
        ctx.lineTo(22, 30);
        ctx.stroke();

        // Draw hammer head
        ctx.beginPath();
        ctx.rect(18, 12, 8, 4);
        ctx.fill();
    }

    function drawFishSymbol(ctx, centerX = 25, centerY = 20) {
        // Draw fish body - bigger and clearer
        ctx.beginPath();
        ctx.ellipse(25, 25, 6, 3, 0, 0, 2 * Math.PI);
        ctx.stroke();

        // Draw tail
        ctx.beginPath();
        ctx.moveTo(19, 25);
        ctx.lineTo(12, 22);
        ctx.lineTo(12, 28);
        ctx.closePath();
        ctx.fill();
    }

    function drawBeeSymbol(ctx, centerX = 25, centerY = 20) {
        // Draw bee body - bigger and clearer
        ctx.beginPath();
        ctx.ellipse(25, 25, 4, 3, 0, 0, 2 * Math.PI);
        ctx.stroke();

        // Draw wings
        ctx.beginPath();
        ctx.arc(22, 22, 2, 0, 2 * Math.PI);
        ctx.arc(28, 22, 2, 0, 2 * Math.PI);
        ctx.stroke();
    }

    function drawMarketSymbol(ctx, centerX = 25, centerY = 20) {
        // Draw market stall - bigger and clearer
        ctx.beginPath();
        ctx.moveTo(18, 30);
        ctx.lineTo(25, 15);
        ctx.lineTo(32, 30);
        ctx.closePath();
        ctx.stroke();

        // Draw posts
        ctx.beginPath();
        ctx.moveTo(20, 30);
        ctx.lineTo(20, 35);
        ctx.moveTo(30, 30);
        ctx.lineTo(30, 35);
        ctx.stroke();
    }

    function drawStoreSymbol(ctx, centerX = 25, centerY = 20) {
        // Draw generic store building - bigger and clearer
        ctx.beginPath();
        ctx.rect(18, 20, 14, 10);
        ctx.stroke();

        // Draw door
        ctx.beginPath();
        ctx.rect(22, 25, 6, 5);
        ctx.stroke();

        // Draw roof
        ctx.beginPath();
        ctx.moveTo(18, 20);
        ctx.lineTo(25, 12);
        ctx.lineTo(32, 20);
        ctx.stroke();
    }

    const stateCoordinates = {
        'AL': {
            center: {
                lat: 32.806671,
                lng: -86.791130
            },
            zoom: 7
        },
        'AK': {
            center: {
                lat: 61.370716,
                lng: -152.404419
            },
            zoom: 3
        },
        'AZ': {
            center: {
                lat: 33.729759,
                lng: -111.431221
            },
            zoom: 7
        },
        'AR': {
            center: {
                lat: 34.969704,
                lng: -92.373123
            },
            zoom: 7
        },
        'CA': {
            center: {
                lat: 36.116203,
                lng: -119.681564
            },
            zoom: 5.5
        },
        'CO': {
            center: {
                lat: 39.059811,
                lng: -105.311104
            },
            zoom: 7
        },
        'CT': {
            center: {
                lat: 41.597782,
                lng: -72.755371
            },
            zoom: 8.5
        },
        'DE': {
            center: {
                lat: 39.318523,
                lng: -75.507141
            },
            zoom: 8.5
        },
        'FL': {
            center: {
                lat: 27.766279,
                lng: -81.686783
            },
            zoom: 6.5
        },
        'GA': {
            center: {
                lat: 33.040619,
                lng: -83.643074
            },
            zoom: 7
        },
        'HI': {
            center: {
                lat: 21.094318,
                lng: -157.498337
            },
            zoom: 6.5
        },
        'ID': {
            center: {
                lat: 44.240459,
                lng: -114.478828
            },
            zoom: 6
        },
        'IL': {
            center: {
                lat: 40.349457,
                lng: -88.986137
            },
            zoom: 6.5
        },
        'IN': {
            center: {
                lat: 39.849426,
                lng: -86.258278
            },
            zoom: 7
        },
        'IA': {
            center: {
                lat: 42.011539,
                lng: -93.210526
            },
            zoom: 7
        },
        'KS': {
            center: {
                lat: 38.526600,
                lng: -96.726486
            },
            zoom: 7
        },
        'KY': {
            center: {
                lat: 37.668140,
                lng: -84.670067
            },
            zoom: 7
        },
        'LA': {
            center: {
                lat: 31.169546,
                lng: -91.867805
            },
            zoom: 7
        },
        'ME': {
            center: {
                lat: 44.693947,
                lng: -69.381927
            },
            zoom: 7
        },
        'MD': {
            center: {
                lat: 39.063946,
                lng: -76.802101
            },
            zoom: 7.5
        },
        'MA': {
            center: {
                lat: 42.230171,
                lng: -71.530106
            },
            zoom: 8
        },
        'MI': {
            center: {
                lat: 43.326618,
                lng: -84.536095
            },
            zoom: 6.5
        },
        'MN': {
            center: {
                lat: 45.694454,
                lng: -93.900192
            },
            zoom: 6
        },
        'MS': {
            center: {
                lat: 32.741646,
                lng: -89.678696
            },
            zoom: 7
        },
        'MO': {
            center: {
                lat: 38.456085,
                lng: -92.288368
            },
            zoom: 7
        },
        'MT': {
            center: {
                lat: 46.921925,
                lng: -110.454353
            },
            zoom: 6
        },
        'NE': {
            center: {
                lat: 41.125370,
                lng: -98.268082
            },
            zoom: 7
        },
        'NV': {
            center: {
                lat: 38.313515,
                lng: -117.055374
            },
            zoom: 6
        },
        'NH': {
            center: {
                lat: 43.452492,
                lng: -71.563896
            },
            zoom: 7.5
        },
        'NJ': {
            center: {
                lat: 40.298904,
                lng: -74.521011
            },
            zoom: 7.5
        },
        'NM': {
            center: {
                lat: 34.840515,
                lng: -106.248482
            },
            zoom: 6.5
        },
        'NY': {
            center: {
                lat: 42.165726,
                lng: -74.948051
            },
            zoom: 7
        },
        'NC': {
            center: {
                lat: 35.630066,
                lng: -79.806419
            },
            zoom: 7
        },
        'ND': {
            center: {
                lat: 47.528912,
                lng: -99.784012
            },
            zoom: 7
        },
        'OH': {
            center: {
                lat: 40.388783,
                lng: -82.764915
            },
            zoom: 7
        },
        'OK': {
            center: {
                lat: 35.565342,
                lng: -96.928917
            },
            zoom: 7
        },
        'OR': {
            center: {
                lat: 44.572021,
                lng: -122.070938
            },
            zoom: 7
        },
        'PA': {
            center: {
                lat: 40.590752,
                lng: -77.209755
            },
            zoom: 7
        },
        'RI': {
            center: {
                lat: 41.680893,
                lng: -71.511780
            },
            zoom: 9
        },
        'SC': {
            center: {
                lat: 33.856892,
                lng: -80.945007
            },
            zoom: 7
        },
        'SD': {
            center: {
                lat: 44.299782,
                lng: -99.438828
            },
            zoom: 7
        },
        'TN': {
            center: {
                lat: 35.747845,
                lng: -86.692345
            },
            zoom: 7
        },
        'TX': {
            center: {
                lat: 31.054487,
                lng: -97.563461
            },
            zoom: 5.5
        },
        'UT': {
            center: {
                lat: 40.150032,
                lng: -111.862434
            },
            zoom: 7
        },
        'VT': {
            center: {
                lat: 44.045876,
                lng: -72.710686
            },
            zoom: 7.5
        },
        'VA': {
            center: {
                lat: 37.769337,
                lng: -78.169968
            },
            zoom: 7
        },
        'WA': {
            center: {
                lat: 47.400902,
                lng: -121.490494
            },
            zoom: 6.5
        },
        'WV': {
            center: {
                lat: 38.491226,
                lng: -80.954453
            },
            zoom: 7
        },
        'WI': {
            center: {
                lat: 44.268543,
                lng: -89.616508
            },
            zoom: 7
        },
        'WY': {
            center: {
                lat: 42.755966,
                lng: -107.302490
            },
            zoom: 7
        },
        'DC': {
            center: {
                lat: 38.897438,
                lng: -77.026817
            },
            zoom: 11
        }
    };

    async function initMap() {
        map = new google.maps.Map(document.getElementById("map"), {
            center: {
                lat: 39.8283,
                lng: -98.5795
            },
            zoom: 4,
            mapTypeControl: false,
            streetViewControl: false,
            fullscreenControl: false,
            zoomControl: false,
            styles: [{
                    "featureType": "administrative",
                    "elementType": "labels.text.fill",
                    "stylers": [{
                        "color": "#444444"
                    }]
                },
                {
                    "featureType": "landscape",
                    "elementType": "all",
                    "stylers": [{
                        "color": "#f2f2f2"
                    }]
                },
                {
                    "featureType": "poi",
                    "elementType": "all",
                    "stylers": [{
                        "visibility": "off"
                    }]
                },
                {
                    "featureType": "road",
                    "elementType": "all",
                    "stylers": [{
                        "saturation": -100
                    }, {
                        "lightness": 45
                    }]
                },
                {
                    "featureType": "road.highway",
                    "elementType": "all",
                    "stylers": [{
                        "visibility": "simplified"
                    }]
                },
                {
                    "featureType": "road.arterial",
                    "elementType": "labels.icon",
                    "stylers": [{
                        "visibility": "off"
                    }]
                },
                {
                    "featureType": "transit",
                    "elementType": "all",
                    "stylers": [{
                        "visibility": "off"
                    }]
                },
                {
                    "featureType": "water",
                    "elementType": "all",
                    "stylers": [{
                        "color": "#b3e4f8"
                    }, {
                        "visibility": "on"
                    }]
                }
            ]
        });

        infoWindow = new google.maps.InfoWindow();
        bounds = new google.maps.LatLngBounds();

        map.initialBoundsSet = false;
        map.userInteraction = false;

        map.addListener('dragstart', function() {
            map.userInteraction = true;
            clearTimeout(mapBoundsChangedTimer);
            document.getElementById('state-filter').value = '';
        });

        map.addListener('zoom_changed', function() {
            if (!isProgrammaticUpdate) {
                map.userInteraction = true;
                clearTimeout(mapBoundsChangedTimer);
            }
        });

        map.addListener('idle', function() {
            // Don't trigger during search operations or when already fetching
            if (window.isSearching || window.isFetchingShops) {
                return;
            }
            // Clear any existing timer to debounce calls
            clearTimeout(mapBoundsChangedTimer);

            // Check if this is the first idle event (initial load)
            if (!window.hasLoadedInitialData) {
                // Load immediately on first idle event
                fetchShopsInView();
                updateShownStores();
                window.hasLoadedInitialData = true;
            } else if (!isProgrammaticUpdate && map.userInteraction) {
                showMapLoading(false);

                // Debounce subsequent calls to prevent flicker
                mapBoundsChangedTimer = setTimeout(() => {
                    fetchShopsInView();
                    updateShownStores();
                    map.userInteraction = false;
                }, 300);
            }
        });

        await createMapLoadingIndicator();
        // Let the map idle event handle the initial load
        await showStoresLoading(true);
    }

    function fetchShopsByState(stateCode) {
        if (!stateCode || !stateCoordinates[stateCode]) return;

        const stateInfo = stateCoordinates[stateCode];
        showMapLoading(true);
        showStoresLoading(true);

        isProgrammaticUpdate = true;

        map.setCenter(stateInfo.center);
        map.setZoom(stateInfo.zoom);

        const latSpread = 4 / Math.pow(1.5, stateInfo.zoom - 4);
        const lngSpread = 6 / Math.pow(1.5, stateInfo.zoom - 4);

        const bounds = map.getBounds();
        if (!bounds) {
            const latSpread = 4 / Math.pow(1.5, stateInfo.zoom - 4);
            const lngSpread = 6 / Math.pow(1.5, stateInfo.zoom - 4);

            var ne_lat = stateInfo.center.lat + latSpread;
            var ne_lng = stateInfo.center.lng + lngSpread;
            var sw_lat = stateInfo.center.lat - latSpread;
            var sw_lng = stateInfo.center.lng - lngSpread;
        } else {
            const ne = bounds.getNorthEast();
            const sw = bounds.getSouthWest();
            var ne_lat = ne.lat();
            var ne_lng = ne.lng();
            var sw_lat = sw.lat();
            var sw_lng = sw.lng();
        }

        const params = new URLSearchParams({
            state: stateCode,
            ne_lat: ne_lat,
            ne_lng: ne_lng,
            sw_lat: sw_lat,
            sw_lng: sw_lng,
            limit: 50
        });

        // Add search parameter if available
        const searchInput = document.getElementById('shop-name');
        if (searchInput && searchInput.value.trim() !== '') {
            params.append('search', searchInput.value);
        }
        updateShopCount(-1);

        $.ajax({
            url: '/vendors/shops/map',
            method: 'GET',
            data: params.toString(),
            success: function(response) {
                if (response.status === 'success') {
                    isProgrammaticUpdate = true;

                    clearMarkers();
                    updateShopCount(response.total);
                    addShopMarkers(response.allShops);
                    addEventMarkers();

                    updateShopListUI(response.shops);
                    updatePagination(response.pagination);

                    map.setCenter(stateInfo.center);
                    map.setZoom(stateInfo.zoom);

                    setTimeout(() => {
                        isProgrammaticUpdate = false;
                    }, 2000);
                }
            },
            error: function(xhr) {
                console.error('Error fetching shops for state:', xhr);
            },
            complete: function() {
                showMapLoading(false);
                showStoresLoading(false);
            }
        });
    }

    // function addShopMarkersWithoutFitting(shops) {
    //     if (!shops || !shops.length) return;
    //     shops.forEach(shop => {
    //         if (shop.latitude && shop.longitude &&
    //             shop.latitude !== '0' && shop.longitude !== '0') {

    //             const imageUrl = shop.image_full_url ? shop.image_full_url : "{{ asset('public/assets/back-end/img/160x160/img1.jpg') }}";
    //             const bannerUrl = shop.banner_full_url ? shop.banner_full_url : imageUrl;

    //             addMarker({
    //                 id: shop.id,
    //                 position: {
    //                     lat: Number(shop.latitude),
    //                     lng: Number(shop.longitude)
    //                 },
    //                 icon: shop.businessCategory?.icon ?
    //                     "{{ asset('storage/shop-category') }}/" + shop.businessCategory.icon : null,
    //                 title: shop.name || '',
    //                 image: imageUrl,
    //                 bannerImage: bannerUrl,
    //                 rating: shop.avg_rating || 0,
    //                 reviewCount: shop.rating_count || 0,
    //                 address: shop.address || '',
    //                 productsCount: shop.products_count || 0,
    //                 slugUrl: `/shop/${shop.slug}` || '#'
    //             });
    //         }
    //     });

    //     // Update shop count
    //   //  updateShopCount(markers.length);
    // }

    // function centerMapOnState(stateCode) {
    //     if (!map || !stateCoordinates[stateCode]) return;

    //     isProgrammaticUpdate = true;

    //     const stateInfo = stateCoordinates[stateCode];

    //     map.setCenter(stateInfo.center);
    //     map.setZoom(stateInfo.zoom);

    //     setTimeout(() => {
    //         // Reset the flag after a delay
    //         setTimeout(() => {
    //             isProgrammaticUpdate = false;
    //             fetchShopsInView();
    //             fetchShopsInView2();
    //         }, 1000);
    //     }, 500);
    // }

    function createMapLoadingIndicator() {
        // Create loading indicator if it doesn't exist
        if (!document.getElementById('map-loading')) {
            const loadingElement = document.createElement('div');
            loadingElement.id = 'map-loading';
            loadingElement.innerHTML = '<div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>';
            loadingElement.style.position = 'absolute';
            loadingElement.style.top = '50%';
            loadingElement.style.left = '50%';
            loadingElement.style.transform = 'translate(-50%, -50%)';
            loadingElement.style.background = 'rgba(255,255,255,0.7)';
            loadingElement.style.padding = '15px';
            loadingElement.style.borderRadius = '5px';
            loadingElement.style.display = 'none';
            loadingElement.style.zIndex = '1000';

            const mapContainer = document.querySelector('.store-map-container');
            if (mapContainer) {
                mapContainer.appendChild(loadingElement);
            }
        }
    }

    function addMarker(store) {

        // Create custom HTML marker with status-based styling
        let markerIcon = null;

        // Always create a custom marker with status-based styling

        // Create a custom marker with operational status colors
        const borderColor = getOperationalColor(store.is_operational, store.open_to_public);

        // Check if this store has events
        const storeEvents = events.filter(event =>
            event.seller && event.seller.id === store.id &&
            event.latitude && event.longitude
        );

        // Create a custom marker with category icon and status border
        // Always create category-specific icon with proper color coding
        const categoryName = store.category_name || 'Store';
        const iconUrl = createCategoryIcon(borderColor, categoryName, storeEvents.length > 0);


        // Test if the icon URL is valid by trying to create an image
        const testImg = new Image();
        testImg.onload = function() {
        };
        testImg.onerror = function() {
            console.error('Icon failed to load, using fallback');
            // Use a simple fallback
            iconUrl = createCategoryIcon('#28a745', 'Store');
        };
        testImg.src = iconUrl;

        markerIcon = {
            url: iconUrl,
            scaledSize: new google.maps.Size(50, 62),
            origin: new google.maps.Point(0, 0),
            anchor: new google.maps.Point(25, 62)
        };

        const marker = new google.maps.Marker({
            position: store.position,
            map: map,
            title: store.title,
            icon: markerIcon,
            storeId: store.id,
        });

        const bannerImagePath = typeof store.bannerImage === 'object' ?
            (store.bannerImage.path || store.bannerImage) :
            (store.bannerImage || '');

        // Generate events section if store has events
        const eventsSection = storeEvents.length > 0 ? `
            <div onclick="showStoreEvents(${store.id})" style="margin-top: 10px; padding: 10px; background: #fff3e0; border-radius: 8px; border-left: 4px solid #ff6b35; cursor: pointer; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#ffe0b3'" onmouseout="this.style.backgroundColor='#fff3e0'">
                <div style="display: flex; align-items: center; margin-bottom: 8px;">
                    <i class="fa fa-calendar" style="color: #ff6b35; margin-right: 8px;"></i>
                    <strong style="color: #ff6b35;">Events (${storeEvents.length})</strong>
                </div>
                ${storeEvents.slice(0, 2).map(event => `
                    <div style="margin-bottom: 5px; font-size: 12px;">
                        <div style="font-weight: bold; color: #333;">${event.title}</div>
                        <div style="color: #666;">
                            <i class="fa fa-calendar" style="margin-right: 4px;"></i>${event.event_date}
                            <i class="fa fa-clock" style="margin-left: 8px; margin-right: 4px;"></i>${event.event_time}
                        </div>
                    </div>
                `).join('')}
                ${storeEvents.length > 2 ? `<div style="font-size: 11px; color: #ff6b35; font-weight: bold;">+${storeEvents.length - 2} more events</div>` : ''}
            </div>
        ` : '';

        const content = `
            <div class="store-info-window" data-id="${store.id}" data-lat="${store.position.lat}" data-lng="${store.position.lng}">
                <div class="close-info-window" style="position: absolute; top: 8px; right: 8px; z-index: 10; background: rgba(255,255,255,0.7); border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                    <i class="fa fa-times"></i>
                </div>
                <div class="card border-0" style="border-radius: 12px; overflow: hidden;">
                    <a href="${store.slugUrl}" class="text-decoration-none store-info-clickable">
                        <div style="height: 120px; overflow: hidden; border-top-left-radius: 12px; border-top-right-radius: 12px;">
                            <img class="w-100 h-100 object-cover" alt=""
                                src="${bannerImagePath}" style="object-fit: cover;">
                        </div>
                        <div class="card-body p-2" style="border-bottom-left-radius: 15px; border-bottom-right-radius: 12px;">
                            <div class="d-flex align-items-center mb-2">
                                <div style="width: 50px; height: 50px; overflow: hidden; border-radius: 50%; margin-right: 10px;">
                                    <img alt="store" src="${store.image.path}" class="w-100 h-100" style="object-fit: cover;">
                                </div>
                                <div>
                                    <h6 class="mb-0 font-weight-bold">${store.title}</h6>
                                    ${storeEvents.length > 0 ? '<div style="font-size: 10px; color: #ff6b35;"><i class="fa fa-calendar"></i> Has Events</div>' : ''}
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="d-flex align-items-center">
                                    <span class="font-weight-bold">${store.rating.toFixed(1)}</span>
                                    <i class="tio-star text-warning mx-1"></i>
                                    <span class="text-muted">(${store.reviewCount < 1000 ? store.reviewCount : (store.reviewCount / 1000).toFixed(1) + 'K'})</span>
                                </div>
                                <div>
                                    <span class="font-weight-bold">${store.productsCount < 1000 ? store.productsCount : (store.productsCount / 1000).toFixed(1) + 'K'}</span>
                                    <span class="text-muted">{{ translate('products') }}</span>
                                </div>
                            </div>
                            <div class="small text-muted">
                                <i class="fa fa-map-marker mr-1"></i> ${store.address}
                            </div>
                        </div>
                    </a>
                    ${eventsSection}
                </div>
            </div>
        `;

        marker.addListener("click", () => {
            isProgrammaticUpdate = true;

            if (infoWindow) {
                infoWindow.close();
            }

            // Create new InfoWindow with proper sizing
            infoWindow = new google.maps.InfoWindow({
                content: content,
                maxWidth: 320,
                disableAutoPan: false,
            });

            // Override default InfoWindow styles to make it fit naturally
            google.maps.event.addListenerOnce(infoWindow, 'domready', function() {
                // Hide the default close button
                $('.gm-style-iw button.gm-ui-hover-effect').hide();

                // Remove default padding that causes overflow
                $('.gm-style-iw-ch').css({
                    'padding': '0px',
                });

                $('.gm-style-iw').css({
                    'padding': '0',
                    'overflow': 'visible',
                    'border-radius': '12px'
                });

                // Remove parent padding
                $('.gm-style-iw-d').css({
                    'overflow': 'hidden',
                    'padding': '0',
                    'max-height': 'none',
                    'border-radius': '12px'
                });

                // Add rounded corners to the container
                $('.gm-style-iw-c').css({
                    'border-radius': '12px'
                });

                // Add click event for custom close button
                $('.close-info-window').on('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    infoWindow.close();
                });
            });

            infoWindow.open(map, marker);

            highlightStoreCard(store.id);

            setTimeout(() => {
                isProgrammaticUpdate = false;
            }, 1000);
        });

        markers.push({
            marker: marker,
            storeId: store.id
        });
    }

    function highlightStoreCard(storeId) {
        // Remove highlight from all store cards
        document.querySelectorAll('.store-card').forEach(card => {
            card.style.boxShadow = '0 2px 8px rgba(0,0,0,0.08)';
        });

        // Add highlight to the selected card
        const card = document.querySelector(`.store-card[data-id="${storeId}"]`);
        if (card) {
            card.style.boxShadow = '0 0 0 2px #1a9bff';
            card.scrollIntoView({
                behavior: 'smooth',
                block: 'nearest'
            });
        }
    }

    // Function to create event icon as a map pin
    function createEventIcon() {
        const canvas = document.createElement('canvas');
        canvas.width = 50;
        canvas.height = 62;
        const ctx = canvas.getContext('2d');

        // Draw pin shape (same path as store pin)
        ctx.beginPath();
        ctx.moveTo(25, 2);
        ctx.quadraticCurveTo(6, 2, 6, 20);
        ctx.lineTo(6, 20);
        ctx.quadraticCurveTo(6, 38, 25, 50);
        ctx.lineTo(25, 50);
        ctx.quadraticCurveTo(44, 38, 44, 20);
        ctx.lineTo(44, 20);
        ctx.quadraticCurveTo(44, 2, 25, 2);
        ctx.closePath();

        // White fill with event-colored border
        ctx.fillStyle = 'white';
        ctx.fill();
        ctx.strokeStyle = '#ff6b35';
        ctx.lineWidth = 3;
        ctx.stroke();

        // Inner circle background in event color
        ctx.beginPath();
        ctx.arc(25, 20, 16, 0, 2 * Math.PI);
        ctx.fillStyle = '#ff6b35';
        ctx.fill();
        ctx.strokeStyle = 'white';
        ctx.lineWidth = 2;
        ctx.stroke();

        // Calendar glyph: orange rounded square with white header tabs and white page
        // Base orange rounded square
        const calX = 16; // left
        const calY = 8;  // top inside the inner circle
        const calW = 18;
        const calH = 18;
        const r = 4;
        ctx.fillStyle = '#ff6b35';
        ctx.beginPath();
        ctx.moveTo(calX + r, calY);
        ctx.lineTo(calX + calW - r, calY);
        ctx.quadraticCurveTo(calX + calW, calY, calX + calW, calY + r);
        ctx.lineTo(calX + calW, calY + calH - r);
        ctx.quadraticCurveTo(calX + calW, calY + calH, calX + calW - r, calY + calH);
        ctx.lineTo(calX + r, calY + calH);
        ctx.quadraticCurveTo(calX, calY + calH, calX, calY + calH - r);
        ctx.lineTo(calX, calY + r);
        ctx.quadraticCurveTo(calX, calY, calX + r, calY);
        ctx.closePath();
        ctx.fill();

        // White page area inside
        ctx.fillStyle = '#ffffff';
        const pagePadding = 4;
        const pageX = calX + pagePadding;
        const pageY = calY + pagePadding + 2; // leave room for header
        const pageW = calW - pagePadding * 2;
        const pageH = calH - pagePadding * 2 - 2;
        const pr = 2;
        ctx.beginPath();
        ctx.moveTo(pageX + pr, pageY);
        ctx.lineTo(pageX + pageW - pr, pageY);
        ctx.quadraticCurveTo(pageX + pageW, pageY, pageX + pageW, pageY + pr);
        ctx.lineTo(pageX + pageW, pageY + pageH - pr);
        ctx.quadraticCurveTo(pageX + pageW, pageY + pageH, pageX + pageW - pr, pageY + pageH);
        ctx.lineTo(pageX + pr, pageY + pageH);
        ctx.quadraticCurveTo(pageX, pageY + pageH, pageX, pageY + pageH - pr);
        ctx.lineTo(pageX, pageY + pr);
        ctx.quadraticCurveTo(pageX, pageY, pageX + pr, pageY);
        ctx.closePath();
        ctx.fill();

        // Header tabs (binding rings) as two small white rectangles
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(calX + 4, calY + 3, 3, 3);
        ctx.fillRect(calX + calW - 7, calY + 3, 3, 3);

        return canvas.toDataURL();
    }


    function updateShownStores() {
        if (!map || !map.getBounds()) return;

        const bounds = map.getBounds();
        let visibleCount = 0;

        document.querySelectorAll('.store-card').forEach(card => {
            const lat = parseFloat(card.getAttribute('data-lat'));
            const lng = parseFloat(card.getAttribute('data-lng'));

            if (!lat || !lng || isNaN(lat) || isNaN(lng) || (lat === 0 && lng === 0)) {
                card.closest('.col-md-6').style.display = 'none';
                return;
            }

            const isInBounds = bounds.contains(new google.maps.LatLng(lat, lng));

            if (isInBounds) {
                card.closest('.col-md-6').style.display = 'block';
                visibleCount++;
            } else {
                card.closest('.col-md-6').style.display = 'none';
            }
        });

      // document.getElementById('store-count-number').textContent = visibleCount;

        markers.forEach(markerInfo => {
            const storeCard = document.querySelector(`.store-card[data-id="${markerInfo.storeId}"]`);
            if (storeCard) {
                const isVisible = storeCard.closest('.col-md-6').style.display !== 'none';
                markerInfo.marker.setVisible(isVisible);
            }
        });
    }

    function searchNearMe() {
        showMapLoading(true);

        if (!navigator.geolocation) {
            alert('Geolocation is not supported by your browser');
            showMapLoading(false);
            return;
        }

        navigator.geolocation.getCurrentPosition(
            // Success callback
            function(position) {
                const userLocation = {
                    lat: position.coords.latitude,
                    lng: position.coords.longitude
                };

                // Center map on user location
                isProgrammaticUpdate = false;
                map.setCenter(userLocation);
                map.setZoom(12);

                // Add a marker for user's location
                const userMarker = new google.maps.Marker({
                    position: userLocation,
                    map: map,
                    icon: {
                        path: google.maps.SymbolPath.CIRCLE,
                        fillColor: '#4285F4',
                        fillOpacity: 1,
                        strokeColor: '#FFFFFF',
                        strokeWeight: 2,
                        scale: 8
                    },
                    title: 'Your Location',
                    zIndex: 1000
                });

                // Add a circle to represent approximate radius
                new google.maps.Circle({
                    strokeColor: '#4285F4',
                    strokeOpacity: 0.2,
                    strokeWeight: 1,
                    fillColor: '#4285F4',
                    fillOpacity: 0.1,
                    map: map,
                    center: userLocation,
                    radius: 5000,
                });

                setTimeout(() => {
                    fetchShopsInView();
                   // fetchShopsInView2();

                    setTimeout(() => {
                        isProgrammaticUpdate = true;
                    }, 1000);
                }, 500);

                showMapLoading(false);
            },
            // Error callback
            function(error) {
                let message;
                switch (error.code) {
                    case error.PERMISSION_DENIED:
                        message = 'Location access was denied. Please enable location services to use this feature.';
                        break;
                    case error.POSITION_UNAVAILABLE:
                        message = 'Location information is unavailable.';
                        break;
                    case error.TIMEOUT:
                        message = 'The request to get user location timed out.';
                        break;
                    case error.UNKNOWN_ERROR:
                        message = 'An unknown error occurred.';
                        break;
                }
                alert(message);
                showMapLoading(false);
            },
            // Options
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0
            }
        );
    }

    function zoomIn() {
        map.setZoom(map.getZoom() + 1);
    }

    function zoomOut() {
        map.setZoom(map.getZoom() - 1);
    }

    function toggleFullscreenMap() {
        const mapElement = document.querySelector('.store-map-container');

        if (document.fullscreenElement) {
            document.exitFullscreen();
        } else {
            mapElement.requestFullscreen().catch(err => {
                console.error(`Error attempting to enable fullscreen: ${err.message}`);
            });
        }
    }

    // function toggleFavorite(event, storeId) {
    //     event.stopPropagation();
    //     const btn = event.currentTarget;
    //     const icon = btn.querySelector('i');

    //     if (icon.classList.contains('fa-heart-o')) {
    //         icon.classList.remove('fa-heart-o');
    //         icon.classList.add('fa-heart');
    //         icon.style.color = '#FF385C';
    //     } else {
    //         icon.classList.remove('fa-heart');
    //         icon.classList.add('fa-heart-o');
    //         icon.style.color = '';
    //     }

    // }

    function fetchShopsInView(page = 1) {

        // Prevent rapid successive calls to reduce flicker
        if (window.isFetchingShops) {
            return;
        }

        if (!map || !map.getBounds()) {
            return;
        }
        if (isProgrammaticUpdate) return;
        // Set flag to prevent duplicate calls
        window.isFetchingShops = true;

        try {
            const bounds = map.getBounds();
            const ne = bounds.getNorthEast();
            const sw = bounds.getSouthWest();

            // Get the correct search input based on screen size
            const isMobile = window.innerWidth < 768;
            const searchInput = isMobile ?
                document.getElementById('shop-name') :
                document.getElementById('shop-name-desktop');

            const isSearchOperation = searchInput && searchInput.value.trim() !== '';

            const isExplicitSearch = isSearchOperation && !window.lastSearchQuery ||
                (window.lastSearchQuery !== searchInput.value);

            window.lastSearchQuery = isSearchOperation ? searchInput.value : null;

            // Clear search parameter from URL if search input is empty
            if (searchInput.value.trim() === '') {
                const currentUrl = new URL(window.location.href);
                if (currentUrl.searchParams.has('search')) {
                    currentUrl.searchParams.delete('search');
                    window.history.replaceState({}, '', currentUrl);
                }
            }

            const params = new URLSearchParams({
                ne_lat: ne.lat(),
                ne_lng: ne.lng(),
                sw_lat: sw.lat(),
                sw_lng: sw.lng(),
                page: page,
                limit: 8
            });

            if (isSearchOperation) {
                params.append('search', searchInput.value);
            }
            updateShopCount(-1);
            $.ajax({
                url: '/vendors/shops/map',
                method: 'GET',
                data: params.toString(),
                beforeSend: function() {
                    showMapLoading(true);
                    showStoresLoading(true);
                },
                success: function(response) {
                    if (response.status === 'success') {
                        // Only clear markers if we have new data to prevent flicker
                        if (response.allShops && response.allShops.length > 0) {
                            clearMarkers();
                        }

                        isProgrammaticUpdate = true;

                        if (isExplicitSearch) {
                            map.initialBoundsSet = false;
                        }
                        updateShopCount(response.total);
                        addShopMarkers(response.allShops);
                        addEventMarkers();
                        updateShopListUI(response.shops);
                        updatePagination(response.pagination);

                        if (isSearchOperation && response.shops.length > 0) {
                            centerMapOnShops(response.shops);
                        }

                        setTimeout(() => {
                            isProgrammaticUpdate = false;
                        }, 2000);
                    }
                },
                error: function(xhr) {
                    console.error('Error fetching shops:', xhr);
                },
                complete: function() {
                    isProgrammaticUpdate = false;
                    showMapLoading(false);
                    showStoresLoading(false);
                    window.isFetchingShops = false; // Reset flag to allow future calls
                    // Keep search flag active for a bit longer to prevent idle event interference
                    setTimeout(() => {
                        window.isSearching = false;
                    }, 1000);
                }
            });
        } catch (error) {
            isProgrammaticUpdate = false;
            showMapLoading(false);
            showStoresLoading(false);
            window.isFetchingShops = false; // Reset flag on error
            // Keep search flag active for a bit longer to prevent idle event interference
            setTimeout(() => {
                window.isSearching = false;
            }, 1000);
        }
    }

    function addShopMarkers(shops) {
        if (!shops || !shops.length) return;
        bounds = new google.maps.LatLngBounds();
        let hasValidCoordinates = false;

        shops.forEach(shop => {
            if (shop.latitude && shop.longitude &&
                shop.latitude !== '0' && shop.longitude !== '0') {

                const imageUrl = shop.image_full_url ? shop.image_full_url : "{{ asset('public/assets/back-end/img/160x160/img1.jpg') }}";
                const bannerUrl = shop.banner_full_url ? shop.banner_full_url : imageUrl;

                addMarker({
                    id: shop.id,
                    position: {
                        lat: Number(shop.latitude),
                        lng: Number(shop.longitude)
                    },
                    category_icon: shop.category_icon,
                    category_name: shop.category_name,
                    seller_status: shop.seller_status,
                    is_operational: shop.is_operational,
                    open_to_public: shop.open_to_public,
                    title: shop.name || '',
                    image: imageUrl,
                    bannerImage: bannerUrl, // Pass as simple string
                    rating: shop.avg_rating || 0,
                    reviewCount: shop.rating_count || 0,
                    address: shop.address || '',
                    productsCount: shop.products_count || 0,
                    slugUrl: `/shop/${shop.slug}` || '#'
                });

                // Add each shop's position to the bounds
                bounds.extend({
                    lat: Number(shop.latitude),
                    lng: Number(shop.longitude)
                });
                hasValidCoordinates = true;
            }
        });

      //  updateShopCount(markers.length);
    }

    // Add event markers to the map
    function addEventMarkers() {
        if (!events || !events.length) return;

        // Group events by location to handle multiple events at same location
        const eventsByLocation = {};

        events.forEach(event => {
            if (event.latitude && event.longitude &&
                event.latitude !== '0' && event.longitude !== '0') {

                const locationKey = `${event.latitude},${event.longitude}`;

                if (!eventsByLocation[locationKey]) {
                    eventsByLocation[locationKey] = [];
                }
                eventsByLocation[locationKey].push(event);
            }
        });

        // Create markers for each location
        Object.keys(eventsByLocation).forEach(locationKey => {
            const locationEvents = eventsByLocation[locationKey];
            const [lat, lng] = locationKey.split(',').map(Number);

            if (locationEvents.length === 1) {
                // Single event at this location
                addEventMarker(locationEvents[0], lat, lng);
            } else {
                // Multiple events at same location - create cluster marker
                addEventClusterMarker(locationEvents, lat, lng);
            }
        });
    }

    // Add single event marker
    function addEventMarker(event, lat, lng) {
        const eventIcon = {
            url: createEventIcon(),
            scaledSize: new google.maps.Size(50, 62),
            origin: new google.maps.Point(0, 0),
            anchor: new google.maps.Point(25, 62)
        };

        const marker = new google.maps.Marker({
            position: { lat: lat, lng: lng },
            map: map,
            title: event.title,
            icon: eventIcon,
            eventId: event.id,
            isEvent: true
        });

        // Create info window content for single event - matching the image style
        const eventContent = `
            <div class="event-info-window" style="background: #f8f5f0; border-radius: 12px; padding: 16px; min-width: 280px; max-width: 320px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
                <div class="close-info-window" style="position: absolute; top: 8px; right: 8px; z-index: 10; background: rgba(255,255,255,0.8); border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; cursor: pointer; color: #666;">
                    <i class="fa fa-times" style="font-size: 12px;"></i>
                </div>

                <!-- Header with calendar icon and event count -->
                <div style="display: flex; align-items: center; margin-bottom: 12px;">
                    <div style="width: 24px; height: 24px; background: #ff6b35; border-radius: 4px; display: flex; align-items: center; justify-content: center; margin-right: 8px;">
                        <i class="fa fa-calendar" style="color: white; font-size: 12px;"></i>
                    </div>
                    <span style="font-weight: 600; color: #333; font-size: 16px;">Events (1)</span>
                </div>

                <!-- Single event entry -->
                <div style="margin-bottom: 8px;">
                    <div onclick="showEventDetails(${event.id})" style="margin-bottom: 8px; padding: 8px 0; border-bottom: 1px solid #f0f0f0; cursor: pointer;">
                        <div style="font-weight: 500; color: #333; margin-bottom: 4px; font-size: 14px;">${event.title}</div>
                        <div style="font-size: 12px; color: #666;">
                            <div style="display: flex; align-items: center; margin-bottom: 2px;">
                                <i class="fa fa-calendar" style="color: #999; margin-right: 6px; width: 12px; font-size: 11px;"></i>
                                <span>${event.event_date}</span>
                            </div>
                            <div style="display: flex; align-items: center;">
                                <i class="fa fa-clock" style="color: #999; margin-right: 6px; width: 12px; font-size: 11px;"></i>
                                <span>${event.event_time}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;

        marker.addListener("click", () => {
            if (infoWindow) {
                infoWindow.close();
            }

            infoWindow = new google.maps.InfoWindow({
                content: eventContent,
                maxWidth: 320,
                disableAutoPan: false,
            });

            google.maps.event.addListenerOnce(infoWindow, 'domready', function() {
                $('.gm-style-iw button.gm-ui-hover-effect').hide();
                $('.gm-style-iw-ch').css({ 'padding': '2px' });
                $('.gm-style-iw').css({ 'padding': '0', 'overflow': 'visible', 'border-radius': '12px' });
                $('.gm-style-iw-d').css({ 'overflow': 'hidden', 'padding': '0', 'max-height': 'none', 'border-radius': '12px' });
                $('.gm-style-iw-c').css({ 'border-radius': '12px' });

                $('.close-info-window').on('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    infoWindow.close();
                });
            });

            infoWindow.open(map, marker);
        });

        markers.push({
            marker: marker,
            eventId: event.id,
            isEvent: true
        });
    }

    // Add event cluster marker for multiple events at same location
    function addEventClusterMarker(events, lat, lng) {
        const eventIcon = {
            url: createEventIcon(), // Use same calendar icon as single events, now pin-shaped
            scaledSize: new google.maps.Size(50, 62),
            origin: new google.maps.Point(0, 0),
            anchor: new google.maps.Point(25, 62)
        };

        const marker = new google.maps.Marker({
            position: { lat: lat, lng: lng },
            map: map,
            title: `${events.length} Events`,
            icon: eventIcon,
            isEvent: true,
            isCluster: true,
            events: events
        });

        // Create info window content for event cluster - matching the image style
        const eventsList = events.slice(0, 2).map(event => `
            <div onclick="showEventDetails(${event.id})" style="margin-bottom: 8px; padding: 8px 0; border-bottom: 1px solid #f0f0f0; cursor: pointer;">
                <div style="font-weight: 500; color: #333; margin-bottom: 4px; font-size: 14px;">${event.title}</div>
                <div style="font-size: 12px; color: #666;">
                    <div style="display: flex; align-items: center; margin-bottom: 2px;">
                        <i class="fa fa-calendar" style="color: #999; margin-right: 6px; width: 12px; font-size: 11px;"></i>
                        <span>${event.event_date}</span>
                    </div>
                    <div style="display: flex; align-items: center;">
                        <i class="fa fa-clock" style="color: #999; margin-right: 6px; width: 12px; font-size: 11px;"></i>
                        <span>${event.event_time}</span>
                    </div>
                </div>
            </div>
        `).join('');

        const clusterContent = `
            <div class="event-cluster-info-window" style="background: #f8f5f0; border-radius: 12px; padding: 16px; min-width: 280px; max-width: 320px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
                <div class="close-info-window" style="position: absolute; top: 8px; right: 8px; z-index: 10; background: rgba(255,255,255,0.8); border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; cursor: pointer; color: #666;">
                    <i class="fa fa-times" style="font-size: 12px;"></i>
                </div>

                <!-- Header with calendar icon and event count -->
                <div style="display: flex; align-items: center; margin-bottom: 12px;">
                    <div style="width: 24px; height: 24px; background: #ff6b35; border-radius: 4px; display: flex; align-items: center; justify-content: center; margin-right: 8px;">
                        <i class="fa fa-calendar" style="color: white; font-size: 12px;"></i>
                    </div>
                    <span style="font-weight: 600; color: #333; font-size: 16px;">Events (${events.length})</span>
                </div>

                <!-- Events list -->
                <div style="margin-bottom: 8px;">
                    ${eventsList}
                </div>

                <!-- More events indicator -->
                ${events.length > 2 ? `
                    <div style="text-align: center; margin-top: 8px;">
                        <span onclick="showAllEventsAtLocation(${lat}, ${lng})" style="color: #ff6b35; font-size: 12px; font-weight: 500; cursor: pointer; text-decoration: underline;">
                            +${events.length - 2} more events
                        </span>
                    </div>
                ` : ''}
            </div>
        `;

        marker.addListener("click", () => {
            if (infoWindow) {
                infoWindow.close();
            }

            infoWindow = new google.maps.InfoWindow({
                content: clusterContent,
                maxWidth: 350,
                disableAutoPan: false,
            });

            google.maps.event.addListenerOnce(infoWindow, 'domready', function() {
                $('.gm-style-iw button.gm-ui-hover-effect').hide();
                $('.gm-style-iw-ch').css({ 'padding': '2px' });
                $('.gm-style-iw').css({ 'padding': '0', 'overflow': 'visible', 'border-radius': '12px' });
                $('.gm-style-iw-d').css({ 'overflow': 'hidden', 'padding': '0', 'max-height': 'none', 'border-radius': '12px' });
                $('.gm-style-iw-c').css({ 'border-radius': '12px' });

                $('.close-info-window').on('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    infoWindow.close();
                });
            });

            infoWindow.open(map, marker);
        });

        markers.push({
            marker: marker,
            isEvent: true,
            isCluster: true,
            events: events
        });
    }

    // Create event cluster icon
    function createEventClusterIcon(count) {
        const canvas = document.createElement('canvas');
        canvas.width = 50;
        canvas.height = 50;
        const ctx = canvas.getContext('2d');

        // Draw outer circle
        ctx.beginPath();
        ctx.arc(25, 25, 22, 0, 2 * Math.PI);
        ctx.fillStyle = '#ff6b35';
        ctx.fill();
        ctx.strokeStyle = '#ff6b35';
        ctx.lineWidth = 3;
        ctx.stroke();

        // Draw inner circle
        ctx.beginPath();
        ctx.arc(25, 25, 16, 0, 2 * Math.PI);
        ctx.fillStyle = '#fff';
        ctx.fill();

        // Draw calendar icon
        ctx.fillStyle = '#ff6b35';
        ctx.fillRect(18, 12, 14, 2);
        ctx.fillRect(18, 15, 14, 2);
        ctx.fillRect(18, 18, 10, 2);
        ctx.fillRect(16, 20, 18, 8);
        ctx.strokeStyle = '#ff6b35';
        ctx.lineWidth = 1;
        ctx.strokeRect(16, 20, 18, 8);

        // Draw count number
        ctx.fillStyle = '#ff6b35';
        ctx.font = 'bold 12px Arial';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(count.toString(), 25, 25);

        return canvas.toDataURL();
    }

    // function addFitAllButton() {
    //     const controlDiv = document.createElement('div');
    //     controlDiv.className = 'map-control-btn';
    //     controlDiv.style.marginTop = '8px';
    //     controlDiv.title = 'Show all shops';
    //     controlDiv.innerHTML = '<i class="fa fa-globe"></i>';
    //     controlDiv.addEventListener('click', function() {
    //         if (markers.length > 0) {
    //             const allBounds = new google.maps.LatLngBounds();
    //             markers.forEach(marker => {
    //                 allBounds.extend(marker.marker.getPosition());
    //             });
    //             map.fitBounds(allBounds);
    //         }
    //     });

    //     // Add to the map controls
    //     const mapContainer = document.querySelector('.map-zoom-controls');
    //     if (mapContainer) {
    //         mapContainer.appendChild(controlDiv);
    //     }
    // }

    function updatePagination(paginationData) {
        const paginationContainer = $('#map-shops-pagination');
        paginationContainer.empty();

        if (paginationData && paginationData.last_page > 1) {
            $('.pagination-container').addClass('d-none');
            paginationContainer.removeClass('d-none');

            let paginationHtml = '<ul class="pagination">';

            paginationHtml += `<li class="page-item ${!paginationData.prev_page_url ? 'disabled' : ''}">
            <a class="page-link" href="javascript:void(0)" data-page="${paginationData.current_page - 1}">Previous</a>
        </li>`;

            for (let i = 1; i <= paginationData.last_page; i++) {
                paginationHtml += `<li class="page-item ${i === paginationData.current_page ? 'active' : ''}">
                <a class="page-link" href="javascript:void(0)" data-page="${i}">${i}</a>
            </li>`;
            }

            paginationHtml += `<li class="page-item ${!paginationData.next_page_url ? 'disabled' : ''}">
            <a class="page-link" href="javascript:void(0)" data-page="${paginationData.current_page + 1}">Next</a>
        </li>`;

            paginationHtml += '</ul>';
            paginationContainer.html(paginationHtml);

            paginationContainer.find('.page-link').on('click', function() {
                const page = $(this).data('page');
                if (page >= 1 && page <= paginationData.last_page) {
                  //  fetchShopsInView2();

                    fetchShopsInView(page);
                }
            });
        } else {
            $('.pagination-container').removeClass('d-none');
            paginationContainer.addClass('d-none');
        }
    }

    function centerMapOnShops(shops) {
        if (!shops || shops.length === 0) return;

        const shopsBounds = new google.maps.LatLngBounds();

        shops.forEach(shop => {
            if (shop.latitude && shop.longitude &&
                shop.latitude !== '0' && shop.longitude !== '0') {
                shopsBounds.extend({
                    lat: Number(shop.latitude),
                    lng: Number(shop.longitude)
                });
            }
        });

        isProgrammaticUpdate = true;

        if (shopsBounds.getNorthEast().equals(shopsBounds.getSouthWest())) {
            // Only one shop - center on it
            map.setCenter(shopsBounds.getCenter());
            map.setZoom(15);
        } else {
            // Multiple shops - fit the map to show all of them
            map.fitBounds(shopsBounds);

            // Add a listener to adjust zoom if needed (for globally distant locations)
            google.maps.event.addListenerOnce(map, 'bounds_changed', function() {
                if (map.getZoom() > 15) map.setZoom(15); // Don't zoom in too close
                if (map.getZoom() < 2) map.setZoom(2); // Don't zoom out too far
            });
        }

        setTimeout(() => {
            isProgrammaticUpdate = false;
        }, 2000);
    }

    function updateShopListUI(shops) {
        const storesContainer = document.getElementById('stores-container');
        if (!storesContainer) return;

        storesContainer.innerHTML = '';

        if (shops.length === 0) {
            storesContainer.innerHTML = `
                <div class="col-12 text-center py-5">
                    <img src="{{ theme_asset(path: 'assets/front-end/img/media/seller.svg') }}" alt="No vendors" class="mb-3" style="width: 120px;">
                    <h5>{{ translate('vendor_not_available') }}</h5>
                    <p>{{ translate('Sorry_no_data_found_related_to_your_search') }}</p>
                </div>
            `;
            return;
        }

        shops.forEach(function(shop) {
            if (!shop.latitude || !shop.longitude) return;

            const storeItem = document.createElement('div');
            storeItem.className = 'col-lg-6 col-md-4 col-sm-12 px-2 pb-2 store-item';
            storeItem.dataset.id = shop.id;
            storeItem.dataset.lat = shop.latitude;
            storeItem.dataset.lng = shop.longitude;

            storeItem.innerHTML = shop.info_window;

            storesContainer.appendChild(storeItem);
        });

        attachStoreItemEvents();
    }

    function attachStoreItemEvents() {
        document.querySelectorAll('.store-item').forEach(function(item) {
            item.addEventListener('click', function(e) {
                if (e.target.closest('a.btn')) return;

                const storeId = this.getAttribute('data-id');
                const lat = parseFloat(this.getAttribute('data-lat'));
                const lng = parseFloat(this.getAttribute('data-lng'));

                if (lat && lng && lat !== 0 && lng !== 0) {
                    isProgrammaticUpdate = true;

                    map.setCenter({
                        lat: lat,
                        lng: lng
                    });
                    map.setZoom(15);

                    const marker = markers.find(m => m.storeId == storeId);
                    if (marker) {
                        google.maps.event.trigger(marker.marker, 'click');
                    }

                    setTimeout(() => {
                        isProgrammaticUpdate = false;
                    }, 2000);
                }
            });
        });
    }

    function clearMarkers() {
        markers.forEach(function(markerInfo) {
            markerInfo.marker.setMap(null);
        });

        markers = [];
    }

    function showMapLoading(show) {
        const loadingElement = document.getElementById('map-loading');
        if (loadingElement) {
            loadingElement.style.display = show ? 'flex' : 'none';
        }
    }

    function updateShopCount(count) {
        const countElement = document.getElementById('store-count-number');
        if(count == -1 && countElement){
            countElement.textContent = "";
        }else if (countElement) {
            countElement.textContent = count + " {{ translate('stores found') }}";
        }
    }

    function showStoresLoading(show) {
        const storesContainer = document.getElementById('stores-container');

        if (!storesContainer) return;

        // Remove existing loader if present
        const existingLoader = document.getElementById('stores-loading');
        if (existingLoader) {
            existingLoader.remove();
        }

        if (show) {
            const loader = document.createElement('div');
            loader.id = 'stores-loading';
            loader.className = 'col-12 py-5 text-center';
            loader.innerHTML = `
                <div class="spinner-border text-primary mb-3" role="status">
                    <span class="sr-only">Loading...</span>
                </div>
                <p class="text-muted">{{ translate('loading_stores') }}...</p>
            `;
            storesContainer.innerHTML = '';
            storesContainer.appendChild(loader);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const searchForm = document.getElementById('search-form');

        // Mobile elements
        const shopNameInput = document.getElementById('shop-name');
        const stateFilter = document.getElementById('state-filter');
        const currentLocationBtn = document.getElementById('current-location');
        const btnSearchName = document.getElementById('btn-search-name');

        // Desktop elements
        const shopNameInputDesktop = document.getElementById('shop-name-desktop');
        const stateFilterDesktop = document.getElementById('state-filter-desktop');
        const currentLocationBtnDesktop = document.getElementById('current-location-desktop');
        const btnSearchNameDesktop = document.getElementById('btn-search-name-desktop');

        // Function to get current active elements based on screen size
        function getActiveElements() {
            const isMobile = window.innerWidth < 768;
            return {
                shopNameInput: isMobile ? shopNameInput : shopNameInputDesktop,
                stateFilter: isMobile ? stateFilter : stateFilterDesktop,
                currentLocationBtn: isMobile ? currentLocationBtn : currentLocationBtnDesktop,
                btnSearchName: isMobile ? btnSearchName : btnSearchNameDesktop
            };
        }

        // Function to sync values between mobile and desktop elements
        function syncInputValues() {
            if (shopNameInput && shopNameInputDesktop) {
                shopNameInput.value = shopNameInputDesktop.value;
                shopNameInputDesktop.value = shopNameInput.value;
            }
            if (stateFilter && stateFilterDesktop) {
                stateFilter.value = stateFilterDesktop.value;
                stateFilterDesktop.value = stateFilter.value;
            }
        }

        // Handle search form submission for both mobile and desktop
        function handleSearchSubmit(e) {
            e.preventDefault();
            // Prevent rapid successive search calls
            if (window.isSearching) {
                return;
            }
            const elements = getActiveElements();
            if (elements.shopNameInput && elements.shopNameInput.value.trim() == '') {
                resetMapToUS();
                return;
            } else {
                elements.stateFilter.value = '';
                // Sync values
                syncInputValues();
                // Set flag to prevent idle event from triggering during search
                window.isSearching = true;
                // Clear any existing fetch flag to allow search
                window.isFetchingShops = false;
                // Debounce the search call to prevent flicker
                clearTimeout(window.searchTimeout);
                window.searchTimeout = setTimeout(() => {
                    fetchShopsInView();
                }, 200);
                // Safety timeout to reset search flag in case it gets stuck
                setTimeout(() => {
                    if (window.isSearching) {
                        window.isSearching = false;
                    }
                }, 5000);
            }
        }

        // Handle state filter change for both mobile and desktop
        function handleStateFilterChange(selectedState) {
            const elements = getActiveElements();

            // Clear shop name inputs
            if (shopNameInput) shopNameInput.value = '';
            if (shopNameInputDesktop) shopNameInputDesktop.value = '';

            // Sync state filter values
            if (stateFilter) stateFilter.value = selectedState;
            if (stateFilterDesktop) stateFilterDesktop.value = selectedState;

            if (selectedState) {
                const stateInfo = stateCoordinates[selectedState];
                if (stateInfo) {
                    isProgrammaticUpdate = true;
                    map.setCenter(stateInfo.center);
                    map.setZoom(stateInfo.zoom);

                    setTimeout(() => {
                        fetchShopsByState(selectedState);
                    }, 300);
                }
            } else {
                resetMapToUS();
            }
        }

        // Handle current location button for both mobile and desktop
        function handleCurrentLocationClick() {
            searchNearMe();
        }

        // Add event listeners for mobile elements
        if (btnSearchName) {
            btnSearchName.addEventListener('click', handleSearchSubmit);
        }

        if (stateFilter) {
            stateFilter.addEventListener('change', function() {
                handleStateFilterChange(this.value);
            });
        }

        if (currentLocationBtn) {
            currentLocationBtn.addEventListener('click', handleCurrentLocationClick);
        }

        // Add event listeners for desktop elements
        if (btnSearchNameDesktop) {
            btnSearchNameDesktop.addEventListener('click', handleSearchSubmit);
        }

        if (stateFilterDesktop) {
            stateFilterDesktop.addEventListener('change', function() {
                handleStateFilterChange(this.value);
            });
        }

        if (currentLocationBtnDesktop) {
            currentLocationBtnDesktop.addEventListener('click', handleCurrentLocationClick);
        }

        // Sync input values on input change
        if (shopNameInput) {
            shopNameInput.addEventListener('input', function() {
                if (shopNameInputDesktop) shopNameInputDesktop.value = this.value;
            });
        }

        if (shopNameInputDesktop) {
            shopNameInputDesktop.addEventListener('input', function() {
                if (shopNameInput) shopNameInput.value = this.value;
            });
        }

        // Handle Enter key for search inputs
        if (shopNameInput) {
            shopNameInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    handleSearchSubmit(e);
                }
            });
        }

        if (shopNameInputDesktop) {
            shopNameInputDesktop.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    handleSearchSubmit(e);
                }
            });
        }

        // Update fetchShopsInView function to work with both mobile and desktop
        // ...existing code...

        // Rest of your existing event listeners...
        // ...existing code...
    });

    function resetMapToUS() {
        if (!map) return;

        isProgrammaticUpdate = true;

        // Center map on the US
        map.setCenter({
            lat: 37.0902,
            lng: -95.7129
        }); // Center of the US
        map.setZoom(4); // Zoom out to show the entire US

        setTimeout(() => {
            isProgrammaticUpdate = false;
            fetchShopsInView();
           // fetchShopsInView2();

        }, 1000);
    }

    // Event handling functions
    function showStoreEvents(storeId) {
        // Find events for this store
        const storeEvents = events.filter(event =>
            event.seller && event.seller.id == storeId
        );

        if (storeEvents.length === 0) return;

        // Create events modal content
        const eventsList = storeEvents.map(event => `
            <div style="border: 1px solid #e0e0e0; border-radius: 8px; padding: 15px; margin-bottom: 10px; background: white;">
                <div style="display: flex; justify-content: between; align-items: start; margin-bottom: 10px;">
                    <h5 style="margin: 0; color: #333; flex: 1;">${event.title}</h5>
                    <button onclick="showEventDetails(${event.id})" style="background: #ff6b35; color: white; border: none; padding: 4px 8px; border-radius: 4px; font-size: 11px; cursor: pointer;">
                        Details
                    </button>
                </div>
                <div style="margin-bottom: 8px;">
                    <div style="display: flex; align-items: center; margin-bottom: 5px;">
                        <i class="fa fa-calendar" style="color: #ff6b35; margin-right: 8px; width: 16px;"></i>
                        <span style="font-size: 13px;">${event.event_date}</span>
                    </div>
                    <div style="display: flex; align-items: center; margin-bottom: 5px;">
                        <i class="fa fa-clock" style="color: #ff6b35; margin-right: 8px; width: 16px;"></i>
                        <span style="font-size: 13px;">${event.event_time}</span>
                    </div>
                    <div style="display: flex; align-items: center;">
                        <i class="fa fa-map-marker" style="color: #ff6b35; margin-right: 8px; width: 16px;"></i>
                        <span style="font-size: 13px;">${event.location}</span>
                    </div>
                </div>
            </div>
        `).join('');

        const modalContent = `
            <div class="event-detail-modal" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; display: flex; align-items: center; justify-content: center;">
                <div style="background: white; border-radius: 12px; max-width: 600px; width: 90%; max-height: 80vh; overflow-y: auto; position: relative;">
                    <button onclick="closeEventModal(this)" style="position: absolute; top: 15px; right: 15px; background: none; border: none; font-size: 24px; color: #666; cursor: pointer;">&times;</button>
                    <div style="padding: 30px;">
                        <div style="text-align: center; margin-bottom: 20px;">
                            <div style="width: 60px; height: 60px; background: #ff6b35; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 15px;">
                                <i class="fa fa-calendar" style="color: white; font-size: 24px;"></i>
                            </div>
                            <h3 style="margin: 0; color: #333;">Store Events</h3>
                            <p style="margin: 5px 0; color: #666;">${storeEvents.length} event(s) found</p>
                        </div>

                        <div style="max-height: 400px; overflow-y: auto;">
                            ${eventsList}
                        </div>

                        <div style="text-align: center; margin-top: 20px;">
                            <button onclick="closeEventModal(this)" class="btn btn-outline-secondary" style="padding: 12px 30px; border-radius: 6px; font-size: 16px;">
                                Close
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;

        // Add modal to the correct container (fullscreen-safe)
        const container = getModalContainer();
        container.insertAdjacentHTML('beforeend', modalContent);
    }

    function showEventDetails(eventId) {
        // Find the event data
        const event = events.find(e => e.id == eventId);
        if (!event) return;

        // Create detailed modal content
        const modalContent = `
            <div class="event-detail-modal" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; display: flex; align-items: center; justify-content: center;">
                <div style="background: white; border-radius: 12px; max-width: 500px; width: 90%; max-height: 80vh; overflow-y: auto; position: relative;">
                    <button onclick="closeEventModal()" style="position: absolute; top: 15px; right: 15px; background: none; border: none; font-size: 24px; color: #666; cursor: pointer;">&times;</button>
                    <div style="padding: 30px;">
                        <div style="text-align: center; margin-bottom: 20px;">
                            <div style="width: 60px; height: 60px; background: #ff6b35; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 15px;">
                                <i class="fa fa-calendar" style="color: white; font-size: 24px;"></i>
                            </div>
                            <h3 style="margin: 0; color: #333;">${event.title}</h3>
                            <p style="margin: 5px 0; color: #666;">Event Details</p>
                        </div>

                        <div style="margin-bottom: 20px;">
                            <div style="display: flex; align-items: center; margin-bottom: 15px; padding: 10px; background: #f8f9fa; border-radius: 8px;">
                                <i class="fa fa-calendar" style="color: #ff6b35; margin-right: 12px; font-size: 16px;"></i>
                                <div>
                                    <strong>Date:</strong> ${event.event_date}
                                </div>
                            </div>

                            <div style="display: flex; align-items: center; margin-bottom: 15px; padding: 10px; background: #f8f9fa; border-radius: 8px;">
                                <i class="fa fa-clock" style="color: #ff6b35; margin-right: 12px; font-size: 16px;"></i>
                                <div>
                                    <strong>Time:</strong> ${event.event_time}
                                </div>
                            </div>

                            <div style="display: flex; align-items: center; margin-bottom: 15px; padding: 10px; background: #f8f9fa; border-radius: 8px;">
                                <i class="fa fa-map-marker" style="color: #ff6b35; margin-right: 12px; font-size: 16px;"></i>
                                <div>
                                    <strong>Location:</strong> ${event.location}
                                </div>
                            </div>

                            ${event.seller ? `
                            <div style="display: flex; align-items: center; margin-bottom: 15px; padding: 10px; background: #f8f9fa; border-radius: 8px;">
                                <i class="fa fa-user" style="color: #ff6b35; margin-right: 12px; font-size: 16px;"></i>
                                <div>
                                    <strong>Organizer:</strong> ${event.seller.f_name} ${event.seller.l_name}
                                </div>
                            </div>
                            ` : ''}
                        </div>

                        ${event.description ? `
                        <div style="margin-bottom: 20px;">
                            <h5 style="color: #333; margin-bottom: 10px;">Description</h5>
                            <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; line-height: 1.6;">
                                ${event.description}
                            </div>
                        </div>
                        ` : ''}

                        <div style="text-align: center;">
                            <button onclick="viewEventPage(${event.id}); return false;" class="btn btn-primary" style="background: #ff6b35; border: none; padding: 12px 30px; border-radius: 6px; color: white; font-size: 16px; margin-right: 10px; z-index: 10000; position: relative;">
                                <i class="fa fa-external-link-alt" style="margin-right: 8px;"></i>View Full Event Page
                            </button>
                            <button onclick="closeEventModal(); return false;" class="btn btn-outline-secondary" style="padding: 12px 30px; border-radius: 6px; font-size: 16px; z-index: 10000; position: relative;">
                                Close
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;

        // Add modal to the correct container (fullscreen-safe)
        const container2 = getModalContainer();
        container2.insertAdjacentHTML('beforeend', modalContent);
    }

    function closeEventModal(el) {
        if (el && el.closest) {
            const closestModal = el.closest('.event-detail-modal');
            if (closestModal) {
                closestModal.remove();
                return;
            }
        }
        const allModals = document.querySelectorAll('.event-detail-modal');
        if (allModals.length > 0) {
            allModals[allModals.length - 1].remove();
        }
    }

    function viewEventPage(eventId) {
        // Close any open modals first
        closeEventModal();

        // Small delay to ensure modal is closed before redirect
        setTimeout(function() {
            // Redirect to event detail page
            window.location.href = "{{ route('events.show', '') }}/" + eventId;
        }, 100);
    }

    // Show all events at a specific location
    function showAllEventsAtLocation(lat, lng) {
        // Find events at this location
        const locationEvents = events.filter(event =>
            event.latitude == lat && event.longitude == lng
        );

        if (locationEvents.length === 0) return;

        // Create events modal content
        const eventsList = locationEvents.map(event => `
            <div style="border: 1px solid #e0e0e0; border-radius: 8px; padding: 15px; margin-bottom: 10px; background: white;">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 10px;">
                    <h5 style="margin: 0; color: #333; flex: 1;">${event.title}</h5>
                    <button onclick="showEventDetails(${event.id})" style="background: #ff6b35; color: white; border: none; padding: 4px 8px; border-radius: 4px; font-size: 11px; cursor: pointer;">
                        Details
                    </button>
                </div>
                <div style="margin-bottom: 8px;">
                    <div style="display: flex; align-items: center; margin-bottom: 5px;">
                        <i class="fa fa-calendar" style="color: #ff6b35; margin-right: 8px; width: 16px;"></i>
                        <span style="font-size: 13px;">${event.event_date}</span>
                    </div>
                    <div style="display: flex; align-items: center; margin-bottom: 5px;">
                        <i class="fa fa-clock" style="color: #ff6b35; margin-right: 8px; width: 16px;"></i>
                        <span style="font-size: 13px;">${event.event_time}</span>
                    </div>
                    <div style="display: flex; align-items: center;">
                        <i class="fa fa-map-marker" style="color: #ff6b35; margin-right: 8px; width: 16px;"></i>
                        <span style="font-size: 13px;">${event.location}</span>
                    </div>
                </div>
            </div>
        `).join('');

        const modalContent = `
            <div class="event-detail-modal" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; display: flex; align-items: center; justify-content: center;">
                <div style="background: white; border-radius: 12px; max-width: 600px; width: 90%; max-height: 80vh; overflow-y: auto; position: relative;">
                    <button onclick="closeEventModal(this)" style="position: absolute; top: 15px; right: 15px; background: none; border: none; font-size: 24px; color: #666; cursor: pointer;">&times;</button>
                    <div style="padding: 30px;">
                        <div style="text-align: center; margin-bottom: 20px;">
                            <div style="width: 60px; height: 60px; background: #ff6b35; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 15px;">
                                <i class="fa fa-calendar" style="color: white; font-size: 24px;"></i>
                            </div>
                            <h3 style="margin: 0; color: #333;">Events at Location</h3>
                            <p style="margin: 5px 0; color: #666;">${locationEvents.length} event(s) found</p>
                        </div>

                        <div style="max-height: 400px; overflow-y: auto;">
                            ${eventsList}
                        </div>

                        <div style="text-align: center; margin-top: 20px;">
                            <button onclick="closeEventModal(this)" class="btn btn-outline-secondary" style="padding: 12px 30px; border-radius: 6px; font-size: 16px;">
                                Close
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;

        // Add modal to page
        document.body.insertAdjacentHTML('beforeend', modalContent);
    }
</script>
@endpush
