<?php
session_start();

if (!isset($_SESSION['user_email'])) {
  header("Location: login.php");
  exit();
}

$con = mysqli_connect("localhost","root","","pro1");
if(!$con){
  die("Database error");
}

$pgid   = $_GET['pgid'] ?? '';
$roomid = $_GET['roomid'] ?? '';

if($pgid=='' || $roomid==''){
  die("Invalid request");
}

/* FETCH PG */
$pg = mysqli_fetch_assoc(mysqli_query($con,"
  SELECT * FROM pgdetail WHERE PGId='$pgid'
"));

/* FETCH ROOM */
$roomQ = mysqli_query($con,"
  SELECT * FROM room 
  WHERE RoomId='$roomid' AND Availability='Available'
");

if(mysqli_num_rows($roomQ)==0){
  die("Room not available");
}

$room = mysqli_fetch_assoc($roomQ);
$today = date('Y-m-d');
$rent  = $room['Amount'];
?>
<!DOCTYPE html>
<html>
<head>
<title>Confirm Booking | Urban Stay</title>
<link rel="stylesheet" href="bootstrap.min.css">

<style>
/* ===== GLOBAL ===== */
body{
  background:#f9faf7;
  font-family:'Poppins',sans-serif;
  color:#2e2e2e;
}

/* ===== MAIN CARD ===== */
.main-card{
  max-width:720px;
  margin:40px auto;
  background:#ffffff;
  border-radius:20px;
  box-shadow:0 14px 36px rgba(0,0,0,.08);
  padding:28px;
}

/* ===== HOME HEADER ===== */
.home-header{
  text-align:center;
  margin-bottom:24px;
}
.home-header h4{
  font-weight:600;
}
.home-header p{
  color:#666;
  margin-bottom:4px;
}
.rent-highlight{
  color:#4b6b2a;
  font-size:20px;
  font-weight:600;
}

/* ===== FORM ===== */
.form-label{
  font-weight:500;
}
.form-control{
  border-radius:14px;
  padding:10px 14px;
}
.form-control:focus{
  border-color:#8bc34a;
  box-shadow:0 0 0 3px rgba(139,195,74,.2);
}

/* ===== SUMMARY ===== */
.summary-card{
  background:#f1f7ec;
  border-radius:16px;
  padding:18px;
  margin-top:20px;
}
.summary-row{
  display:flex;
  justify-content:space-between;
  margin-bottom:8px;
}
.summary-total{
  font-size:22px;
  font-weight:700;
  color:#4b6b2a;
}

/* ===== INFO BOX ===== */
.info-box{
  background:#e8f5e9;
  border-left:4px solid #8bc34a;
  padding:12px;
  border-radius:12px;
  font-size:14px;
  margin-top:10px;
}

/* ===== BUTTON ===== */
.btn-success{
  background:blue ;
  border:none;
  border-radius:16px;
  padding:14px;
  font-weight:600;
  font-size:16px;
}
.btn-success:hover{
  background:blue;
}

/* ===== FOOT NOTE ===== */
.comfort-note{
  text-align:center;
  font-size:14px;
  color:#666;
  margin-top:18px;
}

/* ===== CONFETTI ===== */
.confetti {
  position: fixed;
  width: 8px;
  height: 12px;
  top: -20px;
  opacity: 0.9;
  z-index: 9999;
  animation: fall linear forwards;
}

@keyframes fall {
  to {
    transform: translateY(110vh) rotate(360deg);
    opacity: 0;
  }
}

</style>
</head>

<body>

<div class="main-card">

<!-- ===== HOME HEADER ===== -->
<div class="home-header">
  <h4>🏡 You’re almost home</h4>
  <p>
    <b><?php echo htmlspecialchars($pg['PGName']); ?></b> · Room <?php echo $room['RoomNo']; ?>
  </p>
  <div class="rent-highlight">₹<?php echo $rent; ?> / month</div>
</div>

<form method="post" action="create_order.php">

<input type="hidden" name="pgid" value="<?php echo $pgid; ?>">
<input type="hidden" name="roomid" value="<?php echo $roomid; ?>">

<!-- MOVE-IN -->
<label class="form-label">Move-in Date</label>
<input type="date"
       name="movein_date"
       id="movein"
       class="form-control mb-3"
       min="<?php echo $today; ?>"
       required>

<!-- DURATION -->
<label class="form-label">Stay Duration</label>
<select name="duration" id="duration" class="form-control mb-3" required>
  <option value="">Select Duration</option>
  <option value="1">1 Month</option>
  <option value="3">3 Months</option>
  <option value="6">6 Months</option>
  <option value="12">12 Months</option>
</select>

<!-- SUMMARY -->
<div class="summary-card">
  <div class="summary-row">
    <span>Rent × Months</span>
    <span id="rentCalc">₹<?php echo $rent; ?> × 0</span>
  </div>

  <div class="summary-row">
    <span>Move-out Date</span>
    <span id="moveoutDate">—</span>
  </div>

  <hr>

  <div class="summary-row">
    <b>Total Payable</b>
    <b class="summary-total" id="totalAmount">₹0</b>
  </div>
</div>

<!-- TERMS -->
<div class="form-check mt-3">
  <input type="checkbox" class="form-check-input" required>
  <label class="form-check-label">
    I agree to booking & cancellation terms
  </label>
</div>

<button type="submit" class="btn btn-success w-100 mt-3">
  Confirm & Book My Stay
</button>

</form>

<div class="comfort-note">
  🛏️ This room will be reserved for you after confirmation.<br>
  Free cancellation within 24 hours.
</div>

</div>

<script>
const rent = <?php echo $rent; ?>;
const duration = document.getElementById("duration");
const movein = document.getElementById("movein");
const rentCalc = document.getElementById("rentCalc");
const totalAmount = document.getElementById("totalAmount");
const moveoutDate = document.getElementById("moveoutDate");
const paymentMode = document.getElementById("paymentMode");
const paymentInfo = document.getElementById("paymentInfo");

function updateSummary(){
  if(!duration.value || !movein.value) return;

  const months = parseInt(duration.value);
  const total = rent * months;

  rentCalc.innerText = `₹${rent} × ${months}`;
  totalAmount.innerText = `₹${total}`;

  let date = new Date(movein.value);
  date.setMonth(date.getMonth() + months);
  moveoutDate.innerText = date.toDateString();
}

duration.addEventListener("change", updateSummary);
movein.addEventListener("change", updateSummary);

paymentMode.addEventListener("change", ()=>{
  paymentInfo.style.display = "block";
  const msg = {
    "UPI":"Instant confirmation after payment.",
    "Card":"Secure card payment with OTP.",
    "Net Banking":"You’ll be redirected to your bank.",
    "Pay at PG":"Pay directly at PG during move-in."
  };
  paymentInfo.innerText = msg[paymentMode.value] || "";
});

function playConfetti(e){
  e.preventDefault(); // pause form submit

  const colors = ["#8bc34a", "#ffd54f", "#ff8a65", "#81d4fa", "#ce93d8"];

  for(let i = 0; i < 40; i++){
    const confetti = document.createElement("div");
    confetti.classList.add("confetti");

    confetti.style.left = Math.random() * 100 + "vw";
    confetti.style.backgroundColor =
      colors[Math.floor(Math.random() * colors.length)];
    confetti.style.animationDuration = (Math.random() * 1 + 1) + "s";
    confetti.style.transform = `rotate(${Math.random() * 360}deg)`;

    document.body.appendChild(confetti);

    setTimeout(() => confetti.remove(), 2000);
  }

  // change button state
  const btn = e.target.querySelector("button[type='submit']");
  btn.innerText = "Booking...";
  btn.disabled = true;

  // submit form after celebration
  setTimeout(() => {
    e.target.submit();
  }, 900);
}
</script>

</body>
</html>
