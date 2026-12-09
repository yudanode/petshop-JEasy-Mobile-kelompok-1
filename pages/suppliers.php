<?php
if (!defined('PETSHOP_PAGE_ROUTER')) {
    http_response_code(404);
    exit;
}
?>
<section id="supplierModule">

    <style>
        #supplierModule {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            padding: 12px;
            color: #244b3d;
        }

        #supplierModule * {
            box-sizing: border-box;
        }

        #supplierModule .m-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            min-height: 52px;
            margin-bottom: 12px;
            padding: 8px 12px;
            border-radius: 10px;
            background: #245c4a;
            color: white;
        }

        #supplierModule .m-title {
            color: white;
            font-size: 18px;
            font-weight: bold;
        }

        #supplierModule .supplier-panel {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            margin-bottom: 12px;
            padding: 12px;
            border-radius: 10px;
            background: white;
        }

        #supplierModule .supplier-message,
        #supplierDialog .supplier-message {
            min-height: 18px;
            margin: 8px 0 0;
            color: #36765c;
            font-size: 13px;
        }

        #supplierModule .supplier-message.error,
        #supplierDialog .supplier-message.error {
            color: #bd3737;
        }

        #supplierModule .empty-state {
            padding: 20px;
            color: #718078;
            text-align: center;
        }

        #supplierModule .supplier-card {
            padding: 12px;
            background: white;
        }

        #supplierModule .supplier-card h3 {
            margin: 0;
            color: #244b3d;
            font-size: 15px;
            overflow-wrap: anywhere;
        }

        #supplierModule .supplier-card p {
            margin: 7px 0 0;
            color: #718078;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        #supplierModule .supplier-actions {
            display: flex;
            gap: 8px;
            margin-top: 12px;
        }

        #supplierModule .supplier-actions button {
            flex: 1;
            min-height: 40px;
            padding: 9px 12px;
            border: 0;
            border-radius: 7px;
            cursor: pointer;
            font-size: 13px;
        }

        #supplierModule .btn-edit {
            background: #eaf2ed;
            color: #245c4a;
        }

        #supplierModule .btn-delete {
            background: #fce9e7;
            color: #a43d35;
        }

        #supplierDialog .supplier-form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 14px;
        }

        #supplierDialog .supplier-form-group label {
            font-size: 13px;
            font-weight: bold;
        }

        #supplierDialog .supplier-form-group input,
        #supplierDialog .supplier-form-group textarea {
            width: 100%;
        }

        #supplierDialog .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 16px;
        }

        #supplierDialog .form-actions button {
            min-height: 40px;
            padding: 9px 14px;
            border: 0;
            border-radius: 7px;
            cursor: pointer;
        }

        #supplierDialog .save-button {
            background: #245c4a;
            color: white;
        }

        #supplierDialog .cancel-button {
            background: #eaf2ed;
            color: #245c4a;
        }

        #supplierDialog button:disabled {
            cursor: not-allowed;
            opacity: .55;
        }

        @media (max-width: 480px) {
            #supplierModule {
                padding: 8px;
            }

            #supplierModule .supplier-panel {
                padding: 9px;
            }

            #supplierDialog .form-actions button {
                flex: 1;
            }
        }
    </style>

    <header class="m-toolbar">
        <div class="m-title">Manajemen Supplier</div>
        <div class="m-right">
            <a href="javascript:void(0)"
                id="addSupplierBtn"
                class="easyui-linkbutton"
                data-options="iconCls:'icon-add',plain:true">
                Tambah
            </a>
        </div>
    </header>

    <div class="supplier-panel">
        <a href="javascript:void(0)"
            id="refreshSuppliers"
            class="easyui-linkbutton"
            data-options="iconCls:'icon-reload'">
            Refresh
        </a>
        <p id="supplierMessage" class="supplier-message" role="status"></p>
    </div>

    <div class="supplier-panel">
        <div id="supplierList" style="width:100%;height:480px"></div>
        <div id="emptySuppliersMessage" class="empty-state" hidden>
            Belum ada data supplier.
        </div>
    </div>

</section>

<div id="supplierDialog"
    title="Form Supplier"
    style="display:none;padding:15px">

    <form id="supplierForm" novalidate>
        <input type="hidden" id="supplierId">

        <div class="supplier-form-group">
            <label for="supplierName">Nama Supplier *</label>
            <input class="easyui-textbox"
                type="text"
                id="supplierName"
                maxlength="100"
                required
                data-options="prompt:'Masukkan nama supplier'"
                style="width:100%">
        </div>

        <div class="supplier-form-group">
            <label for="supplierPhone">Nomor Telepon</label>
            <input class="easyui-textbox"
                type="text"
                id="supplierPhone"
                maxlength="20"
                data-options="prompt:'Masukkan nomor telepon'"
                style="width:100%">
        </div>

        <div class="supplier-form-group">
            <label for="supplierAddress">Alamat</label>
            <textarea class="easyui-textbox"
                id="supplierAddress"
                rows="3"
                data-options="multiline:true,height:90"
                style="width:100%"></textarea>
        </div>

        <p id="supplierFormMessage" class="supplier-message" role="status"></p>

        <div class="form-actions">
            <button type="button" id="cancelSupplier" class="cancel-button">
                Batal
            </button>
            <button type="submit" id="saveSupplier" class="save-button">
                Simpan Supplier
            </button>
        </div>
    </form>
</div>

<script>
    (function() {
        const root = document.getElementById('supplierModule');

        if (!root || root.dataset.initialized === '1') return;

        root.dataset.initialized = '1';

        const jq = window.jQuery;
        const api = 'api/suppliers/';
        let suppliers = [];
        let editMode = false;

        const $ = id => document.getElementById(id);

        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, char => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[char]);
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
            } catch (error) {
                throw new Error('Respons server bukan JSON.');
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

        function renderSuppliers() {
            const empty = suppliers.length === 0;
            $('emptySuppliersMessage').hidden = !empty;

            jq('#supplierList').datalist('loadData', {
                total: suppliers.length,
                rows: suppliers
            });
        }

        async function loadSuppliers() {
            showMessage('supplierMessage', 'Memuat data supplier...');

            try {
                const result = await request(api + 'index.php');
                suppliers = Array.isArray(result.data) ? result.data : [];
                renderSuppliers();

                showMessage(
                    'supplierMessage',
                    suppliers.length + ' supplier berhasil dimuat.'
                );
            } catch (error) {
                suppliers = [];
                renderSuppliers();
                $('emptySuppliersMessage').textContent = error.message;
                showMessage('supplierMessage', error.message, true);
                console.error(error);
            }
        }

        function openModal(supplier = null) {
            editMode = !!supplier;
            $('supplierForm').reset();
            $('supplierId').value = supplier?.supplier_id || '';

            jq('#supplierName').textbox(
                'setValue',
                supplier?.supplier_name || ''
            );
            jq('#supplierPhone').textbox(
                'setValue',
                supplier?.phone || ''
            );
            jq('#supplierAddress').textbox(
                'setValue',
                supplier?.address || ''
            );

            $('saveSupplier').textContent =
                editMode ? 'Simpan Perubahan' : 'Simpan Supplier';
            showMessage('supplierFormMessage', '');

            jq('#supplierDialog').dialog(
                'setTitle',
                editMode ? 'Edit Supplier' : 'Tambah Supplier'
            );
            jq('#supplierDialog').dialog('open');
            jq('#supplierDialog').dialog('center');
        }

        function closeModal() {
            jq('#supplierDialog').dialog('close');
        }

        $('supplierForm').addEventListener('submit', async function(event) {
            event.preventDefault();

            if (!jq(this).form('validate')) {
                showMessage('supplierFormMessage', 'Nama supplier wajib diisi.', true);
                return;
            }

            const name = jq('#supplierName').textbox('getValue').trim();
            const phone = jq('#supplierPhone').textbox('getValue').trim();
            const address = jq('#supplierAddress').textbox('getValue').trim();

            if (!name) {
                showMessage('supplierFormMessage', 'Nama supplier wajib diisi.', true);
                return;
            }

            const button = $('saveSupplier');
            button.disabled = true;
            button.textContent = 'Menyimpan...';

            try {
                const supplierId = $('supplierId').value;
                const data = {
                    supplier_id: Number(supplierId),
                    supplier_name: name,
                    phone: phone,
                    address: address
                };
                const endpoint = editMode ? 'update.php' : 'create.php';

                const result = await request(api + endpoint, {
                    method: 'POST',
                    body: JSON.stringify(data)
                });

                closeModal();
                await loadSuppliers();
                showMessage('supplierMessage', result.message);
            } catch (error) {
                showMessage('supplierFormMessage', error.message, true);
            } finally {
                button.disabled = false;
                button.textContent =
                    editMode ? 'Simpan Perubahan' : 'Simpan Supplier';
            }
        });

        async function deleteSupplier(supplier, button) {
            const remove = async function() {
                button.disabled = true;

                try {
                    const result = await request(api + 'delete.php', {
                        method: 'POST',
                        body: JSON.stringify({
                            supplier_id: Number(supplier.supplier_id)
                        })
                    });

                    await loadSuppliers();
                    showMessage('supplierMessage', result.message);
                } catch (error) {
                    showMessage('supplierMessage', error.message, true);
                    button.disabled = false;
                }
            };

            const confirmDelete = function(confirmed) {
                if (confirmed) remove();
            };

            if (jq.messager) {
                jq.messager.confirm(
                    'Konfirmasi Hapus',
                    'Yakin ingin menghapus supplier ' +
                        escapeHTML(supplier.supplier_name) + '?',
                    confirmDelete
                );
            } else if (window.confirm(
                'Yakin ingin menghapus supplier ' +
                    supplier.supplier_name + '?'
            )) {
                await remove();
            }
        }

        root.addEventListener('click', function(event) {
            const addButton = event.target.closest('#addSupplierBtn');

            if (addButton) {
                event.preventDefault();
                event.stopPropagation();
                openModal();
                return;
            }

            const actionButton = event.target.closest('button[data-action]');
            if (!actionButton) return;

            event.preventDefault();
            event.stopPropagation();

            const supplier = suppliers.find(item =>
                Number(item.supplier_id) === Number(actionButton.dataset.id)
            );

            if (!supplier) return;

            if (actionButton.dataset.action === 'edit') {
                openModal(supplier);
            } else if (actionButton.dataset.action === 'delete') {
                deleteSupplier(supplier, actionButton);
            }
        }, true);

        $('cancelSupplier').addEventListener('click', closeModal);
        $('refreshSuppliers').addEventListener('click', function(event) {
            event.preventDefault();
            loadSuppliers();
        });

        async function init() {
            try {
                jq.parser.parse(root);

                jq('#supplierList').datalist({
                    width: '100%',
                    height: 480,
                    border: false,
                    lines: true,
                    singleSelect: true,
                    valueField: 'supplier_id',
                    textField: 'supplier_name',
                    textFormatter: function(value, row) {
                        return `
                            <article class="supplier-card">
                                <h3>${escapeHTML(row.supplier_name)}</h3>
                                <p>Telepon: ${escapeHTML(row.phone || '-')}</p>
                                <p>Alamat: ${escapeHTML(row.address || '-')}</p>
                                <div class="supplier-actions">
                                    <button type="button"
                                        class="btn-edit"
                                        data-action="edit"
                                        data-id="${Number(row.supplier_id)}">
                                        Edit
                                    </button>
                                    <button type="button"
                                        class="btn-delete"
                                        data-action="delete"
                                        data-id="${Number(row.supplier_id)}">
                                        Hapus
                                    </button>
                                </div>
                            </article>
                        `;
                    }
                });

                jq('#supplierDialog').dialog({
                    title: 'Tambah Supplier',
                    width: Math.min(window.innerWidth - 24, 560),
                    height: Math.min(window.innerHeight - 30, 620),
                    closed: true,
                    modal: true,
                    resizable: false,
                    draggable: false,
                    shadow: true
                });

                await loadSuppliers();
            } catch (error) {
                showMessage('supplierMessage', error.message, true);
                console.error(error);
            }
        }

        if (jq && jq.fn.datalist && jq.fn.dialog && jq.fn.textbox && jq.fn.form) {
            jq(init);
        } else {
            showMessage(
                'supplierMessage',
                'Komponen JEasyUI belum berhasil dimuat.',
                true
            );
        }
    })();
</script>
