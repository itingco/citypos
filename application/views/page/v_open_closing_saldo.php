<div class="body-wrapper">
    <div class="body-header">
        <h3>Opening and Closing Saldo</h3>
        <hr>
    </div>

    <div class="article p-3">
        <!-- Add something -->
  
        <div style="margin-top: 70px">
            <div id="tab-1" class="">
                <div class="">
                    <?php
					$Aksi = isset($Menu[0]['Kd_Aksi']) ? explode(',', $Menu[0]['Kd_Aksi']) : [];
					$Add = in_array(1, $Aksi) ? '' : 'd-none';
					$Edit = in_array(2, $Aksi) ? '' : 'd-none';
					$Del = in_array(3, $Aksi) ? '' : 'd-none';				  
                    ?>

                    <button class="button primary btn-Tambah-1 <?= $Add ?>"><i class="mif-plus"></i></button>
                    <button class="button info outline btn-Edit-1 <?= $Edit ?>" disabled><i class="mif-pencil"></i></button>
                    <button class="button alert outline btn-Hapus-1 <?= $Del ?>" disabled><i class="mif-bin"></i></button>
                </div>
                <table class="table table-border cell-border row-hover responsive " id="table-1">
                    <thead>
                        <tr class="tabel">
                            <th></th>
							<th class="center">Tanggal Transaksi</th>
							<th class="center">Saldo Awal</th>
                            <th class="center">Saldo Akhir</th>
							<th class="center">Status</th>							
							<th class="center">Aksi</th>									                      
                        </tr>
                    </thead>

                    <tbody id="body-table-1">
                        <!-- add some item table -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<!-- modal -->
<div class="ui modal large" id="modal-1">
    <i class="close icon"></i>
    <div class="header">
        <h3 class="text-center">Transaksi</h3>
    </div>

    <div class="content">
        <form id="form-1" method="POST" data-role="validator" action="javascript:">
            <div class="row p-4 align-items-center"> <!-- Row agar semua input sejajar -->
                <input type="hidden" id="id" name="id">                

                <div class="col">
                    <label for="tgl_transaksi">Tanggal Transaksi</label>
					<?php
						$today = date('Y-m-d'); // format YYYY-MM-DD sesuai data-input-format
					?>
					<input data-role="calendarpicker"
						data-format="%d/%m/%Y"
						data-input-format="%Y-%m-%d"
						id="tgl_transaksi"
						name="tgl_transaksi"
						class="metro-input w-100"
						data-validate="required"
						value="<?= $today ?>"
						readonly
						disabled
						min="<?= $today ?>"
						max="<?= $today ?>">
					<span class="invalid_feedback text-alert">Tidak Boleh Kosong !!!</span>
                </div>

                <div class="col">
                    <label for="saldo_awal">Saldo Awal</label>
                    <input type="number" id="saldo_awal" name="saldo_awal" class="metro-input w-100" data-validate="required">
                    <span class="invalid_feedback text-alert">Tidak Boleh Kosong !!!</span>
                </div>                
            </div>
        </form>
    </div>

    <div class="actions text-center">
        <button class="ui button modal-close secondary large mr-3" type="button">
            <i class="mif-cross"></i> Cancel
        </button>
        <button type="submit" class="ui button btn-simpan-1 primary large" form="form-1">
            <i class="mif-checkmark"></i> Save
        </button>
    </div>
</div>



<!-- Akhir Modal -->


