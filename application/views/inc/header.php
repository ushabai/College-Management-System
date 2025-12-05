<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>College Management System</title>

	<link rel="stylesheet" href="<?php echo base_url('assets/css/bootstrap.min.css'); ?>"/>
	<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  	<a class="navbar-brand" href="#" style="color:white;">COLLEGE MANAGEMENT SYSTEM</a>

  	<div class="collapse navbar-collapse">
		<ul class="navbar-nav ms-auto"> 
			<li class="nav-item dropdown">
				<a class="nav-link dropdown-toggle text-white" href="#" data-bs-toggle="dropdown">
					Settings
				</a>
				<ul class="dropdown-menu dropdown-menu-end">
					<li><?php echo anchor("admin/dashboard",'Dashboard',['class'=>'dropdown-item']); ?></li>
					<li><?php echo anchor("Welcome/logout",'Logout',['class'=>'dropdown-item']); ?></li>
					
				</ul>
			</li>
		</ul>
	</div>
</nav>

</body>
</html>
