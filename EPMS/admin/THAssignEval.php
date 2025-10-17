<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$sid=base64_decode($_GET['A']);
$TechType=base64_decode($_GET['TechType']);
$CheckTeacher=base64_decode($_GET['CheckTeacher']);
$sel_int=$_REQUEST['sel_int'];
$sel_ext=$_REQUEST['sel_ext'];

$CheckTeacher=$_REQUEST['CheckTeacher'];
$SqlTH="select * from ".TABLE_THESIS." where StuId='$sid'";
$ResTH=fexecute($SqlTH);
$DataTH=farray_fetch($ResTH);
extract($DataTH);
$CgId=get_val("select CgId from ".TABLE_ICRREGN." where RgNo='$RgNo' limit 1","CgId");


//used for teachers array//
if($TechType==""){$condi="and Assign_Stat='N'";$con="";}elseif($TechType!=""){$condi="";$con="and TeacherId='$CheckTeacher' and TechType='$TechType' and EntryStat='1'";}
$SqlSel="select TId from ".TABLE_THESIS_DETAILS." where ThesisId='$sid' $condi ";
$ResSqlSel=fexecute($SqlSel);
unset($Id);
while($DataResSqlSel=farray_fetch($ResSqlSel))
{
	extract($DataResSqlSel);
	//$Id[]=$Id;
	$Id[]=$TId;
	
}


//used for assign eval for first time //
if($TechType=='')
{
	//if all are aproved then//
	$count=get_val("select count(*) as cnt from ".TABLE_THESIS_DETAILS." where ThesisId='$sid' and Assign_Stat='Y'","cnt");
	if($count==ASSIGN_EVAL){$disabled="disabled";}else{echo $disabled="";}
	  
	$total_cnt=get_val("select count(*) as cnt from ".TABLE_THESIS_DETAILS." where ThesisId='$sid' ","cnt");
	if($total_cnt!=0) 
	{
		// to disable the internal if already select//
		$AssignI=get_val("select Assign_Stat from ".TABLE_THESIS_DETAILS." where ThesisId='$sid' and TechType='I'","Assign_Stat");
		if($AssignI=='N'){$dis="";}else{$dis="disabled";}

		$app_stat=get_val("select App_Stat from " . TABLE_THESIS . " where 	`StuId`='$sid'limit 1","App_Stat");
	}
}

?>
<html>
<head>

<link rel="stylesheet" href="../css/multiselect.css" type="text/css">
<script type="text/javascript" src="../js/multiselect.js"></script>
<script type="text/javascript">
$(function() 
{
	$('.multiselect-ui').multiselect({
		includeSelectAllOption: true
	});
});
</script>
<style type="text/css">
#StudDocDetailsTbl thead tr {
        background-color:#d8d6d4;
    }
    #StudDocDetailsTbl thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    #StudDocDetailsTbl tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }

	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script>
        function SaveDocument11()
        {
			 $.ajax({
                url: "THAssignGuideSave.php?spcl_value=SaveStuDetails&del_id=0",
                type: "POST",
                data:  new FormData($('#AssignGuide')[0]),
                beforeSend: function() {
                    $('.body_overlay').show();
                },
                contentType: false,
                processData:false,
                success: function(response) {
					
                    $('#StuStatus').html(response);
                    $('.body_overlay').hide();
                }	        
            });
        }
</script>
</head>
<body onload="changeHashOnLoad();">

<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="THAssignEval" id="THAssignEval" method="POST" enctype="multipart/form-data" autocomplete="off">
<div class="container-fluid">
<div class="panel panel-default" style="border-color: #9a9190;margin-top:-10px;">
    <div class="panel-heading" style="background-color: #9a9190; border-color: #9a9190;">Student Details</div>
     <div class="panel-body">
					<div class="row" style="padding-top:6px; padding-bottom:6px;">
						<?include("ThStudComDetailView.php");
                        $CgName=get_val("select CgName from Colleges where CgId='$CgId'limit 1","CgName");
                        
                        $TeacherName=get_val("select FullName from ".TABLE_TPROFILE." where TeacherId='$TeacherId' limit 1","FullName");
						?>
						<div class="form-group col-md-10">
							<span style="color:black;font-size:15px;"><b>College Name:</b><?echo  "  ".$CgId."-".$CgName;?></span>
						</div>

                        <div class="form-group col-md-10">
						<? 
						$app=['G','E'];
						if(!in_array($app_stat,$app) )
						{ $label="Guide:";}
						   else{ $label="Requested Guide:";}?>
							<span style="color:black;font-size:15px;"><b><?echo $label;?> </b><?echo  "  ".$TeacherName;?></span>
						</div>
                    </div>
					<br>
                    <? //validation of session calendar for documents//
                    if(SESSION_CALENDAR=="True")
                    {
                        if($TechType!='')
					    {
							if($TechType=='I'){$ReportType='35';}elseif($TechType=='E'){$ReportType='36';}
                           	$sql="select ExmId,SnSrNo,EfEmId from ExamForms   where EfId='$EfId'  and EfRollNo!='' and EfPayStat='E' ";
                            $res=fexecute($sql);
                            $count=0;
                            while($data=farray_fetch($res))
                            {
                                extract($data);
                            }
                            $SnDtType=DataEntryStat($ExmId, $EfEmId,$ReportType, $CurrentDate, $ExtraParam, "1", "Exam Form Filling Date Is Closed...!");
                            if($SnDtType=="")
                            {
								$disass="";
							    $disabled="";
                            }
                            else
                            {
								$SnDtType;
								$disass="disabled";
                                $disabled="disabled";
                                $text="While the session is opened you cannot able to Re-Assign the Evaluator...!";
                                ?><script>
                                $('#pid').html('While the session is opened you cannot able to Re-Assign the Evaluator...!');
                                </script><?
							}
                        }
                    }?>

					<div class="row" style="padding-top:10px; padding-bottom:10px;">
							
                    <? if($TechType=="")
					{?>
						<div class="form-group col-md-3" >
							<? 
							 $sql="select t.TId,t.FullName from ".TABLE_TPROFILE." as t inner join ".TABLE_TSUB." as tt on 	t.TId=tt.TId where tt.CgId='$CgId'  and tt.CfCoId='$CfCoId' and tt.CfFacId='$CfFcId' and tt.CfCoLvlId='$CfLevelId' and tt.CfBrId='$CfBrId' and t.TechType='I' and t.TId NOT IN (select TId from ".TABLE_THESIS." where StuId='$sid' ) and  t.TId NOT IN ( '" . implode($Id, "', '") . "' )";
								
							SelectInEval("1","","","form-control input-sm chosen",$dis,'','ajax_combo3("THAssignEvalSave.php","#THAssignEval","#StuStatus","",".body_overlay","StuStatus")',$sql); ?>
						</div>
						<div class="form-group col-md-2" id="tdex">
							<label for="session">External Evaluator</label>
							<?
							$sql="select t.TId,t.FullName from ".TABLE_TPROFILE." as t inner join ".TABLE_TSUB." as tt on t.TId=tt.TId where tt.CgId='$CgId' and tt.CfFacId='$CfFcId' and tt.CfCoId='$CfCoId' and  tt.CfCoLvlId='$CfLevelId' and tt.CfBrId='$CfBrId'  and t.TechType='E' and t.TId NOT IN (select TId from ".TABLE_THESIS." where StuId='$sid' ) and  t.TId NOT IN ( '" . implode($Id, "', '") . "' )";	
								
							$result=fexecute($sql);
							$cnt=fnum_rows($result);?>									
							<select name="teachers[]" id="teachers[]" multiple="multiple" class="form-control input-sm multiselect-ui"  <?echo $disabled;?>>
							<?while($data=farray_fetch($result))
							{
							extract($data); ?>
							<option id="<?=$TId?>" value="<?=$TId;?>"><?echo $FullName;?></option>
							<? }?>
							</select>
						</div>
                     <?}
                     elseif($TechType=="I")
                     {?>
                         <div class="form-group col-md-3" >
                             <? 
                            $sql="select t.TId,t.FullName from ".TABLE_TPROFILE." as t inner join ".TABLE_TSUB." as tt on t.TId=tt.TId where tt.CgId='$CgId' and  tt.CfFacId='$CfFcId' and tt.CfCoId='$CfCoId' and  tt.CfCoLvlId='$CfLevelId'   and t.TechType='I' and t.TId NOT IN (select TId from ".TABLE_THESIS." where StuId='$sid' ) and  t.TId NOT IN ( '" . implode($Id, "', '") . "' )";
                                 
                             SelectInEval("1","","","form-control input-sm chosen",$disass,'','ajax_combo3("THAssignEvalSave.php","#THAssignEval","#StuStatus","",".body_overlay","StuStatus")',$sql); ?>
                         </div>
                     <?}
                     elseif($TechType=="E")
                     {
						?>
						 <div class="form-group col-md-3" >
                             <? 
                             $sql="select t.TId,t.FullName from ".TABLE_TPROFILE." as t inner join ".TABLE_TSUB." as tt on t.TId=tt.TId where tt.CgId='$CgId' and tt.CfFacId='$CfFcId' and tt.CfCoId='$CfCoId' and  tt.CfCoLvlId='$CfLevelId'   and t.TechType='E' and t.TId NOT IN (select TId from ".TABLE_THESIS." where StuId='$sid' ) and  t.TId NOT IN ( '" . implode($Id, "', '") . "' )";	
                                 
                             SelectExEval("1","","","form-control input-sm chosen",$disass,'','ajax_combo3("THAssignEvalSave.php","#THAssignEval","#StuStatus","",".body_overlay","StuStatus")',$sql); ?>
                         </div>
                     <?}?>
							

                    <? if($count!=ASSIGN_EVAL)
					{?>
							<div class="col-md-1">
							<input style="margin-top:22px;width:100%;background-color:grey !important;color:white !important" type="button" name="BtnSave" id="BtnSave" value="Save" class="btn  btn-sm" <?echo $disabled?> onclick='ajax_combo3("THAssignEvalSave.php","#THAssignEval","#StuStatus","",".body_overlay","SaveStuDetails");'  />		
							</div>
				   <?}?>
								<div class="col-md-1" >
								<?
									if($TechType=="")
									{
										?>
										<!-- <a href="THStudList.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a> -->
										<a href="THStudList.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
									<?}
									elseif($TechType!="")
									{
										?><a href="THChangeEval.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a><?
									}?>
									
								</div>
						</div>	
						<div id="show" class="col-md-10 " >
						<p id="pid" style="color:red;font-size:16px;"> <? echo $text;?></p>
					</div>	
							<?if($TechType==""){?>
							<div class="col-md-12" style="padding-left:0;">
								<table id="StudDocDetailsTbl" align="center" width="100%" style="padding-top:50px;">
									<thead>
										<tr>
											<th  style="text-align:center">Sr No.</th>
											<th>Evaluator Name</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody>
									<?
									$SqlStatus="select * from ".TABLE_THESIS_DETAILS." where ThesisId='$sid' $con";
									$ResSqlStatus=fexecute($SqlStatus);
									while($DataSqlStatus =farray_fetch($ResSqlStatus))
									{
										extract($DataSqlStatus);
										$FullName=get_val("select FullName from ".TABLE_TPROFILE." where TeacherId='$TeacherId'","FullName");
										if($TechType=='I'){$type="Internal";}elseif($TechType=='E'){$type="External";}
										?>
											<tr>
												 <td style="text-align:center; vertical-align:middle;"><? echo ++$Count; ?></td>
												 <td class="text-left">
													<? echo $FullName." "."(".$type.")"; ?>
												</td>
												 <td class="text-left">
												 <? 
												// $Assign_Stat=get_val("select Assign_Stat from thesis_detail where ThesisId='$StuId' and TeacherId='$TeacherId' ","Assign_Stat");
												if($Assign_Stat=="Yes")
												{?>Assigned
												<?}
												 elseif($Assign_Stat=="Y" || $Assign_Stat=="R")
												 {?>Accepted
												 <?}
												 elseif($Assign_Stat=="N")
												 {?>Rejected
												 <?}?>
												 </td>
												 
												<input type="hidden" name="TId[]" value="<?echo $TId;?>" >
									
											</tr>
											<input type="hidden" name="StuId" value="<?echo $StuId;?>"/>
										<?}?>
										<?if($Count==0)
										{?>
											<tr>
												<td style="text-align:center;color:red; vertical-align:middle;" colspan="11">No Records Found...!</td>
										   </tr>
										<?}?>
								</table>
						   </div>
						  <?}?> 	 
					</div>
                </div>
            </div>
			<input type="hidden" name="StuId" value="<?echo $sid;?>"/>
            <input type="hidden" name="CheckTeacher" value="<?echo $CheckTeacher;?>"/>
			<input type="hidden" name="TechType" value="<?echo $TechType;?>"/>
        </div>
		</form>
		<div id="StuStatus">
		</div>
		
</body>
<footer id="main">
<?php require_once("../shared/footer.php"); ?>
</footer>
</html>
