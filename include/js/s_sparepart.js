var method_1 = "";

$(document).ready(function () {
    getData();

    $('#modal-1').modal({
        onHidden: function () {
            method_1 = "";
            $('.img-preview').attr('src', '');
            $('.caption').html("");
            $('#form').trigger('reset');
            ($('#Satuan').data('select')).val('');
            ($('#Kd_Kategori').data('select')).val('');

            var output = '<tr><td><input type="text" class="Harga uang" name="Harga[]"></td>';
            output += '<td><a class="button btn-hapusHarga"><i class="mif-bin"></i></a></td></tr>';

            $('#body-harga').html(output);
        }
    });

    // Ajax Add dan Edit
    $('#form').submit(function (e) {
        e.preventDefault();
        // var formData = $(this).serialize();
        var Data = document.querySelector("#form");
        // console.log(formData);
        var url;

        if (method_1 == 'Add') {
            url = 'Sparepart/saveData';
        } else {
            url = 'Sparepart/editData';
        }

        $('.btn-simpan')[0].disabled = true;
        $.ajax({
            url: url,
            type: "POST",
            dataType: "JSON",
            // data: formData,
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
                        $('#modal-1').modal('hide');
                        $('.btn-Edit-1')[0].disabled = true;
                        $('.btn-Hapus-1')[0].disabled = true;
                        $('#table-1').DataTable().ajax.reload();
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

    // Ajax Import
    $('#form-import-produk').submit(function (e) {
        e.preventDefault();
        // var formData = $(this).serialize();
        var Data = document.querySelector("#form-import-produk"); //For Upload File

        var url = 'Sparepart/ImportData';

        $('.import-produk')[0].disabled = true;
        $('.progress-import').removeClass('d-none');
        $.ajax({
            xhr: function () {
                var xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener('progress', function (e) {
                    if (e.lengthComputable) {
                        // console.log('Bytes Load : ' + e.loaded);
                        // console.log('Total Size : ' + e.total);
                        // console.log('Persen : ' + (e.loaded / e.total));
                        var percent = Math.round((e.loaded / e.total) * 100);

                        ($('.progress-import').data('progress')).val(percent);
                    }
                });
                return xhr;
            },
            url: url,
            type: "POST",
            dataType: "JSON",
            data: new FormData(Data),
            processData: false,
            contentType: false,
            cache: false,
            success: function (result) {
                $('.progress-import').addClass('d-none');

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
                        $('#modal-import-produk').modal('hide');
                        $('.btn-Edit-1')[0].disabled = true;
                        $('.btn-Hapus-1')[0].disabled = true;
                        $('#table-1').DataTable().ajax.reload();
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
                $('.import-produk')[0].disabled = false;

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

// Open Modal Import
$(document).on('click', '.btn-Import-Sparepart', function () {
    $('#modal-import-sparepart').modal('show');
});

$(document).on('click', '.row-table', function () {
    $(this).find('input[name="pilih[]"]')[0].checked ^= 1;
    cekButton(1);
});

$(document).on('focusout', '#Kd_Kategori', function () {
    $('.btn-simpan')[0].disabled = true;
    var Kode = $('#Kd_Kategori').val();

    if (Kode != '' || Kode != undefined) {
        $.ajax({
            url: 'Sparepart/cekKode/' + Kode,
            type: "POST",
            dataType: "JSON",
            success: function (result) {
                if (result.Status == true) {
                    $('#invalid-kode').html(result.Msg);
                    $('#Kd_Kategori').parent().removeClass('valid');
                    $('#Kd_Kategori').parent().addClass('invalid');
                } else {
                    $('#invalid-kode').html('Data Tidak Boleh Kosong');
                    $('#Kd_Kategori').parent().removeClass('invalid');
                    $('#Kd_Kategori').parent().addClass('valid');

                    $('.btn-simpan')[0].disabled = false;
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

$(document).on('click', '.btn-tambahHarga', function () {
    var output = '<tr>';
    output += '<td><input type="text" class="Harga uang" name="Harga[]"></td>';
    output += '<td><a class="button btn-hapusHarga"><i class="mif-bin"></i></a></td>';
    output += '</tr>';

    $('#body-harga').append(output);
    $('.uang').mask('000.000.000.000.000', { reverse: true });
});

$(document).on('click', '.btn-hapusHarga', function () {
    $(this).closest('tr').remove();
});


function getData() {
    $('#body-table-1').html('<tr class="animated fadeIn"><td colspan="12" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>');

    $('#table-1').dataTable({
        "processing": true,
        "serverSide": true,
        "order": [],
        "ordering": false,

        "ajax": {
            "url": "Sparepart/getServerData",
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

$("#Img_Url").change(function () {
    previewImage(this);
});

$(document).on('click', '.pilih', function () {
    cekButton(1);
})

$(document).on('focusout', '#Kd_Produk', function () {
    $('.btn-simpan')[0].disabled = true;
    var Kode = $('#Kd_Produk').val();
    var Id = $('#Id').val();

    var url;

    if (Kode == '' || Kode == undefined) {

    } else {
        $.ajax({
            url: 'Sparepart/cekKode/',
            type: "POST",
            data: { Kode: Kode, Id: Id },
            dataType: "JSON",
            success: function (result) {
                if (result.Status == true) {
                    $('#invalid-kode').html(result.Msg);
                    $('#Kd_Produk').parent().removeClass('valid');
                    $('#Kd_Produk').parent().addClass('invalid');
                } else {
                    $('#invalid-kode').html('Data Tidak Boleh Kosong');
                    $('#Kd_Produk').parent().removeClass('invalid');
                    $('#Kd_Produk').parent().addClass('valid');

                    $('.btn-simpan')[0].disabled = false;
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
})

$(document).on('click', '.btn-Tambah-1', function () {
    method_1 = 'Add';
    $('#modal-1').modal('show');
})

$(document).on('click', '.btn-Edit-1', function () {
    method_1 = 'Edit';
    var Id = $('input[type=checkbox]:checked').val();
    $('#modal-1').modal('show');

    $.ajax({
        url: 'Sparepart/getEdit/' + Id,
        type: "POST",
        dataType: "JSON",
        success: function (result) {

            $('#Id').val(result[0].Id);
            $('#Kd_Produk').val(result[0].Kd_Produk);
            $('#Barcode').val(result[0].Barcode);
            $('#Original_Barcode').val(result[0].Barcode);
            $('#Nama').val(result[0].Nama);
            $('#Keterangan').val(result[0].Keterangan);
            ($('#Jenis').data('select')).val(result[0].Jenis);
            ($('#Satuan').data('select')).val(result[0].Satuan);
            ($('#Kd_Kategori').data('select')).val(result[0].Kd_Kategori);
            $('#Safety_Stok').val(result[0].Safety_Stok);
            $('#Diskon').val(result[0].Diskon);

            var Harga = result[0].Harga;
            var array_H = Harga.split(";");
            var output_h = '';
            for (h = 0; h < array_H.length; h++) {
                output_h += '<tr><td><input type="text" class="Harga uang" name="Harga[]" value="' + array_H[h] + '"></td>';
                output_h += '<td><a class="button btn-hapusHarga"><i class="mif-bin"></i></a></td></tr>';
            }

            $('#body-harga').html(output_h);
            $('.uang').mask('000.000.000.000.000', { reverse: true });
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
})

$(document).on('click', '.btn-Hapus-1', function () {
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
                url: 'Sparepart/deleteData',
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
                                $('.btn-Edit-1')[0].disabled = true;
                                $('.btn-Hapus-1')[0].disabled = true;
                                $('#table-1').DataTable().ajax.reload();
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
                                $('.btn-Edit-1')[0].disabled = true;
                                $('.btn-Hapus-1')[0].disabled = true;
                                $('#table-1').DataTable().ajax.reload();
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

