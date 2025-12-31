var method_1 = "";
var method_2 = "";
var btnCari = [
    {
        html: "<span class='cariProduk'>Cari</span>",
        cls: "cariProduk"
    }
];

$(document).ready(function () {
    // $('.uang-deci').mask('000.000.000.000.000,00', { reverse: true });

    $('#modal-1').modal({
        onHidden: function () {
            method_1 = "";
            $('#form-1').trigger('reset');
            // ($('#Cara_Penyesuaian').data('select')).val('');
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
    $('#table-3').dataTable();
    getData();

    // Ajax Add dan Edit
    $('#form-1').submit(function (e) {
        e.preventDefault();
        var formData = $(this).serialize();
        var url;

        if (method_1 == 'Add') {
            url = 'Penyesuaian/saveData';
        } else {
            url = 'Penyesuaian/editData';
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
            url = 'Penyesuaian/saveDetail';
        } else {
            url = 'Penyesuaian/editDetail';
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
                        getData2($('#Id_Adjust').val());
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

// Action

// Draw 1
// Get Data
function getData() {
    $('#body-table-1').html('<tr class="animated fadeIn"><td colspan="7" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>');
    cekButton(1);

    $.ajax({
        url: 'Penyesuaian/getData',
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
// Draw Data
function draw_data(result) {
    for (i = 0; i < result.length; i++) {

        var No_Adjust = result[i].No_Adjust;
        var Tanggal = result[i].Tanggal;
        var Keterangan = result[i].Keterangan;

        var output = '<tr class="row-table">';
        output += '<td class="text-center"><input type="checkbox" data-role="checkbox" class="pilih-1" name="pilih-1[]" value="' + No_Adjust + '"></td>';
        output += '<td>' + No_Adjust + '</td>';
        output += '<td>' + Tanggal + '</td>';
        // output += '<td>' + Nama + '</td>';
        output += '<td>' + Keterangan + '</td>';
        output += '<td><a href="#tab-2" class="button detail" dataID="' + No_Adjust + '">Detail</a></td>';
        output += '</tr>';

        $('#body-table-1').append(output);
    }

    $('#table-1').dataTable();
}
// End Draw 1

// Drow 2
// Get Data 2
function getData2(Id) {
    $('#body-table-2').html('<tr class="animated fadeIn"><td colspan="6" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>');
    cekButton(2);

    $.ajax({
        url: 'Penyesuaian/getDetail/',
        type: "POST",
        data: { Id: Id },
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

function draw_Detail(result) {
    var no = 1;
    for (i = 0; i < result.length; i++) {

        var Id = result[i].Id;
        var No_Adjust = result[i].No_Adjust;
        var Kd_Produk = result[i].Kd_Produk;
        var Nama_Produk = result[i].Nama_Produk;
        var Qty = result[i].Qty;
        var Satuan = result[i].Satuan;
        var Catatan = result[i].Catatan;

        var output = '<tr class="row-table">';
        output += '<td class="text-center"><input type="checkbox" data-role="checkbox" class="pilih-2" name="pilih-2[]" value="' + Id + '"></td>';
        output += '<td>' + no++ + '</td>';
        output += '<td>' + No_Adjust + '</td>';
        output += '<td>' + Kd_Produk + '</td>';
        output += '<td>' + Nama_Produk + '</td>';
        output += '<td>' + Qty + '</td>';
        output += '<td>' + Satuan + '</td>';
        output += '<td>' + Catatan + '</td>';
        output += '</tr>';

        $('#body-table-2').append(output);
    }

    $('#table-2').dataTable();
}
// End Drow 2

// Detail
$(document).on('click', '.detail', function () {
    var tabs = $(".tab-tab").data("materialtabs");
    tabs.openTab($("#detail"));
    $('#detail').removeClass('disabled');

    var Id = $(this).attr('dataID');
    $('#Id_Adjust').val(Id);
    getData2(Id);
});

// Button CRUD
$(document).on('click', '.btn-Tambah-1', function () {
    method_1 = 'Add';
    $('#modal-1').modal('show');

    $.ajax({
        url: 'Penyesuaian/Generate',
        type: "POST",
        dataType: "JSON",
        success: function (result) {
            $('#No_Adjust').val(result);
        },
        error: function (jqXHR, textStatus, errorThrown) {
            Swal.fire({
                position: 'top-end',
                type: 'error',
                title: 'Fatal Error, Hubungin Admin !!!',
                showConfirmButton: false,
                timer: 1000
            });
        }
    });
});

$(document).on('click', '.btn-Tambah-2', function () {
    method_2 = 'Add';
    $('#modal-2').modal('show');
});

// Cari Produk
$(document).on('click', '.cariProduk', function () {
    var dialog = $('.dialog').data('dialog');

    dialog.open();
});

// Pilih Produk
$(document).on('click', '.pilih-Produk', function () {
    // console.log('pilih');
    var dialog = $('.dialog').data('dialog');

    var Kd_Produk = $(this).attr('dataID');
    var Nama_Produk = $(this).attr('dataNama');
    var Satuan = $(this).attr('dataSatuan');

    $('#Kd_Produk').val(Kd_Produk);
    $('#Nama_Produk').val(Nama_Produk);
    $('#Satuan').val(Satuan);
    dialog.close();
});

// Disable Tab 2
$(document).on('click', '#open-1', function () {
    $('#detail').addClass('disabled');
});

// CekButton
$(document).on('click', '.pilih-1', function () {
    cekButton(1);
});
$(document).on('click', '.pilih-2', function () {
    cekButton(2);
});

// Action Edit
$(document).on('click', '.btn-Edit-1', function () {
    method_1 = 'Edit';
    var Id = $('input[name="pilih-1[]"]:checked').val();
    $('#modal-1').modal('show');

    $.ajax({
        url: 'Penyesuaian/getEdit/',
        type: "POST",
        data: { Id: Id },
        dataType: "JSON",
        success: function (result) {
            $('#Id').val(result[0].No_Adjust);
            $('#No_Adjust').val(result[0].No_Adjust);
            ($('#Tgl_Adjust').data('calendarpicker')).val(result[0].Tanggal);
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

// Action Delete 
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
                url: 'Penyesuaian/deleteData',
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

// Action Edit Detail 
$(document).on('click', '.btn-Edit-2', function () {
    method_2 = 'Edit';
    var Id = $('input[name="pilih-2[]"]:checked').val();
    $('#modal-2').modal('show');

    $.ajax({
        url: 'Penyesuaian/getEditDetail/',
        type: "POST",
        data: { Id: Id },
        dataType: "JSON",
        success: function (result) {
            $('#Id_2').val(result[0].Id);
            $('#Id_Adjust').val(result[0].No_Adjust);
            $('#Kd_Produk').val(result[0].Kd_Produk);
            $('#Nama_Produk').val(result[0].Nama_Produk);
            $('#Qty').val(result[0].Qty);
            $('#Satuan').val(result[0].Satuan);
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

// Action Delete Detail 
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
                url: 'Penyesuaian/deleteDetail',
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
                                getData2($('#Id_Adjust').val());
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
                                getData2($('#Id_Adjust').val());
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