<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
if(!$_SESSION['froleid'])
{
	header("Location: ../index.php");
	echo "<script type='text/javascript'>window.location.href = '../index.php';</script>";
	exit();
}
?>
<html>
<head>
</head>
<body>
<form name="SchemeMaster" id="SchemeMaster" method="post" autocomplete="off">
		<div class="container-fluid">
			<div class="panel panel-default">
				<div class="panel-heading col-md-12" style="padding: 5px 0px 5px 0px;">
					<div class="col-md-11" style="margin-left:0px; padding-top:1px;"><b>Question Paper Schema Configuration</b></div>
				</div>
				<div class="panel-body" style="background-color:#eeeeee; font-size:12px !important;">
					<div class="col-md-12" style="margin-top:10px">
                        <div class="form-group col-md-2">
					        <label>Scheme Name</label>
					        <input type="text" name="scheme_name" id="scheme_name" value="<? echo $scheme_name;?>" class="form-control input-sm">
				        </div>
						<div class="form-group col-md-2">
					        <label>Scheme Marks</label>
					        <input type="number" name="total_marks" id="total_marks" value="<? echo $total_marks;?>" class="form-control input-sm">
				        </div>
				        <div class="form-group col-md-2">
					        <label>Total Hours</label>
					        <input type="number" name="total_hrs" id="total_hrs" value="<? echo $total_hrs;?>" class="form-control input-sm">
				        </div>
                        <div class="col-md-1">
					        <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("SchemeMasterSave.php","#SchemeMaster","#ShowScheme","",".body_overlay","SaveScheme");'/>
				        </div>
				        <div class="col-md-1">
					        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
				        </div>
					</div>
				</div>
			</div>
			<div id="ShowScheme">
            <?
                include("SchemeMasterTbl.php");
            ?>
			</div>
		</div>
	</form>
</body>
</html>