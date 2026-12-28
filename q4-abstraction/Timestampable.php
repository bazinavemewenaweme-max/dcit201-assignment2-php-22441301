<?php
declare(strict_types=1);

// Student Name: Wenaweme Bazinaveme
// Student ID: 22441301
// Question 4: Abstraction - Timestampable


trait Timestampable{

    public function stamp(string $date): string{
        return 'Generated on '.$date;
    }
}