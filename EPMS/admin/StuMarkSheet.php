<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$uniq_id=$_SESSION['uniq_id'];
$ArrOfStuRgNo=$_SESSION['ArrOfStuRgNo'];
$ArrOfStuAcadEmId=$_SESSION['ArrOfStuAcadEmId'];


?>
<html>
<head>
<style type="text/css">
    table thead tr {
        background-color:#d8d6d4;
    }
    table thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}

</style>
</head>
<body>
<form method="post" name="HallTicketList" id="HallTicketList" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <legend>Marks Statement List</legend>
        <div class="row">
            <table id="myTable" class="table table-hover">
            <thead>
            <tr>
                <th style="text-align:center">Sr No.</th>
                <th>Academic Year</th>
                <th>Name Of Examination</th>
                <th><?php echo $CourseCaption; ?></th>
                <th>Banch</th>
                <th>Exam</th>
                <th style="text-align:left">Result</th>
                <th style="text-align:center">Action</th>
                <th style="text-align:center">Print</th>
            </tr>
            </thead>
            <tbody>
            <?
            $sql="select * from ExamForms where  EfSemeResult='P' and EfRgId IN ( '" . implode($ArrOfStuRgNo, "', '") . "' )";
            $res=fexecute($sql);
            $count=0;
            while($data=farray_fetch($res))
            {
                extract($data);
                $SnName=GetSnName($SnNo);
                $ExmName=GetExmName($ExmId);
                $EmName=GetEmName($EfEmId);

                $SqlAdmForms="select CfCoId as MyCoId, CfBrId as MyBrId from CtAdmsnForm where RgNo='$EfRgId' and EmId='$EfEmId' limit 1";
                $ResAdmForms=fexecute($SqlAdmForms);
                $GetAdmForms=farray_fetch($ResAdmForms);
                extract($GetAdmForms);
                $CoName=GetMasterName('Courses',$MyCoId);
                $BrName=GetMasterName('branch',$MyBrId);
                
                // Sanitize data for HTML output 
                $SnNo = htmlspecialchars($SnNo, ENT_QUOTES, 'UTF-8');
                $SnName = htmlspecialchars($SnName, ENT_QUOTES, 'UTF-8');
                $ExmName = htmlspecialchars($ExmName, ENT_QUOTES, 'UTF-8');
                $CoName = htmlspecialchars($CoName, ENT_QUOTES, 'UTF-8');
                $BrName = htmlspecialchars($BrName, ENT_QUOTES, 'UTF-8');
                $EmName = htmlspecialchars($EmName, ENT_QUOTES, 'UTF-8');
                $EfRollNo = htmlspecialchars($EfRollNo, ENT_QUOTES, 'UTF-8');
                $MyBrId = htmlspecialchars($MyBrId, ENT_QUOTES, 'UTF-8');
                $MyCoId = htmlspecialchars($MyCoId, ENT_QUOTES, 'UTF-8');
                $ExmId  = htmlspecialchars($ExmId, ENT_QUOTES, 'UTF-8');
                $EfEmId =  htmlspecialchars($EfEmId, ENT_QUOTES, 'UTF-8');
                $ExmSrNo=GetExmSrNo($ExmId);
                $GetOthMarkSheet=get_val("select MarkSheetId from AssignMarkSheet where EmId='$EfEmId' and ExmSrNo<='$ExmSrNo' and EntryStat='1' order by Id desc limit 1","MarkSheetId");
                // Generate the data attributes string
                $dataAttributesHtml = sprintf(
                    'data-snno="%s" data-sname="%s" data-exmname="%s" data-coname="%s" data-brname="%s" data-emname="%s" data-efrollno="%s" data-mybrid="%s" data-mycoid="%s" data-exmid="%s" data-efemid="%s"',
                    $SnNo, $SnName, $ExmName, $CoName, $BrName, $EmName, $EfRollNo,$MyBrId,$MyCoId,$ExmId,$EfEmId
                );
                // get the feedback count with EMId
                $StuFildFdbkFormCount = get_val("SELECT count(EmId) as FdbkCnt from student_feedback where UniqId='$EfRgId' and EmId='$EfEmId'","FdbkCnt");
                // get the feedback count EfRollNo
                $StuFildFdbkFormCountRollNo = get_val("SELECT count(RollNo) as FdbkCntRollNo from student_feedback where RollNo='$EfRollNo'","FdbkCntRollNo");
                $Mixed = array(
                    'SnNo' => $SnNo,
                    'SnName' => $SnName,
                    'ExmName' => $ExmName,
                    'CoName' => $CoName,
                    'BrName' => $BrName,
                    'EmName' => $EmName,
                    'EfRollNo' => $EfRollNo,
                    'MyBrId' => $MyBrId,
                    'MyCoId' => $MyCoId,
                    'ExmId' => $ExmId,
                    'EfEmId' => $EfEmId
                );
                $Text = json_encode($Mixed);
                $RequestText = urlencode($Text);

                ?>
                <tr>
                    <td style="text-align:center"><?echo ++$count;?></td>
                    <td><?echo $SnName.$StuFildFdbkFormCountRollNo;?></td>
                    <td><?echo $ExmName;?></td>
                    <td><?echo $CoName;?></td>
                    <td><?echo $BrName;?></td>
                    <td><?echo $EmName;?></td>
                    <td style="text-align:left;font-weight:bold;"><? if($EfResult=='P'){ echo "<font color='green'>Pass</font>"; } elseif($EfResult=='F') { echo "<font color='red'>Fail</font>"; }?></td>

                    <?php if($StuFildFdbkFormCount > 0 ){?>
                    <!-- <td style="text-align:center">
                        <a href="ApprovMarkStatementBulk.php?A=<?echo base64_encode($EfId);?>" target="_blank">View</a>
                    </td>  //old code 10-10-2024--> 

                    <td style="text-align:center">
                        <?php if($GetOthMarkSheet == '9999'){ ?>
                            <a href="MarksheetStatic.php?A=<?echo base64_encode($EfId);?>" target="_blank">View</a>  <!-- Static Answersheet -->
                            <?php
                        }else{?>
                            <a href="ApprovMarkStatementBulk.php?A=<?echo base64_encode($EfId);?>" target="_blank">View</a>

                            <?php
                        } ?>
                    </td>
                    <td style="text-align:center">
                        <a href="../student/feedback_pdf.php?cluster=<?php echo $RequestText; ?>" target="_blank" ><i class="fa fa-file-pdf-o" aria-hidden="true" title="Feedback pdf" style="color:red; height: 15px; font-size: 18px; float: center;"></i></a>
                    </td>
                    <?php } else{?>
                    <td>
                        <button type="button" id="feedback_id_<?php echo $count; ?>" class="btn btn-primary" 
                            data-toggle="modal" 
                            data-target="#feedbackModal"
                             data-backdrop="static" data-keyboard="false"
                            data-id="<?= $EfEmId;?>"
                            <?php echo $dataAttributesHtml; ?>>
                            Feedback
                        </button>
                    </td>
                 
                    <td style="text-align:center">
                        <a href="#" target="_blank" ><i class="fa fa-ban" aria-hidden="true" title="Feedback pending" style="color:red; height: 15px; font-size: 18px; float: center;"></i></a>
                    </td>
                    <?php 
                }?>
                    
                </tr>
            <?
            }
            if($count==0)
            {
            ?>
                <tr>
                    <td style="text-align:center;color:red" colspan="5">No Records Found...!</td>
                </tr>
            <?
            }
            ?>
            </tbody>
            </table>
            <div class="form-group col-md-1">
                <div style="margin-top:25px;">
                    <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('stu_home.php');">Back</button>
                </div>
            </div>
        </div>
    </div>
</form>
</body>
<?php 
include("../student/feedback.php");     
?>
<script>
$(document).ready(function() {
    $('#feedbackModal').on('show.bs.modal', function(event) {
        var button = $(event.relatedTarget); 
        var SnName = button.data('sname');
        var ExmName = button.data('exmname');
        var CoName = button.data('coname');
        var BrName = button.data('brname');
        var EmName = button.data('emname');
        var EfRollNo = button.data('efrollno');
        var SnNo = button.data('snno');
        var MyBrId = button.data('mybrid');
        var MyCoId = button.data('mycoid');
        var ExmId = button.data('exmid');
        var EfEmId = button.data('efemid');
        var modal = $(this);
        modal.find('.modal-body #SnName').text(SnName);
        modal.find('.modal-body #ExmName').text(ExmName);
        modal.find('.modal-body #CoName').text(CoName);
        modal.find('.modal-body #BrName').text(BrName);
        modal.find('.modal-body #EmName').text(EmName);
        modal.find('.modal-body #EfRollNo').text(EfRollNo);
        modal.find('.modal-body #SnNo').text(SnNo);

        $('#hiddenEmName').val(EmName);
        $('#hiddenSnNo').val(SnNo);
        $('#hiddenConame').val(CoName);
        $('#hiddenBrname').val(BrName);
        $('#hiddenEmname').val(EmName);
        $('#hiddenEfrollno').val(EfRollNo);
        $('#hiddenSname').val(SnName);
        $('#hiddenmybrid').val(MyBrId);
        $('#hiddenmycoid').val(MyCoId);
        $('#hiddenexmid').val(ExmId);
        $('#hiddenefemid').val(EfEmId);
    });
});
$('#feedbackModal').on('hidden.bs.modal', function () {
    $(this).find('form').trigger('reset');
})
</script>
</html>