<?php
require_once("../shared/shared_files.php");
extract($_POST);
date_default_timezone_set('Asia/Kolkata');
$CurrentTime=date('d-m-Y h:i:sa');
$CurrentDate=date('d-m-Y');
if(isset($_SESSION['CgId'])){ $sel_college=$CgId=$_SESSION['CgId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }

?><script>$("#Entpdf").hide();$("#btn_approve").prop('disabled', true);$("#BulkPassCerti").prop('disabled', true);</script><?

$ShowStudListFunc='ajax_combo3("StuPassCertiSave.php","#StuPassCertiAppr","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("StuPassCertiSave.php","#StuPassCertiAppr","#TdBranch","",".body_overlay","Course2")';
}

if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_college","sel_branch","sel_initial"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("StuPassCertiSave.php","#StuPassCertiAppr","#TdFaculty","",".body_overlay","ExamName")','','1');
    exit();
}

if($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","sel_college","sel_initial"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("StuPassCertiSave.php","#StuPassCertiAppr","#TdCourse","",".body_overlay","Faculty")','','','','1');
    exit();
}

if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_course","sel_branch","sel_college","sel_initial"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1');
    exit();
}

if($_REQUEST['spcl_value']=='Course1')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_college","sel_branch","sel_initial"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("StuPassCertiSave.php","#StuPassCertiAppr","#TdBranch","",".body_overlay","Course2")','1');
	exit();
}

if($_REQUEST['spcl_value']=='Course2')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_branch","sel_initial"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("StuPassCertiSave.php","#StuPassCertiAppr","#TdExam","",".body_overlay","Branch")');
    exit();
}

if($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    exit();
}
if($_REQUEST['spcl_value']=='View')
{	
    $ArrBlank=["sel_session","ExmId","sel_faculty","sel_course","sel_college","sel_initial"];
    foreach($ArrBlank as $SingleHtml)
    {
        if($$SingleHtml=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select All Fields With <font color="red"><b>*</b></font> Mark...!', 'Red', 'close','','','');
            exit();
        }
    }
    ?>
    <script>
        $(".abc").show();$("#btn_approve").prop('disabled', false);
        $("#BulkPassCerti").prop('disabled', false);
    </script>
    <?
    include("StuPassCertiTbl.php");
}
if ($_REQUEST['spcl_value'] == 'ApproveAll') 
{       
    $SqlInitials = get_val("SELECT IniName FROM CtInitialMaster WHERE IniId = '$sel_initial' LIMIT 1","IniName");
    if ($SqlInitials == 'Gender Wise') 
    { 
        $SetGenWise = 1;
        $FemaleIni = get_val("SELECT IniId FROM `CtInitialMaster` WHERE `IniName` IN ('MRS.')","IniId");
        $MaleIni = get_val("SELECT IniId FROM `CtInitialMaster` WHERE `IniName` IN ('MR.')","IniId");
    }
    else { $SetGenWise = 0; }
    
    // echo "<pre>"; print_r($_POST); exit;
    $CertId = get_val("SELECT CdId FROM codes WHERE CdType='CERT_MAST' AND CdCode='PC' LIMIT 1","CdId");
    $Counter=0;
    foreach ($ArrStuRgNo as $IndexRgNo => $SingleRg)
    {
        $HidChkBox = $ArrOfHidChkBox[$SingleRg];
        $SingleStuJson = $JsonData[$SingleRg];
        $FormNo = $ArrEfFormNo[$IndexRgNo];
        $AfId = $ArrStuAfId[$IndexRgNo];
        $EfId = $ArrStuEfId[$IndexRgNo];
        $StuEmId = $ArrStuEmId[$IndexRgNo];

        if (in_array($SingleRg, $PassCertiApprove)) { $EntryStatus = 1; }else{ $EntryStatus = 0; }
        $JsonDecode = json_decode($SingleStuJson,true);
        if ($JsonDecode != '') 
        {
            if ($EntryStatus == 1 AND $JsonDecode['CertNo'] == '')
            {
                // Pass Certi Counter ( Update Lock ) ( if approved and certifi no is not generated )
                $PCCntArr = PassingCertiCounter('LOCK',$sel_session,'1','', $sel_course);
                $PassCertiNumber=$PCCntArr[0];
                $Lock=$PCCntArr[1];
                // Pass Certi Counter
                $JsonDecode['UTime']= $CurrentTime;
                $JsonDecode['PublishDate'] = $CurrentDate;
                $JsonDecode['UBy']= $login_id;
                $JsonDecode['CertNo']=$PassCertiNumber;
            }
            else
            {
                $JsonDecode['UTime']= $CurrentTime;
                $JsonDecode['PublishDate'] = $CurrentDate;
                $JsonDecode['UBy']= $login_id;
            }
            $StudInfoJson=json_encode($JsonDecode);
        }

        // CertFormIdStat[0] = CertForms auto id [1] = checked status
        $CertFormIdStat = explode('_', $HidChkBox);
        if ($CertFormIdStat[1] == 1 OR $CertFormIdStat[1] === 0 OR $CertFormIdStat[1] != '')
        {
            $Update = "UPDATE `CertForms` SET `CertInfo`='$StudInfoJson', `EntryStatus`=$EntryStatus WHERE Id='$CertFormIdStat[0]'";
            $ResUpdate=fexecute($Update);
            if ($EntryStatus == 1)
            {
                // Counter Release ( Update Release )
                PassingCertiCounter('RELEASE', $sel_session, $PassCertiNumber, $Lock ,$sel_course);
                // Counter Release
            }
        }
        else
        {
            if ($EntryStatus == 1)
            {
                // Pass Certi Counter ( Insert Lock )
                $PCCntArr = PassingCertiCounter('LOCK',$sel_session,'1','', $sel_course);
                $PassCertiNumber=$PCCntArr[0]; 
                $Lock=$PCCntArr[1];
                // Pass Certi Counter
            }
            else { $PassCertiNumber=''; }
            $StudInfo = array(
                "FormNo"=>$FormNo,
                "AfId"=>$AfId,
                "EfId"=>$EfId,
                "PublishDate"=>$CurrentDate,
                "CertNo"=>$PassCertiNumber,
                "CTime"=>$CurrentTime,
                "UTime"=>'',
                "CBy"=>$login_id,
                "UBy"=>''
            );
            $StudInfoJson=json_encode($StudInfo);

            $Counter++;
            if($Counter==1)
            {
                $SqlInsert="INSERT IGNORE INTO `CertForms`(`CertId`, `SnNo`, `ExmId`, `EmId`, `CgId`, `RgNo`, `CertInfo`, `EntryStatus`, `EntryFlag`) VALUES ('$CertId','$sel_session','$ExmId','$StuEmId','$sel_college','$SingleRg','$StudInfoJson','$EntryStatus','E')";
            }
            elseif($Counter>1)
            {
                $SqlInsert=$SqlInsert.", ('$CertId','$sel_session','$ExmId','$StuEmId','$sel_college','$SingleRg','$StudInfoJson','$EntryStatus','E')";
            }
            if ($EntryStatus == 1)
            {
                // Counter Release ( Insert Release )
                PassingCertiCounter('RELEASE', $sel_session, $PassCertiNumber, $Lock, $sel_course);
                // Counter Release
            }
        }
        // Set salutation
        if ($SetGenWise == 1) 
        {
            $GetStuGender = get_val("SELECT Sex FROM icrregnforms WHERE RgNo='$SingleRg' AND FormNo='$FormNo' LIMIT 1","Sex");
            if ($GetStuGender == 'F') { $SetInitital = $FemaleIni; }
            elseif ($GetStuGender == 'M') { $SetInitital = $MaleIni; }
        }
        else
        {
            $SetInitital = $sel_initial;
        }

        $SqlSalutation = "UPDATE icrregnforms SET Title='$SetInitital' WHERE RgNo='$SingleRg' AND FormNo='$FormNo' LIMIT 1";
        $ResSalutation=fexecute($SqlSalutation);
        // Set salutation 
        // echo $SqlInsert;
    }
    $ResInsert=fexecute($SqlInsert);
    if ($ResInsert OR $ResUpdate) 
    {
        new_alert('fa fa-check', 'SUCCESS',"Passing Certificate Approved Successfully...!!", 'Green', 'close');
        // $ArrBlank=["sel_session","ExmId","sel_faculty","sel_course","sel_college"];
        // foreach($ArrBlank as $SingleHtml)
        // {
            ?>
            <!-- <script>$("#<?echo $Element;?>").val("");</script> -->
            <?php
        // }
            ?><script>$("#btn_approve").prop('disabled', false);$("#BulkPassCerti").prop('disabled', false);</script><?
        include("StuPassCertiTbl.php");
        exit(); 
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'OOPS Something Went Wrong...!', 'Red', 'close'); 
        include("StuPassCertiTbl.php");
        exit();
    }
}

?>