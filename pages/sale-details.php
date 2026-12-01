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
#saleDetailsModule,
#saleDetailsModule * { box-sizing:border-box; }
#saleDetailsModule { width:100%; max-width:100%; min-width:0; }
#saleDetailsModule .sd-toolbar {
    display:flex; align-items:center; justify-content:space-between; gap:8px;
    margin-bottom:12px; padding:10px 12px; border-radius:10px;
    background:#245c4a; color:#fff;
}
#saleDetailsModule .sd-toolbar strong { font-size:16px; }
#saleDetailsModule .sd-toolbar .easyui-linkbutton,
#saleDetailsModule .sd-toolbar .easyui-linkbutton .l-btn-text,
#saleDetailsModule .sd-toolbar .easyui-linkbutton .l-btn-icon { color:#fff !important; }
#saleDetailsModule .sd-state { margin:9px 0 0; color:#36765c; font-size:13px; line-height:1.5; }
#saleDetailsModule .sd-state.error,
#saleDetailsModule .sd-message.error { color:#bd3737; }
#saleDetailsModule .sd-field { display:flex; flex-direction:column; gap:6px; min-width:0; margin-top:11px; }
#saleDetailsModule .sd-field label { margin:0; }
#saleDetailsModule .textbox,
#saleDetailsModule .combo,
#saleDetailsModule .numberbox { max-width:100%; }
#saleDetailsModule .sd-item { min-width:0; padding:13px; background:#fff; overflow-wrap:anywhere; }
#saleDetailsModule .sd-item p { margin:6px 0; color:#65766d; font-size:13px; }
#saleDetailsModule .sd-actions button,
#saleDetailsModule .primary { min-height:42px; }
#saleDetailsModule .sd-total strong { overflow-wrap:anywhere; }
#saleDetailsModule .textbox { width:100% !important; }
#saleDetailsModule .sd-card h3 { margin-top:0; }
#saleDetailsModule .sd-back,
#saleDetailsModule .sd-refresh { min-height:40px; }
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

<div class="sd-toolbar">
    <a href="javascript:void(0)" id="sdBack" class="easyui-linkbutton sd-back"
        data-options="plain:true,outline:true,iconCls:'icon-back'">
        Kembali
    </a>
    <strong>Detail Penjualan</strong>
    <a href="javascript:void(0)" id="sdRefresh" class="easyui-linkbutton sd-refresh"
        data-options="plain:true,outline:true,iconCls:'icon-reload'">
        Muat ulang
    </a>
</div>
<p id="sdPageState" class="sd-state" role="status" aria-live="polite">Memuat transaksi...</p>

<div class="sd-card">
    <h2>Informasi Transaksi</h2>
    <div id="sdInvoice" class="sd-muted">Memuat transaksi...</div>
    <div id="sdStatus" style="margin-top:8px"></div>
</div>

<div class="sd-layout">
    <div>
        <div class="sd-card" id="sdAddCard">
            <h3>Tambah Produk</h3>
            <form id="sdAddForm">
                <label for="sdProduct">Pilih Produk *</label>
                <select id="sdProduct" class="easyui-combobox" style="width:100%"
                    data-options="valueField:'product_id',textField:'product_label',editable:false,panelHeight:'auto'">
                    <option value="">Memuat produk...</option>
                </select>

                <label for="sdQuantity">Jumlah *</label>
                <input id="sdQuantity" class="easyui-numberbox" type="text" value="1"
                    data-options="min:1,precision:0,width:'100%'">

                <button class="primary" id="sdAddButton" type="submit">+ Tambahkan ke Keranjang</button>
            </form>
            <div id="sdAddMessage" class="sd-message" role="status"></div>
        </div>

        <div class="sd-card">
            <h3>Keranjang Penjualan</h3>
            <p id="sdItemsState" class="sd-state" role="status" aria-live="polite">
                Memuat detail barang...
            </p>
            <div id="sdItems" class="easyui-datalist" style="width:100%"></div>
        </div>
    </div>

    <div>
        <div class="sd-card">
            <h3>Ringkasan Pembayaran</h3>
            <div class="sd-total"><span>Subtotal</span><strong id="sdSubtotal">Rp0</strong></div>

            <label for="sdDiscount">Diskon (Rp)</label>
            <input id="sdDiscount" class="easyui-numberbox" type="text" value="0"
                data-options="min:0,precision:2,groupSeparator:',',width:'100%'">

            <div class="sd-total" style="margin-top:10px">
                <strong>Total Bayar</strong>
                <strong class="sd-grand" id="sdGrandTotal">Rp0</strong>
            </div>

            <div class="sd-muted" id="sdPaymentMethod" style="margin-top:8px">Metode pembayaran: -</div>

            <label for="sdPaid">Uang Diterima (Rp)</label>
            <input id="sdPaid" class="easyui-numberbox" type="text" value="0"
                data-options="min:0,precision:2,groupSeparator:',',width:'100%'">

            <div class="sd-total" style="margin-top:10px">
                <span>Kembalian</span>
                <strong id="sdChange">Rp0</strong>
            </div>

            <button class="primary" id="sdCheckout" type="button"
                style="width:100%;margin-top:14px">
                Selesaikan Pembayaran
            </button>
            <div id="sdCheckoutMessage" class="sd-message" role="status" aria-live="polite"></div>
        </div>
    </div>
</div>
</section>

<script>
(function () {
    const root = document.getElementById('saleDetailsModule');
    if (!root || root.dataset.initialized === '1') return;
    root.dataset.initialized = '1';

    const jq = window.jQuery;
    const params = new URLSearchParams(window.location.search);
    const saleId = Number(params.get('sale_id') || 0);
    const api = 'api/sales/';
    let sale = null;
    let items = [];
    let products = [];
    let addingProduct = false;
    let checkoutInProgress = false;
    const busyDetails = new Set();

    const itemBox = root.querySelector('#sdItems');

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

    function showState(id, text, error) {
        const element = root.querySelector('#' + id);
        element.textContent = text || '';
        element.classList.toggle('error', Boolean(error));
    }

    function numberBoxValue(id) {
        const value = jq('#' + id).numberbox('textbox').val();
        return Number(String(value || '0').replace(/,/g, ''));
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
        const editable = Boolean(sale) && !locked;
        root.querySelector('#sdAddCard').hidden = !editable;
        root.querySelectorAll('[data-edit-control]').forEach(el => {
            el.disabled = !editable;
        });
        jq('#sdDiscount').numberbox(editable ? 'enable' : 'disable');
        jq('#sdPaid').numberbox(editable ? 'enable' : 'disable');
        jq('#sdProduct').combobox(editable ? 'enable' : 'disable');
        jq('#sdQuantity').numberbox(editable ? 'enable' : 'disable');
        root.querySelector('#sdAddButton').disabled = !editable || addingProduct;
        root.querySelector('#sdCheckout').disabled =
            !editable || !items.length || checkoutInProgress;
        root.querySelector('#sdCheckout').textContent =
            isPaid() ? 'Pembayaran Selesai' : 'Selesaikan Pembayaran';
    }

    async function loadProducts() {
        const result = await request(api + 'details/products.php');
        products = Array.isArray(result.data) ? result.data : [];
        jq('#sdProduct').combobox('loadData', products
            .filter(product => Number(product.stock) > 0)
            .map(product => ({
                product_id: String(product.product_id),
                product_label: product.product_code + ' - ' +
                    product.product_name + ' | ' +
                    money(product.selling_price) + ' | Stok: ' + product.stock
            }))
        );
        if (!products.some(product => Number(product.stock) > 0)) {
            showState('sdAddMessage', 'Tidak ada produk dengan stok tersedia.', false);
        }
    }

    async function loadSale() {
        if (!saleId) throw new Error('ID transaksi tidak ditemukan pada URL.');

        const result = await request(
            api + 'details/index.php?sale_id=' + encodeURIComponent(saleId)
        );

        if (!result.data || !result.data.sale) {
            throw new Error('Data transaksi tidak tersedia.');
        }
        sale = result.data.sale;
        items = Array.isArray(result.data.items) ? result.data.items : [];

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

        jq('#sdDiscount').numberbox('setValue', Number(sale.discount || 0));
        jq('#sdPaid').numberbox('setValue', Number(sale.paid_amount || 0));

        renderItems();
        updateSummary(false);
        setLocked(isPaid());
    }

    function renderDetailCard(value, item) {
        const actions = isPaid()
            ? ''
            : `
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
            `;

        return `
            <article class="sd-item">
                <div class="sd-row-head">
                    <div>
                        <strong>${esc(item.product_name)}</strong>
                        <p>Kode: ${esc(item.product_code)} · Satuan: ${esc(item.unit || 'pcs')}</p>
                        <p>Jumlah: ${Number(item.quantity)}</p>
                        <p>Harga jual: ${money(item.selling_price)}</p>
                    </div>
                    <strong>Subtotal: ${money(item.subtotal)}</strong>
                </div>
                ${actions}
            </article>
        `;
    }

    function renderItems() {
        jq('#sdItems').datalist('loadData', {
            total: items.length,
            rows: items
        });
        itemBox.style.display = items.length ? 'block' : 'none';
        showState(
            'sdItemsState',
            items.length ? '' : 'Belum ada barang pada transaksi ini.',
            false
        );

        setLocked(isPaid());
    }

    function updateSummary(preview = true) {
        const subtotal = preview
            ? items.reduce((sum, item) => sum + Number(item.subtotal || 0), 0)
            : Number(sale && sale.total_amount || 0);
        const discount = preview
            ? Math.max(0, numberBoxValue('sdDiscount'))
            : Number(sale && sale.discount || 0);
        const grandTotal = preview
            ? Math.max(0, subtotal - discount)
            : Number(sale && sale.grand_total || 0);
        const paid = preview
            ? Math.max(0, numberBoxValue('sdPaid'))
            : Number(sale && sale.paid_amount || 0);
        const change = preview
            ? Math.max(0, paid - grandTotal)
            : Number(sale && sale.change_amount || 0);

        root.querySelector('#sdSubtotal').textContent = money(subtotal);
        root.querySelector('#sdGrandTotal').textContent = money(grandTotal);
        root.querySelector('#sdChange').textContent = money(change);
    }

    root.querySelector('#sdAddForm').addEventListener('submit', async function (event) {
        event.preventDefault();
        if (addingProduct || !sale || isPaid()) return;

        const productId = Number(jq('#sdProduct').combobox('getValue'));
        const quantity = numberBoxValue('sdQuantity');

        if (!productId || !Number.isInteger(quantity) || quantity <= 0) {
            showState('sdAddMessage', 'Pilih produk dan masukkan jumlah yang benar.', true);
            return;
        }

        const button = root.querySelector('#sdAddButton');
        addingProduct = true;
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
            showState('sdAddMessage', result.message, false);
            jq('#sdProduct').combobox('setValue', '');
            jq('#sdQuantity').numberbox('setValue', 1);
            await loadSale();
            if (!isPaid()) await loadProducts();
        } catch (error) {
            showState('sdAddMessage', error.message, true);
            console.error(error);
        } finally {
            addingProduct = false;
            button.textContent = '+ Tambahkan ke Keranjang';
            setLocked(isPaid());
        }
    });

    root.addEventListener('click', async function (event) {
        const button = event.target.closest('button[data-action]');
        if (!button || !root.contains(button)) return;

        const detailId = Number(button.dataset.id);
        const action = button.dataset.action;
        if (busyDetails.has(detailId) || !sale || isPaid()) return;
        busyDetails.add(detailId);
        button.disabled = true;

        try {
            if (action === 'update') {
                const input = root.querySelector('#sdQty' + detailId);
                const quantity = Number(input.value);

                if (!Number.isInteger(quantity) || quantity <= 0) {
                    showState('sdAddMessage', 'Jumlah harus berupa bilangan bulat lebih dari 0.', true);
                    return;
                }

                const result = await request(api + 'details/update.php', {
                    method:'POST',
                    body:JSON.stringify({
                        sale_detail_id:detailId,
                        quantity:quantity
                    })
                });
                showState('sdAddMessage', result.message, false);
            }

            if (action === 'delete') {
                if (!confirm('Hapus produk ini dari keranjang?')) return;

                const result = await request(api + 'details/delete.php', {
                    method:'POST',
                    body:JSON.stringify({sale_detail_id:detailId})
                });
                showState('sdAddMessage', result.message, false);
            }

            await loadSale();
            if (!isPaid()) await loadProducts();
        } catch (error) {
            showState('sdAddMessage', error.message, true);
            console.error(error);
        } finally {
            busyDetails.delete(detailId);
            setLocked(isPaid());
        }
    });

    root.addEventListener('input', function (event) {
        const target = event.target;
        if (target === jq('#sdDiscount').numberbox('textbox')[0] ||
            target === jq('#sdPaid').numberbox('textbox')[0]) {
            updateSummary(true);
        }
    });

    root.querySelector('#sdCheckout').addEventListener('click', async function () {
        if (!sale || isPaid() || checkoutInProgress) return;
        if (!items.length) {
            showState('sdCheckoutMessage', 'Keranjang masih kosong.', true);
            return;
        }

        const subtotal = items.reduce((sum, item) => sum + Number(item.subtotal || 0), 0);
        const discount = numberBoxValue('sdDiscount');
        const paid = numberBoxValue('sdPaid');
        const total = subtotal - discount;

        if (!Number.isFinite(discount) || discount < 0 || discount > subtotal) {
            showState('sdCheckoutMessage', 'Diskon tidak boleh melebihi subtotal.', true);
            return;
        }
        if (total <= 0) {
            showState('sdCheckoutMessage', 'Total pembayaran harus lebih dari Rp0.', true);
            return;
        }
        if (!Number.isFinite(paid) || paid < 0) {
            showState('sdCheckoutMessage', 'Jumlah uang diterima tidak valid.', true);
            return;
        }
        if (paid < total) {
            showState('sdCheckoutMessage', 'Uang diterima masih kurang dari total pembayaran.', true);
            return;
        }

        if (!confirm('Selesaikan pembayaran sebesar ' + money(total) + '?')) return;

        const button = root.querySelector('#sdCheckout');
        checkoutInProgress = true;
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

            showState('sdCheckoutMessage',
                result.message + ' Kembalian: ' +
                money(result.data.change_amount),
                false
            );

            await loadSale();
        } catch (error) {
            showState('sdCheckoutMessage', error.message, true);
            console.error(error);
        } finally {
            checkoutInProgress = false;
            setLocked(isPaid());
        }
    });

    root.querySelector('#sdBack').addEventListener('click', function () {
        window.location.href = 'index.php?page=sales';
    });

    root.querySelector('#sdRefresh').addEventListener('click', loadPage);

    async function loadPage() {
        showState('sdPageState', 'Memuat transaksi...', false);
        try {
            await loadSale();
            showState('sdPageState', 'Detail transaksi berhasil dimuat.', false);
            if (!isPaid()) {
                try {
                    await loadProducts();
                } catch (error) {
                    jq('#sdProduct').combobox('loadData', []);
                    showState('sdAddMessage', error.message, true);
                    console.error(error);
                }
            }
        } catch (error) {
            sale = null;
            items = [];
            root.querySelector('#sdInvoice').textContent =
                'Transaksi tidak ditemukan atau gagal dimuat.';
            root.querySelector('#sdStatus').textContent = '';
            renderItems();
            setLocked(true);
            showState('sdPageState', error.message, true);
            console.error(error);
        }
    }

    async function init() {
        try {
            if (!jq || !jq.fn.datalist || !jq.fn.combobox ||
                !jq.fn.numberbox || !jq.fn.linkbutton) {
                throw new Error('Komponen jQuery EasyUI Mobile tidak tersedia.');
            }

            jq('#sdProduct').combobox({
                valueField: 'product_id',
                textField: 'product_label',
                editable: false,
                panelHeight: 'auto',
                width: '100%'
            });

            jq('#sdQuantity').numberbox({
                min: 1,
                precision: 0,
                width: '100%'
            });

            jq('#sdDiscount').numberbox({
                min: 0,
                precision: 2,
                groupSeparator: ',',
                width: '100%'
            });

            jq('#sdPaid').numberbox({
                min: 0,
                precision: 2,
                groupSeparator: ',',
                width: '100%'
            });

            jq('#sdItems').datalist({
                width: '100%',
                height: 'auto',
                border: false,
                lines: true,
                singleSelect: true,
                valueField: 'sale_detail_id',
                textField: 'product_name',
                textFormatter: renderDetailCard
            });

            jq('#sdBack').linkbutton();
            jq('#sdRefresh').linkbutton();
            await loadPage();
        } catch (error) {
            sale = null;
            items = [];
            itemBox.textContent = '';
            itemBox.style.display = 'none';
            root.querySelector('#sdAddCard').hidden = true;
            root.querySelector('#sdInvoice').textContent =
                'Transaksi tidak ditemukan atau gagal dimuat.';
            showState('sdPageState', error.message, true);
            console.error(error);
        }
    }

    init();
})();
</script>
