$(document).ready(function () {
    $(document).on('click', '.checkParrent', function () {
        var Id_Parrent = $(this).attr('dataParrent');
        if ($(this).prop("checked") == true) {
            $('input[dataParrent="' + Id_Parrent + '"]').prop('checked', true);
            $('input[dataParrent="' + Id_Parrent + '"]').trigger('change');
        } else if ($(this).prop("checked") == false) {
            $('input[dataParrent="' + Id_Parrent + '"]').prop('checked', false);
            $('input[dataParrent="' + Id_Parrent + '"]').trigger('change');
        }
    });

    $(document).on('click', '.checkChild', function () {
        var Id_Parrent = $(this).attr('dataParrent');

        var Id_Parrent = $(this).attr('dataParrent');
        if ($(this).prop("checked") == true) {
            $('input[dataID="' + Id_Parrent + '"]').prop('checked', true);
        } else if ($('input[dataParrent="' + Id_Parrent + '"]:checked').length == 1) {
            $('input[dataID="' + Id_Parrent + '"]').prop('checked', false);
        }

    });

    $(document).on('change', '.checkChild', function () {
        var dataID = $(this).attr('dataID');

        if ($(this).prop("checked") == true) {
            $('input[actionID="' + dataID + '"]').prop('checked', true);
        } else if ($(this).prop("checked") == false) {
            $('input[actionID="' + dataID + '"]').prop('checked', false);
        }
    });


    $('#form').submit(function (e) {
        e.preventDefault();
        var formData = $(this).serialize();
        var url;
        url = '../saveUserAkses';

        $('.simpan')[0].disabled = true;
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
                        $('.simpan')[0].disabled = false;
                        window.open('../../User', '_self');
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

            },
            error: function (jqXHR, textStatus, errorThrown) {
                Swal.fire({
                    position: 'top-end',
                    type: 'error',
                    title: 'Tidak Diketahui, Hubungin Admin !!!',
                    showConfirmButton: false,
                    timer: 1000
                });
                $('.simpan')[0].disabled = false;

            }
        });
    })
});