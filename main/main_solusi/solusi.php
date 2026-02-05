<style>

body{
    font-family: Arial, sans-serif;
    background:#f2f4f7;
}

/* Judul */
.judul h2{
    text-align:center;
    color:#2c3e50;
}

/* Tabel Form */
table.in{
    background:white;
    padding:20px;
    border-radius:10px;
    width:700px;
    margin:auto;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

/* Input */
table.in input[type=text],
table.in textarea{
    padding:7px;
    border:1px solid #ccc;
    border-radius:5px;
    width:250px;
}

table.in textarea{
    resize:none;
}

/* Radio */
table.in input[type=radio]{
    margin-right:5px;
}

/* Catatan */
.style2{
    color:red;
    text-align:center;
    display:block;
}

/* Box Gejala */
.gejala-box{
    background:white;
    width:930px;
    margin:auto;
    border-radius:8px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

/* Tabel Gejala */
#o{
    border-collapse:collapse;
    width:100%;
}

#o th{
    background:#3498db;
    color:white;
    padding:8px;
}

#o td{
    padding:7px;
    border-bottom:1px solid #ddd;
}

/* Tombol */
#btn{
    background:#27ae60;
    color:white;
    border:none;
    padding:10px 25px;
    font-size:15px;
    border-radius:5px;
    cursor:pointer;
}

#btn:hover{
    background:#219150;
}

</style>


<script type="text/javascript">
function harusangka(jumlah){
  var karakter = (jumlah.which) ? jumlah.which : event.keyCode;
  if (karakter > 31 && (karakter < 46 || karakter > 57))
    return false;

  return true;
}
</script>


<?php
$sid = session_id();

echo "<div class='judul'><h2>Data Pasien</h2></div><br><br>

<table class='in'>
<form action='proses' method='post' name='vl'>

<tr>
<td>Nama</td>
<td><input type='text' name='nama'> *</td>
</tr>

<tr>
<td>Jenis Kelamin</td>
<td>
<input type='radio' name='jnsk' value='Laki-laki'> Laki-laki
&nbsp;
<input type='radio' name='jnsk' value='Perempuan'> Perempuan *
</td>
</tr>

<tr>
<td>Usia</td>
<td>
<input type='text' name='usia' style='width:50px;'
maxlength='2'
onkeypress='return harusangka(event)'> Tahun *
</td>
</tr>

<tr>
<td>Alamat Pasien</td>
<td>
<textarea name='alamat' style='width:250px;height:80px;'></textarea>
</td>
</tr>

<tr><td></td><td></td></tr>

</table> ";


echo "<span class='style2'>*) Harus diisi.</span><br><br>

<div class='judul'><h2>Pilih Gejala Yang Dialami</h2></div><br>

<div class='gejala-box' style='overflow:auto;font-size:15px;'>

<table id='o'><tbody>

<tr>
<th align='left'>Kode Gejala</th>
<th align='left'>Gejala Penyakit</th>
<th>Jawaban</th>
</tr>";

$no = 0;

$tampil = mysql_query("SELECT * FROM gejala ORDER BY (SUBSTR(kd_gejala,2,2) + 0) ASC");

$nomor = 0;
$tidak = 0;
$i = 1;

while ($q = mysql_fetch_array($tampil)){

$nomor++;

if (($i % 2) > 0)
    $bg = '#ffffff';
else
    $bg = '#f5f5f5';

echo "<tr bgcolor='$bg'>

<td align='center'>
<label id='lbl$q[id_gejala]'>$q[kd_gejala]</label>
</td>

<td>
<label id='lbl$q[id_gejala]'>$q[nm_gejala]</label>
</td>

<td align='center'>

<label>
<input type='radio' name='cekGejala[$nomor]' value='1' id='cekGejala[]'/>
YA
</label>

<label style='margin-left:15px'>
<input type='radio' name='cekGejala[$nomor]' value='0' id='cekGejala[]'/>
TIDAK
</label>

</td>

</tr>";

$i++;
}

echo "</tbody></table>

</div>

<hr/>

<center>

<input id='hasil' size='50' name='nilai' type='hidden'/>

<input name='sid' value='$sid' type='hidden'>

<input type='submit' value='Diagnosa' id='btn'>

</center>

</form>";
?>
