<?php

//Q1
function printHelloWorld() {
    echo "Hello, World!";
}

//Q2
function declareVariables() {
    $name = "Osayed";
    $age = 23;
    $city = "Irbid";
    echo "Name: $name, Age: $age, City: $city";
}

//Q3
function swapTwoNumbers($x, $y) {
    $x = $x + $y;
    $y = $x - $y;
    $x = $x - $y;
    echo "x = $x, y = $y";
}

//Q4
function sumOfTwoNumbers($x, $y) {
    return $x + $y;
}

//Q5
function productOfTwoNumbers($x, $y) {
    return $x * $y;
}

//Q6
function remainder($x, $y) {
    return $x % $y;
}

//Q7
function avgOfThreeNumers($x, $y, $z) {
    return ($x + $y + $z) / 3;
}

//Q8
function celsiusToFahrenheit($celsiusValue) {
    return ($celsiusValue * 9/5) + 32;
}

//Q9
function hoursToMinutesAndSeconds($hours) {
    echo ($hours * 60) . " minutes, " . ($hours * 3600) . " seconds";
}

//Q10
function findSquareAndCubeOfANumber($number) {
    echo "Square: " . ($number ** 2) . ", Cube: " . ($number ** 3);
}

//Q11
function checkIfEvenOrOdd($number) {
    return ($number % 2 == 0) ? "Even" : "Odd";
}

//Q12
function checkIfPositiveOrNegativeOrZero($number) {
    if ($number > 0){
        return "Positive";
    }

    elseif ($number < 0){ 
        return "Negative";
    }

    else{
        return "Zero";
    }
}

//Q13
function largestNumber($x, $y, $z) {
    return max($x, $y, $z);
}

//Q14
function isLeapYear($year) {
    if (($year % 400 == 0) || ($year % 4 == 0 && $year % 100 != 0)){
        return true;
    }

    else{ 
        return false;
    }
}

//Q15
function eligibleToVote($age) {
    return ($age >= 18) ? true : false;
}

//Q16
function gradeBasedOnMark($marks) {
    if ($marks >= 90){
        return "A";
    }

    elseif ($marks >= 75){
        return "B";
    }

    elseif ($marks >= 50){
        return "C";
    }

    else{
        return "F";
    }
}

//Q17
function vowelOrConsonant($character) {
    $vowels = ['a','e','i','o','u','A','E','I','O','U'];
    return in_array($character, $vowels) ? "Vowel" : "Consonant";
}

//Q18
function dayOfTheWeek($number) {
    switch ($number) {
        case 1:
            echo "Sunday";
            break;

        case 2:
            echo "Monday";
            break;

        case 3:
            echo "Tuesday";
            break;

        case 4:
            echo "Wednesday";
            break;

        case 5:
            echo "Thursday";
            break;

        case 6:
            echo "Friday";
            break;

        case 7:
            echo "Saturday";
            break;

        default:
            echo "Invalid";
    }
}

//Q19
function divisibleByFiveAndEleven($number) {
    return ($number % 5 == 0 && $number % 11 == 0) ? true : false;
}

//Q20
function absoluteOfNumber($number) {
    return abs($number);
    // or
    // if($number >= 0){
    //  return $number;
    // }
    // else {
    //  return $number * -1;
    // }
}

//Q21
function printNumbersFromZeroToTen() {
    for ($i = 1; $i <= 10; $i++){
        echo $i." - ";
    }
}

//Q22
function printEvenNumbersBetweenOneAndFifty() {
    for ($i = 2; $i <= 50; $i+= 2){
        echo $i." - ";
    }
}

//Q23
function printOddNumbersBetweenOneAndFifty() {
    for ($i = 1; $i <= 50; $i+= 2){
        echo $i." - ";
    }
}

//Q24
function printTheMultiplicationTableOfAGivenNumber($number) {
    for ($i = 1; $i <= 10; $i++){
        echo "$number x $i = ".$number * $i."<br>";
    }
}

//Q25
function sumOfFirstHundredNaturalNumbers() {
    $sum = 0;

    for ($i = 1; $i <= 100; $i++){
        $sum += $i;
    }

    return $sum;
}

//Q26
function factorialOfNumber($number) {
    $result = 1;

    for ($i = 1; $i <= $number; $i++){
        $result *= $i;
    }
    return $result;
}

//Q27
function printTheFibonacciSeries($number) {
    $result=[];

    for($i = 0; $i < $number; $i++){

        if($i == 0 || $i == 1){
            array_push($result,$i);
        }
        else{
        array_push($result, ($result[($i-2)] + $result[($i-1)]) );
        }
    }

    print_r($result);
}

//Q28
function reverseANumber($number) {
    $reversed = 0;
    while ($number > 0) {
        $remainder =  (int) $number % 10;
        $reversed = ($reversed *10) + $remainder;
        $number = (int) ($number/10);
    }
    return $reversed;
}

//Q29
function numberOfDigits($number) {
    $counter = 0;

    if ($number == 0){
        return 1;
    }
    
    elseif ($number < 0){
        $number *= -1;
    }
    
    while ($number > 0) {
        $counter++;
        $number = (int) ($number/10);
    }

    return $counter;
}

//Q30
function sumOfDigits($number) {
    $sum = 0;
    while ($number > 0) {
        $remainder =  (int) $number % 10;
        $sum += $remainder;
        $number = (int) ($number/10);
    }
    return $sum;
}

//Q31
function createArrayAndPrintIt() {
    $arr = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
    foreach($arr as $x){
        echo $x." ";
    }
}

//Q32
function largestNumberInArray($arr) {
    return max($arr);
}

//Q33
function smallestNumberInArray($arr) {
    return min($arr);
}

//Q34
function sumOfArrayElements($arr) {
    return array_sum($arr);
}

//Q35
function avgOfArrayElements($arr) {
    return array_sum($arr)/count($arr);
}

//Q36
function numberOfEvenAndOddElementsInAnArray($arr) {
    $even = 0;
    $odd = 0;

    foreach($arr as $x) {

        if ($x % 2 == 0){
            $even++;
        }
        else{
            $odd++;
        }
    }
    echo "Even: $even, Odd: $odd";
}

//Q37
function sortAnArrayInAscendingOrder($arr) {
    sort($arr);
    print_r($arr);
}

//Q38
function sortAnArrayInDescendingOrder($arr) {
    rsort($arr);
    print_r($arr);
}

//Q39
function searchForAnElementInAnArray($arr, $x) {
    return in_array($x, $arr) ? "Found" : "Not Found";
}

//Q40
function removeDuplicateElementsFromAnArray($arr) {
    print_r(array_unique($arr));
}

//Q41
function lengthOfString($str) {
    return strlen($str);
}

//Q42
function numberOfVowelsInString($str) {
    $counter = 0;
    $str = strtolower($str);
    $vowels = ["a", "e", "i", "o", "u"];

    for($i = 0; $i < strlen($str); $i++){
        if(in_array($str[$i],$vowels)){
            $counter++;
        }
    }
    return $counter;
}

//Q43
function reverseString($str) {
    $reversed = "";
    for($i = strlen($str)-1; $i >= 0; $i--) {
        $reversed .= $str[$i];
    }
    return $reversed;
}

//Q44
function q44($str) {
    $reversed = strrev($str);
    return ($str == $reversed) ? "Palindrome" : "Not Palindrome";
}

//Q45
function convertAStringToUppercaseAndLowercase($str) {
    echo "Uppercase:".strtoupper($str)." "."Lowercase:".strtolower($str);
}

//Q46
function replaceSpacesWithUnderscores($str) {
    return str_replace(" ", "_", $str);
}

//Q47
function numberOfWordsInString($str) {
    return str_word_count($str);
}

//Q48
function firstOccurrenceOfAWord($str, $word) {
    if(!(str_contains($str, $word))){
        echo "Word Not Found!";
    }
    else{
        echo "First Occurrence At Index : ". strpos($str, $word);
    }
}

//Q49
function concatTwoStrings($str1, $str2) {
    return $str1.$str2;
}

//Q50
function containsSubstring($str, $substr) {
    return (str_contains($str, $substr)) ? true : false;
}
?>
