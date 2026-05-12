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
                    url: "{{route('orders.home_page')}}",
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
                    { data: 'status_user' },
                    {data: 'action', name: 'action', orderable: false, searchable: false},
                ],
                dom: 'Bfrtip',
                buttons: [
                    {
                    extend: 'excelHtml5',
                    exportOptions: {
                        columns: [0,1, 2,3,4] // Exclude the first column (ID) from export
                    }
                },
                    'print'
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
										</td></div>`;
                                        //<span>${full.email}</span>
                        }
                    },
             
                ],
                rowCallback: function (row, data) {
                    // Check if the 'driver_name' column is null
                    if (data.driver_name === null) { // Assuming 'driver_name' is the correct column name
                        $(row).addClass('bg-light-warning');
                    }
                },
             
              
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