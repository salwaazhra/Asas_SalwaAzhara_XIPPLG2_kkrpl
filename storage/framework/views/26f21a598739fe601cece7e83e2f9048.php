
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru</title>

    <style>
        /* Mengatur seluruh halaman */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #111113;
            font-family: Arial, sans-serif;
            color: #ffffff;
        }

        /* Container utama */
        .container {
            width: 100%;
            max-width: 450px;
            min-height: 100vh;
            margin: auto;
            border: 3px solid #292932;
            background-color: #111113;
        }

        /* Judul bagian */
        .section-title {
            background-color: #1b1b22;
            padding: 22px 24px;
            border-radius: 0 0 20px 20px;
        }

        .section-title h3 {
            font-size: 16px;
            font-weight: bold;
            color: #ffffff;
        }

        /* Area isi */
        .content {
            padding: 20px 18px;
        }

        /* Header manajemen guru */
        .header-card {
            border: 2px solid #292932;
            background-color: #19191f;
            padding: 18px;
            margin-bottom: 14px;
        }

        .header-card h3 {
            font-size: 16px;
            color: #ffffff;
        }

        /* Kotak data guru */
        .guru-card {
            background-color: #19191f;
            border: 2px solid #292932;
            padding: 17px 19px;
            margin-bottom: 9px;
            min-height: 102px;
        }

        /* Nama guru */
        .guru-card h4 {
            font-size: 13px;
            font-weight: bold;
            color: #ffffff;
            margin-bottom: 9px;
        }

        /* NIP guru */
        .guru-card p {
            font-size: 11px;
            color: #9999a8;
            margin-bottom: 12px;
        }

        /* Label mata pelajaran */
        .mapel {
            display: inline-block;
            background-color: #211b58;
            color: #a6a0ff;
            padding: 4px 9px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
        }

        /* Tampilan responsif */
        @media screen and (max-width: 480px) {
            .container {
                width: 100%;
                border-width: 3px;
            }

            .content {
                padding: 18px;
            }

            .guru-card {
                padding: 16px 18px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <!-- Judul bagian -->
        <div class="section-title">
            <h3>3. Data Guru (tbl_guru)</h3>
        </div>

        <div class="content">

            <!-- Header -->
            <div class="header-card">
                <h3>Manajemen Guru Keahlian</h3>
            </div>

            <!-- Guru 1 -->
            <div class="guru-card">
                <h4>Lisye Diana Inggriani</h4>
                <p>NIP: 198001012005011001</p>
                <span class="mapel">Mapel: PBO (ID: 1)</span>
            </div>

            <!-- Guru 2 -->
            <div class="guru-card">
                <h4>Andi Moh Permadi</h4>
                <p>NIP: 198105022006041002</p>
                <span class="mapel">Mapel: Basis Data (ID: 2)</span>
            </div>

            <!-- Guru 3 -->
            <div class="guru-card">
                <h4>Bintang Anugrah Widhi</h4>
                <p>NIP: 198503122008012003</p>
                <span class="mapel">Mapel: UI/UX & Figma (ID: 3)</span>
            </div>

            <!-- Guru 4 -->
            <div class="guru-card">
                <h4>Imas Summuriah</h4>
                <p>NIP: 198704222010012004</p>
                <span class="mapel">Mapel: Pemrograman Web (ID: 4)</span>
            </div>

            <!-- Guru 5 -->
            <div class="guru-card">
                <h4>Deni Maulana, S.T.</h4>
                <p>NIP: 198805152011011005</p>
                <span class="mapel">Mapel: Komputer & Jaringan (ID: 5)</span>
            </div>

        </div>
    </div>

</body>
</html>
<?php /**PATH C:\laragon\www\laravel_Asas_salwa_XIPPLG2_kkrpl\resources\views/guru.blade.php ENDPATH**/ ?>