<!DOCTYPE html>
<html lang="id">

<head>
<meta charset="utf-8">
<title>Login | Sistem Perpustakaan</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/vendor/fontawesome/css/all.min.css') ?>">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

/* BACKGROUND */
body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
}

/* WRAPPER */
.login-container{
width:950px;
height:550px;
display:flex;
border-radius:25px;
overflow:hidden;
box-shadow:0 40px 80px rgba(0,0,0,0.5);
}

/* PANEL KIRI */
.left-panel{
width:55%;
background:url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f');
background-size:cover;
background-position:center;
position:relative;
color:white;
display:flex;
align-items:center;
justify-content:center;
text-align:center;
padding:40px;
}

/* overlay */
.left-panel::before{
content:"";
position:absolute;
width:100%;
height:100%;
background:rgba(0,0,0,0.55);
top:0;
left:0;
}

/* isi panel kiri */
.left-content{
position:relative;
z-index:2;
}

.left-content i{
font-size:70px;
margin-bottom:20px;
}

.left-content h2{
font-weight:700;
margin-bottom:10px;
}

.left-content p{
opacity:0.85;
}

/* PANEL KANAN */
.right-panel{
width:45%;
background:rgba(255,255,255,0.1);
backdrop-filter:blur(12px);
padding:50px;
display:flex;
flex-direction:column;
justify-content:center;
color:white;
}

/* TITLE */
.login-title{
text-align:center;
font-weight:700;
margin-bottom:30px;
}

/* INPUT STYLE */
.form-control{
height:50px;
border-radius:12px;
border:none;
background:rgba(255,255,255,0.15);
color:white;
}

.form-control::placeholder{
color:#ddd;
}

.form-control:focus{
background:rgba(255,255,255,0.2);
box-shadow:none;
}

/* PASSWORD ICON */
.input-group-text{
background:rgba(255,255,255,0.2);
border:none;
color:white;
cursor:pointer;
}

/* BUTTON LOGIN */
.btn-login{
height:50px;
border-radius:12px;
background:linear-gradient(135deg,#ff9966,#ff5e62);
border:none;
font-weight:600;
transition:0.3s;
}

.btn-login:hover{
transform:translateY(-3px);
box-shadow:0 15px 30px rgba(0,0,0,0.4);
}

/* REGISTER */
.register{
text-align:center;
margin-top:15px;
font-size:14px;
}

.register a{
color:#ff9966;
text-decoration:none;
font-weight:600;
}

/* RESPONSIVE */
@media(max-width:900px){

.login-container{
flex-direction:column;
height:auto;
width:95%;
}

.left-panel{
display:none;
}

.right-panel{
width:100%;
}

}

</style>
</head>

<body>

<div class="login-container">

<!-- PANEL KIRI -->
<div class="left-panel">

<div class="left-content">

<i class="fas fa-book"></i>

<h2>Sistem Perpustakaan</h2>

<p>
Kelola buku, anggota, dan peminjaman dengan sistem digital yang cepat dan modern.
</p>

</div>

</div>


<!-- PANEL KANAN -->
<div class="right-panel">

<h3 class="login-title">Login Akun</h3>

<form action="<?= site_url('auth_login/login') ?>" method="post">

<div class="mb-3">

<input type="text" name="username" class="form-control" placeholder="Username" required>

</div>


<div class="mb-3">

<div class="input-group">

<input type="password" id="password" name="password" class="form-control" placeholder="Password" required>

<span class="input-group-text" id="togglePw">

<i class="fa fa-eye"></i>

</span>

</div>

</div>

<button type="submit" class="btn btn-login w-100">

<i class="fas fa-sign-in-alt"></i> Login

</button>

<div class="register">

Belum punya akun?  
<a href="<?= site_url('registrasi-anggota') ?>">Daftar sekarang</a>

</div>

</form>

</div>

</div>


<script>

/* SHOW PASSWORD */

document.getElementById("togglePw").addEventListener("click",function(){

const pw=document.getElementById("password");

pw.type=pw.type==="password"?"text":"password";

this.querySelector("i").classList.toggle("fa-eye-slash");

});

</script>

</body>
</html>