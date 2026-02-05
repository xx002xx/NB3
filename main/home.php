<?php 
include "../config/koneksi.php"; // koneksi database
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">
<head>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Sistem Pakar Naive Bayes</title>

<!-- Print Style -->
<style type="text/css" media="print">
#container {display:none}
#print_div{
    display:block;
    position:absolute;
    top:0;
    left:0;
    right:0;
    bottom:0;
    width:100%;
    height:100%;
}
</style>

<!-- Optional Old CSS (boleh dimatikan kalau bentrok) -->
<!-- <link rel="stylesheet" href="style/style.css" type="text/css" /> -->

<!-- JQuery -->
<script src="javascript/jquery-1.js"></script>

<!-- ===== MODERN STYLE ===== -->
<style>

/* Button Thickbox */
.thickbox{
    display:inline-flex;
    align-items:center;
    justify-content:center;

    padding:8px 14px;
    background:#4f46e5;
    color:#fff !important;

    font-size:12px;
    border-radius:6px;
    text-decoration:none;
    cursor:pointer;

    transition:0.2s;
}

.thickbox:hover{
    background:#4338ca;
}

/* Body */
body{
    background:#f4f6f9;
    font-family:'Segoe UI',Tahoma,sans-serif;
    margin:0;
}

/* Container */
.shell{
    max-width:1400px;
    margin:auto;
}

/* Header */
#header{
    background:#fff;
    margin:15px;
    padding:12px 20px;
    border-radius:12px;
    box-shadow:0 2px 8px rgba(0,0,0,.08);
}

/* Navigation */
#navigation{
    background:#1e293b;
    border-radius:10px;
}

#navigation ul{
    display:flex;
    flex-wrap:wrap;
    padding:0;
    margin:0;
}

#navigation ul li{
    list-style:none;
}

#navigation ul li a{
    display:block;
    padding:12px 18px;
    color:#e2e8f0;
    text-decoration:none;
    font-size:14px;
    transition:.3s;
}

#navigation ul li a:hover{
    background:#334155;
    color:#fff;
    border-radius:8px;
}

/* Media */
#media{
    margin:15px;
}

/* Content */
#content{
    background:#fff;
    border-radius:15px;
    padding:25px;
    min-height:70vh;
    box-shadow:0 2px 10px rgba(0,0,0,.06);
}

/* Footer */
#footer{
    background:#fff;
    margin:15px;
    padding:12px;
    border-radius:10px;
    box-shadow:0 2px 6px rgba(0,0,0,.05);
    text-align:center;
    font-size:13px;
    color:#64748b;
}

/* Responsive */
@media(max-width:768px){

    #navigation ul{
        flex-direction:column;
    }

    #content{
        padding:15px;
    }
}

</style>

</head>

<body>

<!-- Shell -->
<div class="shell">

<!-- Header -->
<div id="header">

    <!-- Navigation -->
    <div id="navigation" style="text-transform:uppercase;">
        <ul>
            <li><a href="index.php">Beranda</a></li>
            <li><a href="penyakit.html">Informasi</a></li>
            <li><a href="solusi.html">Konsultasi</a></li>
            <li><a href="bukutamu.html">Kontak</a></li>
            <li><a href="admin/hal_admin/index.php?main=home">Masuk</a></li>
        </ul>
    </div>

</div>
<!-- End Header -->

<!-- Media -->
<div id="media">

    <!-- Content -->
    <div id="print_div">

        <div id="content">

            <div id="kontenkanan">

                <div class="content">

                    <?php include "main_menu.php"; ?>

                </div>

            </div>

        </div>

    </div>
    <!-- End Content -->

</div>
<!-- End Media -->

<!-- Footer -->
<div id="footer">

     SISTEM PAKAR UNTUK DIAGNOSIS KECANDUAN GAME ONLINE PADA ANAK SEKOLAH MENENGAH PERTAMA  &copy<?php echo date('Y'); ?> <a> Azis Ardi Pranowo</a>
   
</div>
<!-- End Footer -->

</div>
<!-- End Shell -->

</body>
</html>
