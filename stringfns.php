<?php
$stringgg = "   hello world! this is ramya.   ";
$search_word = "ramya";
echo " length of string :".strlen($stringgg). "<br>";
echo " word count: ".str_word_count($stringgg). "<br>";
echo "reversed string: ".strrev($stringgg). "<br>";
$position = strpos($stringgg,$search_word);
if($position !== false){
    echo " the word '" .$search_word ."' was at :" .$position . "<br>";
} 
else{
     echo " the word '" .$search_word ."' was at not found" "<br>";
}
$new_str = str_replace("ramya","ramz",$stringgg);
echo "string replaced:" .$new_str."<br>";
echo "upper:" .strtoupper($stringgg) . "<br>";
echo "lower:" . strtolower($stringgg) . "<br>";
$trimmed=trim($stringgg);
echo "trimmed: ". $trimmed . "<br>";
?>
