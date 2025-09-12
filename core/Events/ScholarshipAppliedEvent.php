<?php

namespace Core\Events;

class ScholarshipAppliedEvent
{
    public $studentId;
    public $studentName;

    public function __construct($studentId, $studentName)
    {
        $this->studentId = $studentId;
        $this->studentName = $studentName;
    }
}
