
<?php
require '../../include/db_conn.php';
page_protect();
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <title>Gym| View Plan</title>
    <link rel="stylesheet" href="../../css/style.css"  id="style-resource-5">
    <script type="text/javascript" src="../../js/Script.js"></script>
    <link rel="stylesheet" href="../../css/dashMain.css">
    <link rel="stylesheet" type="text/css" href="../../css/entypo.css">
	
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
	<style>
		body{
			font-size:14px;
		}
 				#button1, .a1-btn {
			width: 70px;
			background-color: #007bff; /* Blue color */
			border: none;
			color: white;
			padding: 12px 20px;
			text-align: center;
			text-decoration: none;
			display: inline-block;
			font-size: 16px;
			border-radius: 4px;
			cursor: pointer;
		}
		h3{
      color: blue;
 
      font-weight:bold;
      font-size:25px;
    }
		#button1:hover, .a1-btn:hover {
			background-color: #0056b3; /* Darker blue color */
		}

		#boxxe {
			width: 100%;
		}

		.page-container .sidebar-menu #main-menu li#planhassubopen > a {
    		background-color: #2b303a;
    		color: #ffffff;
		}

		.table {
			width: 100%;
			border-collapse: collapse;
			margin-bottom: 20px;
		}

		.table th, .table td {
			border: 1px solid #dee2e6;
			padding: 8px;
			text-align: left;
		}

		.table th {
			text-align:center;
			font-size:14px;
			background-color: #490262;
			color: #fff;
		}
		#button1 {
           
            background-color: #FF5733; /* Change button background color */
            border-color: #FF5733; /* Change button border color */
            color: #fff; /* Change button text color */
        }

        .a1-btn {
            margin-right: 5px; /* Adjust button margin */
        }

        .a1-btn.a1-blue {
		
            background-color: #0FB1E1; /* Change blue button background color */
            border-color: #3498DB; /* Change blue button border color */
        }

        .a1-btn.a1-orange {
            background-color: #F10D0D; /* Change orange button background color */
            border-color: #F39C12; /* Change orange button border color */
        }

        .a1-card-8 {
            border-radius: 10px; /* Add border radius to the card */
        }

        .a1-container {
            padding: 20px; /* Add padding to the container */
        }

        .table th, .table td {
            vertical-align: middle; /* Align table content vertically */
        }

        .table th {
            background-color: #2c3e50; /* Change table header background color */
            color: #fff; /* Change table header text color */
        }
	</style>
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

							<li>Welcome <?php echo $_SESSION['full_name']; ?> 
							</li>						
						
							<li>
								<a href="logout.php">
									Log Out <i class="entypo-logout right"></i>
								</a>
							</li>
						</ul>
						
					</div>
					
				</div>

		<h3>Manage Plan</h3>

		<hr />

		<table class="table table-bordered datatable" id="table-1" border=1>

			<thead>
				<tr>
					<th>S.No</th>
					<th>Plan ID</th>
					<th>Plan name</th>
					<th>Plan Details</th>
					<th>Months</th>
					<th>Rate</th>
					<th>Action</th>
				</tr>
			</thead>		
				<tbody>
					<?php


					$query  = "select * from plan where active='yes' ORDER BY amount DESC";
					//echo $query;
					$result = mysqli_query($con, $query);
					$sno    = 1;

					if (mysqli_affected_rows($con) != 0) {
					    while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
					        $msgid = $row['pid'];
					        
					        
					        echo "<tr><td>" . $sno . "</td>";
					        echo "<td>" . $row['pid'] . "</td>";
					        echo "<td>" . $row['planName'] . "</td>";
					        echo "<td width='380'>" . $row['description'] . "</td>";
					        echo "<td>" . $row['validity'] . "</td>";
					        echo "<td>" . $row['amount'] . "</td>";
					        
					        $sno++;
					        
							echo '<td><a href="edit_plan.php?id=' . $row['pid'] . '"><input type="button" class="a1-btn a1-blue" style="width:50%" value="Edit Plan"></a>';
							echo '<form action="del_plan.php" method="post" onSubmit="return ConfirmDelete();"><input type="hidden" name="name" value="' . $msgid . '"/><input type="submit" class="a1-btn a1-orange" style="width:50%;margin-top:5px;" value="Delete Plan"></form></td>';
							echo "</tr>";
							
							$msgid = 0;
					    }
					    
					}

					?>																
				</tbody>
		</table>


<?php include('footer.php'); ?>
    	</div>

    </body>
</html>



				
