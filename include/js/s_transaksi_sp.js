var method_1 = "";
var method_2 = "";
var btnCari = [
    {
        html: "<span class='cariProduk'>cari</span>"
    }
];
var btnCariSO = [
    {
        html: "<i class='cariSO mif-search'></i>"
    }
];
var btnBayarPas = [
    {
        html: "<span class='bayarPass'>Bayar Pass</span>"
    }
];

var btnCariTransaksi = [
    {
        html: "<span class='btn-CariTransaksi'>Cari Transaksi</span>"
    }
];

// Open Dialog Data Sparepart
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
    $('#table-4').dataTable(); //Tabel Order
    $('#table-transaksi').dataTable();
    getDataStok();


    // Ajax Add dan Edit
    $('#form').submit(function (e) {
        e.preventDefault();
        var formData = $(this).serialize();
        var url;

        if (method_1 == 'Add') {
            url = 'Transaksi_Sp/saveData';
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
                        $('#table-3').DataTable().ajax.reload();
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



    // Ajax Pembatalan Transaksi
    $('#form-pembatalan').submit(function (e) {
        e.preventDefault();
        var formData = $(this).serialize();
        Key = $('#cariTrans').val();

        if (Key != '') {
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
                        url: 'Transaksi_Sp/cancelTransaksi',
                        data: formData,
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
                                        $('#modal-pembatalan').modal('hide');
                                        $('#form-pembatalan').trigger('reset');
                                        console.log("Success");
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
                                        console.log("Failed");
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
        }
    });
    // Akhir Ajax
});

// Data Stok Produk
function getDataStok() {
    var value = $('#Pilih-Kategori').val();

    $('#body-table-3').html('<tr class="animated fadeIn"><td colspan="6" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>');
    $('#table-3').DataTable().destroy(); //Id Tabel
    $('#body-table-3').html(''); //Id Tabel Body

    if (value == 1) {
        $('#table-3').dataTable({
            "processing": true,
            "serverSide": true,
            "order": [],
            "ordering": false,

            "ajax": {
                "url": "Transaksi_Sp/getServerData",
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
    } else if (value == 2) {
        $('#table-3').dataTable({
            "processing": true,
            "serverSide": true,
            "order": [],
            "ordering": false,

            "ajax": {
                "url": "Transaksi_Sp/getServerData2",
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

};


function draw_stok(result) {
    var Numbers = 1;
    for (i = 0; i < result.length; i++) {

        var Kd_Produk = result[i].Kd_Produk;
        var Nama = result[i].Nama;
        var Sisa_Stok = (result[i].Sisa_Stok) == null ? 0 : result[i].Sisa_Stok;
        var Harga = result[i].Harga;
        var Url_Img = result[i].Url_Img;
        var Safety_Stok = result[i].Safety_Stok;
        var Discount = result[i].Diskon;

        var array_H = Harga.split(";");
        var output_h = '';
        var no = 1;
        for (h = 0; h < array_H.length; h++) {
            output_h += '<p>Harga ' + no++ + ' : ' + formatRupiah(array_H[h], 'Rp. ') + '</p>';
        }

        var ClassRed = '';

        if (Sisa_Stok < Safety_Stok) {
            ClassRed = 'stok-warning';
        }

        var output = '<tr class="row-table ' + ClassRed + '">';
        output += '<td class="text-center">' + Numbers++ + '</td>';
        output += '<td>' + Kd_Produk + '</td>';
        output += '<td>' + Nama + '</td>';
        output += '<td>' + Sisa_Stok + '</td>';
        output += '<td><button class="button m-1" data-role="popover" data-popover-text="' + output_h + '" data-popover-trigger="focus" data-popover-hide="0">Cek Harga</button></td>';
        output += '<td><a href="#" class="button primary pilih-produk" dataImg="' + Url_Img + '" dataID="' + Kd_Produk + '" dataNama="' + Nama + '" dataHarga="' + Harga + '" dataStok="' + Sisa_Stok + '" dataDiskon="' + Discount + '">Pilih</a></td>';
        output += '</tr>';

        $('#body-table-3').append(output);
    }

    $('#table-3').dataTable();
};

function draw_stok2(result) {
    var Number = 1;
    for (i = 0; i < result.length; i++) {

        var Kd_Produk = result[i].Kd_Paket;
        var Nama = result[i].Nama;
        // var Sisa_Stok = (result[i].Sisa_Stok) == null ? 0 : result[i].Sisa_Stok;
        var Harga = result[i].Harga_Jual;
        var Url_Img = null;

        var Harg = parseFloat(Harga).toFixed(0).replace('.', ',');
        var output_h = '<p>Harga : ' + formatRupiah(Harg, 'Rp. ') + '</p>';


        var output = '<tr class="row-table">';
        output += '<td class="text-center">' + Number++ + '</td>';
        output += '<td>' + Kd_Produk + '</td>';
        output += '<td>' + Nama + '</td>';
        output += '<td>1</td>';
        output += '<td><button class="button m-1" data-role="popover" data-popover-text="' + output_h + '" data-popover-trigger="focus" data-popover-hide="0">Cek Harga</button></td>';
        output += '<td><a href="#" class="button primary pilih-produk" dataImg="' + Url_Img + '" dataID="' + Kd_Produk + '" dataNama="' + Nama + '" dataHarga="' + Harg + '" dataStok="1">Pilih</a></td>';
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
    ($('#Id_Karyawan').data('select')).val('');

    // Reset Msg
    $('#msg_feed').html('');
    $('#Barcode').parent().removeClass('invalid');

    // Reset Data Pada Rincian Tabel
    $('#body-table-form').html(''); //Id Tabel Body

    // Reset View Image 
    $('#view-img').attr('src', '');
}

// Function Hitung
$(document).on('focusout', '.Bayar', function () {
    if ($(this).val() != '') {
        var Harga = ($('#Tot').val()).replace(/\./g, '');
        var Bayar = ($('.Bayar').val()).replace(/\./g, '');

        var Kembalian = Bayar - Harga;

        if (Kembalian < 0) {
            $('#Kembalian').val('- ' + formatRupiah(Kembalian.toString(), ''));
            $('.button.Tann').addClass('disabled');
        } else {
            $('#Kembalian').val(formatRupiah(Kembalian.toString(), ''));
            $('.button.Tann').removeClass('disabled');

        }
    }
});

// Function Seach No Transaksi
$(document).on('input', '#No_Trans', function () {
    var key = $(this).val();
    $('.list-search').html('<a href="#" class="list-item disabled" dataNo=""><span class="mif-spinner4 ani-spin"></span> Searching. . .</a>');

    if (key != "") {
        $('.list-search').removeClass('d-none');

        $.ajax({
            url: 'Transaksi_Sp/CekNoTransaksi',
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
            url: 'Transaksi_Sp/CekNoTransaksi',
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
                url: 'Transaksi_Sp/getDataBarcode',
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
                            output += '<td><input type="text" class="" name="Kd_Produk[]" value="' + result.Data[0]['Kd_Produk'] + '" readonly> <input type="hidden" class="" name="Kategori[]" value="1"></td>';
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

// Function Jumlah
$(document).on('focus', '.Jumlah', function () {
    var Qty = $(this).closest('tr').find('input[name="Qty[]"]').val();
    var Discount = $(this).closest('tr').find('input[name="Discount[]"]').val();
    var Harga = $(this).closest('tr').find('select[name="Harga[]"]').val();

    var Jumlah = 0;

    if (Discount != 0 && Discount != '') {
        Jumlah = Harga * Qty;
        Dis = (Jumlah * Discount) / 100;
        Total = Jumlah - Dis;
        S_total = Math.ceil(Total);

        $(this).closest('tr').find('input[name="Jumlah[]"]').val(formatRupiah(S_total.toString(), ''));
    } else {
        Total = Harga * Qty;

        $(this).closest('tr').find('input[name="Jumlah[]"]').val(formatRupiah(Total.toString(), ''));
    }
});

// Action
// Action Tambah
$(document).on('click', '.btn-Tambah-1', function () {
    method_1 = 'Add';
    $('.form').removeClass('disabled');

    $.ajax({
        url: 'Transaksi_Sp/getNoTransaksi',
        type: "POST",
        dataType: "JSON",
        success: function (result) {
            $('#No_Transaksi').val(result);
            $('#Tgl_Transaksi').val($('#Tgl_Transaksi').attr('dataTanggal'));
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

// Close Modal Pembatalan
$(document).on('click', '.close-pembatalan', function () {
    $('#form-pembatalan').trigger('reset');
    $('#modal-pembatalan').modal('hide');
});


// Cari Transaksi
$(document).on('click', '.btn-CariTransaksi', function () {
    console.log('cari');
    var dialog = $('.dialog-transaksi').data('dialog');
    dialog.show();

    $('#body-table-transaksi').html('<tr class="animated fadeIn"><td colspan="6" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>');
    $.ajax({
        url: 'Transaksi_Sp/getDataTransaksi',
        type: "POST",
        dataType: "JSON",
        success: function (result) {
            $('#table-transaksi').DataTable().destroy(); //Id Tabel
            $('#body-table-transaksi').html(''); //Id Tabel Body
            draw_data_transaksi(result);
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

function draw_data_transaksi(result) {
    for (i = 0; i < result.length; i++) {

        var No_Transaksi = result[i].No_Transaksi;
        var Tgl_Transaksi = result[i].Tgl_Transaksi;
        var Nama_Costumer = result[i].Nama_Costumer;
        var Nama_Karyawan = result[i].Nama_Karyawan;
        var Nama_Pembayaran = (result[i].Nama_Pembayaran) == null ? '-' : result[i].Nama_Pembayaran;

        var output = '<tr>';
        output += '<td>' + No_Transaksi + '</td>';
        output += '<td>' + Tgl_Transaksi + '</td>';
        output += '<td>' + Nama_Costumer + '</td>';
        output += '<td>' + Nama_Karyawan + '</td>';
        output += '<td>' + Nama_Pembayaran + '</td>';
        output += '<td><a href="#" class="button pilih-transaksi" dataID="' + No_Transaksi + '">Pilih</a></td>';
        output += '</tr>';

        $('#body-table-transaksi').append(output);
    }

    $('#table-transaksi').dataTable();
}

// Action Pilih Transaksi
$(document).on('click', '.pilih-transaksi', function () {
    var dialog = $('.dialog-transaksi').data('dialog');
    var No_Transaksi = $(this).attr('dataID');
    dialog.close();
    $('#cariTrans').val(No_Transaksi);
});


// Action Open Modal Print
$(document).on('click', '.btn-Print', function () {
    $('#modal-print').modal({ closable: false }).modal("show");
});

// Action Pembatalan Transaksi
$(document).on('click', '.btn-Batal-1', function () {
    $('#modal-pembatalan').modal({ closable: false }).modal("show");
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
    var dataDiskon = $(this).attr('dataDiskon');

    var Kategori = $('#Pilih-Kategori').val();

    if (dataStok > 0) {
        if (method_1 != "") {
            var output = '<tr class="point-able" dataImg="' + Url_Img + '">';
            output += '<td><input type="text" class="" name="Kd_Produk[]" value="' + Kd_Produk + '" readonly><input type="hidden" class="Kategori" name="Kategori[]" value="' + Kategori + '"></td>';
            output += '<td><input type="text" class="" name="Nama_Produk[]" value="' + Nama + '" readonly></td>';
            output += '<td><input type="text" class="Qty" name="Qty[]" value="1" onkeypress="return onlyNumber(event)" dataMax="' + dataStok + '"></td>';
            output += '<td><input type="text" class="" name="Satuan[]" value=""></td>';
            output += '<td><input type="text" class="" name="Discount[]" value="' + dataDiskon + '" onkeypress="return onlyNumber(event)"></td>';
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
        } else if (method_2 != "") {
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

//Action View Image
$(document).on('click', '.point-able', function () {
    // console.log('CLICK');
    var url = $(this).attr('dataImg');

    if (url != '') {
        $('#view-img').attr('src', 'file/images/produk/' + url);
    } else {
        $('#view-img').attr('src', 'file/images/produk/no-img.jpg');
    }
});

// Action Cetak 
$(document).on('click', '#Cetak-1', function () {
    $('#form-cetak').attr('action', 'Transaksi_Sp/struk1_sp');
    $('#form-cetak').submit();
});

$(document).on('click', '#Cetak-2', function () {
    $('#form-cetak').attr('action', 'Transaksi_Sp/struk2_sp');
    $('#form-cetak').submit();
});

$(document).on('click', '#Cetak-3', function () {
    $('#form-cetak').attr('action', 'Transaksi_Sp/struk3_sp');
    $('#form-cetak').submit();
});

// Action Cari Order
$(document).on('click', '.cariSO', function () {
    console.log('Order');
    $('#modal-so').modal('show');
});

// Action Close Modal Cari Order
$(document).on('click', '.close-so', function () {
    $('#modal-so').modal('hide');
});

// Action Pilih Order
$(document).on('click', '.pilih-order', function () {
    var Id = $(this).attr('dataCustomer');
    var No = $(this).attr('dataID');

    ($('#Id_Customer').data('select')).val(Id);
    $('#Sales_Order').val(No);
    $('#modal-so').modal('hide');

    $.ajax({
        url: 'Transaksi_Sp/getRincOrder',
        type: "POST",
        data: { No: No },
        dataType: "JSON",
        success: function (result) {
            // console.log(result.length);

            draw_dataOrder(result);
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

function draw_dataOrder(result) {
    var dur = 300;
    for (z = 0; z < result.length; z++) {
        dur += 100;
        var Kd_Produk = result[z].Kd_Produk;
        var Kategori = result[z].Kategori;
        var Nama = result[z].Nama_Produk;
        var Sisa_Stok = result[z].Stok_Masuk - result[z].Stok_Keluar;
        var Qty = result[z].Qty;
        var Harga = result[z].Harga;
        var Url_Img = result[z].Url_Img == null || result[z].Url_Img == '' ? '' : result[z].Url_Img;

        var arrHarga = Harga.split(';');

        if (Sisa_Stok > 1) {
            var output = '<tr class="point-able" dataImg="' + Url_Img + '">';
            output += '<td><input type="text" class="" name="Kd_Produk[]" value="' + Kd_Produk + '" readonly><input type="hidden" class="" name="Kategori[]" value="' + Kategori + '"></td>';
            output += '<td><input type="text" class="" name="Nama_Produk[]" value="' + Nama + '" readonly></td>';
            output += '<td><input type="text" class="Qty" name="Qty[]" value="' + Qty + '" onkeypress="return onlyNumber(event)" dataMax="' + Qty + '"></td>';
            output += '<td><input type="text" class="" name="Satuan[]" value=""></td>';
            output += '<td><input type="text" class="" name="Discount[]" value="0" onkeypress="return onlyNumber(event)"></td>';
            output += '<td>';
            output += '<select class="Harga" name="Harga[]" data-role="select">';
            for (x = 0; x < arrHarga.length; x++) {
                output += '<option value="' + arrHarga[x] + '">' + formatRupiah(arrHarga[x], 'Rp. ') + '</option>';
            }
            output += '</select>';
            output += '</td>';
            output += '<td><input type="text" class="uang Jumlah" name="Jumlah[]" value="0"></td>';
            output += '<td><textarea name="Catatan[]" rows="2" data-role="textarea"></textarea></td>';
            output += '<td><a class="button alert outline btn-Hapus-from"><i class="mif-bin"></i></a></td>';
            output += '</tr>';
        }

        Metro.notify.create("Stok Untuk Kode Barang " + Kd_Produk + " Masih Kosong !!!", "Stok Kosong", { width: 450, duration: dur });

        console.log('Stok Untuk Kode Barang ' + Kd_Produk + ' Masih Kosong !!!');

        $('#body-table-form').append(output);
        $('.uang').mask('000.000.000.000.000', { reverse: true });
    }
}