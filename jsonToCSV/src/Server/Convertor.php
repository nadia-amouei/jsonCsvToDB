<?php

namespace App\Server;

class Convertor {

    public static function jsonToCsv($json) {
        $jsonArray = json_decode($json, true);

        $csvArray = [];
        for( $i = 0; $i < count($jsonArray); $i++ ) {
            if ($i ===0) {
                $arrayKey = array_keys($jsonArray[0]);
                $csvArray[0] = $arrayKey;
            }
            $arrayKeys = array_keys($jsonArray[$i]);
            $otherKeys = array_diff($arrayKeys, $csvArray[0]);
            if (count($otherKeys) > 0) {
                $csvArray[0] = array_merge($csvArray[0], $otherKeys);
            }

            $csvArray[$i+1] = array_values($jsonArray[$i]);

        }

        $fileName = "output.csv";
        $content = "";
        foreach( $csvArray as $value ) {
            $content .= implode(",", $value) . "\n";

        }
        $filePath = __DIR__ . '/../../data/' . $fileName;

        file_put_contents($filePath, $content);

        return $filePath;

    }

}
