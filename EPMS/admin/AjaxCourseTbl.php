<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align:center">No.</th>
            <th><? echo $CourseCaption; ?> Level</th>
            <th><? echo $CourseCaption; ?> Code</th>
            <th><? echo $CourseCaption; ?> Short Name</th>
            <th><? echo $CourseCaption; ?> Name</th>
            <th style="text-align:center">Exam Department</th>
            <th style="text-align:center">Academic Department</th>
            <th style="text-align:center">Eligibility Department</th>
            <th><? echo $CourseCaption; ?> Duration</th>
            <th style="text-align:center">Action</th>
        </tr>
    </thead>
    <tbody>
    <?
        if($CfLevelId!=''){ $Condition=" and CfLevelId='$CfLevelId'"; }
        $SqlCourse="select CfCoId, CoCode, CoName, CoYears, CoPattern, CfLevelId, CfCoShName, is_branch,IsExamDept, IsAcadDept, IsElgDept from Courses where CfFcId='$sel_faculty' $Condition and Entrystat='1'"; 
        $ResCourse=fexecute($SqlCourse);
        $count=0;
        while($DataCourse=farray_fetch($ResCourse))
        {
            extract($DataCourse);
            $CourseLevel=get_val("select LevelDesc from CtCourseLevel where LevelId='$CfLevelId' limit 1","LevelDesc");
            if($CoPattern=='Y'){ $Dur="Years";}
            if($CoPattern=='S'){ $Dur="Semesters";}
            if($CoPattern=='M'){ $Dur="Months";}
            if($IsExamDept=='1'){$IsExamDept="Yes";}elseif($IsExamDept=='0'){$IsExamDept="No";}
            if($IsAcadDept=='1'){$IsAcadDept="Yes";}elseif($IsAcadDept=='0'){$IsAcadDept="No";}
            if($IsElgDept=='1'){$IsElgDept="Yes";}elseif($IsElgDept=='0'){$IsElgDept="No";}
    ?>
            <tr>
                <td style="text-align:center"><?echo ++$count;?></td>
                <td><?echo $CourseLevel;?></td>
                <td><?echo $CoCode;?></td>
                <td><?echo $CfCoShName;?></td>
                <td><?echo $CoName;?></td>
                <td style="text-align:center"><?echo $IsExamDept;?></td>
                <td style="text-align:center"><?echo $IsAcadDept;?></td>
                <td style="text-align:center"><?echo $IsElgDept;?></td>
                <td><?echo $CoYears." ".$Dur;?></td>
                <td style="text-align:center">
                    <a href="#" onclick='return ajax_combo3("AjaxSaveCourse.php","#course_info","#course_display","",".body_overlay","edit_course","<? echo $CfCoId; ?>");'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
                    <? echo " <b>|</b> ";?>
                    <a href="#" onclick='return ajax_combo3("AjaxSaveCourse.php","#course_info","#course_display","",".body_overlay","delete_course","<? echo $CfCoId; ?>");'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
                </td>
            </tr>
    <?
        }
        if($count==0)
        {
    ?>
            <tr>
                <td style="text-align:center;color:red" colspan="10">No Records Found...!</td>
            </tr>
    <?
        }
    ?>
    </tbody>
</table>
