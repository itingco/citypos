var method_1 = "";
var method_2 = "";
var btnCari = [{
    html: "<span class='cariProduk'>cari</span>",
}, ];
var btnCariSO = [{
    html: "<i class='cariSO mif-search'></i>",
}, ];
var btnBayarPas = [{
    html: "<span class='bayarPass'>Bayar Pass</span>",
}, ];

var btnCariTransaksi1 = [{
    html: "<span class='btn-CariTransaksi-1' formId='No_Trans'>Cari Transaksi</span>",
}, ];
var btnCariTransaksi2 = [{
    html: "<span class='btn-CariTransaksi-2' formId='cariTrans'>Cari Transaksi</span>",
}, ];

const Keranjang = [];
const Keranjang_r = [];

// Open Dialog Data Produk
$(document).on("click", ".cariProduk", function() {
    var dialog = $(".dialog").data("dialog");
    dialog.open();
});

$(document).ready(function() {
    // Select 2
    $(".select-2").select2();
    $("#pilihCust").load("Transaksi/load_cust");

    // Active submit
    $(document).on("mouseover", ".btn-save", function() {
        $(this).attr("form", "form");
    });

    $(document).on("mouseleave", ".btn-save", function() {
        $(this).removeAttr("form", "form");
    });

    $("#table-3").dataTable();
    $("#table-4").dataTable();
    $("#table-5").dataTable();
    $("#table-6").dataTable();

    $("#table-transaksi").dataTable();
    getDataStok();

    // Ajax Add dan Edit
    $("#form").submit(function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        var url;

        if (method_1 == "Add") {
            url = "Transaksi/saveData";
        }

        $(".btn-save")[0].disabled = true;
        $.ajax({
            url: url,
            type: "POST",
            dataType: "JSON",
            data: formData,
            success: function(result) {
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
                    setTimeout(function() {
                        var No_Transaksi = result.No_Transaksi;
                        method_1 = "";
                        resetForm();
                        getDataStok();

                        // Open Modal Print
                        $("#modal-print").modal({ closable: false }).modal("show");
                        $("#No_Trans").val(No_Transaksi);

                        // Ajax
                        $.ajax({
                            url: "Transaksi/CekNoTransaksi",
                            data: { key: No_Transaksi },
                            type: "POST",
                            dataType: "JSON",
                            success: function(result) {
                                var No_Trans = result[0].No_Transaksi;
                                var Jumlah = parseFloat(result[0].Jumlah)
                                    .toFixed(0)
                                    .replace(".", ",");
                                var Bayar = parseFloat(result[0].Nominal_Bayar)
                                    .toFixed(0)
                                    .replace(".", ",");
                                var Voc = parseFloat(result[0].Nominal_Voc)
                                    .toFixed(0)
                                    .replace(".", ",");
                                var diskon_het = result[0].diskon_het;
                                var nominal_voucher = parseFloat(result[0].nominal_voucher)
                                    .toFixed(0)
                                    .replace(".", ",");
                                var Dis_HET = (parseFloat(diskon_het) / 100) * Jumlah;
                                var allDiskon =
                                    parseFloat(Dis_HET) + parseFloat(nominal_voucher);
                                var TotalBelanja = parseFloat(Jumlah - allDiskon)
                                    .toFixed(0)
                                    .replace(".", ",");

                                console.log(Jumlah, allDiskon, TotalBelanja);

                                $("#No_Trans").val(No_Trans);
                                $("#Tot").val(formatRupiah(TotalBelanja.toString(), ""));
                                $("#Nominal_Voc").val(formatRupiah(Voc.toString(), ""));
                                $("#Ket_Voc").val(result[0].Ket_Voc);
                                $("#No_Ref").val(result[0].No_Ref);
                                $("#Bayar").val(formatRupiah(Bayar.toString(), ""));
                                $("#Kd_Pembayaran").data("select").val(result[0].Kd_Pembayaran);
                                $("#Kode_Bank").data("select").val(result[0].Kode_Bank);

                                var Harga = $("#Tot").val().replace(/\./g, "");
                                var By = $("#Bayar").val().replace(/\./g, "");
                                var Vc = $("#Nominal_Voc").val().replace(/\./g, "");

                                var Bayar = By == "" ? 0 : By;
                                var Voucher = Vc == "" ? 0 : Vc;

                                var Kembalian = parseInt(Bayar) + parseInt(Voucher) - Harga;

                                if (Kembalian < 0) {
                                    $("#Kembalian").val(
                                        "- " + formatRupiah(Kembalian.toString(), "")
                                    );
                                    $(".button.Tann").addClass("disabled");
                                } else {
                                    $("#Kembalian").val(formatRupiah(Kembalian.toString(), ""));
                                    $(".button.Tann").removeClass("disabled");
                                }
                            },
                        });
                        // Akhir Ajax

                        $(".btn-Tambah-1").removeClass("disabled");
                        $(".btn-Batal-1").removeClass("disabled");
                        $(".btn-Print").removeClass("disabled");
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
                $(".btn-save")[0].disabled = false;
            },
            error: function(jqXHR, textStatus, errorThrown) {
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

    // Ajax Pembatalan Transaksi
    $("#form-pembatalan").submit(function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        Key = $("#cariTrans").val();

        if (Key != "") {
            Swal.fire({
                title: "Are You Sure?",
                text: "Cancel This Transaction !!!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, Cancel It!",
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        url: "Transaksi/cancelTransaksi",
                        data: formData,
                        type: "POST",
                        dataType: "JSON",
                        success: function(result) {
                            if (result.Status == true) {
                                Swal.fire({
                                    position: "top-end",
                                    icon: "success",
                                    title: result.Msg,
                                    showConfirmButton: false,
                                    timer: 1000,
                                }).then((result) => {
                                    if (result.dismiss === Swal.DismissReason.timer) {
                                        $("#modal-pembatalan").modal("hide");
                                        $("#form-pembatalan").trigger("reset");
                                        // console.log("Success");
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
                                        console.log("Failed");
                                    }
                                });
                            }
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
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
        }
    });
    // Akhir Ajax
});

// Data Stok Produk
function getDataStok() {
    var value = $("#Pilih-warehouse").val();
    // var datadiskon = $("#Pilih-warehouse option:selected").attr("dataDiskon").

    $.ajax({
        url: "Transaksi/getDataStok",
        type: "POST",
        data: { key: value },
        dataType: "JSON",
        success: function(result) {
            $("#table-3").DataTable().destroy(); //Id Tabel
            $("#body-table-3").html(""); //Id Tabel Body

            draw_stok(result);
            // if (value == 1) {
            //     draw_stok(result);
            // } else {
            //     draw_stok2(result);
            // }
        },
        error: function(jqXHR, textStatus, errorThrown) {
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

function draw_stok(result) {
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
        var ClassRed = "";
        var Disabled = "";

        if (Sisa_Stok < Safety_Stok) {
            ClassRed = "stok-warning";
        }

        if (Sisa_Stok <= 0) {
            Disabled = "disabled";
        }

        var output = '<tr class="row-table ' + ClassRed + '">';
        output += '<td class="text-center">' + Numbers++ + "</td>";
        output += "<td>" + Kd_Produk + "</td>";
        output += "<td>" + Nama + "</td>";
        output += "<td>" + Sisa_Stok + "</td>";
        output += "<td>" + formatRupiah(Harga_, "Rp. ") + "</td>";
        output +=
            '<td><a href="#" class="button primary pilih-produk  ' +
            Disabled +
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

        $("#body-table-3").append(output);
    }

    $("#table-3").dataTable();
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
$(document).on("change", "#Kd_Pembayaran", function() {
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
$(document).on("change", ".Harga", function() {
    var value = $(this).val();
    var max = $(this).attr("dataMax");

    if (value !== "" && value.indexOf(".") === -1) {
        $(this).val(Math.max(Math.min(value, max), 0));
    }
});

// Function Max Qty
$(document).on("input", ".Qty", function() {
    var value = $(this).val();
    var max = $(this).attr("dataMax");

    if (value !== "" && value.indexOf(".") === -1) {
        $(this).val(Math.max(Math.min(value, max), 0));
    }

    // Penjumlahan
    // var Qty = $(this).closest('tr').find('input[name="Qty[]"]').val();
    // var Discount = $(this).closest('tr').find('input[name="Discount[]"]').val();
    // // var Harga = $(this).closest('tr').find('.Harga').val();
    // var Harga = $(this).closest('tr').find('input[name="Harga[]"]').val();
    // harg = Harga.replace(/\./g, '');

    // var Jumlah = 0;

    // Jumlah = harg * Qty;
    // Dis = (Jumlah * Discount) / 100;
    // Total = Jumlah - Dis;
    // S_total = Math.ceil(Total);
    // // console.log(S_total);
    // $(this).closest('tr').find('input[name="Jumlah[]"]').val(formatRupiah(S_total.toString(), ''));
    // // if (Discount != 0 && Discount != '') {
    // //     Jumlah = Harga * Qty;
    // //     Dis = (Jumlah * Discount) / 100;
    // //     Total = Jumlah - Dis;
    // //     S_total = Math.ceil(Total);
    // //     $(this).closest('tr').find('input[name="Jumlah[]"]').val(formatRupiah(S_total.toString(), ''));
    // // } else {
    // //     Total = Harga * Qty;
    // //     $(this).closest('tr').find('input[name="Jumlah[]"]').val(formatRupiah(Total.toString(), ''));
    // // }

    // var leng_TotKotor = ($('input[name="Harga[]"]')).length;
    // var leng_TotBersih = ($('input[name="Jumlah[]"]')).length;
    // var Total_Bersih = 0;
    // var Total_Kotor = 0;
    // // var Total_Bersih = [];
    // for (i = 0; i < leng_TotBersih; i++) {
    //     Total_Bersih += parseFloat(($('input[name="Jumlah[]"]')[i].value).replace(/\./g, ''));
    //     // Total_Bersih.push(($('input[name="Jumlah[]"]')[i].value).replace(/\./g, ''));
    // }

    // for (h = 0; h < leng_TotKotor; h++) {
    //     Total_Kotor += parseFloat(($('input[name="Harga[]"]')[h].value).replace(/\./g, '')) * parseFloat(($('input[name="Qty[]"]')[h].value).replace(/\./g, ''));
    //     // Total_Bersih.push(($('input[name="Jumlah[]"]')[i].value).replace(/\./g, ''));
    // }

    // var Total_Diskon = Total_Kotor - Total_Bersih;

    // $('#Sub_Tot').val(formatRupiah(Total_Kotor.toString(), ''));
    // $('#Dis_Tot').val(formatRupiah(Total_Diskon.toString(), ''));
    // $('#Grand_Tot').val(formatRupiah(Total_Bersih.toString(), ''));

    // Get data Promo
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
    // var Status = $('#Keterangan_Promo').attr('dataStatus');
    // if (Status == 1) {
    // var Min = $('#Keterangan_Promo').attr('dataMin');
    // var dis = $('#Keterangan_Promo').attr('dataDiskon');

    // var Total_Bersih = $('#Grand_Tot').val();
    // console.log('test voucher');
    // if (Total_Bersih >= 500000) {
    //     // var Har = (Total_Bersih * dis) / 100;
    //     $('.Btn-Voucher').removeClass('disabled');
    //     $('.input-Voucher').removeClass('disabled');

    // } else {
    //     $('.Btn-Voucher').addClass('disabled');
    //     $('.Btn-CnclVoucher').addClass('disabled');
    //     $('.input-Voucher').addClass('disabled');
    // }
    if (Total_Bersih >= 1) {
        // var Har = (Total_Bersih * dis) / 100;
        $(".Btn-Voucher").removeClass("disabled");
        $(".input-Voucher").removeClass("disabled");
    } else {
        $(".Btn-Voucher").addClass("disabled");
        $(".Btn-CnclVoucher").addClass("disabled");
        $(".input-Voucher").addClass("disabled");
    }
    // }
}

function promoHET(Total_Bersih) {
    var No_Transaksi = $("#No_Transaksi").val();
    if (Total_Bersih >= 100000) {
        $.ajax({
            url: "Transaksi/cekPromoHET",
            type: "POST",
            data: { Total_Bersih: Total_Bersih, No_Transaksi },
            dataType: "JSON",
            success: function(result) {
                console.log(result);
                // var nominal = parseFloat(result.min_belanja).toFixed(0).replace('.', ',');
                if (result.status == false) {
                    Swal.fire({
                        // position: 'top-end',
                        icon: "error",
                        title: result.Msg,
                        showConfirmButton: true,
                        // timer: 1000
                    });
                } else {
                    // OLD....
                    // $(".Btn-PromoHET").removeClass("disabled");
                    // $("#textHET").removeClass("d-none");
                    // document.getElementById("textHET").innerHTML = result.keterangan;
                    // console.log(result);
                    // $("#Dis_het").val(result.discount);
                    // var dischet = parseFloat(result.discount);

                    // // $('#Sub_Tot').val(formatRupiah(Total_Belanja.toString(), ''));
                    // var totalDiskon = $("#Dis_Tot")
                    // 	.val()
                    // 	.replace(/[&\/\\#,+()$~%.'":*?<>{}]/g, "");
                    // var subTotal = $("#Grand_Tot")
                    // 	.val()
                    // 	.replace(/[&\/\\#,+()$~%.'":*?<>{}]/g, "");
                    // var Sub_Total =
                    // 	parseFloat(subTotal) -
                    // 	(parseFloat(dischet) / 100) * parseFloat(subTotal);
                    // var Sub_Total = parseFloat(Sub_Total).toFixed(0).replace(".", ",");
                    // console.log(Sub_Total);
                    // var Total_Diskon =
                    // 	(parseFloat(dischet) / 100) * parseFloat(subTotal) +
                    // 	parseFloat(totalDiskon);
                    // var Total_Diskon = parseFloat(Total_Diskon)
                    // 	.toFixed(0)
                    // 	.replace(".", ",");

                    // console.log("sub total " + Sub_Total);
                    // console.log("total diskon " + Total_Diskon);

                    // $("#Grand_Tot").val(formatRupiah(Sub_Total.toString(), ""));
                    // $("#Dis_Tot").val(formatRupiah(Total_Diskon.toString(), ""));
                    // // console.log(Total_Bersih);
                    // // loadList();
                    // // $('.input-Voucher').removeClass('disabled');

                    // NEW.....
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
                    // const disVoucher = 0;

                    // $('#Sub_Tot').val(formatRupiah(Total_Belanja.toString(), ''));
                    var totalDiskon = $("#Dis_Tot")
                        .val()
                        .replace(/[&\/\\#,+()$~%.'":*?<>{}]/g, "");
                    var subTotal = $("#Grand_Tot")
                        .val()
                        .replace(/[&\/\\#,+()$~%.'":*?<>{}]/g, "");
                    // console.log(subTotal);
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
                    // console.log(Sub_Total);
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
            error: function(jqXHR, textStatus, errorThrown) {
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
}

// Function Hitung
$(document).on("input", "#Bayar", function() {
    // $('#Kembalian').val("");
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
$(document).on("input", "#Nominal_Voc", function() {
    // $('#Kembalian').val("");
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
$(document).on("input", "#No_Trans", function() {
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
            success: function(result) {
                $(".list-search").html("");

                if (result.length != 0) {
                    for (i = 0; i < result.length; i++) {
                        var No_Transaksi = result[i].No_Transaksi;
                        var Jumlah = parseFloat(result[i].Jumlah)
                            .toFixed(0)
                            .replace(".", ",");
                        var output =
                            '<a href="#" class="list-item" dataNo="' +
                            No_Transaksi +
                            '" dataJumlah="' +
                            Jumlah +
                            '" dataBayar="' +
                            +result[i].Kd_Pembayaran +
                            '" dataNominal="' +
                            result[i].Nominal_Bayar +
                            '" dataVoc="' +
                            result[i].Nominal_Voc +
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

$(document).on("focusout", "#No_Trans", function() {
    var delay = 150;
    setTimeout(function() {
        $(".list-search").addClass("d-none");
        $(".list-search").html("");
    }, delay);
});

$(document).on("focus", "#No_Trans", function() {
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
            success: function(result) {
                $(".list-search").html("");

                if (result.length != 0) {
                    for (i = 0; i < result.length; i++) {
                        var No_Transaksi = result[i].No_Transaksi;
                        var Jumlah = parseFloat(result[i].Jumlah)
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

$(document).on("click", ".list-item", function() {
    var No_Transaksi = $(this).attr("dataNo");
    // var Jumlah = parseFloat(($(this).attr('dataJumlah'))).toFixed(0).replace('.', ',');
    // var Nominal = parseFloat(($(this).attr('dataNominal'))).toFixed(0).replace('.', ',');
    // var Voc = parseFloat(($(this).attr('dataVoc'))).toFixed(0).replace('.', ',');
    // Vocer = Voc == null || '' ? 0 : Voc;
    // var Bayar = $(this).attr('dataBayar');
    // var Kembalian = (parseFloat(Nominal) + parseFloat(Vocer)) - Jumlah;

    // $('#No_Trans').val(No_Transaksi);
    // $('#Tot').val(formatRupiah(Jumlah.toString(), ''));
    // $('#Bayar').val(formatRupiah(Nominal.toString(), ''));
    // $('#Nominal_Voc').val(formatRupiah(Vocer.toString(), ''));
    // ($('#Kd_Pembayaran').data('select')).val(Bayar);
    // // $('#Kembalian').val(formatRupiah(Kembalian.toString(), ''));

    // if (Kembalian < 0) {
    //     $('#Kembalian').val('- ' + formatRupiah(Kembalian.toString(), ''));
    //     $('.button.Tann').addClass('disabled');
    // } else {
    //     $('#Kembalian').val(formatRupiah(Kembalian.toString(), ''));
    //     $('.button.Tann').removeClass('disabled');
    // }
    // Ajax
    $.ajax({
        url: "Transaksi/CekNoTransaksi",
        data: { key: No_Transaksi },
        type: "POST",
        dataType: "JSON",
        success: function(result) {
            var No_Trans = result[0].No_Transaksi;
            var Jumlah = parseFloat(result[0].Jumlah).toFixed(0).replace(".", ",");
            var Bayar = parseFloat(result[0].Nominal_Bayar)
                .toFixed(0)
                .replace(".", ",");
            var Voc = parseFloat(result[0].Nominal_Voc).toFixed(0).replace(".", ",");

            $("#No_Trans").val(No_Trans);
            $("#Tot").val(formatRupiah(Jumlah.toString(), ""));
            $("#Nominal_Voc").val(formatRupiah(Voc.toString(), ""));
            $("#Ket_Voc").val(result[0].Ket_Voc);
            $("#No_Ref").val(result[0].No_Ref);
            $("#Bayar").val(formatRupiah(Bayar.toString(), ""));
            $("#Kd_Pembayaran").data("select").val(result[0].Kd_Pembayaran);
            $("#Kode_Bank").data("select").val(result[0].Kode_Bank);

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
$(document).on("keyup", "#Barcode", function(event) {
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
                success: function(result) {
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
                        setTimeout(function() {
                            loadList();
                            $("#msg_feed").html();
                            $("#Barcode").parent().removeClass("invalid");
                        }, delay);
                    } else {
                        $("#msg_feed").html(result.Msg);
                        $("#Barcode").parent().addClass("invalid");
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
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

// Function Jumlah
// $(document).on('focus', '.Jumlah', function () {
//     var Qty = $(this).closest('tr').find('input[name="Qty[]"]').val();
//     var Discount = $(this).closest('tr').find('input[name="Discount[]"]').val();
//     // var Harga = $(this).closest('tr').find('.Harga').val();
//     var Harga = $(this).closest('tr').find('input[name="Harga[]"]').val();
//     harg = Harga.replace(/\./g, '');

//     var Jumlah = 0;

//     Jumlah = harg * Qty;
//     Dis = (Jumlah * Discount) / 100;
//     Total = Jumlah - Dis;
//     S_total = Math.ceil(Total);
//     // console.log(S_total);
//     $(this).closest('tr').find('input[name="Jumlah[]"]').val(formatRupiah(S_total.toString(), ''));
//     // if (Discount != 0 && Discount != '') {
//     //     Jumlah = Harga * Qty;
//     //     Dis = (Jumlah * Discount) / 100;
//     //     Total = Jumlah - Dis;
//     //     S_total = Math.ceil(Total);
//     //     $(this).closest('tr').find('input[name="Jumlah[]"]').val(formatRupiah(S_total.toString(), ''));
//     // } else {
//     //     Total = Harga * Qty;
//     //     $(this).closest('tr').find('input[name="Jumlah[]"]').val(formatRupiah(Total.toString(), ''));
//     // }

//     var leng_TotKotor = ($('input[name="Harga[]"]')).length;
//     var leng_TotBersih = ($('input[name="Jumlah[]"]')).length;
//     var Total_Bersih = 0;
//     var Total_Kotor = 0;
//     // var Total_Bersih = [];
//     for (i = 0; i < leng_TotBersih; i++) {
//         Total_Bersih += parseFloat(($('input[name="Jumlah[]"]')[i].value).replace(/\./g, ''));
//         // Total_Bersih.push(($('input[name="Jumlah[]"]')[i].value).replace(/\./g, ''));
//     }

//     for (h = 0; h < leng_TotKotor; h++) {
//         Total_Kotor += parseFloat(($('input[name="Harga[]"]')[h].value).replace(/\./g, '')) * parseFloat(($('input[name="Qty[]"]')[h].value).replace(/\./g, ''));
//         // Total_Bersih.push(($('input[name="Jumlah[]"]')[i].value).replace(/\./g, ''));
//     }

//     var Total_Diskon = Total_Kotor - Total_Bersih;

//     $('#Sub_Tot').val(formatRupiah(Total_Kotor.toString(), ''));
//     $('#Dis_Tot').val(formatRupiah(Total_Diskon.toString(), ''));
//     $('#Grand_Tot').val(formatRupiah(Total_Bersih.toString(), ''));

//     // Get data Promo
//     var Status = $('#Keterangan_Promo').attr('dataStatus');
//     if (Status == 1) {
//         var Min = $('#Keterangan_Promo').attr('dataMin');
//         var dis = $('#Keterangan_Promo').attr('dataDiskon');

//         if (Total_Bersih >= Min) {
//             var Har = (Total_Bersih * dis) / 100;
//             $('.Btn-PromoItem').attr('dataHarga', Har);

//             $('.Btn-PromoItem').removeClass('disabled');
//         } else {
//             $('.Btn-PromoItem').addClass('disabled');
//         }
//     }
// });

// Action
// Action Tambah
$(document).on("click", ".btn-Tambah-1", function() {
    method_1 = "Add";
    $(".form").removeClass("disabled");

    $.ajax({
        url: "Transaksi/getNoTransaksi",
        type: "POST",
        dataType: "JSON",
        success: function(result) {
            console.log(result);
            $("#No_Transaksi").val(result.No_Transaksi);
            $("#Tgl_Transaksi").val($("#Tgl_Transaksi").attr("dataTanggal"));

            $(".btn-Tambah-1").addClass("disabled");
            $(".btn-Batal-1").addClass("disabled");
            $(".btn-Print").addClass("disabled");
        },
        error: function(jqXHR, textStatus, errorThrown) {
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

$(document).on("click", ".Btn-Voucher", function() {
    // var dialog = $('.dialog-3').data('dialog');
    // dialog.open();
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
                success: function(result) {
                    // console.log(result)
                    // var nominal = parseFloat(result.nominal).toFixed(0).replace('.', ',');
                    if (result.status == 0) {
                        Swal.fire({
                            // position: 'top-end',
                            icon: "error",
                            title: result.Msg,
                            showConfirmButton: true,
                            // timer: 1000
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
                            // console.log(grand_total, nominal_voucher)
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
                        // console.log(nominal);
                        saveVoucher(transaksiNo, nomor_voucher, nominal, result.sumber);
                    }
                    // var nominalRp= (formatRupiah(nominal, ''));
                    // console.log(nominal)
                    // $('#No_Transaksi').val(result);
                    // $('#Tgl_Transaksi').val($('#Tgl_Transaksi').attr('dataTanggal'));

                    // $('.btn-Tambah-1').addClass('disabled');
                    // $('.btn-Batal-1').addClass('disabled');
                    // $('.btn-Print').addClass('disabled');
                },
                error: function(jqXHR, textStatus, errorThrown) {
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
    // console.log(nomor_voucher);
});

$(document).on("click", ".Btn-CnclVoucher", function() {
    // var dialog = $('.dialog-3').data('dialog');
    // dialog.open();
    // var nomor_voucher = $('#no_voucher').val();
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
                success: function(result) {
                    // console.log(result)
                    var nominal = parseFloat(result.nominal).toFixed(0).replace(".", ",");
                    if (result.Status == true) {
                        Swal.fire({
                            // position: 'top-end',
                            icon: "success",
                            title: result.Msg,
                            showConfirmButton: true,
                            // timer: 1000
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
                            // position: 'top-end',
                            icon: "error",
                            title: result.Msg,
                            showConfirmButton: true,
                            // timer: 1000
                        });
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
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
    // console.log(nomor_voucher);
});

// Action masukkan Merchandise
$(document).on("click", ".Btn-PromoHET", function() {
    var dialog = $(".dialog-4").data("dialog");
    dialog.show();

    var Har = $(this).attr("dataHarga");

    console.log(Math.floor(Har));

    $("#body-table-6").html(
        '<tr class="animated fadeIn"><td colspan="6" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>'
    );
    $.ajax({
        url: "Transaksi/getDataPromoHET",
        data: { Harga: Math.floor(Har) },
        type: "POST",
        dataType: "JSON",
        success: function(result) {
            $("#table-6").DataTable().destroy(); //Id Tabel
            $("#body-table-6").html(""); //Id Tabel Body
            draw_data_6(result);
        },
        error: function(jqXHR, textStatus, errorThrown) {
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
        // var Harga_ = result[i].Harga_1 + ';' + result[i].Harga_2 + ';' + result[i].Harga_3;
        var Harga_ = result[i].Harga_6;
        var Url_Img = result[i].Url_Img;
        var Safety_Stok = result[i].Safety_Stok;
        var Discount = result[i].Diskon;
        var Satuan = result[i].Satuan;

        var array_H = Harga_;
        var output_h = "";
        var no = 1;
        // for (h = 0; h < array_H.length; h++) {
        //     output_h += '<p>Harga ' + no++ + ' : ' + formatRupiah(array_H[h], 'Rp. ') + '</p>';
        // }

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
    // console.log(transaksiNo);
    // return false;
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
        success: function(result) {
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
                    // position: 'top-end',
                    icon: "error",
                    title: result.Msg,
                    showConfirmButton: false,
                    timer: 1000,
                });
            }
        },
        error: function(jqXHR, textStatus, errorThrown) {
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
$(document).on("click", ".Btn-PromoItem", function() {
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
        success: function(result) {
            $("#table-5").DataTable().destroy(); //Id Tabel
            $("#body-table-5").html(""); //Id Tabel Body
            draw_data_5(result);
        },
        error: function(jqXHR, textStatus, errorThrown) {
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
$(document).on("change", "#Pilih-warehouse", function() {
    getDataStok();
});

// Action Batal Form
$(document).on("click", ".btn-cancel", function() {
    method_1 = "";
    var no_transaksi = $("#No_Transaksi").val();
    $.ajax({
        url: "Transaksi/deleteTransaksi",
        type: "POST",
        data: { no_transaksi: no_transaksi },
        dataType: "JSON",
        success: function(result) {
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
        error: function(jqXHR, textStatus, errorThrown) {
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
$(document).on("click", ".btn-Hapus-from", function() {
    var Kd_Produk = $(this).attr("dataKode");
    var Id = $(this).attr("dataId");
    var no_transaksi = $("#No_Transaksi").val();
    // removeArr(key, Kd_Produk);

    // console.log(Keranjang);
    // $(this).closest('tr').remove();
    $.ajax({
        url: "Transaksi/deleteRinc",
        type: "POST",
        data: { Kd_Produk: Kd_Produk, Id: Id, no_transaksi: no_transaksi },
        dataType: "JSON",
        success: function(result) {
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
                setTimeout(function() {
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
        error: function(jqXHR, textStatus, errorThrown) {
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
$(document).on("click", ".closed", function() {
    $("#form-cetak").trigger("reset");
    $("#Kode_Bank").data("select").val("");
    $("#Kd_Pembayaran").data("select").val("");
    $("#JthTemp").data("calendarpicker").val("");

    $("#modal-print").modal("hide");
});

// Close Modal Pembatalan
$(document).on("click", ".close-pembatalan", function() {
    $("#form-pembatalan").trigger("reset");
    $("#modal-pembatalan").modal("hide");
});

// Cari Transaksi
$(document).on("click", ".btn-CariTransaksi-1", function() {
    var dialog = $(".dialog-transaksi").data("dialog");
    dialog.show();

    $("#body-table-transaksi").html(
        '<tr class="animated fadeIn"><td colspan="6" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>'
    );
    $.ajax({
        url: "Transaksi/getDataTransaksi",
        type: "POST",
        dataType: "JSON",
        success: function(result) {
            $("#table-transaksi").DataTable().destroy(); //Id Tabel
            $("#body-table-transaksi").html(""); //Id Tabel Body
            draw_data_transaksi(result, "No_Trans");
        },
        error: function(jqXHR, textStatus, errorThrown) {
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
$(document).on("click", ".btn-CariTransaksi-2", function() {
    var dialog = $(".dialog-transaksi").data("dialog");
    dialog.show();

    $("#body-table-transaksi").html(
        '<tr class="animated fadeIn"><td colspan="6" class="text-center"><img src="file/app/gif/loading-2.gif" alt=""></td></tr>'
    );
    $.ajax({
        url: "Transaksi/getDataTransaksi",
        type: "POST",
        dataType: "JSON",
        success: function(result) {
            $("#table-transaksi").DataTable().destroy(); //Id Tabel
            $("#body-table-transaksi").html(""); //Id Tabel Body
            draw_data_transaksi(result, "cariTrans");
        },
        error: function(jqXHR, textStatus, errorThrown) {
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
$(document).on("click", ".pilih-transaksi", function() {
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
            success: function(result) {
                var No_Trans = result[0].No_Transaksi;
                var Jumlah = parseFloat(result[0].Jumlah).toFixed(0).replace(".", ",");
                var JumlahKotor = parseFloat(result[0].JumlahKotor)
                    .toFixed(0)
                    .replace(".", ",");
                var diskon_het = result[0].diskon_het;
                var nominal_voucher = parseFloat(result[0].nominal_voucher)
                    .toFixed(0)
                    .replace(".", ",");
                var Bayar = parseFloat(result[0].Nominal_Bayar)
                    .toFixed(0)
                    .replace(".", ",");
                var Voc = parseFloat(result[0].Nominal_Voc)
                    .toFixed(0)
                    .replace(".", ",");
                var Dis_HET = (parseFloat(diskon_het) / 100) * Jumlah;
                var allDiskon = parseFloat(Dis_HET) + parseFloat(nominal_voucher);
                var TotalBelanja = Jumlah - allDiskon;
                var TotalBelanja = parseFloat(TotalBelanja)
                    .toFixed(0)
                    .replace(".", ",");
                // console.log(Jumlah);

                $("#No_Trans").val(No_Trans);
                $("#Tot").val(formatRupiah(TotalBelanja.toString(), ""));
                $("#Nominal_Voc").val(formatRupiah(Voc.toString(), ""));
                $("#Ket_Voc").val(result[0].Ket_Voc);
                $("#No_Ref").val(result[0].No_Ref);
                $("#Bayar").val(formatRupiah(Bayar.toString(), ""));
                $("#Kd_Pembayaran").data("select").val(result[0].Kd_Pembayaran);
                $("#Kode_Bank").data("select").val(result[0].Kode_Bank);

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
$(document).on("click", ".btn-Print", function() {
    $("#modal-print").modal({ closable: false }).modal("show");
});

// Action Pembatalan Transaksi
$(document).on("click", ".btn-Batal-1", function() {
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

    // console.log(arr);
}

// $(document).on('click', '.btn-cancel-swal', function () {
//     var lenght = Keranjang.length - 1;
//     console.log('click');
//     Keranjang.splice(lenght, 1);
// });

$(document).on("click", ".btn-hrg", function() {
    Url_Img = "";
    Harga = $(this).attr("dataHarga");
    var lenght = Keranjang.length - 1;
    var Data = [];
    qty = 1;
    Jumlah_Kot = qty * Harga;
    dis =
        Keranjang[lenght]["dataDiskon"] == 0 ?
        0 :
        (Jumlah_Kot * Keranjang[lenght]["dataDiskon"]) / 100;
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
        success: function(result) {
            Swal.close();
            if (result.Status == true) {
                // Modified Promo Feature 1.0
                setBonusItem(result.item_code, result.promo);
                //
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
        error: function(jqXHR, textStatus, errorThrown) {
            Swal.fire({
                position: "top-end",
                icon: "error",
                title: "Fatal Error, Hubungin Admin !!!",
                showConfirmButton: false,
                timer: 1000,
            });
        },
    });

    // console.log(Data);

    // var output = '<tr class="point-able" dataImg="' + Url_Img + '">';
    // output += '<td><input type="text" class="" name="Kd_Produk[]" value="' + Keranjang[lenght]['Kd_Produk'] + '" readonly><input type="hidden" class="Kategori" name="Kategori[]" value="' + Keranjang[lenght]['dataKategori'] + '"></td>';
    // output += '<td><input type="text" class="" name="Nama_Produk[]" value="' + Keranjang[lenght]['Nama'] + '" readonly></td>';
    // output += '<td><input type="text" class="Qty" name="Qty[]" value="1" onkeypress="return onlyNumber(event)" dataMax="' + Keranjang[lenght]['dataStok'] + '"></td>';
    // output += '<td><input type="text" class="" name="Satuan[]" value="' + Keranjang[lenght]['dataSatuan'] + '" readonly></td>';
    // output += '<td><input type="text" class="" name="Discount[]" value="' + Keranjang[lenght]['dataDiskon'] + '" readonly></td>';
    // output += '<td><input type="text" class="" name="Harga[]" value="' + formatRupiah(Harga, '') + '" readonly></td>';
    // output += '<td><input type="text" class="uang Jumlah" name="Jumlah[]" value="0" readonly></td>';
    // output += '<td><textarea name="Catatan[]" rows="2" data-role="textarea"></textarea></td>';
    // output += '<td><a class="button alert outline btn-Hapus-from" dataArr="' + Keranjang[lenght]['Kd_Produk'] + '"><i class="mif-bin"></i></a></td>';
    // output += '</tr>';

    // $('#body-table-form').append(output);
    // $('.uang').mask('000.000.000.000.000', { reverse: true });
});

function draw_List(result) {
    let Total_Diskon = 0;
    let Total_Belanja = 0;
    let Total_Bersih = 0;
    // let sub_total_bersih = 0;
    // let promo_HET = 0;
    for (g = 0; g < result.length; g++) {
        let Id = result[g].Id;
        let Kd_Produk = result[g].Kd_Produk;
        let Kategori = result[g].Kategori;
        let Nama = result[g].Nama;
        let Qty = result[g].Qty;

        // Modified Promo Feature 1.0
        // let Discount = result[g].Discount;
        let Discount = result[g].Discount2;
        //

        let Sisa_Stok = result[g].Sisa_Stok;
        let Satuan = result[g].Satuan;
        let Harga = result[g].Harga;
        let Catatan = result[g].Catatan;
        let Jumlah = result[g].Jumlah;
        let Total_Jml = result[g].Total_Jml;
        let Min_Belanja = result[g].Min_Belanja == null ? 0 : result[g].Min_Belanja;
        let Diskon_Pk = result[g].Diskon_Pk == null ? 0 : result[g].Diskon_Pk;
        let Url_Img =
            result[g].Url_Img == null || result[g].Url_Img == "no-img.jpg" ?
            "" :
            result[g].Url_Img;

        // Modified Promo Feature 1.0
        let catatanCanEdit = false;
        const promo = result[g].promo;
        if (Catatan.includes("Bonus Item Pembelian")) {
            catatanCanEdit = false;
        } else {
            catatanCanEdit = true;
        }
        //

        // console.log(Min_Belanja);
        // console.log(Diskon_Pk);

        let Harg = parseFloat(Harga).toFixed(0).replace(".", ",");
        let Juml = parseFloat(Jumlah).toFixed(0).replace(".", ",");
        let Tot_Juml = parseFloat(Total_Jml).toFixed(0).replace(".", ",");
        let Min_Bel = parseFloat(Min_Belanja).toFixed(0).replace(".", ",");

        // console.log(parseInt(Harg));
        // console.log(parseInt(Juml));
        // console.log(parseInt(Tot_Juml));
        // console.log(parseInt(Min_Bel));

        // Modified Promo Feature 1.0
        let _Diskon = Discount ? Discount : "0";
        //

        let _PotDiskon = 0;
        let _Tot_Jml = 0;

        // if (parseInt(Tot_Juml) >= parseInt(Min_Bel)) {
        //     _D = parseInt(Discount) + parseInt(Diskon_Pk);
        //     _Diskon = Math.max(Math.min(_D, 100), 0);
        // } else {
        //     _Diskon = parseInt(Discount);
        // }

        // Modified Promo Feature 1.0
        _Kotor = Harg * Qty;
        let _Bersih = _Kotor;
        // _PotDiskon = Math.floor((_Kotor * _Diskon) / 100);
        // _Bersih = _Kotor - _PotDiskon;
        console.log(_Diskon);
        const arrDisc = _Diskon.split("+");
        arrDisc.forEach((el) => {
            const discTEmp = Math.floor((_Bersih * parseFloat(el)) / 100);
            console.log(discTEmp, _PotDiskon, _Bersih);
            _PotDiskon += discTEmp;
            _Bersih -= discTEmp;
            console.log("after", discTEmp, _PotDiskon, _Bersih);
        });
        //

        // _Kotor = Harg * Qty;
        // _PotDiskon = Math.floor((_Kotor * _Diskon) / 100);
        // _Bersih = _Kotor - _PotDiskon;

        Total_Belanja += Math.floor(_Kotor);
        Total_Diskon += _PotDiskon;
        Total_Bersih += Math.floor(_Bersih);
        // Total_Bersih += _Bersih;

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
        // output += '<td><a class="button alert outline btn-Hapus-from" dataId="' + Id + '" dataKode="' + Kd_Produk + '"><i class="mif-bin"></i></a><a class="button info outline btn-edit-form"><i class="mif-pencil"></i></a><a class="button primary outline btn-Save-form d-none"><i class="mif-done"></i></a></td>';
        output += `<td><a class="button alert outline btn-Hapus-from" dataId="${Id}" dataKode="${Kd_Produk}"><i class="mif-bin"></i></a><a class="button info outline btn-edit-form ${
			catatanCanEdit ? "" : "disabled"
		}"><i class="mif-pencil"></i></a><a class="button primary outline btn-Save-form d-none"><i class="mif-done"></i></a></td>`;
        output += "</tr>";

        $("#body-table-form").append(output);
        // promoHET(Total_Bersih);
    }
    // let promo_HET = document.getElementById("Dis_het").value;
    // console.log(promo_HET);
    // var voucher  = $('#Dis_voc').val();
    let voucher = document.getElementById("Dis_voc").value;

    // let persen =0;
    console.log(voucher);
    if (voucher == null || voucher == "") {
        console.log("Masuk sini");
        all_diskon = Total_Diskon;
        total_all_bersih = Total_Bersih;
        $("#Sub_Tot").val(formatRupiah(Total_Belanja.toString(), ""));
        $("#Dis_Tot").val(formatRupiah(all_diskon.toString(), ""));
        $("#Grand_Tot").val(formatRupiah(total_all_bersih.toString(), ""));
        $("#sub_total_bersih").val(total_all_bersih.toString());
        promoHET(Total_Bersih);
    } else {
        var all_diskon = Total_Diskon + Number(voucher);
        var total_all_bersih = Total_Bersih - Number(voucher);
        console.log("Masuk sini lah we");
        $("#Sub_Tot").val(formatRupiah(Total_Belanja.toString(), ""));
        $("#Dis_Tot").val(formatRupiah(all_diskon.toString(), ""));
        $("#Grand_Tot").val(formatRupiah(total_all_bersih.toString(), ""));
        $("#sub_total_bersih").val(formatRupiah(total_all_bersih.toString(), ""));
        promoHET(Total_Bersih)
    }

    // if(Total_Belanja != null|| Total_Belanja != 0){
    // 	$('.btn-cancel').addClass('disabled');
    // }else if(Total_Belanja == null || Total_Belanja == 0){
    // 	$('.btn-cancel').removeClass('disabled');
    // }

    // if(promo_HET != null){
    // 	total_all_bersih = Total_Bersih - ((promo_HET/100) * Total_Bersih);
    // 	all_diskon = (promo_HET/100) * Total_Bersih;
    // }else{
    // 	all_diskon = Total_Diskon;
    // 	total_all_bersih = Total_Bersih;
    // }

    // $('#Sub_Tot').val(formatRupiah(Total_Belanja.toString(), ''));
    // $('#Dis_Tot').val(formatRupiah(all_diskon.toString(), ''));
    // $('#Grand_Tot').val(formatRupiah(total_all_bersih.toString(), ''));
    promotionItem(Total_Bersih);
    promovoucher(Total_Bersih);

    // console.log(Total_Belanja);
    // console.log(Total_Bersih);
    // console.log(Total_Diskon);
}

$(document).on("click", ".btn-edit-form", function() {
    $(this).closest("tr").find(".Qty").prop("readonly", false);
    $(this).closest("tr").find(".Catatan")[0].readOnly = false;
    // ($(this).closest('tr').find('.Discount'))[0].readOnly = false;
    $(this).addClass("d-none");
    $(this).closest("tr").find(".btn-Save-form").removeClass("d-none");
});

$(document).on("click", ".btn-Save-form", function() {
    $(this).closest("tr").find(".Qty").prop("readonly", true);
    $(this).closest("tr").find(".Catatan")[0].readOnly = true;
    $(this).closest("tr").find(".Discount")[0].readOnly = true;
    $(this).addClass("d-none");
    $(this).closest("tr").find(".btn-edit-form").removeClass("d-none");

    Data = [];
    let qty = $(this).closest("tr").find(".Qty").val();
    let harga = $(this).closest("tr").find(".Harga").val().replace(/\./g, "");
    let diskon = $(this).closest("tr").find(".Discount").val();

    _Jml = Math.ceil(qty * harga);
    _PotDiskon = Math.floor((_Jml * diskon) / 100);
    _Tot_Jml = _Jml - _PotDiskon;

    Data.push({
        Id: $(this).closest("tr").find(".Kd_Produk").attr("dataIdRinc"),
        No_Transaksi: $("#No_Transaksi").val(),
        Qty: qty,
        Harga: harga,
        Diskon: diskon,
        Jumlah: _Tot_Jml,
        Catatan: $(this).closest("tr").find(".Catatan").val(),
    });

    $.ajax({
        url: "Transaksi/updateRinc",
        type: "POST",
        data: { Data: Data },
        dataType: "JSON",
        success: function(result) {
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
                setTimeout(function() {
                    loadList();
                    // Modified Promo Feature 1.0
                    setTimeout(() => {
                        setBonusItem(result.item_code, result.promo, "update");
                    }, 900);
                    //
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
        error: function(jqXHR, textStatus, errorThrown) {
            Swal.fire({
                position: "top-end",
                icon: "error",
                title: "Fatal Error, Hubungin Admin !!!",
                showConfirmButton: false,
                timer: 1000,
            });
        },
    });
    // console.log(Qty);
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
        success: function(result) {
            // console.log(result);
            $("#body-table-form").html("");
            draw_List(result);
            // getDataStok();
        },
        error: function(jqXHR, textStatus, errorThrown) {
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

// Action Pilih Produk
$(document).on("click", ".pilih-produk", function() {
    var dialog = $(".dialog").data("dialog");

    var Kd_Produk = $(this).attr("dataID");
    var No_Transaksi = $("#No_Transaksi").val();
    var warehouse = $("#Pilih-warehouse").val();
    var datadiskon = $("#Pilih-warehouse option:selected").attr("dataDiskon");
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
            },
            dataType: "JSON",
            success: function(result) {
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
                    setTimeout(function() {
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
            error: function(jqXHR, textStatus, errorThrown) {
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
            success: function(result) {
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
                    setTimeout(function() {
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
            error: function(jqXHR, textStatus, errorThrown) {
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
    // console.log(Keranjang);
});

// Action Pilih Produk 2
$(document).on("click", ".pilih-produk-2", function() {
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
        success: function(result) {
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
                setTimeout(function() {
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
        error: function(jqXHR, textStatus, errorThrown) {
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
$(document).on("click", ".point-able", function() {
    // console.log('CLICK');
    var url = $(this).attr("dataImg");

    if (url != "") {
        $("#view-img").attr("src", "file/images/produk/" + url);
    } else {
        $("#view-img").attr("src", "file/images/produk/no-img.jpg");
    }
});

// Action Cetak
$(document).on("click", "#Cetak-1", function() {
    $("#form-cetak").attr("action", "Transaksi/struk1");
    $("#form-cetak").submit();
});

$(document).on("click", "#Cetak-2", function() {
    $("#form-cetak").attr("action", "Transaksi/struk2");
    $("#form-cetak").submit();
});

$(document).on("click", "#Cetak-3", function() {
    $("#form-cetak").attr("action", "Transaksi/struk3");
    $("#form-cetak").submit();
});

// Action Cari Order
$(document).on("click", ".cariSO", function() {
    // console.log('Order');
    $("#modal-so").modal("show");
});

// Action Close Modal Cari Order
$(document).on("click", ".close-so", function() {
    $("#modal-so").modal("hide");
});

// Action Pilih Order
$(document).on("click", ".pilih-order", function() {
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
        success: function(result) {
            // console.log(result.length);

            // draw_dataOrder(result);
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
        error: function(jqXHR, textStatus, errorThrown) {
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
            result[z].Url_Img == null || result[z].Url_Img == "" ?
            "" :
            result[z].Url_Img;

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
            "Stok Kosong", { width: 450, duration: dur }
        );

        console.log("Stok Untuk Kode Barang " + Kd_Produk + " Masih Kosong !!!");

        $("#body-table-form").append(output);
        $(".uang").mask("000.000.000.000.000", { reverse: true });
    }
}

$(document).on("change", "#Id_Customer", function() {
    var key = $(this).val();
    // console.log(key);
    if (key == "tambah") {
        $("#modal-cust").modal("show");
    }
});

$(document).on("click", ".close-cust", function() {
    $("#modal-cust").modal("hide");
    $("#Id_Customer").val("");
});

$("#form-cust").submit(function(e) {
    e.preventDefault();
    var formData = $(this).serialize();
    var url;

    url = "Transaksi/saveDataCust";

    // $('.btn-simpan')[0].disabled = true;
    $.ajax({
        url: url,
        type: "POST",
        dataType: "JSON",
        data: formData,
        success: function(result) {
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
                setTimeout(function() {
                    $("#modal-cust").modal("hide");
                    // getData();
                }, delay);
                // console.log(result.customer)
                document.getElementById("pilihCust").innerHTML = result.customer;
                $("#form-cust").trigger("reset");
                $("#Id_Customer").val("");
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
        error: function(jqXHR, textStatus, errorThrown) {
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
    // let url = ''
    // if (action === 'insert') {
    //     url = 'saveRincItemBonus'
    // } else {
    //     url = 'updateRincItemBonus'
    // }

    $.ajax({
        url: "Transaksi/saveRincItemBonus",
        type: "POST",
        data: data,
        dataType: "JSON",
        success: function(result) {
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
                setTimeout(function() {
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
        error: function(jqXHR, textStatus, errorThrown) {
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
