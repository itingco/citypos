// Modified Promo Feature 1.0
const base_url = window.location.origin + '/citygrosir'
    //

// Wait for window load
$(window).on('load', function() {
    // Animate loader off screen
    $(".pre-loader").fadeOut("slow");;
});

$(document).ready(function() {
    $('.uang').mask('000.000.000.000.000', { reverse: true });
    $('.uang-2').mask('000', { reverse: true });

    $(document).on('click', '.modal-close', function() {
        $('#modal-1').modal('hide');
    })

    $('#modal-1').modal({
        onHidden: function() {
            method_1 = "";
            $('#form').trigger('reset');
        }
    });

    // Live Chat
    // Start of Tawk.to Script
    // var Tawk_API = Tawk_API || {}, Tawk_LoadStart = new Date();
    // (function () {
    //     var s1 = document.createElement("script"), s0 = document.getElementsByTagName("script")[0];
    //     s1.async = true;
    //     s1.src = 'https://embed.tawk.to/5e5f5b2d8d24fc226585b3fb/default';
    //     s1.charset = 'UTF-8';
    //     s1.setAttribute('crossorigin', '*');
    //     s0.parentNode.insertBefore(s1, s0);
    // })();
    // End of Tawk.to Script

    $(document).on('click', '.burger-icon', function() {
        $(this).toggleClass('active');
        $('.asside-left').toggleClass('non-active');
        $('.asside-top').toggleClass('non-active');
        $('.body-wrapper').toggleClass('non-active');
    });
});

function onlyNumber(evt) {
    var iKeyCode = (evt.which) ? evt.which : evt.keyCode
    if (iKeyCode != 46 && iKeyCode > 31 && (iKeyCode < 48 || iKeyCode > 57))
        return false;

    return true;
}

// Action Change Password
$(document).on('click', '#btn-change-password', function() {
    $('#modal-change-password').modal('show');
});

// Check Same New Password and Re Password
$('#Re-Password').on('keyup', function() {
    if ($('#New-Password').val() == $('#Re-Password').val()) {
        $('.msg-error').text('Password Match');
        // $('.msg-error').switchClass('text-danger', 'text-info', 10);
        $('.btn-change-password')[0].disabled = false;
    } else {
        $('.msg-error').text('Password Not Match');
        // $('.msg-error').switchClass('text-info', 'text-danger', 10);
        $('.btn-change-password')[0].disabled = true;
    }
});

function SaveChange() {

}

$('#form-change-password').submit(function(e) {
    e.preventDefault();
    var formData = $(this).serialize();
    var url;

    url = 'Home/ChangePassword';

    // $('.btn-save')[0].disabled = true;
    $.ajax({
        url: url,
        type: "POST",
        dataType: "JSON",
        data: formData,
        success: function(result) {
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
                setTimeout(function() {
                    $('#modal-change-password').modal('hide');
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
// Akhir Ajax

// Format Rupiah
function formatRupiah(angka, prefix) {
    var number = angka.replace(/[^,\d]/g, "").toString(),
        split = number.split(","),
        sisa = split[0].length % 3,
        rupiah = split[0].substr(0, sisa),
        ribuan = split[0].substr(sisa).match(/\d{3}/gi);

    if (ribuan) {
        separator = sisa ? "." : "";
        rupiah += separator + ribuan.join(".");
    }

    // Tambahkan Titik Jika yang diinput sudah menjadi angka ribuan
    rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
    return prefix == undefined ? rupiah : prefix + rupiah;
}

//Preview Img
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function(e) {
            $('img.img-preview').attr('src', e.target.result);
        }
        reader.readAsDataURL(input.files[0]);
    } else {
        $('img.img-preview').attr('src', '');
    }
}

//Cek Button
function cekButton($no) {
    var array = [];
    var checkboxes = document.querySelectorAll('input[type=checkbox]:checked');

    for (var i = 0; i < checkboxes.length; i++) {
        array.push(checkboxes[i].value);
    }
    if (array.length == 1) {
        $('.btn-Edit-' + $no)[0].disabled = false;
        $('.btn-Hapus-' + $no)[0].disabled = false;
    } else if (array.length > 1) {
        $('.btn-Edit-' + $no)[0].disabled = true;
        $('.btn-Hapus-' + $no)[0].disabled = false;
    } else {
        $('.btn-Edit-' + $no)[0].disabled = true;
        $('.btn-Hapus-' + $no)[0].disabled = true;
    }
}

function alertSuccess($Msg) {
    Swal.fire({
        position: 'top-end',
        icon: 'success',
        width: 400,
        title: $Msg,
        showConfirmButton: false,
        timer: 1000
    });
}

function alertFailed($Msg) {
    Swal.fire({
        position: 'top-end',
        icon: 'error',
        width: 400,
        title: $Msg,
        showConfirmButton: false,
        timer: 1000
    });
}

function onlyNumberKey(evt) {

    // Only ASCII character in that range allowed
    var ASCIICode = (evt.which) ? evt.which : evt.keyCode
    if (ASCIICode > 31 && (ASCIICode < 48 || ASCIICode > 57))
        return false;
    return true;
}

// Modified Promo Feature 1.0
function notify(type, message) {
    const notify = Metro.notify
    notify.create(message, type, {
        cls: type
    })
}
//
