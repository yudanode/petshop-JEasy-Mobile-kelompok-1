<section id="productsModule">
    <style>
        #productsModule {
            color: #244b3d;
            padding: 15px;
        }

        #productsModule * {
            box-sizing: border-box;
        }

        #productsModule .product-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
        }

        #productsModule h2 {
            margin: 0 0 5px;
        }

        #productsModule p {
            margin: 0;
            color: #718078;
            font-size: 13px;
        }

        #productsModule .product-summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-bottom: 16px;
        }

        #productsModule .summary-card {
            background: white;
            border: 1px solid #e1e9e4;
            border-radius: 12px;
            padding: 15px;
        }

        #productsModule .summary-card span {
            display: block;
            color: #718078;
            font-size: 12px;
        }

        #productsModule .summary-card strong {
            display: block;
            font-size: 23px;
            margin-top: 7px;
        }

        #productsModule .product-panel {
            background: white;
            border: 1px solid #e1e9e4;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 15px;
        }

        #productsModule .product-toolbar {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 14px;
            flex-wrap: wrap;
        }

        #productsModule input,
        #productsModule select {
            min-height: 40px;
            padding: 9px 11px;
            border: 1px solid #d4dfd8;
            border-radius: 8px;
            background: white;
            font-size: 13px;
            color: #244b3d;
        }

        #productsModule .search-input {
            flex: 1;
            min-width: 180px;
        }

        #productsModule button {
            border: 0;
            padding: 10px 14px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
        }

        #productsModule button:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        #productsModule .btn-primary {
            background: #245e4b;
            color: white;
        }

        #productsModule .btn-secondary {
            background: #eaf2ed;
            color: #245e4b;
        }

        #productsModule .btn-danger {
            background: #fce9e7;
            color: #a43d35;
        }

        #productsModule .table-wrapper {
            overflow-x: auto;
        }

        #productsModule table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        #productsModule th {
            background: #f3f7f4;
            color: #53685c;
            text-align: left;
            padding: 12px;
            font-size: 12px;
        }

        #productsModule td {
            border-bottom: 1px solid #edf1ee;
            padding: 12px;
            font-size: 13px;
        }

        #productsModule .stock-badge {
            display: inline-block;
            border-radius: 20px;
            padding: 4px 9px;
            font-size: 11px;
            background: #e7f4eb;
            color: #287448;
        }

        #productsModule .stock-low {
            background: #fff1d9;
            color: #956000;
        }

        #productsModule .stock-empty {
            background: #fce9e7;
            color: #a43d35;
        }

        #productsModule .action-buttons {
            display: flex;
            gap: 5px;
        }

        #productsModule .modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(0, 0, 0, .48);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 15px;
            overflow-y: auto;
        }

        #productsModule .modal-overlay[hidden] {
            display: none;
        }

        #productsModule .modal-box {
            width: 100%;
            max-width: 540px;
            max-height: 90vh;
            overflow-y: auto;
            background: white;
            padding: 22px;
            border-radius: 14px;
        }

        #productsModule .modal-box h3 {
            margin: 0 0 15px;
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
            grid-column: 1/-1;
        }

        #productsModule .form-group label {
            font-size: 12px;
            font-weight: 600;
        }

        #productsModule .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 18px;
        }

        #productsModule .product-message {
            font-size: 13px;
            margin-top: 10px;
            min-height: 18px;
        }

        #productsModule .product-message.error {
            color: #bd3737;
        }

        #productsModule .empty-state {
            text-align: center;
            padding: 35px 10px;
            color: #718078;
        }

        @media(max-width:600px) {
            #productsModule {
                padding: 10px;
            }

            #productsModule .product-summary {
                gap: 6px;
            }

            #productsModule .summary-card {
                padding: 10px;
            }

            #productsModule .summary-card strong {
                font-size: 19px;
            }

            #productsModule .product-heading {
                align-items: flex-start;
            }

            #productsModule .product-toolbar {
                flex-direction: column;
            }

            #productsModule .search-input {
                width: 100%;
            }

            #productsModule .form-grid {
                grid-template-columns: 1fr;
            }

            #productsModule .form-group.full {
                grid-column: auto;
            }

            #productsModule .modal-box {
                padding: 16px;
            }
        }
    </style>

    <!-- HEADER -->
    <div class="product-heading">
        <div>
            <h2>Manajemen Produk</h2>
            <p>Kelola seluruh produk Pet Shop.</p>
        </div>
        <button class="btn-primary" id="addProductBtn">+ Tambah Produk</button>
    </div>

    <!-- SUMMARY -->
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

    <!-- PRODUCT TABLE -->
    <div class="product-panel">
        <div class="product-toolbar">
            <input class="search-input" id="searchProduct"
                type="search" placeholder="Cari kode atau nama produk...">

            <select id="filterCategory">
                <option value="">Semua Kategori</option>
            </select>

            <button class="btn-secondary" id="refreshProducts">Refresh</button>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga Jual</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="productTable">
                    <tr>
                        <td colspan="7" class="empty-state">Memuat produk...</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p id="productMessage" class="product-message"></p>
    </div>

    <!-- MODAL FORM -->
    <div class="modal-overlay" id="productModal" hidden>
        <div class="modal-box">
            <h3 id="modalTitle">Tambah Produk</h3>

            <form id="productForm">
                <input type="hidden" name="product_id" id="productId">

                <div class="form-grid">

                    <div class="form-group full">
                        <label>Kategori *</label>
                        <select name="category_id" id="productCategory" required>
                            <option value="">Pilih kategori</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Kode Produk *</label>
                        <input name="product_code" id="productCode"
                            maxlength="30" required>
                    </div>

                    <div class="form-group">
                        <label>Nama Produk *</label>
                        <input name="product_name" id="productName"
                            maxlength="150" required>
                    </div>

                    <div class="form-group">
                        <label>Brand</label>
                        <input name="brand" id="productBrand" maxlength="100">
                    </div>

                    <div class="form-group">
                        <label>Jenis Hewan</label>
                        <input name="animal_type" id="animalType"
                            maxlength="50" placeholder="Contoh: Kucing">
                    </div>

                    <div class="form-group">
                        <label>Satuan</label>
                        <input name="unit" id="productUnit"
                            maxlength="20" value="pcs">
                    </div>

                    <div class="form-group">
                        <label>Stok Minimum *</label>
                        <input type="number" name="minimum_stock"
                            id="minimumStock" min="0" step="1" value="0" required>
                    </div>

                    <div class="form-group">
                        <label>Harga Beli (Rp) *</label>
                        <input type="number" name="purchase_price"
                            id="purchasePrice" min="0" step="0.01" required>
                    </div>

                    <div class="form-group">
                        <label>Harga Jual (Rp) *</label>
                        <input type="number" name="selling_price"
                            id="sellingPrice" min="0" step="0.01" required>
                    </div>
                </div>

                <p class="product-message" id="formMessage"></p>

                <div class="modal-actions">
                    <button type="button" class="btn-secondary"
                        id="cancelProduct">Batal</button>
                    <button type="submit" class="btn-primary"
                        id="saveProduct">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
    (function() {
        const root = document.getElementById('productsModule');
        if (!root || root.dataset.initialized === '1') return;
        root.dataset.initialized = '1';

        const API = {
            products: 'api/products/',
            categories: 'api/categories/'
        };

        let products = [];
        let categories = [];
        let editMode = false;

        const $ = id => root.querySelector('#' + id);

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

        // LOAD KATEGORI
        async function loadCategories() {
            const result = await request(API.categories + 'index.php');
            categories = result.data || [];

            const options = categories.map(c =>
                `<option value="${Number(c.category_id)}">${esc(c.category_name)}</option>`
            ).join('');

            $('productCategory').innerHTML =
                '<option value="">Pilih kategori</option>' + options;

            $('filterCategory').innerHTML =
                '<option value="">Semua Kategori</option>' + options;
        }

        // LOAD PRODUK
        async function loadProducts() {
            $('productTable').innerHTML =
                '<tr><td colspan="7" class="empty-state">Memuat produk...</td></tr>';

            try {
                const result = await request(API.products + 'index.php');
                products = result.data || [];
                renderProducts();
                updateSummary();
                showMessage('productMessage',
                    products.length + ' produk berhasil dimuat.');
            } catch (error) {
                $('productTable').innerHTML =
                    '<tr><td colspan="7" class="empty-state">' +
                    esc(error.message) + '</td></tr>';
                showMessage('productMessage', error.message, true);
            }
        }

        // SUMMARY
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

        // RENDER TABLE
        function renderProducts() {
            const keyword = $('searchProduct').value.toLowerCase().trim();
            const category = $('filterCategory').value;

            const filtered = products.filter(p => {
                const matchKeyword =
                    String(p.product_name).toLowerCase().includes(keyword) ||
                    String(p.product_code).toLowerCase().includes(keyword);

                const matchCategory = !category || String(p.category_id) === category;

                return matchKeyword && matchCategory;
            });

            if (!filtered.length) {
                $('productTable').innerHTML =
                    '<tr><td colspan="7" class="empty-state">Produk tidak ditemukan.</td></tr>';
                return;
            }

            $('productTable').innerHTML = filtered.map((p, i) => {
                const stock = Number(p.stock);
                const minimum = Number(p.minimum_stock);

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
            <tr>
                <td>${i + 1}</td>
                <td>${esc(p.product_code)}</td>
                <td>
                    <strong>${esc(p.product_name)}</strong><br>
                    <small>${esc(p.brand || '-')}</small>
                </td>
                <td>${esc(p.category_name)}</td>
                <td>${money(p.selling_price)}</td>
                <td>
                    <span class="${badge}">
                        ${stock} ${esc(p.unit)} · ${status}
                    </span>
                </td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-secondary"
                            data-action="edit" data-id="${Number(p.product_id)}">
                            Edit
                        </button>
                        <button class="btn-danger"
                            data-action="delete" data-id="${Number(p.product_id)}"
                            ${stock > 0 ? 'disabled title="Stok harus 0 sebelum produk dihapus"' : ''}>
                            Hapus
                        </button>
                    </div>
                </td>
            </tr>`;
            }).join('');
        }

        // OPEN MODAL
        function openModal(product = null) {
            editMode = !!product;
            $('productForm').reset();

            $('modalTitle').textContent =
                editMode ? 'Edit Produk' : 'Tambah Produk';

            $('saveProduct').textContent =
                editMode ? 'Simpan Perubahan' : 'Simpan Produk';

            $('productId').value = product?.product_id || '';
            $('productCategory').value = product?.category_id || '';
            $('productCode').value = product?.product_code || '';
            $('productName').value = product?.product_name || '';
            $('productBrand').value = product?.brand || '';
            $('animalType').value = product?.animal_type || '';
            $('productUnit').value = product?.unit || 'pcs';
            $('minimumStock').value = product?.minimum_stock ?? 0;
            $('purchasePrice').value = product?.purchase_price ?? '';
            $('sellingPrice').value = product?.selling_price ?? '';

            showMessage('formMessage', '');
            $('productModal').hidden = false;
        }

        function closeModal() {
            $('productModal').hidden = true;
        }

        // CREATE / UPDATE
        $('productForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const button = $('saveProduct');
            button.disabled = true;
            button.textContent = 'Menyimpan...';

            try {
                const formData = new FormData(this);

                const endpoint = editMode ?
                    'update.php' :
                    'create.php';

                const result = await request(API.products + endpoint, {
                    method: 'POST',
                    body: formData
                });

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

        // EDIT / DELETE
        $('productTable').addEventListener('click', async function(e) {
            const button = e.target.closest('button[data-action]');
            if (!button) return;

            const id = Number(button.dataset.id);
            const product = products.find(p =>
                Number(p.product_id) === id
            );

            if (!product) return;

            if (button.dataset.action === 'edit') {
                openModal(product);
            }

            if (button.dataset.action === 'delete') {
                if (Number(product.stock) !== 0) {
                    alert('Produk masih memiliki stok.');
                    return;
                }

                if (!confirm('Yakin ingin menghapus produk ' +
                        product.product_name + '?')) return;

                const data = new FormData();
                data.append('product_id', id);

                button.disabled = true;

                try {
                    const result = await request(
                        API.products + 'delete.php', {
                            method: 'POST',
                            body: data
                        }
                    );

                    await loadProducts();
                    showMessage('productMessage', result.message);
                } catch (error) {
                    alert(error.message);
                    button.disabled = false;
                }
            }
        });

        // EVENT LISTENERS
        $('addProductBtn').addEventListener('click', () => openModal());
        $('cancelProduct').addEventListener('click', closeModal);
        $('refreshProducts').addEventListener('click', loadProducts);

        $('searchProduct').addEventListener('input', renderProducts);
        $('filterCategory').addEventListener('change', renderProducts);

        $('productModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });

        // INITIALIZATION
        async function init() {
            try {
                await loadCategories();
                await loadProducts();
            } catch (error) {
                showMessage('productMessage', error.message, true);
            }
        }

        init();
    })();
</script>