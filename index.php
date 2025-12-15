<?php
require_once "Html.php";
require_once "Matrix.php";

Html::head();
Html::body();
$matrix = new Matrix();
$n = 10;
//1. feladat
$simpleArray = $matrix->getSimpleArr($n, $n);

$min=Helper::getMinimum($simpleArray);
$max=Helper::getMaximum($simpleArray);
Html::table($n, $simpleArray, $min, $max);
$sum=Helper::getSum($simpleArray);
$threeSum=Helper::getThreeSum($simpleArray);
echo "A táblázatban szereplő számok összege: ".$sum ." <br>";
echo "A táblázatban szereplő, hárommal osztható számok összege: ".$threeSum."<br>";
echo "<br>";

//----------------------------------------------------------------------------------------------
//2. feladat
$randomArray = $matrix->getRandomArr($n, $n);
$most = Helper::getMostFrequentNumber($randomArray);

Html::table($n, $randomArray, 0, 99, $most);

$sum = Helper::getSum($randomArray);
$threeSum = Helper::getThreeSum($randomArray);
$counter = Helper::getNumberOfMost($randomArray, $most);
$missingNumbers = Helper::getMissingNumbers($randomArray, 0, 99);
$primeCount = Helper::getNumberOfPrimes($randomArray);
$secondSmall=Helper::getSecondMinimum($randomArray);

echo "A táblázatban szereplő számok összege: ".$sum ." <br>";
echo "A táblázatban szereplő, hárommal osztható számok összege: ".$threeSum."<br>";
echo "A táblázatban legtöbbször előforduló szám: ". $most .", ennyiszer fordult elő: ".$counter." <br>";
echo "A táblázatban nem szereplő számok: " . implode(', ', $missingNumbers) . "<br>";
echo "A táblázatban lévő prím számok száma: ".$primeCount."<br>";
echo "A táblázatban a második legkisebb szám az a ".$secondSmall."<br>";
echo "<br>";
//----------------------------------------------------------------------------------------------
//3. feladat
$unirandomarray = $matrix->getUniqueRandomArr($n, $n);
Html::table($n, $unirandomarray, 0, 100);
$sum=Helper::getSum($unirandomarray);
$threeSum=Helper::getThreeSum($unirandomarray);
$primeCount = Helper::getNumberOfPrimes($unirandomarray);
$secondSmall=Helper::getSecondMinimum($unirandomarray);
echo "A táblázatban szereplő számok összege: ".$sum ." <br>";
echo "A táblázatban szereplő, hárommal osztható számok összege: ".$threeSum."<br>";
echo "A táblázatban minden szám egyszer fordul elő<br>";
echo "A táblázatban nincs olyan szám ami nem fordulna elő 0-99 közt.<br>";
echo "A táblázatban lévő prím számok száma: ".$primeCount."<br>";
echo "A táblázatban a második legkisebb szám az a ".$secondSmall."<br>";
echo "<br>";
$rowStats = $matrix->getRowStatsTable($unirandomarray);
Html::tableRowStats($rowStats);
Html::footer();
