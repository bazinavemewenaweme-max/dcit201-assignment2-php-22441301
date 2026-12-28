<?php
declare(strict_types=1);

// Student Name: Wenaweme Bazinaveme
// Student ID: 22441301
// Question 4: Abstraction - Exportable

interface Exportable{

    public function export(array $rows): string;
    public function getFileExtension(): string;

}


