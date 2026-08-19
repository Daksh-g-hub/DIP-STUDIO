<?php

$python = "C:\\Users\\Daksh\\AppData\\Local\\Programs\\Python\\Python310\\python.exe";

$input = "uploads/test.jpg";
$output = "output/result.jpg";

$command = "\"$python\" python/process.py \"$input\" \"$output\"";

echo "<h3>Running Command:</h3>";
echo "<pre>$command</pre>";

$outputText = shell_exec($command);

echo "<h3>Python Output:</h3>";
echo "<pre>$outputText</pre>";

if(file_exists($output)){
    echo "<h2>Processed Image</h2>";
    echo "<img src='$output'>";
}else{
    echo "<h2>Image not generated.</h2>";
}

?>