<div class="body-wrapper">
    <div class="body-header">
        <h3>Assembly Produk</h3>
        <hr>
    </div>

    <div class="article p-3">
        <!-- Add something -->

        <ul class="app-bar-present pos-absolute tab-tab" data-role="materialtabs">
            <li id="open-1" class="active"><a href="#tab-1">List Assembly</a></li>
            <li id="detail" class="disabled"><a href="#tab-2">Rincian Assembly</a></li>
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

                    <button class="button primary btn-Tambah-1 <?= $Add ?>"><i class="mif-plus"></i></button>
                    <button class="button info outline btn-Edit-1 <?= $Edit ?>" disabled><i class="mif-pencil"></i></button>
                    <button class="button alert outline btn-Hapus-1 <?= $Del ?>" disabled><i class="mif-bin"></i></button>
                </div>
                <table class="table table-border cell-border row-hover responsive " id="table-1">
                    <thead>
                        <tr class="tabel">
                            <th></th>
                            <th class="center" style="min-width: 150px;">Kode Produk</th>
                            <th>Nama Produk</th>
                            <th>Tanggal</th>
                            <th>Qty</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="body-table-1">
                        <!-- add some item table -->
                    </tbody>
                </table>
            </div>
            <div id="tab-2" class="">
                <div class="">
                    <button class="button primary btn-Tambah-2 <?= $Add ?>"><i class="mif-plus"></i></button>
                    <button class="button info outline btn-Edit-2 <?= $Edit ?>" disabled><i class="mif-pencil"></i></button>
                    <button class="button alert outline btn-Hapus-2 <?= $Del ?>" disabled><i class="mif-bin"></i></button>
                </div>
                <div class="row">
                    <div class="cell-sm-3">
                        <div class="pt-2 pb-2 d-no border bd-cyan">Kode Produk: <span class="" id="Display_Kd"></span></div>
                    </div>
                </div>
                <table class="table table-border cell-border row-hover responsive" id="table-2">
                    <thead>
                        <tr class="tabel">
                            <th></th>
                            <th>No</th>
                            <th class="center" style="min-width: 150px;">Kode Produk</th>
                            <th>Nama Produk</th>
                            <th>Qty</th>
                            <th>Keterangan</th>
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

<!-- Modal -->
<div class="ui modal large" id="modal-1">
    <i class="close icon"></i>
    <div class="header">
        Data Purchase Order
    </div>
    <div class="content">
        <form id="form-1" method="POST" data-role="validator">
            <div class="row">
                <input type="hidden" id="Id" name="Id">

                <div class="cell-6">
                    <p>Kode Produk</p>
                    <input type="text" data-role="input" class="" id="Kd_Produk" name="Kd_Produk" data-validate="required" data-custom-buttons="btnCari">
                    <span class="invalid_feedback" id="invalid-kode">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>Nama Produk</p>
                    <input type="text" data-role="input" class="" id="Nama_Produk" name="Nama_Produk" readonly>
                </div>

                <div class="cell-6">
                    <p>Tanggal</p>
                    <input type="text" id="Tanggal" name="Tanggal" value="<?= date('yy-m-d') ?>" readonly>
                </div>

                <div class="cell-6">
                    <p>Qty</p>
                    <input type="number" id="Qty_Produk" name="Qty_Produk" value="0">
                </div>

                <div class="cell-6">
                    <p>Keterangan</p>
                    <textarea name="Keterangan" id="Keterangan" rows="3"></textarea>
                </div>

                <div class="cell-6">
                    <p>Status</p>
                    <select data-role="select" name="Status" id="Status">
                        <option value="1">Assembly</option>
                        <!-- <option value="2">Un Assembly</option> -->
                        <!-- <option value="0">Batal</option> -->
                    </select>
                </div>

            </div>
        </form>
    </div>
    <div class="actions">
        <button class="ui button modal-close" type="button">Cancel</button>
        <button type="submit" class="ui button btn-simpan-1 mif-floppy-disk bg-lightOrange bg-white-hover bd-lightOrange-hover" form="form-1"> Save</button>
    </div>
</div>
<!-- Akhir Modal -->

<!-- Modal -->
<div class="ui modal" id="modal-2">
    <i class="close icon"></i>
    <div class="header">
        Data Rincian Assembly
    </div>
    <div class="content">
        <form id="form-2" method="POST" data-role="validator" action="javascript:">
            <div class="row">
                <input type="hidden" id="Id_Assembly" name="Id_Assembly">
                <input type="hidden" id="Id_2" name="Id_2">
                <div class="cell-6">
                    <p>Kode Sparepart</p>
                    <input type="text" data-role="input" class="" id="Kd_Sparepart" name="Kd_Sparepart" data-validate="required" data-custom-buttons="btnCariSp">
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>
            </div>
            <div class="row">
                <div class="cell-6">
                    <p>Nama Produk</p>
                    <input type="text" data-role="input" class="" id="Nama_Produk_Sp" name="Nama_Produk_Sp" readonly>
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>Qty Sparepart</p>
                    <input type="number" class="" id="Qty_Sp" name="Qty_Sp" value="" data-validate="required">
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>Keterangan</p>
                    <textarea name="Catatan" id="Catatan" rows="3" data-role="textarea"></textarea>
                </div>

                <div class="cell-6">
                    <p>Status</p>
                    <select data-role="select" name="Status_Sp" id="Status_Sp">
                        <option value="1">Masih Di Pakai</option>
                        <option value="2">Sudah Dikembalikan</option>
                    </select>
                </div>
            </div>
        </form>
    </div>
    <div class="actions">
        <button class="ui button modal-close-2" type="button">Cancel</button>
        <button type="submit" class="ui button btn-simpan-2 primary" form="form-2">Save</button>
    </div>
</div>
<!-- Akhir Modal -->

<!-- Dialog -->
<div class="dialog" id="dial-1" data-role="dialog" data-width="800" data-default-action="false" data-height="100%" data-close-button="true">
    <div class="dialog-title">Data Produk</div>
    <div class="dialog-content">
        <table class="table table-border cell-border row-hover responsive " id="table-3">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Produk</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Satuan</th>
                    <th>Merek</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody id="body-table-3">

            </tbody>
        </table>
    </div>
</div>
<!-- Akhir Dialog -->

<!-- Dialog -->
<div class="dialog" id="dial-2" data-role="dialog" data-width="800" data-default-action="false" data-height="100%" data-close-button="true">
    <div class="dialog-title">Data Produk</div>
    <div class="dialog-content">
        <table class="table table-border cell-border row-hover responsive " id="table-4">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Produk</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Satuan</th>
                    <th>Merek</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody id="body-table-4">

            </tbody>
        </table>
    </div>
</div>
<!-- Akhir Dialog -->