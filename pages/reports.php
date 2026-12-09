<?php
if (!defined('PETSHOP_PAGE_ROUTER')) {
    http_response_code(404);
    exit;
}

// Modul laporan Pet Shop
?>

<section class="report-page">

    <div class="report-heading">
        <div>
            <h2>Laporan Toko</h2>
            <p>Ringkasan penjualan dan pembelian toko hewan.</p>
        </div>
    </div>

    <!-- FILTER TANGGAL -->
    <div class="report-filter">

        <div>
            <label for="reportStart">Dari tanggal</label>
            <input
                type="date"
                id="reportStart"
                value="<?= date('Y-m-01') ?>">
        </div>

        <div>
            <label for="reportEnd">Sampai tanggal</label>
            <input
                type="date"
                id="reportEnd"
                value="<?= date('Y-m-d') ?>">
        </div>

        <button type="button" id="btnLoadReport">
            Tampilkan Laporan
        </button>

    </div>

    <div id="reportMessage" class="report-message">
        Memuat laporan...
    </div>

    <!-- RINGKASAN -->
    <div class="report-cards">

        <div class="report-card">
            <span>Total Penjualan</span>
            <strong id="reportSalesTotal">Rp0</strong>
        </div>

        <div class="report-card">
            <span>Total Pembelian</span>
            <strong id="reportPurchaseTotal">Rp0</strong>
        </div>

        <div class="report-card">
            <span>Transaksi Penjualan</span>
            <strong id="reportSalesCount">0</strong>
        </div>

        <div class="report-card">
            <span>Produk Terjual</span>
            <strong id="reportItemsSold">0</strong>
        </div>

    </div>

    <!-- PRODUK TERLARIS -->
    <div class="report-section">

        <h3>Produk Paling Banyak Terjual</h3>

        <div id="reportTopProducts" class="report-list"></div>
        <p id="reportTopProductsEmpty" class="report-empty" role="status" hidden>
            Belum ada produk terjual pada periode ini.
        </p>

    </div>

    <!-- RIWAYAT PENJUALAN -->
    <div class="report-section">

        <h3>Riwayat Penjualan</h3>

        <div id="reportSalesGrid" class="report-list"></div>
        <p id="reportSalesEmpty" class="report-empty" role="status" hidden>
            Belum ada penjualan lunas pada periode ini.
        </p>

    </div>

    <!-- RIWAYAT PEMBELIAN -->
    <div class="report-section">

        <h3>Riwayat Pembelian</h3>

        <div id="reportPurchasesGrid" class="report-list"></div>
        <p id="reportPurchasesEmpty" class="report-empty" role="status" hidden>
            Belum ada pembelian diterima pada periode ini.
        </p>

    </div>

</section>

<style>
    .report-page {
        background: white;
        padding: 24px;
        border-radius: 16px;
    }

    .report-heading h2 {
        margin: 0 0 6px;
    }

    .report-heading p {
        color: #64748b;
        margin: 0;
    }

    .report-filter {
        display: flex;
        align-items: end;
        gap: 12px;
        flex-wrap: wrap;
        background: #f5f8f6;
        padding: 16px;
        border-radius: 12px;
        margin: 22px 0;
    }

    .report-filter label {
        display: block;
        margin-bottom: 7px;
        font-size: 13px;
        font-weight: 600;
    }

    .report-filter input {
        padding: 10px;
        border: 1px solid #d5ddd8;
        border-radius: 7px;
    }

    .report-filter button {
        min-height: 44px;
        padding: 11px 16px;
        background: #205b49;
        color: white;
        border: none;
        border-radius: 7px;
        cursor: pointer;
    }

    .report-message {
        color: #205b49;
        font-size: 14px;
        margin-bottom: 15px;
    }

    .report-list {
        width: 100%;
        max-width: 100%;
        border: 1px solid #e0e8e2;
        border-radius: 12px;
        background: #fff;
        overflow: hidden;
    }

    .report-list .datagrid-wrap,
    .report-list .datagrid-view,
    .report-list .datagrid-body {
        width: 100% !important;
        height: auto !important;
        border: 0 !important;
    }

    .report-list .datagrid-row {
        height: auto !important;
    }

    .report-list .datagrid-cell {
        height: auto !important;
        padding: 0 !important;
        line-height: 1.45;
        white-space: normal !important;
    }

    .report-list-item {
        display: flex;
        min-width: 0;
        flex-direction: column;
        gap: 6px;
        padding: 13px;
        color: #34483d;
        overflow-wrap: anywhere;
    }

    .report-list-item strong {
        color: #244b3d;
        font-size: 14px;
    }

    .report-list-item span {
        color: #65766d;
        font-size: 13px;
    }

    .report-list-item .report-list-total {
        color: #245c4a;
        font-weight: 700;
    }

    .report-empty {
        margin: 0;
        padding: 18px 12px;
        border: 1px solid #e0e8e2;
        border-radius: 12px;
        background: #fff;
        color: #718078;
        font-size: 13px;
        text-align: center;
    }

    .report-empty[hidden] {
        display: none !important;
    }

    .report-cards {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 25px;
    }

    .report-card {
        padding: 20px;
        border: 1px solid #e0e8e2;
        border-radius: 12px;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .report-card span {
        color: #64748b;
        font-size: 14px;
    }

    .report-card strong {
        font-size: 23px;
        color: #205b49;
        overflow-wrap: anywhere;
    }

    .report-section {
        margin-top: 28px;
    }

    .report-section h3 {
        margin-bottom: 14px;
        color: #244c3e;
    }

    @media (max-width: 600px) {

        .report-page {
            padding: 15px;
        }

        .report-cards {
            grid-template-columns: 1fr;
        }

        .report-filter {
            align-items: stretch;
        }

        .report-filter input,
        .report-filter button {
            width: 100%;
            box-sizing: border-box;
        }

        .report-filter input {
            min-height: 44px;
        }

    }
</style>

<script>
    $(function() {

        const api = 'api/reports/index.php';

        function escapeHTML(value) {
            return String(value == null ? '' : value).replace(/[&<>"']/g, function(char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[char];
            });
        }

        function formatRupiah(value) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0
            }).format(Number(value || 0));
        }

        function formatNumber(value) {
            return Number(value || 0).toLocaleString('id-ID');
        }

        $('#reportTopProducts').datalist({
            width: '100%',
            height: 'auto',
            border: false,
            lines: true,
            singleSelect: true,
            valueField: 'product_id',
            textField: 'product_name',
            textFormatter: function(value, row) {
                return '<article class="report-list-item">' +
                    '<strong>' + escapeHTML(row.product_name) + '</strong>' +
                    '<span>ID produk: ' + formatNumber(row.product_id) + '</span>' +
                    '<span>Jumlah terjual: ' + formatNumber(row.total_quantity) + '</span>' +
                    '<span class="report-list-total">Total penjualan: ' +
                    formatRupiah(row.total_revenue) + '</span>' +
                    '</article>';
            }
        });

        $('#reportSalesGrid').datalist({
            width: '100%',
            height: 'auto',
            border: false,
            lines: true,
            singleSelect: true,
            valueField: 'sale_id',
            textField: 'invoice_number',
            textFormatter: function(value, row) {
                return '<article class="report-list-item">' +
                    '<strong>' + escapeHTML(row.invoice_number) + '</strong>' +
                    '<span>Tanggal: ' + escapeHTML(row.sale_date) + '</span>' +
                    '<span>Pelanggan: ' +
                    escapeHTML(row.customer_name || 'Pelanggan umum') + '</span>' +
                    '<span>Pembayaran: ' +
                    escapeHTML(row.payment_method || '-') + '</span>' +
                    '<span class="report-list-total">Total: ' +
                    formatRupiah(row.grand_total) + '</span>' +
                    '</article>';
            }
        });

        $('#reportPurchasesGrid').datalist({
            width: '100%',
            height: 'auto',
            border: false,
            lines: true,
            singleSelect: true,
            valueField: 'purchase_id',
            textField: 'purchase_number',
            textFormatter: function(value, row) {
                const status = {
                    received: 'Diterima',
                    pending: 'Menunggu penerimaan',
                    cancelled: 'Dibatalkan'
                }[row.status] || escapeHTML(row.status || '-');
                return '<article class="report-list-item">' +
                    '<strong>' + escapeHTML(row.purchase_number) + '</strong>' +
                    '<span>Tanggal: ' + escapeHTML(row.purchase_date) + '</span>' +
                    '<span>ID supplier: ' + formatNumber(row.supplier_id) + '</span>' +
                    '<span>Status: ' + status + '</span>' +
                    '<span class="report-list-total">Total pembelian: ' +
                    formatRupiah(row.total_amount) + '</span>' +
                    '</article>';
            }
        });

        function loadReportList(listSelector, emptySelector, rows) {
            const data = Array.isArray(rows) ? rows : [];
            $(listSelector).datalist('loadData', {
                total: data.length,
                rows: data
            });
            $(emptySelector).prop('hidden', data.length > 0);
            if (data.length) $(listSelector).datalist('resize');
        }

        // ==================================
        // LOAD LAPORAN DARI API
        // ==================================

        function loadReports() {

            const startDate = $('#reportStart').val();
            const endDate = $('#reportEnd').val();

            if (!startDate || !endDate) {

                alert('Pilih tanggal awal dan tanggal akhir.');
                return;

            }

            if (startDate > endDate) {

                alert('Tanggal awal tidak boleh melebihi tanggal akhir.');
                return;

            }

            $('#reportMessage').text('Mengambil data laporan...');

            $('#btnLoadReport').prop('disabled', true);

            $.getJSON(api, {

                    start_date: startDate,
                    end_date: endDate

                })

                .done(function(response) {

                    if (!response.success) {

                        $('#reportMessage').text(response.message);
                        return;

                    }

                    const data = response.data;
                    const summary = data.summary;

                    // Update kartu ringkasan
                    $('#reportSalesTotal').text(
                        formatRupiah(summary.sales_total)
                    );

                    $('#reportPurchaseTotal').text(
                        formatRupiah(summary.purchase_total)
                    );

                    $('#reportSalesCount').text(
                        Number(summary.sales_count).toLocaleString('id-ID')
                    );

                    $('#reportItemsSold').text(
                        Number(summary.items_sold).toLocaleString('id-ID')
                    );

                    // Update tabel
                    loadReportList(
                        '#reportTopProducts',
                        '#reportTopProductsEmpty',
                        data.top_products
                    );
                    loadReportList(
                        '#reportSalesGrid',
                        '#reportSalesEmpty',
                        data.sales
                    );
                    loadReportList(
                        '#reportPurchasesGrid',
                        '#reportPurchasesEmpty',
                        data.purchases
                    );

                    $('#reportMessage').text(
                        'Laporan berhasil dimuat: ' +
                        data.period.start_date + ' sampai ' +
                        data.period.end_date
                    );

                })

                .fail(function(xhr) {

                    const response = xhr.responseJSON;

                    $('#reportMessage').text(
                        response?.message ||
                        'Gagal mengambil laporan dari server.'
                    );

                })

                .always(function() {

                    $('#btnLoadReport').prop('disabled', false);

                });

        }

        // Tombol tampilkan laporan
        $('#btnLoadReport').on('click', loadReports);

        // Muat laporan pertama kali
        loadReports();

    });
</script>