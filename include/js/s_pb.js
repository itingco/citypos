var method_1 = "";
var btnCari = [
    {
        html: "<span class='cariKategori'>cari</span>"
    }
];

$(document).ready(function () {
    $('#table-1').dataTable();
    $('#table-2').dataTable();
    getData();
    getDataKategori();

    // Ajax Add dan Edit
    $('#form').submit(function (e) {
        e.preventDefault();
        var formData = $(this).serialize();
        var url;

        if (method_1 == 'Add') {
            url = 'Promo_Bonus/saveData';
        } else {
            url = 'Promo_Bonus/editData';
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
                $('.btn-simpan')[0].disabled = false;

            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.log(jqXHR);
                console.log(textStatus);
                console.log(errorThrown);
                Swal.fire({
                    position: 'top-end',
                    type: 'error',
                    title: 'Tidak Diketahui, Hubungin Admin !!!',
                    showConfirmButton: false,
                    timer: 1000
                });
                $('.btn-simpan')[0].disabled = false;

            }
        });
    });
    // Akhir Ajax
})

//Cek Button
function cekBtn() {
    var array = [];
    var checkboxes = document.querySelectorAll('input[type=checkbox]:checked');

    for (var i = 0; i < checkboxes.length; i++) {
        array.push(checkboxes[i].value);
    }
    if (array.length == 1) {
        $('.btn-Edit')[0].disabled = false;
        $('.btn-Hapus')[0].disabled = false;
    } else if (array.length > 1) {
        $('.btn-Edit')[0].disabled = true;
        $('.btn-Hapus')[0].disabled = false;
    } else {
        $('.btn-Edit')[0].disabled = true;
        $('.btn-Hapus')[0].disabled = true;
    }
}


function getData() {
    $('#body-table-1').html('<tr class="animated fadeIn"><td colspan="6" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>');
    cekBtn();

    $.ajax({
        url: 'Promo_Bonus/getData',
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

function getDataKategori() {
    $('#body-table-2').html('<tr class="animated fadeIn"><td colspan="4" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>');

    $.ajax({
        url: 'Promo_Bonus/getDataKategori',
        type: "POST",
        dataType: "JSON",
        success: function (result) {
            $('#table-2').DataTable().destroy(); //Id Tabel
            $('#body-table-2').html(''); //Id Tabel Body
            draw_data2(result);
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

// Open Dialog Data Produk
$(document).on('click', '.cariKategori', function () {
    var dialog = $('.dialog').data('dialog');
    dialog.open();
});

// Open Dialog Data Produk
$(document).on('click', '.pilih-produk', function () {
    var Kd_Produk = $(this).attr('dataID');
    var Nama_Produk = $(this).attr('dataNama');

    $('#Kd_Produk').val(Kd_Produk);
    $('#Nama').val(Nama_Produk);

    var dialog = $('.dialog').data('dialog');
    dialog.close();
});

$(document).on('click', '.btn-Tambah', function () {
    method_1 = 'Add';
    $('#modal-1').modal('show');
})

$(document).on('click', '.btn-Edit', function () {
    method_1 = 'Edit';
    var Id = $('input[type=checkbox]:checked').val();
    $('#modal-1').modal('show');

    $.ajax({
        url: 'Promo_Bonus/getEdit',
        data: { Id: Id },
        type: "POST",
        dataType: "JSON",
        success: function (result) {
            var Min_Belanja = parseFloat(result[0].Min_Belanja).toFixed(0).replace('.', ',');

            $('#Id').val(result[0].Id);
            $('#Keterangan').val(result[0].Keterangan);
            $('#Kd_Kategori').val(result[0].Kd_Kategori);
            $('#Min_Belanja').val(formatRupiah(Min_Belanja, ''));
            $('#Diskon').val(result[0].Diskon);
            ($('#Status').data('select')).val(result[0].Status);
        },
        error: function (jqXHR, textStatus, errorThrown) {
            console.log(jqXHR);
            console.log(textStatus);
            console.log(errorThrown);
            Swal.fire({
                position: 'top-end',
                type: 'error',
                title: 'Tidak Diketahui, Hubungin Admin !!!',
                showConfirmButton: false,
                timer: 1000
            });
        }
    });
})

$(document).on('click', '.btn-Hapus', function () {
    var array = [];
    var checkboxes = document.querySelectorAll('input[type=checkbox]:checked');

    for (var i = 0; i < checkboxes.length; i++) {
        array.push(checkboxes[i].value);
    }

    Swal.fire({
        title: 'Are You Sure?',
        text: 'Delete This Data !!!',
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.value) {
            $.ajax({
                url: 'Promo_Bonus/deleteData',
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

$(document).on('click', '.pilih', function () {
    cekBtn();
})

function draw_data(result) {
    for (i = 0; i < result.length; i++) {
        var Id = result[i].Id;
        var Keterangan = result[i].Keterangan;
        var Kd_Kategori = result[i].Kd_Kategori;
        var Min_Belanja = parseFloat(result[i].Min_Belanja).toFixed(0).replace('.', ',');
        var Diskon = result[i].Diskon;
        var Status = (result[i].Status) == 1 ? 'Aktif' : 'Non-Aktif';

        var output = '<tr class="row-table">';
        output += '<td class="text-center"><input type="checkbox" data-role="checkbox" class="pilih" name="pilih[]" value="' + Id + '"></td>';
        output += '<td>' + Keterangan + '</td>';
        output += '<td>' + Kd_Kategori + '</td>';
        output += '<td>' + formatRupiah(Min_Belanja, 'Rp. ') + '</td>';
        output += '<td>' + Diskon + '</td>';
        output += '<td>' + Status + '</td>';
        output += '</tr>';

        $('#body-table-1').append(output);
    }

    $('#table-1').dataTable();
}

function draw_data2(result) {
    var Nomor = 1;
    for (i = 0; i < result.length; i++) {
        var Id = result[i].Id;
        var Kd_Kategori = result[i].Kd_Kategori;
        var Keterangan = result[i].Keterangan;

        var output = '<tr class="row-table">';
        output += '<td>' + Nomor++ + '</td>';
        output += '<td>' + Keterangan + '</td>';
        output += '<td>' + Kd_Kategori + '</td>';
        output += '<td><a href="#" class="button primary pilih-produk" dataID="' + Kd_Kategori + '" dataNama="' + Keterangan + '">Pilih</a></td>';
        output += '</tr>';

        $('#body-table-2').append(output);
    }

    $('#table-2').dataTable();
}