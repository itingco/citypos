var btnCari = [
    {
        html: "<span class='cariNo'>Cari</span>",
        cls: "cariNo"
    }
];

$(document).ready(function () {
    $('#table-1').dataTable();
});

$(document).on('click', '.cariNo', function () {
    $('#modal-1').modal('show');
});

$(document).on('click', '.Pilih-No', function () {
    var No = $(this).attr('dataNo');

    $('#modal-1').modal('hide');
    $('#No_Terima').val(No);
});