<div class="body-wrapper">
    <div class="body-header">
        <h3>Inject Harga QTY Product</h3>
        <hr>
    </div>

    <div class="article p-3">
        <div style="margin-top: 20px">
            <div id="tab-1" class="">
            
                <div class="d-flex align-items-center gap-2">
                    <!-- Tombol Pilih File -->
                    <label for="file-upload" class="ui button green outline small m-0">
                        <i class="mif-file-excel"></i> Pilih File
                    </label>
                    <input type="file" id="file-upload" class="hidden" accept=".xls,.xlsx">

                    <!-- Nama file -->
                    <span id="label-import-text" class="text-muted" style="min-width: 160px;">Pilih file Excel...</span>

                    <!-- Tombol Proses -->
                    <button type="button" class="ui button primary small m-0" id="btn-proses-import" disabled onclick="importExcelHarga()">
                        <i class="mif-cogs"></i> Proses
                    </button>
                </div>

                <!-- Tabel Produk -->
                <table class="table table-border cell-border row-hover responsive" id="table-produk">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Produk</th>
                            <th>Nama Produk</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="body-table-produk">
                        
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Level Harga -->
<div class="ui modal large" id="modal-detail-harga">
    <i class="close icon"></i>
    <div class="header">
        <h3 id="judul-produk">Detail Harga</h3>
    </div>

    <div class="content">
        <p><strong>Kode Produk:</strong> <span id="kode-produk-detail"></span></span></p>

        <!-- Tabel Level Harga -->
        <table class="table table-border cell-border row-hover responsive">
            <thead>
                <tr>
                    <th class="center">Min Qty</th>
                    <th class="center">Max Qty</th>
					<th class="center">Price Level</th>
                    <th class="right">Harga</th>
                </tr>
            </thead>
            <tbody id="body-level-harga">
                <!-- Data akan dimasukkan di sini oleh JS -->
            </tbody>
        </table>
    </div>

    <div class="actions text-center">
        <button class="ui button modal-close secondary large" type="button" id="btn-close-modal">
            <i class="mif-cross"></i> Tutup
        </button>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
