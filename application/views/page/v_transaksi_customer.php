<div class="body-wrapper">
	<div class="body-header">
		<h3>Customer</h3>
		<hr>
	</div>

	<div class="article p-3">
		<input id="customer-id" type="text" value="<?= $customer_id ?>" style="display: none;">
		<table class="table table-border cell-border row-hover row-click responsive" id="table-1">
			<thead>
				<tr class="tabel">
					<th></th>
					<th class="center" style="min-width: 180px">No Transaksi</th>
					<th>Tanggal Transaksi</th>
					<th>Jumlah</th>
				</tr>
			</thead>

			<tbody id="body-table-1">
				<!-- <?php foreach ($transaksi as $key => $el) { ?>
					<tr class="row-table">
						<td><?= $key ?></td>
						<td><?= $el['No_Transaksi'] ?></td>
						<td><?= $el['Tgl_Transaksi'] ?></td>
						<td><?= $el['total_belanja'] ?></td>
					</tr>
				<?php } ?> -->
			</tbody>
		</table>
	</div>
</div>
