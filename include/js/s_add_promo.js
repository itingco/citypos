let detailProductTable = null
let productOptionModal = null
let productOptionModal2 = null
let productOptionTable = null
let productOptionTable2 = null

const items = []
const items2 = []
const diskonTables = []
let detailDiskonTableTemp = null
let promoItemDetailIdTemp = null

const itemTemplate = (idx, data) => {
    return `<div id="item-list-${idx}" class="product_wrapper mt-4">
		<div id="close-container">
			<a onclick="deleteItem(${idx})"><span class="mif-bin"></span></a>
		</div>
		<div class="row">
			<div class="cell-2">
				<span>Kode Produk</span>
			</div>
			<div class="cell-10">
				<input id="item-code-${idx}" value="${data.itemCode}" class="hidden">
				<span>: ${data.itemCode}</span>
			</div>
		</div>
		<div class="row">
			<div class="cell-2">
				<span>Nama Produk</span>
			</div>
			<div class="cell-10">
				<span>: ${data.itemName}</span>
			</div>
		</div>
		<div class="row px-3 mb-4">
			<div class="cell-12">
				<h4 for="">Diskon</h4>
				<table class="table table-border cell-border row-hover responsive " id="detail_product_table_${idx}">
					<thead>
						<tr class="tabel">
							<th></th>
							<th class="text-center">Min. Qty</th>
							<th class="text-center">Jenis Diskon</th>
							<th class="text-center">Aksi</th></tr>
					</thead>

					<tbody id="detail_product_table_body">
						<!-- add some item table -->
					</tbody>
				</table>
				<a id="add-diskon-${idx}" class="button" onclick="doAddDiskon(${idx})"><span class="mif-plus"></span></a>
			</div>
		</div>
	</div>`
}
$(document).ready(function() {
    // detailProductTable = $('#detail_product_table').DataTable({
    //         paging: false,
    //         filter: false,
    //     })
    // productOptionModal = $('#product-option-modal').modal('setting', 'closable', false)
    productOptionModal = $('#product-1').data('dialog')
    productOptionModal2 = $('#product-2').data('dialog')
    productOptionTable = $('#produk-list-option-table').DataTable()
    productOptionTable2 = $('#produk-list-option-table2').DataTable()

    const url = location.pathname
    let arrUrl = url.split('/')
    arrUrl = arrUrl.reverse()
    if (arrUrl[1] === 'detail') {
        $('.body-header h3').text('Detail Promo')
        getPromo(parseInt(arrUrl[0]))
    }
});

$('#promo-form').submit(function(evt) {
    $('#btn-icon-submit').addClass('mif-spinner ani-spin')
    const data = $(this).serialize()
    let url = ''
    console.log($('#submit-button').text())
    if ($('#submit-button').text() === 'Submit ') {
        url = base_url + '/Promo_New/savePromo'
    } else {
        url = base_url + '/Promo_New/editPromo'
    }
    $.ajax({
        url: url,
        type: "POST",
        dataType: "JSON",
        data: data,
        success: function(result) {
            if (result.success == true) {
                notify('success', result.message)
                if ($('#submit-button').text() === 'Submit ') {
                    $('#promo-id').val(result.data.promo_id)
                }
                $('#submit-button').text('Edit ')
                $('#submit-button').append('<span id="btn-icon-submit"></span>')
                $('#submit-button').removeClass('primary')
                $('#submit-button').addClass('warning')
                $('#item-list-container').removeClass('hidden')
            } else {
                notify('danger', result.message)
            }

            $('#btn-icon-submit').removeClass('mif-spinner ani-spin')
        },
        error: function(jqXHR, textStatus, errorThrown) {
            Swal.fire({
                position: 'top-end',
                type: 'error',
                title: 'Tidak Diketahui, Hubungin Admin !!!',
                showConfirmButton: false,
                timer: 1000
            });
            $('#btn-icon-submit').removeClass('mif-spinner ani-spin')
        }
    });
});

$('#add-item').click(function() {
    productOptionModal.open()
})

function deleteItem(idx) {

    const promoId = $(`#promo-id`).val()
    const itemCode = $(`#item-code-${idx}`).val()
    console.log(promoId, itemCode)

    if (promoId.trim().length === 0) {
        diskonTables.splice(idx, 1)
        items.splice(idx, 1)
        $(`#item-list-${idx}`).remove()
    } else {
        $.ajax({
            url: base_url + '/Promo_New/deleteAllItem',
            type: "POST",
            dataType: "JSON",
            data: { promo_id: promoId, item_code: itemCode },
            success: function(result) {
                if (result.success == true) {
                    diskonTables.splice(idx, 1)
                    items.splice(idx, 1)
                    $(`#item-list-${idx}`).remove()
                    notify('success', result.message)
                } else {
                    notify('danger', result.message)
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                notify('danger', result.message)
            }
        });
    }
}

function doAddDiskon(idx, el = null) {
    const dataLength = diskonTables[idx].rows().count()
    const counter = dataLength + 1
        // const productInput = `<input type="text" id="product-input-${dataLength}" name="product-input-${dataLength}" placeholder="Pilih Product" onclick="openProductOptionModal(this)">`

    const qtyInput = `<input type="number" id="min-qty-input-${idx}-${dataLength}" name="min-qty-input-${idx}-${dataLength}" placeholder="Isi Minimal Kuantiti" value="${el ? el.min_qty : ''}">`
    const jenisDiskonSelect = `<select id="jenis-diskon-select-${idx}-${dataLength}" class="select_jenis_diskon jenisdiskon_${idx}_${dataLength}" name="jenis-diskon-select-${idx}-${dataLength}" data-on-change="onChangeJenisDiskon" placeholder="Pilih Jenis Diskon" data-role="select" value="${el ? el.jenis_diskon : ''}">
			<option value="">Pilih Jenis Diskon</option>
			<option value="persen">Persen</option>
			<option value="get_item">Get Item/Produk</option>
		</select>`
    const diskonPersentInput = `<input type="number" id="diskon-persent-input-${idx}-${dataLength}" name="diskon-persent-input-${idx}-${dataLength}" placeholder="Isi Persen Diskon">`
    const action = `<a id="view-button-${idx}-${dataLength}" class="tool-button ${el !== null && el.promo_item_id !== undefined && el.promo_item_id !== null ? '' : 'disabled' }" onclick="viewDiskon(${idx}, ${dataLength})"><span class="mif-eye"></span></a>
					<a class="tool-button" style="background-color: green; color: black;" onclick="saveDiskon(${idx}, ${dataLength})"><span class="mif-checkmark"></span></a>
					<a id="delete-action-${idx}-${dataLength}" class="tool-button" style="background-color: red; color: black;" onclick="deleteDiskon(${idx}, ${dataLength},this)"><span class="mif-cross"></span></a>
					<span id="loading-icon-diskon" class="mif-spinner ani-spin hidden"></span>
					<input id="promo-item-id-${idx}-${dataLength}" class="hidden"  value="${el ? el.promo_item_id : ''}">`
    diskonTables[idx].row.add([
        counter,
        // productInput,
        qtyInput,
        jenisDiskonSelect,
        // diskonPersentInput,
        action
    ]).draw(false)

    if (el) {
        setTimeout(() => {
            const jenisDiskonSelectTemp = Metro.getPlugin(`#jenis-diskon-select-${idx}-${dataLength}`, 'select')
            console.log(jenisDiskonSelectTemp)
            jenisDiskonSelectTemp.val([el.jenis_diskon])
        }, 500)

        const promoItemId = $(`#promo-item-id-${idx}-${dataLength}`).val()
        if (promoItemId.trim().length !== 0) {
            $(`#jenis-diskon-select-${idx}-${dataLength}`).attr('disabled', true)
        } else {
            $(`#jenis-diskon-select-${idx}-${dataLength}`).removeAttr('disabled')
        }
    }
    // $(`#jenis-diskon-select-${idx}-${dataLength}`).change(function(evt) {
    //     $('#diskons-item-detail').removeClass('hidden')
    //     $('#diskons-item-list').html('')
    //     const value = evt.target.value
    //     let template = ''
    //     if (value === 'persen') {
    //         template = `<input type="number" id="diskon-persent-input-${idx}-${dataLength}" name="diskon-persent-input-${idx}-${dataLength}" placeholder="Isi Persen Diskon">`
    //     } else {
    //         template = `<table class="table table-border cell-border row-hover responsive " id="diskons_item_list_table${idx}-${dataLength}">
    // 						<thead>
    // 							<tr class="tabel">
    // 								<th></th>
    // 								<th class="text-center">Min. Qty</th>
    // 								<th class="text-center">Jenis Diskon</th>
    // 								<th class="text-center">Aksi</th>
    // 							</tr>
    // 						</thead>

    // 						<tbody id="detail_product_table_body">
    // 							<!-- add some item table -->
    // 						</tbody>
    // 					</table>
    // 					<a id="add-diskon-item-${idx}-${dataLength}" class="button" onclick="doAddDiskonItem(${idx}, ${dataLength})"><span class="mif-plus"></span></a>`

    //     }

    //     $('#diskons-item-list').append(template)
    // })
}

$('.modal-close').click(function() {
    productOptionModal.modal('hide')
})

// function deleteDiskon(idx, itemIndex, context) {
//     const trContext = $(context).parents('tr')
//         // const index = diskonTables[idx].row(trContext).count()
//     diskonTables[itemIndex].row(trContext).remove().draw()
// }

function openProductOptionModal(idx) {
    // productOptionModal.modal('show')
    productOptionModal.open()
}

function doChooseItem(index) {
    console.log('choose item')
    const trContext = $(`#choose-item-${index}`).parents('tr')
    const data = productOptionTable.row(trContext).data()

    const wrapData = {
        item_code: data[1],
        item_name: data[2]
    }

    addItemToListView(wrapData)

    productOptionModal.close()
}

function addItemToListView(data) {
    const idx = items.length
    items.push({
        itemCode: data.item_code,
        itemName: data.item_name
    })
    initViewDiskonTable(items).then(res => {
        if (res) {
            initDiskonTable(idx, data.diskons)
            console.log(data.items)
        }
    })
}

function initDiskonTable(idx, diskons = null) {
    console.log(idx)
    try {
        const table = $(`#detail_product_table_${idx}`).DataTable({
            paging: false,
            filter: false,
        })
        diskonTables.push(table)
        console.log(diskons)
        if (diskons) {
            diskons.forEach(el => {
                doAddDiskon(idx, el)
            });
        }
    } catch (err) {
        console.log(err)
    }
}

function initViewDiskonTable(items) {
    return new Promise((resolve, reject) => {
        try {
            $('#item-list').append(itemTemplate(items.length - 1, items[items.length - 1]))
            setTimeout(() => {
                resolve(true)
            }, 100)
        } catch (err) {
            reject(err)
        }
    })
}

function saveDiskon(itemIdx, rowIdx) {
    $('#loading-icon-diskon').addClass('hidden')
    const promoItemId = $(`#promo-item-id-${itemIdx}-${rowIdx}`)
    let url = ''
    const data = {
        promo_id: parseInt($('#promo-id').val()),
        // promo_item_id: parseInt(promoItemId.val()),
        item_code: $(`#item-code-${itemIdx}`).val(),
        min_qty: parseInt($(`#min-qty-input-${itemIdx}-${rowIdx}`).val()),
        jenis_diskon: $(`#jenis-diskon-select-${itemIdx}-${rowIdx}`).val()
    }

    if (promoItemId.val().trim().length !== 0) {
        url = base_url + '/Promo_New/editPromoItem'
        data.promo_item_id = parseInt(promoItemId.val())
    } else {
        url = base_url + '/Promo_New/savePromoItem'
    }

    $.ajax({
        url: url,
        type: "POST",
        dataType: "JSON",
        data: data,
        success: function(result) {
            if (result.success == true) {
                notify('success', result.message)
                if (promoItemId.val().trim().length === 0) {
                    promoItemId.val(result.data.promo_item_id)
                    console.log(promoItemId.val())
                }
                $(`#jenis-diskon-select-${itemIdx}-${rowIdx}`).attr('disabled', 'true')
                showPromoItemDetail(promoItemId.val(), data.jenis_diskon, itemIdx, rowIdx, data.item_code)
                $(`#view-button-${itemIdx}-${rowIdx}`).removeClass('disabled')

            } else {
                notify('danger', result.message)
            }

            $('#loading-icon-diskon').addClass('hidden')
        },
        error: function(jqXHR, textStatus, errorThrown) {
            Swal.fire({
                position: 'top-end',
                type: 'error',
                title: 'Tidak Diketahui, Hubungin Admin !!!',
                showConfirmButton: false,
                timer: 1000
            });
            $('#loading-icon-diskon').addClass('hidden')
        }
    });
}

function showPromoItemDetail(promoItemId, jenisDiskon, itemIdx, rowIdx, itemCode = null) {
    $('#diskons-item-detail').removeClass('hidden')
    $('#diskons-item-list').html('')
    let template = ''
    getPromoItemDetail(promoItemId).then((data) => {
        if (data) {
            console.log(jenisDiskon)
            if (jenisDiskon === 'persen') {
                template = `<input type="number" id="diskon-persent-input-${itemIdx}-${rowIdx}" name="diskon-persent-input-${itemIdx}-${rowIdx}" placeholder="Isi Persen Diskon" value="${data.length !== 0 ? data[0].discount_percentage : ''}">
				<input id="promo-item-detail-id-${itemIdx}-${rowIdx}" class="hidden" value="${data.length !== 0 ? data[0].id : ''}">
				<div><a class="button primary" onclick="setPersenDiskon(${itemIdx}, ${rowIdx}, ${promoItemId})">Set <span id="btn-icon-detail-diskon" class="mif-spinner ani-spin hidden"></span></a></div>`
            } else {
                template = `<table class="table table-border cell-border row-hover responsive " id="diskons_item_list_table-${itemIdx}-${rowIdx}">
								<thead>
									<tr class="tabel">
										<th class="text-center" style="min-width: 100px;">Item Code</th>
										<th class="text-center">Item Name</th>
										<th class="text-center">Qty</th>
										<th class="text-center">Aksi</th>
									</tr>
								</thead>

								<tbody id="detail_product_table_body">
									<!-- add some item table -->
								</tbody>
							</table>
							<a id="add-diskon-item-${itemIdx}-${rowIdx}" class="button" onclick="addDetailDiskonItem(${itemIdx}, ${rowIdx})"><span class="mif-plus"></span></a>`

                promoItemIdTemp = $(`#promo-item-id-${itemIdx}-${rowIdx}`).val()

            }

            $('#diskons-item-list').append(template)
            if (jenisDiskon !== 'persen') {
                setTimeout(() => {
                    initDetailDiskonItem(itemIdx, rowIdx, data)
                }, 100)
            }
        }
    })

}

function setPersenDiskon(itemIdx, rowIdx, promoItemId) {
    const promoItemDetailId = $(`#promo-item-detail-id-${itemIdx}-${rowIdx}`)
    const data = {
        promo_item_id: promoItemId,
        discount_percentage: $(`#diskon-persent-input-${itemIdx}-${rowIdx}`).val(),
        item_code: null,
        qty: null
    }
    let url = ''
    if (promoItemDetailId.val().trim().length === 0) {
        url = base_url + '/Promo_New/savePromoItemDetail'
    } else {
        url = base_url + '/Promo_New/editPromoItemDetail'
        data.promo_item_detail_id = $(`#promo-item-detail-id-${itemIdx}-${rowIdx}`).val()
    }

    $.ajax({
        url: url,
        type: "POST",
        dataType: "JSON",
        data: data,
        success: function(result) {
            if (result.success == true) {
                notify('success', result.message)
                if (promoItemDetailId.val().trim().length === 0) {
                    promoItemDetailId.val(result.data.promo_item_detail_id)
                }
            } else {
                notify('danger', result.message)
            }

            $('#btn-icon-detail-diskon').addClass('hidden')
        },
        error: function(jqXHR, textStatus, errorThrown) {
            Swal.fire({
                position: 'top-end',
                type: 'error',
                title: 'Tidak Diketahui, Hubungin Admin !!!',
                showConfirmButton: false,
                timer: 1000
            });
            $('#btn-icon-detail-diskonn').addClass('hidden')
        }
    });
}

function getPromoItemDetail(promoItemId) {
    return new Promise((resolve, reject) => {
        $.ajax({
            url: base_url + '/Promo_New/getPromoItemDetail',
            type: "POST",
            dataType: "JSON",
            data: { promo_item_id: promoItemId },
            success: function(result) {
                if (result.success == true) {
                    resolve(result.data)
                } else {
                    reject(false)
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                reject(false)
            }
        });
    })
}

function viewDiskon(itemIdx, rowIdx) {
    $('#loading-icon-diskon').addClass('hidden')
    const promoItemId = $(`#promo-item-id-${itemIdx}-${rowIdx}`)
    const jenisDiskon = $(`#jenis-diskon-select-${itemIdx}-${rowIdx}`).val()
    showPromoItemDetail(promoItemId.val(), jenisDiskon, itemIdx, rowIdx)
}

function deleteDiskon(itemIdx, rowIdx, context) {
    const promoItemId = $(`#promo-item-id-${itemIdx}-${rowIdx}`).val()

    if (promoItemId.trim().length === 0) {
        const trContext = $(context).parents('tr')
        diskonTables[itemIdx].row(trContext).remove().draw()
    } else {
        $.ajax({
            url: base_url + '/Promo_New/deletePromoItem',
            type: "POST",
            dataType: "JSON",
            data: { promo_item_id: promoItemId },
            success: function(result) {
                if (result.success == true) {
                    const trContext = $(context).parents('tr')
                    diskonTables[itemIdx].row(trContext).remove().draw()
                    notify('success', result.message)
                    $('#diskons-item-detail').addClass('hidden')
                } else {
                    notify('danger', result.message)
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                notify('danger', result.message)
            }
        });
    }
}

function initDetailDiskonItem(itemIdx, rowIdx, data = []) {
    try {
        detailDiskonTableTemp = $(`#diskons_item_list_table-${itemIdx}-${rowIdx}`).DataTable({
            paging: false,
            filter: false,
        })
        data.forEach(element => {
            addDiskonDetailToTable(element, detailDiskonTableTemp)
        });
    } catch (err) {
        console.log(err)
    }
}

function addDetailDiskonItem(itemIdx, rowIdx) {
    productOptionModal2.open()
}

function doChooseItem2(index) {
    const trContext = $(`#choose-item2-${index}`).parents('tr')
    const data = productOptionTable2.row(trContext).data()

    // const itemCode = data[1]
    // const itemName = data[2]
    // const qtyInput = `<input type="number" id="qty-input-${dataLength}" name="qty-input-${dataLength}" placeholder="Isi Kuantiti">`
    // const action = `<a class="tool-button" style="background-color: green; color: black;" onclick="setItemDiskon(${dataLength})"><span class="mif-checkmark"></span></a>
    // 				<a id="delete-detail-action-${dataLength}" class="tool-button" style="background-color: red; color: black;" onclick="deleteDiskonDetail(${dataLength},this)"><span class="mif-cross"></span></a>
    // 				<input id="promo-item-detail-id-${dataLength}" class="hidden">
    // 				<input id="item-code-detail-${dataLength}" class="hidden" value="${data[1]}">`

    // detailDiskonTableTemp.row.add([
    //     itemCode,
    //     itemName,
    //     qtyInput,
    //     action
    // ]).draw(false)

    const wrapData = {
        item_code: data[1],
        item_name: data[2]
    }
    addDiskonDetailToTable(wrapData, detailDiskonTableTemp)

    productOptionModal2.close()
}

function addDiskonDetailToTable(data, tableContext) {
    const dataLength = tableContext.rows().count()
    const itemCode = data.item_code
    const itemName = data.item_name
    const id = data.id ? data.id : ''
    const qtyInput = `<input type="number" id="qty-input-${dataLength}" name="qty-input-${dataLength}" value="${data.qty??''}" placeholder="Isi Kuantiti">`
    const action = `<a class="tool-button" style="background-color: green; color: black;" onclick="setItemDiskon(${dataLength})"><span class="mif-checkmark"></span></a>
					<a id="delete-detail-action-${dataLength}" class="tool-button" style="background-color: red; color: black;" onclick="deleteDiskonDetail(${dataLength},this)"><span class="mif-cross"></span></a>
					<input id="promo-item-detail-id-${dataLength}" class="hidden" value="${id}">
					<input id="item-code-detail-${dataLength}" class="hidden" value="${itemCode}">
					<input id="item-name-detail-${dataLength}" class="hidden" value="${itemName}">`

    tableContext.row.add([
        itemCode,
        itemName,
        qtyInput,
        action
    ]).draw(false)
}

function setItemDiskon(index) {
    const promoItemDetailId = $(`#promo-item-detail-id-${index}`)
    const data = {
        promo_item_id: promoItemIdTemp,
        discount_percentage: null,
        item_code: $(`#item-code-detail-${index}`).val(),
        qty: $(`#qty-input-${index}`).val(),
        item_name: $(`#item-name-detail-${index}`).val(),
    }
    let url = ''
    promoItemDetailId.val()
    if (promoItemDetailId.val().trim().length === 0) {
        url = base_url + '/Promo_New/savePromoItemDetail'
    } else {
        url = base_url + '/Promo_New/editPromoItemDetail'
        data.promo_item_detail_id = $(`#promo-item-detail-id-${index}`).val()
    }

    $.ajax({
        url: url,
        type: "POST",
        dataType: "JSON",
        data: data,
        success: function(result) {
            if (result.success == true) {
                notify('success', result.message)
                if (promoItemDetailId.val().trim().length === 0) {
                    promoItemDetailId.val(result.data.promo_item_detail_id)
                }
            } else {
                notify('danger', result.message)
            }

            $('#btn-icon-detail-diskon').addClass('hidden')
        },
        error: function(jqXHR, textStatus, errorThrown) {
            Swal.fire({
                position: 'top-end',
                type: 'error',
                title: 'Tidak Diketahui, Hubungin Admin !!!',
                showConfirmButton: false,
                timer: 1000
            });
            $('#btn-icon-detail-diskonn').addClass('hidden')
        }
    });
}

// function saveDiskonDetailItem(idx) {

// }

function deleteDiskonDetail(index, context) {
    const promoItemDetailId = $(`#promo-item-detail-id-${index}`).val()

    if (promoItemDetailId.trim().length === 0) {
        const trContext = $(context).parents('tr')
        detailDiskonTableTemp.row(trContext).remove().draw()
    } else {
        $.ajax({
            url: base_url + '/Promo_New/deletePromoItemDetail',
            type: "POST",
            dataType: "JSON",
            data: { promo_item_detail_id: promoItemDetailId },
            success: function(result) {
                if (result.success === true) {
                    const trContext = $(context).parents('tr')
                    detailDiskonTableTemp.row(trContext).remove().draw()
                    notify('success', result.message)
                        // $('#diskons-item-detail').addClass('hidden')
                } else {
                    notify('danger', result.message)
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                notify('danger', result.message)
            }
        });
    }
}

function getPromo(promoId) {
    $.ajax({
        url: base_url + '/Promo_New/getPromoById',
        type: "POST",
        dataType: "JSON",
        data: { promo_id: promoId },
        success: function(result) {
            if (result.success === true) {
                initDataPromoToView(result.data)

                // notify('success', result.message)
                // $('#diskons-item-detail').addClass('hidden')

                console.log(result)
            } else {
                notify('alert', result.message)
            }
        },
        error: function(jqXHR, textStatus, errorThrown) {
            notify('alert', result.message)
        }
    });
}

function initDataPromoToView(data) {
    $('#promo-id').val(data.id)
    $('#jenis-promo').val(data.jenis_promo)
    $('#periode-from').val(moment(data.periode_from).format('yyyy-MM-DD'))
    $('#periode-to').val(moment(data.periode_to).format('yyyy-MM-DD'))
    $('#keterangan_promo').val(data.keterangan)
    if ($('#promo-id').val().trim().length !== 0) {
        $('#submit-button').text('Edit ')
        $('#submit-button').append('<span id="btn-icon-submit"></span>')
        $('#submit-button').removeClass('primary')
        $('#submit-button').addClass('warning')
    }

    $('#item-list-container').removeClass('hidden')

    if (data.items !== null) {
        data.items.forEach(el => {
            addItemToListView(el)
        })
    }
}

$('#import-data').click(function() {
    $('#modal-import').data('dialog').open()
})

$('#import-button').click(function() {
    console.log($('#file_rinc')[0].files[0])
    const data = new FormData()
    data.append('promo_id', $('#promo-id').val())
    data.append('file_rinc', $('#file_rinc')[0].files[0])
    $.ajax({
        url: base_url + '/Promo_New/ImportData',
        type: "POST",
        processData: false,
        contentType: false,
        cache: false,
        dataType: "JSON",
        enctype: 'multipart/form-data',
        data: data,
        success: function(result) {
            console.log(result)
            if (result.success === true) {
                $('#modal-import').data('dialog').close()
				location.reload();
            } else {
                notify('alert', result.message)
            }
        },
        error: function(jqXHR, textStatus, errorThrown) {
            notify('alert', result.message)
        }
    });
})
