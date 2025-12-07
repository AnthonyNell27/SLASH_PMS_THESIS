<?php
// home.php
session_start();
// Include PHPMailer classes
require __DIR__ . '/../src/Exception.php';
require __DIR__ . '/../src/PHPMailer.php';
require __DIR__ . '/../src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Database connection
include '../includes/db.php';

// Function to send an email
function sendEmail($email, $projectName, $deadline, $isOverdue = false) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'Hermanbenamira33@gmail.com'; // Your Gmail address
        $mail->Password = 'nlng mzfb nddt agen'; // Use App Password here
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Recipients
        $mail->setFrom('your-email@gmail.com', 'Project Dashboard');
        $mail->addAddress($email); // Send to the project manager's email

        // Content
        $mail->isHTML(true);
        $mail->Subject = $isOverdue ? 'Project Overdue Notification' : 'Upcoming Project Deadline';
        $mail->Body = 'The project <b>' . htmlspecialchars($projectName) . '</b> is ' .
                      ($isOverdue ? 'overdue' : 'due on ' . htmlspecialchars($deadline)) .
                      '. Please take necessary actions.';

                      $mail->send();

                      // Set success message in session
                      $_SESSION['email_success'] = "Email sent successfully!";
                  } catch (Exception $e) {
                      error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
                  }
              }

// Query to get projects with deadlines
$query = mysqli_query($conn, "SELECT * FROM projects WHERE io = '1'");

while ($row = mysqli_fetch_assoc($query)) {
    $deadline = strtotime($row['deadline']);
    $currentDate = strtotime(date("Y-m-d"));
    $threeDaysBefore = strtotime("-3 days", $deadline);

    // Send email only if the project is 3 days before the deadline
    if ($threeDaysBefore <= $currentDate && $deadline >= $currentDate && $row['email_sent'] != date("Y-m-d")) {
        $projectManagerEmail = 'hermanbenamira21@gmail.com'; // Replace with actual email
        sendEmail($projectManagerEmail, $row['project'], date("F d, Y", $deadline));

        // Update email_sent column in the database to avoid duplicate emails
        $updateQuery = "UPDATE projects SET email_sent = '" . date("Y-m-d") . "' WHERE project_id = " . intval($row['project_id']);
        mysqli_query($conn, $updateQuery);
    }
}

// Fetch distinct years from projects table for the year filter
$yearsQuery = mysqli_query($conn, "SELECT DISTINCT YEAR(start_date) AS year FROM projects");
$years = [];
while ($row = mysqli_fetch_assoc($yearsQuery)) {
    $years[] = $row['year'];
}

// Set the selected year (default: current year)
$selectedYear = isset($_GET['year']) ? intval($_GET['year']) : date('Y');

// Fetch monthly revenue for the selected year including only ongoing and finished projects
$revenueQuery = "
    SELECT MONTH(start_date) AS month, 
           SUM(CAST(REPLACE(overall_cost, ',', '') AS DECIMAL(10, 2))) AS total_cost
    FROM projects
    WHERE YEAR(start_date) = $selectedYear
      AND io IN (1, 2) -- Include only ongoing and finished projects
    GROUP BY month
";

$revenueResult = mysqli_query($conn, $revenueQuery);

// Initialize array for monthly revenue and total revenue for the year
$monthlyRevenue = array_fill(1, 12, 0);
$totalYearlyRevenue = 0;

while ($row = mysqli_fetch_assoc($revenueResult)) {
    $month = intval($row['month']);
    $totalCost = floatval($row['total_cost']);
    $monthlyRevenue[$month] = $totalCost;
    $totalYearlyRevenue += $totalCost; // Accumulate total yearly revenue
}

// Number of projects per page
$projectsPerPage = 5;

// Determine the current page
if (isset($_GET['page_no']) && $_GET['page_no'] != "") {
    $pageNo = $_GET['page_no'];
} else {
    $pageNo = 1;
}

// Calculate offset for the SQL query
$offset = ($pageNo - 1) * $projectsPerPage;

// Query to get ongoing projects with pagination
$ongoingProjectsQuery = "
    SELECT project_id, project, deadline,
    CASE
        WHEN deadline < CURDATE() THEN 'Overdue'
        WHEN deadline >= CURDATE() AND deadline <= DATE_ADD(CURDATE(), INTERVAL 3 DAY) THEN 'Upcoming Due'
        ELSE 'On Time'
    END AS status
    FROM projects
    WHERE io = '1'
    ORDER BY start_date DESC
    LIMIT $offset, $projectsPerPage
";
$ongoingProjectsResult = mysqli_query($conn, $ongoingProjectsQuery);

// Get total count of ongoing projects to calculate total pages
$totalProjectsQuery = "SELECT COUNT(*) AS total FROM projects WHERE io = '1'";
$totalProjectsResult = mysqli_query($conn, $totalProjectsQuery);
$totalProjectsData = mysqli_fetch_assoc($totalProjectsResult);
$totalProjects = $totalProjectsData['total'];

// Calculate total pages
$totalPages = ceil($totalProjects / $projectsPerPage);


?>

<?php
// Get distinct years from the projects table
$yearsQuery = mysqli_query($conn, "SELECT DISTINCT YEAR(start_date) AS year FROM projects ORDER BY year DESC");
$projectYears = [];
while ($row = mysqli_fetch_assoc($yearsQuery)) {
    $projectYears[] = $row['year'];
}

// Get the selected year (default to current year)
$selectedStatusYear = isset($_GET['status_year']) ? intval($_GET['status_year']) : date('Y');

// Query for project status counts based on the selected year
if ($selectedStatusYear == date('Y')) {
    // Current year: fetch ongoing, completed, and canceled
    $statusCountsQuery = "
    SELECT 
        SUM(CASE WHEN io = 1 THEN 1 ELSE 0 END) AS ongoing,
        SUM(CASE WHEN io = 2 THEN 1 ELSE 0 END) AS completed,
        SUM(CASE WHEN io = 3 THEN 1 ELSE 0 END) AS canceled
    FROM projects
    WHERE YEAR(start_date) = $selectedStatusYear
      AND io IN (1, 2, 3) -- Ensure only valid io values are considered
";

} else {
    // Previous years: fetch only completed and canceled
    $statusCountsQuery = "
        SELECT 
            0 AS ongoing,
            SUM(CASE WHEN io = 2 THEN 1 ELSE 0 END) AS completed,
            SUM(CASE WHEN io = 3 THEN 1 ELSE 0 END) AS canceled
        FROM projects
        WHERE YEAR(start_date) = $selectedStatusYear
    ";
}

$statusCountsResult = mysqli_query($conn, $statusCountsQuery);
$statusCounts = mysqli_fetch_assoc($statusCountsResult);

// Prepare data for the chart
$projectStatusData = [
    'labels' => ['Ongoing', 'Completed', 'Canceled'],
    'data' => [
        intval($statusCounts['ongoing']),
        intval($statusCounts['completed']),
        intval($statusCounts['canceled'])
    ]
];
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Dashboard</title>
    <!-- Include Chart.js library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

    <style>

.success-message {
            display: inline-flex;
            align-items: center;
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            padding: 10px 15px;
            font-size: 1.1em;
            margin: 10px 0;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .success-message i {
            margin-right: 10px;
            font-size: 1.3em;
        }

/* Optional: Fade-in animation */
@keyframes fadeIn {
    0% { opacity: 0; transform: translateY(-10px); }
    100% { opacity: 1; transform: translateY(0); }
}
        :root {
            --container-width: 100%;
            --container-height: auto;
            --container-header-padding: 10px;
            --container-header-font-size: 1.2em;
            --container-body-padding: 10px;
            --container-margin-bottom: 15px;
            --side-container-size: 100%; /* Container width for side sections */
        }

        .container {
            width: var(--container-width);
            margin-bottom: var(--container-margin-bottom);
            border-radius: 8px; 
            border: 1px solid #a0a1a1;
            box-shadow: 6px 8px 4px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            padding: var(--container-body-padding);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative; /* For positioning the notification icon */
        }

        .side-container {
            width: var(--side-container-size);
            margin-bottom: var(--container-margin-bottom);
            border-radius: 8px;
            border: 1px solid #a0a1a1;
            box-shadow: 6px 8px 4px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            padding: var(--container-body-padding);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .container-header {
            background-color: #c0e1f7;
            color: solid black;
            padding: var(--container-header-padding);
            font-size: var(--container-header-font-size);
            text-align: center;
            position: relative;
        }

        .container-body {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            flex-grow: 1;
        }

        .charts-wrapper {
            display: flex;
            justify-content: space-around;
            align-items: center;
            width: 100%;
            flex-wrap: wrap; /* Ensure charts wrap on smaller screens */
        }

        .chart-container {
            text-align: center;
            margin: auto;
            padding: 10px;
            flex: 1;
            min-width: 250px; /* Ensure minimum width for charts */
        }

        canvas {
            display: block;
            margin: auto;
        }

        .timestamp {
            font-size: 1.1em;
            margin-bottom: 10px;
            text-align: center;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #91BBE1;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #91BBE1;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #c0e1f7;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #ddd;
        }
        .pagination a {
        padding: 8px 16px;
        background-color: #007bff;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        margin-left: 10px; /* Add space between buttons */
        }

        .pagination a:hover {
        background-color: #0056b3;
        }

        .revenue-total {
            font-size: 1.2em;
            font-weight: bold;
            margin-bottom: 10px;
            text-align: center;
            color: #333;
        }


    </style>
</head>
<body>

<!-- Success Message Section -->
<?php if (isset($_SESSION['email_success'])): ?>
    <div class="success-message">
        <i class="fas fa-check-circle"></i> 
        <?php echo $_SESSION['email_success']; ?>
    </div>
    <?php unset($_SESSION['email_success']); // Clear message after displaying ?>
<?php endif; ?>


<div class="row" style="display: flex; gap: 10px; flex-wrap: wrap;">
    <!-- Projects and Monthly Revenue Containers: Side-by-Side -->
    <div class="col-md-8" style="display: flex; gap: 10px; flex: 1;">
        <!-- Projects Container -->
        <div class="container project-container" style="width: 100%; height: 445px;">
            <div class="container-header">Projects</div>
            <div class="container-body">
                <div id="timestamp" class="timestamp"></div>
                <table>
                    <thead>
                        <tr>
                            <th>Project Name</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($row = mysqli_fetch_assoc($ongoingProjectsResult)) {
                            echo '<tr>';
                            echo '<td>' . htmlspecialchars($row['project']) . '</td>';
                            echo '<td><a href="index.php?page=project_detail&id=' . htmlspecialchars($row['project_id']) . '&action=view details" style="color:black">View Details</a></td>';
                            echo '</tr>';
                        }
                        ?>
                    </tbody>
                </table>

                <!-- Pagination -->
                <div class="pagination">
                    <?php if ($pageNo > 1) { ?>
                        <a href="?page_no=<?php echo $pageNo - 1; ?>">Previous</a>
                    <?php } ?>
                    <?php if ($pageNo < $totalPages) { ?>
                        <a href="?page_no=<?php echo $pageNo + 1; ?>">Next</a>
                    <?php } ?>
                </div>
            </div>
        </div>

        <div class="container project-container" style="width: 100%; height: 445px;">
    <div class="container-header">Monthly Revenue</div>
    <div class="container-body">
        <!-- Total Yearly Revenue Display -->
        <div class="revenue-total">
            Total Revenue for <?= $selectedYear ?>: 
            ₱<?= number_format($totalYearlyRevenue, 2) ?>
        </div>

        <!-- Year Filter -->
        <form method="GET" action="" style="margin-bottom: 10px;">
            <label for="year">Select Year:</label>
            <select name="year" id="year" onchange="this.form.submit()">
                <?php foreach ($years as $year): ?>
                    <option value="<?= $year ?>" <?= $year == $selectedYear ? 'selected' : '' ?>>
                        <?= $year ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>

        <!-- Revenue Chart -->
        <div style="width: 100%; height: 300px;">
            <canvas id="revenueChart" style="width: 100%; height: 100%;"></canvas>
        </div>
    </div>
    </div>
    </div>


    <div class="col-md-4" style="display: flex; flex-direction: column; gap: 10px;">
    <div class="side-container project-container" style="width: 100%; height: 400px;">
        <div class="container-header">Project Status</div>
        <div class="container-body">
            <div class="charts-wrapper">
                <div class="chart-container">
                <form method="GET" action="" style="margin-bottom: 10px; text-align: center;">
    <label for="status_year">Filter by Year:</label>
    <select name="status_year" id="status_year" onchange="this.form.submit()">
        <?php foreach ($projectYears as $year): ?>
            <option value="<?= $year ?>" <?= $year == $selectedStatusYear ? 'selected' : '' ?>>
                <?= $year ?>
            </option>
        <?php endforeach; ?>
    </select>
</form>
                    <canvas id="projectChart" width="300" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
        

            <!-- Data Analytics Container Spanning Both Bottom Columns -->
    <div style="display: flex; width: 100%; margin-top: 10px;">
        <div class="container project-container" style="width: 60%; height: 400px;">
            <div class="container-header">Data Analytics</div>
            <div class="container-body">
                <div class="chart-container" style="width: 100%; height: 100%;">
                    <canvas id="divisionProgressChart" width="940" height="310"></canvas>
                </div>
            </div>
        </div>



        <div class="side-container project-container" style="width: 34%; height: 400px;">
            <div class="container-header">Projects Created per Month</div>
            <div class="container-body">
                <div class="chart-container">
                    <canvas id="monthlyProjectsChart" width="300" height="350"></canvas>
                </div>
            </div>
        </div>
        </div>






<?php 
    // Query for completed projects count
    $completedProjectsCountQuery = mysqli_query($conn, "SELECT COUNT(*) AS count FROM projects WHERE io = '2'");
    $completedProjectsCountData = mysqli_fetch_assoc($completedProjectsCountQuery);
    $completedProjectsCount = $completedProjectsCountData['count'];

    // Query for ongoing projects count
    $ongoingProjectsCountQuery = mysqli_query($conn, "SELECT COUNT(*) AS count FROM projects WHERE io = '1'");
    $ongoingProjectsCountData = mysqli_fetch_assoc($ongoingProjectsCountQuery);
    $ongoingProjectsCount = $ongoingProjectsCountData['count'];

    // Query for canceled projects count
    $canceledProjectsCountQuery = mysqli_query($conn, "SELECT COUNT(*) AS count FROM projects WHERE io = '3'");
    $canceledProjectsCountData = mysqli_fetch_assoc($canceledProjectsCountQuery);
    $canceledProjectsCount = $canceledProjectsCountData['count'];

    // Query for division progress
$progressQuery = "
    SELECT p.project, d.division, SUM(pp.progress) AS total_progress
    FROM project_progress pp
    JOIN project_partition pp2 ON pp.pp_id = pp2.pp_id
    JOIN project_division d ON pp2.pd_id = d.pd_id
    JOIN projects p ON pp2.project_id = p.project_id
    WHERE p.io = '1' -- Filter for ongoing projects only
    GROUP BY p.project, d.division
    ORDER BY d.pd_id DESC
";

    $progressResult = mysqli_query($conn, $progressQuery);

    $progressData = [];
    $projectColors = []; 
    $divisions = []; 

    while ($row = mysqli_fetch_assoc($progressResult)) {
        $project = htmlspecialchars($row['project']);
        $division = htmlspecialchars($row['division']);
        $totalProgress = $row['total_progress'];

        if (!isset($progressData[$project])) {
            $progressData[$project] = [];
        }
        $progressData[$project][$division] = $totalProgress;

        if (!isset($projectColors[$project])) {
            $projectColors[$project] = sprintf('#%06X', mt_rand(0, 0xFFFFFF));
        }

        if (!in_array($division, $divisions)) {
            $divisions[] = $division;
        }
    }

    
    // Query for projects created per month
    $monthlyProjectsQuery = "
        SELECT DATE_FORMAT(start_date, '%Y-%m') AS month, COUNT(*) AS count
        FROM projects
        GROUP BY month
    ";
    $monthlyProjectsResult = mysqli_query($conn, $monthlyProjectsQuery);

    $monthlyLabels = [];
    $monthlyCounts = [];

    while ($row = mysqli_fetch_assoc($monthlyProjectsResult)) {
        $monthlyLabels[] = htmlspecialchars($row['month']);
        $monthlyCounts[] = $row['count'];
    }

    $radarChartData = [
        'labels' => $monthlyLabels,
        'datasets' => [
            [
                'label' => 'Projects Created per Month',
                'data' => $monthlyCounts,
                'borderColor' => 'rgba(75, 192, 192, 1)',
                'backgroundColor' => 'rgba(75, 192, 192, 0.2)',
                'fill' => true
            ]
        ]
    ];

    $pieChartData = [
        'labels' => ['Completed', 'Ongoing', 'Canceled'],
        'datasets' => [
            [
                'data' => [$completedProjectsCount, $ongoingProjectsCount, $canceledProjectsCount],
                'backgroundColor' => ['#36a2eb', '#ff6384', '#cc65fe']
            ]
        ]
    ];

    $barChartData = [];
    foreach ($progressData as $project => $divisionsData) {
        $dataset = [
            'label' => $project,
            'data' => [],
            'backgroundColor' => $projectColors[$project],
            'borderColor' => $projectColors[$project],
            'borderWidth' => 1
        ];
    
        // Use the divisions as they are in the order from the database
        foreach ($divisions as $division) {
            $dataset['data'][] = isset($divisionsData[$division]) ? $divisionsData[$division] : 0;
        }
    
        $barChartData[] = $dataset;
    }
?>
<script>

document.addEventListener('DOMContentLoaded', () => {
    const projectStatusData = <?php echo json_encode($projectStatusData); ?>;

    const projectChartCtx = document.getElementById('projectChart').getContext('2d');
    new Chart(projectChartCtx, {
        type: 'pie',
        data: {
            labels: projectStatusData.labels,
            datasets: [{
                data: projectStatusData.data,
                backgroundColor: ['#56F05E', '#E7E67D', '#E95F5B']
            }]
        },
        options: {
            plugins: {
                legend: {
                    display: true,
                    position: 'bottom',
                    labels: {
                        // Dynamically append counts to labels
                        generateLabels: function (chart) {
                            const data = chart.data;
                            return data.labels.map((label, index) => {
                                const value = data.datasets[0].data[index]; // Get the count for each status
                                return {
                                    text: `${label} (${value})`, // Append the count beside the label
                                    fillStyle: data.datasets[0].backgroundColor[index],
                                    hidden: chart.getDatasetMeta(0).data[index].hidden,
                                    index: index
                                };
                            });
                        }
                    }
                }
            }
        }
    });
});



    </script>
<script>
function updateTimestamp() {
    const now = new Date();
    const formattedDate = now.toLocaleDateString();
    const formattedTime = now.toLocaleTimeString();
    document.getElementById('timestamp').textContent = `Current Date & Time: ${formattedDate} ${formattedTime}`;
}

// Update the timestamp every second
setInterval(updateTimestamp, 1000);

// Initial call to set the timestamp immediately
updateTimestamp();
    
document.addEventListener('DOMContentLoaded', (event) => {

    // Radar Chart for Projects Created per Month
    const radarChartData = <?php echo json_encode($radarChartData); ?>;
    const monthlyProjectsCtx = document.getElementById('monthlyProjectsChart').getContext('2d');
    new Chart(monthlyProjectsCtx, {
        type: 'radar',
        data: radarChartData
    });

    // Line Chart for Data Analytics (Division Progress)
    // Initial setup for the "Data Analytics" chart
    // Updated order for the x-axis labels
    const updatedDivisions = [
        'Development', 
        'QA / iUAT', 
        'Presentation', 
        'UAT', 
        'POC - Installation/Deployment', 
        'POC - Production', 
        'Closed Sales', 
        'PO'
    ];

    const divisionCtx = document.getElementById('divisionProgressChart').getContext('2d');
    const barChartData = <?php echo json_encode($barChartData); ?>;

    let currentDatasetIndex = 0;

    // Initialize the Data Analytics chart with the reordered labels
    const dataAnalyticsChart = new Chart(divisionCtx, {
        type: 'line',
        data: {
            labels: updatedDivisions, // Use the reordered labels
            datasets: [barChartData[currentDatasetIndex]]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: {
                    ticks: {
                        autoSkip: false,
                        maxRotation: 45,
                        minRotation: 45
                    }
                },
                y: {
                    beginAtZero: true
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            }
        }
    });

    // Function to update the chart data every 5 seconds
    setInterval(() => {
        // Increment dataset index, loop back to the first dataset if we reach the end
        currentDatasetIndex = (currentDatasetIndex + 1) % barChartData.length;

        // Update the chart's datasets with the new project data
        dataAnalyticsChart.data.datasets = [barChartData[currentDatasetIndex]];

        // Refresh the chart to display the new data
        dataAnalyticsChart.update();
    }, 2000); // 5000 milliseconds = 3 seconds
});
document.addEventListener('DOMContentLoaded', () => {
    const revenueData = <?php echo json_encode(array_values($monthlyRevenue)); ?>;

    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: [
                'January', 'February', 'March', 'April', 'May', 'June',
                'July', 'August', 'September', 'October', 'November', 'December'
            ],
            datasets: [{
                label: 'Monthly Revenue',
                data: revenueData,
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Revenue (in php)'
                    }
                }
            }
        }
    });
});



</script>

</body>
</html>
