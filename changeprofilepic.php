<?php

require_once ('process/dbh.php');

$id = (isset($_GET['id']) ? $_GET['id'] : '');
$sql = "SELECT * from `employee` WHERE id=$id";
$result = mysqli_query($conn, $sql);

if($result){
    while($res = mysqli_fetch_assoc($result)){
        $firstname = $res['firstName'];
        $lastname = $res['lastName'];
        $pic = $res['pic'];
    }
}

?>

<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Change Profile Picture | Employee Management System</title>
    <!-- Icons font CSS-->
    <link href="vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">
    <link href="vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet" media="all">
    <!-- Font special for pages-->
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i,900,900i" rel="stylesheet">

    <!-- Vendor CSS-->
    <link href="vendor/select2/select2.min.css" rel="stylesheet" media="all">
    <link href="vendor/datepicker/daterangepicker.css" rel="stylesheet" media="all">

    <!-- Main CSS-->
    <link href="css/main.css" rel="stylesheet" media="all">
    <link rel="stylesheet" href="css/nav.css">
    <link rel="stylesheet" href="css/buttons.css">
    
    <style>
        .profile-pic-container {
            text-align: center;
            margin: 20px 0;
        }
        
        .current-pic {
            border: 3px solid #ddd;
            border-radius: 50%;
            padding: 5px;
            margin-bottom: 20px;
        }
        
        .file-input-wrapper {
            position: relative;
            display: inline-block;
            margin: 10px 0;
        }
        
        .file-input-wrapper input[type=file] {
            position: absolute;
            left: -9999px;
        }
        
        .file-input-wrapper label {
            background: #4CAF50;
            color: white;
            padding: 12px 24px;
            border-radius: 4px;
            cursor: pointer;
            display: inline-block;
            transition: background 0.3s;
        }
        
        .file-input-wrapper label:hover {
            background: #45a049;
        }
        
        .preview-container {
            margin: 20px 0;
            text-align: center;
        }
        
        .preview-image {
            max-width: 200px;
            max-height: 200px;
            border: 2px solid #ddd;
            border-radius: 10px;
            display: none;
        }
        
        .upload-btn {
            background: #2196F3;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
            transition: background 0.3s;
        }
        
        .upload-btn:hover {
            background: #1976D2;
        }
        
        .upload-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        
        .file-info {
            margin: 10px 0;
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <h1>Change Profile Picture</h1>
            <ul id="navli">
                <li><a class="homeblack" href="eloginwel.php?id=<?php echo $id?>">HOME</a></li>
                <li><a class="homeblack" href="myprofile.php?id=<?php echo $id?>">My Profile</a></li>
                <li><a class="homered" href="changeprofilepic.php?id=<?php echo $id?>">Change Picture</a></li>
                <li><a class="homeblack" href="applyleave.php?id=<?php echo $id?>">Apply Leave</a></li>
                <li><a class="homeblack" href="elogin.html">Log Out</a></li>
            </ul>
        </nav>
    </header>
    
    <div class="divider"></div>

    <div class="page-wrapper bg-blue p-t-100 p-b-100 font-robo">
        <div class="wrapper wrapper--w680">
            <div class="card card-1">
                <div class="card-heading"></div>
                <div class="card-body">
                    <h2 class="title">Change Profile Picture</h2>
                    
                    <div class="profile-pic-container">
                        <h3>Current Profile Picture</h3>
                        <img src="process/<?php echo $pic;?>" class="current-pic" height="150" width="150" alt="Current Profile Picture">
                        <p><strong><?php echo $firstname . ' ' . $lastname; ?></strong></p>
                    </div>
                    
                    <form action="process/updateprofilepic.php" method="POST" enctype="multipart/form-data" id="uploadForm">
                        <div class="input-group">
                            <p>Select New Profile Picture</p>
                            <div class="file-input-wrapper">
                                <input type="file" name="file" id="profilePic" accept="image/png,image/jpg,image/jpeg" required>
                                <label for="profilePic">Choose File</label>
                            </div>
                            <div class="file-info" id="fileInfo"></div>
                        </div>
                        
                        <div class="preview-container">
                            <img id="preview" class="preview-image" alt="Preview">
                        </div>
                        
                        <input type="hidden" name="id" value="<?php echo $id;?>">
                        
                        <div class="p-t-20">
                            <button class="btn btn-submit upload-btn" type="submit" name="updatepic" id="uploadBtn" disabled>Upload New Picture</button>
                        </div>
                    </form>
                    
                    <br>
                    <button class="btn btn--radius btn--green" onclick="window.location.href = 'myprofile.php?id=<?php echo $id?>';">Back to Profile</button>
                </div>
            </div>
        </div>
    </div>

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/select2/select2.min.js"></script>
    <script src="vendor/datepicker/moment.min.js"></script>
    <script src="vendor/datepicker/daterangepicker.js"></script>
    <script src="js/global.js"></script>
    <script src="js/ux.js"></script>
    
    <script>
        document.getElementById('profilePic').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('preview');
            const uploadBtn = document.getElementById('uploadBtn');
            const fileInfo = document.getElementById('fileInfo');
            
            if (file) {
                // Show file info
                const fileSize = (file.size / 1024 / 1024).toFixed(2);
                fileInfo.innerHTML = `Selected: ${file.name} (${fileSize} MB)`;
                
                // Validate file type
                const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
                if (!validTypes.includes(file.type)) {
                    fileInfo.innerHTML += '<br><span style="color: red;">Invalid file type. Please select PNG, JPG, or JPEG files only.</span>';
                    uploadBtn.disabled = true;
                    preview.style.display = 'none';
                    return;
                }
                
                // Validate file size (max 5MB)
                if (file.size > 5 * 1024 * 1024) {
                    fileInfo.innerHTML += '<br><span style="color: red;">File size too large. Please select a file smaller than 5MB.</span>';
                    uploadBtn.disabled = true;
                    preview.style.display = 'none';
                    return;
                }
                
                // Show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'inline-block';
                }
                reader.readAsDataURL(file);
                
                uploadBtn.disabled = false;
            } else {
                preview.style.display = 'none';
                uploadBtn.disabled = true;
                fileInfo.innerHTML = '';
            }
        });
    </script>
</body>
</html> 