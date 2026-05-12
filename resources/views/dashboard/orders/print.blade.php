<div class="card" id="order_details" style="display: flex; flex-direction: column; align-items: center; <?php echo (LaravelLocalization::getCurrentLocaleDirection() === 'rtl') ? 'direction: rtl;' : ''; ?>">
    <div class="card-body p-lg-20" style="padding: 50px;">
        <div class="d-flex flex-column flex-xl-row" style="display: flex; flex-direction: column; align-items: center;">
            <div class="flex-lg-row-fluid me-xl-18 mb-10 mb-xl-0" style="display: flex; flex-direction: column; align-items: center; margin-right: 18px;">
                <div class="mt-n1" style="margin-top: -1px;">
                    <div class="d-flex flex-stack pb-10" style="display: flex; flex-direction: column; align-items: center; padding-bottom: 10px;">
                        <a href="#" style="display: inline-block;">
                            <img alt="Logo" src="{{ asset('assets/media/svg/brand-logos/code-lab.svg') }}" style="width: 100px; height: auto;" />
                        </a>
                        {{-- <a href="#" onclick="printContent()" class="btn btn-sm btn-success print-window" style="display: inline-block;">{{ t('Print') }}</a> --}}
                    </div>
                    <div class="m-0" style="margin: 0;">
                        <div class="fw-bolder fs-3 text-gray-800 mb-8" style="font-weight: bold; font-size: 24px; color: #333333; margin-bottom: 8px;">{{ t('Order #').$order->id }}</div>
                        <div class="row g-5 mb-11" style="display: flex; flex-wrap: wrap; margin-bottom: 11px;">
                            <div class="col-sm-6" style="flex-basis: 50%;">
                                <div class="fw-bold fs-7 text-gray-600 mb-1" style="font-weight: bold; font-size: 14px; color: #666666; margin-bottom: 1px;">{{ t('Customer Name :') }}</div>
                                <div class="fw-bolder fs-6 text-gray-800" style="font-weight: bold; font-size: 16px; color: #333333;">{{ $order?->customer?->name }}</div>
                            </div>
                            <div class="col-sm-6" style="flex-basis: 50%;">
                                <div class="fw-bold fs-7 text-gray-600 mb-1" style="font-weight: bold; font-size: 14px; color: #666666; margin-bottom: 1px;">{{ t('Driver Name :') }}</div>
                                <div class="fw-bolder fs-6 text-gray-800" style="font-weight: bold; font-size: 16px; color: #333333;">{{ $order?->driver?->name }}</div>
                                <div class="fw-bold fs-7 text-gray-600 mb-1" style="font-weight: bold; font-size: 14px; color: #666666; margin-bottom: 1px;">{{ t('Car :') }}</div>
                                <div class="fw-bolder fs-6 text-gray-800" style="font-weight: bold; font-size: 16px; color: #333333;">{{ $order?->driver?->car?->name .'('.$order?->driver?->car_model.')' }}</div>
                            </div>
                        </div>
                        <div class="row g-5 mb-12" style="display: flex; flex-wrap: wrap; margin-bottom: 12px;">
                            <div class="col-sm-6" style="flex-basis: 50%;">
                                <div class="fw-bold fs-7 text-gray-600 mb-1" style="font-weight: bold; font-size: 14px; color: #666666; margin-bottom: 1px;">{{ t('From Address') }}</div>
                                <div class="fw-bolder fs-6 text-gray-800" style="font-weight: bold; font-size: 16px; color: #333333;">{{ $order?->addressFrom?->address }}</div>
                            </div>
                            <div class="col-sm-6" style="flex-basis: 50%;">
                                <div class="fw-bold fs-7 text-gray-600 mb-1" style="font-weight: bold; font-size: 14px; color: #666666; margin-bottom: 1px;">{{ t('Address To') }}</div>
                                <div class="fw-bolder fs-6 text-gray-800" style="font-weight: bold; font-size: 16px; color: #333333;">{{ $order?->addressTo?->address }}</div>
                            </div>
                        </div>
                        <div class="row g-5 mb-12" style="display: flex; flex-wrap: wrap; margin-bottom: 12px;">
                            <div class="col-sm-6" style="flex-basis: 50%;">
                                <div class="fw-bold fs-7 text-gray-600 mb-1" style="font-weight: bold; font-size: 14px; color: #666666; margin-bottom: 1px;">{{ t('Started At') }}</div>
                                <div class="fw-bolder fs-6 text-gray-800" style="font-weight: bold; font-size: 16px; color: #333333;">{{ $order?->started_at ?? '--' }}</div>
                            </div>
                            <div class="col-sm-6" style="flex-basis: 50%;">
                                <div class="fw-bold fs-7 text-gray-600 mb-1" style="font-weight: bold; font-size: 14px; color: #666666; margin-bottom: 1px;">{{ t('End At') }}</div>
                                <div class="fw-bolder fs-6 text-gray-800" style="font-weight: bold; font-size: 16px; color: #333333;">{{ $order?->end_at ?? '--' }}</div>
                            </div>
                        </div>
                        <div class="row g-5 mb-12" style="display: flex; flex-wrap: wrap; margin-bottom: 12px;">
                            <div class="col-sm-6" style="flex-basis: 50%;">
                                <div class="fw-bold fs-7 text-gray-600 mb-1" style="font-weight: bold; font-size: 14px; color: #666666; margin-bottom: 1px;">{{ t('Cost') }}</div>
                                <div class="fw-bolder fs-6 text-gray-800" style="font-weight: bold; font-size: 16px; color: #333333;">{{ $order?->cost ?? '--' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
