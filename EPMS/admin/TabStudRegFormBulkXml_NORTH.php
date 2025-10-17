    <table border="1" style="border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="text-align:center;">Student Id</th>
                    <th>Full Name ( As Per Certificate )</th>
                    <th>Father Name</th>
                    <th>Mother Name</th>
                    <th>Gender</th>
                    <th style="text-align:center;">Date of Birth</th>
                    <th style="text-align:center;">Reg. No. / PR No.</th>
                    <th style="text-align:center;">Mobile</th>
                    <th>Email</th>
                    <th>Nationality</th>
                    <th>Domicile</th>
                    <th>Correspondence Address</th>
                    <th>Country</th>
                    <th>State</th>
                    <th>District</th>
                    <th>Tehsil</th>
                    <th>Study Mode</th>
                    <th>Course Level</th>
                    <th>Faculty</th>
                    <th>Course</th>
                    <th>Exam</th>
                    <th>College</th>
                    <th>Subject</th>
                    <?php
                        $ArrToShowQualificationHead=array("Course Level","Course Name","Board / University","Type of Institute","Medium of Instruction","College / School Name","Year Of Passing","Obtained Marks","Total Marks","Percentage","Grade","CGPI");
                        for($i=1;$i<=2;$i++)
                        {
                            foreach($ArrToShowQualificationHead as $QualiHeadName)
                            {
                                echo ' <th>'.$QualiHeadName.'</th>';
                            }
                        }
                       
                    ?>
                </tr>
            </thead>
            <tbody>
                <?php

                $ArrForCountry=$ArrForcodes=$ArrForState=$ArrForDistricts=$ArrForTowns=$ArrForLevel=$ArrForFaculty=$ArrForExams=$ArrForCourse=$ArrForColleges=$ArrForExamSub=$ArrForUnivBoardMaster=$ArrLanguageMaster=array();
                $sqlTABLE_COUNTRYMASTER="select CountryId, CountryName from ". TABLE_COUNTRYMASTER ." where CountryStat='1'";
                $RessqlTABLE_COUNTRYMASTER=fexecute($sqlTABLE_COUNTRYMASTER);
                while($DataRessqlTABLE_COUNTRYMASTER=farray_fetch($RessqlTABLE_COUNTRYMASTER))
                {
                    extract($DataRessqlTABLE_COUNTRYMASTER);
                    $ArrForCountry[$CountryId]=$CountryName;
                }

                $Sqlcodes="SELECT CdType,CdDesc,CdId FROM `codes` WHERE `CdType` in('DO','DAdmTyp','GRD')";
                $ResSqlcodes=fexecute($Sqlcodes);
                while($DataResSqlcodes=farray_fetch($ResSqlcodes))
                {
                    extract($DataResSqlcodes);
                    $ArrForcodes[$CdType.'_'.$CdId]=$CdDesc;
                }

                
                $SqlCtState="select StateName,StateId from  CtState where StateStat='1' ";
                $ResSqlCtState=fexecute($SqlCtState);
                while($DataResSqlCtState=farray_fetch($ResSqlCtState))
                {
                    extract($DataResSqlCtState);
                    $ArrForState[$StateId]=$StateName;
                }

                $SqlDistricts="select DsName,CfDsId from  Districts where DsStat='1'";
                $ResSqlDistricts=fexecute($SqlDistricts);
                while($DataResSqlDistricts=farray_fetch($ResSqlDistricts))
                {
                    extract($DataResSqlDistricts);
                    $ArrForDistricts[$CfDsId]=$DsName;
                }
                
                $SqlTowns="select CfTnId,TnName from  Towns where TnStat='1'";
                $ResSqlTowns=fexecute($SqlTowns);
                while($DataResSqlTowns=farray_fetch($ResSqlTowns))
                {
                    extract($DataResSqlTowns);
                    $ArrForTowns[$CfTnId]=$TnName;
                }
                
                $SqlCtCourseLevel="SELECT `LevelId`,`LevelName` FROM `CtCourseLevel`";
                $ResSqlCtCourseLevel=fexecute($SqlCtCourseLevel);
                while($DataResSqlCtCourseLevel=farray_fetch($ResSqlCtCourseLevel))
                {
                    extract($DataResSqlCtCourseLevel);
                    $ArrForLevel[$LevelId]=$LevelName;
                }
                $SqlFaculty="SELECT `CfFacId`,`FcDesc` FROM `Faculty` WHERE `EntryStat`='1'";
                $ResSqlFaculty=fexecute($SqlFaculty);
                while($DataResSqlFaculty=farray_fetch($ResSqlFaculty))
                {
                    extract($DataResSqlFaculty);
                    $ArrForFaculty[$CfFacId]=$FcDesc;
                }
                $SqlCourses="SELECT `CfCoId`,`CoName` FROM `Courses` WHERE `CoStat`='1'";
                $ResSqlCourses=fexecute($SqlCourses);
                while($DataResSqlCourses=farray_fetch($ResSqlCourses))
                {
                    extract($DataResSqlCourses);
                    $ArrForCourse[$CfCoId]=$CoName;
                } 
                
                $SqlExams="SELECT `EmId`,`EmName` FROM `Exams` WHERE `EntryStat`='1'";
                $ResSqlExams=fexecute($SqlExams);
                while($DataResSqlExams=farray_fetch($ResSqlExams))
                {
                    extract($DataResSqlExams);
                    $ArrForExams[$EmId]=$EmName;
                }
                
                $SqlColleges="SELECT `CgId`,`CgName` FROM `Colleges` WHERE `EntryStat`='1'";
                $ResSqlColleges=fexecute($SqlColleges);
                while($DataResSqlColleges=farray_fetch($ResSqlColleges))
                {
                    extract($DataResSqlColleges);
                    $ArrForColleges[$CgId]=$CgName;
                }
                
                $SqlExamSub="SELECT `EsId`,`EsName` FROM `ExamSub` WHERE `EntryStat`='1'";
                $ResSqlExamSub=fexecute($SqlExamSub);
                while($DataResSqlExamSub=farray_fetch($ResSqlExamSub))
                {
                    extract($DataResSqlExamSub);
                    $ArrForExamSub[$EsId]=$EsName;
                }

                $SqlUnivBoardMaster="select UnivBoardName,UnivBoardId from UnivBoardMaster where UnivBoardStat='1'";
                $ResSqlUnivBoardMaster=fexecute($SqlUnivBoardMaster);
                while($DataResSqlUnivBoardMaster=farray_fetch($ResSqlUnivBoardMaster))
                {
                    extract($DataResSqlUnivBoardMaster);
                    $ArrForUnivBoardMaster[$UnivBoardId]=$UnivBoardName;
                }

                $SqlClgType="select CTypeId, CoType from CtCoType where EntryStat='E' and CoTypeStat='1' order by CoSeq";
                $ResClgType=fexecute($SqlClgType);
                while($GetClgType=farray_fetch($ResClgType))
                {
                    extract($GetClgType);
                    $ArrClgTyp[$CTypeId] = $CoType;
                }
                
                $SqlLanguageMaster="select LangId, LangName from LanguageMaster where LangStat='1'";
                $ResSqlLanguageMaster=fexecute($SqlLanguageMaster);
                while($DataResSqlLanguageMaster=farray_fetch($ResSqlLanguageMaster))
                {
                    extract($DataResSqlLanguageMaster);
                    $ArrLanguageMaster[$LangId] = $LangName;
                }
                $WrkFlwPId='6';
                foreach($ArrAllStud as $Index => $StuId)
                {
                  
                    $sqlStuPersonal="select * from TabStuPersonal where StuId='$StuId' and StuStat='1' and EntryStat > $WrkFlwPId ";
                    $RessqlStuPersonal=fexecute($sqlStuPersonal);
                
                    while($GetData=farray_fetch($RessqlStuPersonal))
                    {
                        extract($GetData);
                        if($StuGender=="M"){ $StuGenderVal="Male"; }
                        elseif($StuGender=="F"){ $StuGenderVal="Female"; }
                        $date=date("d-m-Y", strtotime($StuBirthDate));

                        $SqlTabStuAddress="select StuNationality,StuDomicile,StuAddrC,StuCountryC,StuStateC,StuDistrictC,StuTehsilC,StuMobNo,StuEmailId from TabStuAddress where StuUniqId='$StuUniqId' and StuId='$StuId' limit 1";
                        $ResSqlTabStuAddress=fexecute($SqlTabStuAddress);
                        $RowSqlTabStuAddress=farray_fetch($ResSqlTabStuAddress);
                        extract($RowSqlTabStuAddress);

                        $sqlAcademic="select StuAdmType,StuAcadCoLvl,StuAcadFacId,StuAcadCoId,StuAcadEmId,StuAcadCgId,StuAcadEsId from TabStuAcademic where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$StuId'  limit 1";
                        $ResAcademic=fexecute($sqlAcademic);
                        $GetAcademic=farray_fetch($ResAcademic);
                        extract($GetAcademic);
                        unset($ArrStuAcadEsId);
                        $ArrStuAcadEsId=array_filter(explode('|',$StuAcadEsId));

                        
                       
                        ?>
                        <tr>
                            <td style="text-align:center;"><?echo ++$Count;?></td>
                            <td><?echo $StuFullNameEng;?></td>
                            <td><?echo $StuMidNameEng;?></td>
                            <td><?echo $StuMothNameEng;?></td>
                            <td><?echo $StuGenderVal;?></td>
                            <td style="text-align:center;"><?echo $date;?></td>
                            <td style="text-align:center;mso-number-format:'@';" ><?echo $StuRgNo;?></td>
                            <td style="text-align:center;"><?echo $StuMobNo;?></td>
                            <td><?echo $StuEmailId;?></td>
                            <td><?echo $ArrForCountry[$StuNationality];?></td>
                            <td><?echo $ArrForcodes['DO_'.$StuDomicile];?></td>
                        
                            <td><?echo $StuAddrC;?></td>
                            <td><?echo $ArrForCountry[$StuCountryC];?></td>
                            <td><?echo $ArrForState[$StuStateC];?></td>
                            <td><?echo $ArrForDistricts[$StuDistrictC];?></td>
                            <td><?echo $ArrForTowns[$StuTehsilC];?></td>
                            
                            <td><?echo $ArrForcodes['DAdmTyp_'.$StuAdmType];?></td>
                            <td><?echo $ArrForLevel[$StuAcadCoLvl];?></td>
                            <td><?echo $ArrForFaculty[$StuAcadFacId];?></td>
                            <td><?echo $ArrForCourse[$StuAcadCoId];?></td>
                            <td><?echo $ArrForExams[$StuAcadEmId];?></td>
                            <td><?echo $ArrForColleges[$StuAcadCgId];?></td>
                            <td>
                                <?unset($DisplaySub);
                                
                                 foreach($ArrStuAcadEsId as $EssId){
                                    $DisplaySub[]=$ArrForExamSub[$EssId];
                                }
                                echo implode(' , ',$DisplaySub);
                                ?>
                            </td>
                            <?
                            $sqlAcademic="select StuQualLvl,StuQualName,StuQualUni,StuQualClg,StuQualPassYr,StuQualMarksObt,StuQualMarksTot,StuQualPercent,StuQualGrade,StuQualCgpi,StuQualClgType,StuQualMediIns from TabStuQualification where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$StuId' order by StuQualLvl desc ";
                            $ResAcademic=fexecute($sqlAcademic);
                            while($GetAcademic=farray_fetch($ResAcademic))
                            { 
                                extract($GetAcademic);
                                if(is_numeric($StuQualName))
                                {
                                    if($StuWrkFlwMode=='2' OR $StuWrkFlwMode=='3')
                                    {
                                        $StuQualCoName=get_val("select ElgCoName from CoursesElg where ElgCoPId='$StuQualName' limit 1","ElgCoName");
                                    }
                                    else{
                                        $StuQualCoName=$ArrForCourse[$StuQualName];
                                    }
                                }
                                else
                                {
                                    $StuQualCoName=$StuQualName;
                                }
                                if(is_numeric($StuQualUni))
                                {
                                    $StuQualUniName=$ArrForUnivBoardMaster[$StuQualUni];
                                }
                                else
                                {
                                    $StuQualUniName=$StuQualUni;
                                }
                                if(is_numeric($StuQualClg))
                                {
                                    $StuQualClg=$ArrForColleges[$StuQualClg];;
                                }
                                else
                                {
                                    $StuQualClg=$StuQualClg;
                                }
                                echo '<td>'.$ArrForLevel[$StuQualLvl].'</td>';
                                echo '<td>'.$StuQualCoName.'</td>';
                                echo '<td>'.$StuQualUniName.'</td>';
                                echo '<td>'.$ArrClgTyp[$StuQualClgType].'</td>';
                                echo '<td>'.$ArrLanguageMaster[$StuQualMediIns].'</td>';
                                echo '<td>'.$StuQualClg.'</td>';
                                echo '<td style="text-align:center;">'.$StuQualPassYr.'</td>';
                                echo '<td style="text-align:center;">'.$StuQualMarksObt.'</td>';
                                echo '<td style="text-align:center;">'.$StuQualMarksTot.'</td>';
                                echo '<td style="text-align:center;">'.$StuQualPercent.'</td>';
                                echo '<td style="text-align:center;">'.$ArrForcodes['GRD_'.$StuQualGrade].'</td>';
                                echo '<td style="text-align:center;">'.$StuQualCgpi.'</td>';

                            }
                           
                            
                            ?>
                            
                           
                        </tr>
                        <?
                    }
                }
                ?>
            </tbody>
    </table>