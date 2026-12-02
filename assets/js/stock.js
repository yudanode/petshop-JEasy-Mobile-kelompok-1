(function () {
    const root = document.getElementById('stockModule');
    if (!root || root.dataset.initialized === '1') return;
    root.dataset.initialized = '1';

    const jq = window.jQuery;
    const api = 'api/stock/';
    const form = root.querySelector('#stockForm');
    const quantityHint = root.querySelector('#smQuantityHint');
    const formMessage = root.querySelector('#smFormMessage');
    const purchaseMessage = root.querySelector('#smPurchaseMessage');
    const rows = root.querySelector('#smRows');
    const mobileRows = root.querySelector('#smMobileRows');
    const status = root.querySelector('#smStatus');
    const inventoryStatus = root.querySelector('#smInventoryStatus');
    const inventoryList = root.querySelector('#smInventoryList');
    let inventory = [];
    let inventoryLoaded = false;

    function esc(value) {
        return String(value ?? '').replace(/[&<>"']/g, c => ({
            '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#039;'
        })[c]);
    }

    function signedQuantity(type, quantity) {
        const n = Number(quantity || 0);
        if (type === 'IN') return '+' + n;
        if (type === 'OUT') return '-' + n;
        return (n > 0 ? '+' : '') + n;
    }

    function typeText(type) {
        return ({IN:'Stok masuk', OUT:'Stok keluar', ADJUSTMENT:'Penyesuaian'})[type] || type;
    }

    function typeClass(type) {
        return ({IN:'in', OUT:'out', ADJUSTMENT:'adjustment'})[type] || '';
    }

    function comboValue(id) {
        return String(jq('#' + id).combobox('getValue') || '');
    }

    function textboxValue(id) {
        const input = jq('#' + id).textbox('textbox');
        if (input.hasClass('textbox-prompt')) return '';
        return String(input.val() || '');
    }

    async function request(url, options = {}) {
        const response = await fetch(url, {
            ...options,
            headers: {
                'Content-Type':'application/json',
                ...(options.headers || {})
            }
        });

        let result;
        try {
            result = await response.json();
        } catch (_) {
            throw new Error('Respons server bukan JSON. Periksa error PHP.');
        }

        if (!response.ok || result.success === false) {
            throw new Error(result.message || 'Permintaan gagal.');
        }
        return result;
    }

    function showMessage(element, message, isError = false) {
        element.textContent = message || '';
        element.classList.toggle('error', !!isError);
    }

    async function loadOptions() {
        const result = await request(api + 'options.php');
        const products = result.data.products || [];

        jq('#smProduct').combobox('loadData', products.map(product => ({
            product_id: String(product.product_id),
            product_label: product.product_code + ' — ' + product.product_name +
                ' (stok: ' + product.stock + ' ' + (product.unit || 'pcs') + ')'
        })));
        jq('#smProduct').combobox('clear');

        await loadPurchaseOptions();
    }

    async function loadPurchaseOptions() {
        const result = await request(api + 'purchase-options.php');
        const purchases = result.data || [];

        jq('#smPurchase').combobox('loadData', purchases.map(purchase => ({
            purchase_id: String(purchase.purchase_id),
            purchase_label: purchase.purchase_number + ' — ' +
                purchase.supplier_name + ' (' + purchase.item_count + ' baris barang)'
        })));
        jq('#smPurchase').combobox('clear');
        showMessage(
            purchaseMessage,
            purchases.length ? '' : 'Tidak ada pembelian yang menunggu dicatat.'
        );
    }

    function availability(product) {
        const stock = Number(product.stock);
        const minimum = Number(product.minimum_stock);

        if (stock <= 0) return {key:'out', label:'Habis'};
        if (stock <= minimum) return {key:'low', label:'Menipis'};
        return {key:'available', label:'Tersedia'};
    }

    function updateInventorySummary() {
        const low = inventory.filter(product => availability(product).key === 'low').length;
        const out = inventory.filter(product => availability(product).key === 'out').length;
        const units = inventory.reduce((sum, product) => sum + Number(product.stock || 0), 0);

        root.querySelector('#smTotalProducts').textContent = inventory.length;
        root.querySelector('#smStockUnits').textContent = units;
        root.querySelector('#smLowStock').textContent = low;
        root.querySelector('#smOutOfStock').textContent = out;
    }

    function renderInventory() {
        const keyword = textboxValue('smInventorySearch')
            .trim()
            .toLocaleLowerCase('id-ID');
        const categoryId = comboValue('smInventoryCategory');
        const stockFilter = comboValue('smInventoryFilter');

        const filtered = inventory.filter(product => {
            const matchesKeyword =
                String(product.product_name || '').toLocaleLowerCase('id-ID').includes(keyword) ||
                String(product.product_code || '').toLocaleLowerCase('id-ID').includes(keyword);
            const matchesCategory = !categoryId ||
                String(product.category_id) === categoryId;
            const matchesStock = !stockFilter ||
                availability(product).key === stockFilter;

            return matchesKeyword && matchesCategory && matchesStock;
        });

        inventoryList.classList.remove('stock-list-error');
        jq('#smInventoryList').datalist('loadData', {
            total: filtered.length,
            rows: filtered
        });

        if (!inventory.length) {
            inventoryStatus.textContent = 'Belum ada data produk.';
        } else if (!filtered.length) {
            inventoryStatus.textContent = 'Produk tidak ditemukan untuk filter ini.';
        } else {
            inventoryStatus.textContent =
                filtered.length + ' dari ' + inventory.length + ' produk ditampilkan.';
        }
    }

    async function loadInventory() {
        inventoryStatus.textContent = 'Memuat daftar stok...';
        inventoryStatus.classList.remove('offline');

        try {
            const result = await request('api/products/index.php');
            if (!Array.isArray(result.data)) {
                throw new Error('Respons data stok tidak valid.');
            }
            inventory = result.data;
            inventoryLoaded = true;
            updateInventorySummary();

            const selectedCategory = comboValue('smInventoryCategory');
            const categories = new Map();
            inventory.forEach(product => {
                if (product.category_id && product.category_name) {
                    categories.set(String(product.category_id), {
                        category_id: String(product.category_id),
                        category_name: product.category_name
                    });
                }
            });

            const categoryOptions = [
                {category_id:'', category_name:'Semua kategori'},
                ...Array.from(categories.values())
            ];
            jq('#smInventoryCategory').combobox('loadData', categoryOptions);
            jq('#smInventoryCategory').combobox('setValue',
                categories.has(selectedCategory) ? selectedCategory : '');
            renderInventory();
        } catch (error) {
            inventoryStatus.textContent = inventoryLoaded
                ? 'Gagal memperbarui stok. Data yang ditampilkan adalah hasil pemuatan terakhir. ' +
                    error.message
                : 'Data stok tidak tersedia. ' + error.message;
            inventoryStatus.classList.add('offline');
            console.error(error);
        }
    }

    async function loadMovements() {
        status.textContent = 'Memuat riwayat stok...';
        status.classList.remove('offline');

        const params = new URLSearchParams();
        const keyword = textboxValue('smSearch').trim();
        const movementType = comboValue('smFilterType');
        if (keyword) params.set('q', keyword);
        if (movementType) params.set('type', movementType);

        try {
            const result = await request(api + 'index.php?' + params.toString());
            const data = result.data || {};
            const movements = data.movements || [];
            const summary = data.summary || {};

            root.querySelector('#smTotal').textContent = summary.total_movements || 0;
            root.querySelector('#smIn').textContent = summary.total_in || 0;
            root.querySelector('#smOut').textContent = summary.total_out || 0;
            root.querySelector('#smAdjust').textContent = summary.total_adjustment || 0;

            if (!movements.length) {
                rows.innerHTML = '<tr><td colspan="6">Belum ada riwayat pergerakan stok.</td></tr>';
                mobileRows.innerHTML = '<p class="stock-hint">Belum ada riwayat pergerakan stok.</p>';
            } else {
                rows.innerHTML = movements.map(item => `
                    <tr>
                        <td>${esc(item.created_at)}</td>
                        <td><strong>${esc(item.product_name)}</strong><br><small>${esc(item.product_code)}</small></td>
                        <td><span class="stock-type ${typeClass(item.movement_type)}">${typeText(item.movement_type)}</span></td>
                        <td class="stock-quantity">${signedQuantity(item.movement_type, item.quantity)} ${esc(item.unit || 'pcs')}</td>
                        <td>${esc(item.reference_code || '-')}<br><small>${esc(item.notes || '')}</small></td>
                        <td>${esc(item.user_name || '-')}</td>
                    </tr>
                `).join('');

                mobileRows.innerHTML = movements.map(item => `
                    <article class="stock-mobile-card">
                        <div style="display:flex;justify-content:space-between;gap:8px;align-items:center">
                            <strong>${esc(item.product_name)}</strong>
                            <span class="stock-type ${typeClass(item.movement_type)}">${typeText(item.movement_type)}</span>
                        </div>
                        <div class="stock-quantity">${signedQuantity(item.movement_type, item.quantity)} ${esc(item.unit || 'pcs')}</div>
                        <div class="meta">
                            ${esc(item.product_code)} · ${esc(item.created_at)}<br>
                            Referensi: ${esc(item.reference_code || '-')}<br>
                            ${esc(item.notes || '')}<br>
                            Petugas: ${esc(item.user_name || '-')}
                        </div>
                    </article>
                `).join('');
            }

            status.textContent = 'Terhubung · ' + movements.length + ' catatan ditampilkan.';
        } catch (error) {
            status.textContent = error.message;
            status.classList.add('offline');
            rows.innerHTML = '<tr><td colspan="6">Gagal memuat riwayat stok.</td></tr>';
            mobileRows.innerHTML = '<p class="stock-hint">Gagal memuat riwayat stok.</p>';
        }
    }

    function updateQuantityHint() {
        const type = comboValue('smType');
        const currentQuantity = Number(jq('#smQuantity').numberbox('getValue'));

        if (type === 'IN') {
            if (!Number.isInteger(currentQuantity) || currentQuantity <= 0) {
                jq('#smQuantity').numberbox('setValue', 1);
            }
            quantityHint.textContent = 'Masukkan jumlah barang yang bertambah. Gunakan angka positif.';
        } else if (type === 'OUT') {
            if (!Number.isInteger(currentQuantity) || currentQuantity <= 0) {
                jq('#smQuantity').numberbox('setValue', 1);
            }
            quantityHint.textContent = 'Masukkan jumlah barang yang keluar. Sistem akan menolak jika stok tidak cukup.';
        } else {
            if (!Number.isInteger(currentQuantity) || currentQuantity === 0) {
                jq('#smQuantity').numberbox('setValue', 1);
            }
            quantityHint.textContent = 'Masukkan angka positif untuk menambah stok atau angka negatif untuk mengurangi stok. Contoh: -2.';
        }
    }

    form.addEventListener('submit', async function (event) {
        event.preventDefault();
        showMessage(formMessage, '');

        const payload = {
            product_id: Number(comboValue('smProduct')),
            movement_type: comboValue('smType'),
            quantity: Number(jq('#smQuantity').numberbox('getValue')),
            reference_code: textboxValue('smReference').trim(),
            notes: textboxValue('smNotes').trim()
        };

        if (!payload.product_id || !Number.isInteger(payload.quantity) || payload.quantity === 0) {
            showMessage(formMessage, 'Pilih produk dan masukkan jumlah bilangan bulat yang tidak 0.', true);
            return;
        }

        if (payload.movement_type !== 'ADJUSTMENT' && payload.quantity <= 0) {
            showMessage(formMessage, 'Jumlah IN dan OUT harus berupa angka positif.', true);
            return;
        }

        const saveButton = root.querySelector('#smSave');
        saveButton.disabled = true;
        saveButton.textContent = 'Menyimpan...';

        try {
            const result = await request(api + 'create.php', {
                method:'POST',
                body:JSON.stringify(payload)
            });

            showMessage(
                formMessage,
                result.message + ' Stok ' + result.data.product_name +
                ': ' + result.data.old_stock + ' → ' + result.data.new_stock + '.'
            );

            form.reset();
            jq('#smProduct').combobox('clear');
            jq('#smType').combobox('setValue', 'IN');
            jq('#smQuantity').numberbox('setValue', 1);
            jq('#smReference').textbox('clear');
            jq('#smNotes').textbox('clear');
            updateQuantityHint();
            await loadOptions();
            await loadInventory();
            await loadMovements();
        } catch (error) {
            showMessage(formMessage, error.message, true);
        } finally {
            saveButton.disabled = false;
            saveButton.textContent = 'Simpan pergerakan';
        }
    });

    root.querySelector('#smReceive').addEventListener('click', async function () {
        showMessage(purchaseMessage, '');

        const purchaseId = Number(comboValue('smPurchase'));
        if (!purchaseId) {
            showMessage(purchaseMessage, 'Pilih transaksi pembelian terlebih dahulu.', true);
            return;
        }

        const button = root.querySelector('#smReceive');
        button.disabled = true;
        button.textContent = 'Memproses...';

        try {
            const result = await request(api + 'receive-purchase.php', {
                method:'POST',
                body:JSON.stringify({purchase_id:purchaseId})
            });

            showMessage(
                purchaseMessage,
                result.message + ' ' + result.data.movement_count +
                ' baris barang, total ' + result.data.total_units + ' unit.'
            );

            await loadPurchaseOptions();
            await loadOptions();
            await loadInventory();
            await loadMovements();
        } catch (error) {
            showMessage(purchaseMessage, error.message, true);
        } finally {
            button.disabled = false;
            button.textContent = 'Catat penerimaan';
        }
    });

    async function refreshAll() {
        await Promise.all([
            loadInventory(),
            loadMovements(),
            loadOptions().catch(error => {
                showMessage(formMessage, error.message, true);
            })
        ]);
    }

    root.querySelector('#smRefresh').addEventListener('click', refreshAll);

    let searchTimer = null;
    root.addEventListener('input', function (event) {
        const target = event.target;
        if (!target.matches('.textbox-text')) return;

        const filterGroup = target.closest('.stock-filters');
        if (!filterGroup) return;

        if (filterGroup.classList.contains('stock-inventory-filters')) {
            renderInventory();
            return;
        }

        clearTimeout(searchTimer);
        searchTimer = setTimeout(loadMovements, 250);
    });

    form.addEventListener('reset', function () {
        setTimeout(updateQuantityHint, 0);
        showMessage(formMessage, '');
    });

    async function init() {
        if (!jq || !jq.fn.datalist || !jq.fn.combobox ||
            !jq.fn.textbox || !jq.fn.numberbox) {
            throw new Error('Komponen jQuery EasyUI Mobile tidak tersedia.');
        }

        jq.parser.parse(root);

        jq('#smProduct').combobox({
            valueField:'product_id',
            textField:'product_label',
            editable:false,
            panelHeight:'auto',
            width:'100%'
        });
        jq('#smType').combobox({
            editable:false,
            panelHeight:'auto',
            width:'100%',
            onChange:updateQuantityHint
        });
        jq('#smPurchase').combobox({
            valueField:'purchase_id',
            textField:'purchase_label',
            editable:false,
            panelHeight:'auto',
            width:'100%'
        });
        jq('#smInventoryCategory').combobox({
            valueField:'category_id',
            textField:'category_name',
            editable:false,
            panelHeight:'auto',
            width:'100%',
            onChange:renderInventory
        });
        jq('#smInventoryFilter').combobox({
            editable:false,
            panelHeight:'auto',
            width:'100%',
            onChange:renderInventory
        });
        jq('#smFilterType').combobox({
            editable:false,
            panelHeight:'auto',
            width:'100%',
            onChange:loadMovements
        });

        jq('#smInventorySearch').textbox({
            prompt:'Cari nama atau kode produk',
            width:'100%'
        });
        jq('#smSearch').textbox({
            prompt:'Cari produk, referensi, keterangan...',
            width:'100%'
        });
        jq('#smQuantity').numberbox({precision:0,width:'100%'});
        jq('#smReference').textbox({
            prompt:'Contoh: MAN-001',
            width:'100%'
        });
        jq('#smNotes').textbox({
            prompt:'Contoh: Stok awal atau koreksi hasil pemeriksaan fisik.',
            multiline:true,
            width:'100%',
            height:72
        });

        jq('#smInventoryList').datalist({
            width:'100%',
            height:'auto',
            border:false,
            lines:true,
            singleSelect:true,
            valueField:'product_id',
            textField:'product_name',
            textFormatter:function(value, product) {
                const stock = Number(product.stock);
                const minimum = Number(product.minimum_stock);
                const state = availability(product);

                return `
                    <article class="stock-product-card">
                        <div class="stock-product-card-top">
                            <div>
                                <strong>${esc(product.product_name)}</strong>
                                <div class="meta">
                                    Kode: ${esc(product.product_code)} ·
                                    Kategori: ${esc(product.category_name || '-')}
                                </div>
                            </div>
                            <span class="stock-availability ${state.key}">${state.label}</span>
                        </div>
                        <div class="stock-product-quantity">
                            Stok ${stock} ${esc(product.unit || 'pcs')}
                            <span class="meta">· Minimum ${minimum}</span>
                        </div>
                    </article>
                `;
            }
        });

        updateQuantityHint();
        await refreshAll();
    }

    init().catch(error => {
        inventoryStatus.textContent = error.message;
        inventoryStatus.classList.add('offline');
        showMessage(formMessage, error.message, true);
        status.textContent = error.message;
        status.classList.add('offline');
        console.error(error);
    });
})();
