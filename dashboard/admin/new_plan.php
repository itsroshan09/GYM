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
        h3{
      color: blue;
 
      font-weight:bold;
      font-size:25px;
    }
		 .entypo-menu {
            font-size: 16px;
        }
       
    	 .page-container .sidebar-menu #main-menu li#planhassubopen > a {
            background-color: #2b303a;
            color: #ffffff;
        }

        /* Profile and logout links */
        .list-inline.links-list.pull-right li {
            margin-left: 10px;
        }

        /* Form container */
        .a1-container {
            margin-top: 2px;
            margin-bottom: 2px;
        }

        /* Card styling */
        .a1-card-8 {
            width: 600px;
            margin: 0 auto;
        }

        /* Card header styling */
        .a1-card-8 .a1-container {
            background-color: #115B66; /* Dark grey */
            color: #ffffff; /* White text */
        }

        /* Form header styling */
        .a1-card-8 .a1-container h6 {
            margin: 0;
            padding: 10px;
        }

        /* Form input fields */
        .a1-card-8 input[type="text"],
        .a1-card-8 input[type="number"] {
            width: 100%;
            padding: 8px;
            margin: 5px 0;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
            resize: vertical;
        }

        /* Form submit button */
        .a1-card-8 input[type="submit"],
        .a1-card-8 input[type="reset"] {
            width: 30%;
            background-color: #4caf50; /* Green */
            color: white;
            padding: 14px 10px;
            margin: 8px 10px;
			text-align:center;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            float: left;
            transition: background-color 0.3s;
        }

        /* Form submit button on hover */
        .a1-card-8 input[type="submit"]:hover,
        .a1-card-8 input[type="reset"]:hover {
            background-color: #45a049; /* Darker green */
        }

        /* Clearfix for form buttons */
        .a1-card-8::after {
            content: "";
            clear: both;
            display: table;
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

		<h3>Create Plan</h3>

		<hr />
		
		<div class="a1-container a1-small a1-padding-32" style="margin-top:2px; margin-bottom:2px;">
        <div class="a1-card-8 a1-light-gray" style="width:600px; margin:0 auto;">
		<div class="a1-container a1-dark-gray a1-center">
        	<h2 style="background-color:#490262;padding:5px;">NEW PLAN DETAILS</h2>
        </div>
       <form id="form1" name="form1" method="post" class="a1-container" action="submit_plan_new.php" style="margin-top:-20px;">
         <table width="100%" border="0" align="center">
         <tr>
           <td height="35"><table width="100%" border="0" align="center">
           	 <tr>
           	   <td height="35">PLAN ID:</td>
           	   <td height="35"><?php
							function getRandomWord($len = 6)
							{
							    $word = array_merge(range('A', 'Z'));
							    shuffle($word);
							    return substr(implode($word), 0, $len);
							}

						?>
				<input type="text" name="planid" id="planID" readonly value="<?php echo getRandomWord(); ?>"></td>
         	   </tr>
             <tr>
               <td height="35">PLAN NAME:</td>
               <td height="35"><input name="planname" id="planName" type="text" placeholder="Enter plan name" size="40"></td>
             </tr>
             <tr>
               <td height="35">PLAN DESCRIPTION</td>
               <td height="35"><input type="text" name="desc" id="planDesc" placeholder="Enter plan description" size="40"></td>
             </tr>
             <tr>
               <td height="35">PLAN VALIDITY</td>
               <td height="35"><input type="number" name="planval" id="planVal" placeholder="Enter validity in months" size="40"></td>
             </tr>
             
             <tr>
               <td height="35">PLAN AMOUNT:</td>
               <td height="35"><input type="text" name="amount" id="planAmnt" placeholder="Enter plan amount" size="40"></td>
             </tr>
             
            
             <tr>
             <tr>
               <td height="35">&nbsp;</td>
               <td height="35"><input class="a1-btn a1-blue" type="submit" name="submit" id="submit" value="CREATE PLAN" >
                 <input class="a1-btn a1-blue" type="reset" name="reset" id="reset" value="RESET"></td>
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


