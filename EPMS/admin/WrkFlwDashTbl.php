<?
//SessionId,ExaminatiionId, ExaminationSerialNo, WorkFlowId, WorkFlowCode, WorkFlowTableName (CtExmWrkFlwMaster/CtOtmWrkFlwMaster), ProcessId
function CheckWrkFlwStatus($SnNo, $ExmId, $ExmSrNo, $WrkFlwId, $WrkFlwCode, $WrkFlwTbl, $ProcessId, $CrId, $BrId, $EmId)
{
    //if $ProcessId is 1 then its a subprocess
    //echo "<br>".$SnNo."--->".$ExmId."--->".$ExmSrNo."--->".$WrkFlwId."--->".$WrkFlwCode."--->".$WrkFlwTbl."--->".$ProcessId."--->".$CrId."---->".$BrId."---->".$EmId;
    $StatusSymbol="<i class='fa fa-times' style='font-size:20px;color:return;'>";
    $GetStat='';

    if($ProcessId==0)
    {
        //Open Academic Session
        if($WrkFlwId==1 and $WrkFlwTbl=='CtOtmWrkFlwMaster')
        {
            $GetStat=get_val("select SnNo from Sessions where SnNo='$SnNo' limit 1","SnNo");
            if($GetStat!="")
            {
                $StatusSymbol="<i class='fa fa-check' style='font-size:20px;color:green;'>";
            }
        }

        //Assignment of Courses to College
        if($WrkFlwId==2 and $WrkFlwTbl=='CtOtmWrkFlwMaster')
        {
            $GetSnSrNo=GetSnSrNo($SnNo);
            $GetStat=get_val("select id from cocolleges where SnSrNo <='$GetSnSrNo' and CfCoId='$CrId' limit 1","id");
            if($GetStat!="")
            {
                $StatusSymbol="<i class='fa fa-check' style='font-size:20px;color:green;'>";
            }
        }

        //Assignment of Quota
        if($WrkFlwId==4 and $WrkFlwTbl=='CtOtmWrkFlwMaster')
        {
            $GetStat=get_val("select id from CtAssignQuota where CfCoId='$CrId' limit 1","id");
            if($GetStat!="")
            {
                $StatusSymbol="<i class='fa fa-check' style='font-size:20px;color:green;'>";
            }
        }

        //Assignment of Quota
        if($WrkFlwId==5 and $WrkFlwTbl=='CtOtmWrkFlwMaster')
        {
            $GetStat=get_val("select Id from CtCutoffDate where CoId='$CrId' and SnNo='$SnNo' limit 1","Id");
            if($GetStat!="")
            {
                $StatusSymbol="<i class='fa fa-check' style='font-size:20px;color:green;'>";
            }
        }

        //Define Examination Master
        if($WrkFlwId==6 and $WrkFlwTbl=='CtOtmWrkFlwMaster')
        {
            $GetStat=get_val("select ExmId from CtDefExam where ExmId='$ExmId' and SnNo='$SnNo' limit 1","ExmId");
            if($GetStat!="")
            {
                $StatusSymbol="<i class='fa fa-check' style='font-size:20px;color:green;'>";
            }
        }

        //Define Grace Master
        if($WrkFlwId==7 and $WrkFlwTbl=='CtOtmWrkFlwMaster')
        {
            $GetExmSrNo=GetExmSrNo($ExmId);
            $GetStat=get_val("select ExmId from CtGraceMaster where ExmSrNo<='$GetExmSrNo' and EmId='$EmId' limit 1","ExmId");
            if($GetStat!="")
            {
                $StatusSymbol="<i class='fa fa-check' style='font-size:20px;color:green;'>";
            }
        }

        //Define Grace Master
        $DefineElgCritOtmArr=['8','9','11'];
        if(in_array($WrkFlwId,$DefineElgCritOtmArr) and $WrkFlwTbl=='CtOtmWrkFlwMaster')
        {
            $GetExmSrNo=GetExmSrNo($ExmId);
            $GetStat=get_val("select ExmId from CtExmElgMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and WrkFlwId='$WrkFlwCode'  and EntryStat='1' order by Id desc limit 1","ExmId");
            if($GetStat!="")
            {
                $StatusSymbol="<i class='fa fa-check' style='font-size:20px;color:green;'>";
            }
        }

        //Define IA & Attendance Criteria
        if($WrkFlwId==10 and $WrkFlwTbl=='CtOtmWrkFlwMaster')
        {
            $GetExmSrNo=GetExmSrNo($ExmId);
            $GetStat=get_val("select AtndId from CtAttendMaster where ExmSrNo<='$GetExmSrNo' and EmId='$EmId' limit 1","AtndId");
            if($GetStat!="")
            {
                $StatusSymbol="<i class='fa fa-check' style='font-size:20px;color:green;'>";
            }
        }

        //Student Registration
        if($WrkFlwId==12 and $WrkFlwTbl=='CtOtmWrkFlwMaster')
        {
            $GetStat=get_val("select FormNo from icrregnforms where BatchNo<='$SnNo' and EmId='$EmId' limit 1","FormNo");
            if($GetStat!="")
            {
                $StatusSymbol="<i class='fa fa-check' style='font-size:20px;color:green;'>";
            }
        }

        //Examination Session
        $DefineElgCritArr=['1','2','3','4','5','6','7','8'];
        if(in_array($WrkFlwId,$DefineElgCritArr) and $WrkFlwTbl=='CtExmWrkFlwMaster')
        {
            $GetStat=get_val("select ShId from Schedules where ShExmId='$ExmId' and ShEmId='$EmId' and ShStatus >= '$WrkFlwId' limit 1","ShId");
            if($GetStat!="")
            {
                $StatusSymbol="<i class='fa fa-check' style='font-size:20px;color:green;'>";
            }
        }
    }

    if($ProcessId==1)
    {
        //Attendance Criteria
        if($WrkFlwId==2 and $WrkFlwTbl=='CtExmWrkFlwCond')
        {
            $GetStat=get_val("select AtndId from CtStuAtendMaster where ExmId='$ExmId' and EmId='$EmId' limit 1","AtndId");
            if($GetStat!="")
            {
                $StatusSymbol="<i class='fa fa-check' style='font-size:20px;color:green;'>";
            }
        }

        //Attendance Criteria
        if($WrkFlwId==4 and $WrkFlwTbl=='CtExmWrkFlwCond')
        {
            $GetStat=get_val("select MarksId from CtStuMarksMaster where ExmId='$ExmId' and EmId='$EmId' limit 1","MarksId");
            if($GetStat!="")
            {
                $StatusSymbol="<i class='fa fa-check' style='font-size:20px;color:green;'>";
            }
        }

        //Hallticket Approval
        if($WrkFlwId==7 and $WrkFlwTbl=='CtExmWrkFlwCond')
        {
            $GetStat=get_val("select EfId from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfHallTkt!='-1' limit 1","EfId");
            if($GetStat!="")
            {
                $StatusSymbol="<i class='fa fa-check' style='font-size:20px;color:green;'>";
            }
        }

        //Tution Fees Approval
        if($WrkFlwId==8 and $WrkFlwTbl=='CtExmWrkFlwCond')
        {
            $GetStat=get_val("select AfId from CtAdmsnForm where ExmId='$ExmId' and EmId='$EmId' and TutionFees!='-1' limit 1","AfId");
            if($GetStat!="")
            {
                $StatusSymbol="<i class='fa fa-check' style='font-size:20px;color:green;'>";
            }
        }

        //Thesis Approval
        if($WrkFlwId==9 and $WrkFlwTbl=='CtExmWrkFlwCond')
        {
            $GetStat=get_val("select AfId from CtAdmsnForm where ExmId='$ExmId' and EmId='$EmId' and ThesisStat!='-1' limit 1","AfId");
            if($GetStat!="")
            {
                $StatusSymbol="<i class='fa fa-check' style='font-size:20px;color:green;'>";
            }
        }
    }

    return $StatusSymbol;
}
?>
<style type="text/css">
    table thead tr {
		background-color:#d8d6d4;
	}
	table thead th {
		font-size:14px;
		padding:3px !important;
		padding-left:05px !important;
	}
	table tbody td {
		font-size:14px;
		padding:2px !important;
		padding-left:05px !important;
	}
</style>
<div class="container-fluid" id="abc">
    <div class="row">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th width="10%" style="text-align:center">No.</th>
                    <th width="70%">Workflow Name</th>
                    <th width="10%">Workflow Status</th>
                    <th width="10%" style="text-align:center">Action</th>
                </tr>
            </thead>
            <tbody>
                <?
                $ExmSrNo=GetExmSrNo($ExmId);
                $SqlWrkFlwMaster="select WrkFlwId, WrkFlwCode, WrkFlwName, WrkFlwDataId, WrkFlwAction from CtOtmWrkFlwMaster where WrkFlwStat='1' order by WrkFlwOrder";
                $ResWrkFlwMaster=fexecute($SqlWrkFlwMaster);
                while($GetWrkFlwMaster=farray_fetch($ResWrkFlwMaster))
                {
                    extract($GetWrkFlwMaster);
                    $StatusSymbol=CheckWrkFlwStatus($sel_session, $ExmId, $ExmSrNo, $WrkFlwId, $WrkFlwCode, 'CtOtmWrkFlwMaster', '0', $sel_course, $sel_branch, $EmId);
                ?>
                <tr style="font-weight:bold;">
                    <td style="text-align:center;color:green;"><? echo ++$Count; ?></td>
                    <td style="padding-left:0px !important;color:green;"><? echo $WrkFlwName; ?></td>
                    <td style="text-align:center;color:red;"><? echo $StatusSymbol; ?></td>
                    <td style="text-align:center;color:green;"><a href='<? echo $WrkFlwAction; ?>' target='_blank'><i class='fa fa-hand-o-right' style='font-size:20px'></i></a></td>
                </tr>
                <?
                }
                
                $SqlWrkFlwMaster="select WrkFlwId, WrkFlwCode, WrkFlwName, WrkFlwDataId, WrkFlwAction from CtExmWrkFlwMaster where WrkFlwStat='1' order by WrkFlwOrder";
                $ResWrkFlwMaster=fexecute($SqlWrkFlwMaster);
                while($GetWrkFlwMaster=farray_fetch($ResWrkFlwMaster))
                {
                    extract($GetWrkFlwMaster);
                    $CheckRecentExmId=get_val("select ExmId from CtExmElgMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and WrkFlwId='$WrkFlwId'  and EntryStat='1' order by Id desc limit 1","ExmId");
                    if($CheckRecentExmId!='')
                    {
                        $SqlCondFetch="select CondId from CtExmElgMaster where ExmId='$CheckRecentExmId' and EmId='$EmId' and WrkFlwId='$WrkFlwId' and EntryStat='1'";
                        $ResCondFetch=fexecute($SqlCondFetch);
                        $SubCnt=0;
                        while($GetCondFetch=farray_fetch($ResCondFetch))
                        {
                            extract($GetCondFetch);
                            $CondName=get_val("select CondName from CtExmWrkFlwCond where CondId='$CondId' and CondForm='1' limit 1","CondName");
                            $CondAction=get_val("select CondAction from CtExmWrkFlwCond where CondId='$CondId' and CondForm='1' limit 1","CondAction");
                            if($CondName!='')
                            {
                            $StatusSymbol=CheckWrkFlwStatus($sel_session, $ExmId, $ExmSrNo, $CondId, $WrkFlwCode, 'CtExmWrkFlwCond', '1', $sel_course, $sel_branch, $EmId);
                            ?>
                            <tr>
                                <td style="text-align:center;color:green;"></td>
                                <td style="padding-left:20px !important;color:green;font-size:13px;"><? echo $Count.".".++$SubCnt."&nbsp;&nbsp;&nbsp;&nbsp;".$CondName; ?></td>
                                <td style="text-align:center;color:red;"><? echo $StatusSymbol; ?></td>
                                <td style="text-align:center;color:green;"><a href='<? echo $CondAction; ?>' target='_blank'><i class="fa fa-hand-o-right" style="font-size:20px"></i></a></td>
                            </tr>
                            <?
                            }
                        }
                    }
                    $StatusSymbol=CheckWrkFlwStatus($sel_session, $ExmId, $ExmSrNo, $WrkFlwId, $WrkFlwCode, 'CtExmWrkFlwMaster', '0', $sel_course, $sel_branch, $EmId);
                ?>
                <tr style="font-weight:bold;">
                    <td style="text-align:center;color:green;"><? echo ++$Count; ?></td>
                    <td style="padding-left:0px !important;color:green;"><? echo $WrkFlwName; ?></td>
                    <td style="text-align:center;color:red;"><? echo $StatusSymbol; ?></td>
                    <td style="text-align:center;color:green;"><a href='<? echo $WrkFlwAction; ?>' target='_blank'><i class="fa fa-hand-o-right" style="font-size:20px"></i></a></td>
                </tr>
                <?
                }
                ?>
            </tbody>
        </table>
    </div>
</div>