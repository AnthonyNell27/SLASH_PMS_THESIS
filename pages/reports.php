<?php 
include '../includes/auth.php';
include '../includes/header.php';
include '../includes/db.php';

$io = isset($_GET['io']) ? $_GET['io'] : '1';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reports</title>
    <link rel="stylesheet" href="path_to_your_css_file.css">
    <style>
        .table th, .table td {
            width: calc(100% / 9);
            text-align: center;
        }
        .team-members {
            text-align: left;
        }
        #printButton {
            display: none;
        }
    </style>
</head>
<body>
    <div id="page-wrapper">
        <div class="container-fluid">
            <div class="col-md-12">
                <h4>List of Reports</h4>
                <hr style="border-bottom:1px solid black"></hr>
            </div>

            <div class="col-lg-12">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="report_type">Report Type:</label>
                            <select class="form-control" name="p_type" id="p_type" onchange="generateReports()" required>
                                <option value=""></option>
                                <option value="4">Projects Weekly report</option>
                                <option value="donna">Ms. Donna Report Log</option>
                                <option value="jovey">Ms. Jovey Report Log</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="date_from">Date From:</label>
                            <input type="date" class="form-control" id="date_from">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="date_to">Date To:</label>
                            <input type="date" class="form-control" id="date_to">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <button type="button" class="btn btn-primary" onclick="generateReports()">Generate</button>
                        <button type="button" class="btn btn-success" onclick="downloadExcel()">Download Excel</button>
                        <button type="button" id="printButton" class="btn btn-warning" onclick="printReport()">Print to PDF</button>
                    </div>
                </div>
                <br>

                <div class="panel panel-default">
                    <div class="panel-body">
                        <table id="reports" class="table table-bordered table-condensed">
                            <thead>
                                <tr id="heads"></tr>
                            </thead>
                            <tbody id="reportBody">
                                <?php include 'generate_reports.php'; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <?php include '../includes/add_modal.php'; ?>
            <div id="retCode1"></div>
        </div>

        <form id="excelForm" action="generate_excel.php" method="POST" style="display: none;">
            <textarea name="tableContent" id="tableContent"></textarea>
        </form>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
        <script>
            $(function() {
                $("#reports").dataTable({
                    "aaSorting": [[ 4, "desc" ]]
                });
            });

            function generateReports() {
                var reportType = $("#p_type").val();
                var fromDate = $("#date_from").val();
                var toDate = $("#date_to").val();

                if (reportType === "donna" || reportType === "jovey") {
                    $("#heads").html(
                        '<th class="text-center">Project ID</th>' +
                        '<th class="text-center">Project Name</th>' +
                        '<th class="text-center">Client</th>' +
                        '<th class="text-center">Description</th>' +
                        '<th class="text-center">Cost</th>' +
                        '<th class="text-center">Status</th>' +
                        '<th class="text-center">Progress</th>'
                    );
                } else if (reportType == "4") {
                    $("#heads").html(
                        '<th class="text-center">Account</th>' +
                        '<th class="text-center">Description</th>' +
                        '<th class="text-center">License</th>' +
                        '<th class="text-center">Progress</th>' +
                        '<th class="text-center">Remarks</th>' +
                        '<th class="text-center">Dates</th>'
                    );
                } else {
                    $("#heads").html(
                        '<th class="text-center">Report Type</th>' +
                        '<th class="text-center">Project Name</th>' +
                        '<th class="text-center">Client</th>' +
                        '<th class="text-center">Status</th>' +
                        '<th class="text-center">Project Manager</th>' +
                        '<th class="team-members">Team Project</th>'
                    );
                }

                $.ajax({
                    type: "GET",
                    url: "generate_reports.php",
                    data: { reportType: reportType, fromDate: fromDate, toDate: toDate },
                    success: function(data) {
                        $("#reportBody").html(data);
                        $("#printButton").show();
                    },
                    error: function(xhr, status, error) {
                        console.error("Error:", error);
                    }
                });
            }

            function downloadExcel() {
                var tableContent = $("#reports").clone().html();
                $("#tableContent").val(tableContent);
                $("#excelForm").submit();
            }

            function printReport() {
                var printContent = document.getElementById("reports").outerHTML;
                var originalContent = document.body.innerHTML;

                document.body.innerHTML = printContent;
                window.print();
                document.body.innerHTML = originalContent;
                location.reload();
            }
        </script>
    </div>
</body>
</html>

<?php
mysqli_close($conn);
?>
