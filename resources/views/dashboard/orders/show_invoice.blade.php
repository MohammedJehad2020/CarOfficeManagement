<x-master title="{{ t('Show Invoice') }}">
    <div class=" container-xxl " id="kt_content_container">
        <!--begin::Invoice 2 main-->
        <div class="card">
            <!--begin::Body-->
            <div class="card-body p-lg-20">
                <!--begin::Layout-->
                <div class="d-flex flex-column flex-xl-row">
                    <!--begin::Content-->
                    <div class="flex-lg-row-fluid me-xl-18 mb-10 mb-xl-0">
                        <!--begin::Invoice 2 content-->
                        <div class="mt-n1">
                            <!--begin::Top-->
                            <div class="d-flex flex-stack pb-10">
                                <!--begin::Logo-->
                                <a href="#">
                                    <img alt="Logo" width="100" height="50" src="{{ $logo }}">
                                </a>
                                <!--end::Logo-->

                                <div class="btn-group">
                                    <a href="javascript:void(0);" id="print-button" class="btn btn-sm btn-info print-button">{{ t('Print') }}</a>
                                    <a href="#" class="btn btn-sm btn-success">{{ t('Pay Now') }}</a>
                                </div>
                            </div>
                            <!--end::Top-->

                            <!--begin::Wrapper-->
                            <div class="m-0" id="invoice_details">
                                <!--begin::Label-->
                                <div class="fw-bold fs-3 text-gray-800 mb-8">{{ t('Tax bill #'). $order->invoice_number }}</div>
                                <!--end::Label-->

                                <!--begin::Row-->
                                <div class="row g-5 mb-11">
                                    <!--end::Col-->
                                    <div class="col-sm-6">
                                        <!--end::Label-->
                                        <div class="fw-semibold fs-7 text-gray-600 mb-1">{{ t('Order Date') }}</div>
                                        <!--end::Label-->

                                        <!--end::Col-->
                                        <div class="fw-bold fs-6 text-gray-800">{{ $order->created_at->format('Y-m-d') }}</div>
                                        <!--end::Col-->
                                    </div>
                                    <!--end::Col-->

                                    <!--end::Col-->
                                    <div class="col-sm-6">
                                        <!--end::Label-->
                                        <div class="fw-semibold fs-7 text-gray-600 mb-1">{{ t('Order Time') }}</div>
                                        <!--end::Label-->

                                        <!--end::Info-->
                                        <div class="fw-bold fs-6 text-gray-800 d-flex align-items-center flex-wrap">
                                            <span class="pe-2">{{ $order->created_at->format('H:i:s') }}</span>

                                           {{--  <span class="fs-7 text-danger d-flex align-items-center">
                                                <span class="bullet bullet-dot bg-danger me-2"></span>

                                                Due in 7 days
                                            </span> --}}
                                        </div>
                                        <!--end::Info-->
                                    </div>
                                    <!--end::Col-->
                                </div>
                                <!--end::Row-->
                                <div class="row g-5 mb-12">
                                    <!--end::Col-->
                                    <div class="col-sm-6">
                                        <!--end::Label-->
                                        <div class="fw-semibold fs-7 text-gray-600 mb-1">{{ t('Customer Name:') }}</div>                
                                        <!--end::Label-->  
                    
                                        <!--end::Text-->
                                        <div class="fw-bold fs-6 text-gray-800">{{ $order?->customer?->name }}</div>                
                                        <!--end::Text-->  
                    
                                         <!--end::Description-->
                                         <div class="fw-semibold fs-7 text-gray-600">
                                            {{ $customer_address?->address ?? '---' }} <br>
                                            {{ $order?->customer?->mobile }}
                                        </div>                
                                        <!--end::Description-->  
                                    </div>                
                                    <!--end::Col-->  
                    
                                 {{--    <!--end::Col-->
                                    <div class="col-sm-6">
                                        <!--end::Label-->
                                        <div class="fw-semibold fs-7 text-gray-600 mb-1">Issued By:</div>                
                                        <!--end::Label-->  
                    
                                        <!--end::Text-->
                                        <div class="fw-bold fs-6 text-gray-800">CodeLab Inc.</div>                
                                        <!--end::Text-->  
                    
                                         <!--end::Description-->
                                         <div class="fw-semibold fs-7 text-gray-600">                      
                                            9858 South 53rd Ave.<br>
                                            Matthews, NC 28104                         
                                        </div>                
                                        <!--end::Description-->   
                                    </div>                
                                    <!--end::Col-->   --}}
                                </div>
                                <!--begin::Content-->
                                <div class="flex-grow-1">
                                    <!--begin::Table-->
                                    <div class="table-responsive border-bottom mb-9">
                                        <table class="table mb-3">
                                            <thead>
                                                <tr class="border-bottom fs-6 fw-bold text-muted">
                                                    <th class="min-w-175px pb-2">{{ t('Description') }}</th>
                                                    <th class="min-w-70px text-end pb-2">{{ t('Count') }}</th>
                                                    <th class="min-w-80px text-end pb-2">{{ t('Cost') }}</th>
                                                    <th class="min-w-100px text-end pb-2">{{ t('Total') }}</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <tr class="fw-bold text-gray-700 fs-5 text-end">
                                                    <td class="d-flex align-items-center pt-6">
                                                        <i class="fa fa-genderless text-danger fs-2 me-2"></i>

                                                        {{ t('Taxi Order') }}
                                                    </td>

                                                    <td class="pt-6">1</td>
                                                    <td class="pt-6">{{ $order->cost + $order->waiting_cost }}</td>
                                                    <td class="pt-6 text-dark fw-bolder">{{ $order->cost + $order->waiting_cost }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <!--end::Table-->

                                    <!--begin::Container-->
                                    <div class="d-flex justify-content-end">
                                        <!--begin::Section-->
                                        <div class="mw-300px">
                                            <!--begin::Item-->
                                            <div class="d-flex flex-stack mb-3">
                                                <!--begin::Accountname-->
                                                <div class="fw-semibold pe-10 text-gray-600 fs-7">{{ t('Total:') }}</div>
                                                <!--end::Accountname-->

                                                <!--begin::Label-->
                                                <div class="text-end fw-bold fs-6 text-gray-800">{{ $order->cost + $order->waiting_cost }}</div>
                                                <!--end::Label-->
                                            </div>
                                            <!--end::Item-->

                                            <!--begin::Item-->
                                            <div class="d-flex flex-stack mb-3">
                                                <!--begin::Accountname-->
                                                <div class="fw-semibold pe-10 text-gray-600 fs-7">{{ t('Tax Rate:') }}</div>
                                                <!--end::Accountname-->

                                                <!--begin::Label-->
                                                <div class="text-end fw-bold fs-6 text-gray-800">{{ $order?->invoice?->tax ?? 0}}</div>
                                                <!--end::Label-->
                                            </div>
                                            <!--end::Item-->

                                            <!--begin::Item-->
                                            <div class="d-flex flex-stack mb-3">
                                                <!--begin::Accountnumber-->
                                                <div class="fw-semibold pe-10 text-gray-600 fs-7">{{ t('Total Amount:') }}</div>
                                                <!--end::Accountnumber-->

                                                <!--begin::Number-->
                                                <div class="text-end fw-bold fs-6 text-gray-800">{{ $order?->total_amount }}</div>
                                                <!--end::Number-->
                                            </div>
                                            <!--end::Item-->

                                            <!--begin::Item-->
                                         {{--    <div class="d-flex flex-stack">
                                                <!--begin::Code-->
                                                <div class="fw-semibold pe-10 text-gray-600 fs-7">Total</div>
                                                <!--end::Code-->

                                                <!--begin::Label-->
                                                <div class="text-end fw-bold fs-6 text-gray-800">$ 20,600.00</div>
                                                <!--end::Label-->
                                            </div> --}}
                                            <!--end::Item-->
                                        </div>
                                        <!--end::Section-->
                                    </div> 
                                    <!--end::Container-->
                                </div>
                                <!--end::Content-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Invoice 2 content-->
                    </div>
                    <!--end::Content-->

                    <!--begin::Sidebar-->
                    <div class="m-0">
                        <!--begin::Invoice 2 sidebar-->
                        <div
                            class="d-print-none border border-dashed border-gray-300 card-rounded h-lg-100 min-w-md-350px p-9 bg-lighten">
                            <!--begin::Labels-->
                            <div class="mb-8">
                                <span class="badge badge-light-{{ $order->status_color }} me-2">{{ $order->status_name }}</span>
                            </div>
                            <!--end::Labels-->

                            <!--begin::Title-->
                            <h6 class="mb-8 fw-bolder text-gray-600 text-hover-primary">{{ t('ORDER DETAILS') }}</h6>
                            <!--end::Title-->
                            <!--begin::Item-->
                            <div class="mb-6">
                                <div class="fw-semibold text-gray-600 fs-7">{{ t('Customer:') }}</div>
                                <div class="fw-bold text-gray-800 fs-6">{{ $order?->customer?->name }}</div>
                            </div>
                            <!--end::Item-->

                            <!--begin::Item-->
                            <div class="mb-6">
                                <div class="fw-semibold text-gray-600 fs-7">{{ t('Driver:') }}</div>

                                <div class="fw-bold text-gray-800 fs-6">{{ $order?->driver?->name }}</div>
                            </div>
                            <!--end::Item-->

                            <!--begin::Item-->
                            <div class="mb-6">
                                <div class="fw-semibold text-gray-600 fs-7">{{ t('From Address:') }}</div>

                                <div class="fw-bold text-gray-800 fs-6">
                                    {{ $order->address_from }} <br>
                                </div>
                            </div>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <div class="mb-6">
                                <div class="fw-semibold text-gray-600 fs-7">{{ t('To Address:') }}</div>

                                <div class="fw-bold text-gray-800 fs-6">
                                    {{ $order->address_to }} <br>
                                </div>
                            </div>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <div class="mb-6">
                            <div class="fw-semibold text-gray-600 fs-7">{{ t('Arrived Time:') }}</div>

                                <div class="fw-bold text-gray-800 fs-6">
                                    {{ $order->arrive_time }} <br>
                                </div>
                            </div>
                            <!--end::Item-->
                              <!--begin::Item-->
                              <div class="mb-6">
                                <div class="fw-semibold text-gray-600 fs-7">{{ t('PickUp Time:') }}</div>

                                <div class="fw-bold text-gray-800 fs-6">
                                    {{ $order->pickUp_time }} <br>
                                </div>
                            </div>
                            <!--end::Item-->
                              <!--begin::Item-->
                              <div class="mb-6">
                                <div class="fw-semibold text-gray-600 fs-7">{{ t('PickOff Time:') }}</div>

                                <div class="fw-bold text-gray-800 fs-6">
                                    {{ $order->pickOff_time }} <br>
                                </div>
                            </div>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <div class="mb-6">
                                <div class="fw-semibold text-gray-600 fs-7">{{ t('Waiting Time:') }}</div>

                                <div class="fw-bold text-gray-800 fs-6">
                                    {{ $order->waiting_time }} <br>
                                </div>
                            </div>
                            <!--end::Item-->

                            <!--begin::Item-->
                            <div class="mb-6">
                                <div class="fw-semibold text-gray-600 fs-7">{{ t('Distance:') }}</div>

                                <div class="fw-bold text-gray-800 fs-6">
                                    {{ $order->distance }} <br>
                                </div>
                            </div>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <div class="mb-6">
                            <div class="fw-semibold text-gray-600 fs-7">{{ t('Duration:') }}</div>

                            <div class="fw-bold text-gray-800 fs-6">
                                {{ $order->duration }} <br>
                            </div>
                        </div>
                        <!--end::Item-->
                        </div>
                        <!--end::Invoice 2 sidebar-->
                    </div>
                    <!--end::Sidebar-->
                </div>
                <!--end::Layout-->
            </div>
            <!--end::Body-->
        </div>
        <!--end::Invoice 2 main-->
    </div>
</x-master>


<script>
    function printContent() {
        var printContents = document.getElementById('invoice_details').innerHTML;
        var originalContents = document.body.innerHTML;
        document.body.innerHTML = printContents;
        window.print();
        document.body.innerHTML = originalContents;
    }
</script>
<script>
   $('body').on('click', '#print-button', function () {
            var orderId = '{{ $order->id }}';
            printUser(orderId);
        });
        function printUser(orderId) {
            $.ajax({
                url: '/print-invoice/' + orderId,
                type: 'GET',
                success: function (response) {
                    var printWindow = window.open('', '_blank');
                    printWindow.document.write(response);
                    printWindow.document.close();
                    printWindow.print();
                }
            });
        }
</script>