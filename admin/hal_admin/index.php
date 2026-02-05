<?php 
session_start();
include "../../config/koneksi.php";//koneksi ke database
if($_SESSION['nama_user']!== 'admin')
{
	header("location:../?log=1");
}
else{
?>

<!DOCTYPE html PUBLIC '-//W3C//DTD XHTML 1.0 Transitional//EN' 'http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd'>
<html xmlns='http://www.w3.org/1999/xhtml'>
<head>
	<meta http-equiv='Content-type' content='text/html; charset=utf-8' />

	<!--[if lte IE 6]><link rel='stylesheet' href='css/ie6.css' type='text/css' media='all' /><![endif]-->
    
    <script type="text/javascript" src="../ajax/jquery.js"></script> 
    <script type="text/javascript" src="../ajax/jquery-1.4.2.min.js"></script>
	<script type="text/javascript" src="../ajax/smooth.table.js" ></script>
    <script type="text/javascript" src="../ajax/javascript_functions.js" ></script>
    <script type="text/javascript" src="../ajax/jquery.ui.datepicker.js" ></script>
    
     <script type="text/javascript">
        $(document).ready(function() {

            $(".signin").click(function() {
                $("fieldset#signin_menu").toggle();
				$(".signin").toggleClass("menu-open");
            });
			
			$("fieldset#signin_menu").mouseup(function() {
				return false
			});
			$(document).mouseup(function(e) {
				if($(e.target).parent("a.signin").length==0) {
					$(".signin").removeClass("menu-open");
					$("fieldset#signin_menu").hide();
				}
			});			
			
        });
  </script>    
	<script type="text/javascript">
                                function confirmDelete()
                                {
                                    return confirm("Anda yakin akan menghapus data ini?");
				
                                }
	</script>
    
    <link href="../style/colorbox.css" rel="stylesheet" type="text/css" />
    <script type="text/javascript" src="../ajax/jquery.1.7.1.min.js" ></script>
    <script type="text/javascript" src="../ajax/colorbox/jquery.colorbox.js"></script>
<title>Sistem Pakar Naive Bayes</title>

<style>

/* ===== MODERN OVERRIDE STYLE ===== */
/* Button Thickbox */
.thickbox {
    display: inline-flex;          /* Biar teks center */
    align-items: center;
    justify-content: center;

    padding:8px 14px;
    background: #4f46e5;           /* Biru/Ungu */
    color: #fff !important;

    font-size: 12px;
    font-weight: 500;

    border-radius: 6px;
    text-decoration: none !important;
    border: none;
    cursor: pointer;

    transition: 0.2s ease;
}

/* Hover */
.thickbox:hover {
    background: #4338ca;
}


body{
    background:#f4f6f9;
    font-family:'Segoe UI', Tahoma, sans-serif;
}

/* Container */
.shell{
    max-width:1400px;
    margin:auto;
}

/* Header */
#header{
    background:#ffffff;
    border-radius:12px;
    margin:15px;
    padding:10px 20px;
    box-shadow:0 2px 8px rgba(0,0,0,0.08);
}

/* Menu */
#navigation{
    background:#1e293b;
    border-radius:12px;
    overflow:hidden;
}

#navigation ul{
    display:flex;
    flex-wrap:wrap;
    padding:0;
}

#navigation ul li{
    list-style:none;
}

#navigation ul li a{
    color:#e2e8f0;
    padding:12px 18px;
    display:block;
    text-decoration:none;
    font-size:14px;
    transition:0.3s;
}

#navigation ul li a:hover{
    background:#334155;
    color:#fff;
    border-radius:8px;
}

/* Logout */
#navigation .signin{
    color:#f87171 !important;
}

/* Content */
#media{
    margin:15px;
}

#content{
    background:#ffffff;
    border-radius:15px;
    padding:25px;
    min-height:70vh;
    box-shadow:0 2px 10px rgba(0,0,0,0.06);
}

/* Table */
table{
    border-collapse:collapse;
    width:100%;
}

table th{
    background:#4f46e5;
    color:#fff;
    padding:10px;
}

table td{
    padding:10px;
    border-bottom:1px solid #e5e7eb;
}

table tr:hover{
    background:#f1f5f9;
}

/* Button */
input[type=submit],
button{
    background:#4f46e5;
    border:none;
    color:#fff;
    padding:8px 14px;
    border-radius:6px;
    cursor:pointer;
    transition:0.3s;
}

input[type=submit]:hover,
button:hover{
    background:#4338ca;
}

/* Form */
input[type=text],
input[type=password],
select, textarea{
    border:1px solid #d1d5db;
    padding:8px 10px;
    border-radius:6px;
    width:100%;
}

input:focus,
select:focus,
textarea:focus{
    outline:none;
    border-color:#4f46e5;
    box-shadow:0 0 0 2px rgba(79,70,229,0.2);
}

/* Footer */
#footer{
    margin:15px;
    background:#fff;
    padding:12px;
    border-radius:10px;
    box-shadow:0 2px 6px rgba(0,0,0,0.05);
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
<div class='shell'>
	
	<!-- Header -->	
<div id="header1">
	<div class="flash">
    </div>
 </div> 

<div id='header'>  
		<!-- Navigation -->
		<div id='navigation' style='text-transform: uppercase;'>
			<ul>
			    <li><a href="index.php?main=home">Beranda</a></li>
                <li><a href='index.php?main=penyakit'>Penyakit</a></li>
                <li><a href='index.php?main=gejala'>Gejala</a></li>
                <li><a href='index.php?main=aturan'>Rule</a></li>
                <li><a href='index.php?main=hasildiagnosa'>Hasil Diagnosa</a></li>
                <li><a href='index.php?main=laporandiagnosa'>Laporan Diagnosa</a></li>
                <li><a href='index.php?main=bukutamu'>Pesan Kontak</a></li>
                <li><a href="index.php?main=setuser">Pengaturan</a></li>
                <li><a href="main/logout.php" class="signin">Keluar</a></li>
			</ul>
		</div>
		<!-- End Navigation -->
  </div>
	<!-- End Header -->
	   
	<!-- media -->
<div id='media'>
		<div class='cl'>&nbsp;</div>
		<!-- Content -->
		<div id='content'>
           <div id="kontenkanan">
              <div class=content> 
 		      <?php include "main/main_menu.php"; ?>
              </div>
           </div>	
	    </div>
		<!-- End Content -->
     		
</div>

	<!-- Footer -->
  <div id='footer'>
    <ul>
      SISTEM PAKAR UNTUK DIAGNOSIS KECANDUAN GAME ONLINE PADA ANAK SEKOLAH MENENGAH PERTAMA  &copy<?php echo date('Y'); ?> <a> Azis Ardi Pranowo</a>
    </ul>
  </div>
  <!-- End Footer -->
</div>	
</body>
</html>
<?php } ?>