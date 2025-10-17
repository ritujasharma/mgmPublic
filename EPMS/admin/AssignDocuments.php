<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");?>

<body>
<div class="container-fluid">
<form method="Post" name="app_list">
<div class="row">
	<div class="col-md-6 col-md-offset-6">

	</div>

</div>
<div class="row" style="padding-bottom:10px;">
	<div class="col-md-2"><?php select_session('1','1',$size,'form-control input-sm','0','',''); ?></div>
	<div class="col-md-2"><?php select_course(" and CfCoId IN ( '" . implode($CfCoIdArr, "', '") . "' )","1","1","","form-control input-sm","");?></div>
	<div class="col-md-2"><?select_branch("1","0","","form-control input-sm",$disabled,'','');?></div>
	<div class="col-md-2"><? select_exam("1","","","form-control input-sm",$disabled,''); ?></div>
	<div class="col-md-2" style="margin-top: 24px;">
		<!--  <a <? echo $disabled;?> href="<? echo $href;?>" class="<? echo $class;?>"><? echo $btn_name;?></a>  -->
		<? if($btn_name){?><input type="submit" name="BtnSave"  value="<? echo $btn_name;?>" class="<? echo $class;?>" onclick="return save('<? echo $href;?>');" <? echo $disabled;?>><? }?>
	</div>
	
</div>
</form>
</div>
</body>