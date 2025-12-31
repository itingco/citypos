<div class="body-wrapper">
    <div class="body-header">
        <h3>Data Pelunasan</h3>
        <hr>
    </div>

    <div class="article p-3">
        <!-- Add something -->

        <ul class="app-bar-present pos-absolute tab-tab" data-role="materialtabs">
            <li id="open-1" class="active"><a href="#tab-1">Pelunasan</a></li>
            <li id="detail" class="disabled"><a href="#tab-2">Detail Pelunasan</a></li>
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
                            <th class="center" style="min-width: 150px;">No Pelunasan</th>
                            <th>Tanggal</th>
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
                </div>
                <table class="table table-border cell-border row-hover responsive " id="table-2">
                    <thead>
                        <tr class="tabel">
                            <th></th>
                            <th>No</th>
                            <th class="center" style="width: 80px;">No Terima</th>
                            <th>Cara Pembayaran</th>
                            <th>Kode Bank</th>
                            <th>No. Ref</th>
                            <th>Nilai Lunas</th>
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
                    <p>No Pelunasan</p>
                    <input type="text" data-role="input" class="" id="No_Lunas" name="No_Lunas" data-validate="required">
                    <span class="invalid_feedback" id="invalid-kode">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>Tanggal</p>
                    <input type="text" data-role="calendarpicker" data-input-format="%y-%m-%d" data-clear-button="true" id="Tgl_Lunas" name="Tgl_Lunas">
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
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
                <input type="hidden" id="Id_Pelunasan" name="Id_Pelunasan">
                <input type="hidden" id="Id_2" name="Id_2">

                <div class="cell-6">
                    <p>No Terima</p>
                    <input type="text" data-role="input" class="" id="No_Terima" name="No_Terima" data-validate="required" data-custom-buttons="btnCari">
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>
            </div>
            <div class="row">
                <div class="cell-6">
                    <p>Cara Pelunasan</p>
                    <select name="Cara_Pelunasan" id="Cara_Pelunasan" data-role="select">
                        <option value="">Pilih Pembayaran</option>
                        <?php foreach ($Pembayaran as $key) : ?>
                            <option value="<?= $key['Kd_Pembayaran'] ?>"><?= $key['Nama_Pembayaran'] ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>Nilai Lunas</p>
                    <input type="text" class="Limit-Input" dataMax="0" id="Nilai_Lunas" name="Nilai_Lunas" value="" dataNilai="">
                </div>

                <div class="cell-6">
                    <p>No. Ref</p>
                    <input type="text" data-role="input" class="" id="No_Ref" name="No_Ref">
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>Bank</p>
                    <select name="Kode_Bank" id="Kode_Bank" data-role="select">
                        <option value="">CASH</option>
                        <?php foreach ($Bank as $key) : ?>
                            <option value="<?= $key['Kode_Bank'] ?>"><?= $key['Kode_Bank'] ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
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
<div class="dialog" data-role="dialog" data-width="800" data-default-action="false" data-close-button="true">
    <div class="dialog-title">Data Penerimaan</div>
    <div class="dialog-content">
        <table class="table table-border cell-border row-hover responsive " id="table-3">
            <thead>
                <tr>
                    <th>No</th>
                    <th class="center" style="min-width: 150px;">No Terima</th>
                    <th>Nilai Terima</th>
                    <th>Nilai Lunas</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody id="body-table-3">
                <!-- add some item table -->
                <?php $No = 1; ?>
                <?php foreach ($Penerimaan as $key) : ?>

                    <?php $Nilai_Terima = round($key['Nilai_Terima']); ?>
                    <?php $Nilai_Lunas = round($key['Nilai_Lunas']); ?>
                    <?php $Sisa = round($key['Sisa']); ?>

                    <tr>
                        <td><?= $No++ ?></td>
                        <td class="center" style="min-width: 150px;"><?= $key['No_Terima'] ?></td>
                        <td><?= number_format($Nilai_Terima, 0, ',', '.') ?></td>
                        <td><?= number_format($Nilai_Lunas, 0, ',', '.') ?></td>
                        <td><?= $key['Keterangan'] ?></td>
                        <td><a href="#" class="button primary pilih-penerimaan" dataID="<?= $key['No_Terima'] ?>" dataMax="<?= $Sisa ?>" dataNilai="<?= number_format($Sisa, 0, ',', '.') ?>">Pilih</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<!-- Akhir Dialog -->