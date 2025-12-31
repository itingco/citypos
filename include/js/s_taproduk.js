var method_1 = "";

$(document).ready(function () {
    // $('#table-1').dataTable();
    getData();
    // $('.tooltips').tooltipster({
    //     contentCloning: true
    // });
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
            url = 'Produk/saveData';
        } else {
            url = 'Produk/editData';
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
                        icon: 'success',
                        width: 400,
                        title: result.Msg,
                        showConfirmButton: false,
                        timer: 1000
                    });
                    var delay = 100;
                    setTimeout(function () {
                        $('#modal-1').modal('hide');
                        $('#table-1').DataTable().ajax.reload();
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
                $('.btn-simpan')[0].disabled = false;
                $('.btn-Edit-1')[0].disabled = true;
                $('.btn-Hapus-1')[0].disabled = true;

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

    // Ajax Import
    // $('#form-import-produk').submit(function (e) {
    //     e.preventDefault();
    //     // var formData = $(this).serialize();
    //     var Data = document.querySelector("#form-import-produk"); //For Upload File

    //     var url = 'Produk/ImportData';

    //     $('.import-produk')[0].disabled = true;
    //     $('.progress-import').removeClass('d-none');
    //     $.ajax({
    //         xhr: function () {
    //             var xhr = new window.XMLHttpRequest();
    //             xhr.upload.addEventListener('progress', function (e) {
    //                 if (e.lengthComputable) {
    //                     // console.log('Bytes Load : ' + e.loaded);
    //                     // console.log('Total Size : ' + e.total);
    //                     // console.log('Persen : ' + (e.loaded / e.total));
    //                     var percent = Math.round((e.loaded / e.total) * 100);

    //                     ($('.progress-import').data('progress')).val(percent);
    //                 }
    //             });
    //             return xhr;
    //         },
    //         url: url,
    //         type: "POST",
    //         dataType: "JSON",
    //         data: new FormData(Data),
    //         processData: false,
    //         contentType: false,
    //         cache: false,
    //         success: function (result) {
    //             $('.progress-import').addClass('d-none');

    //             if (result.Status == true) {
    //                 Swal.fire({
    //                     position: 'top-end',
    //                     icon: 'success',
    //                     width: 400,
    //                     title: result.Msg,
    //                     showConfirmButton: false,
    //                     timer: 1000
    //                 });
    //                 var delay = 100;
    //                 setTimeout(function () {
    //                     $('#modal-import-produk').modal('hide');
    //                     $('#table-1').DataTable().ajax.reload();
    //                 }, delay);
    //             } else {
    //                 Swal.fire({
    //                     position: 'top-end',
    //                     icon: 'error',
    //                     width: 400,
    //                     title: result.Msg,
    //                     showConfirmButton: false,
    //                     timer: 1000
    //                 });
    //             }
    //             $('.import-produk')[0].disabled = false;

    //         },
    //         error: function (jqXHR, textStatus, errorThrown) {
    //             Swal.fire({
    //                 position: 'top-end',
    //                 icon: 'error',
    //                 title: 'Tidak Diketahui, Hubungin Admin !!!',
    //                 showConfirmButton: false,
    //                 timer: 1000
    //             });
    //         }
    //     });
    // });
    // Akhir Ajax


    // Ajax Import Perubahan Harga
    // $('#form-import-perubahan-harga').submit(function (e) {
    //     e.preventDefault();
    //     // var formData = $(this).serialize();
    //     var Data = document.querySelector("#form-import-perubahan-harga"); //For Upload File

    //     var url = 'Produk/ImportPerubahanHarga';

    //     $('.import-harga')[0].disabled = true;
    //     $('.progress-import-harga').removeClass('d-none');
    //     $.ajax({
    //         xhr: function () {
    //             var xhr = new window.XMLHttpRequest();
    //             xhr.upload.addEventListener('progress', function (e) {
    //                 if (e.lengthComputable) {
    //                     // console.log('Bytes Load : ' + e.loaded);
    //                     // console.log('Total Size : ' + e.total);
    //                     // console.log('Persen : ' + (e.loaded / e.total));
    //                     var percent = Math.round((e.loaded / e.total) * 100);

    //                     ($('.progress-import-harga').data('progress')).val(percent);
    //                 }
    //             });
    //             return xhr;
    //         },
    //         url: url,
    //         type: "POST",
    //         dataType: "JSON",
    //         data: new FormData(Data),
    //         processData: false,
    //         contentType: false,
    //         cache: false,
    //         success: function (result) {
    //             $('.progress-import-harga').addClass('d-none');

    //             if (result.Status == true) {
    //                 Swal.fire({
    //                     position: 'top-end',
    //                     icon: 'success',
    //                     width: 400,
    //                     title: result.Msg,
    //                     showConfirmButton: false,
    //                     timer: 1000
    //                 });
    //                 var delay = 100;
    //                 setTimeout(function () {
    //                     $('#modal-import-perubahan-harga').modal('hide');
    //                     $('#table-1').DataTable().ajax.reload();
    //                 }, delay);
    //             } else {
    //                 Swal.fire({
    //                     position: 'top-end',
    //                     icon: 'error',
    //                     width: 400,
    //                     title: result.Msg,
    //                     showConfirmButton: false,
    //                     timer: 1000
    //                 });
    //             }
    //             $('.import-harga')[0].disabled = false;

    //         },
    //         error: function (jqXHR, textStatus, errorThrown) {
    //             Swal.fire({
    //                 position: 'top-end',
    //                 icon: 'error',
    //                 title: 'Tidak Diketahui, Hubungin Admin !!!',
    //                 showConfirmButton: false,
    //                 timer: 1000
    //             });
    //         }
    //     });
    // });
    // Akhir Ajax


    $('#form-Import-Data').submit(function (e) {
        e.preventDefault();
        // var formData = $(this).serialize();
        var Data = document.querySelector("#form-Import-Data"); //For Upload File
        var Jenis = $('#Jenis_Import').val();

        var url = 'Produk/' + Jenis;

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
                        icon: 'success',
                        width: 400,
                        title: result.Msg,
                        showConfirmButton: false,
                        timer: 1000
                    });
                    var delay = 100;
                    setTimeout(function () {
                        $('#modal-Import-Data').modal('hide');
                        $('#table-1').DataTable().ajax.reload();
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
                $('.import-produk')[0].disabled = false;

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
});




// Open Modal Import
// $(document).on('click', '.btn-Import-Produk', function () {
//     $('#modal-import-produk').modal('show');
// });

// $(document).on('click', '.btn-Import-Perubahan-Harga', function () {
//     $('#modal-import-perubahan-harga').modal('show');
// });

$(document).on('click', '.btn-Import-Data', function () {
    $('#modal-Import-Data').modal('show');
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
            url: 'Produk/cekKode/' + Kode,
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
                    icon: 'error',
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

function draw_data(result) {
    var numb_Id = 0;
    for (i = 0; i < result.length; i++) {
        numb_Id += 1;
        var Id = result[i].Id;
        var Nama = result[i].Nama;
        var Barcode = result[i].Barcode;
        // var Harga_1 = parseFloat(result[i].Harga_1).toFixed(0).replace('.', ',');
        var Harga = result[i].Harga;

        var Kategori = result[i].Kategori;
        var Satuan = result[i].Satuan;
        var Jenis = result[i].Jenis;
        var Keterangan = result[i].Keterangan;
        var Safety_Stok = result[i].Safety_Stok;
        var Diskon = result[i].Diskon;
		var merek = result[i].Merek;
        var Url_Img = (result[i].Url_Img) == '' || (result[i].Url_Img) == null ? 'no-img.jpg' : result[i].Url_Img;

        var array_H = Harga.split(";");
        var output_h = '';
        var no = 1;
        for (h = 0; h < array_H.length; h++) {
            output_h += '<p>Harga ' + no++ + ' : ' + formatRupiah(array_H[h], 'Rp. ') + '</p>';
        }

        var output = '<tr>';
        output += '<td class="text-center"><input type="checkbox" data-role="checkbox" class="pilih" name="pilih[]" value="' + Id + '"></td>';
        output += '<td class="tooltip" data-tooltip-content="#tooltip-' + numb_Id + '">' + Nama + '</td>';
        output += '<td>' + Keterangan + '</td>';
        output += '<td>';
        output += '<button class="button m-1" data-role="popover" data-popover-text="' + output_h + '" data-popover-trigger="focus" data-popover-hide="0"> Cek Harga</button>';
        output += '<div class="tooltip_templates"><span id="tooltip-' + numb_Id + '">';
        output += '<img class="img-tumb" src="file/images/produk/' + Url_Img + '" alt=""> ' + output_h + '  </span > </div >';
        output += '</td>';
        output += '<td>' + Kategori + '</td>';
        output += '<td>' + Satuan + '</td>';
        output += '<td>' + Merek + '</td>';
		output += '<td>' + Jenis + '</td>';
        output += '<td>' + Safety_Stok + '</td>';
        output += '<td>' + Diskon + '</td>';
        output += '<td><img class="img-tumb" src="file/images/produk/' + Url_Img + '" alt=""></td>';
        output += '</tr>';




        $('#body-table-1').append(output);
    }

    $('#table-1').dataTable();
    $('.tooltip').tooltipster({
        contentCloning: true
    });
};

function getData() {
    // $('#body-table-1').html('<tr class="animated fadeIn"><td colspan="12" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>');
    cekButton(1);

    // $.ajax({
    //     url: 'Produk/getData',
    //     type: "POST",
    //     dataType: "JSON",
    //     success: function (result) {
    //         $('#table-1').DataTable().destroy(); //Id Tabel
    //         $('#body-table-1').html(''); //Id Tabel Body
    //         draw_data(result);
    //     },
    //     error: function (jqXHR, textStatus, errorThrown) {
    //         Swal.fire({
    //             position: 'top-end',
    //             icon: 'error',
    //             title: 'Tidak Diketahui, Hubungin Admin !!!',
    //             showConfirmButton: false,
    //             timer: 1000
    //         });
    //     }
    // });
    $('#table-1').dataTable({
        "processing": true,
        "serverSide": true,
        "order": [],
        "ordering": false,

        "ajax": {
            "url": "Produk/getServerData",
            "type": "POST"
        },


        "columnDefs": [
            {
                "targets": [0],
                "orderable": false,
            }
        ],

        // createdRow: function (row, data, dataIndex) {
        //     var numb_row = dataIndex + 1;
        //     $(row).find('td:eq(1)').attr('data-tooltip-content', "#tooltip-" + numb_row);

        // },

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
        },
        "drawCallback": function (settings) {
            $('.toolt').tooltipster({
                contentCloning: true
            });
        }
    });
    // $('.tooltips').tooltipster();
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
            url: 'Produk/cekKode/',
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
                    icon: 'error',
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
    $('#modal-1').modal({ closable: false }).modal('show');
})

$(document).on('click', '.btn-Edit-1', function () {
    method_1 = 'Edit';
    var Id = $('input[type=checkbox]:checked').val();
    $('#modal-1').modal('show');

    $.ajax({
        url: 'Produk/getEdit/' + Id,
        type: "POST",
        dataType: "JSON",
        success: function (result) {
            var Harga_1 = result[0].Harga_1;
            var Harga_2 = result[0].Harga_2;
            var Harga_3 = result[0].Harga_3;
            var Harga_4 = result[0].Harga_4;
            var Harga_5 = result[0].Harga_5;
            var Harga_6 = result[0].Harga_6;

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
            $('#Harga_1').val(formatRupiah(Harga_1, ''));
            $('#Harga_2').val(formatRupiah(Harga_2, ''));
            $('#Harga_3').val(formatRupiah(Harga_3, ''));
            $('#Harga_4').val(formatRupiah(Harga_4, ''));
            $('#Harga_5').val(formatRupiah(Harga_5, ''));
            $('#Harga_6').val(formatRupiah(Harga_6, ''));

            // var Harga = result[0].Harga;
            // var array_H = Harga.split(";");
            // var output_h = '';
            // for (h = 0; h < array_H.length; h++) {
            //     output_h += '<tr><td><input type="text" class="Harga uang" name="Harga[]" value="' + array_H[h] + '"></td>';
            //     output_h += '<td><a class="button btn-hapusHarga"><i class="mif-bin"></i></a></td></tr>';
            // }

            // $('#body-harga').html(output_h);
            $('.uang').mask('000.000.000.000.000', { reverse: true });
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
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.value) {
            $.ajax({
                url: 'Produk/deleteData',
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
                                $('#table-1').DataTable().ajax.reload();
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
                                $('#table-1').DataTable().ajax.reload();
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

$(document).on('click', '.btn-UP', function () {

    $.ajax({
        url: 'Products/updateProduk/',
        dataType: "JSON",
        success: function (result) {
			console.log(result);
            if(result.Status === true){
				Swal.fire({
					position: 'top-end',
					icon: 'success',
					title: result.Msg,
					showConfirmButton: false,
					timer: 1000
				});
				// getData();
			}else{
				Swal.fire({
					position: 'top-end',
					icon: 'error',
					title: result.Msg,
					showConfirmButton: false,
					timer: 1000
				});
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
});

$(document).on('click', '.btn-UPsmi', function () {

    $.ajax({
        url: 'Products/updateProdukSmi/',
        dataType: "JSON",
        success: function (result) {
			console.log(result);
            if(result.Status === true){
				Swal.fire({
					position: 'top-end',
					icon: 'success',
					title: result.Msg,
					showConfirmButton: false,
					timer: 1000
				});
				// getData();
			}else{
				Swal.fire({
					position: 'top-end',
					icon: 'error',
					title: result.Msg,
					showConfirmButton: false,
					timer: 1000
				});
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
});

$(document).on('click', '.btn-UPPromo', function() {

    $.ajax({
        url: 'Products/updateItemPromo/',
        dataType: "JSON",
        success: function(result) {
            console.log(result);
            if (result.Status === true) {
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: result.Msg,
                    showConfirmButton: false,
                    timer: 1000
                });
                // getData();
            } else {
                Swal.fire({
                    position: 'top-end',
                    icon: 'error',
                    title: result.Msg,
                    showConfirmButton: false,
                    timer: 1000
                });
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
});

$(document).on('click', '.btn-UPsmiPromo', function() {

    $.ajax({
        url: 'Products/updateItemPromoSmi/',
        dataType: "JSON",
        success: function(result) {
            console.log(result);
            if (result.Status === true) {
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: result.Msg,
                    showConfirmButton: false,
                    timer: 1000
                });
                // getData();
            } else {
                Swal.fire({
                    position: 'top-end',
                    icon: 'error',
                    title: result.Msg,
                    showConfirmButton: false,
                    timer: 1000
                });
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
});

