<?php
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

        <table id="reportTopProducts"></table>

    </div>

    <!-- RIWAYAT PENJUALAN -->
    <div class="report-section">

        <h3>Riwayat Penjualan</h3>

        <table id="reportSalesGrid"></table>

    </div>

    <!-- RIWAYAT PEMBELIAN -->
    <div class="report-section">

        <h3>Riwayat Pembelian</h3>

        <table id="reportPurchasesGrid"></table>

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

    }
</style>

<script>
    $(function() {

        const api = 'api/reports/index.php';

        // Format Rupiah
        function formatRupiah(value) {

            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0
            }).format(Number(value || 0));

        }

        // Inisialisasi tabel produk terlaris
        $('#reportTopProducts').datagrid({

            width: '100%',
            height: 300,
            fitColumns: true,
            striped: true,
            nowrap: false,

            columns: [
                [

                    {
                        field: 'product_id',
                        title: 'ID',
                        width: 45
                    },

                    {
                        field: 'product_name',
                        title: 'Nama Produk',
                        width: 160
                    },

                    {
                        field: 'total_quantity',
                        title: 'Jumlah Terjual',
                        width: 100,
                        align: 'center'
                    },

                    {
                        field: 'total_revenue',
                        title: 'Total Penjualan',
                        width: 130,
                        formatter: function(value) {
                            return formatRupiah(value);
                        }
                    }

                ]
            ]

        });

        // Inisialisasi tabel penjualan
        $('#reportSalesGrid').datagrid({

            width: '100%',
            height: 350,
            fitColumns: true,
            striped: true,
            nowrap: false,

            columns: [
                [

                    {
                        field: 'invoice_number',
                        title: 'Nomor Invoice',
                        width: 120
                    },

                    {
                        field: 'sale_date',
                        title: 'Tanggal',
                        width: 130
                    },

                    {
                        field: 'customer_name',
                        title: 'Pelanggan',
                        width: 130
                    },

                    {
                        field: 'grand_total',
                        title: 'Total',
                        width: 120,
                        formatter: function(value) {
                            return formatRupiah(value);
                        }
                    },

                    {
                        field: 'payment_method',
                        title: 'Pembayaran',
                        width: 90
                    }

                ]
            ]

        });

        // Inisialisasi tabel pembelian
        $('#reportPurchasesGrid').datagrid({

            width: '100%',
            height: 350,
            fitColumns: true,
            striped: true,
            nowrap: false,

            columns: [
                [

                    {
                        field: 'purchase_number',
                        title: 'Nomor Pembelian',
                        width: 130
                    },

                    {
                        field: 'purchase_date',
                        title: 'Tanggal',
                        width: 130
                    },

                    {
                        field: 'supplier_id',
                        title: 'ID Supplier',
                        width: 80
                    },

                    {
                        field: 'total_amount',
                        title: 'Total Pembelian',
                        width: 130,
                        formatter: function(value) {
                            return formatRupiah(value);
                        }
                    },

                    {
                        field: 'status',
                        title: 'Status',
                        width: 90
                    }

                ]
            ]

        });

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
                    $('#reportTopProducts').datagrid(
                        'loadData',
                        data.top_products || []
                    );

                    $('#reportSalesGrid').datagrid(
                        'loadData',
                        data.sales || []
                    );

                    $('#reportPurchasesGrid').datagrid(
                        'loadData',
                        data.purchases || []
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