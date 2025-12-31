$(document).ready(function() {
    getData()
})

function getData() {
    const customerId = $('#customer-id').val()
    $.ajax({
        url: 'Customer/getTransaksi/' + customerId,
        type: "GET",
        success: function(result) {
            if (result.Status == true) {
                Swal.fire({
                    position: 'top-end',
                    type: 'success',
                    width: 400,
                    title: result.Msg,
                    showConfirmButton: false,
                    timer: 1000
                });
                var delay = 100;
                setTimeout(function() {

                }, delay);
            } else {
                Swal.fire({
                    position: 'top-end',
                    type: 'error',
                    width: 400,
                    title: result.Msg,
                    showConfirmButton: false,
                    timer: 1000
                });
            }

        },
        error: function(jqXHR, textStatus, errorThrown) {
            Swal.fire({
                position: 'top-end',
                type: 'error',
                title: 'Tidak Diketahui, Hubungin Admin !!!',
                showConfirmButton: false,
                timer: 1000
            });
        }
    })
}