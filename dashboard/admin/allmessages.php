<?php
require '../../include/db_conn.php';
page_protect();

if(isset($_POST['submit'])){
  $usrname=$_POST['login_id'];
  $fulname=$_POST['full_name'];

  $query="update admin set username='".$usrname."',Full_name='".$fulname."' where username='".$_SESSION['full_name']."'";

  if(mysqli_query($con,$query)){
    echo "<head><script>alert('Profile Change ');</script></head></html>";
    echo "<meta http-equiv='refresh' content='0; url=logout.php'>";
  } else {
    echo "<head><script>alert('NOT SUCCESSFUL, Check Again');</script></head></html>";
    echo "error".mysqli_error($con);
  }
}

// Fetch messages data
$query_messages = "SELECT * FROM messages";
$result_messages = mysqli_query($con, $query_messages);

?>

<!DOCTYPE html>
<html lang="en">
<head>
<title>Gym | All Messages</title>
    <link rel="stylesheet" href="../../css/style.css"  id="style-resource-5">
    <script type="text/javascript" src="../../js/Script.js"></script>
    <link rel="stylesheet" href="../../css/dashMain.css">
    <link rel="stylesheet" type="text/css" href="../../css/entypo.css">
	
	<style>
    body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }
        h3{
      color: blue;
 
      font-weight:bold;
      font-size:25px;
    }
      
        
        /* Main content styling */
        .data {
            padding: 20px;
            flex-grow: 1;
        }
        
        /* Table styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: left;
        }
        
        th {
            background-color: #4E0669;
            color: #ffffff;
        }
        
        /* Responsive styling */
        @media (max-width: 768px) {
            .sidebar-menu {
                padding: 10px;
            }
            .data {
                padding: 10px;
            }
        }

    </style>
</head>
<body class="page-body  page-fade">
<?php include('tp.php'); ?>
<div class="page-container ">	



<div class="data">
  <!-- Add a new section to display messages data -->
  <h3>Messages Data</h3>

  <table border="1">
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Subject</th>
        <th>Message</th>
        <th>Created At</th>
      </tr>
    </thead>
    <tbody>
      <?php
      while ($row = mysqli_fetch_assoc($result_messages)) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['name']}</td>";
        echo "<td>{$row['email']}</td>";
        echo "<td>{$row['subject']}</td>";
        echo "<td>{$row['message']}</td>";
        echo "<td>{$row['created_at']}</td>";
        echo "</tr>";
      }
      ?>

    </tbody>
  </table>

  <!-- Existing HTML content... -->

  <?php include('footer.php'); ?>
  </div>
</body>
</html>
