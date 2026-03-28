<?php
require_once __DIR__.'/src/Database.php';
require_once __DIR__.'/src/CsvReader.php';
require_once __DIR__.'/src/UserProcessor.php';

$options=getopt('',[
 'file:','create_table','dry_run','help','dbname:','port:','u:','p:','h:'
]);

$dsn=sprintf("pgsql:host=%s;port=%s;dbname=%s",
 $options['h']??'127.0.0.1',
 $options['port']??5432,
 $options['dbname']??'postgres'
);

$db=new Database($dsn,$options['u']??'postgres',$options['p']??'');

if(isset($options['create_table'])){
 $db->createUsersTable();
 echo "Users table created successfully.\n";exit;
}

if(!isset($options['file'])){
 echo "Error: --file is required\n";exit(1);
}

$reader=new CsvReader();
$proc=new UserProcessor();
$seen=[];

foreach($reader->getRows($options['file']) as $row){
 if(count($row)<3)continue;
 $name=$proc->normalizeName($row[0]);
 $surname=$proc->normalizeName($row[1]);
 $email=$proc->normalizeEmail($row[2]);

 if(!$proc->isValidEmail($email)){
  echo "Invalid email skipped: $email\n";continue;
 }

 if(isset($seen[$email])){
  echo "Duplicate email skipped: $email\n";continue;
 }
 $seen[$email]=true;

 if(isset($options['dry_run'])){
  echo "DRY RUN: Would insert $name $surname ($email)\n";continue;
 }

 try{
  $db->insertUser($name,$surname,$email);
  echo "Inserted: $email\n";
 }catch(PDOException $e){
  if($e->getCode()==='23505'){
   echo "Duplicate email skipped: $email\n";
  }else{throw $e;}
 }
}
