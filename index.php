<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notesphere • Study Smarter</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; font-family: 'Poppins', sans-serif; }

        body {
            margin: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            /* Using the signature Mesh Gradient */
            background: 
                radial-gradient(circle at 15% 15%, #e9d5ff, transparent 45%),
                radial-gradient(circle at 85% 25%, #ffe4c4, transparent 45%),
                radial-gradient(circle at 50% 85%, #d0f4de, transparent 45%),
                #f6f5ff;
            overflow: hidden;
        }

        /* Branding Section */
        .hero {
            text-align: center;
            margin-bottom: 50px;
            animation: fadeInDown 0.8s ease;
        }

        .hero h1 {
            font-size: 64px;
            font-weight: 700;
            margin: 0;
            letter-spacing: -2px;
            color: #333;
        }

        .hero p {
            font-size: 18px;
            color: #666;
            margin-top: 5px;
        }

        /* Interactive Navigation Cards */
        .card-container {
            display: flex;
            gap: 30px;
            animation: fadeInUp 1s ease;
        }

        .action-card {
            width: 280px;
            padding: 45px 30px;
            border-radius: 35px;
            background: rgba(255, 255, 255, 0.45);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            text-align: center;
            text-decoration: none;
            color: #333;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .action-card:hover {
            transform: translateY(-15px);
            background: rgba(255, 255, 255, 0.65);
            box-shadow: 0 35px 70px rgba(0,0,0,0.1);
            border-color: rgba(255, 255, 255, 0.8);
        }

        .icon {
            font-size: 48px;
            margin-bottom: 20px;
            display: block;
        }

        .card-title {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 12px;
            display: block;
        }

        .card-desc {
            font-size: 14px;
            color: #777;
            line-height: 1.6;
        }

        /* Footer */
        footer {
            position: absolute;
            bottom: 30px;
            font-size: 11px;
            color: #aaa;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 650px) {
            .card-container { flex-direction: column; }
            .hero h1 { font-size: 48px; }
        }
    </style>
</head>
<body>

    <div class="hero">
        <h1>Notesphere</h1>
        <p>Study smarter, together.</p>
    </div>

    <div class="card-container">
        <a href="view.php" class="action-card">
            <span class="icon">📚</span>
            <span class="card-title">Library</span>
            <span class="card-desc">Browse sorted notes, PYQs, and PPTs effortlessly.</span>
        </a>

        <a href="upload.php" class="action-card">
            <span class="icon">✨</span>
            <span class="card-title">Upload</span>
            <span class="card-desc">Contribute your materials to the sphere and help others.</span>
        </a>
    </div>

    <footer>Designed for NIET Students</footer>

</body>
</html>