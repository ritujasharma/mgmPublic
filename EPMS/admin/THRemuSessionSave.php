<?
require_once("../shared/shared_files.php");
extract($_POST);
$StuId=$_REQUEST['StuId'];
$TId= $_SESSION['TeacherId'];
if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }


$ShowStudListFunc='ajax_combo3("THRemuSessionSave.php","#THRemuSession","#TdBranch","",".body_overlay","Course2")';


if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    SelectEvalName("1","","","form-control input-sm chosen",$disabled,'',' ajax_combo3("THRemuSessionSave.php","#THRemuSession","#TdExmName","",".body_overlay","Eval");');
    ?>
		<script type="text/javascript">
			$(".chosen").chosen();
		</script>
	<?

}

if($_REQUEST['spcl_value']=='Eval')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("THRemuSessionSave.php","#THRemuSession","#TdFaculty","",".body_overlay","ExamName")');
    exit();
}

if($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("THRemuSessionSave.php","#THRemuSession","#TdCourse","",".body_overlay","Faculty")');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc);
}


if($_REQUEST['spcl_value']=='Course2')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("THRemuSessionSave.php","#THRemuSession","#StudentList","",".body_overlay","ShowTbl")');
}

if($_REQUEST['spcl_value']=='ShowTbl')
{
    ?><script>$(".abc").show();</script><?
    include("THRemuSessionTbl.php");
}
if($_REQUEST['spcl_value']=='SaveTHRemuSession')
{
    $ValidArray=['sel_session','sel_eval','ExmId','sel_faculty','sel_course','sel_branch'];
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
		foreach($get_esid as $key => $value)
		{
			$get_chek=$_REQUEST['chk_'.$value];	
			
			//$total_cnt="total_".$value;
			$get_total=$_REQUEST['total_'.$value];
			
			
			 
			//$min_count="min_count_".$value;
			//$get_min_count=$_REQUEST['min_count_'.$value];
			$get_ans_count=$_REQUEST['ans_count_'.$value];
			$get_rate=$_REQUEST['rate_'.$value];
			
			//multiple insert
			if($get_chek=='yes')
			{
				$insert_rec="INSERT INTO ".TABLE_THESIS_RemuTran." (tr_date, tr_session, tr_teacher_name, tr_course_id, tr_branch_code, tr_ans_count, tr_applicable_rate, tr_total, tr_status,tr_paper,tr_section) VALUES ('$date','$sel_session','$sel_eval','$sel_course','$value','$get_ans_count','$get_rate','$get_total','$status','$sel_ppr','$sel_section')";
				$result=fexecute($insert_rec);
			}
		}
        if($result)
		{
			?><script>
					ajax_combo3("THRemuSessionSave.php","#THRemuSession","#StudentList","",".body_overlay","ShowTbl");
			</script><?
			new_alert('fa fa-check', 'SUCCESS', 'Data Submitted Successfully..!', 'Green', 'close','','','','');
			exit();
			
		}
		else
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select AnyOne Payemnt Status CheckBox..!', 'Red', 'close','','','','');
			exit();
		}
    }

}
?>
