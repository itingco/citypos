<div class="body-wrapper">
    <div class="body-header">
        <h3>Dashboard</h3>
        <hr>
    </div>

    <div class="article">
        <!-- Add something -->
        <div class="row mb-4">
            <!-- Total Transaksi -->
            <div class="cell-lg-4 cell-sm-6">
                <div class="icon-box border bd-default">
                    <div class="icon bg-cyan fg-white"><span class="mif-money"></span></div>
                    <div class="content p-4">
                        <div class="text-upper">Total Transaksi</div>
                        <div class="text-upper text-bold text-lead" id="counter-1" data-role="counter" data-value="<?= $TotalTrans ?>">0</div>
                    </div>
                </div>
            </div>

            <!-- Total Produk Terjual -->
            <div class="cell-lg-4 cell-sm-6">
                <div class="icon-box border bd-default">
                    <div class="icon bg-green fg-white"><span class="mif-cart"></span></div>
                    <div class="content p-4">
                        <div class="text-upper">Total Produk Terjual</div>
                        <div class="text-upper text-bold text-lead" id="counter-2" data-role="counter" data-step="5" data-value="<?= $TotalProduk[0]->Total ?>">0</div>
                    </div>
                </div>
            </div>

            <!-- Pengajuan Void -->
            <div class="cell-lg-4 cell-sm-6">
				<div class="icon-box border bd-default">
					<div class="icon bg-red fg-white"><span class="mif-cross"></span></div>
					<div class="content p-4">
						<div class="text-upper">Pengajuan Void</div>
						<div class="text-upper text-bold text-lead" 
							id="counter-3" 
							data-role="counter" 
							data-value="<?= $TotalVoid ?>">0</div>

						<?php 
						$idUser = $this->session->userdata['logged_in']['Id_User'] ?? 0;
						if (in_array($idUser, [1,117])): ?>
							<a href="<?= base_url('All_Void') ?>" class="button small primary mt-2">
								<span class="mif-search"></span> View Pengajuan Void
							</a>
						<?php endif; ?>
					</div>
				</div>
			</div>
        </div>

        <!-- Filter -->
        <div class="row ml-4 mr-4 bg-lightBlack">
            <div class="cell-12">Filter</div>
            <div class="cell-sm-4">
                <label for="Start">Dari</label>
                <input type="text" data-role="calendarpicker" value="" id="Start" name="Start">
            </div>
            <div class="cell-sm-4">
                <label for="End">End</label>
                <input type="text" data-role="calendarpicker" value="<?= date('Y-m-d') ?>" id="End" name="End">
            </div>
            <div class="cell-sm-2">
                <label for="button">Search</label>
                <button type="button" id="cari" class="d-block button primary mif-search"></button>
            </div>
        </div>

        <!-- Chart -->
        <div class="row">
            <div class="cell-sm-12">
                <div id="myChart" width="800" height="300"></div>
            </div>
        </div>
    </div>
</div>
