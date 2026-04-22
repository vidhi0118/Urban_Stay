<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "pro1");

if (!$con) {
    die("Database connection failed");
}

/* ===== MUST COME FROM LOGIN PAGE ===== */
if (!isset($_SESSION['otp_email'])) {
    header("Location: login.php");
    exit;
}

$email = $_SESSION['otp_email'];

/* ===== FETCH OTP DATA ===== */
$res = mysqli_query($con,"
    SELECT otp, otp_expiry, otp_attempts, resend_count
    FROM regi WHERE Email='$email'
");

$user = mysqli_fetch_assoc($res);

/* 🚫 BLOCK IF TOO MANY OTP ATTEMPTS */
if ($user['otp_attempts'] >= 3) {
    echo "<script>
        alert('Too many wrong OTP attempts. Please login again.');
        window.location='login.php';
    </script>";
    exit;
}

/* 🚫 BLOCK IF TOO MANY RESENDS */
if ($user['resend_count'] >= 3) {
    echo "<script>
        alert('OTP resend limit reached. Please login again.');
        window.location='login.php';
    </script>";
    exit;
}

/* ================= VERIFY OTP ================= */
if (isset($_POST['verify'])) {

    $enteredOtp = implode('', $_POST['otp']); // combine 6 digits

    /* ===== CORRECT OTP ===== */
    if ($enteredOtp === $user['otp']) {

        /* ===== CHECK EXPIRY ===== */
        if (strtotime($user['otp_expiry']) < time()) {
            echo "<script>alert('OTP has expired. Please resend OTP.');</script>";
        } else {

            /* ===== FETCH USER DATA ===== */
            $u = mysqli_fetch_assoc(mysqli_query(
                $con,
                "SELECT Name, Email, Photo FROM regi WHERE Email='$email'"
            ));

            /* ✅ SET LOGIN SESSION (THIS IS THE KEY FIX) */
            $_SESSION['user_email'] = $u['Email'];
            $_SESSION['user_name']  = $u['Name'];
            $_SESSION['user_photo'] = $u['Photo'];

            /* ✅ CLEAR OTP FROM DATABASE */
            mysqli_query($con,"
                UPDATE regi SET
                    otp=NULL,
                    otp_expiry=NULL,
                    otp_attempts=0,
                    resend_count=0
                WHERE Email='$email'
            ");

            /* ✅ REMOVE OTP SESSION */
            unset($_SESSION['otp_email']);

            /* ✅ REDIRECT TO HOME */
            header("Location: index.php");
            exit;
        }

    } 
    /* ===== WRONG OTP ===== */
    else {
        mysqli_query($con,"
            UPDATE regi SET otp_attempts = otp_attempts + 1
            WHERE Email='$email'
        ");
        echo "<script>alert('Invalid OTP');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>OTP Verification</title>
<link rel="stylesheet" href="bootstrap.min.css">

<style>
body{
    background:#f0f4ff;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    font-family:Arial;
}
.card{
    background:#fff;
    padding:30px;
    width:500px;
    border-radius:14px;
    box-shadow:0 10px 25px rgba(0,0,0,.15);
    text-align:center;
}
.otp-box{
    width:45px;
    height:50px;
    text-align:center;
    font-size:20px;
    margin:5px;
}
.timer{
    color:#6c63ff;
    font-weight:bold;
}
.resend{
    color:#6c63ff;
    cursor:pointer;
    margin-top:10px;
}
.resend.disabled{
    color:gray;
    cursor:not-allowed;
}
</style>
</head>

<body>

<div class="card">
    <h3>OTP Verification</h3>
    <p>OTP expires in <span class="timer" id="timer">03:00</span></p>

    <form method="post">
        <div>
            <?php for($i=0;$i<6;$i++) { ?>
                <input type="text" name="otp[]" maxlength="1"
                       class="otp-box"
                       oninput="moveNext(this,<?= $i ?>)"
                       required>
            <?php } ?>
        </div>

        <button name="verify" class="btn btn-primary w-100 mt-3">
            Verify OTP
        </button>
    </form>

    <div id="resendOtp" class="resend">
        Resend OTP
    </div>
</div>

<script>
/* AUTO MOVE INPUT */
function moveNext(el,index){
    if(el.value && index < 5){
        document.getElementsByClassName('otp-box')[index+1].focus();
    }
}

/* COUNTDOWN TIMER */
let time = 180;
let timer = setInterval(()=>{
    let m = Math.floor(time/60);
    let s = time%60;
    document.getElementById("timer").innerText =
        `${m}:${s<10?'0'+s:s}`;
    time--;
    if(time < 0) clearInterval(timer);
},1000);

/* RESEND OTP */
let resendBtn = document.getElementById("resendOtp");
let cooldown = 30;

resendBtn.onclick = function(){
    if(resendBtn.classList.contains("disabled")) return;

    window.location.href = "resend_otp.php";

    resendBtn.classList.add("disabled");
    let cd = cooldown;
    resendBtn.innerText = `Resend OTP in ${cd}s`;

    let t = setInterval(()=>{
        cd--;
        resendBtn.innerText = `Resend OTP in ${cd}s`;
        if(cd<=0){
            clearInterval(t);
            resendBtn.classList.remove("disabled");
            resendBtn.innerText = "Resend OTP";
        }
    },1000);
};
</script>

</body>
</html>
