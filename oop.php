
<?php

// 2) Versi OOP
class Buku
{
    // Properti
    public string $judul;
    public string $penulis;
    public int $tahun;

    // Constructor
    public function __construct(
        string $judul,
        string $penulis,
        int $tahun
    ) {
        $this->judul = $judul;
        $this->penulis = $penulis;
        $this->tahun = $tahun;
    }

    // Method info()
    public function info(): string
    {
        return "{$this->judul} - {$this->penulis} ({$this->tahun})";
    }
}

// Membuat 3 object Buku
$buku1 = new Buku('Laskar Pelangi', 'Andrea Hirata', 2005);
$buku2 = new Buku('Bumi', 'Tere Liye', 2014);
$buku3 = new Buku('Negeri 5 Menara', 'Ahmad Fuadi', 2009);

// Menampilkan informasi buku
echo "\n=== VERSI OOP ===\n";

$daftarBuku = [$buku1, $buku2, $buku3];

foreach ($daftarBuku as $b) {
    echo $b->info() . "\n";
}

?>