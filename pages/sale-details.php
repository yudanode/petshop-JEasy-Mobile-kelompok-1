<section id="saleDetailsModule">
<style>
#saleDetailsModule { padding:16px; color:#244b3d; }
#saleDetailsModule .sd-card {
    background:#fff; border:1px solid #e0e8e3; border-radius:14px;
    padding:16px; margin-bottom:14px;
}
#saleDetailsModule h2, #saleDetailsModule h3 { margin:0 0 10px; }
#saleDetailsModule .sd-muted { color:#6a7d73; font-size:13px; }
#saleDetailsModule label {
    display:block; margin-top:11px; font-size:14px; font-weight:600;
}
#saleDetailsModule input, #saleDetailsModule select {
    display:block; width:100%; box-sizing:border-box; padding:11px;
    margin-top:5px; border:1px solid #ccd8d1; border-radius:8px;
    background:#fff; font-size:14px; color:#244b3d;
}
#saleDetailsModule button {
    padding:10px 13px; border:0; border-radius:8px;
    margin:4px 3px 0 0; cursor:pointer; font-size:14px;
}
#saleDetailsModule button:disabled { opacity:.55; cursor:not-allowed; }
#saleDetailsModule .primary { background:#245e4b; color:#fff; }
#saleDetailsModule .secondary { background:#e8f1ec; color:#245e4b; }
#saleDetailsModule .danger { background:#fde8e8; color:#a52b2b; }
#saleDetailsModule .sd-row {
    border:1px solid #e0e8e3; border-radius:10px;
    padding:12px; margin-top:9px;
}
#saleDetailsModule .sd-row-head {
    display:flex; align-items:flex-start; justify-content:space-between; gap:12px;
}
#saleDetailsModule .sd-row p { margin:5px 0; font-size:13px; color:#65766d; }
#saleDetailsModule .sd-qty {
    display:flex; align-items:center; gap:7px; margin-top:9px;
}
#saleDetailsModule .sd-qty input { max-width:90px; margin:0; }
#saleDetailsModule .sd-total {
    display:flex; justify-content:space-between; gap:12px;
    padding:8px 0; border-bottom:1px solid #edf1ee;
}
#saleDetailsModule .sd-total:last-child { border-bottom:0; }
#saleDetailsModule .sd-grand { font-size:20px; font-weight:700; color:#245e4b; }
#saleDetailsModule .sd-message { margin-top:10px; font-size:14px; }
#saleDetailsModule .sd-status {
    display:inline-block; padding:5px 9px; border-radius:20px;
    background:#fff3d8; color:#8a5a00; font-size:12px;
}
#saleDetailsModule .sd-status.done { background:#e3f4e9; color:#21643d; }
#saleDetailsModule .sd-actions { display:flex; flex-wrap:wrap; gap:5px; }
@media(min-width:760px) {
    #saleDetailsModule .sd-layout {
        display:grid; grid-template-columns:minmax(0,1.2fr) minmax(280px,.8fr);
        gap:14px; align-items:start;
    }
}
@media(max-width:600px) {
    #saleDetailsModule { padding:10px; }
    #saleDetailsModule .sd-card { padding:13px; }
}
</style>

<div class="sd-card">
    <button type="button" class="secondary" id="sdBack">← Kembali ke Penjualan</button>
    <div style="margin-top:13px">
        <h2>Detail Penjualan</h2>
        <div id="sdInvoice" class="sd-muted">Memuat transaksi...</div>
        <div id="sdStatus" style="margin-top:8px"></div>
    </div>
</div>

<div class="sd-layout">
    <div>
        <div class="sd-card" id="sdAddCard">
            <h3>Tambah Produk</h3>
            <form id="sdAddForm">
                <label for="sdProduct">Pilih Produk *</label>
                <select id="sdProduct" required>
                    <option value="">Memuat produk...</option>
                </select>

                <label for="sdQuantity">Jumlah *</label>
                <input id="sdQuantity" type="number" min="1" step="1" value="1" required>

                <button class="primary" id="sdAddButton" type="submit">+ Tambahkan ke Keranjang</button>
            </form>
            <div id="sdAddMessage" class="sd-message" role="status"></div>
        </div>

        <div class="sd-card">
            <h3>Keranjang Penjualan</h3>
            <div id="sdItems">Memuat detail barang...</div>
        </div>
    </div>

    <div>
        <div class="sd-card">
            <h3>Ringkasan Pembayaran</h3>
            <div class="sd-total"><span>Subtotal</span><strong id="sdSubtotal">Rp0</strong></div>

            <label for="sdDiscount">Diskon (Rp)</label>
            <input id="sdDiscount" type="number" min="0" step="100" value="0">

            <div class="sd-total" style="margin-top:10px">
                <strong>Total Bayar</strong>
                <strong class="sd-grand" id="sdGrandTotal">Rp0</strong>
            </div>

            <div class="sd-muted" id="sdPaymentMethod" style="margin-top:8px">Metode pembayaran: -</div>

            <label for="sdPaid">Uang Diterima (Rp)</label>
            <input id="sdPaid" type="number" min="0" step="100" value="0">

            <div class="sd-total" style="margin-top:10px">
                <span>Kembalian</span>
                <strong id="sdChange">Rp0</strong>
            </div>

            <button class="primary" id="sdCheckout" type="button" style="width:100%;margin-top:14px">
                Selesaikan Pembayaran
            </button>
            <div id="sdCheckoutMessage" class="sd-message" role="status"></div>
        </div>
    </div>
</div>
</section>

<script>
(function () {
    const root = document.getElementById('saleDetailsModule');
    if (!root || root.dataset.initialized === '1') return;
    root.dataset.initialized = '1';

    const params = new URLSearchParams(window.location.search);
    const saleId = Number(params.get('sale_id') || 0);
    const api = 'api/sales/';
    let sale = null;
    let items = [];
    let products = [];

    const itemBox = root.querySelector('#sdItems');
    const addMessage = root.querySelector('#sdAddMessage');
    const checkoutMessage = root.querySelector('#sdCheckoutMessage');
    const productSelect = root.querySelector('#sdProduct');
    const quantityInput = root.querySelector('#sdQuantity');
    const discountInput = root.querySelector('#sdDiscount');
    const paidInput = root.querySelector('#sdPaid');

    function esc(value) {
        return String(value ?? '').replace(/[&<>"']/g, c => ({
            '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#039;'
        })[c]);
    }

    function money(value) {
        return 'Rp' + Number(value || 0).toLocaleString('id-ID');
    }

    function paymentLabel(value) {
        return ({cash:'Tunai', transfer:'Transfer', qris:'QRIS'})[value] || value || '-';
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

    function isPaid() {
        return !!sale && Number(sale.paid_amount) > 0;
    }

    function setLocked(locked) {
        root.querySelector('#sdAddCard').hidden = locked;
        root.querySelectorAll('[data-edit-control]').forEach(el => {
            el.disabled = locked;
        });
        discountInput.disabled = locked;
        paidInput.disabled = locked;
        root.querySelector('#sdCheckout').disabled = locked;
        root.querySelector('#sdCheckout').textContent =
            locked ? 'Pembayaran Selesai' : 'Selesaikan Pembayaran';
    }

    async function loadProducts() {
        const result = await request(api + 'details/products.php');
        products = result.data || [];

        productSelect.innerHTML = '<option value="">-- Pilih produk --</option>';

        products.forEach(p => {
            const option = document.createElement('option');
            option.value = p.product_id;
            option.disabled = Number(p.stock) <= 0;
            option.textContent =
                p.product_code + ' - ' + p.product_name +
                ' | ' + money(p.selling_price) +
                ' | Stok: ' + p.stock;
            productSelect.appendChild(option);
        });
    }

    async function loadSale() {
        if (!saleId) throw new Error('ID transaksi tidak ditemukan pada URL.');

        const result = await request(
            api + 'details/index.php?sale_id=' + encodeURIComponent(saleId)
        );

        sale = result.data.sale;
        items = result.data.items || [];

        root.querySelector('#sdInvoice').innerHTML =
            '<strong>' + esc(sale.invoice_number) + '</strong>' +
            '<br>Tanggal: ' + esc(sale.sale_date) +
            '<br>Pelanggan: ' + esc(sale.customer_name || 'Pelanggan umum') +
            '<br>Kasir: ' + esc(sale.cashier_name || '-');

        root.querySelector('#sdPaymentMethod').textContent =
            'Metode pembayaran: ' + paymentLabel(sale.payment_method);

        root.querySelector('#sdStatus').innerHTML = isPaid()
            ? '<span class="sd-status done">Pembayaran selesai</span>'
            : '<span class="sd-status">Menunggu pembayaran</span>';

        discountInput.value = Number(sale.discount || 0);
        paidInput.value = Number(sale.paid_amount || 0);

        renderItems();
        updateSummary();
        setLocked(isPaid());
    }

    function renderItems() {
        if (!items.length) {
            itemBox.innerHTML = '<p class="sd-muted">Keranjang masih kosong. Tambahkan produk terlebih dahulu.</p>';
            return;
        }

        itemBox.innerHTML = items.map(item => `
            <div class="sd-row">
                <div class="sd-row-head">
                    <div>
                        <strong>${esc(item.product_name)}</strong>
                        <p>Kode: ${esc(item.product_code)} · Satuan: ${esc(item.unit || 'pcs')}</p>
                        <p>Harga: ${money(item.selling_price)}</p>
                    </div>
                    <strong>${money(item.subtotal)}</strong>
                </div>
                <div class="sd-qty">
                    <label style="margin:0" for="sdQty${Number(item.sale_detail_id)}">Jumlah</label>
                    <input data-edit-control type="number" min="1" step="1"
                        id="sdQty${Number(item.sale_detail_id)}"
                        value="${Number(item.quantity)}">
                    <div class="sd-actions">
                        <button data-edit-control class="secondary" type="button"
                            data-action="update" data-id="${Number(item.sale_detail_id)}">Ubah</button>
                        <button data-edit-control class="danger" type="button"
                            data-action="delete" data-id="${Number(item.sale_detail_id)}">Hapus</button>
                    </div>
                </div>
            </div>
        `).join('');

        setLocked(isPaid());
    }

    function updateSummary() {
        const subtotal = items.reduce((sum, item) => sum + Number(item.subtotal || 0), 0);
        const discount = Math.max(0, Number(discountInput.value || 0));
        const grandTotal = Math.max(0, subtotal - discount);
        const paid = Math.max(0, Number(paidInput.value || 0));
        const change = Math.max(0, paid - grandTotal);

        root.querySelector('#sdSubtotal').textContent = money(subtotal);
        root.querySelector('#sdGrandTotal').textContent = money(grandTotal);
        root.querySelector('#sdChange').textContent = money(change);
    }

    root.querySelector('#sdAddForm').addEventListener('submit', async function (event) {
        event.preventDefault();

        const productId = Number(productSelect.value);
        const quantity = Number(quantityInput.value);

        if (!productId || !Number.isInteger(quantity) || quantity <= 0) {
            addMessage.textContent = 'Pilih produk dan masukkan jumlah yang benar.';
            return;
        }

        const button = root.querySelector('#sdAddButton');
        button.disabled = true;
        button.textContent = 'Menambahkan...';

        try {
            const result = await request(api + 'details/add.php', {
                method:'POST',
                body:JSON.stringify({
                    sale_id:saleId,
                    product_id:productId,
                    quantity:quantity
                })
            });
            addMessage.textContent = result.message;
            quantityInput.value = 1;
            await loadSale();
            await loadProducts();
        } catch (error) {
            addMessage.textContent = error.message;
        } finally {
            button.disabled = false;
            button.textContent = '+ Tambahkan ke Keranjang';
        }
    });

    itemBox.addEventListener('click', async function (event) {
        const button = event.target.closest('button[data-action]');
        if (!button) return;

        const detailId = Number(button.dataset.id);
        const action = button.dataset.action;

        try {
            if (action === 'update') {
                const input = root.querySelector('#sdQty' + detailId);
                const quantity = Number(input.value);

                if (!Number.isInteger(quantity) || quantity <= 0) {
                    alert('Jumlah harus lebih dari 0.');
                    return;
                }

                const result = await request(api + 'details/update.php', {
                    method:'POST',
                    body:JSON.stringify({
                        sale_detail_id:detailId,
                        quantity:quantity
                    })
                });
                addMessage.textContent = result.message;
            }

            if (action === 'delete') {
                if (!confirm('Hapus produk ini dari keranjang?')) return;

                const result = await request(api + 'details/delete.php', {
                    method:'POST',
                    body:JSON.stringify({sale_detail_id:detailId})
                });
                addMessage.textContent = result.message;
            }

            await loadSale();
            await loadProducts();
        } catch (error) {
            addMessage.textContent = error.message;
        }
    });

    discountInput.addEventListener('input', updateSummary);
    paidInput.addEventListener('input', updateSummary);

    root.querySelector('#sdCheckout').addEventListener('click', async function () {
        if (!items.length) {
            checkoutMessage.textContent = 'Keranjang masih kosong.';
            return;
        }

        const subtotal = items.reduce((sum, item) => sum + Number(item.subtotal || 0), 0);
        const discount = Number(discountInput.value || 0);
        const paid = Number(paidInput.value || 0);
        const total = subtotal - discount;

        if (discount < 0 || discount > subtotal) {
            checkoutMessage.textContent = 'Diskon tidak boleh melebihi subtotal.';
            return;
        }
        if (paid < total) {
            checkoutMessage.textContent = 'Uang diterima masih kurang dari total pembayaran.';
            return;
        }

        if (!confirm('Selesaikan pembayaran sebesar ' + money(total) + '?')) return;

        const button = root.querySelector('#sdCheckout');
        button.disabled = true;
        button.textContent = 'Memproses pembayaran...';

        try {
            const result = await request(api + 'checkout.php', {
                method:'POST',
                body:JSON.stringify({
                    sale_id:saleId,
                    discount:discount,
                    paid_amount:paid
                })
            });

            checkoutMessage.textContent =
                result.message + ' Kembalian: ' +
                money(result.data.change_amount);

            await loadSale();
            await loadProducts();
        } catch (error) {
            checkoutMessage.textContent = error.message;
            button.disabled = false;
            button.textContent = 'Selesaikan Pembayaran';
        }
    });

    root.querySelector('#sdBack').addEventListener('click', function () {
        window.location.href = 'index.php?page=sales';
    });

    async function init() {
        try {
            await loadProducts();
            await loadSale();
        } catch (error) {
            itemBox.textContent = error.message;
            root.querySelector('#sdInvoice').textContent = 'Transaksi gagal dimuat.';
        }
    }

    init();
})();
</script>
