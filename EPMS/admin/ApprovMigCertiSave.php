<?
session_start();
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}
if($_REQUEST['spcl_value']=='TcLc_Type')
{
    $ArrBlank=["sel_session","sel_faculty","sel_level","sel_course","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($_REQUEST['spcl_value']=='Session')
{
    $ArrBlank=["sel_faculty","sel_level","sel_course","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	?><script>$(".abc").hide();</script><?
}
elseif($_REQUEST['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_level","sel_course","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	?><script>$(".abc").hide();</script><?
}
elseif($_REQUEST['spcl_value']=='CoLevel')
{
	$ArrBlank=["sel_course","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","","","form-control input-sm",$disabled,'ajax_combo3("ApprovMigCertiSave.php","#MigApprvFrom","#SaveMessage","",".body_overlay","Course");',"","","",$compl,$IsAcad,$IsExam,$IsBoth,"1",$AllId,$AllLabel,"1","1",$selectAllActive);
	?><script>$(".abc").hide();</script><?
}
elseif($_REQUEST['spcl_value']=="Course")
{
    if($_SESSION['CgId']=='')
    {
        ?>
        <script>ajax_combo3("ApprovMigCertiSave.php","#MigApprvFrom","#DivCollege","",".body_overlay","ShowCollege");</script>
        <script>ajax_combo3("ApprovMigCertiSave.php","#MigApprvFrom","#ShowStudList","",".body_overlay","ShowStudList");</script>
        <?
    }
    elseif($_SESSION['CgId']!='')
    {
        ?><script>ajax_combo3("ApprovMigCertiSave.php","#MigApprvFrom","#ShowStudList","",".body_overlay","ShowStudList");</script><?
    }
	?><script>$(".abc").hide();</script><?
}
elseif($_REQUEST['spcl_value']=="ShowCollege")
{
    $Condition=" where CfFcId like '%$sel_faculty%'";
    select_college("1","","","form-control input-sm chosen","",$Condition,"",'ajax_combo3("ApprovMigCertiSave.php","#MigApprvFrom","#ShowStudList","",".body_overlay","ShowStudList");',$compl,$AllId,$AllLabel,$IncludeCgCode,"","1");
    $Condition="";
	?><script>$(".abc").hide();</script><?
}
elseif($_REQUEST['spcl_value']=="ShowStudList")
{	
	?><script>$(".abc").hide();</script><?
	if($sel_session!='' and $sel_faculty!='' and $sel_level!='' and $sel_course!='')
    {
		?><script>$(".abc").show();</script><?
        require("ApprovMigCertiTbl.php");
    }
}
elseif($_REQUEST['spcl_value']=="ApprvMig")
{
    foreach ($AllStudentList as $key => $StuId) 
    {
        $StuUniqId = $AllStudentUniqueId[$key];
        
        $ApprId="TcLcAppr_".$StuId;
        $RrmkId="TcLcRemrk_".$StuId;
        $GenId="TcLcGen_".$StuId;
        $TcLcAppr = $_REQUEST[$ApprId];
        $TcLcRemrk = $_REQUEST[$RrmkId];
        $TcLcGen = $_REQUEST[$GenId];
        
        $path="../uploads/MigCertiUnivUploads/".$StuUniqId;
        if(!file_exists($path))
        {
            mkdir($path,0777);
        }
        $Document=$_FILES['Doc'.$StuId]['name'];
       
        if($Document=="" and $TcLcAppr==1)
        {
            new_alert('fa fa-warning', 'WARNING', 'Please upload document...!', 'Red', 'close','','','',$Document);
            exit();
        }
        else
        {
            $Ext=pathinfo($Document, PATHINFO_EXTENSION);
            if($Ext!='')
            {
                ///$FileName= "Dup_".$StuUniqId."_".$StuId.".".$Ext;
                $FileName= "Mc_".$StuUniqId."_".$StuId.".".$Ext;
            }
            else
            {
                $FileName='';
            }
            $FileNameFinal="../uploads/MigCertiUnivUploads/".$StuUniqId."/".$FileName;
            move_uploaded_file($_FILES['Doc'.$StuId]['tmp_name'], $FileNameFinal);
            $UnivFile=$FileName;
        

            if($TcLcGen!=1)
            {
                if($TcLcAppr==2 and $TcLcRemrk=='')
                {
                    new_alert('fa fa-warning', 'WARNING', 'Please Enter Remark...!', 'Red', 'close','','','',$RrmkId);
                    exit();
                }

                if($TcLcGen!=1)
                {
                $TcLcGen = '0';
                }
                if($TcLcAppr!="")
                {
                    $UpdSql = "UPDATE TcLcMaster set UnivVeriStat='$TcLcAppr' , UnivVeriRmk='$TcLcRemrk' , TcLcGenStat ='$TcLcGen' , UnivFile='$UnivFile', EntryBy='$login_id', EntryTime ='$CurrentTime' where StuUniqId ='$StuUniqId' and TcLcId ='$StuId' and TcLcStat='1' limit 1";
                    $ResUpdSql=fexecute($UpdSql);
                }
             
            }
            if($TcLcGen==1)
            {
                $UpdSql = "UPDATE TcLcMaster set TcLcGenStat ='$TcLcGen', EntryBy='$login_id', EntryTime ='$CurrentTime' where StuUniqId ='$StuUniqId' and TcLcId ='$StuId' and TcLcStat='1' limit 1";
                $ResUpdSql=fexecute($UpdSql);
            }
        }

    }
    if ($ResUpdSql) 
    {
        ?><script>
            ajax_combo3("ApprovMigCertiSave.php","#MigApprvFrom","#ShowStudList","",".body_overlay","ShowStudList");
        </script><?
        new_alert('fa fa-check', 'SUCCESS',' Details Update Successfully...!', 'green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Save Details...!', 'Red', 'close','','','');
        exit();
    }  
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>