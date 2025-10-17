<?
ini_set("display_errors","0");
function sel_property($selectname,$sql,$optval,$selval,$selectedval,$refresh,$required=0,$size=160,$m_bootstrap_css,$disabled,$onclick,$AllId=0,$AllLabel='N',$multicheckbox=0,$selectAllActive=0)
{
	
	?>
	<select <? if ($multicheckbox==1){?> name="<?=$selectname;?>[]"<?}else{?>name="<?=$selectname;?>" <? } ?> id="<?=$selectname;?>" class="<?=$m_bootstrap_css;?>" 
		<?php if ($multicheckbox==1){?> multiple="multiple" <? }?>
		<? echo $disabled;?> <?if($size){?> style="width:<?echo $size;?>px" <?}?><? if($required=="1"){?> required="required" <?}?><?if($refresh==1){ if(empty($onclick)){?>onchange='form.submit()'<?}else{ ?> onchange='<? echo $onclick;?>;'<?} } ?>  >
		<? if ($multicheckbox==1){ }
		else{?><option value="">Select</option><? }

		global $conn;

		if($AllId=='1')
		{
			unset($AllValue);
			$result1 = $conn->query($sql);
			$count = mysqli_num_rows($result1);
			while($All = $result1->fetch_assoc())
			{
				$AllValue[]=$All[$optval];
			}
			$ImplodeAllValue="|". implode("|",$AllValue)."|";
			if($selectAllActive=='1' ){ $selectedval = $ImplodeAllValue;}
			
			?>
			<option value="<? echo $ImplodeAllValue;?>" <?if($selectedval == $ImplodeAllValue) {?> selected <?}?>><?echo "All ".$AllLabel;?></option> <? 
		}
		$result1 = $conn->query($sql);	
		while($orow1 = $result1->fetch_assoc())
		{
			$a1 = $orow1[$optval];
			$a2 = $orow1[$selval]; 
			if(is_array($selectedval))
			{?>
				<option value="<?=$a1;?>"<? if(in_array($a1, $selectedval)){?> selected <?}?> ><?=$a2;?></option><?
			}
			else
			{?>
				<option value="<?=$a1;?>"<?if($selectedval == $a1) {?> selected <?}?>><?=$a2;?></option><?
			}
			
		} ?>
	</select>
<? }

function input_type($label,$type,$name,$id,$value,$class,$placeholder,$maxlength,$size,$required,$disabled,$onkeypress,$onkeyup,$function3,$function4,$style,$readonly,$compl){ ?>
	<label><?echo $label;?> <?if($compl=="1"){?> <span style="color:red">*</span><?}?></label> <?if(CHECKBOX == "True"){?><input type="checkbox"><?}?>
	<input type="<?echo $type;?>" name="<?echo $name;?>" id="<?echo $id;?>" value="<?echo $value;?>" class="<?echo $class;?>" placeholder="<?echo $placeholder;?>" maxlength="<?echo $maxlength;?>" size="<?echo $size;?>" <?echo $required;?> <? echo $disabled;?> onkeypress="<?echo $onkeypress;?>" onkeyup="<?echo $onkeyup;?>"  <? echo $function3;?> <? echo $function4;?> style="<?echo $style;?>" <?echo $readonly;?> />
<? } 

function mob_no_validation($MobNo)
{
	$msg1="True";
	if(preg_match('/^[0-9]{10}+$/', $MobNo)==0)
	{
		$msg1="False";
	}
	return $msg1;
}

function email_validation($EmailId)
{
	$msg2='True';
	if(!filter_var($EmailId, FILTER_VALIDATE_EMAIL))
	{
		$msg2='False';
	}
	return $msg2;
}

function web_validation($WebAddress)
{
	$msg2='True';
	if(!filter_var($WebAddress, FILTER_VALIDATE_URL))
	{
		$msg2='False';
	}
	return $msg2;
}

function pincode_validation($Pincode)
{
	$msg3="True";
	if(preg_match('/[1-9][0-9]{5}/', $Pincode)==0)
	{
		$msg3="False";
	}
	return $msg3;
}

function pan_card_validation($value)
{
	$pattern = '/^([a-zA-Z]){5}([0-9]){4}([a-zA-Z]){1}?$/';
	$result = preg_match($pattern, $value);
	if ($result) {
	$findme = ucfirst(substr($value, 3, 1));
	$mystring = 'CPHFATBLJG';
	$pos = strpos($mystring, $findme);
		if ($pos === false) 
		{
			$msg3 = "False";
		} else 
		{
			$msg3 = "True";
		}
	} 
	else 
	{
		$msg3 = "False";
	}
	return $msg3;
}

//Algorithm To Validate Aaddhar Card Number...
$_multiplicationTable = array(
	array(0, 1, 2, 3, 4, 5, 6, 7, 8, 9),
	array(1, 2, 3, 4, 0, 6, 7, 8, 9, 5),
	array(2, 3, 4, 0, 1, 7, 8, 9, 5, 6),
	array(3, 4, 0, 1, 2, 8, 9, 5, 6, 7),
	array(4, 0, 1, 2, 3, 9, 5, 6, 7, 8),
	array(5, 9, 8, 7, 6, 0, 4, 3, 2, 1),
	array(6, 5, 9, 8, 7, 1, 0, 4, 3, 2),
	array(7, 6, 5, 9, 8, 2, 1, 0, 4, 3),
	array(8, 7, 6, 5, 9, 3, 2, 1, 0, 4),
	array(9, 8, 7, 6, 5, 4, 3, 2, 1, 0)
);

$_permutationTable = array(
	array(0, 1, 2, 3, 4, 5, 6, 7, 8, 9),
	array(1, 5, 7, 6, 2, 8, 3, 0, 9, 4),
	array(5, 8, 0, 3, 7, 9, 6, 1, 4, 2),
	array(8, 9, 1, 6, 0, 4, 3, 5, 2, 7),
	array(9, 4, 5, 3, 1, 2, 6, 8, 7, 0),
	array(4, 2, 8, 6, 5, 7, 3, 9, 0, 1),
	array(2, 7, 9, 3, 8, 0, 6, 4, 1, 5),
	array(7, 0, 4, 6, 9, 1, 3, 2, 5, 8)
);

$_inverseTable = array(0, 4, 3, 2, 1, 5, 6, 7, 8, 9);

function CheckSum($number)
{
	global $_multiplicationTable, $_permutationTable, $_inverseTable;
	$c = 0;
	$len = strlen($number);

	for ($i = 0; $i < $len; ++$i)
		$c = $_multiplicationTable[$c][$_permutationTable[(($i + 1) % 8)][$number[$len - $i - 1] - '0']];

	return $_inverseTable[$c];
}

//Call This Function With Aaddhar No. As Parameter To Validate Aaddhar Card...
function aadhaar_validation($number)
{ 
	global $_multiplicationTable, $_permutationTable;
	$c = 0;
	$len = strlen($number);

	for ($i = 0; $i < $len; ++$i)
		$c = $_multiplicationTable[$c][$_permutationTable[($i % 8)][$number[$len - $i - 1] - '0']];

	return $c == 0;
}

function acc_no_check($value)
{
	$pattern = '/^[0-9]{16}$/';
	$result = preg_match($pattern, $value);
	if ($result) 
	{
		$msg3 = "True";
	} 
	else 
	{
		$msg3 = "False";
	}
	return $msg3;
}

function pancard_validation($value)
{
	$pattern = '/^([a-zA-Z]){5}([0-9]){4}([a-zA-Z]){1}?$/';
	$result = preg_match($pattern, $value);
	if ($result) 
	{
		$msg3 = "True";
	} 
	else 
	{
		$msg3 = "False";
	}
	return $msg3;
}
?>