<?php
$koneksiDB= mysqli_connect ("localhost", "root", "", "db_inv_april2") or die (mysqli_error($koneksiDB)); 

// Ambil data untuk edit
$edit = [];
if(isset($_GET['aksi']) && $_GET['aksi'] == "edit" && isset($_GET['id'])) {
    $qedit = mysqli_query($koneksiDB, "SELECT * FROM tbl_request WHERE kd_rqs='$_GET[id]'");
    $edit = mysqli_fetch_array($qedit);
}

//update dan simpan data
if(isset($_POST['bsimpan']))
  {
    if(isset($_POST['id_edit']) && $_POST['id_edit'] != "") {
        // Proses update data
        $update = mysqli_query($koneksiDB, "UPDATE tbl_requst SET 
            tgl_rqs='$_POST[t2]',
            brg_rqs='$_POST[t3]',
            jml_rqs='$_POST[t4]'
            adm_rqs='$_POST[t4]'
            val='$_POST[t4]'
            WHERE kd_rqs='$_POST[id_edit]'");
        if($update)
        {
            echo "<script>
             alert ('Proses Update Berhasil'); 
             document.location ='request.php';
             </script>";
        }
        else
        {
            echo "<script>
             alert ('Proses Update Gagal'); 
             document.location ='request.php';
             </script>";
        }
    } else {
        // Proses simpan data baru
        $simpan = mysqli_query ($koneksiDB, "INSERT INTO tbl_request (kd_rqs, tgl_rqs, brg_rqs, jml_rqs, adm_rqs, val) VALUES ('$_POST[t1]','$_POST[t2]','$_POST[t3]','$_POST[t4]', '$_POST[t5]', '$_POST[t6]')");
        if($simpan)
          {
            echo "<script>
             alert ('Proses Simpan Berhasil'); 
             document.location ='request.php';
             </script>";
          }
        else
        {
          echo "<script>
         alert ('Proses Simpan Gagal'); 
         document.location ='request.php';
         </script>";
        }
    }
}

//update dan delete data
if(isset($_GET['aksi']))
{
  if($_GET['aksi']=="dell")
  {
    $hapus = mysqli_query($koneksiDB, "DELETE FROM tbl_request WHERE kd_rqs='$_GET[id]'");
    if($hapus)
    {
      echo "<script>
        alert ('penghapusan data berhasil');
        document.location='request.php';
        </script>";
    }
    else
    {
       echo "<script>
        alert ('penghapusan data gagal');
        document.location='request.php';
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
    <title>Request</title>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">

</head>
<body>
  <?php include 'sidebar.php'; ?>
<div class="content">

    <p>
<div class ="container">
    <div class="card">
  <div class="card-header">
    Request
  </div>
  <div class="card-body">

    <!-- desain form supplier-->
    <form method ="POST" action= ""> 
        <input type="hidden" name="id_edit" value="<?=isset($edit['kd_rqs']) ? $edit['kd_rqs'] : ''?>">
        <div class="form-group">
            <label>KODE REQUEST</label>
            <input type="text" name="t1" class="form-control" value="<?=isset($edit['kd_rqs']) ? $edit['kd_rqs'] : ''?>" <?=isset($edit['kd_rqs']) ? 'readonly' : ''?>>
        </div>
        <div class="form-group">
            <label>TANGGAL REQUEST</label>
            <input type="date" name="t2" class="form-control" value="<?=isset($edit['tgl_rqs']) ? $edit['tgl_rqs'] : ''?>">
        </div>
        <div class="form-group">
            <label>BARANG REQUEST</label>
            <input type="text" name="t3" class="form-control" value="<?=isset($edit['brg_rqs']) ? $edit['brg_rqs'] : ''?>">
        </div>
        <div class="form-group">
            <label>JUMLAH REQUEST</label>
            <input type="text" name="t4" class="form-control" value="<?=isset($edit['jml_rqs']) ? $edit['jml_rqs'] : ''?>">
        </div>
        <div class="form-group">
            <label>ADMIN REQUEST</label>
            <input type="text" name="t5" class="form-control" value="<?=isset($edit['adm rqs']) ? $edit['adm rqs'] : ''?>">
        </div>
        <div class="form-group">
            <label>VAL</label>
            <input type="text" name="t6" class="form-control" value="<?=isset($edit['val']) ? $edit['val'] : ''?>">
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
    REQUEST
</h3>
  <div class="card-body">


    <!--desain tabel/data admin-->
    <table class ="table table-bordered table-striped">
        <tr>
            <th>KODE REQUEST</th>
            <th>TANGGAL REQUEST</th>
            <th>BARANG REQUEST</th>
            <th>JUMLAH REQUEST</th>
            <th>ADMIN REQUEST</th>
            <th>VAL</th>
        </tr>

        <?php
        $tampildata = mysqli_query($koneksiDB, "SELECT * FROM tbl_request ");
         while ($data = mysqli_fetch_array($tampildata)):
        ?>

        <tr>
          <td><?=$data['kd_rqs']?></td>
          <td><?=$data['tgl_rqs']?></td>
          <td><?=$data['brg_rqs']?></td>
          <td><?=$data['jml_rqs']?></td>
          <td><?=$data['adm_rqs']?></td>
          <td><?=$data['val']?></td>
          <td>
            <a href="request.php?aksi=edit&id=<?=$data['kd_rqs']?>" class="btn btn-info">EDIT</a>

            <a href="request.php?aksi=dell&id=<?=$data['kd_rqs']?>"
            onclick="return confirm('klik OK untuk menghapus data dengan id=<?=$data['kd_rqs']?>')"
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