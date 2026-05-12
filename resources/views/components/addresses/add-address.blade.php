<div class="modal fade" id="kt_modal_add_address" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content">
            <div class="modal-header" id="kt_modal_add_user_header">
                <h2 class="fw-bolder">{{ t('Add Address') }}</h2>
                <div class="btn btn-icon btn-sm btn-active-icon-primary" data-kt-users-modal-action="close" data-bs-dismiss="modal">
                    <span class="svg-icon svg-icon-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none">
                            <rect opacity="0.5" x="6" y="17.3137" width="16" height="2"
                                rx="1" transform="rotate(-45 6 17.3137)" fill="black" />
                            <rect x="7.41422" y="6" width="16" height="2" rx="1"
                                transform="rotate(45 7.41422 6)" fill="black" />
                        </svg>
                    </span>
                </div>
            </div>
            <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                <form id="add-address" class="form" method="POST"
                    action="{{ route('addresses.store') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="text" name="customer_id" value="{{ $customerid }}" hidden>
                    <div class="d-flex flex-column scroll-y me-n7 pe-7" id="kt_modal_add_user_scroll"
                        data-kt-scroll="true" data-kt-scroll-activate="{default: false, lg: true}"
                        data-kt-scroll-max-height="auto" data-kt-scroll-dependencies="#kt_modal_add_user_header"
                        data-kt-scroll-wrappers="#kt_modal_add_user_scroll" data-kt-scroll-offset="300px">
                      
                        <div class="fv-row mb-7">
                            <label class="required fw-bold fs-6 mb-2 @error('title') is-invalid @enderror">{{ t('Title') }}</label>
                            <input type="text" name="title" id="add_title" class="form-control form-control-solid mb-3 mb-lg-0" placeholder="{{ t('Title') }}" />
                            <div id="add-title-error" class="text-danger error-msg">{{-- $message --}}</div>
                        </div>
                        <div class="mb-7 fv-row">
                            <label for="role_id" class="required fs-5 fw-bold mb-2 @error('city') is-invalid @enderror">{{ t('City')}}</label>
                            <select name="city_id" id="city_id" data-control="select2" data-hide-search="true" data-placeholder="{{ t('Select City') }}" class="form-select form-select-solid">
                                    <option value="{{ null }}">{{ t('Select Role') }}</option>
                                    @foreach($cities as $city)
                                      <option value="{{ $city->id }}" {{ @(($city->id == $value) ?'selected':'') }}>{{ t($city->name) }}</option>
                                    @endforeach
                                </select>
                            <div id="add-city_id-error" class="text-danger error-msg">{{-- $message --}}</div>
                        </div>
                        
                        <div class="fv-row mb-7">
                            <label class="required fw-bold fs-6 mb-2 @error('address') is-invalid @enderror">{{ t('Address') }}</label>
                            <input type="text" name="address" id="add_address" class="form-control form-control-solid mb-3 mb-lg-0" placeholder="{{ t('Address') }}" />
                            <div id="add-address-error" class="text-danger error-msg">{{-- $message --}}</div>
                        </div>

                        <div class="fv-row mb-7">
                            <label class="required fw-bold fs-6 mb-2 @error('location_lon') is-invalid @enderror">{{ t('Location Lon') }}</label>
                            <input type="text" name="location_lon" id="address_location_lon" class="form-control form-control-solid mb-3 mb-lg-0" placeholder="{{ t('Location Lon') }}" />
                            <div id="add-location_lon-error" class="text-danger error-msg">{{-- $message --}}</div>
                        </div>

                        <div class="fv-row mb-7">
                            <label class="required fw-bold fs-6 mb-2 @error('location_lat') is-invalid @enderror">{{ t('Location Lat') }}</label>
                            <input type="text" name="location_lat" id="address_location_lat" class="form-control form-control-solid mb-3 mb-lg-0" placeholder="{{ t('Location Lat') }}" />
                            <div id="add-location_lat-error" class="text-danger error-msg">{{-- $message --}}</div>
                        </div>
                        <div class="mb-7 fv-row">
                            <div id="map-customer" style="height:200px; width: 500px;" class="my-3 map-customer"></div>
                        </div>
                    </div>
                    <div class="text-center pt-15">
                        <x-buttons.discard-button />
                        <x-buttons.submit-button />
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
