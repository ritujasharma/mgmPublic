<?
require_once("../shared/shared_files.php");
extract($_POST);

if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }

?><script>$("#ResponseDiv").hide();</script><?

if($_REQUEST['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course","sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("LateralBackDataUploadSave.php","#LateralBackDataUpload","#TdBranch","",".body_overlay","Course2")','','','','1');
}

if($_REQUEST['spcl_value']=='Course2')
{
    $ArrBlank=["sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("LateralBackDataUploadSave.php","#LateralBackDataUpload","#TdExam","",".body_overlay","Branch")','','1');
}

if($_REQUEST['spcl_value']=='Branch')
{
    select_exam("0","0","","form-control input-sm",$disabled,'','ajax_combo3("LateralBackDataUploadSave.php","#LateralBackDataUpload","#ResponseDiv","",".body_overlay","TdWrkFlw")','','','','1');
}

if($_REQUEST['spcl_value']=='UploadBackData')
{
    ?>
    <script>$("#ResponseDiv").show();</script>
    <?php
    if($sel_faculty=='' or $sel_course=='' or $sel_branch=='' or $EmId==''){
        new_alert('fa fa-warning', 'WARNING', 'Select all the fields...!', 'Red', 'close','','','');
        exit();
    }

    $SqlExams="select EmId as ExamsEmId, EmSrNo as ExamsEmSrNo from Exams where CfCoId=$sel_course and CfBrId=$sel_branch and EntryStat=1";
    $ResExams=fexecute($SqlExams);
    while($GetExams=farray_fetch($ResExams)){
        extract($GetExams);
        $ArrOfExamMaster[$ExamsEmSrNo]=$ExamsEmId;
        $ArrOfExamMasterSrNo[$ExamsEmId]=$ExamsEmSrNo;
    }

    $DataIndex=['RgNo'=>'0','RollNo'=>'1','ObtMarks'=>'2','TotMarks'=>'3','Percentage'=>'4','TotalCredits'=>'5','EGP'=>'6','SGPI'=>'7','GradePoint'=>'8'];

    $name = $_FILES['stud_data_csv']['name'];
    $ext = strtolower(end(explode('.', $_FILES['stud_data_csv']['name'])));
    $type = $_FILES['stud_data_csv']['type'];
    $tmpName = $_FILES['stud_data_csv']['tmp_name'];
    $check_csv = ChkFileExt($tmpName,$ArrAllowedFile=array('text/plain','text/x-c'));
	if($check_csv != '1'){
		new_alert('fa fa-warning', 'WARNING', 'Invalid File, Only csv File is Allowed...!', 'Red', 'close','','','','');
		exit();
	}
    if($ext==='csv')
    {
        $row=1;
        $file_data = fopen($tmpName, 'r');

        //code to check if PR No. is blank or not
        while($column = fgetcsv($file_data))  
        {   
            if($column[$DataIndex['RgNo']]==''){
                echo "<font color='red'>Error : Wrong PR No. at line no. ".$row."</font>";
                die();
            }

            $ArrRgNo[]=$column[$DataIndex['RgNo']];
            $ArrSGPI[]=$column[$DataIndex['SGPI']];
            $row++;
        }

        //code to check if duplicate PR No. found
        if(sizeof($RgNo)!=sizeof(array_unique($RgNo))){
            echo "<font color='red'>Error : Duplicate PR No. found. Kindly upload correct data.</font>";
            die();
        }

        //code to get all data icr info in bulk to reduce load
        $SqlIcrCheck="select FormNo as IcrFormNo, CgCode as IcrCgCode, CgId as IcrCgId, EmId as IcrEmId, RgNo as IcrRgNo from icrregnforms where RgNo IN ( '" . implode($ArrRgNo, "', '") . "' ) and CfCoId='$sel_course'";
        $ResIcrCheck=fexecute($SqlIcrCheck);
        while($GetIcrCheck=farray_fetch($ResIcrCheck)){
            extract($GetIcrCheck);
            $ArrOfIcrData[$IcrRgNo]=array("IcrFormNo"=>$IcrFormNo,"IcrCgCode"=>$IcrCgCode,"IcrCgId"=>$IcrCgId,"IcrEmId"=>$IcrEmId,"IcrRgNo"=>$IcrRgNo);
        }

        //code to check whether examforms of mentioned candidate is already available in the database 
        $SqlExamForms="select EfId, SnNo, ExmId, EfEmId, EfEmSrNo, EfRgId from ExamForms where EfStrId=$sel_branch and EfStatus='E' and EntryFlag='E' and EfEmId IN ( '" . implode($ArrOfExamMaster, "', '") . "' ) and EfRgId IN ( '" . implode($ArrRgNo, "', '") . "' )";
        $ResExamForms=fexecute($SqlExamForms);
        while($GetExamForms=farray_fetch($ResExamForms)){
            extract($GetExamForms);
            $ArrOfExamForms[$EfId]=array("EfId"=>$EfId,"EfRgId"=>$EfRgId,"SnNo"=>$SnNo,"ExmId"=>$ExmId,"EfEmId"=>$EfEmId,"EfEmSrNo"=>$EfEmSrNo);
        }

        //if any PR No. is invalid
        if(sizeof($ArrOfIcrData)!=sizeof($ArrRgNo)){
            foreach($ArrRgNo as $SingleRgNo){
                if(!$ArrOfIcrData[$SingleRgNo]){
                    $NotFoundPrn[]=$SingleRgNo;
                }
            }
            
            echo "<font color='red'>Error : PR No. <b>".implode($NotFoundPrn,",")."</b> not found in database. Kindly upload correct data.</font>";
            die();
        }
        
        $row=1;
        $file_data = fopen($tmpName, 'r');
        while($column = fgetcsv($file_data))  
        {   
            $RgNo=$column[$DataIndex['RgNo']];
            $EfRollNo=$column[$DataIndex['RollNo']];
            $EfObtMarks=$column[$DataIndex['ObtMarks']];
            $EfMaxMark=$column[$DataIndex['TotMarks']];
            $EfPC=$column[$DataIndex['Percentage']];
            $EfCredits=$column[$DataIndex['TotalCredits']];
            $EfGP_CR=$column[$DataIndex['EGP']];
            $EfSGPI=$column[$DataIndex['SGPI']];
            $EfGrdPts=$column[$DataIndex['GradePoint']];
            $EfStrId=$sel_branch;
            $EfEmSrNo=$ArrOfExamMasterSrNo[$EmId];

            if($RgNo=='' or $RgNo==0){
                $ArrOfMessages[$row]=array("RgNo"=>$RgNo,"Status"=>"Fail","Message"=>"Invalid PR No.","Color"=>"red","Data"=>json_encode($column));
            }
            elseif($EfObtMarks>$EfMaxMark){
                $ArrOfMessages[$row]=array("RgNo"=>$RgNo,"Status"=>"Fail","Message"=>"Obtained marks should be less than total marks.","Color"=>"red","Data"=>json_encode($column));
            }
            elseif($EfSGPI>10 or $EfSGPI=='' or $EfSGPI<0){
                $ArrOfMessages[$row]=array("RgNo"=>$RgNo,"Status"=>"Fail","Message"=>"Invalid SGPI.","Color"=>"red","Data"=>json_encode($column));
            }
            else{
                if($EfPC==0 or $EfPC==''){
                    $EfPC=round(($EfObtMarks*100)/$EfMaxMark);
                }

                //code to check if data for combination is already available and it is generated by software
                $ExecuteQuery=true;
                foreach($ArrOfExamForms as $ExamFormsEfId => $ExamFormsData){
                    if($ExamFormsData['EfRgId']==$RgNo and $ExamFormsData['SnNo']!=-11 and $ExamFormsData['ExmId']!=-11 and $ExamFormsData['EfEmId']==$EmId){
                        $ArrOfMessages[$row]=array("RgNo"=>$RgNo,"Status"=>"Fail","Message"=>"Invalid entry, data for this combination is already available.","Color"=>"red","Data"=>json_encode($column));
                        $ExecuteQuery=false;
                    }
                }

                if($ExecuteQuery==true){
                    foreach($ArrOfExamForms as $ExamFormsEfId => $ExamFormsData){
                        if($ExamFormsData['EfRgId']==$RgNo and $ExamFormsData['SnNo']==-11 and $ExamFormsData['ExmId']==-11 and $ExamFormsData['EfEmId']==$EmId){
                            $ArrOfMessages[$row]=array("RgNo"=>$RgNo,"Status"=>"Success","Message"=>"Data already found, hence updated information.","Color"=>"green","Data"=>json_encode($column));
                            $ExecuteQuery=false;

                            $SqlUpdExamForms="update ExamForms set EfRollNo='$EfRollNo',EfObtMarks='$EfObtMarks',EfMaxMark='$EfMaxMark',EfPC='$EfPC',EfCredits='$EfCredits',EfGP_CR='$EfGP_CR',EfSGPI='$EfSGPI',EfGrdPts='$EfGrdPts' where EfId=$ExamFormsEfId limit 1";
                            $ResUpdExamForms=fexecute($SqlUpdExamForms);
                        }
                    }
                }
                

                if($ExecuteQuery==true){
                    $CurrentRgNoData=$ArrOfIcrData[$RgNo];
                    $EfCgCode=$CurrentRgNoData['IcrCgCode'];
                    $EfCgId=$CurrentRgNoData['IcrCgId'];
                    $EfEmId=$EmId;
                    $EfRgId=$CurrentRgNoData['IcrRgNo'];
                    $EfFormNo=$CurrentRgNoData['IcrFormNo'];

                    $SqlInsertExamForm="INSERT INTO `ExamForms`(`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `ExamValue`, `EfShId`, `EfStrId`, `EfEmId`, `EfStrIdNew`, `EfEmIdNew`, `EfEmSrNo`, `EfCgCode`, `EfCgId`, `EfRgId`, `EfFormNo`, `AfId`, `EfRollNo`, `EfCate`, `EfMaxMark`, `EfObtMarks`, `EfGraceMarks`, `EfPC`, `EfMaxMark2`, `EfObtMarks2`, `EfPC2`, `EfResult`, `EfStatus`, `EfHallTkt`, `EfAprEsId`, `EfPasEsId`, `EfPrevPasEsId`, `EfFailEsCount`, `EfPayStat`, `EfPrefCent`, `EfEcId`, `EfThfFlag`, `EfThfMarks`, `EfSdpFlag`, `EfSdpSub`, `EfSpFlag`, `EfCent`, `EfIncMarks`, `EfIncCode`, `EfExcp`, `EfAction`, `EfDecl`, `EfIncUsed`, `EfRuleRem`, `EfAObtMarks`, `EfAMaxMarks`, `EfAResult`, `EfDivGrace`, `EfDivPC`, `EfDiv`, `EfPress`, `EfRemark`, `EfGrdPts`, `EfLimit`, `EfNextSr`, `EfDivShort`, `EfSrNo`, `EfCertNo`, `EfStateNoStatus`, `EfStateNo`, `EfGP_CR`, `EfCredits`, `EfSGPI`, `EfSGPI2`, `EfCGPA`, `EfSubGrace`, `EfPassMarks`, `EfMaxGp`, `EfOvrGrace`, `EfTotal`, `EfSnNo`, `EfRemark2`, `EfSubOrd`, `EfIncCnt`, `EfResult2`, `EfSemeResult`, `EfResDeclDt`, `EfExmHeldDt`, `EfGraceReq`, `ExmProCnt`, `CFCentTh`, `CFCentPr`, `EfBatch`, `EfAnsStat`, `EntryFlag`, `EntryUser`, `EntryTime`, `ResProTime`, `ResProStat`) VALUES ('-11', '-11', '-11', '-11', '-11', '-11', '$EfStrId', '$EfEmId', '-11', '-11', '$EfEmSrNo', '$EfCgCode', '$EfCgId', '$EfRgId', '$EfFormNo', '-11', '$EfRollNo', 'L', '$EfMaxMark', '$EfObtMarks', '0', '$EfPC', '0', '0', '0', 'P', 'E', '0', '0', '0', '0', '0', 'E', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', 'P', '0', '0', '0', '0', '0', '$EfGrdPts', '0', '0', '0', '0', '0', '0', '0', '$EfGP_CR', '$EfCredits', '$EfSGPI', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', 'E', '-11', '$CurrentTime', '0', '1')";
                    $ResInsertExamForm=fexecute($SqlInsertExamForm);
                    $ArrOfMessages[$row]=array("RgNo"=>$RgNo,"Status"=>"Success","Message"=>"Data imported.","Color"=>"green","Data"=>json_encode($column));
                }
            }

            $row++;
        }
    }
    ?>
    <table class="table responsive">
        <thead>
            <tr>
                <th width="10%" style="text-align:center">Row No.</th>
                <th width="10%" style="text-align:center">PR No.</th>
                <th width="10%" style="text-align:center">Upload Status</th>
                <th width="20%" style="text-align:left">Message</th>
                <th width="40%" style="text-align:left">Data</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach($ArrOfMessages as $Index => $Data)
            {
            ?>
            <tr>
                <td style="text-align:center;"><? echo $Index; ?></td>
                <td style="text-align:center;"><? echo $Data['RgNo']; ?></td>
                <td style="text-align:center;"><? echo "<font color='".$Data['Color']."'>".$Data['Status']."</font>"; ?></td>
                <td style="text-align:left;"><? echo "<font color='".$Data['Color']."'>".$Data['Message']."</font>"; ?></td>
                <td style="text-align:left;"><? echo "<font color='".$Data['Color']."'>".$Data['Data']."</font>"; ?></td>
            </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
    <?php
}
?>