<?php
require '../../include/db_conn.php';
$month = $_GET['mm'];
$year = $_GET['yy'];

$query = "select DISTINCT u.userid,u.username,u.gender,u.mobile,
u.email,u.joining_date,a.state,a.city,
e.paid_date,e.expire,p.planName,p.amount,p.validity from users u 
INNER JOIN address a on u.userid=a.id 
INNER JOIN enrolls_to e on u.userid=e.uid
INNER JOIN plan p on p.pid=e.pid
where e.paid_date  like '".$year."-".$month."___'";

$res = mysqli_query($con, $query);

$output = "<tbody>";

$sno = 1;
$totalamount = 0;
if (mysqli_affected_rows($con) != 0) {
    $output .= "<thead>
                    <tr>
                        <th>Sl.No</th>
                        <th>Member ID</th>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>Gender</th>
                        <th>State</th>
                        <th>Paid Date</th>
                        <th>Expire Date</th>
                        <th>Plan Name</th>
                        <th>Amount</th>
                        <th>Validity</th>
                    </tr>
                </thead>";

    while ($row = mysqli_fetch_array($res, MYSQLI_ASSOC)) {
        $output .= "<tr>
                        <td>".$sno."</td>
                        <td>".$row['userid']."</td>
                        <td>".$row['username']."</td>
                        <td>".$row['mobile']."</td>
                        <td>".$row['gender']."</td>
                        <td>".$row['state']."</td>
                        <td>".$row['paid_date']."</td>
                        <td>".$row['expire']."</td>
                        <td>".$row['planName']."</td>
                        <td>".$row['amount']."</td>
                        <td>".$row['validity']." Month</td>
                    </tr>";
        $totalamount += $row['amount'];
        $sno++;
    }

    $monthName = date("F", mktime(0, 0, 0, $month, 10));

    $output .= "<tr><td colspan='11' align='center'><h3>Total Income on ".$monthName." is ".$totalamount."</h3></td></tr>";
} else {
    $monthName = date("F", mktime(0, 0, 0, $month, 10));
    $output .= "<tr><td colspan='11' align='center'><h2>No Data found On ".$monthName." ".$year."</h2></td></tr>";
}

$output .= "</tbody>";

echo $output;
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
</head>
<body>
<style>
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    th, td {
        padding: 8px;
        border: 1px solid #ccc;
        text-align: center;
    }

    th {
        background-color: #063D69;
		color:white;
    }

    th:first-child,
    td:first-child {
        text-align: left;
    }

    .total-row {
        font-weight: bold;
    }
</style>

</body>
</html>