var method_1 = "";
var method_2 = "";
var btnCari = [
    {
        html: "<span class='cariProduk'>cari</span>",
        cls: "cariProduk"
    }
];
var btnBayarPas = [
    {
        html: "<span class='bayarPass'>Bayar Pass</span>",
        cls: "bayarPass"
    }
];

// Open Dialog Data Produk
$(document).on('click', '.cariProduk', function () {
    var dialog = $('.dialog').data('dialog');
    dialog.open();
});

$(document).ready(function () {
    // Select 2
    $('.select-2').select2();

    // Active submit
    $(document).on('mouseover', '.btn-save', function () {
        $(this).attr('form', 'form');
    });

    $(document).on('mouseleave', '.btn-save', function () {
        $(this).removeAttr('form', 'form');
    });


    $('#table-3').dataTable();
    getDataStok();


    // Ajax Add dan Edit
    $('#form').submit(function (e) {
        e.preventDefault();
        var formData = $(this).serialize();
        var url;

        if (method_1 == 'Add') {
            url = 'Order/saveData';
        }

        $('.btn-save')[0].disabled = true;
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
                        method_1 = '';
                        resetForm();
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
                $('.btn-save')[0].disabled = false;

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

// Data Stok Produk
function getDataStok() {
    var value = $('#Pilih-Kategori').val();

    $.ajax({
        url: 'Order/getDataStok',
        type: "POST",
        data: { key: value },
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
};

function draw_stok(result) {
    var Number = 1;
    for (i = 0; i < result.length; i++) {

        var Kd_Produk = result[i].Kd_Produk;
        var Nama = result[i].Nama;
        var Sisa_Stok = (result[i].Sisa_Stok) == null ? 0 : result[i].Sisa_Stok;
        var Harga = result[i].Harga;
        var Harga_ = result[i].Harga_1 + ';' + result[i].Harga_2 + ';' + result[i].Harga_3;

        var Url_Img = result[i].Url_Img;

        var array_H = Harga_.split(";");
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
        output += '<td><a href="#" class="button primary pilih-produk" dataImg="' + Url_Img + '" dataID="' + Kd_Produk + '" dataNama="' + Nama + '" dataHarga="' + Harga + '" dataStok="999">Pilih</a></td>';
        output += '</tr>';

        $('#body-table-3').append(output);
    }

    $('#table-3').dataTable();
};

// Akhir Data Stok Produk

// Function 
// Filter Form 
$(document).on('change', '#Kd_Pembayaran', function () {
    var key = $(this).val();
    if (key == 1) {
        $('.Tanda').addClass('d-none');
    } else {
        $('.Tanda').removeClass('d-none');
    }
});

// Function Max Qty
$(document).on('input', '.Qty', function () {
    var value = $(this).val();
    var max = ($(this).attr('dataMax'));

    if ((value !== '') && (value.indexOf('.') === -1)) {
        $(this).val(Math.max(Math.min(value, max), 0));
    }
});


// Function Reset Form 
function resetForm() {
    $('.form').addClass('disabled');

    $('#form').trigger('reset');
    ($('#Id_Customer').data('select')).val('');

    // Reset Msg
    $('#msg_feed').html('');
    $('#Barcode').parent().removeClass('invalid');

    // Reset Data Pada Rincian Tabel
    $('#body-table-form').html(''); //Id Tabel Body

    // Reset View Image 
    $('#view-img').attr('src', '');
}


// Function Seach No Transaksi
$(document).on('input', '#No_Trans', function () {
    var key = $(this).val();
    $('.list-search').html('<a href="#" class="list-item disabled" dataNo=""><span class="mif-spinner4 ani-spin"></span> Searching. . .</a>');

    if (key != "") {
        $('.list-search').removeClass('d-none');

        $.ajax({
            url: 'Order/CekNoTransaksi',
            data: { key: key },
            type: 'POST',
            dataType: 'JSON',
            success: function (result) {
                $('.list-search').html('');

                if (result.length != 0) {
                    for (i = 0; i < result.length; i++) {
                        var No_Transaksi = result[i].No_Transaksi;
                        var Jumlah = parseFloat(result[i].Jumlah).toFixed(0).replace('.', ',');
                        var output = '<a href="#" class="list-item" dataNo="' + No_Transaksi + '" dataJumlah="' + Jumlah + '">' + No_Transaksi + '</a>';
                        $('.list-search').append(output);
                    }
                } else {
                    var output = '<a href="#" class="list-item" dataNo="">Data Not Found</a>';
                    $('.list-search').html(output);
                }
            }
        });
    } else {
        $('.list-search').html('<a href="#" class="list-item disabled" dataNo="">Type For Search. . .</a>');
    }
});

$(document).on('focusout', '#No_Trans', function () {
    var delay = 150;
    setTimeout(function () {
        $('.list-search').addClass('d-none');
        $('.list-search').html('');
    }, delay);
});


$(document).on('focus', '#No_Trans', function () {
    $('.list-search').removeClass('d-none');
    $('.list-search').html('<a href="#" class="list-item disabled" dataNo="">Type For Search. . .</a>');

    var key = $(this).val();

    if (key != "") {
        $.ajax({
            url: 'Order/CekNoTransaksi',
            data: { key: key },
            type: 'POST',
            dataType: 'JSON',
            success: function (result) {
                $('.list-search').html('');

                if (result.length != 0) {
                    for (i = 0; i < result.length; i++) {
                        var No_Transaksi = result[i].No_Transaksi;
                        var Jumlah = parseFloat(result[i].Jumlah).toFixed(0).replace('.', ',');
                        var output = '<a href="#" class="list-item" dataNo="' + No_Transaksi + '" dataJumlah="' + Jumlah + '">' + No_Transaksi + '</a>';
                        $('.list-search').append(output);
                    }
                } else {
                    var output = '<a href="#" class="list-item" dataNo="">Data Not Found</a>';
                    $('.list-search').html(output);
                }
            }
        });
    } else {
        $('.list-search').html('<a href="#" class="list-item disabled" dataNo="">Type For Search. . .</a>');
    }
});

$(document).on('click', '.list-item', function () {
    var No_Transaksi = $(this).attr('dataNo');
    var Jumlah = $(this).attr('dataJumlah');
    $('#No_Trans').val(No_Transaksi);
    $('#Tot').val(formatRupiah(Jumlah.toString(), ''));
});
// End Function Seach No Transaksi


// Barcode 
$(document).on('keyup', '#Barcode', function (event) {
    if (event.keyCode === 13) {
        event.preventDefault();

        var Kode = $(this).val();

        if (Kode != '') {
            console.log('hit');

            $.ajax({
                url: 'Order/getDataBarcode',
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
                            output += '<td><input type="text" class="Qty" name="Qty[]" value="1" onkeypress="return onlyNumber(event)" dataMax="999"></td>';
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


// Action
// Action Tambah
$(document).on('click', '.btn-Tambah-1', function () {
    method_1 = 'Add';
    $('.form').removeClass('disabled');

    $.ajax({
        url: 'Order/getNoOrder',
        type: "POST",
        dataType: "JSON",
        success: function (result) {
            $('#No_Order').val(result);
            $('#Tgl_Order').val($('#Tgl_Order').attr('dataTanggal'));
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

// Action Pilih Kategori
$(document).on('change', '#Pilih-Kategori', function () {
    getDataStok();
});

// Action Batal Form
$(document).on('click', '.btn-cancel', function () {
    method_1 = '';
    resetForm();
});

// Action Hapus Row 
$(document).on('click', '.btn-Hapus-from', function () {
    $(this).closest('tr').remove();
});

// Action Close Modal Cetak
$(document).on('click', '.closed', function () {
    $('#form-cetak').trigger('reset');
    ($('#Kode_Bank').data('select')).val('');
    ($('#Kd_Pembayaran').data('select')).val('');
    ($('#JthTemp').data('calendarpicker')).val('');

    $('#modal-print').modal('hide');
});

// Action Open Modal Print
$(document).on('click', '.btn-Print', function () {
    $('#modal-print').modal({ closable: false }).modal("show");
});

// Action Pilih Produk
$(document).on('click', '.pilih-produk', function () {
    // console.log('pilih');
    var dialog = $('.dialog').data('dialog');

    var Kd_Produk = $(this).attr('dataID');
    var Url_Img = $(this).attr('dataImg') == 'null' || $(this).attr('dataImg') == '' ? '' : $(this).attr('dataImg');
    var Nama = $(this).attr('dataNama');

    var Harga = $(this).attr('dataHarga');
    var arrHarga = Harga.split(';');
    var dataStok = $(this).attr('dataStok');

    if (method_1 != "") {
        var output = '<tr class="point-able" dataImg="' + Url_Img + '">';
        output += '<td><input type="text" class="" name="Kd_Produk[]" value="' + Kd_Produk + '" readonly></td>';
        output += '<td><input type="text" class="" name="Nama_Produk[]" value="' + Nama + '" readonly></td>';
        output += '<td><input type="text" class="Qty" name="Qty[]" value="1" onkeypress="return onlyNumber(event)" dataMax="' + dataStok + '"></td>';
        output += '<td><textarea name="Catatan[]" rows="2" data-role="textarea"></textarea></td>';
        output += '<td><a class="button alert outline btn-Hapus-from"><i class="mif-bin"></i></a></td>';
        output += '</tr>';

        $('#body-table-form').append(output);
        $('.uang').mask('000.000.000.000.000', { reverse: true });
    } else if (method_2 != "") {
        $('input[name="Kd_Produk"]').val(Kd_Produk);
        $('input[name="Nama"]').val(Nama);
    }

    dialog.close()
});

//Action View Image
$(document).on('click', '.point-able', function () {
    console.log('CLICK');
    var url = $(this).attr('dataImg');

    if (url != '') {
        $('#view-img').attr('src', 'file/images/produk/' + url);
    } else {
        $('#view-img').attr('src', 'file/images/produk/no-img.jpg');
    }
});

// Action Cetak 
$(document).on('click', '#Cetak-1', function () {
    $('#form-cetak').attr('action', 'Order/struk1');
    $('#form-cetak').submit();
});

$(document).on('click', '#Cetak-2', function () {
    $('#form-cetak').attr('action', 'Order/struk2');
    $('#form-cetak').submit();
});

$(document).on('click', '#Cetak-3', function () {
    $('#form-cetak').attr('action', 'Order/struk3');
    $('#form-cetak').submit();
});