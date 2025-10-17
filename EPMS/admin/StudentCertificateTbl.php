<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align:center">Sr No.</th>
            <th style="text-align:center">PR No.</th>
            <th>Academic Year</th>
            <th>Name Of Examination</th>
            <th><?php echo $CourseCaption; ?></th>
            <th>Banch</th>
            <th>Exam</th>
            <th style="text-align: center;">Passing Certificate</th>
            <th style="text-align: center;">Degree Certificate</th>
        </tr>
    </thead>
    <tbody>
        <?
            $sql="select a.*, b.EfRollNo, b.EfFormNo, b.EfStrId from CertForms as a inner join ExamForms as b on a.RgNo=b.EfRgId and a.EmId=b.EfEmId and a.ExmId=b.ExmId where a.RgNo IN ( '" . implode($ArrOfStuRgNo, "', '") . "' ) and a.EntryStatus='1' and a.EntryFlag='E'";
            $res=fexecute($sql);
            $count=0;
            while($data=farray_fetch($res))
            {
                extract($data);
                $SnName=GetSnName($SnNo);
                $ExmName=GetExmName($ExmId);
                $EmName=GetEmName($EmId);

	        	if(PARAM_CONFIG_MODE=='MUHS'){ $NameColumns="FullName"; }
				elseif(PARAM_CONFIG_MODE=='MGM'){ $NameColumns="Name"; }
				else{ $NameColumns="concat(Name,' ',Father,' ',CfLastName)"; }
                $SqlIcrData="select CfCoId, Branch, uniq_id, ProfImg, Father, Mother, $NameColumns as StudentName from icrregnforms where RgNo='$RgNo'";
                $ResIcrData=fexecute($SqlIcrData);
                $GetIcrData=farray_fetch($ResIcrData);
                extract($GetIcrData);
                $CoName=GetMasterName('Courses',$CfCoId);
                $BrName=GetMasterName('branch',$EfStrId);
                $JsonDecode = json_decode($CertInfo);
	        	$CertiDate = json_encode($JsonDecode->PublishDate);
	        	$StudentName = $StudentName.'_'.$Father.'_'.$Mother;
	        	if ($ProfImg=='') 
				{
					$ProfImg=get_val("select StuProfFile from TabStuProfSign where StuUniqId='$uniq_id' and StuStat='1' and EntryStat='E' limit 1","StuProfFile");
					$ArrOfStuImg[$RgNo]="../uploads/".$uniq_id."/".$ProfImg;
					// $ArrOfStuSign[$RgNo]="../uploads/".$uniq_id."/".$SignImg;
				}
				
				if($ProfImg!='' and PARAM_CONFIG_MODE=='MGM')
	            {
	                $ArrOfStuImg[$RgNo]="../uploads/".$RgNo."/".$ProfImg;
				}
				if(!file_exists($ArrOfStuImg[$RgNo]))
				{
					$ProfilePath="../uploads/NoImgProf.jpg";
				}
				// if(!file_exists($ArrOfStuImg[$RgNo]))
				// {
				// 	$SignPath="../uploads/NoImgProf.jpg";
				// }

				$ExamDate = get_val("SELECT ExmDate FROM `CtExmTimeMaster` WHERE `SnNo` = $SnNo AND `EmId` = $EmId and ExmId=$ExmId ORDER BY `ExmDate` ASC","ExmDate");
				$ExamDate = date_create($ExamDate);$ExamDate = date_format($ExamDate,"d-M-Y");
        		?>
                <tr>
                    <td style="text-align:center"><?echo ++$count;?></td>
                    <td style="text-align:center"><?echo $RgNo;?></td>
                    <td><?echo $SnName;?></td>
                    <td><?echo $ExmName;?></td>
                    <td><?echo $CoName;?></td>
                    <td><?echo $BrName;?></td>
                    <td><?echo $EmName;?></td>
                    <td style="text-align: center;">
                    	<?php
                        $data = array('Rg' => $RgNo, 'Roll' => $EfRollNo, 'FormId' => $EfFormNo, 'CD' => $CertiDate, 'StuName' => $StudentName, 'StuImg' => $ArrOfStuImg[$RgNo], 'ExamDate' => $ExamDate );
		        		?>
		        		<a style="color:red; text-decoration:none;" href="StuPassCertiPdf.php?StuData=<?php echo base64_encode(urlencode(serialize($data)));?>" target='_blank'><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
                    </td>
                    <td></td>
                </tr>
        		<?php
            }
            if($count==0)
            {
		        ?>
                <tr>
                    <td style="text-align:center;color:red" colspan="5">No Records Found...!</td>
                </tr>
		        <?
            }
        ?>
    </tbody>
</table>