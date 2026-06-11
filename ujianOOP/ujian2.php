<html>

<head>
   <title>Sistem Ojek Online</title>
   <style>
      @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');


      * {
         box-sizing: border-box;
         margin: 0;
         padding: 0;
         font-family: 'Plus Jakarta Sans', sans-serif;
      }

      body {
         background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
         color: #f1f5f9;
         min-height: 100vh;   
         display: flex;
         flex-direction: column;
         align-items: center;
         padding: 40px 20px;
      }


      h2 {
         color: #10b981;
         font-size: 28px;
         font-weight: 700;
         text-align: center;
         margin-bottom: 30px;
         letter-spacing: -0.5px;
      }

      form {
         background: #1e293b;
         border: 1px solid #334155;
         padding: 30px;
         border-radius: 16px;
         width: 100%;
         max-width: 500px;
         box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
         margin-bottom: 25px;
      }


      form br {
         display: none;
      }


      form label {
         display: block;
         font-weight: 600;
         font-size: 13px;
         text-transform: uppercase;
         letter-spacing: 0.5px;
         color: #94a3b8;
         margin-top: 15px;
         margin-bottom: 8px;
      }

      form label:first-of-type {
         margin-top: 0;
      }


      form input[type="text"],
      form input[type="number"],
      form select {
         width: 100%;
         padding: 14px 16px;
         background-color: #0f172a;
         border: 1px solid #334155;
         border-radius: 10px;
         color: #f8fafc;
         font-size: 15px;
         font-weight: 500;
         transition: all 0.25s ease;
         margin-bottom: 5px;
      }

      form input:focus,
      form select:focus {
         border-color: #10b981;
         outline: none;
         box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15);
      }


      form button[type="submit"] {
         width: 100%;
         padding: 16px;
         background: linear-gradient(135deg, #10b981 0%, #059669 100%);
         color: #ffffff;
         border: none;
         border-radius: 10px;
         font-size: 16px;
         font-weight: 600;
         cursor: pointer;
         margin-top: 25px;
         transition: all 0.3s ease;
         box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
      }

      form button[type="submit"]:hover {
         transform: translateY(-2px);
         box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
      }


      hr {
         border: none;
         border-top: 1px dashed #334155;
         width: 100%;
         max-width: 500px;
         margin: 25px 0;
      }


      body {
         font-size: 16px;
         line-height: 2.2;
         color: #cbd5e1;
      }


      h3 {
         background: #0f172a;
         border: 2px dashed #10b981;
         padding: 15px 20px;
         border-radius: 10px;
         color: #34d399;
         font-size: 20px;
         text-align: center;
         margin-top: 20px;
         width: 100%;
         max-width: 500px;
         box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
         display: inline-block;
      }
   </style>
</head>

<?php
class User{
   public $nama;
   public $noHp;
   public $status = "Member";

  
   public function __construct($nama, $noHp){

   if (strlen($noHp) < 11 || strlen($noHp) > 12) {
      die("<h3>No HP harus 11 sampai 12 digit</h3>");
   }

   $this->nama = $nama;
   $this->noHp = $noHp;
}
  

   public function getNama(){
      return $this->nama;
   }

   public function getNoHp(){
   return $this->noHp;
    }


   public function getStatus(){
      return $this->status;
   }

}
class Pelanggan extends User
{
   public $poin = 0;

   public function tambahPoin($jumlah)
   {
      $this->poin += $jumlah;
   }
}

class Layanan{
   private $jenisLayanan;
   private $tarif;

   public function __construct($jenisLayanan){

      $dataTarif = [
         "GoRide Reguler" => 2500,
         "GoRide Prioritas" => 3000,
         "GoCar" => 4500,
         "GoCar XL" => 6000,
         "GoFood" => 2000
      ];

      if (!isset($dataTarif[$jenisLayanan])) {
         die("Layanan tidak tersedia");
      }

      $this->jenisLayanan = $jenisLayanan;
      $this->tarif = $dataTarif[$jenisLayanan];
   }

   public function getTarif()
   {
      return $this->tarif;
   }

   public function getJenisLayanan()
   {
      return $this->jenisLayanan;
   }
}

class Voucher
{
   private $kodeVoucher;
   private $diskonPersen;

   public function __construct($kodeVoucher)
   {
      $dataVoucher = [
         "HEMAT10" => 10,
         "HEMAT20" => 20,
         "HEMAT30" => 30
      ];

      $kodeUpper = strtoupper($kodeVoucher);

      if (!isset($dataVoucher[$kodeUpper])) {
         $this->diskonPersen = 0;
         $this->kodeVoucher = "Tidak ada";
      } else {
         $this->kodeVoucher = $kodeUpper;
         $this->diskonPersen = $dataVoucher[$kodeUpper];
      }
   }

   public function hitungDiskon($subtotal)
   {
      return ($subtotal * $this->diskonPersen) / 100;
   }

   public function getKodeVoucher()
   {
      return $this->kodeVoucher;
   }
}

class Pembayaran
{
   public function getMetode()
   {
      return "Metode Pembayaran";
   }
}

class Ewallet extends Pembayaran
{
   public function getMetode()
   {
      return "E-Wallet";
   }
}

class TransferBank extends Pembayaran
{
   public function getMetode()
   {
      return "Transfer Bank";
   }
}

class Cash extends Pembayaran
{
   public function getMetode()
   {
      return "Cash";
   }
}

class Transaksi
{
   public $pelanggan;
   public $layanan;
   public $pembayaran;
   public $voucher;
   public $jarakTempuh;

   public function __construct($pelanggan, $layanan, $pembayaran, $voucher, $jarakTempuh)
   {
      $this->pelanggan = $pelanggan;
      $this->layanan = $layanan;
      $this->pembayaran = $pembayaran;
      $this->voucher = $voucher;
      $this->jarakTempuh = $jarakTempuh;
   }

   public function hitungSubTotal()
   {
      return $this->layanan->getTarif() * $this->jarakTempuh;
   }

   public function hitungDiskon()
   {
      return $this->voucher->hitungDiskon($this->hitungSubTotal());
   }

   public function hitungBiayaAdmin()
   {
      if ($this->pembayaran instanceof Ewallet) {
         return 1000;
      } elseif ($this->pembayaran instanceof TransferBank) {
         return 2500;
      } else {
         return 0;
      }
   }

   public function hitungTotal()
   {
      return $this->hitungSubTotal() - $this->hitungDiskon() + $this->hitungBiayaAdmin();
   }
}
?>

<body>

   <h2>Sistem Ojek Online</h2>

   <form method="POST">
      <label>Nama Pelanggan</label><br>
      <input type="text" name="nama" required><br><br>

      <label>No HP</label><br>
      <input type="text" name="nohp" required><br><br>

      <label>Jarak Tempuh (KM)</label><br>
      <input type="number" name="jarak" required><br><br>

      <label>Pilih Layanan</label><br>
      <select name="layanan">
         <option>GoRide Reguler</option>
         <option>GoRide Prioritas</option>
         <option>GoCar</option>
         <option>GoCar XL</option>
         <option>GoFood</option>
      </select><br><br>

      <label>Kode Voucher</label><br>
      <input type="text" name="voucher"><br><br>

      <label>Metode Pembayaran</label><br>
      <select name="pembayaran">
         <option>Ewallet</option>
         <option>TransferBank</option>
         <option>Cash</option>
      </select><br><br>

      <button type="submit" name="hitung">Hitung Biaya</button>
   </form>
</body>

<?php
if (isset($_POST['hitung'])) {
   $pelanggan = new Pelanggan($_POST['nama'], $_POST['nohp']);
   $layanan = new Layanan($_POST['layanan']);

   if ($_POST['pembayaran'] == "Ewallet") {
      $pembayaran = new Ewallet();
   } elseif ($_POST['pembayaran'] == "TransferBank") {
      $pembayaran = new TransferBank();
   } else {
      $pembayaran = new Cash();
   }

   $voucher = new Voucher($_POST['voucher']);

   $transaksi = new Transaksi(
      $pelanggan,
      $layanan,
      $pembayaran,
      $voucher,
      $_POST['jarak']
   );

   echo "<hr>";
   echo "Nama : " . $pelanggan->getNama() . "<br>";
   echo "No HP : " . $pelanggan->getNoHp() . "<br>";
   echo "Status : " . $pelanggan->getStatus() . "<br>";
   echo "Layanan : " . $layanan->getJenisLayanan() . "<br>";
   echo "Metode Pembayaran : " . $pembayaran->getMetode() . "<br>";
   echo "Subtotal : Rp " . $transaksi->hitungSubTotal() . "<br>";
   echo "Diskon : Rp " . $transaksi->hitungDiskon() . "<br>";
   echo "Biaya Admin : Rp " . $transaksi->hitungBiayaAdmin() . "<br>";
   echo "<h3>Total Bayar : Rp " . $transaksi->hitungTotal() . "</h3>";
}
?>

</html>