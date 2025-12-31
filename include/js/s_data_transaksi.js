$(document).ready(function() {

    $('#table-1').dataTable();
    $('#table-2').dataTable();
    getData();
});

function getData() {
    $('#body-table-1').html('<tr class="animated fadeIn"><td colspan="16" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>');
    var Dari = $('#Tgl_Start').val();
    var Sampai = $('#Tgl_End').val();
    var Status = $('#Status').val();

    $.ajax({
        url: 'Data_Transaksi/getData',
        type: "POST",
        data: { Dari: Dari, Sampai: Sampai, Status: Status },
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

function getData2(Id) {
    $('#body-table-2').html('<tr class="animated fadeIn"><td colspan="7" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>');

    $.ajax({
        url: 'Data_Transaksi/getDetail',
        data: { No_Transaksi: Id },
        type: "POST",
        dataType: "JSON",
        success: function(result) {
            $('#table-2').DataTable().destroy(); //Id Tabel
            $('#body-table-2').html(''); //Id Tabel Body
            draw_Detail(result);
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

$(document).on('click', '#open-1', function() {
    $('#detail').addClass('disabled');
});

$(document).on('click', '.detail', function() {
    var tabs = $(".tab-tab").data("materialtabs");
    tabs.openTab($("#detail"));
    $('#detail').removeClass('disabled');

    var No_Transaksi = $(this).attr('dataID');
    getData2(No_Transaksi);
});

function CekBulan(Bulan) {
    var month = "";

    if (Bulan == 1) {
        month = "Jan";
    } else if (Bulan == 2) {
        month = "Feb";
    } else if (Bulan == 3) {
        month = "Mar";
    } else if (Bulan == 4) {
        month = "Apr";
    } else if (Bulan == 5) {
        month = "Mei";
    } else if (Bulan == 6) {
        month = "Jun";
    } else if (Bulan == 7) {
        month = "Jul";
    } else if (Bulan == 8) {
        month = "Agt";
    } else if (Bulan == 9) {
        month = "Sep";
    } else if (Bulan == 10) {
        month = "Okt";
    } else if (Bulan == 11) {
        month = "Nop";
    } else if (Bulan == 12) {
        month = "Des";
    }
    return month;
}

// daftar customer yang pakai HEP + kd_customer dari Note
const HEP_CUSTOMER_IDS = [13420, 13421, 13422];

function draw_data(result) {
    for (i = 0; i < result.length; i++) {
        var No_Transaksi = result[i].No_Transaksi;
        var Tgl_Transaksi = (result[i].Tgl_Transaksi.split('-'));
        var Tahun = Tgl_Transaksi[0];
        var Bulan = Tgl_Transaksi[1];
        var Tgl = Tgl_Transaksi[2];

        var Tanggal = Bulan + '/' + Tgl + '/' + Tahun;
        var Nama_Customer = result[i].Nama_Customer;
        var Id_Customer = result[i].Id_Customer;
        var Nama_Karyawan = result[i].Nama_Karyawan;
        var Nama_Pembayaran = (result[i].Nama_Pembayaran) == null ? '-' : result[i].Nama_Pembayaran;
        var Kode_Bank = (result[i].Kode_Bank) == null ? '-' : result[i].Kode_Bank;
        var Nomor = result[i].Nomor;
        var Kd_Produk = result[i].Kd_Produk;
        var Barcode = (result[i].Barcode) == null ? '-' : result[i].Barcode;
        var Nama_Produk = result[i].Nama_Produk;
        var Qty = result[i].Qty;
        var Keterangan = result[i].Keterangan;
        var Satuan = result[i].Satuan;
        var kd_customer = result[i].kd_customer;
        var kd_gerai = result[i].kd_gerai;
        var warehouse = result[i].warehouse;
        var price_level = result[i].price_level;

        // === Rule lama: mapping customer khusus ke kd_customer lain ===
        if (Id_Customer == 409 && kd_customer == 'C00006') {
            kd_customer = 'C00495';
        }

        // === Rule baru: jika Id_Customer 18815 atau 18820 maka price level HEP ===
        if (HEP_CUSTOMER_IDS.includes(Id_Customer)) {
			price_level = 'HEP';

			// ambil kd_customer dari Note (fallback ke kd_customer lama kalau kosong)
			const noteCustomer = String(result[i].Note || '').trim();
			if (noteCustomer) kd_customer = noteCustomer;
		}

        // nilai numerik untuk harga & diskon
        var Harga = parseFloat(result[i].Harga || 0);
        var Jumlah = parseFloat(result[i].Jumlah || 0);
        var Total_Belanja = parseFloat(result[i].Total_Belanja || 0);
        var Min_Belanja = parseFloat(result[i].Min_Belanja || 0);

        // diskon header / voucher / potong / poin
        var disc_faktur     = parseFloat(result[i].Diskon_Faktur || 0);
        var no_voucher      = result[i].no_voucher;
        var nominal_voucher = parseFloat(result[i].nominal_voucher || 0);
        var diskon_potong   = parseFloat(result[i].diskon_potong || 0);
		let totalDiskonTambahan = nominal_voucher + diskon_potong;


        // Modified Promo Feature 1.0
        const discount2 = result[i].Discount2 ?? '0';

        var Diskon = 0;
        var DiskonRp = 0;
        var TotalHarga = Harga * Qty;

        if (Total_Belanja >= Min_Belanja) {
            Diskon = parseInt(result[i].Discount) + parseInt(result[i].Diskon_Pk);
            DiskonRp = (TotalHarga * Diskon) / 100;
        } else {
            TotalHarga = Harga * Qty;
            Diskon = result[i].Discount;
            DiskonRp = (TotalHarga * Diskon) / 100;
        }

        // Modified Promo Feature 1.0 (diskon bertingkat Discount2)
        const arrDisc = discount2.split('+');
        let disc = 0;

        arrDisc.forEach((element, index) => {
            if (disc === 0) {
                disc = element + '%'
            } else {
                if (index !== arrDisc.length) {
                    disc += '+'
                }
                disc += element + '%'
            }
        });

        var output = '<tr class="row-table">';
        output += '<td>' + Tanggal + '</td>';
        output += '<td>' + kd_gerai + '</td>';
        output += '<td>' + No_Transaksi + '</td>';
        output += '<td> ' + kd_customer + ' </td>';
        output += '<td>' + Kd_Produk + '</td>';
        output += '<td>' + Qty + '</td>';
        output += '<td>' + Satuan + '</td>';
        output += '<td>' + Math.round(Harga) + '</td>';

        // kolom diskon per item (Discount2)
        output += '<td>' + disc + '</td>';

        output += '<td>' + Math.round(Jumlah) + '</td>';
        output += '<td></td>';
        output += '<td>' + warehouse + '</td>';
        output += '<td>' + Keterangan + '</td>';
        output += '<td>FALSE</td>';
        output += '<td></td>';
        output += '<td></td>';

        // =========================
        // Diskon Faktur + Diskon Potong + Voucher 
        // =========================

        let discLabel = disc_faktur + '% + ' + totalDiskonTambahan;

        output += `<td>${discLabel}</td>`;

        // kolom price level
        output += '<td>' + price_level + '</td>';

        output += '</tr>';

        $('#body-table-1').append(output);
    }

    $('#table-1').dataTable({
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

function draw_Detail(result) {
    var no = 1;
    for (i = 0; i < result.length; i++) {

        var Kategori = (result[i].Kategori) == '2' ? 'Paket/Promo' : 'Produk';
        var Kd_Produk = result[i].Kd_Produk;
        var Nama_Produk = result[i].Nama_Produk;
        var Qty = result[i].Qty;
        var Satuan = result[i].Satuan;
        var Harga = result[i].Harga;
        var Harga_r = parseFloat(result[i].Harga).toFixed(0).replace('.', ',');

        var output = '<tr class="row-table">';
        output += '<td>' + no++ + '</td>';
        output += '<td>' + Kategori + '</td>';
        output += '<td>' + Kd_Produk + '</td>';
        output += '<td>' + Nama_Produk + '</td>';
        output += '<td>' + Qty + '</td>';
        output += '<td>' + Satuan + '</td>';
        output += '<td>' + formatRupiah(Harga_r, 'Rp. ') + '</td>';
        output += '</tr>';

        $('#body-table-2').append(output);
    }

    $('#table-2').dataTable();
}

// Action Filter 
$(document).on('click', '.btn-filter', function() {
    getData();
});
