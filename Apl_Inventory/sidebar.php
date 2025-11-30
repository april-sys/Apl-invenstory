<!-- SIDEBAR -->
<style>
    body {
        display: flex;
        margin: 0;
        padding: 0;
    }
    .sidebar {
        width: 240px;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        background: #647586ff;
        padding-top: 20px;
        color: white;
    }
    .sidebar h4 {
        text-align: center;
        color: #fff;
        margin-bottom: 20px;
    }
    .sidebar a {
        display: block;
        padding: 12px 20px;
        font-size: 16px;
        color: #fff;
        text-decoration: none;
    }
    .sidebar a:hover {
        background: #808e9bff;
    }
    .content {
        margin-left: 240px; 
        padding: 20px;
        width: calc(100% - 240px);
    }
</style>

<div class="sidebar">
    <h4>Aplikasi Inventory</h4>
    <a href="data_adm.php">Data admin</a>
    <a href="page_spl.php">Data supplier</a>
    <a href="request.php">Request</a>
    <a href="barang.php"> Barang masuk</a>
    <a href="barang_out.php">Barang keluar</a>
    <a href="aritmatik.php">Aritmatika</a>
</div>
