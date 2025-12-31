var method_1 = "";

$(document).ready(function () {
    $('#table-1').dataTable();
    getData();

    // Ajax Add dan Edit
    $('#form').submit(function (e) {
        e.preventDefault();
        var formData = $(this).serialize();
        var url;

        if (method_1 == 'Add') {
            url = 'Kategoriproduk/saveData';
        } else {
            url = 'Kategoriproduk/editData';
        }

        $('.btn-simpan')[0].disabled = true;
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
})

function getData() {
    $('#body-table-1').html('<tr class="animated fadeIn"><td colspan="3" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>');
    cekButton(1);

    $.ajax({
        url: 'Kategoriproduk/getData',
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

$(document).on('click', '.btn-Tambah-1', function () {
    method_1 = 'Add';
    $('#modal-1').modal('show');
})

$(document).on('click', '.btn-Edit-1', function () {
    method_1 = 'Edit';
    var Id = $('input[type=checkbox]:checked').val();
    $('#modal-1').modal('show');

    $.ajax({
        url: 'Kategoriproduk/getEdit/' + Id,
        type: "POST",
        dataType: "JSON",
        success: function (result) {

            $('#Id').val(result[0].Id);
            $('#Kd_Kategori').val(result[0].Kd_Kategori);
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
                url: 'Kategoriproduk/deleteData',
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

$(document).on('click', '.row-table', function () {
    // console.log($(this).find('input[name="pilih[]"]'));
    $(this).find('input[name="pilih[]"]')[0].checked ^= 1;

    cekButton(1);
});

$(document).on('focusout', '#Kd_Kategori', function () {
    $('.btn-simpan')[0].disabled = true;
    var Kode = $('#Kd_Kategori').val();
    var url;

    if (Kode == '' || Kode == undefined) {

    } else {
        if (method_1 == 'Add') {
            url = 'Kategoriproduk/cekKode/' + Kode;
        } else {
            var Id = $('#Id').val();
            url = 'Kategoriproduk/cekKode/' + Kode + '/' + Id;
        }
        $.ajax({
            url: url,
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

function draw_data(result) {
    for (i = 0; i < result.length; i++) {

        var Id = result[i].Id;
        var Kd_Kategori = result[i].Kd_Kategori;
        var Keterangan = result[i].Keterangan;

        var output = '<tr class="row-table">';
        output += '<td class="text-center"><input type="checkbox" data-role="checkbox" class="pilih" name="pilih[]" value="' + Id + '"></td>';
        output += '<td>' + Kd_Kategori + '</td>';
        output += '<td>' + Keterangan + '</td>';
        output += '</tr>';

        $('#body-table-1').append(output);
    }

    $('#table-1').dataTable();
}