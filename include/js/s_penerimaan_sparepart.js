var method_1 = "";
var method_2 = "";
var btnCari = [
    {
        html: "<span class='cariProduk'>cari</span>",
        cls: "cariProduk"
    }
];

$(document).ready(function () {
    $('#modal-1').modal({
        onHidden: function () {
            method_1 = "";
            $('#form-1').trigger('reset');
            ($('#Id_Supplier').data('select')).val('');
        }
    });

    $('#modal-2').modal({
        onHidden: function () {
            method_2 = "";
            $('#form-2').trigger('reset');
        }
    });

    $(document).on('click', '.modal-close-2', function () {
        $('#modal-2').modal('hide');
    })

    $('#table-1').dataTable();
    $('#table-2').dataTable();
    $('#table-3').dataTable({
        "processing": true,
        "serverSide": true,
        "order": [],
        "ordering": false,

        "ajax": {
            "url": "Penerimaan_Sparepart/getServerData",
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

    getData();

    // Ajax Add dan Edit
    $('#form-1').submit(function (e) {
        e.preventDefault();
        var formData = $(this).serialize();
        var url;

        if (method_1 == 'Add') {
            url = 'Penerimaan_Sparepart/saveData';
        } else {
            url = 'Penerimaan_Sparepart/editData';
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

    // Ajax Add dan Edit
    $('#form-2').submit(function (e) {
        e.preventDefault();
        var formData = $(this).serialize();
        var url;

        if (method_2 == 'Add') {
            url = 'Penerimaan_Sparepart/saveDetail';
        } else {
            url = 'Penerimaan_Sparepart/editDetail';
        }

        $('.btn-simpan-2')[0].disabled = true;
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
                        $('#modal-2').modal('hide');
                        getData2($('#Id_Penerimaan').val());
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
                $('.btn-simpan-2')[0].disabled = false;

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
})

function getData() {
    $('#body-table-1').html('<tr class="animated fadeIn"><td colspan="7" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>');
    cekButton(1);

    $.ajax({
        url: 'Penerimaan_Sparepart/getData',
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

function getData2(Id) {
    $('#body-table-2').html('<tr class="animated fadeIn"><td colspan="10" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>');
    cekButton(2);

    $.ajax({
        url: 'Penerimaan_Sparepart/getDetail/' + Id,
        type: "POST",
        dataType: "JSON",
        success: function (result) {
            $('#table-2').DataTable().destroy(); //Id Tabel
            $('#body-table-2').html(''); //Id Tabel Body
            draw_Detail(result);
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
$(document).on('click', '.btn-Tambah-2', function () {
    method_2 = 'Add';
    $('#modal-2').modal('show');
});

$(document).on('click', '.btn-Edit-1', function () {
    method_1 = 'Edit';
    var Id = $('input[name="pilih-1[]"]:checked').val();
    $('#modal-1').modal('show');

    $.ajax({
        url: 'Penerimaan_Sparepart/getEdit/' + Id,
        type: "POST",
        dataType: "JSON",
        success: function (result) {

            $('#Id').val(result[0].Id);
            $('#No_Terima').val(result[0].No_Terima);
            ($('#Id_Supplier').data('select')).val(result[0].Id_Supplier);
            ($('#Tgl_Terima').data('calendarpicker')).val(result[0].Tgl_Terima);
            $('#Keterangan').val(result[0].Keterangan);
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

$(document).on('click', '.btn-Edit-2', function () {
    method_2 = 'Edit';
    var Id = $('input[name="pilih-2[]"]:checked').val();
    $('#modal-2').modal('show');

    $.ajax({
        url: 'Penerimaan_Sparepart/getEditDetail/' + Id,
        type: "POST",
        dataType: "JSON",
        success: function (result) {
            var Harga_Beli = parseFloat(result[0].Harga_Beli).toFixed(0).replace('.', ',');
            var Discount = parseFloat(result[0].Discount).toFixed(0).replace('.', ',');
            var Jml_Harga = parseFloat(result[0].Jml_Harga).toFixed(0).replace('.', ',');


            $('#Id_2').val(result[0].Id);
            $('#Id_Penerimaan').val(result[0].Id_Penerimaan);
            $('#Kd_Produk').val(result[0].Kd_Produk);
            $('#Nama_Produk').val(result[0].Nama);
            $('#Qty').val(result[0].Qty);
            $('#Discount').val(formatRupiah(Discount, ''));
            $('#Harga_Beli').val(formatRupiah(Harga_Beli, ''));
            $('#Jml_Harga').val(formatRupiah(Jml_Harga, ''));
            $('#Catatan').val(result[0].Catatan);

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

$(document).on('click', '.btn-Hapus-1', function () {
    var array = [];
    var checkboxes = document.querySelectorAll('input[name="pilih-1[]"]:checked');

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
                url: 'Penerimaan_Sparepart/deleteData',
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

$(document).on('click', '.btn-Hapus-2', function () {
    var array = [];
    var checkboxes = document.querySelectorAll('input[name="pilih-2[]"]:checked');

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
                url: 'Penerimaan_Sparepart/deleteDetail',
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
                                getData2($('#Id_Penerimaan').val());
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
                                getData2($('#Id_Penerimaan').val());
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
// $(document).on('click', '.row-table', function () {
//     // console.log($(this).find('input[name="pilih[]"]'));
//     $(this).find('input[name="pilih[]"]')[0].checked ^= 1;

//     cekButton();
// });

$(document).on('click', '.pilih-1', function () {
    cekButton(1);
});
$(document).on('click', '.pilih-2', function () {
    cekButton(2);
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

$(document).on('click', '.detail', function () {
    var tabs = $(".tab-tab").data("materialtabs");
    tabs.openTab($("#detail"));
    $('#detail').removeClass('disabled');

    var Id = $(this).attr('dataID');
    $('#Id_Penerimaan').val(Id);
    $('#Id_Pene').val(Id);
    getData2(Id);
});

$(document).on('focusout', '#No_Terima', function () {
    $('.btn-simpan-1')[0].disabled = true;
    var Kode = $('#No_Terima').val();
    var url, Id = '';

    if (Kode == '' || Kode == undefined) {
        $('#invalid-kode').html('Data Tidak Boleh Kosong !!!');
        $('#No_Terima').parent().removeClass('valid');
        $('#No_Terima').parent().addClass('invalid');
    } else {
        if (method_1 == 'Add') {

        } else {
            Id = $('#Id').val();
        }
        $.ajax({
            url: 'Penerimaan_Sparepart/cekkode',
            type: "POST",
            data: { Kode: Kode, Id: Id },
            dataType: "JSON",
            success: function (result) {
                if (result.Status == true) {
                    $('#invalid-kode').html(result.Msg);
                    $('#No_Terima').parent().removeClass('valid');
                    $('#No_Terima').parent().addClass('invalid');
                } else {
                    $('#invalid-kode').html('Data Tidak Boleh Kosong');
                    $('#No_Terima').parent().removeClass('invalid');
                    $('#No_Terima').parent().addClass('valid');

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

function hitung() {
    var Qty = ($('#Qty').val()) == '' ? 0 : $('#Qty').val();
    var Discount = ($('#Discount').val()) == '' ? 0 : ($('#Discount').val()).replace('.', '');
    var Harga = ($('#Harga_Beli').val()) == '' ? 0 : ($('#Harga_Beli').val()).replace('.', '');

    var Total_Harga = (Harga * Qty) - Discount;
    $('#Jml_Harga').val(formatRupiah(Total_Harga.toString(), ''));
}

$(document).on('focusout', '#Harga_Beli', function () {
    hitung();
});

$(document).on('focusout', '#Qty', function () {
    hitung();
});


function draw_data(result) {
    for (i = 0; i < result.length; i++) {

        var Id = result[i].Id;
        var No_Terima = result[i].No_Terima;
        var Id_Supplier = result[i].Id_Supplier;
        var Nama = result[i].Nama;
        var Tgl_Terima = result[i].Tgl_Terima;
        var Keterangan = result[i].Keterangan;

        var output = '<tr class="row-table">';
        output += '<td class="text-center"><input type="checkbox" data-role="checkbox" class="pilih-1" name="pilih-1[]" value="' + Id + '"></td>';
        output += '<td>' + No_Terima + '</td>';
        output += '<td>' + Tgl_Terima + '</td>';
        output += '<td>' + Nama + '</td>';
        output += '<td>' + Keterangan + '</td>';
        output += '<td><a href="#tab-2" class="button detail" dataID="' + Id + '">Detail</a></td>';
        output += '</tr>';

        $('#body-table-1').append(output);
    }

    $('#table-1').dataTable();
}

function draw_Detail(result) {
    var no = 1;
    for (i = 0; i < result.length; i++) {

        var Id = result[i].Id;
        var Id_Penerimaan = result[i].Id_Penerimaan;
        var Kd_Produk = result[i].Kd_Produk;
        var Barcode = result[i].Barcode;
        var Nama = result[i].Nama;
        var Qty = result[i].Qty;
        var Catatan = result[i].Catatan;

        var Harga_Beli = parseFloat(result[i].Harga_Beli).toFixed(0).replace('.', ',');
        var Discount = parseFloat(result[i].Discount).toFixed(0).replace('.', ',');
        var Jml_Harga = parseFloat(result[i].Jml_Harga).toFixed(0).replace('.', ',');

        var output = '<tr class="row-table">';
        output += '<td class="text-center"><input type="checkbox" data-role="checkbox" class="pilih-2" name="pilih-2[]" value="' + Id + '"></td>';
        output += '<td>' + no++ + '</td>';
        output += '<td>' + Barcode + '</td>';
        output += '<td>' + Kd_Produk + '</td>';
        output += '<td>' + Nama + '</td>';
        output += '<td>' + Qty + '</td>';
        output += '<td>' + formatRupiah(Harga_Beli, 'Rp. ') + '</td>';
        output += '<td>' + formatRupiah(Discount, 'Rp. ') + '</td>';
        output += '<td>' + formatRupiah(Jml_Harga, 'Rp. ') + '</td>';
        output += '<td>' + Catatan + '</td>';
        output += '</tr>';

        $('#body-table-2').append(output);
    }

    $('#table-2').dataTable();
}

$(document).on('click', '#Reset-Time', function () {
    var Jam = $('#Time').data('timepicker');

    Jam.val('0:0');
});


$(document).on('click', '.btn-Import-Rinc', function () {
    $('#modal-import-rinc').modal('show');
});

// Ajax Import
$('#form-import-rinc').submit(function (e) {
    e.preventDefault();
    // var formData = $(this).serialize();
    var Data = document.querySelector("#form-import-rinc"); //For Upload File

    var url = 'Penerimaan_Sparepart/ImportData';

    $('.btn-import-rinc')[0].disabled = true;
    $.ajax({
        url: url,
        type: "POST",
        dataType: "JSON",
        data: new FormData(Data),
        processData: false,
        contentType: false,
        cache: false,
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
                    $('#modal-import-rinc').modal('hide');
                    getData2($('#Id_Penerimaan').val());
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
            $('.btn-import-rinc')[0].disabled = false;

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