<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Framework Web</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="container">
        <h1>Framework Web</h1>
        <p>Framework web adalah kerangka kerja yang membantu developer membangun website atau aplikasi web dengan lebih cepat, terstruktur, dan mudah dipelihara. Ibaratnya seperti pondasi dan peralatan siap pakai, sehingga tidak perlu membuat semuanya dari nol.</p>
        
        <h2>Manfaat Framework Web</h2>
        <ul>
            <li><strong>Mempercepat pengembangan</strong> -- sudah ada fitur dasar seperti routing, autentikasi, dan koneksi database.</li>
            <li><strong>Kode lebih terstruktur</strong> -- mudah dibaca, dipahami, dan dipelihara.</li>
            <li><strong>Keamanan lebih baik</strong> -- banyak framework melindungi dari SQL Injection, XSS, CSRF, dll.</li>
            <li><strong>Mendukung kerja tim</strong> -- standar penulisan kode jelas sehingga memudahkan kolaborasi.</li>
        </ul>
        
        <h2>Contoh Framework Web Populer</h2>
        <ul>
            <li>Laravel (PHP)</li>
            <li>Django (Python)</li>
            <li>Express.js (Node.js)</li>
            <li>Spring Boot (Java)</li>
            <li>React.js (JavaScript - Frontend)</li>
        </ul>
        <a href="{{ url('/laravel') }}">Halaman Laravel</a>
    </div>
    
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>