var method_1 = "";
var method_2 = "";
var modalparrent = "";
var btnCari = [
    {
        html: "<span class='cariProduk'>cari</span>",
        cls: "cariProduk"
    }
];


$(document).ready(function() {
    new AutoNumeric('#saldo_awal', {
        digitGroupSeparator: ',',
        decimalCharacter: '.',
        decimalPlaces: 0,
        minimumValue: '0',
        modifyValueOnWheel: false
    });

    new AutoNumeric('#saldo_akhir', {
        digitGroupSeparator: ',',
        decimalCharacter: '.',
        decimalPlaces: 0,
        minimumValue: '0',
        modifyValueOnWheel: false
    });
});

$(document).ready(function() {
	$('.datepicker').datepicker({
		format: 'dd-mm-yyyy',
		autoclose: true,
		todayHighlight: true
	});
});

// $(document).ready(function() {
//     var today = new Date();
//     var formattedToday = today.getFullYear() + '-' + 
//                          String((today.getMonth() + 1)).padStart(2, '0') + '-' + 
//                          String(today.getDate()).padStart(2, '0');

//     $('#tgl_transaksi').val(formattedToday); 
//     $('#tgl_transaksi').attr('min', formattedToday);
//     $('#tgl_transaksi').attr('max', formattedToday);
// });

$(document).ready(function () {
    // Ambil tanggal hari ini dalam format dd/mm/yyyy
    var today = new Date();
    var dd = String(today.getDate()).padStart(2, '0');
    var mm = String(today.getMonth() + 1).padStart(2, '0'); // Januari = 0
    var yyyy = today.getFullYear();
    var formattedToday = dd + '/' + mm + '/' + yyyy;

    // Set value input tanggal
    $('#tgl_transaksi').val(formattedToday);

    // Nonaktifkan calendarpicker agar tidak bisa dibuka
    $('#tgl_transaksi').attr('readonly', true);
    
    // Jika kamu mau benar-benar disable inputan agar tidak klik sama sekali:
    // $('#tgl_transaksi').prop('disabled', true); // Tapi ini akan abaikan validate
});



$(document).on('click', '.pilih-1', function () {
    cekButton(1);
});

$(document).ready(function () {
    $('#table-1').dataTable();
    $('#table-2').dataTable();
    $('#table-3').dataTable();
    getData();

    // Ajax Add dan Edit
    $('#form-1').submit(function (e) {
        e.preventDefault();

        var formData = {
            tgl_transaksi: $('#tgl_transaksi').val(),
            saldo_awal: $('#saldo_awal').val(),
            saldo_akhir: $('#saldo_akhir').val(),
            status: $('#status').val()
        };

        // Cek apakah mode Add atau Edit berdasarkan keberadaan ID
        if (method_1 === 'Edit') {
            formData.id = $('#id').val(); // Pastikan ID dikirim untuk edit
        }

        var url = method_1 === 'Add' ? 'Open_Closing_Saldo/saveData' : 'Open_Closing_Saldo/editData';

        $('.btn-simpan-1')[0].disabled = true;

        $.ajax({
            url: url,
            type: "POST",
            dataType: "JSON",
            data: formData,
            success: function (result) {
                if (result.Status === true) {
                    alertSuccess(result.Msg);
                    setTimeout(function () {
                        $('#modal-1').modal('hide');
                        getData();
                    }, 100);
                } else {
                    alertFailed(result.Msg);
                }
                $('.btn-simpan-1')[0].disabled = false;
            },
            error: function () {
                $('.btn-simpan-1')[0].disabled = false;
                alertFailed('Terjadi kesalahan, hubungi admin!');
            }
        });
    });
});


function getData() {
    $('#body-table-1').html(
        '<tr class="animated fadeIn">' +
        '<td colspan="7" class="text-center">' +
        '<img src="file/app/gif/loading-2.gif" alt="Loading...">' +
        '</td></tr>'
    );

    cekButton(1);

    $.ajax({
        url: 'Open_Closing_Saldo/getData',
        type: "POST",
        dataType: "JSON",
        success: function (result) {
            if (result.length > 0) {
                $('#table-1').DataTable().destroy(); // Reset DataTable
                $('#body-table-1').html(''); // Kosongkan tabel sebelum menambahkan data baru
                draw_data(result);
            } else {
                $('#body-table-1').html(
                    '<tr><td colspan="7" class="text-center">Tidak ada data tersedia</td></tr>'
                );
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {
            $('#body-table-1').html(
                '<tr><td colspan="7" class="text-center text-danger">' +
                'Gagal mengambil data, hubungi admin!</td></tr>'
            );
            console.error("Error:", textStatus, errorThrown);
        }
    });
}

$(document).on('click', '.btn-Tambah-1', function () {
    modalparrent = "1";
    method_1 = 'Add';
    $('#form-1').trigger('reset');
    $('#status').val('').trigger('change');
    $('#modal-1').modal('show');
});

$(document).on('click', '.btn-Edit-1', function () {
    debugger;
    modalparrent = "1";
    method_1 = 'Edit';
    
    var id = $('input[name="pilih-1[]"]:checked').val();
    
    if (!id) { // Cek jika ID tidak dipilih
        alertFailed('Pilih data terlebih dahulu!');
        return;
    }

    $('#modal-1').modal('show');

    $.ajax({
        url: 'Open_Closing_Saldo/getEditData/',
        type: "POST",
        data: { Id: id },
        dataType: "JSON",
        success: function (result) {
            console.log(result);
            
            if (result.length > 0) {
                $('#id').val(result[0].id);
                
                if (result[0].tgl_transaksi) {
					let dateParts = result[0].tgl_transaksi.split('-'); 
					let formattedDate = `${dateParts[0]}-${dateParts[1]}-${dateParts[2]}`; 
					$('#tgl_transaksi').val(formattedDate);
				}
				
                $('#saldo_awal').val(result[0].saldo_awal);
				$('#saldo_akhir').val(result[0].saldo_akhir);


                let statusValue = result[0].status.trim().toUpperCase(); 
                $('#status').val(statusValue);

                $('#status').trigger('change').trigger('input'); 
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {
            alertFailed('Tidak Diketahui, Hubungi Admin !!!');
        }
    });
});

$(document).on('click', '.btn-close-transaksi', function () {
    var id = $(this).data('id'); // Ambil ID transaksi dari atribut data-id

    Swal.fire({
        title: 'Are You Sure?',
        text: 'Close This Transaction?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, close it!'
    }).then((result) => {
        if (result.value) {
            $.ajax({
                url: 'Open_Closing_Saldo/closeTransaksi', // URL untuk close transaksi
                type: "POST",
                dataType: "JSON",
                data: { id: id }, // Kirim ID transaksi
                success: function (result) {
                    if (result.Status === true) {
                        Swal.fire({
							position: 'top-end',
							icon: 'success',
							title: result.Msg,
							showConfirmButton: false,
							timer: 1000
						}).then((result) => {
							console.log(result); // DEBUG: cek apa hasil dari Swal
							location.reload();   // Langsung reload
						});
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
                error: function (jqXHR, textStatus, errorThrown) {
                    Swal.fire({
                        position: 'top-end',
                        icon: 'error',
                        title: 'Terjadi kesalahan, hubungi admin!',
                        showConfirmButton: false,
                        timer: 1000
                    });
                }
            });
        } else {
            Swal.fire({
                position: 'top-end',
                icon: 'info',
                title: 'Transaction remains open...',
                showConfirmButton: false,
                timer: 1000
            });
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
                url: 'Open_Closing_Saldo/deleteData',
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


function formatDate(dateString) {
    if (!dateString) return ''; // Jika tanggal kosong, return kosong
    
    console.log("Sebelum Format:", dateString); // Debugging
    
    var date = new Date(dateString);
    if (isNaN(date.getTime())) {
        console.error("Format tanggal tidak valid:", dateString);
        return dateString; // Jika format tidak valid, kembalikan nilai asli
    }
    
    var day = String(date.getDate()).padStart(2, '0'); // Pastikan dua digit
    var month = String(date.getMonth() + 1).padStart(2, '0'); // Bulan dimulai dari 0
    var year = date.getFullYear();

    var formattedDate = `${day}-${month}-${year}`;
    console.log("Sesudah Format:", formattedDate); // Debugging
    
    return formattedDate;
}

function draw_data(result) {
    $('#body-table-1').empty(); // Bersihkan tabel sebelum menambahkan data baru

    for (let i = 0; i < result.length; i++) {
        var Id = result[i].id;
        var tgl_transaksi = formatDate(result[i].tgl_transaksi); // Format tanggal

        // Format saldo_awal & saldo_akhir ke #,##0
        var saldo_awal = parseFloat(result[i].saldo_awal || 0).toLocaleString('en-US', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        });

        var saldo_akhir = parseFloat(result[i].saldo_akhir || 0).toLocaleString('en-US', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        });

        var status = result[i].status;

        var output = '<tr class="row-table">';
        output += '<td class="text-center"><input type="checkbox" data-role="checkbox" class="pilih-1" name="pilih-1[]" value="' + Id + '"></td>';
        output += '<td class="center">' + tgl_transaksi + '</td>'; // Format DD-MM-YYYY
        output += '<td class="center">' + saldo_awal + '</td>'; // Format #,##0
        output += '<td class="center">' + saldo_akhir + '</td>'; // Format #,##0
        output += '<td class="center">' + status + '</td>';

        // Tombol aksi dengan ikon
        output += '<td class="center">';
        output += '<div class="btn-group" style="display: flex; gap: 10px; justify-content: center;">';

        output += '<button class="btn-close-transaksi ui button small red" data-id="' + Id + '" title="Close Transaksi">';
        output += '<i class="mif-lock"></i>';
        output += '</button>';

        // Tambahkan kondisi untuk menonaktifkan btn-pos jika statusnya "close"
        if (status.toLowerCase() === 'close') {
            output += '<button class="btn-pos ui button small blue"  title="POS" disabled>';
        } else {
            output += '<button class="btn-pos ui button small blue"  title="POS">';
        }
        output += '<i class="mif-cart"></i>';
        output += '</button>';

        output += '</div>';
        output += '</td>';

        output += '</tr>';
        $('#body-table-1').append(output);
    }

    $('#table-1').dataTable();

    $('.btn-pos:not(:disabled)').on('click', function() {       
        window.location.href = 'Transaksi';
    });
}





