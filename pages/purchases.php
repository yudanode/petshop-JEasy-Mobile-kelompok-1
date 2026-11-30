
<section id="purchaseModule">

<style>
#purchaseModule {
    padding: 20px;
    color: #244b3d;
}

#purchaseModule .purchase-card {
    background: white;
    border: 1px solid #e0e8e3;
    border-radius: 14px;
    padding: 20px;
    margin-bottom: 20px;
}

#purchaseModule input,
#purchaseModule select {
    width: 100%;
    box-sizing: border-box;
    padding: 12px;
    margin: 8px 0 16px;
    border: 1px solid #ccd8d1;
    border-radius: 8px;
}

#purchaseModule button {
    padding: 11px 16px;
    border: 0;
    border-radius: 8px;
    cursor: pointer;
}

#purchaseModule .primary {
    background: #245e4b;
    color: white;
}

#purchaseModule .secondary {
    background: #e8f1ec;
    color: #245e4b;
}

#purchaseModule .purchase-item {
    padding: 15px;
    border: 1px solid #e0e8e3;
    border-radius: 10px;
    margin-bottom: 12px;
}

#purchaseModule .purchase-item p {
    margin: 6px 0;
    color: #64756b;
    font-size: 14px;
}

@media(max-width:600px) {
    #purchaseModule {
        padding: 12px;
    }
}
</style>

<h2>Pembelian Barang</h2>
<p>Catat pembelian barang dari supplier.</p>

<div class="purchase-card">

    <h3>Tambah Pembelian</h3>

    <form id="purchaseForm">

        <label>Supplier</label>
        <select id="purchaseSupplier" required>
            <option value="">Memuat supplier...</option>
        </select>

        <label>Nomor Pembelian</label>
        <input
            type="text"
            id="purchaseNumber"
            placeholder="Kosongkan untuk nomor otomatis"
        >

        <label>Tanggal Pembelian</label>
        <input
            type="date"
            id="purchaseDate"
        >

        <button type="submit" class="primary">
            Simpan Pembelian
        </button>

    </form>

    <p id="purchaseMessage"></p>

</div>

<div class="purchase-card">

    <h3>Riwayat Pembelian</h3>

    <button
        type="button"
        class="secondary"
        id="refreshPurchases">
        ↻ Refresh
    </button>

    <div id="purchaseList">
        Memuat data...
    </div>

</div>

</section>

<script>
(function () {

    const api = 'api/purchases/';

    const form = document.getElementById('purchaseForm');
    const supplierSelect =
        document.getElementById('purchaseSupplier');

    const list = document.getElementById('purchaseList');
    const message = document.getElementById('purchaseMessage');

    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, c => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[c]);
    }

    async function request(url, options = {}) {

        const response = await fetch(url, {
            ...options,
            headers: {
                'Content-Type': 'application/json'
            }
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Terjadi kesalahan.');
        }

        return result;
    }

    async function loadOptions() {

        try {

            const result = await request(api + 'options.php');

            const suppliers = result.data.suppliers || [];
            const operator = result.data.operator;

            supplierSelect.innerHTML =
                '<option value="">Pilih Supplier</option>';

            suppliers.forEach(item => {

                supplierSelect.innerHTML += `
                    <option value="${Number(item.supplier_id)}">
                        ${escapeHTML(item.supplier_name)}
                    </option>
                `;

            });

            if (suppliers.length === 0) {
                supplierSelect.innerHTML =
                    '<option value="">Belum ada supplier</option>';
            }

            if (!operator) {
                message.textContent =
                    'Tabel users belum memiliki operator.';
            }

        } catch (error) {
            message.textContent = error.message;
        }
    }

    async function loadPurchases() {

        list.textContent = 'Memuat data pembelian...';

        try {

            const result = await request(api + 'index.php');
            const purchases = result.data || [];

            if (purchases.length === 0) {
                list.innerHTML =
                    '<p>Belum ada transaksi pembelian.</p>';
                return;
            }

            list.innerHTML = purchases.map(item => `

                <div class="purchase-item">

                    <strong>
                        ${escapeHTML(item.purchase_number)}
                    </strong>

                    <p>Supplier:
                        ${escapeHTML(item.supplier_name)}
                    </p>

                    <p>Tanggal:
                        ${escapeHTML(item.purchase_date)}
                    </p>

                    <p>Operator:
                        ${escapeHTML(item.operator_name)}
                    </p>

                    <p>Total:
                        Rp ${Number(item.total_amount).toLocaleString('id-ID')}
                    </p>

                    <p>Status:
                        ${escapeHTML(item.status)}
                    </p>

                </div>

            `).join('');

        } catch (error) {
            list.textContent = error.message;
        }
    }

    form.addEventListener('submit', async function(event) {

        event.preventDefault();

        const data = {
            supplier_id: supplierSelect.value,
            purchase_number:
                document.getElementById('purchaseNumber').value,
            purchase_date:
                document.getElementById('purchaseDate').value
        };

        try {

            const result = await request(api + 'create.php', {
                method: 'POST',
                body: JSON.stringify(data)
            });

            message.textContent = result.message;

            form.reset();

            await loadPurchases();

        } catch (error) {
            message.textContent = error.message;
        }

    });

    document.getElementById('refreshPurchases')
        .addEventListener('click', loadPurchases);

    loadOptions();
    loadPurchases();

})();
</script>
