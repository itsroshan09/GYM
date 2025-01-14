<?php
require '../../include/db_conn.php';
page_protect();
$etid=$_GET['etid'];
$pid=$_GET['pid'];
$uid=$_GET['id'];



					$sql = "Select * from users u INNER JOIN enrolls_to e ON u.userid=e.uid INNER JOIN plan p where p.pid=e.pid and userid='".$uid."' and e.et_id='".$etid."'";
					$res=mysqli_query($con, $sql);
					 if($res){
						      	$row=mysqli_fetch_array($res,MYSQLI_ASSOC);
				
						      }
				
					

?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Gym</title>
<style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        
        #container {
            width: 760px;
            margin: 0 auto;
            padding-top: 20px;
        }
        
        #logo {
            float: left;
        }
        
        #gym-info {
            float: left;
            margin-left: 20px;
        }
        
        #invoice-details {
            float: right;
            text-align: right;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        table td, table th {
            border: 1px solid #ccc;
            padding: 8px;
        }
        
        table th {
            background-color: #f2f2f2;
        }
        
        #signature {
            text-align: center;
        }
        
        .invoice-btn {
            background-color: #4CAF50;
            border: none;
            color: white;
            padding: 10px 24px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin-top: 20px;
            margin-left:50%;
            cursor: pointer;
            border-radius: 4px;
        }
        
        .invoice-btn:hover {
            background-color: #45a049;
        }
    </style>
        <script>function myFunction()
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

<body>
    <div id="container">
        <div id="logo">
            <img src="../../img/logo-normal.png" width="50" height="50" alt="">
        </div>
        <div id="gym-info">
            <h2>GYM</h2>
            <p>Sotai Chenijan,</p>
            <p>Jorhat</p>
        </div>
        <div id="invoice-details">
            <p>Serial No: <?php echo $row['et_id'] ?></p>
            <p>Date: <?php echo $row['paid_date'] ?></p>
        </div>
        <div style="clear:both;"></div>
        <hr>
        <table>
            <tr>
                <td colspan="3">
                    <p>Received with thanks from: <?php echo $row['username'] ?></p>
                    <p>A sum of Rupees: <?php echo $row['amount'] ?></p>
                    <p>On account of Membership plan: <?php echo $row['planName'] ?></p>
                </td>
            </tr>
            <tr>
                <td colspan="2"></td>
                <td id="signature">
                    <p>Signature</p>
                </td>
            </tr>
        </table>
    </div>
    <button class="invoice-btn" onclick="window.print()" >Print Invoice</button>
</body>
</html>