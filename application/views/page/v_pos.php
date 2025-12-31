<div class="body-wrapper">
    <div class="body-header">
        <h3>Point Of Sale</h3>
        <hr>
    </div>

    <div class="article p-3">
        <!-- Add something -->

        <ul class="app-bar-present pos-absolute tab-tab" data-role="materialtabs">
            <li id="open-1" class="active"><a href="#tab-1">POS</a></li>
            <li id="detail" class="disabled"><a href="#tab-2">Detail POS</a></li>
        </ul>
        <div style="margin-top: 70px">
            <div id="tab-1" class="">
                <div class="">
                    <?php
                    $Aksi = isset($Menu[0]['Kd_Aksi']) ? explode(',', $Menu[0]['Kd_Aksi']) : array();
                    $Add = (in_array(1, $Aksi)) ? '' : 'd-none';
                    $Edit = (in_array(2, $Aksi)) ? '' : 'd-none';
                    $Del = (in_array(3, $Aksi)) ? '' : 'd-none';
                    ?>

                    <button class="button primary btn-Tambah-1 <?= $Add ?>"><i class="mif-plus"></i></button>
                    <button class="button info outline btn-Edit-1 <?= $Edit ?>" disabled><i class="mif-pencil"></i></button>
                    <button class="button alert outline btn-Batal-1 <?= $Del ?>" disabled><i class="mif-cancel"></i></button>
                    <button class="button outline primary btn-Print"><i class="mif-printer"></i></button>
                </div>
                <div class="cell-2 pl-0 mt-2">
                    <p>Status Transaksi</p>
                    <Select id="Status" data-role="select">
                        <option value="1">Aktif</option>
                        <option value="0">Batal</option>
                        <option value="">Semua</option>
                    </Select>
                </div>
                <table class="table table-border cell-border row-hover responsive" id="table-1">
                    <thead>
                        <tr class="tabel">
                            <th></th>
                            <th class="center" style="min-width: 150px;">No Transaksi</th>
                            <th>Tanggal Transaksi</th>
                            <th>Customer</th>
                            <th>Karyawan</th>
                            <th>No Order</th>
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
                    <button class="button alert outline btn-Batal-2 <?= $Del ?>" disabled><i class="mif-bin"></i></button>
                </div>
                <table class="table table-border cell-border row-hover responsive " id="table-2">
                    <thead>
                        <tr class="tabel">
                            <th></th>
                            <th>No</th>
                            <th class="center" style="width: 80px;">Kode Produk</th>
                            <th>Nama Produk</th>
                            <th>Qty</th>
                            <th>Satuan</th>
                            <th>Harga</th>
                            <th>Discount %</th>
                            <th>Jumlah</th>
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
<div class="ui modal large extra" id="modal-1">
    <i class="close icon"></i>
    <div class="header">
        Data Transaksi
    </div>
    <div class="content">
        <form id="form-1" method="POST" data-role="validator">
            <input type="hidden" id="Id" name="Id">

            <div class="row Trans">
                <div class="cell-6">
                    <p>No Transaksi</p>
                    <input type="text" data-role="input" class="" id="No_Transaksi" name="No_Transaksi" data-validate="required" data-clear-button="false">
                    <span class="invalid_feedback" id="invalid-kode">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>Tanggal Transaksi</p>
                    <input type="text" data-role="calendarpicker" data-input-format="%y-%m-%d" data-clear-button="true" id="Tgl_Transaksi" name="Tgl_Transaksi">
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>Customer</p>
                    <select name="Id_Customer" id="Id_Customer" data-role="select" data-validate="required">
                        <option value="">Pilih Customer</option>
                        <?php foreach ($Customer as $key) : ?>
                            <option value="<?= $key['Id'] ?>"><?= $key['Nama'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="cell-6">
                    <p>Cara Pembayaran</p>
                    <select name="Kd_Pembayaran" id="Kd_Pembayaran" data-role="select" data-validate="required">
                        <option value="">Pilih Pembayaran</option>
                        <?php foreach ($Pembayaran as $val) : ?>
                            <option value="<?= $val['Kd_Pembayaran'] ?>"><?= $val['Nama_Pembayaran'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="cell-6">
                    <p>Karyawan</p>
                    <select name="Id_Karyawan" id="Id_Karyawan" data-role="select" data-validate="required">
                        <option value="">Pilih Karyawan</option>
                        <?php foreach ($Karyawan as $vals) : ?>
                            <option value="<?= $vals['Id_Karyawan'] ?>"><?= $vals['Nama_Karyawan'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="cell-6">
                    <p>Bank</p>
                    <select name="Kode_Bank" id="Kode_Bank" data-role="select" data-validate="required">
                        <option value="">Pilih Bank</option>
                        <?php foreach ($Bank as $value) : ?>
                            <option value="<?= $value['Kode_Bank'] ?>"><?= $value['Kode_Bank'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="cell-6">
                    <p>No Referensi</p>
                    <input type="text" data-role="input" class="" id="No_Ref" name="No_Ref">
                </div>

            </div>
            <br>
            <div class="rincian">
                <div class="row">
                    <div class="cell-6">
                        <p>Barcode</p>
                        <input type="text" data-role="input" class="" id="Barcode" name="Barcode" data-custom-buttons="btnCari" autocomplete="off">

                        <span class="invalid_feedback" id='msg_feed'>
                            Tidak Boleh Kosong !!!
                        </span>
                    </div>
                </div>
                <div class="row">
                    <table class="table table-border cell-border row-hover responsive" id="table-form">
                        <thead>
                            <tr>
                                <th class="center" style="max-width: 90px;">Kode Produk</th>
                                <th>Nama Produk</th>
                                <th style="width: 85px;">Qty</th>
                                <th style="width: 105px">Satuan</th>
                                <th style="width: 100px">Discount %</th>
                                <th style="width: 200px">Harga</th>
                                <th style="width: 200px">Jumlah</th>
                                <th>Catatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="body-table-form">
                            <!-- add some item table -->
                        </tbody>
                    </table>
                </div>
            </div>
        </form>
    </div>
    <div class="actions">
        <button class="ui button modal-close" type="cancel">Cancel</button>
        <button type="submit" class="ui button btn-simpan-1 primary">Save</button>
    </div>
</div>
<!-- Akhir Modal -->

<!-- Modal -->
<div class="ui modal large extra" id="modal-2">
    <i class="close icon"></i>
    <div class="header">
        Data Produk
    </div>
    <div class="content">
        <form id="form-2" method="POST" data-role="validator">
            <input type="hidden" id="Id_2" name="Id_2">
            <input type="hidden" id="Id_Transaksi" name="Id_Transaksi">

            <div class="row">
                <div class="cell-6">
                    <p>Kode Produk</p>
                    <input type="text" data-role="input" class="" name="Kd_Produk" data-validate="required" data-custom-buttons="btnCari">

                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>
                <div class="cell-6">
                    <p>Nama Produk</p>
                    <input type="text" data-role="input" class="" name="Nama" readonly>
                </div>
            </div>

            <div class="row">
                <div class="cell-6">
                    <p>Qty</p>
                    <input type="text" class="Qty" name="Qty" onkeypress="return onlyNumber(event)" dataMax="">
                </div>
                <div class="cell-6">
                    <p>Satuan</p>
                    <input type="text" data-role="input" class="" name="Satuan">
                </div>
                <div class="cell-6">
                    <p>Harga</p>
                    <select name="Harga" id="ListHarga">

                    </select>
                </div>
                <div class="cell-6">
                    <p>Discount</p>
                    <input type="text" data-role="input" class="" name="Discount">
                </div>

                <div class="cell-6">
                    <p>Ppn</p>
                    <input type="text" class="uang" name="Ppn">
                </div>
                <div class="cell-6">
                    <p>Tax_Service</p>
                    <input type="text" class="uang" name="Tax_Service">
                </div>

                <div class="cell-6">
                    <p>Jumlah</p>
                    <input type="text" data-role="input" class="" name="Jumlah">
                </div>

                <div class="cell-6">
                    <p>Catatan</p>
                    <textarea name="Catatan" rows="2" data-role="textarea"></textarea>
                </div>
            </div>

        </form>
    </div>
    <div class="actions">
        <button class="ui button modal-close-2" type="cancel">Cancel</button>
        <button type="submit" class="ui button btn-simpan-2 primary" form="form-2">Save</button>
    </div>
</div>
<!-- Akhir Modal -->


<!-- Dialog -->
<div class="dialog" data-role="dialog" data-width="800" data-default-action="false" data-close-button="true">
    <div class="dialog-title">Data Produk</div>
    <div class="dialog-content">
        <table class="table table-border cell-border row-hover responsive " id="table-3">
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th class="text-center" style="min-width: 150px;">Kode Produk</th>
                    <th class="text-center">Nama Produk</th>
                    <th class="text-center">Ready Stok</th>
                    <th class="text-center">Harga</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody id="body-table-3">
                <!-- add some item table -->

            </tbody>
        </table>
    </div>
</div>
<!-- Akhir Dialog -->

<!-- Dialog -->
<div class="dialog-2" data-role="dialog" data-width="800" data-default-action="false" data-close-button="true">
    <div class="dialog-title">Transaksi Pembayaran</div>
    <div class="dialog-content">
        <form action="" id="form-cetak" target=”_blank” method="POST">
            <div class="row">
                <div class="cell-6">
                    <p>No Transaksi</p>
                    <input type="text" data-role="input" class="No" id="input-1" name="No_Transaksi" data-clear-button="false" readonly>
                </div>
                <div class="cell-6">
                    <p>Cara Bayar</p>
                    <input type="text" data-role="input" id="input-2" class="Cara" data-clear-button="false" readonly>
                </div>
            </div>
            <div class="row">
                <div class="cell-6">
                    <p>Total</p>
                    <input type="text" class="Tot" id="input-3" data-clear-button="false" readonly>
                </div>
            </div>
            <div class="row Jth">
                <div class="cell-6">
                    <p>* Tanggal Jatuh Tempo</p>
                    <input type="text" class="JthTemp" id="input-4" data-role="calendarpicker" data-input-format="%y-%m-%d" data-clear-button="false">
                </div>
            </div>
            <div class="row Tanda">
                <div class="cell-12">
                    <p>Bank</p>
                    <input type="text" data-role="input" id="input-5" class="Perbankan" data-clear-button="false" readonly>
                </div>
            </div>

            <div class="row Tanda">
                <div class="cell-12">
                    <p>No. Referensi</p>
                    <input type="text" data-role="input" id="input-6" class="Ref" data-clear-button="false" readonly>
                </div>
            </div>

            <div class="row">
                <div class="cell-6">
                    <p>* Nominal Bayar</p>
                    <input type="text" class="uang Bayar" name="Bayar" data-clear-button="false" required>
                </div>
                <div class="cell-6">
                    <p>Kembalian</p>
                    <input type="text" class="Kembalian" id="Kembalian" data-clear-button="false" readonly>
                </div>
            </div>
        </form>
    </div>

    <div class="dialog-actions">
        <div class="row ">
            <div class="cell-4">
                <button class="button Tann outline secondary cell-12 disabled" id="Cetak-1">Print Struk 58mm</button>
            </div>
            <div class="cell-4">
                <button class="button Tann outline secondary cell-12 disabled" id="Cetak-2">Print Struk 80mm</button>
            </div>
            <div class="cell-4">
                <button class="button Tann outline secondary cell-12 disabled" id="Cetak-3">Print INVOICE</button>
            </div>
        </div>
    </div>
</div>
<!-- Akhir Dialog -->