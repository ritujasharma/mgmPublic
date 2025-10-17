<?
require_once("../shared/shared_files.php");
extract($_POST);
$StuId=$_REQUEST['StuId'];
$TId= $_SESSION['TeacherId'];
if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }

$ShowStudListFunc='ajax_combo3("ThEvalStudDetailsSave.php","#ThEvalStudDetails","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("ThEvalStudDetailsSave.php","#ThEvalStudDetails","#TdBranch","",".body_overlay","Course2")';
}

if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_faculty","CfLevelId","sel_course"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("THAddRemuSave.php","#THAddRemu","#TdCouLvl","",".body_overlay","Faculty")');
}


if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["CfLevelId","sel_course"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_level($condition,"1","","","form-control input-sm",$disabled,$CoLevelTitle,"CfLevelId","CfLevelId",'return ajax_combo3("THAddRemuSave.php","#THAddRemu","#TdCourse","",".body_overlay","Courselvl")');
    
}

if($_REQUEST['spcl_value']=='Courselvl')
{
    $ArrBlank=["sel_course"];
    
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("THAddRemuSave.php","#THAddRemu","#StudentList","",".body_overlay","ShowTbl")');
    
}

if($_REQUEST['spcl_value']=='ShowTbl')
{
    ?><script>$(".abc").show();</script><?
    include("THAddRemuTbl.php");
}
if($_REQUEST['spcl_value']=='SaveTHAddRemu')
{
     $ValidArray=['sel_session','sel_faculty','CfLevelId','sel_course','NoOfThesis','FlatRate'];
	foreach($ValidArray as $HtmlEle)
	{
		$ArrayDisable=["NoOfThesis","FlatRate","PerThesisRate"];
		foreach($ArrayDisable as $Element)
		{
			if($$HtmlEle=='0')
			{
				new_alert('fa fa-warning', 'WARNING', 'Please Enter Value Greater Than Zero...!', 'Red', 'close','','','',$HtmlEle);
				$SaveDetails="False";
				exit();
			}
			
		}
		
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			$SaveDetails="False";
			exit();
		}
	}

    if($SaveDetails!="False")
	{
        $SqlSel=get_val("select count(*) as cnt from ct_remunration where CfLevelId='$sel_level' and CfCoId='$sel_course' and IsDelete='0' and SnNo='$sel_session'","cnt");
		
		if($SqlSel > 0 )
		{
			new_alert('fa fa-warning', 'WARNING', 'Your selected Course level,Course code is Already Exist...!', 'Red', 'close','','','','');
			exit();
		}
		else
		{
           $SqlIns="Insert into ".TABLE_THESIS_Remu."(CfFcId,CfLevelId,CfCoId,NoOfThesis,FlatRate,PerThesisRate,IsDelete,SnNo,Duration,CondId) values ('$sel_faculty','$CfLevelId','$sel_course','$NoOfThesis','$FlatRate','$PerThesisRate','0','$sel_session','$NoOfHrs','$CondCriteria')";
			$ResSqlIns=fexecute($SqlIns);
			
			if($ResSqlIns)
			{
				?>
					<script>
					ajax_combo3("THAddRemuSave.php","#THAddRemu","#StudentList","",".body_overlay","ShowTbl");
					</script>
				<?
				new_alert('fa fa-success', 'Success', 'Remuneration Details Saved successfully...!', 'Green', 'close','','','','');
				exit();
			}
			else
			{
				new_alert('fa fa-warning', 'WARNING', 'Unable To Save Remuneration Details...!...!', 'Red', 'close','','','','');
				exit();
			}
        }
    }
}

if($_REQUEST['spcl_value']=='edit_state')
{
	$del_id=$_REQUEST['del_id'];
	$SqlEdit="select * from ".TABLE_THESIS_Remu." where Id ='$del_id' limit 1";
	$ResEdit=fexecute($SqlEdit);
	$DataEdit=farray_fetch($ResEdit);
	extract($DataEdit);
	
	$ValidArray=['NoOfThesis','FlatRate','PerThesisRate'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
    }
	?><script>$("#BtnSave").val("Update");
	$('#BtnSave').attr('onclick','return ajax_combo3("THAddRemuSave.php","#THAddRemu","#State_display","",".body_overlay","update_state","<? echo $Id; ?>");');
	</script><?
}

if($_REQUEST['spcl_value']=='update_state')
{
	$ValidArray=['sel_session','sel_faculty','CfLevelId','sel_course','NoOfThesis','FlatRate'];
	foreach($ValidArray as $HtmlEle)
	{
		$ArrayDisable=["NoOfThesis","FlatRate","PerThesisRate"];
		foreach($ArrayDisable as $Element)
		{
			if($$HtmlEle=='0')
			{
				new_alert('fa fa-warning', 'WARNING', 'Please Enter Value Greater Than Zero...!', 'Red', 'close','','','',$HtmlEle);
				$SaveDetails="False";
				exit();
			}
			
		}
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			exit();
		}
	}
	
	$del_id=$_REQUEST['del_id'];
	
	$SqlUpdate="update ".TABLE_THESIS_Remu." set NoOfThesis='$NoOfThesis',FlatRate='$FlatRate',PerThesisRate='$PerThesisRate' where Id='$del_id' limit 1";
	$ResUpdate=fexecute($SqlUpdate);
	$ValidArray=['NoOfThesis','FlatRate','PerThesisRate'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	?><script>$("#BtnSave").val("Save");
	$('#BtnSave').attr('onclick','return ajax_combo3("THAddRemuSave.php","#THAddRemu","#State_display","",".body_overlay","SaveTHAddRemu");');
	</script><?
	
	if($ResUpdate)
    {
		?><script>
		ajax_combo3("THAddRemuSave.php","#THAddRemu","#StudentList","",".body_overlay","ShowTbl");
		</script><?
        new_alert('fa fa-success', 'Success', 'Record Updated Successfully successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else 
	{
        new_alert('fa fa-warning', 'WARNING', 'Unable To Update Remuneration Details...!', 'Red', 'close','','','','');
        exit();
    }
}

if($_REQUEST['spcl_value']=='DeleteBosFacMember')
{
    $del_id=$_REQUEST['del_id'];
	$rm_id=$del_id;
	$SqlDel="update ".TABLE_THESIS_Remu." set IsDelete='1' where Id='$rm_id' limit 1";
	$ResSqlDel=fexecute($SqlDel);
	if(ResSqlDel)
	{
		?><script>
		ajax_combo3("THAddRemuSave.php","#THAddRemu","#StudentList","",".body_overlay","ShowTbl");
		</script><?
		new_alert('fa fa-check', 'SUCCESS',' Remuneration Details Deleted Successfully...!', 'green', 'close','','','');
		exit();
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Remuneration Details...!', 'Red', 'close','','','','');
		exit();
	}
}

?>