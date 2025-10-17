<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
extract($_POST);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
?><script>$(".abc").hide();</script><?
if($_GET['spcl_value']=='Exam')
{
	$ValidArray=['ExmId','sel_faculty','sel_course','sel_branch', 'ModCriId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	select_exm_def("1",0,"","form-control input-sm",$disabled," where ExmStat='1' and SnNo='$sel_session'", 'ajax_combo3("AssignModCriSave.php","#AsignCriFrm","#Faculty","",".body_overlay","Faculty")');
}
elseif($_GET['spcl_value']=='Faculty')
{
    $ValidArray=['sel_faculty','sel_course','sel_branch', 'ModCriId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AssignModCriSave.php","#AsignCriFrm","#TdCourse","",".body_overlay","Course")');
}
elseif($_GET['spcl_value']=='Course')
{
	$ValidArray=['sel_course','sel_branch', 'ModCriId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("AssignModCriSave.php","#AsignCriFrm","#TdBranch","",".body_overlay","Branch")');
}
elseif($_GET['spcl_value']=='Branch')
{
    $ValidArray=['sel_branch', 'ModCriId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AssignModCriSave.php","#AsignCriFrm","#TdCrit","",".body_overlay","ModCriteria")');
}
elseif($_GET['spcl_value']=='ModCriteria')
{
    
    $ValidArray=['ModCriId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    SelectModCrit("",'1','','','form-control input-sm',$disabled,'ModCriId','ajax_combo3("AssignModCriSave.php","#AsignCriFrm","#ShowList","",".body_overlay","ShowTable")',$compl);
}
elseif($_GET['spcl_value']=='ApprvCriteria')
{  
    $ValidArray=['sel_session','ExmId','sel_faculty','sel_course','sel_branch','ModCriId','EmId'];
    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            $SaveDetails="False";
            ?><script>
            ajax_combo3("AssignModCriSave.php","#AsignCriFrm","#ShowList","",".body_overlay","ShowTable");
            </script><?
            exit();
        }
    }  
   $GetEmId=get_val("select EmId from AssignModCriteria where SnNo='$sel_session' and SnSrNo='$SnSrNo' and ExmId='$ExmId' and ExmSrNo='$ExmSrNo' and EmId='$EmId' limit 1","EmId");

    if($GetEmId=='')
    {
       $SqlInsert= "INSERT INTO `AssignModCriteria`( `SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `ModCriId`) VALUES ('$sel_session', '$SnSrNo', '$ExmId', '$ExmSrNo', '$EmId','$ModCriId')";
        $ResInsert=fexecute($SqlInsert);
      
        if($ResInsert)
        {
            
            new_alert('fa fa-success', 'Success', 'Criteria Assigned successfully...!', 'Green', 'close','','','','');
            exit();
        }
        else 
        {
            new_alert('fa fa-warning', 'WARNING', 'Unable To Assigned Criteria...!', 'Red', 'close','','','','');
            exit();
        }
        ?><script>
            ajax_combo3("AssignModCriSave.php","#AsignCriFrm","#ShowList","",".body_overlay","ShowTable");
        </script><?
    }
    else
    {
      $GetModCriId=get_val("select ModCriId from AssignModCriteria where SnNo='$sel_session' and SnSrNo='$SnSrNo' and ExmId='$ExmId' and ExmSrNo='$ExmSrNo' and EmId='$EmId' limit 1","ModCriId");
        
        if($GetModCriId == $ModCriId)
        {
                new_alert('fa fa-warning', 'WARNING', 'Already Exists...!', 'Red', 'close','','','','');
                ?><script>
                ajax_combo3("AssignModCriSave.php","#AsignCriFrm","#ShowList","",".body_overlay","ShowTable");
                </script><?
                exit();
            
            //echo "exist";
        }
        else
        {
            //echo "update";
           $Update="update AssignModCriteria set ModCriId='$ModCriId' , EmId='$EmId' where  SnNo='$sel_session' and SnSrNo='$SnSrNo' and ExmId='$ExmId' and ExmSrNo='$ExmSrNo' limit 1";
            $ResUpdate=fexecute($Update);
            if($ResUpdate)
            {
                new_alert('fa fa-success', 'Success', 'Criteria Details Updated successfully...!', 'Green', 'close','','','','');
                ?><script>
                ajax_combo3("AssignModCriSave.php","#AsignCriFrm","#ShowList","",".body_overlay","ShowTable");
                </script><?
                exit();
            }
            else 
            {
                new_alert('fa fa-warning', 'WARNING', 'Unable To Update Criteria Details ...!', 'Red', 'close','','','','');
                exit();
            }
        }
    }
}
elseif($_GET['spcl_value']=='ShowTable')
{

  if($ModCriId!='')
  {
    ?><script>$(".abc").show();</script><?
    include 'AssignModCriTbl.php';
  }
}
?>
