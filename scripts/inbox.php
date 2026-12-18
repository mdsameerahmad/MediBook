<?php
// Minimal local SMTP capture for the demo. Never relay a message.
if(PHP_SAPI!=='cli') exit;
$folder=dirname(__DIR__).'/.local/inbox';
if(!is_dir($folder)) mkdir($folder,0700,true);
$server=stream_socket_server('tcp://127.0.0.1:10258',$errno,$error);
if(!$server) throw new RuntimeException($error);
while(true){
    $client=@stream_socket_accept($server,30);
    if(!$client) continue;
    stream_set_timeout($client,5);
    fwrite($client,"220 localhost SMTP capture\r\n");
    while(($line=fgets($client,4096))!==false){
        $cmd=strtoupper(strtok(trim($line),' '));
        if($cmd==='QUIT'){fwrite($client,"221 Bye\r\n");break;}
        if($cmd==='DATA'){
            fwrite($client,"354 Send message\r\n");
            $data='';
            while(($chunk=fgets($client,8192))!==false && rtrim($chunk,"\r\n")!=='.'){
                $data.=str_starts_with($chunk,'..') ? substr($chunk,1) : $chunk;
                if(strlen($data)>1048576) break 2;
            }
            if($chunk===false) break;
            $file=$folder.'/'.gmdate('Ymd-His').'-'.bin2hex(random_bytes(4)).'.eml';
            if(file_put_contents($file,$data)===false){fwrite($client,"451 Capture failed\r\n");break;}
        } elseif(!in_array($cmd,['EHLO','HELO','MAIL','RCPT','RSET','NOOP'],true)){
            fwrite($client,"502 Unsupported\r\n");
            continue;
        }
        fwrite($client,"250 OK\r\n");
    }
    fclose($client);
}
