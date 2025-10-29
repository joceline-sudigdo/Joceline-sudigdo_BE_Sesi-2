<?php
//---DATA ARRAY
$produk = [
  ["kode" => "A001",
  "nama" => "Indomie Goreng",
  "harga" => 3500,
  "stok" => 100],

  ["kode" => "A002",
  "nama" => "Teh Botol Sosro",
  "harga" => 4000,
  "stok" => 50],

  ["kode" => "A003",
  "nama" => "Susu Ultra Milk",
  "harga" => 12000,
  "stok" => 30],

  ["kode" => "A004",
  "nama" => "Roti Tawar Sari Roti",
  "harga" => 15000,
  "stok" => 20],

  ["kode" => "A005",
  "nama" => "Minyak Goreng Bimoli 1L",
  "harga" => 18000,
  "stok" => 15]
];

$transaksi = [
  ['nama' => "Indomie Goreng",
  "harga" => 3500,
  'jumlah' => 5],

  ['nama' => "Susu Ultra Milk",
  "harga" => 12000,
  'jumlah' => 2],

  ['nama' => "Roti Tawar Sari Roti",
  "harga" => 15000,
  'jumlah' => 1]
];

//---FUNCTION
function cariProduk($produk, $kode){
  $hasil = [];
  foreach($produk as $p){
    if(in_array($p['kode'], $kode)){
      $hasil[] = $p;
    }
  }
  return $hasil;
}

function hitungSubtotal($harga, $jumlah){
  return $harga * $jumlah;
}

function hitungDiskon($total){
  if ($total >= 100000){
    $persen = 10;
    $diskon = $total * 0.1;
    $total = $total - $diskon;
  } else if ($total >= 50000){
    $persen = 5;
    $diskon = $total * 0.05;
    $total = $total - $diskon;
  } else {
    $persen = 0;
    $diskon = 0;
    $total = $total;
  }

  return [
    "total_beli" => $total,
    "diskon" => $diskon,
    "persen" => $persen
  ];
}

function kurangiStok(&$produk, $transaksi){
  foreach($transaksi as $t){
    foreach($produk as &$p){
      if($p['nama'] === $t['nama']){
        $p['stok'] -= $t['jumlah'];
      }
    }
  }
}

function hitungPajak($total){
  $pajak = $total * 0.11;
  return $pajak;
}

function formatRupiah($angka){
  return number_format($angka, 0, ',', '.');
}

function buatStrukBelanja($transaksi, $produk){
  echo "=========================<br>";
  echo "MINMARKET SEJAHTERA<br>";
  echo "=========================<br>";

  echo "Tanggal: 22 Oktober 2025<br><br>";

  echo "<b>Daftar Produk:</b><br>";
  $hasil = cariProduk($produk, ["A001", "A003", "A004"]);
  foreach ($hasil as $item){
    echo "- {$item['nama']}: {$item['stok']} pcs<br>";
  }

  echo "------------------------------------------<br>";

  $total_beli = 0;
  foreach ($transaksi as $t){
    $subtotal = hitungSubtotal($t['harga'], $t['jumlah']);
    $total_beli += $subtotal;
    echo "{$t['nama']}<br>Rp ".formatRupiah($t['harga'])." x {$t['jumlah']} = Rp ".formatRupiah($subtotal)."<br><br>";
  }

  $TOTAL = hitungDiskon($total_beli);
  echo "Diskon ({$TOTAL['persen']}%) = Rp ".formatRupiah($TOTAL['diskon'])."<br>";
  echo "Subtotal setelah diskon = Rp ".formatRupiah($TOTAL['total_beli'])."<br>";

  $PPN = hitungPajak($TOTAL['total_beli']);
  echo "PPN (11%) = Rp ".formatRupiah($PPN)."<br>";

  echo "------------------------------------------<br>";

  $total_bayar = $TOTAL['total_beli'] + $PPN;
  echo "<b>TOTAL BAYAR = Rp ".formatRupiah($total_bayar)."</b><br>";

  echo "=========================<br>";

  kurangiStok($produk, $transaksi);
  $hasil = cariProduk($produk, ["A001", "A003", "A004"]);
  echo "Status stok setelah transaksi:<br>";
  foreach ($hasil as $item){
    echo "- {$item['nama']}: {$item['stok']} pcs<br>";
  }

  echo "=========================<br>";
  echo "Terima kasih atas kunjungan Anda<br>";
  echo "=========================<br>";
}

//---Memanggil fungsi struk
buatStrukBelanja($transaksi, $produk);