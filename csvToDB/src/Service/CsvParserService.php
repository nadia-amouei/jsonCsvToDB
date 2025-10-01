<?php

namespace App\Service;

use Exception;
use Psr\Log\LoggerInterface;

class CsvParserService {
    public function __construct(private LoggerInterface $logger) {}

    public function parse($content) {
        if (!$content) {
            $this->logger->error('No file recieved!');
            throw new Exception('file is not recieved!');
        }

        $content = rtrim($content, "\n");
        $csvToArray = explode("\n", $content);

        return $csvToArray;

    }
}
