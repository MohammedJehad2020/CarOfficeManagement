<script>
    function export_box_select() {
        var data_array = [];
        $("input:checkbox[name=items_cehck_box]:checked").each(function() {
            data_array.push($(this).val());
        });
        if (data_array.length > 0) {
            var yourArray = [];

            $("input:checkbox[name=items_cehck_box]:checked").each(function() {
                yourArray.push($(this).val());
            });

           /*  axios.post('{{ $route_export }}', {
                ids: yourArray,
            }) */

            $.ajax({
                url: '{{ $route_export }}',
                data: {
                    _token: "{{ csrf_token() }}",
                    ids: yourArray
                },
                type: "POST",
                success: function(data) {
                    //
                }
            });

        } else {
            Swal.fire({
                icon: "error",
                title: '{{ t("Please Select Items") }}',
                confirmButtonColor: "#5664d2",
                // html: JSON.stringify(result),
            })
        }
    }
</script>
