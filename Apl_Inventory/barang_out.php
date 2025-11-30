<?php
// KONEKSI DATABASE
$koneksi = mysqli_connect("localhost", "root", "", "db_inv_april2");

// Ambil data request untuk dropdown (dari tbl_request)
$listRequest = mysqli_query($koneksi, "SELECT kd_rqs FROM tbl_request ORDER BY kd_rqs ASC");


// PROSES SIMPAN
if(isset($_POST['bsimpan'])){

    $kd_out   = $_POST['kd_out'];
    $tgl_out  = $_POST['tgl_out'];
    $jml_out  = $_POST['jml_out'];
    $kd_rqs   = $_POST['kd_rqs'];
    $jml_rqs  = $_POST['jml_rqs'];
    $adm_rqs  = $_POST['adm_rqs'];
    $kd_brg   = $_POST['kd_brg'];
    $nm_brg   = $_POST['nm_brg'];
    $merk_brg = $_POST['merk_brg'];
    $spek_brg = $_POST['spek_brg'];

    $simpan = mysqli_query($koneksi, "INSERT INTO tbl_brgout 
    (kd_out, tgl_out, kd_rqs, kd_brg, nm_brg, merk_brg, spek_brg, jml_rqs, jml_out, adm_rqs)
    VALUES ('$kd_out','$tgl_out','$kd_rqs','$kd_brg','$nm_brg','$merk_brg','$spek_brg','$jml_rqs','$jml_out','$adm_rqs')");

    if($simpan){
        echo "<script>alert('Data Berhasil Disimpan!');document.location='barang_out.php'</script>";
    }else{
        echo "<script>alert('Gagal menyimpan!');</script>";
    }
}

// AMBIL DATA
$data = mysqli_query($koneksi, "SELECT * FROM tbl_brgout ORDER BY kd_out DESC");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DATA BARANG KELUAR</title>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
<div class="content">

<br>

<div class="container">
    <div class="card">
        <div class="card-header">
            Input Barang Keluar
        </div>

        <div class="card-body">
            <form class="row g-3" method="POST" action="">

                <div class="col-md-4">
                    <label>KODE BARANG OUT</label>
                    <input type="text" name="kd_out" class="form-control">
                </div>

                <div class="col-md-4">
                    <label>TANGGAL BARANG OUT</label>
                    <input type="date" name="tgl_out" class="form-control">
                </div>

                <div class="col-md-4">
                    <label>JUMLAH BARANG OUT</label>
                    <input type="number" name="jml_out" class="form-control">
                </div>

                <div class="col-md-4">
                    <label>KODE BARANG REQUEST</label>
                    <select name="kd_rqs" class="form-select">
                        <option value="">-- Pilih kode request --</option>
                        <?php while ($r = mysqli_fetch_array($listRequest)): ?>
                            <option value="<?= $r['kd_rqs']; ?>">
                                <?= $r['kd_rqs']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label>JUMLAH REQUEST</label>
                    <input type="number" name="jml_rqs" class="form-control">
                </div>

                <div class="col-md-4">
                    <label>ADMIN REQUEST</label>
                    <input type="text" name="adm_rqs" class="form-control">
                </div>

                <div class="col-md-3">
                    <label>KODE BARANG</label>
                    <input type="text" name="kd_brg" class="form-control">
                </div>

                <div class="col-md-3">
                    <label>NAMA BARANG</label>
                    <input type="text" name="nm_brg" class="form-control">
                </div>

                <div class="col-md-3">
                    <label>MERK BARANG</label>
                    <input type="text" name="merk_brg" class="form-control">
                </div>

                <div class="col-md-3">
                    <label>SPEK BARANG</label>
                    <input type="text" name="spek_brg" class="form-control">
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-warning" name="bsimpan">SIMPAN</button>
                    <button type="reset" class="btn btn-info" name="bbatal">BATAL</button>
                </div>

            </form>
        </div>
    </div>

<br>

    <!-- TABEL DATA -->
    <div class="card">
        <div class="card-header">
            DATA BARANG KELUAR
        </div>

        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>KODE OUT</th>
                        <th>TGL OUT</th>
                        <th>KD RQS</th>
                        <th>KD BRG</th>
                        <th>NAMA BRG</th>
                        <th>MERK</th>
                        <th>SPEK</th>
                        <th>JML RQS</th>
                        <th>JML OUT</th>
                        <th>ADMIN</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while($d = mysqli_fetch_array($data)): ?>
                    <tr>
                        <td><?= $d['kd_out']; ?></td>
                        <td><?= $d['tgl_out']; ?></td>
                        <td><?= $d['kd_rqs']; ?></td>
                        <td><?= $d['kd_brg']; ?></td>
                        <td><?= $d['nm_brg']; ?></td>
                        <td><?= $d['merk_brg']; ?></td>
                        <td><?= $d['spek_brg']; ?></td>
                        <td><?= $d['jml_rqs']; ?></td>
                        <td><?= $d['jml_out']; ?></td>
                        <td><?= $d['adm_rqs']; ?></td>

                        <td>
                            <a href="edit_brgout.php?id=<?= $d['kd_out']; ?>" class="btn btn-sm btn-primary">EDIT</a>
                            <a href="hapus_brgout.php?id=<?= $d['kd_out']; ?>" class="btn btn-sm btn-danger">DELETE</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>

            </table>
        </div>
    </div>
</div>

<script src="js/bootstrap.min.js"></script>
</div>
</body>
</html>
