<?php
require '../../include/db_conn.php';
page_protect();

if(isset($_POST['submit'])){

  $usrname=$_POST['login_id'];
  $fulname=$_POST['full_name'];

  $query="update admin set username='".$usrname."',Full_name='".$fulname."' where username='".$_SESSION['full_name']."'";

  if(mysqli_query($con,$query)){
  	echo "<head><script>alert('Profile Change ');</script></head></html>";

     echo "<meta http-equiv='refresh' content='0; url=index.php'>";
  }
  else{
  	echo "<head><script>alert('NOT SUCCESSFUL, Check Again');</script></head></html>";
	 echo "error".mysqli_error($con);
  }

  
}

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <title>Gym | Admin</title>
    <link rel="stylesheet" href="../../css/style.css"  id="style-resource-5">
    <script type="text/javascript" src="../../js/Script.js"></script>
    <link rel="stylesheet" href="../../css/dashMain.css">
    <link rel="stylesheet" type="text/css" href="../../css/entypo.css">


	<style>
    	.page-container .sidebar-menu #main-menu li#adminprofile > a {
    	background-color: #2b303a;
    	color: #ffffff;
		}
	
        
    h3{
      color: blue;
 
      font-weight:bold;
      font-size:25px;
    }
      
        
        /* CSS for main-content */
        .main-content {
            margin-left: 30px; /* Same as sidebar-menu width */
            padding: 20px;
        }
        
        /* CSS for profile info section */
        .profile-info {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        /* CSS for edit profile section */
        .edit-profile {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        
        /* CSS for form fields */
        input[type="text"], input[type="password"], textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }
        
        /* CSS for buttons */
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #3498db;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        
        .btn:hover {
            background-color: #2980b9;
        }

    </style>

</head>
     <<body class="page-body  page-fade" >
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

		<h3>Edit user profile</h3>
		
		(You will be required to Login Again After Profile Update)
		
		<hr />
		
		<?php $user_id_auth = $_SESSION['user_data']; ?>

		
		
		
		
		<div class="a1-container a1-small a1-padding-32" style="margin-top:2px; margin-bottom:2px;">
        <div class="a1-card-8 a1-light-gray" style="width:600px; margin:0 auto;" >
		<div class="a1-container a1-dark-gray a1-center" style="background:#063D69;padding:5px;font-size:30px;color:white;text-align:center;">
        	<h6>CHANGE PROFILE</h6>
        </div>
       <form id="form1" name="form1" method="post" class="a1-container" action="" style="background:url(../../img/forgot.jpeg);margin-top:-40px;">
         <table width="100%" border="0" align="center" >
         <tr>
           <td height="20"><table width="100%" border="0" align="center" style="margin-top: -80px;margin-right:30px;padding-bottom:10px;">
           	 <tr>
           	   <td height="35" style="font-size:16px;color:white;text-align:center;font-weight:bold;">ID:</td>
           	   <td height="35" style="font-size:16px;color:white;text-align:center;font-weight:bold;"><input type="text" name="login_id" value="<?php echo $_SESSION['user_data']; ?>" class="form-control" required / ></td>
         	   </tr>
             <tr>
               <td height="35" style="font-size:16px;color:white;text-align:center;font-weight:bold;">FULL NAME:</td>
               <td height="35"><input class="form-control" type="text" name="full_name" id="textfield2" value="<?php echo $_SESSION['username']; ?>" maxlength="25" required></td>
             </tr>
             <tr>
               <td height="35" style="font-size:16px;color:white;text-align:center;font-weight:bold;">PASSWORD</td>
              <br><br><br> <td height="35" style="font-size:16px;color:white;text-align:center;font-weight:bold;"><br><span class="form-control">*********</span> <a href="change_pwd.php" class="" style="font-size:16px;color:yellow;text-align:center;font-weight:bold;">Change password</a> <span class="help-block">*For security reasons hidden</span></td><br>
             </tr>
             
             <br>
            
             <tr>
             <tr>
               <td height="35">&nbsp;</td>
               <td height="35"><input class="a1-btn a1-blue" type="submit" name="submit" id="submit" value="SUBMIT" style="font-size:16px;color:white;text-align:center;font-weight:bold;background:green;padding:10px;border-radius:10px;border:none">
                 <input class="a1-btn a1-blue" type="reset" name="reset" id="reset" value="Reset" style="font-size:16px;margin-left:20px;color:white;text-align:center;font-weight:bold;background:red;padding:10px;border-radius:10px;border:none"></td>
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


										
