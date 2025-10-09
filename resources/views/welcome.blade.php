<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perkenalan Diri</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 600px;
            width: 100%;
            padding: 40px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #667eea;
        }

        h1 {
            color: #667eea;
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #666;
            font-size: 1.1em;
            font-style: italic;
        }

        .section {
            margin: 25px 0;
        }

        .section-title {
            color: #764ba2;
            font-size: 1.5em;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }

        .section-title::before {
            content: "▸";
            margin-right: 10px;
            color: #667eea;
        }

        .content {
            color: #333;
            line-height: 1.8;
            font-size: 1.05em;
        }

        .info-list {
            list-style: none;
        }

        .info-list li {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .info-list li:last-child {
            border-bottom: none;
        }

        .label {
            font-weight: bold;
            color: #667eea;
            display: inline-block;
            min-width: 120px;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #eee;
            color: #999;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Halo! 👋</h1>
            <p class="subtitle">Perkenalkan, saya...</p>
        </div>

        <div class="section">
            <h2 class="section-title">Tentang Saya</h2>
            <div class="content">
                <p>Nama saya Gazlan. Saya adalah seorang pelajar yang passionate dalam bidang teknologi. Saya senang belajar hal-hal baru dan terus berkembang dalam perjalanan saya.</p>
            </div>
        </div>

        <div class="section">
            <h2 class="section-title">Informasi Personal</h2>
            <ul class="info-list">
                <li><span class="label">Nama Lengkap:</span> Gazlan Hazieq El Akbar</li>
                <li><span class="label">Asal:</span> Miami, United States of America</li>
                <li><span class="label">Pendidikan:</span> Kelas XI SMK</li>
                <li><span class="label">Email:</span> gazlanhazieqelakbar@gmail.com</li>
            </ul>
        </div>

        <div class="section">
            <h2 class="section-title">Keahlian</h2>
            <div class="content">
                <p>Saya memiliki keahlian dalam berbagai bidang seperti Menggambar, Berbicara dengan berbagai bahasa, dan Keahlian dalam komputer. Saya juga terus mengembangkan kemampuan saya melalui berbagai proyek dan pengalaman.</p>
            </div>
        </div>

        <div class="section">
            <h2 class="section-title">Hobi & Minat</h2>
            <div class="content">
                <p>Di waktu luang, saya senang Bermain game, Mendengarkan musik, dan Menggambar. Aktivitas ini membantu saya untuk tetap kreatif dan seimbang dalam kehidupan sehari-hari.</p>
            </div>
        </div>

        <div class="footer">
            <p>Terima kasih telah mengunjungi halaman perkenalan saya! 😊</p>
        </div>
    </div>
</body>
</html>