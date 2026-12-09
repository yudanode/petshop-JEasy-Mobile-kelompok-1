<?php
if (!defined('PETSHOP_PAGE_ROUTER')) {
    http_response_code(404);
    exit;
}
?>
<section id="productsModule">

    <style>
        #productsModule {
            padding: 12px;
            color: #244b3d;
        }

        #productsModule * {
            box-sizing: border-box;
        }

        #productsModule .m-toolbar {
            background: #245c4a;
            color: white;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        #productsModule .m-title {
            color: white;
            font-size: 18px;
            font-weight: bold;
        }

        #productsModule .product-summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            margin-bottom: 15px;
        }

        #productsModule .summary-card {
            background: white;
            border: 1px solid #e1e9e4;
            border-radius: 10px;
            padding: 12px;
        }

        #productsModule .summary-card span {
            display: block;
            font-size: 11px;
            color: #718078;
        }

        #productsModule .summary-card strong {
            display: block;
            font-size: 22px;
            margin-top: 5px;
            color: #245c4a;
        }

        #productsModule .product-panel {
            background: white;
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 12px;
        }


        #productsModule {
            width: 100%;
            max-width: 100%;
            min-width: 0;
        }

        #productsModule .product-panel {
            width: 100%;
            max-width: 100%;
            min-width: 0;
        }

        #productsModule .product-filters {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(0, 1fr);
            gap: 10px;
            width: 100%;
            min-width: 0;
            margin-bottom: 12px;
        }

        #productsModule .product-filters>* {
            width: 100% !important;
            min-width: 0;
            max-width: 100%;
        }

        #productsModule .product-filters .textbox,
        #productsModule .product-filters .combo {
            width: 100% !important;
            max-width: 100%;
            min-width: 0;
            box-sizing: border-box;
        }

        #productsModule .product-filters input {
            max-width: 100%;
        }

        #productsModule .product-list,
        #productsModule #productList {
            width: 100%;
            max-width: 100%;
            min-width: 0;
        }

        @media(max-width:600px) {
            #productsModule .product-filters {
                grid-template-columns: minmax(0, 1fr);
            }
        }


        #productsModule .product-card {
            padding: 12px;
            background: white;
        }

        #productsModule .product-card-top {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            align-items: flex-start;
        }

        #productsModule .product-name {
            font-size: 15px;
            font-weight: bold;
        }

        #productsModule .product-code {
            color: #718078;
            font-size: 11px;
            margin-top: 4px;
        }

        #productsModule .product-info {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 12px;
            font-size: 12px;
        }

        #productsModule .stock-badge {
            border-radius: 20px;
            padding: 4px 9px;
            background: #e7f4eb;
            color: #287448;
            font-size: 11px;
            white-space: nowrap;
        }

        #productsModule .stock-low {
            background: #fff1d9;
            color: #956000;
        }

        #productsModule .stock-empty {
            background: #fce9e7;
            color: #a43d35;
        }

        #productsModule .product-actions {
            display: flex;
            gap: 8px;
            margin-top: 12px;
        }

        #productsModule .product-actions button {
            flex: 1;
        }

        #productsModule .btn-product {
            padding: 9px 12px;
            border: 0;
            border-radius: 7px;
            cursor: pointer;
            font-size: 12px;
        }

        #productsModule .btn-edit {
            background: #eaf2ed;
            color: #245c4a;
        }

        #productsModule .btn-delete {
            background: #fce9e7;
            color: #a43d35;
        }

        #productsModule button:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        #productsModule .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        #productsModule .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        #productsModule .form-group.full {
            grid-column: 1 / -1;
        }

        #productsModule .form-group label {
            font-size: 12px;
            font-weight: bold;
        }

        #productsModule .form-group input,
        #productsModule .form-group select {
            width: 100%;
        }

        #productsModule .form-actions {
            display: flex;
            gap: 8px;
            margin-top: 18px;
            justify-content: flex-end;
        }

        #productsModule .form-actions button {
            padding: 10px 15px;
            border: 0;
            border-radius: 7px;
        }

        #productsModule .save-button {
            background: #245c4a;
            color: white;
        }

        #productsModule .cancel-button {
            background: #eaf2ed;
            color: #245c4a;
        }

        #productsModule .product-message {
            font-size: 12px;
            margin-top: 10px;
            color: #36765c;
        }

        #productsModule .product-message.error {
            color: #bd3737;
        }

        #productsModule .empty-state {
            text-align: center;
            padding: 20px;
            color: #718078;
        }

        #productsModule .datagrid-row td {
            border-color: #edf1ee;
        }

        #productsModule .datagrid-cell {
            white-space: normal !important;
            height: auto !important;
            padding: 0 !important;
        }

        @media(max-width:480px) {
            #productsModule {
                padding: 8px;
            }

            #productsModule .form-grid {
                grid-template-columns: 1fr;
            }

            #productsModule .form-group.full {
                grid-column: auto;
            }

            #productsModule .product-filters {
                grid-template-columns: 1fr;
            }

            #productsModule .summary-card {
                padding: 9px;
            }

            #productsModule .summary-card strong {
                font-size: 19px;
            }
        }
    </style>

    <!-- TOOLBAR J EASY UI MOBILE -->
    <header class="m-toolbar">
        <div class="m-title">Manajemen Produk</div>

        <div class="m-right">
            <a href="javascript:void(0)"
                id="addProductBtn"
                class="easyui-linkbutton"
                data-options="iconCls:'icon-add',plain:true">
                Tambah
            </a>
        </div>
    </header>

    <!-- RINGKASAN -->
    <div class="product-summary">

        <div class="summary-card">
            <span>Total Produk</span>
            <strong id="totalProducts">0</strong>
        </div>

        <div class="summary-card">
            <span>Stok Menipis</span>
            <strong id="lowProducts">0</strong>
        </div>

        <div class="summary-card">
            <span>Stok Habis</span>
            <strong id="emptyProducts">0</strong>
        </div>

    </div>

    <!-- FILTER PRODUK -->
    <div class="product-panel">

        <div class="product-filters">

            <input id="searchProduct"
                class="easyui-textbox"
                data-options="prompt:'Cari kode atau nama produk'"
                style="width:100%">

            <select id="filterCategory"
                style="width:100%">
            </select>

        </div>

        <a href="javascript:void(0)"
            id="refreshProducts"
            class="easyui-linkbutton"
            data-options="iconCls:'icon-reload'">
            Refresh
        </a>

    </div>

    <!-- DATALIST J EASY UI -->
    <div class="product-panel">

        <div id="productList" style="width:100%;height:480px"></div>

        <div id="emptyProductsMessage"
            class="empty-state"
            hidden>
            Belum ada produk.
        </div>

        <p id="productMessage" class="product-message"></p>

    </div>

    <!-- DIALOG FORM PRODUK -->
    <div id="productDialog"
        title="Form Produk"
        style="display:none;padding:15px">

        <form id="productForm" novalidate>

            <input type="hidden"
                name="product_id"
                id="productId">

            <div class="form-grid">

                <div class="form-group full">
                    <label>Kategori *</label>
                    <select name="category_id"
                        id="productCategory"
                        required
                        style="width:100%">
                    </select>
                </div>

                <div class="form-group">
                    <label>Kode Produk *</label>
                    <input class="easyui-textbox"
                        name="product_code"
                        id="productCode"
                        maxlength="30"
                        required
                        style="width:100%">
                </div>

                <div class="form-group">
                    <label>Nama Produk *</label>
                    <input class="easyui-textbox"
                        name="product_name"
                        id="productName"
                        maxlength="150"
                        required
                        style="width:100%">
                </div>

                <div class="form-group">
                    <label>Brand</label>
                    <input class="easyui-textbox"
                        name="brand"
                        id="productBrand"
                        maxlength="100"
                        style="width:100%">
                </div>

                <div class="form-group">
                    <label>Jenis Hewan</label>
                    <input class="easyui-textbox"
                        name="animal_type"
                        id="animalType"
                        maxlength="50"
                        style="width:100%">
                </div>

                <div class="form-group">
                    <label>Satuan</label>
                    <input class="easyui-textbox"
                        name="unit"
                        id="productUnit"
                        value="pcs"
                        maxlength="20"
                        style="width:100%">
                </div>

                <div class="form-group">
                    <label>Stok Minimum *</label>
                    <input class="easyui-numberbox"
                        type="text"
                        name="minimum_stock"
                        id="minimumStock"
                        value="0"
                        required
                        data-options="min:0,precision:0"
                        style="width:100%">
                </div>

                <div class="form-group">
                    <label>Harga Beli *</label>
                    <input class="easyui-numberbox"
                        type="text"
                        name="purchase_price"
                        id="purchasePrice"
                        required
                        data-options="min:0,precision:2,groupSeparator:','"
                        style="width:100%">
                </div>

                <div class="form-group">
                    <label>Harga Jual *</label>
                    <input class="easyui-numberbox"
                        type="text"
                        name="selling_price"
                        id="sellingPrice"
                        required
                        data-options="min:0,precision:2,groupSeparator:','"
                        style="width:100%">
                </div>

            </div>

            <p id="formMessage" class="product-message"></p>

            <div class="form-actions">

                <button type="button"
                    id="cancelProduct"
                    class="cancel-button">
                    Batal
                </button>

                <button type="submit"
                    id="saveProduct"
                    class="save-button">
                    Simpan Produk
                </button>

            </div>

        </form>
    </div>

</section>

<script>
    (function() {

        const root = document.getElementById('productsModule');

        if (!root || root.dataset.initialized === '1') return;

        root.dataset.initialized = '1';

        const jq = window.jQuery;

        const API = {
            products: 'api/products/',
            categories: 'api/categories/'
        };

        let products = [];
        let categories = [];
        let editMode = false;

        const $ = id => document.getElementById(id);

        function esc(value) {
            return String(value ?? '').replace(/[&<>"']/g, c => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[c]);
        }

        function money(value) {
            return 'Rp' + Number(value || 0).toLocaleString('id-ID');
        }

        async function request(url, options = {}) {

            const response = await fetch(url, options);

            let result;

            try {
                result = await response.json();
            } catch (e) {
                throw new Error('Respons server bukan JSON.');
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

        // LOAD KATEGORI
        async function loadCategories() {

            const result = await request(API.categories + 'index.php');

            categories = result.data || [];

            const categoryData = categories.map(c => ({
                category_id: String(c.category_id),
                category_name: c.category_name
            }));

            jq('#productCategory').combobox('loadData', categoryData);

            jq('#filterCategory').combobox('loadData', [{
                    category_id: '',
                    category_name: 'Semua Kategori'
                },
                ...categoryData
            ]);

            jq('#filterCategory').combobox('setValue', '');
        }

        // LOAD PRODUK
        async function loadProducts() {

            try {

                showMessage('productMessage', 'Memuat produk...');

                const result = await request(API.products + 'index.php');

                products = result.data || [];

                updateSummary();

                renderProducts();

                showMessage(
                    'productMessage',
                    products.length + ' produk berhasil dimuat.'
                );

            } catch (error) {

                jq('#productList').datalist('loadData', {
                    total: 0,
                    rows: []
                });

                $('emptyProductsMessage').hidden = false;

                $('emptyProductsMessage').textContent = error.message;

                showMessage('productMessage', error.message, true);
            }
        }

        // RINGKASAN
        function updateSummary() {

            $('totalProducts').textContent = products.length;

            $('lowProducts').textContent = products.filter(p =>
                Number(p.stock) > 0 &&
                Number(p.stock) <= Number(p.minimum_stock)
            ).length;

            $('emptyProducts').textContent = products.filter(p =>
                Number(p.stock) === 0
            ).length;
        }

        // RENDER DATALIST
        function renderProducts() {

            const keyword = String($('searchProduct').value || '')
                .toLowerCase()
                .trim();

            const category = String(
                jq('#filterCategory').combobox('getValue') || ''
            );

            const filtered = products.filter(p => {

                const matchKeyword =
                    String(p.product_name).toLowerCase().includes(keyword) ||
                    String(p.product_code).toLowerCase().includes(keyword);

                const matchCategory = !category ||
                    String(p.category_id) === category;

                return matchKeyword && matchCategory;
            });

            $('emptyProductsMessage').hidden = filtered.length > 0;

            if (!filtered.length) {

                $('emptyProductsMessage').textContent =
                    'Produk tidak ditemukan.';

            }

            jq('#productList').datalist('loadData', {
                total: filtered.length,
                rows: filtered
            });
        }

        // BUKA FORM
        function openModal(product = null) {

            editMode = !!product;

            $('productForm').reset();

            $('productId').value = product?.product_id || '';

            jq('#productCategory').combobox(
                'setValue',
                product?.category_id ? String(product.category_id) : ''
            );

            jq('#productCode').textbox(
                'setValue',
                product?.product_code || ''
            );

            jq('#productName').textbox(
                'setValue',
                product?.product_name || ''
            );

            jq('#productBrand').textbox(
                'setValue',
                product?.brand || ''
            );

            jq('#animalType').textbox(
                'setValue',
                product?.animal_type || ''
            );

            jq('#productUnit').textbox(
                'setValue',
                product?.unit || 'pcs'
            );

            jq('#minimumStock').numberbox(
                'setValue',
                product?.minimum_stock ?? 0
            );

            jq('#purchasePrice').numberbox(
                'setValue',
                product?.purchase_price ?? ''
            );

            jq('#sellingPrice').numberbox(
                'setValue',
                product?.selling_price ?? ''
            );

            $('saveProduct').textContent =
                editMode ? 'Simpan Perubahan' : 'Simpan Produk';

            showMessage('formMessage', '');

            jq('#productDialog').dialog(
                'setTitle',
                editMode ? 'Edit Produk' : 'Tambah Produk'
            );

            jq('#productDialog').dialog('open');

            jq('#productDialog').dialog('center');
        }

        // TUTUP FORM
        function closeModal() {

            jq('#productDialog').dialog('close');
        }

        // TAMBAH DAN EDIT
        $('productForm').addEventListener('submit', async function(e) {

            e.preventDefault();

            if (!jq(this).form('validate')) return;

            const button = $('saveProduct');

            button.disabled = true;

            button.textContent = 'Menyimpan...';

            try {
                const formData = new FormData();
                const categoryId = jq('#productCategory').combobox('getValue');
                const minimumStock = jq('#minimumStock').numberbox('getValue');
                const purchasePrice = jq('#purchasePrice').numberbox('getValue');
                const sellingPrice = jq('#sellingPrice').numberbox('getValue');

                formData.append('category_id', String(categoryId || '').trim());
                formData.append('product_code', jq('#productCode').textbox('getValue').trim());
                formData.append('product_name', jq('#productName').textbox('getValue').trim());
                formData.append('brand', jq('#productBrand').textbox('getValue').trim());
                formData.append('animal_type', jq('#animalType').textbox('getValue').trim());
                formData.append('unit', jq('#productUnit').textbox('getValue').trim());
                formData.append('minimum_stock', String(minimumStock || 0).replace(/,/g, ''));
                formData.append('purchase_price', String(purchasePrice || '').replace(/,/g, ''));
                formData.append('selling_price', String(sellingPrice || '').replace(/,/g, ''));

                if (editMode) {
                    formData.append('product_id', $('productId').value);
                }

                const endpoint = editMode ?
                    'update.php' :
                    'create.php';

                const result = await request(
                    API.products + endpoint, {
                        method: 'POST',
                        body: formData
                    }
                );

                closeModal();

                await loadProducts();

                showMessage('productMessage', result.message);

            } catch (error) {

                showMessage('formMessage', error.message, true);

            } finally {

                button.disabled = false;

                button.textContent =
                    editMode ? 'Simpan Perubahan' : 'Simpan Produk';
            }
        });

        // HAPUS PRODUK
        async function deleteProduct(product, button) {

            if (Number(product.stock) !== 0) {

                showMessage(
                    'productMessage',
                    'Stok produk harus 0 sebelum dihapus.',
                    true
                );

                return;
            }

            const doDelete = async () => {

                button.disabled = true;

                try {

                    const data = new FormData();

                    data.append('product_id', product.product_id);

                    const result = await request(
                        API.products + 'delete.php', {
                            method: 'POST',
                            body: data
                        }
                    );

                    await loadProducts();

                    showMessage('productMessage', result.message);

                } catch (error) {

                    showMessage('productMessage', error.message, true);

                    button.disabled = false;
                }
            };

            if (jq.messager) {

                jq.messager.confirm(
                    'Konfirmasi Hapus',
                    'Yakin ingin menghapus ' + product.product_name + '?',
                    function(confirmed) {

                        if (confirmed) {
                            doDelete();
                        }

                    }
                );

            } else if (window.confirm(
                    'Yakin ingin menghapus ' + product.product_name + '?'
                )) {

                await doDelete();
            }
        }

        // EVENT TAMBAH, EDIT, DAN HAPUS
        root.addEventListener('click', function(e) {

            // TOMBOL TAMBAH
            const addButton = e.target.closest('#addProductBtn');

            if (addButton) {

                e.preventDefault();
                e.stopPropagation();

                openModal();

                return;
            }

            // TOMBOL EDIT / HAPUS
            const actionButton = e.target.closest('button[data-action]');

            if (!actionButton) return;

            e.preventDefault();
            e.stopPropagation();

            const id = Number(actionButton.dataset.id);

            const product = products.find(p =>
                Number(p.product_id) === id
            );

            if (!product) return;

            if (actionButton.dataset.action === 'edit') {

                openModal(product);

            } else if (actionButton.dataset.action === 'delete') {

                deleteProduct(product, actionButton);

            }

        }, true);

        $('cancelProduct').addEventListener('click', closeModal);

        $('refreshProducts').addEventListener('click', function(e) {

            e.preventDefault();

            loadProducts();
        });

        $('searchProduct').addEventListener('input', renderProducts);

        // INISIALISASI J EASY UI
        async function init() {

            try {

                // Parse komponen EasyUI dalam modul ini
                jq.parser.parse(root);

                // ComboBox kategori
                jq('#productCategory').combobox({
                    valueField: 'category_id',
                    textField: 'category_name',
                    editable: false,
                    panelHeight: 'auto',
                    width: '100%',
                    required: true
                });

                jq('#filterCategory').combobox({
                    valueField: 'category_id',
                    textField: 'category_name',
                    editable: false,
                    panelHeight: 'auto',
                    width: '100%',
                    onChange: renderProducts
                });

                // DataList
                jq('#productList').datalist({

                    width: '100%',
                    height: 480,
                    border: false,
                    lines: true,
                    singleSelect: true,

                    valueField: 'product_id',
                    textField: 'product_name',

                    textFormatter: function(value, row, index) {

                        const stock = Number(row.stock);

                        const minimum = Number(row.minimum_stock);

                        let badge = 'stock-badge';

                        let status = 'Tersedia';

                        if (stock === 0) {

                            badge += ' stock-empty';

                            status = 'Habis';

                        } else if (stock <= minimum) {

                            badge += ' stock-low';

                            status = 'Menipis';
                        }

                        return `
                        <div class="product-card">

                            <div class="product-card-top">

                                <div>
                                    <div class="product-name">
                                        ${esc(row.product_name)}
                                    </div>

                                    <div class="product-code">
                                        ${esc(row.product_code)}
                                        ·
                                        ${esc(row.category_name)}
                                    </div>
                                </div>

                                <span class="${badge}">
                                    ${status}
                                </span>

                            </div>

                            <div class="product-info">

                                <span>
                                    Harga jual:
                                    <strong>${money(row.selling_price)}</strong>
                                </span>

                                <span>
                                    Stok:
                                    <strong>${stock} ${esc(row.unit)}</strong>
                                </span>

                            </div>

                            <div class="product-actions">

                                <button type="button"
                                    class="btn-product btn-edit"
                                    data-action="edit"
                                    data-id="${Number(row.product_id)}">
                                    Edit
                                </button>

                                <button type="button"
                                    class="btn-product btn-delete"
                                    data-action="delete"
                                    data-id="${Number(row.product_id)}"
                                    ${stock > 0 ? 'disabled' : ''}>
                                    Hapus
                                </button>

                            </div>

                        </div>
                    `;
                    }
                });

                // Dialog form
                jq('#productDialog').dialog({

                    title: 'Tambah Produk',

                    width: Math.min(window.innerWidth - 24, 560),

                    height: Math.min(window.innerHeight - 30, 720),

                    closed: true,

                    modal: true,

                    resizable: false,

                    draggable: false,

                    shadow: true
                });

                // Ambil data database
                await loadCategories();

                await loadProducts();

            } catch (error) {

                showMessage('productMessage', error.message, true);

                console.error(error);
            }
        }

        if (
            jq &&
            jq.fn.datalist &&
            jq.fn.dialog &&
            jq.fn.combobox
        ) {

            jq(init);

        } else {

            showMessage(
                'productMessage',
                'Komponen JEasyUI belum berhasil dimuat.',
                true
            );
        }

    })();
</script>