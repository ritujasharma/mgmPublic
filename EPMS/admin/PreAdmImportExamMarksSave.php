<?php 
session_start();
$login_id=$_SESSION['login_id'];
$ShowPagination=1;
require_once("../shared/shared_files.php");
extract($_POST);
?>
<script type="text/javascript">
    $("#myTable").hide();
    $("#DownFile").attr('disabled',true);
    $("#UpFile").attr('disabled',true);
</script>
<?php
if($_REQUEST['spcl_value']=='ShowAdmModeTyp')
{
    $ArrBlank=["AdmModeId","sel_state","sel_district","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?php echo $Element;?>").val("");</script><?php 
    }

    SelectAdmModeType(" and AdmModeType='3' and AdmModeId in (SELECT CShAdmModeId FROM `CoSchedules` where CShSnNo='$sel_session' and CShStatus='6')",'1',"form-control input-sm",'AdmModeId','ajax_combo3("PreAdmImportExamMarksSave.php","#PreAdmMarksImport","#ShowStudList","",".body_overlay","ShowStudData")','1',"Admission Mode Child");
}
elseif($_REQUEST['spcl_value']=='ShowStudData' and $AdmModeId!='')
{
    ?>
    <script type="text/javascript">
        $("#myTable").hide();
        $("#DownFile").attr('disabled',false);
        $("#UpFile").attr('disabled',false);
    </script>
    <?php
}
elseif($_REQUEST['spcl_value']=='DownloadFile')
{
    include("PreAdmImportExamMarksXsl.php");
}
elseif($_REQUEST['spcl_value']=='UploadFile')
{
    ?>
    <script type="text/javascript">
        $("#myTable").show();
        $("#DownFile").attr('disabled',false);
        $("#UpFile").attr('disabled',false);
    </script>
    <?php

    $AdmModeMarks=get_val("select AdmModeMarks from AdmModeConfig where AdmModeId='$AdmModeId' limit 1","AdmModeMarks");
    $SqlAllRollNo="select StudReqRollNo from PreAdmStudRequest where StudReqAdmModeId='$AdmModeId' and StudReqRollNo!='' and StudReqStat='1' and EntryStat='E'";
    $ResAllRollNo=fexecute($SqlAllRollNo);
    while($GetAllRollNo=farray_fetch($ResAllRollNo))
    {
        extract($GetAllRollNo);
        $ArrOfRollNo[]=$StudReqRollNo;
    }

    $name = $_FILES['PreAdmMarksImportFile']['name'];
    $ext = strtolower(end(explode('.', $_FILES['PreAdmMarksImportFile']['name'])));
    $type = $_FILES['PreAdmMarksImportFile']['type'];
    $tmpName = $_FILES['PreAdmMarksImportFile']['tmp_name'];
    if($ext==='csv')
    {
        $row=1;
        $file_data = fopen($tmpName, 'r');  
        while($column = fgetcsv($file_data))  
        {
            $SrNoCsv=$column[0];
            $AcademicYearIdCsv=$column[1];
            $AdmModeIdCsv=$column[2];
            $RollNoCsv=$column[3];
            $MarksObtCsv=$column[4];

            if($AcademicYearIdCsv!='' and $AdmModeIdCsv!='' and $SrNoCsv!='' and $SrNoCsv>0)
            {
                if($AcademicYearIdCsv!=$sel_session)
                {
                    $ResponseSrNo[]=$SrNoCsv;
                    $ResponseRollNo[]=$RollNoCsv;
                    $ResponseDesc[]="<font color='red'>Invalid academic year id found.</font>";
                    $ResponseStat[]='Fail';
                }
                elseif($AdmModeIdCsv!=$AdmModeId)
                {
                    $ResponseSrNo[]=$SrNoCsv;
                    $ResponseRollNo[]=$RollNoCsv;
                    $ResponseDesc[]="<font color='red'>Invalid admission mode id found.</font>";
                    $ResponseStat[]='Fail';
                }
                elseif($RollNoCsv=='')
                {
                    $ResponseSrNo[]=$SrNoCsv;
                    $ResponseRollNo[]='NA';
                    $ResponseDesc[]="<font color='red'>Blank roll no. found.</font>";
                    $ResponseStat[]='Fail';
                }
                elseif(!in_array($RollNoCsv, $ArrOfRollNo))
                {
                    $ResponseSrNo[]=$SrNoCsv;
                    $ResponseRollNo[]=$RollNoCsv;
                    $ResponseDesc[]="<font color='red'>Invalid roll no. found.</font>";
                    $ResponseStat[]='Fail';
                }
                elseif($MarksObtCsv=='')
                {
                    $ResponseSrNo[]=$SrNoCsv;
                    $ResponseRollNo[]=$RollNoCsv;
                    $ResponseDesc[]="<font color='red'>Blank marks found.</font>";
                    $ResponseStat[]='Fail';
                }
                elseif($MarksObtCsv>$AdmModeMarks)
                {
                    $ResponseSrNo[]=$SrNoCsv;
                    $ResponseRollNo[]=$RollNoCsv;
                    $ResponseDesc[]="<font color='red'>Marks should be less than ".$AdmModeMarks."</font>";
                    $ResponseStat[]='Fail';
                }
                elseif(in_array($RollNoCsv, $ArrOfRollNo))
                {
                    $ResponseSrNo[]=$SrNoCsv;
                    $ResponseRollNo[]=$RollNoCsv;
                    $ResponseDesc[]="<font color='green'>Marks saved successfully...!</font>";
                    $ResponseStat[]='Success';

                    $SqlUpdateMarks="update PreAdmAttendMarks set StudMarks='$MarksObtCsv', UpdatedAt='$CurrentTime', UpdatedUserId='$login_id' where StuSnNo='$sel_session' and AdmModeId='$AdmModeId' and StudRollNo='$RollNoCsv' limit 1";
                    $ResUpdateMarks=fexecute($SqlUpdateMarks);
                }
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
                <th style="text-align:center;">Sr No.</th>
                <th style="text-align:center;">Roll No.</th>
                <th style="text-align:left;">Response Description</th>
                <th style="text-align:center;">Response Type</th>
            </tr>
        </thead>
        <tbody>
        <?php
            foreach($ResponseSrNo as $Index => $SingleResoinseSrNo)
            {
            ?>
            <tr>
                <td style="text-align:center;"><? echo $ResponseSrNo[$Index]; ?></td>
                <td style="text-align:center;"><? echo $ResponseRollNo[$Index]; ?></td>
                <td style="text-align:left;"><? echo $ResponseDesc[$Index]; ?></td>
                <td style="text-align:center;"><? echo $ResponseStat[$Index]; ?></td>
            </tr>
            <?php
            }
        ?>
        </tbody>
    </table>
    <?php
}
?>