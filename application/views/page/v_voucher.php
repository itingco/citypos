<div class="body-wrapper">
	<div class="body-header">
		<h3>Data Voucher</h3>
		<hr>
	</div>

	<div class="article p-3">
		<!-- Add something -->


		<div style="margin-top: 70px">
			<div id="tab-1" class="">
				<div class="">
					<?php
					$Aksi = explode(',', $Menu[0]['Kd_Aksi']);
					$Add = (in_array(1, $Aksi)) ? '' : 'd-none';
					$Edit = (in_array(2, $Aksi)) ? '' : 'd-none';
					$Del = (in_array(3, $Aksi)) ? '' : 'd-none';
					?>

					<button class="button primary btn-Tambah-1 <?= $Add ?>"><i class="mif-plus"></i></button>
					<button class="button info outline btn-Edit-1 <?= $Edit ?>" disabled><i class="mif-pencil"></i></button>
					<button class="button alert outline btn-Hapus-1 <?= $Del ?>" disabled><i class="mif-bin"></i></button>
					<button class="button success btn-Generate-1 <?= $Add ?>">Generate</button>
				</div>
				<table class="table table-border cell-border row-hover responsive " id="table-1">
					<thead>
						<tr class="tabel">
							<th></th>
							<th class="center" style="min-width: 150px;">Nomor Vocher</th>
							<th>Nominal</th>
							<th>Sumber</th>
							<th>Single Use</th>
							<th>Tanggal Berlaku</th>
							<th>Tanggal Expired</th>
							<th>Status</th>
							<!-- <th>Aksi</th> -->
						</tr>
					</thead>

					<tbody id="body-table-1">
						<!-- add some item table -->
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<!-- Modal -->
<div class="ui modal large" id="modal-1">
	<i class="close icon"></i>
	<div class="header">
		Voucher
	</div>
	<div class="content">
		<form id="form-1" method="POST" data-role="validator" action="javascript:">
			<div class="row">
				<input type="hidden" id="Id" name="Id">

				<div class="cell-6">
					<p>Nomor Voucher</p>
					<input type="text" data-role="input" class="" id="no_voucher" name="no_voucher" data-validate="required">
					<span class="invalid_feedback">
						Tidak Boleh Kosong !!!
					</span>
				</div>

				<div class="cell-6">
					<p>Sumber</p>
					<input type="text" data-role="input" class="" id="sumber" name="sumber" data-validate="required">
					<span class="invalid_feedback">
						Tidak Boleh Kosong !!!
					</span>
				</div>

				<div class="cell-6">
					<div class="row">
						<div class="cell-3">
							<p>Jenis Nominal</p>
							<select id="jenis_nominal" name="jenis_nominal" data-role="select" data-validate="required">
								<option value="">Pilih Jenis....</option>
								<option value="value">Value</option>
								<option value="percentage">Percentage</option>
							</select>
							<span class="invalid_feedback">
								Tidak Boleh Kosong !!!
							</span>
						</div>
						<div class="cell-9">
							<p>Nominal Voucher</p>
							<input type="text" class="" onkeypress="return onlyNumberKey(event)" id="nominal" name="nominal" data-validate="required">
							<span class="invalid_feedback">
								Tidak Boleh Kosong !!!
							</span>
						</div>
					</div>
				</div>
				<div class="cell-6">
					<div class="row">
						<div class="cell-12">
							<p>Status</p>
							<select name="Status" id="Status" data-role="select" data-validate="required">
								<option value="1">Aktif</option>
								<option value="0">Non Aktif</option>
							</select>
							<span class="invalid_feedback">
								Tidak Boleh Kosong !!!
							</span>
						</div>
					</div>
				</div>
				<div class="cell-6">
					<div class="row">
						<div class="cell-6">
							<p>Tanggal Mulai Berlaku</p>
							<input type="text" data-role="datepicker" name="tgl_berlaku" id="tgl_berlaku" data-max-date="<?= date('yy-m-d') ?>" required>
						</div>
						<div class="cell-6">
							<p>Waktu</p>
							<input type="text" data-role="timepicker" name="waktu_berlaku" id="waktu_berlaku">
						</div>
					</div>
				</div>
				<div class="cell-6">
					<div class="row">
						<div class="cell-6">
							<p>Tanggal Expired</p>
							<input type="text" data-role="datepicker" name="tgl_expired" id="tgl_expired" data-max-date="<?= date('yy-m-d') ?>" required>
						</div>
						<div class="cell-6">
							<p>Waktu</p>
							<input type="text" data-role="timepicker" name="waktu_expired" id="waktu_expired">
						</div>
					</div>
				</div>
				<div id="jenis-voucher-wrap" class="cell-6 ">
					<!-- <p>Jenis Voucher</p>
					<select name="jenis_voucher" id="jenis-voucher" data-role="select" data-validate="required">
						<option value="publik" selected>Publik</option>
						<option value="khusus">Khusus</option>
					</select> -->
				</div>
				<div class="cell-6 d-flex flex-column flex-justify-center">
					<div class="d-flex flex-row items-align-center mt-1">
						<span class="mr-5">Single Use?</span> <label class="m-0" for="option-ya">Ya</label><input type="radio" name="is_single_use" id="option-ya" value="1" checked> <label class="m-0" for="option-ya">Tidak</label><input type="radio" name="is_single_use" id="option-tidak" value="0">
					</div>
				</div>
				<div class="cell-6 d-flex flex-column flex-justify-center">
					<div class="d-flex flex-row items-align-center mt-1 mr-2">
						<span class="mr-5">Can Combine With Disc Store?</span>
						<label class="m-0" for="option-ya">Ya</label>
						<input type="radio" name="can_combine_with_disc_store" id="option-disc-combine-ya" value="1">
						<label class="m-0" for="option-ya">Tidak</label>
						<input type="radio" name="can_combine_with_disc_store" id="option-disc-combine-tidak" value="0" checked>
					</div>
				</div>

				<!-- <div class="row">
                    <div class="cell">
                        <p>Tanggal Berlaku</p>
                        <input type="date" data-role="input" id="tgl_berlaku" name="tgl_berlaku" >
                    </div>
                </div>
				<div class="row">
                    <div class="cell">
                        <p>Tanggal Expired</p>
                        <input type="date" data-role="input" id="tgl_expired" name="tgl_expired" >
                    </div>
                </div> -->


			</div>
		</form>
	</div>
	<div class="actions">
		<button class="ui button modal-close" type="button">Cancel</button>
		<button type="submit" class="ui button btn-simpan-1" form="form-1">Generate Voucher</button>
		<button class="ui button btn-save-download-kupon">Generate Vocher and Voucher Card</button>
	</div>
</div>
<!-- Akhir Modal -->

<!-- Modal -->
<div class="ui modal" id="modal-2">
	<i class="close icon"></i>
	<div class="header">
		Detail Paket / Promo
	</div>
	<div class="content">
		<form id="form-2" method="POST" data-role="validator" action="javascript:">
			<div class="row">
				<input type="hidden" id="Id_Parrent" name="Id_Parrent">
				<input type="hidden" id="Id_2" name="Id_2">

				<div class="cell-6">
					<p>Kode Produk</p>
					<input type="text" data-role="input" class="" id="Kode_Produk" name="Kode_Produk" data-validate="required" data-custom-buttons="btnCari">
					<span class="invalid_feedback">
						Tidak Boleh Kosong !!!
					</span>
				</div>
			</div>
			<div class="row">
				<div class="cell-6">
					<p>Nama Produk</p>
					<input type="text" data-role="input" class="" id="Nama_Produk" name="Nama_Produk" readonly>
				</div>

				<div class="cell-6">
					<p>Qty</p>
					<input type="number" class="" id="Qty_2" name="Qty_2" value="1">
				</div>
			</div>
		</form>
	</div>
	<div class="actions">
		<button class="ui button modal-close" type="button">Cancel</button>
		<button type="submit" class="ui button btn-simpan-2 primary" form="form-2">Save</button>
	</div>
</div>
<!-- Akhir Modal -->

<!-- Dialog -->
<div class="dialog" data-role="dialog" data-width="800" data-default-action="false" data-close-button="true">
	<div class="dialog-title">Data Produk</div>
	<div class="dialog-content">
		<table class="table table-border cell-border row-hover responsive " id="table-3">
			<thead>
				<tr>
					<th>No</th>
					<th class="center" style="min-width: 150px;">Kode Produk</th>
					<th>Nama Produk</th>
					<th>Ready Stok</th>
					<th>Aksi</th>
				</tr>
			</thead>

			<tbody id="body-table-3">
				<!-- add some item table -->
				<?php $No = 1; ?>
				<?php foreach ($Produk as $key) : ?>
					<tr>
						<td><?= $No++ ?></td>
						<td class="center" style="min-width: 150px;"><?= $key['Kd_Produk'] ?></td>
						<td><?= $key['Nama'] ?></td>
						<td>Ready Stok</td>
						<td><a href="#" class="button primary pilih-produk" dataID="<?= $key['Kd_Produk'] ?>" dataNama="<?= $key['Nama'] ?>">Pilih</a></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</div>
<!-- Akhir Dialog -->
