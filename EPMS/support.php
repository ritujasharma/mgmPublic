<?
	require_once("./shared/config.php");
	require_once("./shared/ParamConfig.php");
	require_once("./shared/funclib/func_fetch.php");
	$getno=$_POST['get_value'];
	echo $person=$_REQUEST['vacunt'];
	
	if(isset($_POST['btn_submit']))
	{
		$query="select * from  icrregnforms where Mobile = '$getno' or EMail = '$getno'";
		$result=fexecute($query);
		while($data=farray_fetch($result))
		{
			$mobile=$data['Mobile'];
			$name=$data['Name'];
			$cgcode=$data['CgCode'];
			$cgnm=get_val("select CgName from  Colleges where CgCode='$cgcode'","CgName");
			$coursecode=$data['CoCode'];
			$coname=get_val("select CoName from Courses where CoCode ='$coursecode'","CoName");
			$brcode=$data['Branch'];
			$exam=$data['EmId'];
			$examnm=get_val("select EmName from Exams where EmId='$exam'","EmName");
			$appstatus=$data['CfApprovStat'];
			$mail=$data['EMail'];
			$usenm=get_val("select uname from CtLogin where uname='$mail'","uname");
			$pass=get_val("select upass from  CtLogin where uname='$mail'","upass");
			$decodepass = base64_decode($pass);
		}
	}
?>
<html>
	<head>
		<title>MUHS Support</title>
		 <meta name="viewport" content="width=device-width, initial-scale=1">
		  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
		  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
		  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>
		  <style>
			td{
				padding:5px;
			}
		  </style>
	</head>
	<body>
		<form name="support" method="post" enctype="multipart-form/data" autocomplete="off">
			<center>
				<!--<select name="vacunt">
				  <option value="" selected >Select</option>
				  <option value="student" <?php if ($person == 'student' ) echo 'selected' ; ?>>Student</option>
				  <option value="faculty" <?php if ($person == 'faculty' ) echo 'selected' ; ?>> Faculty </option>
				  
				</select>-->
				Enter Mobile No Or User Name
				<input type="text" name="get_value" id="get_value" >
				<input type="submit" name="btn_submit" id="btn_submit" class="btn btn-success" >
				<hr>
				<table cellpadding="5px;" border="1">
					<tr> 
						<td>User Name:</td>
						<td ><?echo $usenm;?></td>
					</tr>
					<tr>
						<td>Mobile No:</td>
						<td><?echo $mobile;?></td>
					</tr>
					<tr>
						<td>Password:</td>
						<td><?echo $decodepass;?></td>
					</tr>
					<tr>
						<td>Name:</td>
						<td><?echo $name;?></td>
					</tr>
					<tr>
						<td>College Code and Name:</td>
						<td><?echo $cgcode."-".$cgnm;?></td>
					</tr>
					<tr>
						<td>Course Code and Name:</td>
						<td><?echo $coursecode."-".$coname;?></td>
					</tr>
					<tr>
						<td>Branch Code:</td>
						<td><?echo $brcode;?></td>
					</tr>
					<tr>
						<td>Exam Code:</td>
						<td><?echo $examnm;?></td>
					</tr>
					<tr>
						<td>Approve Status:</td>
						<td><?echo $appstatus;?></td>
					</tr>
				</table>
			</center>
		</form>
	</body>
</html>