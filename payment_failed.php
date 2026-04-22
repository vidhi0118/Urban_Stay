$subject = "⚠️ Payment Failed – Action Needed | Urban Stay";

$message = "
<div style='font-family:Poppins,Arial,sans-serif; background:#f9fafb; padding:25px;'>

  <div style='max-width:600px; margin:auto; background:#ffffff; border-radius:12px; padding:25px; box-shadow:0 4px 15px rgba(0,0,0,0.08);'>

    <!-- Header -->
    <h2 style='color:#d32f2f; margin-bottom:10px;'>Payment Failed ❌</h2>
    <p style='color:#555;'>Hi there,</p>

    <p style='color:#444;'>
      We attempted to process your payment for your booking, but unfortunately it was not successful.
    </p>

    <!-- Highlight Box -->
    <div style='background:#fdecea; padding:15px; border-left:4px solid #e53935; border-radius:8px; margin:20px 0;'>
      <b>Status:</b> Booking Not Confirmed ❌ <br>
      <b>Payment ID:</b> $payment_id <br>
      <b>Amount Attempted:</b> ₹ $total
    </div>

    <!-- Reasons -->
    <h4 style='margin-top:20px; color:#333;'>Possible Reasons:</h4>
    <ul style='color:#555; padding-left:18px;'>
      <li>Insufficient balance in your account</li>
      <li>Payment declined by your bank</li>
      <li>Network or timeout issue during transaction</li>
      <li>Incorrect card/UPI details</li>
    </ul>

    <!-- CTA -->
    <div style='text-align:center; margin:25px 0;'>
      <a href='http://localhost/yourproject/confirm_booking.php?retry=1'
         style='background:#2e7d32; color:#fff; padding:12px 22px; border-radius:8px; text-decoration:none; font-weight:600; display:inline-block;'>
         🔄 Try Payment Again
      </a>
    </div>

    <!-- Support -->
    <p style='color:#444;'>
      If the amount was deducted but your booking is not confirmed, please contact our support team immediately.
    </p>

    <div style='background:#f1f7ec; padding:12px; border-radius:8px; margin-top:10px;'>
      📧 Support Email: urbanstay@gmail.com <br>
      📞 Contact: +91 9876543210
    </div>

    <!-- Footer -->
    <hr style='margin:25px 0;'>

    <p style='font-size:13px; color:#777; text-align:center;'>
      This is an automated message from <b>Urban Stay</b>.<br>
      Please do not reply directly to this email.
    </p>

  </div>
</div>
";