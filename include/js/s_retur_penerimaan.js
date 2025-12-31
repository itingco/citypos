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
        }
    });
    $('#modal-2').modal({
        onHidden: function () {
            method_2 = "";
            $('#form-2').trigger('reset');
        }
    });

    $('#table-1').dataTable();
    $('#table-2').dataTable();
    $('#table-3').dataTable();
    getData();

    // Close Modal 2
    $(document).on('click', '.modal-close-2', function () {
        $('#modal-2').modal('hide');
    })

    // Ajax Add dan Edit
    $('#form-1').submit(function (e) {
        e.preventDefault();
        var formData = $(this).serialize();
        var url;

        if (method_1 == 'Add') {
            url = 'Retur_Penerimaan/saveData';
        } else {
            url = 'Retur_Penerimaan/editData';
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
                        icon: 'success',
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
                        icon: 'error',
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
                    icon: 'error',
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
            url = 'Retur_Penerimaan/saveDetail';
        } else {
            url = 'Retur_Penerimaan/editDetail';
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
                        icon: 'success',
                        width: 400,
                        title: result.Msg,
                        showConfirmButton: false,
                        timer: 1000
                    });
                    var delay = 100;
                    setTimeout(function () {
                        $('#modal-2').modal('hide');
                        getData2($('#Id_Retur').val());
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
                $('.btn-simpan-2')[0].disabled = false;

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
    $('#body-table-1').html('<tr class="animated fadeIn"><td colspan="7" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>');
    cekButton(1);

    $.ajax({
        url: 'Retur_Penerimaan/getData',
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
                icon: 'error',
                title: 'Tidak Diketahui, Hubungin Admin !!!',
                showConfirmButton: false,
                timer: 1000
            });
        }
    });
}

function getData2(Id) {
    $('#body-table-2').html('<tr class="animated fadeIn"><td colspan="7" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>');
    cekButton(2);

    $.ajax({
        url: 'Retur_Penerimaan/getDetail/',
        type: "POST",
        data: { No_Retur: Id },
        dataType: "JSON",
        success: function (result) {
            $('#table-2').DataTable().destroy(); //Id Tabel
            $('#body-table-2').html(''); //Id Tabel Body
            draw_Detail(result);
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

$(document).on('click', '.btn-Tambah-1', function () {
    method_1 = 'Add';
    $('#modal-1').modal('show');

    $.ajax({
        url: 'Retur_Penerimaan/GenerateNumber',
        type: "POST",
        dataType: "JSON",
        success: function (result) {
            $('#No_Retur').val(result);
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
$(document).on('click', '.btn-Tambah-2', function () {
    method_2 = 'Add';
    $('#modal-2').modal('show');
});

$(document).on('click', '.btn-Edit-1', function () {
    method_1 = 'Edit';
    var Id = $('input[name="pilih-1[]"]:checked').val();
    $('#modal-1').modal('show');

    $.ajax({
        url: 'Retur_Penerimaan/getEdit/',
        data: { No_Retur: Id },
        type: "POST",
        dataType: "JSON",
        success: function (result) {
            $('#Id').val(result[0].Id);
            $('#No_Retur').val(result[0].No_Retur);
            ($('#Tgl_Retur').data('calendarpicker')).val(result[0].Tgl_Retur);
            $('#Keterangan').val(result[0].Keterangan);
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

$(document).on('click', '.btn-Edit-2', function () {
    method_2 = 'Edit';
    var Id = $('input[name="pilih-2[]"]:checked').val();
    $('#modal-2').modal('show');

    $.ajax({
        url: 'Retur_Penerimaan/getEditDetail/',
        data: { Id: Id },
        type: "POST",
        dataType: "JSON",
        success: function (result) {
            $('#Id_2').val(result[0].Id);
            $('#Id_Retur').val(result[0].No_Retur);
            $('#No_Ref').val(result[0].No_Ref);
            $('#Kd_Produk').val(result[0].Kd_Produk);
            $('#Nama_Produk').val(result[0].Nama_Produk);
            $('#Qty').val(result[0].Qty);
            $('#Catatan').val(result[0].Keterangan);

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
                url: 'Retur_Penerimaan/deleteData',
                data: { array: array },
                type: "POST",
                dataType: "JSON",
                success: function (result) {
                    if (result.Status == true) {
                        Swal.fire({
                            position: 'top-end',
                            icon: 'success',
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
                            icon: 'error',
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
                        icon: 'error',
                        title: 'Tidak Diketahui, Hubungin Admin !!!',
                        showConfirmButton: false,
                        timer: 1000
                    });
                }
            });
        } else {
            Swal.fire({
                position: 'top-end',
                icon: 'info',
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
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.value) {
            $.ajax({
                url: 'Retur_Penerimaan/deleteDetail',
                data: { array: array },
                type: "POST",
                dataType: "JSON",
                success: function (result) {
                    if (result.Status == true) {
                        Swal.fire({
                            position: 'top-end',
                            icon: 'success',
                            title: result.Msg,
                            showConfirmButton: false,
                            timer: 1000
                        }).then((result) => {
                            if (result.dismiss === Swal.DismissReason.timer) {
                                getData2($('#Id_Retur').val());
                            }
                        })
                    } else {
                        Swal.fire({
                            position: 'top-end',
                            icon: 'error',
                            title: result.Msg,
                            showConfirmButton: false,
                            timer: 1000
                        }).then((result) => {
                            if (result.dismiss === Swal.DismissReason.timer) {
                                getData2($('#Id_Retur').val());
                            }
                        })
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
        } else {
            Swal.fire({
                position: 'top-end',
                icon: 'info',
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
    var No_Ref = $(this).attr('dataRef');

    $('#Kd_Produk').val(Kd_Produk);
    $('#Nama_Produk').val(Nama);
    $('#No_Ref').val(No_Ref);
    dialog.close();
});

$(document).on('click', '.detail', function () {
    var tabs = $(".tab-tab").data("materialtabs");
    tabs.openTab($("#detail"));
    $('#detail').removeClass('disabled');

    var Id = $(this).attr('dataID');
    $('#Id_Retur').val(Id);
    getData2(Id);
});

$(document).on('change', '#No_Terima', function () {
    var No = $(this).val();

    if (No != '') {
        $('#body-table-3').html('<tr class="animated fadeIn"><td colspan="5" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>');

        $.ajax({
            url: 'Retur_Penerimaan/getProdukPenerimaan',
            data: { No: No },
            type: "POST",
            dataType: "JSON",
            success: function (result) {
                $('#table-3').DataTable().destroy(); //Id Tabel
                $('#body-table-3').html(''); //Id Tabel Body
                draw_prod(result);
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
});

$(document).on('focusout', '#No_Retur', function () {
    $('.btn-simpan-1')[0].disabled = true;
    var No_Retur = $('#No_Retur').val();
    var Id = $('#Id').val();
    var url;

    if (No_Retur == '' || No_Retur == undefined) {

    } else {
        // if (method_1 == 'Add') {
        //     url = 'Retur_Penerimaan/cekKode/' + Kode;
        // } else {
        //     url = 'Retur_Penerimaan/cekKode/' + Kode + '/' + Id;
        // }
        $.ajax({
            url: 'Retur_Penerimaan/cekKode',
            type: "POST",
            data: { No_Retur: No_Retur, Id: Id },
            dataType: "JSON",
            success: function (result) {
                if (result.Status == true) {
                    $('#invalid-kode').html(result.Msg);
                    $('#No_Retur').parent().removeClass('valid');
                    $('#No_Retur').parent().addClass('invalid');
                } else {
                    $('#invalid-kode').html('Data Tidak Boleh Kosong');
                    $('#No_Retur').parent().removeClass('invalid');
                    $('#No_Retur').parent().addClass('valid');

                    $('.btn-simpan-1')[0].disabled = false;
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
});

function draw_data(result) {
    for (i = 0; i < result.length; i++) {

        var No_Retur = result[i].No_Retur;
        var Tgl_Retur = result[i].Tgl_Retur;
        var Keterangan = result[i].Keterangan;


        var output = '<tr class="row-table">';
        output += '<td class="text-center"><input type="checkbox" data-role="checkbox" class="pilih-1" name="pilih-1[]" value="' + No_Retur + '"></td>';
        output += '<td>' + No_Retur + '</td>';
        output += '<td>' + Tgl_Retur + '</td>';
        output += '<td>' + Keterangan + '</td>';
        output += '<td><a href="#tab-2" class="button detail" dataID="' + No_Retur + '">Detail</a></td>';
        output += '</tr>';

        $('#body-table-1').append(output);
    }

    $('#table-1').dataTable();
}

function draw_Detail(result) {
    var no = 1;
    for (i = 0; i < result.length; i++) {

        var Id = result[i].Id;
        var No_Retur = result[i].No_Retur;
        var Kd_Produk = result[i].Kd_Produk;
        var Nama_Produk = result[i].Nama_Produk;
        var Qty = result[i].Qty;
        var Keterangan = result[i].Keterangan;

        var output = '<tr class="row-table">';
        output += '<td class="text-center"><input type="checkbox" data-role="checkbox" class="pilih-2" name="pilih-2[]" value="' + Id + '"></td>';
        output += '<td>' + no++ + '</td>';
        output += '<td>' + Kd_Produk + '</td>';
        output += '<td>' + Nama_Produk + '</td>';
        output += '<td>' + Qty + '</td>';
        output += '<td>' + Keterangan + '</td>';
        output += '</tr>';

        $('#body-table-2').append(output);
    }

    $('#table-2').dataTable();
}

function draw_prod(result) {
    var Nomor = 1;
    for (i = 0; i < result.length; i++) {

        var No_Terima = result[i].No_Terima;
        var Kd_Produk = result[i].Kd_Produk;
        var Nama_Produk = result[i].Nama_Produk;


        var output = '<tr class="row-table">';
        output += '<td class="text-center">' + Nomor++ + '</td>';
        output += '<td>' + No_Terima + '</td>';
        output += '<td>' + Kd_Produk + '</td>';
        output += '<td>' + Nama_Produk + '</td>';
        // output += '<td><a href="#" class="button primary pilih-produk" dataID="' + Kd_Produk + '" dataNama="' + Nama_Produk + '" dataRef="' + No_Terima + '">Pilih</a></td>';
		output += `<td><a href="#" class="button primary pilih-produk" dataID="${Kd_Produk}" dataNama="${Nama_Produk.replace('"', '')}" dataRef="${No_Terima}">Pilih</a></td>`;
        output += '</tr>';

        $('#body-table-3').append(output);
    }

    $('#table-3').dataTable();
}
