<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");

$TeacherId=$_SESSION['TeacherId'];
$TId=$_SESSION['TId'];
$FacId=get_val("select CfFacId from TeacherProfile where TId='$TId' and TeacherId='$TeacherId' limit 1","CfFacId");

// to check teacher is member of committee or note

$getMember = get_val("SELECT TId from BosFacMember where TId='$TId' limit 1","TId");
// chairman or member
$memPosition = get_val("SELECT BosFacPosId from BosFacMember where TId='$TId' limit 1","BosFacPosId");
?>
<html>
<head>

<style>
    table thead tr {
        background-color:#d8d6d4;
    }
    table thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
        text-align: center;
    }
    table tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
        text-align: center;
        font-weight: bold;
    }
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<?php if ($getMember != '') {   ?>
<div class="container-fluid">
	<div class="col-md-12">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th width="" style="text-align:center">Sr No.</th>
                    <th width="" style="text-align:center">Pr No.</th>
                    <th width="">Exam Name</th>
                    <th width="">Subject </th>
                    <th width="">Student Description  </th>
                    <th width="">Remark Of Incharge  </th>
                    <th width="">Action</th>

                </tr>
            </thead>
            <tbody>
             <?
            $query = "select * from CopyCaseUnFair where EntryStat ='1'";
            $result = fexecute($query);
            $m_count = 0;
            
            while($rows = farray_fetch($result))
            {   
                extract($rows);
                $SubName=get_val("select EsName from ExamSub where EsId='$EsId' limit 1","EsName");
                $EmName=get_val("select EmName from Exams where EmId='$EmId' limit 1","EmName");
                $Remark=get_val("select Remark from CtStuExamAttend where EmId='$EmId' and EsId='$EsId' and RgNo='$RgNo' and AtndFlag='3' and EntryFlag='E' and SnNo='$SnNo' and ExmId='$ExmId' limit 1","Remark");
                $getDesc = get_val("SELECT UnfairType from CtUnfairTypeMaster where Ut_Id='$Remark'","UnfairType");
           ?>
            <tr>
                <td style="text-align: center;"><? echo ++$m_count; ?></td>
                <td style="text-align: center;"><? echo $RgNo; ?></td>
                <td width=""><? echo $EmName; ?></td>
                <td width=""><? echo $SubName; ?></td>
                <td width=""><? echo $CQuery; ?></td>
                <td width=""><? echo $getDesc; ?></td>
                <td width=""><a href="UnfairMeanProcess.php?PRN=<?=$RgNo;?>" target="_blank">View</a></td>
            </tr>
        <?
            }//while
            if ($m_count==0) 
            {
                ?> <tr>
                    <td colspan="6" align="center"><span style="color: red;font-size: 12px;padding: 10px;">No Record Found..!</span></td>
                </tr> <?
            }
        ?>
            </tbody>
        </table>
</div>
</div>
<!-- container fluid -->
    <?php 
    if ($memPosition=='1') {
    	$BosMaster = get_val("SELECT BosFacId from BosFacMaster where BosFacTyp='4' and BosFacStat='1'",'BosFacId');
    	$BosChild = get_val("SELECT BosFacChId from BosFacChild where BosFacId='$BosMaster' and BosFacChStat='1'",'BosFacChId');

         $Mem = "SELECT * from BosFacMember where BosFacChId='$BosChild' and BosFacPosId!='1'";
         $TotalMem = "SELECT count(*) AS countmem FROM `BosFacMember` where BosFacChId='1' and BosFacPosId!='1'";
         $QCount = fexecute($TotalMem);
         $ResCount = farray_fetch($QCount);
         extract($ResCount);
         
         $Q = fexecute($Mem);
            while ($R = farray_fetch($Q)) {
                extract($R);
                 $Punish = "SELECT * from CtPunishProcess where Tid='$TId'";
                 $PQ = fexecute($Punish);
                 $rows = fnum_rows($PQ);
                 if ($rows>0) {
                    $CountMem++;
                 }
            }
            // get pending punishment by member
            $pendingMem = $countmem - $CountMem;
     ?>
    <div class="container-fluid">
        <div class="col-md-12">
        <h4>Punishments by Teacher 
            <span style="color: red; font-size: 13px;">( Pending by <?=$pendingMem;?> Member )
            </span>
        </h4>
           <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th >Sr No.</th>
                    <th >Teacher Name</th>
                    <th >Rg.No</th>
                    <th >Punishment</th>
                </tr>
            </thead>
            <tbody>
        <?php 


            // echo $ShowPunish = "SELECT * from CtPunishProcess where Tid='$TId'";


           $selMem = "SELECT * from BosFacMember where BosFacChId='$BosChild' and BosFacPosId!='1'";
            $Que = fexecute($selMem);
            $count ="";
            while ($Res = farray_fetch($Que)) {
                extract($Res);
                // teacher name
                $Tname = get_val("SELECT CONCAT(FullName,' ', MiddleName,' ', LastName) as name from TeacherProfile where TId='$TId'","name");
                // punish by teacher
                $ShowPunish = "SELECT * from CtPunishProcess where Tid='$TId'";
                $QPunish = fexecute($ShowPunish);
                $Fetch = farray_fetch($QPunish);

                $pid = $Fetch['punish_Id'];
                $PRN = $Fetch['PRN'];
                $PDesc = get_val("SELECT punishment from CtUnfairPunish where pid='$pid'","punishment");
        ?>
           <tr>
            <?php if ($PDesc!='') {
                $count++; ?>
                <td><?=$count;?></td>
                <td><?=$Tname;?></td>
                <td><?=$PRN;?></td>
                <td><?=$PDesc;?></td>
            <? } ?>
         
            </tr>

        <?php } ?>
       
    
    <?php } // if chairman then show ?>
    </tbody>
    </table>
    </div>
    </div>
    <!-- container -->
    <?php  } //if in committee then show  ?>
</body>
<?php require_once("../shared/footer.php"); ?>
</html>