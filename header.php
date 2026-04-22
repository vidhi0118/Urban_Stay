<!DOCTYPE html>
<html>
<head>
    <title>Admin Header</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .header {
            background: linear-gradient(135deg, #6c63ff, #8e79ff);
            color: white;
            padding: 20px 40px;
            position: relative;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .header h1 {
            margin: 0;
            font-size: 28px;
            letter-spacing: 1px;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.3);
        }

        /* Animated underline */
        .header h1::after {
            content: '';
            display: block;
            margin: 6px 0 0;
            width: 60px;
            height: 3px;
            background: rgba(255,255,255,0.7);
            border-radius: 2px;
            animation: slide 1.5s infinite alternate;
        }

        @keyframes slide {
            0% { width: 40px; opacity: 0.6; }
            50% { width: 80px; opacity: 1; }
            100% { width: 40px; opacity: 0.6; }
        }

      
    </style>
</head>

<body>
    <div class="header">
        <h1>Admin Panel Dashboard</h1>
       
    </div>
</body>
</html>
