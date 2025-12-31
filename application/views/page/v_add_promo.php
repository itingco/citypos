<div class="body-wrapper">
	<div class="body-header">
		<h3>Buat Promo</h3>
		<hr>
	</div>
	<div class="diskons_item_list_container">
		<div class="row diskon_detail_wrapper">
			<div class="cell-7"></div>
			<div id="diskons-item-detail" class="cell-5 hidden diskons_item_list_wrapper">
				<h5>Detail Diskon</h5>
				<div class="" id="diskons-item-list"></div>
			</div>
		</div>
	</div>

	<div class="article p-3">
		<div style="margin-top: 40px">
			<div class="px-5">
				<div class="row">
					<div class="cell-7">
						<form id="promo-form" method="POST" data-role="validator" action="javascript:">
							<div class="row">
								<div class="cell-2">
									<label for="">Jenis Promo</label>
								</div>
								<div class="hidden">
									<input type="text" id="promo-id" name="promo_id">
								</div>
								<div class="cell-5">
									<select id="jenis-promo" name="jenis_promo" data-validate="required" data-role="select">
										<option value="min_qty_item">Min. Kuantiti per Item</option>
										<option value="Total Belanja" disabled>Total Belanja</option>
										<option value="qty_invoice" disabled>Kuantiti per Invoice</option>
									</select>
								</div>
							</div>
							<div class="row">
								<div class="cell-2 d-flex flex-align-end">
									<label for="">Periode</label>
								</div>
								<div class="cell-3">
									<p>Dari</p>
									<input type="text" id="periode-from" name="periode_from" data-role="calendarpicker" data-validate="required">
								</div>
								<div class="cell-3">
									<p>Sampai</p>
									<input type="text" id="periode-to" name="periode_to" data-role="calendarpicker">
								</div>
							</div>
							<div class="row">
								<div class="cell-2">
									<label for="">Keterangan</label>
								</div>
								<div class="cell-6">
									<textarea name="keterangan_promo" id="keterangan_promo" cols="30" rows="10"></textarea>
								</div>
							</div>
							<div class="row">
								<div class="cell-7">
								</div>
								<div class="cell-2">
									<button id="submit-button" type="submit" class="button primary" form="promo-form">Submit <span id="btn-icon-submit"></span></button>
								</div>
							</div>
						</form>
						<div id="item-list-container" class="item_list_container hidden">
							<div class="row">
								<div class="cell-12">
									<h3>Item List</h3>
									<div id="item-list" class="product_container px-2">

									</div>
								</div>
								<div class="cell-4 mt-3">

								</div>
							</div>
							<button id="add-item" class="button primary">Add Item</button>
							<button id="import-data" class="button success">Import Data</button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<div id="product-1" class="dialog h-100" data-role="dialog" data-width="800" data-default-action="false" data-close-button="true">
	<div class="dialog-title">Data Produk</div>
	<div class="dialog-content">
		<table class="table table-border cell-border row-hover responsive" id="produk-list-option-table">
			<thead>
				<tr>
					<th>No</th>
					<th class="center" style="min-width: 150px;">Kode Produk</th>
					<th>Nama Produk</th>
					<th>Ready Stok</th>
					<th>Aksi</th>
				</tr>
			</thead>

			<tbody id="body-table-2">
				<!-- add some item table -->
				<?php $No = 1; ?>
				<?php foreach ($Produk as $index => $key) : ?>
					<tr>
						<td><?= $No++ ?></td>
						<td class="center" style="min-width: 150px;"><?= $key['Kd_Produk'] ?></td>
						<td><?= $key['Nama'] ?></td>
						<td>Ready Stok</td>
						<td><a id="choose-item-<?= $index ?>" href="#" class="button primary pilih-produk" dataID="<?= $key['Kd_Produk'] ?>" dataNama="<?= $key['Nama'] ?>" onclick="doChooseItem(<?= $index ?>)">Pilih</a></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</div>

<div id="product-2" class="dialog h-100" data-role="dialog" data-width="800" data-default-action="false" data-close-button="true">
	<div class="dialog-title">Data Produk</div>
	<div class="dialog-content">
		<table class="table table-border cell-border row-hover responsive" id="produk-list-option-table2">
			<thead>
				<tr>
					<th>No</th>
					<th class="center" style="min-width: 150px;">Kode Produk</th>
					<th>Nama Produk</th>
					<th>Ready Stok</th>
					<th>Aksi</th>
				</tr>
			</thead>

			<tbody id="body-table-2">
				<!-- add some item table -->
				<?php $No = 1; ?>
				<?php foreach ($Produk as $index => $key) : ?>
					<tr>
						<td><?= $No++ ?></td>
						<td class="center" style="min-width: 150px;"><?= $key['Kd_Produk'] ?></td>
						<td><?= $key['Nama'] ?></td>
						<td>Ready Stok</td>
						<td><a id="choose-item2-<?= $index ?>" href="#" class="button primary pilih-produk" dataID="<?= $key['Kd_Produk'] ?>" dataNama="<?= $key['Nama'] ?>" onclick="doChooseItem2(<?= $index ?>)">Pilih</a></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</div>

<div id="modal-import" class="dialog" data-role="dialog" data-width="800" data-default-action="false" data-close-button="true">
	<div class="dialog-title">Import Data Promo</div>
	<div class="dialog-content">
		<div class="row">
			<!-- <input type="hidden" id="Id_Pene" name="Id_Pene"> -->
			<div class="cell-12">
				<p>Upload File</p>
				<input type="file" data-role="file" class="" id="file_rinc" name="file_rinc" data-validate="required">
				<small>Type File Excel</small>
			</div>
		</div>
		<div>
			<button id="import-button" class="button primary">Import</button>
		</div>
	</div>
</div>

<style>
	#detail_product_table_body td {
		text-align: center;
	}

	.diskons_item_list_container {
		position: sticky;
		top: 50px;
		right: 10px;
		z-index: 5;
	}

	.diskons_item_list_wrapper {
		/* background-color: lightgrey; */
		border-width: 1px;
		border-style: solid;
		border-color: #d2c8c8;
		box-shadow: 8px 8px 20px 0px #e5e5e5;
		margin-left: 95px;
		padding: 0 20px 20px;
		border-radius: 10px;
		position: absolute;
		top: 60px;
		right: 24px;
		background-color: white;
	}

	.hidden {
		display: none;
	}

	.diskon_detail_wrapper {
		position: relative;
	}

	#promo-form {
		padding: 20px;
		border-width: 1px;
		border-style: solid;
		border-color: #d2c8c8;
		border-radius: 10px;
	}

	.item_list_container {
		margin-top: 15px;
		padding: 20px;
		border-width: 1px;
		border-style: solid;
		border-color: #d2c8c8;
		border-radius: 10px;
		background-color: #efefef;
	}

	.product_wrapper {
		position: relative;
		border-width: 1px;
		border-style: solid;
		border-color: #d2c8c8;
		border-radius: 10px;
		padding: 20px;
		background-color: white;
		box-shadow: 8px 8px #efefef;
	}

	#close-container {
		position: absolute;
		top: 5px;
		right: 5px;
	}

	#close-container a {
		padding: 5px;
	}

	#close-container a:hover span {
		color: red;
	}
</style>
