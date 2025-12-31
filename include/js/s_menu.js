var method_1 = "";

$(document).ready(function () {
    // $('#table-1').dataTable();
    getData();

    // Ajax Add dan Edit
    $('#form').submit(function (e) {
        e.preventDefault();
        var formData = $(this).serialize();
        var url;

        if (method_1 == 'Add') {
            url = 'Menu/saveData';
        } else {
            url = 'Menu/editData';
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
                $('.btn-simpan')[0].disabled = false;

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
    $('#body-table-1').html('<tr class="animated fadeIn"><td colspan="5" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>');
    cekButton(1);

    $.ajax({
        url: 'Menu/getData',
        type: "POST",
        success: function (result) {
            $('#body-table-1').html(result);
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

function selectItem() {
    $.ajax({
        url: 'Menu/getIdParrent',
        type: "POST",
        dataType: "JSON",
        success: function (result) {
            $('#Id_Parrent').html(''); //Id Tabel Body
            var output = '<option value="0">No Parrent</option>';
            $('#Id_Parrent').append(output);

            for (i = 0; i < result.length; i++) {
                var Id_Parrent = result[i].Id_Menu;
                var Nama_Menu = result[i].Nama_Menu;

                output = '<option value="' + Id_Parrent + '">' + Nama_Menu + '</option>';

                $('#Id_Parrent').append(output);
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

$(document).on('click', '.btn-Tambah-1', function () {
    method_1 = 'Add';
    $('#modal-1').modal('show');
    selectItem();
})

$(document).on('click', '.btn-Edit-1', function () {
    method_1 = 'Edit';
    var Id = $('input[type=checkbox]:checked').val();
    $('#modal-1').modal('show');

    $.ajax({
        url: 'Menu/getIdParrent',
        type: "POST",
        dataType: "JSON",
        success: function (result) {
            $('#Id_Parrent').html(''); //Id Tabel Body
            var output = '<option value="0">No Parrent</option>';
            $('#Id_Parrent').append(output);

            for (i = 0; i < result.length; i++) {
                var Id_Parrent = result[i].Id_Menu;
                var Nama_Menu = result[i].Nama_Menu;

                output = '<option value="' + Id_Parrent + '">' + Nama_Menu + '</option>';

                $('#Id_Parrent').append(output);
            }


            $.ajax({
                url: 'Menu/getEdit/' + Id,
                type: "POST",
                dataType: "JSON",
                success: function (result) {
                    $('#Id_Menu').val(result[0].Id_Menu);
                    $('#Id_Parrent').val(result[0].Id_Parrent);
                    $('#Nama_Menu').val(result[0].Nama_Menu);
                    $('#Icon_Menu').val(result[0].Icon);
                    $('#Link').val(result[0].Link);
                    $('#Urut').val(result[0].Urut);


                    var Kd = result[0].Kd_Aksi == null ? '-' : (result[0].Kd_Aksi).split(',');

                    if (Kd != '-') {
                        for (i = 0; i < Kd.length; i++) {
                            $('input[type=checkbox][value="' + Kd[i] + '"]')[0].checked = true;
                        }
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
                url: 'Menu/deleteData',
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



$(document).on('click', '.pilih', function () {
    cekButton(1);
})
