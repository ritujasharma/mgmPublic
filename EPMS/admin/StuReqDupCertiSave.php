<?
session_start();
$login_id=$_SESSION['login_id'];
require_once("../shared/shared_files.php");
extract($_POST);
$del_id=$_REQUEST['del_id'];
$ArrFaculty = explode("|",$CfFcId);
$ArrCourse = explode("|",$CfCoId);
$ArrBranch = explode("|",$CfBrId);

if($_REQUEST['spcl_value']=='Req_Type')
{
	$ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","Reason"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script type="text/javascript">
        $("#TcLcId").val("");
        $("#btn_save").val("Apply");
        // $("#btn_save").attr('onclick','ajax_combo3("ApplyTcLcSave.php","#TcLcForm","#SaveMsg","",".body_overlay","ApplyTcLc")');
        ajax_combo3("StuReqDupCertiSave.php", "#DupReqForm","#ShowList","", ".body_overlay", "ShowReqist");
    </script><?
} 
elseif($_REQUEST['spcl_value']=='Faculty')
{
	$ArrBlank=["sel_course","sel_branch","EmId","Reason"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $condition=" and CfCoId IN ( '" . implode($ArrCourse, "', '") . "' )";
    select_course($condition,"1","","","form-control input-sm","",'ajax_combo3("StuReqDupCertiSave.php", "#DupReqForm","#DivBranch","", ".body_overlay", "Course")',"","","","1");
    $condition = "";
    ?>
    <script type="text/javascript">
        $("#TcLcId").val("");
        $("#btn_save").val("Apply");
        // $("#btn_save").attr('onclick','ajax_combo3("ApplyTcLcSave.php","#TcLcForm","#SaveMsg","",".body_overlay","ApplyTcLc")');
        ajax_combo3("StuReqDupCertiSave.php", "#DupReqForm","#ShowList","", ".body_overlay", "ShowReqist");
    </script>
    <?
}
elseif($_REQUEST['spcl_value']=='Course')
{
	$ArrBlank=["sel_branch","EmId","Reason"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $condition = " and CfBrId IN ( '" . implode($ArrBranch, "', '") . "' )";
    select_branch("1","1","","form-control input-sm","",$condition,'ajax_combo3("StuReqDupCertiSave.php", "#DupReqForm","#DivExam","", ".body_overlay", "Branch")',"","1");
    $condition = "";
    ?>
    <script type="text/javascript">
        $("#TcLcId").val("");
        $("#btn_save").val("Apply");
        // $("#btn_save").attr('onclick','ajax_combo3("ApplyTcLcSave.php","#TcLcForm","#SaveMsg","",".body_overlay","ApplyTcLc")');
        ajax_combo3("StuReqDupCertiSave.php", "#DupReqForm","#ShowList","", ".body_overlay", "ShowReqist");
    </script>
    <?
}
elseif($_REQUEST['spcl_value']=='Branch')
{
	$ArrBlank=["EmId","Reason"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $condition = " and  EmId IN (SELECT distinct(EfEmId) FROM ".TABLE_EXAMFORMS." WHERE EfRgId = '$RgNo' ) ";
    select_exam("1","","","form-control input-sm","",$condition,'ajax_combo3("StuReqDupCertiSave.php", "#DupReqForm","#ShowList","", ".body_overlay", "Exam")',"","","","1");
    $condition = "";
    ?>
    <script type="text/javascript">
        $("#TcLcId").val("");
        $("#btn_save").val("Apply");
        // $("#btn_save").attr('onclick','ajax_combo3("ApplyTcLcSave.php","#TcLcForm","#SaveMsg","",".body_overlay","ApplyTcLc")');
        ajax_combo3("StuReqDupCertiSave.php", "#DupReqForm","#ShowList","", ".body_overlay", "ShowReqist");
    </script>
    <?
}
elseif($_REQUEST['spcl_value']=='Exam')
{
    
    $ArrBlank=["Reason"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?>
        <script type="text/javascript">
            ajax_combo3("StuReqDupCertiSave.php", "#DupReqForm","#ShowList","", ".body_overlay", "ShowReqist");
        </script>
    <?
   /*  ?>
    <script type="text/javascript">
        $("#TcLcId").val("");
        $("#btn_save").val("Apply");
        // $("#btn_save").attr('onclick','ajax_combo3("ApplyTcLcSave.php","#TcLcForm","#SaveMsg","",".body_overlay","ApplyTcLc")');
        ajax_combo3("StuReqDupCertiSave.php", "#DupReqForm","#ShowList","", ".body_overlay", "ShowReqist");
    </script>
    <? */
}
elseif($_REQUEST['spcl_value']=='SaveDupCerti')
{
    $ValidArray=["Req_Type","sel_faculty","sel_course","sel_branch","EmId","Reason"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }

    $StuSnNo = get_val("select SnNo from Sessions where SnStatus='O' limit 1","SnNo");
    $TcLcId = get_val("select TcLcId from ".TABLE_TCLCMASTER." where TcLcMode='$Req_Type' and StuSnNo='$StuSnNo' and StuFacId='$sel_faculty' and StuCoId ='$sel_course' and StuBrId='$sel_branch' and StuEmId='$EmId' and StuSrcCgId='$CgId' and TcLcStat='1' and StuUniqId='$UniqId' limit 1","TcLcId");

    if($TcLcId!='')
    {
        new_alert('fa fa-warning', 'WARNING', 'Already Exist...!', 'Red', 'close','','','');
        ?>
        <script type="text/javascript">
            ajax_combo3("StuReqDupCertiSave.php", "#DupReqForm","#ShowList","", ".body_overlay", "ShowReqist");
        </script>
        <?
        exit();
    }
    else
    {
        $InsertSql="INSERT INTO ".TABLE_TCLCMASTER." (`TcLcMode`, `StuUniqId`, `StuRgNo`,`StuSnNo`, `StuFacId`, `StuCoId`, `StuBrId`, `StuEmId`, `StuSrcCgId`, `StuDestCgId`, `TcLcFile`,`TcLcReason`,`TcLcRemark`,`StuPayStat`,`SrcCgVeriStat`,`DestCgVeriStat`, `TcLcStat`, `EntryStat`, `EntryBy`, `EntryTime`)values('$Req_Type','$UniqId','$RgNo','$StuSnNo','$sel_faculty','$sel_course','$sel_branch','$EmId','$CgId','NULL','$TcLcFile','$Reason','','1','0','0','1','E', '$login_id', '$CurrentTime')";
        $ResInsert=fexecute($InsertSql);
        $LastId = $conn->insert_id;
        if($ResInsert)
        {
            if($UniqId!='')
			{
                $path="../uploads/".$UniqId;
				if(!file_exists($path))
				{
					mkdir($path,0777);
				}
                $DocProfile=$_FILES['TcLcFile']['name'];
                
                if($DocProfile!="")
				{
                    $ext=pathinfo($DocProfile, PATHINFO_EXTENSION);
					if($ext!='')
					{
						$FileName="Dup_".$UniqId.$LastId.".".$ext;
					}
					else
					{
						$FileName='';
                    }
                    $FileName_Final="../uploads/".$UniqId."/".$FileName;
                    move_uploaded_file($_FILES['TcLcFile']['tmp_name'], $FileName_Final);
                    
                    $TcLcFile=$FileName;
					
					$UpdTcLcMaster="Update TcLcMaster set TcLcFile='$TcLcFile' where TcLcId='$LastId' limit 1";
					$ResUpd=fexecute($UpdTcLcMaster);
                }
                else
				{
					$StuProfFile=get_val("SELECT TcLcFile FROM TcLcMaster WHERE `StuUniqId`='$UniqId' LIMIT 1","TcLcFile");
					if($StuProfFile=="")
					{
						new_alert('fa fa-warning', 'WARNING', 'Please Upload Doc..!', 'Red', 'close','','','','TcLcFile');
						exit();
					}
				}
            }

            $ArrBlank=["TcLcFile","Reason"];
            foreach($ArrBlank as $Element)
            {
                ?><script>$("#<?echo $Element;?>").val("");</script><?
            }
            ?>
            <script type="text/javascript">
                ajax_combo3("StuReqDupCertiSave.php", "#DupReqForm","#ShowList","", ".body_overlay", "ShowReqist");
            </script>
            <?
            new_alert('fa fa-check', 'SUCCESS',' Details Saved Successfully...!', 'green', 'close','','','');
            exit();
        }
        else
        {
            new_alert('fa fa-warning', 'WARNING', 'Unable To Save Details...!', 'Red', 'close','','','');
            exit();
        }
    }
}
elseif($_REQUEST['spcl_value']=='ShowReqist')
{
    if($Req_Type!="" and $sel_faculty!='' and $sel_course!='' and $sel_branch!='' and $EmId!='')
    {
        ?><script>$(".abc").show();</script><?
        require('StuReqDupCertiTbl.php');  
    }  
} 
elseif($_REQUEST['spcl_value']=='DeleteReq')
{
    $DelTcLc="update ".TABLE_TCLCMASTER." set TcLcStat='0' where TcLcId='$del_id' limit 1";
    $ResDelTcLc=fexecute($DelTcLc);
    if($ResDelTcLc)
    {
        $ArrBlank=["TcLc_Type","sel_faculty","sel_course","sel_branch","EmId","Reason"];
        foreach($ArrBlank as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script><?
        }
        ?>
        <script type="text/javascript">
            $("#TcLcId").val("");
            $("#btn_save").val("Save");
            $("#btn_save").attr('onclick','ajax_combo3("StuReqDupCertiSave.php","#DupReqForm","#SaveMsg","",".body_overlay","Req_Type")');
            ajax_combo3("StuReqDupCertiSave.php", "#DupReqForm","#ShowList","", ".body_overlay", "ShowReqist");
        </script>
        <?
        new_alert('fa fa-check', 'SUCCESS', 'Record Deleted Successfully...!', 'green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Record...!', 'Red', 'close','','','');
        exit();
    }
}
?>
