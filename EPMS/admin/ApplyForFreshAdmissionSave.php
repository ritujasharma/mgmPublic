<?
session_start();
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
require_once("../shared/shared_files.php");
extract($_POST);

if($_REQUEST['spcl_value']=='ApplyToRepeatYear')
{
    $JsonBase64Encode= base64_decode($_GET['del_id']);
    $JsonBase64Decode= json_decode($JsonBase64Encode);
    foreach($JsonBase64Decode as $Index => $SingleCandidateInformation){
        $$Index=$SingleCandidateInformation;
    }

    $SqlCdIdRepeatYear="select CdId from codes WHERE CdType='CORR_REQ' and CdCode='RY' limit 1";
    $ResCdIdRepeatYear=fexecute($SqlCdIdRepeatYear);
    while($GetCdIdRepeatYear=farray_fetch($ResCdIdRepeatYear)){
        extract($GetCdIdRepeatYear);
    }

    if($sturoleid=='R25'){
        $SqlApprovStat="select WrkFlwOrder, WrkFlwStatus, WrkFlwOrder from CtWrkFlwProcess where WrkFlwId=8 and WrkFlwRole=33 limit 1";
        $ResApprovStat=fexecute($SqlApprovStat);
        while($GetApprovStat=farray_fetch($ResApprovStat)){
            extract($GetApprovStat);
            $NextWrkFlwOrderD=$WrkFlwOrder+1;
        }

        if($WrkFlwStatus=='F'){
            $SqlNextApprovStat="select WrkFlwPId as NextWrkFlwPId, WrkFlwOrder as NextWrkFlwOrder, WrkFlwStatus as NextWrkFlwStatus, WrkFlwOrder as NextWrkFlwOrder from CtWrkFlwProcess where WrkFlwId=8 and WrkFlwOrder=$NextWrkFlwOrderD limit 1";
            $ResNextApprovStat=fexecute($SqlNextApprovStat);
            while($GetNextApprovStat=farray_fetch($ResNextApprovStat)){
                extract($GetNextApprovStat);
                if($WrkFlwStatus=='F'){
                    $ApproveStat=$NextWrkFlwPId;
                }elseif($WrkFlwStatus=='E'){
                    $ApproveStat='A';
                }
            }
        }
    }

    $SqlInsertRepeatYr="INSERT INTO `CorrectionRequest` (`StuSnNo`, `ReqMode`, `StuId`, `StuPRN`, `StuEnrollNo`, `ReqType`, `EsCoId`, `EsEmId`, `EsBrId`, `OldData`, `NewData`, `ReqChangeDoc`, `ReasonForCorr`, `PayStatus`, `PayTransId`, `ApproveStat`, `RejectRemark`, `ApproveBy`, `ApproveTime`, `EntryStat`, `EntryBy`, `EntryTime`, `EsCoYear`) VALUES ('$NewSnNo', '0', '0', '$RgNo', '0', '$CdId', '$CourseId', '', '$BranchId', '$JsonBase64Encode', '$JsonBase64Encode', '', '', '', '', '$ApproveStat', '', '', '', '1', '$login_id', '$CurrentTime','$CourseYear')";
    $ResInsertRepeatYr=fexecute($SqlInsertRepeatYr);

    ?><script>
        ajax_combo3("ApplyForFreshAdmissionTbl.php","#AdmFormList","#StudentAdmFormList","",".body_overlay","ApplyToRepeatYear");
    </script><?php
    if($ResInsertRepeatYr)
	{
		new_alert('fa fa-success', 'Success', 'Application For Repeating Year Submitted Succsessfully...!', 'Green', 'close','','','','');
		exit();
	}
	else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Submit Application...!', 'Red', 'close');
        die();
    }
}
?>