<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: index.php");
    exit();
}

$file = "saved_codes.txt";

if(isset($_POST['save'])){
    $code = trim($_POST['code']);
    if($code !== ""){
        $time = date("Y-m-d H:i:s");
        $entry = "===== Saved at $time =====\n$code";
        file_put_contents($file, $entry."\n====END====\n", FILE_APPEND);
    }
    header("Location: dashboard.php");
    exit();
}

if(isset($_POST['delete'])){
    $indexToDelete = $_POST['delete'];
    $raw = file_get_contents($file);
    $entries = explode("\n====END====\n", trim($raw));
    if(isset($entries[$indexToDelete])){
        unset($entries[$indexToDelete]);
        file_put_contents($file, implode("\n====END====\n", $entries)."\n");
    }
    header("Location: dashboard.php");
    exit();
}

if(isset($_POST['delete_all'])){
    file_put_contents($file, "");
    header("Location: dashboard.php");
    exit();
}

if(isset($_POST['logout'])){
    session_destroy();
    header("Location: index.php");
    exit();
}

// Read saved codes
$raw = file_get_contents($file);
$entries = array_filter(explode("\n====END====\n", trim($raw)));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>
<style>
body { font-family: Arial,sans-serif; background:#f0f0f0; margin:0; padding:0; }
.container { width:60%; margin:50px auto; padding:20px; background:#fff; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1); }
textarea { width:100%; height:150px; padding:10px; margin-bottom:10px; }
button { padding:10px 15px; margin:5px 0; background:#4CAF50; color:white; border:none; cursor:pointer; }
button:hover { background:#45a049; }
.logout-btn { float:right; background:#555; color:white; padding:7px 15px; border:none; cursor:pointer; }
.logout-btn:hover { background:#333; }
.delete-all-btn { background:#ff6600; color:white; padding:7px 15px; border:none; cursor:pointer; margin-bottom:15px; }
.delete-all-btn:hover { background:#cc5200; }
/* .code-entry { background:#f9f9f9; padding:10px; margin-bottom:10px; white-space:pre-wrap; border:1px solid #ddd; border-radius:5px; position:relative; } */
.delete-btn { position:absolute; top:10px; right:10px; background:red; color:white; padding:5px 10px; border:none; cursor:pointer; }
.delete-btn:hover { background:darkred; }
.code-entry {
    background: #f9f9f9;
    padding: 10px;
    margin-bottom: 10px;
    white-space: pre-wrap;
    word-wrap: break-word;
    overflow-x: auto;
    border: 1px solid #ddd;
    border-radius: 5px;
    position: relative; /* Ye missing tha, is se delete button properly top-right me aayega */
}

textarea {
    width: 100%;
    height: 150px;
    padding: 10px;
    margin-bottom: 10px;
    white-space: pre-wrap;   /* line breaks visible */
    word-wrap: break-word;   /* break long lines */
}
</style>
</head>
<body>
<div class="container">
<h1>
Code Saver Dashboard
<form method="POST" style="display:inline;">
<button class="logout-btn" name="logout">Logout</button>
</form>
</h1>

<form method="POST">
<textarea name="code" placeholder="Paste your code here..." required></textarea>
<button name="save">Save Code</button>
</form>

<?php if(count($entries) > 0): ?>
<form method="POST">
<button class="delete-all-btn" name="delete_all" onclick="return confirm('Are you sure you want to delete all codes?');">Delete All</button>
</form>
<?php endif; ?>

<h2>Saved Code:</h2>

<?php foreach($entries as $index => $entry): ?>
<div class="code-entry">
<pre><?= htmlspecialchars(trim($entry)) ?></pre>
<form method="POST">
<button class="delete-btn" name="delete" value="<?= $index ?>" onclick="return confirm('Delete this code?');">X</button>
</form>
</div>
<?php endforeach; ?>

</div>
</body>
</html>