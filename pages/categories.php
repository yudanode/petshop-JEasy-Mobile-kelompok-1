<?php
// Halaman manajemen kategori produk
?>

<section class="category-page">

    <div class="category-heading">
        <div>
            <h2>Kategori Produk</h2>
            <p>Kelola kategori produk toko hewan.</p>
        </div>

        <button type="button" id="btnCategoryAdd">
            + Tambah Kategori
        </button>
    </div>

    <div id="categoryMessage" class="category-message"></div>

    <div class="category-toolbar">
        <button type="button" id="btnCategoryEdit">
            Edit
        </button>

        <button type="button" id="btnCategoryDelete">
            Hapus
        </button>

        <button type="button" id="btnCategoryRefresh">
            Refresh
        </button>
    </div>

    <table id="categoryGrid"></table>

</section>

<!-- Dialog Form Kategori -->
<div id="categoryDialog">

    <form id="categoryForm">

        <div class="category-form-group">
            <label for="categoryName">Nama Kategori</label>

            <input
                type="text"
                id="categoryName"
                name="category_name"
                maxlength="100"
                placeholder="Contoh: Makanan Kucing"
                required>
        </div>

        <div class="category-form-group">
            <label for="categoryDescription">Deskripsi</label>

            <textarea
                id="categoryDescription"
                name="description"
                maxlength="2000"
                rows="4"
                placeholder="Deskripsi kategori..."></textarea>
        </div>

    </form>

</div>

<style>
    .category-page {
        background: white;
        padding: 24px;
        border-radius: 16px;
    }

    .category-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .category-heading h2 {
        margin: 0 0 6px;
    }

    .category-heading p {
        color: #64748b;
        margin: 0;
    }

    .category-page button {
        padding: 10px 16px;
        border: 1px solid #d8e4dd;
        border-radius: 8px;
        background: white;
        color: #205b49;
        cursor: pointer;
    }

    .category-page button:hover {
        background: #e6f2ec;
    }

    #btnCategoryAdd {
        background: #205b49;
        color: white;
    }

    .category-toolbar {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 15px;
    }

    .category-message {
        margin-bottom: 12px;
        color: #205b49;
        font-size: 14px;
    }

    .category-form-group {
        margin-bottom: 18px;
    }

    .category-form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
    }

    .category-form-group input,
    .category-form-group textarea {
        width: 100%;
        box-sizing: border-box;
        padding: 11px;
        border: 1px solid #d5ddd8;
        border-radius: 7px;
        font: inherit;
    }

    .category-form-group textarea {
        resize: vertical;
    }

    @media (max-width: 600px) {
        .category-page {
            padding: 15px;
        }

        .category-heading {
            align-items: flex-start;
        }

        #btnCategoryAdd {
            width: 100%;
        }
    }
</style>

<script>
    $(function() {

        let editingCategoryId = null;

        const api = 'api/categories/';

        // Inisialisasi tabel
        $('#categoryGrid').datagrid({
            width: '100%',
            height: 400,
            fitColumns: true,
            striped: true,
            singleSelect: true,
            rownumbers: true,
            nowrap: false,

            columns: [
                [{
                        field: 'category_id',
                        title: 'ID',
                        width: 50,
                        align: 'center'
                    },
                    {
                        field: 'category_name',
                        title: 'Nama Kategori',
                        width: 180
                    },
                    {
                        field: 'description',
                        title: 'Deskripsi',
                        width: 250
                    }
                ]
            ]
        });

        // Inisialisasi dialog
        $('#categoryDialog').dialog({
            title: 'Tambah Kategori',
            width: Math.min($(window).width() - 32, 480),
            height: 'auto',
            closed: true,
            modal: true,
            resizable: false,

            buttons: [{
                    text: 'Simpan',
                    iconCls: 'icon-save',
                    handler: saveCategory
                },
                {
                    text: 'Batal',
                    handler: function() {
                        $('#categoryDialog').dialog('close');
                    }
                }
            ]
        });

        // READ: Memuat kategori
        function loadCategories() {

            $('#categoryMessage').text('Memuat kategori...');

            $.getJSON(api + 'index.php')

                .done(function(response) {

                    if (!response.success) {
                        $('#categoryMessage').text(response.message);
                        return;
                    }

                    $('#categoryGrid').datagrid(
                        'loadData',
                        response.data || []
                    );

                    $('#categoryMessage').text(
                        'Data kategori berhasil dimuat.'
                    );

                })

                .fail(function() {
                    $('#categoryMessage').text(
                        'Gagal mengambil data kategori.'
                    );
                });
        }

        // CREATE: Membuka form tambah
        $('#btnCategoryAdd').on('click', function() {

            editingCategoryId = null;

            $('#categoryForm')[0].reset();

            $('#categoryDialog').dialog(
                'setTitle',
                'Tambah Kategori'
            );

            $('#categoryDialog').dialog('open');
        });

        // UPDATE: Membuka form edit
        $('#btnCategoryEdit').on('click', function() {

            const row = $('#categoryGrid').datagrid('getSelected');

            if (!row) {
                alert('Pilih kategori yang ingin diedit.');
                return;
            }

            editingCategoryId = row.category_id;

            $('#categoryName').val(row.category_name);
            $('#categoryDescription').val(row.description || '');

            $('#categoryDialog').dialog(
                'setTitle',
                'Edit Kategori'
            );

            $('#categoryDialog').dialog('open');
        });

        // CREATE dan UPDATE: Menyimpan data
        function saveCategory() {

            const name = $('#categoryName').val().trim();
            const description = $('#categoryDescription').val().trim();

            if (!name) {
                alert('Nama kategori wajib diisi.');
                return;
            }

            const data = {
                category_name: name,
                description: description
            };

            const isEdit = editingCategoryId !== null;

            if (isEdit) {
                data.category_id = editingCategoryId;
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

                    $('#categoryDialog').dialog('close');

                    alert(response.message);

                    loadCategories();
                },

                error: function(xhr) {

                    const response = xhr.responseJSON;

                    alert(
                        response?.message ||
                        'Terjadi kesalahan saat menyimpan kategori.'
                    );
                }
            });
        }

        // DELETE: Menghapus kategori
        $('#btnCategoryDelete').on('click', function() {

            const row = $('#categoryGrid').datagrid('getSelected');

            if (!row) {
                alert('Pilih kategori yang ingin dihapus.');
                return;
            }

            const confirmation = confirm(
                'Yakin ingin menghapus kategori ' +
                row.category_name + '?'
            );

            if (!confirmation) {
                return;
            }

            $.ajax({

                url: api + 'delete.php',
                type: 'POST',

                data: {
                    category_id: row.category_id
                },

                dataType: 'json',

                success: function(response) {

                    alert(response.message);

                    if (response.success) {
                        loadCategories();
                    }
                },

                error: function(xhr) {

                    const response = xhr.responseJSON;

                    alert(
                        response?.message ||
                        'Gagal menghapus kategori.'
                    );
                }
            });
        });

        // Refresh
        $('#btnCategoryRefresh').on('click', loadCategories);

        // Memuat data saat halaman dibuka
        loadCategories();

    });
</script>