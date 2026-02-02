<? php
$x=5;
function sample(){
    global $x;
    $y=10;
    static $count=0;
    $nonstat=0;
    $count++;
    $nonstat++;
    echo " global var inside function: $x \n";
    echo "local variable: $y \n";


}
sample();
sample();
sample();
echo "var outside funvtion: $x";
?>

