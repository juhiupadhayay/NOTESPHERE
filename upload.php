<?php
include 'db.php';

$success = false;

if (isset($_POST['upload'])) {
    $title    = mysqli_real_escape_string($conn, $_POST['title']);
    $subject  = mysqli_real_escape_string($conn, $_POST['subject']);
    $unit     = mysqli_real_escape_string($conn, $_POST['unit']);
    $type     = mysqli_real_escape_string($conn, $_POST['type']);

    $fileName = $_FILES['file']['name'];
    $tmpName  = $_FILES['file']['tmp_name'];

    if ($fileName != "") {
        if (move_uploaded_file($tmpName, "uploads/" . $fileName)) {
            mysqli_query($conn, 
                "INSERT INTO materials (title, subject, unit, material_type, file_name) 
                 VALUES ('$title','$subject','$unit','$type','$fileName')"
            );
            $success = true;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notesphere • Upload</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; font-family: 'Poppins', sans-serif; }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: 
                radial-gradient(circle at 20% 20%, #e9d5ff, transparent 45%),
                radial-gradient(circle at 80% 30%, #ffe4c4, transparent 45%),
                radial-gradient(circle at 50% 80%, #d0f4de, transparent 45%),
                #f6f5ff;
            padding: 40px 20px;
        }

        /* Glassmorphism Card Style */
        .card {
            width: 100%;
            max-width: 420px;
            padding: 40px;
            border-radius: 35px;
            background: rgba(255, 255, 255, 0.45);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.3);
            animation: fadeIn 0.8s ease;
        }

        h2 { margin: 0; font-size: 26px; font-weight: 700; color: #222; }
        .subtitle { margin-top: 5px; font-size: 13px; color: #555; margin-bottom: 25px; }

        input, select {
            width: 100%;
            padding: 14px;
            margin-top: 15px;
            border: none;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.7);
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);
            font-size: 14px;
            outline: none;
            transition: 0.3s;
        }

        input:focus, select:focus {
            background: rgba(255, 255, 255, 1);
            box-shadow: 0 0 0 2px #ffe4c4;
        }

        .upload-label {
            display: block;
            margin-top: 20px;
            padding: 30px;
            border: 2px dashed rgba(0, 0, 0, 0.1);
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.2);
            cursor: pointer;
            transition: 0.3s;
        }

        .upload-label:hover {
            background: rgba(255, 255, 255, 0.4);
            border-color: #ffafcc;
        }

        input[type="file"] { display: none; }

        button {
            margin-top: 25px;
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            color: white;
            background: linear-gradient(135deg, #ffd6a5, #ffafcc);
            box-shadow: 0 10px 25px rgba(255, 175, 204, 0.4);
            cursor: pointer;
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(255, 175, 204, 0.6);
        }

        /* Home Button at the bottom */
        .back-container {
            margin-top: 40px;
        }

        .home-link {
            text-decoration: none;
            color: #444;
            font-size: 14px;
            font-weight: 600;
            padding: 12px 35px;
            background: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(10px);
            border-radius: 50px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .home-link:hover {
            background: rgba(255, 255, 255, 0.8);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            color: #000;
        }

        .toast {
            position: fixed;
            top: 30px;
            right: 30px;
            background: #4ade80;
            color: white;
            padding: 15px 25px;
            border-radius: 15px;
            font-weight: 500;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            animation: slideIn 0.5s ease forwards;
            z-index: 1000;
        }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
    </style>
</head>
<body>

    <?php if($success): ?>
        <div class="toast" id="successToast">✨ Uploaded successfully!</div>
    <?php endif; ?>

    <div class="card">
        <h2>Notesphere</h2>
        <div class="subtitle">Study smarter, together.</div>

        <form method="post" enctype="multipart/form-data">
            <input type="text" name="title" placeholder="Topic Title" required>
            <input type="text" name="subject" placeholder="Subject Name" required>

            <select name="unit" required>
                <option value="" disabled selected>Select Unit</option>
                <option>Unit 1</option><option>Unit 2</option><option>Unit 3</option><option>Unit 4</option><option>Unit 5</option>
            </select>

            <select name="type" required>
                <option value="" disabled selected>Material Type</option>
                <option>Notes</option><option>PYQ</option><option>PPT</option>
            </select>

            <label class="upload-label" id="dropZone">
                <span id="fileText">📂 Click to browse or drag file</span>
                <input type="file" name="file" id="fileInput" required>
            </label>

            <button type="submit" name="upload">Upload to Sphere</button>
        </form>
    </div>

    <div class="back-container">
        <a href="index.php" class="home-link">← Home</a>
    </div>

    <script>
        const fileInput = document.getElementById('fileInput');
        const fileText = document.getElementById('fileText');
        const dropZone = document.getElementById('dropZone');

        fileInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                fileText.innerHTML = "📄 <b>" + this.files[0].name + "</b>";
                dropZone.style.borderColor = "#4ade80";
                dropZone.style.background = "rgba(74, 222, 128, 0.1)";
            }
        });

        const toast = document.getElementById('successToast');
        if (toast) {
            setTimeout(() => {
                toast.style.transition = "0.5s";
                toast.style.opacity = "0";
                setTimeout(() => toast.remove(), 500);
            }, 3500);
        }
    </script>
</body>
</html>