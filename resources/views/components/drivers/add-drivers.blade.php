<div class="modal fade" id="kt_modal_add_user" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content">
            <div class="modal-header" id="kt_modal_add_user_header">
                <h2 class="fw-bolder">{{ t('Add User') }}</h2>
                <div class="btn btn-icon btn-sm btn-active-icon-primary" data-kt-users-modal-action="close" data-bs-dismiss="modal">
                    <span class="svg-icon svg-icon-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="black" />
                            <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="black" />
                        </svg>
                    </span>
                </div>
            </div>
            <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                <form {{-- id="kt_modal_add_user_form" --}} id="add-user" class="form" method="POST" action="{{ route('drivers.store') }}" enctype="multipart/form-data">
                    @csrf
                   {{-- <input type="text" name="id" value="{{ null }}" hidden> --}}
                    <div class="d-flex flex-column scroll-y me-n7 pe-7" id="kt_modal_add_user_scroll" data-kt-scroll="true" data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-max-height="auto" data-kt-scroll-dependencies="#kt_modal_add_user_header" data-kt-scroll-wrappers="#kt_modal_add_user_scroll" data-kt-scroll-offset="300px">
                        <x-fields.avatar title="{{ t('Avatar') }}" name="image" id="avatar" avatar="{{ asset('assets/media/avatars/300-6.jpg') }}" />
                        <x-fields.input title="{{ t('Full Name') }}" type="text" name="name" id="name" value="" placeholder="{{ t('Full name') }}" />
                        <x-fields.input title="{{ t('Mobile') }}" type="number" name="mobile" id="mobile" value="" placeholder="{{ t('Mobile') }}" />
                        <x-fields.input title="{{ t('Password') }}" type="password" name="password" id="password" value="" placeholder="{{ t('Password') }}" />
                        <x-fields.input title="{{ t('Address') }}" type="text" name="address" id="address" value="" placeholder="{{ t('Address') }}" />
                        <div class="fv-row mb-7">
                            <label class="fw-bold fs-6 mb-2 @error('location_lon') is-invalid @enderror">{{ t('Location Lon') }}</label>
                            <input type="text" name="location_lon" id="location_lon" value="" class="form-control form-control-solid mb-3 mb-lg-0" placeholder="{{ t('Location Lon') }}" />
                            <div id="location_lon-error" class="text-danger error-msg">{{-- $message --}}</div>
                        </div>
                        <div class="fv-row mb-7">
                            <label class="fw-bold fs-6 mb-2 @error('location_lat') is-invalid @enderror">{{ t('Location lat') }}</label>
                            <input type="text" name="location_lat" id="location_lat" value="" class="form-control form-control-solid mb-3 mb-lg-0" placeholder="{{ t('Location Lat') }}" />
                            <div id="location_lat-error" class="text-danger error-msg">{{-- $message --}}</div>
                        </div>
                        <x-fields.input-select-choice  title="{{ t('Car') }}" name="car_id" :choices="$cars" id="car_id" value="" placeholder="{{ t('Select Car') }}"/>
                        <div class="mb-7 fv-row">
                            <label for="role_id" class="required fs-5 fw-bold mb-2 @error('car_category_id') is-invalid @enderror">{{ t('Car Category') }}</label>
                            <select name="car_category_id" id="car_category_id" data-control="select2" data-hide-search="true" data-placeholder="{{ t('Car Category') }}" class="form-select form-select-solid categories">
                                    {{-- <option value="{{ null }}">{{-- t('SelectCategory') --}}{{-- </option> --}}
                                   
                                </select>
                            <div id="car_category_id-error" class="text-danger error-msg">{{-- $message --}}</div>
                        </div>
                        
                        <x-fields.input title="{{ t('Car Model') }}" type="text" name="car_model" id="car_model" value="" placeholder="{{ t('Car Model') }}" />
                        <x-fields.input-status /> 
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