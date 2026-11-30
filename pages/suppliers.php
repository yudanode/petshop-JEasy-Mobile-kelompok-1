<section id="supplierModule">

    <style>
        #supplierModule {
            padding: 24px;
            color: #244b3d;
        }

        #supplierModule .supplier-card {
            background: white;
            border: 1px solid #e0e8e3;
            border-radius: 14px;
            padding: 20px;
            margin-bottom: 20px;
        }

        #supplierModule h2 {
            margin-top: 0;
        }

        #supplierModule input,
        #supplierModule textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            margin: 7px 0 15px;
            border: 1px solid #ccd8d1;
            border-radius: 8px;
            font-size: 14px;
        }

        #supplierModule button {
            padding: 10px 16px;
            border: 0;
            border-radius: 8px;
            cursor: pointer;
            margin: 3px;
        }

        #supplierModule .primary {
            background: #245e4b;
            color: white;
        }

        #supplierModule .secondary {
            background: #e8f1ec;
            color: #245e4b;
        }

        #supplierModule .danger {
            background: #fde8e8;
            color: #b42318;
        }

        #supplierModule .supplier-item {
            border: 1px solid #e0e8e3;
            border-radius: 10px;
            padding: 16px;
            margin-bottom: 12px;
            background: #fff;
        }

        #supplierModule .supplier-item h3 {
            margin: 0 0 8px;
        }

        #supplierModule .supplier-item p {
            margin: 5px 0;
            color: #63756b;
            font-size: 14px;
        }

        #supplierModule .message {
            margin: 10px 0;
            font-size: 14px;
        }

        @media (max-width: 600px) {
            #supplierModule {
                padding: 14px;
            }
        }
    </style>

    <h2>Data Supplier</h2>
    <p>Kelola pemasok barang toko hewan.</p>

    <div class="supplier-card">

        <h3 id="formTitle">Tambah Supplier</h3>

        <form id="supplierForm">

            <input type="hidden" id="supplierId">

            <label>Nama Supplier</label>
            <input
                type="text"
                id="supplierName"
                placeholder="Masukkan nama supplier"
                required>

            <label>Nomor Telepon</label>
            <input
                type="text"
                id="supplierPhone"
                placeholder="Masukkan nomor telepon">

            <label>Alamat</label>
            <textarea
                id="supplierAddress"
                rows="3"
                placeholder="Masukkan alamat supplier"></textarea>

            <button type="submit" class="primary">
                Simpan Supplier
            </button>

            <button
                type="button"
                class="secondary"
                id="cancelEdit"
                hidden>
                Batal
            </button>

        </form>

        <div id="supplierMessage" class="message"></div>

    </div>

    <div class="supplier-card">

        <h3>Daftar Supplier</h3>

        <button type="button" class="secondary" id="refreshSuppliers">
            ↻ Refresh
        </button>

        <div id="supplierList">
            Memuat data supplier...
        </div>

    </div>

</section>

<script>
    (function() {

        const api = 'api/suppliers/';

        const form = document.getElementById('supplierForm');
        const list = document.getElementById('supplierList');
        const message = document.getElementById('supplierMessage');

        let suppliers = [];

        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, function(char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                } [char];
            });
        }

        async function request(url, options = {}) {
            const response = await fetch(url, {
                ...options,
                headers: {
                    'Content-Type': 'application/json',
                    ...options.headers
                }
            });

            const result = await response.json();

            if (!response.ok || result.success === false) {
                throw new Error(result.message || 'Permintaan gagal.');
            }

            return result;
        }

        async function loadSuppliers() {
            list.textContent = 'Memuat data...';

            try {
                const result = await request(api + 'index.php');

                suppliers = Array.isArray(result.data) ?
                    result.data :
                    [];

                renderSuppliers();

            } catch (error) {
                list.textContent = error.message;
            }
        }

        function renderSuppliers() {

            if (suppliers.length === 0) {
                list.innerHTML = '<p>Belum ada data supplier.</p>';
                return;
            }

            list.innerHTML = suppliers.map(function(item) {

                return `
                <div class="supplier-item">

                    <h3>${escapeHTML(item.supplier_name)}</h3>

                    <p>Telepon:
                        ${escapeHTML(item.phone || '-')}
                    </p>

                    <p>Alamat:
                        ${escapeHTML(item.address || '-')}
                    </p>

                    <button
                        class="secondary"
                        data-action="edit"
                        data-id="${Number(item.supplier_id)}">
                        Edit
                    </button>

                    <button
                        class="danger"
                        data-action="delete"
                        data-id="${Number(item.supplier_id)}">
                        Hapus
                    </button>

                </div>
            `;

            }).join('');
        }

        function resetForm() {
            form.reset();

            document.getElementById('supplierId').value = '';
            document.getElementById('formTitle').textContent =
                'Tambah Supplier';

            document.getElementById('cancelEdit').hidden = true;
        }

        form.addEventListener('submit', async function(event) {

            event.preventDefault();

            const id = document.getElementById('supplierId').value;

            const data = {
                supplier_id: Number(id),
                supplier_name: document.getElementById('supplierName').value,
                phone: document.getElementById('supplierPhone').value,
                address: document.getElementById('supplierAddress').value
            };

            const endpoint = id ?
                'update.php' :
                'create.php';

            try {

                const result = await request(api + endpoint, {
                    method: 'POST',
                    body: JSON.stringify(data)
                });

                message.textContent = result.message;

                resetForm();
                await loadSuppliers();

            } catch (error) {
                message.textContent = error.message;
            }

        });

        list.addEventListener('click', async function(event) {

            const button = event.target.closest('button[data-action]');

            if (!button) return;

            const id = Number(button.dataset.id);
            const action = button.dataset.action;

            const item = suppliers.find(function(supplier) {
                return Number(supplier.supplier_id) === id;
            });

            if (!item) return;

            if (action === 'edit') {

                document.getElementById('supplierId').value =
                    item.supplier_id;

                document.getElementById('supplierName').value =
                    item.supplier_name;

                document.getElementById('supplierPhone').value =
                    item.phone || '';

                document.getElementById('supplierAddress').value =
                    item.address || '';

                document.getElementById('formTitle').textContent =
                    'Edit Supplier';

                document.getElementById('cancelEdit').hidden = false;

                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });

            }

            if (action === 'delete') {

                if (!confirm('Yakin ingin menghapus supplier ini?')) {
                    return;
                }

                try {

                    const result = await request(api + 'delete.php', {
                        method: 'POST',
                        body: JSON.stringify({
                            supplier_id: id
                        })
                    });

                    message.textContent = result.message;

                    await loadSuppliers();

                } catch (error) {
                    message.textContent = error.message;
                }

            }

        });

        document.getElementById('cancelEdit')
            .addEventListener('click', resetForm);

        document.getElementById('refreshSuppliers')
            .addEventListener('click', loadSuppliers);

        loadSuppliers();

    })();
</script>