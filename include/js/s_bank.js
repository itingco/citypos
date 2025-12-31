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
            url = 'Bank/saveData';
        } else {
            url = 'Bank/editData';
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

//Cek Button
function cekBtn() {
    var array = [];
    var checkboxes = document.querySelectorAll('input[type=checkbox]:checked');

    for (var i = 0; i < checkboxes.length; i++) {
        array.push(checkboxes[i].value);
    }
    if (array.length == 1) {
        $('.btn-Edit')[0].disabled = false;
        $('.btn-Hapus')[0].disabled = false;
    } else if (array.length > 1) {
        $('.btn-Edit')[0].disabled = true;
        $('.btn-Hapus')[0].disabled = false;
    } else {
        $('.btn-Edit')[0].disabled = true;
        $('.btn-Hapus')[0].disabled = true;
    }
}


function getData() {
    $('#body-table-1').html('<tr class="animated fadeIn"><td colspan="6" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>');
    cekBtn();

    $.ajax({
        url: 'Bank/getData',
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

$(document).on('click', '.btn-Tambah', function () {
    method_1 = 'Add';
    $('#modal-1').modal('show');
})

$(document).on('click', '.btn-Edit', function () {
    method_1 = 'Edit';
    var Id = $('input[type=checkbox]:checked').val();
    $('#modal-1').modal('show');

    $.ajax({
        url: 'Bank/getEdit/' + Id,
        type: "POST",
        dataType: "JSON",
        success: function (result) {

            $('#Id').val(result[0].Id);
            $('#Kode_Bank').val(result[0].Kode_Bank);
            $('#Nama').val(result[0].Nama);
            $('#Keterangan').val(result[0].Keterangan);
            ($('#Credit').data('select')).val(result[0].Credit);
            ($('#Debit').data('select')).val(result[0].Debit);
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

$(document).on('click', '.btn-Hapus', function () {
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
                url: 'Bank/deleteData',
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

$(document).on('click', '.pilih', function () {
    cekBtn();
})

function draw_data(result) {
    for (i = 0; i < result.length; i++) {
        var Id = result[i].Id;
        var Kode_Bank = result[i].Kode_Bank;
        var Nama = result[i].Nama;
        var Keterangan = result[i].Keterangan;
        var Credit = (result[i].Credit) == 1 ? 'Tersedia' : 'Tidak Tersedia';
        var Debit = (result[i].Debit) == 1 ? 'Tersedia' : 'Tidak Tersedia';

        var output = '<tr class="row-table">';
        output += '<td class="text-center"><input type="checkbox" data-role="checkbox" class="pilih" name="pilih[]" value="' + Id + '"></td>';
        output += '<td>' + Kode_Bank + '</td>';
        output += '<td>' + Nama + '</td>';
        output += '<td>' + Keterangan + '</td>';
        output += '<td>' + Credit + '</td>';
        output += '<td>' + Debit + '</td>';
        output += '</tr>';

        $('#body-table-1').append(output);
    }

    $('#table-1').dataTable();
}