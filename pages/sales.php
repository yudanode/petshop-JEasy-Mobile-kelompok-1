<section id="salesModule">
<style>
#salesModule { padding:18px; color:#244b3d; }
#salesModule .sm-card {
    background:#fff; border:1px solid #e0e8e3; border-radius:14px;
    padding:18px; margin-bottom:16px;
}
#salesModule h2, #salesModule h3 { margin-top:0; }
#salesModule label {
    display:block; margin-top:12px; font-size:14px; font-weight:600;
}
#salesModule input, #salesModule select {
    display:block; width:100%; box-sizing:border-box; padding:12px;
    margin-top:6px; border:1px solid #ccd8d1; border-radius:8px;
    background:#fff; font-size:14px;
}
#salesModule button {
    padding:10px 14px; border:0; border-radius:8px;
    margin:4px 3px 0 0; cursor:pointer;
}
#salesModule .primary { background:#245e4b; color:#fff; }
#salesModule .secondary { background:#e8f1ec; color:#245e4b; }
#salesModule .sm-item {
    border:1px solid #e0e8e3; border-radius:10px;
    padding:14px; margin-top:10px;
}
#salesModule .sm-item p {
    margin:6px 0; color:#65766d; font-size:14px;
}
#salesModule .sm-message { margin-top:12px; font-size:14px; }
#salesModule .sm-toolbar {
    display:flex; gap:8px; flex-wrap:wrap; margin-top:12px;
}
#salesModule .sm-toolbar input { flex:1; min-width:180px; margin:0; }
#salesModule .sm-note {
    background:#f1f6f3; border-radius:8px; padding:12px;
    color:#52665b; font-size:13px; margin-top:12px;
}
@media(max-width:600px) { #salesModule { padding:12px; } }
</style>

<h2>Kasir / Penjualan</h2>
<p>Buat transaksi penjualan dan lihat riwayat invoice.</p>

<div class="sm-card">
    <h3>Buat Transaksi Baru</h3>
    <form id="smForm">
        <label for="smCustomer">Pelanggan</label>
        <select id="smCustomer">
            <option value="">Pelanggan umum (tanpa data pelanggan)</option>
        </select>

        <label for="smPayment">Metode Pembayaran *</label>
        <select id="smPayment" required>
            <option value="cash">Tunai</option>
            <option value="transfer">Transfer</option>
            <option value="qris">QRIS</option>
        </select>

        <div class="sm-note">
            Tahap ini membuat nomor invoice dan transaksi awal.
            Barang, total belanja, uang dibayar, dan kembalian akan diproses
            pada modul Detail Penjualan.
        </div>

        <div style="margin-top:14px">
            <button class="primary" type="submit" id="smSave">Buat Transaksi</button>
        </div>
    </form>
    <div id="smMessage" class="sm-message" role="status"></div>
</div>

<div class="sm-card">
    <h3>Riwayat Penjualan</h3>
    <div class="sm-toolbar">
        <input id="smSearch" type="search" placeholder="Cari nomor invoice atau pelanggan">
        <button class="secondary" type="button" id="smRefresh">↻ Refresh</button>
    </div>
    <div id="smList">Memuat transaksi...</div>
</div>
</section>

<script>
(function () {
    const root = document.getElementById('salesModule');
    if (!root || root.dataset.initialized === '1') return;
    root.dataset.initialized = '1';

    const api = 'api/sales/';
    const customerSelect = root.querySelector('#smCustomer');
    const paymentSelect = root.querySelector('#smPayment');
    const form = root.querySelector('#smForm');
    const list = root.querySelector('#smList');
    const message = root.querySelector('#smMessage');
    let sales = [];

    function esc(value) {
        return String(value ?? '').replace(/[&<>"']/g, c => ({
            '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#039;'
        })[c]);
    }

    function money(value) {
        return 'Rp' + Number(value || 0).toLocaleString('id-ID');
    }

    function paymentLabel(value) {
        return ({cash:'Tunai', transfer:'Transfer', qris:'QRIS'})[value] || value;
    }

    async function request(url, options = {}) {
        const response = await fetch(url, {
            ...options,
            headers:{
                'Content-Type':'application/json',
                ...(options.headers || {})
            }
        });
        let result;
        try { result = await response.json(); }
        catch { throw new Error('Respons server bukan JSON. Periksa error PHP.'); }
        if (!response.ok || result.success === false) {
            throw new Error(result.message || 'Permintaan gagal.');
        }
        return result;
    }

    async function loadOptions() {
        const result = await request(api + 'options.php');
        const customers = result.data.customers || [];

        customerSelect.innerHTML =
            '<option value="">Pelanggan umum (tanpa data pelanggan)</option>';

        customers.forEach(c => {
            const option = document.createElement('option');
            option.value = c.customer_id;
            option.textContent = c.customer_name +
                (c.phone ? ' — ' + c.phone : '');
            customerSelect.appendChild(option);
        });
    }

    async function loadSales() {
        list.textContent = 'Memuat transaksi...';
        try {
            const q = root.querySelector('#smSearch').value.trim();
            const result = await request(api + 'index.php?q=' + encodeURIComponent(q));
            sales = result.data || [];
            renderSales();
        } catch (error) {
            list.textContent = error.message;
        }
    }

    function renderSales() {
        if (!sales.length) {
            list.innerHTML = '<p>Belum ada transaksi penjualan.</p>';
            return;
        }

        list.innerHTML = sales.map(s => `
            <div class="sm-item">
                <strong>${esc(s.invoice_number)}</strong>
                <p>Tanggal: ${esc(s.sale_date)}</p>
                <p>Pelanggan: ${esc(s.customer_name || 'Pelanggan umum')}</p>
                <p>Kasir: ${esc(s.cashier_name || '-')}</p>
                <p>Metode: ${esc(paymentLabel(s.payment_method))}</p>
                <p>Total sementara: ${money(s.grand_total)}</p>
                <button type="button" class="secondary"
                    data-action="detail" data-id="${Number(s.sale_id)}">
                    Tambah / Lihat Barang
                </button>
            </div>
        `).join('');
    }

    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        const payload = {
            customer_id: customerSelect.value || null,
            payment_method: paymentSelect.value
        };

        const save = root.querySelector('#smSave');
        save.disabled = true;
        save.textContent = 'Menyimpan...';

        try {
            const result = await request(api + 'create.php', {
                method:'POST',
                body:JSON.stringify(payload)
            });

            message.textContent = result.message +
                ' Nomor invoice: ' + result.data.invoice_number;

            await loadSales();

            // Setelah modul Anggota 6 tersedia, tombol detail akan membuka halaman tersebut.
        } catch (error) {
            message.textContent = error.message;
        } finally {
            save.disabled = false;
            save.textContent = 'Buat Transaksi';
        }
    });

    list.addEventListener('click', function (event) {
        const button = event.target.closest('button[data-action="detail"]');
        if (!button) return;

        const saleId = Number(button.dataset.id);
        // Slug halaman ini disediakan pada tahap Anggota 6.
        window.location.href =
            'index.php?page=sale-details&sale_id=' + encodeURIComponent(saleId);
    });

    root.querySelector('#smRefresh').addEventListener('click', loadSales);

    let searchTimer;
    root.querySelector('#smSearch').addEventListener('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(loadSales, 250);
    });

    async function init() {
        try {
            await loadOptions();
            await loadSales();
        } catch (error) {
            message.textContent = error.message;
            list.textContent = 'Gagal memuat data.';
        }
    }

    init();
})();
</script>
