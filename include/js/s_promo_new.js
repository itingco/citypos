var method_1 = "";
var btnCari = [{
    html: "<span class='cariProduk'>cari</span>",
    cls: "cariProduk"
}];

let addModal = null;

$(document).ready(function() {

    $('#promo_list_table').dataTable();
    addModal = $('#modal-1').modal('setting', 'closable', false)

    $('#detail_product_table').DataTable({
        paging: false
    })

    getData()
});

function getData() {
    $('#promo_list_table_body').html('<tr class="animated fadeIn"><td colspan="6" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>');
    $.ajax({
        url: base_url + '/Promo_New/getAllPromo',
        type: "POST",
        dataType: "JSON",
        success: function(result) {
            if (result.success == true) {
                $('#promo_list_table').DataTable().destroy(); //Id Tabel
                $('#promo_list_table_body').html(''); //
                draw_data(result.data);
                // notify('success', result.message)
                // $('#diskons-item-detail').addClass('hidden')
            } else {
                notify('alert', result.message)
            }
        },
        error: function(jqXHR, textStatus, errorThrown) {
            notify('alert', result.message)
        }
    });
}

function draw_data(result) {
    for (i = 0; i < result.length; i++) {

        const id = result[i].id;
        const keterangan = result[i].keterangan;
        const jenis_promo = (result[i].jenis_promo) == null ? '-' : result[i].jenis_promo;
        const periode_from = result[i].periode_from;
        const periode_to = result[i].periode_to;
        const createdAt = result[i].created_at;
        const createdBy = result[i].Nama;
        const isActive = result[i].isActive;

        var output = '<tr class="row-table">';
        output += '<td class="text-center"><input type="checkbox" data-role="checkbox" class="pilih-1" name="pilih-1[]" value="' + Id + '"></td>';
        output += '<td>' + keterangan + '</td>';
        output += '<td>' + jenis_promo + '</td>';
        output += '<td>' + moment(periode_from).format('DD MMMM yyyy') + ' - ' + moment(periode_to).format('DD MMMM yyyy') + '</td>';
        output += `<td>${ isActive === 1 ? 'Active' : 'Not Active' }</td>`;
        output += `<td>${moment(createdAt).format('yyyy-MM-DD')}</td>`;
        output += `<td>${createdBy}</td>`;
        output += `<td class="text-center">
					<a href="#" class="p-5"><span class=mif-more-vert></span></a>
					<ul class="d-menu text-left" data-role="dropdown">
					<li onclick="doEdit(${id});"><a href="#"><span class="mif-pencil mr-3"></span><span>Detail</span></a></li>
					<li onclick="setActive(${id},${isActive === 1 ? 0 : 1});"><a href="#"><span class="mif-pencil mr-3"></span><span>${isActive === 1 ? 'Set Not Active' : 'Set Active'}</span></a></li>
					</ul>
				</td>`;
        output += '</tr>';

        $('#promo_list_table_body').append(output);
    }

    $('#promo_list_table').dataTable();
}

function doEdit(promoId) {
    location.replace(base_url + '/Promo_new/detail/' + promoId)
}

function setActive(promoId, status) {
    $.ajax({
        url: base_url + '/Promo_New/setActive',
        type: "POST",
        dataType: "JSON",
        data: {
            promo_id: promoId,
            status: status
        },
        success: function(result) {
            if (result.success == true) {
                getData()
                notify('success', result.message)
                    // $('#diskons-item-detail').addClass('hidden')
            } else {
                notify('alert', result.message)
            }
        },
        error: function(jqXHR, textStatus, errorThrown) {
            notify('alert', result.message)
        }
    });
}