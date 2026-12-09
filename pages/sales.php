<?php
if (!defined('PETSHOP_PAGE_ROUTER')) {
    http_response_code(404);
    exit;
}
?>
<section id="salesModule">
    <style>
        #salesModule {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            padding: 12px;
            box-sizing: border-box;
            color: #244b3d;
        }

        #salesModule *,
        #smSaleDialog * {
            box-sizing: border-box;
        }

        #salesModule .m-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            min-height: 52px;
            margin-bottom: 12px;
            padding: 8px 12px;
            border-radius: 10px;
            background: #245c4a;
            color: #fff;
        }

        #salesModule .m-title {
            color: #fff;
            font-size: 18px;
            font-weight: 700;
        }

        #salesModule .m-toolbar .easyui-linkbutton,
        #salesModule .m-toolbar .easyui-linkbutton .l-btn-text,
        #salesModule .m-toolbar .easyui-linkbutton .l-btn-icon {
            color: #fff !important;
        }

        #salesModule .sm-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.25fr) minmax(300px, .75fr);
            gap: 12px;
            align-items: start;
        }

        #salesModule .sm-main,
        #salesModule .sm-aside {
            min-width: 0;
        }

        #salesModule .sm-card {
            min-width: 0;
            margin-bottom: 12px;
            padding: 14px;
            border: 1px solid #e1e9e4;
            border-radius: 10px;
            background: #fff;
        }

        #salesModule .sm-card h2,
        #salesModule .sm-card h3 {
            margin: 0 0 12px;
            color: #244b3d;
        }

        #salesModule .sm-card h2 { font-size: 17px; }
        #salesModule .sm-card h3 { font-size: 15px; }

        #salesModule .sm-status,
        #salesModule .sm-state,
        #smSaleDialog .sm-dialog-message {
            min-height: 18px;
            margin: 7px 0 0;
            color: #36765c;
            font-size: 13px;
            line-height: 1.45;
        }

        #salesModule .sm-status.error,
        #salesModule .sm-state.error,
        #smSaleDialog .sm-dialog-message.error {
            color: #bd3737;
        }

        #salesModule .sm-sale-summary {
            margin-bottom: 13px;
            padding: 12px;
            border-radius: 8px;
            background: #f1f6f3;
            line-height: 1.55;
            overflow-wrap: anywhere;
        }

        #salesModule .sm-sale-summary strong {
            color: #245c4a;
        }

        #salesModule .sm-search-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 8px;
            align-items: center;
            margin-bottom: 10px;
        }

        #salesModule .sm-search-row .textbox {
            width: 100% !important;
            min-width: 0;
            max-width: 100%;
        }

        #salesModule .sm-selected-product {
            min-height: 44px;
            margin: 9px 0;
            padding: 10px;
            border-radius: 8px;
            background: #f6f8f6;
            color: #65766d;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        #salesModule .sm-quantity-row {
            display: grid;
            grid-template-columns: minmax(90px, 150px) minmax(0, 1fr);
            gap: 8px;
            align-items: end;
            margin: 10px 0 13px;
        }

        #salesModule .sm-field,
        #smSaleDialog .sm-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 0;
        }

        #salesModule .sm-field label,
        #smSaleDialog .sm-field label {
            font-size: 12px;
            font-weight: 700;
        }

        #salesModule .sm-field input,
        #smSaleDialog .sm-field select {
            width: 100%;
        }

        #salesModule .sm-primary,
        #salesModule .sm-secondary,
        #salesModule .sm-danger {
            min-height: 42px;
            padding: 9px 12px;
            border: 0;
            border-radius: 7px;
            cursor: pointer;
            font-size: 13px;
        }

        #salesModule .sm-primary {
            background: #245c4a;
            color: #fff;
        }

        #salesModule .sm-secondary {
            background: #eaf2ed;
            color: #245c4a;
        }

        #salesModule .sm-danger {
            background: #fce9e7;
            color: #a43d35;
        }

        #salesModule button:disabled {
            cursor: not-allowed;
            opacity: .55;
        }

        #salesModule .sm-product-card,
        #salesModule .sm-sale-card {
            min-width: 0;
            padding: 11px;
            background: #fff;
        }

        #salesModule .sm-product-card strong,
        #salesModule .sm-sale-card strong {
            display: block;
            color: #244b3d;
            overflow-wrap: anywhere;
        }

        #salesModule .sm-product-card p,
        #salesModule .sm-sale-card p {
            margin: 6px 0 0;
            color: #65766d;
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        #salesModule .sm-product-action,
        #salesModule .sm-sale-action {
            width: 100%;
            margin-top: 9px;
        }

        #salesModule .sm-sale-detail {
            display: flex;
            min-height: 44px;
            align-items: center;
            justify-content: center;
            border-radius: 7px;
            text-decoration: none;
        }

        #salesModule .sm-cart-item {
            padding: 12px 0;
            border-bottom: 1px solid #e8eee9;
        }

        #salesModule .sm-cart-item:last-child {
            border-bottom: 0;
        }

        #salesModule .sm-cart-head,
        #salesModule .sm-cart-controls,
        #salesModule .sm-total-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 9px;
        }

        #salesModule .sm-cart-head {
            align-items: flex-start;
        }

        #salesModule .sm-cart-name {
            min-width: 0;
            overflow-wrap: anywhere;
        }

        #salesModule .sm-cart-item p {
            margin: 5px 0;
            color: #65766d;
            font-size: 12px;
        }

        #salesModule .sm-cart-controls {
            justify-content: flex-start;
            flex-wrap: wrap;
            margin-top: 8px;
        }

        #salesModule .sm-qty-button {
            width: 42px;
            min-height: 42px;
            padding: 7px;
            border: 0;
            border-radius: 7px;
            background: #eaf2ed;
            color: #245c4a;
            font-size: 19px;
            cursor: pointer;
        }

        #salesModule .sm-qty-value {
            min-width: 40px;
            text-align: center;
            font-weight: 700;
        }

        #salesModule .sm-total-row {
            min-height: 38px;
            border-bottom: 1px solid #edf1ee;
        }

        #salesModule .sm-total-row:last-of-type {
            border-bottom: 0;
        }

        #salesModule .sm-grand-total {
            color: #245c4a;
            font-size: 20px;
        }

        #salesModule .sm-payment-field {
            margin-top: 12px;
        }

        #salesModule #smCheckout {
            width: 100%;
            min-height: 48px;
            margin-top: 13px;
            font-size: 15px;
            font-weight: 700;
        }

        #salesModule .sm-payment-method {
            margin: 10px 0;
            color: #65766d;
            font-size: 13px;
        }

        #smSaleDialog {
            padding: 16px;
            color: #244b3d;
        }

        #smSaleDialog .sm-dialog-form {
            display: grid;
            gap: 13px;
        }

        #smSaleDialog .sm-field select {
            width: 100%;
        }

        #smSaleDialog .sm-dialog-actions {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 6px;
        }

        #smSaleDialog .sm-dialog-actions button {
            min-height: 42px;
            padding: 9px 14px;
            border: 0;
            border-radius: 7px;
            cursor: pointer;
        }

        #smSaleDialog .sm-create {
            background: #245c4a;
            color: #fff;
        }

        #smSaleDialog .sm-cancel {
            background: #eaf2ed;
            color: #245c4a;
        }

        @media (max-width: 760px) {
            #salesModule {
                padding: 8px;
            }

            #salesModule .sm-layout {
                grid-template-columns: minmax(0, 1fr);
                gap: 0;
            }

            #salesModule .sm-card {
                padding: 11px;
            }

            #salesModule .sm-quantity-row {
                grid-template-columns: minmax(88px, 1fr) minmax(0, 1.5fr);
            }

            #smSaleDialog .sm-dialog-actions button {
                flex: 1;
            }
        }
    </style>

    <header class="m-toolbar">
        <div class="m-title">Kasir / Penjualan</div>
        <div class="m-right">
            <a href="javascript:void(0)"
                id="smNewSale"
                class="easyui-linkbutton"
                data-options="iconCls:'icon-add',plain:true">
                Transaksi Baru
            </a>
        </div>
    </header>

    <p id="smMessage" class="sm-status" role="status" aria-live="polite"></p>

    <div class="sm-layout">
        <div class="sm-main">
            <section class="sm-card">
                <h2>Kasir</h2>
                <div id="smSaleSummary" class="sm-sale-summary">
                    Belum ada transaksi aktif. Buat transaksi untuk mulai berjualan.
                </div>

                <h3>Pilih Produk</h3>
                <div class="sm-search-row">
                    <input id="smProductSearch"
                        class="easyui-textbox"
                        data-options="prompt:'Cari kode atau nama produk'"
                        style="width:100%">
                    <a href="javascript:void(0)"
                        id="smRefreshProducts"
                        class="easyui-linkbutton"
                        data-options="iconCls:'icon-reload'">
                        Refresh
                    </a>
                </div>

                <div class="sm-quantity-row">
                    <div class="sm-field">
                        <label for="smQuantity">Jumlah</label>
                        <input id="smQuantity"
                            type="text"
                            class="easyui-numberbox"
                            value="1"
                            data-options="min:1,precision:0"
                            style="width:100%">
                    </div>
                    <button id="smAddProduct" type="button" class="sm-primary" disabled>
                        Tambah ke Keranjang
                    </button>
                </div>

                <div id="smSelectedProduct" class="sm-selected-product">
                    Pilih produk dari daftar.
                </div>
                <p id="smProductState" class="sm-state">Memuat produk...</p>
                <div id="smProductListHost">
                    <div id="smProductList" style="width:100%"></div>
                </div>
            </section>

            <section class="sm-card">
                <h3>Keranjang</h3>
                <div id="smCartList">Belum ada transaksi aktif.</div>
            </section>
        </div>

        <aside class="sm-aside">
            <section class="sm-card">
                <h3>Ringkasan Pembayaran</h3>
                <div class="sm-total-row">
                    <span>Subtotal</span>
                    <strong id="smSubtotal">Rp0</strong>
                </div>

                <div class="sm-field sm-payment-field">
                    <label for="smDiscount">Diskon (Rp)</label>
                    <input id="smDiscount"
                        type="text"
                        class="easyui-numberbox"
                        value="0"
                        data-options="min:0,precision:2,groupSeparator:','"
                        style="width:100%">
                </div>

                <div class="sm-total-row" style="margin-top:10px">
                    <strong>Total Bayar</strong>
                    <strong id="smGrandTotal" class="sm-grand-total">Rp0</strong>
                </div>

                <p id="smPaymentMethod" class="sm-payment-method">Metode pembayaran: -</p>

                <div class="sm-field">
                    <label for="smPaid">Uang Diterima (Rp)</label>
                    <input id="smPaid"
                        type="text"
                        class="easyui-numberbox"
                        value="0"
                        data-options="min:0,precision:2,groupSeparator:','"
                        style="width:100%">
                </div>

                <div class="sm-total-row" style="margin-top:10px">
                    <span>Kembalian</span>
                    <strong id="smChange">Rp0</strong>
                </div>

                <p id="smPaymentState" class="sm-state" role="status" aria-live="polite"></p>
                <button id="smCheckout" type="button" class="sm-primary" disabled>
                    Selesaikan Pembayaran
                </button>
            </section>

            <section class="sm-card">
                <h3>Riwayat Penjualan</h3>
                <div class="sm-search-row">
                    <input id="smSalesSearch"
                        class="easyui-textbox"
                        data-options="prompt:'Cari invoice atau pelanggan'"
                        style="width:100%">
                    <a href="javascript:void(0)"
                        id="smRefreshSales"
                        class="easyui-linkbutton"
                        data-options="iconCls:'icon-reload'">
                        Refresh
                    </a>
                </div>
                <p id="smSalesState" class="sm-state">Memuat transaksi...</p>
                <div id="smSalesListHost">
                    <div id="smSalesList" style="width:100%"></div>
                </div>
            </section>
        </aside>
    </div>

    <div id="smSaleDialog"
        title="Buat Transaksi Penjualan"
        style="display:none">
        <form id="smSaleForm" class="sm-dialog-form" novalidate>
            <div class="sm-field">
                <label for="smCustomer">Pelanggan (opsional)</label>
                <select id="smCustomer" style="width:100%">
                    <option value="">Pelanggan umum</option>
                </select>
            </div>
            <div class="sm-field">
                <label for="smPayment">Metode Pembayaran *</label>
                <select id="smPayment" required style="width:100%">
                    <option value="">Pilih metode pembayaran</option>
                </select>
            </div>
            <p id="smDialogMessage" class="sm-dialog-message" role="status"></p>
            <div class="sm-dialog-actions">
                <button type="button" id="smCancelSale" class="sm-cancel">Batal</button>
                <button type="submit" id="smCreateSale" class="sm-create">Buat Transaksi</button>
            </div>
        </form>
    </div>
</section>

<script>
(function () {
    const root = document.getElementById('salesModule');
    if (!root || root.dataset.initialized === '1') return;
    root.dataset.initialized = '1';

    const jq = window.jQuery;
    const api = 'api/sales/';
    const $ = id => document.getElementById(id);
    const dialogElement = $('smSaleDialog');
    const saleForm = $('smSaleForm');
    const paymentMethods = [];

    let customers = [];
    let products = [];
    let sales = [];
    let activeSale = null;
    let items = [];
    let selectedProduct = null;
    let productSearchTimer = null;
    let salesSearchTimer = null;
    let creatingSale = false;
    let addingProduct = false;
    let checkoutInProgress = false;
    const busyDetails = new Set();

    function esc(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    function money(value) {
        return 'Rp' + Number(value || 0).toLocaleString('id-ID', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 2
        });
    }

    function paymentLabel(value) {
        const method = paymentMethods.find(item => item.value === value);
        if (method) return method.label;
        return ({ cash: 'Tunai', transfer: 'Transfer', qris: 'QRIS' })[value] || value || '-';
    }

    function showMessage(text, error) {
        const message = $('smMessage');
        message.textContent = text || '';
        message.classList.toggle('error', Boolean(error));
    }

    function showState(id, text, error) {
        const state = $(id);
        state.textContent = text || '';
        state.classList.toggle('error', Boolean(error));
    }

    async function request(url, options = {}) {
        const response = await fetch(url, {
            ...options,
            headers: {
                'Content-Type': 'application/json',
                ...(options.headers || {})
            }
        });

        let result;
        try {
            result = await response.json();
        } catch {
            throw new Error('Respons server bukan JSON. Periksa error PHP.');
        }

        if (!response.ok || result.success === false) {
            throw new Error(result.message || 'Permintaan gagal.');
        }

        return result;
    }

    function numberBoxValue(id) {
        const value = jq('#' + id).numberbox('textbox').val();
        return Number(String(value || '0').replace(/,/g, ''));
    }

    function textBoxValue(id) {
        const input = jq('#' + id).textbox('textbox')[0];
        return input && !input.classList.contains('textbox-prompt')
            ? String(input.value || '').trim()
            : '';
    }

    function isPaid(sale) {
        return Boolean(sale) && Number(sale.paid_amount) > 0;
    }

    function currentSubtotal() {
        return items.reduce((total, item) => total + Number(item.subtotal || 0), 0);
    }

    function renderSelectedProduct() {
        const selected = $('smSelectedProduct');
        if (!selectedProduct) {
            selected.textContent = activeSale
                ? 'Pilih produk dari daftar.'
                : 'Buat transaksi terlebih dahulu, lalu pilih produk.';
            $('smAddProduct').disabled = true;
            return;
        }

        selected.innerHTML =
            '<strong>' + esc(selectedProduct.product_name) + '</strong> — ' +
            esc(selectedProduct.product_code) + '<br>' +
            money(selectedProduct.selling_price) + ' · Stok tersedia: ' +
            Number(selectedProduct.stock) + ' ' + esc(selectedProduct.unit || '');
        $('smAddProduct').disabled =
            !activeSale || isPaid(activeSale) || Number(selectedProduct.stock) <= 0;
    }

    function setActiveControls() {
        const editable = Boolean(activeSale) && !isPaid(activeSale);
        jq('#smQuantity').numberbox(editable ? 'enable' : 'disable');
        jq('#smDiscount').numberbox(editable ? 'enable' : 'disable');
        jq('#smPaid').numberbox(editable ? 'enable' : 'disable');
        $('smAddProduct').disabled =
            !editable || !selectedProduct || Number(selectedProduct.stock) <= 0;
        $('smCheckout').disabled =
            !editable || items.length === 0 || checkoutInProgress;
        $('smCheckout').textContent = isPaid(activeSale)
            ? 'Pembayaran Selesai'
            : 'Selesaikan Pembayaran';
        renderSelectedProduct();
    }

    function renderActiveSale() {
        const summary = $('smSaleSummary');
        if (!activeSale) {
            summary.textContent =
                'Belum ada transaksi aktif. Buat transaksi untuk mulai berjualan.';
            $('smCartList').textContent = 'Belum ada transaksi aktif.';
            $('smPaymentMethod').textContent = 'Metode pembayaran: -';
            jq('#smDiscount').numberbox('setValue', 0);
            jq('#smPaid').numberbox('setValue', 0);
            renderSelectedProduct();
            setActiveControls();
            updatePaymentSummary();
            return;
        }

        const status = isPaid(activeSale) ? 'Pembayaran selesai' : 'Menunggu pembayaran';
        summary.innerHTML =
            '<strong>Invoice: ' + esc(activeSale.invoice_number) + '</strong><br>' +
            'Pelanggan: ' + esc(activeSale.customer_name || 'Pelanggan umum') + '<br>' +
            'Kasir: ' + esc(activeSale.cashier_name || '-') + '<br>' +
            'Metode: ' + esc(paymentLabel(activeSale.payment_method)) + '<br>' +
            'Status: ' + status;
        $('smPaymentMethod').textContent =
            'Metode pembayaran: ' + paymentLabel(activeSale.payment_method);
        jq('#smDiscount').numberbox('setValue', Number(activeSale.discount || 0));
        jq('#smPaid').numberbox('setValue', Number(activeSale.paid_amount || 0));
        renderCart();
        updatePaymentSummary();
        setActiveControls();
    }

    function renderProductCard(value, product) {
        const stock = Number(product.stock);
        const unavailable = !activeSale || isPaid(activeSale) || stock <= 0;
        return `
            <article class="sm-product-card">
                <strong>${esc(product.product_name)}</strong>
                <p>Kode: ${esc(product.product_code)} · Satuan: ${esc(product.unit || 'pcs')}</p>
                <p>Harga jual: ${money(product.selling_price)} · Stok: ${stock}</p>
                <button type="button"
                    class="sm-secondary sm-product-action"
                    data-action="select-product"
                    data-id="${Number(product.product_id)}"
                    ${unavailable ? 'disabled' : ''}>
                    ${stock <= 0 ? 'Stok Habis' : 'Pilih Produk'}
                </button>
            </article>
        `;
    }

    function renderSaleCard(value, sale) {
        const paid = isPaid(sale);
        const saleId = Number(sale.sale_id);
        const detailLink = Number.isSafeInteger(saleId) && saleId > 0
            ? `<a class="sm-secondary sm-sale-action sm-sale-detail"
                href="index.php?page=sale-details&amp;sale_id=${saleId}">
                Lihat detail penjualan
            </a>`
            : '<p class="sm-state error">ID transaksi tidak valid; detail tidak tersedia.</p>';
        return `
            <article class="sm-sale-card">
                <strong>${esc(sale.invoice_number)}</strong>
                <p>Tanggal: ${esc(sale.sale_date || '-')}</p>
                <p>Pelanggan: ${esc(sale.customer_name || 'Pelanggan umum')}</p>
                <p>Metode: ${esc(paymentLabel(sale.payment_method))}</p>
                <p>Total: ${money(sale.grand_total)} · ${paid ? 'Lunas' : 'Belum dibayar'}</p>
                <button type="button"
                    class="sm-secondary sm-sale-action"
                    data-action="select-sale"
                    data-id="${Number(sale.sale_id)}">
                    ${paid ? 'Lihat Transaksi' : 'Lanjutkan Transaksi'}
                </button>
                ${detailLink}
            </article>
        `;
    }

    function renderCart() {
        const cart = $('smCartList');
        if (!activeSale) {
            cart.textContent = 'Belum ada transaksi aktif.';
            return;
        }

        if (!items.length) {
            cart.innerHTML = '<p class="sm-state">Keranjang masih kosong. Pilih produk untuk memulai.</p>';
            return;
        }

        const locked = isPaid(activeSale);
        cart.innerHTML = items.map(item => `
            <article class="sm-cart-item">
                <div class="sm-cart-head">
                    <div class="sm-cart-name">
                        <strong>${esc(item.product_name)}</strong>
                        <p>Kode: ${esc(item.product_code)} · ${money(item.selling_price)} per ${esc(item.unit || 'pcs')}</p>
                    </div>
                    <strong>${money(item.subtotal)}</strong>
                </div>
                <div class="sm-cart-controls">
                    <button type="button" class="sm-qty-button"
                        aria-label="Kurangi jumlah ${esc(item.product_name)}"
                        data-action="decrease"
                        data-id="${Number(item.sale_detail_id)}"
                        ${locked || Number(item.quantity) <= 1 ? 'disabled' : ''}>−</button>
                    <span class="sm-qty-value">${Number(item.quantity)}</span>
                    <button type="button" class="sm-qty-button"
                        aria-label="Tambah jumlah ${esc(item.product_name)}"
                        data-action="increase"
                        data-id="${Number(item.sale_detail_id)}"
                        ${locked ? 'disabled' : ''}>+</button>
                    <button type="button" class="sm-danger"
                        data-action="remove-item"
                        data-id="${Number(item.sale_detail_id)}"
                        ${locked ? 'disabled' : ''}>Hapus</button>
                </div>
            </article>
        `).join('');
    }

    function updatePaymentSummary() {
        const subtotal = currentSubtotal();
        const discount = numberBoxValue('smDiscount');
        const paid = numberBoxValue('smPaid');
        const validDiscount = Number.isFinite(discount) && discount >= 0 && discount <= subtotal;
        const grandTotal = validDiscount ? Math.max(0, subtotal - discount) : 0;
        const change = Math.max(0, paid - grandTotal);

        $('smSubtotal').textContent = money(subtotal);
        $('smGrandTotal').textContent = money(grandTotal);
        $('smChange').textContent = money(change);

        let message = '';
        let error = false;
        if (!activeSale) {
            message = 'Buat transaksi untuk mengaktifkan pembayaran.';
        } else if (isPaid(activeSale)) {
            message = 'Transaksi ini sudah dibayar.';
        } else if (!items.length) {
            message = 'Tambahkan barang ke keranjang terlebih dahulu.';
        } else if (!validDiscount) {
            message = 'Diskon tidak boleh melebihi subtotal.';
            error = true;
        } else if (grandTotal <= 0) {
            message = 'Total pembayaran harus lebih dari Rp0.';
            error = true;
        } else if (paid < grandTotal) {
            message = 'Uang diterima masih kurang ' + money(grandTotal - paid) + '.';
        }
        showState('smPaymentState', message, error);
        $('smCheckout').disabled =
            !activeSale || isPaid(activeSale) || !items.length || checkoutInProgress;
    }

    async function loadOptions() {
        const result = await request(api + 'options.php');
        customers = Array.isArray(result.data.customers) ? result.data.customers : [];
        paymentMethods.splice(0, paymentMethods.length,
            ...(Array.isArray(result.data.payment_methods)
                ? result.data.payment_methods
                : [])
        );

        jq('#smCustomer').combobox('loadData', [{
            customer_id: '',
            customer_label: 'Pelanggan umum'
        }].concat(customers.map(customer => ({
            customer_id: String(customer.customer_id),
            customer_label: customer.customer_name +
                (customer.phone ? ' — ' + customer.phone : '')
        }))));

        jq('#smPayment').combobox('loadData', paymentMethods.map(method => ({
            value: method.value,
            label: method.label
        })));
        jq('#smPayment').combobox('setValue', paymentMethods[0]
            ? paymentMethods[0].value
            : '');
    }

    async function loadProducts(keyword) {
        const query = keyword === undefined
            ? textBoxValue('smProductSearch')
            : keyword;
        showState('smProductState', 'Memuat produk...', false);

        try {
            const result = await request(
                api + 'details/products.php?q=' + encodeURIComponent(query)
            );
            products = Array.isArray(result.data) ? result.data : [];
            if (selectedProduct) {
                selectedProduct = products.find(product =>
                    Number(product.product_id) === Number(selectedProduct.product_id)
                ) || null;
            }

            jq('#smProductList').datalist('loadData', {
                total: products.length,
                rows: products
            });
            $('smProductListHost').style.display = products.length ? 'block' : 'none';
            showState(
                'smProductState',
                products.length ? products.length + ' produk ditemukan.' : 'Produk tidak ditemukan.',
                false
            );
            renderSelectedProduct();
            setActiveControls();
        } catch (error) {
            products = [];
            selectedProduct = null;
            jq('#smProductList').datalist('loadData', { total: 0, rows: [] });
            $('smProductListHost').style.display = 'none';
            showState('smProductState', error.message, true);
            console.error(error);
        }
    }

    async function loadSales(searchValue) {
        const keyword = searchValue === undefined
            ? textBoxValue('smSalesSearch')
            : searchValue;
        showState('smSalesState', 'Memuat transaksi...', false);

        try {
            const result = await request(
                api + 'index.php?q=' + encodeURIComponent(keyword)
            );
            sales = Array.isArray(result.data) ? result.data : [];
            jq('#smSalesList').datalist('loadData', {
                total: sales.length,
                rows: sales
            });
            $('smSalesListHost').style.display = sales.length ? 'block' : 'none';
            showState(
                'smSalesState',
                sales.length
                    ? sales.length + ' transaksi ditampilkan.'
                    : keyword
                        ? 'Transaksi tidak ditemukan.'
                        : 'Belum ada transaksi penjualan.',
                false
            );
        } catch (error) {
            sales = [];
            jq('#smSalesList').datalist('loadData', { total: 0, rows: [] });
            $('smSalesListHost').style.display = 'none';
            showState('smSalesState', error.message, true);
            console.error(error);
        }
    }

    async function loadActiveSale(saleId) {
        try {
            const result = await request(
                api + 'details/index.php?sale_id=' + encodeURIComponent(saleId)
            );
            activeSale = result.data.sale;
            items = Array.isArray(result.data.items) ? result.data.items : [];
            selectedProduct = null;
            jq('#smQuantity').numberbox('setValue', 1);
            renderActiveSale();
            jq('#smProductList').datalist('loadData', {
                total: products.length,
                rows: products
            });
            return true;
        } catch (error) {
            showMessage(error.message, true);
            console.error(error);
            return false;
        }
    }

    function resetSaleForm() {
        saleForm.reset();
        jq('#smCustomer').combobox('setValue', '');
        jq('#smPayment').combobox('setValue', paymentMethods[0]
            ? paymentMethods[0].value
            : '');
        $('smDialogMessage').textContent = '';
        $('smDialogMessage').classList.remove('error');
    }

    function openSaleDialog() {
        if (activeSale && !isPaid(activeSale)) {
            showMessage(
                'Selesaikan transaksi ' + activeSale.invoice_number +
                    ' terlebih dahulu, atau lanjutkan dari riwayat.',
                true
            );
            return;
        }

        resetSaleForm();
        jq(dialogElement).dialog('open');
        jq(dialogElement).dialog('center');
    }

    function selectProduct(productId) {
        if (!activeSale) {
            showMessage('Buat transaksi terlebih dahulu sebelum memilih produk.', true);
            return;
        }
        if (isPaid(activeSale)) {
            showMessage('Transaksi sudah dibayar dan tidak dapat diubah.', true);
            return;
        }

        selectedProduct = products.find(product =>
            Number(product.product_id) === Number(productId)
        ) || null;
        if (!selectedProduct || Number(selectedProduct.stock) <= 0) {
            showMessage('Produk tidak tersedia atau stoknya habis.', true);
            renderSelectedProduct();
            return;
        }

        jq('#smQuantity').numberbox('setValue', 1);
        showMessage('', false);
        renderSelectedProduct();
        setActiveControls();
    }

    async function addProduct() {
        if (addingProduct) return;
        if (!activeSale || isPaid(activeSale)) {
            showMessage('Buat transaksi yang belum dibayar terlebih dahulu.', true);
            return;
        }
        if (!selectedProduct) {
            showMessage('Pilih produk terlebih dahulu.', true);
            return;
        }

        const quantity = numberBoxValue('smQuantity');
        if (!Number.isInteger(quantity) || quantity <= 0) {
            showMessage('Jumlah barang harus bilangan bulat lebih dari 0.', true);
            return;
        }

        addingProduct = true;
        $('smAddProduct').disabled = true;
        $('smAddProduct').textContent = 'Menambahkan...';
        try {
            const result = await request(api + 'details/add.php', {
                method: 'POST',
                body: JSON.stringify({
                    sale_id: Number(activeSale.sale_id),
                    product_id: Number(selectedProduct.product_id),
                    quantity: quantity
                })
            });
            const saleId = Number(activeSale.sale_id);
            const loaded = await loadActiveSale(saleId);
            await loadProducts();
            showMessage(
                loaded
                    ? result.message
                    : result.message + ' Namun keranjang gagal diperbarui.',
                !loaded
            );
        } catch (error) {
            showMessage(error.message, true);
            console.error(error);
        } finally {
            addingProduct = false;
            $('smAddProduct').textContent = 'Tambah ke Keranjang';
            setActiveControls();
        }
    }

    async function updateItemQuantity(detailId, delta) {
        if (!activeSale || isPaid(activeSale) || busyDetails.has(detailId)) return;
        const item = items.find(row =>
            Number(row.sale_detail_id) === Number(detailId)
        );
        if (!item) return;

        const quantity = Number(item.quantity) + delta;
        if (!Number.isInteger(quantity) || quantity <= 0) return;
        busyDetails.add(detailId);

        try {
            const result = await request(api + 'details/update.php', {
                method: 'POST',
                body: JSON.stringify({
                    sale_detail_id: Number(detailId),
                    quantity: quantity
                })
            });
            const loaded = await loadActiveSale(activeSale.sale_id);
            showMessage(
                loaded
                    ? result.message
                    : result.message + ' Namun keranjang gagal diperbarui.',
                !loaded
            );
        } catch (error) {
            showMessage(error.message, true);
            console.error(error);
        } finally {
            busyDetails.delete(detailId);
        }
    }

    async function removeItem(detailId) {
        if (!activeSale || isPaid(activeSale) || busyDetails.has(detailId)) return;
        const item = items.find(row =>
            Number(row.sale_detail_id) === Number(detailId)
        );
        if (!item || !window.confirm(
            'Hapus ' + item.product_name + ' dari keranjang?'
        )) return;
        busyDetails.add(detailId);

        try {
            const result = await request(api + 'details/delete.php', {
                method: 'POST',
                body: JSON.stringify({ sale_detail_id: Number(detailId) })
            });
            const loaded = await loadActiveSale(activeSale.sale_id);
            showMessage(
                loaded
                    ? result.message
                    : result.message + ' Namun keranjang gagal diperbarui.',
                !loaded
            );
        } catch (error) {
            showMessage(error.message, true);
            console.error(error);
        } finally {
            busyDetails.delete(detailId);
        }
    }

    async function selectSale(saleId) {
        if (activeSale &&
            !isPaid(activeSale) &&
            Number(activeSale.sale_id) !== Number(saleId) &&
            !window.confirm(
                'Transaksi aktif belum dibayar. Pindah transaksi? Draft akan tetap tersimpan.'
            )) return;

        if (await loadActiveSale(saleId)) {
            showMessage('Transaksi berhasil dimuat.', false);
        }
    }

    saleForm.addEventListener('submit', async function (event) {
        event.preventDefault();
        if (creatingSale) return;

        if (!jq(this).form('validate')) {
            $('smDialogMessage').textContent = 'Pilih metode pembayaran yang valid.';
            $('smDialogMessage').classList.add('error');
            return;
        }

        const customerId = jq('#smCustomer').combobox('getValue');
        const paymentMethod = jq('#smPayment').combobox('getValue');
        if (!paymentMethod) {
            $('smDialogMessage').textContent = 'Metode pembayaran wajib dipilih.';
            $('smDialogMessage').classList.add('error');
            return;
        }

        creatingSale = true;
        $('smCreateSale').disabled = true;
        $('smCreateSale').textContent = 'Membuat...';
        try {
            const result = await request(api + 'create.php', {
                method: 'POST',
                body: JSON.stringify({
                    customer_id: customerId || null,
                    payment_method: paymentMethod
                })
            });

            jq(dialogElement).dialog('close');
            resetSaleForm();
            const saleId = Number(result.data.sale_id);
            const loaded = await loadActiveSale(saleId);
            await loadSales();
            showMessage(
                loaded
                    ? result.message + ' Invoice: ' + result.data.invoice_number
                    : result.message + ' Invoice: ' + result.data.invoice_number +
                        '. Pilih transaksi ini dari riwayat untuk memuat ulang.',
                !loaded
            );
        } catch (error) {
            $('smDialogMessage').textContent = error.message;
            $('smDialogMessage').classList.add('error');
            console.error(error);
        } finally {
            creatingSale = false;
            $('smCreateSale').disabled = false;
            $('smCreateSale').textContent = 'Buat Transaksi';
        }
    });

    $('smCancelSale').addEventListener('click', function () {
        jq(dialogElement).dialog('close');
        resetSaleForm();
    });

    root.addEventListener('input', function (event) {
        const target = event.target;
        if (target === jq('#smProductSearch').textbox('textbox')[0]) {
            clearTimeout(productSearchTimer);
            selectedProduct = null;
            renderSelectedProduct();
            productSearchTimer = setTimeout(
                () => loadProducts(String(target.value || '').trim()),
                250
            );
        } else if (target === jq('#smSalesSearch').textbox('textbox')[0]) {
            clearTimeout(salesSearchTimer);
            const keyword = String(target.value || '').trim();
            salesSearchTimer = setTimeout(() => loadSales(keyword), 250);
        }
    });

    root.addEventListener('click', async function (event) {
        const action = event.target.closest('button[data-action]');
        if (action) {
            const id = Number(action.dataset.id);
            if (action.dataset.action === 'select-product') {
                selectProduct(id);
                return;
            }
            if (action.dataset.action === 'select-sale') {
                await selectSale(id);
                return;
            }
            if (action.dataset.action === 'increase') {
                await updateItemQuantity(id, 1);
                return;
            }
            if (action.dataset.action === 'decrease') {
                await updateItemQuantity(id, -1);
                return;
            }
            if (action.dataset.action === 'remove-item') {
                await removeItem(id);
                return;
            }
        }

        if (event.target.closest('#smNewSale')) {
            openSaleDialog();
        } else if (event.target.closest('#smRefreshProducts')) {
            await loadProducts();
        } else if (event.target.closest('#smRefreshSales')) {
            await loadSales();
        } else if (event.target.closest('#smAddProduct')) {
            await addProduct();
        } else if (event.target.closest('#smCheckout')) {
            await checkout();
        }
    });

    async function checkout() {
        if (checkoutInProgress || !activeSale || isPaid(activeSale)) return;
        if (!items.length) {
            showMessage('Keranjang masih kosong.', true);
            return;
        }

        const subtotal = currentSubtotal();
        const discount = numberBoxValue('smDiscount');
        const paidAmount = numberBoxValue('smPaid');
        if (!Number.isFinite(discount) || discount < 0 || discount > subtotal) {
            showMessage('Diskon tidak boleh melebihi subtotal.', true);
            return;
        }

        const grandTotal = Math.round((subtotal - discount) * 100) / 100;
        if (grandTotal <= 0) {
            showMessage('Total pembayaran harus lebih dari Rp0.', true);
            return;
        }
        if (!Number.isFinite(paidAmount) || paidAmount < grandTotal) {
            showMessage(
                'Uang diterima masih kurang dari total pembayaran ' +
                    money(grandTotal) + '.',
                true
            );
            return;
        }

        if (!window.confirm(
            'Selesaikan invoice ' + activeSale.invoice_number +
                ' sebesar ' + money(grandTotal) + '?'
        )) return;

        checkoutInProgress = true;
        $('smCheckout').disabled = true;
        $('smCheckout').textContent = 'Memproses pembayaran...';
        const saleId = Number(activeSale.sale_id);
        try {
            const result = await request(api + 'checkout.php', {
                method: 'POST',
                body: JSON.stringify({
                    sale_id: saleId,
                    discount: discount,
                    paid_amount: paidAmount
                })
            });

            const loaded = await loadActiveSale(saleId);
            await loadSales();
            await loadProducts();
            showMessage(
                result.message + ' Kembalian: ' +
                    money(result.data.change_amount) +
                    (loaded ? '' : ' Transaksi selesai, tetapi ringkasan gagal diperbarui.'),
                !loaded
            );
        } catch (error) {
            showMessage(error.message, true);
            await loadActiveSale(saleId);
            await loadSales();
            await loadProducts();
            console.error(error);
        } finally {
            checkoutInProgress = false;
            setActiveControls();
        }
    }

    function updatePaymentSummaryFromWidgets() {
        if (!activeSale) {
            updatePaymentSummary();
            return;
        }
        updatePaymentSummary();
    }

    async function init() {
        if (!jq || !jq.fn.datalist || !jq.fn.dialog ||
            !jq.fn.combobox || !jq.fn.numberbox || !jq.fn.textbox || !jq.fn.form) {
            showMessage('Komponen JEasyUI Mobile tidak tersedia.', true);
            showState('smProductState', 'Kasir tidak dapat diinisialisasi.', true);
            showState('smSalesState', 'Riwayat tidak dapat diinisialisasi.', true);
            return;
        }

        try {
            jq.parser.parse(root);

            jq('#smCustomer').combobox({
                valueField: 'customer_id',
                textField: 'customer_label',
                editable: false,
                panelHeight: 'auto',
                width: '100%'
            });

            jq('#smPayment').combobox({
                valueField: 'value',
                textField: 'label',
                editable: false,
                panelHeight: 'auto',
                width: '100%',
                required: true
            });

            jq('#smQuantity').numberbox({
                min: 1,
                precision: 0,
                width: '100%'
            });

            jq('#smDiscount').numberbox({
                min: 0,
                precision: 2,
                groupSeparator: ',',
                width: '100%',
                onChange: updatePaymentSummaryFromWidgets
            });

            jq('#smPaid').numberbox({
                min: 0,
                precision: 2,
                groupSeparator: ',',
                width: '100%',
                onChange: updatePaymentSummaryFromWidgets
            });

            jq('#smProductList').datalist({
                width: '100%',
                height: 'auto',
                border: false,
                lines: true,
                singleSelect: true,
                valueField: 'product_id',
                textField: 'product_name',
                textFormatter: renderProductCard
            });

            jq('#smSalesList').datalist({
                width: '100%',
                height: 'auto',
                border: false,
                lines: true,
                singleSelect: true,
                valueField: 'sale_id',
                textField: 'invoice_number',
                textFormatter: renderSaleCard
            });

            jq(dialogElement).dialog({
                title: 'Buat Transaksi Penjualan',
                width: Math.min(window.innerWidth - 24, 520),
                height: 'auto',
                closed: true,
                modal: true,
                resizable: false,
                draggable: false,
                shadow: true
            });

            jq('#smDiscount').numberbox('textbox')
                .on('input', updatePaymentSummaryFromWidgets);
            jq('#smPaid').numberbox('textbox')
                .on('input', updatePaymentSummaryFromWidgets);

            await loadOptions();
            await loadProducts('');
            await loadSales();
            setActiveControls();
            updatePaymentSummary();

            const initialSaleId = Number(
                new URLSearchParams(window.location.search).get('sale_id') || 0
            );
            if (initialSaleId > 0) {
                await loadActiveSale(initialSaleId);
            }
        } catch (error) {
            showMessage(error.message, true);
            showState('smProductState', 'Gagal memuat data kasir.', true);
            showState('smSalesState', 'Gagal memuat riwayat penjualan.', true);
            console.error(error);
        }
    }

    init();
})();
</script>
