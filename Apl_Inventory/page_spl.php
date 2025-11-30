<?php
$koneksiDB= mysqli_connect ("localhost", "root", "", "db_inv_april2") or die (mysqli_error($koneksiDB)); 

// Ambil data untuk edit
$edit = [];
if(isset($_GET['aksi']) && $_GET['aksi'] == "edit" && isset($_GET['id'])) {
    $qedit = mysqli_query($koneksiDB, "SELECT * FROM tbl_supplier WHERE kd_spl='$_GET[id]'");
    $edit = mysqli_fetch_array($qedit);
}

//update dan simpan data
if(isset($_POST['bsimpan']))
  {
    if(isset($_POST['id_edit']) && $_POST['id_edit'] != "") {
        // Proses update data
        $update = mysqli_query($koneksiDB, "UPDATE tbl_supplier SET 
            nm_spl='$_POST[t2]',
            cp_spl='$_POST[t3]',
            hp_spl='$_POST[t4]',
            addr_spl='$_POST[t5]'
            WHERE kd_spl='$_POST[id_edit]'");
        if($update)
        {
            echo "<script>
             alert ('Proses Update Berhasil'); 
             document.location ='page_spl.php';
             </script>";
        }
        else
        {
            echo "<script>
             alert ('Proses Update Gagal'); 
             document.location ='page_spl.php';
             </script>";
        }
    } else {
        // Proses simpan data baru
        $simpan = mysqli_query ($koneksiDB, "INSERT INTO tbl_supplier (kd_spl, nm_spl, cp_spl, hp_spl, addr_spl) VALUES ('$_POST[t1]','$_POST[t2]','$_POST[t3]','$_POST[t4]','$_POST[t5]')");
        if($simpan)
          {
            echo "<script>
             alert ('Proses Simpan Berhasil'); 
             document.location ='page_spl.php';
             </script>";
          }
        else
        {
          echo "<script>
         alert ('Proses Simpan Gagal'); 
         document.location ='page_spl.php';
         </script>";
        }
    }
}

//update dan delete data
if(isset($_GET['aksi']))
{
  if($_GET['aksi']=="edit")
  {
    $muncul = mysqli_query($koneksiDB, "select * FROM tbl_supplier WHERE kd_spl='$_GET[id]'");
    $data = mysqli_fetch_array($muncul);
    if($data)
    {
      $kode=$data['kd_spl'];
      $nama=$data['nm_spl'];
      $contact=$data['cp_spl'];
      $nohp=$data['hp_spl'];
      $alamat=$data['addr_spl'];
    }
  }
  


  elseif($_GET['aksi']=="dell")
  {
    $hapus = mysqli_query($koneksiDB, "DELETE FROM tbl_supplier WHERE kd_spl='$_GET[id]'");
    if($hapus)
    {
      echo "<script>
        alert ('penghapusan data berhasil');
        document.location='page_spl.php';
        </script>";
    }
    else
    {
       echo "<script>
        alert ('penghapusan data gagal');
        document.location='page_spl.php';
        </script>";
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>data supplier</title>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">

</head>
<body>
  <?php include 'sidebar.php'; ?>
<div class="content">

    <p>
<div class ="container">
    <div class="card">
  <div class="card-header">
    DATA SUPPLIER
  </div>
  <div class="card-body">

    <!-- desain form supplier-->
    <form method ="POST" action= ""> 
        <input type="hidden" name="id_edit" value="<?=isset($edit['kd_spl']) ? $edit['kd_spl'] : ''?>">
        <div class="form-group">
            <label>KODE SUPPLIER</label>
            <input type="text" name="t1" class="form-control" value="<?=isset($edit['kd_spl']) ? $edit['kd_spl'] : ''?>" <?=isset($edit['kd_spl']) ? 'readonly' : ''?>>
        </div>
        <div class="form-group">
            <label>NAMA SUPPLIER</label>
            <input type="text" name="t2" class="form-control" value="<?=isset($edit['nm_spl']) ? $edit['nm_spl'] : ''?>">
        </div>
        <div class="form-group">
            <label>CONTACK PERSON SUPPLIER</label>
            <input type="text" name="t3" class="form-control" value="<?=isset($edit['cp_spl']) ? $edit['cp_spl'] : ''?>">
        </div>
        <div class="form-group">
            <label>NO HP/TLP SUPPLIER</label>
            <input type="text" name="t4" class="form-control" value="<?=isset($edit['hp_spl']) ? $edit['hp_spl'] : ''?>">
        </div>
        <div class="form-group">
            <label>ALAMAT SUPPLIER</label>
            <input type="text" name="t5" class="form-control" value="<?=isset($edit['addr_spl']) ? $edit['addr_spl'] : ''?>">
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
    DATA SUPPLIER
</h3>
  <div class="card-body">


    <!--desain tabel/data supplier-->
    <table class ="table table-bordered table-striped">
        <tr>
            <th>KODE SUPPLIER</th>
            <th>NAMA SUPPLIER</th>
            <th>CONTACT SUPPLIER</th>
            <th>NO TELP</th>
            <th>ALAMAT</th>
            <th>ACTION</th>
        </tr>

        <?php
        $tampildata = mysqli_query($koneksiDB, "SELECT * FROM tbl_supplier ");
         while ($data = mysqli_fetch_array($tampildata)):
        ?>

        <tr>
          <td><?=$data['kd_spl']?></td>
          <td><?=$data['nm_spl']?></td>
          <td><?=$data['cp_spl']?></td>
          <td><?=$data['hp_spl']?></td>
          <td><?=$data['addr_spl']?></td>
          <td>
            <a href="page_spl.php?aksi=edit&id=<?=$data['kd_spl']?>" class="btn btn-info">EDIT</a>

            <a href="page_spl.php?aksi=dell&id=<?=$data['kd_spl']?>"
            onclick="return confirm('klik OK untuk menghapus data dengan id=<?=$data['kd_spl']?>')"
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