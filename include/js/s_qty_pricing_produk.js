
// Variabel global untuk kode produk saat lihat detail
let selectedProductCode = "";

// ============================
// ON READY
// ============================
$(document).ready(function () {
    // Inisialisasi DataTable
    $('#table-produk').DataTable();

    // Jalankan getData saat load
    getData();

    // Import Excel submit (kalau form-import dipakai)
    $('#form-import').on('submit', function (e) {
        e.preventDefault();
        let formData = new FormData(this);

        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function () {
                $('#btn-proses-import').addClass('loading disabled').text('Memproses...');
            },
            success: function (response) {
                $('#btn-proses-import').removeClass('loading disabled').html('<i class="mif-cogs"></i> Proses');
                try {
                    const res = typeof response === "string" ? JSON.parse(response) : response;
                    alert(res.msg);
                    if (res.status) {
                        getData(); // reload data
                    }
                } catch (e) {
                    alert('Respon server tidak valid!');
                }
            },
            error: function () {
                $('#btn-proses-import').removeClass('loading disabled').html('<i class="mif-cogs"></i> Proses');
                alert("Terjadi kesalahan saat mengunggah file!");
            }
        });
    });

    // Trigger klik file input
    $('#file-upload').on('change', function () {
        const fileName = $(this).val().split('\\').pop();
        if (fileName) {
            $('#label-import-text').text(fileName);
            $('#btn-proses-import').prop('disabled', false);
        }
    });

    // Close modal when clicking the close icon (top-right)
    $('.close.icon').on('click', function() {
        $('#modal-detail-harga').modal('hide');
    });

    // Close modal when clicking the close button (bottom)
    $('#btn-close-modal').on('click', function() {
        $('#modal-detail-harga').modal('hide');
    });

    // Close modal when clicking outside the modal
    $('.ui.modal').on('click', function(e) {
        if ($(e.target).hasClass('ui modal')) {
            $(this).modal('hide');
        }
    });
});

// ============================
// GET DATA PRODUK
// ============================
function getData() {
    $('#body-table-produk').html(`
        <tr class="animated fadeIn">
            <td colspan="4" class="text-center">
                <img src="${base_url}file/app/gif/loading-2.gif" alt="Loading..." width="30"> Memuat data...
            </td>
        </tr>
    `);

    $.ajax({
        url: 'Qty_Pricing_Produk/getData',        
        type: "POST",
        dataType: "JSON",
        success: function (result) {
            if (result.length > 0) {
                $('#table-produk').DataTable().destroy();
                $('#body-table-produk').html('');

                let nomor = 1;
                result.forEach((item) => {
                    let row = `
                        <tr>
                            <td>${nomor++}</td>
                            <td>${item.kd_produk}</td>
                            <td>${item.nama_produk ?? '-'}</td>
                            <td>
                                <button class="ui button mini blue" onclick="openDetailHarga('${item.kd_produk}')">
                                    <i class="mif-eye"></i> Detail Harga
                                </button>
                            </td>
                        </tr>
                    `;
                    $('#body-table-produk').append(row);
                });

                $('#table-produk').DataTable(); // Re-inisialisasi DataTable
            } else {
                $('#body-table-produk').html(`
                    <tr><td colspan="4" class="text-center">Tidak ada data tersedia</td></tr>
                `);
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {
            $('#body-table-produk').html(`
                <tr><td colspan="4" class="text-center text-danger">
                Gagal mengambil data, hubungi admin!</td></tr>
            `);
            console.error("Error:", textStatus, errorThrown);
        }
    });
}

function formatRupiahClean(angka) {
    if (!angka || angka === "0" || angka === 0) return "Rp 0";

    angka = parseFloat(angka);         // convert ke number
    angka = Math.round(angka);         // buang decimal 8000.0000 → 8000

    return "Rp " + angka.toLocaleString('id-ID');
}


// ============================
// DETAIL LEVEL HARGA
// ============================
function openDetailHarga(kode_produk) {
    $('#judul-produk').text('Detail Harga - ' + kode_produk);
    $('#kode-produk-detail').text(kode_produk);

    $('#body-level-harga').html(`
        <tr class="text-center">
            <td colspan="4">
                <img src="${base_url}file/app/gif/loading-2.gif" alt="Loading..." width="30" />
                Memuat data...
            </td>
        </tr>
    `);

    $.ajax({
        url:  'Qty_Pricing_Produk/getLevelHargaByKode',
        type: "POST",
        dataType: "JSON",
        data: { kode_produk },
        success: function(response) {
            $('#body-level-harga').empty();

            if (response.status === true && response.data.length > 0) {
                response.data.forEach((item) => {

                    // max_qty null/0 → tampilkan sebagai ∞
                    const maxQtyText = (item.max_qty === null || item.max_qty === 0)
                        ? '∞'
                        : item.max_qty;

                    // tentukan harga sesuai price_level
                    let hargaRow = 0;
                    if (item.price_level === 'HET') {
                        hargaRow = item.Harga_HET ?? item.harga ?? item.price ?? 0;
                    } else if (item.price_level === 'HED') {
                        hargaRow = item.Harga_HED ?? item.harga ?? item.price ?? 0;
                    } else if (item.price_level === 'HEN') {
                        hargaRow = item.Harga_HEN ?? item.harga ?? item.price ?? 0;
                    } else {
                        // fallback kalau ada level lain
                        hargaRow = item.harga ?? item.price ?? 0;
                    }

                    const hargaTampil = formatRupiahClean(hargaRow);

                    let row = `
                        <tr>
                            <td class="center">${item.min_qty}</td>
                            <td class="center">${maxQtyText}</td>
                            <td class="center">${item.price_level ?? '-'}</td>
                            <td class="right">${hargaTampil}</td>
                        </tr>
                    `;
                    $('#body-level-harga').append(row);
                });
            } else {
                $('#body-level-harga').html(`
                    <tr><td colspan="4" class="text-center">Tidak ada level harga</td></tr>
                `);
            }
        },
        error: function(xhr, status, error) {
            $('#body-level-harga').html(`
                <tr><td colspan="4" class="text-center text-danger">Gagal memuat data!</td></tr>
            `);
            console.error("Error fetching price levels:", error);
        }
    });

    $('#modal-detail-harga').modal('show');
}


function importExcelHarga() {
    let fileInput = $('#file-upload')[0];

    if (fileInput.files.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Oops!',
            text: 'Silakan pilih file Excel terlebih dahulu!'
        });
        return;
    }

    let formData = new FormData();
    formData.append('excel_file', fileInput.files[0]);

    $.ajax({
        url: 'Qty_Pricing_Produk/import_harga',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        beforeSend: function () {
            $('#btn-proses-import')
                .addClass('loading disabled')
                .html('<i class="mif-spinner4 mif-ani-spin"></i> Memproses...');
        },
        success: function (response) {
            $('#btn-proses-import')
                .removeClass('loading disabled')
                .html('<i class="mif-cogs"></i> Proses');

            try {
                const res = typeof response === 'string' ? JSON.parse(response) : response;

                if (res.Status === true) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: res.Msg
                    });

                    // Reset input dan tombol
                    $('#file-upload').val('');
                    $('#label-import-text').text('Pilih file Excel...');
                    $('#btn-proses-import').prop('disabled', true);

                    // Reload data
                    getData();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: res.Msg || 'Import gagal. Coba lagi.'
                    });
                }
            } catch (e) {
                console.error(e);
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Respon server tidak valid!'
                });
            }
        },
        error: function () {
            $('#btn-proses-import')
                .removeClass('loading disabled')
                .html('<i class="mif-cogs"></i> Proses');
            Swal.fire({
                icon: 'error',
                title: 'Kesalahan!',
                text: 'Terjadi kesalahan saat mengunggah file!'
            });
        }
    });
}
