<?php
if (!defined('PETSHOP_PAGE_ROUTER')) {
    http_response_code(404);
    exit;
}
?>
<section id="purchaseDetailsModule">

    <style>
        #purchaseDetailsModule {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            padding: 12px;
            box-sizing: border-box;
            color: #244b3d;
        }

        #purchaseDetailsModule *,
        #purchaseDetailDialog * {
            box-sizing: border-box;
        }

        #purchaseDetailsModule .m-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 14px;
            padding: 10px 12px;
            border-radius: 10px;
            background: #245c4a;
            color: #fff;
        }

        #purchaseDetailsModule .m-title {
            color: #fff;
            font-size: 17px;
            font-weight: 700;
        }

        #purchaseDetailsModule .m-toolbar .easyui-linkbutton,
        #purchaseDetailsModule .m-toolbar .easyui-linkbutton .l-btn-text,
        #purchaseDetailsModule .m-toolbar .easyui-linkbutton .l-btn-icon {
            color: #fff !important;
        }

        #purchaseDetailsModule .pd-panel {
            width: 100%;
            min-width: 0;
            margin-bottom: 12px;
            padding: 14px;
            border: 1px solid #e1e9e4;
            border-radius: 10px;
            background: #fff;
        }

        #purchaseDetailsModule .pd-panel h3 {
            margin: 0 0 12px;
            color: #244b3d;
            font-size: 16px;
        }

        #purchaseDetailsModule .pd-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 0;
        }

        #purchaseDetailsModule .pd-field label {
            font-size: 13px;
            font-weight: 700;
        }

        #purchaseDetailsModule .pd-field select,
        #purchaseDetailDialog .pd-field select {
            width: 100%;
        }

        #purchaseDetailsModule .pd-summary {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            margin-top: 14px;
        }

        #purchaseDetailsModule .pd-summary-item {
            min-width: 0;
            padding: 11px;
            border-radius: 8px;
            background: #f1f6f3;
        }

        #purchaseDetailsModule .pd-summary-item span {
            display: block;
            margin-bottom: 5px;
            color: #718078;
            font-size: 11px;
        }

        #purchaseDetailsModule .pd-summary-item strong {
            display: block;
            overflow-wrap: anywhere;
            color: #245c4a;
            font-size: 14px;
        }

        #purchaseDetailsModule .pd-summary-total {
            grid-column: 1 / -1;
        }

        #purchaseDetailsModule .pd-stock-note {
            margin: 12px 0 0;
            color: #65766d;
            font-size: 12px;
            line-height: 1.5;
        }

        #purchaseDetailsModule .pd-list-state,
        #purchaseDetailsModule .pd-message,
        #purchaseDetailDialog .pd-form-message {
            margin: 10px 0 0;
            color: #36765c;
            font-size: 13px;
            line-height: 1.5;
        }

        #purchaseDetailsModule .pd-message.error,
        #purchaseDetailsModule .pd-list-state.error,
        #purchaseDetailDialog .pd-form-message.error {
            color: #bd3737;
        }

        #purchaseDetailsModule .pd-item {
            min-width: 0;
            padding: 13px;
            background: #fff;
        }

        #purchaseDetailsModule .pd-item strong {
            color: #244b3d;
            overflow-wrap: anywhere;
        }

        #purchaseDetailsModule .pd-item p {
            margin: 6px 0;
            color: #65766d;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        #purchaseDetailsModule .pd-actions {
            display: flex;
            gap: 8px;
            margin-top: 11px;
        }

        #purchaseDetailsModule .pd-actions button {
            min-height: 38px;
            padding: 8px 13px;
            border: 0;
            border-radius: 7px;
            cursor: pointer;
        }

        #purchaseDetailsModule .pd-edit {
            background: #eaf2ed;
            color: #245c4a;
        }

        #purchaseDetailsModule .pd-delete {
            background: #fce9e7;
            color: #a43d35;
        }

        #purchaseDetailsModule button:disabled {
            cursor: not-allowed;
            opacity: .55;
        }

        #purchaseDetailDialog {
            padding: 16px;
            color: #244b3d;
        }

        #purchaseDetailDialog .pd-dialog-context {
            margin: 0 0 14px;
            color: #65766d;
            font-size: 13px;
            line-height: 1.5;
        }

        #purchaseDetailDialog .pd-dialog-form {
            display: grid;
            gap: 13px;
        }

        #purchaseDetailDialog .pd-field input {
            width: 100%;
        }

        #purchaseDetailDialog .pd-subtotal {
            padding: 11px;
            border-radius: 8px;
            background: #f1f6f3;
            color: #245c4a;
            font-weight: 700;
        }

        #purchaseDetailDialog .pd-form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 4px;
        }

        #purchaseDetailDialog .pd-form-actions button {
            min-height: 40px;
            padding: 9px 14px;
            border: 0;
            border-radius: 7px;
            cursor: pointer;
        }

        #purchaseDetailDialog .pd-save {
            background: #245c4a;
            color: #fff;
        }

        #purchaseDetailDialog .pd-cancel {
            background: #eaf2ed;
            color: #245c4a;
        }

        @media (max-width: 600px) {
            #purchaseDetailsModule {
                padding: 8px;
            }

            #purchaseDetailsModule .pd-panel {
                padding: 11px;
            }

            #purchaseDetailsModule .pd-summary {
                grid-template-columns: minmax(0, 1fr);
            }

            #purchaseDetailsModule .pd-summary-total {
                grid-column: auto;
            }

            #purchaseDetailDialog .pd-form-actions button {
                flex: 1;
            }
        }
    </style>

    <header class="m-toolbar">
        <div class="m-title">Detail Pembelian</div>
        <div class="m-right">
            <a href="javascript:void(0)"
                id="pdAdd"
                class="easyui-linkbutton"
                data-options="iconCls:'icon-add',plain:true">
                Tambah Detail
            </a>
        </div>
    </header>

    <div class="pd-panel">
        <div class="pd-field">
            <label for="pdPurchase">Transaksi Pembelian</label>
            <select id="pdPurchase" style="width:100%">
                <option value="">Memuat transaksi...</option>
            </select>
        </div>

        <div id="pdPurchaseSummary" class="pd-summary" aria-live="polite">
            <div class="pd-summary-item pd-summary-total">
                <span>Informasi transaksi</span>
                <strong>Pilih transaksi pembelian untuk melihat detailnya.</strong>
            </div>
        </div>

        <p class="pd-stock-note">
            Perubahan detail tidak menambah stok secara langsung. Penerimaan
            dilakukan melalui menu Stok; setelah pergerakan stok tercatat,
            API akan menolak perubahan detail.
        </p>
        <p id="pdMessage" class="pd-message" role="status" aria-live="polite"></p>
    </div>

    <div class="pd-panel">
        <h3>Daftar Barang</h3>
        <a href="javascript:void(0)"
            id="pdRefresh"
            class="easyui-linkbutton"
            data-options="iconCls:'icon-reload'">
            Refresh
        </a>
        <p id="pdListState" class="pd-list-state">Memuat detail pembelian...</p>
        <div id="pdListHost">
            <div id="pdList" style="width:100%"></div>
        </div>
    </div>

    <div id="purchaseDetailDialog"
        title="Tambah Detail Pembelian"
        style="display:none">
        <p id="pdDialogContext" class="pd-dialog-context"></p>

        <form id="purchaseDetailForm" class="pd-dialog-form" novalidate>
            <div class="pd-field">
                <label for="pdProduct">Produk *</label>
                <select id="pdProduct" required style="width:100%">
                    <option value="">Pilih produk</option>
                </select>
            </div>

            <div class="pd-field">
                <label for="pdQuantity">Jumlah Barang *</label>
                <input type="text"
                    id="pdQuantity"
                    class="easyui-numberbox"
                    required
                    data-options="min:1,precision:0"
                    style="width:100%">
            </div>

            <div class="pd-field">
                <label for="pdPrice">Harga Beli per Unit (Rp) *</label>
                <input type="text"
                    id="pdPrice"
                    class="easyui-numberbox"
                    required
                    data-options="min:0.01,precision:2,groupSeparator:','"
                    style="width:100%">
            </div>

            <div class="pd-subtotal">
                Subtotal: <span id="pdSubtotal">Rp0</span>
            </div>

            <p id="pdFormMessage" class="pd-form-message" role="status"></p>

            <div class="pd-form-actions">
                <button type="button" id="pdCancel" class="pd-cancel">Batal</button>
                <button type="submit" id="pdSave" class="pd-save">Simpan Detail</button>
            </div>
        </form>
    </div>

</section>

<script>
    (function () {
        const root = document.getElementById('purchaseDetailsModule');
        if (!root || root.dataset.initialized === '1') return;
        root.dataset.initialized = '1';

        const jq = window.jQuery;
        const api = 'api/purchase-details/';
        const purchaseApi = 'api/purchases/';
        const $ = id => document.getElementById(id);
        const form = $('purchaseDetailForm');
        const purchaseSelect = $('pdPurchase');
        const productSelect = $('pdProduct');
        const listHost = $('pdListHost');
        const listState = $('pdListState');
        const message = $('pdMessage');
        const dialogElement = $('purchaseDetailDialog');
        const initialPurchaseId = new URLSearchParams(window.location.search)
            .get('purchase_id');

        let purchases = [];
        let products = [];
        let details = [];
        let editingId = null;
        let ready = false;

        function escapeHTML(value) {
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

        function showMessage(text, error) {
            message.textContent = text || '';
            message.classList.toggle('error', Boolean(error));
        }

        function showListState(text, error) {
            listState.textContent = text;
            listState.classList.toggle('error', Boolean(error));
            listState.style.display = 'block';
            listHost.style.display = 'none';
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

        function selectedPurchaseId() {
            return String(jq('#pdPurchase').combobox('getValue') || '');
        }

        function findPurchase(purchaseId) {
            return purchases.find(item =>
                Number(item.purchase_id) === Number(purchaseId)
            );
        }

        function purchaseStatusLabel(status) {
            if (status === 'cancelled') return 'Dibatalkan';
            if (status === 'received') return 'Diterima';
            return status;
        }

        function numberBoxValue(id) {
            const value = jq('#' + id).numberbox('textbox').val();
            return Number(String(value || '0').replace(/,/g, ''));
        }

        function calculateSubtotal() {
            const quantity = numberBoxValue('pdQuantity');
            const price = numberBoxValue('pdPrice');
            $('pdSubtotal').textContent = money(quantity * price);
        }

        function renderPurchaseSummary() {
            const purchase = findPurchase(selectedPurchaseId());
            const summary = $('pdPurchaseSummary');

            if (!purchase) {
                summary.innerHTML = `
                    <div class="pd-summary-item pd-summary-total">
                        <span>Informasi transaksi</span>
                        <strong>Pilih transaksi pembelian untuk melihat nomor,
                            supplier, dan totalnya.</strong>
                    </div>
                `;
                $('pdAdd').setAttribute('aria-disabled', 'true');
                jq('#pdAdd').linkbutton('disable');
                return;
            }

            summary.innerHTML = `
                <div class="pd-summary-item">
                    <span>Nomor Pembelian</span>
                    <strong>${escapeHTML(purchase.purchase_number)}</strong>
                </div>
                <div class="pd-summary-item">
                    <span>Supplier</span>
                    <strong>${escapeHTML(purchase.supplier_name)}</strong>
                </div>
                <div class="pd-summary-item">
                    <span>Tanggal</span>
                    <strong>${escapeHTML(purchase.purchase_date || '-')}</strong>
                </div>
                <div class="pd-summary-item">
                    <span>Status Transaksi</span>
                    <strong>${escapeHTML(purchaseStatusLabel(purchase.status))}</strong>
                </div>
                <div class="pd-summary-item pd-summary-total">
                    <span>Total Pembelian</span>
                    <strong>${money(purchase.total_amount)}</strong>
                </div>
            `;

            const addButton = $('pdAdd');
            const locked = purchase.status === 'cancelled';
            addButton.setAttribute('aria-disabled', locked ? 'true' : 'false');
            jq('#pdAdd').linkbutton(locked ? 'disable' : 'enable');
        }

        function renderDetailCard(value, item) {
            const purchase = findPurchase(item.purchase_id);
            const isCancelled = purchase && purchase.status === 'cancelled';
            const actions = isCancelled
                ? '<p>Transaksi dibatalkan; detail hanya dapat dilihat.</p>'
                : `
                    <div class="pd-actions">
                        <button type="button"
                            class="pd-edit"
                            data-action="edit"
                            data-id="${Number(item.purchase_detail_id)}">
                            Edit
                        </button>
                        <button type="button"
                            class="pd-delete"
                            data-action="delete"
                            data-id="${Number(item.purchase_detail_id)}">
                            Hapus
                        </button>
                    </div>
                `;

            return `
                <article class="pd-item">
                    <strong>${escapeHTML(item.product_name)}</strong>
                    <p>Kode: ${escapeHTML(item.product_code)}</p>
                    <p>Pembelian: ${escapeHTML(item.purchase_number)}</p>
                    <p>Supplier: ${escapeHTML(item.supplier_name)}</p>
                    <p>Jumlah: ${Number(item.quantity)} ${escapeHTML(item.unit || '')}</p>
                    <p>Harga beli: ${money(item.purchase_price)}</p>
                    <p><strong>Subtotal: ${money(item.subtotal)}</strong></p>
                    ${actions}
                </article>
            `;
        }

        function renderDetails() {
            jq('#pdList').datalist('loadData', {
                total: details.length,
                rows: details
            });

            if (!details.length) {
                showListState('Belum ada detail barang pada transaksi ini.', false);
                return;
            }

            listState.style.display = 'none';
            listHost.style.display = 'block';
        }

        async function loadOptions() {
            const results = await Promise.all([
                request(purchaseApi + 'index.php'),
                request(api + 'options.php')
            ]);

            purchases = Array.isArray(results[0].data) ? results[0].data : [];
            products = Array.isArray(results[1].data.products)
                ? results[1].data.products
                : [];

            const purchaseData = [{
                purchase_id: '',
                purchase_label: 'Semua transaksi'
            }].concat(purchases.map(item => ({
                purchase_id: String(item.purchase_id),
                purchase_label: item.purchase_number + ' — ' +
                    item.supplier_name + ' (' +
                    purchaseStatusLabel(item.status) + ')'
            })));

            jq('#pdPurchase').combobox('loadData', purchaseData);
            jq('#pdProduct').combobox('loadData', products.map(item => ({
                product_id: String(item.product_id),
                product_label: item.product_code + ' — ' + item.product_name,
                purchase_price: item.purchase_price
            })));

            if (initialPurchaseId && findPurchase(initialPurchaseId)) {
                jq('#pdPurchase').combobox('setValue', initialPurchaseId);
            } else {
                jq('#pdPurchase').combobox('setValue', '');
                if (initialPurchaseId) {
                    showMessage('Transaksi pada tautan tidak ditemukan.', true);
                }
            }

            if (!purchases.length) {
                showMessage('Belum ada transaksi pembelian.', false);
            } else if (!products.length) {
                showMessage('Belum ada produk yang dapat dipilih.', true);
            }
        }

        async function loadDetails(showLoading) {
            if (showLoading !== false) {
                showListState('Memuat detail pembelian...', false);
            }

            try {
                const purchaseId = selectedPurchaseId();
                const url = purchaseId
                    ? api + 'index.php?purchase_id=' +
                        encodeURIComponent(purchaseId)
                    : api + 'index.php';
                const result = await request(url);
                details = Array.isArray(result.data) ? result.data : [];
                renderPurchaseSummary();
                renderDetails();
                return true;
            } catch (error) {
                details = [];
                jq('#pdList').datalist('loadData', { total: 0, rows: [] });
                showListState(error.message, true);
                showMessage(error.message, true);
                console.error(error);
                return false;
            }
        }

        function resetForm() {
            form.reset();
            editingId = null;
            jq('#pdProduct').combobox('clear');
            jq('#pdProduct').combobox('enable');
            jq('#pdQuantity').numberbox('setValue', 1);
            jq('#pdPrice').numberbox('clear');
            $('pdSave').textContent = 'Simpan Detail';
            $('pdSave').disabled = false;
            $('pdFormMessage').textContent = '';
            $('pdFormMessage').classList.remove('error');
            calculateSubtotal();
        }

        function openDetailDialog(item) {
            const purchase = item
                ? findPurchase(item.purchase_id)
                : findPurchase(selectedPurchaseId());

            if (!purchase) {
                showMessage('Pilih transaksi pembelian terlebih dahulu.', true);
                return;
            }

            if (purchase.status === 'cancelled') {
                showMessage('Transaksi pembelian sudah dibatalkan.', true);
                return;
            }

            resetForm();
            $('pdDialogContext').textContent =
                'Pembelian ' + purchase.purchase_number +
                ' — ' + purchase.supplier_name;

            if (item) {
                editingId = Number(item.purchase_detail_id);
                jq('#pdProduct').combobox('setValue', String(item.product_id));
                jq('#pdProduct').combobox('disable');
                jq('#pdQuantity').numberbox('setValue', item.quantity);
                jq('#pdPrice').numberbox('setValue', item.purchase_price);
                $('pdSave').textContent = 'Simpan Perubahan';
                jq(dialogElement).dialog('setTitle', 'Edit Detail Pembelian');
            } else {
                jq(dialogElement).dialog('setTitle', 'Tambah Detail Pembelian');
            }

            jq(dialogElement).dialog('open');
            jq(dialogElement).dialog('center');
            calculateSubtotal();
        }

        function closeDetailDialog() {
            jq(dialogElement).dialog('close');
            resetForm();
        }

        form.addEventListener('submit', async function (event) {
            event.preventDefault();

            if (!jq(this).form('validate')) {
                $('pdFormMessage').textContent =
                    'Periksa kembali produk, jumlah, dan harga beli.';
                $('pdFormMessage').classList.add('error');
                return;
            }

            const purchaseId = selectedPurchaseId();
            const purchase = findPurchase(purchaseId);
            const productId = Number(jq('#pdProduct').combobox('getValue'));
            const quantity = numberBoxValue('pdQuantity');
            const purchasePrice = numberBoxValue('pdPrice');

            if (!editingId && (!purchaseId || !purchase)) {
                $('pdFormMessage').textContent =
                    'Pilih transaksi pembelian terlebih dahulu.';
                $('pdFormMessage').classList.add('error');
                return;
            }

            if (purchase && purchase.status === 'cancelled') {
                $('pdFormMessage').textContent =
                    'Transaksi pembelian sudah dibatalkan.';
                $('pdFormMessage').classList.add('error');
                return;
            }

            if (!Number.isInteger(quantity) || quantity <= 0 ||
                !Number.isFinite(purchasePrice) || purchasePrice <= 0) {
                $('pdFormMessage').textContent =
                    'Jumlah harus bilangan bulat dan harga beli harus lebih dari 0.';
                $('pdFormMessage').classList.add('error');
                return;
            }

            const payload = {
                quantity: quantity,
                purchase_price: purchasePrice
            };
            const endpoint = editingId ? 'update.php' : 'create.php';

            if (editingId) {
                payload.purchase_detail_id = editingId;
            } else {
                payload.purchase_id = Number(purchaseId);
                payload.product_id = productId;
            }

            const saveButton = $('pdSave');
            saveButton.disabled = true;
            saveButton.textContent = 'Menyimpan...';

            try {
                const result = await request(api + endpoint, {
                    method: 'POST',
                    body: JSON.stringify(payload)
                });
                closeDetailDialog();
                const reloaded = await loadDetails(false);
                showMessage(
                    reloaded
                        ? result.message
                        : result.message + ' Namun daftar detail gagal diperbarui.',
                    !reloaded
                );
            } catch (error) {
                $('pdFormMessage').textContent = error.message;
                $('pdFormMessage').classList.add('error');
                saveButton.disabled = false;
                saveButton.textContent = editingId
                    ? 'Simpan Perubahan'
                    : 'Simpan Detail';
                console.error(error);
            }
        });

        root.addEventListener('click', async function (event) {
            const button = event.target.closest('button[data-action]');
            if (!button) return;

            const detailId = Number(button.dataset.id);
            const item = details.find(row =>
                Number(row.purchase_detail_id) === detailId
            );
            if (!item) return;

            if (button.dataset.action === 'edit') {
                openDetailDialog(item);
                return;
            }

            if (button.dataset.action === 'delete') {
                if (!window.confirm(
                    'Hapus detail ' + item.product_name + ' dari pembelian ini?'
                )) return;

                button.disabled = true;
                try {
                    const result = await request(api + 'delete.php', {
                        method: 'POST',
                        body: JSON.stringify({
                            purchase_detail_id: detailId
                        })
                    });
                    const reloaded = await loadDetails(false);
                    showMessage(
                        reloaded
                            ? result.message
                            : result.message + ' Namun daftar detail gagal diperbarui.',
                        !reloaded
                    );
                } catch (error) {
                    button.disabled = false;
                    showMessage(error.message, true);
                    console.error(error);
                }
            }
        });

        $('pdAdd').addEventListener('click', function () {
            openDetailDialog(null);
        });
        $('pdCancel').addEventListener('click', closeDetailDialog);
        $('pdRefresh').addEventListener('click', async function () {
            const loaded = await loadDetails(true);
            if (loaded) showMessage('Daftar detail berhasil diperbarui.', false);
        });

        async function init() {
            if (!jq || !jq.fn.datalist || !jq.fn.dialog ||
                !jq.fn.combobox || !jq.fn.numberbox || !jq.fn.form) {
                showMessage('Komponen JEasyUI Mobile tidak tersedia.', true);
                showListState('Daftar detail tidak dapat diinisialisasi.', true);
                return;
            }

            try {
                jq.parser.parse(root);

                jq('#pdPurchase').combobox({
                    valueField: 'purchase_id',
                    textField: 'purchase_label',
                    editable: false,
                    panelHeight: 'auto',
                    width: '100%',
                    onChange: function () {
                        renderPurchaseSummary();
                        if (ready) loadDetails(true);
                    }
                });

                jq('#pdProduct').combobox({
                    valueField: 'product_id',
                    textField: 'product_label',
                    editable: false,
                    panelHeight: 'auto',
                    width: '100%',
                    required: true,
                    onSelect: function (product) {
                        if (!editingId) {
                            jq('#pdPrice').numberbox(
                                'setValue',
                                product.purchase_price || ''
                            );
                        }
                        calculateSubtotal();
                    }
                });

                jq('#pdQuantity').numberbox({
                    min: 1,
                    precision: 0,
                    width: '100%',
                    onChange: calculateSubtotal
                });

                jq('#pdPrice').numberbox({
                    min: 0.01,
                    precision: 2,
                    groupSeparator: ',',
                    width: '100%',
                    onChange: calculateSubtotal
                });

                jq('#pdList').datalist({
                    width: '100%',
                    height: 'auto',
                    border: false,
                    lines: true,
                    singleSelect: true,
                    valueField: 'purchase_detail_id',
                    textField: 'product_name',
                    textFormatter: renderDetailCard
                });

                jq(dialogElement).dialog({
                    title: 'Tambah Detail Pembelian',
                    width: Math.min(window.innerWidth - 24, 560),
                    height: 'auto',
                    closed: true,
                    modal: true,
                    resizable: false,
                    draggable: false,
                    shadow: true
                });

                jq('#pdQuantity').numberbox('textbox')
                    .on('input', calculateSubtotal);
                jq('#pdPrice').numberbox('textbox')
                    .on('input', calculateSubtotal);

                await loadOptions();
                ready = true;
                renderPurchaseSummary();
                await loadDetails(true);
                calculateSubtotal();
            } catch (error) {
                showMessage(error.message, true);
                showListState('Gagal memuat data detail pembelian.', true);
                console.error(error);
            }
        }

        init();
    })();
</script>
