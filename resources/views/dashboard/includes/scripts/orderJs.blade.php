<script>
    $('body').on('change', '.customer_id', function(e) {
        var customer_id = $('.customer_id').val();
        if (customer_id == 0) {
            $('.from_title').val(null);
            $('.from_address').val(null);
            $('.from_lon').val(null);
            $('.from_lat').val(null);

            $('.to_title').val(null);
            $('.to_address').val(null);
            $('.to_lon').val(null);
            $('.to_lat').val(null);

            $('.name').removeAttr('hidden');
            $('.mobile').removeAttr('hidden');
            $('.addresses').empty();
            $('.addresses').append('<option value="{{ null }}">{{ t('Chose address') }}</option>');
            $('.addresses').append('<option value="0">{{ t('Add New Address') }}</option>');
        } else {
            $('.from_title').val(null);
            $('.from_address').val(null);
            $('.from_lon').val(null);
            $('.from_lat').val(null);

            $('.to_title').val(null);
            $('.to_address').val(null);
            $('.to_lon').val(null);
            $('.to_lat').val(null);
            
            $('.name').attr('hidden', true);
            $('.mobile').attr('hidden', true);
            url = '{{ route('addresses.customerAddresses', ':id') }}',
                url = url.replace(':id', customer_id);
            $.ajax({
                url: url,
                data: {
                    customer_id: customer_id,
                },
                type: "GET",
                success: function(data) {
                    $('#invoice_title').val(data.customer);
                    $('.addresses').empty();
                    $('.addresses').append(
                        '<option value="{{ null }}">{{ t('Chose address') }}</option>'
                        );
                    $.each(data.addresses, function(index, address) {
                        $('.addresses').append('<option value="' + address.id +
                            '">' + address.address + '</option>');
                    });
                    $('.addresses').append(
                        '<option value="0">{{ t('Add New Address') }}</option>');

                }
            });
        }

    });
</script>
<script>
    $('body').on('change', '.FromAddress', function(e) {
        var from_address_id = $('.FromAddress').val();
        if (from_address_id == 0) {
            $('.from_title').removeAttr('hidden');
            $('.from_address').removeAttr('hidden');
            $('.from_title').val(null);
            $('.from_address').val(null);
            $('.from_lon').val(null);
            $('.from_lat').val(null);

        } else {
            $('.from_title').removeAttr('hidden');
            $('.from_address').attr('hidden', true);
            $('.from_lat').attr('hidden', true);
            $('.from_lon').attr('hidden', true);

            url = '{{ route('addresses.addressData', ':id') }}',
                url = url.replace(':id', from_address_id);
            $.ajax({
                url: url,
                data: {
                    address_id: from_address_id,
                },
                type: "GET",
                success: function(data) {
                    $('.from_title').val(data.address.title);
                    /* if(data.address.title != null){
                        $('.from_title').removeAttr('hidden');
                    } */
                    $('.from_address').val(data.address.address);
                    $('.from_lon').val(data.address.location_lon);
                    $('.from_lat').val(data.address.location_lat); 
                }
            });
        }

    });
</script>
<script>
    $('body').on('change', '.ToAddress', function(e) {
        var to_address_id = $('.ToAddress').val();
        if (to_address_id == 0) {
            $('.to_title').removeAttr('hidden');
            $('.to_address').removeAttr('hidden');
            $('.to_title').val(null);
            $('.to_address').val(null);
            $('.to_lon').val(null);
            $('.to_lat').val(null);

        } else {
            $('.to_title').removeAttr('hidden');
            $('.to_address').attr('hidden', true);
            $('.to_lat').attr('hidden', true);
            $('.to_lon').attr('hidden', true);

            url = '{{ route('addresses.addressData', ':id') }}',
                url = url.replace(':id', to_address_id);
            $.ajax({
                url: url,
                data: {
                    address_id: to_address_id,
                },
                type: "GET",
                success: function(data) {
                    $('.to_title').val(data.address.title);
                    $('.to_address').val(data.address.address);
                    $('.to_lon').val(data.address.location_lon);
                    $('.to_lat').val(data.address.location_lat); 
                }
            });
        }

    });
</script>
<script>
    function isChangedFrom{
        var from_address_id = $('.FromAddress').val();
        if (from_address_id == 0) {
            $('.from_title').removeAttr('hidden');
            $('.from_address').removeAttr('hidden');
            $('.from_title').val(null);
            $('.from_address').val(null);
            $('.from_lon').val(null);
            $('.from_lat').val(null);

        } else {
            $('.from_title').removeAttr('hidden');
            $('.from_address').attr('hidden', true);
            $('.from_lat').attr('hidden', true);
            $('.from_lon').attr('hidden', true);

            url = '{{ route('addresses.addressData', ':id') }}',
                url = url.replace(':id', from_address_id);
            $.ajax({
                url: url,
                data: {
                    address_id: from_address_id,
                },
                type: "GET",
                success: function(data) {
                    $('.from_title').val(data.address.title);
                    $('.from_address').val(data.address.address);
                    $('.from_lon').val(data.address.location_lon);
                    $('.from_lat').val(data.address.location_lat); 
                }
            });
        }
    }
</script>
<script>
    $('body').on('change', '#allowmarketing', function(e) {
        if (this.checked) {
            $('.InvoiceTitle').removeAttr('hidden');
        } else {
            $('.InvoiceTitle').attr('hidden', true);
        }
    });
</script>
<script>
    $('body').on('change', '.number_of_passengers', function(e) {
        var number_of_passengers = $(this).val(); // Use $(this) to refer to the changed element
        var url = '{{ route('orders.getDriverByNumberOfPassengers', ':number_of_passengers') }}';
        url = url.replace(':number_of_passengers', number_of_passengers);
        
        $.ajax({
            url: url,
            data: {
                number_of_passengers: number_of_passengers,
            },
            type: "GET",
            success: function(data) {
                var resultsDiv = $('#FreeDriver');
                // resultsDiv.innerHTML = "";
                resultsDiv.html("");

                if(data.freeDriver){
                    var imageUrl = data.freeDriver.image != null
                                ? "{{ asset('storage/uploads/drivers-images/') }}" + "/" + data.freeDriver.image
                                : "{{ asset('/assets/media/avatars/blank.png') }}";
                    var html = `
                        <div class="form-check form-check-custom form-check-solid">
                            <input class="form-check-input me-3" name="driver_id" type="radio" value="${data.freeDriver.id}" id="kt_modal_update_role_option_0" />
                            <a href="#" class="symbol symbol-50px">
                                <span class="symbol-label" style="background-image:url(${imageUrl});"></span>
                            </a>
                            <label class="form-check-label" for="kt_modal_update_role_option_0">
                                <div class="fw-bolder text-gray-800">${data.freeDriver.name}</div>
                                <div class="text-gray-600">${data.freeDriver.car.name}</div>
                            </label>
                        </div>
                    `;
                    resultsDiv.append(html);
                }
            }
        });
    });
</script>