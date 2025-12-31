<div class="body-wrapper">
    <div class="body-header">
        <h3>Purchase Order (PO)</h3>
        <hr>
    </div>

    <div class="article p-3">
        <!-- Add something -->

        <ul class="app-bar-present pos-absolute tab-tab" data-role="materialtabs">
            <li id="open-1" class="active"><a href="#tab-1">List PO</a></li>
            <li id="detail" class="disabled"><a href="#tab-2">Rincian PO</a></li>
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

                <form id="form-cetak" action="<?= base_url('Purchase/PrintKartu') ?>" method="POST" target="_blank">
                    <input type="hidden" name="D_No" id="D_No">
                </form>

                <table class="table table-border cell-border row-hover responsive " id="table-1">
                    <thead>
                        <tr class="tabel">
                            <th></th>
                            <th class="center" style="min-width: 150px;">No PO</th>
                            <th>Tanggal PO</th>
                            <th>Diminta Oleh</th>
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
                        <div class="pt-2 pb-2 d-no border bd-cyan">No PO : <span class="" id="Display_Po"></span></div>
                    </div>
                </div>
                <table class="table table-border cell-border row-hover responsive " id="table-2">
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
                    <p>No Retur</p>
                    <input type="text" data-role="input" class="" id="No_Po" name="No_Po" data-validate="required">
                    <span class="invalid_feedback" id="invalid-kode">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>Diminta Oleh</p>
                    <select name="Id_Karyawan" id="Id_Karyawan" data-role="select">
                        <option value="">Pilih Karyawan</option>
                        <?php foreach ($Karyawan as $Val) : ?>
                            <option value="<?= $Val['Id_Karyawan'] ?>"><?= $Val['Nama_Karyawan'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="cell-6">
                    <p>Tanggal</p>
                    <input type="text" id="Tanggal" name="Tanggal" value="<?= date('yy-m-d') ?>" readonly>
                </div>
            </div>
        </form>
    </div>
    <div class="actions">
        <button class="ui button modal-close" type="button">Cancel</button>
        <button type="submit" class="ui button btn-simpan-1" form="form-1">Save</button>
    </div>
</div>
<!-- Akhir Modal -->

<!-- Modal -->
<div class="ui modal" id="modal-2">
    <i class="close icon"></i>
    <div class="header">
        Data Rincian Retur
    </div>
    <div class="content">
        <form id="form-2" method="POST" data-role="validator" action="javascript:">
            <div class="row">
                <input type="hidden" id="Id_Po" name="Id_Po">
                <input type="hidden" id="Id_2" name="Id_2">
                <div class="cell-6">
                    <p>Kode Produk</p>
                    <input type="text" data-role="input" class="" id="Kd_Produk" name="Kd_Produk" data-validate="required" data-custom-buttons="btnCari">
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>
            </div>
            <div class="row">
                <div class="cell-6">
                    <p>Nama Produk</p>
                    <input type="text" data-role="input" class="" id="Nama_Produk" name="Nama_Produk" readonly>
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>Qty PO</p>
                    <input type="number" class="" id="Qty" name="Qty" value="" data-validate="required">
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>Keterangan</p>
                    <textarea name="Catatan" id="Catatan" rows="3" data-role="textarea"></textarea>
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
<div class="dialog" data-role="dialog" data-width="800" data-default-action="false" data-height="100%" data-close-button="true">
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