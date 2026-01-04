<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Football Network 24</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- ICONS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="shortcut icon" href="./img/footballnetworking_-removebg-preview.png" type="image/x-icon">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

/* ================= DESKTOP NAVBAR ================= */

.navbar{
    width:100%;
    height:50px;
    background:rgba(247,114,6,0.95);
    backdrop-filter:blur(12px);
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding: 0px 40px;
}

.nav-left img{
    height:82px;
    animation:fadeLeft 1s ease forwards;
}

.nav-center{
    list-style:none;
    display:flex;
    gap:40px;
    position:absolute;
    left:42%;
    transform:translateX(-50%);
}

.nav-center li a{
    color:#fff;
    text-decoration:none;
    font-size:17px;
    position:relative;
}

.nav-center li a::after{
    content:'';
    position:absolute;
    left:0;
    bottom:-6px;
    width:0;
    height:2px;
    background:#38bdf8;
    transition:.4s;
}

.nav-center li a:hover::after{
    width:100%;
}

.nav-right{
    display:flex;
    gap:12px;
    animation:fadeRight 1s ease forwards;
}

.nav-right input{
    padding:8px 14px;
    border-radius:20px;
    border:none;
    outline:none;
    background:#4d3230;
    color:#fff;
    width:190px;
}

.login-btn{
    padding:8px 20px;
    border-radius:20px;
    border:none;
    background:linear-gradient(135deg,#38bdf8,#22c55e);
    font-weight:600;
    cursor:pointer;
}

/* ================= MOBILE TOP BAR ================= */

.mobile-top{
    display:none; /* hide desktop by default */
    height:50px;
    background:rgba(247,114,6,0.95);
    align-items:center;
    justify-content:space-between;
    padding:0 15px;
}

.mobile-top img{
    height:99px;
}

.mobile-menu i{
    font-size:28px;
    color:#fff;
}


/* ================= MOBILE BOTTOM NAV ================= */
.mobile-bottom {
    display: none; /* default hidden for desktop */
    position: fixed;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 70px;
    background: linear-gradient(90deg, #0f172a, #1e293b, #0f172a); /* gradient background */
    border-top: 1px solid #334155;
    display: flex;
    justify-content: space-around;
    align-items: center;
    box-shadow: 0 -2px 10px rgba(0,0,0,0.5);
    backdrop-filter: blur(10px);
    z-index: 1000;
    transition: transform 0.3s ease-in-out;
}

/* links */
.mobile-bottom a {
    color: #cbd5e1;
    text-decoration: none;
    font-size: 12px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 4px;
    position: relative;
    transition: transform 0.3s ease, color 0.3s ease;
}

/* icons */
.mobile-bottom a i {
    font-size: 22px;
    transition: transform 0.3s ease, color 0.3s ease;
}

/* hover animation */
.mobile-bottom a:hover i {
    transform: translateY(-5px) rotate(-15deg);
    color: #38bdf8;
}

/* active tab animation */
.mobile-bottom a.active i {
    transform: translateY(-3px);
    color: #22c55e;
}

/* bubble animation (small top circle) */
.mobile-bottom a.active::after {
    content: '';
    position: absolute;
    top: -8px;
    width: 8px;
    height: 8px;
    background: #38bdf8;
    border-radius: 50%;
    animation: pulse 1.2s infinite;
}

/* pulse animation */
@keyframes pulse {
    0% { transform: scale(0.8); opacity:0.6; }
    50% { transform: scale(1.2); opacity:1; }
    100% { transform: scale(0.8); opacity:0.6; }
}

/* show mobile-bottom only on small screens */
@media(max-width:992px){
    .mobile-bottom {
        display:flex;
    }
}

/* ================= ANIMATION ================= */

@keyframes fadeLeft{
    from{opacity:0;transform:translateX(-30px);}
    to{opacity:1;transform:translateX(0);}
}
@keyframes fadeRight{
    from{opacity:0;transform:translateX(30px);}
    to{opacity:1;transform:translateX(0);}
}

/* ================= RESPONSIVE ================= */

@media(max-width:992px){
    /* hide desktop navbar */
    .navbar{display:none;}

    /* show mobile elements */
    .mobile-top{display:flex;}
    .mobile-bottom{display:flex;}

    body{padding-bottom:70px;} /* bottom nav space */
}
/* ================= DESKTOP NAVBAR ================= */
.navbar{
    display:flex; /* desktop show */
}

/* ================= MOBILE ICONS ================= */
.mobile-top,
.mobile-bottom{
    display:none; /* desktop hide by default */
}

/* ================= RESPONSIVE ================= */
@media(max-width:992px){
    .navbar{ display:none; }          /* hide desktop navbar */
    .mobile-top{ display:flex; }      /* show top bar on mobile/tablet */
    .mobile-bottom{ display:flex; }   /* show bottom icons on mobile/tablet */
}

</style>
</head>
<body>

<!-- ================= DESKTOP NAV ================= -->
<nav class="navbar">
    <div class="nav-left">
        <a href="./index.php">
            <img src="./img/footballnetworking_-removebg-preview.png" alt="Logo">
        </a>
    </div>

    <ul class="nav-center">
        <li><a href="#">Home</a></li>
        <li><a href="#">Football Event</a></li>
        <li><a href="#">Matches</a></li>
        <li><a href="#">Fixture</a></li>
        <li><a href="#">Injury Update</a></li>
        <li><a href="#">Contact</a></li>
    </ul>

    <div class="nav-right">
        <input type="text" placeholder="Search match...">
        <button class="login-btn">Login</button>
    </div>
</nav>

<!-- ================= MOBILE TOP ================= -->
<div class="mobile-top">
    <img src="./img/footballnetworking_-removebg-preview.png" alt="Logo">
    <div class="mobile-menu">
        <i class="fas fa-bars"></i>
    </div>
</div>

<!-- ================= MOBILE BOTTOM ================= -->
<div class="mobile-bottom">
      <a href="#">
        <i class="fas fa-futbol"></i>
        Matches
    </a>
    <a href="#">
        <i class="fas fa-bolt"></i>
        Live
    </a>
     <a href="#" class="active">
        <i class="fas fa-home"></i>
        Home
    </a>
    <a href="#">
        <i class="fas fa-calendar"></i>
        Events
    </a>
    <a href="#">
        <i class="fas fa-user"></i>
        User
    </a>
</div>

</body>
</html>
