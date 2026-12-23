<?php
declare(strict_types=1);

// Name: Lewis-Sottie Emmanuella Edem Afie
// Student ID: 22475716
// Question 4

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
