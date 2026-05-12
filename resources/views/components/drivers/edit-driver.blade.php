<div class="modal fade" id="kt_modal_update_details" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content">
            <form class="form" id="edit-user" method="POST" action="{{ route('drivers.store') }}" id="kt_modal_update_user_form" enctype="multipart/form-data">
                @csrf
                <input type="text" name="id" value="{{ $driver->id }}" hidden>
                <div class="modal-header" id="kt_modal_update_user_header">
                    <h2 class="fw-bolder">{{ t('Update Driver Details') }}</h2>
                    <div class="btn btn-icon btn-sm btn-active-icon-primary" data-kt-users-modal-action="close" data-bs-dismiss="modal">
                        <span class="svg-icon svg-icon-1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="black" />
                                <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="black" />
                            </svg>
                        </span>
                    </div>
                </div>
                <div class="modal-body py-10 px-lg-17">
                    <div class="d-flex flex-column scroll-y me-n7 pe-7" id="kt_modal_update_user_scroll" data-kt-scroll="true" data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-max-height="auto" data-kt-scroll-dependencies="#kt_modal_update_user_header" data-kt-scroll-wrappers="#kt_modal_update_user_scroll" data-kt-scroll-offset="300px">
                        <div class="fw-boldest fs-3 rotate collapsible mb-7" data-bs-toggle="collapse" href="#kt_modal_update_user_user_info" role="button" aria-expanded="false" aria-controls="kt_modal_update_user_user_info">{{ t('Driver Information') }}
                        <span class="ms-2 rotate-180">
                            <span class="svg-icon svg-icon-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="black" />
                                </svg>
                            </span>
                        </span></div>
                        <div id="kt_modal_update_user_user_info" class="collapse show">
                            <x-fields.avatar title="{{ t('Avatar') }}" name="image" id="avatar" avatar="{{ $driver->image ? asset('storage/uploads/drivers-images/'.$driver->image) : asset('/assets/media/avatars/blank.png')}}" />
                            <x-fields.input title="{{ t('Full Name') }}" type="text" name="name" id="name" value="{{ $driver->name }}" placeholder="{{ t('Full name') }}" />
                                <x-fields.input title="{{ t('Mobile') }}" type="number" name="mobile" id="mobile" value="{{ $driver->mobile }}" placeholder="{{ t('Mobile') }}" />
                                <x-fields.input title="{{ t('Address') }}" type="text" name="address" id="address" value="{{ $driver->address }}" placeholder="{{ t('Address') }}" />
                                <div class="fv-row mb-7">
                                    <label class="fw-bold fs-6 mb-2 @error('location_lon') is-invalid @enderror">{{ t('Location Lon') }}</label>
                                    <input type="text" name="location_lon" id="location_lon" value="{{ $driver->location_lon }}" class="form-control form-control-solid mb-3 mb-lg-0" placeholder="{{ t('Location Lon') }}" />
                                    <div id="location_lon-error" class="text-danger error-msg"></div>
                                </div>
                                <div class="fv-row mb-7">
                                    <label class="fw-bold fs-6 mb-2 @error('location_lat') is-invalid @enderror">{{ t('Location lat') }}</label>
                                    <input type="text" name="location_lat" id="location_lat" value="{{ $driver->location_lat }}" class="form-control form-control-solid mb-3 mb-lg-0" placeholder="{{ t('Location Lat') }}" />
                                    <div id="location_lat-error" class="text-danger error-msg"></div>
                                </div>
                                <x-fields.input-select-choice  title="{{ t('Car') }}" name="car_id" :choices="$cars" id="car_id" value="{{ $driver->car_id }}" placeholder="{{ t('Select Car') }}"/>
                                <div class="mb-7 fv-row">
                                    <label for="role_id" class="required fs-5 fw-bold mb-2 @error('car_category_id') is-invalid @enderror">{{ t('Car Category') }}</label>
                                    <select name="car_category_id" id="car_category_id" data-control="select2" data-hide-search="true" data-placeholder="{{ t('Car Category') }}" class="form-select form-select-solid categories">
                                            <option value="{{ null }}">{{ t('SelectCategory') }}</option>
                                            @foreach($categories as $category)
                                              <option value="{{ $category->id }}" {{ @(($category->id == $driver->car_category_id) ?'selected':'') }}>{{ t($category->name) }}</option>
                                            @endforeach
                                        </select>
                                    <div id="car_category_id-error" class="text-danger error-msg">{{-- $message --}}</div>
                                </div>
                                <x-fields.input title="{{ t('Car Model') }}" type="text" name="car_model" id="car_model" value="{{ $driver->car_model }}" placeholder="{{ t('Car Model') }}" />
                                <x-fields.input-status :status="$driver->status"/> 

                        </div>
                   
                    </div>
                </div>
                <div class="modal-footer flex-center">
                    <x-buttons.discard-button />
                    <x-buttons.submit-button />
                </div>
            </form>
        </div>
    </div>
</div>