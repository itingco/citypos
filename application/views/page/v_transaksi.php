<div class="body-wrapper">
	<div class="body-header">
		<h3>Point Of Sale</h3>
		<hr>
	</div>

	<div class="article p-3">
		<?php
		$aksi = isset($Menu[0]['Kd_Aksi']) ? explode(',', $Menu[0]['Kd_Aksi']) : [];
		$add  = in_array(1, $aksi) ? '' : 'd-none';
		$del  = in_array(3, $aksi) ? '' : 'd-none';
		?>

		<!-- ACTION BUTTONS -->
		<button class="button primary btn-Tambah-1 <?= $add ?>"><i class="mif-plus"></i></button>
		<button class="button alert outline btn-Batal-1 <?= $del ?>"><i class="mif-cancel"></i></button>
		<button class="button outline primary btn-Print"><i class="mif-printer"></i></button>

		<!-- FORM TRANSAKSI -->
		<div class="form disabled mt-4">
			<form action="" id="form" method="POST" data-role="validator">
				<div class="row">
					<div class="cell-lg-9 cell-md-12">
						<div class="row">
							<div class="cell-md-6 cell-sm-12">
								<p>Tanggal Transaksi</p>
								<input
									type="text"
									value=""
									dataTanggal="<?= date('Y-m-d') ?>"
									id="Tgl_Transaksi"
									name="Tgl_Transaksi"
									readonly
								>
								<span class="invalid_feedback">Tidak Boleh Kosong !!!</span>
							</div>

							<div class="cell-md-6 cell-sm-12 d-none">
								<p>No Transaksi</p>
								<input
									type="text"
									data-role="input"
									id="No_Transaksi"
									name="No_Transaksi"
									data-validate="required"
									data-clear-button="false"
									readonly
								>
								<span class="invalid_feedback" id="invalid-kode">Tidak Boleh Kosong !!!</span>
							</div>

							<div class="cell-md-6 cell-sm-12">
								<!-- CUSTOMER PICKER (INJECTED BY JS) -->
								<div id="pilihCust"></div>
							</div>
						</div>

						<div class="row">
							<div class="cell-lg-6 cell-md-12">
								<p>Barcode</p>
								<input
									type="text"
									data-role="input"
									id="Barcode"
									name="Barcode"
									data-custom-buttons="btnCari"
									autocomplete="off"
								>
								<input type="hidden" id="Dis_het" name="Dis_het" readonly>
								<span class="invalid_feedback" id="msg_feed">Tidak Boleh Kosong !!!</span>
							</div>

							<div class="cell-md-6 cell-sm-12">
								<p>Karyawan</p>
								<select name="Id_Karyawan" id="Id_Karyawan" data-role="select" data-validate="required">
									<option value="">Pilih Karyawan</option>
									<?php foreach ($Karyawan as $vals) : ?>
										<option value="<?= $vals['Id_Karyawan'] ?>"><?= $vals['Nama_Karyawan'] ?></option>
									<?php endforeach; ?>
								</select>
							</div>
						</div>
					</div>

					<div class="cell-lg-3 cell-md-12">
						<!-- PREVIEW IMAGE -->
						<div class="img">
							<img src="" alt="" id="view-img">
						</div>
					</div>
				</div>

				<!-- TABLE ITEM TRANSAKSI -->
				<div class="row">
					<table class="table table-border cell-border row-hover responsive" id="table-form">
						<thead>
							<tr>
								<th class="center" style="max-width: 90px;">Kode Produk</th>
								<th>Nama Produk</th>
								<th style="width: 85px;">Qty</th>
								<th style="width: 105px;">Satuan</th>
								<th style="width: 100px;">Discount %</th>
								<th style="width: 200px;">Harga</th>
								<th style="width: 200px;">Jumlah</th>
								<th>Catatan</th>
								<th>Aksi</th>
							</tr>
						</thead>
						<tbody id="body-table-form"></tbody>
					</table>
				</div>
			</form>

			<div class="row">
				<div class="cell-lg-8">
					<!-- PROMO ITEM -->
					<?php foreach ($PromoItem as $item) : ?>
						<?php if ((int) $item['Status'] === 1) : ?>
							<input
								type="hidden"
								id="Keterangan_Promo"
								dataStatus="1"
								dataMin="<?= $item['Min_Belanja'] ?>"
								dataDiskon="<?= $item['Diskon'] ?>"
							>

							<div class="row">
								<div class="cell-12">
									<h5>Keterangan Bonus Item</h5>
								</div>
							</div>

							<div class="row">
								<div class="cell-4"><p>Keterangan Promo</p></div>
								<div class="cell-8"><p><?= $item['KeteranganPromo'] ?></p></div>
							</div>

							<div class="row">
								<div class="cell-4"><p>Kategori Bonus Item</p></div>
								<div class="cell-8"><p><?= $item['Keterangan'] ?></p></div>
							</div>

							<div class="row">
								<div class="cell-4"><p>Status Aktif</p></div>
								<div class="cell-8">
									<p>Dapat Memilih Sesuai Kategori Dengan Maksimal Harga <?= $item['Diskon'] ?>% dari Total Belanja</p>
								</div>
							</div>

							<div class="row mb-2">
								<div class="cell-lg-12">
									<button
										type="button"
										class="ui button outline info Btn-PromoItem disabled"
										dataDiskon="<?= $item['Diskon'] ?>"
										dataHarga="0"
									>
										Ambil Bonus
									</button>
								</div>
							</div>
						<?php else : ?>
							<input type="hidden" id="Keterangan_Promo" dataStatus="0" dataMin="0" dataDiskon="0">
						<?php endif; ?>
					<?php endforeach; ?>

					<!-- PROMO HET -->
					<div class="row">
						<div class="cell-12"><h5>Promo HET</h5></div>
					</div>
					<div class="row">
						<div class="cell-12"><p class="d-none" id="textHET"></p></div>
					</div>
					<div class="row mb-2">
						<div class="cell-12">
							<button type="button" class="ui button outline info Btn-PromoHET disabled">Masukkan Merchandise</button>
						</div>
					</div>

					<!-- VOUCHER -->
					<div class="row">
						<div id="selected-voucher-list" class="cell-12 d-flex flex-row"></div>

						<div class="cell-12">
							<button type="button" class="ui button outline info Btn-Voucher-Modal disabled">Gunakan Voucher</button>
						</div>
					</div>
					<div class="row">
						<div class="cell-12"><p class="d-none" id="textvoucher"></p></div>
					</div>
				</div>

				<!-- SUMMARY -->
				<div class="cell-lg-4">
					<div class="row">
						<div class="cell-4"><p>Sub Total (Rp.)</p></div>
						<div class="cell-8"><input type="text" id="Sub_Tot" readonly></div>
					</div>

					<div class="row">
						<div class="cell-4"><p>Discount (Rp.)</p></div>
						<div class="cell-8"><input type="text" id="Dis_Tot" readonly></div>

						<input type="hidden" id="Dis_voc" name="Dis_voc" readonly value="">
						<input type="hidden" id="Dis_potong" name="Dis_potong" readonly value="0">
						<input type="hidden" id="sumber_voc" name="sumber_voc" readonly>
						<input type="hidden" id="sub_total_bersih" readonly>
					</div>

					<!-- DISKON POTONG (MUNCUL SETELAH CUSTOMER DIPILIH) -->
					<div class="row d-none" id="row-diskon-potong">
						<div class="cell-4">
							<p>Diskon Potong</p>
						</div>

						<div class="cell-8 d-flex flex-row flex-wrap" style="gap: 8px; align-items: center;">
							<input type="text" id="Dis_Potong_View" readonly style="flex: 1; min-width: 140px;">
							<button type="button" class="ui button outline warning" id="btn-diskon-potong">
								Atur
							</button>
						</div>
					</div>

					<div class="row">
						<div class="cell-4"><p>Total</p></div>
						<div class="cell-8"><input type="text" id="Grand_Tot" readonly></div>
					</div>

					<div class="row hidden" style="display: none;">
						<div class="cell-8 hidden"><input type="text" id="voucher-value"></div>
						<div class="cell-8 hidden"><input type="text" id="voucher-type"></div>
					</div>
				</div>

			</div>

			<!-- FORM ACTIONS -->
			<div>
				<button id="btnCancel" type="button" class="ui button outline info btn-cancel">Cancel</button>
				<button type="submit" class="ui button outline primary btn-save">Save</button>
			</div>
		</div>
	</div>
</div>

<!-- DIALOG: DATA PRODUK -->
<div class="dialog h-100" data-role="dialog" data-width="800" data-default-action="false" data-close-button="true">
	<div class="dialog-title">Data Produk/Paket</div>
	<div class="dialog-content">
		<div class="row">
			<div class="cell-4">
				<p>Pilih Warehouse</p>
				<select id="Pilih-warehouse">
					<?php foreach ($warehouse as $key) : ?>
						<option value="<?= $key['id'] ?>" dataDiskon="<?= $key['disc'] ?>"><?= $key['nama_warehouse'] ?></option>
					<?php endforeach; ?>
				</select>
			</div>
		</div>

		<table class="table table-border cell-border row-hover responsive" id="table-3">
			<thead>
				<tr>
					<th class="text-center">No</th>
					<th class="text-center" style="max-width: 150px;">Kode Produk</th>
					<th class="text-center" style="min-width: 230px;">Nama Produk</th>
					<th class="text-center">Ready Stok</th>
					<th class="text-center" style="min-width: 180px;">Harga</th>
					<th class="text-center" style="max-width: 50px;">Aksi</th>
				</tr>
			</thead>
			<tbody id="body-table-3"></tbody>
		</table>
	</div>
</div>

<!-- MODAL: PRINT -->
<div class="ui modal large extra" id="modal-print">
	<div class="header">Cetak</div>

	<div class="content">
		<form action="" id="form-cetak" target="_blank" method="POST" data-role="validator">
			<div class="row">
				<div class="cell-6">
					<p>No Transaksi</p>
					<input
						type="text"
						class="No_Trans"
						id="No_Trans"
						name="No_Transaksi"
						data-role="input"
						data-custom-buttons="btnCariTransaksi1"
						autocomplete="off"
						data-validate="required"
					>
					<span class="invalid_feedback">Tidak Boleh Kosong !!!</span>
					<div class="list-search d-none"></div>
				</div>

				<div class="cell-6">
					<p>Cara Bayar</p>
					<select name="Kd_Pembayaran" id="Kd_Pembayaran" data-role="select" data-validate="required">
						<option value="">Pilih Pembayaran</option>
						<?php foreach ($Pembayaran as $val) : ?>
							<option value="<?= $val['Kd_Pembayaran'] ?>"><?= $val['Nama_Pembayaran'] ?></option>
						<?php endforeach; ?>
					</select>
					<span class="invalid_feedback">Tidak Boleh Kosong !!!</span>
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
					<input type="text" data-role="input" id="No_Ref" name="No_Ref" data-clear-button="false">
				</div>
			</div>

			<div class="row un-d-tf un-d-cash animated">
				<div class="cell-6">
					<p>* Keterangan Voucher</p>
					<textarea data-role="textarea" name="Ket_Voc" rows="3"></textarea>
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

			<div class="row animated">
				<div class="cell-6">
					<p>Remark</p>
					<textarea data-role="textarea" name="remark" rows="3"></textarea>
				</div>
			</div>
		</form>
	</div>

	<div class="actions">
		<div class="row">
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

<!-- MODAL: SALES ORDER -->
<div class="ui modal large extra" id="modal-so">
	<i class="closed close-so mif-cross"></i>
	<div class="header">Sales Order (SO)</div>

	<div class="content">
		<table class="table table-border cell-border row-hover responsive" id="table-4">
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
				<?php $nom = 1; ?>
				<?php foreach ($Order as $ord) : ?>
					<tr>
						<td><?= $nom++ ?></td>
						<td><?= $ord['No_Order'] ?></td>
						<td><?= $ord['Tgl_Order'] ?></td>
						<td><?= $ord['Nama_Customer'] ?></td>
						<td>
							<button
								class="button primary pilih-order"
								dataID="<?= $ord['No_Order'] ?>"
								dataCustomer="<?= $ord['Id_Customer'] ?>"
							>
								Pilih
							</button>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</div>

<?php $idGerai = $this->session->userdata['logged_in']['id_gerai'] ?? 0; ?>

<!-- MODAL: PEMBATALAN TRANSAKSI -->
<div class="ui modal large" id="modal-pembatalan">
	<i class="close close-pembatalan mif-cross"></i>
	<div class="header">Pembatalan Transaksi</div>

	<div class="content">
		<form method="POST" data-role="validator" id="form-pembatalan" autocomplete="off">
			<input type="hidden" id="gerai-id" value="<?= (int) $idGerai ?>">

			<div class="row">
				<div class="cell-12">
					<p>No Transaksi</p>
					<input
						type="text"
						data-role="input"
						id="cariTrans"
						name="cariTrans"
						data-custom-buttons="btnCariTransaksi2"
						data-clear-button="false"
						data-validate="required"
					>
					<span class="invalid_feedback">Masukan No Transaksi</span>
				</div>
			</div>

			<?php if ((int) $idGerai !== 6) : ?>
				<div class="row">
					<div class="cell-12">
						<p>Alasan Pembatalan</p>
						<textarea
							data-role="textarea"
							id="alasanPembatalan"
							name="alasanPembatalan"
							placeholder="Contoh: Salah input, pelanggan membatalkan, dll."
							data-validate="required minlength=5"
							maxlength="500"
						></textarea>
						<span class="invalid_feedback">Masukan alasan pembatalan (min. 5 karakter)</span>
					</div>
				</div>
			<?php endif; ?>
		</form>
	</div>

	<div class="actions">
		<button type="submit" class="ui button btn-pembatalan primary" form="form-pembatalan" id="btn-ajukan-cancel">
			Ajukan Pembatalan
		</button>
	</div>
</div>

<!-- DIALOG: DATA TRANSAKSI -->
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
			<tbody id="body-table-transaksi"></tbody>
		</table>
	</div>
</div>

<!-- DIALOG: PROMO BONUS -->
<div class="dialog-2 h-100" data-role="dialog" data-width="800" data-default-action="false" data-close-button="true">
	<div class="dialog-title">Data Promo</div>
	<div class="dialog-content">
		<table class="table table-border cell-border row-hover responsive" id="table-5">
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
			<tbody id="body-table-5"></tbody>
		</table>
	</div>
</div>

<!-- DIALOG: LIST HARGA -->
<div class="dialog-3 h-100" data-role="dialog" data-width="800" data-default-action="false" data-close-button="true">
	<div class="dialog-title">List Harga</div>
	<div class="dialog-content">
		<div class="List-Harga"></div>
	</div>
</div>

<!-- DIALOG: MERCHANDISE HET -->
<div class="dialog-4 h-100" data-role="dialog" data-width="800" data-default-action="false" data-close-button="true">
	<div class="dialog-title">Merchandise HET</div>
	<div class="dialog-content">
		<div class="row">
			<div class="cell-4" style="display: none;">
				<p>Pilih Warehouse</p>
				<select id="warehouseBns">
					<?php foreach ($warehouse as $key) : ?>
						<option value="<?= $key['id'] ?>" dataDiskon="<?= $key['disc'] ?>"><?= $key['nama_warehouse'] ?></option>
					<?php endforeach; ?>
				</select>
			</div>
		</div>

		<table class="table table-border cell-border row-hover responsive" id="table-6">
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
			<tbody id="body-table-6"></tbody>
		</table>
	</div>
</div>

<!-- MODAL: CUSTOMER -->
<div class="ui modal large" id="modal-cust">
	<i class="close icon"></i>
	<div class="header">Data Customer</div>

	<div class="content">
		<form id="form-cust" method="POST" data-role="validator" action="javascript:">
			<div class="row">
				<input type="hidden" id="Id" name="Id">

				<div class="cell-6">
					<p>Nama Customer</p>
					<input type="text" data-role="input" class="uppercase-input" id="Nama" name="Nama" data-validate="required">
					<span class="invalid_feedback">Tidak Boleh Kosong !!!</span>
				</div>

				<div class="cell-6">
					<p>No. Telephone</p>
					<input type="text" data-role="input" id="No_Telp" name="No_Telp" data-validate="required">
					<span class="invalid_feedback">Tidak Boleh Kosong !!!</span>
				</div>

				<div class="cell-6">
					<p>Pekerjaan</p>
					<input type="text" data-role="input" id="Pekerjaan" name="Pekerjaan">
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
					<span class="invalid_feedback">Tidak Boleh Kosong !!!</span>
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
					<span class="invalid_feedback">Tidak Boleh Kosong !!!</span>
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
					<span class="invalid_feedback">Tidak Boleh Kosong !!!</span>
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

<!-- DIALOG: ITEM BONUS -->
<div id="dialog-item-bonus" class="h-100" data-role="dialog" data-width="800" data-default-action="false" data-close-button="true">
	<div class="dialog-title">Item Bonus</div>
	<div class="dialog-content">
		<table class="table table-border cell-border row-hover responsive" id="item-bonus-table">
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
			<tbody id="item-bonus-table-body"></tbody>
		</table>
	</div>
</div>

<!-- DIALOG: VOUCHER -->
<div id="dialog-voucher" data-role="dialog" data-width="500" data-close-button="true" data-actions-align="right">
	<div class="dialog-title">Voucher</div>
	<div class="dialog-content">
		<div class="row">
			<div class="cell-8">
				<input type="text" id="kode-voucher" name="kode-voucher">
			</div>
			<div class="cell-4">
				<button type="button" class="ui button btn-cek-kode-voucher">Cek Kode Voucher</button>
			</div>
		</div>

		<div id="voucher-list" class="row"></div>
	</div>

	<div class="dialog-actions">
		<button class="voucher_submit ui button primary" disabled>Submit</button>
		<button class="voucher_reset ui button secondary" disabled>Reset</button>
	</div>
</div>


<!-- MODAL: DISKON POTONG -->
<div class="ui modal small" id="modal-diskon-potong">
	<i class="close icon"></i>
	<div class="header">Diskon Potong</div>

	<div class="content">
		<form id="form-diskon-potong" data-role="validator" autocomplete="off">
			<div class="row">
				<div class="cell-12">
					<p>Nominal Diskon (Rp.)</p>
					<input
						type="text"
						class="uang"
						id="diskon_potong_value"
						name="diskon_potong_value"
						data-validate="required"
						data-clear-button="false"
					>
					<span class="invalid_feedback">Nominal diskon wajib diisi</span>
				</div>
			</div>
		</form>
	</div>

	<div class="actions">
		<button type="button" class="ui button secondary" id="btn-reset-diskon-potong">Reset</button>
		<button type="button" class="ui button primary" id="btn-apply-diskon-potong">Apply</button>
	</div>
</div>

