<!-- QPaperSchmAssignTbl.php -->
<?php
require_once("../shared/shared_files.php");

$SqlExmSubExt="select EsId as ExtEsId from ExamSub where EsEmId=$EmId and EsThPr='EX' and EsType='E' and EntryStat=1";
$ResExmSubExt=fexecute($SqlExmSubExt);
while($GetExmSubExt=farray_fetch($ResExmSubExt))
{
    extract($GetExmSubExt);
    $SqlExmSubTh="select EsId as ThEsId from ExamSub where EsEmId=$EmId and EsThPr='TH' and EsParent=$ExtEsId and EntryStat=1";
    $ResExmSubTh=fexecute($SqlExmSubTh);
    while($GetExmSubTh=farray_fetch($ResExmSubTh))
    {
        extract($GetExmSubTh);
        $ArrOfThEsId[]=$ThEsId;
    }
}

?>
<table class="table table-hover">
    <thead>
        <tr>
            <th width="5%" class="text-center">Sr. No.</th>
            <th width="30%">Subject Details</th>
            <th width="20%">Scheme</th>
            <th width="20%" class="text-center">Upload</th>
            <th width="20%" class="text-center text-middle"> View </th>
            <th width="5%" class="text-center text-middle"> Delete </th>
        </tr>
    </thead>
    <tbody>
    <?php
        unset($ArrSetAssigned);
        unset($ArrAssidnedAchmId);
        unset($ArrPipe);
        unset($ArrAsnSchAuto);
        unset($ArrQp);
        unset($ArrSp);
        $SqlAssignedScheme = "select Id AS SchAsnId, EsId AS SchAsnEsId, EndEsId AS SchAsnEndEsId, SchemeId AS AsnSchm, QpScan AS SchAsnQp, SolScan AS SchAsnSp  from " . TABLE_ASSIGN_SCHEME . " where SnNo='$sel_session' and EmId='$EmId' and EntryStat = 1";
        $ResAssignedScheme=fexecute($SqlAssignedScheme);
        while($GetAssignedScheme=farray_fetch($ResAssignedScheme))
        {
            extract($GetAssignedScheme);
            $PipeSubVal = $SchAsnEsId."_".$SchAsnEndEsId;
            $ArrPipe[] = $PipeSubVal;
            $ArrSetAssigned[] = "ArrFLSub_".$PipeSubVal;
            $ArrAssidnedAchmId[] = $AsnSchm;
            $ArrAsnSchAuto[] = $SchAsnId;
            $ArrQp[] = $SchAsnQp;
            $ArrSp[] = $SchAsnSp;
        }
    
        $CondiIsAns = " and CfIsAns = 1";
        $SqlExamSubIsAns="select EsId, EsPSubId from ExamSub where EsEmId='$EmId' and EntryStat='1' $CondiIsAns";
        $ResExamSubIsAns=fexecute($SqlExamSubIsAns);
        
        $SubInc = 0;
        while($GetExamSubIsAns=farray_fetch($ResExamSubIsAns))
        {
            extract($GetExamSubIsAns);
            $SingleChildEsId=GetChildEsId($EsId);
            foreach($ArrOfThEsId as $SingleThEsId)
            {
                if(strpos($SingleChildEsId,"|".$SingleThEsId."|")!==false)
                {
                    $SingleChildEsNm=GetMasterName('ExamSub',$EsPSubId)."|".implode("|",GetHeaderName($SingleChildEsId,'','1'));
                    
                    $GetFirstSubVal = current( array_filter( explode('|',$SingleChildEsId) ) );
                    $GetLastSubVal = end( array_filter( explode('|',$SingleChildEsId) ) );
                    $PipeSubVal = $GetFirstSubVal.'_'.$GetLastSubVal;
                    ?>
                    <tr>
                        <input type="hidden" name="ArrPCIds[]" id="<?php echo $PipeSubVal; ?>" value="<?php echo $PipeSubVal; ?>">
                        <td class="text-center text-middle"><?php echo ++$SubInc; ?></td>
                        <td class="text-middle"><?php echo $SingleChildEsNm; ?></td>
                        <td class="text-middle">
                            <input type="hidden" name="ArrFLSub[]" id="ArrFLSub_<?php echo $PipeSubVal; ?>" value="<?php echo $PipeSubVal; ?>">
                            <?php
                            select_schema('','0',$required,'200',"ArrFLSub_$PipeSubVal",$disabled,$font_size,'ajax_combo3("OAEAsgnSchmSave.php","#AssignScheme","#ShowSubjects","",".body_overlay","cts_subjects")','','sel_scheme[]');
                            ?>
                        </td>
                        <td class="text-center text-middle">
                            <span class="btn btn-info btn-xs btn-file QP_<?php echo $PipeSubVal; ?>">
                                <i class="fa fa-upload" aria-hidden="true"></i> &nbsp;
                                Question Paper<input type="file" name="uploadQp_<?php echo $PipeSubVal; ?>" onchange="return CheckFile('<?php echo $PipeSubVal; ?>','uploadQp');">
                            </span>
                            <span class="btn btn-info btn-xs btn-file SP_<?php echo $PipeSubVal; ?>">
                                <i class="fa fa-upload" aria-hidden="true"></i> &nbsp;
                                Solution Set<input type="file" name="uploadSp_<?php echo $PipeSubVal; ?>" onchange="CheckFile('<?php echo $PipeSubVal; ?>','uploadSp');">
                            </span>
                        </td>
                        <td class="text-center text-middle">
                            <button type="button" class="ModalDocumentViewer btn btn-success btn-xs ModalQp_<?php echo $PipeSubVal; ?> hide-btn" data-toggle="modal" data-target="#ModalView" data-prod-id="Question Paper" data-id="" title="Question Paper">Question Paper</button>
                            <button type="button" class="ModalDocumentViewer btn btn-success btn-xs ModalSp_<?php echo $PipeSubVal; ?> hide-btn" data-toggle="modal" data-target="#ModalView" data-prod-id="Solution Set" data-id="" title="Solution Set">Solution Set</button>
                        </td>
                        <td class="text-center text-middle">
                            <a onclick='#' class="Del_<?php echo $PipeSubVal; ?>">
                                <i style="padding-top:4px;" class="fa fa-trash fa-lg" aria-hidden="true"></i>
                            </a>
                        </td>
                    </tr>
                    <?php
                }
            }
        }
        ?>
    </tbody>
</table>

<?php

$DocPath="../uploads/OAE_SCAN_COPY/";
foreach ($ArrSetAssigned as $IndexAsn => $AssignedSchmId)
{
    $SingSchm = $ArrAssidnedAchmId[$IndexAsn];
    $AutoId = $ArrAsnSchAuto[$IndexAsn];
    $SinglePCSubId = $ArrPipe[$IndexAsn]; // Pipe val
    $QpVal = $ArrQp[$IndexAsn];
    if (!empty($QpVal))
    { 
        $SingleQp = $DocPath.$QpVal; 
        ?>
        <script>
        $(".ModalQp_<?php echo $SinglePCSubId; ?>").removeClass("hide-btn");
        </script>
        <?php
    }
    $SpVal = $ArrSp[$IndexAsn];
    if (!empty($SpVal))
    { 
        $SingleSp = $DocPath.$SpVal;
        ?>
        <script>
        $(".ModalSp_<?php echo $SinglePCSubId; ?>").removeClass("hide-btn");
        </script>
        <?php
    }
    ?>
    <script>
        $(".<?php echo $AssignedSchmId; ?>").val("<?php echo $SingSchm; ?>");
        $(".ModalQp_<?php echo $SinglePCSubId; ?>").attr("data-id","<?php echo $SingleQp; ?>");
        $(".ModalSp_<?php echo $SinglePCSubId; ?>").attr("data-id","<?php echo $SingleSp; ?>");
        $(".Del_<?php echo $SinglePCSubId; ?>").attr("onclick",'ajax_combo3("QPaperSchmAssignSave.php","#QPaperSchmAssign","#SubjectList","",".body_overlay","DeleteAssignedQp","<?php echo $AutoId; ?>")');
    </script>
    <?php
}
?>