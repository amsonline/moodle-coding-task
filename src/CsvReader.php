<?php
class CsvReader{
 public function getRows(string $file):Generator{
  $h=fopen($file,'r');$f=true;
  while(($r=fgetcsv($h,0,',','"','\\'))!==false){
   if($f){$f=false;continue;}
   if(empty(array_filter($r)))continue;
   yield array_map('trim',$r);
  }
  fclose($h);
 }
}
