<?php
if (!defined('PETSHOP_PAGE_ROUTER')) {
    http_response_code(404);
    exit;
}
?>
<section id="purchaseModule">

    <style>
        #purchaseModule {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            padding: 12px;
            color: #244b3d;
        }

        #purchaseModule * {
            box-sizing: border-box;
        }

        #purchaseModule .m-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            min-height: 52px;
            margin-bottom: 12px;
            padding: 8px 12px;
            border-radius: 10px;
            background: #245c4a;
            color: white;
        }

        #purchaseModule .m-title {
            color: white;
            font-size: 18px;
            font-weight: bold;
        }

        #purchaseModule .purchase-panel {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            margin-bottom: 12px;
            padding: 12px;
            border-radius: 10px;
            background: white;
        }

        #purchaseModule .purchase-search {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 8px;
            align-items: center;
            margin-bottom: 10px;
        }

        #purchaseModule .purchase-search .textbox {
            width: 100% !important;
            max-width: 100%;
            min-width: 0;
        }

        #purchaseModule .purchase-message,
        #purchaseDialog .purchase-message {
            min-height: 18px;
            margin: 8px 0 0;
            color: #36765c;
            font-size: 13px;
        }

        #purchaseModule .purchase-message.error,
        #purchaseDialog .purchase-message.error {
            color: #bd3737;
        }

        #purchaseModule .purchase-note {
            margin: 8px 0 0;
            color: #718078;
            font-size: 12px;
        }

        #purchaseModule .empty-state {
            padding: 20px;
            color: #718078;
            text-align: center;
        }

        #purchaseModule .purchase-card {
            padding: 12px;
            background: white;
        }

        #purchaseModule .purchase-card h3 {
            margin: 0;
            color: #244b3d;
            font-size: 15px;
            overflow-wrap: anywhere;
        }

        #purchaseModule .purchase-card p {
            margin: 7px 0 0;
            color: #64756b;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        #purchaseModule .purchase-lines {
            margin: 10px 0 0;
            padding-left: 20px;
            color: #64756b;
            font-size: 13px;
        }

        #purchaseModule .purchase-card .receipt-status {
            color: #245c4a;
            font-weight: bold;
        }

        #purchaseModule .purchase-card .purchase-actions {
            margin-top: 12px;
        }

        #purchaseModule .details-link {
            display: inline-flex;
            min-height: 44px;
            align-items: center;
            padding: 10px 12px;
            border-radius: 7px;
            background: #eaf2ed;
            color: #245c4a;
            text-decoration: none;
        }

        #purchaseDialog .purchase-form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 14px;
        }

        #purchaseDialog .purchase-form-group label {
            font-size: 13px;
            font-weight: bold;
        }

        #purchaseDialog .purchase-form-group input,
        #purchaseDialog .purchase-form-group select {
            width: 100%;
        }

        #purchaseDialog .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        #purchaseDialog .form-group-full {
            grid-column: 1 / -1;
        }

        #purchaseDialog .line-entry {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(90px, .7fr) minmax(110px, 1fr) auto;
            gap: 8px;
            align-items: end;
        }

        #purchaseDialog .line-entry .purchase-form-group {
            min-width: 0;
            margin-bottom: 0;
        }

        #purchaseDialog .line-entry .textbox,
        #purchaseDialog .line-entry .combo,
        #purchaseDialog .line-entry .numberbox {
            width: 100% !important;
            max-width: 100%;
            min-width: 0;
        }

        #purchaseDialog .line-entry button,
        #purchaseDialog .form-actions button {
            min-height: 40px;
            padding: 9px 14px;
            border: 0;
            border-radius: 7px;
            cursor: pointer;
        }

        #purchaseDialog .line-entry .add-line-button,
        #purchaseDialog .save-button {
            background: #245c4a;
            color: white;
        }

        #purchaseDialog .purchase-draft-list {
            display: grid;
            gap: 8px;
            margin-top: 12px;
        }

        #purchaseDialog .draft-line {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            align-items: center;
            padding: 10px;
            border: 1px solid #e1e9e4;
            border-radius: 8px;
        }

        #purchaseDialog .draft-line p {
            margin: 4px 0 0;
            color: #718078;
            font-size: 12px;
        }

        #purchaseDialog .remove-line-button {
            min-height: 36px;
            padding: 7px 10px;
            border: 0;
            border-radius: 7px;
            background: #fce9e7;
            color: #a43d35;
            cursor: pointer;
        }

        #purchaseDialog .purchase-total {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            margin-top: 12px;
            padding: 12px;
            border-radius: 8px;
            background: #f1f6f3;
            font-weight: bold;
        }

        #purchaseDialog .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 16px;
        }

        #purchaseDialog .cancel-button {
            background: #eaf2ed;
            color: #245c4a;
        }

        #purchaseDialog button:disabled {
            cursor: not-allowed;
            opacity: .55;
        }

        @media (max-width: 600px) {
            #purchaseModule {
                padding: 8px;
            }

            #purchaseModule .purchase-panel {
                padding: 9px;
            }

            #purchaseModule .purchase-search {
                grid-template-columns: minmax(0, 1fr);
            }

            #purchaseDialog .form-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 0;
            }

            #purchaseDialog .form-group-full {
                grid-column: auto;
            }

            #purchaseDialog .line-entry {
                grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            }

            #purchaseDialog .line-entry .product-field {
                grid-column: 1 / -1;
            }

            #purchaseDialog .line-entry .add-line-button {
                width: 100%;
            }

            #purchaseDialog .form-actions button {
                flex: 1;
            }
        }
    </style>

    <header class="m-toolbar">
        <div class="m-title">Manajemen Pembelian</div>
        <div class="m-right">
            <a href="javascript:void(0)"
                id="addPurchaseBtn"
                class="easyui-linkbutton"
                data-options="iconCls:'icon-add',plain:true">
                Tambah
            </a>
        </div>
    </header>

    <div class="purchase-panel">
        <div class="purchase-search">
            <input id="purchaseSearch"
                class="easyui-textbox"
                data-options="prompt:'Cari nomor pembelian atau supplier'"
                style="width:100%">
            <a href="javascript:void(0)"
                id="searchPurchases"
                class="easyui-linkbutton"
                data-options="iconCls:'icon-search'">
                Cari
            </a>
        </div>
        <a href="javascript:void(0)"
            id="refreshPurchases"
            class="easyui-linkbutton"
            data-options="iconCls:'icon-reload'">
            Refresh
        </a>
        <p id="purchaseMessage" class="purchase-message" role="status"></p>
        <p class="purchase-note">
            Menyimpan pembelian tidak mengubah stok. Catat penerimaan hanya dari menu Stok setelah barang diterima.
        </p>
    </div>

    <div class="purchase-panel">
        <div id="purchaseList" style="width:100%;height:480px"></div>
        <div id="emptyPurchasesMessage" class="empty-state" hidden>
            Belum ada transaksi pembelian.
        </div>
    </div>

    <div id="purchaseDialog"
        title="Form Pembelian"
        style="display:none;padding:15px">

        <form id="purchaseForm" novalidate>
            <div class="form-grid">
                <div class="purchase-form-group form-group-full">
                    <label for="purchaseSupplier">Supplier *</label>
                    <select id="purchaseSupplier" required style="width:100%"></select>
                </div>

                <div class="purchase-form-group">
                    <label for="purchaseNumber">Nomor Pembelian</label>
                    <input class="easyui-textbox"
                        type="text"
                        id="purchaseNumber"
                        maxlength="30"
                        data-options="prompt:'Kosongkan untuk nomor otomatis'"
                        style="width:100%">
                </div>

                <div class="purchase-form-group">
                    <label for="purchaseDate">Tanggal Pembelian</label>
                    <input type="date" id="purchaseDate" style="width:100%">
                </div>
            </div>

            <div class="purchase-form-group">
                <label>Barang Pembelian</label>
                <div class="line-entry">
                    <div class="purchase-form-group product-field">
                        <label for="purchaseItemProduct">Produk *</label>
                        <select id="purchaseItemProduct" style="width:100%"></select>
                    </div>
                    <div class="purchase-form-group">
                        <label for="purchaseItemQuantity">Kuantitas *</label>
                        <input type="text" id="purchaseItemQuantity" value="1" style="width:100%">
                    </div>
                    <div class="purchase-form-group">
                        <label for="purchaseItemPrice">Harga Beli *</label>
                        <input type="text" id="purchaseItemPrice" style="width:100%">
                    </div>
                    <button type="button" id="addPurchaseItem" class="add-line-button">
                        Tambah Barang
                    </button>
                </div>
                <p id="purchaseItemSubtotal" class="purchase-note">Subtotal barang: Rp0</p>
            </div>

            <div id="purchaseDraftList" class="purchase-draft-list"></div>
            <div class="purchase-total">
                <span>Total Pembelian</span>
                <span id="purchaseDraftTotal">Rp0</span>
            </div>

            <p id="purchaseFormMessage" class="purchase-message" role="status"></p>

            <div class="form-actions">
                <button type="button" id="cancelPurchase" class="cancel-button">
                    Tutup
                </button>
                <button type="submit" id="savePurchase" class="save-button">
                    Simpan Pembelian
                </button>
            </div>
        </form>
    </div>
</section>

<script>
    (function() {
        const root = document.getElementById('purchaseModule');

        if (!root || root.dataset.initialized === '1') return;

        root.dataset.initialized = '1';

        const jq = window.jQuery;
        const api = 'api/purchases/';
        const detailApi = 'api/purchase-details/';
        const stockApi = 'api/stock/';
        let purchases = [];
        let purchaseDetails = [];
        let suppliers = [];
        let products = [];
        let pendingReceiptIds = null;
        let draftItems = [];
        let activePurchase = null;
        let nextDraftId = 1;

        const $ = id => document.getElementById(id);

        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, char => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[char]);
        }

        function formatMoney(value) {
            return 'Rp' + Number(value || 0).toLocaleString('id-ID', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 2
            });
        }

        function numberBoxValue(id) {
            const value = jq('#' + id).numberbox('textbox').val();
            return Number(String(value || '0').replace(/,/g, ''));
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
            } catch (error) {
                throw new Error('Respons server bukan JSON. Periksa error PHP.');
            }

            if (!response.ok || result.success === false) {
                throw new Error(result.message || 'Permintaan gagal.');
            }

            return result;
        }

        function showMessage(id, message, error = false) {
            $(id).textContent = message;
            $(id).classList.toggle('error', error);
        }

        function getSearchKeyword() {
            return String(jq('#purchaseSearch').textbox('getValue') || '')
                .trim()
                .toLowerCase();
        }

        function getReceiptText(purchase, details) {
            if (purchase.status === 'cancelled') {
                return 'Transaksi dibatalkan';
            }

            if (!details.length) {
                return 'Belum ada detail barang';
            }

            if (!pendingReceiptIds) {
                return 'Status penerimaan stok tidak tersedia';
            }

            return pendingReceiptIds.has(Number(purchase.purchase_id))
                ? 'Menunggu dicatat melalui menu Stok'
                : 'Penerimaan stok sudah dicatat';
        }

        function getPurchaseStatusText(status) {
            if (status === 'cancelled') return 'Dibatalkan';
            if (status === 'received') return 'Diterima';
            return 'Menunggu penerimaan';
        }

        function renderPurchases() {
            const keyword = getSearchKeyword();
            const filtered = purchases.filter(item =>
                [
                    item.purchase_number,
                    item.supplier_name,
                    item.purchase_date,
                    item.status
                ].join(' ').toLowerCase().includes(keyword)
            );

            $('emptyPurchasesMessage').hidden = filtered.length > 0;
            $('emptyPurchasesMessage').textContent = keyword
                ? 'Pembelian tidak ditemukan.'
                : 'Belum ada transaksi pembelian.';

            jq('#purchaseList').datalist('loadData', {
                total: filtered.length,
                rows: filtered
            });
        }

        async function loadPurchases() {
            showMessage('purchaseMessage', 'Memuat data pembelian...');

            try {
                const result = await request(api + 'index.php');
                purchases = Array.isArray(result.data) ? result.data : [];
            } catch (error) {
                purchases = [];
                purchaseDetails = [];
                pendingReceiptIds = null;
                renderPurchases();
                showMessage('purchaseMessage', error.message, true);
                console.error(error);
                return;
            }

            const warnings = [];
            try {
                const result = await request(detailApi + 'index.php');
                purchaseDetails = Array.isArray(result.data) ? result.data : [];
            } catch (error) {
                purchaseDetails = [];
                warnings.push('Rincian pembelian gagal dimuat: ' + error.message);
                console.error(error);
            }

            try {
                const result = await request(stockApi + 'purchase-options.php');
                pendingReceiptIds = new Set(
                    (Array.isArray(result.data) ? result.data : [])
                        .map(item => Number(item.purchase_id))
                );
            } catch (error) {
                pendingReceiptIds = null;
                warnings.push('Status penerimaan stok gagal dimuat: ' + error.message);
                console.error(error);
            }

            renderPurchases();
            showMessage(
                'purchaseMessage',
                purchases.length + ' transaksi pembelian berhasil dimuat.' +
                    (warnings.length ? ' ' + warnings.join(' ') : ''),
                warnings.length > 0
            );
        }

        function getDetails(purchaseId) {
            return purchaseDetails.filter(item =>
                Number(item.purchase_id) === Number(purchaseId)
            );
        }

        function renderPurchaseCard(value, purchase) {
            const details = getDetails(purchase.purchase_id);
            const detailList = details.length
                ? `<ul class="purchase-lines">${details.map(item => `
                    <li>
                        ${escapeHTML(item.product_name)}:
                        ${Number(item.quantity)} ${escapeHTML(item.unit || '')}
                        × ${formatMoney(item.purchase_price)}
                        = ${formatMoney(item.subtotal)}
                    </li>
                `).join('')}</ul>`
                : '<p>Belum ada barang pada transaksi ini.</p>';

            return `
                <article class="purchase-card">
                    <h3>${escapeHTML(purchase.purchase_number)}</h3>
                    <p>Supplier: ${escapeHTML(purchase.supplier_name)}</p>
                    <p>Tanggal: ${escapeHTML(purchase.purchase_date)}</p>
                    <p>Operator: ${escapeHTML(purchase.operator_name)}</p>
                    <p>Total: <strong>${formatMoney(purchase.total_amount)}</strong></p>
                    <p>Status transaksi: ${escapeHTML(getPurchaseStatusText(purchase.status))}</p>
                    <p class="receipt-status">Penerimaan stok: ${
                        escapeHTML(getReceiptText(purchase, details))
                    }</p>
                    ${detailList}
                    <div class="purchase-actions">
                        <a class="details-link"
                            href="index.php?page=purchase-details&amp;purchase_id=${Number(purchase.purchase_id)}">
                            Kelola detail barang
                        </a>
                    </div>
                </article>
            `;
        }

        function calculateCurrentSubtotal() {
            const quantity = numberBoxValue('purchaseItemQuantity');
            const price = numberBoxValue('purchaseItemPrice');
            const subtotal = Math.round(quantity * price * 100) / 100;
            $('purchaseItemSubtotal').textContent =
                'Subtotal barang: ' + formatMoney(subtotal);
        }

        function calculateDraftTotal() {
            return draftItems.reduce((total, item) => total + item.subtotal, 0);
        }

        function renderDraftItems() {
            if (draftItems.length === 0) {
                $('purchaseDraftList').innerHTML =
                    '<p class="purchase-note">Tambahkan minimal satu barang.</p>';
            } else {
                $('purchaseDraftList').innerHTML = draftItems.map(item => `
                    <article class="draft-line">
                        <div>
                            <strong>${escapeHTML(item.product_name)}</strong>
                            <p>
                                ${Number(item.quantity)} ${escapeHTML(item.unit || '')}
                                × ${formatMoney(item.purchase_price)}
                                = ${formatMoney(item.subtotal)}
                                ${item.saved ? ' · Tersimpan' : ''}
                            </p>
                        </div>
                        <button type="button"
                            class="remove-line-button"
                            data-remove-line="${item.draft_id}"
                            ${activePurchase || item.saved ? 'disabled' : ''}>
                            Hapus
                        </button>
                    </article>
                `).join('');
            }

            $('purchaseDraftTotal').textContent =
                formatMoney(calculateDraftTotal());
        }

        function setPurchaseLocked(locked) {
            const method = locked ? 'disable' : 'enable';
            jq('#purchaseSupplier').combobox(method);
            jq('#purchaseNumber').textbox(method);
            jq('#purchaseItemProduct').combobox(method);
            jq('#purchaseItemQuantity').numberbox(method);
            jq('#purchaseItemPrice').numberbox(method);
            $('purchaseDate').disabled = locked;
            $('addPurchaseItem').disabled = locked;
        }

        function resetPurchaseForm() {
            $('purchaseForm').reset();
            jq('#purchaseSupplier').combobox('clear');
            jq('#purchaseNumber').textbox('clear');
            jq('#purchaseItemProduct').combobox('clear');
            jq('#purchaseItemQuantity').numberbox('setValue', 1);
            jq('#purchaseItemPrice').numberbox('clear');
            $('purchaseDate').value = '';
            draftItems = [];
            activePurchase = null;
            setPurchaseLocked(false);
            $('savePurchase').textContent = 'Simpan Pembelian';
            showMessage('purchaseFormMessage', '');
            renderDraftItems();
            calculateCurrentSubtotal();
        }

        function openPurchaseDialog() {
            if (!activePurchase) {
                resetPurchaseForm();
            } else {
                showMessage(
                    'purchaseFormMessage',
                    'Header ' + activePurchase.purchase_number +
                        ' sudah tersimpan. Simpan kembali untuk mengirim detail yang belum berhasil.'
                );
            }

            jq('#purchaseDialog').dialog('open');
            jq('#purchaseDialog').dialog('center');
        }

        function closePurchaseDialog() {
            jq('#purchaseDialog').dialog('close');
        }

        function addDraftItem() {
            if (activePurchase) return;

            const productId = Number(
                jq('#purchaseItemProduct').combobox('getValue')
            );
            const product = products.find(item =>
                Number(item.product_id) === productId
            );
            const quantity = numberBoxValue('purchaseItemQuantity');
            const price = numberBoxValue('purchaseItemPrice');

            if (!productId || !product) {
                showMessage('purchaseFormMessage', 'Pilih produk terlebih dahulu.', true);
                return;
            }

            if (!Number.isInteger(quantity) || quantity <= 0) {
                showMessage(
                    'purchaseFormMessage',
                    'Kuantitas harus berupa bilangan bulat lebih dari 0.',
                    true
                );
                return;
            }

            if (!Number.isFinite(price) || price <= 0) {
                showMessage('purchaseFormMessage', 'Harga beli harus lebih dari 0.', true);
                return;
            }

            const purchasePrice = Math.round(price * 100) / 100;
            draftItems.push({
                draft_id: nextDraftId++,
                product_id: productId,
                product_name: product.product_name,
                unit: product.unit,
                quantity: quantity,
                purchase_price: purchasePrice,
                subtotal: Math.round(quantity * purchasePrice * 100) / 100,
                saved: false
            });

            jq('#purchaseItemProduct').combobox('clear');
            jq('#purchaseItemQuantity').numberbox('setValue', 1);
            jq('#purchaseItemPrice').numberbox('clear');
            calculateCurrentSubtotal();
            showMessage('purchaseFormMessage', '');
            renderDraftItems();
        }

        function searchPurchases() {
            renderPurchases();
        }

        $('purchaseForm').addEventListener('submit', async function(event) {
            event.preventDefault();

            if (!activePurchase && !jq(this).form('validate')) {
                showMessage('purchaseFormMessage', 'Pilih supplier terlebih dahulu.', true);
                return;
            }

            if (!activePurchase && draftItems.length === 0) {
                showMessage(
                    'purchaseFormMessage',
                    'Tambahkan minimal satu barang sebelum menyimpan pembelian.',
                    true
                );
                return;
            }

            const button = $('savePurchase');
            button.disabled = true;
            button.textContent = 'Menyimpan...';

            try {
                if (!activePurchase) {
                    const supplierId = jq('#purchaseSupplier').combobox('getValue');
                    const purchaseNumber = jq('#purchaseNumber')
                        .textbox('getValue')
                        .trim();

                    if (!supplierId) {
                        throw new Error('Supplier wajib dipilih.');
                    }

                    if (purchaseNumber.length > 30) {
                        throw new Error('Nomor pembelian maksimal 30 karakter.');
                    }

                    const result = await request(api + 'create.php', {
                        method: 'POST',
                        body: JSON.stringify({
                            supplier_id: supplierId,
                            purchase_number: purchaseNumber,
                            purchase_date: $('purchaseDate').value
                        })
                    });

                    activePurchase = result.data;
                    if (!activePurchase || !Number(activePurchase.purchase_id)) {
                        throw new Error(
                            'Header mungkin sudah tersimpan, tetapi ID pembelian tidak tersedia. Periksa daftar pembelian sebelum mengulang.'
                        );
                    }

                    setPurchaseLocked(true);
                }

                for (const item of draftItems) {
                    if (item.saved) continue;

                    await request(detailApi + 'create.php', {
                        method: 'POST',
                        body: JSON.stringify({
                            purchase_id: Number(activePurchase.purchase_id),
                            product_id: item.product_id,
                            quantity: item.quantity,
                            purchase_price: item.purchase_price
                        })
                    });

                    item.saved = true;
                    renderDraftItems();
                }

                const purchaseNumber = activePurchase.purchase_number;
                closePurchaseDialog();
                resetPurchaseForm();
                await loadPurchases();
                showMessage(
                    'purchaseMessage',
                    'Pembelian ' + purchaseNumber +
                        ' berhasil disimpan. Stok belum berubah; catat penerimaan melalui menu Stok setelah barang diterima.'
                );
            } catch (error) {
                const recovery = activePurchase
                    ? ' Header ' + activePurchase.purchase_number +
                        ' sudah dibuat; detail tersimpan tidak akan dikirim ulang. Coba simpan lagi untuk melanjutkan atau gunakan tautan Kelola detail barang pada daftar.'
                    : '';
                showMessage(
                    'purchaseFormMessage',
                    error.message + recovery,
                    true
                );
                if (activePurchase) {
                    setPurchaseLocked(true);
                }
            } finally {
                button.disabled = false;
                button.textContent = activePurchase
                    ? 'Simpan Detail Tersisa'
                    : 'Simpan Pembelian';
            }
        });

        $('purchaseDraftList').addEventListener('click', function(event) {
            const button = event.target.closest('button[data-remove-line]');
            if (!button || activePurchase) return;

            const id = Number(button.dataset.removeLine);
            draftItems = draftItems.filter(item => item.draft_id !== id);
            renderDraftItems();
        });

        $('addPurchaseItem').addEventListener('click', addDraftItem);
        $('cancelPurchase').addEventListener('click', closePurchaseDialog);
        $('searchPurchases').addEventListener('click', searchPurchases);
        $('refreshPurchases').addEventListener('click', function(event) {
            event.preventDefault();
            jq('#purchaseSearch').textbox('setValue', '');
            loadPurchases();
        });

        root.addEventListener('click', function(event) {
            const addButton = event.target.closest('#addPurchaseBtn');
            if (!addButton) return;

            event.preventDefault();
            event.stopPropagation();
            openPurchaseDialog();
        }, true);

        async function loadOptions() {
            const [supplierResult, productResult] = await Promise.all([
                request(api + 'options.php'),
                request('api/products/index.php')
            ]);

            suppliers = Array.isArray(supplierResult.data.suppliers)
                ? supplierResult.data.suppliers
                : [];
            products = Array.isArray(productResult.data)
                ? productResult.data
                : [];

            jq('#purchaseSupplier').combobox('loadData', suppliers);
            jq('#purchaseItemProduct').combobox('loadData', products);

            if (!supplierResult.data.operator) {
                showMessage(
                    'purchaseMessage',
                    'Belum ada operator di tabel users; pembelian tidak dapat disimpan.',
                    true
                );
            } else if (suppliers.length === 0) {
                showMessage(
                    'purchaseMessage',
                    'Belum ada supplier. Tambahkan supplier terlebih dahulu.',
                    true
                );
            } else if (products.length === 0) {
                showMessage(
                    'purchaseMessage',
                    'Belum ada produk untuk ditambahkan ke pembelian.',
                    true
                );
            }
        }

        async function init() {
            try {
                jq.parser.parse(root);

                jq('#purchaseSupplier').combobox({
                    valueField: 'supplier_id',
                    textField: 'supplier_name',
                    editable: false,
                    panelHeight: 'auto',
                    width: '100%',
                    required: true
                });

                jq('#purchaseItemProduct').combobox({
                    valueField: 'product_id',
                    textField: 'product_name',
                    editable: false,
                    panelHeight: 'auto',
                    width: '100%',
                    onSelect: function(product) {
                        jq('#purchaseItemPrice').numberbox(
                            'setValue',
                            product.purchase_price || ''
                        );
                        calculateCurrentSubtotal();
                    }
                });

                jq('#purchaseItemQuantity').numberbox({
                    min: 1,
                    precision: 0,
                    width: '100%',
                    onChange: calculateCurrentSubtotal
                });

                jq('#purchaseItemPrice').numberbox({
                    min: 0,
                    precision: 2,
                    groupSeparator: ',',
                    width: '100%',
                    onChange: calculateCurrentSubtotal
                });

                jq('#purchaseList').datalist({
                    width: '100%',
                    height: 480,
                    border: false,
                    lines: true,
                    singleSelect: true,
                    valueField: 'purchase_id',
                    textField: 'purchase_number',
                    textFormatter: renderPurchaseCard
                });

                jq('#purchaseDialog').dialog({
                    title: 'Tambah Pembelian',
                    width: Math.min(window.innerWidth - 24, 680),
                    height: Math.min(window.innerHeight - 30, 740),
                    closed: true,
                    modal: true,
                    resizable: false,
                    draggable: false,
                    shadow: true
                });

                jq('#purchaseSearch').textbox('textbox').on('input', renderPurchases);
                jq('#purchaseItemQuantity').numberbox('textbox').on('input', calculateCurrentSubtotal);
                jq('#purchaseItemPrice').numberbox('textbox').on('input', calculateCurrentSubtotal);

                renderDraftItems();
                calculateCurrentSubtotal();
                await loadOptions();
                await loadPurchases();
            } catch (error) {
                showMessage('purchaseMessage', error.message, true);
                console.error(error);
            }
        }

        if (
            jq &&
            jq.fn.datalist &&
            jq.fn.dialog &&
            jq.fn.combobox &&
            jq.fn.numberbox &&
            jq.fn.textbox &&
            jq.fn.form
        ) {
            jq(init);
        } else {
            showMessage(
                'purchaseMessage',
                'Komponen JEasyUI belum berhasil dimuat.',
                true
            );
        }
    })();
</script>
