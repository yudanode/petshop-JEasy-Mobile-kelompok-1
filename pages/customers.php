<?php
// Modul manajemen pelanggan
?>

<section class="customer-page">

    <div class="customer-heading">
        <div>
            <h2>Data Pelanggan</h2>
            <p>Kelola informasi pelanggan toko hewan.</p>
        </div>

        <button type="button" id="btnCustomerAdd">
            + Tambah Pelanggan
        </button>
    </div>

    <div id="customerMessage" class="customer-message"></div>

    <div class="customer-toolbar">

        <input
            type="text"
            id="customerSearch"
            placeholder="Cari nama atau nomor telepon...">

        <button type="button" id="btnCustomerSearch">
            Cari
        </button>

        <button type="button" id="btnCustomerEdit">
            Edit
        </button>

        <button type="button" id="btnCustomerDelete">
            Hapus
        </button>

        <button type="button" id="btnCustomerRefresh">
            Refresh
        </button>

    </div>

    <table id="customerGrid"></table>

</section>

<!-- FORM TAMBAH DAN EDIT PELANGGAN -->
<div id="customerDialog">

    <form id="customerForm">

        <div class="customer-form-group">
            <label>Nama Pelanggan</label>

            <input
                type="text"
                id="customerName"
                maxlength="100"
                required
                placeholder="Masukkan nama pelanggan">
        </div>

        <div class="customer-form-group">
            <label>Nomor Telepon</label>

            <input
                type="text"
                id="customerPhone"
                maxlength="20"
                placeholder="Masukkan nomor telepon">
        </div>

        <div class="customer-form-group">
            <label>Alamat</label>

            <textarea
                id="customerAddress"
                rows="4"
                placeholder="Masukkan alamat pelanggan"></textarea>
        </div>

    </form>

</div>

<style>
    .customer-page {
        background: white;
        padding: 24px;
        border-radius: 16px;
    }

    .customer-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .customer-heading h2 {
        margin: 0 0 6px;
    }

    .customer-heading p {
        color: #64748b;
        margin: 0;
    }

    .customer-page button {
        padding: 10px 15px;
        border: 1px solid #d8e4dd;
        border-radius: 8px;
        background: white;
        color: #205b49;
        cursor: pointer;
    }

    #btnCustomerAdd {
        background: #205b49;
        color: white;
    }

    .customer-page button:hover {
        background: #e6f2ec;
    }

    .customer-toolbar {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 16px;
    }

    .customer-toolbar input {
        flex: 1;
        min-width: 180px;
        padding: 10px;
        border: 1px solid #d5ddd8;
        border-radius: 8px;
    }

    .customer-message {
        margin-bottom: 12px;
        color: #205b49;
        font-size: 14px;
    }

    .customer-form-group {
        margin-bottom: 18px;
    }

    .customer-form-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .customer-form-group input,
    .customer-form-group textarea {
        width: 100%;
        box-sizing: border-box;
        padding: 11px;
        border: 1px solid #d5ddd8;
        border-radius: 7px;
        font: inherit;
    }

    .customer-form-group textarea {
        resize: vertical;
    }

    @media (max-width: 600px) {
        .customer-page {
            padding: 15px;
        }

        .customer-heading {
            align-items: flex-start;
        }

        #btnCustomerAdd {
            width: 100%;
        }

        .customer-toolbar button {
            flex: 1;
        }
    }
</style>

<script>
    $(function() {

        let editingCustomerId = null;

        // Folder API menggunakan nama costumers
        const api = 'api/costumers/';

        // =========================
        // INISIALISASI DATAGRID
        // =========================

        $('#customerGrid').datagrid({

            width: '100%',
            height: 400,

            fitColumns: true,
            striped: true,
            singleSelect: true,
            rownumbers: true,
            nowrap: false,

            columns: [
                [

                    {
                        field: 'customer_id',
                        title: 'ID',
                        width: 50,
                        align: 'center'
                    },

                    {
                        field: 'customer_name',
                        title: 'Nama Pelanggan',
                        width: 150
                    },

                    {
                        field: 'phone',
                        title: 'Nomor Telepon',
                        width: 120
                    },

                    {
                        field: 'address',
                        title: 'Alamat',
                        width: 200
                    }

                ]
            ]

        });

        // =========================
        // INISIALISASI DIALOG
        // =========================

        $('#customerDialog').dialog({

            title: 'Tambah Pelanggan',

            width: Math.min($(window).width() - 32, 480),

            height: 'auto',

            closed: true,
            modal: true,
            resizable: false,

            buttons: [

                {
                    text: 'Simpan',
                    iconCls: 'icon-save',

                    handler: saveCustomer
                },

                {
                    text: 'Batal',

                    handler: function() {
                        $('#customerDialog').dialog('close');
                    }
                }

            ]

        });

        // =========================
        // READ: LOAD DATA PELANGGAN
        // =========================

        function loadCustomers(keyword = '') {

            $('#customerMessage').text('Memuat data pelanggan...');

            $.getJSON(api + 'index.php', {
                    q: keyword
                })

                .done(function(response) {

                    if (!response.success) {

                        $('#customerMessage').text(response.message);
                        return;

                    }

                    $('#customerGrid').datagrid(
                        'loadData',
                        response.data || []
                    );

                    $('#customerMessage').text(
                        'Data pelanggan berhasil dimuat.'
                    );

                })

                .fail(function() {

                    $('#customerMessage').text(
                        'Gagal mengambil data pelanggan.'
                    );

                });

        }

        // =========================
        // CREATE: TAMBAH PELANGGAN
        // =========================

        $('#btnCustomerAdd').on('click', function() {

            editingCustomerId = null;

            $('#customerForm')[0].reset();

            $('#customerDialog').dialog(
                'setTitle',
                'Tambah Pelanggan'
            );

            $('#customerDialog').dialog('open');

        });

        // =========================
        // UPDATE: EDIT PELANGGAN
        // =========================

        $('#btnCustomerEdit').on('click', function() {

            const row = $('#customerGrid').datagrid('getSelected');

            if (!row) {

                alert('Pilih pelanggan yang ingin diedit.');
                return;

            }

            editingCustomerId = row.customer_id;

            $('#customerName').val(row.customer_name);
            $('#customerPhone').val(row.phone || '');
            $('#customerAddress').val(row.address || '');

            $('#customerDialog').dialog(
                'setTitle',
                'Edit Pelanggan'
            );

            $('#customerDialog').dialog('open');

        });

        // =========================
        // CREATE DAN UPDATE
        // =========================

        function saveCustomer() {

            const name = $('#customerName').val().trim();

            const phone = $('#customerPhone').val().trim();

            const address = $('#customerAddress').val().trim();

            if (!name) {

                alert('Nama pelanggan wajib diisi.');
                return;

            }

            if (name.length > 100 || phone.length > 20) {

                alert('Periksa kembali panjang nama atau nomor telepon.');
                return;

            }

            const data = {

                customer_name: name,
                phone: phone,
                address: address

            };

            const isEdit = editingCustomerId !== null;

            if (isEdit) {

                data.customer_id = editingCustomerId;

            }

            const endpoint = isEdit ?
                'update.php' :
                'create.php';

            $.ajax({

                url: api + endpoint,

                type: 'POST',

                data: data,

                dataType: 'json',

                success: function(response) {

                    if (!response.success) {

                        alert(response.message);
                        return;

                    }

                    $('#customerDialog').dialog('close');

                    alert(response.message);

                    loadCustomers($('#customerSearch').val().trim());

                },

                error: function(xhr) {

                    const response = xhr.responseJSON;

                    alert(
                        response?.message ||
                        'Terjadi kesalahan saat menyimpan pelanggan.'
                    );

                }

            });

        }

        // =========================
        // DELETE: HAPUS PELANGGAN
        // =========================

        $('#btnCustomerDelete').on('click', function() {

            const row = $('#customerGrid').datagrid('getSelected');

            if (!row) {

                alert('Pilih pelanggan yang ingin dihapus.');
                return;

            }

            const confirmation = confirm(
                'Yakin ingin menghapus pelanggan ' +
                row.customer_name + '?'
            );

            if (!confirmation) return;

            $.ajax({

                url: api + 'delete.php',

                type: 'POST',

                data: {
                    customer_id: row.customer_id
                },

                dataType: 'json',

                success: function(response) {

                    alert(response.message);

                    if (response.success) {

                        loadCustomers($('#customerSearch').val().trim());

                    }

                },

                error: function(xhr) {

                    const response = xhr.responseJSON;

                    alert(
                        response?.message ||
                        'Gagal menghapus pelanggan.'
                    );

                }

            });

        });

        // =========================
        // SEARCH
        // =========================

        function searchCustomers() {

            const keyword = $('#customerSearch').val().trim();

            loadCustomers(keyword);

        }

        $('#btnCustomerSearch').on('click', searchCustomers);

        $('#customerSearch').on('keydown', function(e) {

            if (e.key === 'Enter') {

                e.preventDefault();

                searchCustomers();

            }

        });

        // =========================
        // REFRESH
        // =========================

        $('#btnCustomerRefresh').on('click', function() {

            $('#customerSearch').val('');

            loadCustomers();

        });

        // LOAD AWAL
        loadCustomers();

    });
</script>