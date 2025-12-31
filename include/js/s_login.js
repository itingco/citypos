$(document).ready(function () {
    $('#login').submit(function (e) {
        e.preventDefault();
        $.toast({
            heading: 'Information',
            text: 'Loading Auth. . .',
            position: 'top-right'
        });

        var formData = $(this).serialize();

        $.ajax({
            url: 'login/authLogin',
            type: "POST",
            dataType: "JSON",
            data: formData,
            success: function (result) {
                if (result.Status == true) {
					sessionStorage.clear();
					//console.log('ini keys storage'+keys)
                    $.toast({
                        heading: 'Information',
                        text: result.Msg,
                        position: 'top-right'
                    });
                    var delay = 1000;
                    setTimeout(function () {
                        window.location = 'Home';
							
						
						
                    }, delay);
                } else {
                    $.toast({
                        heading: 'Error',
                        text: result.Msg,
                        position: 'top-right'
                    });
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                $.toast({
                    heading: 'Error',
                    text: 'Tidak Diketahui, Hubungin Admin !!!',
                    position: 'top-right'
                });
            }
        });
    });
});
