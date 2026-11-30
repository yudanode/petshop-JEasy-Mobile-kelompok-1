<section id="purchaseDetailsModule">

<style>
#purchaseDetailsModule {
    padding: 18px;
    color: #244b3d;
}
#purchaseDetailsModule .pd-card {
    background: #fff;
    border: 1px solid #e0e8e3;
    border-radius: 14px;
    padding: 18px;
    margin-bottom: 16px;
}
#purchaseDetailsModule h2,
#purchaseDetailsModule h3 {
    margin-top: 0;
}
#purchaseDetailsModule label {
    display: block;
    margin-top: 12px;
    font-size: 14px;
    font-weight: 600;
}
#purchaseDetailsModule input,
#purchaseDetailsModule select {
    display: block;
    width: 100%;
    box-sizing: border-box;
    padding: 12px;
    margin-top: 6px;
    border: 1px solid #ccd8d1;
    border-radius: 8px;
    background: #fff;
    font-size: 14px;
}
#purchaseDetailsModule button {
    padding: 10px 14px;
    border: 0;
    border-radius: 8px;
    margin: 4px 3px 0 0;
    cursor: pointer;
}
#purchaseDetailsModule .primary {
    background: #245e4b;
    color: #fff;
}
#purchaseDetailsModule .secondary {
    background: #e8f1ec;
    color: #245e4b;
}
#purchaseDetailsModule .danger {
    background: #fde8e8;
    color: #a52b2b;
}
#purchaseDetailsModule .pd-item {
    border: 1px solid #e0e8e3;
    border-radius: 10px;
    padding: 14px;
    margin-top: 10px;
}
#purchaseDetailsModule .pd-item p {
    margin: 6px 0;
    color: #65766d;
    font-size: 14px;
}
#purchaseDetailsModule .pd-message {
    margin-top: 12px;
    font-size: 14px;
}
#purchaseDetailsModule .pd-subtotal {
    background: #f1f6f3;
    border-radius: 8px;
    padding: 12px;
    margin-top: 12px;
    font-weight: 700;
}
@media(max-width:600px) {
    #purchaseDetailsModule { padding: 12px; }
}
</style>

<h2>Detail Pembelian</h2>
<p>Tambahkan produk ke transaksi pembelian yang sudah dibuat.</p>

<div class="pd-card">
    <h3>Tambah Detail Barang</h3>

    <form id="purchaseDetailForm">
        <label for="pdPurchase">Nomor Pembelian</label>
        <select id="pdPurchase" required>
            <option value="">Memuat transaksi...</option>
        </select>

        <label for="pdProduct">Produk</label>
        <select id="pdProduct" required>
            <option value="">Pilih produk</option>
        </select>

        <label for="pdQuantity">Jumlah Barang</label>
        <input
            type="number"
            id="pdQuantity"
            min="1"
            step="1"
            value="1"
            required
        >

        <label for="pdPrice">Harga Beli per Unit (Rp)</label>
        <input
            type="number"
            id="pdPrice"
            min="0.01"
            step="0.01"
            placeholder="Masukkan harga beli"
            required
        >

        <div class="pd-subtotal">
            Subtotal: <span id="pdSubtotal">Rp0</span>
        </div>

        <div style="margin-top:14px">
            <button type="submit" class="primary" id="pdSave">
                Simpan Detail
            </button>
            <button type="button" class="secondary" id="pdCancel" hidden>
                Batal Edit
            </button>
        </div>
    </form>

    <div id="pdMessage" class="pd-message" role="status"></div>
</div>

<div class="pd-card">
    <h3>Daftar Detail Pembelian</h3>

    <button type="button" class="secondary" id="pdRefresh">
        ↻ Refresh
    </button>

    <div id="pdList">Memuat data...</div>
</div>

</section>

<script>
(function () {
    const root = document.getElementById('purchaseDetailsModule');
    if (!root || root.dataset.initialized === '1') return;
    root.dataset.initialized = '1';

    const api = 'api/purchase-details/';
    const form = root.querySelector('#purchaseDetailForm');
    const purchaseSelect = root.querySelector('#pdPurchase');
    const productSelect = root.querySelector('#pdProduct');
    const quantityInput = root.querySelector('#pdQuantity');
    const priceInput = root.querySelector('#pdPrice');
    const subtotalLabel = root.querySelector('#pdSubtotal');
    const list = root.querySelector('#pdList');
    const message = root.querySelector('#pdMessage');
    const cancelButton = root.querySelector('#pdCancel');
    const saveButton = root.querySelector('#pdSave');

    let products = [];
    let details = [];
    let editingId = null;

    const params = new URLSearchParams(window.location.search);
    const initialPurchaseId = params.get('purchase_id');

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

    function calculateSubtotal() {
        const quantity = Number(quantityInput.value || 0);
        const price = Number(priceInput.value || 0);
        subtotalLabel.textContent = money(quantity * price);
    }

    async function loadOptions() {
        const result = await request(api + 'options.php');
        const purchases = result.data.purchases || [];
        products = result.data.products || [];

        purchaseSelect.innerHTML =
            '<option value="">Pilih transaksi pembelian</option>';

        purchases.forEach(item => {
            const option = document.createElement('option');
            option.value = item.purchase_id;
            option.textContent =
                item.purchase_number + ' — ' + item.supplier_name +
                ' (' + item.status + ')';
            purchaseSelect.appendChild(option);
        });

        productSelect.innerHTML =
            '<option value="">Pilih produk</option>';

        products.forEach(item => {
            const option = document.createElement('option');
            option.value = item.product_id;
            option.textContent =
                item.product_code + ' — ' + item.product_name;
            productSelect.appendChild(option);
        });

        if (initialPurchaseId) {
            purchaseSelect.value = initialPurchaseId;
        }

        if (purchases.length === 0) {
            purchaseSelect.innerHTML =
                '<option value="">Belum ada transaksi pembelian</option>';
        }

        if (products.length === 0) {
            productSelect.innerHTML =
                '<option value="">Belum ada produk</option>';
        }
    }

    async function loadDetails() {
        list.textContent = 'Memuat detail pembelian...';

        try {
            const selectedPurchase = purchaseSelect.value;
            const url = selectedPurchase
                ? api + 'index.php?purchase_id=' +
                    encodeURIComponent(selectedPurchase)
                : api + 'index.php';

            const result = await request(url);
            details = result.data || [];
            renderDetails();
        } catch (error) {
            list.textContent = error.message;
        }
    }

    function renderDetails() {
        if (details.length === 0) {
            list.innerHTML = '<p>Belum ada detail pembelian.</p>';
            return;
        }

        list.innerHTML = details.map(item => `
            <div class="pd-item">
                <strong>${escapeHTML(item.product_name)}</strong>
                <p>Kode: ${escapeHTML(item.product_code)}</p>
                <p>Pembelian: ${escapeHTML(item.purchase_number)}</p>
                <p>Supplier: ${escapeHTML(item.supplier_name)}</p>
                <p>Jumlah: ${Number(item.quantity)} ${escapeHTML(item.unit || '')}</p>
                <p>Harga beli: ${money(item.purchase_price)}</p>
                <p><strong>Subtotal: ${money(item.subtotal)}</strong></p>
                <button
                    type="button"
                    class="secondary"
                    data-action="edit"
                    data-id="${Number(item.purchase_detail_id)}">
                    Edit
                </button>
                <button
                    type="button"
                    class="danger"
                    data-action="delete"
                    data-id="${Number(item.purchase_detail_id)}">
                    Hapus
                </button>
            </div>
        `).join('');
    }

    function resetForm() {
        form.reset();
        editingId = null;
        purchaseSelect.disabled = false;
        productSelect.disabled = false;
        quantityInput.value = 1;
        saveButton.textContent = 'Simpan Detail';
        cancelButton.hidden = true;
        calculateSubtotal();
    }

    productSelect.addEventListener('change', function () {
        const selected = products.find(
            item => Number(item.product_id) === Number(productSelect.value)
        );

        if (selected && !editingId) {
            priceInput.value = selected.purchase_price || '';
        }

        calculateSubtotal();
    });

    quantityInput.addEventListener('input', calculateSubtotal);
    priceInput.addEventListener('input', calculateSubtotal);

    purchaseSelect.addEventListener('change', function () {
        if (!editingId) loadDetails();
    });

    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        const payload = {
            quantity: Number(quantityInput.value),
            purchase_price: Number(priceInput.value)
        };

        let endpoint;

        if (editingId) {
            endpoint = 'update.php';
            payload.purchase_detail_id = editingId;
        } else {
            endpoint = 'create.php';
            payload.purchase_id = Number(purchaseSelect.value);
            payload.product_id = Number(productSelect.value);
        }

        if (!editingId && (!payload.purchase_id || !payload.product_id)) {
            message.textContent = 'Pilih transaksi dan produk terlebih dahulu.';
            return;
        }

        try {
            const result = await request(api + endpoint, {
                method: 'POST',
                body: JSON.stringify(payload)
            });

            message.textContent = result.message;
            resetForm();
            await loadDetails();
        } catch (error) {
            message.textContent = error.message;
        }
    });

    list.addEventListener('click', async function (event) {
        const button = event.target.closest('button[data-action]');
        if (!button) return;

        const id = Number(button.dataset.id);
        const item = details.find(
            row => Number(row.purchase_detail_id) === id
        );

        if (!item) return;

        if (button.dataset.action === 'edit') {
            editingId = id;
            purchaseSelect.value = item.purchase_id;
            productSelect.value = item.product_id;
            quantityInput.value = item.quantity;
            priceInput.value = item.purchase_price;

            // Identitas transaksi dan produk tidak diubah saat edit.
            purchaseSelect.disabled = true;
            productSelect.disabled = true;
            saveButton.textContent = 'Simpan Perubahan';
            cancelButton.hidden = false;
            calculateSubtotal();

            root.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        if (button.dataset.action === 'delete') {
            if (!confirm('Hapus detail pembelian ini?')) return;

            try {
                const result = await request(api + 'delete.php', {
                    method: 'POST',
                    body: JSON.stringify({
                        purchase_detail_id: id
                    })
                });

                message.textContent = result.message;
                await loadDetails();
            } catch (error) {
                message.textContent = error.message;
            }
        }
    });

    cancelButton.addEventListener('click', resetForm);
    root.querySelector('#pdRefresh').addEventListener('click', loadDetails);

    async function init() {
        try {
            await loadOptions();
            await loadDetails();
        } catch (error) {
            message.textContent = error.message;
            list.textContent = 'Gagal memuat data.';
        }
        calculateSubtotal();
    }

    init();
})();
</script>
