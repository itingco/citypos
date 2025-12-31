
var method_1 = "";
var btnCari = [
    {
        html: "<span class='cariProduk'>cari</span>",
        cls: "cariProduk"
    }
];

$(document).ready(function () {

    $('#table-1').dataTable();
    $('#table-2').dataTable();
    getData();

    // Ajax Add dan Edit
    $('#form-1').submit(function (e) {
        e.preventDefault();
        var formData = $(this).serialize();
        var url;

        if (method_1 == 'Add') {
            url = 'Promo/saveData';
        } else {
            url = 'Promo/editData';
        }

        $('.btn-simpan-1')[0].disabled = true;
        $.ajax({
            url: url,
            type: "POST",
            dataType: "JSON",
            data: formData,
            success: function (result) {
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
                    setTimeout(function () {
                        $('#modal-1').modal('hide');
                        getData();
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
                $('.btn-simpan-1')[0].disabled = false;

            },
            error: function (jqXHR, textStatus, errorThrown) {
                Swal.fire({
                    position: 'top-end',
                    type: 'error',
                    title: 'Tidak Diketahui, Hubungin Admin !!!',
                    showConfirmButton: false,
                    timer: 1000
                });
            }
        });
    });
    // Akhir Ajax
});

function getData() {
    $('#body-table-1').html('<tr class="animated fadeIn"><td colspan="6" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>');
    cekButton(1);

    $.ajax({
        url: 'Promo/getData',
        type: "POST",
        dataType: "JSON",
        success: function (result) {
            $('#table-1').DataTable().destroy(); //Id Tabel
            $('#body-table-1').html(''); //Id Tabel Body
            draw_data(result);
        },
        error: function (jqXHR, textStatus, errorThrown) {
            Swal.fire({
                position: 'top-end',
                type: 'error',
                title: 'Tidak Diketahui, Hubungin Admin !!!',
                showConfirmButton: false,
                timer: 1000
            });
        }
    });
}

$(document).on('click', '.btn-Tambah-1', function () {
    method_1 = 'Add';
    $('#modal-1').modal('show');
});

$(document).on('click', '.btn-Edit-1', function () {
    method_1 = 'Edit';
    var Id = $('input[name="pilih-1[]"]:checked').val();
    $('#modal-1').modal('show');

    $.ajax({
        url: 'Promo/getEdit/' + Id,
        type: "POST",
        dataType: "JSON",
        success: function (result) {
            var Min_Belanja = parseFloat(result[0].Min_Belanja).toFixed(0).replace('.', ',');
            var tgl = (result[0].Durasi) == null ? '0000-00-00 00:00:00' : result[0].Durasi;
            var Dates = (tgl).split(" ");
            var date = Dates[0];
            var time = (Dates[1]).substring(0, 8);

            $('#Id').val(result[0].Id);
            $('#Kd_Produk').val(result[0].Kd_Produk);
            $('#Nama_Produk').val(result[0].Nama);
            ($('#Merek').data('select')).val(result[0].Merek);
            $('#Min_Belanja').val(formatRupiah(Min_Belanja, ''));
            ($('#Kd_Kategori').data('select')).val(result[0].Kd_Kategori);
            ($('#Status').data('select')).val(result[0].Status);
            $('#Keterangan').val(result[0].Keterangan);
            $('#Diskon').val(result[0].Diskon);
            // (($('#Date')).data('calendarpicker')).val(date);
            // (($('#Time')).data('timepicker')).val(time);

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

$(document).on('click', '.btn-Hapus-1', function () {
    var array = [];
    var checkboxes = document.querySelectorAll('input[name="pilih-1[]"]:checked');

    for (var i = 0; i < checkboxes.length; i++) {
        array.push(checkboxes[i].value);
    }

    Swal.fire({
        title: 'Are You Sure?',
        text: 'Delete This Data !!!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.value) {
            $.ajax({
                url: 'Promo/deleteData',
                data: { array: array },
                type: "POST",
                dataType: "JSON",
                success: function (result) {
                    if (result.Status == true) {
                        Swal.fire({
                            position: 'top-end',
                            type: 'success',
                            title: result.Msg,
                            showConfirmButton: false,
                            timer: 1000
                        }).then((result) => {
                            if (result.dismiss === Swal.DismissReason.timer) {
                                getData();
                            }
                        })
                    } else {
                        Swal.fire({
                            position: 'top-end',
                            type: 'error',
                            title: result.Msg,
                            showConfirmButton: false,
                            timer: 1000
                        }).then((result) => {
                            if (result.dismiss === Swal.DismissReason.timer) {
                                getData();
                            }
                        })
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    Swal.fire({
                        position: 'top-end',
                        type: 'error',
                        title: 'Tidak Diketahui, Hubungin Admin !!!',
                        showConfirmButton: false,
                        timer: 1000
                    });
                }
            });
        } else {
            Swal.fire({
                position: 'top-end',
                type: 'info',
                title: 'Data will be keep . . .',
                showConfirmButton: false,
                timer: 1000
            })
        }
    });
});

$(document).on('click', '.pilih-1', function () {
    cekButton(1);
});

$(document).on('click', '#open-1', function () {
    $('#detail').addClass('disabled');
});

$(document).on('click', '.cariProduk', function () {
    var dialog = $('.dialog').data('dialog');

    dialog.open();
});

$(document).on('click', '.pilih-produk', function () {
    // console.log('pilih');
    var dialog = $('.dialog').data('dialog');

    var Kd_Produk = $(this).attr('dataID');
    var Nama = $(this).attr('dataNama');

    $('#Kd_Produk').val(Kd_Produk);
    $('#Nama_Produk').val(Nama);
    dialog.close();
});


$(document).on('focusout', '#Kd_Promo', function () {
    $('.btn-simpan-1')[0].disabled = true;
    var Kode = $('#Kd_Paket').val();
    var Id = $('#Id').val();

    var url;

    if (Kode == '' || Kode == undefined) {

    } else {
        // if (method_1 == 'Add') {
        //     url = 'Paket/cekKode/' + Kode;
        // } else {
        //     url = 'Paket/cekKode/' + Kode + '/' + Id;
        // }
        $.ajax({
            url: 'Promo/cekKode',
            type: "POST",
            data: { Kode: Kode, Id: Id },
            dataType: "JSON",
            success: function (result) {
                if (result.Status == true) {
                    $('#invalid-kode').html(result.Msg);
                    $('#Kd_Paket').parent().removeClass('valid');
                    $('#Kd_Paket').parent().addClass('invalid');
                } else {
                    $('#invalid-kode').html('Data Tidak Boleh Kosong');
                    $('#Kd_Paket').parent().removeClass('invalid');
                    $('#Kd_Paket').parent().addClass('valid');

                    $('.btn-simpan-1')[0].disabled = false;
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                Swal.fire({
                    position: 'top-end',
                    type: 'error',
                    title: 'Tidak Diketahui, Hubungin Admin !!!',
                    showConfirmButton: false,
                    timer: 1000
                });
            }
        });
    }
});

function draw_data(result) {
    for (i = 0; i < result.length; i++) {

        var Id = result[i].Id;
        var Keterangan = result[i].Keterangan;
        var Nama = (result[i].Nama) == null ? '-' : result[i].Nama;
        var Kd_Kategori = result[i].Kd_Kategori;
        var Merek = result[i].Merek;
        var Diskon = result[i].Diskon;

        var Min_Belanja = parseFloat(result[i].Min_Belanja).toFixed(0).replace('.', ',');

        var output = '<tr class="row-table">';
        output += '<td class="text-center"><input type="checkbox" data-role="checkbox" class="pilih-1" name="pilih-1[]" value="' + Id + '"></td>';
        output += '<td>' + Keterangan + '</td>';
        output += '<td>' + Nama + '</td>';
        output += '<td>' + Kd_Kategori + '</td>';
        output += '<td>' + Merek + '</td>';
        output += '<td>' + formatRupiah(Min_Belanja, 'Rp. ') + '</td>';
        output += '<td>' + Diskon + '</td>';
        output += '</tr>';

        $('#body-table-1').append(output);
    }

    $('#table-1').dataTable();
}

$(document).on('click', '#Reset-Time', function () {
    var Jam = $('#Time').data('timepicker');

    Jam.val('0:0');
});