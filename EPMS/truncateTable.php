<?php
$ArrTableEmpty = '';
include './shared/funclib/func_fetch.php';
ini_set("display_errors","0");
$mysql_hostname = "p:localhost";
$mysql_database="mamta";
$mysql_user = "root";
$mysql_password = "";
$conn = new mysqli($mysql_hostname,$mysql_user,$mysql_password,$mysql_database);
// Check connection
if ($conn->connect_error) 
{
	die("Connection failed: " . $conn->connect_error ." Please Check Database Exists...!");
} 
if (isset($_POST['submit'])) 
{
	$ArrDoNotTruncate = array('Towns','CfDivision','CasteMaster','CtAssignRight','CtCasteMaster','CtCatMaster','CtCountryMaster','CtCourseLevel','CtExmWrkFlwCond','CtExmWrkFlwMaster','CtInitialMaster','CtPostMaster','CtQuotaType','CtState','CtUserDept','CtUserInfo','CtWrkFlwMaster','CtWrkFlwProcess','Districts','EvalCritMaster','menu','MinorityMaster','namespace','OrdinanceMaster','PhyHandMaster','ReligionMaster','RoleMaster','SocialResvMaster','UnivBoardMaster');

	$TablesOfDb = "SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = '$mysql_database'";
	$ResTablesOfDb=fexecute($TablesOfDb);
	while($GetTablesOfDb=farray_fetch_assoc($ResTablesOfDb))
	{
		extract($GetTablesOfDb);
		if (!in_array($TABLE_NAME,$ArrDoNotTruncate))
		{
			if ($TABLE_NAME == 'CtLogin') 
			{
				$DeleteTblData = fexecute("Delete from CtLogin where role_id NOT IN('R1','R2','R3','R4')");
			}
			else 
			{
				// echo "<br>".$TABLE_NAME;
				$TruncateTbl = fexecute("TRUNCATE ".$TABLE_NAME);
				if ($TruncateTbl) 
				{
					$ArrTableEmpty[] = $TABLE_NAME;
				}
			}
		}
	}
}
?>
<html>
<head>
<link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body>
	<div class="container-fluid">
		<div class="row">
			<div class="col-md-12 col-sm-12">
			<h4>Current Databsae Connection : <?php echo $mysql_database; ?> </h4>
			</div>
			<div class="col-md-3 col-sm-12">
				<form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post" name="tableTruncate" id="tableTruncate">
					<label>Click Submit To Delete Table Data</label>
					<input type="submit" name="submit" id="submit" class="form-control btn btn-info">
				</form>
			</div>
		</div>
	</div>
	<div class="container-fluid" style="text-align: justify;">
	<div class="row">
		<div class="col-md-3 col-sm-12">
			<?php 
				if (!empty($ArrTableEmpty)) 
				{
					echo '<div class="alert alert-success" role="alert"><b> '.count($ArrTableEmpty).' Table Data Deleted Successfully...!</b></div>';
				}
			?>
		</div>
	</div>
	<div class="row">
		<?php
		if (!empty($ArrTableEmpty)) 
		{
			$TotalData = count($ArrTableEmpty);
			$Looping = ceil($TotalData/40);
			$IndexVal = 0;
			$SrNo = 0;
			for ($i=0; $i < $Looping; $i++)
			{
				?>
					<div class="col-md-3">
					<?php
					for ($j=0; $j < 100; $j++)
					{
						if (isset($ArrTableEmpty[$IndexVal])) 
						{
							echo "<br>".++$SrNo.") ".$ArrTableEmpty[$IndexVal];
							$IndexVal++; 
						}
					}
					?>
					</div>
				<?php
			}
		}
		?>
	</div>
	</div>
</body>
</html>