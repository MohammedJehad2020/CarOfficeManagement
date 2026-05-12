<x-master title="{{ t('My Profile') }}">
    <div class="card mb-5 mb-xl-10">
        <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse"
            data-bs-target="#kt_account_profile_details" aria-expanded="true" aria-controls="kt_account_profile_details">
            <div class="card-title m-0">
                <h3 class="fw-bolder m-0">{{ t('Profile Details') }}</h3>
            </div>
        </div>
        <div {{-- id="kt_account_settings_profile_details" --}} class="collapse show">
            <form id="profile_details_form" class="form" method="POST" action=""
                enctype="multipart/form-data">
                @csrf
                @method('patch')
                <div class="card-body border-top p-9">
                    <input type="text" name="id" value="{{ $user->id }}" hidden>
                    <div class="row mb-6">
                        <label class="col-lg-4 col-form-label fw-bold fs-6">{{ t('Logo') }}</label>
                        <div class="col-lg-8">
                            <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('assets/media/svg/avatars/blank.svg')">
                                <div class="image-input-wrapper w-125px h-125px" style="background-image: url({{ $user->logo ? asset('storage/offices/logo' . $user->logo) : asset('/assets/media/avatars/blank.png') }});"></div>
                                <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="tooltip" title="Change avatar">
                                    <i class="bi bi-pencil-fill fs-7"></i>
                                    <input type="file" name="logo" id="logo" accept=".png, .jpg, .jpeg" />
                                    <input type="hidden" name="logo_remove" />
                                </label>
                                <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel avatar">
                                    <i class="bi bi-x fs-2"></i>
                                </span>
                                <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove avatar">
                                    <i class="bi bi-x fs-2"></i>
                                </span>
                            </div>
                            <div class="form-text">{{ t('Allowed file types: png, jpg, jpeg.') }}</div>
                            <div id="logo-error" class="text-danger error-msg"></div>
                        </div>
                    </div>

                    {{-- <x-fields.profile.avatar name="logo" title="Logo" id="Logo"
                        avatar="{{ $user->logo ? asset('storage/offices/logo' . $user->logo) : asset('/assets/media/avatars/blank.png') }}" /> --}}
                    <x-fields.profile.input name="name" type="text" title="{{ t('Full Name') }}" id="name"
                        placeholder="{{ t('Full Name') }}" value="{{ $user?->name }}" />
                    <x-fields.profile.input name="email" type="email" title="{{ t('Email') }}" id="email"
                        placeholder="{{ t('Email') }}" value="{{ $user?->email }}" />
                    <x-fields.profile.input name="password" type="password" title="{{ t('Password') }}" id="password"
                        placeholder="{{ t('Password') }}" value="{{ $user?->password }}" />
                    <x-fields.profile.input name="phone" type="number" title="{{ t('Phone') }}" id="phone"
                        placeholder="{{ t('Phone') }}" value="{{ $user?->phone }}" />
                    <x-fields.profile.input name="mobile" type="number" title="{{ t('Mobile') }}" id="mobile"
                        placeholder="{{ t('Mobile') }}" value="{{ $user?->mobile }}" />
                    <x-fields.profile.input name="address" type="text" title="{{ t('Address') }}" id="address"
                        placeholder="{{ t('Address') }}" value="{{ $user?->address }}" />
                    <x-fields.profile.input name="owner_name" type="text" title="{{ t('Owner Name') }}" id="owner_name"
                        placeholder="{{ t('Owner Name') }}" value="{{ $user?->owner_name }}" />
                    <div class="row mb-6">
                        <label class="col-lg-4 col-form-label fw-bold fs-6">{{ t('License Image') }}</label>
                        <div class="col-lg-8">
                            <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('assets/media/svg/avatars/blank.svg')">
                                <div class="image-input-wrapper w-125px h-125px" style="background-image: url({{ $user->license_image ? asset('storage/offices/license' . $user->license_image) : asset('/assets/media/avatars/blank.png') }});"></div>
                                <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="tooltip" title="Change avatar">
                                    <i class="bi bi-pencil-fill fs-7"></i>
                                    <input type="file" name="license_image" id="license_image" accept=".png, .jpg, .jpeg" />
                                    <input type="hidden" name="license_image_remove" />
                                </label>
                                <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel avatar">
                                    <i class="bi bi-x fs-2"></i>
                                </span>
                                <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove avatar">
                                    <i class="bi bi-x fs-2"></i>
                                </span>
                            </div>
                            <div class="form-text">{{ t('Allowed file types: png, jpg, jpeg.') }}</div>
                            <div id="license_image-error" class="text-danger error-msg"></div>
                        </div>
                    </div>
                  
                    <div class="row mb-6">
                    <label class="col-lg-4 col-form-label required fw-bold fs-6">{{ t('License Expire') }}</label>
                    <div class="col-lg-8 fv-row">
                        <input type="text" name="license_expire" id="owner_license_expire_datepicker"
                            class="form-control form-control-lg form-control-solid"
                            placeholder="{{ t('License Expire') }}" value="{{ $user?->license_expire }}" />
                        <div id="license_expire-error" class="text-danger error-msg"></div>
                    </div>
                    </div>
                    <div class="row mb-6">
                        <label class="col-lg-4 col-form-label fw-bold fs-6">{{ t('Location Lon') }}</label>
                        <div class="col-lg-8 fv-row">
                            <input type="text" name="location_lon" id="longitude"
                                class="form-control form-control-lg form-control-solid"
                                placeholder="{{ t('Location Lon') }}" value="{{ $user?->location_lon }}" />
                            <div id="location_lon-error" class="text-danger error-msg"></div>
                        </div>
                    </div>
                    <div class="row mb-6">
                        <label class="col-lg-4 col-form-label fw-bold fs-6">{{ t('Location lat') }}</label>
                        <div class="col-lg-8 fv-row">
                            <input type="text" name="location_lat" id="latitude"
                                class="form-control form-control-lg form-control-solid"
                                placeholder="{{ t('Location Lat') }}" value="{{ $user?->location_lat }}" />
                            <div id="location_lat-error" class="text-danger error-msg"></div>
                        </div>
                    </div>

                    <div class="row mb-6">
                        <label
                            class="col-lg-4 col-form-label required fw-bold fs-6">{{ t('Location in Map') }}</label>
                        <div class="col-lg-8 fv-row">
                            <div id="map_officer" style="height:300px; width: 800px;" class="my-3"></div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end py-6 px-9">
                    <x-buttons.discard-button />
                    <x-buttons.submit-button />
                </div>
            </form>
        </div>
    </div>
</x-master>

<script>
    $('#profile_details_form').submit(function(e) {
        e.preventDefault();
        var id = $('#id').val();
        var url = '{{ route('offices.update', ':id') }}'
        url = url.replace(':id', id);
        let formData = new FormData(this);
        $.ajax({
            type: 'POST',
            url: url,
            data: formData,
            contentType: false,
            processData: false,
            success: (data) => {
                var index = data;
                $.each(data, function(index, value) {
                    $('#' + value).removeClass('invalid-border');
                    $('#' + value + "_valid").removeClass('d-block');
                    $('#' + value + "_valid").html();
                });
                document.getElementById('profile_details_form')
                    .reset(); //reset all inputs in form after storing data
                //console.log(data);
                $('.error-msg').text('');

                Swal.fire({
                    text: "Edited Successfully",
                    icon: "success",
                    buttonsStyling: false,
                    confirmButtonText: "Ok, got it!",
                    customClass: {
                        confirmButton: "btn btn-primary"
                    }
                });
            },
            error: function(data) {
                $('.error-msg').text('');
                var errors = data.responseJSON.errors;
                var erorr_arr = [];
                $.each(errors, function(index, value) {
                    var id_error = index + '-error';
                    $('#' + id_error).text(value[0]);
                });
            }
        });
    });
</script>
{{-- Google Map --}}
<script>
    let map_officer;

    function initMap() {
        map_officer = new google.maps.Map(document.getElementById("map_officer"), {
            center: {
                lat: -34.397,
                lng: 150.644
            },
            zoom: 8,
            scrollwheel: true,
        });

        const uluru = {
            lat: -34.397,
            lng: 150.644
        };
        let marker = new google.maps.Marker({
            position: uluru,
            map: map_officer,
            draggable: true
        });

        google.maps.event.addListener(marker, 'position_changed',
            function() {
                let lat = marker.position.lat()
                let lng = marker.position.lng()
                $('#latitude').val(lat);
                $('#longitude').val(lng);
            })

        google.maps.event.addListener(map_officer, 'click',
            function(event) {
                pos = event.latLng
                marker.setPosition(pos)
            })
    }
</script>
<script>
    $('#owner_license_expire_datepicker').flatpickr();
</script>
