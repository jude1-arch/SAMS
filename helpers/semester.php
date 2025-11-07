<?php
function isPreviousSemester($record, $current)
{
    if ($current->semester === '2nd') {
        return $record['semester'] === '1st'
            && $record['start_year'] === $current->start_year
            && $record['end_year'] === $current->end_year;
    }

    if ($current->semester === '1st') {
        return $record['semester'] === '2nd'
            && $record['start_year'] === $current->start_year - 1
            && $record['end_year'] === $current->end_year - 1;
    }

    return false;
}
