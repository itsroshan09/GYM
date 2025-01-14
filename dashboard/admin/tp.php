<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../css/style.css"  id="style-resource-5">
    <script type="text/javascript" src="../../js/Script.js"></script>
    <link rel="stylesheet" href="../../css/dashMain.css">
    <link rel="stylesheet" type="text/css" href="../../css/entypo.css">
	
    <style>
		body{
			font-size:15px;
		}
    .page-container .sidebar-menu #main-menu li#health_status > a {
            background-color: #2b303a;
            color: #ffffff;
        }
        .table-bordered {
            border: 1px solid #dee2e6;
        }
        .datatable th,
        .datatable td {
            text-align: center;
        }
        .datatable th {
            background-color: #490262;
            color: #ffffff;
        }
        .hidden-xs {
            display: none;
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
        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }
        .entypo-menu {
            font-size: 16px;
        }
        .sidebar-collapse {
            cursor: pointer;
        }
        .sidebar-menu .logo-env {
            padding: 20px;
        }
        .sidebar-menu {
            background-color: #2b303a;
            color: #ffffff;
        }
        .sidebar-collapsed {
            width: 60px;
        }
        .sidebar-menu .nav > li > a {
            padding: 15px 20px;
        }
        .navbarcollapse {
            background-color: #f8f8f8;
        }
        .page-body {
            font-family: Arial, sans-serif;
        }
        .page-fade {
            opacity: 1;
            transition: opacity 0.5s ease-in-out;
        }
        .table {
            background-color: #ffffff;
            border-radius: 5px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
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
        #button1 {
            width: 126px;
        }
	</style>
</head>
<body class="page-body  page-fade" onload="collapseSidebar()">

    	<div class="page-container sidebar-collapsed" id="navbarcollapse">	
	
		<div class="sidebar-menu">
	
			<header class="logo-env">
			
			
			
					<!-- logo collapse icon -->
					<div class="sidebar-collapse" onclick="collapseSidebar()">
				<a href="#" class="sidebar-collapse-icon with-animation"><!-- add class "with-animation" if you want sidebar to have animation during expanding/collapsing transition -->
					<i class="entypo-menu"></i>
				</a>
			</div>
							
			
		
			</header>
    		<script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>
<ul id="main-menu" class=""  >
			
    <li id="dash"><a href="index.php"><i class="entypo-gauge"></i><span>Dashboard</span></a></li>
                
	<li id="regis"><a href="new_entry.php"><i class="entypo-user-add"></i><span>New Registration</span></a>                
				
	<li id="paymnt"><a href="payments.php"><i class="entypo-star"></i><span>Payments</span></a></li>

	<li class="" id="hassubopen"><a href="#" onclick="memberExpand(1)"><i class="entypo-users"></i><span>Members</span></a>
		<ul id="memExpand">
			<li class="active">
				<a href="view_mem.php"><span>Edit Members</span></a></li>

			<li><a href="table_view.php"><span>View Memeber</span></a></li>
		</ul>
	</li>

	<li id="health_status"><a href="new_health_status.php"><i class="entypo-user-add"></i><span>Health Status</span></a> 	

		<li class="" id="planhassubopen"><a href="#" onclick="memberExpand(2)"><i class="entypo-quote"></i><span>Plan</span></a>

		<ul id="planExpand">
			<li class="active">
				<a href="new_plan.php"><span>New Plan</span></a></li>

			<li><a href="view_plan.php"><span>Edit Subsciption Details</span></a></li>
		</ul>

	<li class="" id="overviewhassubopen"><a href="#" onclick="memberExpand(3)"><i class="entypo-box"></i><span>Overview</span></a>

		<ul id="overviewExpand">
			<li class="active">
				<a href="over_members_month.php"><span>Members per Month</span></a>
			</li>

			<li>
				<a href="over_members_year.php"><span>Members per Year</span></a>
			</li>

			<li>
				<a href="revenue_month.php"><span>Income per Month</span></a>
			</li>			

		</ul>

	<li class="" id="routinehassubopen"><a href="#" onclick="memberExpand(4)"><i class="entypo-alert"></i><span>Exercise Routine</span></a>

		<ul id="routineExpand">
			<li class="active">
				<a href="addroutine.php"><span>Add Routine</span></a>
			</li>

			<li>
				<a href="editroutine.php"><span>Edit Routine</span></a>
			</li>

			<li>
				<a href="viewroutine.php"><span>View Routine</span></a>
			</li>

		</ul>

	</li>

	<li id="adminprofile"><a href="more-userprofile.php"><i class="entypo-folder"></i><span>Profile</span></a></li>

	<li id="allmessages"><a href="allmessages.php"><i class="&#xf4ad;">&#xf27a;</i><span>	 Messages</span></a></li>

	<li id="websiteuser"><a href="websiteusers.php"><i class="entypo-users"></i><span>Website Users</span></a></li>

	<li><a href="logout.php"><i class="entypo-logout"></i><span>Logout</span></a></li>

</ul>	

</div>
    </div>
    </body>

</html>