<?php
class UserProcessor{
 public function normalizeName(string $v):string{
  $v=preg_replace("/[^a-zA-Z' -]/","",trim($v));
  return ucwords(strtolower($v)," '-");
 }
 public function normalizeEmail(string $e):string{
  return strtolower(trim($e));
 }
 public function isValidEmail(string $e):bool{
  if(!filter_var($e,FILTER_VALIDATE_EMAIL))return false;
  if(strpos($e,"'")!==false||strpos($e,"!")!==false)return false;
  return true;
 }
}
