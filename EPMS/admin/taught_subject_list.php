<?php
ini_set("display_errors","0");
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/table_config.php");
require_once("../shared/header_menu2.php");
require_once("../shared/combo.php");
require_once("form_post.php");
?>
<!DOCTYPE html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<script src="https://code.jquery.com/jquery-1.7.2.min.js" integrity="sha256-R7aNzoy2gFrVs+pNJ6+SokH04ppcEqJ0yFLkNGoFALQ="
crossorigin="anonymous"></script>
<style type="text/css">
.table>thead>tr>th{vertical-align: middle!important;}
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 3px;
	font-size:12px!important;
    border: 1px solid #eee;
    width: 10%;
}
.mytable2>tbody>tr>td, .mytable2>tbody>tr>th, .mytable2>thead>tr>td, .mytable2>thead>tr>th {
    padding: 3px;
	font-size:12px!important;
    border: 1px solid #000;
}
.mytable2 thead >tr{
    background: #d8d6d4;
    color: #000;
    height: 30px;
    border-top: 1px solid #000;
}
input[type=submit],.custom-btn{padding: 5px 10px;
    background: darkgoldenrod;
    border: none;}
ul{margin-bottom: 0px;}
ul>li{display: block;border-bottom: 1px solid #000;list-style:none;padding: 3px 0px;}
ul>li:last-child{border-bottom: 0px;}
.add-btn{
    float: right;
    color: #fff;
    background: #c39a4b;
    font-size: 12px;
    padding: 5px;
    margin-top: -4px;
    border-radius: 2px;
}
</style>
</head>
<body>
	<form name="taught_sub_master" method="post" autocomplete="off"> 
    <div class="container-fluid">
    	<div class="row">
 		<div class="panel panel-default">
			
			<div class="panel-heading" style="height: 40px;">
				<div class="col-md-6">
					<b>Taught Subjects List</b>
				</div>
				<div class="col-md-6">
					<a href="taught_subject_master.php" class="add-btn">Add Taught Subject</a>
				</div>
			</div>
			<div class="panel-body" style="background-color:#eeeeee; font-size:12px !important;">
				<div class="col-md-12">
                <table class="mytable table table-responsive" border="0" width="100%" style="margin-bottom:0px;">
                    <tr>
					<td>
						<? select_faculty("","1","","","form-control input-sm",$disabled); ?>
					</td>
					<td>
						<? select_course("","1","","","form-control input-sm",$disabled); ?>
					</td>
					<td>
						<? select_branch("1","","","form-control input-sm",$disabled); ?>
					</td>
					<td>
						<? select_exam("1","","","form-control input-sm",$disabled); ?>
					</td>
				</table>
				</div>
    		</div>
    		
    	</div>
    	</div>
   	</div>
	</form>
	<div class="col-md-8 col-md-offset-2">
		<?if($sel_faculty!="" and $m_sel_course!="" and $sel_branch!="" and $EmId!=""){?>
		<?
		$sql="select * from CtTaughtSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='S'";

		?>
		<table  class="mytable2 table table-responsive" width="100%">
			<thead>
				<tr>
				<th>Sr.No.</th>
				<th>Subject Code</th>
				<th>Subject Name</th>
				<th>Paper Name</th>
				</tr>
			</thead>
			<tbody>
				
				<?
    			$res=fexecute($sql);
				$i=0;
				while($data=farray_fetch($res))
				{	
					$EsId=$data['EsId'];
					$EsCode=$data['EsCode'];
					$SubjectName=$data['EsName'];
				?>
				<tr>
					<td><? echo ++$i;?></td>
					<td><? echo $EsCode;?></td>
					<td><? echo $SubjectName;?></td>
					<td><ul style="padding-left: 0px;">
				<?
					$sql2="select * from CtTaughtSub where EsType='P' and EsParent='$EsId'";
					$res2=fexecute($sql2);
					$ecnt=0;		
					while($data2=farray_fetch($res2))
					{
						$PaperName=$data2['EsName'];
						echo "<li  style=''>".$PaperName."</li>";
					}
				?>
					</ul></td>
				</tr>
				<?
				}
				?>
				
			</tbody>
		</table>
		<?}?>
	</div>
</body>
</html>
<? require_once("../shared/footer.php");?>