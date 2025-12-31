var method_1 = "";

$(document).ready(function () {
    getData();
    $('.ui.modal').modal();

    $(document).on('click', '#btn-Edit', function () {
        method_1 = "Edit";

        $.ajax({
            url: 'Perusahaan/getData',
            type: "POST",
            dataType: "JSON",
            success: function (result) {
                var ppn = parseFloat(result[0].Ppn).toFixed(0).replace('.', ',');
                var tax = parseFloat(result[0].Tax_Service).toFixed(0).replace('.', ',');

                $('#Id').val(result[0].id_gerai);
                $('#Kode').val(result[0].kd_gerai);
                $('#Nama').val(result[0].nama_gerai);
                $('#Npwp').val(result[0].Npwp);
                $('#Alamat').val(result[0].alamat);
                $('#Kota').val(result[0].Kota);
                $('#Provinsi').val((result[0].Provinsi) == null ? '-' : result[0].Provinsi);
                $('#Telp_1').val((result[0].Telp_1) == null ? '-' : result[0].Telp_1);
                $('#Telp_2').val((result[0].Telp_2) == null ? '-' : result[0].Telp_2);
                $('#Ppn').val((result[0].Ppn) == null ? '-' : formatRupiah(ppn, ''));
                $('#Tax_Service').val((result[0].Tax_Service) == null ? '-' : formatRupiah(tax, ''));
                $('#Medsos_Ig').val((result[0].Medsos_Ig) == null ? '-' : result[0].Medsos_Ig);
                $('#Medsos_Yt').val((result[0].Medsos_Yt) == null ? '-' : result[0].Medsos_Yt);
                $('#Call_Center').val((result[0].Call_Center) == null ? '-' : result[0].Call_Center);
                $('#Greeting').val((result[0].Greeting_text) == null ? '-' : result[0].Greeting_text);
            },
            error: function (jqXHR, textStatus, errorThrown) {
                Swal.fire({
                    position: 'top-end',
                    icon: 'error',
                    title: 'Tidak Diketahui, Hubungin Admin !!!',
                    showConfirmButton: false,
                    timer: 1000
                });
            }
        });
        $('#modal-1').modal('show');
    })

    $(document).on('click', '#btn-Add', function () {
        method_1 = "Add";
        $('#modal-1').modal('show');
    })

    // Ajax Add dan Edit
    $('#form').submit(function (e) {
        e.preventDefault();
        var formData = $(this).serialize();

        var url;

        if (method_1 == 'Add') {
            url = 'Perusahaan/saveData';
        } else {
            url = 'Perusahaan/editData';
        }

        $('.btn-simpan')[0].disabled = true;
        $.ajax({
            url: url,
            type: "POST",
            dataType: "JSON",
            data: formData,
            success: function (result) {

                if (result.Status == true) {
                    Swal.fire({
                        position: 'top-end',
                        icon: 'success',
                        width: 400,
                        title: result.Msg,
                        showConfirmButton: false,
                        timer: 1000
                    });
                    var delay = 100;
                    setTimeout(function () {
                        $('#modal-1').modal('hide');
                        $('.btn-simpan')[0].disabled = false;
                        getData();
                    }, delay);
                } else {
                    Swal.fire({
                        position: 'top-end',
                        icon: 'error',
                        width: 400,
                        title: result.Msg,
                        showConfirmButton: false,
                        timer: 1000
                    });
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                Swal.fire({
                    position: 'top-end',
                    icon: 'error',
                    title: 'Tidak Diketahui, Hubungin Admin !!!',
                    showConfirmButton: false,
                    timer: 1000
                });
            }
        });
    });
    // Akhir Ajax
})

function getData() {
    $('.field').html('<img src="file/app/gif/loading.gif" alt="">');

    $.ajax({
        url: 'Perusahaan/getData',
        type: "POST",
        dataType: "JSON",
        success: function (result) {
            if (result == 0) {
                $('.field').html('-');
            } else {
                var ppn = parseFloat(result[0].Ppn).toFixed(0).replace('.', ',');
                var tax = parseFloat(result[0].Tax_Service).toFixed(0).replace('.', ',');

                $('#Id').val(result[0].id_gerai);
                $('.field')[0].textContent = result[0].nama_gerai;
                $('.field')[1].textContent = result[0].Npwp;
                $('.field')[2].textContent = result[0].alamat;
                $('.field')[3].textContent = result[0].Kota;
                $('.field')[4].textContent = (result[0].Provinsi) == null ? '-' : result[0].Provinsi;
                $('.field')[5].textContent = (result[0].Telp_1) == null ? '-' : result[0].Telp_1;
                $('.field')[6].textContent = (result[0].Telp_2) == null ? '-' : result[0].Telp_2;
                $('.field')[7].textContent = (result[0].Ppn) == null ? '-' : formatRupiah(ppn, '');
                $('.field')[8].textContent = (result[0].Tax_Service) == null ? '-' : formatRupiah(tax, '');
                $('.field')[9].textContent = (result[0].Medsos_Ig) == null ? '-' : result[0].Medsos_Ig;
                $('.field')[10].textContent = (result[0].Medsos_Yt) == null ? '-' : result[0].Medsos_Yt;
                $('.field')[11].textContent = (result[0].Call_Center) == null ? '-' : result[0].Call_Center;
                $('.field')[12].textContent = (result[0].Greeting_text) == null ? '-' : result[0].Greeting_text;
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {
            Swal.fire({
                position: 'top-end',
                icon: 'error',
                title: 'Tidak Diketahui, Hubungin Admin !!!',
                showConfirmButton: false,
                timer: 1000
            });
        }
    });
}
