<?php
include '../includes/header.php';
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "slash_pms_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_GET['id'];
$prog = $conn->query("SELECT * FROM project_partition NATURAL JOIN project_division WHERE project_id = '$id'");
while ($progress = $prog->fetch_assoc()) {
    $name = $progress['division'];
    $pid = $progress['pp_id'];
    $prog3 = $conn->query("SELECT SUM(progress) as total_prog FROM project_progress WHERE pp_id = '$pid'");
    $row_prog = $prog3->fetch_assoc();
    if ($prog && $prog->num_rows > 0) {
        if ($row_prog['total_prog'] <= 50) {
            $color = 'rgba(251, 159, 118, 0.53)';
        } elseif ($row_prog['total_prog'] > 50) {
            $color = 'rgba(120, 151, 239, 0.53)';
        }
        $array[$id][] = '{"progress":' . '"' . $row_prog['total_prog'] . '"' . ',' . '"name":"' . ucfirst($name) . '"' . ',' . '"color":"' . $color . '"}';
    } else {
        $array[] = '{"progress":"0","name":"0"}';
    }
}

$prog2 = $conn->query("SELECT SUM(progress) as total FROM project_progress NATURAL JOIN project_partition WHERE project_id = '$id'");
$progress2 = $prog2->fetch_assoc();
$total = min($progress2['total'] / max($prog->num_rows, 1), 100);
$tots = number_format($total, 0);
$colors = 'rgba(0, 241, 5, 0.39)';

$data2 = ',{"progress":' . '"' . $tots . '"' . ',' . '"name":"Total"' . ',' . '"color":"' . $colors . '"}';

$data = implode(',', $array[$id]);

$conn->close();
?>

<div class="chartdiv" id="chartdiv<?php echo $id ?>" style="width:100%; height:300px;"></div>

<script>
var chart = AmCharts.makeChart("chartdiv<?php echo $id ?>", {
    "type": "serial",
    "theme": "none",
    "pathToImages": "http://localhost/new_admin/am_chart/images/export.png",
    "dataProvider": [<?php echo $data . $data2 ?>],
"valueAxes": [{
    "axisAlpha": 0,
    "position": "left",
    "title": "Progress (%)",
    "maximum": 100  // Ensure the graph never exceeds 100%
}],
    "startDuration": 1,
    "graphs": [{
        "balloonText": "<b>[[category]]: [[value]]%</b>",
        "colorField": "color",
        "fillAlphas": 0.9,
        "lineAlpha": 0.2,
        "type": "column",
        "valueField": "progress"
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
