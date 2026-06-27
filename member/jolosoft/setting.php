<?
session_start();

$mode="0"; //1 - LIVE MODE. 0 - TEST MODE
$key="221624490733721"; //JOLOSOFT api key






if($mode>1){
 echo "kindly enter mode 1 or 0 in setting.php";
 exit;
}

if(empty($key)){
 echo "kindly enter api key in setting.php";  
  exit;
}

?>