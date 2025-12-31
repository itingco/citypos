// file: assets/js/s_all_void.js
const baseUrl = $('meta[name="base-url"]').attr('content');

$(document).ready(function () {
    loadVoidData();
});

function loadVoidData() {
    $('#tblVoidReason tbody').html(`
        <tr>
            <td colspan="8" class="text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </td>
        </tr>
    `);

    $.ajax({
        url: baseUrl + 'All_Void/getData',
        type: 'GET',
        dataType: 'JSON',
        success: renderVoidTable,
        error: function () {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Tidak bisa mengambil data pengajuan void.'
            });
        }
    });
}

// ==========================
// Render Table
// ==========================
function renderVoidTable(data) {
    const tbody = $('#tblVoidReason tbody');
    tbody.empty();

    if (!data || data.length === 0) {
        tbody.html('<tr><td colspan="11" class="text-center">Tidak ada data void reason</td></tr>');
        return;
    }

    data.forEach((item, index) => {
        const statusVal = parseInt(item.status);
        const statusHtml =
            statusVal === 1 ? 'Approved' :
            statusVal === 2 ? 'Rejected' :
            'Pending';

        // kolom aksi hanya saat PENDING
        let aksi = '-';
        if (statusVal === 0) {
            aksi = `
                <button class="btn btn-sm btn-success"
                        onclick="approveVoid('${item.no_transaksi}')"
                        title="Approve">
                    <i class="mif-checkmark"></i>
                </button>
                <button class="btn btn-sm btn-danger"
                        onclick="rejectVoid('${item.no_transaksi}')"
                        title="Tolak">
                    <i class="mif-cross"></i>
                </button>
            `;
        }

        // tampilkan alasan ditolak hanya jika status=2 (Rejected)
        const alasanDitolak = (statusVal === 2 ? (item.alasan_approved || '-') : '-');

        tbody.append(`
            <tr>
                <td class="text-center">${index + 1}</td>
                <td class="text-center">${item.no_transaksi || '-'}</td>
                <td>${item.alasan || '-'}</td>
                <td class="text-center">${item.nama_gerai || '-'}</td>
                <td class="text-center">${item.created_name || '-'}</td>
                <td class="text-center">${formatTanggal(item.created_at)}</td>
                <td class="text-center">${item.updated_name || '-'}</td>
                <td class="text-center">${formatTanggal(item.updated_at)}</td>
                <td>${alasanDitolak}</td>
                <td class="text-center">${statusHtml}</td>
                <td class="text-center">${aksi}</td>
            </tr>
        `);
    });

    if ($.fn.DataTable.isDataTable('#tblVoidReason')) {
        $('#tblVoidReason').DataTable().destroy();
    }
    $('#tblVoidReason').DataTable({
        responsive: true,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data per halaman",
            zeroRecords: "Tidak ada data ditemukan",
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            infoEmpty: "Tidak ada data tersedia",
            infoFiltered: "(difilter dari _MAX_ total data)"
        },
        dom: 'Bfrtip',
        buttons: [
            { text: 'Export Excel', extend: 'excelHtml5' }
        ],
        columnDefs: [
            { targets: [0,10], orderable: false }, // No & Aksi non-sort
        ]
    });
}


function approveVoid(no_transaksi) {
    Swal.fire({
        title: 'Approve & Batalkan Transaksi',
        text: "Yakin ingin approve & batalkan transaksi ini?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Approve',
        cancelButtonText: 'Batal',
        showLoaderOnConfirm: true,
        allowOutsideClick: () => !Swal.isLoading(),
        preConfirm: () => {
            // kembalikan jqXHR (Promise) langsung
            return $.ajax({
                url: baseUrl + 'All_Void/approve',
                type: 'POST',
                dataType: 'json',
                data: { no_transaksi }
            }).catch((xhr) => {
                // tampilkan error tanpa menutup modal
                const resp = xhr.responseJSON || {};
                const msg =
                    resp.Msg ||
                    xhr.responseText ||
                    'Error: Terjadi kesalahan server';
                Swal.showValidationMessage(msg);
                // throw agar Swal tetap di modal (tidak lanjut ke .then)
                throw new Error(msg);
            });
        }
    }).then((result) => {
        // kalau user batal, jangan apa-apa
        if (!result) return;

        const { Status, Msg } = result.value || {};
        if (Status) {
            Swal.fire("Berhasil", Msg || "Transaksi berhasil di-approve.", "success")
                .then(() => location.reload());
        } else {
            Swal.fire("Gagal", Msg || "Gagal approve transaksi", "error")
                .then(() => location.reload());
        }
    });
}


// ==========================
// Reject
// ==========================
function rejectVoid(no_transaksi) {
	debugger;
    Swal.fire({
        title: 'Tolak Pengajuan Void',
        input: 'textarea',
        inputLabel: 'Alasan Penolakan',
        inputPlaceholder: 'Tuliskan alasan kenapa pengajuan void ini ditolak...',
        inputAttributes: { 'aria-label': 'Alasan penolakan' },
        showCancelButton: true,
        confirmButtonText: 'Tolak',
        cancelButtonText: 'Batal',
        showLoaderOnConfirm: true,
        allowOutsideClick: () => !Swal.isLoading(),
        inputValidator: (value) => {
            if (!value) return 'Alasan penolakan wajib diisi!';
        },
        preConfirm: (alasan) => {
            return new Promise((resolve, reject) => {
                $.ajax({
                    url: baseUrl + 'All_Void/reject',
                    type: 'POST',
                    dataType: 'json',
                    data: { 
                        no_transaksi: no_transaksi,
                        alasan_reject: alasan
                    },
                    success: function (r) {
                        resolve(r);
                    },
                    error: function () {
                        resolve({ Status: false, Msg: "Error: Terjadi kesalahan server" });
                    }
                });
            });
        }
    }).then((result) => {
        if (result) {
            if (result.value.Status) {
                Swal.fire("Berhasil", result.value.Msg || "Pengajuan void berhasil ditolak.", "success")
                    .then(() => location.reload());
            } else {
                Swal.fire("Gagal", result.value.Msg || "Gagal menolak pengajuan", "error")
                    .then(() => location.reload());
            }
        }
    });
}

function formatTanggal(tanggal) {
    if (!tanggal) return '-';
    const date = new Date(tanggal);
    if (isNaN(date.getTime())) return '-';
    const d = String(date.getDate()).padStart(2, '0');
    const m = String(date.getMonth() + 1).padStart(2, '0');
    const y = date.getFullYear();
    const hh = String(date.getHours()).padStart(2, '0');
    const mm = String(date.getMinutes()).padStart(2, '0');
    const ss = String(date.getSeconds()).padStart(2, '0');
    return `${d}-${m}-${y} ${hh}:${mm}:${ss}`;
}
