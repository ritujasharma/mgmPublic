<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align:center">Sr No.</th>
            <th style="text-align:center">PR No.</th>
            <th style="text-align:center">Academic Year</th>
            <th>Name Of Examination</th>
            <th><?php echo $CourseCaption; ?></th>
            <th>Banch</th>
            <th>Exam</th>
            <th style="text-align:center">Action</th>
			<!-- <th style="text-align:center">Print</th> -->
        </tr>
    </thead>
    <tbody>
        <?
            $MuCustomCond="";    
            if(SHOW_SUB_IN_TAB_FORM=='True')
            {
                $MuCustomCond=" and EmSrNo!='1'";
            }

            //to fetch all the exams to show the unique admission form only
            $SqlCoDetails="select CfCoId, CfBrId from Exams where EmId IN ( '" . implode($ArrOfStuAcadEmId, "', '") . "' )  and EntryStat='1'";
            $ResCoDetails=fexecute($SqlCoDetails);
            while($GetCoDetails=farray_fetch($ResCoDetails))
            {
                extract($GetCoDetails);
                $SqlEmId="select EmId from Exams where CfCoId='$CfCoId' and CfBrId='$CfBrId' and EntryStat='1' $MuCustomCond order by EmSrNo";
                $ResEmId=fexecute($SqlEmId);
                while($GetEmId=farray_fetch($ResEmId))
                {
                    extract($GetEmId);
                    $EmIdArray[]=$EmId;
                    $CoIdArray[]=$CfCoId;
                    $BrIdArray[]=$CfBrId;
                }
            }
            
            foreach($EmIdArray as $ArrayIndex => $SingleEmId)
            {
                $sql="select * from ". TABLE_STUWRKFLWELGMASTER ." where WrkFlwId='$EfWrkFlwId' and EmId='$SingleEmId' and RgNo IN ( '" . implode($ArrOfStuRgNo, "', '") . "' ) order by ElgId limit 1"; //and ElgStat='1' 
                $res=fexecute($sql);
                $count=0;
                while($data=farray_fetch($res))
                {
                    extract($data);
                    $SnName=GetSnName($SnNo);
                    $ExmName=GetExmName($ExmId);
                    $EmName=GetEmName($EmId);
                    $CoName=GetMasterName('Courses',$CoIdArray[$ArrayIndex]);
                    $BrName=GetMasterName('branch',$BrIdArray[$ArrayIndex]);

                    $AfId='';
                    $SqlAfId="select AfId, AdmTitleEsId from CtAdmsnForm where EmId='$EmId' and RgNo='$RgNo' limit 1";
                    $ResAfId=fexecute($SqlAfId);
                    $GetAfId=farray_fetch($ResAfId);
                    extract($GetAfId);

                    if (PARAM_CONFIG_MODE == 'BATU'){ $BtnVal = 'View Form'; }
                    else{ $BtnVal="View Admission Form"; }

                    $BtnVal1="View Title / Syllabus Details";
                    $BtnColor="green";
                    $BtnColor1="green";
					$AHref="AdmFormView.php?A=".base64_encode($ElgId)."";
                    $AHref1="AdmFormTitleList.php?A=".base64_encode($ElgId)."";
                    
                    if($AfId=="")
                    {
                        if (PARAM_CONFIG_MODE == 'BATU'){ $BtnVal = 'Fill Form ( Promoted )'; }
                        else{ $BtnVal="Fill Admission Form"; }
                        $BtnColor="red";
						$AHref="AdmFormView.php?A=".base64_encode($ElgId)."";
						if(SESSION_CALENDAR=="True")
						{
							$SnDtType=DataEntryStat($ExmId, $EmId, "1", $CurrentDate, $ExtraParam, "1", "Admission Form Filling Date Is Closed...!");
							if($SnDtType=='')
							{
								$BtnVal="Date Closed ( Promoted )";
								$BtnColor="red";
								$AHref="#";
							}
						}
                    }

                    $CheckTitle=get_val("select EsTitleId from ExamSubTitle where EsEmId='$EmId' and EsTitleStat='1' limit 1","EsTitleId");
                    if($AdmTitleEsId=='' and $CheckTitle!='')
                    {
						$BtnVal1="Fill Title / Syllabus Details";
                        $BtnColor1="red";
						$AHref1="AdmFormTitleList.php?A=".base64_encode($ElgId)."";
						if(SESSION_CALENDAR=="True")
						{
							$SnDtType=DataEntryStat($ExmId, $EmId, "1", $CurrentDate, $ExtraParam, "1", "Admission Form Filling Date Is Closed...!");
							if($SnDtType=='')
							{
								$BtnVal1="Date Closed";
								$BtnColor1="red";
								$AHref1="#";
							}
						}
                    }
                ?>
                    <tr>
                        <td style="text-align:center"><?echo ++$count;?></td>
                        <td style="text-align:center"><?echo $RgNo;?></td>
                        <td style="text-align:center"><?echo $SnName;?></td>
                        <td><?echo $ExmName;?></td>
                        <td><?echo $CoName;?></td>
                        <td><?echo $BrName;?></td>
                        <td><?echo $EmName;?></td>
                        <td style="text-align:center">
                        <?php 
                        if($ElgStat==1){?>
                            <a href="<? echo $AHref; ?>" style="color:<?echo $BtnColor;?>"><?echo $BtnVal;?></a> 
                            <?php
                            if(($BtnVal=='View Admission Form' OR $BtnVal == 'View Form') and $CheckTitle!='')
                            {
                                ?> 
                                | <a href="<? echo $AHref1; ?>" style="color:<?echo $BtnColor1;?>">
                                    <? echo $BtnVal1; ?>
                                </a>
                            
                            <?php 
                            }
                        }
                        elseif($ElgStat==0){
                            echo "<font color='red'>Not Promoted</font>";
                        }
                        ?>
                        </td>
						<!-- <td style="text-align:center">
                            <a <? if($AfId==""){?> disabled <?}else{?>href="AdmFormViewPdf.php?A=<?echo base64_encode($ElgId);?>"<?}?>  target="_BLANK"><i class="fa fa-print" aria-hidden="true" style="font-size: 18px;"></i></a>
						</td> -->
                    </tr>
					
                <?
                }
            }
        ?>
    </tbody>
</table>