<?php

require_once 'Helper.php';
class Html
{
    static function head()
    {
        echo <<<HTML
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset="utf-8">
                <link rel="stylesheet" type="text/css" href="matrix.css">
                <title>Mátrix</title>
            </head>
        HTML;
    }

    static function body()
    {
        echo "<body>";

    }

    static function footer()
    {
        echo <<<HTML
                <footer>Tóth Bálint Keve(12. P), 2025</footer>
            </body>
            </html>
        HTML;
    }

    private static function tableHead($n)
    {
        echo '
            <table>
                <thead>
                    <tr>';
                    for ($i = 0; $i < $n; $i++) {
                        echo "<th>" . $i + 1 . "</th>";
                }
        echo '
                    </tr>
                </thead>
            <tbody>';
    }

    private static function tableFooter($n)
    {
        echo '</tbody><tfoot><tr>';
        for ($i = 0; $i < $n; $i++) {
            echo "<td>&nbsp;</td>";
        }
        echo '</tr></tfoot></table><br>';
    }

    private static function tableRow($n, $data, $min, $max, $most)
    {
        
        echo '<tr>';
        for ($i = 0; $i < $n; $i++) {

            $class = self::getClass($data[$i], $min, $max, $most);
            echo "<td $class>{$data[$i]}</td>";
        }
        echo '</tr>';
    }

    static function table($n, $data, $min, $max, $most = null)
    {
    self::tableHead($n);
    for ($i = 0; $i < $n; $i++) {
        self::tableRow($n, $data[$i], $min, $max, $most);
    }
    self::tableFooter($n);
    }

    static function tableRowStats(array $rowStats): void
    {
    echo "<h3>Soronkénti statisztikák</h3>";
    echo "<table border='1'>";
    echo "<tr><th>sor</th><th>min</th><th>max</th><th>össz</th><th>prím össz</th></tr>";

    foreach ($rowStats as $i => $stats) {
        echo "<tr>";
        echo "<td>".($i+1)."</td>";
        echo "<td>".$stats['min']."</td>";
        echo "<td>".$stats['max']."</td>";
        echo "<td>".$stats['sum']."</td>";
        echo "<td>".$stats['primeSum']."</td>";
        echo "</tr>";
    }

    echo "</table><br>";
    }



    private static function getClass(int $number, int $min, int $max, ?int $most): string
    {
        if ($most !== null && $number === $most) {
            return ' class="most"';
        }
        if ($number == $min) {
            return ' class="min"';
        }
        if ($number == $max) {
            return ' class="max"';
        }
        if (Helper::isEven($number)) {
            return ' class="even"';
        }
        if (Helper::isPrime($number)) {
            return ' class="prime"';
        }
        return '';
    }

}
