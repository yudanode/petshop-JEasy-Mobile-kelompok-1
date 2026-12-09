<?php
if (!defined('PETSHOP_PAGE_ROUTER')) {
    http_response_code(404);
    exit;
}
?>
<section id="saleDetailsModule">
<style>
#saleDetailsModule { padding:16px; color:#244b3d; }
#saleDetailsModule .sd-card {
    background:#fff; border:1px solid #e0e8e3; border-radius:14px;
    padding:16px; margin-bottom:14px;
}
#saleDetailsModule h2, #saleDetailsModule h3 { margin:0 0 10px; }
#saleDetailsModule .sd-muted { color:#6a7d73; font-size:13px; }
#saleDetailsModule .sd-row-head {
    display:flex; align-items:flex-start; justify-content:space-between; gap:12px;
}
#saleDetailsModule .sd-row p { margin:5px 0; font-size:13px; color:#65766d; }
#saleDetailsModule .sd-total {
    display:flex; justify-content:space-between; gap:12px;
    padding:8px 0; border-bottom:1px solid #edf1ee;
}
#saleDetailsModule .sd-total:last-child { border-bottom:0; }
#saleDetailsModule .sd-grand { font-size:20px; font-weight:700; color:#245e4b; }
#saleDetailsModule .sd-status {
    display:inline-block; padding:5px 9px; border-radius:20px;
    background:#fff3d8; color:#8a5a00; font-size:12px;
}
#saleDetailsModule .sd-status.done { background:#e3f4e9; color:#21643d; }
#saleDetailsModule,
#saleDetailsModule * { box-sizing:border-box; }
#saleDetailsModule { width:100%; max-width:100%; min-width:0; }
#saleDetailsModule .sd-toolbar {
    display:flex; align-items:center; justify-content:space-between; gap:8px;
    margin-bottom:12px; padding:10px 12px; border-radius:10px;
    background:#245c4a; color:#fff;
}
#saleDetailsModule .sd-toolbar strong { font-size:16px; }
#saleDetailsModule .sd-toolbar .easyui-linkbutton,
#saleDetailsModule .sd-toolbar .easyui-linkbutton .l-btn-text,
#saleDetailsModule .sd-toolbar .easyui-linkbutton .l-btn-icon { color:#fff !important; }
#saleDetailsModule .sd-state { margin:9px 0 0; color:#36765c; font-size:13px; line-height:1.5; }
#saleDetailsModule .sd-state.error,
#saleDetailsModule .sd-message.error { color:#bd3737; }
#saleDetailsModule .sd-field { display:flex; flex-direction:column; gap:6px; min-width:0; margin-top:11px; }
#saleDetailsModule .sd-field label { margin:0; }
#saleDetailsModule .sd-item { min-width:0; padding:13px; background:#fff; overflow-wrap:anywhere; }
#saleDetailsModule .sd-item p { margin:6px 0; color:#65766d; font-size:13px; }
#saleDetailsModule .sd-total strong { overflow-wrap:anywhere; }
#saleDetailsModule .sd-card h3 { margin-top:0; }
#saleDetailsModule .sd-back,
#saleDetailsModule .sd-refresh { min-height:40px; }
@media(min-width:760px) {
    #saleDetailsModule .sd-layout {
        display:grid; grid-template-columns:minmax(0,1.2fr) minmax(280px,.8fr);
        gap:14px; align-items:start;
    }
}
@media(max-width:600px) {
    #saleDetailsModule { padding:10px; }
    #saleDetailsModule .sd-card { padding:13px; }
}
</style>

<div class="sd-toolbar">
    <a href="javascript:void(0)" id="sdBack" class="easyui-linkbutton sd-back"
        data-options="plain:true,outline:true,iconCls:'icon-back'">
        Kembali
    </a>
    <strong>Detail Penjualan</strong>
    <a href="javascript:void(0)" id="sdRefresh" class="easyui-linkbutton sd-refresh"
        data-options="plain:true,outline:true,iconCls:'icon-reload'">
        Muat ulang
    </a>
</div>
<p id="sdPageState" class="sd-state" role="status" aria-live="polite">Memuat transaksi...</p>

<div class="sd-card">
    <h2>Informasi Transaksi</h2>
    <div id="sdInvoice" class="sd-muted">Memuat transaksi...</div>
    <div id="sdStatus" style="margin-top:8px"></div>
</div>

<div class="sd-layout">
    <div>
        <div class="sd-card">
            <h3>Produk Terjual</h3>
            <p id="sdItemsState" class="sd-state" role="status" aria-live="polite">
                Memuat detail barang...
            </p>
            <div id="sdItemsHost" style="width:100%">
                <div id="sdItems" class="easyui-datalist" style="width:100%"></div>
            </div>
        </div>
    </div>

    <div>
        <div class="sd-card">
            <h3>Ringkasan Pembayaran</h3>
            <div class="sd-total"><span>Subtotal</span><strong id="sdSubtotal">Rp0</strong></div>
            <div class="sd-total"><span>Diskon</span><strong id="sdDiscount">Rp0</strong></div>

            <div class="sd-total" style="margin-top:10px">
                <strong>Total Bayar</strong>
                <strong class="sd-grand" id="sdGrandTotal">Rp0</strong>
            </div>

            <div class="sd-muted" id="sdPaymentMethod" style="margin-top:8px">Metode pembayaran: -</div>
            <div class="sd-total" style="margin-top:10px">
                <span>Uang Diterima</span>
                <strong id="sdPaid">Rp0</strong>
            </div>

            <div class="sd-total" style="margin-top:10px">
                <span>Kembalian</span>
                <strong id="sdChange">Rp0</strong>
            </div>
        </div>
    </div>
</div>
</section>

<script>
(function () {
    const root = document.getElementById('saleDetailsModule');
    if (!root || root.dataset.initialized === '1') return;
    root.dataset.initialized = '1';

    const jq = window.jQuery;
    const params = new URLSearchParams(window.location.search);
    const saleId = Number(params.get('sale_id') || 0);
    const api = 'api/sales/';
    let sale = null;
    let items = [];

    const itemBox = root.querySelector('#sdItems');
    const itemHost = root.querySelector('#sdItemsHost');

    function esc(value) {
        return String(value ?? '').replace(/[&<>"']/g, c => ({
            '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#039;'
        })[c]);
    }

    function money(value) {
        return 'Rp' + Number(value || 0).toLocaleString('id-ID');
    }

    function paymentLabel(value) {
        return ({cash:'Tunai', transfer:'Transfer', qris:'QRIS'})[value] || value || '-';
    }

    function showState(id, text, error) {
        const element = root.querySelector('#' + id);
        element.textContent = text || '';
        element.classList.toggle('error', Boolean(error));
    }

    async function request(url) {
        const response = await fetch(url);

        let result;
        try { result = await response.json(); }
        catch { throw new Error('Respons server bukan JSON. Periksa error PHP.'); }

        if (!response.ok || result.success === false) {
            throw new Error(result.message || 'Permintaan gagal.');
        }
        return result;
    }

    function isPaid() {
        return !!sale && Number(sale.paid_amount) > 0;
    }

    async function loadSale() {
        if (!Number.isInteger(saleId) || saleId <= 0) {
            throw new Error('ID transaksi tidak ditemukan pada URL.');
        }

        const result = await request(
            api + 'details/index.php?sale_id=' + encodeURIComponent(saleId)
        );

        if (!result.data || !result.data.sale) {
            throw new Error('Data transaksi tidak tersedia.');
        }
        sale = result.data.sale;
        items = Array.isArray(result.data.items) ? result.data.items : [];

        root.querySelector('#sdInvoice').innerHTML =
            '<strong>' + esc(sale.invoice_number) + '</strong>' +
            '<br>Tanggal: ' + esc(sale.sale_date) +
            '<br>Pelanggan: ' + esc(sale.customer_name || 'Pelanggan umum') +
            '<br>Kasir: ' + esc(sale.cashier_name || '-');

        root.querySelector('#sdPaymentMethod').textContent =
            'Metode pembayaran: ' + paymentLabel(sale.payment_method);

        root.querySelector('#sdStatus').innerHTML = isPaid()
            ? '<span class="sd-status done">Pembayaran selesai</span>'
            : '<span class="sd-status">Menunggu pembayaran</span>';

        renderItems();
        renderSummary();
    }

    function renderDetailCard(value, item) {
        return `
            <article class="sd-item">
                <div class="sd-row-head">
                    <div>
                        <strong>${esc(item.product_name)}</strong>
                        <p>Kode: ${esc(item.product_code)} · Satuan: ${esc(item.unit || 'pcs')}</p>
                        <p>Jumlah: ${Number(item.quantity)}</p>
                        <p>Harga jual: ${money(item.selling_price)}</p>
                    </div>
                    <strong>Subtotal: ${money(item.subtotal)}</strong>
                </div>
            </article>
        `;
    }

    function renderItems() {
        jq('#sdItems').datalist('loadData', {
            total: items.length,
            rows: items
        });
        itemHost.style.display = items.length ? 'block' : 'none';
        showState(
            'sdItemsState',
            items.length ? '' : 'Belum ada barang pada transaksi ini.',
            false
        );
    }

    function renderSummary() {
        root.querySelector('#sdSubtotal').textContent =
            money(sale && sale.total_amount);
        root.querySelector('#sdDiscount').textContent =
            money(sale && sale.discount);
        root.querySelector('#sdGrandTotal').textContent =
            money(sale && sale.grand_total);
        root.querySelector('#sdPaid').textContent =
            money(sale && sale.paid_amount);
        root.querySelector('#sdChange').textContent =
            money(sale && sale.change_amount);
    }

    root.querySelector('#sdBack').addEventListener('click', function () {
        window.location.href = 'index.php?page=sales';
    });

    root.querySelector('#sdRefresh').addEventListener('click', loadPage);

    async function loadPage() {
        if (!Number.isInteger(saleId) || saleId <= 0) {
            sale = null;
            items = [];
            itemBox.textContent = '';
            itemHost.style.display = 'none';
            root.querySelector('#sdInvoice').textContent =
                'Belum ada transaksi yang dipilih.';
            root.querySelector('#sdStatus').textContent = '';
            renderSummary();
            showState(
                'sdItemsState',
                'Pilih transaksi melalui menu Kasir untuk melihat rincian barang.',
                false
            );
            showState(
                'sdPageState',
                'Pilih transaksi melalui Kasir. Tautan detail hanya tersedia pada transaksi dengan ID valid.',
                false
            );
            return;
        }

        showState('sdPageState', 'Memuat transaksi...', false);
        try {
            await loadSale();
            showState('sdPageState', 'Detail transaksi berhasil dimuat.', false);
        } catch (error) {
            sale = null;
            items = [];
            root.querySelector('#sdInvoice').textContent =
                'Transaksi tidak ditemukan atau gagal dimuat.';
            root.querySelector('#sdStatus').textContent = '';
            renderItems();
            renderSummary();
            showState('sdPageState', error.message, true);
            console.error(error);
        }
    }

    async function init() {
        try {
            if (!jq || !jq.fn.datalist || !jq.fn.linkbutton) {
                throw new Error('Komponen jQuery EasyUI Mobile tidak tersedia.');
            }

            jq('#sdItems').datalist({
                width: '100%',
                height: 'auto',
                border: false,
                lines: true,
                singleSelect: true,
                valueField: 'sale_detail_id',
                textField: 'product_name',
                textFormatter: renderDetailCard
            });

            jq('#sdBack').linkbutton();
            jq('#sdRefresh').linkbutton();
            await loadPage();
        } catch (error) {
            sale = null;
            items = [];
            itemBox.textContent = '';
            itemHost.style.display = 'none';
            root.querySelector('#sdInvoice').textContent =
                'Transaksi tidak ditemukan atau gagal dimuat.';
            root.querySelector('#sdStatus').textContent = '';
            renderSummary();
            showState('sdPageState', error.message, true);
            console.error(error);
        }
    }

    init();
})();
</script>
