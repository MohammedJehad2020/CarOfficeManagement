<script>
    var KTDatatablesServerSide = function () {
        // Shared variables
        var table;
        var dt;
        var filterPayment;
        var filterDriver = '';
        var filterCustomer = '';
        var filterFromDate = '';
        var filterToDate = '';

    
        // Private functions
        var initDatatable = function () {
            dt = $("#datatable").DataTable({
                searchDelay: 500,
                processing: true,
                serverSide: true,
                order: [[0, 'desc']],
                stateSave: true,
              
                ajax: {
                    url: "{{route('orders.index')}}",
                    data: function (d) {
                        d.driver_id = filterDriver;
                        d.customer_id = filterCustomer;
                        d.from = filterFromDate;
                        d.to = filterToDate;

                }
                },
                columns: [
                  { data: 'checkboxes', name: 'checkboxes', orderable: false, searchable: false },
                    { data: 'customer_name' },
                    { data: 'driver_name' },
                    { data: 'address_from' },
                    { data: 'address_to' },
                    { data: 'started_at' },
                    { data: 'end_at' },
                    { data: 'status_user' },
                    {data: 'action', name: 'action', orderable: false, searchable: false},
                ],
                dom: 'Bfrtip',
                buttons: [
                    {
                    extend: 'excelHtml5',
                    exportOptions: {
                        columns: [0,1, 2,3,4,5,6,7] // Exclude the first column (ID) from export
                    }
                },
                    'pdf', 'print'
                ],
                searching: true,
                columnDefs: [
                    {
                        "targets": 1,
                        "orderable": false,
                        "render": function (data, type, full) {
                            var customerId = full.customer_id;
                            var routeUrl = "{{ route('customers.show', ['customer' => 'CUSTOMER_ID']) }}";
                            routeUrl = routeUrl.replace('CUSTOMER_ID', customerId);
                                 return `<div class="d-flex align-items-center">
                                 <td class="d-flex align-items-center">
                                            <div class="symbol symbol-circle symbol-50px overflow-hidden me-3">
                                                <a href="../../demo9/dist/apps/user-management/users/view.html">
                                                    <div class="symbol-label">
                                                        <img src="${full.customer_image}" alt="" class="w-100">
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="d-flex flex-column">
                                                <a href="${routeUrl}" class="text-gray-800 text-hover-primary mb-1">${full.customer_name}</a>
                                                <span>${full.customer_mobile}</span>
                                            </div>

										</td>
                                    </div>`;
                        }
                    },
                    {
                        "targets": 2,
                        "orderable": false,
                        "render": function (data, type, full) {
                            if(full.driver_name != null){
                                  return `${full.driver_name}`;
                            }else{
                                return `
                                <a href="javascript:void(0)" onclick="editOrderDriver(${full.id})" class="menu-link px-3">
                                    <span class="svg-icon svg-icon-3x">
                                        <svg width="256px" height="256px" viewBox="0 0 48.00 48.00" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#ededed" stroke-width="0.00048000000000000007"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path fill-rule="evenodd" clip-rule="evenodd" d="M15.0549 39H23V31.0549C18.8284 31.5161 15.5161 34.8284 15.0549 39ZM25 31.0549V39H32.9451C32.4839 34.8284 29.1716 31.5161 25 31.0549ZM32.9452 41C32.8055 42.2647 32.4041 43.4491 31.7966 44.4993L33.5278 45.5007C34.4643 43.8818 35 42.0019 35 40C35 33.9249 30.0751 29 24 29C17.9249 29 13 33.9249 13 40C13 42.0019 13.5357 43.8818 14.4722 45.5007L16.2034 44.4993C15.5959 43.4491 15.1945 42.2647 15.0548 41H32.9452Z" fill="#c2c2c2"></path> <path d="M27 40C27 41.6569 25.6569 43 24 43C22.3431 43 21 41.6569 21 40C21 38.3431 22.3431 37 24 37C25.6569 37 27 38.3431 27 40Z" fill="#c2c2c2"></path> <path d="M31.5846 36.8449C31.2987 35.778 31.9319 34.6813 32.9988 34.3954L34.9307 33.8778C35.9976 33.5919 37.0943 34.2251 37.3801 35.292L38.4154 39.1557C38.7013 40.2227 38.0681 41.3193 37.0012 41.6052L35.0694 42.1229C34.0024 42.4087 32.9058 41.7756 32.6199 40.7086L31.5846 36.8449Z" fill="#c2c2c2"></path> <path d="M10.6199 35.2912C10.9058 34.2243 12.0024 33.5911 13.0694 33.877L15.0012 34.3947C16.0681 34.6805 16.7013 35.7772 16.4154 36.8441L15.3802 40.7078C15.0943 41.7748 13.9976 42.4079 12.9307 42.1221L10.9988 41.6044C9.93188 41.3185 9.29871 40.2219 9.5846 39.1549L10.6199 35.2912Z" fill="#c2c2c2"></path> <path fill-rule="evenodd" clip-rule="evenodd" d="M15 17V14H17V17C17 20.866 20.134 24 24 24C27.866 24 31 20.866 31 17V14H33V17C33 21.9706 28.9706 26 24 26C19.0294 26 15 21.9706 15 17Z" fill="#c2c2c2"></path> <path fill-rule="evenodd" clip-rule="evenodd" d="M13.7943 11H34.2494C34.3213 10.8165 34.3989 10.6002 34.4762 10.3526L34.4883 10.3139C34.758 9.45061 35 8.67596 35 7.09677C35 6.29597 34.4797 5.62166 33.791 5.08848C33.0932 4.54829 32.1402 4.08579 31.0787 3.7088C28.9529 2.95383 26.2719 2.5 24 2.5C21.7281 2.5 19.0471 2.95383 16.9213 3.7088C15.8598 4.08579 14.9068 4.54829 14.209 5.08848C13.5203 5.62166 13 6.29597 13 7.09677C13 8.56283 13.2452 9.33549 13.4971 10.1295L13.4971 10.1295C13.5206 10.2035 13.5441 10.2776 13.5675 10.3525C13.6448 10.6001 13.7224 10.8164 13.7943 11ZM20 8C20 7.44772 20.4477 7 21 7H27C27.5523 7 28 7.44772 28 8C28 8.55228 27.5523 9 27 9H21C20.4477 9 20 8.55228 20 8Z" fill="#c2c2c2"></path> <path fill-rule="evenodd" clip-rule="evenodd" d="M14.0214 13.4106C14.0668 13.1728 14.2845 13 14.5386 13H33.4614C33.7155 13 33.9332 13.1728 33.9786 13.4106L33.9788 13.4118L33.9791 13.413L33.9796 13.4159L33.9808 13.4227L33.9837 13.4409C33.9858 13.455 33.9882 13.4731 33.9905 13.4948C33.9951 13.5383 33.9993 13.5967 33.9999 13.6678C34.0011 13.8101 33.988 14.0048 33.9341 14.2341C33.8251 14.6976 33.5533 15.2868 32.9308 15.8594C31.6967 16.9946 29.1612 18 24 18C18.8388 18 16.3033 16.9946 15.0692 15.8594C14.4467 15.2868 14.1749 14.6976 14.0659 14.2341C14.012 14.0048 13.9989 13.8101 14.0001 13.6678C14.0007 13.5967 14.0049 13.5383 14.0095 13.4948C14.0118 13.4731 14.0142 13.455 14.0163 13.4409L14.0192 13.4227L14.0204 13.4159L14.0209 13.413L14.0212 13.4118L14.0214 13.4106Z" fill="#c2c2c2"></path> </g></svg> 
                                    </span>
                                </a>
                                `;

                            }
                        }
                    },
                    {
                        "targets": 3,
                        "orderable": false,
                        "render": function (data, type, full) {
                                if(full.address_from_id != null){
                                    return ` <button type="button" onclick="editCustomerFromAddress(${full.id})" class="btn btn-light-primary" data-bs-toggle="modal">
                                                <span class="svg-icon svg-icon-2">
                                                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M21.2799 6.40005L11.7399 15.94C10.7899 16.89 7.96987 17.33 7.33987 16.7C6.70987 16.07 7.13987 13.25 8.08987 12.3L17.6399 2.75002C17.8754 2.49308 18.1605 2.28654 18.4781 2.14284C18.7956 1.99914 19.139 1.92124 19.4875 1.9139C19.8359 1.90657 20.1823 1.96991 20.5056 2.10012C20.8289 2.23033 21.1225 2.42473 21.3686 2.67153C21.6147 2.91833 21.8083 3.21243 21.9376 3.53609C22.0669 3.85976 22.1294 4.20626 22.1211 4.55471C22.1128 4.90316 22.0339 5.24635 21.8894 5.5635C21.7448 5.88065 21.5375 6.16524 21.2799 6.40005V6.40005Z" stroke="#908989" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M11 4H6C4.93913 4 3.92178 4.42142 3.17163 5.17157C2.42149 5.92172 2 6.93913 2 8V18C2 19.0609 2.42149 20.0783 3.17163 20.8284C3.92178 21.5786 4.93913 22 6 22H17C19.21 22 20 20.2 20 18V13" stroke="#908989" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg>                                                </span>
                                                ${full.address_from}
                                         </button>`;
                                }else if(full.address_from != null && full.address_from_id == null){
                                    return ` <button type="button" onclick="editCustomerFromAddress(${full.id})" class="btn btn-light-warning" data-bs-toggle="modal">
                                                <span class="svg-icon svg-icon-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                        <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1" transform="rotate(-90 11.364 20.364)" fill="black" />
                                                        <rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="black" />
                                                    </svg>
                                                </span>
                                            ${full.address_from}
                                        </button>`;
                                }else{
                                    return '';
                                }
                        }
                    },
                    {
                        "targets": 4,
                        "orderable": false,
                        "render": function (data, type, full) {
                                if(full.address_to_id != null){
                                    return ` <button type="button" onclick="editCustomerToAddress(${full.id})" class="btn btn-light-primary" data-bs-toggle="modal">
                                                <span class="svg-icon svg-icon-2">
                                                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M21.2799 6.40005L11.7399 15.94C10.7899 16.89 7.96987 17.33 7.33987 16.7C6.70987 16.07 7.13987 13.25 8.08987 12.3L17.6399 2.75002C17.8754 2.49308 18.1605 2.28654 18.4781 2.14284C18.7956 1.99914 19.139 1.92124 19.4875 1.9139C19.8359 1.90657 20.1823 1.96991 20.5056 2.10012C20.8289 2.23033 21.1225 2.42473 21.3686 2.67153C21.6147 2.91833 21.8083 3.21243 21.9376 3.53609C22.0669 3.85976 22.1294 4.20626 22.1211 4.55471C22.1128 4.90316 22.0339 5.24635 21.8894 5.5635C21.7448 5.88065 21.5375 6.16524 21.2799 6.40005V6.40005Z" stroke="#908989" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M11 4H6C4.93913 4 3.92178 4.42142 3.17163 5.17157C2.42149 5.92172 2 6.93913 2 8V18C2 19.0609 2.42149 20.0783 3.17163 20.8284C3.92178 21.5786 4.93913 22 6 22H17C19.21 22 20 20.2 20 18V13" stroke="#908989" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg>                                                </span>
                                                ${full.address_to}
                                         </button>`;
                                }else if(full.address_to != null){
                                    return ` <button type="button" onclick="editCustomerToAddress(${full.id})" class="btn btn-light-warning" data-bs-toggle="modal">
                                                <span class="svg-icon svg-icon-2">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                        <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1" transform="rotate(-90 11.364 20.364)" fill="black" />
                                                        <rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="black" />
                                                    </svg>
                                                </span>
                                            ${full.address_to}
                                        </button>`;
                                }else{
                                    return '';
                                }
                                 
                        }
                    },
             
                ],
                rowCallback: function (row, data) {
                    // Check if the 'driver_name' column is null
                    if (data.driver_name === null) { // Assuming 'driver_name' is the correct column name
                        $(row).addClass('bg-light-warning');
                    }
                }
             
              
            });
            table = dt.$;
            // Re-init functions on every table re-draw -- more info: https://datatables.net/reference/event/draw
            dt.on('draw', function () {
                KTMenu.createInstances();
             
            });

   // Event handler for the download button
   $('#datatable').on('click', '.download-button', function () {
            var orderId = $(this).data('user');
            // Call your printing function passing the user ID
            printUser(orderId);
        });

        // Printing function
        function printUser(orderId) {
            // AJAX request to retrieve the view for the specific user
            $.ajax({
                url: '/print-order/' + orderId,
                type: 'GET',
                success: function (response) {
                    // Open the print view in a new window or tab
                    var printWindow = window.open('', '_blank');
                    printWindow.document.write(response);
                    printWindow.document.close();
                    printWindow.print();
                }
            });
        }

        }
    
        // Search Datatable --- official docs reference: https://datatables.net/reference/api/search()
        var handleSearchDatatable = function () {
            const filterSearch = document.querySelector('[data-kt-user-table-filter="search"]');
            filterSearch.addEventListener('keyup', function (e) {
                dt.search(e.target.value).draw();
            });
        }

        // Handle filter submit button click
        $('#submit_filter').on('click', function() {
            filterDriver = $('#driver_id').val();
            filterCustomer = $('#customer_id').val();
            filterFromDate = $('#from_date').val();
            filterToDate = $('#to_date').val();
            dt.draw();
        });

    
        return {
            init: function () {
                initDatatable();
                handleSearchDatatable();
            }
        }
    }();
    
    // On document ready
    KTUtil.onDOMContentLoaded(function () {
        KTDatatablesServerSide.init();
    });
    </script>
        <script>
            function editOrderDriver(order_id)
         {
             var id = order_id;
             url = '{{ route('orders.editDriverModal', ':id') }}',
             url = url.replace(':id', id);
 
             $.ajax({
                 type: "GET",
                 url: url,
                 data: {
                     id: id,
                 },
                 success: function(response) {
                     $('#kt_modal_edit_order_driver').replaceWith(response);
                     $('#kt_modal_edit_order_driver').modal('show');
                 }
             });
         }
     </script>
    <script>
           function editCustomerFromAddress(order_id)
        {
            var id = order_id;
            url = '{{ route('address_from.editModal', ':id') }}',
            url = url.replace(':id', id);

            $.ajax({
                type: "GET",
                url: url,
                data: {
                    id: id,
                },
                success: function(response) {
                    $('#kt_modal_edit_address').replaceWith(response);
                    $('#kt_modal_edit_address').modal('show');
                }
            });
        }
    </script>
     <script>
        function editCustomerToAddress(order_id)
     {
         var id = order_id;
         url = '{{ route('address_to.editModal', ':id') }}',
         url = url.replace(':id', id);

         $.ajax({
             type: "GET",
             url: url,
             data: {
                 id: id,
             },
             success: function(response) {
                 $('#kt_modal_edit_address_to').replaceWith(response);
                 $('#kt_modal_edit_address_to').modal('show');
             }
         });
     }
 </script>