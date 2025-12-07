<?php
if (isset($_POST['tableContent'])) {
    $tableContent = $_POST['tableContent'];

    $filename = "report_" . date("YmdHis") . ".xls";
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=\"$filename\"");

    echo "<html><body><table border='1'>" . $tableContent . "</table></body></html>";
    exit;
}
?>
