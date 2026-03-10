 <?php
//  <!-- SOAL1 -->

function tampilProfil($nama, $usia, $saldo, $statusAktif, $hobby){

  echo "Nama: $nama\n";
  echo "Usia: $usia\n";
  echo "Saldo: $saldo\n";
  echo "Status: " . ($statusAktif ? "Aktif" : "Tidak aktif") . "\n";

  foreach($hobby as $h){
    echo "Hobby: $h\n";
  }

}

tampilProfil("dama", 25, 50000, true, ["renang", "membaca"]);
var_dump($nama);

// SOAL 2

function nilai($nilai){
  if ($nilai >= 85){
    echo "grade nilai kamu adalah A";
  } else if($nilai >= 70){
    echo "grade nilai kamu adalah B";
  } else if($nilai >= 60){
    echo "grade nilai kamu adalah C";
  } else {
    echo "grade nilai kamu adalah D";
    }
}

nilai(90);


// SOAL 3
function hitungTotalBelanja($daftarBelanja, $isMember = false)
{
    $grandTotal = 0;
    $totalQty = 0;

    foreach ($daftarBelanja as $item) {
        $subtotal = $item["harga"] * $item["qty"];
        $grandTotal += $subtotal;
        $totalQty += $item["qty"];
    }

    $diskonPersen = 0;

    if ($isMember) {
        $diskonPersen += 15;
    }

    if ($totalQty > 5) {
        $diskonPersen += 5;
    }

    $diskonNominal = $grandTotal * ($diskonPersen / 100);
    $totalBayar = $grandTotal - $diskonNominal;

    return [
        "grandTotal" => $grandTotal,
        "totalQty" => $totalQty,
        "diskonPersen" => $diskonPersen,
        "diskonNominal" => $diskonNominal,
        "totalBayar" => $totalBayar
    ];
};

$belanja1 = [
    ["nama" => "Sabun", "harga" => 5000, "qty" => 2],
    ["nama" => "Shampoo", "harga" => 15000, "qty" => 1]
];

$result1 = hitungTotalBelanja($belanja1, false);

echo "=== NON MEMBER ===\n";
echo "Total Qty: " . $result1["totalQty"] . "\n";
echo "Grand Total: Rp " . number_format($result1["grandTotal"]) . "\n";
echo "Diskon: " . $result1["diskonPersen"] . "%\n";
echo "Potongan: Rp " . number_format($result1["diskonNominal"]) . "\n";
echo "Total Bayar: Rp " . number_format($result1["totalBayar"]) . "\n\n";

$belanja2 = [
    ["nama" => "Sabun", "harga" => 5000, "qty" => 3],
    ["nama" => "Shampoo", "harga" => 15000, "qty" => 3],
    ["nama" => "Detergen", "harga" => 20000, "qty" => 1]
];

$result2 = hitungTotalBelanja($belanja2, true);

echo "=== MEMBER ===\n";
echo "Total Qty: " . $result2["totalQty"] . "\n";
echo "Grand Total: Rp " . number_format($result2["grandTotal"]) . "\n";
echo "Diskon: " . $result2["diskonPersen"] . "%\n";
echo "Potongan: Rp " . number_format($result2["diskonNominal"]) . "\n";
echo "Total Bayar: Rp " . number_format($result2["totalBayar"]) . "\n";

// SOAL 4
function prosesDataSiswa($dataSiswa)
{
    $hasil = [];

    foreach ($dataSiswa as $siswa) {

        $rata = array_sum($siswa["nilai"]) / count($siswa["nilai"]);

        $siswa["rataRata"] = $rata;

        if ($rata >= 85) {
            $siswa["status"] = "Lulus dengan pujian";
        } elseif ($rata >= 70) {
            $siswa["status"] = "Lulus";
        } else {
            $siswa["status"] = "Remedial";
        }

        $hasil[] = $siswa;
    }

    return $hasil;
}

$dataSiswa = [
    [
        "nama" => "Budi",
        "jurusan" => "RPL",
        "nilai" => [80, 90, 75]
    ],
    [
        "nama" => "Andi",
        "jurusan" => "TKJ",
        "nilai" => [60, 65, 70]
    ],
    [
        "nama" => "Siti",
        "jurusan" => "RPL",
        "nilai" => [90, 88, 92]
    ]
];

$hasil = prosesDataSiswa($dataSiswa);

$siswaLulus = [];

foreach ($hasil as $s) {
    if ($s["status"] != "Remedial") {
        $siswaLulus[] = $s;
    }
}

echo "=== DAFTAR SISWA LULUS ===\n";

foreach ($siswaLulus as $s) {
    echo "Nama: " . $s["nama"] . "\n";
    echo "Jurusan: " . $s["jurusan"] . "\n";
    echo "Rata-rata: " . number_format($s["rataRata"], 2) . "\n";
    echo "Status: " . $s["status"] . "\n\n";
}

//Coba-coba
// Coba 1
// $nama = "dama";
// $usia = 24;
// $saldo = 5000000;
// $statusAktif = true;
// $hobby = ["renang", "membaca", "menulis"];
// echo var_dump($nama, $usia, $saldo, $statusAktif, $hobby)

// coba 2
// class user {
// private $nama;
// private $usia;
// private $saldo;
// private $statusAktif;
// private $hobby;
// public function __construct(string $nama, int $usia, float $saldo, bool $statusAktif, array $hobby)
// {
//   $this->nama = $nama;
//     $this->usia = $usia;
//   $this->saldo = $saldo;
//   $this->statusAktif = $statusAktif;
//     $this->hobby = $hobby;
// }
// public function getNama(){
//   return $this->nama;
// }
// public function getUsia(){
//   return $this->usia;
// }
// public function getSaldo(){
//   return $this->saldo;
// }
// public function getstatusAktif(){
//   return $this->statusAktif;
// }
// public function getHobby(){
//   return $this->hobby;
// }
// }

// $user1 = new User(
//   "dama",
//   25,
//   100000000,
//   true,
//   ["renang", "membaca"]
// );

// $user2 = new User(
//   "Yusuf",
//   21,50000,
//   true,
//   ["futsal", "renang"]
//   );

// echo $user1->getNama();
// echo $user2->getNama();

// var_dump($user1);

// Coba 3
// function nama(string $nama){
//   echo "nama saya adalah " . $nama . "\n";
// }
// nama("dama");

// function usia($usia){
//   echo "umur saya adalah " . $usia . "\n";
// }
// usia(25);

// function saldo(float $saldo){
//   echo "saldo saya adalah " . $saldo . "\n";
// }
// saldo(5000000);

// function statusAktif(bool $statusAktif){
//   echo "status saya adalah " . $statusAktif . "\n";
// }
// statusAktif(true);

// function hobby(array $hobby){
//   foreach($hobby as $h){
//   echo "hobby saya adalah " . $h . "\n";
// }
// }
// hobby(["berenang", "membaca"]);
// // var_dump($nama = "dama", $usia);
?>
