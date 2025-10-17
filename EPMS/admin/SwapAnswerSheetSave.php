<?php
require_once("../shared/shared_files.php");
extract($_POST);

if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }

if($_REQUEST['spcl_value']=='Session')
{
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("SwapAnswerSheetSave.php","#SwapAnswerSheets","#TdFaculty","",".body_overlay","ExamName")','','1');
    exit();
}
elseif($_REQUEST['spcl_value']=='SearchAns')
{
    $ArrOfHtmlEle=['sel_session','ExmId','SwapSeatNo1','SwapSeatNo2'];
    $ArrOfHtmlCap=['Academic Year','Examination','Swap Seat No. 1','Swap Seat No. 2'];
    foreach($ArrOfHtmlEle as $Index1 => $SingleHtml)
    {
        if($$SingleHtml=='')
        {
            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter '.$ArrOfHtmlCap[$Index1].'...!', 'Red', 'close','','','',$SingleHtml);
            exit();
        }
    }

    if($SwapSeatNo1==$SwapSeatNo2)
    {
        new_alert('fa fa-check', 'WARNING', 'Seat No. 1 & Seat No. 2 Should Not Be Same...!', 'Red', 'close','','','',$SingleHtml);
        exit();
    }
    include("SwapAnswerSheetTbl.php");
}
elseif($_REQUEST['spcl_value']=='AnsSheet1')
{
    $SqlAnsDetails1="select EfId, AnsSrNo, AnsBNo, AnsUniqBarcode, AnsExmBarcode from AnsExmPrintMaster where AnsId='$AnsId1' limit 1";
    $ResAnsDetails1=fexecute($SqlAnsDetails1);
    while($GetAnsDetails1=farray_fetch($ResAnsDetails1))
    {
        extract($GetAnsDetails1);
        ?>
        <script>
            $("#BNo_<?php echo $EfId;?>").text("<?php echo $AnsBNo; ?>");
            $("#AnsSrNo_<?php echo $EfId;?>").text("<?php echo $AnsSrNo; ?>");
            $("#AnsUniqBarcode_<?php echo $EfId;?>").text("<?php echo $AnsUniqBarcode; ?>");
            $("#AnsExmBarcode_<?php echo $EfId;?>").text("<?php echo $AnsExmBarcode; ?>");
            $("#SwapAns1").val("<?php echo $AnsId1; ?>");
        </script>
        <?php
    }
}
elseif($_REQUEST['spcl_value']=='AnsSheet2')
{
    $SqlAnsDetails2="select EfId, AnsSrNo, AnsBNo, AnsUniqBarcode, AnsExmBarcode from AnsExmPrintMaster where AnsId='$AnsId2' limit 1";
    $ResAnsDetails2=fexecute($SqlAnsDetails2);
    while($GetAnsDetails2=farray_fetch($ResAnsDetails2))
    {
        extract($GetAnsDetails2);
        ?>
        <script>
            $("#BNo_<?php echo $EfId;?>").text("<?php echo $AnsBNo; ?>");
            $("#AnsSrNo_<?php echo $EfId;?>").text("<?php echo $AnsSrNo; ?>");
            $("#AnsUniqBarcode_<?php echo $EfId;?>").text("<?php echo $AnsUniqBarcode; ?>");
            $("#AnsExmBarcode_<?php echo $EfId;?>").text("<?php echo $AnsExmBarcode; ?>");
            $("#SwapAns2").val("<?php echo $AnsId2; ?>");
        </script>
        <?php
    }
}
elseif($_REQUEST['spcl_value']=='SwapAns')
{
    $ArrOfHtmlVal=['SwapSeatNo1','SwapSeatNo2','AnsId1','SwapAns1','AnsId2','SwapAns2'];
    $ArrOfHtmlCap=['Seat No. 1','Seat No. 2','Subject | Part | Head | Paper | Section | Subsection of Answersheet 1','Checkbox of Answersheet 1 Combination','Subject | Part | Head | Paper | Section | Subsection of Answersheet 2','Checkbox of Answersheet 2 Combination'];
    foreach($ArrOfHtmlVal as $IndexOfSwapPatch => $SingleHtmlEle)
    {
        if($$SingleHtmlEle=='')
        {
            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter '.$ArrOfHtmlCap[$IndexOfSwapPatch].'...!', 'Red', 'close','','','',$SingleHtmlEle);
            exit();
        }
    }

    //Answersheet 1 details to swap information
    $SqlAnswersheet1="select AnsSrNo as AnsSrNo1, AnsBNo as AnsBNo1, AnsUniqBarcode as AnsUniqBarcode1, AnsExmBarcode as AnsExmBarcode1, ExmId as ExmId1, EfId as EfId1, ChildEsId as ChildEsId1 from AnsExmPrintMaster where AnsId='$AnsId1' limit 1";
    $ResAnswersheet1=fexecute($SqlAnswersheet1);
    while($GetAnswersheet1=farray_fetch($ResAnswersheet1))
    {
        extract($GetAnswersheet1);
        $Data1=array(
            "AnsId1"=>$AnsId1,
            "AnsSrNo1"=>$AnsSrNo1,
            "AnsBNo1"=>$AnsBNo1,
            "AnsUniqBarcode1"=>$AnsUniqBarcode1,
            "AnsExmBarcode1"=>$AnsExmBarcode1,
            "EfId1"=>$EfId1,
            "ChildEsId1"=>$ChildEsId1,
            "ExmId1"=>$ExmId1);
        $ArrayOfData1[]=$Data1;
    }

    //Answersheet 2 details to swap information
    $SqlAnswersheet2="select AnsSrNo as AnsSrNo2, AnsBNo as AnsBNo2, AnsUniqBarcode as AnsUniqBarcode2, AnsExmBarcode as AnsExmBarcode2, ExmId as ExmId2, EfId as EfId2, ChildEsId as ChildEsId2 from AnsExmPrintMaster where AnsId='$AnsId2' limit 1";
    $ResAnswersheet2=fexecute($SqlAnswersheet2);
    while($GetAnswersheet2=farray_fetch($ResAnswersheet2))
    {
        extract($GetAnswersheet2);
        $Data2=array(
            "AnsId2"=>$AnsId2,
            "AnsSrNo2"=>$AnsSrNo2,
            "AnsBNo2"=>$AnsBNo2,
            "AnsUniqBarcode2"=>$AnsUniqBarcode2,
            "AnsExmBarcode2"=>$AnsExmBarcode2,
            "EfId2"=>$EfId2,
            "ChildEsId2"=>$ChildEsId2,
            "ExmId2"=>$ExmId2);
        $ArrayOfData2[]=$Data2;
    }

    //update answersheet 2 details at answersheet 1 record
    $SqlUpdateAns1="update AnsExmPrintMaster set AnsSrNo='$AnsSrNo2', AnsBNo='$AnsBNo2', AnsUniqBarcode='$AnsUniqBarcode2', AnsExmBarcode='$AnsExmBarcode2' where AnsId='$AnsId1'";
    $ResUpdateAns1=fexecute($SqlUpdateAns1);

    //update answersheet 1 details at answersheet 2 record
    $SqlUpdateAns2="update AnsExmPrintMaster set AnsSrNo='$AnsSrNo1', AnsBNo='$AnsBNo1', AnsUniqBarcode='$AnsUniqBarcode1', AnsExmBarcode='$AnsExmBarcode1' where AnsId='$AnsId2'";
    $ResUpdateAns2=fexecute($SqlUpdateAns2);

    $Answersheet1=json_encode(array("Answersheet1" => $ArrayOfData1), JSON_PRETTY_PRINT);
    $Answersheet2=json_encode(array("Answersheet2" => $ArrayOfData2), JSON_PRETTY_PRINT);

    //to keep the track of swapping
    $SqlInsertSwapDetails="INSERT INTO `AnsSwapTrack`(`AnsSwapId`, `AnsSheet1`, `AnsSheet2`, `AnsSwapBy`, `AnsSwapTime`) VALUES ('','$Answersheet1','$Answersheet2','$AnsSwapBy','$CurrentTime')";
    $ResInsertSwapDetails=fexecute($SqlInsertSwapDetails);

    ?>
    <script>
        $("#SwapTbl").hide();
        $("#SwapSeatNo1").val('');
        $("#SwapSeatNo2").val('');
    </script>
    <?php
    new_alert('fa fa-check', 'Success', 'Answersheet Details Swapped Successfully...!', 'Green', 'close','','','');
    exit();
}
?>