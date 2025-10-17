<div class="row" id="abc">
    <div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>PR No.</th>
                    <th>Student Name</th>
                    <th>Gender</th>
                    <th>Date Of Birth</th>
                    <th>Mobile No.</th>
                    <th>Email Id</th>
                    <th>Password</th>
                    <th>Photo</th>
                    <th>Sign</th>
                    <th style="text-align: center;">Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
            if($_SESSION['CgId'])
            {
               $sel_college=$CgId;
            }
            
			?><script>$(".abc").show();</script><?
			$SqlICR="select * from icrregnforms where EmId='$EmId' and CgId='$sel_college' and BatchNo='$sel_session' order by Mobile desc";
			
            $ResICR=fexecute($SqlICR);
            $count=$Complete=$Pending=0;
            // echo $password=PasswordDecryption('YR7nFt13OlDo+2AFGcgbEt04SZJHVtYDwQtkd7f8rYE=',PWDKEY); echo '<br>';
            // echo $password=PasswordDecryption('YR7nFt13OlDo+2AFGcgbEt04SZJHVtYDwQtkd7f8rYE=	',PWDKEY);
            while($DataICR=farray_fetch($ResICR))
            {
                extract($DataICR);
				$ProfilePath="../uploads/".$RgNo."/".$ProfImg;
				$SignaturePath="../uploads/".$RgNo."/".$SignImg;
                $StudName=$CfLastName." ".$Name." ".$Father;
				
                if(PARAM_CONFIG_MODE=="MGM")
                {
                    if(!file_exists($ProfilePath)){
                        $ProfilePath="../uploads/".$uniq_id."/".$ProfImg;
                    }
                    if(!file_exists($SignaturePath)){
                        $SignaturePath="../uploads/".$uniq_id."/".$SignImg;
                    }
                    
                    if(!empty($password))
                    {
                       $password=PasswordDecryption($password,PWDKEY);
                     
                    }
                    else{
                        $password="Not Found";
                    }
                }
                else{
                    $password=base64_decode($password);
                }

				if(PARAM_CONFIG_MODE=='MGM')
				{
					$StudName=$Name;
					if($_SESSION['CgId'])
					{
						$EMail="-";
						$password="-";
					}
				}
				elseif(PARAM_CONFIG_MODE=='MUHS' or PARAM_CONFIG_MODE=='SSUHS')
				{
					$StudName=$FullName;
				}
				$time = date("H:i:s");
                if($Sex=="F"){ $Sex="Female"; }
                elseif($Sex=="M"){ $Sex="Male"; }
                if($Mobile==''){ $Pending++; $Mobile="<font color='red'>Registration Pending</font>";}
                elseif($Mobile!=''){ $Complete++; }
            ?>
                <tr>
                    <td><? echo ++$count; ?></td>
                    <td><? echo $RgNo; ?></td>
                    <td><? echo $StudName; ?></td>
                    <td><? echo $Sex; ?></td>
                    <td><? echo $BirthDate; ?></td>
                    <td><? echo $Mobile; ?></td>
                    <td><? echo $EMail; ?></td>
                    <td><? echo $password; ?></td>
                    <td><img src="<?echo $ProfilePath;?>?time=<?=$time;?>" width="60px" height="60px" alt="No Photo"/></td>
                    <td><img src="<?echo $SignaturePath;?>?time=<?=$time;?>" width="80px" height="60px" alt="No Sign"/></td>
                    <td style="text-align: center;">
                        <a href="stud_reg_form.php?A=<?echo base64_encode($FormNo);?>&mode=admin" target="_blank">View</a>
                    </td>
                </tr>
            <?
            }
            ?>
            </tbody>
        </table>
    </div>
    <div class="col-md-12">
    <table id="myTable" class="table table-hover">
        <tr>
            <th style="color:#fff">Total No. Of Candidates: <? echo $count; ?></th>
            <th style="color:#fff">Total No. Of Registration Done: <? echo $Complete; ?></th>
            <th style="color:#fff">Total No. Of Registration Pending: <? echo $Pending; ?></th>
        </tr>
    </table>
    </div>
    <br><br>
</div>