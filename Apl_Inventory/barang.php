<?php
$koneksiDB= mysqli_connect ("localhost", "root", "", "db_inv_april2") or die (mysqli_error($koneksiDB)); 

// Ambil data untuk edit
$edit = [];
if(isset($_GET['aksi']) && $_GET['aksi'] == "edit" && isset($_GET['id'])) {
    $qedit = mysqli_query($koneksiDB, "SELECT * FROM tbl_barang WHERE kd_brg='$_GET[id]'");
    $edit = mysqli_fetch_array($qedit);
}

//update dan simpan data
if(isset($_POST['bsimpan']))
  {
    if(isset($_POST['id_edit']) && $_POST['id_edit'] != "") {
        // Proses update data
        $update = mysqli_query($koneksiDB, "UPDATE tbl_barang SET 
            nm_brg='$_POST[t2]',
            merk_brg='$_POST[t3]',
            spek_brg='$_POST[t4]',
            stok_brg='$_POST[t5]',
            supl_brg='$_POST[t6]',
            loks_brg='$_POST[t7]'
            WHERE kd_brg='$_POST[id_edit]'");
        if($update)
        {
            echo "<script>
             alert ('Proses Update Berhasil'); 
             document.location ='barang.php.php';
             </script>";
        }
        else
        {
            echo "<script>
             alert ('Proses Update Gagal'); 
             document.location ='barang.php.php';
             </script>";
        }
    } else {
        // Proses simpan data baru
        $simpan = mysqli_query ($koneksiDB, "INSERT INTO tbl_barang (kd_brg, nm_brg, merk_brg, spek_brg, stok_brg, supl_brg, loks_brg) VALUES ('$_POST[t1]','$_POST[t2]','$_POST[t3]','$_POST[t4]'), '$$_POST[t5]','$_POST[t6]','$_POST[t7]')");
        if($simpan)
          {
            echo "<script>
             alert ('Proses Simpan Berhasil'); 
             document.location ='barang.php';
             </script>";
          }
        else
        {
          echo "<script>
         alert ('Proses Simpan Gagal'); 
         document.location ='barang.php';
         </script>";
        }
    }
}

//update dan delete data
if(isset($_GET['aksi']))
{
  if($_GET['aksi']=="dell")
  {
    $hapus = mysqli_query($koneksiDB, "DELETE FROM tbl_barang WHERE kd_brg='$_GET[id]'");
    if($hapus)
    {
      echo "<script>
        alert ('penghapusan data berhasil');
        document.location='barang.php';
        </script>";
    }
    else
    {
       echo "<script>
        alert ('penghapusan data gagal');
        document.location='barang.php';
        </script>";
    }
  }
}
$listSupplier = mysqli_query($koneksiDB, "SELECT kd_spl, nm_spl FROM tbl_supplier ORDER BY nm_spl");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>data admin</title>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">

</head>
<body>
  <?php include 'sidebar.php'; ?>
<div class="content">

    <p>
<div class ="container">
    <div class="card">
  <div class="card-header">
    BARANG
  </div>
  <div class="card-body">

    <!-- desain form supplier-->
    <form method ="POST" action= ""> 
        <input type="hidden" name="id_edit" value="<?=isset($edit['kd_brg']) ? $edit['kd_brg'] : ''?>">
        <div class="form-group">
            <label>KODE BARANG</label>
            <input type="text" name="t1" class="form-control" value="<?=isset($edit['kd_brg']) ? $edit['kd_brg'] : ''?>" <?=isset($edit['kd_brg']) ? 'readonly' : ''?>>
        </div>
        <div class="form-group">
            <label>NAMA BARANG</label>
            <input type="text" name="t2" class="form-control" value="<?=isset($edit['nm_brg']) ? $edit['nm_brg'] : ''?>">
        </div>
        <div class="form-group">
            <label>MERK BARANG</label>
            <input type="text" name="t3" class="form-control" value="<?=isset($edit['merk_brg']) ? $edit['merk_brg'] : ''?>">
        </div>
        <div class="form-group">
            <label>SPEK BARANG</label>
            <input type="text" name="t3" class="form-control" value="<?=isset($edit['spek_brg']) ? $edit['spek_brg'] : ''?>">
        </div>
        <div class="form-group">
            <label>STOK BARANG</label>
            <input type="stok" name="t3" class="form-control" value="<?=isset($edit['stok_brg']) ? $edit['stok_brg'] : ''?>">
        </div>
       <div class="mb-3">
          <label class="form-label">SUPPLIER</label>
          <select name="t6" class="form-select">
            <option value="">-- Pilih Supplier --</option>
            <?php while ($s = mysqli_fetch_array($listSupplier)): ?>
              <option value="<?php echo htmlspecialchars($s['kd_spl']); ?>" <?php if ($s['kd_spl'] == $vsupl) echo 'selected'; ?>>
                <?php echo htmlspecialchars($s['nm_spl']); ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="form-group">
            <label>LOKASI BARANG</label>
            <input type="text" name="t4" class="form-control" value="<?=isset($edit['loks_brg']) ? $edit['loks_brg'] : ''?>">
        </div>
<br>
        <button type="submit" class ="btn btn-warning"name ="bsimpan">SIMPAN</button>
        <button type="reset" class ="btn btn-info"name ="bbatal">BATAL</button>
  </form>
  </div>
</div>
</div>

 <p>
<div class ="container">
    <div class="card">
  <h3 class="card-header">
    DATA BARANG
</h3>
  <div class="card-body">


    <!--desain tabel/data barang-->
    <table class ="table table-bordered table-striped">
        <tr>
            <th>KODE BARANG</th>
            <th>NAMA BARANG</th>
            <th>MERK BARANG</th>
            <th>SPEK BARANG</th>
            <th>STOK BARANG</th>
            <th>SUPPLIER BARANG</th>
            <th>LOKASI BARANG</th>
        </tr>

        <?php
        $tampildata = mysqli_query($koneksiDB, "SELECT * FROM tbl_barang ");
         while ($data = mysqli_fetch_array($tampildata)):
        ?>

        <tr>
          <td><?=$data['kd_brg']?></td>
          <td><?=$data['nm_brg']?></td>
          <td><?=$data['merk_brg']?></td>
          <td><?=$data['spek_brg']?></td>
          <td><?=$data['stok_brg']?></td>
          <td><?=$data['supl_brg']?></td>
          <td><?=$data['loks_brg']?></td>
          <td>
            <a href="barang.php?aksi=edit&id=<?=$data['kd_brg']?>" class="btn btn-info">EDIT</a>

            <a href="barang.php?aksi=dell&id=<?=$data['kd_brg']?>"
            onclick="return confirm('klik OK untuk menghapus data dengan id=<?=$data['kd_brg']?>')"
            class="btn btn-warning">DELETE</a>
          </td>
          </tr>

          <?php
            endwhile;
          ?>
        </table>

    </div>
    </div>
    </div>




  <script type = "text/javascript" src="js/bootstrap.min.js"></script>
</div>
</body>
</html>