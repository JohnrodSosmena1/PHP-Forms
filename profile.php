<!-- ========================
     FILE 2: profile.php
     ======================== -->
<?php
// OPTIMIZATION CHALLENGE – Block direct access
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Redirect back to the form if someone tries to open profile.php directly
    header("Location: index.php");
    exit();
}

// Grab the posted data safely
$username   = htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES, 'UTF-8');
$job_title  = htmlspecialchars($_POST['job_title'] ?? '', ENT_QUOTES, 'UTF-8');
$fav_lang   = htmlspecialchars($_POST['fav_lang'] ?? '', ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Digital Identity – Tech Conference</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #333;
        }
        .profile-card {
            background: white;
            padding: 50px 60px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.25);
            width: 100%;
            max-width: 460px;
            text-align: center;
        }
        .avatar {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #667eea, #f093fb);
            color: white;
            font-size: 42px;
            line-height: 100px;
            border-radius: 50%;
            margin: 0 auto 25px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }
        h1 {
            color: #4a4a4a;
            margin: 0 0 10px 0;
        }
        .tagline {
            color: #888;
            font-size: 1.1em;
            margin-bottom: 30px;
        }
        .info {
            background: #f8f9fa;
            padding: 18px 25px;
            border-radius: 12px;
            margin: 15px 0;
            text-align: left;
            font-size: 1.05em;
        }
        .info strong {
            color: #667eea;
            display: block;
            font-size: 0.95em;
            margin-bottom: 4px;
        }
        .back-btn {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 30px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .back-btn:hover {
            background: #5a67d8;
            transform: translateY(-3px);
        }
    </style>
</head>
<body>
    <div class="profile-card">
        <div class="avatar">
            <?php echo strtoupper(substr($username, 0, 1)); ?>
        </div>
        
        <h1><?php echo $username; ?></h1>
        <p class="tagline">Your Digital Identity has been created successfully!</p>
        
        <div class="info">
            <strong>Job Title</strong>
            <?php echo $job_title; ?>
        </div>
        
        <div class="info">
            <strong>Favorite Programming Language</strong>
            <?php echo $fav_lang; ?>
        </div>
        
        <a href="index.php" class="back-btn">← Register Another Attendee</a>
    </div>
</body>
</html>