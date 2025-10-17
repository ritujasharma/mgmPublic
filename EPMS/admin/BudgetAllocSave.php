<?php
require_once("../shared/shared_files.php");
extract($_POST);
$Id=$_GET['del_id'];
$login_id=$_SESSION['login_id'];
$TimeStamp=date('Y-m-d h:i:sa');
$GetSnSrNo=GetSnSrNo($sel_session);

$SpclValue=$_REQUEST['spcl_value'];

/*if($SpclValue=="ShowSession")
{
	if($ExmPerTyp=='2' or $ExmPerTyp=='1')
	{
		SelectCodes($condition,$refresh,"multiselect-ui form-control input-sm","SessionTyp",$onclick,$compl,"Session For","SESSIONTYP",$disabled,'1');?>
		<script type="text/javascript"> $("#DivSession").show();</script><?
	}
	else
	{?>
		 <script type="text/javascript"> $("#DivSession").hide();</script> <?
	}
	?>
	<script type="text/javascript">
		ajax_combo3("BudgetAllocSave.php","#BudgAlloc","#amount","",".body_overlay","ShowAmou");
	</script><?
}*/
	


if($SpclValue=="ShowAmou")
{
	if($ExmPerTyp=='2')
	{?>
		<label>No.of Extra Days</label>
		<input type="text" name="ExtraDays" id="ExtraDays" value="<? echo $ExtraDays?>" maxlength="3" class="form-control input-sm" placeholder="Enter Extra Days">
		<script type="text/javascript">
			$("#DayWiseRate").show();$("#NonExmDays").show();$("#amount").show();
			ajax_combo3("BudgetAllocSave.php","#BudgAlloc","#DayWiseRate","",".body_overlay","ShowDayWiseRate");
		</script>
		<?
	}
	elseif($ExmPerTyp=='1' or $ExmPerTyp=='4') //actual days
	{?>
		<script type="text/javascript">
			$("#amount").hide();$("#NonExmDays").hide();$("#DayWiseRate").show();
			ajax_combo3("BudgetAllocSave.php","#BudgAlloc","#DayWiseRate","",".body_overlay","ShowDayWiseRate");
		</script><?
	}
	elseif($ExmPerTyp=='3')//non examination day
	{?>
		<script type="text/javascript">
			$("#amount").hide();$("#DayWiseRate").hide();$("#NonExmDays").show();
			ajax_combo3("BudgetAllocSave.php","#BudgAlloc","#NonExmDays","",".body_overlay","ShowNonExmDays");
		</script><?
	}

	else
	{?>
		
		<script type="text/javascript">$("#DayWiseRate").hide();$("#NonExmDays").hide();</script><?
	}

	//if(in_array('5', $AuthCriteria))
	if($AuthCriteria=='5')
	{?>
		<script type="text/javascript">
			ajax_combo3("BudgetAllocSave.php","#BudgAlloc","#StuCount","",".body_overlay","ShowStuCount");
		</script><?

	}
	
}
if($SpclValue=="ShowDayWiseRate")
{
	if($ExmPerTyp=='4'){ $label="Rate";}else{ $label="Rates of Exam Days";}
	?>
	<label><? echo $label;?></label>
	<input type="text" name="ExmRates" maxlength="5" id="ExmRates" value="<? echo $ExmRates?>" class="form-control input-sm" placeholder="<? echo $label;?>"> 
	<?
	if($ExmPerTyp!='1')
	{?>
		<script type="text/javascript">
		ajax_combo3("BudgetAllocSave.php","#BudgAlloc","#NonExmDays","",".body_overlay","ShowNonExmDays")
		</script><?
	}
	
}

if($SpclValue=="ShowNonExmDays")
{?>
	<label>Rates of Non Exam Days</label>
	<input type="text" name="NonExmRates" maxlength="6" id="NonExmRates" value="<? echo $Rates?>" class="form-control input-sm" placeholder="Enter Non Exam Rate"><?
}

if($SpclValue=="ShowTbl")
{
	include 'BudgetAllocTbl.php';
}


if($SpclValue=="ShowStuCount")
{?>

	<script type="text/javascript"> $('#StuCount').show();</script>
	<label>Count Of Students</label>
	<input type="text" name="StudentCount" id="StudentCount" maxlength="7" value="<? echo $Rates?>" class="form-control input-sm" placeholder="Enter Count Of Students"><?
}

if($SpclValue=="DeleteBudge")
{
	$id=$_REQUEST['del_id'];
	$BAId=get_val("SELECT BAId FROM `BudgAllocChild` where BAChId='$id'","BAId");

	$delBudgAllocChild="update  BudgAllocChild set EntryStat='0' where BAChId='$id'";
	$ResPBudgAllocChild=fexecute($delBudgAllocChild);
	if($ResPBudgAllocChild)
	{
		$BAChIdnum=get_val("SELECT count(BAChId) as BAChIdnum FROM `BudgAllocChild` where BAId='$BAId' and EntryStat='1'","BAChIdnum");
		if($BAChIdnum=='0')
		{
			$delBudgAlloc="update BudgAlloc set EntryStat='0' where BAId='$BAId' limit 1";
			$ResBudgAlloc=fexecute($delBudgAlloc);
		}
		new_alert('fa fa-check','WARNING','Budget Allocation Details Deleted Successfully...!!', 'green', 'close','','','',$Element);
		include 'BudgetAllocTbl.php';exit();
	}
	else
	{
		new_alert('fa fa-check','WARNING','Unable to Delete Budget Allocation Details ...!!', 'green', 'close','','','',$Element);include 'BudgetAllocTbl.php';exit();
	}

}

if($SpclValue=="BudgAllocSave")
{
	$GetBAIdChkDupli=get_val("select BAId from BudgAlloc where SnNo='$sel_session' and SnSrNo='$GetSnSrNo' and BATyp='$RenumTyp' and role_id='$sel_role' and EntryStat='1' limit 1","BAId");

	if(empty($GetBAIdChkDupli))
	{
		$sqlP="INSERT INTO `BudgAlloc`(`SnNo`, `SnSrNo`, `BATyp`, `Role_id`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$sel_session','$GetSnSrNo','$RenumTyp','$sel_role','1','$login_id','$TimeStamp')";
		$ResP=fexecute($sqlP);
		if($sqlP)
		{
			$GetBAId=get_val("select BAId from BudgAlloc where SnNo='$sel_session' and SnSrNo='$GetSnSrNo' and BATyp='$RenumTyp' and role_id='$sel_role' and EntryStat='1' limit 1","BAId");
		}
	}
	else
	{
		$GetBAId=$GetBAIdChkDupli;
	}
	$InsertVal="'$Rates','$ExtraDays','$ExmRates','$NonExmRates','$StudentCount','1','$login_id','$TimeStamp'";
	if(empty($SessionTyp))
	{
		$SessionTyp=array('NA');
	}
	$returnval=InsertIntoBudgAllocChild($SessionTyp,$AuthCriteria,$ExmPerTyp,$GetBAId,$InsertVal);
	if($returnval==true)
	{
		$ValidArray=['ExtraDays','ExmRates','NonExmRates'];
	    foreach($ValidArray as $key => $HtmlEle)
	    {
	        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	    }
		include 'BudgetAllocTbl.php';

		new_alert('fa fa-check','WARNING','Budget Allocated Successfully...!!', 'green', 'close','','','',$Element);
	}
	else
	{
		include 'BudgetAllocTbl.php';
		new_alert('fa fa-check','WARNING','OOPS Something Went Wrong...!!', 'Red', 'close','','','',$Element);exit();
	}
}

function InsertIntoBudgAllocChild($SessionTyp,$AuthCriteria,$ExmPerTyp,$GetBAId,$InsertVal)
{
	foreach ($SessionTyp as $keys => $Session) 
	{
		//foreach ($AuthCriteria as $keyc => $Crite) 
		//{
			$Exp=GetExpression($AuthCriteria,$ExmPerTyp);
			$sqlC="INSERT INTO `BudgAllocChild`( `BAId`, `BAChSnId`, `BAChAuthCriteria`, `BAChExmPeriod`, `BAChRate`, `BAChExDays`, `BAChExmRate`, `BAChNonExmRate`, `BAChStuCount`, `EntryStat`, `EntryBy`, `EntryTime`, `Exp`) VALUES ('$GetBAId','$Session','$AuthCriteria','$ExmPerTyp',$InsertVal,'$Exp')";
			$ResC=fexecute($sqlC);
		//}
	}
	if($ResC){ return true;}else{ return false;}
}


function GetExpression($AuthCriteria,$ExmPeriodTyp)
{
	if($ExmPeriodTyp=='2')//actual +extra
	{ 
		$Expression='($NoOfExmDays * $BAChExmRate)+($BAChExDays * $BAChNonExmRate)';
	}
	elseif($ExmPeriodTyp=='1')//actual
	{ 
		$Expression='($NoOfExmDays * $BAChExmRate)';
	}
	
	elseif($ExmPeriodTyp=='3')
	{ 
		$Expression='($NonExmDays * $BAChNonExmRate)';
	}//non exm days
	elseif($ExmPeriodTyp=='4')//not defined
	{ 
		$Expression='$BAChExmRate';
	}
	
	

	if($AuthCriteria=='5')//Candidate Count + Per Day
	{ 
		$Expression='$CountOfUser*'.$Expression;
	}

	elseif($AuthCriteria=='3')//Per Center Per Visit
	{ 
		$Expression='$CenterCount*($PerVisit*'.$Expression.')';
	}

	elseif($AuthCriteria=='2')//Per Block
	{ 
		$Expression='$BlockCount*('.$Expression.')';
	}
	elseif($AuthCriteria=='2')//Shift Of 08 Hours
	{ 
		$Expression='3*('.$Expression.')';
	}
	
	return $Expression;
}
?>

<script type="text/javascript">
		$(function() {
    $('.multiselect-ui').multiselect({
        includeSelectAllOption: true
    });
});
</script>