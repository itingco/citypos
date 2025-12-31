var method_1 = "";
var method_2 = "";
var btnCari = [
    {
        html: "<span class='cariPenerimaan'>Cari</span>",
        cls: "cariPenerimaan"
    }
];

$(document).ready(function () {
    $('.uang-deci').mask('000.000.000.000.000,00', { reverse: true });

    $('#modal-1').modal({
        onHidden: function () {
            method_1 = "";
            $('#form-1').trigger('reset');
            ($('#Cara_Pelunasan').data('select')).val('');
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
            url = 'Pelunasan/saveData';
        } else {
            url = 'Pelunasan/editData';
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
            url = 'Pelunasan/saveDetail';
        } else {
            url = 'Pelunasan/editDetail';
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
                        getData2($('#Id_Pelunasan').val());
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
        url: 'Pelunasan/getData',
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
    $('#body-table-2').html('<tr class="animated fadeIn"><td colspan="10" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>');
    cekButton(2);

    $.ajax({
        url: 'Pelunasan/getDetail/' + Id,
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
        url: 'Pelunasan/GenerateNumber',
        type: "POST",
        dataType: "JSON",
        success: function (result) {
            $('#No_Lunas').val(result);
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

// $(document).on('focusout', '#Nilai_Lunas', function () {
//     var Nilai_Awal = $(this).attr('dataNilai');
//     var Nilai = ($(this).val()).replace(/\./g, '');;
//     var No_Terima = $('#No_Terima').val()

//     $.ajax({
//         url: 'Pelunasan/CekSisaPiutang/',
//         type: "POST",
//         data: { Nilai: Nilai, No_Terima: No_Terima },
//         dataType: "JSON",
//         success: function (result) {
//             if (method_2 != '') {
//                 var Utang = (result.Utang).replace('.', ',');
//                 var Bayar = result.Bayar;

//                 var Sisa = (Utang.replace('.', ',') - Bayar.replace('.', ',')) + Nilai_Awal;
//                 console.log(Utang);
//             }
//         },
//         error: function (jqXHR, textStatus, errorThrown) {
//             Swal.fire({
//                 position: 'top-end',
//                 icon: 'error',
//                 title: 'Fatal Error, Hubungin Admin !!!',
//                 showConfirmButton: false,
//                 timer: 1000
//             });
//         }
//     });
// });

$(document).on('click', '.btn-Edit-1', function () {
    method_1 = 'Edit';
    var Id = $('input[name="pilih-1[]"]:checked').val();
    $('#modal-1').modal('show');

    $.ajax({
        url: 'Pelunasan/getEdit/' + Id,
        type: "POST",
        dataType: "JSON",
        success: function (result) {

            $('#Id').val(result[0].Id);
            $('#No_Lunas').val(result[0].No_Lunas);
            ($('#Tgl_Lunas').data('calendarpicker')).val(result[0].Tgl_Lunas);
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
        url: 'Pelunasan/getEditDetail/' + Id,
        type: "POST",
        dataType: "JSON",
        success: function (result) {
            var Nilai_Lunas = parseFloat(result[0].Nilai_Lunas).toFixed(2).replace('.', ',');


            $('#Id_2').val(result[0].Id);
            $('#Id_Pelunasan').val(result[0].Id_Pelunasan);
            $('#No_Terima').val(result[0].No_Terima);
            ($('#Cara_Pelunasan').data('select')).val(result[0].Cara_Pelunasan);
            ($('#Kode_Bank').data('select')).val(result[0].Kode_Bank);
            $('#Nilai_Lunas').val(formatRupiah(Nilai_Lunas, ''));
            $('#No_Ref').val(result[0].No_Ref);
            $('#Catatan').val(result[0].Catatan);
            $('#Nilai_Lunas').attr('dataNilai', Nilai_Lunas);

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
                url: 'Pelunasan/deleteData',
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
                url: 'Pelunasan/deleteDetail',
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
                                getData2($('#Id_Pelunasan').val());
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
                                getData2($('#Id_Pelunasan').val());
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

$(document).on('click', '.cariPenerimaan', function () {
    var dialog = $('.dialog').data('dialog');

    dialog.open();
});

$(document).on('click', '.pilih-penerimaan', function () {
    // console.log('pilih');
    var dialog = $('.dialog').data('dialog');

    var No_Terima = $(this).attr('dataID');
    var Nilai = $(this).attr('dataNilai');

    Nilai_Max = (Nilai.replace(/\./g, '')) <= 0 ? 0 : Nilai.replace(/\./g, '');

    $('#No_Terima').val(No_Terima);
    $('#Nilai_Lunas').val(formatRupiah(Nilai_Max.toString(), ''));
    $('#Nilai_Lunas').attr('dataMax', Nilai_Max);
    dialog.close();
});

$(document).on('click', '.detail', function () {
    var tabs = $(".tab-tab").data("materialtabs");
    tabs.openTab($("#detail"));
    $('#detail').removeClass('disabled');

    var Id = $(this).attr('dataID');
    $('#Id_Pelunasan').val(Id);
    getData2(Id);
});

$(document).on('focusout', '#No_Lunas', function () {
    $('.btn-simpan-1')[0].disabled = true;
    var Kode = $('#No_Lunas').val();
    var url, Id = '';

    if (Kode == '' || Kode == undefined) {
        $('#invalid-kode').html('Data Tidak Boleh Kosong !!!');
        $('#No_Lunas').parent().removeClass('valid');
        $('#No_Lunas').parent().addClass('invalid');
    } else {
        if (method_1 == 'Add') {

        } else {
            Id = $('#Id').val();
        }
        $.ajax({
            url: 'Pelunasan/cekkode',
            type: "POST",
            data: { Kode: Kode, Id: Id },
            dataType: "JSON",
            success: function (result) {
                if (result.Status == true) {
                    $('#invalid-kode').html(result.Msg);
                    $('#No_Lunas').parent().removeClass('valid');
                    $('#No_Lunas').parent().addClass('invalid');
                } else {
                    $('#invalid-kode').html('Data Tidak Boleh Kosong');
                    $('#No_Lunas').parent().removeClass('invalid');
                    $('#No_Lunas').parent().addClass('valid');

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
        var No_Lunas = result[i].No_Lunas;
        var Tgl_Lunas = result[i].Tgl_Lunas;
        var Keterangan = result[i].Keterangan;

        var output = '<tr class="row-table">';
        output += '<td class="text-center"><input type="checkbox" data-role="checkbox" class="pilih-1" name="pilih-1[]" value="' + Id + '"></td>';
        output += '<td>' + No_Lunas + '</td>';
        output += '<td>' + Tgl_Lunas + '</td>';
        // output += '<td>' + Nama + '</td>';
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
        var Id_Pelunasan = result[i].Id_Pelunasan;
        var No_Terima = result[i].No_Terima;
        var Nama_Pembayaran = result[i].Nama_Pembayaran;
        var Kode_Bank = result[i].Kode_Bank;
        var No_Ref = result[i].No_Ref;
        var Catatan = result[i].Catatan;

        var Nilai_Lunas = parseFloat(result[i].Nilai_Lunas).toFixed(2).replace('.', ',');

        var output = '<tr class="row-table">';
        output += '<td class="text-center"><input type="checkbox" data-role="checkbox" class="pilih-2" name="pilih-2[]" value="' + Id + '"></td>';
        output += '<td>' + no++ + '</td>';
        output += '<td>' + No_Terima + '</td>';
        output += '<td>' + Nama_Pembayaran + '</td>';
        output += '<td>' + Kode_Bank + '</td>';
        output += '<td>' + No_Ref + '</td>';
        output += '<td>' + formatRupiah(Nilai_Lunas, 'Rp. ') + '</td>';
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

$(document).on('input', '.Limit-Input', function () {
    var value = $(this).val();
    var max = ($(this).attr('dataMax'));
    var val = value.replace(/\./g, '');

    if ((val !== '') && (val.indexOf('.') === -1)) {
        Angka = Math.max(Math.min(val, max), 0);
        $(this).val(formatRupiah(Angka.toString(), ''));
    }
});