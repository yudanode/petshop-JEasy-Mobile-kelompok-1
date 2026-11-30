(function () {
    const root = document.getElementById('stockModule');
    if (!root || root.dataset.initialized === '1') return;
    root.dataset.initialized = '1';

    const api = 'api/stock/';
    const form = root.querySelector('#stockForm');
    const productSelect = root.querySelector('#smProduct');
    const typeSelect = root.querySelector('#smType');
    const quantityInput = root.querySelector('#smQuantity');
    const quantityHint = root.querySelector('#smQuantityHint');
    const formMessage = root.querySelector('#smFormMessage');
    const purchaseSelect = root.querySelector('#smPurchase');
    const purchaseMessage = root.querySelector('#smPurchaseMessage');
    const rows = root.querySelector('#smRows');
    const mobileRows = root.querySelector('#smMobileRows');
    const status = root.querySelector('#smStatus');
    const searchInput = root.querySelector('#smSearch');
    const filterType = root.querySelector('#smFilterType');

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

        productSelect.innerHTML = '<option value="">-- Pilih produk --</option>';
        products.forEach(product => {
            const option = document.createElement('option');
            option.value = product.product_id;
            option.textContent =
                product.product_code + ' — ' + product.product_name +
                ' (stok: ' + product.stock + ' ' + (product.unit || 'pcs') + ')';
            productSelect.appendChild(option);
        });

        await loadPurchaseOptions();
    }

    async function loadPurchaseOptions() {
        const result = await request(api + 'purchase-options.php');
        const purchases = result.data || [];

        purchaseSelect.innerHTML = '<option value="">-- Pilih pembelian --</option>';

        purchases.forEach(purchase => {
            const option = document.createElement('option');
            option.value = purchase.purchase_id;
            option.textContent =
                purchase.purchase_number + ' — ' + purchase.supplier_name +
                ' (' + purchase.item_count + ' baris barang)';
            purchaseSelect.appendChild(option);
        });

        if (!purchases.length) {
            purchaseSelect.innerHTML = '<option value="">Tidak ada pembelian yang menunggu dicatat</option>';
        }
    }

    async function loadMovements() {
        status.textContent = 'Memuat riwayat stok...';
        status.classList.remove('offline');

        const params = new URLSearchParams();
        if (searchInput.value.trim()) params.set('q', searchInput.value.trim());
        if (filterType.value) params.set('type', filterType.value);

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
        const type = typeSelect.value;

        if (type === 'IN') {
            quantityInput.min = '1';
            quantityInput.value = quantityInput.value && Number(quantityInput.value) > 0 ? quantityInput.value : '1';
            quantityHint.textContent = 'Masukkan jumlah barang yang bertambah. Gunakan angka positif.';
        } else if (type === 'OUT') {
            quantityInput.min = '1';
            quantityInput.value = quantityInput.value && Number(quantityInput.value) > 0 ? quantityInput.value : '1';
            quantityHint.textContent = 'Masukkan jumlah barang yang keluar. Sistem akan menolak jika stok tidak cukup.';
        } else {
            quantityInput.removeAttribute('min');
            quantityInput.value = '1';
            quantityHint.textContent = 'Masukkan angka positif untuk menambah stok atau angka negatif untuk mengurangi stok. Contoh: -2.';
        }
    }

    typeSelect.addEventListener('change', updateQuantityHint);

    form.addEventListener('submit', async function (event) {
        event.preventDefault();
        showMessage(formMessage, '');

        const payload = {
            product_id: Number(productSelect.value),
            movement_type: typeSelect.value,
            quantity: Number(quantityInput.value),
            reference_code: root.querySelector('#smReference').value.trim(),
            notes: root.querySelector('#smNotes').value.trim()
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
            typeSelect.value = 'IN';
            updateQuantityHint();
            await loadOptions();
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

        const purchaseId = Number(purchaseSelect.value);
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
            await loadMovements();
        } catch (error) {
            showMessage(purchaseMessage, error.message, true);
        } finally {
            button.disabled = false;
            button.textContent = 'Catat penerimaan';
        }
    });

    root.querySelector('#smRefresh').addEventListener('click', loadMovements);
    filterType.addEventListener('change', loadMovements);

    let searchTimer = null;
    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(loadMovements, 250);
    });

    form.addEventListener('reset', function () {
        setTimeout(updateQuantityHint, 0);
        showMessage(formMessage, '');
    });

    updateQuantityHint();

    loadOptions().catch(error => {
        showMessage(formMessage, error.message, true);
    });

    loadMovements();
})();
