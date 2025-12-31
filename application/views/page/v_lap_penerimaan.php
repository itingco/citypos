<div class="body-wrapper">
    <div class="body-header">
        <h3>Laporan Penerimaan</h3>
        <hr>
    </div>

    <div class="article p-3">
        <!-- Add something -->
        <div class="row">
            <div class="cell-md-3 cell-sm-4">
                <img class="w-100" src="<?= base_url('file/app/icon-laporan.png') ?>" alt="">
            </div>
            <div class="cell-md-9 cell-sm-8">
                <form action="<?= base_url('Lap_Penerimaan/Laporan') ?>" method="POST" data-role="validator" id="form-cetak" target="_blank">
                    <div class="row Trans">
                        <div class="cell-6">
                            <p>No Penerimaan</p>
                            <input type="text" data-role="input" class="" id="No_Terima" name="No_Terima" data-validate="required" data-clear-button="false" data-custom-buttons="btnCari">
                            <span class="invalid_feedback" id="invalid-kode">
                                Tidak Boleh Kosong !!!
                            </span>
                        </div>
                    </div>
                </form>

                <div class="actions">
                    <button type="submit" class="ui button btn-cetak primary" form="form-cetak">Print</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="ui modal large" id="modal-1">
    <i class="closed icon"></i>
    <div class="header">
        Data Penerimaan
    </div>
    <div class="content">
        <table class="table table-border cell-border row-hover responsive" id="table-1">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>No Penerimaan</th>
					<th>Warehouse</th>
                    <th>Tanggal Penerimaan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $No = 1; ?>
                <?php foreach ($Penerimaan as $key) : ?>
                    <tr>
                        <td><?= $No++ ?></td>
                        <td><?= $key['No_Terima'] ?></td>
						<td><?= $key['nama_warehouse'] ?></td>
                        <td><?= $key['Tgl_Terima'] ?></td>
                        <td><button class="button outline info Pilih-No" dataNo="<?= $key['No_Terima'] ?>">Pilih</button></td>
                    </tr>
                <?php endforeach; ?></tbody>
        </table>
    </div>
    <!-- <div class="actions">
        <button class="ui button modal-close" type="cancel">Cancel</button>
        <button type="submit" class="ui button btn-simpan-1 primary" form="form-1">Save</button>
    </div> -->
</div>
<!-- Akhir Modal -->
