<!-- ========================
     FILE 1: index.php
     ======================== -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Identity Portal – Tech Conference</title>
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
        .container {
            background: white;
            padding: 40px 50px;
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 420px;
        }
        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #4a4a4a;
        }
        label {
            display: block;
            margin: 15px 0 8px;
            font-weight: 600;
            color: #555;
        }
        input[type="text"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border 0.3s;
        }
        input[type="text"]:focus {
            outline: none;
            border-color: #667eea;
        }
        input[type="submit"] {
            margin-top: 25px;
            width: 100%;
            background: #667eea;
            color: white;
            padding: 14px;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }
        input[type="submit"]:hover {
            background: #5a67d8;
        }
        .note {
            font-size: 0.9em;
            color: #888;
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Digital Identity Portal</h1>
        <p style="text-align:center; color:#666; margin-bottom:30px;">
            Tech Conference 2026 Registration
        </p>
        
        <form action="profile.php" method="post">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required 
                   placeholder="e.g. codeNinja2026">
            
            <label for="job_title">Job Title</label>
            <input type="text" id="job_title" name="job_title" required 
                   placeholder="e.g. Senior Full-Stack Developer">
            
            <label for="fav_lang">Favorite Programming Language</label>
            <input type="text" id="fav_lang" name="fav_lang" required 
                   placeholder="e.g. PHP, Python, JavaScript">
            
            <input type="submit" value="Create My Digital Identity">
        </form>
        
        <div class="note">
            Data is sent securely via POST • No information appears in the URL
        </div>
    </div>
</body>
</html>