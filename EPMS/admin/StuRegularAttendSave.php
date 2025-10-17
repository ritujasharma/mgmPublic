<?
session_start();

$login_id=$_SESSION['login_id'];
// for including pagination file
$ShowPagination=1;
require_once("../shared/shared_files.php");
extract($_POST);
?>
<script>$("#rowcount").val('');</script>
<?
$ShowStudListFunc='ajax_combo3("StuRegularAttendSave.php","#StudRegAttend","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("StuRegularAttendSave.php","#StudRegAttend","#TdBranch","",".body_overlay","Course2")';
}

if($_REQUEST['spcl_value']=='Session')
{
    ?>
        <script>
            $(".abc").hide();
            //$("#btn_print").prop("disabled",true);
            //$("#btn_xl").prop("disabled",true);
        </script>
    <?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_branch","EmId","sel_subject","date"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("StuRegularAttendSave.php","#StudRegAttend","#TdFaculty","",".body_overlay","ExamName")');
    exit();
}

if($_REQUEST['spcl_value']=='ExamName')
{
    ?>
        <script>
            $(".abc").hide();
            //$("#btn_print").prop("disabled",true);
            //$("#btn_xl").prop("disabled",true);
        </script>
    <?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","sel_subject","date"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("StuRegularAttendSave.php","#StudRegAttend","#TdCourse","",".body_overlay","Faculty")');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    ?>
        <script>
            $(".abc").hide();
            //$("#btn_print").prop("disabled",true);
            //$("#btn_xl").prop("disabled",true);
        </script>
    <?
    $ArrBlank=["sel_course","sel_branch","EmId","sel_subject","date"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc);
}

if($_REQUEST['spcl_value']=='Course1')
{
    ?>
        <script>
            $(".abc").hide();
            //$("#btn_print").prop("disabled",true);
            //$("#btn_xl").prop("disabled",true);
        </script>
    <?
    $ArrBlank=["sel_college","sel_branch","EmId","sel_subject","date"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $SnSrNo=GetSnSrNo($sel_session);
    $GetRecentSnNo=get_val("select SnNo from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnSrNo<='$SnSrNo' order by id desc limit 1","SnNo");
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$GetRecentSnNo')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$GetRecentSnNo')";
    }
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("StuRegularAttendSave.php","#StudRegAttend","#TdBranch","",".body_overlay","Course2")');
    ?>
        <script type="text/javascript">
            $(".chosen").chosen();
        </script>
    <?
}

if($_REQUEST['spcl_value']=='Course2')
{
    ?>
        <script>
            $(".abc").hide();
            //$("#btn_print").prop("disabled",true);
            //$("#btn_xl").prop("disabled",true);
        </script>
    <?
    $ArrBlank=["sel_branch","EmId","sel_subject","date"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("StuRegularAttendSave.php","#StudRegAttend","#TdExam","",".body_overlay","Branch")');
}

if($_REQUEST['spcl_value']=='Branch')
{
    ?>
        <script>
            $(".abc").hide();
            //$("#btn_print").prop("disabled",true);
            //$("#btn_xl").prop("disabled",true);
        </script>
    <?
    $ArrBlank=["EmId","sel_subject","date"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("StuRegularAttendSave.php","#StudRegAttend","#TdSubject","",".body_overlay","Exam")');
}

if($_REQUEST['spcl_value']=='Exam')
{
    ?>
        <script>
            $(".abc").hide();
            //$("#btn_print").prop("disabled",true);
            //$("#btn_xl").prop("disabled",true);
        </script>
    <?
    $ArrBlank=["sel_subject","date"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_subject("1","","","form-control input-sm",$disabled,"",'ajax_combo3("StuRegularAttendSave.php","#StudRegAttend","#StudentAttendList","",".body_overlay","ShowStudList")');
}

if($_REQUEST['spcl_value']=='Subject')
{
    ?>
        <script>
            $(".abc").hide();
            //$("#btn_print").prop("disabled",true);
            //$("#btn_xl").prop("disabled",true);
        </script>
    <?
    $ArrBlank=["sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $SnSrNo=GetSnSrNo($sel_session);
    $GetRecentSnNo=get_val("select SnNo from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnSrNo<='$SnSrNo' order by id desc limit 1","SnNo");
    $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$GetRecentSnNo')";
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("StuRegularAttendSave.php","#StudRegAttend","#StudentAttendList","",".body_overlay","ShowStudList")');
    ?>
        <script type="text/javascript">
            $(".chosen").chosen();
        </script>
    <?
}

if($_REQUEST['spcl_value']=='ShowStudList')
{
    ?>
        <script>
            $(".abc").hide();
            $("#date").val('');

            //$("#btn_print").prop("disabled",true);
            //$("#btn_xl").prop("disabled",true);
        </script>
    <?
    if($sel_subject!=""){
        ?>
            <script>
                $(".abc").show();
                //$("#btn_print").prop("disabled",false);
                //$("#btn_xl").prop("disabled",false);
            </script>
        <?
    }
    require("StuRegularAttendTbl.php");
}

if($_REQUEST['spcl_value']=='ChkDate')
{ 
    $checkDate = get_val("SELECT SnNo,ExmId,EsId,CgId,EmId,Att_Date from sturegattend WHERE SnNo='$sel_session' AND ExmId='$ExmId' AND EsId='$sel_subject' AND CgId='$sel_college' AND EmId='$EmId' AND Att_Date='$date'","Att_Date");

    if ($checkDate == $date) {  ?>
        <script>
            $("#btn_save").val("Update");
            var name = $('#btn_save').val();
            $('#hidn_btn').val(name);
        </script>  
    <? 
    new_alert('fa fa-check', 'SUCCESS', 'Attendance Is Already Saved For Subject and Date...!', 'Green', 'close');

    }else{ ?>
         <script>
            $("#btn_save").val("Save");
            var name = $('#btn_save').val();
            $('#hidn_btn').val(name);
        </script> 
    <? }
    require("StuRegularAttendTbl.php");
}

if($_REQUEST['spcl_value']=='SaveAttendance')
{
    $ValidArray=['sel_session','ExmId','sel_faculty','sel_course','sel_college','sel_branch','EmId','sel_subject','date'];

    $ValidMsg = ['Please Select Session','Please Select Examination','Please Select Faculty','Please Select Course','Please Select College','Please Select Branch','Please Select Exam','Please Select Subject','Please Select Date'];

    foreach($ValidArray as $key => $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-check', 'WARNING', $ValidMsg[$key].'...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    
    if(SESSION_CALENDAR=="True")
    {
        $SnDtType=DataEntryStat($ExmId, $EmId, "8", $CurrentDate, $ExtraParam, "1", "Attendance Entry Date Is Closed...!");
        if($SnDtType=="")
        {
            new_alert('fa fa-warning', 'WARNING', 'Attendance Entry Date Is Closed...!', 'Red', 'close');
            exit();
        }
    }

    $HidAfId=$_POST['HidAfId'];
    if(empty($HidAfId))
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save Attendance Details...!', 'Red', 'close');
        exit();
    } 

    $SnSrNo=GetSnSrNo($sel_session);
    $ExmSrNo=GetExmSrNo($ExmId);
    if($_SESSION['CgId']==""){
        $CgId=$sel_college;
    }
    ?>
    <script type="text/javascript">
        var name = $('#btn_save').val();
        $('#hidn_btn').val(name);
    </script>
    <?
        foreach($HidAfId as $HKey => $AfId)
        {
            //Rg No from hidden field
            $RgNo=$HidRgNo[$HKey];

            $FormNo = get_val("SELECT FormNo from ". TABLE_ICRREGN ." WHERE RgNo='$RgNo'","FormNo");

            $Checked = $_POST['AtndMark_'.$FormNo];

            if (isset($Checked)) {
                $AtndMark = 1;
            }else{
                $AtndMark = 0;
            }
            $Entry_Flag='E';
            $ResRegAtnd=RegularAttendance($sel_session, $SnSrNo, $ExmId, $ExmSrNo, $EmId, $sel_subject, $CgId, $RgNo, $AfId, $AtndMark, $date, $Entry_Flag, $login_id, $CurrentTime);
        }
    ?>
        <script>
            ajax_combo3("StuRegularAttendSave.php","#StudRegAttend","#StudentAttendList","",".body_overlay","ShowStudList");

            var complex = <?php echo ($page_href); ?>;
        
            getresult('StuRegularAttendTbl.php?page='+complex,'#StudRegAttend',
                '#StudentAttendList','.body_overlay');
        </script>

        <?  
        if($ResRegAtnd)
        {
            if ($_POST['hidn_btn']=='Update') {
                new_alert('fa fa-check', 'SUCCESS', 'Attendance Details Updated Successfully...!', 'Green', 'close');
                ?>
                    <script type="text/javascript">
                        var name = $('#btn_save').val('Save');
                        $('#hidn_btn').val(name);
                        $('#date').val('');
                    </script>
            <?    exit();
            }else{
            new_alert('fa fa-check', 'SUCCESS', 'Attendance Details Saved Successfully...!', 'Green', 'close');
            exit();
            }
        }
        else {

            if ($_POST['hidn_btn']=='Update') {
                new_alert('fa fa-warning', 'WARNING', 'Failed To Update Attendance Details...!', 'Red', 'close');
                exit();
            }else{
            new_alert('fa fa-warning', 'WARNING', 'Failed To Save Attendance Details...!', 'Red', 'close');
            exit();
            }
        }
}
?>
<script>
$(document).ajaxComplete(function(){
    $(".body_overlay").css("display", "none");
});
</script>