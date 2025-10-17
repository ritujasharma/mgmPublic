<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');

include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',15,15,10,10,10,10);
$mpdf->SetDisplayMode('fullpage');

$header='';
//$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
		<td width="33.33%" align="left" style="font-size:12px !important; border:0px;"></td>
        <td width="33.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
		<td width="33.33%" align="right" style="font-size:12px !important; border:0px;"></td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);
$UnivDistrict=get_val("select DsName from Districts where CfDsId in (select UnivBoardDist from UnivBoardMaster where UnivBoardCurrent='1' and UnivBoardStat='1') and DsStat='1' limit 1","DsName");

$StuUniqId=base64_decode($_REQUEST['A']);
$StuId=base64_decode($_REQUEST['DD']);
$FacId=$_REQUEST['FacId'];
$sel_level=$_REQUEST['sel_level'];
$sel_course=$_REQUEST['sel_course'];
$sel_branch=$_REQUEST['sel_branch'];
$EmId=$_REQUEST['EmId'];
$sel_college=$_REQUEST['sel_college'];

if($StuUniqId!='')
{
    $Condition= " and a.StuUniqId='$StuUniqId' and a.StuId='$StuId'";
}

if(!empty($_SESSION['CgId']))
{
    $sel_college=$_SESSION['CgId'];
}

$SqlStudentList="select distinct(a.StuUniqId), a.StuEnrollNo, a.StuRgNo, a.StuId, a.StuFirstNameEng, a.StuFirstNameMar, a.StuMidNameEng, a.StuMidNameMar, a.StuLastNameEng, a.StuLastNameMar, a.StuMothNameEng, a.StuMothNameMar, a.StuFullNameEng, a.StuFullNameMar, a.StuGender, a.StuBirthPlace, a.StuMaritalStat, a.StuBloodGroup, a.StuMotherTongue, a.StuReligion,  a.StuBirthDate, a.EntryStat, a.RejectStat, a.StuWrkFlwMode, a.EntryTime, a.EntryBy, a.StuAdmDate from TabStuPersonal as a inner join TabStuAcademic as b on a.StuId=b.StuId and a.StuUniqId=b.StuUniqId and a.StuStat=b.StuStat and a.StuSnNo='$sel_session' and a.StuStat='1' and b.StuAcadFacId='$FacId' and b.StuAcadCoLvl='$sel_level' and b.StuAcadCoId='$sel_course' and b.StuAcadBrId='$sel_branch' and b.StuAcadEmId='$EmId' and b.StuAcadCgId='$sel_college' and a.StuStat='1' and b.StuStat='1' $Condition";
$ResStudentList=fexecute($SqlStudentList);
while($GetStudentList=farray_fetch($ResStudentList))
{
    extract($GetStudentList);
    if(PARAM_CONFIG_MODE=='SSUHS')
    {
        $StuFatherNameEng=$StuMidNameEng;
        $StuFullNameEng=$StuFullNameEng;
    }

    $PaymentData = "SELECT PaymentDate, PaymentTxnNo, PaymentAmnt, PaymentTotAmnt FROM PaymentResponse WHERE Module = 'AF' AND SnNo = '$sel_session' AND CoId= '$sel_course' AND CgId = '$sel_college' AND PaymentStat = 1 LIMIT 1";
    $PaymentDataRes=fexecute($PaymentData);
    $RowPaymentData=farray_fetch($PaymentDataRes);
    extract($RowPaymentData);

    $PRNNO=$StuRgNo;
    $img_photo="height:80px; width:80px;padding-right:15px;";
    $img_sign="height:40px; width:40px;padding-right:15px;";
    //for sign and photo///
    $sqlProfSign="select * from TabStuProfSign where StuUniqId='$StuUniqId' and StuId='$StuId' and StuStat='1' limit 1";
    $RessqlProfSign=fexecute($sqlProfSign);
    while($data=farray_fetch($RessqlProfSign))
    {
        extract($data);
    }

    $date=date("d-m-Y", strtotime($StuBirthDate));
    $StuProfFile=get_val("select StuProfFile from TabStuProfSign where StuUniqId='$StuUniqId' and StuId='$StuId' limit 1","StuProfFile");
    $StuSignFile=get_val("select StuSignFile from TabStuProfSign where StuUniqId='$StuUniqId' and StuId='$StuId' limit 1","StuSignFile");
    $StuGender=get_val("select CdDesc from  codes where CdCode='$StuGender' and CdType='SX' limit 1","CdDesc");
    $StuMaritalStat=get_val("select CdDesc from  codes where CdSeq='$StuMaritalStat' and CdType='RL' limit 1","CdDesc");
    $StuBloodGroup=get_val("select CdDesc from  codes where CdSeq='$StuBloodGroup' and CdType='BLD_GRP' limit 1","CdDesc");
    $StuMotherTongue=get_val("select LangName from  LanguageMaster where LangId='$StuMotherTongue' limit 1","LangName");
    $StuReligion=get_val("select ReligionName from  ReligionMaster where ReligionId='$StuReligion' limit 1","ReligionName");

    $sign="../uploads/".$StuUniqId."/".$StuSignFile;//die();
    if($StuProfFile!='')
    {
        $photo="../uploads/".$StuUniqId."/".$StuProfFile;//die();
    }
    else
    {
        $photo="../uploads/NoImgProf.jpg";//die();
    }
   
    //contact details//
    $sqlStuAddress="select `StuAddrId`, `StuUniqId`, `StuRgNo`, `StuMobNo`, `StuLandNo`, `StuEmailId`, `StuNationality`, `StuDomicile`, `StuRegion`, `StuAddrC`, `StuCountryC`, `StuStateC`, `StuDistrictC`, `StuTehsilC`, `StuCityC`, `StuPinC`, `StuSameAddr`, `StuAddrP`, `StuCountryP`, `StuStateP`, `StuDistrictP`, `StuTehsilP`, `StuCityP`, `StuPinP` from  TabStuAddress where StuUniqId='$StuUniqId' and StuId='$StuId' and StuStat='1' limit 1";
    $ResStuAddress=fexecute($sqlStuAddress);
    while($data=farray_fetch($ResStuAddress))
    {
        extract($data);
    }
    $StuCountryC=get_val("select CountryName from  CtCountryMaster where CountryId='$StuCountryC' limit 1","CountryName");
    $StuCountryP=get_val("select CountryName from  CtCountryMaster where CountryId='$StuCountryP' limit 1","CountryName");
    $StuNationality=get_val("select CountryName from  CtCountryMaster where CountryId='$StuNationality' limit 1","CountryName");
    $StuRegion=get_val("select CdDesc from  codes where CdSeq='$StuRegion'  and CdType='REGN' limit 1","CdDesc");
    $StuDomicile=get_val("select CdDesc from  codes where CdSeq='$StuDomicile'  and CdType='DO' limit 1","CdDesc");
    $StuDistrictC=get_val("select DsName from  Districts where CfDsId='$StuDistrictC' limit 1","DsName");
    $StuDistrictP=get_val("select DsName from  Districts where CfDsId='$StuDistrictP' limit 1","DsName");
    $StuTehsilC=get_val("select TnName from  Towns where CfTnId='$StuTehsilC' limit 1","TnName");
    $StuTehsilP=get_val("select TnName from  Towns where CfTnId='$StuTehsilP' limit 1","TnName");
    $StuStateC=get_val("select StateName from  CtState where StateId='$StuStateC' limit 1","StateName");
    $StuStateP=get_val("select StateName from  CtState where StateId='$StuStateP' limit 1","StateName");

    //for Reservation Details//
    $sqlReservation="select `StuResId`, `StuUniqId`, `StuRgNo`, `StuConstiCate`, `StuConstiSubCate`, `StuAdmCate`, `StuAdmQuota`, `StuCasteCert`, `StuCasteValCert`, `StuNonCrmCert`, `StuNonCrmValDt`, `StuMinority`, `StuPhyHand`, `StuOrphan`, `StuSocialRes`from TabStuReservation where StuUniqId='$StuUniqId' and StuId='$StuId' and StuStat='1' limit 1";
    $ResReservation=fexecute($sqlReservation);
    while($data=farray_fetch($ResReservation))
    {
        extract($data);
    }
    $StuConstiCate=get_val("select CatName from CtCatMaster where CatId='$StuConstiCate' limit 1","CatName");
    $StuAdmQuota=get_val("select QuotaDscName from CtAdmsnQuota where QuotaId='$StuAdmQuota' limit 1","QuotaDscName");
    $StuMinority=get_val("select MinorityName from  MinorityMaster where MinorityId='$StuMinority' limit 1","MinorityName");
    if ($StuSocialRes=='')
    {
        $ArrSocialRes[]='Not Applicable';
    }
    else
    {
        $StuSocial=array_filter(explode('|', $StuSocialRes));
        foreach ($StuSocial as $key => $value)
        {
            $ArrSocialRes[]=get_val("select SocialResvName from SocialResvMaster where SocialResvId='$value' limit 1","SocialResvName");
        }
    }

    //for addtional details
    $sqlExtraInfo="select  `StuExtraId`, `StuUniqId`, `StuRgNo`, `StuOrgDonate`, `StuVoteId`, `StuAadhaarNo`, `StuPanNo` FROM TabStuExtraInfo  where StuUniqId='$StuUniqId' and StuId='$StuId' and StuStat='1' limit 1 ";
    $ResExtraInfo=fexecute($sqlExtraInfo);
    while($data=farray_fetch($ResExtraInfo))
    {
        extract($data);
    }

    // for Acadamic details
    $sqlTabStuAcademic="select * FROM TabStuAcademic  where StuUniqId='$StuUniqId' and StuId='$StuId' and StuStat='1' limit 1 ";
    $ResTabStuAcademic=fexecute($sqlTabStuAcademic);
    while($dataTabStuAcademic=farray_fetch($ResTabStuAcademic))
    {
        extract($dataTabStuAcademic);
    }

    $AcademicYear=get_val("select SnNo, Concat(SnYear) as SnName from " . TABLE_SESSION . " where SnNo='$sel_session' ","SnName");
    $CollegeName=get_val("select CgName from Colleges where CgId='$StuAcadCgId' limit 1","CgName");
    $EmName=GetEmName($StuAcadEmId);
    $CoName=GetMasterName("Courses",$StuAcadCoId);
    $StudType=get_val("select CdDesc from codes where CdId='$StuAdmType' and CdType='DAdmTyp' limit 1","CdDesc");
    $GetSub="select EsName from ExamSub where EsEmId='$StuAcadEmId' and EsStrId='$StuAcadBrId' and EsParent='0' and EsThPr='S' and EntryStat='1'";
    $ResSub=fexecute($GetSub);
    unset($ArrEsName);
    while ($DataSub=farray_fetch($ResSub)) 
    {
        $ArrEsName[]=$DataSub['EsName'];
    }
    ?>
    <head>
        <style type="text/css">
            #StudEduDetailsTbl thead th {
                font-size:10px;
                padding:3px !important;
                padding-left:05px !important;
            }
            #StudEduDetailsTbl tbody td {
                font-size:10px;
                padding:2px !important;
                padding-left:05px !important;
            }
            table  th {
                text-align:left;
                padding-left:0.5%;
                font-size:10px;
                padding-top:2px;
                padding-bottom:2px;
            }
            table  td {
                text-align:left;
                padding-left:0.5%;
                font-size:10px;
                padding-top:2px;
                padding-bottom:2px;
            }
            table tr th {font-size: 10px;}
        </style>
    </head>

    <div class="col-md-12">
    <table border="1" width="100%" style="border-collapse: collapse;">
        <tbody>
            <tr>
                <td align="center"><img src="<? echo UNIVERSITY_LOGO ?>" height="08%" width="08%" /></td>
                <td align="center" colspan="3">
                    <h2><? echo UNIVERSITY_NAME_HALLTICKET ?></h2>
                    <br>
                    <h2>ENROLLMENT FORM</h2>
                </td>
                <td style="vertical-align:middle; text-align:right; height:80px; ">
                    <img src="<? echo $photo; ?>" style="<? echo $img_photo?>">
                </td>
            </tr>
        
        </tbody>
    </table>

    <table  width="100%" style=" border-collapse: collapse;" border="1">
	<!--personal details-->
		<tr>
			<td align="left" colspan="2"><b>Admission Date :</b>
                <?php echo $newDate = date("d-m-Y", strtotime($StuAdmDate));  
                ?>
            </td>
			
			<td align="left"><b>Academic Year :</b></td>
			<td align="left"><? echo $AcademicYear; ?></td>
            <td colspan="2" style="vertical-align:middle; text-align:right; height:40px;">
            <?if($StuSignFile!='')
            {
                ?><img src="<? echo $sign; ?>" style="<? echo $img_sign?>"><?
            }?>
			</td>
		</tr>
		<tr>
			<td colspan="" align="left"> <b>NAME OF COLLEGE </b></td>
			<td colspan="5" align="left" > <? echo $CollegeName; ?></td>
			
		</tr>
		<tr>
			<td colspan="" align="left" ><b>NAME OF EXAMINATION </b> </td>
			<td colspan="5" align="left" > <? echo $EmName." ( ".$CoName." )"; ?> </td>
		</tr>
		<tr>
			<td colspan="" align="left" ><b>PRN NO.</b> </td>
			<td colspan="" align="left" > <? echo $PRNNO; ?> </td>
			<td align="left" ><b>CONTROL NO. </b></td>
			<td colspan="3" align="left" >  <?  ?></td>
		</tr>
		<tr>
			<td align="left" ><b>NAME OF CANDIDATE </b> </td>
			<td align="left" colspan="5" ><? echo strtoupper($StuFullNameEng); ?></td>
		</tr>
        <?
        if(PARAM_CONFIG_MODE=='SSUHS')
        {
        ?>
        <tr>
			<td align="left" ><b>Father Name </b> </td>
			<td align="left" colspan="5" ><? echo strtoupper($StuFatherNameEng); ?></td>
		</tr>
        <? } ?>
		<tr>
			<td align="left" style="vertical-align:top;"><b>MOTHER NAME </b> <?  ?></td>
			<td align="left" style="vertical-align:top;" ><? echo strtoupper($StuMothNameEng); ?></td>
			<td align="left" style="vertical-align:top;" ><b>STUDENT TYPE </b> <?  ?></td>
			<td align="left" style="vertical-align:top;" ><? echo $StudType; ?></td>
			<td align="left" ><b>GENDER </b> <?  ?></td>
			<td align="left" ><? echo $StuGender; ?></td>
		</tr>
		
		<tr>
			<td align="left" ><b>CATEGORY(CASTE) </b> <?  ?></td>
			<td align="left" colspan="" ><? echo $StuConstiCate; ?></td>
			<td align="left" ><b>MEDIUM </b> <?  ?></td>
			<td align="left" colspan="" ><?  ?></td>
			<td align="left" ><b>PHYSICAL HANDICAP</b></td>
			<td align="left" colspan="" >
			<? 
				if($StuPhyHand=='-11')
				{
					echo $StuPhyHand='NA';
				}
				else
				{
					echo $StuPhyHand=get_val("select PhyHandName from  PhyHandMaster where PhyHandId='$StuPhyHand' limit 1","PhyHandName");
				} 
			?>
			</td>
		</tr>
		<tr>
			
		</tr>
		<tr>
			
		</tr>
		<tr>
			<td align="left" ><b>AADHAR NO</b></td>
			<td align="left" colspan="" ><? echo $StuAadhaarNo; ?></td>
			<td align="left" ><b>CORRESPONDANCE ADDRESS </b></td>
			<td align="left" colspan="3" >
				<? echo $StuAddrC; ?>
			</td>
		</tr>
		
		<tr>
			<td align="left" ><b>District </b></td>
			<td align="left" colspan="" ><? echo $StuDistrictC; ?></td>
			<td align="left" ><b>Tahsil</b> <?  ?></td>
			<td align="left" colspan="" ><? echo $StuTehsilC; ?></td>
			<td align="left" ><b>PIN CODE</b></td>
			<td align="left" colspan="" ><? echo $StuPinC; ?></td>
		</tr>
		<tr>
			<td align="left" ><b>Email </b></td>
			<td align="left" colspan="" ><? echo $StuEmailId; ?></td>
			<td align="left" ><b>DATE OF BIRTH</b> <?  ?></td>
			<td align="left" colspan="" ><? echo $date; ?></td>
			<td align="left" ><b>MOBILE</b></td>
			<td align="left" colspan="" ><? echo $StuMobNo; ?></td>
		</tr>
        </table>
        
        <table width="100%" style="font-size: 15px; border-collapse: collapse;" border="1">
			<tr>
				<td><b>SUBJECTS TO BE OFFERED</b></td>
			</tr>
			<tr>
				<td>
					<?
						$AllSub = count($ArrEsName);
						foreach ($ArrEsName as $Akey => $Evalue) 
						{
							if ($Akey >= $AllSub-1)
							{
								$comma = '';
							}
							else{
								$comma = ', &nbsp;';
							}
							echo $Evalue.$comma;
						}

					?>
				</td>
			</tr>
        </table>
        
        <!--Qualification Details-->
	<table width="100%" id="StudEduDetailsTbl" style="font-size: 15px; border-collapse: collapse;" border="1" >	
	<tr>
		<th colspan="10" align="left">DETAILS OF LAST QUALIFYING EXAMINATION</th>
	</tr>
    <thead>
        <tr>
            <th style="text-align:center;width:4%;">No.</th>
            <th style="text-align:left;width:10%;">Level</th>
            <th style="text-align:left;width:15%;">University</th>
            <th style="text-align:left;width:10%;">College / School</th>
            <th style="text-align:left;width:15%;">Course</th>
            <th style="text-align:center;width:10%;">Registration No.</th>
            <th style="text-align:center;width:8%;">Pass Year</th>
            <th style="text-align:center;width:10%;">Obtained Marks</th>
            <th style="text-align:center;width:10%;">Total Marks</th>
            <th style="text-align:center;width:8%;">Percentage</th>
        </tr>
    </thead>
    <tbody>
    <?
        $ArrStuQualificationFields=['StuQualId', 'StuQualLvl', 'StuQualStr', 'StuQualUni', 'StuQualName', 'StuQualPassYr', 'StuQualRgNo', 'StuQualSeatNo', 'StuQualMarksObt', 'StuQualMarksTot', 'StuQualPercent', 'StuQualClass','StuQualGrade','StuQualSubjName','StuQualPlace','StuQualDoc','StuQualClg','StuQualMarksJsonData'];
        $SqlTabStuQualification="SELECT `" . implode($ArrStuQualificationFields, "`, `") . "` FROM `TabStuQualification` WHERE `StuUniqId`='$StuUniqId' AND `StuStat`='1' AND `EntryStat`='E' and StuId='$StuId'";
        $ResTabStuQualification=fexecute($SqlTabStuQualification);
        $Count=0;
        while($RowTabStuQualification=farray_fetch($ResTabStuQualification))
        {
            extract($RowTabStuQualification);
            extract($RowTabStuQualification);
			$StuQualLvlName=get_val("select LevelName from CtCourseLevel where LevelId='$StuQualLvl' limit 1","LevelName");
			if(is_numeric($StuQualName))
            {
                if($StuWrkFlwMode=='2' OR $StuWrkFlwMode=='3')
                {
                    $StuQualCoName=get_val("select ElgCoName from CoursesElg where ElgCoPId='$StuQualName' limit 1","ElgCoName");
                }
                else{
                    $StuQualCoName=get_val("select CoName from Courses where CfCoId='$StuQualName' limit 1","CoName");
                }
            }
            else
            {
                $StuQualCoName=$StuQualName;
            }
            // $StuQualStrName=get_val("select FcDesc from Faculty where CfFacId='$StuQualStr' limit 1","FcDesc");
            if(is_numeric($StuQualUni))
            {
                $StuQualUniName=get_val("select UnivBoardName from UnivBoardMaster where UnivBoardId='$StuQualUni' limit 1","UnivBoardName");
            }
            else
            {
                $StuQualUniName=$StuQualUni;
            }
            if(is_numeric($StuQualClg))
            {
                $StuQualClg=get_val("select CgName from Colleges where CgId='$StuQualClg' limit 1","CgName");
            }
            else
            {
                $StuQualClg=$StuQualClg;
            }
            ?>
            <tr>
                <td style="text-align:center;"><? echo ++$Count; ?></td>
                <td><? echo $StuQualLvlName; ?></td>
                <td><? echo $StuQualUniName; ?></td>
                <td><? echo $StuQualClg; ?></td>
                <td><? echo $StuQualCoName; ?></td>
                <td style="text-align:center;"><? echo $StuQualRgNo; ?></td>
                <td style="text-align:center;"><? echo $StuQualPassYr; ?></td>
                <td style="text-align:center;"><? echo $StuQualMarksObt; ?></td>
                <td style="text-align:center;"><? echo $StuQualMarksTot; ?></td>
                <td style="text-align:center;"><? echo $StuQualPercent; ?></td>
            </tr>    
            <?
        }
    ?>
    </tbody>
    </table>
    
    <!--document details-->
	<table width="100%" id="StudEduDetailsTbl" style=" border-collapse: collapse;" border="1" >	
		<tr>
			<th colspan="2" align="left" style="">Documents Uploaded:</th>
		</tr>
    <thead>
        <tr>
            <th style="text-align:center;">No.</th>
            <th>Document Name</th>
        </tr>
    </thead>
    <tbody>
    <?
        $SqlUpDocId="select StuFileDocId from TabStuDocument where StuUniqId='$StuUniqId' and StuFileName!='' and StuDocRmkStat='0' and StuId='$StuId' and StuStat='1'";
        $SqlCtListDoc="SELECT DocName FROM `CtListDoc` WHERE DocId in($SqlUpDocId) and `DocIsDel`='0' ORDER BY `DocOrder`";
        $ResCtListDoc=fexecute($SqlCtListDoc);
        $Count=0;
        while($RowCtListDoc=farray_fetch($ResCtListDoc))
        {
            extract($RowCtListDoc);
            ?>
            <tr>
                <td style="text-align:center; vertical-align:middle;"><? echo ++$Count; ?></td>
                <td style="text-align:left;">
					<?echo $DocName;						
					?>
				</td>
            </tr> 
	       <? 
       }
    ?>
    </tbody>
    </table>
    <!--     <table width="100%" id="StudEduDetailsTbl" style="border-collapse: collapse;" border="1" >	
    		<tr>
    			<th colspan="6" align="left" >FEES DETAILS</th>
    		</tr>
        
            <tr>
                <th width="15%">Tution Fee</th>
                <td></td>
                <th width="15%">Integrated Fee</th>
                <td></td>
                <th width="15%">Other Fee</th>
                <td></td>
            </tr>
            <tr>
            	<th width="15%">Exam Fee</th>
            	<td></td>
            	<th width="15%">Convocation Fee</th>
            	<td></td>
            	<th colspan="2"></th>
            </tr>
        </table> -->
    <?php 
        if (PARAM_CONFIG_MODE == 'SSUHS'){ $TitleNum = 'TRANSACTION NO. AND DATE'; }
        else{ $TitleNum ='RECEIPT NO. AND DATE'; } 
    ?>
    <table width="100%" id="StudEduDetailsTbl" style="border-collapse: collapse;" border="1" >	
		<tr>
			<th colspan="3" align="left" >DECLARATION BY STUDENT</th>
		</tr>
    	<tr>
    		<td colspan="3">
    			<p>I hereby declare that. I have verified this printed form and made necessary corrections by hand.I have carefully read the rules and I undertake to abide by them. I will be responsible for any discrepancy, arising out of the form signed by me and I undertake that, in absence of any document the final eligibility will not be granted and admission will be stand cancel.</p>
    		</td>
    	</tr>
        <tr>
            <?php if (PARAM_CONFIG_MODE != 'SSUHS') { ?>
                <th width="15%">PLACE : <?echo $UnivDistrict;?></th>
            <?php } ?>
            <th width="30%">DATE : </th>
            <th width="15%" colspan="2">CANDIDATE SIGNATURE :</th>
        </tr>
    </table>
    <table width="100%" id="StudEduDetailsTbl" style="border-collapse: collapse;" border="1" >	
    	<tr>
			<th colspan="3" align="left" >FOR COLLEGE USE ONLY</th>
		</tr>
        <tr>
            <td width="15%"><b>ADMISSION DATE</b> <?php echo $StuAdmDate; ?></td>
            <td width="15%"><b><?php echo $TitleNum; ?></b><br> <?php echo $PaymentTxnNo.' ( '.$PaymentDate.' ) '; ?></td>
            <td width="15%">
                <b>FEES R/D: </b><?php echo $PaymentAmnt; ?>
                <?php if (PARAM_CONFIG_MODE == 'SSUHS') { ?>
                <br> 
                <b>LATE FEES: </b><?php echo $PaymentTotAmnt; ?><br>
                <?php } ?>
            </td>
        </tr>
        <?php if (PARAM_CONFIG_MODE == 'SSUHS') { ?>
        <tr>
            <td colspan="2"></td>
            <td>
                <b>TOTAL: </b> <?php echo $PaymentAmnt+$PaymentTotAmnt; ?>
            </td>
        </tr>
        <?php } ?>
        <tr>
			<th colspan="3" align="left" >DECLARATION BY PRINCIPLE HOD</th>
		</tr>
    	<tr>
    		<td colspan="3">
    			<p>This form is carefully scrutinized by college staff and by me. The information printed in the form is correct to the best of my knowledge. I also undertake the responsibility of fulfillment/rectification of the information.</p>
    		</td>
    	</tr>
    	<tr>
            <?php if (PARAM_CONFIG_MODE != 'SSUHS') { $palceName=$UnivDistrict; }else{ $palceName = 'Guwahati-3'; } ?>
    		<td colspan="2"><b>PLACE : <?php echo $palceName;?></b> </td>
    		<td><b>DATE :</b></td>
    	</tr>
    	<tr>
    		<td colspan="3" style="height: 50px;">
    			<b>SEAL & SIGNATURE OF PRINCIPAL/HOD</b>
    		</td>
    	</tr>
    </table>
    <table width="100%" id="StudEduDetailsTbl" style="border-collapse: collapse;" border="1" >	
    	<tr>
			<th colspan="20" align="left" >FOR UNIVERSITY USE ONLY (ELIGIBILITY SECTION)</th>
		</tr>
    	<tr>
    		<td colspan="6">
    			All Documents are verified. Student eligible / not eligible. PRN is generated / Not generated
    		</td>
    		<td colspan="14">ENROLLMENT NO./PRN : <?php echo $StuEnrollNo; ?> </td>
    	</tr>
    	<tr>
    		<td colspan="6" style="height: 30px;"></td>
    		<td colspan="14" style="height: 30px;"></td>
    	</tr>
    	<tr>
    		<td colspan="6" style="height: 30px;">
    			SIGNATURE OF OFFICER
    		</td>
    		<td colspan="14" style="height: 30px;">
    			Sign Of Asstt./Dy.Registar :
    		</td>
    	</tr>
    </table>
    </div>
    <pagebreak>
    <?php
}//end main while
?>

<?
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$blankpage = $mpdf->page + 1;
$mpdf->DeletePages($blankpage);
$mpdf->Output(); 
exit;
?>