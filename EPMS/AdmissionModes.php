<?php
require_once ("shared/config.php");
require_once ("shared/funclib/func_fetch.php");
require_once ("shared/ParamConfig.php");
require_once ("shared/header_index.php");
$AM=$_REQUEST['AM'];
?>
<html>
<hr style="margin-top:0px; margin-bottom:20px; border:0; border-top:10px solid #b71515;">
<head>
</head>
<body>
<form method="post" name="ApplyPgCet" id="ApplyPgCet" autocomplete="off" class="form-group">
	<div class="container" style="margin-top:200px;">
        <div class="panel panel-default">
			<?php if(PARAM_CONFIG_MODE=='PAHSU'){ ?>
			<div class="panel-body" style="background-color:#eeeeee;text-align:center;">
				<a href="ApplyPgCet.php?AM=<? echo base64_encode('0'); ?>"><h2>Click Here For PGCET 2020 Online Registration</h2><h3><sub> [ Candidate who are willing to apply for CET / Merit based admission should click here for registration. ] </sub></h3></a>
			</div>
			<?php } 
			else {
			?>
			<div class="panel-body" style="background-color:#eeeeee;text-align:center;">
				<a href="ApplyPgCet.php?AM=<? echo base64_encode('1'); ?>"><h2>Click Here For Direct Mode of Admission Online Registration</h2><h3><sub> [ Candidate who have confirmed their admission for respective course & college should click here for registration. ] </sub></h3></a>
			</div>
			<?php if(PARAM_CONFIG_MODE!='BATU' AND PARAM_CONFIG_MODE!='KKH'){?>
			<div class="panel-body" style="background-color:#eeeeee;text-align:center;">
				<a href="ApplyPgCet.php?AM=<? echo base64_encode('0'); ?>"><h2>Click Here For CET / Merit Based Admission Online Registration</h2><h3><sub> [ Candidate who are willing to apply for CET / Merit based admission should click here for registration. ] </sub></h3></a>
			</div>
			<?php
				}
			}
			?>
		</div>
	</div>
</form>
</body>
<?php require_once("./shared/footer.php"); ?>
</html>