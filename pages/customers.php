<?php
if (!defined('PETSHOP_PAGE_ROUTER')) {
    http_response_code(404);
    exit;
}
?>
<section id="customerModule">

    <style>
        #customerModule {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            padding: 12px;
            color: #244b3d;
        }

        #customerModule * {
            box-sizing: border-box;
        }

        #customerModule .m-toolbar {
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

        #customerModule .m-title {
            color: white;
            font-size: 18px;
            font-weight: bold;
        }

        #customerModule .customer-panel {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            margin-bottom: 12px;
            padding: 12px;
            border-radius: 10px;
            background: white;
        }

        #customerModule .customer-search {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 8px;
            align-items: center;
        }

        #customerModule .customer-search .textbox {
            width: 100% !important;
            max-width: 100%;
            min-width: 0;
        }

        #customerModule .customer-message,
        #customerDialog .customer-message {
            min-height: 18px;
            margin: 8px 0 0;
            color: #36765c;
            font-size: 13px;
        }

        #customerModule .customer-message.error,
        #customerDialog .customer-message.error {
            color: #bd3737;
        }

        #customerModule .empty-state {
            padding: 20px;
            color: #718078;
            text-align: center;
        }

        #customerModule .customer-card {
            padding: 12px;
            background: white;
        }

        #customerModule .customer-card h3 {
            margin: 0;
            color: #244b3d;
            font-size: 15px;
            overflow-wrap: anywhere;
        }

        #customerModule .customer-card p {
            margin: 7px 0 0;
            color: #718078;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        #customerModule .customer-actions {
            display: flex;
            gap: 8px;
            margin-top: 12px;
        }

        #customerModule .customer-actions button {
            flex: 1;
            min-height: 40px;
            padding: 9px 12px;
            border: 0;
            border-radius: 7px;
            cursor: pointer;
            font-size: 13px;
        }

        #customerModule .btn-edit {
            background: #eaf2ed;
            color: #245c4a;
        }

        #customerModule .btn-delete {
            background: #fce9e7;
            color: #a43d35;
        }

        #customerDialog .customer-form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 14px;
        }

        #customerDialog .customer-form-group label {
            font-size: 13px;
            font-weight: bold;
        }

        #customerDialog .customer-form-group input,
        #customerDialog .customer-form-group textarea {
            width: 100%;
        }

        #customerDialog .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 16px;
        }

        #customerDialog .form-actions button {
            min-height: 40px;
            padding: 9px 14px;
            border: 0;
            border-radius: 7px;
            cursor: pointer;
        }

        #customerDialog .save-button {
            background: #245c4a;
            color: white;
        }

        #customerDialog .cancel-button {
            background: #eaf2ed;
            color: #245c4a;
        }

        #customerDialog button:disabled {
            cursor: not-allowed;
            opacity: .55;
        }

        @media (max-width: 480px) {
            #customerModule {
                padding: 8px;
            }

            #customerModule .customer-panel {
                padding: 9px;
            }

            #customerModule .customer-search {
                grid-template-columns: minmax(0, 1fr);
            }

            #customerDialog .form-actions button {
                flex: 1;
            }
        }
    </style>

    <header class="m-toolbar">
        <div class="m-title">Manajemen Pelanggan</div>
        <div class="m-right">
            <a href="javascript:void(0)"
                id="addCustomerBtn"
                class="easyui-linkbutton"
                data-options="iconCls:'icon-add',plain:true">
                Tambah
            </a>
        </div>
    </header>

    <div class="customer-panel">
        <div class="customer-search">
            <input id="customerSearch"
                class="easyui-textbox"
                data-options="prompt:'Cari nama atau nomor telepon'"
                style="width:100%">
            <a href="javascript:void(0)"
                id="searchCustomers"
                class="easyui-linkbutton"
                data-options="iconCls:'icon-search'">
                Cari
            </a>
        </div>
        <a href="javascript:void(0)"
            id="refreshCustomers"
            class="easyui-linkbutton"
            data-options="iconCls:'icon-reload'">
            Refresh
        </a>
        <p id="customerMessage" class="customer-message" role="status"></p>
    </div>

    <div class="customer-panel">
        <div id="customerList" style="width:100%;height:480px"></div>
        <div id="emptyCustomersMessage" class="empty-state" hidden>
            Belum ada pelanggan.
        </div>
    </div>

</section>

<div id="customerDialog"
    title="Form Pelanggan"
    style="display:none;padding:15px">

    <form id="customerForm" novalidate>
        <input type="hidden" id="customerId">

        <div class="customer-form-group">
            <label for="customerName">Nama Pelanggan *</label>
            <input class="easyui-textbox"
                type="text"
                id="customerName"
                maxlength="100"
                required
                data-options="prompt:'Masukkan nama pelanggan'"
                style="width:100%">
        </div>

        <div class="customer-form-group">
            <label for="customerPhone">Nomor Telepon</label>
            <input class="easyui-textbox"
                type="text"
                id="customerPhone"
                maxlength="20"
                data-options="prompt:'Masukkan nomor telepon'"
                style="width:100%">
        </div>

        <div class="customer-form-group">
            <label for="customerAddress">Alamat</label>
            <textarea class="easyui-textbox"
                id="customerAddress"
                rows="3"
                data-options="multiline:true,height:90"
                style="width:100%"></textarea>
        </div>

        <p id="customerFormMessage" class="customer-message" role="status"></p>

        <div class="form-actions">
            <button type="button" id="cancelCustomer" class="cancel-button">
                Batal
            </button>
            <button type="submit" id="saveCustomer" class="save-button">
                Simpan Pelanggan
            </button>
        </div>
    </form>
</div>

<script>
    (function() {
        const root = document.getElementById('customerModule');

        if (!root || root.dataset.initialized === '1') return;

        root.dataset.initialized = '1';

        const jq = window.jQuery;
        const api = 'api/costumers/';
        let customers = [];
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
            const response = await fetch(url, options);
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

        function renderCustomers() {
            const empty = customers.length === 0;
            $('emptyCustomersMessage').hidden = !empty;
            $('emptyCustomersMessage').textContent =
                getSearchKeyword() && empty
                    ? 'Pelanggan tidak ditemukan.'
                    : 'Belum ada pelanggan.';

            jq('#customerList').datalist('loadData', {
                total: customers.length,
                rows: customers
            });
        }

        function getSearchKeyword() {
            return String(jq('#customerSearch').textbox('getValue') || '').trim();
        }

        async function loadCustomers(keyword = '') {
            showMessage('customerMessage', 'Memuat data pelanggan...');

            try {
                const result = await request(
                    api + 'index.php?q=' + encodeURIComponent(keyword)
                );
                customers = Array.isArray(result.data) ? result.data : [];
                renderCustomers();
                showMessage(
                    'customerMessage',
                    customers.length + ' pelanggan berhasil dimuat.'
                );
            } catch (error) {
                customers = [];
                renderCustomers();
                $('emptyCustomersMessage').textContent = error.message;
                showMessage('customerMessage', error.message, true);
                console.error(error);
            }
        }

        function openModal(customer = null) {
            editMode = !!customer;
            $('customerForm').reset();
            $('customerId').value = customer?.customer_id || '';

            jq('#customerName').textbox(
                'setValue',
                customer?.customer_name || ''
            );
            jq('#customerPhone').textbox(
                'setValue',
                customer?.phone || ''
            );
            jq('#customerAddress').textbox(
                'setValue',
                customer?.address || ''
            );

            $('saveCustomer').textContent =
                editMode ? 'Simpan Perubahan' : 'Simpan Pelanggan';
            showMessage('customerFormMessage', '');

            jq('#customerDialog').dialog(
                'setTitle',
                editMode ? 'Edit Pelanggan' : 'Tambah Pelanggan'
            );
            jq('#customerDialog').dialog('open');
            jq('#customerDialog').dialog('center');
        }

        function closeModal() {
            jq('#customerDialog').dialog('close');
        }

        $('customerForm').addEventListener('submit', async function(event) {
            event.preventDefault();

            if (!jq(this).form('validate')) {
                showMessage(
                    'customerFormMessage',
                    'Nama pelanggan wajib diisi.',
                    true
                );
                return;
            }

            const name = jq('#customerName').textbox('getValue').trim();
            const phone = jq('#customerPhone').textbox('getValue').trim();
            const address = jq('#customerAddress').textbox('getValue').trim();

            if (!name) {
                showMessage(
                    'customerFormMessage',
                    'Nama pelanggan wajib diisi.',
                    true
                );
                return;
            }

            if (name.length > 100) {
                showMessage(
                    'customerFormMessage',
                    'Nama pelanggan maksimal 100 karakter.',
                    true
                );
                return;
            }

            if (phone.length > 20) {
                showMessage(
                    'customerFormMessage',
                    'Nomor telepon maksimal 20 karakter.',
                    true
                );
                return;
            }

            const button = $('saveCustomer');
            button.disabled = true;
            button.textContent = 'Menyimpan...';

            try {
                const data = new FormData();
                data.append('customer_name', name);
                data.append('phone', phone);
                data.append('address', address);

                if (editMode) {
                    data.append('customer_id', $('customerId').value);
                }

                const endpoint = editMode ? 'update.php' : 'create.php';
                const result = await request(api + endpoint, {
                    method: 'POST',
                    body: data
                });

                closeModal();
                await loadCustomers(getSearchKeyword());
                showMessage('customerMessage', result.message);
            } catch (error) {
                showMessage('customerFormMessage', error.message, true);
            } finally {
                button.disabled = false;
                button.textContent =
                    editMode ? 'Simpan Perubahan' : 'Simpan Pelanggan';
            }
        });

        async function deleteCustomer(customer, button) {
            const remove = async function() {
                button.disabled = true;

                try {
                    const data = new FormData();
                    data.append('customer_id', customer.customer_id);

                    const result = await request(api + 'delete.php', {
                        method: 'POST',
                        body: data
                    });

                    await loadCustomers(getSearchKeyword());
                    showMessage('customerMessage', result.message);
                } catch (error) {
                    showMessage('customerMessage', error.message, true);
                    button.disabled = false;
                }
            };

            const confirmDelete = function(confirmed) {
                if (confirmed) remove();
            };

            if (jq.messager) {
                jq.messager.confirm(
                    'Konfirmasi Hapus',
                    'Yakin ingin menghapus pelanggan ' +
                        escapeHTML(customer.customer_name) + '? Riwayat penjualan tetap tersimpan.',
                    confirmDelete
                );
            } else if (window.confirm(
                'Yakin ingin menghapus pelanggan ' +
                    customer.customer_name + '?'
            )) {
                await remove();
            }
        }

        function searchCustomers() {
            loadCustomers(getSearchKeyword());
        }

        root.addEventListener('click', function(event) {
            const addButton = event.target.closest('#addCustomerBtn');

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

            const customer = customers.find(item =>
                Number(item.customer_id) === Number(actionButton.dataset.id)
            );

            if (!customer) return;

            if (actionButton.dataset.action === 'edit') {
                openModal(customer);
            } else if (actionButton.dataset.action === 'delete') {
                deleteCustomer(customer, actionButton);
            }
        }, true);

        $('cancelCustomer').addEventListener('click', closeModal);
        $('searchCustomers').addEventListener('click', searchCustomers);
        $('refreshCustomers').addEventListener('click', function(event) {
            event.preventDefault();
            jq('#customerSearch').textbox('setValue', '');
            loadCustomers();
        });

        async function init() {
            try {
                jq.parser.parse(root);
                jq.parser.parse($('customerDialog'));

                jq('#customerList').datalist({
                    width: '100%',
                    height: 480,
                    border: false,
                    lines: true,
                    singleSelect: true,
                    valueField: 'customer_id',
                    textField: 'customer_name',
                    textFormatter: function(value, row) {
                        return `
                            <article class="customer-card">
                                <h3>${escapeHTML(row.customer_name)}</h3>
                                <p>Telepon: ${escapeHTML(row.phone || 'Belum diisi.')}</p>
                                <p>Alamat: ${escapeHTML(row.address || 'Belum diisi.')}</p>
                                <div class="customer-actions">
                                    <button type="button"
                                        class="btn-edit"
                                        data-action="edit"
                                        data-id="${Number(row.customer_id)}">
                                        Edit
                                    </button>
                                    <button type="button"
                                        class="btn-delete"
                                        data-action="delete"
                                        data-id="${Number(row.customer_id)}">
                                        Hapus
                                    </button>
                                </div>
                            </article>
                        `;
                    }
                });

                jq('#customerDialog').dialog({
                    title: 'Tambah Pelanggan',
                    width: Math.min(window.innerWidth - 24, 560),
                    height: Math.min(window.innerHeight - 30, 620),
                    closed: true,
                    modal: true,
                    resizable: false,
                    draggable: false,
                    shadow: true
                });

                jq('#customerSearch').textbox('textbox').on('keydown', function(event) {
                    if (event.key === 'Enter') {
                        event.preventDefault();
                        searchCustomers();
                    }
                });

                await loadCustomers();
            } catch (error) {
                showMessage('customerMessage', error.message, true);
                console.error(error);
            }
        }

        if (
            jq &&
            jq.fn.datalist &&
            jq.fn.dialog &&
            jq.fn.textbox &&
            jq.fn.form
        ) {
            jq(init);
        } else {
            showMessage(
                'customerMessage',
                'Komponen JEasyUI belum berhasil dimuat.',
                true
            );
        }
    })();
</script>
