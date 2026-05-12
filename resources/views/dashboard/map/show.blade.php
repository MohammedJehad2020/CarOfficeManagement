<x-master title="{{ t('Map') }}">
    <div id="kt_modal_add_order"></div>

    <div class="card">
                <div class="card-header border-0 pt-6">
                    <div id="mapDrivers" style="height: 600px;" class="card-body border-top p-9 mb-9"></div>

                </div>
    </div>
    {{-- Google Map --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
<script>
    var mapDrivers = L.map('mapDrivers').setView([0, 0], 2);
    const locations_url = '{{ route('drivers.locations') }}';
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
    }).addTo(mapDrivers);

    function createCustomIcon(driver) {
        var imageUrl = driver.image ?
            '{{ url(asset("storage/uploads/drivers-images/")) }}' + '/' + driver.image :
            '{{ url(asset("/assets/media/avatars/blank.png")); }}';

        return L.divIcon({
            className: 'custom-marker',
            html: `<div class="custom-marker-img" style="background-image: url(${imageUrl});"></div>
                   <div class="driver-name-overlay">${driver.name}</div>`,
            iconSize: [32, 32],
        });
    }

    function createPopupContent(driver) {
        var driverId = driver.id
        var is_free= '';
       
       if(driver.has_two_order_in_progress == 'true' || (driver.last_order != null && driver.waiting_order != null)){
           is_free = '{{ t("False") }}';
       }else{
           is_free = '{{ t("True") }}';
       }
       
        var addButton = '';
        var orderDetails = '';
        var has_waiting_order = '';
        var has_two_order = '';
        if(driver.waiting_order != null ){
            has_waiting_order = `<div class="card text-center mt-2">
                        <div class="m-3">
                                <div class="fw-semibold text-gray-600 fs-7">
                                    <span class="fw-bold text-gray-700 fs-6">{{ t('He has an order on waiting List') }} <br></span>
                                </div>
                        </div>
                    </div>  `;
        }
        if(driver.has_two_order_in_progress == 'true'){
            has_two_order = `<div class="card text-center mt-2">
                        <div class="m-3">
                                <div class="fw-semibold text-gray-600 fs-7">
                                    <span class="fw-bold text-gray-700 fs-6">{{ t('He has two orders that he is working on delivering') }} <br></span>
                                </div>
                        </div>
                    </div>  `;
        }
        if (!(driver.has_two_order_in_progress == 'true' || (driver.last_order != null && driver.waiting_order != null))) {
            addButton = ` <div class="mt-3 ">
                        <button type="button" onclick="add_order(${driver.id})" class="btn btn-sm btn-primary">
                            <span class="svg-icon svg-icon-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1" transform="rotate(-90 11.364 20.364)" fill="black" />
                                    <rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="black" />
                                </svg>
                            </span>{{ t('Add Order') }}
                        </button>
                    </div>`;
        }
        if(driver.last_order != null && driver.waiting_order == null && driver.has_two_order_in_progress == 'false'){
            orderDetails = `<div class="card card-sm mt-3">
                        <div class="card-body">
                            <h5 class="mb-5 fw-bolder text-primary">{{ t('Order Details') }}</h5>
                            <div class="text-start">
                                <div class="mb-3">
                                    <div class="fw-semibold text-gray-600 fs-7">{{ t('Customer : ') }}
                                        <span class="fw-bold text-gray-700 fs-6">${driver.last_order.customer.name} <br></span>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="fw-semibold text-gray-600 fs-7">{{ t('From : ') }}
                                        <span class="fw-bold text-gray-700 fs-6">${driver.last_order.address_from} <br></span>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="fw-semibold text-gray-600 fs-7">{{ t('To : ') }}
                                        <span class="fw-bold text-gray-700 fs-6">${driver.last_order.address_to} <br></span>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="fw-semibold text-gray-600 fs-7">{{ t('Started At : ') }}
                                        <span class="fw-bold text-gray-700 fs-6">${driver.last_order.started_at ? driver.last_order.started_at : '--'} <br></span>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="fw-semibold text-gray-600 fs-7">{{ t('End At : ') }}
                                        <span class="fw-bold text-gray-700 fs-6">${driver.last_order.end_at ? driver.last_order.end_at : '--'} <br></span>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="fw-semibold text-gray-600 fs-7">{{ t('Cost : ') }}
                                        <span class="fw-bold text-gray-700 fs-6">${driver.last_order.cost} <br></span>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="fw-semibold text-gray-600 fs-7">{{ t('Waiting Time : ') }}
                                        <span class="fw-bold text-gray-700 fs-6">${driver.last_order.waiting_time} <br></span>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="fw-semibold text-gray-600 fs-7">{{ t('Waiting Cost : ') }}
                                        <span class="fw-bold text-gray-700 fs-6">${driver.last_order.waiting_cost} <br></span>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="fw-semibold text-gray-600 fs-7">{{ t('Status : ') }}
                                           <span class="badge badge-light-${driver.last_order.status_color} me-2">${driver.last_order.status_name}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>`;
        }

         return `<div>
                    <div class="card text-center mt-2">
                        <div class="m-3">
                                <div class="fw-semibold text-gray-600 fs-7">{{ t('Driver : ') }}
                                    <span class="fw-bold text-gray-700 fs-6">${driver.name} <br></span>
                                </div>
                        </div>
                    </div> 
                    <div class="card text-center mt-2">
                        <div class="m-3">
                                <div class="fw-semibold text-gray-600 fs-7">{{ t('Free : ') }}
                                    <span class="fw-bold text-gray-700 fs-6">${is_free} <br></span>
                                </div>
                        </div>
                    </div> 
                    ${has_two_order} 
                     ${has_waiting_order}   
                     ${orderDetails}
                     ${addButton}
                </div>`; 
    }

    function addMarker(location) {
        var customIcon = createCustomIcon(location.driver);

        var marker = L.marker([location.location_lat, location.location_long], { icon: customIcon })
            .addTo(mapDrivers)
            .bindPopup(createPopupContent(location.driver))
            .on('popupopen', function (e) {
                var popup = e.popup;
                var content = popup.getContent();
            });
    }

    // Fetch driver locations from the API
    fetch(locations_url)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(latestLocations => {
            latestLocations.forEach(location => {
                addMarker(location);
            });
        })
        .catch(error => {
            console.error('Fetch error:', error);
        });
</script>
<script>
    function add_order(id) {
        url = '{{ route('drivers.addOrder', ':id') }}',
            url = url.replace(':id', id);

        $.ajax({
            type: "GET",
            url: url,
            data: {},
            success: function(response) {
                $('#kt_modal_add_order').replaceWith(response);
                $('#kt_modal_add_order').modal('show');
            }
        });

    }
</script>

</x-master>
@include('dashboard.includes.scripts.orderJs')

