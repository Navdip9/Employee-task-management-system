<?php 
require_once ('process/dbh.php');

// Get current date and time
date_default_timezone_set('Asia/Kolkata');
$currentDate = date('l, F j, Y');
$currentTime = date('H:i A');

// Get system statistics
$sqlTotalEmployees = "SELECT COUNT(*) as total FROM employee";
$resultTotalEmployees = mysqli_query($conn, $sqlTotalEmployees);
$totalEmployees = mysqli_fetch_array($resultTotalEmployees)['total'];

$sqlActiveProjects = "SELECT COUNT(*) as total FROM project WHERE status = 'Due'";
$resultActiveProjects = mysqli_query($conn, $sqlActiveProjects);
$activeProjects = mysqli_fetch_array($resultActiveProjects)['total'];

$sqlPendingLeave = "SELECT COUNT(*) as total FROM employee_leave WHERE status = 'Pending'";
$resultPendingLeave = mysqli_query($conn, $sqlPendingLeave);
$pendingLeave = mysqli_fetch_array($resultPendingLeave)['total'];

$sqlTotalSalary = "SELECT SUM(total) as total FROM salary";
$resultTotalSalary = mysqli_query($conn, $sqlTotalSalary);
$totalSalary = mysqli_fetch_array($resultTotalSalary)['total'];

// Get top performing employees
$sqlTopEmployees = "SELECT id, firstName, lastName, points FROM employee, rank WHERE rank.eid = employee.id ORDER BY rank.points DESC LIMIT 5";
$resultTopEmployees = mysqli_query($conn, $sqlTopEmployees);

// Get recent activities (recent projects)
$sqlRecentProjects = "SELECT pname, duedate, status FROM project ORDER BY duedate DESC LIMIT 5";
$resultRecentProjects = mysqli_query($conn, $sqlRecentProjects);

// Get department distribution
$sqlDepartments = "SELECT dept, COUNT(*) as count FROM employee GROUP BY dept";
$resultDepartments = mysqli_query($conn, $sqlDepartments);
?>

<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Welcome | Employee Management System</title>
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
            max-width: 1400px;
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

        .admin-info {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
        }

        .admin-info h3 {
            margin: 0 0 10px 0;
            font-size: 1.3em;
        }

        .admin-info p {
            margin: 5px 0;
            opacity: 0.9;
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

        .employees-card .stat-icon { color: #ff6b6b; }
        .projects-card .stat-icon { color: #4ecdc4; }
        .leave-card .stat-icon { color: #45b7d1; }
        .salary-card .stat-icon { color: #96ceb4; }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }

        .content-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .content-card h3 {
            color: #333;
            margin-bottom: 20px;
            font-size: 1.3em;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }

        .top-employee {
            display: flex;
            align-items: center;
            padding: 10px;
            margin-bottom: 10px;
            background: #f8f9fa;
            border-radius: 8px;
            transition: background 0.3s ease;
        }

        .top-employee:hover {
            background: #e9ecef;
        }

        .rank-number {
            background: #667eea;
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 15px;
        }

        .employee-info {
            flex: 1;
        }

        .employee-name {
            font-weight: 600;
            color: #333;
        }

        .employee-points {
            color: #666;
            font-size: 0.9em;
        }

        .project-item {
            padding: 10px;
            margin-bottom: 10px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }

        .project-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .project-details {
            color: #666;
            font-size: 0.9em;
        }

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

        .action-btn.warning {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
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
            
            .content-grid {
                grid-template-columns: 1fr;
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
            <h1>Admin Welcome</h1>
            <ul id="navli">
                <li><a class="homered" href="adminwelcome.php">WELCOME</a></li>
                <li><a class="homeblack" href="aloginwel.php">DASHBOARD</a></li>
                <li><a class="homeblack" href="addemp.php">Add Employee</a></li>
                <li><a class="homeblack" href="viewemp.php">View Employee</a></li>
                <li><a class="homeblack" href="assign.php">Assign Project</a></li>
                <li><a class="homeblack" href="assignproject.php">Project Status</a></li>
                <li><a class="homeblack" href="salaryemp.php">Salary Table</a></li>
                <li><a class="homeblack" href="empleave.php">Employee Leave</a></li>
                <li><a class="homeblack" href="alogin.html">Log Out</a></li>
            </ul>
        </nav>
    </header>
    
    <div class="divider"></div>

    <div class="welcome-container animate-fade-in">
        <div class="welcome-header">
            <div class="welcome-greeting">
                Welcome to Admin Panel! 👨‍💼
            </div>
            <div class="welcome-subtitle">
                Manage your organization efficiently with comprehensive tools and insights.
            </div>
            
            <div class="datetime-info">
                <i class="fas fa-calendar-alt"></i>
                <?php echo $currentDate; ?> | 
                <i class="fas fa-clock"></i>
                <?php echo $currentTime; ?>
            </div>

            <div class="admin-info">
                <h3><i class="fas fa-shield-alt"></i> System Administrator</h3>
                <p><i class="fas fa-cog"></i> Full system access and control</p>
                <p><i class="fas fa-users"></i> Manage all employees and projects</p>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card employees-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number"><?php echo $totalEmployees; ?></div>
                <div class="stat-label">Total Employees</div>
            </div>

            <div class="stat-card projects-card">
                <div class="stat-icon">
                    <i class="fas fa-project-diagram"></i>
                </div>
                <div class="stat-number"><?php echo $activeProjects; ?></div>
                <div class="stat-label">Active Projects</div>
            </div>

            <div class="stat-card leave-card">
                <div class="stat-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-number"><?php echo $pendingLeave; ?></div>
                <div class="stat-label">Pending Leave Requests</div>
            </div>

            <div class="stat-card salary-card">
                <div class="stat-icon">
                    <i class="fas fa-rupee-sign"></i>
                </div>
                <div class="stat-number">₹<?php echo number_format($totalSalary); ?></div>
                <div class="stat-label">Total Salary Budget</div>
            </div>
        </div>

        <div class="content-grid">
            <div class="content-card">
                <h3><i class="fas fa-trophy"></i> Top Performing Employees</h3>
                <?php 
                $rank = 1;
                while ($employee = mysqli_fetch_assoc($resultTopEmployees)) {
                    echo '<div class="top-employee">';
                    echo '<div class="rank-number">' . $rank . '</div>';
                    echo '<div class="employee-info">';
                    echo '<div class="employee-name">' . $employee['firstName'] . ' ' . $employee['lastName'] . '</div>';
                    echo '<div class="employee-points">' . $employee['points'] . ' points</div>';
                    echo '</div>';
                    echo '</div>';
                    $rank++;
                }
                ?>
            </div>

            <div class="content-card">
                <h3><i class="fas fa-tasks"></i> Recent Projects</h3>
                <?php 
                while ($project = mysqli_fetch_assoc($resultRecentProjects)) {
                    echo '<div class="project-item">';
                    echo '<div class="project-name">' . $project['pname'] . '</div>';
                    echo '<div class="project-details">';
                    echo '<i class="fas fa-calendar"></i> Due: ' . $project['duedate'] . ' | ';
                    echo '<i class="fas fa-info-circle"></i> Status: ' . $project['status'];
                    echo '</div>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>

        <div class="action-buttons">
            <a href="aloginwel.php" class="action-btn">
                <i class="fas fa-chart-line"></i>
                View Dashboard
            </a>
            <a href="addemp.php" class="action-btn secondary">
                <i class="fas fa-user-plus"></i>
                Add Employee
            </a>
            <a href="viewemp.php" class="action-btn success">
                <i class="fas fa-users"></i>
                View Employees
            </a>
            <a href="assign.php" class="action-btn warning">
                <i class="fas fa-tasks"></i>
                Assign Projects
            </a>
            <a href="empleave.php" class="action-btn">
                <i class="fas fa-calendar-check"></i>
                Manage Leave
            </a>
        </div>

        <div class="welcome-footer">
            <p>Employee Management System | Admin Control Panel | Have a productive day! 🌟</p>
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