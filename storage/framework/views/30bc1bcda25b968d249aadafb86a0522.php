
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard db_jurusan</title>

    <style>
        /* RESET */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #101014;
            color: white;
            padding: 20px;
        }

        /* CONTAINER */
        .container {
            width: 100%;
            max-width: 390px;
            min-height: 840px;
            margin: auto;
            padding: 18px;
            background-color: #19191f;
            border: 2px solid #35353d;
        }

        /* HEADER */
        .header {
            background-color: #242329;
            padding: 22px 20px;
            border-radius: 22px;
            margin-bottom: 20px;
        }

        .header h2 {
            font-size: 16px;
        }

        /* DATABASE */
        .database {
            background-color: #19191f;
            border: 2px solid #303039;
            padding: 16px 18px;
            margin-bottom: 14px;
        }

        .database h3 {
            font-size: 16px;
            margin-bottom: 10px;
        }

        .database p {
            font-size: 11px;
            color: #9ca3af;
            margin-bottom: 9px;
        }

        .status {
            display: inline-block;
            background-color: #075b49;
            color: #67e5c0;
            padding: 5px 11px;
            border-radius: 5px;
            font-size: 10px;
        }

        /* TOTAL DATA */
        .total-container {
            display: flex;
            gap: 12px;
            margin-bottom: 18px;
        }

        .total-card {
            flex: 1;
            min-width: 0;
            background-color: #19191f;
            border: 2px solid #303039;
            padding: 16px;
        }

        .total-card p {
            color: #89909f;
            font-size: 10px;
            margin-bottom: 8px;
        }

        .total-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .total-content h2 {
            font-size: 22px;
        }

        .mapel {
            color: #8585ff;
            font-size: 11px;
            font-weight: bold;
        }

        .guru {
            color: #42d6ad;
            font-size: 11px;
            font-weight: bold;
        }

        /* ERD */
        .erd {
            background-color: #19191f;
            border: 2px solid #303039;
            padding: 16px 18px;
            margin-bottom: 14px;
        }

        .erd h3 {
            font-size: 16px;
            margin-bottom: 12px;
        }

        .erd-box {
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 10px;
            background-color: #121b31;
            font-size: 11px;
        }

        .erd-box h4 {
            margin-bottom: 7px;
            font-size: 12px;
        }

        .erd-box p {
            color: #9ca3af;
            line-height: 18px;
        }

        .mapel-box {
            border: 1px solid #5555c9;
        }

        .mapel-box h4 {
            color: #8888ff;
        }

        .guru-box {
            border: 1px solid #079d80;
            margin-bottom: 0;
        }

        .guru-box h4 {
            color: #35d5ae;
        }

        /* DAFTAR GURU */
        .daftar-guru {
            background-color: #19191f;
            border: 2px solid #303039;
            padding: 16px 18px;
            min-height: 282px;
        }

        .daftar-guru h3 {
            font-size: 16px;
            margin-bottom: 12px;
        }

        .guru-list p {
            color: #a5a5b0;
            font-size: 11px;
            margin-bottom: 13px;
            line-height: 16px;
        }

        /* RESPONSIVE */
        @media screen and (max-width: 420px) {
            body {
                padding: 0;
            }

            .container {
                width: 100%;
                max-width: 390px;
                margin: auto;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <!-- HEADER -->
        <header class="header">
            <h2>1. Dashboard & Relasi</h2>
        </header>

        <!-- INFORMASI DATABASE -->
        <section class="database">
            <h3>Sistem Informasi db_jurusan</h3>
            <p>Kompetensi Keahlian PPLG - SMKN 4 Tasikmalaya</p>
            <span class="status">Connected (1:N)</span>
        </section>

        <!-- TOTAL DATA -->
        <section class="total-container">

            <div class="total-card">
                <p>TOTAL MAPEL</p>
                <div class="total-content">
                    <h2>5</h2>
                    <span class="mapel">tbl_mapel</span>
                </div>
            </div>

            <div class="total-card">
                <p>TOTAL GURU</p>
                <div class="total-content">
                    <h2>5</h2>
                    <span class="guru">tbl_guru</span>
                </div>
            </div>

        </section>

        <!-- SKEMA ERD -->
        <section class="erd">

            <h3>Skema ERD Basis Data</h3>

            <div class="erd-box mapel-box">
                <h4>tbl_mapel (Induk / Master)</h4>
                <p>• id_mapel (INT, PK)</p>
                <p>• nama_mapel, deskripsi</p>
            </div>

            <div class="erd-box guru-box">
                <h4>tbl_guru (Anak / Relasi 1:N)</h4>
                <p>• id_guru (INT, PK) | nip</p>
                <p>• id_mapel (INT, FK) | nama_guru</p>
            </div>

        </section>

        <!-- DAFTAR GURU -->
        <section class="daftar-guru">

            <h3>Daftar Guru Keahlian PPLG</h3>

            <div class="guru-list">
                <p>Lisye Diana Inggriani • PBO</p>
                <p>Andi Moh Permadi • Basis Data</p>
                <p>Bintang Anugrah Widhi • UI/UX & Figma</p>
                <p>Imas Sumuriah • Pemrograman Web</p>
                <p>Deni Maulana, S.T. • Komputer & Jaringan</p>
            </div>

        </section>

    </div>

</body>
</html>
<?php /**PATH C:\laragon\www\laravel_Asas_salwa_XIPPLG2_kkrpl\resources\views/dashboard.blade.php ENDPATH**/ ?>