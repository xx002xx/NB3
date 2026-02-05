<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login Admin</title>

<!-- AJAX & JQUERY (ASLI) -->
<script src="ajax/jquery.min.js"></script>
<script src="ajax/init.js"></script>

<!-- GOOGLE FONT -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

*{
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

/* Background */
body{
    margin:0;
    min-height:100vh;
    background: linear-gradient(135deg,#4f46e5,#06b6d4);
    display:flex;
    justify-content:center;
    align-items:center;
}

/* Card */
#main{
    width:100%;
    max-width:420px;
    background:#fff;
    border-radius:16px;
    padding:35px 30px;
    box-shadow:0 20px 40px rgba(0,0,0,0.15);
}

/* Header */
#main-login{
    text-align:center;
}

#main-login img{
    width:80px;
    margin-bottom:15px;
}

#main-login h3{
    font-size:24px;
    font-weight:600;
    color:#1f2933;
}

#main-login hr{
    border:none;
    height:2px;
    background:linear-gradient(to right,#4f46e5,#06b6d4);
    margin:15px 0 25px;
}

/* Message */
#login_response{
    background:#eff6ff;
    color:#2563eb;
    padding:10px;
    border-radius:8px;
    font-size:14px;
    margin-bottom:15px;
}

/* Form */
#login label{
    display:block;
    text-align:left;
    font-size:14px;
    font-weight:500;
    margin-bottom:6px;
    color:#374151;
}

#login input[type="text"],
#login input[type="password"]{
    width:100%;
    padding:12px 14px;
    border:1px solid #d1d5db;
    border-radius:8px;
    font-size:14px;
    margin-bottom:15px;
    transition:0.3s;
}

#login input:focus{
    outline:none;
    border-color:#4f46e5;
    box-shadow:0 0 0 2px rgba(79,70,229,0.2);
}

/* Button */
#login input[type="submit"]{
    width:100%;
    background:linear-gradient(to right,#4f46e5,#06b6d4);
    color:#fff;
    border:none;
    padding:12px;
    border-radius:8px;
    font-size:15px;
    font-weight:500;
    cursor:pointer;
    transition:0.3s;
}

#login input[type="submit"]:hover{
    opacity:0.9;
    transform:translateY(-1px);
}

/* Loading */
#ajax_loading{
    display:none;
    margin-top:15px;
    font-size:14px;
    color:#4f46e5;
}

#ajax_loading img{
    width:20px;
}

/* Mobile */
@media(max-width:480px){
    #main{
        margin:15px;
        padding:25px 20px;
    }
}

</style>

</head>

<body>

<div id="main">

<?php
date_default_timezone_set('Asia/Jakarta');

$log    = isset($_GET['log']);
$logout = isset($_GET['logout']);
$reset  = isset($_GET['reset']);
?>

<div id="main-login">

    <img src="images/kunci.png" alt="Login">

    <h3>LOGIN ADMIN</h3>

    <hr>

    <?php
    if($log=='1'){
        echo '<div id="login_response">Silahkan Login untuk menuju halaman admin</div>';
    }
    elseif($logout=='2'){
        echo '<div id="login_response">Anda Sudah berhasil Keluar</div>';
    }
    elseif($reset=='3'){
        echo '<div id="login_response">Mohon login kembali dengan password baru</div>';
    }
    ?>

    <!-- FORM ASLI (TIDAK DIUBAH LOGIC) -->
    <form id="login" action="javascript:alert('success!');">

        <label for="id-user">Username</label>
        <input type="text" name="id-user" id="id-user">

        <label for="passwd">Password</label>
        <input type="password" name="passwd" id="passwd">

        <input type="hidden" name="action" value="user_login">
        <input type="hidden" name="module" value="login">

        <input type="submit" name="Login" value="Login" id="signin_submit">

        <div id="ajax_loading">
            <img src="images/spinner.gif"> Sedang Proses...
        </div>

    </form>

</div>
</div>

</body>
</html>
