<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
extract($_POST);

if($_GET['spcl_value']=='Exam')
{
	$ValidArray=['ExmId','sel_faculty','sel_course','sel_branch','EmId','sel_college'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	select_exm_def("1",0,"","form-control input-sm",$disabled," where ExmStat='1' and SnNo='$sel_session'",
        'ajax_combo3("StuDataSave.php","#StuData","#Faculty","",".body_overlay","Faculty")');
	?><script type="text/javascript">$(".abc").hide();$("#ExpXls").attr("disabled",false);$("#BtnPrint").attr("disabled",false); </script>  <?
}

elseif($_GET['spcl_value']=='Faculty')
{
    $ValidArray=['sel_faculty','sel_level','sel_course','sel_branch','EmId','sel_college'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("StuDataSave.php","#StuData","#CoLevel","",".body_overlay","CoLevel")');
    ?><script type="text/javascript">$(".abc").hide();$("#ExpXls").attr("disabled",false);$("#BtnPrint").attr("disabled",false); </script>  <?
}
elseif ($_GET['spcl_value']=='CoLevel') 
{
    $ValidArray=['sel_level','sel_course','sel_branch','EmId','sel_college'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    select_level($condition,"1",$required,$size,"form-control input-sm",$disabled,$label,$name,$value,'ajax_combo3("StuDataSave.php","#StuData","#TdCourse","",".body_overlay","Course")',$compl,$AllId,$multicheckbox,$IsLabel,$IsEduDets,$AllLabel,$sql);
}
elseif($_GET['spcl_value']=='Course')
{
	$ValidArray=['sel_course','sel_branch','EmId','sel_college'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    ?><script>
        
        $("<option value='All'>All Courses</option>").insertAfter("#sel_course option:first");

    </script>
    <? 
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("StuDataSave.php","#StuData","#ShowList","",".body_overlay","ShowList");ajax_combo3("StuDataSave.php","#StuData","#TdBranch","",".body_overlay","Branch");ajax_combo3("StuDataSave.php","#StuData","#college","",".body_overlay","college");','','','','','','','','1');
    ?><script type="text/javascript">$(".abc").show();$("#ExpXls").attr("disabled",false);$("#BtnPrint").attr("disabled",false); </script>  <?
}
elseif($_GET['spcl_value']=='Branch')
{
	$ValidArray=['sel_branch','EmId','sel_college'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    if ($sel_course=='All') 
    {
        $CondBranch="and CfCoId in (select CfCoId from Courses where CfFcId='$sel_faculty' and CfLevelId='$sel_level' and IsExamDept='1' and EntryStat='1')";
    }
    else
    {
        $CondBranch="and CfCoId='$sel_course'";
    }
    ?><label>Branch- Pattern</label><?

    $sql="select CfBrId, concat('Branch : ', branch_name,' - Pattern : ',pattern_name) as branch_name from " . TABLE_BRANCH . " where  CfCoId!='' and EntryStat='1' $CondBranch";
    sel_property('sel_branch',$sql,'CfBrId','branch_name',$selectedval,"1",$required=0,'','form-control input-sm',$disabled,'ajax_combo3("StuDataSave.php","#StuData","#TdExam","",".body_overlay","Exam1")',$AllId=0,$AllLabel='N',$multicheckbox=0,$selectAllActive=0); 
	//select_branch("1","0","","form-control input-sm",$disabled,$CondBranch,'ajax_combo3("StuDataSave.php","#StuData","#TdExam","",".body_overlay","Exam1")');
	?><script type="text/javascript">$(".abc").show();$("#ExpXls").attr("disabled",false);$("#BtnPrint").attr("disabled",false); </script>  <?
    
    ?><script>ajax_combo3("StuDataSave.php","#StuData","#ShowList","",".body_overlay","ShowList");</script><?
}
elseif($_GET['spcl_value']=='Exam1')
{
	$ValidArray=['EmId','sel_college'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    if ($sel_course=='All') 
    {
        $CondEmId="and CfCoId in (select CfCoId from Courses where CfFcId='$sel_faculty' and CfLevelId='$sel_level' and IsExamDept='1' and EntryStat='1')";
    }
    else
    {
        $CondEmId="and CfCoId='$sel_course'";
    }
    ?><label>Exam</label><?
    $sql="select EmName, EmId from " . TABLE_EXAMS . " where  EntryStat='1' and CfBrId='$sel_branch' $CondEmId";
    sel_property('EmId',$sql,'EmId','EmName',$selectedval,"1",$required=0,'','form-control input-sm',$disabled,'ajax_combo3("StuDataSave.php","#StuData","#college","",".body_overlay","college")',$AllId=0,$AllLabel='N',$multicheckbox=0,$selectAllActive=0);
	?><script type="text/javascript">$(".abc").show(); $("#ExpXls").attr("disabled",false);$("#BtnPrint").attr("disabled",false);</script>  <?
}elseif ($_GET['spcl_value']=='college') 
{
	$ValidArray=['sel_college'];
    foreach($ValidArray as $HtmlEle)
    {
		 ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
    ?><script>
        
        $("<option value='All'>All Colleges</option>").insertAfter("#sel_college option:first");

    </script>
    <?
    if ($sel_course=='All') 
    {
        $CondEmId="CfCoId in (select CfCoId from Courses where CfFcId='$sel_faculty' and CfLevelId='$sel_level' and IsExamDept='1' and EntryStat='1') and";
    }
    else
    {
        $CondEmId="CfCoId='$sel_course' and";
    }
    unset($CfCgId);
    $sql_cg="select CfCgId from cocolleges where $CondEmId SnNo='$sel_session' and EntryStat='1'";
    $res_sql=fexecute($sql_cg);
    while ($row=farray_fetch($res_sql)) 
    {
        
        $CfCgId[]=$row['CfCgId'];
    }
	select_college("1","","","form-control input-sm chosen",$disabled," where CgId in ( '" . implode($CfCgId, "', '") . "' ) and CfFcId='$sel_faculty'","",'ajax_combo3("StuDataSave.php","#StuData","#ShowList","",".body_overlay","ShowList");','','','','1');
	?><script type="text/javascript">$(".abc").show();$("#ExpXls").attr("disabled",false);$("#BtnPrint").attr("disabled",false); </script>  
    <?
   
}
/*elseif($_GET['spcl_value']=='Center')
{
	$ValidArray=['sel_center'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    ?><script type="text/javascript">$(".abc").hide(); </script>  <?
    $ExmSrNo=GetExmSrNo($ExmId);
	$CtDefSql="select ExmId from CtDefExam where ExmSrNo='$ExmSrNo' and ExmStat='1'";
	$CtDefRes=fexecute($CtDefSql);unset($ArrExmId);
	while($CtDefData=farray_fetch($CtDefRes))
	{
		$ArrExmId[]=$CtDefData['ExmId'];
	}
	if ($_SESSION['CgId']!='')
    {
    	$CgId=$_SESSION['CgId'];
    	$CentCond="and CenterId='$CgId'";
    }
	$RecentExmId=get_val("select ExmId from CtAssiColgThEx where Centre_type='TH' and EntryStat='1' and ExmId in ( '" . implode($ArrExmId, "', '") . "' ) order by id desc limit 1","ExmId");
	select_center("1","0","","form-control input-sm","","  where CgId IN(SELECT distinct(CenterId) from CtAssign_student_th where EntryStat='1' and ExmId='$ExmId' and SnNo='$sel_session' $CentCond)",'ajax_combo3("StuDataSave.php","#AssignBlock","#ShowList","",".body_overlay","ShowList")');
	
}*/
elseif($_GET['spcl_value']=='ShowList')
{
    include 'StuDataTbl.php';
	// if ($sel_college=="") 
	// { 
		?>
        <!-- <script type="text/javascript">$(".abc").show();$("#ExpXls").attr("disabled",false);$("#BtnPrint").attr("disabled",false); </script>  -->
         <?
	// 	include 'StuDataTbl.php';
	// }
    // else{
        ?>
        <!-- <script type="text/javascript">$(".abc").hide();$("#ExpXls").attr("disabled",true);$("#BtnPrint").attr("disabled",true); </script> -->
          <?
    // }
}

?>
<script type="text/javascript">
	$(".chosen").chosen();
</script>