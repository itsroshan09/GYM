<?php
require '../../include/db_conn.php';
page_protect();

$uid=0;
$uname=0;
$udob=0;
$ujoin=0;
$ugender=0;
$cal="";
$hei="";
$wei="";
$fa="";
$remar="";

if(isset($_POST['submit'])){
	$calorie=$_POST['calorie'];
	$height=$_POST['height'];
	$weight=$_POST['weight'];
	$fat=$_POST['fat'];
	$remarks=$_POST['remarks'];
	$userid=$_POST['usrid'];

	$query="update health_status set calorie='".$calorie."', height='".$height."',weight='".$weight."',fat='".$fat."',remarks='".$remarks."' where uid='".$userid."'";

	if(mysqli_query($con,$query)){
		echo "<head><script>alert('Health Status Added ');</script></head></html>";
        echo "<meta http-equiv='refresh' content='0; url=new_health_status.php'>";

	}
	else{
	 echo "<head><script>alert('NOT SUCCESSFUL, Check Again');</script></head></html>";
	 echo "error".mysqli_error($con);
	 echo "<meta http-equiv='refresh' content='0; url=new_health_status.php'>";
        
	}

	
}
else{
	$uid=$_POST['uid'];
	$uname=$_POST['uname'];
	$udob=$_POST['udob'];
	$ujoin=$_POST['ujoin'];
	$ugender=$_POST['ugender'];
	
	$sql="select * from health_status where uid='".$uid."'";
	$result=mysqli_query($con,$sql);
	if($result){
		$row=mysqli_fetch_array($result,MYSQLI_ASSOC);
       	$cal=$row['calorie'];
		$hei=$row['height'];
		$wei=$row['weight'];
		$fa=$row['fat'];
		$remar=$row['remarks'];
	}
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

   <title>Gym | Health Status Entry</title>
  <link rel="stylesheet" href="../../css/style.css"  id="style-resource-5">
    <script type="text/javascript" src="../../js/Script.js"></script>
    <link rel="stylesheet" href="../../css/dashMain.css">
    <link rel="stylesheet" type="text/css" href="../../css/entypo.css">
	
	
	<style>
     .page-container .sidebar-menu #main-menu li#health_status > a {
            background-color: #2b303a;
            color: #ffffff;
        }
        .a1-btn {
            display: inline-block;
            padding: 6px 12px;
            margin-bottom: 0;
            font-size: 14px;
            font-weight: normal;
            line-height: 1.42857143;
            text-align: center;
            white-space: nowrap;
            vertical-align: middle;
            touch-action: manipulation;
            cursor: pointer;
            user-select: none;
            background-image: none;
            border: 1px solid transparent;
            border-radius: 4px;
            color: #fff;
            background-color: #5bc0de;
            border-color: #46b8da;
        }
        .a1-btn:hover,
        .a1-btn:focus,
        .a1-btn:active {
            color: #fff;
            background-color: #31b0d5;
            border-color: #269abc;
        }
        #boxx {
            width: 220px;
			height:30px;
			margin-top:10px;
			padding:10px;
			border-radius:5px;
        }
        .list-inline {
            padding-left: 0;
            margin-bottom: 0;
        }
        .list-inline li {
            display: inline-block;
            padding-right: 5px;
            padding-left: 5px;
        }
        .links-list li {
            margin-left: 10px;
        }
        .hidden-xs {
            display: none;
        }
        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }
        .entypo-menu {
            font-size: 16px;
        }
       
      
        .page-body {
            font-family: Arial, sans-serif;
        }
        .page-fade {
            opacity: 1;
            transition: opacity 0.5s ease-in-out;
        }
        .main-content {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        }
        .row {
            margin-right: -15px;
            margin-left: -15px;
        }
        .col-md-6 {
            width: 50%;
            float: left;
        }
        .col-sm-4 {
            width: 33.3333%;
            float: left;
        }
        .col-md-6,
        .col-sm-4 {
            position: relative;
            min-height: 1px;
            padding-right: 15px;
            padding-left: 15px;
        }
	</style>

	<style>
    	.page-container .sidebar-menu #main-menu li#health_status > a {
    	background-color: #2b303a;
    	color: #ffffff;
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

		

		<hr />

		

		
		<div class="a1-container a1-small a1-padding-32" style="margin-top:2px; margin-bottom:2px;">
        <div class="a1-card-8 a1-light-gray" style="width:500px; margin:0 auto;">
		<div class="a1-container a1-dark-gray a1-center">
        	<h6 style="color:black;font-size:20px;text-align:center;">EDIT HEALTH STATUS</h6>
        </div>
       <form id="form1" name="form1" method="post" class="a1-container" action="" style="margin-top:0px;background:url(../../img/adminnav.jpeg);background-size:700px 1100px;">
         <table width="100%" border="0" align="center">
         <tr>
           <td height="35"><table width="100%" border="0" align="center">
           	 <tr>
           	   <td height="35" style="color:white;font-size:14px;">MEMBERSHIP ID:</td>
           	   <td height="35"><input type="text" id="boxx" readonly value=<?php echo $uid ?> name="usrid"></td>
         	   </tr>
			   
			   <tr>
               <td height="35" style="color:white;font-size:14px;">USER NAME:</td>
               <td height="35"><input type="text" id="boxx" readonly value=<?php echo $uname ?>></td>
             </tr>
             <tr>
               <td height="35" style="color:white;font-size:14px;">DATE OF BIRTH:</td>
               <td height="35"><input type="text" id="boxx" readonly value=<?php echo $udob ?>></td>
             </tr>
             <tr>
               <td height="35" style="color:white;font-size:14px;"> GENDER:</td>
               <td height="35"><input type="text" id="boxx" readonly value=<?php echo $ugender ?>></td>
             </tr>
             <tr>
               <td height="35" style="color:white;font-size:14px;">JOINING DATE:</td>
               <td height="35"><input type="text" id="boxx" readonly value=<?php echo $ujoin ?>></td>
             </tr>
            <tr>
               <td height="35" style="color:white;font-size:14px;">CALORIE:</td>
               <td height="35"><input type="text" id="boxx" name="calorie" value='<?php echo $cal?>'></td>
             </tr>
            <tr>
               <td height="35" style="color:white;font-size:14px;">HEIGHT:</td>
               <td height="35"><input type="text" id="boxx" name="height" value='<?php echo $hei?>'placeholder="Enter Height in cm"></td>
             </tr>
            
			
			 
             <tr>
               <td height="35" style="color:white;font-size:14px;">WEIGHT:</td>
               <td height="35"><input type="text" id="boxx" name="weight" value='<?php echo $wei?>'placeholder="Enter Weight in kg"></td>
             </tr>
            <tr>
               <td height="35" style="color:white;font-size:14px;">FAT:</td>
               <td height="35"><input type="text" id="boxx" name="fat" value='<?php echo $fa?>'></td>
             </tr>
			 <tr>
               <td height="35" style="color:white;font-size:14px;">REMARKS:</td>
               <td height="35"><textarea id="remarks" rows="5" name="remarks" placeholder="Remarks not more than 200 character" style="margin: 0px; width: 220px; height: 72px; resize:none;"><?php echo $remar?></textarea></td>
             </tr>
             <tr>
             <tr>
               <td height="35">&nbsp;</td>
               <td height="35"><input class="a1-btn a1-blue" type="submit" name="submit" id="submit" value="SUBMIT" >
                 <input class="a1-btn a1-blue" type="reset" name="reset" id="reset" value="Reset"></td>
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

