<?php
require '../../include/db_conn.php';
page_protect();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Gym | Detail Routine</title>
    <link rel="stylesheet" href="../../css/style.css" id="style-resource-5">
    <script type="text/javascript" src="../../js/Script.js"></script>
    <link rel="stylesheet" href="../../css/dashMain.css">
    <link rel="stylesheet" type="text/css" href="../../css/entypo.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <style>
        /* General Styles */
        body {
            font-size: 16px;
        }
        h2 {
            margin-top: 20px;
            margin-bottom: 20px;
            font-size: 24px;
            text-align: center;
        }
        .a1-btn {
            padding: 8px 16px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            font-size: 14px;
            transition-duration: 0.4s;
            margin-top: 20px;
            display: block;
            margin-left: 45%;
            margin-right: auto;
        }
        .a1-btn:hover {
            background-color: #0056b3;
        }

        /* Table Styles */
        table {
            width: 50%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #dee2e6;
            padding: 10px;
        }
        th {
            background-color: #063D69;
            color: white;
            font-size: 20px;
            text-align: center;
        }
        td {
            text-align: left;
        }

        /* Print Styles */
        @media print {
            body, table {
                font-family: Arial, sans-serif;
            }
            #print {
                padding: 20px;
                border: 1px solid #ccc;
                background-color: #fff;
            }
        }
    </style>
    <script>
       function myFunction() {
    var prt = document.getElementById("print");
    var WinPrint = window.open('', '', 'left=0,top=0,width=800,height=900,tollbar=0,scrollbars=0,status=0');

    // Write CSS styles
    WinPrint.document.write('<style>');
    WinPrint.document.write('body { font-family: Arial, sans-serif; }');
    WinPrint.document.write('#print { padding: 20px; border: 1px solid #ccc; background-color: #fff; }');
    // Add more CSS styles as needed
    WinPrint.document.write('</style>');

    // Write HTML content
    WinPrint.document.write('<div id="print">' + prt.innerHTML + '</div>');

    WinPrint.document.close();
    WinPrint.focus();
    WinPrint.print();
    WinPrint.close();

    setPageHeight("297mm");
    setPageWidth("210mm");
    setHtmlZoom(100);
    //window.location.replace("index.php?query=");
}

    </script>
</head>
<body class="page-body  page-fade" >
     <?php include('tp.php'); ?>
    	<div class="page-container">	
    <div class="main-content">
        <div class="row">
            <!-- Profile Info and Notifications -->
            <div class="col-md-6 col-sm-8 clearfix">
            </div>
            <!-- Raw Links -->
            <div class="col-md-6 col-sm-4 clearfix hidden-xs">
                <ul class="list-inline links-list pull-right">
                    <li>Welcome <?php echo $_SESSION['full_name']; ?></li>
                    <li><a href="logout.php">Log Out <i class="entypo-logout right"></i></a></li>
                </ul>
            </div>
        </div>
        <h2>Routine Detail</h2>
        <hr/>
        <?php
        $id = $_GET['id'];
        $sql = "Select * from timetable t Where t.tid=$id";
        $res = mysqli_query($con, $sql);
        if ($res) {
            $row = mysqli_fetch_array($res, MYSQLI_ASSOC);
        }
        ?>
        <div id="print">
            <table width="319" height="673" border="1" align="center">
                <tr>
                    <th height="87" colspan="2">Routine Name: <?php echo $row['tname']; ?></th>
                </tr>
                <tr>
                    <td width="186" height="70">Day 1:</td>
                    <td width="417"><?php echo $row['day1']; ?></td>
                </tr>
                <tr>
                    <td height="70">Day 2:</td>
                    <td><?php echo $row['day2']; ?></td>
                </tr>
                <tr>
                    <td height="70">Day 3:</td>
                    <td><?php echo $row['day3']; ?></td>
                </tr>
                <tr>
                    <td height="70">Day 4:</td>
                    <td><?php echo $row['day4']; ?></td>
                </tr>
                <tr>
                    <td height="70">Day 5:</td>
                    <td><?php echo $row['day5']; ?></td>
                </tr>
                <tr>
                    <td height="70">Day 6:</td>
                    <td><?php echo $row['day6']; ?></td>
                </tr>
            </table>
        </div>
        <input type="button" class="a1-btn a1-blue" value="PRINT ROUTINE" onclick="myFunction()">
    </div>
</div>
</body>
<?php include('footer.php'); ?>
</html>
