<?
// $SqlStudType="select CdId, CdDesc from codes where CdType='StudType'";
// $ResStudType=fexecute($SqlStudType);
// while($GetStudType=farray_fetch($ResStudType))
// {
//     extract($GetStudType);
//     $StudTypeDscArr[]=$CdDesc;
//     $StudTypeIdsArr[]=$CdId;
// }

$SqlBranch="select CfBrId, branch_name from branch where CfCoId='$sel_course' and EntryStat='1'";
$ResBranch=fexecute($SqlBranch);
while($GetBranch=farray_fetch($ResBranch))
{
    extract($GetBranch);
    $SqlExams="select EmId, EmName from Exams where CfCoId='$sel_course' and CfBrId='$CfBrId' and EntryStat='1'";
    $ResExams=fexecute($SqlExams);
    while($GetExams=farray_fetch($ResExams))
    {
        extract($GetExams);
        $ArrayOfBrId[]=$CfBrId;
        $ArrayOfBrName[]=$branch_name;
        $ArrayOfEmId[]=$EmId;
        $ArrayOfEmName[]=$EmName;
        ?>
        <input type="hidden" name="HidArrayOfEmId[]" id="HidArrayOfEmId[]" value="<? echo $EmId; ?>">
        <?
    }
}
?>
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
</style>
<div class="container-fluid" id="abc">
    <div class="row">
    <table class="table responsive">
        <thead>
            <tr>
                <th>Sr No.</th>
                <th>Branch</th>
                <th>Exam</th>
                <th style="text-align:center"><input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="AssignRightsDoThis()" /></th>
                <th>Previous Marksheet Schema</th>
                <th style="text-align:center">Action</th>
            </tr>
        </thead>
        <tbody>
                <?
                $ExmSrNo=GetExmSrNo($ExmId);
                foreach($ArrayOfEmId as $Index1 => $SingleEmId)
                {
                    $GetOthMarkSheet='';
                    $GetMarkSheetName='';
                    $GetCheckValue=get_val("select Id from AssignMarkSheet where EmId='$SingleEmId' and ExmId='$ExmId' and MarkSheetId='$MarkSheetId' and EntryStat='1' limit 1","Id");
                    if($GetCheckValue=='')
                    {
                        $GetOthMarkSheet=get_val("select MarkSheetId from AssignMarkSheet where EmId='$SingleEmId' and ExmSrNo<='$ExmSrNo' and EntryStat='1' order by Id desc limit 1","MarkSheetId");

                        $QueryAssignMarkSheet="select MarkSheetId as GetOthMarkSheet,ExmId as PrevExmId from AssignMarkSheet where EmId='$SingleEmId' and ExmSrNo<='$ExmSrNo' and EntryStat='1' order by Id desc limit 1";
                        $ResQueryAssignMarkSheet=fexecute($QueryAssignMarkSheet);
                        $GetAssignMarkSheet=farray_fetch($ResQueryAssignMarkSheet);
                        extract($GetAssignMarkSheet);
                        
                       
                        if($GetOthMarkSheet!='')
                        {
                            $GetMarkSheetName=get_val("select MarkSheetName from MarkSheetMaster where MarkSheetId='$GetOthMarkSheet' limit 1","MarkSheetName");
                        }
                    }
                    ?>
                    <tr>
                        <td><? echo ++$Count; ?></td>
                        <td><? echo $ArrayOfBrName[$Index1]; ?></td>
                        <td><? echo $ArrayOfEmName[$Index1]; ?></td>
                        <td style="text-align:center">
                            <? if($GetMarkSheetName=='' or $PrevExmId!=$ExmId)
                            {?>
                                <input type="checkbox" name="ChkEmId[]" id="ChkEmId[]" value="<? echo $SingleEmId; ?>" <? if($GetCheckValue!=''){?> checked <?}?> ><? 
                            } 
                            else 
                            {
                                if($GetMarkSheetName!='')
                                { 
                                    echo $GetMarkSheetName; 
                                }
                            }?>
                        </td>
                        <td style="text-align:center" width="15%"><?
                            if($GetMarkSheetName!='' and $PrevExmId!=$ExmId)
                            { 
                                echo $GetMarkSheetName; 
                            }?>
                        </td>
                        <td style="text-align:center">
                        <?if($GetOthMarkSheet!='')
                        {?>
                            <a href="MarkSheetConfig.php?MarkSheetId=<?php echo $GetOthMarkSheet;?>" target="_BLANK"> View Configuration </a><?
                        }?>
                        </td>
                    </tr>
                    <?
                }
                ?>
        </tbody>
    </table>
    </div>
</div>