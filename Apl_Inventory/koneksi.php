<select name="koneksi">
<?php
// koneksi //
    $koneksiDB = mysqli_connect("localhost", "root", "", "db_inv_april2") or die(mysqli_error($koneksiDB));

    $sql="select * from tbl_supplier";
    $hasil= mysqli_query($koneksiDB, $sql);

    $no=0;
    while ($data = mysqli_fetch_array($hasil)) {
        $no++;
        
   
?>

<option value="<?php echo $data['kd_spl'];?>"> <?php echo $data['nm_spl']; ?></option>

<?php
 }
?>
</select>