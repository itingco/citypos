<div class="body-wrapper">
    <div class="body-header">
        <h3>Data Perusahaan</h3>
        <hr>
    </div>

    <div class="article grid">
        <!-- Add something -->
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="cell-2">
                        <?php
                        $Aksi = explode(',', $Menu[0]['Kd_Aksi']);

                        $Add = (in_array(1, $Aksi)) ? '' : 'd-none';
                        $Edit = (in_array(2, $Aksi)) ? '' : 'd-none';
                        ?>

                        <?php if ($num_data > 0) : ?>
                            <button class="button <?= $Edit ?>" id="btn-Edit"><i class="mif-pencil"></i> Ubah</button>
                        <?php else : ?>
                            <button class="button <?= $Add ?>" id="btn-Add"><i class="mif-plus"></i> Tambah</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="card-content p-2">
                <div class="row">
                    <div class="cell-3">
                        <p>Nama Perusahaan</p>
                    </div>
                    <div class="cell-9">
                        <p>: <span class="field"></span></p>
                    </div>
                </div>

                <div class="row">
                    <div class="cell-3">
                        <p>NPWP</p>
                    </div>
                    <div class="cell-9">
                        <p>: <span class="field"></span></p>
                    </div>
                </div>

                <div class="row">
                    <div class="cell-3">
                        <p>Alamat</p>
                    </div>
                    <div class="cell-9">
                        <p>: <span class="field"></span></p>
                    </div>
                </div>

                <div class="row">
                    <div class="cell-3">
                        <p>Kota</p>
                    </div>
                    <div class="cell-9">
                        <p>: <span class="field"></span></p>
                    </div>
                </div>

                <div class="row">
                    <div class="cell-3">
                        <p>Provinsi</p>
                    </div>
                    <div class="cell-9">
                        <p>: <span class="field"></span></p>
                    </div>
                </div>

                <div class="row">
                    <div class="cell-3">
                        <p>No. Telp</p>
                    </div>
                    <div class="cell-9">
                        <p>: <span class="field"></span></p>
                    </div>
                </div>

                <div class="row">
                    <div class="cell-3">
                        <p>No. Telp</p>
                    </div>
                    <div class="cell-9">
                        <p>: <span class="field"></span></p>
                    </div>
                </div>

                <div class="row">
                    <div class="cell-3">
                        <p>PPN</p>
                    </div>
                    <div class="cell-9">
                        <p>: <span class="field"></span></p>
                    </div>
                </div>

                <div class="row">
                    <div class="cell-3">
                        <p>Tax Services</p>
                    </div>
                    <div class="cell-9">
                        <p>: <span class="field"></span></p>
                    </div>
                </div>

                <div class="row">
                    <div class="cell-3">
                        <p>Instagram</p>
                    </div>
                    <div class="cell-9">
                        <p>: <span class="field"></span></p>
                    </div>
                </div>

                <div class="row">
                    <div class="cell-3">
                        <p>Youtube</p>
                    </div>
                    <div class="cell-9">
                        <p>: <span class="field"></span></p>
                    </div>
                </div>

                <div class="row">
                    <div class="cell-3">
                        <p>Call Center</p>
                    </div>
                    <div class="cell-9">
                        <p>: <span class="field"></span></p>
                    </div>
                </div>

                <div class="row">
                    <div class="cell-3">
                        <p>Greeting Text</p>
                    </div>
                    <div class="cell-9">
                        <p>: <span class="field"></span></p>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

<!-- Modal -->
<div class="ui modal large" id="modal-1">
    <i class="close icon"></i>
    <div class="header">
        Data Perusahaan
    </div>
    <div class="content">
        <form id="form" method="POST">
            <div class="row">
                <input type="hidden" id="Id" name="Id">

                <div class="cell-6">
                    <p>Kode Perusahaan</p>
                    <input type="text" data-role="input" class="" id="Kode" name="Kode" required>
                </div>

                <div class="cell-6">
                    <p>Nama Perusahaan</p>
                    <input type="text" data-role="input" class="" id="Nama" name="Nama" required>
                </div>

                <div class="cell-6">
                    <p>Alamat</p>
                    <textarea name="Alamat" id="Alamat" rows="3" data-role="textarea"></textarea>
                </div>

                <div class="cell-6">
                    <p>Kota</p>
                    <input type="text" data-role="input" class="" id="Kota" name="Kota" required>
                </div>

                <div class="cell-6">
                    <p>Provinsi</p>
                    <input type="text" data-role="input" class="" id="Provinsi" name="Provinsi" required>
                </div>

                <div class="cell-6">
                    <p>Telephone 1</p>
                    <input type="text" data-role="input" class="" id="Telp_1" name="Telp_1">
                </div>

                <div class="cell-6">
                    <p>Telephone 2</p>
                    <input type="text" data-role="input" class="" id="Telp_2" name="Telp_2">
                </div>

                <div class="cell-6">
                    <p>PPN</p>
                    <input type="text" data-role="input" class="uang" id="Ppn" name="Ppn">
                </div>

                <div class="cell-6">
                    <p>Tax Service</p>
                    <input type="text" data-role="input" class="uang" id="Tax_Service" name="Tax_Service">
                </div>

                <div class="cell-6">
                    <p>Instagram</p>
                    <input type="text" data-role="input" class="" id="Medsos_Ig" name="Medsos_Ig">
                </div>

                <div class="cell-6">
                    <p>Youtube</p>
                    <input type="text" data-role="input" class="" id="Medsos_Yt" name="Medsos_Yt">
                </div>

                <div class="cell-6">
                    <p>NPWP</p>
                    <input type="text" data-role="input" class="" id="Npwp" name="Npwp" required>
                </div>

                <div class="cell-6">
                    <p>Call Center</p>
                    <input type="text" data-role="input" class="" id="Call_Center" name="Call_Center">
                </div>

                <div class="cell-6">
                    <p>Greeting Text</p>
                    <textarea data-role="textarea" name="Greeting" id="Greeting" rows="3" data-role="Greeting"></textarea>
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