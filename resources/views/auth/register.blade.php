<!DOCTYPE html>
<html lang="{{ App::currentLocale() }}" dir="{{ LaravelLocalization::getCurrentLocaleDirection() }}">
	<!--begin::Head-->
	<head><base href="../../../">
		<title>{{ t('Cars Offices System') }}</title>
		<meta charset="utf-8" />
		<meta name="description" content="The most advanced Bootstrap Admin Theme on Themeforest trusted by 94,000 beginners and professionals. Multi-demo, Dark Mode, RTL support and complete React, Angular, Vue &amp; Laravel versions. Grab your copy now and get life-time updates for free." />
		<meta name="keywords" content="Metronic, bootstrap, bootstrap 5, Angular, VueJs, React, Laravel, admin themes, web design, figma, web development, free templates, free admin themes, bootstrap theme, bootstrap template, bootstrap dashboard, bootstrap dak mode, bootstrap button, bootstrap datepicker, bootstrap timepicker, fullcalendar, datatables, flaticon" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<meta property="og:locale" content="en_US" />
		<meta property="og:type" content="article" />
		<meta property="og:title" content="Metronic - Bootstrap 5 HTML, VueJS, React, Angular &amp; Laravel Admin Dashboard Theme" />
		<meta property="og:url" content="https://keenthemes.com/metronic" />
		<meta property="og:site_name" content="Keenthemes | Metronic" />
		<link rel="canonical" href="https://preview.keenthemes.com/metronic8" />
		<link rel="shortcut icon" href="{{ asset('assets/media/logos/logo.png') }}" />
		<!--begin::Fonts-->
		<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
		<!--end::Fonts-->
		<!--begin::Global Stylesheets Bundle(used by all pages)-->
        @if(LaravelLocalization::getCurrentLocaleDirection() == 'rtl')
		 <link href="{{ asset('assets/plugins/global/plugins.bundle.rtl.css') }}" rel="stylesheet" type="text/css" />
         <link href="{{ asset('assets/css/style.bundle.rtl.css') }}" rel="stylesheet" type="text/css" />
        @else
		 <link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
         <link href="{{ asset('assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
        @endif
        <style>
			*{
			  font-family: 'Cairo', sans-serif;
			}
		  </style>
        <!--end::Global Stylesheets Bundle-->
	</head>
	<!--end::Head-->
	<!--begin::Body-->
	<body id="kt_body" class="bg-body">
		<!--begin::Main-->
		<!--begin::Root-->
		<div class="d-flex flex-column flex-root">
			<!--begin::Authentication - Sign-up -->
			<div class="d-flex flex-column flex-lg-row flex-column-fluid">
				<!--begin::Aside-->
				<div class="d-flex flex-column flex-lg-row-auto w-xl-600px positon-xl-relative" style="background-color: #F2C98A">
					<!--begin::Wrapper-->
					<div class="d-flex flex-column position-xl-fixed top-0 bottom-0 w-xl-600px scroll-y">
						<!--begin::Content-->
						<div class="d-flex flex-row-fluid flex-column text-center p-10 pt-lg-20">
							<!--begin::Logo-->
							<a href="#" class="py-9 mb-5">
								<img alt="Logo" width="150" src="{{ asset('assets/media/logos/logo.png') }}"/>
							</a>
							<!--end::Logo-->
							<!--begin::Title-->
							<h1 class="fw-bolder fs-2qx pb-5 pb-md-10" style="color: #986923;">{{ t('Welcome to Cars Offices System') }}</h1>
							<!--end::Title-->
							<!--begin::Description-->
							<p class="fw-bold fs-2" style="color: #986923;">{{-- t('DiscoverAmazingMetronic') --}}
							<br />{{-- with great build tools --}}</p>
							<!--end::Description-->
						</div>
						<!--end::Content-->
						<!--begin::Illustration-->
						<div class="d-flex flex-row-auto bgi-no-repeat bgi-position-x-center bgi-size-contain bgi-position-y-bottom min-h-100px min-h-lg-350px" style="background-image: url(assets/media/illustrations/sigma-1/13.png"></div>
						<!--end::Illustration-->
					</div>
					<!--end::Wrapper-->
				</div>
				<!--end::Aside-->
				<!--begin::Body-->
				<div class="d-flex flex-column flex-lg-row-fluid py-10">
					<!--begin::Content-->
					<div class="d-flex flex-center flex-column flex-column-fluid">
						<!--begin::Wrapper-->
						<div class="w-lg-600px p-10 p-lg-15 mx-auto">
							<!--begin::Form-->
							<form {{-- id="add-office" --}} class="form w-100" method="POST" action="{{ route('offices.store') }}" novalidate="novalidate" enctype="multipart/form-data" {{-- id="kt_sign_up_form" --}}>
								@csrf
                                <!--begin::Heading-->
								<div class="mb-10 text-center">
									<!--begin::Title-->
									<h1 class="text-dark mb-3">{{ t('Create an Account') }}</h1>
									<!--end::Title-->
									<!--begin::Link-->
									<div class="text-gray-400 fw-bold fs-4">{{ t('Already have an account?') }}
									<a href="{{ route('login') }}" class="link-primary fw-bolder">{{ t('Sign in here') }}</a></div>
									<!--end::Link-->
								</div>
								<!--end::Heading-->
								<!--begin::Action-->
								<button type="button" class="btn btn-light-primary fw-bolder w-100 mb-10">
								<img alt="Logo" src="assets/media/svg/brand-logos/google-icon.svg" class="h-20px me-3" />Sign in with Google</button>
								<!--end::Action-->
								<!--begin::Separator-->
								<div class="d-flex align-items-center mb-10">
									<div class="border-bottom border-gray-300 mw-50 w-100"></div>
									<span class="fw-bold text-gray-400 fs-7 mx-2">{{ t('OR') }}</span>
									<div class="border-bottom border-gray-300 mw-50 w-100"></div>
								</div>
								<!--end::Separator-->
								<!--begin::Input group-->
								{{-- <div class="row fv-row mb-7">
									<!--begin::Col-->
									<div class="col-xl-6">
										<label class="form-label fw-bolder text-dark fs-6">First Name</label>
										<input class="form-control form-control-lg form-control-solid" type="text" placeholder="" name="first-name" autocomplete="off" />
									</div>
									<!--end::Col-->
									<!--begin::Col-->
									<div class="col-xl-6">
										<label class="form-label fw-bolder text-dark fs-6">Last Name</label>
										<input class="form-control form-control-lg form-control-solid" type="text" placeholder="" name="last-name" autocomplete="off" />
									</div>
									<!--end::Col-->
								</div> --}}
								<!--end::Input group-->
                                <!--begin::Input group-->
								<div class="fv-row mb-7">
									<label class="form-label fw-bolder text-dark fs-6">{{ t('Office Name') }}</label>
									<input class="form-control form-control-lg form-control-solid @error('name') is-invalid @enderror" type="text" placeholder="" name="name" value="{{ old('name') }}" autocomplete="off" />
                                    <div id="name-error" class="text-danger error-msg">{{-- $message --}}</div>
									@error('name')
										<div class="text-danger error-msg">{{ $message }}</div>
									@enderror
								</div>
                                   {{-- //////////////**** */// --}}
                                   <div class="fv-row mb-7">
                                    <label class="d-block fw-bolder fs-6 mb-5">{{ t('Logo') }}</label>
                                    <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('assets/media/svg/avatars/blank.svg')">
                                        <div class="image-input-wrapper w-125px h-125px" style="background-image: url('assets/media/svg/avatars/blank.svg');"></div>
                                        <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="tooltip" title="{{-- t('Changeavatar') --}}">
                                            <i class="bi bi-pencil-fill fs-7"></i>
                                            <input type="file" name="logo" id="logo" accept=".png, .jpg, .jpeg" />
                                            <input type="hidden" name="avatar_remove" id="avatar_remove"/>
                                        </label>
                                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="{{-- t('Cancelavatar') --}}">
                                            <i class="bi bi-x fs-2"></i>
                                        </span>
                                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="{{-- t('Removeavatar') --}}">
                                            <i class="bi bi-x fs-2"></i>
                                        </span>
                                    </div>
                                    <div class="form-text">{{ t('Allowedfiletypes:png,jpg,jpeg.') }}</div>
                                    <div id="logo-error" class="text-danger error-msg">{{-- $message --}}</div>
                                </div>
								<!--end::Input group-->
								<!--begin::Input group-->
								<div class="fv-row mb-7">
									<label class="form-label fw-bolder text-dark fs-6">{{ t('Email') }}</label>
									<input value="{{ old('email') }}" class="form-control form-control-lg form-control-solid @error('email') is-invalid @enderror" type="email" placeholder="" name="email" autocomplete="off" />
                                    <div id="email-error" class="text-danger error-msg">{{-- $message --}}</div>
								</div>
								<!--end::Input group-->
								<!--begin::Input group-->
								<div class="mb-10 fv-row" data-kt-password-meter="true">
									<!--begin::Wrapper-->
									<div class="mb-1">
										<!--begin::Label-->
										<label class="form-label fw-bolder text-dark fs-6">{{ t('Password') }}</label>
										<!--end::Label-->
										<!--begin::Input wrapper-->
										<div class="position-relative mb-3">
											<input value="{{ old('password') }}" class="form-control form-control-lg form-control-solid @error('password') is-invalid @enderror" type="password" placeholder="" name="password" autocomplete="off" />
											<span class="btn btn-sm btn-icon position-absolute translate-middle top-50 end-0 me-n2" data-kt-password-meter-control="visibility">
												<i class="bi bi-eye-slash fs-2"></i>
												<i class="bi bi-eye fs-2 d-none"></i>
											</span>
										</div>
										<!--end::Input wrapper-->
										<!--begin::Meter-->
										<div class="d-flex align-items-center mb-3" data-kt-password-meter-control="highlight">
											<div class="flex-grow-1 bg-secondary bg-active-success rounded h-5px me-2"></div>
											<div class="flex-grow-1 bg-secondary bg-active-success rounded h-5px me-2"></div>
											<div class="flex-grow-1 bg-secondary bg-active-success rounded h-5px me-2"></div>
											<div class="flex-grow-1 bg-secondary bg-active-success rounded h-5px"></div>
										</div>
										<!--end::Meter-->
									</div>
									<!--end::Wrapper-->
									<!--begin::Hint-->
									<div class="text-muted">{{ t('Use 8 or more characters with a mix of letters, numbers &amp; symbols.') }}</div>
									<!--end::Hint-->
									@error('password')
										<div class="text-danger error-msg">{{ $message }}</div>
									@enderror
								</div>
								<!--end::Input group=-->
								<!--begin::Input group-->
								<div class="fv-row mb-5">
									<label class="form-label fw-bolder text-dark fs-6">{{ t('Confirm Password') }}</label>
									<input value="{{ old('confirm-password') }}" class="form-control form-control-lg form-control-solid @error('confirm-password') is-invalid @enderror" type="password" placeholder="" name="confirm-password" autocomplete="off" />
								</div>
								<!--end::Input group-->
                                <div class="fv-row mb-7">
									<label class="form-label fw-bolder text-dark fs-6">{{ t('Phone') }}</label>
									<input value="{{ old('phone') }}" class="form-control form-control-lg form-control-solid @error('phone') is-invalid @enderror" id="phone" type="number" placeholder="" name="phone" autocomplete="off" />
									@error('phone')
									<div class="text-danger error-msg">{{ $message }}</div>
								    @enderror								</div>
								<!--end::Input group-->
                                <!--end::Input group-->
                                <!--end::Input group-->
                                <div class="fv-row mb-7">
                                    <label class="form-label fw-bolder text-dark fs-6">{{ t('Mobile') }}</label>
                                    <input value="{{ old('mobile') }}" class="form-control form-control-lg form-control-solid @error('mobile') is-invalid @enderror" type="number" placeholder="" name="mobile" autocomplete="off" />
									@error('mobile')
									<div class="text-danger error-msg">{{ $message }}</div>
								@enderror								</div>
                                <!--end::Input group-->
                                <!--end::Input group-->
                                <div class="fv-row mb-7">
									<label class="form-label fw-bolder text-dark fs-6">{{ t('Address') }}</label>
									<input value="{{ old('address') }}" class="form-control form-control-lg form-control-solid @error('address') is-invalid @enderror" type="text" placeholder="" name="address" autocomplete="off" />
									@error('address')
									<div class="text-danger error-msg">{{ $message }}</div>
								@enderror								</div>

								<!--end::Input group-->

                                 <!--end::Input group-->
                                 <div class="fv-row mb-7">
									<label class="form-label fw-bolder text-dark fs-6">{{ t('Owner Name') }}</label>
									<input value="{{ old('owner_name') }}" class="form-control form-control-lg form-control-solid @error('owner_name') is-invalid @enderror" type="text" placeholder="" name="owner_name" autocomplete="off" />
									@error('owner_name')
									<div class="text-danger error-msg">{{ $message }}</div>
								@enderror								</div>

								<!--end::Input group-->

                                {{-- //////////////**** */// --}}
                                <div class="fv-row mb-7">
                                    <label class="d-block fw-bolder fs-6 mb-5">{{ t('License Image') }}</label>
                                    <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('assets/media/svg/avatars/blank.svg')">
                                        <div class="image-input-wrapper w-125px h-125px" style="background-image: url('assets/media/svg/avatars/blank.svg');"></div>
                                        <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="tooltip" title="{{-- t('Changeavatar') --}}">
                                            <i class="bi bi-pencil-fill fs-7"></i>
                                            <input type="file" name="license_image" id="license_image" accept=".png, .jpg, .jpeg" />
                                            <input type="hidden" name="license_remove" id="license_remove"/>
                                        </label>
                                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="{{-- t('Cancelavatar') --}}">
                                            <i class="bi bi-x fs-2"></i>
                                        </span>
                                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="{{-- t('Removeavatar') --}}">
                                            <i class="bi bi-x fs-2"></i>
                                        </span>
                                    </div>
                                    <div class="form-text">{{ t('Allowedfiletypes:png,jpg,jpeg.') }}</div>
                                    <div id="license_image-error" class="text-danger error-msg">{{-- $message --}}</div>
                                </div>




                                <!--end::Input group-->
                                <div class="fv-row mb-7">
                                <label class="form-label fw-bolder text-dark fs-6">{{ t('License Expire') }}</label>
                                <input value="{{ old('license_expire') }}" class="form-control form-control-lg form-control-solid @error('license_expire') is-invalid @enderror" type="text" placeholder="2000-01-01" id="license_expire_datepicker" name="license_expire" autocomplete="off" />
								@error('license_expire')
								<div class="text-danger error-msg">{{ $message }}</div>
							@enderror							</div>

                                <!--end::Input group-->

								<!--begin::Input group-->
								<div class="fv-row mb-10">
									<label class="form-check form-check-custom form-check-solid form-check-inline">
										<input class="form-check-input" type="checkbox" name="toc" value="1" />
										<span class="form-check-label fw-bold text-gray-700 fs-6">{{ t('I Agree') }}
										<a href="#" class="ms-1 link-primary">{{ t('Terms and conditions') }}</a>.</span>
									</label>
								</div>
								<!--end::Input group-->
								<!--begin::Actions-->
								<div class="text-center">
									<button type="submit" {{-- id="kt_sign_up_submit" --}} class="btn btn-lg btn-primary">
										<span class="indicator-label">{{ t('Submit') }}</span>
										<span class="indicator-progress">{{ t('Please wait...') }}
										<span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
									</button>
								</div>
								<!--end::Actions-->
							</form>
							<!--end::Form-->
						</div>
						<!--end::Wrapper-->
					</div>
					<!--end::Content-->
					<!--begin::Footer-->
					<div class="d-flex flex-center flex-wrap fs-6 p-5 pb-0">
						<!--begin::Links-->
						<div class="d-flex flex-center fw-bold fs-6">
							<a href="https://keenthemes.com" class="text-muted text-hover-primary px-2" target="_blank">About</a>
							<a href="https://devs.keenthemes.com" class="text-muted text-hover-primary px-2" target="_blank">Support</a>
							<a href="https://1.envato.market/EA4JP" class="text-muted text-hover-primary px-2" target="_blank">Purchase</a>
						</div>
						<!--end::Links-->
					</div>
					<!--end::Footer-->
				</div>
				<!--end::Body-->
			</div>
			<!--end::Authentication - Sign-up-->
		</div>
		<!--end::Root-->
		<!--end::Main-->
		<!--begin::Javascript-->
		<script>var hostUrl = "assets/";</script>
		<!--begin::Global Javascript Bundle(used by all pages)-->
		<script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
		<script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>
		<!--end::Global Javascript Bundle-->
		<!--begin::Page Custom Javascript(used by this page)-->
		<script src="{{ asset('assets/js/custom/authentication/sign-up/general.js') }}"></script>
		<!--end::Page Custom Javascript-->
		<!--end::Javascript-->


	


	</body>
	<!--end::Body-->
</html>

<script>
	$('#license_expire_datepicker').flatpickr();
</script>