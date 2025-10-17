<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$uniq_id=$_SESSION['uniq_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
if($SpclValue=='Faculty')
{
    $ArrBlank=["StuCoId", "StuCgId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $condition="where CfFcId='$StuFacId'";
    select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("ApplyUnivDeptForm1Save.php","#ApplyUnivDeptForm1","#DivCollege","",".body_overlay","Course");',"","StuCoId","StuCoId",$compl,$IsAcad,$IsExam,$IsBoth,$IsLevel,$AllId,$AllLabel,$NoDept,"1");
    $condition="";
    ?><script>$(".abc").hide();</script><?
}
elseif($SpclValue=='Course')
{
    $ArrBlank=["StuCgId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $Condition=" where CfFcId like '%|$StuFacId|%' and CgId in (select CfCgId from cocolleges where SnNo='$StuSnNo' and CfIntkLvl='2' and CfCoId='$StuCoId')";
    select_college("1","","","form-control input-sm",$disabled,$Condition,"",'ajax_combo3("ApplyUnivDeptForm1Save.php","#ApplyUnivDeptForm1","#ShowBranchList","",".body_overlay","ShowBranchList");',$compl,$AllId,$AllLabel,$IncludeCgCode,"StuCgId","1");
    $Condition="";
    ?><script>$(".abc").hide();</script><?
}
elseif($SpclValue=='ShowBranchList')
{
    ?><script>$(".abc").hide();</script><?
    if($StuCgId!='' and $StuCoId!='' and $StuFacId!='')
    {
        ?><script>$(".abc").show();</script><?
        require("ApplyUnivDeptForm1Tbl.php");
    }
}
elseif($SpclValue=='Save')
{
    // Validation Starts...
    $ValidArray=["StuFacId", "StuCoId", "StuCgId"];
    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }

    unset($ArrSchmId);
    foreach($ArrBranchId as $Key => $BranchId)
    {
        $PrefNo=$_REQUEST['Pref_'.$BranchId];
        if($PrefNo!='')
        {
            $ArrPrefNo[]=$PrefNo;
            $ArrSchmId[]=$ArrMCaptSchmId[$Key];
        }
    }

    foreach($ArrSchmId as $SchmId)
    {
        if($SchmId=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Contact College...!', 'Red', 'close','','','');
            exit();
        }
    }

    if(sizeof($ArrPrefNo)==0)
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Enter Preference Number...!', 'Red', 'close','','','');
        exit();
    }
    elseif(max($ArrPrefNo)>sizeof($ArrBranchId))
    {
        new_alert('fa fa-warning', 'WARNING', 'Preference Number Should Be Less Than '.sizeof($ArrBranchId).'...!', 'Red', 'close','','','');
        exit();
    }
    
    $ArrDuplicate = array();
    foreach(array_count_values($ArrPrefNo) as $val => $c)
    {
        if($c > 1){ $ArrDuplicate[] = $val; }
    }
    if(!empty($ArrDuplicate))
    {
        new_alert('fa fa-warning', 'WARNING', 'Duplicate Preference Number Found...!', 'Red', 'close','','','');
        exit();
    }
    
    // Validation Ends...

    $PrefId=get_val("select PrefId from `UnivDeptPrefMaster` where ModuleId='1' and StuUniqId='$uniq_id' and SnNo='$StuSnNo' and FcId='$StuFacId' and CfCoId='$StuCoId' and CgId='$StuCgId' and PrefStat='1' and EntryStat='E' limit 1","PrefId");
    if($PrefId=='')
    {
        $SqlUnivDeptPrefMaster="INSERT INTO `UnivDeptPrefMaster`(`ModuleId`, `StuUniqId`, `SnNo`, `FcId`, `CfCoId`, `CgId`, `PrefStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('1', '$uniq_id', '$StuSnNo', '$StuFacId', '$StuCoId', '$StuCgId', '1', 'E', '$login_id', '$CurrentTime')";
        $ResUnivDeptPrefMaster=fexecute($SqlUnivDeptPrefMaster);
        $PrefId = $conn->insert_id;
    }

    if($PrefId!='')
    {
        foreach($ArrBranchId as $Key => $BranchId)
        {
            $PrefNo=$_REQUEST['Pref_'.$BranchId];
            $MCaptSchmId=$ArrMCaptSchmId[$Key];
            if($PrefNo!='')
            {
                $ChildPrefId=get_val("select ChildPrefId from UnivDeptPrefChild where PrefId='$PrefId' and CfBrId='$BranchId' and MCaptSchmId='$MCaptSchmId' and EntryStat='E' limit 1","ChildPrefId");
                if($ChildPrefId=="")
                {
                    $SqlUnivDeptPrefChild="INSERT INTO `UnivDeptPrefChild`(`PrefId`, `CfBrId`, `ChildPrefNo`, `MCaptSchmId`, `ChildPrefStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$PrefId', '$BranchId', '$PrefNo', '$MCaptSchmId', '1', 'E', '$login_id', '$CurrentTime')";
                    $ResUnivDeptPrefChild=fexecute($SqlUnivDeptPrefChild);
                }
                else
                {
                    $UpdUnivDeptPrefChild="update UnivDeptPrefChild set ChildPrefNo='$PrefNo' where ChildPrefId='$ChildPrefId' limit 1";
                    $ResUnivDeptPrefChild=fexecute($UpdUnivDeptPrefChild);
                }
            }
            elseif($PrefNo=='')
            {
                $UpdUnivDeptPrefChild="update UnivDeptPrefChild set ChildPrefStat='0' where PrefId='$PrefId' and CfBrId='$BranchId' and MCaptSchmId='$MCaptSchmId' and EntryStat='E' limit 1";
                $ResUnivDeptPrefChild=fexecute($UpdUnivDeptPrefChild);
            }
        }

        if($ResUnivDeptPrefChild)
        {
            ?>
            <script>
                ajax_combo3("ApplyUnivDeptForm1Save.php","#ApplyUnivDeptForm1","#ShowBranchList","",".body_overlay","ShowBranchList");
            </script>
            <?
    
            new_alert('fa fa-check', 'Success', 'Preference Details Saved Successfully...!', 'Green', 'close','','','','');
            exit();
        }
        else
        {
            new_alert('fa fa-warning', 'Warning', 'Unable To Save Preferences Details...!', 'Red', 'close','','','','');
            exit();
        }
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', 'Something Went Wrong...!', 'Red', 'close','','','','');
        exit();
    }
}
?>