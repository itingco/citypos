<div class="body-wrapper">
    <div class="body-header">
        <h3>Menu</h3>
        <hr>
    </div>

    <div class="article p-3">
        <!-- Add something -->

        <div class="">
            <button class="button primary btn-Tambah-1"><i class="mif-plus"></i></button>
            <button class="button info outline btn-Edit-1" disabled><i class="mif-pencil"></i></button>
            <button class="button alert outline btn-Hapus-1" disabled><i class="mif-bin"></i></button>
        </div>
        <table class="table table-border cell-border row-hover responsive" id="table-1">
            <thead>
                <tr class="tabel">
                    <th></th>
                    <th class="center" style="min-width: 180px">Nama Menu</th>
                    <th>Link Menu</th>
                    <th>Aksi Menu</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody id="body-table-1">
                <!-- add some item table -->
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="ui modal large" id="modal-1">
    <i class="close icon"></i>
    <div class="header">
        Data Customer
    </div>
    <div class="content">
        <form id="form" method="POST" data-role="validator" action="javascript:">
            <div class="row">
                <input type="hidden" id="Id_Menu" name="Id_Menu">

                <div class="cell-6">
                    <p>Menu Parrent</p>
                    <select name="Id_Parrent" id="Id_Parrent" required>
                    </select>
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>Nama Menu</p>
                    <input type="text" data-role="input" class="" id="Nama_Menu" name="Nama_Menu" data-validate="required">
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>Link</p>
                    <input type="text" data-role="input" class="" id="Link" name="Link" data-validate="required">
                    <span class="invalid_feedback">
                        Tidak Boleh Kosong !!!
                    </span>
                </div>

                <div class="cell-6">
                    <p>Icon Menu</p>
                    <input type="text" data-role="input" class="" id="Icon_Menu" name="Icon_Menu">
                </div>

                <div class="cell-6">
                    <p>Aksi Menu</p>
                    <input class="check" type="checkbox" data-role="checkbox" name="Kd_Aksi[]" data-caption="Tambah" value="1">
                    <input class="check" type="checkbox" data-role="checkbox" name="Kd_Aksi[]" data-caption="Edit" value="2">
                    <input class="check" type="checkbox" data-role="checkbox" name="Kd_Aksi[]" data-caption="Hapus" value="3">
                </div>

                <div class="cell-6">
                    <p>Urut</p>
                    <input type="number" data-role="input" class="" id="Urut" name="Urut">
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