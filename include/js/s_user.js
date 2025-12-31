var method_1 = "";

$(document).ready(function () {
    $('#table-1').dataTable();
    getData();

    $('#modal-1').modal({
        onHidden: function () {
            method_1 = "";
            $('#form').trigger('reset');
            ($('#Kd_Level').data('select')).val('');
        }
    });

    // Ajax Add dan Edit
    $('#form').submit(function (e) {
        e.preventDefault();
        var formData = $(this).serialize();
        var url;

        if (method_1 == 'Add') {
            url = 'User/saveData';
        } else {
            url = 'User/editData';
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
        url: 'User/getData',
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

$('#Re-Password').on('keyup', function () {
    if ($('#Password').val() == $('#Re-Password').val()) {
        $('#invalid').html('Tidak Boleh Kosong !!!');
        $(this).parent().removeClass('invalid');
        $(this).parent().addClass('valid');
        $('.btn-simpan')[0].disabled = false;
    } else {
        $('.btn-simpan')[0].disabled = true;
        $('#invalid').html('Password not match');
        $(this).parent().removeClass('valid');
        $(this).parent().addClass('invalid');
    }
});

$(document).on('click', '.btn-Tambah-1', function () {
    method_1 = 'Add';
    $('#modal-1').modal('show');
})

$(document).on('click', '.btn-Edit-1', function () {
    method_1 = 'Edit';
    var Id = $('input[type=checkbox]:checked').val();
    $('#modal-1').modal('show');

    $.ajax({
        url: 'User/getEdit/' + Id,
        type: "POST",
        dataType: "JSON",
        success: function (result) {

            $('#Id_User').val(result[0].Id_User);
            $('#Username').val(result[0].Username);
            $('#Nama').val(result[0].Nama);
            $('#Email').val(result[0].Email);
            ($('#Kd_Level').data('select')).val(result[0].Kd_Level);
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
                url: 'User/deleteData',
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
    cekButton(1);
});

$(document).on('click', '.akses', function () {
    var Id_User = $(this).attr('dataId');

    window.location = 'User/akses/' + Id_User;
});


function draw_data(result) {
    for (i = 0; i < result.length; i++) {

        var Id_User = result[i].Id_User;
        var Username = result[i].Username;
        var Nama = result[i].Nama;
        var Email = result[i].Email;
        var Status = (result[i].Status) == 1 ? 'Aktif' : 'Non Aktif';
        var Kd_Level = result[i].Kd_Level;

        var output = '<tr class="row-table">';
        output += '<td class="text-center"><input type="checkbox" data-role="checkbox" class="pilih" name="pilih[]" value="' + Id_User + '"></td>';
        output += '<td>' + Username + '</td>';
        output += '<td>' + Nama + '</td>';
        output += '<td>' + Email + '</td>';
        output += '<td>' + Status + '</td>';
        output += '<td>' + Kd_Level + '</td>';
        output += '<td><a href="#" class="button outline info akses" dataID="' + Id_User + '">Akses Menu</a></td>';
        output += '</tr>';

        $('#body-table-1').append(output);
    }

    $('#table-1').dataTable();
}