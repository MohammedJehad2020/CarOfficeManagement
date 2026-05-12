
<script>
    function  DeleteItem(id) {
        Swal.fire({
                title: '{{ t("Are you sure to delete?") }}',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: '{{ t("Yes, delete") }}',
                cancelButtonText: '{{ t("No, cancel it!") }}',
                reverseButtons: true,

                showLoaderOnConfirm: true,
                preConfirm: (login) => {
                    // Make a request for a user with a given ID
                    return  axios.delete('{{$route_delete}}/'+id)
                    // .then(function (response) {
                    // handle success
                    // console.log(response);
                    // })
                },

                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                $("#datatable").DataTable().ajax.reload();
                if (result.isConfirmed) {

                    Swal.fire({
                        icon: "success",
                        title: '{{ t("Deleted successfully!") }}',
                        confirmButtonColor: "#5664d2",
                        confirmButtonText: '{{ t("Ok") }}',
                        // html: JSON.stringify(result),
                    })
                }else {
                    Swal.fire({
                        icon: "error",
                        title: '{{ t("Delete is not completed!") }}',
                        confirmButtonColor: "#5664d2",
                        // html: JSON.stringify(result),
                    })
                }
            })
}






</script>
