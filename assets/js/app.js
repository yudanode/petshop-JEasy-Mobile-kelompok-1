$(function () {
    if (!$('#dashboard').length) return;

    const integer = new Intl.NumberFormat('id-ID');
    const rupiah = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    });
    let busy = false;
    let hasLoaded = false;

    function escapeHTML(value) {
        return String(value == null ? '' : value).replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    function showConnectionError(message, error) {
        $('#sync-status').text(message).addClass('offline');
        if (!hasLoaded) {
            $('#dashboard-stock-container, #dashboard-recent-container')
                .prop('hidden', true);
            $('#dashboard-stock-empty, #dashboard-recent-empty')
                .text('Data Dashboard belum dapat dimuat. Periksa koneksi server.')
                .prop('hidden', false);
        }
        if (error) console.error(error);
    }

    if (!$.fn.datalist) {
        showConnectionError('Komponen daftar JEasyUI tidak tersedia.');
        return;
    }

    try {
        $('#recent-products').datalist({
            width: '100%',
            height: 'auto',
            border: false,
            lines: true,
            singleSelect: true,
            valueField: 'product_name',
            textField: 'product_name',
            textFormatter: function (value, row) {
                return '<article class="dashboard-list-item">' +
                    '<strong>' + escapeHTML(row.product_name) + '</strong>' +
                    '<span>Stok: ' + integer.format(Number(row.stock) || 0) +
                    ' · Harga jual: ' + rupiah.format(Number(row.selling_price) || 0) +
                    '</span></article>';
            }
        });

        $('#dashboard-stock-list').datalist({
            width: '100%',
            height: 'auto',
            border: false,
            lines: true,
            singleSelect: true,
            valueField: 'product_id',
            textField: 'product_name',
            textFormatter: function (value, row) {
                const empty = Number(row.stock) === 0;
                const status = empty ? 'Stok habis' : 'Stok menipis';
                return '<article class="dashboard-list-item">' +
                    '<strong>' + escapeHTML(row.product_name) + '</strong>' +
                    '<span>Stok: ' + integer.format(Number(row.stock) || 0) +
                    ' · Batas minimum: ' +
                    integer.format(Number(row.minimum_stock) || 0) +
                    '</span><span class="stock-status' +
                    (empty ? ' stock-empty' : '') + '">' + status +
                    '</span></article>';
            }
        });

        $('#dashboard-stock-container, #dashboard-recent-container')
            .prop('hidden', true);
    } catch (error) {
        showConnectionError('Komponen daftar Dashboard gagal dimuat.', error);
        return;
    }

    function loadDashboard() {
        if (busy) return;
        busy = true;

        if (!hasLoaded) {
            $('#sync-status').text('Memuat ringkasan toko...');
        }

        $.ajax({
            url: 'api/dashboard.php',
            method: 'GET',
            dataType: 'json',
            cache: false,
            timeout: 5000
        })
            .done(function (response) {
                if (!response.success || !response.data) {
                    showConnectionError(
                        response.message || 'Data Dashboard belum berhasil dimuat.'
                    );
                    return;
                }

                const data = response.data;
                $('#total-produk').text(integer.format(Number(data.total_produk) || 0));
                $('#total-stok').text(integer.format(Number(data.total_stok) || 0));
                $('#total-pelanggan').text(integer.format(Number(data.total_pelanggan) || 0));
                $('#total-penjualan').text(integer.format(Number(data.total_penjualan) || 0));
                $('#total-stok-menipis').text(integer.format(Number(data.total_stok_menipis) || 0));
                $('#total-stok-habis').text(integer.format(Number(data.total_stok_habis) || 0));

                const recent = Array.isArray(data.produk_terbaru)
                    ? data.produk_terbaru
                    : [];
                const alerts = Array.isArray(data.produk_stok_kritis)
                    ? data.produk_stok_kritis
                    : [];

                $('#recent-products').datalist('loadData', {
                    total: recent.length,
                    rows: recent
                });
                $('#dashboard-stock-list').datalist('loadData', {
                    total: alerts.length,
                    rows: alerts
                });
                $('#dashboard-stock-empty').prop('hidden', alerts.length > 0);
                $('#dashboard-recent-empty').prop('hidden', recent.length > 0);
                $('#dashboard-stock-container').prop('hidden', alerts.length === 0);
                $('#dashboard-recent-container').prop('hidden', recent.length === 0);
                if (alerts.length > 0) {
                    $('#dashboard-stock-list').datalist('resize');
                }
                if (recent.length > 0) {
                    $('#recent-products').datalist('resize');
                }
                $('#dashboard-stock-empty').text(
                    'Tidak ada produk dengan stok menipis atau habis.'
                );
                $('#dashboard-recent-empty').text('Belum ada produk.');

                hasLoaded = true;
                $('#sync-status')
                    .removeClass('offline')
                    .text(
                        'Terhubung · terakhir diperbarui ' +
                        new Date().toLocaleTimeString('id-ID') +
                        ' · diperbarui otomatis setiap 3 detik'
                    );
            })
            .fail(function (xhr, status, error) {
                showConnectionError(
                    'Koneksi gagal. Menampilkan data terakhir jika tersedia; mencoba kembali otomatis.',
                    error || status
                );
            })
            .always(function () {
                busy = false;
            });
    }

    $('#refresh-dashboard').on('click', function (event) {
        event.preventDefault();
        loadDashboard();
    });

    loadDashboard();
    window.setInterval(loadDashboard, 3000);
});
