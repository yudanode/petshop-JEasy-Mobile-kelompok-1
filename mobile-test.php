<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Pet Shop - Mobile Test</title>

    <!-- JEasyUI CSS -->
    <link rel="stylesheet" href="assets/jeasyui/themes/default/easyui.css">
    <link rel="stylesheet" href="assets/jeasyui/themes/mobile.css">
    <link rel="stylesheet" href="assets/jeasyui/themes/icon.css">

    <!-- JEasyUI JavaScript -->
    <script src="assets/jeasyui/jquery.min.js"></script>
    <script src="assets/jeasyui/jquery.easyui.min.js"></script>
    <script src="assets/jeasyui/jquery.easyui.mobile.js"></script>

    <style>
        html,
        body {
            margin: 0;
            height: 100%;
            font-family: Arial, sans-serif;
        }

        .test-content {
            padding: 24px;
        }

        .test-status {
            margin-top: 20px;
            padding: 12px;
            background: #e8f2ec;
            border-radius: 8px;
            color: #245c4a;
        }
    </style>
</head>

<body>

    <!-- PANEL UTAMA -->
    <div class="easyui-navpanel" style="padding:0">

        <header>
            <div class="m-toolbar">
                <div class="m-title">Pet Shop</div>

                <div class="m-right">
                    <a href="javascript:void(0)"
                        class="easyui-linkbutton"
                        data-options="plain:true,outline:true"
                        onclick="$.mobile.go('#p2')">
                        Menu Tes
                    </a>
                </div>
            </div>
        </header>

        <div class="test-content">

            <h2>JEasyUI Mobile</h2>

            <p>
                Selamat datang di pengujian antarmuka
                mobile aplikasi Pet Shop.
            </p>

            <a href="javascript:void(0)"
                class="easyui-linkbutton"
                data-options="iconCls:'icon-next'"
                onclick="$.mobile.go('#p2')">
                Buka Panel Kedua
            </a>

            <div id="libraryStatus" class="test-status">
                Memeriksa library...
            </div>

        </div>

        <footer>
            <div class="m-toolbar">
                <div class="m-title">Pet Shop Mobile Interface</div>
            </div>
        </footer>

    </div>

    <!-- PANEL KEDUA -->
    <div id="p2" class="easyui-navpanel" style="padding:0">

        <header>
            <div class="m-toolbar">

                <div class="m-left">
                    <a href="javascript:void(0)"
                        class="easyui-linkbutton m-back"
                        data-options="plain:true,outline:true,back:true">
                        Kembali
                    </a>
                </div>

                <div class="m-title">Panel Kedua</div>

            </div>
        </header>

        <div class="test-content">

            <h2>Panel Kedua Berhasil!</h2>

            <p>
                Navigasi antarhalaman JEasyUI Mobile
                sudah berhasil dijalankan.
            </p>

            <a href="javascript:void(0)"
                class="easyui-linkbutton"
                onclick="$.mobile.back()">
                Kembali ke Dashboard
            </a>

        </div>

        <footer>
            <div class="m-toolbar">
                <div class="m-title">Pet Shop</div>
            </div>
        </footer>

    </div>

    <script>
        $(function() {

            const hasNavPanel =
                typeof $.fn.navpanel === 'function';

            const hasMobileNavigation = !!($.mobile &&
                typeof $.mobile.go === 'function');

            if (hasNavPanel && hasMobileNavigation) {

                $('#libraryStatus').text(
                    'BERHASIL: JEasyUI Mobile aktif. ' +
                    'NavPanel dan navigasi tersedia.'
                );

            } else {

                $('#libraryStatus').text(
                    'Library Mobile belum terdeteksi. ' +
                    'Periksa lokasi file JavaScript.'
                );

            }

        });
    </script>

</body>

</html>