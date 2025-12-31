<div class="body-wrapper">
    <div class="body-header">
        <h3>Laporan Retur</h3>
        <hr>
    </div>

    <div class="article p-3">
        <!-- Add something -->
        <div class="row">
            <div class="cell-md-3 cell-sm-4">
                <img class="w-100" src="<?= base_url('file/app/icon-laporan.png') ?>" alt="">
            </div>
            <div class="cell-md-9 cell-sm-8">
                <form action="<?= base_url('Lap_Retur/Laporan') ?>" method="POST" data-role="validator" id="form-cetak" target="_blank">
                    <div class="row Trans">
                        <div class="cell-6">
                            <p>Jenis Retur</p>
                            <select name="Jenis" id="Jenis">
                                <option value="1">Penerimaan</option>
                                <option value="2">Transaksi</option>
                            </select>
                        </div>
						<?php if($id_gerai == '') { ?>
							<div class="cell-6">
								<p>Pilih Gerai</p>
										<select data-role="select" name="gerai" id="gerai">
										<!-- <option value="">Pilih Warehouse</option> -->
										<?php foreach ($gerai as $key) : ?>
											<option value="<?= $key['id_gerai'] ?>"><?= $key['nama_gerai'] ?></option>
										<?php endforeach; ?>
									</select>
								</div>
						<?php } ?>
                    </div>
                    <div class="row">
                        <div class="cell-6">
                            <p>Dari</p>
                            <input type="text" data-role="calendarpicker" data-input-format="%y-%m-%d" id="Tgl_Start" name="Tgl_Start" data-validate="required" data-clear-button="false">
                            <span class="invalid_feedback" id="invalid-kode">
                                Tidak Boleh Kosong !!!
                            </span>
                        </div>
                        <div class="cell-6">
                            <p>Sampai</p>
                            <input type="text" data-role="calendarpicker" data-input-format="%y-%m-%d" id="Tgl_End" name="Tgl_End" data-validate="required" data-clear-button="false">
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
