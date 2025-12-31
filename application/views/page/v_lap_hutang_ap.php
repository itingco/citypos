<div class="body-wrapper">
    <div class="body-header">
        <h3>Laporan Hutang AP</h3>
        <hr>
    </div>

    <div class="article p-3">
        <!-- Add something -->
        <div class="row">
            <div class="cell-md-3 cell-sm-4">
                <img class="w-100" src="<?= base_url('file/app/icon-laporan.png') ?>" alt="">
            </div>
            <div class="cell-md-9 cell-sm-8">
                <form action="<?= base_url('Lap_Hutang_Ap/Laporan') ?>" method="POST" data-role="validator" id="form-cetak" target="_blank">
                    <!-- <div class="row">
                        <div class="cell-6">
                            <p>Status Piutang</p>
                            <select data-role="select" name="Status" id="Status">
                                <option value="">Semua</option>
                                <option value="1">Lunas</option>
                                <option value="2">Belum Lunas</option>
                            </select>
                        </div>
                    </div> -->
                </form>

                <div class="actions">
                    <button type="submit" class="ui button btn-cetak primary" form="form-cetak">Print</button>
                </div>
            </div>
        </div>
    </div>
</div>