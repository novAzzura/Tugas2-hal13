<?php

abstract class pegawai{
    abstract public function hitungGaji();

    private $nama;
    private $gajiDasar;

    public function __construct($nama, $gajiDasar)
    {
        $this->nama = $nama;
        $this->gajiDasar = $gajiDasar;
    }

    public function getNama()
    {
        return $this->nama;
    }

    public function getGajiDasar()
    {
        return $this->gajiDasar;
    }

}

class pegawaiTetap extends pegawai{
    private $tunjangan;

    public function __construct($nama, $gajiDasar, $tunjangan)
    {
        parent::__construct($nama, $gajiDasar);
        $this->tunjangan = $tunjangan;
    }

    public function hitungGaji()
    {
        return $this->getGajiDasar() + $this->tunjangan;
    }
}

class pegawaiKontrak extends pegawai{
    private $jamKerja;
    private $tarifPerJam;

    public function __construct($nama, $gajiDasar, $jamKerja, $tarifPerJam)
    {
        parent::__construct($nama, $gajiDasar);
        $this->jamKerja = $jamKerja;
        $this->tarifPerJam = $tarifPerJam;
    }

    public function hitungGaji()
    {
        return $this->jamKerja * $this->tarifPerJam;
    }
}

$pegawai1 = new pegawaiTetap("Joko", 5000000, 1000000);
$pegawai2 = new pegawaiKontrak("Budi", 0, 100, 50000);

echo "Nama: " . $pegawai1->getNama() . " | Gaji: " . $pegawai1->hitungGaji();
echo "\nNama: " . $pegawai2->getNama() . " | Gaji: " . $pegawai2->hitungGaji();

