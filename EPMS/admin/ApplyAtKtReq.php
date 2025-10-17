<?
$ShowHeader='1';
$ShowFooter='1';
require("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$UniqId=$_SESSION['uniq_id'];

$ArrOfStuRgNo=$_SESSION['ArrOfStuRgNo'];
$ArrOfStuId=$_SESSION['ArrOfStuId'];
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
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
</head>
<body>
    <form method="post" name="AtKtReqForm" id="AtKtReqForm" enctype="multipart/form-data" autocomplete="off">
        <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
        <div class="container-fluid">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                    <div class="row">
                        <div class="form-group col-md-12" style="margin-bottom:0px;">
                            <strong>Apply For ATKT Request</strong>
                        </div>
                    </div>
                </div>
                <div class="panel-body" style="background-color:#eeeeee;">
                    <div class="row">
                        <div class="col-md-12 abc" style="padding:0px;">
                        <div class="table-responsive">
                            <table id="myTable" class="table table-hover">
                                <thead>
                                    <tr>
                                        <th style="text-align: center;">Sr No</th>
                                        <th style="text-align: center;">Academic Session</th>
                                        <th>Examination Name</th>
                                        <th>Faculty</th>
                                        <th>Course</th>
                                        <th>Branch</th>
                                        <th>Exam</th>
                                        <th style="text-align: center;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <? 
                                foreach ($ArrOfStuId as $key => $SingleStuId) 
                                {
                                    $StuId = $SingleStuId;
                                    $RgNo = $ArrOfStuRgNo[$key];
                                    $EmId = $ArrOfStuAcadEmId[$key];

                                    $sql = "SELECT * FROM `ExamForms` WHERE `EfRgId`='$RgNo' and EfEmId='$EmId'";
                                    $res = fexecute($sql);
                                    while($row=farray_fetch($res))
                                   		{
                                        	extract($row);
    	                                   	$SnName=GetSnName($SnNo);
    	                                    $BrName=GetMasterName("branch",$EfStrId);
                                        	$ExmName=GetExmName($ExmId);
                                        	$EmName=GetEmName($EfEmId);
                                            $CfCoId = get_val("select CfCoId from Exams where EmId='$EfEmId' and EntryStat='1' limit 1","CfCoId");
                                        	$CoName=GetMasterName("Courses",$CfCoId);
                                            $CfFcId = get_val("select CfFcId from `Courses` where CfCoId='$CfCoId' and EntryStat='1' limit 1","CfFcId");
                                        	$FacName=GetMasterName('Faculty',$CfFcId);
                                        
                                            $ArrExmAprEsId = array_filter(explode("|",$EfAprEsId));
                                            $ArrExmPasEsId = array_filter(explode("|",$EfPasEsId));
                                            
                                            if (count($ArrExmPasEsId)!="0") 
                                            {
                                                $ArrExmFailEsId = array_diff($ArrExmAprEsId,$ArrExmPasEsId);
                                            }

    	                                    $HrefLabel="Apply";
    	                                    $Color="#000";  
                                    ?> 
                                        <tr>
                                            <td align="center"><?echo ++$Count;?></td>
                                            <td align="center"><?echo $SnName;?></td>
                                            <td><?echo $ExmName;?></td>
                                            <td><?echo $FacName;?></td>
                                            <td><?echo $CoName;?></td>
                                            <td><?echo $BrName;?></td> 
                                            <td><?echo $EmName;?></td>
                                            <td align="center">
                                                <?
                                                if (count($ArrExmPasEsId)!="0") 
                                                {
                                                    ?>
                                                    <a href="ApplyAtKtReqSub.php?A=<?echo base64_encode($StuId)?>&B=<?echo base64_encode($EfRgId)?>&C=<?echo base64_encode($EfEmId);?>&D=<?echo base64_encode($CfCoId);?>&E=<?echo base64_encode($EfStrId);?>" style="color:<? echo $Color; ?>; text-decoration:none;">
                                                        <? echo $HrefLabel; ?>
                                                    </a>
                                                    <?
                                                }
                                                else
                                                {
                                                    echo "-";
                                                }
                                                ?>    
                                            </td>
                                        </tr>
                                    <? 
                                        } 
                                    }
                                    if($Count==0)
                                    {
                                        ?>
                                            <tr>
                                                <td colspan="13" style="text-align:center; color:red;">No Records Found...!</td>
                                            </tr>
                                        <?
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        </div>
                    </div>
                    <div class="row">
			            <div class="form-group col-md-1">
			                <div style="margin-top:25px;">
			                    <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('stu_home.php');">Back</button>
			                </div>
			            </div>
			        </div>
                </div>
            </div>
        </div>
        <div id="SaveMsg"></div>
    </form>
</body>
</html>