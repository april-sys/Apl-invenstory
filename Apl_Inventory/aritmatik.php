<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perhitungan Otomatis</title>
</head>
   <script>
function sum() {
    var bilangan1 = document.getElementById('txt1').value;
    var bilangan2 = document.getElementById('txt2').value;
    var result = parseInt(bilangan1) + parseInt(bilangan2);
    if (!isNaN(result)) {
        document.getElementById('txt3').value = result;
    }}

    function sum2() {
    var bilangan3 = document.getElementById('txt4').value;
    var bilangan4 = document.getElementById('txt5').value;
    var result2 = parseInt(bilangan3) - parseInt(bilangan4);
    if (!isNaN(result2)) {
        document.getElementById('txt6').value = result2;
    }}

    function sum3() {
    var bilangan5 = document.getElementById('txt7').value;
    var bilangan6 = document.getElementById('txt8').value;
    var result3 = parseInt(bilangan5) * parseInt(bilangan6);
    if (!isNaN(result3)) {
        document.getElementById('txt9').value = result3;
    }}

    function sum4() {
    var bilangan7 = document.getElementById('txt10').value;
    var bilangan8 = document.getElementById('txt11').value;
    var result4 = parseInt(bilangan7) / parseInt(bilangan8);
    if (!isNaN(result4)) {
        document.getElementById('txt12').value = result4;
    }}
</script>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="content">

    <h1 align="center">PERHITUNGAN OTOMATIS</h1>
    <h3>ARITMATIKA OTOMATIS</h3>
    <h5>penjumlahan</h5>
    <input type="text" id="txt1" onkeyup="sum();">
    <input type="text" id="txt2" onkeyup="sum();">=
    <input type="text" id="txt3">

    <br>
    <h5>pengurangan</h5>
    <input type="text" id="txt4" onkeyup="sum2();">
    <input type="text" id="txt5" onkeyup="sum2();">=
    <input type="text" id="txt6">

    <br>
    <h5>perkalian</h5>
    <input type="text" id="txt7" onkeyup="sum3();">
    <input type="text" id="txt8" onkeyup="sum3();">=
    <input type="text" id="txt9">

    <br>
    <h5>pembagian</h5>
    <input type="text" id="txt10" onkeyup="sum4();">
    <input type="text" id="txt11" onkeyup="sum4();">=
    <input type="text" id="txt12">
</div>
</body>
</html>