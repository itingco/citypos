var method_1 = "";
var method_2 = "";

var btnCustom = [
    {
        html: "<span class='Cari-Customer'>Cari Customer</span>",
        cls: "Cari-Customer"
    },
    {
        html: "<span class='btn-Tambah-Customer'>Tambah Customer</span>",
        cls: "btn-Tambah-Customer"
    }
];


$(document).ready(function () {

    $('#table-1').dataTable();
    $('#table-2').dataTable();
    // $('#table-3').dataTable();
    // getData();

    // Ajax Add dan Edit
    // $('#form-1').submit(function (e) {
    //     e.preventDefault();
    //     var formData = $(this).serialize();
    //     var url;

    //     if (method_1 == 'Add') {
    //         url = 'Paket/saveData';
    //     } else {
    //         url = 'Paket/editData';
    //     }

    //     $('.btn-simpan-1')[0].disabled = true;
    //     $.ajax({
    //         url: url,
    //         type: "POST",
    //         dataType: "JSON",
    //         data: formData,
    //         success: function (result) {
    //             if (result.Status == true) {
    //                 Swal.fire({
    //                     position: 'top-end',
    //                     type: 'success',
    //                     width: 400,
    //                     title: result.Msg,
    //                     showConfirmButton: false,
    //                     timer: 1000
    //                 });
    //                 var delay = 100;
    //                 setTimeout(function () {
    //                     $('#modal-1').modal('hide');
    //                     getData();
    //                 }, delay);
    //             } else {
    //                 Swal.fire({
    //                     position: 'top-end',
    //                     type: 'error',
    //                     width: 400,
    //                     title: result.Msg,
    //                     showConfirmButton: false,
    //                     timer: 1000
    //                 });
    //             }
    //             $('.btn-simpan-1')[0].disabled = false;

    //         },
    //         error: function (jqXHR, textStatus, errorThrown) {
    //             Swal.fire({
    //                 position: 'top-end',
    //                 type: 'error',
    //                 title: 'Tidak Diketahui, Hubungin Admin !!!',
    //                 showConfirmButton: false,
    //                 timer: 1000
    //             });
    //         }
    //     });
    // });
    // Akhir Ajax

    // Ajax Add dan Edit
    // $('#form-2').submit(function (e) {
    //     e.preventDefault();
    //     var formData = $(this).serialize();
    //     var url;

    //     if (method_2 == 'Add') {
    //         url = 'Paket/saveDetail';
    //     } else {
    //         url = 'Paket/editDetail';
    //     }

    //     $('.btn-simpan-2')[0].disabled = true;
    //     $.ajax({
    //         url: url,
    //         type: "POST",
    //         dataType: "JSON",
    //         data: formData,
    //         success: function (result) {
    //             if (result.Status == true) {
    //                 Swal.fire({
    //                     position: 'top-end',
    //                     type: 'success',
    //                     width: 400,
    //                     title: result.Msg,
    //                     showConfirmButton: false,
    //                     timer: 1000
    //                 });
    //                 var delay = 100;
    //                 setTimeout(function () {
    //                     $('#modal-2').modal('hide');
    //                     getData2($('#Id_Paket').val());
    //                 }, delay);
    //             } else {
    //                 Swal.fire({
    //                     position: 'top-end',
    //                     type: 'error',
    //                     width: 400,
    //                     title: result.Msg,
    //                     showConfirmButton: false,
    //                     timer: 1000
    //                 });
    //             }
    //             $('.btn-simpan-2')[0].disabled = false;

    //         },
    //         error: function (jqXHR, textStatus, errorThrown) {
    //             Swal.fire({
    //                 position: 'top-end',
    //                 type: 'error',
    //                 title: 'Tidak Diketahui, Hubungin Admin !!!',
    //                 showConfirmButton: false,
    //                 timer: 1000
    //             });
    //         }
    //     });
    // });
    // Akhir Ajax
})


// Tambah
$(document).on('click', '.  ', function () {
    method_1 = 'Add';
    $('#modal-1').modal('show');
});