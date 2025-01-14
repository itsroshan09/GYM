<?php
require '../../include/db_conn.php';
page_protect();
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <title>Gym | New Plan</title>
  
	<link rel="stylesheet" href="../../css/style.css"  id="style-resource-5">
    <script type="text/javascript" src="../../js/Script.js"></script>
    <link rel="stylesheet" href="../../css/dashMain.css">
    <link rel="stylesheet" type="text/css" href="../../css/entypo.css">
	
    <style>
        /* Sidebar menu item style */
        .page-container .sidebar-menu #main-menu li#planhassubopen > a {
            background-color: #2b303a;
            color: #ffffff;
        }
        
        /* Main content padding and heading style */
        .main-content {
            padding: 20px; /* Adjust as needed */
        }
        
        .main-content h3 {
            font-size: 24px;
            color: #333;
        }
        
        /* Card style for the form */
        .a1-card-8 {
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }
        
        /* Centering the form */
        .a1-container.a1-center {
            text-align: center;
        }
        
        /* Form input style */
        .a1-container input[type="text"],
        .a1-container input[type="number"] {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
            resize: vertical;
        }
        
        /* Form button style */
        .a1-btn {
            background-color: #4CAF50;
            color: white;
            padding: 14px 20px;
            margin: 8px 0;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: auto;
        }
        
        .a1-btn:hover {
            background-color: #45a049;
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

		<h3>Update Plan</h3>

		<hr />
		<?php
// Check if 'id' parameter is set in the URL
if(isset($_GET['id'])) {
    // Get the plan ID from the URL and sanitize it
    $id = mysqli_real_escape_string($con, $_GET['id']);
    
    // Construct the SQL query
    $sql = "SELECT * FROM plan WHERE pid='$id'";
    
    // Execute the query
    $res = mysqli_query($con, $sql);
    
    // Check if the query was successful
    if($res) {
        // Fetch the row from the result set
        $row = mysqli_fetch_array($res, MYSQLI_ASSOC);
    } else {
        // Handle the case when the query fails
        echo "Error: " . mysqli_error($con);
    }
} else {
    // Handle the case when 'id' parameter is not set
    echo "Error: Plan ID is not provided.";
}
?>

		
		<div class="a1-container a1-small a1-padding-32" style="margin-top:2px; margin-bottom:2px;">
        <div class="a1-card-8 a1-light-gray" style="width:600px; margin:0 auto;">
		<div class="a1-container a1-dark-gray a1-center">
        	<h6 style="background:#4E0669;color:white;padding:10px;font-size:20px;  ">PLAN UPDATE</h6>
        </div>
       <form id="form1" name="form1" method="post" class="a1-container" action="updateplan.php">
         <table width="100%" border="0" align="center">
         <tr>
           <td height="35"><table width="100%" border="0" align="center">
           	 <tr>
           	   <td height="35">PLAN ID:</td>
           	   <td height="35">
				<input type="text" name="planid" id="planID" readonly value='<?php echo $row['pid'] ?>'></td>
				
				
         	   </tr>
             <tr>
               <td height="35">PLAN NAME:</td>
               <td height="35"><input name="planname" id="planName" type="text" value='<?php echo $row['planName'] ?>'  size="40"></td>
             </tr>
             <tr>
               <td height="35">PLAN DESCRIPTION</td>
               <td height="35"><input type="text" name="desc" id="planDesc"  value='<?php echo $row['description'] ?>' size="40"></td>
             </tr>
             <tr>
               <td height="35">PLAN VALIDITY</td>
               <td height="35"><input type="number" name="planval" id="planVal" value='<?php echo $row['validity'] ?>' size="40"></td>
             </tr>
             
             <tr>
               <td height="35">PLAN AMOUNT:</td>
               <td height="35"><input type="text" name="amount" id="planAmnt" value='<?php echo $row['amount'] ?>'  size="40"></td>
             </tr>
             
            
             <tr>
             <tr>
               <td height="35">&nbsp;</td>
               <td height="35"><input class="a1-btn a1-blue" type="submit" name="submit" id="submit" value="UPDATE PLAN" style="background:green;" >
                 <input class="a1-btn a1-blue" type="reset" name="reset" id="reset" value="Reset"  style="background:red;"></td>
             </tr>
           </table></td>
         </tr>
         </table>
       </form>
    </div>
    </div>   
		
		

			<?php include('footer.php'); ?>
    	</div>

    </body>
</html>


