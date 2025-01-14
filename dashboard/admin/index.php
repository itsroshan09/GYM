<?php
require '../../include/db_conn.php';
page_protect();


?>
<?php
$user_agent = $_SERVER['HTTP_USER_AGENT'];

if (strpos($user_agent, 'Mobile') !== false || strpos($user_agent, 'Android') !== false) {
    // The user is using a mobile device
    header("Location: no-access.php");
} else {
   
}
?>
<!DOCTYPE html>
<html lang="en">
<head> 

    
    <title>GOLD'S GYM | Dashboard </title>

    <link rel="stylesheet" href="../../css/style.css"  id="style-resource-5">
    <script type="text/javascript" src="../../js/Script.js"></script>
    <link rel="stylesheet" href="../../css/dashMain.css">
    <link rel="stylesheet" type="text/css" href="../../css/entypo.css">
     <style>
    	.page-container .sidebar-menu #main-menu li#dash > a {
    	background-color: #2b303a;
    	color: #ffffff;
		}
.side{
	background-color: white;
}
   /* Header Styles */
   header.logo-env {
            
            padding: 5px;
            text-align: center;
        }

        header.logo-env h1 {
            margin: 0;
            color: #ffffff;
        }

        /* Sidebar Styles */
        .side {
            background-color: white;
        }

        /* Main Content Styles */
        .main-content {
            padding: 20px;
        }

        /* Tiles Styles */
        .tile-stats {
            background-color: #f5f5f5;
            border-radius: 5px;
            padding: 20px;
            margin-bottom: 20px;
            text-align: center;
        }

        .tile-stats h2 {
            margin-top: 0;
			color: #ffffff;
        }

        .tile-stats .num {
            font-size: 24px;
            font-weight: bold;
            color: #333333;
        }

        /* Links List Styles */
        .links-list li {
            margin-left: 20px;
        }

        .links-list li a {
            color: #333333;
            text-decoration: none;
        }

        /* Footer Styles */
        footer {
            text-align: center;
            margin-top: 50px;
            padding: 20px 0;
            background-color: #f5f5f5;
        }
    </style>

</head>

    <body class="page-body  page-fade" >
	<?php include('tp.php'); ?>
    	<div class="page-container"  >	
	
		
	
			
    	
    	

    		<div class="main-content" style="background:#490262">
		
				<div class="row">
					
					<!-- Profile Info and Notifications -->
					<div class="col-md-6 col-sm-8 clearfix">	
							
					</div>
					
					
					<!-- Raw Links -->
					<div class="col-md-6 col-sm-4 clearfix hidden-xs">
						
						<ul class="list-inline links-list pull-right">

							<li style="color:white;font-size:20px;">Welcome <?php echo $_SESSION['full_name']; ?> 
							</li>					
						
							<li>
								<a href="logout.php">
									Log Out <i class="entypo-logout right"></i>
								</a>
							</li>
						</ul>
						
					</div>
					
				</div>
				
			<h2 style="background:#490262;color:white;">GOLD'S GYM Dashboard</h2>

			<hr>

			<div class="col-sm-3"><a href="revenue_month.php">			
				<div class="tile-stats tile-red">
					
						<div class="num" data-postfix="" data-duration="1500" data-delay="0">
						<h2>Income</h2>
						<?php
							date_default_timezone_set("Asia/Calcutta"); 
							$date  = date('Y-m');
							$query = "select * from enrolls_to WHERE  paid_date LIKE '$date%'";

							//echo $query;
							$result  = mysqli_query($con, $query);
							$revenue = 0;
							if (mysqli_affected_rows($con) != 0) {
							    while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
							    	$query1="select * from plan where pid='".$row['pid']."'";
							    	$result1=mysqli_query($con,$query1);
							    	if($result1){
							    		$value=mysqli_fetch_row($result1);
							        $revenue = $value[4] + $revenue;
							    	}
							    }
							}
							echo "".$revenue;
							?>
						</div>
				</div></a>
			</div>
			

			<div class="col-sm-3"><a href="table_view.php">			
				<div class="tile-stats tile-green">
					
						<div class="num" data-postfix="" data-duration="1500" data-delay="0">
						<h2>Total Members</h2>	
							<?php
							$query = "select COUNT(*) from users";

							$result = mysqli_query($con, $query);
							$i      = 1;
							if (mysqli_affected_rows($con) != 0) {
							    while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
							        echo $row['COUNT(*)'];
							    }
							}
							$i = 1;
							?>
						</div>
				</div></a>
			</div>	
				
			<div class="col-sm-3"><a href="over_members_month.php">			
				<div class="tile-stats tile-aqua">
					
						<div class="num" data-postfix="" data-duration="1500" data-delay="0">
						<h2>New Members</h2>
							<?php
							date_default_timezone_set("Asia/Calcutta"); 
							$date  = date('Y-m');
							$query = "select COUNT(*) from users WHERE joining_date LIKE '$date%'";

							//echo $query;
							$result = mysqli_query($con, $query);
							$i      = 1;
							if (mysqli_affected_rows($con) != 0) {
							    while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
							        echo $row['COUNT(*)'];
							    }
							}
							$i = 1;
							?>
						</div>
				</div></a>			
			</div>

			<div class="col-sm-3"><a href="view_plan.php">			
				<div class="tile-stats tile-blue">
					
						<div class="num" data-postfix="" data-duration="1500" data-delay="0">
						<h2>Available Plans</h2>	
							<?php
							$query = "select COUNT(*) from plan where active='yes'";

							//echo $query;
							$result  = mysqli_query($con, $query);
							$i = 1;
							if (mysqli_affected_rows($con) != 0) {
							    while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
							        echo $row['COUNT(*)'];
							    }
							}
							$i = 1;
							?>
						</div>
				</div></a>
			</div>
			

			
   
    	
</div>

  
    </body>
</html>
