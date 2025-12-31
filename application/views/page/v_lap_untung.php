<div class="body-wrapper">
    <div class="body-header">
        <h3>Laporan Rugi Laba</h3>
        <hr>
    </div>

    <div class="article p-3">
        <!-- Add something -->
        <div class="row">
            <div class="cell-md-3 cell-sm-4">
                <img class="w-100" src="<?= base_url('file/app/icon-laporan.png') ?>" alt="">
            </div>
            <div class="cell-md-9 cell-sm-8">
                <form action="<?= base_url('Lap_Untung/Laporan') ?>" method="POST" data-role="validator" id="form-cetak" target="_blank">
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
                </form>

                <div class="actions">
                    <button type="submit" class="ui button btn-cetak primary" form="form-cetak">Print</button>
                </div>
            </div>
        </div>
    </div>
</div>
