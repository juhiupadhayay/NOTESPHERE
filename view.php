<?php
include 'db.php';

// DELETE LOGIC
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']); 
    $getFile = mysqli_query($conn, "SELECT file_name FROM materials WHERE id=$id");
    $fileData = mysqli_fetch_assoc($getFile);

    if ($fileData) {
        $filePath = "uploads/" . $fileData['file_name'];
        if (file_exists($filePath)) { unlink($filePath); }
        mysqli_query($conn, "DELETE FROM materials WHERE id=$id");
    }
    header("Location: view.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notesphere • Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            background: 
                radial-gradient(circle at 10% 20%, #e9d5ff, transparent 40%),
                radial-gradient(circle at 90% 10%, #ffe4c4, transparent 40%),
                radial-gradient(circle at 50% 90%, #d0f4de, transparent 40%),
                #f6f5ff;
            display: flex;
            justify-content: center;
            padding: 40px 20px;
        }

        .container { width: 100%; max-width: 1200px; }

        .header { text-align: center; margin-bottom: 40px; }
        .header h1 { font-size: 42px; font-weight: 700; margin: 0; color: #333; letter-spacing: -1.5px; }
        .header p { font-size: 16px; color: #666; margin-top: 5px; }

        /* --- Search & Filter Section --- */
        .controls {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
            margin-bottom: 50px;
        }

        #searchInput {
            width: 100%;
            max-width: 500px;
            padding: 15px 25px;
            border-radius: 50px;
            border: 1px solid rgba(255,255,255,0.5);
            background: rgba(255,255,255,0.4);
            backdrop-filter: blur(10px);
            outline: none;
            font-size: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.03);
            transition: 0.3s;
        }

        #searchInput:focus { background: #fff; box-shadow: 0 15px 35px rgba(0,0,0,0.08); }

        .filter-tabs { display: flex; gap: 10px; flex-wrap: wrap; justify-content: center; }
        .tab {
            padding: 8px 20px;
            background: rgba(255,255,255,0.5);
            border-radius: 50px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            transition: 0.3s;
            border: 1px solid transparent;
        }
        .tab.active, .tab:hover { background: #fff; border-color: #ffd6a5; }

        /* --- Grid & Cards --- */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
        }

        .card {
            background: rgba(255, 255, 255, 0.45);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 30px;
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.7);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.04);
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .card:hover { transform: translateY(-12px); box-shadow: 0 30px 60px rgba(0, 0, 0, 0.1); }

        .title { font-weight: 700; font-size: 22px; color: #222; margin-bottom: 15px; line-height: 1.2; }
        .meta { font-size: 14px; color: #555; margin-bottom: 10px; display: flex; align-items: center; gap: 10px; }

        .badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 10px;
        }

        .type-notes { color: #8b5cf6; background: #ede9fe; }
        .type-pyq { color: #f59e0b; background: #fef3c7; }
        .type-ppt { color: #ec4899; background: #fce7f3; }

        .actions { margin-top: 30px; display: flex; gap: 12px; }
        .actions a {
            flex: 1;
            text-decoration: none;
            padding: 14px;
            border-radius: 18px;
            font-size: 14px;
            font-weight: 600;
            text-align: center;
            transition: 0.3s;
        }

        .download { background: linear-gradient(135deg, #ffd6a5, #ffafcc); color: white; box-shadow: 0 10px 20px rgba(255, 175, 204, 0.4); }
        .delete { background: rgba(255, 255, 255, 0.6); color: #ff6b6b; }
        .download:hover { transform: scale(1.05); }
        .delete:hover { background: #fff; color: #ff3333; }

        .back { margin-top: 80px; text-align: center; }
        .back a {
            text-decoration: none;
            font-weight: 600;
            padding: 15px 40px;
            background: #fff;
            border-radius: 50px;
            color: #333;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            transition: 0.3s;
        }
        .back a:hover { transform: translateY(-3px); box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>Notesphere</h1>
        <p>Study smarter, together.</p>
    </div>

    <div class="controls">
        <input type="text" id="searchInput" placeholder="Search by topic, subject or unit...">
        <div class="filter-tabs">
            <div class="tab active" onclick="filterType('all')">All Resources</div>
            <div class="tab" onclick="filterType('notes')">Notes</div>
            <div class="tab" onclick="filterType('pyq')">PYQs</div>
            <div class="tab" onclick="filterType('ppt')">PPTs</div>
        </div>
    </div>

    <div class="grid" id="materialsGrid">
    <?php
    $result = mysqli_query($conn, "SELECT * FROM materials ORDER BY title ASC");
    while($row = mysqli_fetch_assoc($result)){
        $type = strtolower($row['material_type']);
        $badgeClass = "type-" . $type;
    ?>
        <div class="card" data-type="<?php echo $type; ?>">
            <div>
                <div class="title"><?php echo htmlspecialchars($row['title']); ?></div>
                <div class="meta">📘 <?php echo htmlspecialchars($row['subject']); ?></div>
                <div class="meta">📂 <?php echo htmlspecialchars($row['unit']); ?></div>
                <span class="badge <?php echo $badgeClass; ?>"><?php echo htmlspecialchars($row['material_type']); ?></span>
            </div>

            <div class="actions">
                <a class="download" href="uploads/<?php echo $row['file_name']; ?>" download>Download</a>
                <a class="delete" href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Pakka delete karna hai?')">Delete</a>
            </div>
        </div>
    <?php } ?>
    </div>

    <div class="back">
        <a href="index.php">← Back to Home</a>
    </div>
</div>

<script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let cards = document.querySelectorAll('.card');

        cards.forEach(card => {
            let text = card.innerText.toLowerCase();
            card.style.display = text.includes(filter) ? "flex" : "none";
        });
    });

    function filterType(type) {
        let cards = document.querySelectorAll('.card');
        let tabs = document.querySelectorAll('.tab');
        
        tabs.forEach(t => t.classList.remove('active'));
        event.target.classList.add('active');

        cards.forEach(card => {
            if (type === 'all' || card.getAttribute('data-type') === type) {
                card.style.display = "flex";
            } else {
                card.style.display = "none";
            }
        });
    }
</script>

</body>
</html>