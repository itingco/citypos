var method_1 = "";
var method_2 = "";
var modalparrent = "";
var btnCari = [
    {
        html: "<span class='cariProduk'>cari</span>",
        cls: "cariProduk"
    }
];

$(document).ready(function () {

    $('#table-1').dataTable();
    $('#table-2').dataTable();
    $('#table-3').dataTable();
    getData();

    // Ajax Add dan Edit
    $('#form-1').submit(function (e) {
        e.preventDefault();
        var formData = $(this).serialize();
        var url;

        if (method_1 == 'Add') {
            url = 'Gerai/saveData';
        } else {
            url = 'Gerai/editData';
        }

        $('.btn-simpan-1')[0].disabled = true;
        $.ajax({
            url: url,
            type: "POST",
            dataType: "JSON",
            data: formData,
            success: function (result) {
                if (result.Status == true) {
                    alertSuccess(result.Msg);

                    var delay = 100;
                    setTimeout(function () {
                        $('#modal-1').modal('hide');
                        getData();
                    }, delay);
                } else {
                    alertFailed(result.Msg);
                }

                $('.btn-simpan-1')[0].disabled = false;
            },
            error: function (jqXHR, textStatus, errorThrown) {
                $('.btn-simpan-1')[0].disabled = false;
                alertFailed('Tidak Diketahui, Hubungin Admin !!!');
            }
        });
    });
    // Akhir Ajax

   
})

function getData() {
    $('#body-table-1').html('<tr class="animated fadeIn"><td colspan="7" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>');
    cekButton(1);

    $.ajax({
        url: 'Gerai/getData',
        type: "POST",
        dataType: "JSON",
        success: function (result) {
            $('#table-1').DataTable().destroy(); //Id Tabel
            $('#body-table-1').html(''); //Id Tabel Body
            draw_data(result);
        },
        error: function (jqXHR, textStatus, errorThrown) {
            alertFailed('Tidak Diketahui, Hubungin Admin !!!');
        }
    });
}



$(document).on('click', '.btn-Tambah-1', function () {
    modalparrent = "1";
    method_1 = 'Add';
    $('#modal-1').modal('show');
});
$(document).on('click', '.btn-Tambah-2', function () {
    modalparrent = "2";
    method_2 = 'Add';
    $('#modal-2').modal('show');
});

$(document).on('click', '.btn-Edit-1', function () {
    modalparrent = "1";
    method_1 = 'Edit';
    var Id = $('input[name="pilih-1[]"]:checked').val();
    $('#modal-1').modal('show');

    $.ajax({
        url: 'Gerai/getEditData/',
        type: "POST",
        data: { Id: Id },
        dataType: "JSON",
        success: function (result) {
			console.log(result)
			

            $('#id_gerai').val(result[0].id_gerai);
            $('#kd_gerai').val(result[0].kd_gerai);
            $('#nama_gerai').val(result[0].nama_gerai);
			$('#kota').val(result[0].Kota);
			$('#provinsi').val(result[0].Provinsi);
			$('#telp1').val(result[0].Telp_1);
			$('#telp2').val(result[0].Telp_2);
			$('#ig').val(result[0].Medsos_Ig);
			$('#yt').val(result[0].Medsos_Yt);
			$('#greeting').val(result[0].Greeting_text);
			$('#alamat').val(result[0].alamat);
			$('#kd_customer').val(result[0].kd_customer);
			$('#warehouse').val(result[0].warehouse);
			
              
        },
        error: function (jqXHR, textStatus, errorThrown) {
            alertFailed('Tidak Diketahui, Hubungin Admin !!!');
        }
    });
});


$(document).on('click', '.btn-Hapus-1', function () {
    var array = [];
    var checkboxes = document.querySelectorAll('input[name="pilih-1[]"]:checked');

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
                url: 'Gerai/deleteData',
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
                    alertFailed('Tidak Diketahui, Hubungin Admin !!!');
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

$(document).on('click', '.btn-Hapus-2', function () {
    var array = [];
    var checkboxes = document.querySelectorAll('input[name="pilih-2[]"]:checked');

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
                url: 'Bonus_Item/deleteDetail',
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
                                getData2($('#Id_Parrent').val());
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
                                getData2($('#Id_Parrent').val());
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
// $(document).on('click', '.row-table', function () {
//     // console.log($(this).find('input[name="pilih[]"]'));
//     $(this).find('input[name="pilih[]"]')[0].checked ^= 1;

//     cekButton();
// });

$(document).on('click', '.pilih-1', function () {
    cekButton(1);
});
$(document).on('click', '.pilih-2', function () {
    cekButton(2);
});
$(document).on('click', '#open-1', function () {
    $('#detail').addClass('disabled');
});

$(document).on('click', '.cariProduk', function () {
    var dialog = $('.dialog').data('dialog');

    dialog.open();
});

$(document).on('click', '.pilih-produk', function () {
    var dialog = $('.dialog').data('dialog');
    var Kd_Produk = $(this).attr('dataID');
    var Nama = $(this).attr('dataNama');

    if (modalparrent == "1") {
        $('#Kd_Produk').val(Kd_Produk);
        $('#Nama').val(Nama);
    } else {
        $('#Kode_Produk').val(Kd_Produk);
        $('#Nama_Produk').val(Nama);
    }
    dialog.close();
});

$(document).on('click', '.detail', function () {
    var tabs = $(".tab-tab").data("materialtabs");
    tabs.openTab($("#detail"));
    $('#detail').removeClass('disabled');

    var Id = $(this).attr('dataID');
    $('#Id_Parrent').val(Id);
    getData2(Id);
});



function draw_data(result) {
    for (i = 0; i < result.length; i++) {

        var Id = result[i].id_gerai;
        var kode = result[i].kd_gerai;
        var nama_gerai = result[i].nama_gerai;
		var alamat = result[i].alamat;
		var kd_customer = result[i].kd_customer;
		var warehouse = result[i].warehouse;
		var provinsi = result[i].Provinsi;
		var medsos = result[i].Medsos_Ig;
		var telp1 = result[i].Telp_1;
		var telp2 = result[i].Telp_2;
		var text = result[i].Greeting_text;
		// var Status = (result[i].status) == 1 ? "Aktif" : "Non-Aktif";

        // var min_belanja = parseFloat(result[i].min_belanja).toFixed(0).replace('.', ',');
		// var max_belanja = parseFloat(result[i].max_belanja).toFixed(0).replace('.', ',');

        var output = '<tr class="row-table">';
        output += '<td class="text-center"><input type="checkbox" data-role="checkbox" class="pilih-1" name="pilih-1[]" value="' + Id + '"></td>';
        // output += '<td>' + no_voucher + '</td>';
		output += '<td>' + kode + '</td>';
		output += '<td>' + kd_customer + '</td>';
		output += '<td>' + nama_gerai + '</td>';
		output += '<td>' + warehouse + '</td>';
        output += '<td>' + alamat + '</td>';
       	// output += '<td>' + kota + '</td>';
		// output += '<td>' + provinsi + '</td>';
		output += '<td>' + medsos + '</td>';
		output += '<td>' + telp1 + '</td>';
		output += '<td>' + telp2 + '</td>';
		output += '<td>' + text + '</td>';
        // output += '<td><a href="#tab-2" class="button detail" dataID="' + Id + '">Detail</a></td>';
        output += '</tr>';

        $('#body-table-1').append(output);
    }

    $('#table-1').dataTable();
}


