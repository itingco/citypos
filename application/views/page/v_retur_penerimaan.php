<div class="body-wrapper">
    <div class="body-header">
        <h3>Retur Penerimaan</h3>
        <hr>
    </div>

    <div class="article p-3">
        <!-- Add something -->

        <ul class="app-bar-present pos-absolute tab-tab" data-role="materialtabs">
            <li id="open-1" class="active"><a href="#tab-1">Retur</a></li>
            <li id="detail" class="disabled"><a href="#tab-2">Rincian Retur</a></li>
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
                            <th class="center" style="min-width: 150px;">No Retur</th>
                            <th>Keterangan</th>
                            <th>Tanggal Retur</th>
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
                <div class="pt-4 pb-2 d-no">No Retur</div>
                <table class="table table-border cell-border row-hover responsive " id="table-2">
                    <thead>
                        <tr class="tabel">
                            <th></th>
                            <th>No</th>
                            <th class="center" style="min-width: 150px;">Kode Produk</th>
                            <th>Nama Produk</th>
                            <th>Qty Retur</th>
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
        Data Retur
    </div>
    <div class="content">
        <form id="form-1" method="POST" data-role="validator">
            <div class="row">
                <input type="hidden" id="Id" name="Id">

                <div class="cell-6">
                    <p>No Retur</p>
                    <input type="text" data-role="input" class="" id="No_Retur" name="No_Retur" data-validate="required">
                    <span class="invalid_feedback" id="invalid-kode">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

               

                <div class="cell-6">
                    <p>Tanggal Retur</p>
                    <input type="text" data-role="calendarpicker" data-input-format="%y-%m-%d" data-clear-button="true" id="Tgl_Retur" name="Tgl_Retur">
                </div>

				<div class="cell-6">
                    <p>Keterangan</p>
                    <textarea name="Keterangan" id="Keterangan" rows="3" data-role="textarea"></textarea>
                </div>

				<div class="cell-6">
                    <p>Dari Warehouse</p>
                    <select name="warehouse" id="warehouse" data-role="select" data-validate="required">
                        <option value="">Pilih Warehouse</option>
                        <?php foreach ($warehouse as $key) : ?>
                            <option value="<?= $key['id'] ?>"><?= $key['nama_warehouse'] ?></option>
                        <?php endforeach; ?>
                    </select>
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
                <input type="hidden" id="Id_Retur" name="Id_Retur">
                <input type="hidden" id="Id_2" name="Id_2">
                <input type="hidden" id="No_Ref" name="No_Ref">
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
                    <p>Qty Retur</p>
                    <input type="number" class="" id="Qty" name="Qty" value="">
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
        <div class="row">
            <div class="cell">
                <P>Pilih No Penerimaan</P>
                <select name="No_Terima" id="No_Terima" data-role="select">
                    <option value="">Pilih No Penerimaan</option>
                    <?php foreach ($Penerimaan as $Terima) : ?>
                        <option value="<?= $Terima['No_Terima'] ?>"><?= $Terima['No_Terima'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <table class="table table-border cell-border row-hover responsive " id="table-3">
            <thead>
                <tr>
                    <th>No</th>
                    <th>No Terima</th>
                    <th class="center" style="min-width: 150px;">Kode Produk</th>
                    <th>Nama Produk</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody id="body-table-3">
                <!-- add some item table -->
                <!-- <?php $No = 1; ?>
                <?php foreach ($Produk as $key) : ?>
                    <tr>
                        <td><?= $No++ ?></td>
                        <td><?= $key['No_Terima'] ?></td>
                        <td class="center" style="min-width: 150px;"><?= $key['Kd_Produk'] ?></td>
                        <td><?= $key['Nama_Produk'] ?></td>
                        <td><a href="#" class="button primary pilih-produk" dataID="<?= $key['Kd_Produk'] ?>" dataNama="<?= $key['Nama_Produk'] ?>" dataRef="<?= $key['No_Terima'] ?>">Pilih</a></td>
                    </tr>
                <?php endforeach; ?> -->
            </tbody>
        </table>
    </div>
</div>
<!-- Akhir Dialog -->
