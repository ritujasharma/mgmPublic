<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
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
<form method="post" name="RevalFormList" id="RevalFormList" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <legend>Revaluation Request</legend>
    <div class="container-fluid">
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
            </tr>
            </thead>
            <tbody>
            <?
            $sql="select * from ExamForms where EfRgId IN ( '" . implode($ArrOfStuRgNo, "', '") . "' ) and EfSemeResult='P' and EfResult!=''";
            $res=fexecute($sql);
            while($data=farray_fetch($res))
            {
                extract($data);
                $ChkRevalStat='0';
                $ChkRevalStat=get_val("select CfIsReval from Exams where EmId='$EfEmId' limit 1","CfIsReval");
                if($ChkRevalStat=='1')
                {
                    $SnName=GetSnName($SnNo);
                    $ExmName=GetExmName($ExmId);
                    $EmName=GetEmName($EfEmId);

                    $SqlAdmForms="select CfCoId as MyCoId, CfBrId as MyBrId from CtAdmsnForm where RgNo='$EfRgId' and EmId='$EfEmId' limit 1";
                    $ResAdmForms=fexecute($SqlAdmForms);
                    $GetAdmForms=farray_fetch($ResAdmForms);
                    extract($GetAdmForms);
                    $CoName=GetMasterName('Courses',$MyCoId);
                    $BrName=GetMasterName('branch',$MyBrId);
                    ?>
                    <tr>
                        <td style="text-align:center"><?echo ++$count;?></td>
                        <td><?echo $SnName;?></td>
                        <td><?echo $ExmName;?></td>
                        <td><?echo $CoName;?></td>
                        <td><?echo $BrName;?></td>
                        <td><?echo $EmName;?></td>
                        <td style="text-align:left;font-weight:bold;"><? if($EfResult=='P'){ echo "<font color='green'>Pass</font>"; } elseif($EfResult=='F') { echo "<font color='red'>Fail</font>"; }?></td>
                        <td style="text-align:center">
                        <a href="StudRevalForm.php?A=<?echo base64_encode($EfId);?>">Apply</a>
                        </td>
                    </tr>
                    <?
                }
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
</html>