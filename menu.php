<!DOCTYPE html>
<html>

<head>
    <title>Admin Menu</title>
    <style>
        body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(120deg, #89f7fe, #66a6ff);
    height: 100vh;
}

/* HEADER */
h1 {
    text-align: center;
    padding: 18px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    margin: 0;
    font-size: 22px;
    cursor: pointer;
    border-radius: 12px;
    letter-spacing: 1px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

/* SIDEBAR */
.menu-container {
    position: fixed;
    top: 0;
    right: 0;
    width: 330px;
    height: 100%;
    padding: 15px;

    /* GLASS EFFECT */
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);

    box-shadow: -5px 0 20px rgba(0,0,0,0.3);
    overflow-y: auto;
}

/* MENU LINKS */
.submenu a {
    display: block;
    padding: 15px;
    margin: 12px 0;
    text-decoration: none;
    color: #222;
    font-size: 16px;
    font-weight: 600;
    border-radius: 12px;

    background: rgba(255,255,255,0.6);
    backdrop-filter: blur(6px);

    box-shadow: 0 5px 15px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
}

/* 1 Dashboard */
.submenu:nth-child(1) a {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: #fff;
}

/* 2 User Approval */
.submenu:nth-child(2) a {
    background: linear-gradient(135deg, #43e97b, #38f9d7);
}

/* 3 Owner Approval */
.submenu:nth-child(3) a {
    background: linear-gradient(135deg, #30cfd0, #330867);
    color: #fff;
}

/* 4 User Detail */
.submenu:nth-child(4) a {
    background: linear-gradient(135deg, #f6d365, #fda085);
}

/* 5 Owner Detail */
.submenu:nth-child(5) a {
    background: linear-gradient(135deg, #ff9a9e, #fecfef);
}

/* 6 PG Approval */
.submenu:nth-child(6) a {
    background: linear-gradient(135deg, #a18cd1, #fbc2eb);
}

/* 7 Room Approval */
.submenu:nth-child(7) a {
    background: linear-gradient(135deg, #f093fb, #f5576c);
    color: #fff;
}

/* 8 Booking Detail */
.submenu:nth-child(8) a {
    background: linear-gradient(135deg, #5ee7df, #b490ca);
}

/* 9 Room Detail */
.submenu:nth-child(9) a {
    background: linear-gradient(135deg, #c3cfe2, #c3cfe2);
}

/* 10 Payment Detail */
.submenu:nth-child(10) a {
    background: linear-gradient(135deg, #11998e, #38ef7d);
    color: #fff;
}
/* HOVER EFFECT */
.submenu a:hover {
    transform: translateX(-10px) scale(1.05);
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: #fff;
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
}


.submenu:last-child a {
    background: linear-gradient(135deg,#ff416c,#ff4b2b);
    color: white;
}

/* BACK BUTTON */
input[type="button"] {
    margin: 15px auto;
    display: block;
    padding: 10px 20px;
    border-radius: 10px;
    border: none;
    background: linear-gradient(135deg,#333,#000);
    color: white;
    cursor: pointer;
    font-size: 15px;
    transition: 0.3s;
}

input[type="button"]:hover {
    transform: scale(1.05);
    background: linear-gradient(135deg,#000,#222);
}

/* SCROLLBAR */
.menu-container::-webkit-scrollbar {
    width: 6px;
}

.menu-container::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 10px;
}

.menu-container::-webkit-scrollbar-thumb:hover {
    background: #555;
}
    </style>
</head>

<body>
    <div class="menu-container">
        <input type="button" value="⬅ Back" onclick="parent.welcome.history.back()">

        <h1>📌 Menu</h1>

        <ul class="submenu">
            <a href="admin_dashboard.php" target="welcome">Dashboard</a>
        </ul>

        <ul class="submenu">
            <a href="approval.php" target="welcome">✅ User Approval</a>
        </ul>
        
        <ul class="submenu">
            <a href="owner_approval.php" target="welcome">✅ Owner Approval</a>
        </ul>

        <ul class="submenu">
            <a href="admin_users.php" target="welcome">👤 User Detail</a>
        </ul>

        <ul class="submenu">
            <a href="admin_owners.php" target="welcome">🧑‍💼 Owner Detail</a>
        </ul>

        <ul class="submenu">
            <a href="admin_pending_pgs.php" target="welcome">PG Approval</a>
        </ul>

        <ul class="submenu">
            <a href="admin_pending_rooms.php" target="welcome">Room Approval</a>
        </ul>

         <ul class="submenu">
            <a href="admin_bookings.php" target="welcome">📅 Booking Detail</a>
        </ul>

        <ul class="submenu">
            <a href="room.php" target="welcome">🛏️ Room Detail</a>
        </ul>

        <ul class="submenu">
            <a href="payment_list.php" target="welcome">💳 payment Detail</a>
        </ul>

        <ul class="submenu">
            <a href="logout.php" target="_top">🚪 Logout</a>
        </ul>
    </div>
</body>

<script src="jquery.min.js"></script>
<script>
    $(document).ready(function() {
        $("h1").click(function() {
            $(".submenu").slideToggle(3000);
        });
    });
</script>

</html>
