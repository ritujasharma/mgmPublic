<?php
require_once("../shared/shared_files.php");
extract($_POST);
if(isset($_SESSION['CgId'])){ $sel_college=$CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }

if($_REQUEST['spcl_value']=='SearchPrn' and $SearchPrn!='')
{
    if($Mode=='Backend')
    {
        $SqlTabPers="select StuLoginId from TabStuPersonal where StuRgNo='$SearchPrn' limit 1";
        $ResTabPers=fexecute($SqlTabPers);
        $GetTabPers=farray_fetch($ResTabPers);
        extract($GetTabPers);

        $SqlLogPass="select uname, upass from CtLogin where login_id='$StuLoginId' limit 1";
        $ResLogPass=fexecute($SqlLogPass);
        $GetLogPass=farray_fetch($ResLogPass);
        extract($GetLogPass);
    }

    //icrregnforms entry --> admission to course
    $PrnFound="False";
    $SqlIcrForms="select * from icrregnforms where RgNo='$SearchPrn' limit 10";
    $ResIcrForms=fexecute($SqlIcrForms);
    while($GetIcrForms=farray_fetch_assoc($ResIcrForms))
    {
        $ArrOfPersonalInfo[]=$GetIcrForms;
        
        $BranchCode=$GetIcrForms['Branch'];
        $CfCoId=$GetIcrForms['CfCoId'];
        $EmId=$GetIcrForms['EmId'];

        if($Mode=='Backend' and $StuLoginId=='')
        {
            $uname=$GetIcrForms['EMail'];
            $SqlLogPass="select upass from CtLogin where uname='$uname' limit 1";
            $ResLogPass=fexecute($SqlLogPass);
            $GetLogPass=farray_fetch($ResLogPass);
            extract($GetLogPass);
        }

        $BranchId=get_val("select CfBrId from Exams where EmId='$EmId' limit 1","CfBrId");
        $ArrOfCoBr[$CfCoId]=array("CfCoId"=>$GetIcrForms['CfCoId'],"BranchId"=>$BranchId);
        $PrnFound="True";
    }

    if($PrnFound=="False"){
        echo "<font color='red'><h4>Enter valid PR No...!</h4></font>";
        die();
    }

    foreach($ArrOfCoBr as $SingleCoBr)
    {
        $CourseId=$SingleCoBr['CfCoId'];
        $BranchId=$SingleCoBr['BranchId'];

        $SqlCourseMaster="select CfCoId, CoName, CoCode from Courses where CfCoId=$CourseId and EntryStat=1 limit 1";
        $ResCourseMaster=fexecute($SqlCourseMaster);
        while($GetCourseMaster=farray_fetch($ResCourseMaster))
        {
            extract($GetCourseMaster);
            $ArrOfCourseMaster[$CfCoId]=$GetCourseMaster;

            $SqlBranchMaster="select CfBrId, branch_name, pattern_name from branch where CfBrId=$BranchId and CfCoId=$CourseId and EntryStat=1 limit 1";
            $ResBranchMaster=fexecute($SqlBranchMaster);
            while($GetBranchMaster=farray_fetch($ResBranchMaster))
            {
                extract($GetBranchMaster);
                $ArrOfBranchMaster[$CfBrId]=$GetBranchMaster;

                $SqlExamMaster="select EmId, EmSrNo, EmCode, EmName from Exams where CfBrId=$CfBrId and EntryStat=1";
                $ResExamMaster=fexecute($SqlExamMaster);
                while($GetExamMaster=farray_fetch($ResExamMaster))
                {
                    extract($GetExamMaster);
                    $ArrOfExamMaster[$EmId]=$GetExamMaster;

                    $ArrForUpgradation[]=array('CfCoId'=>$CourseId,'CoName'=>$CoName,'CfBrId'=>$CfBrId,'BrName'=>$branch_name,'EmId'=>$EmId,'EmSrNo'=>$EmSrNo,'EmName'=>$EmName);

                    $SqlSubjectMaster="select EsId, EsCode, EsName from ExamSub where EsEmId=$EmId and EsType='S' and EntryStat=1";
                    $ResSubjectMaster=fexecute($SqlSubjectMaster);
                    while($GetSubjectMaster=farray_fetch($ResSubjectMaster))
                    {
                        extract($GetSubjectMaster);
                        $ArrOfSubjectMaster[$EsId]=$GetSubjectMaster;
                    }
                }
            }
        }
    }
    //workflow eligibility entry
    $SqlElgMaster="select * from CtStuWrkFlwElgMaster where RgNo='$SearchPrn' and ElgStat=1 order by EmId, ElgId";
    $ResElgMaster=fexecute($SqlElgMaster);
    while($GetElgMaster=farray_fetch_assoc($ResElgMaster))
    {
        $ArrOfElgMaster[]=$GetElgMaster;
    }
//     echo "<pre>";
// print_r($ArrOfElgMaster);
    //admission forms entry --> admission to year or semester
    $SqlAdmForms="select * from CtAdmsnForm where RgNo='$SearchPrn'";
    $ResAdmForms=fexecute($SqlAdmForms);
    while($GetAdmForms=farray_fetch_assoc($ResAdmForms))
    {
        $AfId=$GetAdmForms['AfId'];
        $ArrOfAdmForms[$AfId]=$GetAdmForms;
    }

    //exam forms entry
    $SqlExmForms="select * from ExamForms where EfRgId='$SearchPrn'";
    $ResExmForms=fexecute($SqlExmForms);
    while($GetExmForms=farray_fetch_assoc($ResExmForms))
    {
        extract($GetExmForms);
        $ArrOfExmForms[$AfId."_".$ExmId."_".$EfEmId]=$GetExmForms;
    }
}
elseif($_REQUEST['spcl_value']=='SearchPrn' and $SearchPrn=='')
{
    echo "<font color='red'><h4>PR No. should not be blank...!</h4></font>";
    die();
}
elseif($_REQUEST['spcl_value']=='Migrate'){
    $EmIdToMigrate=$_REQUEST['del_id'];
    $SnNoExmIdToMigrate=explode("|",$_REQUEST['ExmId_'.$EmIdToMigrate]);
    if($_REQUEST['ExmId_'.$EmIdToMigrate]=='NA')
    {
        new_alert('fa fa-warning', 'WARNING', 'Please select valid examination...!', 'Red', 'close','','','');
        exit();
    }else{
        $WrkFlwSnNo=$SnNoExmIdToMigrate[0];
        $WrkFlwExmId=$SnNoExmIdToMigrate[1];
        $WrkFlwCgId=$SnNoExmIdToMigrate[2];
        if($WrkFlwCgId==''){
            $CgId=get_val("select CgId from icrregnforms where ","");
        }
    
        $CheckDup=get_val("select ElgId from CtStuWrkFlwElgMaster where WrkFlwId=2 and EmId=$EmIdToMigrate and ElgStat=1 and RgNo='$SearchPrn' limit 1","ElgId");
        if($CheckDup==''){
            date_default_timezone_set('Asia/Kolkata');
            $EntryTime=date('Y-m-d h:i:s');

            $SqlInsert="INSERT INTO `CtStuWrkFlwElgMaster`(`WrkFlwId`, `SnNo`, `ExmId`, `EmId`, `CgId`, `RgNo`, `ElgStat`, `FormStat`, `StudCate`, `EntryTime`) VALUES ('2', '$WrkFlwSnNo', '$WrkFlwExmId', '$EmIdToMigrate', '$WrkFlwCgId', '$SearchPrn', '1', '0', 'R', '$EntryTime')";
            $ResInsert=fexecute($SqlInsert);
            change_log($login_id,$SqlInsert,$SearchPrn,'ManualUpgrade');
        }
    
        ?><script>ajax_combo3("TrackPrnHistorySave.php","#TrackPrn","#response","",".body_overlay","SearchPrn");</script><?php
        if($ResInsert){
            new_alert('fa fa-check', 'Success', 'Higher exam upgradation done successfully...!', 'green', 'close','','','');
            exit();
        }else{
            new_alert('fa fa-warning', 'WARNING', 'Failed to upgrade or record already available...!', 'Red', 'close','','','');
            exit();
        }
    }
}
elseif($_REQUEST['spcl_value']=='ResetResProStat'){
    $EfId=$_REQUEST['del_id'];
    $SqlUpdateExamForm="update ExamForms set ResProStat=0 where EfId=$EfId limit 1";
    $ResUpdateExamForm=fexecute($SqlUpdateExamForm);
    ?><script>ajax_combo3("TrackPrnHistorySave.php","#TrackPrn","#response","",".body_overlay","SearchPrn");</script><?php
    if($ResUpdateExamForm){
        new_alert('fa fa-check', 'Success', 'Result Processing Flag Reset Done...!', 'green', 'close','','','');
        exit();
    }else{
        new_alert('fa fa-warning', 'WARNING', 'Failed To Reset Result Processing Flag...!', 'Red', 'close','','','');
        exit();
    }
}

foreach($ArrOfPersonalInfo as $SinglePersonalInfo){
    $StudCourseId=$SinglePersonalInfo['CfCoId'];
    $BranchId=$ArrOfCoBr[$StudCourseId]['BranchId'];
    $FormNo=$SinglePersonalInfo['FormNo'];

    if(PARAM_CONFIG_MODE=='SSUHS')
    {
        $SinglePersonalInfo['Name']=$SinglePersonalInfo['FullName'];
    }
    ?>
    <div id="ParentDiv1">
    <h4>Personal Information : </h4>
    <table width="100%" style="border: 1px solid black;border-collapse: collapse;margin-top:2px;">
        <tr>
            <td width="16.66%">First Name : <?php echo $SinglePersonalInfo['Name']; ?></td>
            <td width="16.66%">Middle Name : <?php echo $SinglePersonalInfo['Father']; ?></td>
            <td width="16.66%">Mother Name : <?php echo $SinglePersonalInfo['Mother']; ?></td>
            <td width="16.66%"><?php if(PARAM_CONFIG_MODE!='SSUHS'){ ?> Last Name : <?php echo $SinglePersonalInfo['CfLastName']; } ?></td>
            <td width="16.66%">Birth Date : <?php echo $SinglePersonalInfo['BirthDate']; ?></td>
            <td width="16.66%">Gender : <?php echo $SinglePersonalInfo['Sex']; ?></td>
        </tr>
    </table>

    <table width="100%" style="border: 1px solid black;border-collapse: collapse;margin-top:2px;">
        <tr>
            <td width="50%">Academic Year : <?php echo GetSnName($SinglePersonalInfo['BatchNo']); ?></td>
            <td width="50%">Faculty : <?php echo GetMasterName('Faculty',GetMasterId('Faculty',$StudCourseId)); ?></td>
        </tr>
    </table>

    <table width="100%" style="border: 1px solid black;border-collapse: collapse;margin-top:2px;">
        <tr>
            <td width="50%">Course : <?php echo $ArrOfCourseMaster[$StudCourseId]['CoName']; ?></td>
            <td width="50%">Branch : <?php echo $ArrOfBranchMaster[$BranchId]['branch_name']; echo " ( Pattern : ".$ArrOfBranchMaster[$BranchId]['pattern_name']." ) "; ?></td>
        </tr>
    </table>

    <table width="100%" style="border: 1px solid black;border-collapse: collapse;margin-top:2px;">
        <tr>
            <td width="75%">College : <?php echo GetMasterName('Colleges',$SinglePersonalInfo['CgId']); ?></td>
            <td width="25%" style="text-align:center;"><a id="ForMgm" target="_blank" href="stud_reg_form.php?A=<?php echo base64_encode($FormNo);?>==&mode=admin" style="color:blue;">Click Here To Update Personal Information</a></td>
        </tr>
    </table>

    <table width="100%" style="border: 1px solid black;border-collapse: collapse;margin-top:2px;">
        <tr>
            <td width="25%">Mobile No.: <?php echo $SinglePersonalInfo['Mobile']; ?></td>
            <td width="25%">Email Id: <?php echo $SinglePersonalInfo['EMail']; ?></td>
            <td width="25%">Username: <?php echo $uname; ?></td>
            <td width="25%">Password: <?php echo $upass; ?></td>
        </tr>
    </table>
    <br>
    <h4>Admission Forms : </h4>
    <?php
    foreach($ArrOfElgMaster as $SingleElgMaster)
    {
        if($SingleElgMaster['WrkFlwId']==2)
        {
            $AdmEsCount=0;
            $ArrOfEsId=array_filter(explode("|",$SingleElgMaster['Extra1']));
            $StudEmId=$SingleElgMaster['EmId'];
            $StudExmId=$SingleElgMaster['ExmId'];
            $StudAfId=$SingleElgMaster['AfId'];
            $EntryTime=$SingleElgMaster['EntryTime'];
            $ArrOfAdmForms[$StudAfId]['PassFailStat'];
            if($ArrOfAdmForms[$StudAfId]['PassFailStat']==1){ $PassFailStat="<font color='green'>Passed</font>"; }
            elseif($ArrOfAdmForms[$StudAfId]['PassFailStat']==0){ $PassFailStat="<font color='red'>Failed</font>"; }

            $FormType="<font color='red'>ATKT Admission</font>";
            if($StudExmId==$ArrOfAdmForms[$StudAfId]['ExmId'] or $ArrOfAdmForms[$StudAfId]['ExmId']==''){ $FormType="<font color='green'>Fresh Admission</font>"; }
            ?>
            <table width="100%" style="border: 1px solid black;border-collapse: collapse;margin-top:2px;">
                <tr>
                    <td width="20%">Academic Year : <?php echo GetSnName($SingleElgMaster['SnNo']); ?></td>
                    <td width="40%">Examination : <?php echo GetExmName($SingleElgMaster['ExmId']); ?></td>
                    <td width="20%">Admission Form Id : <?php echo $SingleElgMaster['AfId']; ?></td>
                    <td width="20%">Exam Name : <?php echo $ArrOfExamMaster[$StudEmId]['EmName']; ?></td>
                </tr>
            </table>
            <table width="100%" style="border: 1px solid black;border-collapse: collapse;margin-top:2px;">
                <tr>
                    <td width="20%">Form Status : <?php if($SingleElgMaster['FormStat']==1){ echo "<font color='green'>Form Filled</font>"; } else { echo "<font color='red'>Pending</font>"; } ?></td>
                    <td width="20%">Form Type : <?php echo $FormType; ?></td>
                    <td width="20%">Result : <?php echo $PassFailStat; ?></td>
                    <td width="20%">Admission Fees : Not Available</td>
                    <td width="20%">Generation Time : <?php echo $EntryTime; ?></td>
                </tr>
            </table>
            <table width="100%" style="border: 1px solid black;border-collapse: collapse;margin-top:2px;">
                <tr>
                    <td width="100%">Admitted Subjects : <?php foreach($ArrOfEsId as $SingleEsId){ echo "[".++$AdmEsCount."] ".$ArrOfSubjectMaster[$SingleEsId]['EsName']." "; } ?></td>
                    
                </tr>
            </table>
            <br>
            <?php
        }
    }
    // echo "TESTING FOR SUBJECT ISSUE";
    // print_r($ArrOfEsId);
    // echo "-----------";
    ?>
    <br>
    <h4>Exam Forms : </h4>
    <?php
    foreach($ArrOfElgMaster as $SingleElgMaster)
    {
        if($SingleElgMaster['WrkFlwId']==3)
        {
            $ElgEsCount=0;
            $AprEsCount=0;
            $PasEsCount=0;

            
            $EntryTimes=$SingleElgMaster['EntryTime'];
            $StudEmId=$SingleElgMaster['EmId'];
            $StudAfId=$SingleElgMaster['AfId'];
            $StudExmId=$SingleElgMaster['ExmId'];
            $StudSnNo=$SingleElgMaster['SnNo'];
            $ArrOfEsIdElg=array_filter(explode("|",$SingleElgMaster['Extra1']));
            $StudResult=$ArrOfExmForms[$StudAfId."_".$StudExmId."_".$StudEmId]['EfResult'];
			$StudEfId=$ArrOfExmForms[$StudAfId."_".$StudExmId."_".$StudEmId]['EfId'];
            if($StudResult=='P'){ $StudResult="<font color='green'>Passed</font>"; }
            elseif($StudResult=='F'){ $StudResult="<font color='red'>Failed</font>"; }
            else{ $StudResult="<font color='blue'>Pending</font>"; }

            $ArrOfEsIdAppear=array_filter(explode("|",$ArrOfExmForms[$StudAfId."_".$StudExmId."_".$StudEmId]['EfAprEsId']));
            $ArrOfEsIdPass=array_filter(explode("|",$ArrOfExmForms[$StudAfId."_".$StudExmId."_".$StudEmId]['EfPasEsId']));

            $StudEfObtMarks=$ArrOfExmForms[$StudAfId."_".$StudExmId."_".$StudEmId]['EfObtMarks'];
            $StudEfMaxMark=$ArrOfExmForms[$StudAfId."_".$StudExmId."_".$StudEmId]['EfMaxMark'];
            $StudEfPC=$ArrOfExmForms[$StudAfId."_".$StudExmId."_".$StudEmId]['EfPC'];
            $StudExamCenter=$ArrOfExmForms[$StudAfId."_".$StudExmId."_".$StudEmId]['EfCent'];
            $StudEfSGPI=$ArrOfExmForms[$StudAfId."_".$StudExmId."_".$StudEmId]['EfSGPI'];
            $StudEfSGPI2=$ArrOfExmForms[$StudAfId."_".$StudExmId."_".$StudEmId]['EfSGPI2'];
            $StudEfCGPA=$ArrOfExmForms[$StudAfId."_".$StudExmId."_".$StudEmId]['EfCGPA'];
            $StudEfGrdPts=$ArrOfExmForms[$StudAfId."_".$StudExmId."_".$StudEmId]['EfGrdPts'];
            $StudEfCate=$ArrOfExmForms[$StudAfId."_".$StudExmId."_".$StudEmId]['EfCate'];
            $StudEfPayStat=$ArrOfExmForms[$StudAfId."_".$StudExmId."_".$StudEmId]['EfPayStat'];
            $EntryTime=$ArrOfExmForms[$StudAfId."_".$StudExmId."_".$StudEmId]['EntryTime'];
            $ResProTime=$ArrOfExmForms[$StudAfId."_".$StudExmId."_".$StudEmId]['ResProTime'];
            $ResProStat=$ArrOfExmForms[$StudAfId."_".$StudExmId."_".$StudEmId]['ResProStat'];

            if($StudEfCate=='R'){ $StudEfCateCaption="Regular"; }
            elseif($StudEfCate=='X'){ $StudEfCateCaption="Repeater"; }

            if($SingleElgMaster['FormStat']==0){ $StudEfPayStatCaption="<font color='red'>Form Not Filled</font>"; $StudEfCateCaption="--";}
            elseif($StudEfPayStat=='N'){ $StudEfPayStatCaption="<font color='red'>Not Paid</font>"; }
            elseif($StudEfPayStat=='S'){ $StudEfPayStatCaption="<font color='blue'>Fees Paid</font>"; }
            elseif($StudEfPayStat=='E'){ $StudEfPayStatCaption="<font color='green'>Fees Paid & Approved</font>"; }
            ?>
            <table width="100%" style="border: 1px solid black;border-collapse: collapse;margin-top:2px;">
                <tr>
                    <td width="20%">Academic Year : <?php echo GetSnName($StudSnNo); ?></td>
                    <td width="30%">Examination : <?php echo GetExmName($StudExmId); ?></td>
                    <td width="20%">Exam Form Id : <?php echo $StudEfId; ?></td>
                    <td width="30%">Exam Name : <?php echo $ArrOfExamMaster[$StudEmId]['EmName']; ?></td>
                </tr>
            </table>
            <table width="100%" style="border: 1px solid black;border-collapse: collapse;margin-top:2px;">
                <tr>
                    <td width="20%">Roll No : <?php echo $ArrOfExmForms[$StudAfId."_".$StudExmId."_".$StudEmId]['EfRollNo']; ?></td>
                    <td width="15%">Marks : <?php echo $StudEfObtMarks." / ".$StudEfMaxMark." ( ".$StudEfPC."% ) "; ?></td>
                    <td width="15%">Result : <?php echo $StudResult; ?></td>
                    <td width="20%">Student Category : <?php echo $StudEfCateCaption; ?></td>
                    <td width="30%">Form Status : <?php echo $StudEfPayStatCaption; ?></td>
                </tr>
            </table>
            <table width="100%" style="border: 1px solid black;border-collapse: collapse;margin-top:2px;">
                <tr>
                    <td width="100%">Eligible Subjects : <?php foreach($ArrOfEsIdElg as $SingleEsId){ echo "[".++$ElgEsCount."] ".$ArrOfSubjectMaster[$SingleEsId]['EsName']." "; } ?></td>
                </tr>
            </table>
            <table width="100%" style="border: 1px solid black;border-collapse: collapse;margin-top:2px;">
                <tr>
                    <td width="100%">Appearing Subjects : <?php foreach($ArrOfEsIdAppear as $SingleEsId){ echo "[".++$AprEsCount."] ".$ArrOfSubjectMaster[$SingleEsId]['EsName']." "; } ?></td>
                </tr>
            </table>
            <table width="100%" style="border: 1px solid black;border-collapse: collapse;margin-top:2px;">
                <tr>
                    <td width="100%">Passed Subjects : <?php foreach($ArrOfEsIdPass as $SingleEsId){ echo "[".++$PasEsCount."] ".$ArrOfSubjectMaster[$SingleEsId]['EsName']." "; } ?></td>
                </tr>
            </table>
            <table width="100%" style="border: 1px solid black;border-collapse: collapse;margin-top:2px;">
                <tr>
                    <td width="100%">Exam Center : <?php echo GetMasterName('Colleges',$StudExamCenter); ?></td>
                </tr>
            </table>
            <table width="100%" style="border: 1px solid black;border-collapse: collapse;margin-top:2px;">
                <tr>
                    <td width="25%">Overall SGPI : <?php echo $StudEfSGPI; ?></td>
                    <td width="25%">Appear Subject SGPI : <?php echo $StudEfSGPI2; ?></td>
                    <td width="25%">CGPI : <?php echo $StudEfCGPA; ?></td>
                    <td width="25%">Grade Point : <?php echo $StudEfGrdPts; ?></td>
                </tr>
            </table>
			<table width="100%" style="border: 1px solid black;border-collapse: collapse;margin-top:2px;">
                <tr>
                    <td width="25%">Generation Time : <?php echo $EntryTimes; ?></td>
                    <td width="25%">Exam Form Filling Time : <?php echo $EntryTime; ?></td>
                    <td width="25%">Result Processing Time : <?php echo $ResProTime; ?></td>
                    <td width="25%">Result Processing Status : <?php if($ResProStat){echo "Processed";} else{ echo "Pending"; } if($ResProStat){ ?><a onclick='ajax_combo3("TrackPrnHistorySave.php","#TrackPrn","#Migrate","",".body_overlay","ResetResProStat","<?php echo $StudEfId; ?>")'>&nbsp;<input class="btn btn-danger btn-xs" type="button" id="BtnMigrate" name="BtnMigrate" value=" Reset Processing Status"/></a><?php } ?></td>
                </tr>
            </table>
            <br>
            <?php
        }
    }
    ?>
    <br>
    <h4>Admit Card / Hallticket : </h4>
    <?php
    foreach($ArrOfElgMaster as $SingleElgMaster)
    {
        if($SingleElgMaster['WrkFlwId']==5)
        {
            $HalEsCount=0;
            $EntryTime=$SingleElgMaster['EntryTime'];
            $StudEmId=$SingleElgMaster['EmId'];
            $StudAfId=$SingleElgMaster['AfId'];
            $StudExmId=$SingleElgMaster['ExmId'];
            $StudSnNo=$SingleElgMaster['SnNo'];
            $ArrOfEsIdElg=array_filter(explode("|",$SingleElgMaster['Extra1']));
            ?>
            <table width="100%" style="border: 1px solid black;border-collapse: collapse;margin-top:2px;">
                <tr>
                    <td width="15%">Academic Year : <?php echo GetSnName($StudSnNo); ?></td>
                    <td width="30%">Examination : <?php echo GetExmName($StudExmId); ?></td>
                    <td width="10%">Exam Form Id : <?php echo $ArrOfExmForms[$StudAfId."_".$StudExmId."_".$StudEmId]['EfId']; ?></td>
                    <td width="25%">Exam Name : <?php echo $ArrOfExamMaster[$StudEmId]['EmName']; ?></td>
                    <td width="20%">Generation Time : <?php echo $EntryTime; ?></td>
                </tr>
            </table>
            <table width="100%" style="border: 1px solid black;border-collapse: collapse;margin-top:2px;">
                <tr>
                    <td width="100%">Appearing Subjects : <?php foreach($ArrOfEsIdElg as $SingleEsId){ echo "[".++$HalEsCount."] ".$ArrOfSubjectMaster[$SingleEsId]['EsName']." "; } ?></td>
                </tr>
            </table>
            <br>
            <?php
        }
    }
    ?>
    <br>
    <h4>Manual Upgradation In Higher Examination : </h4>
    <table id="myTable" class="table table-hover" style="margin-top:10px;width:100%;">
        <thead>
            <tr>
                <th width="05%" style="text-align:center;">No.</th>
                <th width="25%">Course</th>
                <th width="20%">Branch</th>
                <th width="25%">Higher Exam</th>
                <th width="20%">Migrate Into Examination</th>
                <th width="05%" style="text-align:center;">Action</th>
            </tr>
        </thead>
        <tbody>
    <?php
    $SqlExamination="select ExmFullName, ExmId, SnNo as ExmSnNo from CtDefExam where ExmStat=1 and ExmPub=1";
    $ResExamination=fexecute($SqlExamination);
    while($GetExamination=farray_fetch($ResExamination)){
        extract($GetExamination);
        $ArrOfExamination[]=array('ExmFullName'=>$ExmFullName,'ExmId'=>$ExmId,'ExmSnNo'=>$ExmSnNo, 'ExmSnYear'=>GetSnName($ExmSnNo));
    }

    $CounterHigher=0;
    foreach($ArrOfCoBr as $SingleIcrRecord){
        $StudCfCoId=$SingleIcrRecord['CfCoId'];
        $StudCfBrId=$SingleIcrRecord['BranchId'];
        $SqlAdmForms="select max(EmSrNo) as HigherEmSrNo, CgId as HighCgId from CtAdmsnForm where RgNo='$SearchPrn' and CfCoId=$StudCfCoId and CfBrId=$StudCfBrId";
        $ResAdmForms=fexecute($SqlAdmForms);
        while($GetAdmForms=farray_fetch($ResAdmForms)){
            extract($GetAdmForms);
            foreach($ArrForUpgradation as $SingleRecordForUpgradation){
                if($SingleRecordForUpgradation['EmSrNo']>$HigherEmSrNo) // or PARAM_CONFIG_MODE=='MGM'
                {
                    $UpgradeEmSrNo=$SingleRecordForUpgradation['EmSrNo'];
                    $UpgradeCfCoId=$SingleRecordForUpgradation['CfCoId'];
                    $UpgradeCfBrId=$SingleRecordForUpgradation['CfBrId'];
                    $UpgradeCoName=$SingleRecordForUpgradation['CoName'];
                    $UpgradeBrName=$SingleRecordForUpgradation['BrName'];
                    $UpgradeEmName=$SingleRecordForUpgradation['EmName'];
                    $UpgradeEmId=$SingleRecordForUpgradation['EmId'];
                    if($HighCgId=='' or $HighCgId=='0'){
                        $HighCgId=$SinglePersonalInfo['CgId'];
                    }
                    ?>
                    <tr>
                        <td style="text-align:center;"><?php echo ++$CounterHigher; ?></td>
                        <td><?php echo $UpgradeCoName; ?></td>
                        <td><?php echo $UpgradeBrName; ?></td>
                        <td><?php echo $UpgradeEmName; ?></td>
                        <td>
                        <select name="ExmId_<?php echo $UpgradeEmId; ?>" id="ExmId_<?php echo $UpgradeEmId; ?>" style="width:400px;" onchange="">
                        <option value="NA">Select</option>
                        <?php foreach($ArrOfExamination as $SingleExamination){
                            $ShowExmFullName=$SingleExamination['ExmFullName'];
                            $ShowExmId=$SingleExamination['ExmId'];
                            $ShowExmSnNo=$SingleExamination['ExmSnNo'];
                            $ShowExmSnYear=$SingleExamination['ExmSnYear'];
                            ?>
                            <option value="<?php echo $ShowExmSnNo."|".$ShowExmId."|".$HighCgId; ?>"><?php echo $ShowExmSnYear." : ".$ShowExmFullName; ?></option>
                            <?php
                        }
                        ?>
                        </select>
                        </td>
                        <td style="text-align:center;"><a onclick='ajax_combo3("TrackPrnHistorySave.php","#TrackPrn","#Migrate","",".body_overlay","Migrate","<?php echo $UpgradeEmId; ?>")'><input class="btn btn-success btn-xs" type="button" id="BtnMigrate" name="BtnMigrate" value="Upgrade"/></a></td>
                    </tr>
                    <?php
                }
            }
        }
    }
    ?>
        </tbody>
    </table>
    <?php
}
?>
</div>
<?php
if(PARAM_CONFIG_MODE!='MGM'){
    ?>
    <script>$("#ForMgm").hide();</script>
    <?php
}
?>
