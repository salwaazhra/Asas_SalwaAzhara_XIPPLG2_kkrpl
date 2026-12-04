
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Jurusan PPLG</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #111113;
            color: white;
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

        /* Header */
        .header {
            background-color: #1b1b22;
            padding: 22px 24px;
            border-radius: 0 0 20px 20px;
        }

        .header h3 {
            font-size: 16px;
        }

        /* Konten */
        .content {
            padding: 20px 18px;
        }

        /* Judul profil */
        .profile-header {
            border: 2px solid #292932;
            background-color: #19191f;
            padding: 20px;
            text-align: center;
            margin-bottom: 15px;
        }

        .logo {
            width: 85px;
            height: 85px;
            border-radius: 50%;
            background-color: #25234b;
            border: 2px solid #7168d8;
            margin: 0 auto 15px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 24px;
            font-weight: bold;
            color: #aaa3ff;
        }

        .profile-header h2 {
            font-size: 20px;
            margin-bottom: 8px;
        }

        .profile-header p {
            font-size: 12px;
            color: #a0a0ad;
        }

        /* Kotak informasi */
        .profile-card {
            background-color: #19191f;
            border: 2px solid #292932;
            padding: 18px;
            margin-bottom: 12px;
        }

        .profile-card h3 {
            font-size: 15px;
            margin-bottom: 13px;
            color: #aaa3ff;
        }

        .profile-card p {
            font-size: 12px;
            line-height: 1.8;
            color: #b8b8c5;
            text-align: justify;
        }

        /* Daftar visi misi */
        .profile-card ul {
            padding-left: 20px;
            color: #b8b8c5;
        }

        .profile-card li {
            font-size: 12px;
            line-height: 1.8;
            margin-bottom: 7px;
        }

        /* Informasi jurusan */
        .info-item {
            padding: 10px 0;
            border-bottom: 1px solid #30303a;
            font-size: 12px;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-item strong {
            color: white;
        }

        .info-item span {
            color: #a0a0ad;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 20px;
            color: #777783;
            font-size: 11px;
        }

        /* Responsif */
        @media screen and (max-width: 480px) {
            .container {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <!-- Header -->
        <div class="header">
            <h3>4. Profil Jurusan</h3>
        </div>

        <div class="content">

            <!-- Identitas Jurusan -->
            <div class="profile-header">

                <div class="logo">
                    PPLG
                </div>

                <h2>Jurusan PPLG</h2>

                <p>
                    Pengembangan Perangkat Lunak dan Gim
                </p>

            </div>

            <!-- Tentang Jurusan -->
            <div class="profile-card">

                <h3>Tentang Kami</h3>

                <p>
                    Jurusan PPLG (Pengembangan Perangkat Lunak dan Gim)
                    merupakan salah satu kompetensi keahlian yang berfokus
                    pada pengembangan teknologi informasi, pemrograman,
                    pembuatan aplikasi, desain antarmuka, serta pengembangan
                    gim.
                </p>

                <p>
                    Jurusan PPLG berkomitmen mencetak lulusan yang kompeten,
                    kreatif, inovatif, dan siap menghadapi perkembangan
                    teknologi di dunia industri.
                </p>

            </div>

            <!-- Visi -->
            <div class="profile-card">

                <h3>Visi</h3>

                <p>
                    Menjadi jurusan yang unggul dalam menghasilkan lulusan
                    yang kompeten, kreatif, inovatif, dan berdaya saing
                    dalam bidang teknologi informasi.
                </p>

            </div>

            <!-- Misi -->
            <div class="profile-card">

                <h3>Misi</h3>

                <ul>
                    <li>
                        Meningkatkan kemampuan siswa dalam bidang pemrograman.
                    </li>

                    <li>
                        Mengembangkan kreativitas dan inovasi siswa.
                    </li>

                    <li>
                        Membekali siswa dengan keterampilan teknologi terbaru.
                    </li>

                    <li>
                        Mempersiapkan siswa agar siap menghadapi dunia kerja.
                    </li>

                    <li>
                        Membangun karakter disiplin dan tanggung jawab.
                    </li>
                </ul>

            </div>

            <!-- Informasi Jurusan -->
            <div class="profile-card">

                <h3>Informasi Jurusan</h3>

                <div class="info-item">
                    <strong>Nama Jurusan:</strong>
                    <span>PPLG</span>
                </div>

                <div class="info-item">
                    <strong>Kepanjangan:</strong>
                    <span>Pengembangan Perangkat Lunak dan Gim</span>
                </div>

                <div class="info-item">
                    <strong>Sekolah:</strong>
                    <span>SMKN 4 Tasikmalaya</span>
                </div>

                <div class="info-item">
                    <strong>Bidang:</strong>
                    <span>Teknologi Informasi</span>
                </div>

            </div>

        </div>

        <!-- Footer -->
        <div class="footer">
        
        </div>

    </div>

</body>
</html>
<?php /**PATH C:\laragon\www\laravel_Asas_salwa_XIPPLG2_kkrpl\resources\views/profil.blade.php ENDPATH**/ ?>