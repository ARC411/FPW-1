<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apa Itu Laravel?</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="container">
        <img src="{{ asset('images/Laravel.png') }}" alt="Laravel Logo">
        <h1>Apa Itu Laravel?</h1>
        <p>Laravel adalah framework aplikasi web berbasis PHP yang dirancang untuk mempermudah developer membangun aplikasi modern.</p>
        
        <h2>Fitur Utama Laravel</h2>
        <ul>
            <li><strong>MVC (Model-View-Controller)</strong> -- membuat kode lebih rapi dan terstruktur.</li>
            <li><strong>Sintaks elegan & ekspresif</strong> -- mudah dibaca dan dipelihara.</li>
            <li><strong>Routing sederhana</strong> -- memetakan URL ke fungsi/aksi dengan mudah.</li>
            <li><strong>ORM Eloquent</strong> -- interaksi dengan database tanpa query SQL mentah.</li>
            <li><strong>Fitur bawaan lengkap</strong> -- autentikasi, session, middleware, Blade template, API, queue, dan testing.</li>
            <li><strong>Ekosistem luas</strong> -- banyak package tersedia untuk berbagai kebutuhan.</li>
            <li><strong>Komunitas besar</strong> -- dokumentasi dan dukungan komunitas melimpah.</li>
        </ul>
        <p>Singkatnya, Laravel adalah alat bantu yang mempercepat dan mempermudah pembuatan aplikasi web dengan PHP, sehingga hasilnya lebih rapi, aman, dan modern.</p>
        <a href="{{ url('/') }}">Halaman Home</a>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>