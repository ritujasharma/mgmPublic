<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");

$SqlLevel="select LevelId, LevelName from CtCourseLevel";
$ResLevel=fexecute($SqlLevel);

while($GetLevel=farray_fetch($ResLevel))
{
	extract($GetLevel);
	$ArrLevelName[]=$LevelName;
	$ArrLevelId[]=$LevelId;
	
}

$SqlTowns="select CfTnId, TnName from Towns where CfTnDsId='$sel_district'";
$ResTowns=fexecute($SqlTowns);
while($GetTowns=farray_fetch($ResTowns))
{
	extract($GetTowns);
	$ArrOfTnId[]=$CfTnId;
	$ArrOfTnName[]=$TnName;
}
?>
<html>
	<head>
		<style type="text/css">
			.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
			.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
		</style>
		<script>
			function chk()
			{
					document.dist_college.action = "taluka_college_intake_count.php";
			}
		</script>
	</head>
	<body>
		<form name="dist_college" method="post" id="dist_college" autocomplete="off" class="form-group">
			<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
			<div class="container-fluid">
				<div class="panel panel-default">
					<div class="panel-heading"  style="padding-top:3px;padding-bottom:3px;"><strong>Taluka Wise Medical College List</strong></div>
					<div class="panel-body" style="background-color:#eeeeee;">
						<div class="raw">
							<div class="col-md-2 form-group" id="td_session">
								<? select_session("1","","","","form-control input-sm",$disabled);?>
							</div>
							<div class="col-md-2 form-group" id="td_district">
								<?select_district("1","","","","form-control input-sm",'1');?>
							</div>
							<div class="col-md-2 form-group" id="td_district" align="right" style="padding-top:22px;">
								<input type="submit" name="btn_submit" value="Print" class="btn btn-primary btn-sm" onclick="chk()" target="_blank">
							</div>
						</div>
					</div>
				</div>	
			</div>
			</div>

			<div class="col-md-12">
			<!--take this code in include file-->
			<div class="panel panel-default">
				<div class="panel-heading"  style="padding-top:3px;padding-bottom:3px;"><strong>List of  Colleges</strong></div>
					<div class="panel-body" style="background-color:#eeeeee;">
						<div class="raw">	
							<div class="col-md-12 form-group">						
									<center><h3>Information about Business Institute</h3><center>
							</div>
							<div class="col-md-2 form-group">
								<label>District:-</label>
								<?
									$dist_name= get_val("select DsName from Districts where DsCode='$sel_district'","DsName");
									echo $dist_name;
								?>
							</div>
							<div class="col-md-10 form-group " align="right">
								<label>Acadamic Year:-</label>
								<?
									$getyear=get_val("select SnYear from Sessions where SnSrNo='$m_sel_session'","SnYear");
									echo $getyear;
								?>
							</div>
						
			<table border="1" width="100%" style="border-collapse: collapse;" >
				<thead>
					
					<tr>
						<td rowspan='3' style="text-align:right;padding-top:10px;padding-bottom:10px;"><b>Sr No</b></td>
						<td rowspan='3' style="text-align:right;padding-top:10px;padding-bottom:10px;"><b>Taluka</b></td>
					</tr>
					<tr>	
						<? foreach($ArrLevelName as $SingleLevelName){?>
						<td colspan='4' style="text-align:center;padding-top:10px;padding-bottom:10px;"><b><? echo $SingleLevelName; ?></b></td>
						<? } ?>
						
					</tr>
					
					<tr>
						<? foreach($ArrLevelName as $SingleLevelName){?>
						<td style="text-align:center;padding-top:10px;padding-bottom:10px;">C</td>
						<td style="text-align:center;padding-top:10px;padding-bottom:10px;">I</td>
						<td style="text-align:center;padding-top:10px;padding-bottom:10px;">A</td>
						<td style="text-align:center;padding-top:10px;padding-bottom:10px;">E</td>
						<? } ?>
					</tr>
				</thead>
				<tbody>
				<? 
				foreach($ArrOfTnId as $Index => $SingleTnId){
					
					?>
					<tr>
						<td style="text-align:right;padding-top:10px;padding-bottom:10px;"><b><? echo ++$cnt; ?></b></td>
						<td style="text-align:right;padding-top:10px;padding-bottom:10px;"><b><? echo $ArrOfTnName[$Index];
						?></b></td>
						<? foreach($ArrLevelName as $Index2 => $SingleLevelName){
						$LevelIds=$ArrLevelId[$Index2];
						$taluka_count=get_val("SELECT COUNT(CgCode)as num FROM Colleges where CfTnId='$SingleTnId' and CgId IN (select distinct(CfCgId) from cocolleges where SnNo='$m_sel_session'  )","num");
						$college_code="select CgCode from  Colleges where CfTnId='$SingleTnId'";
						$colleg_result=fexecute($college_code);
						unset($intake);
						while($cal=farray_fetch($colleg_result))
						{
							$get_cgcode=$cal['CgCode'];
							
							 $co_collge="select * from cocolleges where CCgCode='$get_cgcode' and  CfLevelId='$LevelIds' and SnNo='$m_sel_session'";
							$co_collge_result=fexecute($co_collge);
							unset($admited_count);
							unset($enter_count);
							while($info=farray_fetch($co_collge_result))
							{
								$intake[]=$info['Intake'];
							}
							$admited_count[]=get_val("select count(FormNo) as admit from  icrregnforms where BatchNo='$m_sel_session' and CgCode='$get_cgcode'  ","admit");
							$enter_count[]=get_val("select count(FormNo) as enter from  icrregnforms where BatchNo='$m_sel_session' and CgCode='$get_cgcode' and CfApprovStat='H'","enter");
						}
						?>
						<td style="text-align:center;padding-top:10px;padding-bottom:10px;"><?echo $taluka_count;?></td>
						<td style="text-align:center;padding-top:10px;padding-bottom:10px;"><?echo array_sum($intake);?></td>
						<td style="text-align:center;padding-top:10px;padding-bottom:10px;"><?echo array_sum($admited_count);?></td>
						<td style="text-align:center;padding-top:10px;padding-bottom:10px;"><?echo array_sum($enter_count);?></td>
						<? } ?>
					</tr>
				<? } ?>
				</tbody>
				<!--<tr>
					<td colspan="2" align="left"><b>Total</b></td>
					<?/*  foreach($ArrLevelName as $Index2 => $SingleLevelName){
						$LevelIds=$ArrLevelId[$Index2];
						$ArrCCnt="Total_".$LevelIds;
						$ArrCCnt=eval("\$ArrCCnt = \"$ArrCCnt\";");
					?>
							<td align="left"><? echo array_sum($ArrCCnt);  ?></td>
					<?
						}*/
					?>
					
				</tr>-->
				
			</table>
			</div>
			</div>
			</div>
			</div>
		</form>
		<input type="hidden" name="taluka_hide" value="<?echo  $taluka_count;?>">
	</body>
</html>