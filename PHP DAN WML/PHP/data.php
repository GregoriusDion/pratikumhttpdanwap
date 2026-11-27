<?php
function e($v) { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

$profile = ['name' => 'Gregorius Dion Putro Herlambang'];

$skills = ['PHP', 'MySQL / SQL', 'HTML · CSS · JS', 'C', 'Java OOP', "Ren'Py", 'ESP32 / IoT', '3D Design'];

$experience = [
    ['title' => 'Web & Full-Stack Developer', 'desc' => "PartKu marketplace, aplikasi manajemen restoran, website belajar pemrograman C", 'tag' => 'Web Engineering'],
    ['title' => 'Creative & Game Builder', 'desc' => "Visual novel Ren'Py, narasi bercabang bertema budaya Jawa", 'tag' => 'Creative Digital'],
    ['title' => 'Peneliti PKM & Panitia Event', 'desc' => 'Hydropoint (PKM 2026) dan perencanaan PENS NextGen Hackathon 2027', 'tag' => 'Research & Event'],
];

$projects = [
    ['name' => 'Hydropoint', 'cover' => 'hydropoint', 'tag' => 'IoT • PKM 2026', 'desc' => 'Sistem pemurnian air hujan pintar bertenaga surya dengan ESP32, filtrasi bertahap, UV, dan monitoring IoT, ditujukan untuk wilayah 3T.'],
    ['name' => 'PartKu', 'cover' => 'partku', 'tag' => 'PHP • MySQL', 'desc' => 'Marketplace suku cadang otomotif multi-role: penjual & pembeli, keranjang, booking, pelacakan status real-time, dan integrasi WhatsApp.'],
    ['name' => 'Struk App', 'cover' => 'struk-app', 'tag' => 'PHP • MySQL', 'desc' => 'Aplikasi manajemen operasional restoran untuk mengelola menu, pesanan, dan transaksi.'],
    ['name' => 'Belajar C Interaktif', 'cover' => 'belajar-c', 'tag' => 'HTML • CSS • JS', 'desc' => 'Website belajar pemrograman C dengan gamifikasi dan tampilan gelap ala VS Code.'],
    ['name' => 'Echoes of Starfall', 'cover' => 'echoes-of-starfall', 'tag' => "Ren'Py • Visual Novel", 'desc' => 'Visual novel lengkap yang dibuat dari nol, dengan seni dan audio prosedural.'],
    ['name' => 'Rebut Payung Aryo Blitar', 'cover' => 'rebut-payung', 'tag' => "Ren'Py • Narasi Budaya", 'desc' => 'Cerita bercabang bertema budaya Jawa, diubah dari flowchart menjadi script Ren\'Py.'],
    ['name' => 'PENS NextGen Hackathon', 'cover' => 'nextgen-hackathon', 'tag' => 'Event • 2027', 'wide' => true, 'desc' => 'Terlibat dalam perencanaan hackathon bertema Digital Innovation for Better Healthcare, termasuk proposal, struktur panitia, anggaran, dan skema sponsor.'],
];
