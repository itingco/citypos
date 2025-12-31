<div class="body-wrapper active">
    <div class="body-header">
        <h3>Data Transaksi</h3>
        <hr>
    </div>

    <div class="article p-3">
        <!-- Add something -->
        <ul class="app-bar-present pos-absolute tab-tab" data-role="materialtabs">
            <li id="open-1" class="active"><a href="#tab-1">Transaksi</a></li>
            <li id="detail" class="disabled"><a href="#tab-2">Rincian Transaksi</a></li>
        </ul>
        <div style="margin-top: 70px">
            <div id="tab-1" class="">
                <div class="">
                    <?php
                    $Aksi = explode(',', $Menu[0]['Kd_Aksi']);
                    $Add = (in_array(1, $Aksi)) ? '' : 'd-none';
                    $Edit = (in_array(2, $Aksi)) ? '' : 'd-none';
                    $Del = (in_array(3, $Aksi)) ? '' : 'd-none';
                    ?>

                    <!-- <button class="button primary btn-Tambah-1 <?= $Add ?>"><i class="mif-plus"></i></button>
                    <button class="button info outline btn-Edit-1 <?= $Edit ?>" disabled><i class="mif-pencil"></i></button>
                    <button class="button alert outline btn-Hapus-1 <?= $Del ?>" disabled><i class="mif-bin"></i></button> -->
                </div>
                <form id="export" method="POST" action="<?= base_url('Data_Transaksi/ExportExcel') ?>" target="_blank">
                    <div class="row">
                        <div class="cell-5">
                            <p>Dari</p>
                            <input type="text" data-role="calendarpicker" data-input-format="%y-%m-%d" id="Tgl_Start" name="Tgl_Start" value="<?= date('Y-m-d') ?>" data-validate="required" data-clear-button="false">
                            <span class="invalid_feedback" id="invalid-kode">
                                Tidak Boleh Kosong !!!
                            </span>
                        </div>
                        <div class="cell-5">
                            <p>Sampai</p>
                            <input type="text" data-role="calendarpicker" data-input-format="%y-%m-%d" id="Tgl_End" name="Tgl_End" value="<?= date('Y-m-d') ?>" data-validate="required" data-clear-button="false">
                            <span class="invalid_feedback" id="invalid-kode">
                                Tidak Boleh Kosong !!!
                            </span>
                        </div>
                        <div class="cell-2">
                            <div class="d-inline-block">
                                <p>Filter</p>
                                <a class="button primary btn-filter"><i class="mif-filter"></i></a>
                            </div>
                            <div class="d-none">
                                <p>Export To Excel</p>
                                <button type="submit" class="button secondary btn-export" form="export"><i class="mif-import-export"></i></button>
                            </div>
                        </div>
                    </div>
                </form>

                <div class="row">
                    <div class="cell-5">
                        <select name="Status" id="Status">
                            <option value="1">Valid</option>
                            <option value="0">Draft</option>
                            <option value="2">Batal</option>
                        </select>
                    </div>
                </div>

                <table class="table table-border cell-border row-hover responsive-max" id="table-1">
                    <thead>
                        <tr class="tabel">
                            <th class="center" style="min-width: 150px;">Tanggal Transaksi</th>
			    			<th class="center" style="min-width: 150px;">Invoice Type</th>
                            <th class="center" style="min-width: 150px;">No Transaksi</th>
                            <!-- <th>Status</th> -->
                            <th>Customer Ascend</th>
                            <!-- <th>Pembayaran</th> -->
                            <!-- <th>Kode Bank</th> -->
                            <!-- <th>No Urut</th> -->
                            <th>Kode Produk</th>
                            <!-- <th>Barcode</th> -->
                            <!-- <th>Nama Produk</th> -->
                            <th>Qty</th>
                            <th>Satuan</th>
                            <th>Harga Satuan</th>
                            <th>Diskon (%)</th>
                            <!-- <th>Diskon</th> -->
                            <th>Jumlah Harga</th>
                            <th>Salesman</th>
                            <th>Warehouse</th>
                            <th>Keterangan</th>
                            <th>Is Return</th>
							<th>No.FP</th>
							<th>Total Tax</th>
							<th>Disc Faktur</th>
							<th>Price Level</th>
                        </tr>
                    </thead>

                    <tbody id="body-table-1">
                        <!-- add some item table -->
                    </tbody>
                </table>
            </div>
            <div id="tab-2" class="">
                <div class="">
                    <!-- <button class="button primary btn-Tambah-2 <?= $Add ?>"><i class="mif-plus"></i></button>
                    <button class="button info outline btn-Edit-2 <?= $Edit ?>" disabled><i class="mif-pencil"></i></button>
                    <button class="button alert outline btn-Hapus-2 <?= $Del ?>" disabled><i class="mif-bin"></i></button> -->
                </div>
                <table class="table table-border cell-border row-hover responsive " id="table-2">
                    <thead>
                        <tr class="tabel">
                            <th>No</th>
                            <th class="center">Jenis</th>
                            <th>Kode Produk</th>
                            <th>Nama Produk</th>
                            <th>Qty</th>
                            <th>Satuan</th>
                            <th>Harga</th>
                        </tr>
                    </thead>

                    <tbody id="body-table-2">
                        <!-- add some item table -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
