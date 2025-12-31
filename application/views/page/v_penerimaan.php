<div class="body-wrapper">
    <div class="body-header">
        <h3>Data Penerimaan</h3>
        <hr>
    </div>

    <div class="article p-3">
        <!-- Add something -->

        <ul class="app-bar-present pos-absolute tab-tab" data-role="materialtabs">
            <li id="open-1" class="active"><a href="#tab-1">Penerimaan</a></li>
            <li id="detail" class="disabled"><a href="#tab-2">Detail Penerimaan</a></li>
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
                            <th class="center" style="min-width: 150px;">No Terima</th>
                            <th>Tanggal Terima</th>
                            <th>Dari Supplier</th>
                            <th>Keterangan</th>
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
                    <button class="button info outline btn-Import-Rinc">Import Rincian</button>
                </div>
                <table class="table table-border cell-border row-hover responsive " id="table-2">
                    <thead>
                        <tr class="tabel">
                            <th></th>
                            <th>No</th>
                            <th class="center" style="width: 80px;">Barcode</th>
                            <th>Kode Produk</th>
                            <th>Nama Produk</th>
                            <th>Qty</th>
                            <th>Harga</th>
                            <th>Discount</th>
                            <th>Jumlah</th>
                            <th>Catatan</th>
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
        Data Penerimaan
    </div>
    <div class="content">
        <form id="form-1" method="POST" data-role="validator" action="javascript:">
            <div class="row">
                <input type="hidden" id="Id" name="Id">

                <div class="cell-6">
                    <p>No Terima</p>
                    <input type="text" data-role="input" class="" id="No_Terima" name="No_Terima" data-validate="required">
                    <span class="invalid_feedback" id="invalid-kode">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>Tanggal Terima</p>
                    <input type="text" data-role="calendarpicker" data-input-format="%y-%m-%d" data-clear-button="true" data-max-date="<?= date('Y-m-d') ?>" id="Tgl_Terima" name="Tgl_Terima">
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-3">
                    <p>Dari Supplier</p>
                    <select name="Id_Supplier" id="Id_Supplier" data-role="select" data-validate="required">
                        <option value="">Pilih Supplier</option>
                        <?php foreach ($Supplier as $key) : ?>
                            <option value="<?= $key['Id_Supplier'] ?>"><?= $key['Nama'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
				<div class="cell-3">
                    <p>Untuk Warehouse</p>
                    <select name="warehouse" id="warehouse" data-role="select" data-validate="required">
                        <!-- <option value="">Pilih Warehouse</option> -->
                        <?php foreach ($warehouse as $key) : ?>
                            <option value="<?= $key['id'] ?>"><?= $key['nama_warehouse'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="cell-6">
                    <p>Keterangan</p>
                    <textarea name="Keterangan" id="Keterangan" rows="3" data-role="textarea"></textarea>
                </div>

            </div>
        </form>
    </div>
    <div class="actions">
        <button class="ui button modal-close" type="cancel">Cancel</button>
        <button type="submit" class="ui button btn-simpan-1 primary" form="form-1">Save</button>
    </div>
</div>
<!-- Akhir Modal -->

<!-- Modal -->
<div class="ui modal" id="modal-2">
    <i class="close icon"></i>
    <div class="header">
        Rincian Penerimaan
    </div>
    <div class="content">
        <form id="form-2" method="POST" data-role="validator" action="javascript:">
            <div class="row">
                <input type="hidden" id="Id_Penerimaan" name="Id_Penerimaan">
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
                    <p>Harga Beli</p>
                    <input type="text" class="uang" id="Harga_Beli" name="Harga_Beli" value="" required>
                </div>

                <div class="cell-6">
                    <p>Discount</p>
                    <input type="text" class="uang" id="Discount" name="Discount" value="">
                </div>

                <div class="cell-6">
                    <p>Qty</p>
                    <input type="number" class="" id="Qty" name="Qty" value="" required>
                </div>

                <div class="cell-6">
                    <p>Jumlah Harga</p>
                    <input type="text" class="uang" id="Jml_Harga" name="Jml_Harga" value="" readonly>
                </div>

                <div class="cell-6">
                    <p>Catatan</p>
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
<div class="dialog h-100" data-role="dialog" data-width="800" data-default-action="false" data-close-button="true">
    <div class="dialog-title">Data Produk</div>
    <div class="dialog-content">
        <table class="table table-border cell-border row-hover responsive " id="table-3">
            <thead>
                <tr>
                    <th>No</th>
                    <th class="center" style="min-width: 150px;">Kode Produk</th>
                    <th>Nama Produk</th>
                    <th>Ready Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody id="body-table-3">
                <!-- add some item table -->
                <?php $No = 1; ?>
                <?php foreach ($Produk as $key) : ?>
                    <tr>
                        <td><?= $No++ ?></td>
                        <td class="center" style="min-width: 150px;"><?= $key['Kd_Produk'] ?></td>
                        <td><?= $key['Nama'] ?></td>
                        <td>Ready Stok</td>
                        <td><a href="#" class="button primary pilih-produk" dataID="<?= $key['Kd_Produk'] ?>" dataNama="<?= $key['Nama'] ?>">Pilih</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<!-- Akhir Dialog -->

<!-- Modal Import -->
<div class="ui modal" id="modal-import-rinc">
    <i class="close icon"></i>
    <div class="header">
        Import Rincian Penerimaan
    </div>
    <div class="content">
        <form data-role="validator" id="form-import-rinc" method="POST" action="javascript:">
            <div class="row">
                <input type="hidden" id="Id_Pene" name="Id_Pene">
                <div class="cell-12">
                    <p>Kode Produk</p>
                    <input type="file" data-role="file" class="" id="file_rinc" name="file_rinc" data-validate="required">
                    <small>Type File Excel</small>
                </div>
            </div>
        </form>
    </div>
    <div class="actions">
        <button class="ui button close-import-rinc" type="button">Cancel</button>
        <button type="submit" class="ui button btn-import-rinc primary" form="form-import-rinc">Import Data</button>
    </div>
</div>
<!-- Akhir Modal -->
