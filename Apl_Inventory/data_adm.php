<?php
$koneksiDB= mysqli_connect ("localhost", "root", "", "db_inv_april2") or die (mysqli_error($koneksiDB)); 

// Ambil data untuk edit
$edit = [];
if(isset($_GET['aksi']) && $_GET['aksi'] == "edit" && isset($_GET['id'])) {
    $qedit = mysqli_query($koneksiDB, "SELECT * FROM tbl_admin WHERE kd_adm='$_GET[id]'");
    $edit = mysqli_fetch_array($qedit);
}

//update dan simpan data
if(isset($_POST['bsimpan']))
  {
    if(isset($_POST['id_edit']) && $_POST['id_edit'] != "") {
        // Proses update data
        $update = mysqli_query($koneksiDB, "UPDATE tbl_admin SET 
            nm_adm='$_POST[t2]',
            pw_adm='$_POST[t3]',
            bgn_adm='$_POST[t4]'
            WHERE kd_adm='$_POST[id_edit]'");
        if($update)
        {
            echo "<script>
             alert ('Proses Update Berhasil'); 
             document.location ='data_adm.php';
             </script>";
        }
        else
        {
            echo "<script>
             alert ('Proses Update Gagal'); 
             document.location ='data_adm.php';
             </script>";
        }
    } else {
        // Proses simpan data baru
        $simpan = mysqli_query ($koneksiDB, "INSERT INTO tbl_admin (kd_adm, nm_adm, pw_adm, bgn_adm) VALUES ('$_POST[t1]','$_POST[t2]','$_POST[t3]','$_POST[t4]')");
        if($simpan)
          {
            echo "<script>
             alert ('Proses Simpan Berhasil'); 
             document.location ='data_adm.php';
             </script>";
          }
        else
        {
          echo "<script>
         alert ('Proses Simpan Gagal'); 
         document.location ='data_adm.php';
         </script>";
        }
    }
}

//update dan delete data
if(isset($_GET['aksi']))
{
  if($_GET['aksi']=="dell")
  {
    $hapus = mysqli_query($koneksiDB, "DELETE FROM tbl_adm WHERE kd_adm='$_GET[id]'");
    if($hapus)
    {
      echo "<script>
        alert ('penghapusan data berhasil');
        document.location='data_adm.php';
        </script>";
    }
    else
    {
       echo "<script>
        alert ('penghapusan data gagal');
        document.location='data_adm.php';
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
    DATA ADMIN
  </div>
  <div class="card-body">

    <!-- desain form supplier-->
    <form method ="POST" action= ""> 
        <input type="hidden" name="id_edit" value="<?=isset($edit['kd_adm']) ? $edit['kd_adm'] : ''?>">
        <div class="form-group">
            <label>KODE ADMIN</label>
            <input type="text" name="t1" class="form-control" value="<?=isset($edit['kd_adm']) ? $edit['kd_adm'] : ''?>" <?=isset($edit['kd_adm']) ? 'readonly' : ''?>>
        </div>
        <div class="form-group">
            <label>NAMA ADMIN</label>
            <input type="text" name="t2" class="form-control" value="<?=isset($edit['nm_adm']) ? $edit['nm_adm'] : ''?>">
        </div>
        <div class="form-group">
            <label>PASSWORD ADMIN</label>
            <input type="password" name="t3" class="form-control" value="<?=isset($edit['pw_adm']) ? $edit['pw_adm'] : ''?>">
        </div>
        <div class="form-group">
            <label>BAGIAN ADMIN</label>
            <input type="text" name="t4" class="form-control" value="<?=isset($edit['bgn_adm']) ? $edit['bgn_adm'] : ''?>">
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
    DATA ADMIN
</h3>
  <div class="card-body">


    <!--desain tabel/data admin-->
    <table class ="table table-bordered table-striped">
        <tr>
            <th>KODE ADMIN</th>
            <th>NAMA ADMIN</th>
            <th>PASSWORD ADMIN</th>
            <th>BAGIAN ADMIN</th>
        </tr>

        <?php
        $tampildata = mysqli_query($koneksiDB, "SELECT * FROM tbl_admin ");
         while ($data = mysqli_fetch_array($tampildata)):
        ?>

        <tr>
          <td><?=$data['kd_adm']?></td>
          <td><?=$data['nm_adm']?></td>
          <td><?=$data['pw_adm']?></td>
          <td><?=$data['bgn_adm']?></td>
          <td>
            <a href="data_adm.php?aksi=edit&id=<?=$data['kd_adm']?>" class="btn btn-info">EDIT</a>

            <a href="data_adm.php?aksi=dell&id=<?=$data['kd_adm']?>"
            onclick="return confirm('klik OK untuk menghapus data dengan id=<?=$data['kd_adm']?>')"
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