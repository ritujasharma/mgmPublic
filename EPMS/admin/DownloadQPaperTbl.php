<?
require_once("../shared/shared_files.php");
extract($_POST);
$TimeStamp=date('Y-m-d h:i:sa');
$CurrentDate=date('Y-m-d');
$CurrentDateTime = date('Y-m-d H:i A');
// if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
// else
// { 
//     $logId=$_SESSION['login_id'];
//     $Uname=get_val("SELECT 	uname FROM `CtLogin` WHERE `login_id` = '$logId' limit 1","uname");
// 	$CgId=get_val("SELECT Id FROM `CtUserInfo` WHERE `UsrName`='$Uname' limit 1","Id");
// }

$logId=$_SESSION['login_id'];
$check_login=$_SESSION['UsrRoleId'];

    if($check_login=='R54')
	{
        $Uname=get_val("SELECT 	uname FROM `CtLogin` WHERE `login_id` = '$logId' limit 1","uname");
        $CgId=get_val("SELECT Id FROM `CtUserInfo` WHERE `UsrName`='$Uname' limit 1","Id");
    }
    ELSE{
        $CgId=$_SESSION['CgId'];
    }
?>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
    font-size:12px!important;
}
.wrap table {
}
table tr td {
    border-collapse:collapse !important;
    border: 1px solid #c5bfbf !important; 
    font-size:12px!important;
}
table.head tr td {
    background: #eee;
}
.inner_table {
}
.block
{
    display: block;
}
</style>
<div class="wrap" style="margin-top:10px;">  
<div class="inner_table">
 <?

    $CenterCondition=" and CgId='$CgId'";
    include 'QPaperCommonPage.php';?>
    <table id="myTable" class="table mytable table-hover table-bordered table-inverse">
    <tr style="background-color: #d8d6d4;">
        <th>Subject Name</th>
        <th style="text-align:center">Live Date</th>
        <th style="text-align:center">Live Time From</th>
        <th style="text-align:center">Live Time Till</th>
        <th style="text-align:center">Action</th>
    </tr><?
    foreach ($ArrEsId as $key => $EsId) 
    {
        $UniqKey=$ArrPprEsId[$key];
        $DbStartTime=$ArrQpDownFrmTime[$UniqKey];
        $DbEndTime=$ArrQpDownToTime[$UniqKey];
        $DbLiveDt=$ArrQpDownDt[$UniqKey];
        $AssignQpId=$ArrQpId[$UniqKey];
        $StartDateTime = date('Y-m-d H:i A', strtotime("$DbLiveDt $DbStartTime"));
        $EndDateTime = date('Y-m-d H:i A', strtotime("$DbLiveDt $DbEndTime"));
        if(in_array($AssignQpId,$AssignEPaper))
        {?>
            <tr>
                <td><? echo $ArrEsName[$key];?></td>
                <td align="center">  <? echo $DbLiveDt; ?> </td>
                <td align="center">  <? echo $DbStartTime;?>  </td>
                <td align="center">  <? echo $DbEndTime;?> </td>
            
                <td align="center">
                    <?
                    if(!empty($ArrQpPdfFile[$UniqKey]) and $DbLiveDt == $CurrentDate and  $StartDateTime <=$CurrentDateTime and $CurrentDateTime <=$EndDateTime)
                    {
                        ?><a href="#" onclick="window.open('UploadQPaperView.php?OXX=<?echo base64_encode($ArrQpId[$UniqKey]); ?>', '_blank', 'location=yes,height=570,width=520,scrollbars=yes,status=yes');"> <i class="fa fa-eye" style="font-size:14px"></i> </a> <?  
                    }
                    ?>
                </td>
            </tr>
          <?
        } 
    }?>
</div>
</div>  <script>setInterval(function(){ ajax_combo3("DownloadQPaperSave.php","#downloadPaper","#ShowList","",".body_overlay","ShowList"); }, 300000 );</script>
