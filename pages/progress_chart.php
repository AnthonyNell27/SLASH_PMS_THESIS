<style>
    .chartdiv {
        background: #f3f3f3;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }
    .amcharts-chart-div a {
        display: none !important;
    }
</style>

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "slash_pms_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = isset($_GET['id']) ? $_GET['id'] : null;
$array = [];

$prog = $conn->query("SELECT * FROM project_partition NATURAL JOIN project_division WHERE project_id = '$id'");
while ($progress = $prog->fetch_assoc()) {
    $name = $progress['division'];
    $pid = $progress['pp_id'];
    $prog3 = $conn->query("SELECT SUM(progress) as total_prog FROM project_progress WHERE pp_id = '$pid'");
    $row_prog = $prog3->fetch_assoc();
    $total_prog = isset($row_prog['total_prog']) ? $row_prog['total_prog'] : 0;
    $total_prog = min($total_prog, 100); // Cap progress at 100%

    // Assign colors based on progress thresholds
    if ($total_prog >= 1 && $total_prog <= 50) {
        $color = '#FC7A57'; // Light Red-Orange for 1–50%
    } elseif ($total_prog >= 51 && $total_prog <= 75) {
        $color = '#FCD757'; // Yellow for 51–75%
    } elseif ($total_prog >= 76 && $total_prog <= 99) {
        $color = '#FBE474'; // Orange for 76–99%
    } elseif ($total_prog == 100) {
        $color = 'rgba(153, 255, 153, 0.7)'; // Light Green for 100%
    } else {
        $color = 'rgba(120, 151, 239, 0.53)'; // Default color (if no progress)
    }

    $array[$id][] = '{"progress":"' . $total_prog . '","name":"' . ucfirst($name) . '","color":"' . $color . '"}';
}

// Total progress calculation remains the same
$prog2 = $conn->query("SELECT SUM(progress) as total FROM project_progress NATURAL JOIN project_partition WHERE project_id = '$id'");
$progress2 = $prog2->fetch_assoc();
$total = min($progress2['total'] / max($prog->num_rows, 1), 100);
$tots = number_format($total, 0);
$colors = 'rgba(0, 241, 5, 0.39)';

$data2 = ',{"progress":"' . $tots . '","name":"Total","color":"' . $colors . '"}';
$data = isset($array[$id]) ? implode(',', $array[$id]) : '';

$conn->close();
?>
<div class="chartdiv" id="chartdiv<?php echo $id ?>" style="width:100%; height:300px;"></div>

<script>
var chart = AmCharts.makeChart("chartdiv<?php echo $id ?>", {
    "type": "serial",
    "theme": "none",
    "dataProvider": [<?php echo $data . $data2 ?>],
    "valueAxes": [{
        "axisAlpha": 0,
        "position": "left",
        "title": "Progress (%)",
        "maximum": 100
    }],
    "startDuration": 1,
    "graphs": [{
        "balloonText": "<b>[[category]]: [[value]]%</b>",
        "colorField": "color",
        "fillAlphas": 0.9,
        "lineAlpha": 0.2,
        "type": "column",
        "valueField": "progress",
        "labelText": "[[progress]]%",
        "labelPosition": "inside"
    }],
    "chartCursor": {
        "categoryBalloonEnabled": false,
        "cursorAlpha": 0,
        "zoomable": false
    },
    "categoryField": "name",
    "categoryAxis": {
        "gridPosition": "start",
        "labelRotation": 50,
        "title": "Divisions"
    },
});
</script>
