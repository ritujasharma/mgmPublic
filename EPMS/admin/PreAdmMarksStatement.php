<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$uniq_id=$_SESSION['uniq_id'];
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
<form method="post" name="DownloadAdmitCard" id="DownloadAdmitCard" autocomplete="off" class="form-group" >
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-11" style="margin-bottom:0px;">
                        <strong>Download Admit Card</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="col-md-12">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th style='text-align:center;' width="5%" >Sr No.</th>
                            <th style='text-align:center;'>Academic Year</th>
                            <th style="text-align:left;">Admission Mode Name</th>
                            <th style='text-align:center;'>Roll No. / Seat No.</th>
                            <th style="text-align:center;">Status</th>
                            <th style="text-align:center;">View Marks Statement</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                        $SqlPreAdmReq="select a.StudReqId, a.StudReqSnNo, a.StudReqAdmModeId, a.StudReqRollNo, a.StudReqCent, b.StudStatus, b.StudMarks from PreAdmStudRequest as a inner join PreAdmAttendMarks as b on a.StudReqSnNo=b.StuSnNo and a.StudReqId=b.StudReqId and a.StudReqStuId=b.StuId and a.StudReqRollNo=b.StudRollNo where a.StudReqUniqId='$uniq_id' and a.StudReqAdmMode='3' and a.StudReqStat='1' and a.StudReqCent!='' and a.StudReqRollNo!='' and a.StudReqHallTkt='1' and a.EntryStat='E'";
                        $ResPreAdmReq=fexecute($SqlPreAdmReq);
                        while($GetPreAdmReq=farray_fetch($ResPreAdmReq))
                        {
                            extract($GetPreAdmReq);
                            $Style="display:none;";
                            if($StudStatus=='1')
                            {
                                $Style="display:block;";
                            }
                        ?>
                        <tr>
                            <td style='text-align:center' width="5%" ><? echo ++$Counter; ?></td>
                            <td style='text-align:center'><?php echo GetSnName($StudReqSnNo); ?></td>
                            <td style="text-align:left;"><?php echo GetChildAdmModeName($StudReqAdmModeId); ?></td>
                            <td style='text-align:center'><?php echo $StudReqRollNo; ?></td>
                            <td style='text-align:center'><?php echo GetCodeTblVal('Exm_Atnd',$StudStatus); ?></td>
                            <td style="text-align:center;"><a href="PgCetMarksheetPdf.php?JSONA=<? echo base64_encode($StudReqId); ?>" target="_blank" style="<? echo $Style; ?>"><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;height:15px;font-size:18px;"></i></a></td>
                        </tr>
                        <?php
                        }
                    ?>
                </div>
            </div>
        </div>
    
        <div id="SaveMsg"></div>
       
      
    </div>
</form>
</body>
</html>