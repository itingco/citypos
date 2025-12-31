<div class="body-wrapper">
    <div class="body-header">
        <h3>Master Data Sparepart</h3>
        <hr>
    </div>

    <div class="article p-3">
        <!-- Add something -->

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
            <button class="button info outline btn-Import-Sparepart">Import Import Sparepart</button>

        </div>
        <table class="table table-border cell-border row-hover responsive-lg side-server" id="table-1">
            <thead>
                <tr class="tabel">
                    <th></th>
                    <th class="center" style="min-width: 220px; ">Nama Sparepart</th>
                    <th>Keterangan</th>
                    <th>Harga</th>
                    <th>Kategori</th>
                    <th>Satuan</th>
                    <th>Jenis</th>
                    <th>Safety Stock</th>
                    <th>Diskon</th>
                    <th>Gambar</th>
                </tr>
            </thead>

            <tbody id="body-table-1">
                <!-- add some item table -->
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="ui modal large" id="modal-1" class="h-100">
    <i class="close icon"></i>
    <div class="header">
        Data Master Sparepart
    </div>
    <div class="content">
        <form id="form" method="POST" data-role="validator" action="javascript:" enctype="multipart/form-data">
            <input type="hidden" id="Id" name="Id">

            <div class="row">
                <div class="cell-7">
                    <div class="row">
                        <div class="cell-6">
                            <p>Kode Produk</p>
                            <input type="text" data-role="input" class="" id="Kd_Produk" name="Kd_Produk" data-validate="required">
                            <span class="invalid_feedback" id="invalid-kode">
                                Tidak Boleh Kosong !!!
                            </span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="cell-6">
                            <p>Barcode</p>
                            <input type="hidden" class="" id="Original_Barcode" name="Original_Barcode">
                            <input type="text" data-role="input" class="" id="Barcode" name="Barcode">
                        </div>
                    </div>
                    <div class="row">
                        <div class="cell">
                            <p>Nama Sparepart</p>
                            <input type="text" data-role="input" class="" id="Nama" name="Nama" data-validate="required">
                            <span class="invalid_feedback">
                                Tidak Boleh Kosong !!!
                            </span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="cell-8">
                            <p>Kategori</p>
                            <select name="Kd_Kategori" id="Kd_Kategori" data-role="select" data-validate="required">
                                <option value="">Pilih Ketegori Sparepart</option>
                                <?php foreach ($Kategori as $key) : ?>
                                    <option value="<?= $key['Kd_Kategori'] ?>"><?= $key['Keterangan'] ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="invalid_feedback">
                                Tidak Boleh Kosong !!!
                            </span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="cell">
                            <p>Keterangan</p>
                            <textarea name="Keterangan" id="Keterangan" rows="3" data-role="textarea"></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="cell-8">
                            <p>Jenis</p>
                            <select name="Jenis" id="Jenis" data-role="select">
                                <option value="Stok">Stok</option>
                                <option value="Non-Stok">Non-Stok</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="cell-5">
                    <div class="row">
                        <div class="cell">
                            <p>Satuan</p>
                            <select name="Satuan" id="Satuan" data-role="select" data-validate="required">
                                <option value="">Pilih Satuan</option>
                                <?php foreach ($Satuan as $key) : ?>
                                    <option value="<?= $key['Satuan'] ?>"><?= $key['Satuan'] ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="invalid_feedback">
                                Tidak Boleh Kosong !!!
                            </span>
                        </div>
                    </div>

                    <table class="table">
                        <thead>
                            <tr>
                                <th class="cell-6">Harga</th>
                                <th><a class="button btn-tambahHarga"><i class="mif-plus"></i></a></th>
                            </tr>
                        </thead>
                        <tbody id="body-harga">
                            <tr>
                                <td>
                                    <input type="text" class="Harga uang" name="Harga[]">
                                </td>
                                <td>
                                    <a class="button btn-hapusHarga"><i class="mif-bin"></i></a>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="row">
                        <div class="cell">
                            <p>Safety Stok</p>
                            <input type="text" data-role="input" id="Safety_Stok" name="Safety_Stok" data-validate="required" value="0">
                        </div>
                    </div>

                    <div class="row">
                        <div class="cell">
                            <p>Diskon / Qty</p>
                            <input type="text" data-role="input" id="Diskon" name="Diskon" value="0">
                        </div>
                    </div>

                    <div class="row">
                        <div class="cell">
                            <input type="file" data-role="file" id="Img_Url" name="Img_Url">
                            <small id="info" class="form-text text-muted">Auto Resize 300x300px</small>

                            <img src="" class="img-preview">
                        </div>
                    </div>
                </div>
            </div>

        </form>
    </div>
    <div class="actions">
        <button class="ui button modal-close" type="button">Cancel</button>
        <button type="submit" class="ui button btn-simpan" form="form">Save</button>
    </div>
</div>
<!-- Akhir Modal -->

<!-- Modal Import -->
<div class="ui modal" id="modal-import-sparepart">
    <i class="closed close mif-cancel"></i>
    <div class="header">
        Import Master Data Sparepart
    </div>
    <div class="content">
        <form data-role="validator" id="form-import-produk" method="POST" action="javascript:">
            <div class="row">
                <div class="cell-12">
                    <p>File Excel</p>
                    <input type="file" data-role="file" class="" id="file_sparepart" name="file_sparepart" data-validate="required">
                    <small>Type File Excel</small>
                </div>
            </div>
        </form>

        <div class="row">
            <div class="cell-12">
                <div data-role="progress" class="progress-import d-none" data-value="0"></div>
            </div>
        </div>
    </div>
    <div class=" actions">
        <button class="ui button close-import-produk" type="button">Cancel</button>
        <button type="submit" class="ui button import-produk primary" form="form-import-produk">Import Data</button>
    </div>
</div>
<!-- Akhir Modal -->