var method_1 = "";

$(document).ready(function() {
    $('#table-1').dataTable();
    getData();

    // Ajax Add dan Edit
    $('#form').submit(function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        var url;

        if (method_1 == 'Add') {
            url = 'Customer/saveData';
        } else {
            url = 'Customer/editData';
        }

        $('.btn-simpan')[0].disabled = true;
        $.ajax({
            url: url,
            type: "POST",
            dataType: "JSON",
            data: formData,
            success: function(result) {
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
                    setTimeout(function() {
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
            error: function(jqXHR, textStatus, errorThrown) {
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
function cekButton() {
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
    $('#body-table-1').html('<tr class="animated fadeIn"><td colspan="7" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>');
    cekButton();

    $.ajax({
        url: 'Customer/getData',
        type: "POST",
        dataType: "JSON",
        success: function(result) {
            $('#table-1').DataTable().destroy(); //Id Tabel
            $('#body-table-1').html(''); //Id Tabel Body
            draw_data(result);
        },
        error: function(jqXHR, textStatus, errorThrown) {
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

$(document).on('click', '.btn-Tambah', function() {
    method_1 = 'Add';
    $('#modal-1').modal('show');
})

$(document).on('click', '.btn-Edit', function() {
    method_1 = 'Edit';
    var Id = $('input[type=checkbox]:checked').val();
    $('#modal-1').modal('show');

    $.ajax({
        url: 'Customer/getEdit/' + Id,
        type: "POST",
        dataType: "JSON",
        success: function(result) {
            var Nilai_Plafond = parseFloat(result[0].Nilai_Plafond).toFixed(0).replace('.', ',');

            var tgl = (result[0].Tgl_Bergabung).split(' ');

            $('#Id').val(result[0].Id);
            $('#Nama').val(result[0].Nama);
            $('#No_Telp').val(result[0].No_Telp);
            $('#Pekerjaan').val(result[0].Pekerjaan);
            $('#Alamat').val(result[0].Alamat);
            ($('#Jk').data('select')).val(result[0].Jk);
            ($('#Tgl_Bergabung').data('calendarpicker')).val(tgl[0]);
            ($('#Status').data('select')).val(result[0].Status);
            $('#Kota').val(result[0].Kota);
            $('#Keterangan').val(result[0].Keterangan);
            ($('#Id_Tipe').data('select')).val(result[0].Id_Tipe);
            $('#Nilai_Plafond').val(Nilai_Plafond);
        },
        error: function(jqXHR, textStatus, errorThrown) {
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

$(document).on('click', '.btn-Hapus', function() {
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
                url: 'Customer/deleteData',
                data: { array: array },
                type: "POST",
                dataType: "JSON",
                success: function(result) {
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
                error: function(jqXHR, textStatus, errorThrown) {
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



$(document).on('click', '.row-table', function() {
    // console.log($(this).find('input[name="pilih[]"]'));
    $(this).find('input[name="pilih[]"]')[0].checked ^= 1;

    cekButton();
})

function draw_data(result) {
    for (i = 0; i < result.length; i++) {
        var Id = result[i].Id;
        var Nama = result[i].Nama;
        var No_Telp = result[i].No_Telp;
        var Tgl_Bergabung = result[i].Tgl_Bergabung;
        var Alamat = result[i].Alamat;
        var Kota = result[i].Kota;
        var Nama_Tipe = result[i].Nama_Tipe;
        var Nilai_Plafond = parseFloat(result[i].Nilai_Plafond).toFixed(0).replace('.', ',');
        const totalBelanja = parseFloat(result[i].TotalBelanja).toFixed(0).replace('.', ',');
        // var Jam_Pulang = (result[index].Jam_Pulang) == '00:00:00' ? '-' : result[index].Jam_Pulang;


        var output = '<tr class="row-table">';
        output += '<td class="text-center"><input type="checkbox" data-role="checkbox" class="pilih" name="pilih[]" value="' + Id + '"></td>';
        output += '<td>' + Nama + '</td>';
        output += '<td>' + No_Telp + '</td>';
        output += '<td>' + Tgl_Bergabung + '</td>';
        output += '<td>' + Alamat + '</td>';
        output += '<td>' + Nama_Tipe + '</td>';
        output += '<td>' + totalBelanja + '</td>';
        output += '<td>' + formatRupiah(totalBelanja, 'Rp. ') + '</td>';
        output += '<td>' + formatRupiah(Nilai_Plafond, 'Rp. ') + '</td>';
        output += `<td class="text-center">
            <a href="#" class="p-5"><span class=mif-more-vert></span></a>
            <ul class="d-menu text-left" data-role="dropdown">
				<li onclick="showTransaksi(${Id});"><a href="#"><span>Daftar Trasaksi</span></a></li>
            </ul>
        </td>`;
        output += '</tr>';

        $('#body-table-1').append(output);
    }

    $('#table-1').dataTable();
}

function showTransaksi(id) {
    $('#table-transaksi').dataTable();
    $('#body-table-transaksi').html('<tr class="animated fadeIn"><td colspan="7" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>');
    $.ajax({
        url: 'Customer/getTransaksi/' + id,
        type: "GET",
        dataType: "JSON",
        success: function(result) {
            $('#modal-transaksi').modal('show');
            $('#table-transaksi').DataTable().destroy(); //Id Tabel
            $('#body-table-transaksi').html(''); //Id Tabel Body
            console.log(result)
            draw_transaksi(result)
        },
        error: function(jqXHR, textStatus, errorThrown) {
            Swal.fire({
                position: 'top-end',
                type: 'error',
                title: 'Tidak Diketahui, Hubungin Admin !!!',
                showConfirmButton: false,
                timer: 1000
            });
        }
    })
}

function draw_transaksi(datas) {
    console.log(datas)
    console.log(datas.length)
    for (let index = 0; index < datas.length; index++) {
        const element = datas[index];
        console.log(element)
        const noTransaksi = element.No_Transaksi
        const tglTransaksi = element.Tgl_Transaksi
        const totalBelanja = parseFloat(element.total_belanja).toFixed(0).replace('.', ',');

        let output = '<tr class="row-table">';
        output += '<td class="text-center"><input type="checkbox" data-role="checkbox" class="pilih" name="pilih[]" value="' + Id + '"></td>';
        output += '<td>' + noTransaksi + '</td>';
        output += '<td>' + tglTransaksi + '</td>';
        output += '<td>' + formatRupiah(totalBelanja, 'Rp. ') + '</td>';
        output += '</tr>';

        $('#body-table-transaksi').append(output);
    }
    $('#table-transaksi').dataTable({
        dom: 'Bfrtip',
        buttons: [{
                text: 'Export CSV',
                extend: 'csvHtml5',
                fieldSeparator: ';',
                fieldBoundary: '',
                extension: '.csv',
                header: false
            },
            {
                text: 'Export Excel',
                extend: 'excel'
            }
        ]
    });
}
