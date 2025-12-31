var method_1 = "";
var method_2 = "";

var btnCari = [{ html: "<span class='cariProduk'>cari</span>" }];
var btnCariSO = [{ html: "<i class='cariSO mif-search'></i>" }];
var btnBayarPas = [{ html: "<span class='bayarPass'>Bayar Pass</span>" }];

var btnCariTransaksi1 = [{ html: "<span class='btn-CariTransaksi-1' formId='No_Trans'>Cari Transaksi</span>" }];
var btnCariTransaksi2 = [{ html: "<span class='btn-CariTransaksi-2' formId='cariTrans'>Cari Transaksi</span>" }];

const Keranjang = [];
const Keranjang_r = [];

// Open Dialog Data Produk
$(document).on("click", ".cariProduk", function () {
  var dialog = $(".dialog").data("dialog");
  dialog.open();
});


const DISKON_POTONG_CUSTOMER_ID = [13420, 13421, 13422].map(Number);

// ======================
// DISKON POTONG UI (punyamu)
// ======================
function showDiskonPotongUI() {
  $("#row-diskon-potong").removeClass("d-none");
  $("#btn-diskon-potong").removeClass("disabled");
}

function hideDiskonPotongUI(reset = true) {
  $("#row-diskon-potong").addClass("d-none");
  $("#btn-diskon-potong").addClass("disabled");

  if (reset) {
    $("#Dis_potong").val("0");
    $("#Dis_Potong_View").val("");
    $("#diskon_potong_value").val("");
  }
}

function syncDiskonPotongByCustomer() {
  const custId = Number($("#Id_Customer").val() || 0);

  if (DISKON_POTONG_CUSTOMER_ID.includes(custId)) {
    showDiskonPotongUI();
  } else {
    hideDiskonPotongUI(true);
  }
}


// ======================
// DATATABLE STOK (FIX)
// ======================
let dtStok = null;

function initDTStokOnce() {
  if (dtStok) return;

  dtStok = $("#table-3").DataTable({
    destroy: true,
    autoWidth: false,
    deferRender: true,
    pageLength: 10,
    language: {
      emptyTable: "Pilih customer dulu untuk menampilkan stok & harga."
    }
  });
}

function simpleFormat(val) {
  if (!val) return "-";
  val = parseFloat(val);
  val = Math.round(val);
  return "Rp. " + val.toLocaleString("id-ID");
}

function showStokEmptyMessage(msg) {
  initDTStokOnce();
  dtStok.clear().draw();

  // tampilkan row info manual via API DT (bukan append tbody)
  dtStok.row.add([
    "", "", `<b>${msg}</b>`, "", "", ""
  ]).draw(false);
}

$(document).ready(function () {
	// Select 2
	$(".select-2").select2();
	$("#pilihCust").load("Transaksi/load_cust", function () {
		syncDiskonPotongByCustomer();
		initDTStokOnce();
		getDataStok(); // kalau belum pilih customer, akan tampil info
	});

	// Active submit
	$(document).on("mouseover", ".btn-save", function () {
		$(this).attr("form", "form");
	});

	$(document).on("mouseleave", ".btn-save", function () {
		$(this).removeAttr("form", "form");
	});

	// $("#table-3").dataTable();
	$("#table-4").dataTable();
	$("#table-5").dataTable();
	$("#table-6").dataTable();

	initDTStokOnce();

	$("#table-transaksi").dataTable();

	  $(document).on("change", "#Id_Customer", function () {
		syncDiskonPotongByCustomer();
		getDataStok();
	});

	$(document).on("change", "#Pilih-warehouse", function () {
		getDataStok();
	});


	// Ajax Add dan Edit
	$("#form").submit(function (e) {
		e.preventDefault();
		e.stopPropagation();
		debugger;

		// =========================
		// 1) Ambil diskon potong & normalisasi angka
		// =========================
		const dp = String($("#Dis_potong").val() || "0").replace(/\D/g, "");
		const dpFinal = dp === "" ? "0" : dp;

		// =========================
		// 2) Build voucher query string
		// =========================
		const vocString = (selectedVoucher || [])
			.map((x) => `vouchers_numbers[]=${encodeURIComponent(x.no_voucher)}`)
			.join("&");

		// =========================
		// 3) Serialize form + inject Dis_potong + append vouchers
		// =========================
		let formData = $(this).serialize();

		// buang parameter Dis_potong jika sudah ada (jaga-jaga)
		formData = formData.replace(/(^|&)Dis_potong=[^&]*/g, "");

		// inject Dis_potong
		formData += `&Dis_potong=${encodeURIComponent(dpFinal)}`;

		// append voucher
		if (vocString) formData += `&${vocString}`;

		console.log("FORMDATA:", formData);

		// =========================
		// 4) URL
		// =========================
		let url = "";
		if (method_1 === "Add") url = "Transaksi/saveData";

		// =========================
		// 5) AJAX Save
		// =========================
		$(".btn-save")[0].disabled = true;

		$.ajax({
			url: url,
			type: "POST",
			dataType: "JSON",
			data: formData,
			success: function (result) {
			if (result.Status === true) {
				Swal.fire({
				position: "top-end",
				icon: "success",
				width: 400,
				title: result.Msg,
				showConfirmButton: false,
				timer: 1000,
				});

				setTimeout(function () {
				const No_Transaksi = result.No_Transaksi;
				method_1 = "";

				// refresh stok dsb
				getDataStok();

				// =========================
				// 6) Open Modal Print (langsung)
				// =========================
				console.log("modal element length:", $("#modal-print").length);
				$("#modal-print").modal({ closable: false }).modal("show");
				$("#No_Trans").val(No_Transaksi);

				// =========================
				// 7) AJAX ambil transaksi (untuk isi field modal)
				// =========================
				$.ajax({
					url: "Transaksi/CekNoTransaksi",
					data: { key: No_Transaksi },
					type: "POST",
					dataType: "JSON",
					success: function (res) {
					if (!res || !res.transaksi || !res.transaksi.length) return;

					const trx = res.transaksi[0];

					const No_Trans = trx.No_Transaksi;

					// angka murni
					const Jumlah = parseFloat(trx.Jumlah || 0); // total item setelah join sum
					const Bayar = parseFloat(trx.Nominal_Bayar || 0);
					const Voc = parseFloat(trx.Nominal_Voc || 0);

					const diskon_het = parseFloat(trx.diskon_het || 0);
					const nominal_voucher = parseFloat(trx.nominal_voucher || 0);
					const diskon_potong = parseFloat(trx.diskon_potong || 0);

					// diskon HET (persen)
					const Dis_HET = (diskon_het / 100) * Jumlah;

					// total diskon (het + voucher + potong)
					const allDiskon = Dis_HET + nominal_voucher + diskon_potong;

					// total belanja setelah diskon
					let TotalBelanjaAngka = Jumlah - allDiskon;
					if (TotalBelanjaAngka < 0) TotalBelanjaAngka = 0;

					// kalau totalWithVoucher masih perlu dipakai,
					// pastikan dia menerima angka (bukan string)
					TotalBelanjaAngka = parseFloat(
						totalWithVoucher(res.vouchers, TotalBelanjaAngka) || TotalBelanjaAngka
					);

					console.log("CALC:", {
						Jumlah,
						Dis_HET,
						nominal_voucher,
						diskon_potong,
						allDiskon,
						TotalBelanjaAngka,
					});

					// set value field modal
					$("#No_Trans").val(No_Trans);
					$("#Tot").val(formatRupiah(TotalBelanjaAngka.toFixed(0).toString(), ""));
					$("#Nominal_Voc").val(formatRupiah(Voc.toFixed(0).toString(), ""));
					$("#Ket_Voc").val(trx.Ket_Voc);
					$("#No_Ref").val(trx.No_Ref);
					$("#Bayar").val(formatRupiah(Bayar.toFixed(0).toString(), ""));

					$("#Kd_Pembayaran").data("select").val(trx.Kd_Pembayaran);
					$("#Kode_Bank").data("select").val(trx.Kode_Bank);

					// hitung kembalian
					const Harga = parseInt($("#Tot").val().replace(/\./g, "") || "0", 10);
					const By = parseInt($("#Bayar").val().replace(/\./g, "") || "0", 10);
					const Vc = parseInt($("#Nominal_Voc").val().replace(/\./g, "") || "0", 10);

					const Kembalian = By + Vc - Harga;

					if (Kembalian < 0) {
						$("#Kembalian").val("- " + formatRupiah(Math.abs(Kembalian).toString(), ""));
						$(".button.Tann").addClass("disabled");
					} else {
						$("#Kembalian").val(formatRupiah(Kembalian.toString(), ""));
						$(".button.Tann").removeClass("disabled");
					}
					},
					error: function () {
					console.log("Gagal CekNoTransaksi");
					},
				});

				// =========================
				// 8) Reset form setelah modal tampil
				// =========================
				resetForm();

				$(".btn-Tambah-1").removeClass("disabled");
				$(".btn-Batal-1").removeClass("disabled");
				$(".btn-Print").removeClass("disabled");
				}, 100);
			} else {
				Swal.fire({
				position: "top-end",
				icon: "error",
				width: 400,
				title: result.Msg,
				showConfirmButton: false,
				timer: 1000,
				});
			}

			$(".btn-save")[0].disabled = false;
			},
			error: function () {
			$(".btn-save")[0].disabled = false;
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

	// Akhir Ajax

	// ======================
	// DISKON POTONG (FIX FINAL)
	// ======================
	function parseRupiahInt(v) {
	return parseInt(String(v || "").replace(/\D/g, ""), 10) || 0;
	}

	function updateDiskonPotongView() {
	const custId = String($("#Id_Customer").val() || "").trim();

	// hanya customer khusus boleh tampil
	if (!DISKON_POTONG_CUSTOMER_ID.includes(custId)) {
		$("#Dis_potong").val(0);
		$("#Dis_Potong_View").val("");
		return;
	}


	const nominal = parseRupiahInt($("#Dis_potong").val());
	if (nominal > 0) {
		// tampilkan ke view input
		$("#Dis_Potong_View").val("Rp. " + formatRupiah(String(nominal), ""));
	} else {
		$("#Dis_Potong_View").val("");
	}
	}

	// OPEN MODAL (klik tombol Atur)
	$(document).on("click", "#btn-diskon-potong", function (e) {
	e.preventDefault();

	// pastikan memang customer khusus
	const custId = String($("#Id_Customer").val() || "").trim();
	if (!DISKON_POTONG_CUSTOMER_ID.includes(custId)) return;


	const current = parseRupiahInt($("#Dis_potong").val());
	$("#diskon_potong_value").val(current ? formatRupiah(String(current), "") : "");

	$("#modal-diskon-potong")
		.modal({
		closable: true,
		autofocus: true,
		detachable: true,
		observeChanges: true,
		allowMultiple: true,
		})
		.modal("show");
	});

	// APPLY (pakai ID yang sesuai HTML kamu)
	$(document).off("click", "#btn-apply-diskon-potong"); // cegah double binding
	$(document).on("click", "#btn-apply-diskon-potong", function () {
	const custId = String($("#Id_Customer").val() || "").trim();

	// kalau bukan customer khusus -> abaikan & reset
	if (!DISKON_POTONG_CUSTOMER_ID.includes(custId)) {
		$("#Dis_potong").val(0);
		$("#Dis_Potong_View").val("");
		$("#modal-diskon-potong").modal("hide");
		getSummaryTransaction();
		return;
	}


	const nominal = parseRupiahInt($("#diskon_potong_value").val());

	// simpan ke hidden
	$("#Dis_potong").val(nominal);

	// tampilkan langsung ke view (ini yang kamu minta)
	updateDiskonPotongView();

	$("#modal-diskon-potong").modal("hide");

	// hitung ulang total
	getSummaryTransaction();
	});

	// RESET
	$(document).off("click", "#btn-reset-diskon-potong");
	$(document).on("click", "#btn-reset-diskon-potong", function () {
	$("#diskon_potong_value").val("");
	$("#Dis_potong").val(0);
	$("#Dis_Potong_View").val("");
	$("#modal-diskon-potong").modal("hide");
	getSummaryTransaction();
	});




	// Ajax Pembatalan Transaksi
	$("#form-pembatalan").submit(function (e) {
		e.preventDefault();
		const formData = $(this).serialize();
		const noTrans  = ($("#cariTrans").val() || '').trim();

		if (!noTrans) {
			Swal.fire({
				position: "top-end",
				icon: "error",
				title: "Masukan No Transaksi",
				showConfirmButton: false,
				timer: 1200
			});
			return;
		}

		Swal.fire({
			title: "Are You Sure?",
			text: "Cancel This Transaction !!!",
			icon: "warning",
			showCancelButton: true,
			confirmButtonColor: "#3085d6",
			cancelButtonColor: "#d33",
			confirmButtonText: "Yes, Cancel It!",
			showLoaderOnConfirm: true,
			allowOutsideClick: () => !Swal.isLoading(),
			preConfirm: () => {
				return $.ajax({
					url: "Transaksi/ajukanCancel",
					type: "POST",
					dataType: "json",
					data: formData
				}).catch((xhr) => {
					const resp = xhr.responseJSON || {};
					const msg  = resp.Msg || xhr.responseText || "Terjadi kesalahan server";
					Swal.showValidationMessage(msg);
					throw new Error(msg); // biar Swal tetap stay
				});
			}
		}).then((result) => {
			debugger;
			if (!result) return;

			const res = result.value || {};
			const ok  = res.Status === true;
			const msg = res.Msg || (ok ? "Transaksi berhasil dibatalkan." : "Gagal membatalkan transaksi.");

			Swal.fire({
				position: "top-end",
				icon: ok ? "success" : "error",
				title: msg,
				showConfirmButton: false,
				timer: 1000
			}).then((sw) => {
				if (ok && sw.dismiss === Swal.DismissReason.timer) {
					$("#modal-pembatalan").modal("hide");
					$("#form-pembatalan").trigger("reset");
				}
			});
		});
	});

	// Akhir Ajax
});

// Data Stok Produk
function getDataStok() {
  initDTStokOnce();

  const warehouseId = $("#Pilih-warehouse").val();
  const custId = String($("#Id_Customer").val() || "").trim();

  // ✅ wajib pilih customer dulu
  if (!custId) {
    showStokEmptyMessage("Pilih customer dulu untuk menampilkan stok & harga.");
    return;
  }

  $.ajax({
    url: "Transaksi/getDataStok",
    type: "POST",
    dataType: "JSON",
    data: { key: warehouseId, Id_Customer: custId },
    success: function (result) {
      draw_stok_dt(result, custId);
    },
    error: function () {
      Swal.fire({
        position: "top-end",
        icon: "error",
        title: "Fatal Error getDataStok, Hubungin Admin !!!",
        showConfirmButton: false,
        timer: 1000,
      });
    },
  });
}

function toIntRupiah(val) {
  if (val === null || val === undefined) return 0;

  let s = String(val).trim();
  if (!s) return 0;
  s = s.replace(/[^\d\-,.]/g, "");
  s = s.replace(/,/g, "");
  const parts = s.split(".");
  const intPart = parts[0];

  const n = parseInt(intPart, 10);
  return Number.isFinite(n) ? n : 0;
}

function toInt(v) {
  if (v == null) return 0;
  return parseInt(String(v).replace(/\./g, "").replace(/[^0-9\-]/g, ""), 10) || 0;
}

function setRupiah($el, n, prefix = "") {
  if (typeof formatRupiah === "function") {
    $el.val(n > 0 ? (prefix + formatRupiah(String(n), "")) : "");
  } else {
    $el.val(n > 0 ? String(n) : "");
  }
}


function draw_stok_dt(result, custId) {
  initDTStokOnce();

  const useHEP = DISKON_POTONG_CUSTOMER_ID.includes(Number(custId));

  dtStok.clear();

  if (!Array.isArray(result) || result.length === 0) {
    dtStok.draw();
    return;
  }

  for (let i = 0; i < result.length; i++) {
    const r = result[i];

    const Kd_Produk = r.Kd_Produk;
    const Nama = r.Nama;
    const Sisa_Stok = r.Sisa_Stok == null ? 0 : r.Sisa_Stok;

    // ambil harga raw
    const Harga_HET_raw = r.Harga_6;
    const Harga_HEP_raw = r.Harga_HEP;
    const Harga_HED_raw = r.Harga_HED;
    const Harga_HEN_raw = r.Harga_HEN;

    // ✅ normalisasi jadi integer rupiah
    const Harga_HET = toIntRupiah(Harga_HET_raw);
    const Harga_HEP = toIntRupiah(Harga_HEP_raw);
    const Harga_HED = toIntRupiah(Harga_HED_raw);
    const Harga_HEN = toIntRupiah(Harga_HEN_raw);

    const Url_Img = r.Url_Img || "";
    const Safety_Stok = r.Safety_Stok == null ? 0 : r.Safety_Stok;
    const Discount = r.Diskon == null ? 0 : r.Diskon;
    const Satuan = r.Satuan || "";

    const classRed = Sisa_Stok < Safety_Stok ? "stok-warning" : "";
    const disabled = Sisa_Stok <= 0 ? "disabled" : "";

    // ✅ harga utama untuk transaksi
    const hargaMain = useHEP ? (Harga_HEP || 0) : (Harga_HET || 0);

    const hargaMainView =
      hargaMain > 0 ? formatRupiah(String(hargaMain), "Rp. ") : "-";

    // ✅ tampilan kolom harga
    // - customer HEP: tampil HEP saja
    // - selain itu: HET / HED / HEN
    let hargaCell = "";
    if (useHEP) {
      hargaCell = `HEP: ${hargaMainView}`;
    } else {
      const hargaHEDView = Harga_HED ? simpleFormat(Harga_HED) : "-";
      const hargaHENView = Harga_HEN ? simpleFormat(Harga_HEN) : "-";
      hargaCell = `HET: ${hargaMainView} / HED: ${hargaHEDView} / HEN: ${hargaHENView}`;
    }

    const aksi = `
      <a href="#"
        class="button primary pilih-produk ${disabled}"
        dataImg="${Url_Img}"
        dataID="${Kd_Produk}"
        dataNama="${Nama}"
        dataHarga="${hargaMain}"
        dataStok="${Sisa_Stok}"
        dataDiskon="${Discount}"
        dataSatuan="${Satuan}"
      >Pilih</a>
    `;

    dtStok.row.add([
      `<div class="text-center ${classRed}">${i + 1}</div>`,
      `<div class="${classRed}">${Kd_Produk}</div>`,
      `<div class="${classRed}">${Nama}</div>`,
      `<div class="${classRed}">${Sisa_Stok}</div>`,
      `<div class="${classRed}">${hargaCell}</div>`,
      aksi,
    ]);
  }

  dtStok.draw(false);
}


function draw_stok2(result) {
	var Number = 1;
	for (i = 0; i < result.length; i++) {
		var Kd_Produk = result[i].Kd_Paket;
		var Nama = result[i].Nama;
		// var Sisa_Stok = (result[i].Sisa_Stok) == null ? 0 : result[i].Sisa_Stok;
		var Harga = result[i].Harga_Jual;
		var Satuan = result[i].Satuan;
		var Url_Img = null;

		var Harg = parseFloat(Harga).toFixed(0).replace(".", ",");
		var output_h = "<p>Harga : " + formatRupiah(Harg, "Rp. ") + "</p>";

		var output = '<tr class="row-table">';
		output += '<td class="text-center">' + Number++ + "</td>";
		output += "<td>" + Kd_Produk + "</td>";
		output += "<td>" + Nama + "</td>";
		output += "<td>1</td>";
		output +=
			'<td><button class="button m-1" data-role="popover" data-popover-text="' +
			output_h +
			'" data-popover-trigger="focus" data-popover-hide="0">Cek Harga</button></td>';
		output +=
			'<td><a href="#" class="button primary pilih-produk" dataImg="' +
			Url_Img +
			'" dataID="' +
			Kd_Produk +
			'" dataNama="' +
			Nama +
			'" dataHarga="' +
			Harg +
			'" dataStok="1" dataSatuan="' +
			Satuan +
			'">Pilih</a></td>';
		output += "</tr>";

		$("#body-table-3").append(output);
	}

	$("#table-3").dataTable();
}
// Akhir Data Stok Produk

// Function
// Filter Form
$(document).on("change", "#Kd_Pembayaran", function () {
	var key = $(this).val();
	// console.log(key);
	if (key == 6) {
		$(".un-d-cash").removeClass("d-none");
		$(".un-d-cv").removeClass("d-none");
		$(".un-d-tf").removeClass("d-none");

		$(".un-d-voc").addClass("d-none");
	} else if (key == 5) {
		$(".un-d-cash").removeClass("d-none");
		$(".un-d-voc").removeClass("d-none");
		$(".un-d-tf").removeClass("d-none");

		$(".un-d-cv").addClass("d-none");
	} else if (key == 3 || key == 2 || key == 7) {
		$(".un-d-cash").removeClass("d-none");
		$(".un-d-voc").removeClass("d-none");
		$(".un-d-cv").removeClass("d-none");

		$(".un-d-tf").addClass("d-none");
	} else if (key == 1) {
		$(".un-d-voc").removeClass("d-none");
		$(".un-d-cv").removeClass("d-none");
		$(".un-d-tf").removeClass("d-none");

		$(".un-d-cash").addClass("d-none");
	} else {
		$(".un-d-cash").removeClass("d-none");
		$(".un-d-voc").removeClass("d-none");
		$(".un-d-cv").removeClass("d-none");
		$(".un-d-tf").removeClass("d-none");
	}
});

// Function Max Qty
$(document).on("change", ".Harga", function () {
	var value = $(this).val();
	var max = $(this).attr("dataMax");

	if (value !== "" && value.indexOf(".") === -1) {
		$(this).val(Math.max(Math.min(value, max), 0));
	}
});

// Function Max Qty
$(document).on("input", ".Qty", function () {
	var value = $(this).val();
	var max = $(this).attr("dataMax");

	if (value !== "" && value.indexOf(".") === -1) {
		$(this).val(Math.max(Math.min(value, max), 0));
	}
});

function promotionItem(Total_Bersih) {
	var Status = $("#Keterangan_Promo").attr("dataStatus");
	if (Status == 1) {
		var Min = $("#Keterangan_Promo").attr("dataMin");
		var dis = $("#Keterangan_Promo").attr("dataDiskon");

		// var Total_Bersih = $('#Grand_Tot').val();
		console.log(Total_Bersih);
		if (Total_Bersih >= Min) {
			var Har = (Total_Bersih * dis) / 100;
			$(".Btn-PromoItem").attr("dataHarga", Har);

			$(".Btn-PromoItem").removeClass("disabled");
		} else {
			$(".Btn-PromoItem").addClass("disabled");
		}
	}
}

function promovoucher(Total_Bersih) {
	if (Total_Bersih >= 1) {
		$(".Btn-Voucher").removeClass("disabled");
		$(".input-Voucher").removeClass("disabled");
		$(".Btn-Voucher-Modal").removeClass("disabled");
	} else {
		$(".Btn-Voucher-Modal").addClass("disabled");
		$(".Btn-Voucher").addClass("disabled");
		$(".Btn-CnclVoucher").addClass("disabled");
		$(".input-Voucher").addClass("disabled");
	}
}

function promoHET(Total_Bersih) {
	var No_Transaksi = $("#No_Transaksi").val();
	if (Total_Bersih >= 100000) {
		$.ajax({
			url: "Transaksi/cekPromoHET",
			type: "POST",
			data: { Total_Bersih: Total_Bersih, No_Transaksi },
			dataType: "JSON",
			success: function (result) {
				console.log(result);			
				if (result.status == false) {
					Swal.fire({
						icon: "error",
						title: result.Msg,
						showConfirmButton: true,
					});
				} else {					
					$(".Btn-PromoHET").removeClass("disabled");
					$("#textHET").removeClass("d-none");
					document.getElementById("textHET").innerHTML = result.keterangan;
					// console.log(result);
					$("#Dis_het").val(result.discount);
					$("#id_het").val(result.id);
					var dischet = parseFloat(result.discount);
					const disVoucher = $("#Dis_voc")
						.val()
						.replace(/[&\/\\#,+()$~%.'":*?<>{}]/g, "");				
					var totalDiskon = $("#Dis_Tot")
						.val()
						.replace(/[&\/\\#,+()$~%.'":*?<>{}]/g, "");
					var subTotal = $("#Grand_Tot")
						.val()
						.replace(/[&\/\\#,+()$~%.'":*?<>{}]/g, "");
					if (
						typeof disVoucher === "string" &&
						disVoucher.trim().length !== 0
					) {
						//mengembalikan subtotal sebelum dikurang voucher
						console.log(subTotal, disVoucher);
						subTotal = parseFloat(subTotal) + parseFloat(disVoucher);
						if (
							typeof totalDiskon === "string" &&
							totalDiskon.trim().length !== 0
						) {
							totalDiskon = parseFloat(totalDiskon) - parseFloat(disVoucher);
						}
					}

					var Sub_Total =
						parseFloat(subTotal) -
						(parseFloat(dischet) / 100) * parseFloat(subTotal) -
						parseFloat(disVoucher !== "" ? disVoucher : 0);
					var Sub_Total = parseFloat(Sub_Total).toFixed(0).replace(".", ",");
					var Total_Diskon =
						(parseFloat(dischet) / 100) * parseFloat(subTotal) +
						parseFloat(totalDiskon) +
						parseFloat(disVoucher !== "" ? disVoucher : 0);
					var Total_Diskon = parseFloat(Total_Diskon)
						.toFixed(0)
						.replace(".", ",");
					console.log(dischet, disVoucher, Total_Bersih, Sub_Total, subTotal);

					$("#Grand_Tot").val(formatRupiah(Sub_Total.toString(), ""));
					$("#Dis_Tot").val(formatRupiah(Total_Diskon.toString(), ""));
				}
			},
			error: function (jqXHR, textStatus, errorThrown) {
				Swal.fire({
					position: "top-end",
					icon: "error",
					title: "Fatal Error, Hubungin Admin !!!",
					showConfirmButton: false,
					timer: 1000,
				});
			},
		});
	} else {
		$(".Btn-PromoHET").addClass("disabled");
		$("#textHET").addClass("d-none");
		$("#Dis_het").val("0");
	}
}

// Function Reset Form
function resetForm() {
	$(".form").addClass("disabled");
	$("#form").trigger("reset");
	$("#Id_Customer").data("select").val("");
	$("#Id_Karyawan").data("select").val("");
	// Reset Msg
	$("#msg_feed").html("");
	$("#Barcode").parent().removeClass("invalid");
	// Reset Data Pada Rincian Tabel
	$("#body-table-form").html(""); //Id Tabel Body
	// Reset View Image
	$("#view-img").attr("src", "");
	$("#Sub_Tot").val(0);
	$("#Dis_Tot").val(0);
	$("#Grand_Tot").val(0);
	$("#Dis_voc").val("");
	$("#Dis_het").val("");
	$("#no_voucher").val("");
	$("#textvoucher").addClass("d-none");
	$("#textHET").addClass("d-none");
	$("#sumber_voc").val("");
	$(".Btn-Voucher").addClass("disabled");
	$(".Btn-CnclVoucher").addClass("disabled");
	$(".Btn-Voucher-Modal").addClass("disabled");
	voucherList = [];
	selectedVoucher = [];
	initSelectedVoucherListView();
	hideDiskonPotongUI(true);

}

// Function Hitung
$(document).on("input", "#Bayar", function () {
	if ($(this).val() != "") {
		var Harga = $("#Tot").val().replace(/\./g, "");
		var By = $("#Bayar").val().replace(/\./g, "");
		var Vc = $("#Nominal_Voc").val().replace(/\./g, "");

		var Bayar = By == "" ? 0 : By;
		var Voucher = Vc == "" ? 0 : Vc;

		var Kembalian = parseInt(Bayar) + parseInt(Voucher) - Harga;

		if (Kembalian < 0) {
			$("#Kembalian").val("- " + formatRupiah(Kembalian.toString(), ""));
			$(".button.Tann").addClass("disabled");
		} else {
			$("#Kembalian").val(formatRupiah(Kembalian.toString(), ""));
			$(".button.Tann").removeClass("disabled");
		}
	}
});

// Function Hitung
$(document).on("input", "#Nominal_Voc", function () {
	if ($(this).val() != "") {
		var Harga = $("#Tot").val().replace(/\./g, "");
		var By = $("#Bayar").val().replace(/\./g, "");
		var Vc = $("#Nominal_Voc").val().replace(/\./g, "");

		var Bayar = By == "" ? 0 : By;
		var Voucher = Vc == "" ? 0 : Vc;

		var Kembalian = parseInt(Bayar) + parseInt(Voucher) - Harga;

		// console.log(Kembalian);

		if (Kembalian < 0) {
			$("#Kembalian").val("- " + formatRupiah(Kembalian.toString(), ""));
			$(".button.Tann").addClass("disabled");
		} else {
			$("#Kembalian").val(formatRupiah(Kembalian.toString(), ""));
			$(".button.Tann").removeClass("disabled");
		}
	}
});

// Function Seach No Transaksi
$(document).on("input", "#No_Trans", function () {
	var key = $(this).val();
	$(".list-search").html(
		'<a href="#" class="list-item disabled" dataNo=""><span class="mif-spinner4 ani-spin"></span> Searching. . .</a>'
	);
	if (key != "") {
		$(".list-search").removeClass("d-none");

		$.ajax({
			url: "Transaksi/CekNoTransaksi",
			data: { key: key },
			type: "POST",
			dataType: "JSON",
			success: function (result) {
				$(".list-search").html("");

				if (result.length != 0) {
					for (i = 0; i < result.length; i++) {
						var No_Transaksi = result.transaksi[i].No_Transaksi;
						var Jumlah = parseFloat(result.transaksi[i].Jumlah)
							.toFixed(0)
							.replace(".", ",");
						Jumlah = parseFloat(totalWithVoucher(result.vouchers, Jumlah))
							.toFixed(0)
							.replace(".", ",");
						var output =
							'<a href="#" class="list-item" dataNo="' +
							No_Transaksi +
							'" dataJumlah="' +
							Jumlah +
							'" dataBayar="' +
							+result.transaksi[i].Kd_Pembayaran +
							'" dataNominal="' +
							result.transaksi[i].Nominal_Bayar +
							'" dataVoc="' +
							result.transaksi[i].Nominal_Voc +
							'">' +
							No_Transaksi +
							"</a>";
						$(".list-search").append(output);
					}
				} else {
					var output =
						'<a href="#" class="list-item" dataNo="">Data Not Found</a>';
					$(".list-search").html(output);
				}
			},
		});
	} else {
		$(".list-search").html(
			'<a href="#" class="list-item disabled" dataNo="">Type For Search. . .</a>'
		);
	}
});

$(document).on("focusout", "#No_Trans", function () {
	var delay = 150;
	setTimeout(function () {
		$(".list-search").addClass("d-none");
		$(".list-search").html("");
	}, delay);
});

$(document).on("focus", "#No_Trans", function () {
	$(".list-search").removeClass("d-none");
	$(".list-search").html(
		'<a href="#" class="list-item disabled" dataNo="">Type For Search. . .</a>'
	);

	var key = $(this).val();

	if (key != "") {
		$.ajax({
			url: "Transaksi/CekNoTransaksi",
			data: { key: key },
			type: "POST",
			dataType: "JSON",
			success: function (result) {
				$(".list-search").html("");

				if (result.length != 0) {
					for (i = 0; i < result.length; i++) {
						var No_Transaksi = result.transaksi[i].No_Transaksi;
						var Jumlah = parseFloat(result.transaksi[i].Jumlah)
							.toFixed(0)
							.replace(".", ",");
						Jumlah = parseFloat(totalWithVoucher(result.vouchers, Jumlah))
							.toFixed(0)
							.replace(".", ",");
						var output =
							'<a href="#" class="list-item" dataNo="' +
							No_Transaksi +
							'" dataJumlah="' +
							Jumlah +
							'">' +
							No_Transaksi +
							"</a>";
						$(".list-search").append(output);
					}
				} else {
					var output =
						'<a href="#" class="list-item" dataNo="">Data Not Found</a>';
					$(".list-search").html(output);
				}
			},
		});
	} else {
		$(".list-search").html(
			'<a href="#" class="list-item disabled" dataNo="">Type For Search. . .</a>'
		);
	}
});

$(document).on("click", ".list-item", function () {
	var No_Transaksi = $(this).attr("dataNo");
	$.ajax({
		url: "Transaksi/CekNoTransaksi",
		data: { key: No_Transaksi },
		type: "POST",
		dataType: "JSON",
		success: function (result) {
			var No_Trans = result.transaksi[0].No_Transaksi;
			var Jumlah = parseFloat(result.transaksi[0].Jumlah)
				.toFixed(0)
				.replace(".", ",");
			var Bayar = parseFloat(result.transaksi[0].Nominal_Bayar)
				.toFixed(0)
				.replace(".", ",");
			var Voc = parseFloat(result.transaksi[0].Nominal_Voc)
				.toFixed(0)
				.replace(".", ",");
			Jumlah = parseFloat(totalWithVoucher(result.vouchers, Jumlah))
				.toFixed(0)
				.replace(".", ",");
			console.log("edit");

			$("#No_Trans").val(No_Trans);
			$("#Tot").val(formatRupiah(Jumlah.toString(), ""));
			$("#Nominal_Voc").val(formatRupiah(Voc.toString(), ""));
			$("#Ket_Voc").val(result.transaksi[0].Ket_Voc);
			$("#No_Ref").val(result.transaksi[0].No_Ref);
			$("#Bayar").val(formatRupiah(Bayar.toString(), ""));
			$("#Kd_Pembayaran").data("select").val(result.transaksi[0].Kd_Pembayaran);
			$("#Kode_Bank").data("select").val(result.transaksi[0].Kode_Bank);
			var Harga = $("#Tot").val().replace(/\./g, "");
			var By = $("#Bayar").val().replace(/\./g, "");
			var Vc = $("#Nominal_Voc").val().replace(/\./g, "");
			var Bayar = By == "" ? 0 : By;
			var Voucher = Vc == "" ? 0 : Vc;
			var Kembalian = parseInt(Bayar) + parseInt(Voucher) - Harga;

			if (Kembalian < 0) {
				$("#Kembalian").val("- " + formatRupiah(Kembalian.toString(), ""));
				$(".button.Tann").addClass("disabled");
			} else {
				$("#Kembalian").val(formatRupiah(Kembalian.toString(), ""));
				$(".button.Tann").removeClass("disabled");
			}
		},
	});
	// Akhir Ajax
});
// End Function Seach No Transaksi

// Barcode
$(document).on("keyup", "#Barcode", function (event) {
	var No_Transaksi = $("#No_Transaksi").val();
	if (event.keyCode === 13) {
		event.preventDefault();

		var Kode = $(this).val();

		if (Kode != "") {
			$.ajax({
				url: "Transaksi/saveRincBarcode",
				type: "POST",
				data: { No_Transaksi: No_Transaksi, Barcode: Kode },
				dataType: "JSON",
				success: function (result) {
					if (result.Status == true) {
						Swal.fire({
							position: "top-end",
							icon: "success",
							width: 400,
							title: result.Msg,
							showConfirmButton: false,
							timer: 1000,
						});
						var delay = 100;
						setTimeout(function () {
							loadList();
							$("#msg_feed").html();
							$("#Barcode").parent().removeClass("invalid");
						}, delay);
					} else {
						$("#msg_feed").html(result.Msg);
						$("#Barcode").parent().addClass("invalid");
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
	}
});

// Action Tambah
$(document).on("click", ".btn-Tambah-1", function () {
	method_1 = "Add";
	$(".form").removeClass("disabled");

	$.ajax({
		url: "Transaksi/getNoTransaksi",
		type: "POST",
		dataType: "JSON",
		success: function (result) {
			console.log(result);
			$("#No_Transaksi").val(result.No_Transaksi);
			$("#Tgl_Transaksi").val($("#Tgl_Transaksi").attr("dataTanggal"));

			$(".btn-Tambah-1").addClass("disabled");
			$(".btn-Batal-1").addClass("disabled");
			$(".btn-Print").addClass("disabled");
		},
		error: function (jqXHR, textStatus, errorThrown) {
			Swal.fire({
				position: "top-end",
				icon: "error",
				title: "Fatal Error, Hubungin Admin !!!",
				showConfirmButton: false,
				timer: 1000,
			});
		},
	});
});

//Action Masukkan Voucher
$(document).on("click", ".Btn-Voucher", function () {

	var nomor_voucher = $("#no_voucher").val();
	var transaksiNo = $("#No_Transaksi").val();
	Swal.fire({
		title: "Apa kamu Yakin?",
		text: "Kamu Akan menghapus discount Promo HET jika menggunakan Voucher ?",
		icon: "warning",
		showCancelButton: true,
		confirmButtonColor: "#3085d6",
		cancelButtonColor: "#d33",
		confirmButtonText: "Yes, Gunakan Voucher!",
	}).then((isConfirm) => {
		if (isConfirm) {
			$.ajax({
				url: "Transaksi/cekNoVoucher",
				type: "POST",
				data: { nomor_voucher: nomor_voucher },
				dataType: "JSON",
				success: function (result) {			
					if (result.status == 0) {
						Swal.fire({						
							icon: "error",
							title: result.Msg,
							showConfirmButton: true,
						});
					} else {
						let nominal = 0;
						let nominal_voucher = parseFloat(result.nominal)
							.toFixed(0)
							.replace(".", ",");
						if (result.jenis_nominal === "value") {
							nominal = nominal_voucher;
						} else {
							const grand_total = parseFloat($("#sub_total_bersih").val());							
							nominal = grand_total * (nominal_voucher / 100);
						}
						$("#Dis_voc").val(parseFloat(nominal).toFixed(0).replace(".", ","));
						$("#Dis_het").val("");
						$("#sumber_voc").val(result.sumber);
						$("#textvoucher").removeClass("d-none");
						$("#textHET").addClass("d-none");
						$(".Btn-PromoHET").addClass("disabled");
						$(".Btn-CnclVoucher").removeClass("disabled");
						document.getElementById(
							"textvoucher"
						).innerHTML = `Nominal Voucher yang digunakan : ${
							result.jenis_nominal === "value"
								? "Rp. " + formatRupiah(nominal_voucher, "")
								: nominal_voucher + "%"
						}`;
						saveVoucher(transaksiNo, nomor_voucher, nominal, result.sumber);
					}
				},
				error: function (jqXHR, textStatus, errorThrown) {
					Swal.fire({
						position: "top-end",
						icon: "error",
						title: "Fatal Error, Hubungin Admin !!!",
						showConfirmButton: false,
						timer: 1000,
					});
				},
			});
		}
	});
});

$(document).on("click", ".Btn-CnclVoucher", function () {
	var transaksiNo = $("#No_Transaksi").val();
	Swal.fire({
		title: "Apa kamu Yakin?",
		text: "Akan membatalkan Penggunaan Voucher ?",
		icon: "warning",
		showCancelButton: true,
		confirmButtonColor: "#3085d6",
		cancelButtonColor: "#d33",
		confirmButtonText: "Yes, Batal!",
	}).then((isConfirm) => {
		if (isConfirm) {
			$.ajax({
				url: "Transaksi/BatalVoucher",
				type: "POST",
				data: { transaksiNo: transaksiNo },
				dataType: "JSON",
				success: function (result) {
					var nominal = parseFloat(result.nominal).toFixed(0).replace(".", ",");
					if (result.Status == true) {
						Swal.fire({
							icon: "success",
							title: result.Msg,
							showConfirmButton: true,
						});

						$("#Dis_voc").val("");
						$("#sumber_voc").val("");
						$("#textvoucher").addClass("d-none");
						$("#textHET").removeClass("d-none");
						$(".Btn-CnclVoucher").addClass("disabled");
						$("#no_voucher").val("");
						loadList();
					} else {
						Swal.fire({
							icon: "error",
							title: result.Msg,
							showConfirmButton: true,
						});
					}
				},
				error: function (jqXHR, textStatus, errorThrown) {
					Swal.fire({
						position: "top-end",
						icon: "error",
						title: "Fatal Error, Hubungin Admin !!!",
						showConfirmButton: false,
						timer: 1000,
					});
				},
			});
		}
	});
});

// Action masukkan Merchandise
$(document).on("click", ".Btn-PromoHET", function () {
	var dialog = $(".dialog-4").data("dialog");
	dialog.show();
	var Har = $(this).attr("dataHarga");
	$("#body-table-6").html(
		'<tr class="animated fadeIn"><td colspan="6" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>'
	);
	$.ajax({
		url: "Transaksi/getDataPromoHET",
		data: { Harga: Math.floor(Har) },
		type: "POST",
		dataType: "JSON",
		success: function (result) {
			$("#table-6").DataTable().destroy(); //Id Tabel
			$("#body-table-6").html(""); //Id Tabel Body
			draw_data_6(result);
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

function draw_data_6(result) {
	var Numbers = 1;
	for (i = 0; i < result.length; i++) {
		var Kd_Produk = result[i].Kd_Produk;
		var Nama = result[i].Nama;
		var Sisa_Stok = result[i].Sisa_Stok == null ? 0 : result[i].Sisa_Stok;
		var Harga = result[i].Harga;
		var Harga_ = result[i].Harga_6;
		var Url_Img = result[i].Url_Img;
		var Safety_Stok = result[i].Safety_Stok;
		var Discount = result[i].Diskon;
		var Satuan = result[i].Satuan;

		var array_H = Harga_;
		var output_h = "";
		var no = 1;
		var ClassRed = "";
		var ClassDisabled = "";
		if (Sisa_Stok < Safety_Stok) {
			ClassRed = "stok-warning";
		}
		if (Sisa_Stok <= 0) {
			ClassDisabled = "disabled";
		}
		var output = '<tr class="row-table ' + ClassRed + '">';
		output += '<td class="text-center">' + Numbers++ + "</td>";
		output += "<td>" + Kd_Produk + "</td>";
		output += "<td>" + Nama + "</td>";
		output += "<td>" + Sisa_Stok + "</td>";
		output += "<td>" + formatRupiah(Harga_, "Rp. ") + "</td>";
		output +=
			'<td><a href="#" class="button primary pilih-produk-2 ' +
			ClassDisabled +
			'" dataImg="' +
			Url_Img +
			'" dataID="' +
			Kd_Produk +
			'" dataNama="' +
			Nama +
			'" dataHarga="' +
			Harga_ +
			'" dataStok="' +
			Sisa_Stok +
			'" dataDiskon="' +
			Discount +
			'" dataSatuan="' +
			Satuan +
			'">Pilih</a></td>';
		output += "</tr>";

		$("#body-table-6").append(output);
	}

	$("#table-6").dataTable();
}

function saveVoucher(transaksiNo, nomor_voucher, nominal, sumber) {
	$.ajax({
		url: "Transaksi/saveVoucher",
		type: "POST",
		data: {
			transaksiNo: transaksiNo,
			nomor_voucher: nomor_voucher,
			nominal: nominal,
			sumber: sumber,
		},
		dataType: "JSON",
		success: function (result) {
			console.log(result);
			if ((result.Status = true)) {
				Swal.fire({
					position: "top-end",
					icon: "success",
					title: result.Msg,
					showConfirmButton: false,
					timer: 1000,
				});
				loadList();
			} else {
				Swal.fire({					
					icon: "error",
					title: result.Msg,
					showConfirmButton: false,
					timer: 1000,
				});
			}
		},
		error: function (jqXHR, textStatus, errorThrown) {
			Swal.fire({
				position: "top-end",
				icon: "error",
				title: "Fatal Error, Hubungin Admin !!!",
				showConfirmButton: false,
				timer: 1000,
			});
		},
	});
}

// Action Ambil Bonus
$(document).on("click", ".Btn-PromoItem", function () {
	var dialog = $(".dialog-2").data("dialog");
	dialog.show();

	var Har = $(this).attr("dataHarga");

	console.log(Math.floor(Har));

	$("#body-table-5").html(
		'<tr class="animated fadeIn"><td colspan="6" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>'
	);
	$.ajax({
		url: "Transaksi/getDataBonus",
		data: { Harga: Math.floor(Har) },
		type: "POST",
		dataType: "JSON",
		success: function (result) {
			$("#table-5").DataTable().destroy(); //Id Tabel
			$("#body-table-5").html(""); //Id Tabel Body
			draw_data_5(result);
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

function draw_data_5(result) {
	var Numbers = 1;
	for (i = 0; i < result.length; i++) {
		var Kd_Produk = result[i].Kd_Produk;
		var Nama = result[i].Nama;
		var Sisa_Stok = result[i].Sisa_Stok == null ? 0 : result[i].Sisa_Stok;
		var Harga = result[i].Harga;
		var Harga_ =
			result[i].Harga_1 + ";" + result[i].Harga_2 + ";" + result[i].Harga_3;
		var Harga_ = result[i].Harga_3;
		var Url_Img = result[i].Url_Img;
		var Safety_Stok = result[i].Safety_Stok;
		var Discount = result[i].Diskon;
		var Satuan = result[i].Satuan;

		var array_H = Harga_.split(";");
		var output_h = "";
		var no = 1;
		for (h = 0; h < array_H.length; h++) {
			output_h +=
				"<p>Harga " + no++ + " : " + formatRupiah(array_H[h], "Rp. ") + "</p>";
		}

		var ClassRed = "";
		var ClassDisabled = "";

		if (Sisa_Stok < Safety_Stok) {
			ClassRed = "stok-warning";
		}
		if (Sisa_Stok <= 0) {
			ClassDisabled = "disabled";
		}

		var output = '<tr class="row-table ' + ClassRed + '">';
		output += '<td class="text-center">' + Numbers++ + "</td>";
		output += "<td>" + Kd_Produk + "</td>";
		output += "<td>" + Nama + "</td>";
		output += "<td>" + Sisa_Stok + "</td>";
		output += "<td>" + formatRupiah(Harga_, "Rp. ") + "</td>";
		output +=
			'<td><a href="#" class="button primary pilih-produk-2 ' +
			ClassDisabled +
			'" dataImg="' +
			Url_Img +
			'" dataID="' +
			Kd_Produk +
			'" dataNama="' +
			Nama +
			'" dataHarga="' +
			Harga_ +
			'" dataStok="' +
			Sisa_Stok +
			'" dataDiskon="' +
			Discount +
			'" dataSatuan="' +
			Satuan +
			'">Pilih</a></td>';
		output += "</tr>";

		$("#body-table-5").append(output);
	}

	$("#table-5").dataTable();
}

// Action Pilih Kategori
$(document).on("change", "#Pilih-warehouse", function () {
	getDataStok();
});

// Action Batal Form
$(document).on("click", ".btn-cancel", function () {
	method_1 = "";
	var no_transaksi = $("#No_Transaksi").val();
	$.ajax({
		url: "Transaksi/deleteTransaksi",
		type: "POST",
		data: { no_transaksi: no_transaksi },
		dataType: "JSON",
		success: function (result) {
			if (result.Status == true) {
				Swal.fire({
					position: "top-end",
					icon: "success",
					width: 400,
					title: result.Msg,
					showConfirmButton: false,
					timer: 1000,
				});

				resetForm();
				$(".btn-Tambah-1").removeClass("disabled");
				$(".btn-Batal-1").removeClass("disabled");
				$(".btn-Print").removeClass("disabled");
			} else {
				Swal.fire({
					position: "top-end",
					icon: "error",
					title: result.Msg,
					showConfirmButton: false,
					timer: 1000,
				});
			}
		},
		error: function (jqXHR, textStatus, errorThrown) {
			Swal.fire({
				position: "top-end",
				icon: "error",
				title: "Fatal Error, Hubungin Admin !!!",
				showConfirmButton: false,
				timer: 1000,
			});
		},
	});
});

function removeArr(key, value) {
	if (value == undefined) return;

	for (var i in Keranjang) {
		if (Keranjang[i][key] == value) {
			Keranjang.splice(i, 1);
		}
	}
}

// Action Hapus Row
$(document).on("click", ".btn-Hapus-from", function () {
	var Kd_Produk = $(this).attr("dataKode");
	var Id = $(this).attr("dataId");
	var no_transaksi = $("#No_Transaksi").val();
	$.ajax({
		url: "Transaksi/deleteRinc",
		type: "POST",
		data: { Kd_Produk: Kd_Produk, Id: Id, no_transaksi: no_transaksi },
		dataType: "JSON",
		success: function (result) {
			if (result.Status == true) {
				Swal.fire({
					position: "top-end",
					icon: "success",
					width: 400,
					title: result.Msg,
					showConfirmButton: false,
					timer: 1000,
				});
				var delay = 100;
				setTimeout(function () {
					loadList();
				}, delay);
			} else {
				Swal.fire({
					position: "top-end",
					icon: "error",
					title: result.Msg,
					showConfirmButton: false,
					timer: 1000,
				});
			}
		},
		error: function (jqXHR, textStatus, errorThrown) {
			Swal.fire({
				position: "top-end",
				icon: "error",
				title: "Fatal Error, Hubungin Admin !!!",
				showConfirmButton: false,
				timer: 1000,
			});
		},
	});
});

// Action Close Modal Cetak
$(document).on("click", ".closed", function () {
	$("#form-cetak").trigger("reset");
	$("#Kode_Bank").data("select").val("");
	$("#Kd_Pembayaran").data("select").val("");
	$("#JthTemp").data("calendarpicker").val("");

	$("#modal-print").modal("hide");
});

// Close Modal Pembatalan
$(document).on("click", ".close-pembatalan", function () {
	$("#form-pembatalan").trigger("reset");
	$("#modal-pembatalan").modal("hide");
});

// Cari Transaksi
$(document).on("click", ".btn-CariTransaksi-1", function () {
	var dialog = $(".dialog-transaksi").data("dialog");
	dialog.show();

	$("#body-table-transaksi").html(
		'<tr class="animated fadeIn"><td colspan="6" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>'
	);
	$.ajax({
		url: "Transaksi/getDataTransaksi",
		type: "POST",
		dataType: "JSON",
		success: function (result) {
			$("#table-transaksi").DataTable().destroy(); //Id Tabel
			$("#body-table-transaksi").html(""); //Id Tabel Body
			draw_data_transaksi(result, "No_Trans");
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

// Cari Transaksi
$(document).on("click", ".btn-CariTransaksi-2", function () {
	var dialog = $(".dialog-transaksi").data("dialog");
	dialog.show();

	$("#body-table-transaksi").html(
		'<tr class="animated fadeIn"><td colspan="6" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>'
	);
	$.ajax({
		url: "Transaksi/getDataTransaksi",
		type: "POST",
		dataType: "JSON",
		success: function (result) {
			$("#table-transaksi").DataTable().destroy(); //Id Tabel
			$("#body-table-transaksi").html(""); //Id Tabel Body
			draw_data_transaksi(result, "cariTrans");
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

function draw_data_transaksi(result, formId) {
	// console.log(formId);
	for (i = 0; i < result.length; i++) {
		var No_Transaksi = result[i].No_Transaksi;
		var Tgl_Transaksi = result[i].Tgl_Transaksi;
		var Nama_Costumer = result[i].Nama_Costumer;
		var Nama_Karyawan = result[i].Nama_Karyawan;
		var Nama_Pembayaran =
			result[i].Nama_Pembayaran == null ? "-" : result[i].Nama_Pembayaran;

		var output = "<tr>";
		output += "<td>" + No_Transaksi + "</td>";
		output += "<td>" + Tgl_Transaksi + "</td>";
		output += "<td>" + Nama_Costumer + "</td>";
		output += "<td>" + Nama_Karyawan + "</td>";
		output += "<td>" + Nama_Pembayaran + "</td>";
		output +=
			'<td><a href="#" class="button pilih-transaksi" dataID="' +
			No_Transaksi +
			'" formId="' +
			formId +
			'">Pilih</a></td>';
		output += "</tr>";

		$("#body-table-transaksi").append(output);
	}

	$("#table-transaksi").dataTable();
}

// Action Pilih Transaksi
$(document).on("click", ".pilih-transaksi", function () {
	debugger;
	var dialog = $(".dialog-transaksi").data("dialog");
	var No_Transaksi = $(this).attr("dataID");
	var formId = $(this).attr("formId");
	dialog.close();
	$("#" + formId).val(No_Transaksi);
	if (formId == "No_Trans") {
		$.ajax({
			url: "Transaksi/CekNoTransaksi",
			data: { key: No_Transaksi },
			type: "POST",
			dataType: "JSON",
			success: function (result) {
				var No_Trans = result.transaksi[0].No_Transaksi;
				var Jumlah = parseFloat(result.transaksi[0].Jumlah)
					.toFixed(0)
					.replace(".", ",");
				var JumlahKotor = parseFloat(result.transaksi[0].JumlahKotor)
					.toFixed(0)
					.replace(".", ",");
				var diskon_het = result.transaksi[0].diskon_het;
				var diskon_potong = result.transaksi[0].diskon_potong;
				var nominal_voucher = parseFloat(result.transaksi[0].nominal_voucher)
					.toFixed(0)
					.replace(".", ",");
				var Bayar = parseFloat(result.transaksi[0].Nominal_Bayar)
					.toFixed(0)
					.replace(".", ",");
				var Voc = parseFloat(result.transaksi[0].Nominal_Voc)
					.toFixed(0)
					.replace(".", ",");
				var Dis_HET = (parseFloat(diskon_het) / 100) * Jumlah;
				var allDiskon = parseFloat(Dis_HET) + parseFloat(nominal_voucher) + parseFloat(diskon_potong);
				var TotalBelanja = Jumlah - allDiskon;
				var TotalBelanja = parseFloat(TotalBelanja)
					.toFixed(0)
					.replace(".", ",");
				// console.log(Jumlah);
				TotalBelanja = parseFloat(
					totalWithVoucher(result.vouchers, TotalBelanja)
				)
					.toFixed(0)
					.replace(".", ",");
				console.log(TotalBelanja);

				$("#No_Trans").val(No_Trans);
				$("#Tot").val(formatRupiah(TotalBelanja.toString(), ""));
				$("#Nominal_Voc").val(formatRupiah(Voc.toString(), ""));
				$("#Ket_Voc").val(result.transaksi[0].Ket_Voc);
				$("#No_Ref").val(result.transaksi[0].No_Ref);
				$("#Bayar").val(formatRupiah(Bayar.toString(), ""));
				$("#Kd_Pembayaran")
					.data("select")
					.val(result.transaksi[0].Kd_Pembayaran);
				$("#Kode_Bank").data("select").val(result.transaksi[0].Kode_Bank);

				var Harga = $("#Tot").val().replace(/\./g, "");
				var By = $("#Bayar").val().replace(/\./g, "");
				var Vc = $("#Nominal_Voc").val().replace(/\./g, "");

				var Bayar = By == "" ? 0 : By;
				var Voucher = Vc == "" ? 0 : Vc;

				var Kembalian = parseInt(Bayar) + parseInt(Voucher) - Harga;

				if (Kembalian < 0) {
					$("#Kembalian").val("- " + formatRupiah(Kembalian.toString(), ""));
					$(".button.Tann").addClass("disabled");
				} else {
					$("#Kembalian").val(formatRupiah(Kembalian.toString(), ""));
					$(".button.Tann").removeClass("disabled");
				}
			},
		});
	}
});

// Action Open Modal Print
$(document).on("click", ".btn-Print", function () {
	$("#modal-print").modal({ closable: false }).modal("show");
});

// Action Pembatalan Transaksi
$(document).on("click", ".btn-Batal-1", function () {
	$("#modal-pembatalan").modal({ closable: false }).modal("show");
});

function filterArr(harga) {
	return harga > 0;
}

const costumBtnCancel = Swal.mixin({
	customClass: {
		// confirmButton: 'btn btn-success',
		cancelButton: "button warning btn-cancel-swal",
	},
	buttonsStyling: false,
});

function OpenListHarga(arr) {
	var dialog = $(".dialog-3").data("dialog");
	var lenght = Keranjang.length - 1;

	var Harga = arr[lenght]["dataHarga"];

	// console.log(Harga);
	output = "";
	for (i = 0; i < Harga.length; i++) {
		s = i + 1;
		output +=
			'<div class="cell-12"><p class="text-left">Harga ' +
			s +
			'</p><Button class="button success w-100 btn-hrg" dataHarga="' +
			Harga[i] +
			'">' +
			formatRupiah(Harga[i], "Rp. ") +
			"</Button></div>";
	}

	// dialog.show();
	costumBtnCancel
		.fire({
			title: "Pilih Harga",
			icon: "question",
			html: output,
			showCloseButton: false,
			showCancelButton: true,
			showConfirmButton: false,
		})
		.then((result) => {
			/* Read more about handling dismissals below */
			if (result.dismiss === "cancel") {
				var lenght = Keranjang.length - 1;
				console.log("click");
				Keranjang.splice(lenght, 1);
			}
		});
}


$(document).on("click", ".btn-hrg", function () {
	Url_Img = "";
	Harga = $(this).attr("dataHarga");
	var lenght = Keranjang.length - 1;
	var Data = [];
	qty = 1;
	Jumlah_Kot = qty * Harga;
	dis =
		Keranjang[lenght]["dataDiskon"] == 0
			? 0
			: (Jumlah_Kot * Keranjang[lenght]["dataDiskon"]) / 100;
	jml = Jumlah_Kot - dis;

	Data.push({
		No_Transaksi: $("#No_Transaksi").val(),
		Kd_Produk: Keranjang[lenght]["Kd_Produk"],
		Qty: qty,
		Satuan: Keranjang[lenght]["dataSatuan"],
		Diskon: Keranjang[lenght]["dataDiskon"],
		Harga: Harga,
		Kategori: Keranjang[lenght]["dataKategori"],
		Jumlah: jml,
		Catatan: Keranjang[lenght]["dataCatatan"],
	});

	$.ajax({
		url: "Transaksi/saveRinc",
		type: "POST",
		data: { Data: Data },
		dataType: "JSON",
		success: function (result) {
			Swal.close();
			if (result.Status == true) {				
				setBonusItem(result.item_code, result.promo);
				loadList();
				Keranjang.length = 0;
			} else {
				Swal.fire({
					position: "top-end",
					icon: "error",
					title: result.Msg,
					showConfirmButton: false,
					timer: 1000,
				});
			}
		},
		error: function (jqXHR, textStatus, errorThrown) {
			Swal.fire({
				position: "top-end",
				icon: "error",
				title: "Fatal Error, Hubungin Admin !!!",
				showConfirmButton: false,
				timer: 1000,
			});
		},
	});
});

function draw_List(result) {
	let Total_Diskon = 0;
	let Total_Belanja = 0;
	let Total_Bersih = 0;
	for (g = 0; g < result.length; g++) {
		let Id = result[g].Id;
		let Kd_Produk = result[g].Kd_Produk;
		let Kategori = result[g].Kategori;
		let Nama = result[g].Nama;
		let Qty = result[g].Qty;
		let Discount = result[g].Discount2;
		let Sisa_Stok = result[g].Sisa_Stok;
		let Satuan = result[g].Satuan;
		let Harga = result[g].Harga;
		let Catatan = result[g].Catatan;
		let Jumlah = result[g].Jumlah;
		let Total_Jml = result[g].Total_Jml;
		let Min_Belanja = result[g].Min_Belanja == null ? 0 : result[g].Min_Belanja;
		let Diskon_Pk = result[g].Diskon_Pk == null ? 0 : result[g].Diskon_Pk;
		let Url_Img =
			result[g].Url_Img == null || result[g].Url_Img == "no-img.jpg"
				? ""
				: result[g].Url_Img;
		let catatanCanEdit = false;
		const promo = result[g].promo;
		if (Catatan.includes("Bonus Item Pembelian")) {
			catatanCanEdit = false;
		} else {
			catatanCanEdit = true;
		}

		let Harg = parseFloat(Harga).toFixed(0).replace(".", ",");
		let Juml = parseFloat(Jumlah).toFixed(0).replace(".", ",");
		let Tot_Juml = parseFloat(Total_Jml).toFixed(0).replace(".", ",");
		let Min_Bel = parseFloat(Min_Belanja).toFixed(0).replace(".", ",");

		// Modified Promo Feature 1.0
		let _Diskon = Discount ? Discount : "0";

		let _PotDiskon = 0;
		let _Tot_Jml = 0;

		// Modified Promo Feature 1.0
		_Kotor = Harg * Qty;
		let _Bersih = _Kotor;
		const arrDisc = _Diskon.split("+");
		arrDisc.forEach((el) => {
			const discTEmp = Math.floor((_Bersih * parseFloat(el)) / 100);
			console.log(discTEmp, _PotDiskon, _Bersih);
			_PotDiskon += discTEmp;
			_Bersih -= discTEmp;
			console.log("after", discTEmp, _PotDiskon, _Bersih);
		});

		Total_Belanja += Math.floor(_Kotor);
		Total_Diskon += _PotDiskon;
		Total_Bersih += Math.floor(_Bersih);	

		let output = '<tr class="point-able" dataImg="' + Url_Img + '">';
		output +=
			'<td width="10%"><input type="text" class="Kd_Produk" name="Kd_Produk[]" value="' +
			Kd_Produk +
			'" dataIdRinc="' +
			Id +
			'" readonly><input type="hidden" class="" name="Kategori[]" value="' +
			Kategori +
			'"></td>';
		output +=
			'<td width="25%"><input type="text" class="" name="Nama_Produk[]" value="' +
			Nama +
			'" readonly></td>';
		output +=
			'<td><input type="text" class="Qty" name="Qty[]" value="' +
			Qty +
			'" onkeypress="return onlyNumber(event)" dataMax="' +
			Sisa_Stok +
			'" readonly></td>';
		output +=
			'<td><input type="text" class="" name="Satuan[]" value="' +
			Satuan +
			'" readonly></td>';
		output +=
			'<td><input type="text" class="Discount" name="Discount[]" value="' +
			_Diskon +
			'" onkeypress="return onlyNumber(event)" readonly></td>';
		output +=
			'<td><input type="text" class="uang Harga" name="Harga[]" value="' +
			formatRupiah(Harg, "") +
			'" readonly></td>';
		output +=
			'<td><input type="text" class="uang Jumlah" name="Jumlah[]" value="' +
			formatRupiah(_Bersih.toString(), "") +
			'" readonly></td>';
		output +=
			'<td><textarea class="Catatan" name="Catatan[]" rows="2" values="' +
			Catatan +
			'" readonly="true">' +
			Catatan +
			"</textarea></td>";
		
		output += `<td><a class="button alert outline btn-Hapus-from" dataId="${Id}" dataKode="${Kd_Produk}"><i class="mif-bin"></i></a><a class="button info outline btn-edit-form ${
			catatanCanEdit ? "" : "disabled"
		}"><i class="mif-pencil"></i></a><a class="button primary outline btn-Save-form d-none"><i class="mif-done"></i></a></td>`;
		output += "</tr>";

		$("#body-table-form").append(output);
	}
	let voucher = document.getElementById("Dis_voc").value;
	promotionItem(Total_Bersih);
	promovoucher(Total_Bersih);
	getSummaryTransaction();
}

function getHargaByQty(levels, qty) {
    let harga = 0;

    levels.forEach((lv) => {
        let min = parseInt(lv.min_qty);
        let max = lv.max_qty == null || lv.max_qty == 0 ? 999999999 : parseInt(lv.max_qty);

        if (qty >= min && qty <= max) {
            if (lv.price_level === 'HET') {
                harga = lv.Harga_HET ?? 0;
            } else if (lv.price_level === 'HED') {
                harga = lv.Harga_HED ?? 0;
            } else if (lv.price_level === 'HEN') {
                harga = lv.Harga_HEN ?? 0;
            }
        }
    });

    return harga;
}


$(document).on("click", ".btn-edit-form", function () {
	$(this).closest("tr").find(".Qty").prop("readonly", false);
	$(this).closest("tr").find(".Catatan")[0].readOnly = false;
	$(this).addClass("d-none");
	$(this).closest("tr").find(".btn-Save-form").removeClass("d-none");
});

$(document).on("click", ".btn-Save-form", function () {
  const tr = $(this).closest("tr");

  // Lock field & toggle button
  tr.find(".Qty").prop("readonly", true);
  tr.find(".Catatan")[0].readOnly = true;
  tr.find(".Discount")[0].readOnly = true;
  $(this).addClass("d-none");
  tr.find(".btn-edit-form").removeClass("d-none");

  const DISKON_POTONG_CUSTOMER_ID = [13420, 13421, 13422];

  // --- Ambil nilai dasar ---
  let qty = parseInt(tr.find(".Qty").val() || 0, 10);
  if (qty <= 0) qty = 1;

  const custId = String($("#Id_Customer").val() || "").trim();

  // kd_produk fleksibel
  let kd_produk =
    tr.find(".Kd_Produk").attr("dataKdProduk") ||
    tr.find(".Kd_Produk").attr("data-kd-produk") ||
    tr.find(".Kd_Produk").val() ||
    tr.find(".Kd_Produk").text() ||
    "";

  // harga base dari input (biasanya sudah format rupiah)
  let hargaStr = tr.find(".Harga").val() || "0";
  let hargaBase =
    parseInt(String(hargaStr).replace(/\./g, "").replace(/[^0-9]/g, ""), 10) || 0;

  let diskon = parseFloat(tr.find(".Discount").val() || 0);
  if (!Number.isFinite(diskon)) diskon = 0;

  let catatan = tr.find(".Catatan").val() || "";
  let noTransaksi = $("#No_Transaksi").val();
  let idRinc = tr.find(".Kd_Produk").attr("dataIdRinc");

  // helper hitung (tetap pakai rumus lama yang kamu suka)
  const recalc = (hargaUnit) => {
    let _Jml = Math.ceil(qty * hargaUnit);
    let _PotDiskon = Math.floor((_Jml * diskon) / 100);
    let _Tot_Jml = _Jml - _PotDiskon;

    if (typeof formatRupiah === "function") {
      tr.find(".Harga").val(formatRupiah(String(hargaUnit), ""));
      tr.find(".Jumlah").val(formatRupiah(String(_Tot_Jml), ""));
    } else {
      tr.find(".Harga").val(hargaUnit);
      tr.find(".Jumlah").val(_Tot_Jml);
    }

    return { hargaUnit, total: _Tot_Jml };
  };

  // helper simpan
  const doSave = (hargaUnit, totalJumlah) => {
    const Data = [
      {
        Id: idRinc,
        No_Transaksi: noTransaksi,
        Qty: qty,
        Harga: hargaUnit,
        Diskon: diskon,       // (boleh tetap dikirim, walau server kamu pakai promo)
        Jumlah: totalJumlah,  // (server kamu akan hitung ulang juga)
        Catatan: catatan,
        Id_Customer: custId,  // ✅ kirim customer
      },
    ];

    $.ajax({
      url: "Transaksi/updateRinc",
      type: "POST",
      data: { Data: Data },
      dataType: "JSON",
      success: function (result) {
        if (result.Status == true) {
          Swal.fire({
            position: "top-end",
            icon: "success",
            width: 400,
            title: result.Msg,
            showConfirmButton: false,
            timer: 1000,
          });

          const delay = 100;
          setTimeout(function () {
            loadList();
            setTimeout(() => {
              setBonusItem(result.item_code, result.promo, "update");
            }, 900);
          }, delay);
        } else {
          Swal.fire({
            position: "top-end",
            icon: "error",
            title: result.Msg,
            showConfirmButton: false,
            timer: 1000,
          });
        }
      },
      error: function () {
        Swal.fire({
          position: "top-end",
          icon: "error",
          title: "Fatal Error, Hubungin Admin !!!",
          showConfirmButton: false,
          timer: 1000,
        });
      },
    });
  };

  // ==========================================================
  // ✅ CASE: Customer 13420, 13421, 13422 → SKIP getHargaByQty, pakai HEP fixed
  // ==========================================================
	if (DISKON_POTONG_CUSTOMER_ID.includes(Number(custId))) {
	// hargaBase di UI harusnya sudah HEP (karena waktu pilih produk kamu set hargaMain=HEP)
	// Tapi biar aman, server akan override ke HEP juga (lihat PHP updateRinc di bawah)
	const calc = recalc(hargaBase);
	doSave(calc.hargaUnit, calc.total);
	return;
	}


  // ==========================================================
  // ✅ Customer normal → pakai getHargaByQty
  // ==========================================================
  $.ajax({
    url: "Qty_Pricing_Produk/getHargaByQty",
    type: "POST",
    dataType: "JSON",
    data: { kd_produk: kd_produk, qty: qty, harga: hargaBase },
    success: function (response) {
      if (!response || !response.status) {
        Swal.fire({
          position: "top-end",
          icon: "error",
          title: (response && response.msg) || "Gagal ambil harga berdasarkan Qty",
          showConfirmButton: false,
          timer: 1200,
        });
        return;
      }

      let harga = parseInt(response.final_price || 0, 10);
      if (!harga || harga <= 0) harga = hargaBase;

      const calc = recalc(harga);
      doSave(calc.hargaUnit, calc.total);
    },
    error: function () {
      Swal.fire({
        position: "top-end",
        icon: "error",
        title: "Gagal menghubungi server harga!",
        showConfirmButton: false,
        timer: 1200,
      });
    },
  });
});


function loadList() {
	$("#body-table-form").html(
		'<tr class="animated fadeIn"><td colspan="9" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>'
	);

	No_Transaksi = $("#No_Transaksi").val();
	$.ajax({
		url: "Transaksi/loadList",
		type: "POST",
		data: { No_Transaksi: No_Transaksi },
		dataType: "JSON",
		success: function (result) {
			$("#body-table-form").html("");
			draw_List(result);
		},
		error: function (jqXHR, textStatus, errorThrown) {
			Swal.fire({
				position: "top-end",
				icon: "error",
				title: "Fatal Error, Hubungin Admin !!!",
				showConfirmButton: false,
				timer: 1000,
			});
		},
	});
	getSummaryTransaction();
}

// Action Pilih Produk
$(document).on("click", ".pilih-produk", function () {
	var dialog = $(".dialog").data("dialog");

	var Kd_Produk = $(this).attr("dataID");
	var No_Transaksi = $("#No_Transaksi").val();
	var warehouse = $("#Pilih-warehouse").val();
	var datadiskon = $("#Pilih-warehouse option:selected").attr("dataDiskon");
	 var Id_Customer  = String($("#Id_Customer").val() || "").trim(); // ✅ tambah ini
	var Kategori = 1;

	if (Kategori == 1) {
		// Produk
		$.ajax({
			url: "Transaksi/saveRinc",
			type: "POST",
			data: {
				No_Transaksi: No_Transaksi,
				Kd_Produk: Kd_Produk,
				warehouse: warehouse,
				datadiskon: datadiskon,
				Id_Customer: Id_Customer,
			},
			dataType: "JSON",
			success: function (result) {
				if (result.Status == true) {
					Swal.fire({
						position: "top-end",
						icon: "success",
						width: 400,
						title: result.Msg,
						showConfirmButton: false,
						timer: 1000,
					});
					const delay = 100;
					setTimeout(function () {
						dialog.close();
						loadList();
						// Modified Promo Feature 1.0
						setTimeout(() => {
							setBonusItem(result.item_code, result.promo, "insert");
						}, 900);
						//
					}, delay);
				} else {
					Swal.fire({
						position: "top-end",
						icon: "error",
						width: 400,
						title: result.Msg,
						showConfirmButton: false,
						timer: 1000,
					});
				}
			},
			error: function (jqXHR, textStatus, errorThrown) {
				Swal.fire({
					position: "top-end",
					icon: "error",
					title: "Fatal Error getDataStok, Hubungin Admin !!!",
					showConfirmButton: false,
					timer: 1000,
				});
			},
		});
	} else {
		// Paket
		$.ajax({
			url: "Transaksi/saveRinc2",
			type: "POST",
			data: { No_Transaksi: No_Transaksi, Kd_Produk: Kd_Produk },
			dataType: "JSON",
			success: function (result) {
				if (result.Status == true) {
					Swal.fire({
						position: "top-end",
						icon: "success",
						width: 400,
						title: result.Msg,
						showConfirmButton: false,
						timer: 1000,
					});
					var delay = 100;
					setTimeout(function () {
						dialog.close();
						loadList();
					}, delay);
				} else {
					Swal.fire({
						position: "top-end",
						icon: "error",
						width: 400,
						title: result.Msg,
						showConfirmButton: true,
						// timer: 1000
					});
				}
			},
			error: function (jqXHR, textStatus, errorThrown) {
				Swal.fire({
					position: "top-end",
					icon: "error",
					title: "Fatal Error, Hubungin Admin !!!",
					showConfirmButton: false,
					timer: 1000,
				});
			},
		});
	}
});

// Action Pilih Produk 2
$(document).on("click", ".pilih-produk-2", function () {
	var dialog = $(".dialog-2").data("dialog");
	var warehouse = $("#warehouseBns").val();
	var Kd_Produk = $(this).attr("dataID");
	var No_Transaksi = $("#No_Transaksi").val();

	$.ajax({
		url: "Transaksi/saveRincBonus",
		type: "POST",
		data: {
			No_Transaksi: No_Transaksi,
			Kd_Produk: Kd_Produk,
			warehouse: warehouse,
		},
		dataType: "JSON",
		success: function (result) {
			if (result.Status == true) {
				Swal.fire({
					position: "top-end",
					icon: "success",
					width: 400,
					title: result.Msg,
					showConfirmButton: false,
					timer: 1000,
				});
				var delay = 100;
				setTimeout(function () {
					dialog.close();
					loadList();
				}, delay);
			} else {
				Swal.fire({
					position: "top-end",
					icon: "error",
					width: 400,
					title: result.Msg,
					showConfirmButton: false,
					timer: 1000,
				});
			}
		},
		error: function (jqXHR, textStatus, errorThrown) {
			Swal.fire({
				position: "top-end",
				icon: "error",
				title: "Fatal Error getDataStok, Hubungin Admin !!!",
				showConfirmButton: false,
				timer: 1000,
			});
		},
	});
});

//Action View Image
$(document).on("click", ".point-able", function () {
	var url = $(this).attr("dataImg");

	if (url != "") {
		$("#view-img").attr("src", "file/images/produk/" + url);
	} else {
		$("#view-img").attr("src", "file/images/produk/no-img.jpg");
	}
});

// Action Cetak
$(document).on("click", "#Cetak-1", function () {
	$("#form-cetak").attr("action", "Transaksi/struk1");
	$("#form-cetak").submit();
});

$(document).on("click", "#Cetak-2", function () {
	$("#form-cetak").attr("action", "Transaksi/struk2");
	$("#form-cetak").submit();
});

$(document).on("click", "#Cetak-3", function () {
	$("#form-cetak").attr("action", "Transaksi/struk3");
	$("#form-cetak").submit();
});

// Action Cari Order
$(document).on("click", ".cariSO", function () {
	$("#modal-so").modal("show");
});

// Action Close Modal Cari Order
$(document).on("click", ".close-so", function () {
	$("#modal-so").modal("hide");
});

// Action Pilih Order
$(document).on("click", ".pilih-order", function () {
	var Id = $(this).attr("dataCustomer");
	var No = $(this).attr("dataID");
	var No_Transaksi = $("#No_Transaksi").val();

	$("#Id_Customer").data("select").val(Id);
	$("#Sales_Order").val(No);
	$("#modal-so").modal("hide");

	$.ajax({
		url: "Transaksi/getRincOrder",
		type: "POST",
		data: { No: No, No_Transaksi: No_Transaksi },
		dataType: "JSON",
		success: function (result) {
			if (result.Status == true) {
				loadList();
				Keranjang.length = 0;
			} else {
				Swal.fire({
					position: "top-end",
					icon: "error",
					title: result.Msg,
					showConfirmButton: false,
					timer: 1000,
				});
			}
		},
		error: function (jqXHR, textStatus, errorThrown) {
			Swal.fire({
				position: "top-end",
				icon: "error",
				title: "Fatal Error, Hubungin Admin !!!",
				showConfirmButton: false,
				timer: 1000,
			});
		},
	});
});

function draw_dataOrder(result) {
	var dur = 300;
	for (z = 0; z < result.length; z++) {
		dur += 100;
		var Kd_Produk = result[z].Kd_Produk;
		var Kategori = result[z].Kategori;
		var Nama = result[z].Nama_Produk;
		var Sisa_Stok = result[z].Stok_Masuk - result[z].Stok_Keluar;
		var Qty = result[z].Qty;
		var Harga = result[z].Harga;
		var Harga_ =
			result[z].Harga_1 + ";" + result[z].Harga_2 + ";" + result[z].Harga_3;
		var Url_Img =
			result[z].Url_Img == null || result[z].Url_Img == ""
				? ""
				: result[z].Url_Img;

		var arrHarga = Harga_.split(";");

		if (Sisa_Stok > 1) {
			var output = '<tr class="point-able" dataImg="' + Url_Img + '">';
			output +=
				'<td><input type="text" class="" name="Kd_Produk[]" value="' +
				Kd_Produk +
				'" readonly><input type="hidden" class="" name="Kategori[]" value="' +
				Kategori +
				'"></td>';
			output +=
				'<td><input type="text" class="" name="Nama_Produk[]" value="' +
				Nama +
				'" readonly></td>';
			output +=
				'<td><input type="text" class="Qty" name="Qty[]" value="' +
				Qty +
				'" onkeypress="return onlyNumber(event)" dataMax="' +
				Qty +
				'"></td>';
			output +=
				'<td><input type="text" class="" name="Satuan[]" value=""></td>';
			output +=
				'<td><input type="text" class="" name="Discount[]" value="0" onkeypress="return onlyNumber(event)"></td>';
			output += "<td>";
			output += '<select class="Harga" name="Harga[]" data-role="select">';
			for (x = 0; x < arrHarga.length; x++) {
				output +=
					'<option value="' +
					arrHarga[x] +
					'">' +
					formatRupiah(arrHarga[x], "Rp. ") +
					"</option>";
			}
			output += "</select>";
			output += "</td>";
			output +=
				'<td><input type="text" class="uang Jumlah" name="Jumlah[]" value="0"></td>';
			output +=
				'<td><textarea name="Catatan[]" rows="2" data-role="textarea"></textarea></td>';
			output +=
				'<td><a class="button alert outline btn-Hapus-from"><i class="mif-bin"></i></a></td>';
			output += "</tr>";
		}

		Metro.notify.create(
			"Stok Untuk Kode Barang " + Kd_Produk + " Masih Kosong !!!",
			"Stok Kosong",
			{ width: 450, duration: dur }
		);

		console.log("Stok Untuk Kode Barang " + Kd_Produk + " Masih Kosong !!!");

		$("#body-table-form").append(output);
		$(".uang").mask("000.000.000.000.000", { reverse: true });
	}
}

$(document).on("change", "#Id_Customer", function () {
	const key = String($(this).val() || "").trim();

	if (key === "tambah") {
		$("#modal-cust").modal("show");
		hideDiskonPotongUI(true);
		return;
	}

	// tampilkan/hide diskon potong sesuai customer
	syncDiskonPotongByCustomer();
	getDataStok();
});



$(document).on("click", ".close-cust", function () {
	$("#modal-cust").modal("hide");
	$("#Id_Customer").val("");
});

$("#form-cust").submit(function (e) {
	e.preventDefault();
	var formData = $(this).serialize();
	var url;

	url = "Transaksi/saveDataCust";
	$.ajax({
		url: url,
		type: "POST",
		dataType: "JSON",
		data: formData,
		success: function (result) {
			if (result.Status == true) {
				Swal.fire({
					position: "top-end",
					icon: "success",
					width: 400,
					title: result.Msg,
					showConfirmButton: false,
					timer: 1000,
				});
				var delay = 100;
				setTimeout(function () {
					$("#modal-cust").modal("hide");
					// getData();
				}, delay);
				// console.log(result.customer)
				document.getElementById("pilihCust").innerHTML = result.customer;
				$("#form-cust").trigger("reset");
				$("#Id_Customer").val("");
				syncDiskonPotongByCustomer();

			} else {
				Swal.fire({
					position: "top-end",
					icon: "error",
					width: 400,
					title: result.Msg,
					showConfirmButton: false,
					timer: 1000,
				});
			}
			$(".btn-simpan")[0].disabled = false;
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

// Modified Promo Feature 1.0
function setBonusItem(itemCode, promo, action) {
	if (promo.get_items.length !== 0) {
		const dialog = $("#dialog-item-bonus").data("dialog");
		dialog.open();

		$("#item-bonus-table").DataTable().destroy(); //Id Tabel
		$("#item-bonus-table-body").html(""); //Id Tabel Body

		promo.get_items.forEach((el, index) => {
			let output = '<tr class="row-table">';
			output += '<td class="text-center">' + index + 1 + "</td>";
			output += `<td id="item-code-${index}">` + el.item_code + "</td>";
			output += "<td>" + el.item_name + "</td>";
			output += `<td id="qty-${index}">` + el.qty + "</td>";
			output += `<td>
				<select id="select-warehouse-${index}" name="select_warehouse_${index}">
					${$("#Pilih-warehouse").html()}
				</select>
			</td>`;
			output += `<td><a id="apply-button-${index}" class="button primary" onclick="doApply('${itemCode}',${index})">Apply</a></td>`;
			output += "</tr>";

			$("#item-bonus-table-body").append(output);
		});

		$("#item-bonus-table").dataTable();
	}
}

function doApply(itemSource, index) {
	console.log(index);
	console.log(
		$(`#select-warehouse-${index}`).val(),
		$(`#item-code-${index}`).text(),
		$(`#qty-${index}`).text()
	);
	const data = {
		no_transaksi: $("#No_Transaksi").val(),
		warehouse: $(`#select-warehouse-${index}`).val(),
		item_code: $(`#item-code-${index}`).text(),
		qty: $(`#qty-${index}`).text(),
		item_code_source: itemSource,
	};

	$.ajax({
		url: "Transaksi/saveRincItemBonus",
		type: "POST",
		data: data,
		dataType: "JSON",
		success: function (result) {
			if (result.success == true) {
				Swal.fire({
					position: "top-end",
					icon: "success",
					width: 400,
					title: result.message,
					showConfirmButton: false,
					timer: 1000,
				});
				const delay = 100;
				setTimeout(function () {
					loadList();
					$(`#apply-button-${index}`).addClass("disabled");
				}, delay);
			} else {
				Swal.fire({
					position: "top-end",
					icon: "error",
					width: 400,
					title: result.message,
					showConfirmButton: false,
					timer: 1000,
				});
			}
		},
		error: function (jqXHR, textStatus, errorThrown) {
			Swal.fire({
				position: "top-end",
				icon: "error",
				title: errorThrown,
				showConfirmButton: false,
				timer: 1000,
			});
		},
	});
}

let voucherList = [];
let selectedVoucher = [];

$(document).on("click", ".Btn-Voucher-Modal", function () {
	var dialog = $("#dialog-voucher").data("dialog");
	dialog.show();
	initVoucherListView();
});

const initVoucherListView = () => {
	$("#voucher-list").empty();
	voucherList.forEach((x, idx) => {
		const nominal = parseFloat(x.nominal).toFixed(0).replace(".", ",");
		const html = `<div class="cell-12">
					<div id=voucher-tile-${idx} class="voucer-tile card m-0 p-2 w-100 
					${
						selectedVoucher.filter((el) => x.no_voucher === el.no_voucher)
							.length > 0
							? "selected"
							: ""
					}">
						<div class="d-flex flex-justify-between flex-align-center">
							<div class="card-content d-flex flex-column">
								<h5 class="m-0">${x.no_voucher.toString()}</h5>
								<span>Diskon: ${
									x.jenis_nominal === "value"
										? formatRupiah(nominal, "Rp")
										: `${nominal}%`
								}</span>
								<small style="color: grey">Berlaku dari ${moment(x.from_date).format(
									"DD MMM YYYY"
								)} s/d ${moment(x.to_date).format("DD MMM YYYY")}</small>
							</div>							
							${
								x.can_combine_with_disc_store === 1
									? '<div class="bg-green fg-white p-1"><span>+ Disc Store</span></div>'
									: ""
							}
						</div>
					</div>
				</div>`;
		$("#voucher-list").append(html);
		$(`#voucher-tile-${idx}`).click(function () {
			const voucherSelect = selectedVoucher.filter(
				(el) => x.no_voucher === el.no_voucher
			);

			if (voucherSelect.length > 0) {
				$(this).removeClass("selected");
				const index = selectedVoucher.findIndex(
					(el) => el.no_voucher === x.no_voucher
				);
				selectedVoucher.splice(index, 1);
			} else {
				$(this).addClass("selected");
				selectedVoucher.push(x);
			}

			if (selectedVoucher.length > 0) {
				$(".voucher_submit").removeAttr("disabled");
				$(".voucher_reset").removeAttr("disabled");
			} else {
				$(".voucher_submit").attr("disabled", true);
				$(".voucher_reset").removeAttr("disabled");
			}
		});
	});
};

$(".btn-cek-kode-voucher").click(function () {
	const nomor_voucher = $("#kode-voucher").val();
	$.ajax({
		url: "Transaksi/cekNoVoucher",
		type: "POST",
		data: { nomor_voucher: nomor_voucher },
		dataType: "JSON",
		success: function (result) {
			if (result.status == 0) {
				Swal.fire({
					icon: "error",
					title: result.Msg,
					showConfirmButton: true,
				});
			} else {
				const isExist =
					voucherList.filter((x) => x.no_voucher === result.no_voucher).length >
					0
						? true
						: false;
				if (!isExist) {
					voucherList.push(result);
				}
				initVoucherListView();
			}
		},
		error: function (jqXHR, textStatus, errorThrown) {
			Swal.fire({
				position: "top-end",
				icon: "error",
				title: "Fatal Error, Hubungin Admin !!!",
				showConfirmButton: false,
				timer: 1000,
			});
		},
	});
});

function initSelectedVoucherListView() {
	$("#selected-voucher-list").empty();
	selectedVoucher.forEach((x, idx) => {
		const nominal = parseFloat(x.nominal).toFixed(0).replace(".", ",");
		const html = `<div class="d-flex flex-column p-2 bg-green ${
			idx !== 0 ? "ml-1" : ""
		}">
										<h6 class="m-0 fg-white">${x.no_voucher}</h6>
										<small class="fg-white">Diskon: ${
											x.jenis_nominal === "value"
												? formatRupiah(nominal, "Rp")
												: `${nominal}%`
										}</small>
									</div>`;
		$("#selected-voucher-list").append(html);
	});
}

$(".voucher_submit").click(function () {
    const specialVoucher = selectedVoucher.find((x) =>
        x.no_voucher.startsWith("GGPUINGCOEX")
    );

    if (specialVoucher && currentSubTotal < 500000) {
        Swal.fire({
            icon: "warning",
            title: "Voucher Tidak Berlaku",
            text: "Voucher GGPUINGCO hanya berlaku untuk subtotal minimal Rp500.000",
            showConfirmButton: true
        });

        // Hapus voucher GGPUINGCOEX dari selectedVoucher
        selectedVoucher = selectedVoucher.filter(
            (x) => !x.no_voucher.startsWith("GGPUINGCOEX")
        );

        initVoucherListView(); // refresh UI
        getSummaryTransaction(); // hitung ulang
        return;
    }

    // Jika lolos validasi
    var dialog = $("#dialog-voucher").data("dialog");
    dialog.hide();
    initSelectedVoucherListView();
    getSummaryTransaction();
});

$(".voucher_reset").click(function () {
	selectedVoucher.splice(0, selectedVoucher.length);
	initVoucherListView();
});

$(".Btn-Summary").click(function () {
	var no_transaksi = $("#No_Transaksi").val();
	const vouchers = selectedVoucher.map((x) => {
		return x.no_voucher;
	});
	console.log(vouchers);
	$.ajax({
		url: "Transaksi/getSummaryTransaction",
		type: "POST",
		data: { no_transaksi, vouchers: vouchers },
		dataType: "JSON",
		success: function (result) {
			// console.log(result)
			// var nominal = parseFloat(result.nominal).toFixed(0).replace('.', ',');
			console.log(result);
		},
		error: function (jqXHR, textStatus, errorThrown) {
			Swal.fire({
				position: "top-end",
				icon: "error",
				title: "Fatal Error, Hubungin Admin !!!",
				showConfirmButton: false,
				timer: 1000,
			});
		},
	});
});

let currentSubTotal = 0;

$("#btn-apply-diskon-potong").on("click", function () {
  const raw = $("#diskon_potong_value").val();
  const nominal = parseInt(raw.replace(/\D/g, "")) || 0;

  $("#Dis_potong").val(nominal);
  $("#modal-diskon-potong").modal("hide");

  getSummaryTransaction(); // 🔥 recalculation
});


// RESET diskon potong
$(document).on("click", "#btn-reset-diskon-potong", function () {
  $("#diskon_potong_value").val("");
  $("#Dis_potong").val(0);
  $("#Dis_Potong_View").val("");

  $("#modal-diskon-potong").modal("hide");
  getSummaryTransaction();
});


function getSummaryTransaction() {
	debugger;
  	var no_transaksi = $("#No_Transaksi").val();
  	const vouchers = selectedVoucher.map((x) => x.no_voucher);

  	$.ajax({
		url: "Transaksi/getSummaryTransaction",
		type: "POST",
		data: { no_transaksi, vouchers: vouchers },
		dataType: "JSON",
		success: function (result) {
		// ===== angka dari backend =====
		const subTotal      = Math.round(parseFloat(result.sub_total || 0));       // kotor
		const discBackend   = Math.round(parseFloat(result.total_diskon || 0));    // diskon backend  // bersih backend (grand tanpa dp)

		// ===== diskon potong =====
		const custId = String($("#Id_Customer").val() || "").trim();

		// kalau bukan customer khusus -> reset dp
		if (!DISKON_POTONG_CUSTOMER_ID.includes(Number(custId))) {
			$("#Dis_potong").val(0);
			$("#Dis_Potong_View").val("");
	}


	// ambil dp dari hidden (angka murni)
	let dp = DISKON_POTONG_CUSTOMER_ID.includes(Number(custId))
	? toInt($("#Dis_potong").val())
	: 0;


	// clamp: dp tidak boleh > grand backend
	const dpUsed = Math.max(0,dp);

	// sync balik hidden biar konsisten
	$("#Dis_potong").val(dpUsed);

	// ===== apply diskon potong =====
	const grandFinal = Math.max(0, subTotal);  // ✅ potong dari BERSIH backend
	const discFinal  = Math.max(0, discBackend + dpUsed);    // ✅ diskon nambah dp

	currentSubTotal = subTotal;

	// ===== tampilkan summary =====
	$("#Sub_Tot").val(formatRupiah(String(subTotal), ""));
	$("#Dis_Tot").val(formatRupiah(String(discFinal), ""));
	$("#Grand_Tot").val(formatRupiah(String(grandFinal - discFinal), ""));

      // ===== tampilkan view diskon potong =====
	if (DISKON_POTONG_CUSTOMER_ID.includes(Number(custId))) {
		if (dpUsed > 0) {
			// setRupiah kamu sudah handle prefix
			setRupiah($("#Dis_Potong_View"), dpUsed, "Rp. ");
		} else {
			$("#Dis_Potong_View").val("");
		}
	}


      // ===== promo HET (punya kamu) =====
	if (result.disc_store && result.disc_store.value !== 0) {
		$(".Btn-PromoHET").removeClass("disabled");
		$("#textHET").removeClass("d-none");
		document.getElementById("textHET").innerHTML = result.disc_store.keterangan;
		} else {
		$(".Btn-PromoHET").addClass("disabled");
		$("#textHET").addClass("d-none");
		document.getElementById("textHET").innerHTML =
			(result.disc_store ? result.disc_store.keterangan : "");
      }
    },
    error: function () {
      Swal.fire({
        position: "top-end",
        icon: "error",
        title: "Fatal Error, Hubungin Admin !!!",
        showConfirmButton: false,
        timer: 1000,
      });
    },
  });
}

function totalWithVoucher(vouchers, jumlah) {
	let result = jumlah;
	if (vouchers.lenght !== 0) {
		vouchers.forEach((x) => {
			const nominal = parseFloat(x.nominal).toFixed(0).replace(".", ",");
			if (x.jenis_nominal === "value") {
				result -= nominal;
				console.log(result);
			} else {
				const potongan = result * (nominal / 100);
				result -= potongan;
				console.log(result, potongan, jumlah, "persent");
			}
		});
	}
	return result;
}
