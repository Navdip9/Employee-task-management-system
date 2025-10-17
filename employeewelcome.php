<?php 
$id = (isset($_GET['id']) ? $_GET['id'] : '');
require_once ('process/dbh.php');

// Get employee information
$sql1 = "SELECT * FROM `employee` where id = '$id'";
$result1 = mysqli_query($conn, $sql1);
$employeen = mysqli_fetch_array($result1);
$empName = ($employeen['firstName']);
$empLastName = ($employeen['lastName']);
$empEmail = ($employeen['email']);
$empDept = ($employeen['dept']);
$empPic = ($employeen['pic']);

// Get current date and time
date_default_timezone_set('Asia/Kolkata');
$currentDate = date('l, F j, Y');
$currentTime = date('h:i A');



// Get employee's rank/points
$sqlRank = "SELECT points FROM rank WHERE eid = $id";
$resultRank = mysqli_query($conn, $sqlRank);
$rankData = mysqli_fetch_array($resultRank);
$empPoints = $rankData['points'];

// Get employee's salary
$sqlSalary = "SELECT total FROM salary WHERE id = $id";
$resultSalary = mysqli_query($conn, $sqlSalary);
$salaryData = mysqli_fetch_array($resultSalary);
$empSalary = $salaryData['total'];

// Get pending projects count
$sqlProjects = "SELECT COUNT(*) as pending FROM project WHERE eid = $id AND status = 'Due'";
$resultProjects = mysqli_query($conn, $sqlProjects);
$projectsData = mysqli_fetch_array($resultProjects);
$pendingProjects = $projectsData['pending'];

// Get leave requests count
$sqlLeave = "SELECT COUNT(*) as leave_count FROM employee_leave WHERE id = $id AND status = 'Pending'";
$resultLeave = mysqli_query($conn, $sqlLeave);
$leaveData = mysqli_fetch_array($resultLeave);
$pendingLeave = $leaveData['leave_count'];
?>

<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome | Employee Management System</title>
    <link rel="stylesheet" href="css/nav.css">
    <link rel="stylesheet" href="css/buttons.css">
    <link href="https://fonts.googleapis.com/css?family=Lobster|Montserrat" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Montserrat', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .welcome-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .welcome-header {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .welcome-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #ff6b6b, #4ecdc4, #45b7d1, #96ceb4);
        }

        .welcome-greeting {
            font-size: 2.5em;
            color: #333;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .welcome-subtitle {
            font-size: 1.2em;
            color: #666;
            margin-bottom: 30px;
        }

        .datetime-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            display: inline-block;
            margin-bottom: 20px;
        }

        .datetime-info i {
            margin-right: 8px;
            color: #667eea;
        }

        .profile-section {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 30px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .profile-pic {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 5px solid #fff;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            object-fit: cover;
        }

        .profile-info {
            text-align: left;
        }

        .profile-name {
            font-size: 1.8em;
            color: #333;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .profile-details {
            color: #666;
            margin-bottom: 5px;
        }

        .profile-details i {
            width: 20px;
            margin-right: 8px;
            color: #667eea;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            font-size: 2.5em;
            margin-bottom: 15px;
        }

        .stat-number {
            font-size: 2em;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #666;
            font-size: 0.9em;
        }

        .points-card .stat-icon { color: #ff6b6b; }
        .salary-card .stat-icon { color: #4ecdc4; }
        .projects-card .stat-icon { color: #45b7d1; }
        .leave-card .stat-icon { color: #96ceb4; }

        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .action-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 25px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        }

        .action-btn.secondary {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .action-btn.success {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .welcome-footer {
            text-align: center;
            color: rgba(255, 255, 255, 0.8);
            margin-top: 40px;
            font-size: 0.9em;
        }

        @media (max-width: 768px) {
            .welcome-container {
                padding: 10px;
            }
            
            .welcome-header {
                padding: 20px;
            }
            
            .welcome-greeting {
                font-size: 2em;
            }
            
            .profile-section {
                flex-direction: column;
                text-align: center;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
                align-items: center;
            }
        }

        .animate-fade-in {
            animation: fadeIn 1s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <h1>Welcome Back!</h1>
            <ul id="navli">
                <li><a class="homered" href="employeewelcome.php?id=<?php echo $id?>">WELCOME</a></li>
                <li><a class="homeblack" href="eloginwel.php?id=<?php echo $id?>">DASHBOARD</a></li>
                <li><a class="homeblack" href="myprofile.php?id=<?php echo $id?>">My Profile</a></li>
                <li><a class="homeblack" href="changeprofilepic.php?id=<?php echo $id?>">Change Picture</a></li>
                <li><a class="homeblack" href="empproject.php?id=<?php echo $id?>">My Projects</a></li>
                <li><a class="homeblack" href="applyleave.php?id=<?php echo $id?>">Apply Leave</a></li>
                <li><a class="homeblack" href="elogin.html">Log Out</a></li>
            </ul>
        </nav>
    </header>
    
    <div class="divider"></div>

    <div class="welcome-container animate-fade-in">
        <div class="welcome-header">
            <div class="welcome-greeting">
                Welcome back, <?php echo $empName; ?>! 👋
            </div>
            <div class="welcome-subtitle">
                We're glad to see you today. Here's what's happening with your account.
            </div>
            
            <div class="datetime-info">
                <i class="fas fa-calendar-alt"></i>
                <?php echo $currentDate; ?> | 
                <i class="fas fa-clock"></i>
                <?php echo $currentTime; ?>
            </div>

            <div class="profile-section">
                <img src="process/<?php echo $empPic;?>" alt="Profile Picture" class="profile-pic">
                <div class="profile-info">
                    <div class="profile-name"><?php echo $empName . ' ' . $empLastName; ?></div>
                    <div class="profile-details">
                        <i class="fas fa-envelope"></i><?php echo $empEmail; ?>
                    </div>
                    <div class="profile-details">
                        <i class="fas fa-building"></i><?php echo $empDept; ?> Department
                    </div>
                    <div class="profile-details">
                        <i class="fas fa-id-badge"></i>Employee ID: <?php echo $id; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card points-card">
                <div class="stat-icon">
                    <i class="fas fa-trophy"></i>
                </div>
                <div class="stat-number"><?php echo $empPoints; ?></div>
                <div class="stat-label">Performance Points</div>
            </div>

            <div class="stat-card salary-card">
                <div class="stat-icon">
                    <i class="fas fa-rupee-sign"></i>
                </div>
                <div class="stat-number">₹<?php echo number_format($empSalary); ?></div>
                <div class="stat-label">Total Salary</div>
            </div>

            <div class="stat-card projects-card">
                <div class="stat-icon">
                    <i class="fas fa-project-diagram"></i>
                </div>
                <div class="stat-number"><?php echo $pendingProjects; ?></div>
                <div class="stat-label">Pending Projects</div>
            </div>

            <div class="stat-card leave-card">
                <div class="stat-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-number"><?php echo $pendingLeave; ?></div>
                <div class="stat-label">Leave Requests</div>
            </div>
        </div>

        <div class="action-buttons">
            <a href="eloginwel.php?id=<?php echo $id?>" class="action-btn">
                <i class="fas fa-chart-line"></i>
                View Dashboard
            </a>
            <a href="myprofile.php?id=<?php echo $id?>" class="action-btn secondary">
                <i class="fas fa-user"></i>
                My Profile
            </a>
            <a href="empproject.php?id=<?php echo $id?>" class="action-btn success">
                <i class="fas fa-tasks"></i>
                My Projects
            </a>
            <a href="applyleave.php?id=<?php echo $id?>" class="action-btn">
                <i class="fas fa-calendar-plus"></i>
                Apply Leave
            </a>
        </div>

        <div class="welcome-footer">
            <p>Employee Management System | Have a productive day! 🌟</p>
        </div>
    </div>

    <script src="js/ux.js"></script>
    <script>
        // Add some interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            // Animate stat cards on scroll
            const statCards = document.querySelectorAll('.stat-card');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            });

            statCards.forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'all 0.6s ease';
                observer.observe(card);
            });
        });
    </script>
</body>
</html> 