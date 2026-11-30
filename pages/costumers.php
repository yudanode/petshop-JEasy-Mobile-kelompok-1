<section id="customersModule">
<style>
#customersModule { padding:18px; color:#244b3d; }
#customersModule .cm-card {
    background:#fff; border:1px solid #e0e8e3; border-radius:14px;
    padding:18px; margin-bottom:16px;
}
#customersModule h2, #customersModule h3 { margin-top:0; }
#customersModule label {
    display:block; margin-top:12px; font-size:14px; font-weight:600;
}
#customersModule input, #customersModule textarea {
    display:block; width:100%; box-sizing:border-box; padding:12px;
    margin-top:6px; border:1px solid #ccd8d1; border-radius:8px;
    background:#fff; font-size:14px;
}
#customersModule textarea { min-height:75px; resize:vertical; }
#customersModule button {
    padding:10px 14px; border:0; border-radius:8px;
    margin:4px 3px 0 0; cursor:pointer;
}
#customersModule .primary { background:#245e4b; color:#fff; }
#customersModule .secondary { background:#e8f1ec; color:#245e4b; }
#customersModule .danger { background:#fde8e8; color:#a52b2b; }
#customersModule .cm-item {
    border:1px solid #e0e8e3; border-radius:10px;
    padding:14px; margin-top:10px;
}
#customersModule .cm-item p {
    margin:6px 0; color:#65766d; font-size:14px;
}
#customersModule .cm-message { margin-top:12px; font-size:14px; }
#customersModule .cm-toolbar {
    display:flex; gap:8px; flex-wrap:wrap; margin-top:12px;
}
#customersModule .cm-toolbar input { flex:1; min-width:180px; margin:0; }
@media(max-width:600px) { #customersModule { padding:12px; } }
</style>

<h2>Data Pelanggan</h2>
<p>Kelola data pelanggan Pet Shop.</p>

<div class="cm-card">
    <h3 id="cmFormTitle">Tambah Pelanggan</h3>
    <form id="cmForm">
        <label for="cmName">Nama Pelanggan *</label>
        <input id="cmName" type="text" maxlength="100" required
               placeholder="Masukkan nama pelanggan">

        <label for="cmPhone">Nomor Telepon</label>
        <input id="cmPhone" type="text" maxlength="20"
               placeholder="Contoh: 081234567890">

        <label for="cmAddress">Alamat</label>
        <textarea id="cmAddress" placeholder="Masukkan alamat pelanggan"></textarea>

        <div style="margin-top:14px">
            <button class="primary" type="submit" id="cmSave">Simpan Pelanggan</button>
            <button class="secondary" type="button" id="cmCancel" hidden>Batal Edit</button>
        </div>
    </form>
    <div id="cmMessage" class="cm-message" role="status"></div>
</div>

<div class="cm-card">
    <h3>Daftar Pelanggan</h3>
    <div class="cm-toolbar">
        <input id="cmSearch" type="search" placeholder="Cari nama atau nomor telepon">
        <button class="secondary" type="button" id="cmRefresh">↻ Refresh</button>
    </div>
    <div id="cmList">Memuat data...</div>
</div>
</section>

<script>
(function () {
    const root = document.getElementById('customersModule');
    if (!root || root.dataset.initialized === '1') return;
    root.dataset.initialized = '1';

    const api = 'api/customers/';
    const form = root.querySelector('#cmForm');
    const nameInput = root.querySelector('#cmName');
    const phoneInput = root.querySelector('#cmPhone');
    const addressInput = root.querySelector('#cmAddress');
    const list = root.querySelector('#cmList');
    const message = root.querySelector('#cmMessage');
    const saveButton = root.querySelector('#cmSave');
    const cancelButton = root.querySelector('#cmCancel');
    let editingId = null;
    let customers = [];

    function esc(value) {
        return String(value ?? '').replace(/[&<>"']/g, c => ({
            '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#039;'
        })[c]);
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
        try { result = await response.json(); }
        catch { throw new Error('Respons server bukan JSON. Periksa error PHP.'); }
        if (!response.ok || result.success === false) {
            throw new Error(result.message || 'Permintaan gagal.');
        }
        return result;
    }

    async function loadCustomers() {
        list.textContent = 'Memuat data pelanggan...';
        try {
            const q = root.querySelector('#cmSearch').value.trim();
            const result = await request(api + 'index.php?q=' + encodeURIComponent(q));
            customers = result.data || [];
            render();
        } catch (error) {
            list.textContent = error.message;
        }
    }

    function render() {
        if (!customers.length) {
            list.innerHTML = '<p>Belum ada data pelanggan.</p>';
            return;
        }

        list.innerHTML = customers.map(c => `
            <div class="cm-item">
                <strong>${esc(c.customer_name)}</strong>
                <p>Telepon: ${esc(c.phone || '-')}</p>
                <p>Alamat: ${esc(c.address || '-')}</p>
                <button class="secondary" type="button"
                    data-action="edit" data-id="${Number(c.customer_id)}">Edit</button>
                <button class="danger" type="button"
                    data-action="delete" data-id="${Number(c.customer_id)}">Hapus</button>
            </div>
        `).join('');
    }

    function resetForm() {
        form.reset();
        editingId = null;
        root.querySelector('#cmFormTitle').textContent = 'Tambah Pelanggan';
        saveButton.textContent = 'Simpan Pelanggan';
        cancelButton.hidden = true;
    }

    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        const payload = {
            customer_name: nameInput.value.trim(),
            phone: phoneInput.value.trim(),
            address: addressInput.value.trim()
        };

        if (!payload.customer_name) {
            message.textContent = 'Nama pelanggan wajib diisi.';
            return;
        }

        const endpoint = editingId ? 'update.php' : 'create.php';
        if (editingId) payload.customer_id = editingId;

        try {
            const result = await request(api + endpoint, {
                method:'POST',
                body:JSON.stringify(payload)
            });
            message.textContent = result.message;
            resetForm();
            await loadCustomers();
        } catch (error) {
            message.textContent = error.message;
        }
    });

    list.addEventListener('click', async function (event) {
        const button = event.target.closest('button[data-action]');
        if (!button) return;

        const id = Number(button.dataset.id);
        const customer = customers.find(c => Number(c.customer_id) === id);
        if (!customer) return;

        if (button.dataset.action === 'edit') {
            editingId = id;
            nameInput.value = customer.customer_name || '';
            phoneInput.value = customer.phone || '';
            addressInput.value = customer.address || '';
            root.querySelector('#cmFormTitle').textContent = 'Edit Pelanggan';
            saveButton.textContent = 'Simpan Perubahan';
            cancelButton.hidden = false;
            root.scrollIntoView({behavior:'smooth', block:'start'});
        }

        if (button.dataset.action === 'delete') {
            const ok = confirm(
                'Hapus pelanggan ' + customer.customer_name +
                '? Riwayat penjualannya tetap tersimpan.'
            );
            if (!ok) return;

            try {
                const result = await request(api + 'delete.php', {
                    method:'POST',
                    body:JSON.stringify({customer_id:id})
                });
                message.textContent = result.message;
                await loadCustomers();
            } catch (error) {
                message.textContent = error.message;
            }
        }
    });

    cancelButton.addEventListener('click', resetForm);
    root.querySelector('#cmRefresh').addEventListener('click', loadCustomers);

    let searchTimer;
    root.querySelector('#cmSearch').addEventListener('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(loadCustomers, 250);
    });

    loadCustomers();
})();
</script>
