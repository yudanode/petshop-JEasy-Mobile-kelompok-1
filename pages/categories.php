<?php
if (!defined('PETSHOP_PAGE_ROUTER')) {
    http_response_code(404);
    exit;
}
?>
<section id="categoriesModule">

    <style>
        #categoriesModule {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            padding: 12px;
            color: #244b3d;
        }

        #categoriesModule * {
            box-sizing: border-box;
        }

        #categoriesModule .m-toolbar {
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

        #categoriesModule .m-title {
            color: white;
            font-size: 18px;
            font-weight: bold;
        }

        #categoriesModule .category-panel {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            margin-bottom: 12px;
            padding: 12px;
            border-radius: 10px;
            background: white;
        }

        #categoriesModule .category-message {
            min-height: 18px;
            margin: 8px 0 0;
            color: #36765c;
            font-size: 13px;
        }

        #categoriesModule .category-message.error {
            color: #bd3737;
        }

        #categoriesModule .empty-state {
            padding: 20px;
            color: #718078;
            text-align: center;
        }

        #categoriesModule .category-card {
            padding: 12px;
            background: white;
        }

        #categoriesModule .category-card h3 {
            margin: 0;
            color: #244b3d;
            font-size: 15px;
        }

        #categoriesModule .category-description {
            margin: 7px 0 0;
            color: #718078;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        #categoriesModule .category-actions {
            display: flex;
            gap: 8px;
            margin-top: 12px;
        }

        #categoriesModule .category-actions button {
            flex: 1;
            min-height: 40px;
            padding: 9px 12px;
            border: 0;
            border-radius: 7px;
            cursor: pointer;
            font-size: 13px;
        }

        #categoriesModule .btn-edit {
            background: #eaf2ed;
            color: #245c4a;
        }

        #categoriesModule .btn-delete {
            background: #fce9e7;
            color: #a43d35;
        }

        #categoriesModule .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 14px;
        }

        #categoriesModule .form-group label {
            font-size: 13px;
            font-weight: bold;
        }

        #categoriesModule .form-group input,
        #categoriesModule .form-group textarea {
            width: 100%;
        }

        #categoriesModule .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 16px;
        }

        #categoriesModule .form-actions button {
            min-height: 40px;
            padding: 9px 14px;
            border: 0;
            border-radius: 7px;
            cursor: pointer;
        }

        #categoriesModule .save-button {
            background: #245c4a;
            color: white;
        }

        #categoriesModule .cancel-button {
            background: #eaf2ed;
            color: #245c4a;
        }

        #categoriesModule button:disabled {
            cursor: not-allowed;
            opacity: .55;
        }

        @media (max-width: 480px) {
            #categoriesModule {
                padding: 8px;
            }

            #categoriesModule .category-panel {
                padding: 9px;
            }

            #categoriesModule .form-actions button {
                flex: 1;
            }
        }
    </style>

    <header class="m-toolbar">
        <div class="m-title">Manajemen Kategori</div>
        <div class="m-right">
            <a href="javascript:void(0)"
                id="addCategoryBtn"
                class="easyui-linkbutton"
                data-options="iconCls:'icon-add',plain:true">
                Tambah
            </a>
        </div>
    </header>

    <div class="category-panel">
        <a href="javascript:void(0)"
            id="refreshCategories"
            class="easyui-linkbutton"
            data-options="iconCls:'icon-reload'">
            Refresh
        </a>
        <p id="categoryMessage" class="category-message" role="status"></p>
    </div>

    <div class="category-panel">
        <div id="categoryList" style="width:100%;height:480px"></div>
        <div id="emptyCategoriesMessage" class="empty-state" hidden>
            Belum ada kategori.
        </div>
    </div>

    <div id="categoryDialog"
        title="Form Kategori"
        style="display:none;padding:15px">

        <form id="categoryForm" novalidate>
            <input type="hidden" id="categoryId">

            <div class="form-group">
                <label for="categoryName">Nama Kategori *</label>
                <input class="easyui-textbox"
                    type="text"
                    id="categoryName"
                    maxlength="100"
                    required
                    data-options="prompt:'Contoh: Makanan Kucing'"
                    style="width:100%">
            </div>

            <div class="form-group">
                <label for="categoryDescription">Deskripsi</label>
                <textarea class="easyui-textbox"
                    id="categoryDescription"
                    maxlength="2000"
                    rows="4"
                    data-options="multiline:true,height:110"
                    style="width:100%"></textarea>
            </div>

            <p id="categoryFormMessage" class="category-message" role="status"></p>

            <div class="form-actions">
                <button type="button" id="cancelCategory" class="cancel-button">
                    Batal
                </button>
                <button type="submit" id="saveCategory" class="save-button">
                    Simpan Kategori
                </button>
            </div>
        </form>
    </div>

</section>

<script>
    (function() {
        const root = document.getElementById('categoriesModule');

        if (!root || root.dataset.initialized === '1') return;

        root.dataset.initialized = '1';

        const jq = window.jQuery;
        const api = 'api/categories/';
        let categories = [];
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

        function renderCategories() {
            const empty = categories.length === 0;
            $('emptyCategoriesMessage').hidden = !empty;

            jq('#categoryList').datalist('loadData', {
                total: categories.length,
                rows: categories
            });
        }

        async function loadCategories() {
            showMessage('categoryMessage', 'Memuat kategori...');

            try {
                const result = await request(api + 'index.php');
                categories = result.data || [];
                renderCategories();

                showMessage(
                    'categoryMessage',
                    categories.length + ' kategori berhasil dimuat.'
                );
            } catch (error) {
                categories = [];
                renderCategories();
                $('emptyCategoriesMessage').textContent = error.message;
                showMessage('categoryMessage', error.message, true);
                console.error(error);
            }
        }

        function openModal(category = null) {
            editMode = !!category;
            $('categoryForm').reset();
            $('categoryId').value = category?.category_id || '';

            jq('#categoryName').textbox(
                'setValue',
                category?.category_name || ''
            );
            jq('#categoryDescription').textbox(
                'setValue',
                category?.description || ''
            );

            $('saveCategory').textContent =
                editMode ? 'Simpan Perubahan' : 'Simpan Kategori';
            showMessage('categoryFormMessage', '');

            jq('#categoryDialog').dialog(
                'setTitle',
                editMode ? 'Edit Kategori' : 'Tambah Kategori'
            );
            jq('#categoryDialog').dialog('open');
            jq('#categoryDialog').dialog('center');
        }

        function closeModal() {
            jq('#categoryDialog').dialog('close');
        }

        $('categoryForm').addEventListener('submit', async function(event) {
            event.preventDefault();

            if (!jq(this).form('validate')) {
                showMessage('categoryFormMessage', 'Nama kategori wajib diisi.', true);
                return;
            }

            const name = jq('#categoryName').textbox('getValue').trim();
            const description = jq('#categoryDescription').textbox('getValue').trim();

            if (!name) {
                showMessage('categoryFormMessage', 'Nama kategori wajib diisi.', true);
                return;
            }

            const button = $('saveCategory');
            button.disabled = true;
            button.textContent = 'Menyimpan...';

            try {
                const formData = new FormData();
                formData.append('category_name', name);
                formData.append('description', description);

                if (editMode) {
                    formData.append('category_id', $('categoryId').value);
                }

                const endpoint = editMode ? 'update.php' : 'create.php';
                const result = await request(api + endpoint, {
                    method: 'POST',
                    body: formData
                });

                closeModal();
                await loadCategories();
                showMessage('categoryMessage', result.message);
            } catch (error) {
                showMessage('categoryFormMessage', error.message, true);
            } finally {
                button.disabled = false;
                button.textContent =
                    editMode ? 'Simpan Perubahan' : 'Simpan Kategori';
            }
        });

        async function deleteCategory(category, button) {
            const remove = async function() {
                button.disabled = true;

                try {
                    const formData = new FormData();
                    formData.append('category_id', category.category_id);

                    const result = await request(api + 'delete.php', {
                        method: 'POST',
                        body: formData
                    });

                    await loadCategories();
                    showMessage('categoryMessage', result.message);
                } catch (error) {
                    showMessage('categoryMessage', error.message, true);
                    button.disabled = false;
                }
            };

            const confirmDelete = function(confirmed) {
                if (confirmed) remove();
            };

            if (jq.messager) {
                jq.messager.confirm(
                    'Konfirmasi Hapus',
                    'Yakin ingin menghapus kategori ' +
                        escapeHTML(category.category_name) + '?',
                    confirmDelete
                );
            } else if (window.confirm(
                'Yakin ingin menghapus kategori ' +
                    category.category_name + '?'
            )) {
                await remove();
            }
        }

        root.addEventListener('click', function(event) {
            const addButton = event.target.closest('#addCategoryBtn');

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

            const category = categories.find(item =>
                Number(item.category_id) === Number(actionButton.dataset.id)
            );

            if (!category) return;

            if (actionButton.dataset.action === 'edit') {
                openModal(category);
            } else if (actionButton.dataset.action === 'delete') {
                deleteCategory(category, actionButton);
            }
        }, true);

        $('cancelCategory').addEventListener('click', closeModal);
        $('refreshCategories').addEventListener('click', function(event) {
            event.preventDefault();
            loadCategories();
        });

        async function init() {
            try {
                jq.parser.parse(root);

                jq('#categoryList').datalist({
                    width: '100%',
                    height: 480,
                    border: false,
                    lines: true,
                    singleSelect: true,
                    valueField: 'category_id',
                    textField: 'category_name',
                    textFormatter: function(value, row) {
                        return `
                            <article class="category-card">
                                <h3>${escapeHTML(row.category_name)}</h3>
                                <p class="category-description">${
                                    escapeHTML(row.description || 'Tidak ada deskripsi.')
                                }</p>
                                <div class="category-actions">
                                    <button type="button"
                                        class="btn-edit"
                                        data-action="edit"
                                        data-id="${Number(row.category_id)}">
                                        Edit
                                    </button>
                                    <button type="button"
                                        class="btn-delete"
                                        data-action="delete"
                                        data-id="${Number(row.category_id)}">
                                        Hapus
                                    </button>
                                </div>
                            </article>
                        `;
                    }
                });

                jq('#categoryDialog').dialog({
                    title: 'Tambah Kategori',
                    width: Math.min(window.innerWidth - 24, 560),
                    height: Math.min(window.innerHeight - 30, 620),
                    closed: true,
                    modal: true,
                    resizable: false,
                    draggable: false,
                    shadow: true
                });

                await loadCategories();
            } catch (error) {
                showMessage('categoryMessage', error.message, true);
                console.error(error);
            }
        }

        if (jq && jq.fn.datalist && jq.fn.dialog && jq.fn.textbox && jq.fn.form) {
            jq(init);
        } else {
            showMessage(
                'categoryMessage',
                'Komponen JEasyUI belum berhasil dimuat.',
                true
            );
        }
    })();
</script>
