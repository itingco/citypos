<div class="body-wrapper">
    <div class="body-header">
        <h3>Point Of Sale</h3>
        <hr>
    </div>

    <div class="article p-3">
        <!-- Add something -->
        <?php
        $Aksi = isset($Menu[0]['Kd_Aksi']) ? explode(',', $Menu[0]['Kd_Aksi']) : array();
        $Add = (in_array(1, $Aksi)) ? '' : 'd-none';
        $Del = (in_array(3, $Aksi)) ? '' : 'd-none';
        ?>

        <button class="button primary btn-Tambah-1 <?= $Add ?>"><i class="mif-plus"></i></button>
        <button class="button alert outline btn-Batal-1 <?= $Del ?>"><i class="mif-cancel"></i></button>
        <button class="button outline primary btn-Print"><i class="mif-printer"></i></button>


        <div class="form disabled mt-4">
            <form class="" action="" id="form" method="POST" data-role="validator">
                <div class="row">
                    <div class="cell-lg-9 cell-md-12">
                        <div class="row">
						<div class="cell-md-6 cell-sm-12">
                                <p>Tanggal Transaksi</p>
                                <input type="text" value="" dataTanggal="<?= date('Y-m-d') ?>" id="Tgl_Transaksi" name="Tgl_Transaksi" readonly>
                                <!-- <input type="text" data-role="calendarpicker" data-input-format="%y-%m-%d" data-clear-button="true" id="Tgl_Transaksi" name="Tgl_Transaksi"> -->
                                <span class="invalid_feedback">
                                    Tidak Boleh Kosong !!!
                                </span>
                            </div>
                            <div class="cell-md-6 cell-sm-12 d-none">
                                <p>No Transaksi</p>
                                <input type="text" data-role="input" id="No_Transaksi" name="No_Transaksi" data-validate="required" data-clear-button="false" readonly>
                                <span class="invalid_feedback" id="invalid-kode">
                                    Tidak Boleh Kosong !!!
                                </span>
                            </div>
                            <div class="cell-md-6 cell-sm-12" >
								<div id="pilihCust">

								</div>
                                <!-- <p>Customer</p>
                                <select name="Id_Customer" id="Id_Customer" data-role="select" data-validate="required"> -->
                                    <!-- <option value="">Pilih Customer</option>
									<option value="tambah">Tambah Customer</option>
                                     <?php foreach ($Customer as $key) : ?> -->
                                        <!-- <option value="<?= $key['Id'] ?>"><?= $key['Nama'] ?></option> -->
                                    <!-- <?php endforeach; ?> -->
                                <!-- </select> -->
                            </div>
                        </div>
                        <div class="row">
						<div class="cell-lg-6 cell-md-12">
                                <p>Barcode</p>
                                <input type="text" data-role="input" class="" id="Barcode" name="Barcode" data-custom-buttons="btnCari" autocomplete="off">
								<input type="hidden" id="Dis_het" name='Dis_het' readonly>
                                <span class="invalid_feedback" id='msg_feed'>
                                    Tidak Boleh Kosong !!!
                                </span>
                            </div>
                            <div class="cell-md-6 cell-sm-12">
                                <p>Karyawan</p>
                                <select name="Id_Karyawan" id="Id_Karyawan" data-role="select" data-validate="required" >
                                    <option value="">Pilih Karyawan</option>
                                    <?php foreach ($Karyawan as $vals) : ?>
                                        <option value="<?= $vals['Id_Karyawan'] ?>"><?= $vals['Nama_Karyawan'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <!-- <div class="row">
                            <div class="cell-lg-6 cell-md-12">
                                <p>Barcode</p>
                                <input type="text" data-role="input" class="" id="Barcode" name="Barcode" data-custom-buttons="btnCari" autocomplete="off">
								<input type="hidden" id="Dis_het" name='Dis_het' readonly>
                                <span class="invalid_feedback" id='msg_feed'>
                                    Tidak Boleh Kosong !!!
                                </span>
                            </div>

                            <div class="cell-lg-6 cell-md-12">
                                <p>Sales Order (SO)</p>
                                <input type="text" data-role="input" class="" id="Sales_Order" name="Sales_Order" data-clear-button="false" data-custom-buttons="btnCariSO" autocomplete="off">

                                <span class="invalid_feedback" id='msg_feed'>
                                    Tidak Boleh Kosong !!!
                                </span>
                            </div>
                        </div> -->
                    </div>
                    <div class="cell-lg-3 cell-md-12">
                        <div class="img">
                            <img src="" alt="" id="view-img">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <table class="table table-border cell-border row-hover responsive" id="table-form">
                        <thead>
                            <tr>
                                <th class="center" style="max-width: 90px;">Kode Produk</th>
                                <th>Nama Produk</th>
                                <th style="width: 85px;">Qty</th>
                                <th style="width: 105px">Satuan</th>
                                <th style="width: 100px">Discount %</th>
                                <th style="width: 200px">Harga</th>
                                <th style="width: 200px">Jumlah</th>
                                <th>Catatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="body-table-form">
                            <!-- add some item table -->
                        </tbody>
                    </table>
                </div>
            </form>

            <div class="row">
                <div class="cell-lg-8">
                    <?php foreach ($PromoItem as $Item) : ?>
                        <?php if ($Item['Status'] == 1) : ?>
                            <input type="hidden" id="Keterangan_Promo" dataStatus="1" dataMin="<?= $Item['Min_Belanja'] ?>" dataDiskon="<?= $Item['Diskon'] ?>">
                            <div class="row">
                                <div class="cell-12">
                                    <h5>Keterangan Bonus Item</h5>
                                </div>
                            </div>
                            <div class="row">
                                <div class="cell-4">
                                    <p>Keterangan Promo</p>
                                </div>
                                <div class="cell-8">
                                    <p><?= $Item['KeteranganPromo'] ?></p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="cell-4">
                                    <p>Kategori Bonus Item</p>
                                </div>
                                <div class="cell-8">
                                    <p><?= $Item['Keterangan'] ?></p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="cell-4">
                                    <p>Status Aktif</p>
                                </div>
                                <div class="cell-8">
                                    <p>Dapat Memilih Sesuai Kategori Dengan Maksimal Harga <?= $Item['Diskon'] ?>% dari Total Belanja</p>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="cell-lg-12">
                                    <button type="button" class="ui button outline info Btn-PromoItem disabled" dataDiskon="<?= $Item['Diskon'] ?>" dataHarga="0">Ambil Bonus</button>
                                </div>
                            </div>
                        <?php else : ?>
                            <input type="hidden" id="Keterangan_Promo" dataStatus="0" dataMin="0" dataDiskon="0">
                        <?php endif; ?>
                    <?php endforeach; ?>

					<!-- Event Promo HET -->
							<div class="row">
                                <div class="cell-12">
                                    <h5>Promo HET</h5>
                                </div>
                            </div>
							<div class="row">
                                <div class="cell-12">
									<p class="d-none" id="textHET"></p>
                                </div>
                            </div>
							<div class="row mb-2">
                                <div class="cell-12">
                                    <button type="button" class="ui button outline info Btn-PromoHET disabled" >Masukkan Merchandise</button>
                                </div>
                            </div>
                                
                        	
					<!-- End Event Promo HET  -->

					<!-- Event Voucher untuk sales  -->
							<!-- <div class="row">
                                <div class="cell-12">
                                    <h5>Keterangan Voucher</h5>
									<p>Voucher dapat digunakan ketika Total Belanja Minimal sebesar Rp.500.000</p>
                                </div>
                            </div> -->
							<div class="row">
							<div class="cell-lg-4">
									<input type="text"  class="input-Voucher disabled" id="no_voucher" name="no_voucher"  >
                                </div>
                                <div class="cell-lg-2">
                                    <button type="button" class="ui button outline info Btn-Voucher disabled" >Masukkan Voucher</button>
                                </div>
								<div class="cell-lg-2">
                                    <button type="button" class="ui button outline alert Btn-CnclVoucher disabled" >Batal Pakai Voucher</button>
                                </div>
                            </div>
							<div class="row">
                                <div class="cell-12">
									<p class="d-none" id="textvoucher"></p>
                                </div>
                            </div>
							
							<!-- <div class="row">
                                <div class="cell-4">
                                    <p>Keterangan Promo</p>
                                </div>
                                <div class="cell-8">
                                    <p><?= $Item['KeteranganPromo'] ?></p>
                                </div>
                            </div> -->

							<!-- End Event Voucher untuk sales -->


                </div>
                <div class="cell-lg-4">
                    <!-- <div class="row">
                        <button class="button primary outline btn-jumlah">Jumlah</button>
                    </div> -->
                    <div class="row">
                        <div class="cell-4">
                            <p>Sub Total (Rp.)</p>
                        </div>
                        <div class="cell-8"><input type="text" id="Sub_Tot" readonly></div>
                    </div>
                    <div class="row">
                        <div class="cell-4">
                            <p>Discount (Rp.)</p>
                        </div>
                        <div class="cell-8"><input type="text" id="Dis_Tot" readonly></div>
						<input type="hidden" id="Dis_voc" name='Dis_voc' readonly value="">
						
						<input type="hidden" id="sumber_voc" name='sumber_voc' readonly>
						<input type="hidden" id="sub_total_bersih" readonly>
                    </div>
                    <div class="row">
                        <div class="cell-4">
                            <p>Total</p>
                        </div>
                        <div class="cell-8"><input type="text" id="Grand_Tot" readonly></div>
                    </div>
					<div class="row hidden" style="display: none;">
                        <div class="cell-8 hidden"><input type="text" id="voucher-value"></div>
						<div class="cell-8 hidden"><input type="text" id="voucher-type"></div>
                    </div>
                </div>
            </div>
            <div class="">
                <button id="btnCancel" type="button" class="ui button outline info btn-cancel">Cancel</button>
                <button type="submit" class="ui button outline primary btn-save">Save</button>
            </div>
        </div>
    </div>
</div>

<!-- Dialog Data Produk -->
<div class="dialog h-100" data-role="dialog" data-width="800" data-default-action="false" data-close-button="true">
    <div class="dialog-title">Data Produk/Paket</div>
    <div class="dialog-content">

        <div class="row">
            <div class="cell-4">
                <p>Pilih Warehouse</p>
                <select name="" id="Pilih-warehouse">
				<?php foreach ($warehouse as $key) : ?>
                            <option value="<?= $key['id'] ?>" dataDiskon = "<?=$key['disc']?>"><?= $key['nama_warehouse'] ?></option>
                    <?php endforeach; ?>
					<!-- <?php if($id_gerai == 3){ ?>
                    <option value="1">Produk</option>
                    <option value="2">Gudang Sale 20%</option>
					<option value="3">Gudang Sale 30%</option>
					<option value="4">Gudang Sale 50%</option>
					<?php }else{?> -->
					<!-- <option value="1">Produk</option> -->
                    <!-- <option value="2">Paket/Promo</option> -->
					<!-- <?php } ?> -->
                </select>
            </div>
        </div>
        <table class="table table-border cell-border row-hover responsive " id="table-3">
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th class="text-center" style="max-width: 150px;">Kode Produk</th>
                    <th class="text-center" style="min-width: 230px;">Nama Produk</th>
                    <th class="text-center">Ready Stok</th>
                    <th class="text-center" style="min-width: 140px;">Harga</th>
                    <th class="text-center" style="max-width: 50px;">Aksi</th>
                </tr>
            </thead>

            <tbody id="body-table-3">
                <!-- add some item table -->

            </tbody>
        </table>
    </div>
</div>
<!-- Akhir Dialog -->

<!-- Modal Print -->
<div class="ui modal large extra" id="modal-print">
    <i class="closed mif-cross"></i>
    <div class="header">
        Cetak
    </div>
    <div class="content">
        <form action="" id="form-cetak" target=”_blank” method="POST" data-role="validator">
            <div class="row">
                <div class="cell-6">
                    <p>No Transaksi</p>
                    <input type="text" class="No_Trans" id="No_Trans" name="No_Transaksi" data-role="input" data-custom-buttons="btnCariTransaksi1" autocomplete="off" data-validate="required">
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                    <div class="list-search d-none">

                    </div>
                </div>
                <div class="cell-6">
                    <p>Cara Bayar</p>
                    <select name="Kd_Pembayaran" id="Kd_Pembayaran" data-role="select" data-validate="required">
                        <option value="">Pilih Pembayaran</option>
                        <?php foreach ($Pembayaran as $val) : ?>
                            <option value="<?= $val['Kd_Pembayaran'] ?>"><?= $val['Nama_Pembayaran'] ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>
            </div>

            <div class="row">
                <div class="cell-6">
                    <p>Total</p>
                    <input type="text" class="Tot" id="Tot" data-clear-button="false" readonly>
                </div>
                <div class="cell-6 un-d-voc un-d-cv un-d-cash animated">
                    <p>Bank</p>
                    <select name="Kode_Bank" id="Kode_Bank" data-role="select">
                        <option value="">Pilih Bank</option>
                        <?php foreach ($Bank as $value) : ?>
                            <option value="<?= $value['Kode_Bank'] ?>"><?= $value['Nama'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="row un-d-voc un-d-cv un-d-cash animated">
                <div class="cell-6 un-d-tf">
                    <p>* Tanggal Jatuh Tempo</p>
                    <input type="text" class="JthTemp" id="JthTemp" name="JthTempo" data-role="calendarpicker" data-input-format="%y-%m-%d" data-clear-button="false">
                </div>
                <div class="cell-6">
                    <p>No. Referensi</p>
                    <input type="text" data-role="input" class="" id="No_Ref" name="No_Ref" data-clear-button="false">
                </div>
            </div>

            <div class="row un-d-tf un-d-cash animated">
                <div class="cell-6">
                    <p>* Keterangan Voucher</p>
                    <textarea data-role="textarea" name="Ket_Voc" id="" rows="3"></textarea>
                </div>
                <div class="cell-6">
                    <p>* Nominal Voucher</p>
                    <input type="text" id="Nominal_Voc" class="uang Nominal_Voc" name="Nominal_Voc" data-clear-button="false">
                </div>
            </div>

            <div class="row">
                <div class="cell-6 un-d-voc">
                    <p>* Nominal Bayar</p>
                    <input type="text" class="uang Bayar" id="Bayar" name="Bayar" data-clear-button="false">
                </div>
                <div class="cell-6">
                    <p>Kembalian</p>
                    <input type="text" class="Kembalian" id="Kembalian" data-clear-button="false" readonly>
                </div>
            </div>
			<div class="row  animated">
                <div class="cell-6">
                    <p>Remark</p>
                    <textarea data-role="textarea" name="remark"  rows="3"></textarea>
                </div>
                
            </div>
        </form>
    </div>
    <div class="actions">
        <div class="row ">
            <div class="cell-4">
                <button class="button Tann outline secondary cell-12 disabled" id="Cetak-1">Print Type 1</button>
            </div>
            <div class="cell-4">
                <button class="button outline secondary cell-12 disabled" id="Cetak-2">Print Type 2</button>
            </div>
            <div class="cell-4">
                <button class="button outline secondary cell-12 disabled" id="Cetak-3">Print INVOICE</button>
            </div>
        </div>
    </div>
</div>
<!-- Akhir Modal -->

<!-- Modal Data Sales Order (SO) -->
<div class="ui modal large extra" id="modal-so">
    <i class="closed close-so mif-cross"></i>
    <div class="header">
        Sales Order (SO)
    </div>
    <div class="content">
        <table class="table table-border cell-border row-hover responsive " id="table-4">
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th class="text-center" style="min-width: 150px;">No Order</th>
                    <th class="text-center">Tanggal Order</th>
                    <th class="text-center">Nama Customer</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="body-table-4">
                <?php $Nom = 1; ?>
                <?php foreach ($Order as $ord) : ?>
                    <tr>
                        <td><?= $Nom++ ?></td>
                        <td><?= $ord['No_Order'] ?></td>
                        <td><?= $ord['Tgl_Order'] ?></td>
                        <td><?= $ord['Nama_Customer'] ?></td>
                        <td><button class="button primary pilih-order" dataID="<?= $ord['No_Order'] ?>" dataCustomer="<?= $ord['Id_Customer'] ?>">Pilih</button></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<!-- Akhir Modal -->


<!-- Modal Pembatalan Transaksi -->
<div class="ui modal large" id="modal-pembatalan">
    <i class="close close-pembatalan mif-cross"></i>
    <div class="header">
        Pembatalan Transaksi
    </div>
    <div class="content">
        <form method="POST" data-role="validator" id="form-pembatalan">
            <div class="row">
                <div class="cell-12">
                    <p>No Transaksi</p>
                    <input type="text" data-role="input" class="" id="cariTrans" name="cariTrans" data-custom-buttons="btnCariTransaksi2" data-clear-button="false" autocomplete="off" data-validate="required">
                    <span class="invalid_feedback">
                        Masukan No Transaksi
                    </span>
                </div>

            </div>
        </form>
    </div>
    <div class="actions">
        <button type="submit" class="ui button btn-pembatalan primary" form="form-pembatalan">Batalkan Transaksi</button>
    </div>
</div>
<!-- Akhir Modal -->

<!-- Dialog Data Produk -->
<div class="dialog-transaksi h-100" data-role="dialog" data-width="900" data-default-action="false" data-close-button="true">
    <div class="dialog-title">Data Transaksi</div>
    <div class="dialog-content">
        <table class="table table-border cell-border row-hover responsive" id="table-transaksi">
            <thead>
                <tr>
                    <th class="text-center">No Transaksi</th>
                    <th class="text-center">Tanggal Transaksi</th>
                    <th class="text-center">Nama Costumer</th>
                    <th class="text-center">Nama Karyawan</th>
                    <th class="text-center">Cara Pembayaran</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody id="body-table-transaksi">

            </tbody>
        </table>
    </div>
</div>
<!-- Akhir Dialog -->

<!-- Dialog Data Bonus Item -->
<div class="dialog-2 h-100" data-role="dialog" data-width="800" data-default-action="false" data-close-button="true">
    <div class="dialog-title">Data Promo</div>
    <div class="dialog-content">
        <table class="table table-border cell-border row-hover responsive " id="table-5">
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th class="text-center" style="min-width: 150px;">Kode Produk</th>
                    <th class="text-center">Nama Produk</th>
                    <th class="text-center">Ready Stok</th>
                    <th class="text-center">Harga</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody id="body-table-5">
                <!-- add some item table -->

            </tbody>
        </table>
    </div>
</div>
<!-- Akhir Dialog -->

<!-- Dialog Data Bonus Item -->
<div class="dialog-3 h-100" data-role="dialog" data-width="800" data-default-action="false" data-close-button="true">
    <div class="dialog-title">List Harga</div>
    <div class="dialog-content">
        <div class="List-Harga">

        </div>
    </div>
</div>
<!-- Akhir Dialog -->

<!-- Dialog Merchandise Promo HET -->
<div class="dialog-4 h-100" data-role="dialog" data-width="800" data-default-action="false" data-close-button="true">
    <div class="dialog-title">Merchandise HET</div>
    <div class="dialog-content">
	<div class="row">
            <div class="cell-4" style="display: none">
                <p>Pilih Warehouse</p>
                <select name="" id="warehouseBns" >
				<?php foreach ($warehouse as $key) : ?>
                            <option value="<?= $key['id'] ?>" dataDiskon = "<?=$key['disc']?>"><?= $key['nama_warehouse'] ?></option>
                    <?php endforeach; ?>
					<!-- <?php if($id_gerai == 3){ ?>
                    <option value="1">Produk</option>
                    <option value="2">Gudang Sale 20%</option>
					<option value="3">Gudang Sale 30%</option>
					<option value="4">Gudang Sale 50%</option>
					<?php }else{?> -->
					<!-- <option value="1">Produk</option> -->
                    <!-- <option value="2">Paket/Promo</option> -->
					<!-- <?php } ?> -->
                </select>
            </div>
        </div>
        <table class="table table-border cell-border row-hover responsive " id="table-6">
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th class="text-center" style="min-width: 150px;">Kode Produk</th>
                    <th class="text-center">Nama Produk</th>
                    <th class="text-center">Ready Stok</th>
                    <th class="text-center">Harga</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody id="body-table-6">
                <!-- add some item table -->

            </tbody>
        </table>
    </div>
</div>
<!-- Akhir Dialog Merchandise Promo HET-->



<!-- Modal -->
<div class="ui modal large" id="modal-cust">
    <i class="close icon"></i>
    <div class="header">
        Data Customer
    </div>
    <div class="content">
        <form id="form-cust" method="POST" data-role="validator" action="javascript:">
            <div class="row">
                <input type="hidden" id="Id" name="Id">

                <div class="cell-6">
                    <p>Nama Customer</p>
                    <input type="text" data-role="input" class="uppercase-input" id="Nama" name="Nama" data-validate="required">
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>No. Telephone</p>
                    <input type="text" data-role="input" class="" id="No_Telp" name="No_Telp" data-validate="required">
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>Pekerjaan</p>
                    <input type="text" data-role="input" class="" id="Pekerjaan" name="Pekerjaan">
                </div>

                <div class="cell-6">
                    <p>Alamat</p>
                    <textarea name="Alamat" id="Alamat" rows="3" data-role="textarea"></textarea>
                </div>

                <div class="cell-6">
                    <p>Jenis Kelamin</p>
                    <select name="Jk" id="Jk" data-role="select" data-validate="required">
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="Pria">Pria</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>Tanggal Bergabung</p>
                    <input type="text" data-role="calendarpicker" name="Tgl_Bergabung" id="Tgl_Bergabung" data-max-date="<?= date('yy-m-d') ?>" required>
                </div>

                <div class="cell-6">
                    <p>Status Customer</p>
                    <select name="Status" id="Status" data-role="select" data-validate="required">
                        <option value="">Pilih Status</option>
                        <option value="Aktif">Aktif</option>
                        <option value="Non-Aktif">Non-Aktif</option>
                    </select>
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>Kota</p>
                    <input type="text" data-role="input" name="Kota" id="Kota">
                </div>

                <div class="cell-6">
                    <p>Keterangan</p>
                    <textarea name="Keterangan" id="Keterangan" rows="3" data-role="textarea"></textarea>
                </div>

                <div class="cell-6">
                    <p>Tipe Customer</p>
                    <select name="Id_Tipe" id="Id_Tipe" data-role="select" data-validate="required">
                        <option value="">Pilih Tipe</option>
                        <?php foreach ($Tipe as $key) : ?>
                            <option value="<?= $key['Id'] ?>"><?= $key['Nama'] ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>Nilai Plafond</p>
                    <input class="uang" type="text" name="Nilai_Plafond" id="Nilai_Plafond">
                </div>

            </div>
        </form>
    </div>
    <div class="actions">
        <button class="ui button modal-close close-cust" type="button">Cancel</button>
        <button type="submit" class="ui button btn-simpan" form="form-cust">Save</button>
    </div>
</div>
<!-- Akhir Modal -->

<div id="dialog-item-bonus" class="h-100" data-role="dialog" data-width="800" data-default-action="false" data-close-button="true">
	<div class="dialog-title">Item Bonus</div>
	<div class="dialog-content">

		<div class="row" style="display: none;">
			<div class="cell-4">
				<p>Pilih Warehouse</p>
				<select name="" id="Pilih-warehouse">
					<?php foreach ($warehouse as $key) : ?>
						<option value="<?= $key['id'] ?>" dataDiskon="<?= $key['disc'] ?>"><?= $key['nama_warehouse'] ?></option>
					<?php endforeach; ?>
					<!-- <?php if ($id_gerai == 3) { ?>
                    <option value="1">Produk</option>
                    <option value="2">Gudang Sale 20%</option>
					<option value="3">Gudang Sale 30%</option>
					<option value="4">Gudang Sale 50%</option>
					<?php } else { ?> -->
					<!-- <option value="1">Produk</option> -->
					<!-- <option value="2">Paket/Promo</option> -->
					<!-- <?php } ?> -->
				</select>
			</div>
		</div>
		<table class="table table-border cell-border row-hover responsive " id="item-bonus-table">
			<thead>
				<tr>
					<th class="text-center">No</th>
					<th class="text-center" style="min-width: 150px;">Kode Produk</th>
					<th class="text-center">Nama Produk</th>
					<th class="text-center">Qty</th>
					<th class="text-center">Pilih Warehouse</th>
					<th class="text-center">Aksi</th>
				</tr>
			</thead>

			<tbody id="item-bonus-table-body">
				<!-- add some item table -->

			</tbody>
		</table>
	</div>
</div>


