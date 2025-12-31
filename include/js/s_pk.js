var method_1 = "";
var btnCari = [
    {
        html: "<span class='cariProduk'>cari</span>"
    }
];

$(document).ready(function () {
    $('#table-1').dataTable();
    $('#table-2').dataTable();
    getData();
    getDataProduk();

    // Ajax Add dan Edit
    $('#form').submit(function (e) {
        e.preventDefault();
        var formData = $(this).serialize();
        var url;

        if (method_1 == 'Add') {
            url = 'Promo_Khusus/saveData';
        } else {
            url = 'Promo_Khusus/editData';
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
        url: 'Promo_Khusus/getData',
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

function getDataProduk() {
    $('#table-2').DataTable().destroy(); //Id Tabel
    $('#body-table-2').html(''); //Id Tabel Body

    $('#table-2').dataTable({
        "processing": true,
        "serverSide": true,
        "order": [],
        "ordering": false,

        "ajax": {
            "url": "Promo_Khusus/getServerData",
            "type": "POST"
        },

        "columnDefs": [
            {
                "targets": [0],
                "orderable": false,
            },
        ],

        "language": {
            "decimal": "",
            "emptyTable": "Belum Ada Data",
            "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ Data",
            "infoEmpty": "Tidak ada data yang cocok",
            "infoFiltered": "(dari _TOTAL_ total baris)",
            "infoPostFix": "",
            "thousands": ",",
            "lengthMenu": "Menampilkan _MENU_ baris",
            "loadingRecords": "Sedang memuat",
            "processing": "<img src='file/app/gif/loading-2.gif' alt=''>",
            "search": "Cari: ",
            "zeroRecords": "Tidak ada data yang ditemukan",
            "paginate": {
                "first": "Pertama",
                "last": "Terakhir",
                "next": ">>",
                "previous": "<<"
            },
            "aria": {
                "sortAscending": ": activate to sort column ascending",
                "sortDescending": ": activate to sort column descending"
            }
        }
    });
}

// Open Dialog Data Produk
$(document).on('click', '.cariProduk', function () {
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
        url: 'Promo_Khusus/getEdit',
        data: { Id: Id },
        type: "POST",
        dataType: "JSON",
        success: function (result) {
            console.log(result[0].Diskon);

            $('#Id').val(result[0].Id);
            $('#Kd_Produk').val(result[0].Kd_Produk);
            $('#Nama').val(result[0].Nama_Produk);
            $('#Min_Belanja').val(result[0].Min_Belanja);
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
                url: 'Promo_Khusus/deleteData',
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
        var Kd_Produk = result[i].Kd_Produk;
        var Nama_Produk = result[i].Nama_Produk;
        var Min_Belanja = parseFloat(result[i].Min_Belanja).toFixed(0).replace('.', ',');
        var Diskon = result[i].Diskon;
        var Status = (result[i].Status) == 1 ? 'Aktif' : 'Non-Aktif';

        var output = '<tr class="row-table">';
        output += '<td class="text-center"><input type="checkbox" data-role="checkbox" class="pilih" name="pilih[]" value="' + Id + '"></td>';
        output += '<td>' + Kd_Produk + '</td>';
        output += '<td>' + Nama_Produk + '</td>';
        output += '<td>' + formatRupiah(Min_Belanja, 'Rp. ') + '</td>';
        output += '<td>' + Diskon + '</td>';
        output += '<td>' + Status + '</td>';
        output += '</tr>';

        $('#body-table-1').append(output);
    }

    $('#table-1').dataTable();
}