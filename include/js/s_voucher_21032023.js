var method_1 = "";
var method_2 = "";
var modalparrent = "";
var btnCari = [{
    html: "<span class='cariProduk'>cari</span>",
    cls: "cariProduk"
}];

$(document).ready(function() {

    $('#table-1').dataTable();
    $('#table-2').dataTable();
    $('#table-3').dataTable();
    getData();

    // Ajax Add dan Edit
    $('#form-1').submit(function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        var url;

        if (method_1 == 'Add') {
            url = 'Voucher/saveData';
        } else {
            url = 'Voucher/editData';
        }

        $('.btn-simpan-1')[0].disabled = true;
        $.ajax({
            url: url,
            type: "POST",
            dataType: "JSON",
            data: formData,
            success: function(result) {
                if (result.Status == true) {
                    alertSuccess(result.Msg);

                    var delay = 100;
                    setTimeout(function() {
                        $('#modal-1').modal('hide');
                        getData();
                    }, delay);
                } else {
                    alertFailed(result.Msg);
                }

                $('.btn-simpan-1')[0].disabled = false;
            },
            error: function(jqXHR, textStatus, errorThrown) {
                $('.btn-simpan-1')[0].disabled = false;
                alertFailed('Tidak Diketahui, Hubungin Admin !!!');
            }
        });
    });
    // Akhir Ajax

    // Ajax Add dan Edit
    $('#form-2').submit(function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        var url;

        if (method_2 == 'Add') {
            url = 'Bonus_Item/saveDetail';
        } else {
            url = 'Bonus_Item/editDetail';
        }

        $('.btn-simpan-2')[0].disabled = true;
        $.ajax({
            url: url,
            type: "POST",
            dataType: "JSON",
            data: formData,
            success: function(result) {
                if (result.Status == true) {
                    alertSuccess(result.Msg);
                    var delay = 100;
                    setTimeout(function() {
                        $('#modal-2').modal('hide');
                        getData2($('#Id_Parrent').val());
                    }, delay);
                } else {
                    alertFailed(result.Msg);
                }

                $('.btn-simpan-2')[0].disabled = false;

            },
            error: function(jqXHR, textStatus, errorThrown) {
                $('.btn-simpan-2')[0].disabled = false;

                alertFailed('Tidak Diketahui, Hubungin Admin !!!');
            }
        });
    });
    // Akhir Ajax
})

function getData() {
    $('#body-table-1').html('<tr class="animated fadeIn"><td colspan="7" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>');
    cekButton(1);

    $.ajax({
        url: 'Voucher/getData',
        type: "POST",
        dataType: "JSON",
        success: function(result) {
            $('#table-1').DataTable().destroy(); //Id Tabel
            $('#body-table-1').html(''); //Id Tabel Body
            draw_data(result);
        },
        error: function(jqXHR, textStatus, errorThrown) {
            alertFailed('Tidak Diketahui, Hubungin Admin !!!');
        }
    });
}

function getData2(Id) {
    $('#body-table-2').html('<tr class="animated fadeIn"><td colspan="7" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>');
    cekButton(2);

    $.ajax({
        url: 'Bonus_Item/getDetail/',
        type: "POST",
        data: { Id: Id },
        dataType: "JSON",
        success: function(result) {
            $('#table-2').DataTable().destroy(); //Id Tabel
            $('#body-table-2').html(''); //Id Tabel Body
            draw_Detail(result);
        },
        error: function(jqXHR, textStatus, errorThrown) {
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

$(document).on('click', '.btn-Tambah-1', function() {
    modalparrent = "1";
    method_1 = 'Add';
    $('#modal-1').modal('show');
});
$(document).on('click', '.btn-Tambah-2', function() {
    modalparrent = "2";
    method_2 = 'Add';
    $('#modal-2').modal('show');
});

$(document).on('click', '.btn-Edit-1', function() {
    modalparrent = "1";
    method_1 = 'Edit';
    var Id = $('input[name="pilih-1[]"]:checked').val();
    $('#modal-1').modal('show');

    $.ajax({
        url: 'Voucher/getEditData/',
        type: "POST",
        data: { Id: Id },
        dataType: "JSON",
        success: function(result) {
            var nominal = parseFloat(result[0].nominal).toFixed(0).replace('.', ',');
            // var tgl_berlaku = (result[0].Tgl_Berlaku).split('');
            // var tgl_expired = (result[0].Tgl_Exired).split('');

            $('#Id').val(result[0].id);
            $('#no_voucher').val(result[0].no_voucher);
            $('#sumber').val(result[0].Sumber);
            ($('#tgl_berlaku').data('calendarpicker')).val(result[0].Tgl_Berlaku);
            ($('#tgl_expired').data('calendarpicker')).val(result[0].Tgl_Expired);
            const select = Metro.getPlugin('#jenis_nominal', 'select');
            select.val([result[0].jenis_nominal])
            $('#nominal').val(formatRupiah(nominal, ''));


        },
        error: function(jqXHR, textStatus, errorThrown) {
            alertFailed('Tidak Diketahui, Hubungin Admin !!!');
        }
    });
});

$(document).on('click', '.btn-Edit-2', function() {
    modalparrent = "2";
    method_2 = 'Edit';
    var Id = $('input[name="pilih-2[]"]:checked').val();
    $('#modal-2').modal('show');

    $.ajax({
        url: 'Bonus_Item/getEditDetail/',
        type: "POST",
        data: { Id: Id },
        dataType: "JSON",
        success: function(result) {
            $('#Id_2').val(result[0].Id);
            $('#Id_Parrent').val(result[0].Id_Parrent);
            $('#Kode_Produk').val(result[0].Kd_Produk);
            $('#Nama_Produk').val(result[0].Nama_Produk);
            $('#Qty').val(result[0].Qty);

        },
        error: function(jqXHR, textStatus, errorThrown) {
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

$(document).on('click', '.btn-Hapus-1', function() {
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
                url: 'Voucher/deleteData',
                data: { array: array },
                type: "POST",
                dataType: "JSON",
                success: function(result) {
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
                error: function(jqXHR, textStatus, errorThrown) {
                    alertFailed('Tidak Diketahui, Hubungin Admin !!!');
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

$(document).on('click', '.btn-Hapus-2', function() {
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
                url: 'Bonus_Item/deleteDetail',
                data: { array: array },
                type: "POST",
                dataType: "JSON",
                success: function(result) {
                    if (result.Status == true) {
                        Swal.fire({
                            position: 'top-end',
                            icon: 'success',
                            title: result.Msg,
                            showConfirmButton: false,
                            timer: 1000
                        }).then((result) => {
                            if (result.dismiss === Swal.DismissReason.timer) {
                                getData2($('#Id_Parrent').val());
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
                                getData2($('#Id_Parrent').val());
                            }
                        })
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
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

$(document).on('click', '.pilih-1', function() {
    cekButton(1);
});
$(document).on('click', '.pilih-2', function() {
    cekButton(2);
});
$(document).on('click', '#open-1', function() {
    $('#detail').addClass('disabled');
});

$(document).on('click', '.cariProduk', function() {
    var dialog = $('.dialog').data('dialog');

    dialog.open();
});

$(document).on('click', '.pilih-produk', function() {
    var dialog = $('.dialog').data('dialog');
    var Kd_Produk = $(this).attr('dataID');
    var Nama = $(this).attr('dataNama');

    if (modalparrent == "1") {
        $('#Kd_Produk').val(Kd_Produk);
        $('#Nama').val(Nama);
    } else {
        $('#Kode_Produk').val(Kd_Produk);
        $('#Nama_Produk').val(Nama);
    }
    dialog.close();
});

$(document).on('click', '.detail', function() {
    var tabs = $(".tab-tab").data("materialtabs");
    tabs.openTab($("#detail"));
    $('#detail').removeClass('disabled');

    var Id = $(this).attr('dataID');
    $('#Id_Parrent').val(Id);
    getData2(Id);
});

$(document).on('focusout', '#Kd_Paket', function() {
    $('.btn-simpan-1')[0].disabled = true;
    var Kode = $('#Kd_Paket').val();
    var Id = $('#Id').val();

    var url;

    if (Kode == '' || Kode == undefined) {

    } else {
        // if (method_1 == 'Add') {
        //     url = 'Bonus_Item/cekKode/' + Kode;
        // } else {
        //     url = 'Bonus_Item/cekKode/' + Kode + '/' + Id;
        // }
        $.ajax({
            url: 'Bonus_Item/cekKode',
            type: "POST",
            data: { Kode: Kode, Id: Id },
            dataType: "JSON",
            success: function(result) {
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
            error: function(jqXHR, textStatus, errorThrown) {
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

        var Id = result[i].id;
        var no_voucher = result[i].no_voucher;
        var sumber = result[i].Sumber;
        var Status = (result[i].Status) == 1 ? "Aktif" : "Non-Aktif";
        var tgl_berlaku = result[i].Tgl_Berlaku;
        var tgl_expired = result[i].Tgl_Expired;
        const jenis_nominal = result[i].jenis_nominal;

        var nominal = parseFloat(result[i].nominal).toFixed(0).replace('.', ',');

        var output = '<tr class="row-table">';
        output += '<td class="text-center"><input type="checkbox" data-role="checkbox" class="pilih-1" name="pilih-1[]" value="' + Id + '"></td>';
        output += '<td>' + no_voucher + '</td>';
        output += `<td> ${jenis_nominal === 'value' ? formatRupiah(nominal, 'Rp. ') : nominal + '%'} </td>`;
        output += '<td>' + sumber + '</td>';
        output += '<td>' + tgl_berlaku + '</td>';
        output += '<td>' + tgl_expired + '</td>';
        output += '<td>' + Status + '</td>';
        // output += '<td><a href="#tab-2" class="button detail" dataID="' + Id + '">Detail</a></td>';
        output += '</tr>';

        $('#body-table-1').append(output);
    }

    $('#table-1').dataTable();
}

function draw_Detail(result) {
    var no = 1;
    for (i = 0; i < result.length; i++) {

        var Id = result[i].Id;
        var Kd_Produk = result[i].Kd_Produk;
        var Nama_Produk = result[i].Nama_Produk;
        var Qty = result[i].Qty;

        var output = '<tr class="row-table">';
        output += '<td class="text-center"><input type="checkbox" data-role="checkbox" class="pilih-2" name="pilih-2[]" value="' + Id + '"></td>';
        output += '<td>' + no++ + '</td>';
        output += '<td>' + Kd_Produk + '</td>';
        output += '<td>' + Nama_Produk + '</td>';
        output += '<td>' + Qty + '</td>';
        output += '</tr>';

        $('#body-table-2').append(output);
    }

    $('#table-2').dataTable();
}

function jenisOnChange(selected) {
    if (selected[0] === 'value') {
        $('#nominal').removeClass('uang-2').addClass('uang').val('')
    } else {
        $('#nominal').removeClass('uang').val('')
    }
}