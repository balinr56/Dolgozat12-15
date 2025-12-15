<?php

class Helper
{
    static function isEven($number): bool
    {
        if ($number == 0) {
            return false;
        }

        return $number % 2 == 0;
    }

    static function isPrime($number): bool
    {
        if($number < 2){
            return false;
        }
        for ($i = 2; $i <= sqrt($number);$i++){
            if ($number % $i == 0){
                return false;
            }
        }
        return true;
    }
    static function getMinimum($arr): int
    {
        $min=1000;
        for ($i = 0; $i < 10; $i++) {
            for ($j = 0; $j < 10; $j++) {
                if($arr[$i][$j] < $min){
                    $min=$arr[$i][$j];
                }
            }
        }
        return $min;
    }
    static function getMaximum($arr): int
    {
        $max=$arr[0][0];
        for ($i = 0; $i < 10; $i++) {
            for ($j = 0; $j < 10; $j++) {
                if ((int)$arr[$i][$j]>$max)
                {$max=$arr[$i][$j];
                }
            }
        }
        return $max;
    }
    static function getSum($arr){
        $sum=0;
        for ($i=0;$i<count($arr);$i++){
            for ($j=0;$j<count($arr);$j++){
                $sum+=(int)$arr[$i][$j];
            }
           
        }
       
        return $sum;
    }
    static function getthreeSum($arr){
        $threeSum=0;
        for ($i=0;$i<count($arr);$i++){
            for ($j=0;$j<count($arr);$j++){
                if ((int)$arr[$i][$j]%3==0)
                $threeSum+=(int)$arr[$i][$j];
            }
           
        }
       
        return $threeSum;
    }
    
    
    static function getMostFrequentNumber(array $arr)
    {
        $counts = [];

        for ($i = 0; $i < 10; $i++) {
            for ($j = 0; $j < 10; $j++) {
                $value = $arr[$i][$j];
                        $counts[$value] = ($counts[$value] ?? 0) + 1;
            }
        }

        $most = null;
        $maxCount = 0;

        foreach ($counts as $number => $count) {
            if ($count > $maxCount) {
                $maxCount = $count;
                $most = $number;
            }
        }

        return $most;

    }

    static function getNumberOfMost(array $arr, $most)
    {
        $counter = 0;

        foreach ($arr as $row) {
            foreach ($row as $value) {
                if ($value === $most) {
                    $counter++;
                }
            }
        }

        return $counter;
    }
    static function getMissingNumbers(array $arr, int $min = 0, int $max = 99): array
    {
        $allNumbers = range($min, $max);
        $flatArray = [];

        foreach ($arr as $row) {
            foreach ($row as $value) {
                $flatArray[] = $value;
            }
        }

        $missing = array_diff($allNumbers, $flatArray);

        sort($missing);

        return $missing;
    }
    static function getNumberOfMissing(array $arr, $most)
    {
        $counter = 0;

        foreach ($arr as $row) {
            foreach ($row as $value) {
                if ($value === $most) {
                    $counter++;
                }
            }
        }

        return $counter;
    }
    static function getNumberOfPrimes($arr){
        $count = 0;
        for ($i = 0; $i < 10; $i++) {
            for ($j = 0; $j < 10; $j++) {
                if (Helper::isPrime($arr[$i][$j])) {
                $count++;
            }
            }
        }
        return $count;
    }
    static function getSecondMinimum($arr): int
{
    $first = PHP_INT_MAX;
    $second = PHP_INT_MAX;
    foreach ($arr as $row) {
        foreach ($row as $value) {
            if ($value < $first) {
                $second = $first;
                $first = $value;
            } elseif ($value < $second && $value != $first) {
                $second = $value;
            }
        }
    }
    return $second;
}

 





}