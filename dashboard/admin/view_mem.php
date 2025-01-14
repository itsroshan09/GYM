<?php
require '../../include/db_conn.php';
page_protect();
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <title>Gym | Member View</title>
    <link rel="stylesheet" href="../../css/style.css"  id="style-resource-5">
    <script type="text/javascript" src="../../js/Script.js"></script>
    <link rel="stylesheet" href="../../css/dashMain.css">
    <link rel="stylesheet" type="text/css" href="../../css/entypo.css">
	
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
	
	<style>
		  h3{
      color: blue;
    
      font-weight:bold;
      font-size:25px;
    }
 #button1 {
            width: 126px;
        }
        .page-container .sidebar-menu #main-menu li#hassubopen > a {
            background-color: #2b303a; /* Changed background color */
            color: #ffffff;
        }
	
        body {
            background-color: #f0f2f5; 
			font-size:14px;/* Changed overall background color */
        }
        .main-content {
            background-color: #ffffff; /* Changed main content background color */
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Added box shadow for better look */
        }
        .table {
            background-color: #fff; /* Changed table background color */
            border-radius: 5px;
            overflow: hidden; /* Added overflow property */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Added box shadow for better look */
        }
        .table thead th {
            background-color: #490262;
			color:white; 
			text-align:center;/* Changed table header background color */
        }
        .btn-container {
            display: flex;
            justify-content: space-between;
        }
        .btn-container form {
            margin-right: 5px;
        }
        .btn {
            width: 80px; /* Change the width as needed */
            border-radius: 5px; /* Rounded corners */
            margin-bottom: 5px; /* Add margin between buttons */
            transition: all 0.3s; /* Added transition for smooth hover effect */
        }

        .btn:hover {
          
            opacity: 0.8; /* Reduced opacity on hover for better visual feedback */
        }

        .btn.btn-info {
            background-color: #3498db; /* Blue background color for View History button */
        }

        .btn.btn-warning {
            background-color: #f39c12; /* Orange background color for Edit button */
        }

        .btn.btn-danger {
            background-color: #e74c3c; /* Red background color for Delete button */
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

		<h3>Edit Member</h3>

		<hr />
		
		<table class="table table-bordered datatable" id="table-1" border=1>
			<thead>
				<tr><h2>
					<th>Sl.No</th>
					<th>Membership Expiry</th>
					<th>Member ID</th>
					<th>Name</th>
					<th>Contact</th>
					<th>E-Mail</th>
					<th>Gender</th>
					<th>Join Date</th>
					<th>Action</th></h2>
				</tr>
			</thead>
				<tbody>

						<?php
							$query  = "select * from users ORDER BY joining_date";
							//echo $query;
							$result = mysqli_query($con, $query);
							$sno    = 1;

							if (mysqli_affected_rows($con) != 0) {
							    while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
							        $uid   = $row['userid'];
							        $query1  = "select * from enrolls_to WHERE uid='$uid' AND renewal='yes'";
							        $result1 = mysqli_query($con, $query1);
							        if (mysqli_affected_rows($con) == 1) {
							            while ($row1 = mysqli_fetch_array($result1, MYSQLI_ASSOC)) {
							                
							                echo "<tr><td>".$sno."</td>";

							                echo "<td>" . $row1['expire'] . "</td>";
							                
							                echo "<td>" . $row['userid'] . "</td>";

							                echo "<td>" . $row['username'] . "</td>";

							                echo "<td>" . $row['mobile'] . "</td>";

							                echo "<td>" . $row['email'] . "</td>";

							                echo "<td>" . $row['gender'] . "</td>";

							                echo "<td>" . $row['joining_date'] ."</td>";
							                
											$sno++;
											echo "<td><div class='btn-container'>";
											echo "<form action='read_member.php' method='post'>
													<input type='hidden' name='name' value='" . $uid . "'/>
													<button type='submit' class='btn btn-info'>View History</button>
												  </form>";
											echo "<form action='edit_member.php' method='post'>
													<input type='hidden' name='name' value='" . $uid . "'/>
													<button type='submit' class='btn btn-warning'>Edit</button>
												  </form>";
											echo "<form action='del_member.php' method='post' onsubmit='return ConfirmDelete()'>
													<input type='hidden' name='name' value='" . $uid . "'/>
													<button type='submit' class='btn btn-danger'>Delete</button>
												  </form>";
											echo "</div></td></tr>";
											$msgid = 0;
											
							            }
							        }
							    }
							}
						?>									
					</tbody>
				</table>

<script>
	
	function ConfirmDelete(name){
	
    var r = confirm("Are you sure! You want to Delete this User?");
    if (r == true) {
       return true;
    } else {
        return false;
    }
}

</script>

			<?php include('footer.php'); ?>
    	</div>
    </body>
</html>





