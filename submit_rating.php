<?php
session_start();

$con = mysqli_connect("localhost","root","","pro1");

// Check connection
if(!$con){
    die("Database connection failed");
}

// Get data safely
$pg_id = $_POST['pg_id'] ?? '';
$booking_id = $_POST['booking_id'] ?? '';
$user_email = $_POST['user_email'] ?? '';
$rating = $_POST['rating'] ?? '';
$review = $_POST['review'] ?? '';

// Validate rating
if(empty($rating)){
    echo "<script>
    alert('Please select a rating ⭐');
    window.history.back();
    </script>";
    exit;
}

// Prevent duplicate rating
$check = mysqli_query($con, "SELECT * FROM rating 
WHERE BookingId='$booking_id' AND UserEmail='$user_email'");

if(mysqli_num_rows($check) > 0){
    echo "<script>
    alert('You have already rated this PG');
    window.location='user_dashboard.php';
    </script>";
    exit;
}

// Insert rating
$query = "INSERT INTO rating 
(BookingId, PGId, UserEmail, Rating, Review) 
VALUES ('$booking_id','$pg_id','$user_email','$rating','$review')";

$result = mysqli_query($con, $query);

// Load SweetAlert
echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";

if($result){
    echo "<script>
    Swal.fire({
        title: 'Thank You! 🎉',
        text: 'Your rating has been submitted successfully ⭐',
        icon: 'success',
        confirmButtonColor: '#3085d6'
    }).then(() => {
        window.location='user_dashboard.php';
    });
    </script>";
} else {
    echo "<script>
    Swal.fire({
        title: 'Error!',
        text: 'Something went wrong. Please try again.',
        icon: 'error'
    }).then(() => {
        window.history.back();
    });
    </script>";
}
?>