<center><h5><b>-- Project Progress --</b></h5></center>

<?php

$con = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$prog = $conn->query("SELECT * FROM project_progress NATURAL JOIN project_division WHERE project_id = '$id'");
while ($progress = $prog->fetch_assoc()) {
    $name = $progress['division'];
    $count = $progress['progress'];

    // Assign colors based on progress thresholds
    if ($count >= 1 && $count <= 50) {
        $color = '#FC7A57'; // Light Red-Orange for 1–50%
    } elseif ($count >= 51 && $count <= 75) {
        $color = '#FCD757'; // Yellow for 51–75%
    } elseif ($count >= 76 && $count <= 99) {
        $color = '#FBE474'; // Orange for 76–99%
    } elseif ($count == 100) {
        $color = 'rgba(153, 255, 153, 0.7)'; // Light Green for 100%
    } else {
        $color = 'rgba(120, 151, 239, 0.53)'; // Default color
    }

    $array[$id][] = '{"progress":"' . $count . '","name":"' . ucfirst($name) . '","color":"' . $color . '"}';
}

$prog2 = $conn->query("SELECT SUM(progress) as total FROM project_progress NATURAL JOIN project_division WHERE project_id = '$id'");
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