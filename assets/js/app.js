$(function () {
    if (!$('#dashboard').length) return;
    let busy = false;
    const integer = new Intl.NumberFormat('id-ID');
    const rupiah = new Intl.NumberFormat('id-ID', {style:'currency', currency:'IDR', maximumFractionDigits:0});
    function loadDashboard() {
        if (busy) return;
        busy = true;
        $.ajax({url:'api/dashboard.php', method:'GET', dataType:'json', cache:false, timeout:5000})
            .done(function (response) {
                if (!response.success || !response.data) {
                    $('#sync-status').text('Data belum berhasil dimuat.').addClass('offline');
                    return;
                }
                const d = response.data;
                $('#total-produk').text(integer.format(d.total_produk));
                $('#total-stok').text(integer.format(d.total_stok));
                $('#total-pelanggan').text(integer.format(d.total_pelanggan));
                $('#total-penjualan').text(integer.format(d.total_penjualan));
                const list = $('#recent-products').empty();
                if (!d.produk_terbaru.length) {
                    list.append($('<li>').text('Belum ada produk.'));
                } else {
                    d.produk_terbaru.forEach(function (p) {
                        const row = $('<li>');
                        $('<strong>').text(p.product_name).appendTo(row);
                        $('<span>').text('Stok: ' + integer.format(p.stock) + ' · ' + rupiah.format(p.selling_price)).appendTo(row);
                        list.append(row);
                    });
                }
                $('#sync-status').removeClass('offline').text('Terhubung · terakhir diperbarui ' + new Date().toLocaleTimeString('id-ID') + ' · otomatis 3 detik');
            })
            .fail(function () { $('#sync-status').text('Koneksi gagal. Mencoba kembali otomatis.').addClass('offline'); })
            .always(function () { busy = false; });
    }
    $('#refresh-dashboard').on('click', loadDashboard);
    loadDashboard();
    setInterval(loadDashboard, 3000);
});
