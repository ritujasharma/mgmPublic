<?
session_start();
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

if($ApproveStat=='2')
{   
    ?><script>
    ///$("#btn_apprv").prop("disabled", false);
    $("#btn_apprv").show();
    </script>
    <?
}
else
{
    ?>
    <script>
    $("#Entpdf").prop("disabled", true);
    ///$("#btn_apprv").prop("disabled", true);
    $("#btn_apprv").hide();
    </script>
<?
}

if($_GET['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["ExmId", "sel_center", "sel_faculty", "sel_course", "sel_branch", "EmId","ApproveStat"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ApproveAtKtReqSave.php","#AtKtApprvFrom","#DivCenter","",".body_overlay","Examination")',"","1");
}
elseif($_GET['spcl_value']=='Examination')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["ExmId", "sel_center", "sel_faculty", "sel_course", "sel_branch", "EmId","ApproveStat"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_center("1","1","","form-control input-sm",""," where CgId IN(select CgId from ". TABLE_ASSIGN_COLLEGE ." where ExmId='$ExmId')",'ajax_combo3("ApproveAtKtReqSave.php","#AtKtApprvFrom","#DivFaculty","",".body_overlay","Center")',"1");
}
elseif($_GET['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_course", "sel_branch", "EmId","ApproveStat"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("ApproveAtKtReqSave.php","#AtKtApprvFrom","#DivBranch","",".body_overlay","Course")',"","","","1");
}
elseif($_GET['spcl_value']=='Course')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_branch", "EmId","ApproveStat"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_branch("1","","0","form-control input-sm",$disabled,"",'ajax_combo3("ApproveAtKtReqSave.php","#AtKtApprvFrom","#DivExam","",".body_overlay","Branch")',"","1");
}
elseif($_GET['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["EmId","ApproveStat"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_exam("1","","","form-control input-sm","","",'ajax_combo3("ApproveAtKtReqSave.php","#AtKtApprvFrom","#SaveMsg","",".body_overlay","Exam")',"","","","1");
}
elseif($_GET['spcl_value']=='Exam')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["ApproveStat"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?>
    <!--  <script>ajax_combo3("ApproveAtKtReqSave.php","#AtKtApprvFrom","#ShowAtKtReqList","",".body_overlay","ShowList");</script> -->
    <?
}
elseif($_GET['spcl_value']=='StudAppr')
{
    ?><script>$(".abc").hide();</script><?
    ?>
    <script>ajax_combo3("ApproveAtKtReqSave.php","#AtKtApprvFrom","#ShowAtKtReqList","",".body_overlay","ShowList");</script>
    <?
}
elseif($_GET['spcl_value']=='ShowList')
{
    ?>
    <script>
        $("#Entpdf").prop("disabled", false);
        $(".abc").hide();
    </script>
    <?
    if($ApproveStat=='2')
    {   
        ?><script>
        ///$("#btn_apprv").prop("disabled", false);
        $("#btn_apprv").show();
        </script><?
    }
    ?>
    <?
    if($EmId!='')
    {
        ?><script>$(".abc").show();</script><?
        require_once("ApproveAtKtReqList.php");
    }
}
elseif($_REQUEST['spcl_value']=="ApprvAtKt")
{
    foreach ($AllStudentList as $key => $StuReqId) 
    {
        $StuRgId = $AllStudentRgId[$key];

        $RgNo = $AllStudentRgId[$key];
        $ApprId="AtKtAppr_".$StuReqId;
        $RrmkId="AtKtRemrk_".$StuReqId;
       
        $AtKtAppr = $_REQUEST[$ApprId];
        $AtKtRemrk = $_REQUEST[$RrmkId];

        $path="../uploads/AtKtUploads/".$StuRgId;
        if(!file_exists($path))
        {
            mkdir($path,0777);
        }

        if($AtKtAppr!='')
        {
            $Document=$_FILES['Doc'.$StuReqId]['name'];
            if($AtKtAppr=="1" and $Document=="" and $HiddGetWrkFlwOrder=="2")
            {
                new_alert('fa fa-warning', 'WARNING', 'Please upload document...!', 'Red', 'close','','','',$Document);
                exit();
            }
            elseif($AtKtAppr=="2")
            {
                if ($AtKtRemrk=="") 
                {
                    new_alert('fa fa-warning', 'WARNING', 'Please Enter Remark...!', 'Red', 'close','','','',$RrmkId);
                    exit();
                }
                elseif($Document=="" and $HiddGetWrkFlwOrder=="2")
                {
                    new_alert('fa fa-warning', 'WARNING', 'Please upload document...!', 'Red', 'close','','','',$Document);
                    exit();
                }
            }

            $Ext=pathinfo($Document, PATHINFO_EXTENSION);
            if($Ext!='')
            {
                $FileName= "AtKt_".$StuRgId."_".$StuReqId.".".$Ext;
            }
            else
            {
                $FileName='';
            }
            $FileNameFinal="../uploads/AtKtUploads/".$StuRgId."/".$FileName;
            move_uploaded_file($_FILES['Doc'.$StuReqId]['tmp_name'], $FileNameFinal);
            $AtKtFile=$FileName;
           
            $UsrRoleId=$_SESSION['UsrRoleId'];
            $UsrRoleAutoId=get_val("select id from RoleMaster where role_id='$UsrRoleId' and role_type='LOGIN' limit 1","id");
            $CurrentWrkFlwStatus=get_val("select WrkFlwStatus from CtWrkFlwProcess where WrkFlwRole='$UsrRoleAutoId' and WrkFlwId='4' limit 1","WrkFlwStatus");
            if($CurrentWrkFlwStatus!='E')
            {
                $CurrentWrkFlwOrder=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwRole='$UsrRoleAutoId' and WrkFlwStatus!='E' and WrkFlwId='4' limit 1","WrkFlwOrder");
                $MoveToWrkFlwOrder=$CurrentWrkFlwOrder+1;
                $NextWrkFlwPId=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='4' and WrkFlwOrder='$MoveToWrkFlwOrder' limit 1","WrkFlwPId");
            }
            else 
            {
                $NextWrkFlwPId="A";
            }
            
            ///$UpdSql = "UPDATE CtStuAtKtReq set AtKtVeriStat='$AtKtAppr',AtKtVeriRmk='$AtKtRemrk', AtKtFile='$AtKtFile' ,WrkFlwPId='$NextWrkFlwPId',WrkFlwOrder='$MoveToWrkFlwOrder', EntryBy='$login_id', EntryTime ='$CurrentTime' where RgNo ='$RgNo' and AtKtReqId ='$StuReqId' and AtKtReqStat='1' limit 1";

            if($HiddGetWrkFlwOrder=="2")
            {
                $UploadCondi=", AtKtFile='$AtKtFile'";
            }
            $UpdSql = "UPDATE CtStuAtKtReq set  AtKtVeriStat='$AtKtAppr',AtKtVeriRmk='$AtKtRemrk',WrkFlwPId='$NextWrkFlwPId',WrkFlwOrder='$MoveToWrkFlwOrder', EntryBy='$login_id', EntryTime ='$CurrentTime' $UploadCondi where RgNo ='$RgNo' and AtKtReqId ='$StuReqId' and AtKtReqStat='1' limit 1";
            $ResUpdSql=fexecute($UpdSql);
            if($ResUpdSql)
            {
                if($StuReqId!='')
                {
                    $AtKtVeriChStat=$AtKtAppr;
                    $AtKtVeriChRmk=$AtKtRemrk;
                    $PrevWrkFlwPId =$HiddGetWrkFlwPId;
                    $PrevWrkFlwOrder=$HiddGetWrkFlwOrder;
                                        
                    $InsAtKtReqChild="insert into CtStuAtKtReqChild (`AtKtReqId`,`WrkFlwChPId`,`WrkFlwChOrder`, `AtKtVeriChStat`, `AtKtVeriChRmk`, `AtKtReqChStat`, `EntryStat`, `EntryBy`, `EntryTime`) values ('$StuReqId', '$PrevWrkFlwPId','$PrevWrkFlwOrder','$AtKtVeriChStat', '$AtKtVeriChRmk','1', 'E', '$login_id', '$CurrentTime')";
                    $ResInsAtKtReqChild=fexecute($InsAtKtReqChild);
                }
            }

            /*$GetWrkFlwOrder = get_val("select WrkFlwOrder from `CtStuAtKtReq` WHERE AtKtReqId ='$StuReqId' and AtKtReqStat = '1'","WrkFlwOrder");
            $GetWrkFlwStatus = get_val("select WrkFlwStatus from `CtWrkFlwProcess` WHERE `WrkFlwId` = '4' and WrkFlwOrder='$GetWrkFlwOrder'","WrkFlwStatus");
            if($GetWrkFlwStatus!='E')
            {
                if($AtKtAppr==2 and $AtKtRemrk=='')
                {
                    new_alert('fa fa-warning', 'WARNING', 'Please Enter Remark...!', 'Red', 'close','','','',$RrmkId);
                    exit();
                }
                $NewWrkFlwOrder = $GetWrkFlwOrder + 1;

                $NewWrkFlwRole = get_val("select WrkFlwRole from `CtWrkFlwProcess` WHERE `WrkFlwId` = '4' and WrkFlwOrder='$NewWrkFlwOrder'","WrkFlwRole");

                $UpdSql = "UPDATE CtStuAtKtReq set AtKtVeriStat='$AtKtAppr' , WrkFlwRole='$NewWrkFlwRole', WrkFlwOrder='$NewWrkFlwOrder' , EntryBy='$login_id', EntryTime ='$CurrentTime' where RgNo ='$RgNo' and AtKtReqId ='$StuReqId' and AtKtReqStat='1' limit 1";
                $ResUpdSql=fexecute($UpdSql);
            }*/
        }
    }
    if ($ResUpdSql) 
    {
        ?><script>
            ajax_combo3("ApproveAtKtReqSave.php","#AtKtApprvFrom","#ShowAtKtReqList","",".body_overlay","ShowList");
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