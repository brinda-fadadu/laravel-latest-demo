<div {{ $attributes }} class="h-350">
    @if (count($producers) === 1 && $producers[0]['latitude'] === null && $producers[0]['longitude'] === null)
        <div class="jumbotron jumbotron-fluid">
            <div class="container">
                <p class="lead text-capitalize text-muted">{{ translate('cannot_find_address') }}</p>
            </div>
        </div>
    @else
        <div id="map" class="h-100"></div>
    @endif
</div>

<script
        src="https://maps.googleapis.com/maps/api/js?key={{getWebConfig('map_api_key')}}&loading=async&libraries=places,geometry&callback=initMap">
</script>

<script>
    let map, infoWindow, bounds;
    let markers = [];
    let initialBoundsSet = false;
    let mapBoundsChangedTimer;
    let userZoomAction = false;

    async function initMap() {
        const producers = {{ Illuminate\Support\Js::from($producers) }};

        // Normalize producers data structure
        if (typeof producers.data === 'object') {
            producers.data = Object.values(producers.data);
        }

        if (producers.length === 1) {
            producers.data = producers;
        }

        const isSelectedProducerPage = producers.data.length === 1;

        // Washington State coordinates (with zoom level 9)
        let washingtonState = {
            center: {lat: 47.7511, lng: -120.7401},
            zoom: 13
        };

        // Initialize map with Washington State view
        map = new google.maps.Map(document.getElementById("map"), {
            center: isSelectedProducerPage && producers.data[0].latitude ?
                {lat: Number(producers.data[0].latitude), lng: Number(producers.data[0].longitude)} :
                washingtonState.center,
            zoom: 13,
            mapTypeControl: true,
            streetViewControl: true,
            fullscreenControl: true,
            zoomControl: true, // Disable default zoom controls
            styles: [
                {
                    "featureType": "administrative",
                    "elementType": "labels.text.fill",
                    "stylers": [{"color": "#444444"}]
                },
                {
                    "featureType": "landscape",
                    "elementType": "all",
                    "stylers": [{"color": "#f2f2f2"}]
                },
                {
                    "featureType": "poi",
                    "elementType": "all",
                    "stylers": [{"visibility": "off"}]
                },
                {
                    "featureType": "road",
                    "elementType": "all",
                    "stylers": [{"saturation": -100}, {"lightness": 45}]
                },
                {
                    "featureType": "road.highway",
                    "elementType": "all",
                    "stylers": [{"visibility": "simplified"}]
                },
                {
                    "featureType": "road.arterial",
                    "elementType": "labels.icon",
                    "stylers": [{"visibility": "off"}]
                },
                {
                    "featureType": "transit",
                    "elementType": "all",
                    "stylers": [{"visibility": "off"}]
                },
                {
                    "featureType": "water",
                    "elementType": "all",
                    "stylers": [{"color": "#b3e4f8"}, {"visibility": "on"}]
                }
            ]
        });

        infoWindow = new google.maps.InfoWindow();
        bounds = new google.maps.LatLngBounds();

        // Add markers for each producer
        for (const producer of producers.data) {
            if (producer.latitude && producer.longitude) {
                addMarker({
                    id: producer.id,
                    position: {
                        lat: Number(producer.latitude),
                        lng: Number(producer.longitude)
                    },
                    icon: producer.businessCategory?.icon ?
                        "{{ asset('storage/shop-category') }}/" + producer.businessCategory?.icon.key :
                        null,
                    title: producer.name || '',
                    // Use image_full_url with the getStorageImages path pattern
                    image: producer.image_full_url ?
                        (typeof producer.image_full_url === 'object' ? producer.image_full_url.path : "{{ asset('storage/shop') }}/" + producer.image_full_url.key) :
                        "{{ asset('public/assets/back-end/img/160x160/img1.jpg') }}",
                    bannerImage: producer.banner_full_url ?
                        (typeof producer.banner_full_url === 'object' ? producer.banner_full_url.path : "{{ asset('storage/shop/banner') }}/" + producer.banner_full_url.key) :
                        (producer.image_full_url ?
                            (typeof producer.image_full_url === 'object' ? producer.image_full_url.path : "{{ asset('storage/shop') }}/" + producer.image_full_url.key) :
                            "{{ asset('public/assets/back-end/img/160x160/img1.jpg') }}"),
                    rating: producer.avg_rating || producer.average_rating || 0,
                    reviewCount: producer.rating_count || producer.review_count || producer.total_review || 0,
                    address: producer.address || '',
                    productsCount: producer.products_count || 0,
                    slugUrl: producer.slug_url || (producer.slug ? `/shop/${producer.slug}` : '#'),
                    // Map icon data
                    is_operational: producer.is_operational !== undefined ? producer.is_operational : true,
                    open_to_public: producer.open_to_public !== undefined ? producer.open_to_public : true,
                    category_name: producer.category_name || producer.business_category || producer.businessCategory?.name || 'Store'
                });

                bounds.extend({
                    lat: Number(producer.latitude),
                    lng: Number(producer.longitude)
                });
            }
        }

        // Check if we have URL parameters for map bounds
        const urlParams = new URLSearchParams(window.location.search);
        if (!isSelectedProducerPage && urlParams.has('ne_lat') && urlParams.has('ne_lng') && urlParams.has('sw_lat') && urlParams.has('sw_lng')) {
            const neLat = parseFloat(urlParams.get('ne_lat'));
            const neLng = parseFloat(urlParams.get('ne_lng'));
            const swLat = parseFloat(urlParams.get('sw_lat'));
            const swLng = parseFloat(urlParams.get('sw_lng'));

            if (!isNaN(neLat) && !isNaN(neLng) && !isNaN(swLat) && !isNaN(swLng)) {
                const savedBounds = new google.maps.LatLngBounds(
                    new google.maps.LatLng(swLat, swLng),
                    new google.maps.LatLng(neLat, neLng)
                );
                map.fitBounds(savedBounds);
                initialBoundsSet = true;
            }
        }
        // If no URL parameters for bounds, check if we have markers
        else if (markers.length > 0) {
            // If there are markers in Washington state, focus on them
            const washingtonBounds = new google.maps.LatLngBounds(
                new google.maps.LatLng(45.5, -124.7), // SW corner of Washington state
                new google.maps.LatLng(49.0, -116.9)  // NE corner of Washington state
            );

            // Check if any markers are within Washington state
            let markersInWashington = false;
            let centerLat = 0, centerLng = 0, markerCount = 0;

            for (let i = 0; i < markers.length; i++) {
                const position = markers[i].marker.getPosition();
                if (washingtonBounds.contains(position)) {
                    markersInWashington = true;
                    centerLat += position.lat();
                    centerLng += position.lng();
                    markerCount++;
                }
            }

            if (markersInWashington) {
                // Center on Washington markers
                map.setCenter({
                    lat: centerLat / markerCount,
                    lng: centerLng / markerCount
                });
            } else {
                // Center on all markers
                for (let i = 0; i < markers.length; i++) {
                    const position = markers[i].marker.getPosition();
                    centerLat += position.lat();
                    centerLng += position.lng();
                }
                map.setCenter({
                    lat: centerLat / markers.length,
                    lng: centerLng / markers.length
                });
            }

            // Set fixed zoom level of 9
            map.setZoom(13);
            initialBoundsSet = true;
        }
        // If no bounds from URL and no markers, ensure we show Washington
        else {
            // Make sure the map shows Washington State
            map.setCenter(washingtonState.center);
            map.setZoom(washingtonState.zoom);
        }

        // Add event listener for map bounds changes
        map.addListener('idle', function() {
            clearTimeout(mapBoundsChangedTimer);
            mapBoundsChangedTimer = setTimeout(function() {
                updateShownStores();
                updateBoundsInputs();

                // Only reset zoom level if not a user-initiated zoom
                if (isSelectedProducerPage && map.getZoom() !== 13 && !userZoomAction) {
                    map.setZoom(13);
                }

                // Reset the flag after processing
                userZoomAction = false;
            }, 300);
        });

        // Add a visible boundary for Washington State
        new google.maps.Polygon({
            paths: [
                {lat: 49.0, lng: -124.7},  // NW
                {lat: 49.0, lng: -116.9},  // NE
                {lat: 46.0, lng: -116.9},  // SE
                {lat: 46.0, lng: -124.7}   // SW
            ],
            strokeColor: '#1a9bff',
            strokeOpacity: 0.8,
            strokeWeight: 2,
            fillColor: '#1a9bff',
            fillOpacity: 0.1,
            map: map
        });

        // Initial store filtering
        setTimeout(function() {
            updateShownStores();
            updateBoundsInputs();
        }, 500);
    }

    // Fixed zoom functions
    function zoomIn() {
        if (map && map.getZoom() < 20) {
            userZoomAction = true; // Set flag to prevent auto-zoom reset
            map.setZoom(map.getZoom() + 1);
        }
    }

    function zoomOut() {
        if (map && map.getZoom() > 1) {
            userZoomAction = true; // Set flag to prevent auto-zoom reset
            map.setZoom(map.getZoom() - 1);
        }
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
    function createCategoryIcon(borderColor, categoryName) {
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
        ctx.beginPath();
        ctx.rect(21, 24, 8, 6);
        ctx.stroke();
        ctx.beginPath();
        ctx.arc(31, 27, 2, 0, Math.PI);
        ctx.stroke();
        ctx.beginPath();
        ctx.arc(25, 20, 2, 0, 2 * Math.PI);
        ctx.fill();
    }

    function drawWineSymbol(ctx, centerX = 25, centerY = 20) {
        ctx.beginPath();
        ctx.moveTo(21, 16);
        ctx.lineTo(29, 16);
        ctx.lineTo(28, 26);
        ctx.lineTo(22, 26);
        ctx.closePath();
        ctx.stroke();
        ctx.beginPath();
        ctx.moveTo(25, 26);
        ctx.lineTo(25, 30);
        ctx.stroke();
    }

    function drawBottleSymbol(ctx, centerX = 25, centerY = 20) {
        ctx.beginPath();
        ctx.rect(21, 18, 8, 12);
        ctx.stroke();
        ctx.beginPath();
        ctx.rect(19, 14, 12, 4);
        ctx.fill();
    }

    function drawShoppingCartSymbol(ctx, centerX = 25, centerY = 20) {
        ctx.beginPath();
        ctx.arc(22, 30, 2, 0, 2 * Math.PI);
        ctx.arc(28, 30, 2, 0, 2 * Math.PI);
        ctx.stroke();
        ctx.beginPath();
        ctx.moveTo(19, 18);
        ctx.lineTo(31, 18);
        ctx.lineTo(30, 12);
        ctx.lineTo(20, 12);
        ctx.closePath();
        ctx.stroke();
    }

    function drawFactorySymbol(ctx, centerX = 25, centerY = 20) {
        ctx.beginPath();
        ctx.rect(21, 24, 8, 6);
        ctx.stroke();
        ctx.beginPath();
        ctx.rect(25, 20, 2, 4);
        ctx.fill();
        ctx.beginPath();
        ctx.arc(26, 18, 1.5, 0, 2 * Math.PI);
        ctx.arc(27, 16, 1.5, 0, 2 * Math.PI);
        ctx.fill();
    }

    function drawTruckSymbol(ctx, centerX = 25, centerY = 20) {
        ctx.beginPath();
        ctx.rect(18, 20, 16, 8);
        ctx.stroke();
        ctx.beginPath();
        ctx.arc(22, 30, 3, 0, 2 * Math.PI);
        ctx.arc(30, 30, 3, 0, 2 * Math.PI);
        ctx.stroke();
    }

    function drawHammerSymbol(ctx, centerX = 25, centerY = 20) {
        ctx.beginPath();
        ctx.moveTo(22, 15);
        ctx.lineTo(22, 30);
        ctx.stroke();
        ctx.beginPath();
        ctx.rect(18, 12, 8, 4);
        ctx.fill();
    }

    function drawFishSymbol(ctx, centerX = 25, centerY = 20) {
        ctx.beginPath();
        ctx.ellipse(25, 25, 6, 3, 0, 0, 2 * Math.PI);
        ctx.stroke();
        ctx.beginPath();
        ctx.moveTo(19, 25);
        ctx.lineTo(12, 22);
        ctx.lineTo(12, 28);
        ctx.closePath();
        ctx.fill();
    }

    function drawBeeSymbol(ctx, centerX = 25, centerY = 20) {
        ctx.beginPath();
        ctx.ellipse(25, 25, 4, 3, 0, 0, 2 * Math.PI);
        ctx.stroke();
        ctx.beginPath();
        ctx.arc(22, 22, 2, 0, 2 * Math.PI);
        ctx.arc(28, 22, 2, 0, 2 * Math.PI);
        ctx.stroke();
    }

    function drawMarketSymbol(ctx, centerX = 25, centerY = 20) {
        ctx.beginPath();
        ctx.moveTo(18, 30);
        ctx.lineTo(25, 15);
        ctx.lineTo(32, 30);
        ctx.closePath();
        ctx.stroke();
        ctx.beginPath();
        ctx.moveTo(20, 30);
        ctx.lineTo(20, 35);
        ctx.moveTo(30, 30);
        ctx.lineTo(30, 35);
        ctx.stroke();
    }

    function drawStoreSymbol(ctx, centerX = 25, centerY = 20) {
        ctx.beginPath();
        ctx.rect(18, 20, 14, 10);
        ctx.stroke();
        ctx.beginPath();
        ctx.rect(22, 25, 6, 5);
        ctx.stroke();
        ctx.beginPath();
        ctx.moveTo(18, 20);
        ctx.lineTo(25, 12);
        ctx.lineTo(32, 20);
        ctx.stroke();
    }

    function addMarker(store) {
        // Create custom marker with conditional icon based on operational status
        let markerIcon = null;

        // Get operational status and category data
        const isOperational = store.is_operational !== undefined ? store.is_operational : true;
        const openToPublic = store.open_to_public !== undefined ? store.open_to_public : true;
        const categoryName = store.category_name || store.business_category || 'Store';

        // Create a custom marker with operational status colors
        const borderColor = getOperationalColor(isOperational, openToPublic);

        // Create category-specific icon with proper color coding
        const iconUrl = createCategoryIcon(borderColor, categoryName);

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
            producerId: store.id,
            clickable: true,
            optimized: false
        });

        // Safely handle rating - ensure it's a number
        const rating = typeof store.rating === 'number' ? store.rating : (parseFloat(store.rating) || 0);
        const reviewCount = store.reviewCount || 0;

        const content = `
            <div style="width: 250px; padding: 10px;">
                <img src="${store.bannerImage}" alt="${store.title}" style="width: 100%; height: 150px; object-fit: cover; border-radius: 8px; margin-bottom: 10px;">
                <h5 style="margin-bottom: 5px;">${store.title}</h5>
                <div style="margin-bottom: 5px;">
                    <i class="fa fa-star" style="color: #FFD700;"></i>
                    <span>${rating.toFixed(1)} (${reviewCount})</span>
                </div>
                <p style="margin-bottom: 5px; color: #717171;">${store.address}</p>
                <p style="margin-bottom: 10px; color: #717171;">${store.productsCount || 0} products</p>
                <a href="${store.slugUrl}" class="btn btn-primary btn-sm w-100">{{ translate('visit_store') }}</a>
            </div>
        `;

        // Add click event to marker - ensure it works for all marker types
        marker.addListener("click", function() {
            // Close any open info windows
            if (infoWindow) {
                infoWindow.close();
            }

            // Open info window
            infoWindow.setContent(content);
            infoWindow.open(map, marker);

            // Highlight corresponding producer card
            highlightProducerCard(store.id);
        });

        // Save marker reference
        markers.push({
            marker: marker,
            producerId: store.id
        });
    }

    function highlightProducerCard(producerId) {
        // Remove highlight from all producer cards
        document.querySelectorAll('.producer-card').forEach(card => {
            card.style.boxShadow = '0 2px 8px rgba(0,0,0,0.08)';
        });

        // Add highlight to the selected card
        const card = document.querySelector(`.producer-card[data-id="${producerId}"]`);
        if (card) {
            card.style.boxShadow = '0 0 0 2px #1a9bff';
            card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    }

    function updateShownStores() {
        if (!map || !map.getBounds()) return;

        const bounds = map.getBounds();
        let visibleCount = 0;

        // Check each producer card if it's within the current map bounds
        document.querySelectorAll('.producer-card').forEach(card => {
            const lat = parseFloat(card.getAttribute('data-lat'));
            const lng = parseFloat(card.getAttribute('data-lng'));

            // Skip producers with invalid coordinates
            if (!lat || !lng || isNaN(lat) || isNaN(lng) || (lat === 0 && lng === 0)) {
                if (card.closest('.producer-item')) {
                    card.closest('.producer-item').style.display = 'none';
                }
                return;
            }

            const isInBounds = bounds.contains(new google.maps.LatLng(lat, lng));

            // Show or hide the card based on map bounds
            if (isInBounds) {
                if (card.closest('.producer-item')) {
                    card.closest('.producer-item').style.display = 'block';
                }
                visibleCount++;
            } else {
                if (card.closest('.producer-item')) {
                    card.closest('.producer-item').style.display = 'none';
                }
            }
        });

        // Update producer count if element exists
        const countElement = document.getElementById('producer-count-number');
        if (countElement) {
            countElement.textContent = visibleCount;
        }

        // Update markers visibility
        markers.forEach(markerInfo => {
            const producerCard = document.querySelector(`.producer-card[data-id="${markerInfo.producerId}"]`);
            if (producerCard) {
                const isVisible = producerCard.closest('.producer-item')
                    ? producerCard.closest('.producer-item').style.display !== 'none'
                    : true;
                markerInfo.marker.setVisible(isVisible);
            }
        });
    }

    function updateBoundsInputs() {
        const bounds = map.getBounds();
        if (bounds) {
            const ne = bounds.getNorthEast();
            const sw = bounds.getSouthWest();

            // Check if we have these inputs, create them if needed
            let neLat = document.getElementById('ne_lat');
            let neLng = document.getElementById('ne_lng');
            let swLat = document.getElementById('sw_lat');
            let swLng = document.getElementById('sw_lng');

            if (neLat) neLat.value = ne.lat();
            if (neLng) neLng.value = ne.lng();
            if (swLat) swLat.value = sw.lat();
            if (swLng) swLng.value = sw.lng();
        }
    }

    function zoomIn() {
        map.setZoom(map.getZoom() + 1);
    }

    function zoomOut() {
        map.setZoom(map.getZoom() - 1);
    }

    function toggleFullscreenMap() {
        const mapElement = document.querySelector('#map');

        if (document.fullscreenElement) {
            document.exitFullscreen();
        } else {
            mapElement.requestFullscreen().catch(err => {
                console.error(`Error attempting to enable fullscreen: ${err.message}`);
            });
        }
    }

    // Add event listeners to producer cards after DOM is loaded
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.producer-card').forEach(card => {
            card.addEventListener('click', function(e) {
                // Skip if clicking on favorite button
                if (e.target.closest('.favorite-btn')) {
                    return;
                }

                const producerId = this.getAttribute('data-id');
                const lat = parseFloat(this.getAttribute('data-lat'));
                const lng = parseFloat(this.getAttribute('data-lng'));

                // Only center map if coordinates are valid
                if (lat && lng && lat !== 0 && lng !== 0) {
                    // Center map on this location
                    map.setCenter({lat: lat, lng: lng});
                    map.setZoom(15);

                    // Find and trigger the marker click
                    const marker = markers.find(m => m.producerId == producerId);
                    if (marker) {
                        google.maps.event.trigger(marker.marker, 'click');
                    }
                }
            });
        });

        // Handle search form submission
        const searchForm = document.getElementById('search-form');
        if (searchForm) {
            searchForm.addEventListener('submit', function(e) {
                // Don't stop form submission, but ensure we include map bounds
                updateBoundsInputs();
            });
        }
    });
</script>

<style>
    .gm-style .gm-style-iw-d {
        max-height: none !important;
    }

    .gm-style-iw-c {
        max-height: 400px !important;
    }

    .gm-ui-hover-effect>span {
        height: 14px !important;
        width: 14px !important;
        margin: 0px !important;
    }

    .gm-style-iw-chr button {
        width: 18px !important;
        height: 14px !important;
        padding-left: 5px !important;
        padding-top: 4px !important;
    }
</style>
