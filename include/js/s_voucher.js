var method_1 = "";
var method_2 = "";
var modalparrent = "";
var btnCari = [
	{
		html: "<span class='cariProduk'>cari</span>",
		cls: "cariProduk",
	},
];

let customers = [];

$(document).ready(function () {
	$("#table-1").dataTable();
	$("#table-2").dataTable();
	$("#table-3").dataTable();
	getData();

	// Ajax Add dan Edit
	$("#form-1").submit(function (e) {
		e.preventDefault();
		var formData = $(this).serialize();
		var url;

		if (method_1 == "Add") {
			url = "Voucher/saveData";
		} else {
			url = "Voucher/editData";
		}

		switch (method_1) {
			case "Add":
				url = "Voucher/saveData";
				break;
			case "Edit":
				url = "Voucher/editData";
				break;
			case "Generate":
				url = "Voucher/generate";
				break;
			default:
				break;
		}

		$(".btn-simpan-1")[0].disabled = true;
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
						$("#modal-1").modal("hide");
						getData();
					}, delay);
				} else {
					alertFailed(result.Msg);
				}

				$(".btn-simpan-1")[0].disabled = false;
			},
			error: function (jqXHR, textStatus, errorThrown) {
				$(".btn-simpan-1")[0].disabled = false;
				alertFailed("Tidak Diketahui, Hubungin Admin !!!");
			},
		});
	});
	// Akhir Ajax

	// Ajax Add dan Edit
	$("#form-2").submit(function (e) {
		e.preventDefault();
		var formData = $(this).serialize();
		var url;

		if (method_2 == "Add") {
			url = "Bonus_Item/saveDetail";
		} else {
			url = "Bonus_Item/editDetail";
		}

		$(".btn-simpan-2")[0].disabled = true;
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
						$("#modal-2").modal("hide");
						getData2($("#Id_Parrent").val());
					}, delay);
				} else {
					alertFailed(result.Msg);
				}

				$(".btn-simpan-2")[0].disabled = false;
			},
			error: function (jqXHR, textStatus, errorThrown) {
				$(".btn-simpan-2")[0].disabled = false;

				alertFailed("Tidak Diketahui, Hubungin Admin !!!");
			},
		});
	});
	// Akhir Ajax
	initJenisVoucherForm();
	getCustomer();

	$(document).on("click", ".btn-save-download-kupon", function () {
		var formData = $("#form-1").serialize();
		$.ajax({
			url: "Voucher/generateSaveKupon",
			type: "POST",
			dataType: "JSON",
			data: formData,
			success: function (result) {
				if (result.Status == true) {
					alertSuccess(result.Msg);
					var delay = 100;
					setTimeout(function () {
						$("#modal-2").modal("hide");
						getData2($("#Id_Parrent").val());
					}, delay);
				} else {
					alertFailed(result.Msg);
				}

				$(".btn-simpan-2")[0].disabled = false;
			},
			error: function (jqXHR, textStatus, errorThrown) {
				$(".btn-simpan-2")[0].disabled = false;

				alertFailed("Tidak Diketahui, Hubungin Admin !!!");
			},
		});
		// $("#modal-1").modal("hide");
	});
});

function initJenisVoucherForm() {
	const formHTML = `<div class="row">
		<div class="cell-12">
			<p>Jenis Voucher</p>
			<select name="jenis_voucher" id="jenis-voucher" data-role="select" data-on-change="jenisVoucherOnChange" data-validate="${
				method_1 === "Generate" ? "" : "required"
			}">
				<option value="publik" selected>Publik</option>
				<option value="khusus">Khusus</option>
			</select>
		</div>
	</div>`;

	const jenisVoucherElement = $("#jenis-voucher-wrap");
	if (jenisVoucherElement.innerHTML === undefined) {
		jenisVoucherElement.append(formHTML);
	}
}

function jenisVoucherOnChange(selected) {
	const jenisVoucherElement = $("#jenis-voucher-wrap");
	console.log(jenisVoucherElement);
	jenisVoucherElement.empty();
	let formHTML = "";
	const value = selected[0];
	if (value === "khusus") {
		formHTML = `<div class="row">
			<div class="cell-6">
				<p>Jenis Voucher</p>
				<select name="jenis_voucher" id="jenis-voucher" data-role="select" data-on-change="jenisVoucherOnChange" data-validate="${
					method_1 === "Generate" ? "" : "required"
				}">
					<option value="publik">Publik</option>
					<option selected value="khusus">Khusus</option>
				</select>
			</div>
			<div class="cell-6">
				<p>For Customer</p>
				<select name="customer" id="user" data-role="select" data-validate="${
					method_1 === "Generate" ? "" : "required"
				}">
					<option selected value="">Pilih Customer</option>`;
		customers.forEach((el) => {
			formHTML += `<option value="${el.Id}">${el.Nama}</option>`;
		});
		formHTML += `</select>
			</div>
		</div>`;
	} else if (value === "publik") {
		formHTML = `<div class="row">
			<div class="cell-12">
				<p>Jenis Voucher</p>
				<select name="jenis_voucher" id="jenis-voucher" data-role="select" data-on-change="jenisVoucherOnChange" data-validate="required">
					<option selected value="publik">Publik</option>
					<option value="khusus">Khusus</option>
				</select>
			</div>
		</div>`;
	}

	jenisVoucherElement.append(formHTML);
}

function getCustomer() {
	$.ajax({
		url: "Voucher/getCustomer",
		type: "GET",
		dataType: "JSON",
		success: function (result) {
			customers = result;
		},
		error: function (jqXHR, textStatus, errorThrown) {
			alertFailed("Tidak Diketahui, Hubungin Admin !!!");
		},
	});
}

function getData() {
	$("#body-table-1").html(
		'<tr class="animated fadeIn"><td colspan="7" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>'
	);
	cekButton(1);

	$.ajax({
		url: "Voucher/getData",
		type: "POST",
		dataType: "JSON",
		success: function (result) {
			$("#table-1").DataTable().destroy(); //Id Tabel
			$("#body-table-1").html(""); //Id Tabel Body
			draw_data(result);
		},
		error: function (jqXHR, textStatus, errorThrown) {
			alertFailed("Tidak Diketahui, Hubungin Admin !!!");
		},
	});
}

function getData2(Id) {
	$("#body-table-2").html(
		'<tr class="animated fadeIn"><td colspan="7" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>'
	);
	cekButton(2);

	$.ajax({
		url: "Bonus_Item/getDetail/",
		type: "POST",
		data: { Id: Id },
		dataType: "JSON",
		success: function (result) {
			$("#table-2").DataTable().destroy(); //Id Tabel
			$("#body-table-2").html(""); //Id Tabel Body
			draw_Detail(result);
		},
		error: function (jqXHR, textStatus, errorThrown) {
			Swal.fire({
				position: "top-end",
				icon: "error",
				title: "Tidak Diketahui, Hubungin Admin !!!",
				showConfirmButton: false,
				timer: 1000,
			});
		},
	});
}

$(document).on("click", ".btn-Tambah-1", function () {
	$("#form-1")[0].reset();
	modalparrent = "1";
	method_1 = "Add";
	// $('#modal-1').modal('show');
	showModalVoucher(method_1);
});
$(document).on("click", ".btn-Tambah-2", function () {
	modalparrent = "2";
	method_2 = "Add";
	$("#modal-2").modal("show");
});

$(document).on("click", ".btn-Edit-1", function () {
	$("#form-1")[0].reset();
	modalparrent = "1";
	method_1 = "Edit";
	var Id = $('input[name="pilih-1[]"]:checked').val();
	// $('#modal-1').modal('show');
	showModalVoucher(method_1);

	$.ajax({
		url: "Voucher/getEditData/",
		type: "POST",
		data: { Id: Id },
		dataType: "JSON",
		success: function (result) {
			var nominal = parseFloat(result[0].nominal).toFixed(0).replace(".", ",");
			// var tgl_berlaku = (result[0].Tgl_Berlaku).split('');
			// var tgl_expired = (result[0].Tgl_Exired).split('');
			console.log(result[0].jenis_voucher);

			$("#Id").val(result[0].id);
			$("#no_voucher").val(result[0].no_voucher);
			$("#sumber").val(result[0].Sumber);
			$("#nominal").val(formatRupiah(nominal, ""));
			$("#tgl_berlaku").data("datepicker").val(result[0].Tgl_Berlaku);
			$("#tgl_expired").data("datepicker").val(result[0].Tgl_Expired);
			$("#waktu_berlaku")
				.data("timepicker")
				.val(moment(result[0].Tgl_Berlaku).format("HH:mm:ss"));
			$("#waktu_expired")
				.data("timepicker")
				.val(moment(result[0].Tgl_Expired).format("HH:mm:ss"));
			const select = Metro.getPlugin("#jenis_nominal", "select");
			select.val([result[0].jenis_nominal]);
			// const jenisVoucher = Metro.getPlugin('#jenis-voucher', 'select')
			// const customer = Metro.getPlugin('#user', 'select')
			// jenisVoucher.val([result[0].jenis_voucher])
			// customer.val([result[0].Customer_Id])
			jenisVoucherOnChange([result[0].jenis_voucher]);
			if (result[0].jenis_voucher === "khusus") {
				setTimeout(() => {
					const customer = Metro.getPlugin("#user", "select");
					customer.val([result[0].Customer_Id]);
				}, 200);
			}
			$("input:radio[name=is_single_use]").val([result[0].is_single_use]);
			$("input:radio[name=can_combine_with_disc_store]").val([
				result[0].can_combine_with_disc_store,
			]);
		},
		error: function (jqXHR, textStatus, errorThrown) {
			alertFailed("Tidak Diketahui, Hubungin Admin !!!");
		},
	});
});

$(document).on("click", ".btn-Edit-2", function () {
	modalparrent = "2";
	method_2 = "Edit";
	var Id = $('input[name="pilih-2[]"]:checked').val();
	$("#modal-2").modal("show");

	$.ajax({
		url: "Bonus_Item/getEditDetail/",
		type: "POST",
		data: { Id: Id },
		dataType: "JSON",
		success: function (result) {
			$("#Id_2").val(result[0].Id);
			$("#Id_Parrent").val(result[0].Id_Parrent);
			$("#Kode_Produk").val(result[0].Kd_Produk);
			$("#Nama_Produk").val(result[0].Nama_Produk);
			$("#Qty").val(result[0].Qty);
		},
		error: function (jqXHR, textStatus, errorThrown) {
			Swal.fire({
				position: "top-end",
				icon: "error",
				title: "Tidak Diketahui, Hubungin Admin !!!",
				showConfirmButton: false,
				timer: 1000,
			});
		},
	});
});

$(document).on("click", ".btn-Hapus-1", function () {
	var array = [];
	var checkboxes = document.querySelectorAll('input[name="pilih-1[]"]:checked');

	for (var i = 0; i < checkboxes.length; i++) {
		array.push(checkboxes[i].value);
	}

	Swal.fire({
		title: "Are You Sure?",
		text: "Delete This Data !!!",
		icon: "warning",
		showCancelButton: true,
		confirmButtonColor: "#3085d6",
		cancelButtonColor: "#d33",
		confirmButtonText: "Yes, delete it!",
	}).then((result) => {
		if (result.value) {
			$.ajax({
				url: "Voucher/deleteData",
				data: { array: array },
				type: "POST",
				dataType: "JSON",
				success: function (result) {
					if (result.Status == true) {
						Swal.fire({
							position: "top-end",
							icon: "success",
							title: result.Msg,
							showConfirmButton: false,
							timer: 1000,
						}).then((result) => {
							if (result.dismiss === Swal.DismissReason.timer) {
								getData();
							}
						});
					} else {
						Swal.fire({
							position: "top-end",
							icon: "error",
							title: result.Msg,
							showConfirmButton: false,
							timer: 1000,
						}).then((result) => {
							if (result.dismiss === Swal.DismissReason.timer) {
								getData();
							}
						});
					}
				},
				error: function (jqXHR, textStatus, errorThrown) {
					alertFailed("Tidak Diketahui, Hubungin Admin !!!");
				},
			});
		} else {
			Swal.fire({
				position: "top-end",
				icon: "info",
				title: "Data will be keep . . .",
				showConfirmButton: false,
				timer: 1000,
			});
		}
	});
});

$(document).on("click", ".btn-Hapus-2", function () {
	var array = [];
	var checkboxes = document.querySelectorAll('input[name="pilih-2[]"]:checked');

	for (var i = 0; i < checkboxes.length; i++) {
		array.push(checkboxes[i].value);
	}

	Swal.fire({
		title: "Are You Sure?",
		text: "Delete This Data !!!",
		icon: "warning",
		showCancelButton: true,
		confirmButtonColor: "#3085d6",
		cancelButtonColor: "#d33",
		confirmButtonText: "Yes, delete it!",
	}).then((result) => {
		if (result.value) {
			$.ajax({
				url: "Bonus_Item/deleteDetail",
				data: { array: array },
				type: "POST",
				dataType: "JSON",
				success: function (result) {
					if (result.Status == true) {
						Swal.fire({
							position: "top-end",
							icon: "success",
							title: result.Msg,
							showConfirmButton: false,
							timer: 1000,
						}).then((result) => {
							if (result.dismiss === Swal.DismissReason.timer) {
								getData2($("#Id_Parrent").val());
							}
						});
					} else {
						Swal.fire({
							position: "top-end",
							icon: "error",
							title: result.Msg,
							showConfirmButton: false,
							timer: 1000,
						}).then((result) => {
							if (result.dismiss === Swal.DismissReason.timer) {
								getData2($("#Id_Parrent").val());
							}
						});
					}
				},
				error: function (jqXHR, textStatus, errorThrown) {
					Swal.fire({
						position: "top-end",
						icon: "error",
						title: "Tidak Diketahui, Hubungin Admin !!!",
						showConfirmButton: false,
						timer: 1000,
					});
				},
			});
		} else {
			Swal.fire({
				position: "top-end",
				icon: "info",
				title: "Data will be keep . . .",
				showConfirmButton: false,
				timer: 1000,
			});
		}
	});
});

$(document).on("click", ".btn-Generate-1", function () {
	$("#form-1")[0].reset();
	modalparrent = "1";
	method_1 = "Generate";
	$("#modal-1 .header").text("Generate Voucher");
	// $('#modal-1').modal('show');
	showModalVoucher(method_1);
});

function showModalVoucher(method) {
	const modalHeader = $("#modal-1 .header");
	switch (method) {
		case "Add":
			modalHeader.text("Buat Voucher");
			$('.btn-simpan-1').text('Generate')
			$('.btn-save-download-kupon').css('display', 'none')
			removeKuantitiField();
			break;
		case "Edit":
			modalHeader.text("Edit Voucher");
			$('.btn-simpan-1').text('Simpan')
			$('.btn-save-download-kupon').css('display', 'none')
			removeKuantitiField();
			break;
		case "Generate":
			modalHeader.text("Generate Voucher");
			$('.btn-simpan-1').text('Generate')
			$('.btn-save-download-kupon').css('display', 'initial')
			initKuanitiField();
			break;
		default:
			modalHeader.text("Voucher");
			removeKuantitiField();
			break;
	}
	$("#modal-1").modal("show");
}

function initKuanitiField() {
	const kuantitiWrapper = $("#kuantiti-wrapper");
	console.log($("#kuantiti-wrapper"));
	if (kuantitiWrapper.html() === undefined) {
		const modalBody = $("#modal-1 #form-1 .row");
		const kuantitiField = `<div class="cell-6" id="kuantiti-wrapper">
			<p>Kuantiti</p>
			<input type="number" data-role="input" class="" id="kuantiti-voucher" name="kuantiti" data-validate="required">
			<span class="invalid_feedback">
				Tidak Boleh Kosong !!!
			</span>
		</div>`;
		// modalBody[0].append(kuantitiField)
		// console.log(modalBody[0])
		$(kuantitiField).appendTo(modalBody.first());
	}
}

function removeKuantitiField() {
	$("#kuantiti-wrapper").remove();
	const kuantitiWrapper = $("#kuantiti-wrapper").html();
	console.log(kuantitiWrapper);
}
// $(document).on('click', '.row-table', function () {
//     // console.log($(this).find('input[name="pilih[]"]'));
//     $(this).find('input[name="pilih[]"]')[0].checked ^= 1;

//     cekButton();
// });

$(document).on("click", ".pilih-1", function () {
	cekButton(1);
});
$(document).on("click", ".pilih-2", function () {
	cekButton(2);
});
$(document).on("click", "#open-1", function () {
	$("#detail").addClass("disabled");
});

$(document).on("click", ".cariProduk", function () {
	var dialog = $(".dialog").data("dialog");

	dialog.open();
});

$(document).on("click", ".pilih-produk", function () {
	var dialog = $(".dialog").data("dialog");
	var Kd_Produk = $(this).attr("dataID");
	var Nama = $(this).attr("dataNama");

	if (modalparrent == "1") {
		$("#Kd_Produk").val(Kd_Produk);
		$("#Nama").val(Nama);
	} else {
		$("#Kode_Produk").val(Kd_Produk);
		$("#Nama_Produk").val(Nama);
	}
	dialog.close();
});

$(document).on("click", ".detail", function () {
	var tabs = $(".tab-tab").data("materialtabs");
	tabs.openTab($("#detail"));
	$("#detail").removeClass("disabled");

	var Id = $(this).attr("dataID");
	$("#Id_Parrent").val(Id);
	getData2(Id);
});

$(document).on("focusout", "#Kd_Paket", function () {
	$(".btn-simpan-1")[0].disabled = true;
	var Kode = $("#Kd_Paket").val();
	var Id = $("#Id").val();

	var url;

	if (Kode == "" || Kode == undefined) {
	} else {
		// if (method_1 == 'Add') {
		//     url = 'Bonus_Item/cekKode/' + Kode;
		// } else {
		//     url = 'Bonus_Item/cekKode/' + Kode + '/' + Id;
		// }
		$.ajax({
			url: "Bonus_Item/cekKode",
			type: "POST",
			data: { Kode: Kode, Id: Id },
			dataType: "JSON",
			success: function (result) {
				if (result.Status == true) {
					$("#invalid-kode").html(result.Msg);
					$("#Kd_Paket").parent().removeClass("valid");
					$("#Kd_Paket").parent().addClass("invalid");
				} else {
					$("#invalid-kode").html("Data Tidak Boleh Kosong");
					$("#Kd_Paket").parent().removeClass("invalid");
					$("#Kd_Paket").parent().addClass("valid");

					$(".btn-simpan-1")[0].disabled = false;
				}
			},
			error: function (jqXHR, textStatus, errorThrown) {
				Swal.fire({
					position: "top-end",
					icon: "error",
					title: "Tidak Diketahui, Hubungin Admin !!!",
					showConfirmButton: false,
					timer: 1000,
				});
			},
		});
	}
});

function draw_data(result) {
	for (i = 0; i < result.length; i++) {
		var Id = result[i].id;
		var no_voucher = result[i].no_voucher;
		var sumber = result[i].Sumber;
		var Status = result[i].Status == 1 ? "Aktif" : "Non-Aktif";
		var tgl_berlaku = result[i].Tgl_Berlaku;
		var tgl_expired = result[i].Tgl_Expired;
		const isSingleUse = result[i].is_single_use;
		const jenis_nominal = result[i].jenis_nominal;

		var nominal = parseFloat(result[i].nominal).toFixed(0).replace(".", ",");

		var output = '<tr class="row-table">';
		output +=
			'<td class="text-center"><input type="checkbox" data-role="checkbox" class="pilih-1" name="pilih-1[]" value="' +
			Id +
			'"></td>';
		output += "<td>" + no_voucher + "</td>";
		output +=
			"<td>" +
			`${
				jenis_nominal === "value"
					? formatRupiah(nominal, "Rp. ")
					: nominal.toString() + "%"
			}` +
			"</td>";
		output += "<td>" + sumber + "</td>";
		output += "<td>" + `${isSingleUse === 1 ? "TRUE" : "FALSE"}` + "</td>";
		output += "<td>" + tgl_berlaku + "</td>";
		output += "<td>" + tgl_expired + "</td>";
		output += "<td>" + Status + "</td>";
		// output += '<td><a href="#tab-2" class="button detail" dataID="' + Id + '">Detail</a></td>';
		output += "</tr>";

		$("#body-table-1").append(output);
	}

	$("#table-1").dataTable();
}

function draw_Detail(result) {
	var no = 1;
	for (i = 0; i < result.length; i++) {
		var Id = result[i].Id;
		var Kd_Produk = result[i].Kd_Produk;
		var Nama_Produk = result[i].Nama_Produk;
		var Qty = result[i].Qty;

		var output = '<tr class="row-table">';
		output +=
			'<td class="text-center"><input type="checkbox" data-role="checkbox" class="pilih-2" name="pilih-2[]" value="' +
			Id +
			'"></td>';
		output += "<td>" + no++ + "</td>";
		output += "<td>" + Kd_Produk + "</td>";
		output += "<td>" + Nama_Produk + "</td>";
		output += "<td>" + Qty + "</td>";
		output += "</tr>";

		$("#body-table-2").append(output);
	}

	$("#table-2").dataTable();
}
