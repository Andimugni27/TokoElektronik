<?php
// 1. UPDATE SIMULASI DATA
// Kita tambahkan key 'gambar' dengan URL placeholder yang relevan
$produk = [
    [
        "nama" => "Asus ROG Zephyrus G14",
        "harga" => 18500000,
        "deskripsi" => "Laptop gaming powerful, ringan, baterai awet untuk kuliah seharian.",
        "gambar" => "https://placehold.co/400x300/2c3e50/ffffff?text=Laptop+Gaming"
    ],
    [
        "nama" => "Logitech MX Master 3S",
        "harga" => 1549000,
        "deskripsi" => "Mouse produktivitas terbaik, scroll cepat, hening, dan ergonomis.",
        "gambar" => "https://placehold.co/400x300/3498db/ffffff?text=Premium+Mouse"
    ],
    [
        "nama" => "Keychron K2 Wireless Mech",
        "harga" => 1200000,
        "deskripsi" => "Mechanical keyboard compact 75%, enak untuk ngetik skripsi & koding.",
        "gambar" => "https://placehold.co/400x300/e74c3c/ffffff?text=Mech+Keyboard"
    ],
    [
        "nama" => "Dell UltraSharp 24 Inch",
        "harga" => 3100000,
        "deskripsi" => "Monitor IPS akurasi warna tinggi, nyaman di mata untuk tugas desain.",
        "gambar" => "https://placehold.co/400x300/27ae60/ffffff?text=Monitor+IPS"
    ],
    [
        "nama" => "Sony WH-1000XM5",
        "harga" => 4999000,
        "deskripsi" => "Headphone noise cancelling terbaik. Fokus belajar di mana saja.",
        "gambar" => "https://placehold.co/400x300/8e44ad/ffffff?text=Headphone+ANC"
    ],
    [
        "nama" => "iPad Air 5 (M1 Chip)",
        "harga" => 9499000,
        "deskripsi" => "Tablet powerful untuk mencatat kuliah digital dan multitasking.",
        "gambar" => "https://placehold.co/400x300/f1c40f/333333?text=Tablet+Kuliah"
    ]
];

// Memanggil Header
include 'includes/header.php';
?>

<section class="hero">
    <h1>Upgrade Gear Kuliahmu!</h1>
    <p>Dapatkan gadget pendukung produktivitas dengan harga khusus mahasiswa.</p>
</section>

<div class="container">
    
    <h2 class="section-title">Pilihan Favorit Mahasiswa</h2>

    <div class="product-grid">
        
        <?php foreach ($produk as $item) { ?>
        
            <div class="card">
                <div class="card-image">
                    <img src="<?php echo $item['gambar']; ?>" alt="<?php echo $item['nama']; ?>">
                </div>
                
                <div class="card-body">
                    <h3><?php echo $item['nama']; ?></h3>
                    <p class="desc"><?php echo $item['deskripsi']; ?></p>
                    
                    <p class="price">Let's say Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></p>
                    
                    <button class="btn-beli">
                        <i class="fas fa-cart-plus"></i> Masukkan Keranjang
                    </button>
                </div>
            </div>

        <?php } // Akhir loop ?>

    </div> </div> <?php
// Memanggil Footer
include 'includes/footer.php';
?>