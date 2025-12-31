<div class="body-wrapper">
    <div class="body-header">
        <h3>Laporan Stok</h3>
        <hr>
    </div>

    <div class="article p-3">
        <!-- Add something -->
        <div class="row">
            <div class="cell-md-3 cell-sm-4">
                <img class="w-100" src="<?= base_url('file/app/icon-laporan.png') ?>" alt="">
            </div>
            <div class="cell-md-9 cell-sm-8">
                <form action="<?= base_url('Lap_Stok/Laporan') ?>" method="POST" data-role="validator" id="form-cetak" target="_blank">
                    <div class="row">
                        <div class="cell-6">
                            <p>Tanggal</p>
                            <input type="text" data-role="calendarpicker" class="" id="Tgl_Start" name="Tgl_Start" data-validate="required" data-clear-button="false">
                            <span class="invalid_feedback">
                                Tidak Boleh Kosong !!!
                            </span>
                        </div>
                        <div class="cell-6">
                            <p>s/d Tanggal</p>
                            <input type="text" data-role="calendarpicker" class="" id="Tgl_End" name="Tgl_End" data-validate="required" data-clear-button="false">
                            <span class="invalid_feedback">
                                Tidak Boleh Kosong !!!
                            </span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="cell-6">
                            <p>Kategori Produk</p>
                            <select data-role="select" name="Kd_Kategori" id="Kd_Kategori">
                                <option value="">Semua</option>
                                <?php foreach ($Kategori as $key) : ?>
                                    <option value="<?= $key['Kd_Kategori'] ?>"><?= $key['Keterangan'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
						<div class="cell-6">
                            <p>Warehouse</p>
                            <select data-role="select" name="warehouse" id="warehouse">
                                <!-- <option value="">Pilih Warehouse</option> -->
                                <?php foreach ($warehouse as $key) : ?>
                                    <option value="<?= $key['id'] ?>"><?= $key['nama_warehouse'] ?></option>
                                <?php endforeach; ?>
                            </select>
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
