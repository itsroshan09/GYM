<?php
require '../../include/db_conn.php';
page_protect();

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <title>Gym | Detail Routine</title>
    <link rel="stylesheet" href="../../css/style.css"  id="style-resource-5">
    <script type="text/javascript" src="../../js/Script.js"></script>
    <link rel="stylesheet" href="../../css/dashMain.css">
    <link rel="stylesheet" type="text/css" href="../../css/entypo.css">
	
	<style>
    	. body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            color: #333;
        }

        
        .main-content {
           
        }

        h2 {
            margin-top: 20px;
         
            font-size: 24px;
            text-align: center;
        }

        .a1-container {
            
            margin-bottom: 10px;
        }

        .a1-card-8 {
            background-color: #f9f9f9;
            border-radius: 10px;
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
            transition: 0.3s;
            padding: 10px;
        }

        .a1-container h6 {
            margin-top: 0;
            font-size: 20px;
            text-align: center;
            color: #333;
        }

        .a1-container input[type="text"],
        .a1-container textarea {
            width: 230px;
            height: 53px;
            margin-bottom: 10px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            resize: none;
        }

        .a1-btn {
            padding: 10px 20px;
            background-color: green;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin-right: 10px;
            transition-duration: 0.4s;
        }

        .a1-btn:hover {
            background-color: #0056b3;
        }

        #boxxe {
            width: 200px;
			height:20px;
        }
        h2{
      color: blue;
 
      font-weight:bold;
      font-size:25px;
    }
    </style>
   

  
	<script>
	function myFunction()
	{
		var prt=document.getElementById("print");
		var WinPrint=window.open('','','left=0,top=0,width=800,height=900,tollbar=0,scrollbars=0,status=0');
		WinPrint.document.write(prt.innerHTML);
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
				<h2>Routine Detail</h2>
				<hr/>

		<?php
		$id=$_GET['id'];
		$sql="Select * from timetable t Where t.tid=$id";
		$res=mysqli_query($con, $sql);
					 if($res){
						      	$row=mysqli_fetch_array($res,MYSQLI_ASSOC);
				
						      }
						
		?>

		
			<div class="a1-container a1-small a1-padding-32" style="margin-top:2px; margin-bottom:2px;">
        <div class="a1-card-8 a1-light-gray" style="width:600px; margin:0 auto;">
		<div class="a1-container a1-dark-gray a1-center">
        	<h6>EDIT ROUTINE</h6>
        </div>
       <form id="form1" name="form1" method="post" class="a1-container" action="updateroutine.php" style="background-image:url(../../img/forgot.jpeg);">
		<table width="619" height="373" border="0" align="center">
			<tr>
				<td><input type="hidden" name='tid' value='<?php echo $id?>'></td>
			</tr>
  <tr>
  	<td width='186' height='40' style="font-size :16px; padding-left:10px;font-weight:bold;color:white;">Routine Name:</td>
    <td height="40" colspan="2"><input type="text" name='routinename' value='<?php echo $row['tname'] ?>'></td>
    </tr>
  <tr>
    <td width="186" height="40"  style="font-size :16px; padding-left:10px;font-weight:bold;color:white;">Day 1:</td>
    <td width="417"><textarea style="resize:none; margin: 0px; width: 230px; height: 40px;" name="day1" id="boxxe" ><?php echo $row['day1'] ?></textarea></td>
  </tr>
  <tr>
    <td height="40"  style="font-size :16px; padding-left:10px;font-weight:bold;color:white;">Day 2:</td>
    <td><textarea style="resize:none; margin: 0px; width: 230px; height: 40px;" name="day2" id="boxxe" ><?php echo $row['day2'] ?></textarea></td>
  </tr>
  <tr>
    <td height="30"  style="font-size :16px; padding-left:10px;font-weight:bold;color:white;">Day 3:</td>
    <td><textarea style="resize:none; margin: 0px; width: 230px; height: 40px;"  name="day3" id="boxxe" ><?php echo $row['day3'] ?></textarea></td>
  </tr>
  <tr>
    <td height="30" style="font-size :16px; padding-left:10px;font-weight:bold;color:white;">Day 4:</td>
    <td><textarea style="resize:none; margin: 0px; width: 230px; height: 40px;"  name="day4" id="boxxe" ><?php echo $row['day4'] ?></textarea></td>
  </tr>
  <tr>
    <td height="30"  style="font-size :16px; padding-left:10px;font-weight:bold;color:white;">Day 5:</td>
    <td><textarea style="resize:none; margin: 0px; width: 230px; height: 40px;"  name="day5" id="boxxe" ><?php echo $row['day5'] ?></textarea></td>
  </tr>
  <tr>
    <td height="30"  style="font-size :16px; padding-left:10px;font-weight:bold;color:white;">Day 6:</td>
    <td><textarea style="resize:none; margin: 0px; width: 230px; height: 40px;"  name="day6" id="boxxe" ><?php echo $row['day6'] ?></textarea></td>
  </tr>
  <tr>
               <td height="35">&nbsp;</td>
               <td height="35">
			  <input class="a1-btn " type="submit" name="submit" id="submit" value="Update" style="background:green;">
                 <input class="a1-btn " type="reset" name="reset" id="reset" value="Reset" style="background:red;"></td>
             </tr>
        </table>
    </form></div>
    </div>   

			

    	</div>

    </body>
	<?php include('footer.php'); ?>
</html>


										

