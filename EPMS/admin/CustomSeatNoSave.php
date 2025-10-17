<?
session_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$("#btn_Stud_file").hide();</script><?
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("CustomSeatNoSave.php","#CustomSeatNo","#TdFaculty","",".body_overlay","ExamName")');
}

if($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$("#btn_Stud_file").hide();</script><?
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("CustomSeatNoSave.php","#CustomSeatNo","#SaveMsg","",".body_overlay","Faculty")');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    if($sel_faculty!='')
    {
        ?><script>$('#btn_Stud_file').show();</script><?
    }
    elseif($sel_faculty=='')
    {
        ?><script>$('#btn_Stud_file').hide();</script><?
    }
}

if($_REQUEST['spcl_value']=='DownloadRollNoFile')
{
    include('CustomSeatNoExcel.php');
}

if($_REQUEST['spcl_value']=='SaveCustomSeat')
{
    $name = $_FILES['stud_data_csv']['name'];
    $ext = strtolower(end(explode('.', $_FILES['stud_data_csv']['name'])));
    $type = $_FILES['stud_data_csv']['type'];
    $tmpName = $_FILES['stud_data_csv']['tmp_name'];
    if($ext==='csv')
    {
        $row=1;
        $file_data = fopen($tmpName, 'r');  
        while($column = fgetcsv($file_data))  
        {   
            $EfId=$column[1];
            $EfIdDecoded=base64_decode($column[2]);
            $EfRgId=$column[3];
            $CandidateName=$column[4];
            $EfRollNo=$column[8];

            if($EfId==$EfIdDecoded and $EfId!='' and $EfIdDecoded!='')
            {
                $CheckDupSeatNo=get_val("select EfId from ExamForms where EfRollNo='$EfRollNo' limit 1","EfId");
                $CheckEfId=get_val("select EfId from ExamForms where EfId='$EfId' limit 1","EfId");
                $CheckEfIdStat=get_val("select EfRollNo from ExamForms where EfId='$EfId' limit 1","EfRollNo");
                if($CheckDupSeatNo=='' and $CheckEfId!='' and $EfRollNo!='' and $CheckEfIdStat=='')
                {
                    $SqlExamForms="update ExamForms set EfRollNo='$EfRollNo' where EfId='$EfId' and EfRollNo='' limit 1";
                    $ResExamForms=fexecute($SqlExamForms);
                    $ArrOfMsgType[]="<font color='green'>SUCCESS</font>";
                    $ArrOfSrNo[]=$column[0];
                    $ArrOfPrNo[]=$EfRgId;
                    $ArrOfName[]=$CandidateName;
                    $ArrOfSeat[]=$EfRollNo;
                    $ArrOfErrorDescription[]="<font color='green'>Roll_No_Saved_Successfully</font>";
                }
                elseif($CheckEfIdStat!='')
                {
                    $ArrOfMsgType[]="<font color='red'>FAIL</font>";
                    $ArrOfSrNo[]=$column[0];
                    $ArrOfPrNo[]=$EfRgId;
                    $ArrOfName[]=$CandidateName;
                    $ArrOfSeat[]=$EfRollNo;
                    $ArrOfErrorDescription[]="<font color='red'>Roll_No_Already_Available_For_This_Record</font>";
                }
                elseif($EfRollNo=='')
                {
                    $ArrOfMsgType[]="<font color='red'>FAIL</font>";
                    $ArrOfSrNo[]=$column[0];
                    $ArrOfPrNo[]=$EfRgId;
                    $ArrOfName[]=$CandidateName;
                    $ArrOfSeat[]=$EfRollNo;
                    $ArrOfErrorDescription[]="<font color='red'>Empty_Roll_No_Found</font>";
                }
                elseif($CheckDupSeatNo!='')
                {
                    $ArrOfMsgType[]="<font color='red'>FAIL</font>";
                    $ArrOfSrNo[]=$column[0];
                    $ArrOfPrNo[]=$EfRgId;
                    $ArrOfName[]=$CandidateName;
                    $ArrOfSeat[]=$EfRollNo;
                    $ArrOfErrorDescription[]="<font color='red'>Duplicate_Roll_No_Found</font>";
                }
                elseif($CheckEfId=='')
                {
                    $ArrOfMsgType[]="<font color='red'>FAIL</font>";
                    $ArrOfSrNo[]=$column[0];
                    $ArrOfPrNo[]=$EfRgId;
                    $ArrOfName[]=$CandidateName;
                    $ArrOfSeat[]=$EfRollNo;
                    $ArrOfErrorDescription[]="<font color='red'>Invalid_Student_Record</font>";
                }
            }
            elseif($EfId!='' and $EfIdDecoded!='' and $column[0]!='Sr. No.')
            {
                $ArrOfMsgType[]="<font color='red'>FAIL</font>";
                $ArrOfSrNo[]=$column[0];
                $ArrOfPrNo[]=$EfRgId;
                $ArrOfName[]=$CandidateName;
                $ArrOfSeat[]=$EfRollNo;
                $ArrOfErrorDescription[]="<font color='red'>Invalid_Student_Identifier</font>";
            }
        }
    }
    elseif($ext!='csv')
    {
        new_alert('fa fa-warning', 'Warning', "Please Upload CSV File Only...!", 'Red', 'close','','','','');
        exit();
    }
    ?>
    <table id="myTable" class="table table-hover">
        <thead>
        <tr>
            <th style="text-align:center;">Sr. No.</th>
            <th style="text-align:left;">Candidate Name</th>
            <th style="text-align:center;">PR No.</th>
            <th style="text-align:center;">Roll No.</th>
            <th style="text-align:center;">Message Type</th>
            <th style="text-align:left;">Record Status</th>
        </tr>
        </thead>
        <tbody>
    <?
    foreach($ArrOfSrNo as $MyIndex => $SingleSrNo)
    {
        ?>
        <tr>
            <td style="text-align:center;"><? echo $SingleSrNo; ?></td>
            <td style="text-align:left;"><? echo $ArrOfName[$MyIndex]; ?></td>
            <td style="text-align:center;"><? echo $ArrOfPrNo[$MyIndex]; ?></td>
            <td style="text-align:center;"><? echo $ArrOfSeat[$MyIndex]; ?></td>
            <td style="text-align:center;"><? echo $ArrOfMsgType[$MyIndex]; ?></td>
            <td style="text-align:left;"><? echo $ArrOfErrorDescription[$MyIndex]; ?></td>
        </tr>
        <?
    }
    ?>
        </tbody>
    </table>
    <?
}
?>