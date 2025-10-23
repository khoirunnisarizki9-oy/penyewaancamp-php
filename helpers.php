<?php
function data_file($name){ return __DIR__ . '/' . $name; }

function get_items(){
    $items = [
        ['id'=>1,'name'=>'1 Set Alat Masak','price'=>25000,'image'=>'1 set alat masak.jpg','desc'=>'Set lengkap alat masak untuk camping.'],
        ['id'=>2,'name'=>'1 Set Paket 4 Orang','price'=>120000,'image'=>'1 set paket 4 orang.jpg','desc'=>'Paket lengkap untuk 4 orang.'],
        ['id'=>3,'name'=>'1 Set Paket 6 Orang','price'=>160000,'image'=>'1 set paket 6 orang.jpg','desc'=>'Paket lengkap untuk 6 orang.'],
        ['id'=>4,'name'=>'1 Set Paket 2 Orang','price'=>90000,'image'=>'1set paket 2 orang.jpg','desc'=>'Paket lengkap untuk 2 orang.'],
        ['id'=>5,'name'=>'Carrier 45','price'=>30000,'image'=>'carrier 45.webp','desc'=>'Carrier 45 liter untuk trekking.'],
        ['id'=>6,'name'=>'Carrier 60','price'=>40000,'image'=>'carrier 60.webp','desc'=>'Carrier 60 liter untuk perjalanan panjang.'],
        ['id'=>7,'name'=>'Kompor Portable + Gas','price'=>35000,'image'=>'kompor portable + gas camping.jpg','desc'=>'Kompor portable dengan gas camping.'],
        ['id'=>8,'name'=>'Kompor Portable','price'=>25000,'image'=>'kompor portable.jpg','desc'=>'Kompor portable untuk memasak.'],
        ['id'=>9,'name'=>'Kursi Lipat','price'=>15000,'image'=>'kursi lipat.jpg','desc'=>'Kursi lipat portable.'],
        ['id'=>10,'name'=>'Lampu Kepala Camping','price'=>10000,'image'=>'lampu kepala camping.jpg','desc'=>'Lampu kepala untuk camping malam.'],
        ['id'=>11,'name'=>'Lampu Tenda','price'=>10000,'image'=>'lampu tenda.jpg','desc'=>'Lampu untuk penerangan tenda.'],
        ['id'=>12,'name'=>'Matras','price'=>15000,'image'=>'matras.jpg','desc'=>'Matras lipat untuk alas tidur.'],
        ['id'=>13,'name'=>'Meja Lipat','price'=>20000,'image'=>'meja lipat.jpg','desc'=>'Meja lipat portable.'],
        ['id'=>14,'name'=>'Paket Alat Masak','price'=>50000,'image'=>'paket alat masak.jpg','desc'=>'Paket lengkap alat masak.'],
        ['id'=>15,'name'=>'Paket Meja + 2 Kursi','price'=>40000,'image'=>'paket meja 1 kursi 2.jpg','desc'=>'Paket meja dengan 2 kursi.'],
        ['id'=>16,'name'=>'Paket Meja + 4 Kursi','price'=>60000,'image'=>'paket meja 1 kursi 4.jpeg','desc'=>'Paket meja dengan 4 kursi.'],
        ['id'=>17,'name'=>'Paket Meja + 6 Kursi','price'=>80000,'image'=>'paket meja 1 kursi 6.jpg','desc'=>'Paket meja dengan 6 kursi.'],
        ['id'=>18,'name'=>'Sepatu Pria','price'=>25000,'image'=>'sepatu pria.jpg','desc'=>'Sepatu hiking untuk pria.'],
        ['id'=>19,'name'=>'Sepatu Wanita','price'=>25000,'image'=>'sepatu wanita.jpg','desc'=>'Sepatu hiking untuk wanita.'],
        ['id'=>20,'name'=>'Sleeping Bag','price'=>20000,'image'=>'sliping bag.jpg','desc'=>'Sleeping bag hangat.'],
        ['id'=>21,'name'=>'Tas Camping U35','price'=>35000,'image'=>'tas camping u35.jpg','desc'=>'Tas camping ukuran 35 liter.'],
        ['id'=>22,'name'=>'Tenda 4 Orang','price'=>100000,'image'=>'tenda 4 orang.webp','desc'=>'Tenda untuk 4 orang.'],
        ['id'=>23,'name'=>'Tenda 6 Orang','price'=>150000,'image'=>'tenda 6 orang.jpg','desc'=>'Tenda untuk 6 orang.'],
        ['id'=>24,'name'=>'Tenda 2 Orang','price'=>70000,'image'=>'tenda 2 orang.jpg','desc'=>'Tenda untuk 2 orang.'],
        ['id'=>25,'name'=>'Tongkat Camping','price'=>10000,'image'=>'tongkat camping.jpg','desc'=>'Tongkat untuk trekking.']
    ];
    return $items;
}

function read_users(){
    $f = data_file('users.json');
    if(!file_exists($f)) return [];
    $json = file_get_contents($f);
    $arr = json_decode($json, true);
    return is_array($arr) ? $arr : [];
}

function write_users($arr){
    $f = data_file('users.json');
    file_put_contents($f, json_encode($arr, JSON_PRETTY_PRINT));
}

function read_penyewa(){
    $f = data_file('penyewa.json');
    if(!file_exists($f)) return [];
    $json = file_get_contents($f);
    $arr = json_decode($json, true);
    return is_array($arr) ? $arr : [];
}

function write_penyewa($arr){
    $f = data_file('penyewa.json');
    file_put_contents($f, json_encode($arr, JSON_PRETTY_PRINT));
}