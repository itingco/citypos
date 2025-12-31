var method_1 = "";
var method_2 = "";
var No_Trans = "";
var btnCari = [
    {
        html: "<span class='cariProduk'>cari</span>",
        cls: "cariProduk"
    }
];

function cekBtn($no) {
    var array = [];
    var checkboxes = document.querySelectorAll('input[type=checkbox]:checked');

    for (var i = 0; i < checkboxes.length; i++) {
        array.push(checkboxes[i].value);
    }
    if (array.length == 1) {
        $('.btn-Edit-' + $no)[0].disabled = false;
        $('.btn-Batal-' + $no)[0].disabled = false;
    } else if (array.length > 1) {
        $('.btn-Edit-' + $no)[0].disabled = true;
        $('.btn-Batal-' + $no)[0].disabled = false;
    } else {
        $('.btn-Edit-' + $no)[0].disabled = true;
        $('.btn-Batal-' + $no)[0].disabled = true;
    }
}

$(document).ready(function () {
    // Active submit
    $(document).on('mouseover', '.btn-simpan-1', function () {
        $(this).attr('form', 'form-1');
    });

    $(document).on('mouseleave', '.btn-simpan-1', function () {
        $(this).removeAttr('form', 'form-1');
    });


    $('#modal-1').modal({
        onHidden: function () {
            method_1 = "";
            $('#form-1').trigger('reset');
            ($('#Id_Customer').data('select')).val('');
            ($('#Kd_Pembayaran').data('select')).val('');
            ($('#Id_Karyawan').data('select')).val('');
            ($('#Kode_Bank').data('select')).val('');
            $('#body-table-form').html('');

            $('#No_Transaksi').removeAttr('readonly');
            $('.rincian').removeClass('d-none');
            $('.Trans').removeClass('d-none');

        }
    });

    $('#modal-2').modal({
        onHidden: function () {
            method_2 = "";
            $('#form-2').trigger('reset');
            ($('#ListHarga')).html('');

        }
    });

    $(document).on('click', '.modal-close-2', function () {
        $('#modal-2').modal('hide');
    })

    $(document).on('change', '#Status', function () {
        getData();
    })

    $('#table-1').dataTable();
    $('#table-2').dataTable();
    $('#table-3').dataTable();
    getData();
    getDataStok();

    // Ajax Add dan Edit
    $('#form-1').submit(function (e) {
        e.preventDefault();
        var formData = $(this).serialize();
        var url;

        if (method_1 == 'Add') {
            url = 'Pos/saveData';
        } else if (method_1 == 'Edit') {
            url = 'Pos/editData';
        } else if (method_2 == 'Add') {
            url = 'Pos/saveDetail';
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
                        getDataStok();
                        if (method_2 = 'add') {
                            getData2(No_Trans);
                        }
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
            url = 'Pos/saveDetail';
        } else {
            url = 'Pos/editDetail';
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
                        getData2(No_Trans);
                        getDataStok();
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
    cekBtn(1);

    var Status = $('#Status').val();

    $.ajax({
        url: 'Pos/getData',
        data: { Status: Status },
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



function getDataStok() {
    $.ajax({
        url: 'Pos/getDataStok',
        type: "POST",
        dataType: "JSON",
        success: function (result) {
            $('#table-3').DataTable().destroy(); //Id Tabel
            $('#body-table-3').html(''); //Id Tabel Body
            draw_stok(result);
        },
        error: function (jqXHR, textStatus, errorThrown) {
            Swal.fire({
                position: 'top-end',
                type: 'error',
                title: 'Fatal Error getDataStok, Hubungin Admin !!!',
                showConfirmButton: false,
                timer: 1000
            });
        }
    });
}

function draw_stok(result) {
    var Number = 1;
    for (i = 0; i < result.length; i++) {

        var Kd_Produk = result[i].Kd_Produk;
        var Nama = result[i].Nama;
        var Sisa_Stok = (result[i].Sisa_Stok) == null ? 0 : result[i].Sisa_Stok;
        var Harga = result[i].Harga;
        var No_Order = result[i].No_Order;

        var array_H = Harga.split(";");
        var output_h = '';
        var no = 1;
        for (h = 0; h < array_H.length; h++) {
            output_h += '<p>Harga ' + no++ + ' : ' + formatRupiah(array_H[h], 'Rp. ') + '</p>';
        }

        var output = '<tr class="row-table">';
        output += '<td class="text-center">' + Number++ + '</td>';
        output += '<td>' + Kd_Produk + '</td>';
        output += '<td>' + Nama + '</td>';
        output += '<td>' + Sisa_Stok + '</td>';
        output += '<td><button class="button m-1" data-role="popover" data-popover-text="' + output_h + '" data-popover-trigger="focus" data-popover-hide="0">Cek Harga</button></td>';
        output += '<td><a href="#" class="button primary pilih-produk" dataID="' + Kd_Produk + '" dataNama="' + Nama + '" dataHarga="' + Harga + '" dataStok="' + Sisa_Stok + '">Pilih</a></td>';
        output += '</tr>';

        $('#body-table-3').append(output);
    }

    $('#table-3').dataTable();
}

function getData2(Id) {
    $('#body-table-2').html('<tr class="animated fadeIn"><td colspan="10" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>');
    cekBtn(2);

    $.ajax({
        url: 'Pos/getDetail/',
        data: { Id: Id },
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

$(document).on('click', '.btn-Print', function () {
    var array = [];
    var checkboxes = document.querySelectorAll('input[name="pilih-1[]"]:checked');

    for (var i = 0; i < checkboxes.length; i++) {
        array.push(checkboxes[i].value);
    }

    if (array.length == 1) {
        var dialog = $('.dialog-2').data('dialog');

        $.ajax({
            url: 'Pos/getDataCetak/',
            type: "POST",
            data: { No_Transaksi: array[0] },
            dataType: "JSON",
            success: function (result) {

                if (result[0]['Kd_Pembayaran'] == '4') {
                    $('.Jth').removeClass('d-none');
                    $('.Tanda').removeClass('d-none');
                } else if (result[0]['Kd_Pembayaran'] == '3' || result[0]['Kd_Pembayaran'] == '2') {
                    $('.Jth').addClass('d-none');
                    $('.Tanda').removeClass('d-none');
                } else {
                    $('.Jth').addClass('d-none');
                    $('.Tanda').addClass('d-none');
                }

                var Total = parseFloat(result[0]['Total']).toFixed(0).replace('.', ',');

                dialog.open();
                $('#input-1').val(result[0]['No_Transaksi']);
                $('#input-2').val(result[0]['Nama_Pembayaran']);
                $('#input-3').val(formatRupiah(Total, ''));
                ($('#input-4').data('calendarpicker')).val(result[0]['Tgl_Jthtempo']);
                $('#input-5').val(result[0]['Kode_Bank']);
                $('#input-6').val(result[0]['No_Ref']);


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

$(document).on('focusout', '.Bayar', function () {
    var Harga = ($('#input-3').val()).replace(/\./g, '');
    var Bayar = ($('.Bayar').val()).replace(/\./g, '');

    var Kembalian = Bayar - Harga;

    if (Kembalian < 0) {
        $('#Kembalian').val('- ' + formatRupiah(Kembalian.toString(), ''));
        $('.button.Tann').addClass('disabled');
    } else {
        $('#Kembalian').val(formatRupiah(Kembalian.toString(), ''));
        $('.button.Tann').removeClass('disabled');

    }
});

$(document).on('click', '.btn-Tambah-1', function () {
    method_1 = 'Add';
    $('#modal-1').modal('show');
});

$(document).on('click', '.btn-Tambah-2', function () {
    $('.Trans').addClass('d-none');

    method_2 = 'Add';
    $('#modal-1').modal('show');
});

$(document).on('click', '.btn-Edit-1', function () {
    $('.rincian').addClass('d-none');

    method_1 = 'Edit';
    var Id = $('input[name="pilih-1[]"]:checked').val();
    $('#modal-1').modal('show');

    $.ajax({
        url: 'Pos/getEdit/',
        type: "POST",
        data: { Id: Id },
        dataType: "JSON",
        success: function (result) {
            $('#No_Transaksi')[0].setAttribute('readonly', '');
            $('#No_Transaksi').val(result[0].No_Transaksi);
            ($('#Tgl_Transaksi').data('calendarpicker')).val(result[0].Tgl_Transaksi);
            ($('#Id_Customer').data('select')).val(result[0].Id_Customer);
            ($('#Kd_Pembayaran').data('select')).val(result[0].Kd_Pembayaran);
            ($('#Id_Karyawan').data('select')).val(result[0].Id_Karyawan);
            $('#No_Ref').val(result[0].No_Ref);
            ($('#Kode_Bank').data('select')).val(result[0].Kode_Bank);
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
        url: 'Pos/getEditDetail/',
        data: { Id: Id },
        type: "POST",
        dataType: "JSON",
        success: function (result) {
            var _Harga = parseFloat(result.Produk[0].Harga).toFixed(0).replace('.', ',');
            var Jumlah = parseFloat(result.Produk[0].Jumlah).toFixed(0).replace('.', ',');

            var Harga = result.Produk[0].Harga_Produk;
            var arrHarga = Harga.split(';');

            var output;
            for (i = 0; i < arrHarga.length; i++) {
                output += '<option value="' + arrHarga[i] + '">' + formatRupiah(arrHarga[i], 'Rp. ') + '</option>';
            }
            ($('#ListHarga')).append(output);

            var Ppn = parseFloat(result.Produk[0].Ppn).toFixed(0).replace('.', ',');
            var Tax_Service = parseFloat(result.Produk[0].Tax_Service).toFixed(0).replace('.', ',');
            var Stok = result.Stok[0].Sisa_Stok + result.Produk[0].Qty;

            $('#Id_2').val(result.Produk[0].Id);
            $('#Id_Transaksi').val(result.Produk[0].No_Transaksi);

            $('input[name="Kd_Produk"]').val(result.Produk[0].Kd_Produk);
            $('input[name="Nama"]').val(result.Produk[0].Nama);
            $('input[name="Qty"]').attr('dataMax', Stok);
            $('input[name="Qty"]').val(result.Produk[0].Qty);
            $('input[name="Satuan"]').val(result.Produk[0].Satuan);
            $('input[name="Discount"]').val(result.Produk[0].Discount);
            $('#ListHarga').val(_Harga);
            $('input[name="Jumlah"]').val(formatRupiah(Jumlah, ''));
            $('input[name="Ppn"]').val(formatRupiah(Ppn, ''));
            $('input[name="Tax_Service"]').val(formatRupiah(Tax_Service, ''));
            $('input[name="Catatan"]').val(result.Produk[0].Catatan);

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

$(document).on('focus', 'input[name="Jumlah"]', function () {
    var Qty = $('input[name="Qty"]').val()
    var Harga = $('#ListHarga').val()
    var Disc = $('input[name="Discount"]').val();
    var Ppn = ($('input[name="Ppn"]').val()).replace(/\./g, '');
    var Tax = ($('input[name="Tax_Service"]').val()).replace(/\./g, '');

    var Jml = (Qty * Harga);
    var discount = (Jml * Disc) / 100;
    var Jumlah = Jml - discount - Ppn - Tax;

    console.log(discount);
    $('input[name="Jumlah"]').val(formatRupiah(Jumlah.toString(), ''));
});

$(document).on('click', '.btn-Batal-1', function () {
    var array = [];
    var checkboxes = document.querySelectorAll('input[name="pilih-1[]"]:checked');

    for (var i = 0; i < checkboxes.length; i++) {
        array.push(checkboxes[i].value);
    }

    Swal.fire({
        title: 'Are You Sure?',
        text: 'Cancel This Transaction !!!',
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, Cancel It!'
    }).then((result) => {
        if (result.value) {
            $.ajax({
                url: 'Pos/cancelData',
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
                                getDataStok();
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
                                getDataStok();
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

$(document).on('click', '.btn-Batal-2', function () {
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
                url: 'Pos/deleteDetail',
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
                                getData2(No_Trans);
                                getDataStok();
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
                                getData2(No_Trans);
                                getDataStok();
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

$(document).on('input', '.Qty', function () {
    var value = $(this).val();
    var max = ($(this).attr('dataMax'));

    if ((value !== '') && (value.indexOf('.') === -1)) {
        $(this).val(Math.max(Math.min(value, max), 0));
    }
    console.log('input');
});

$(document).on('keyup', '#Barcode', function (event) {
    if (event.keyCode === 13) {
        event.preventDefault();

        var Kode = $(this).val();

        if (Kode != '') {
            console.log('hit');

            $.ajax({
                url: 'Pos/getDataBarcode',
                type: "POST",
                data: { Kode: Kode },
                dataType: "JSON",
                success: function (result) {
                    if (result.Status == true) {
                        if (result.Data[0]['Stock_Penerimaan'] > 0) {
                            $('#Barcode').val('');

                            $('#msg_feed').html('');
                            $('#Barcode').parent().removeClass('invalid');

                            var Harga = result.Data[0]['Harga'];

                            var arrHarga = Harga.split(';');

                            var output = '<tr>';
                            output += '<td><input type="text" class="" name="Kd_Produk[]" value="' + result.Data[0]['Kd_Produk'] + '" readonly></td>';
                            output += '<td><input type="text" class="" name="Nama_Produk[]" value="' + result.Data[0]['Nama'] + '" readonly></td>';
                            output += '<td><input type="text" class="Qty" name="Qty[]" value="1" onkeypress="return onlyNumber(event)" dataMax="' + result.Data[0]['Stock_Penerimaan'] + '"></td>';
                            output += '<td><input type="text" class="" name="Satuan[]" value=""></td>';
                            output += '<td><input type="text" class="" name="Discount[]" value="0" onkeypress="return onlyNumber(event)"></td>';
                            output += '<td>';
                            output += '<select class="Harga" name="Harga[]" data-role="select">';
                            for (i = 0; i < arrHarga.length; i++) {
                                output += '<option value="' + arrHarga[i] + '">' + formatRupiah(arrHarga[i], 'Rp. ') + '</option>';
                            }
                            output += '</select>';
                            output += '</td>';
                            output += '<td><input type="text" class="uang Jumlah" name="Jumlah[]" value="0"></td>';
                            output += '<td><textarea name="Catatan[]" rows="2" data-role="textarea"></textarea></td>';
                            output += '<td><a class="button alert outline btn-Hapus-from"><i class="mif-bin"></i></a></td>';
                            output += '</tr>';

                            $('#body-table-form').append(output);
                            $('.uang').mask('000.000.000.000.000', { reverse: true });
                        } else {
                            Swal.fire({
                                position: 'top-end',
                                type: 'info',
                                title: 'Stok Produk Habis ...',
                                showConfirmButton: false,
                                timer: 1000
                            });
                        }
                    } else {
                        $('#msg_feed').html(result.Msg);
                        $('#Barcode').parent().addClass('invalid');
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
    }
});

$(document).on('click', '.pilih-1', function () {
    cekBtn(1);
});
$(document).on('click', '.pilih-2', function () {
    cekBtn(2);
});
$(document).on('click', '#open-1', function () {
    $('#table-2').DataTable().destroy(); //Id Tabel
    $('#body-table-2').html(''); //Id Tabel Body
    $('#table-2').DataTable();

    $('#detail').addClass('disabled');
    No_Trans = "";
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

    var Harga = $(this).attr('dataHarga');
    var arrHarga = Harga.split(';');
    var dataStok = $(this).attr('dataStok');


    if (dataStok > 0) {
        if (method_1 != "") {
            var output = '<tr>';
            output += '<td><input type="text" class="" name="Kd_Produk[]" value="' + Kd_Produk + '" readonly></td>';
            output += '<td><input type="text" class="" name="Nama_Produk[]" value="' + Nama + '" readonly></td>';
            output += '<td><input type="text" class="Qty" name="Qty[]" value="1" onkeypress="return onlyNumber(event)" dataMax="' + dataStok + '"></td>';
            output += '<td><input type="text" class="" name="Satuan[]" value=""></td>';
            output += '<td><input type="text" class="" name="Discount[]" value="0" onkeypress="return onlyNumber(event)"></td>';
            output += '<td>';
            output += '<select class="Harga" name="Harga[]" data-role="select">';
            for (i = 0; i < arrHarga.length; i++) {
                output += '<option value="' + arrHarga[i] + '">' + formatRupiah(arrHarga[i], 'Rp. ') + '</option>';
            }
            output += '</select>';
            output += '</td>';
            output += '<td><input type="text" class="uang Jumlah" name="Jumlah[]" value="0"></td>';
            output += '<td><textarea name="Catatan[]" rows="2" data-role="textarea"></textarea></td>';
            output += '<td><a class="button alert outline btn-Hapus-from"><i class="mif-bin"></i></a></td>';
            output += '</tr>';

            $('#body-table-form').append(output);
            $('.uang').mask('000.000.000.000.000', { reverse: true });
        } if (method_2 != "") {
            $('input[name="Kd_Produk"]').val(Kd_Produk);
            $('input[name="Nama"]').val(Nama);
        }
    } else {
        Swal.fire({
            position: 'top-end',
            type: 'info',
            title: 'Stok Produk Habis ...',
            showConfirmButton: false,
            timer: 1000
        });
    }

    dialog.close()
});


$(document).on('click', '.btn-Hapus-from', function () {
    $(this).closest('tr').remove();
});

$(document).on('click', '.detail', function () {
    var tabs = $(".tab-tab").data("materialtabs");
    tabs.openTab($("#detail"));
    $('#detail').removeClass('disabled');

    var Id = $(this).attr('dataID');
    No_Trans = Id;
    $('#No_Transaksi').val(Id);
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
            url: 'Pos/cekkode',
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


function draw_data(result) {
    var Status = $('#Status').val();

    for (i = 0; i < result.length; i++) {

        var No_Transaksi = result[i].No_Transaksi;
        var Tgl_Transaksi = result[i].Tgl_Transaksi;
        var Nama_Customer = result[i].Nama_Customer;
        var Nama_Karyawan = result[i].Nama_Karyawan;
        var No_Order = result[i].No_Order;

        var output = '<tr class="row-table">';
        var Dis = Status == 1 ? '' : 'disabled';

        output += '<td class="text-center"><input type="checkbox" data-role="checkbox" class="pilih-1" name="pilih-1[]" value="' + No_Transaksi + '" ' + Dis + '></td>';
        output += '<td>' + No_Transaksi + '</td>';
        output += '<td>' + Tgl_Transaksi + '</td>';
        output += '<td>' + Nama_Customer + '</td>';
        output += '<td>' + Nama_Karyawan + '</td>';
        output += '<td>' + No_Order + '</td>';
        output += '<td><a href="#tab-2" class="button detail" dataID="' + No_Transaksi + '">Detail</a></td>';
        output += '</tr>';

        $('#body-table-1').append(output);
    }

    $('#table-1').dataTable();
}

function draw_Detail(result) {
    var no = 1;
    for (i = 0; i < result.length; i++) {

        var Id = result[i].Id;
        var No_Transaksi = result[i].No_Transaksi;
        var Kd_Produk = result[i].Kd_Produk;
        var Satuan = result[i].Satuan;
        var Nama = result[i].Nama;
        var Qty = result[i].Qty;
        var Catatan = result[i].Catatan;

        var Harga = parseFloat(result[i].Harga).toFixed(0).replace('.', ',');
        var Discount = parseFloat(result[i].Discount).toFixed(0).replace('.', ',');
        var Jumlah = parseFloat(result[i].Jumlah).toFixed(0).replace('.', ',');

        var output = '<tr class="row-table">';
        output += '<td class="text-center"><input type="checkbox" data-role="checkbox" class="pilih-2" name="pilih-2[]" value="' + Id + '"></td>';
        output += '<td>' + no++ + '</td>';
        output += '<td>' + Kd_Produk + '</td>';
        output += '<td>' + Nama + '</td>';
        output += '<td>' + Qty + '</td>';
        output += '<td>' + Satuan + '</td>';
        output += '<td>' + formatRupiah(Harga, 'Rp. ') + '</td>';
        output += '<td>' + Discount + ' %</td>';
        output += '<td>' + formatRupiah(Jumlah, 'Rp. ') + '</td>';
        output += '</tr>';

        $('#body-table-2').append(output);
    }

    $('#table-2').dataTable();
}


$(document).on('focus', '.Jumlah', function () {
    var Qty = $(this).closest('tr').find('input[name="Qty[]"]').val();
    var Discount = $(this).closest('tr').find('input[name="Discount[]"]').val();
    var Harga = $(this).closest('tr').find('select[name="Harga[]"]').val();

    var Jumlah;

    if (Discount != 0 && Discount != '') {
        Jumlah = Harga * Qty;
        Dis = (Jumlah * Discount) / 100;
        Total = Jumlah - Dis;
        S_total = Math.ceil(Total);

        console.log(S_total);
        $(this).closest('tr').find('input[name="Jumlah[]"]').val(formatRupiah(S_total.toString(), ''));
    } else {
        Total = Harga * Qty;

        $(this).closest('tr').find('input[name="Jumlah[]"]').val(formatRupiah(Total.toString(), ''));
    }
});


$(document).on('click', '#Cetak-1', function () {
    $('#form-cetak').attr('action', 'Pos/struk1');
    $('#form-cetak').submit();
});

$(document).on('click', '#Cetak-2', function () {
    $('#form-cetak').attr('action', 'Pos/struk2');
    $('#form-cetak').submit();
});

$(document).on('click', '#Cetak-3', function () {
    $('#form-cetak').attr('action', 'Pos/struk3');
    $('#form-cetak').submit();
});