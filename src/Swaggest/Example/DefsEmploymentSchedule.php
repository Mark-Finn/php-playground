<?php
/**
 * @file ATTENTION!!! The code below was carefully crafted by a mean machine.
 * Please consider to NOT put any emotional human-generated modifications as the splendid AI will throw them away with no mercy.
 */

namespace Mark\PhpPlayground\Swaggest\Example;

use Swaggest\JsonSchema\Constraint\Properties;
use Swaggest\JsonSchema\Schema;
use Swaggest\JsonSchema\Structure\ClassStructure;


/**
 * Built from #/$defs/EmploymentSchedule
 */
class DefsEmploymentSchedule extends ClassStructure
{
    const ANNUAL = 'Annual';

    const MONTHLY = 'Monthly';

    const WEEKLY = 'Weekly';

    /** @var float */
    public $scheduledHoursQuantity;

    /** @var string */
    public $scheduledHoursFrequencyCode;

    /** @var float */
    public $last12MonthsWorkHoursQuantity;

    /** @var float */
    public $perWeekWorkedHoursQuantity;

    /** @var DefsWorkSchedule[]|array */
    public $workSchedule;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->scheduledHoursQuantity = Schema::number();
        $properties->scheduledHoursFrequencyCode = Schema::string();
        $properties->scheduledHoursFrequencyCode->enum = array(
            self::ANNUAL,
            self::MONTHLY,
            self::WEEKLY,
        );
        $properties->scheduledHoursFrequencyCode->setFromRef('#/$defs/WorkHoursFrequency');
        $properties->last12MonthsWorkHoursQuantity = Schema::number();
        $properties->perWeekWorkedHoursQuantity = Schema::number();
        $properties->workSchedule = Schema::arr();
        $properties->workSchedule->items = DefsWorkSchedule::schema();
        $properties->workSchedule->minItems = 0;
        $properties->workSchedule->defs = (object)[
            'WorkSchedule' => (object)[
                'required' => [
                    'workScheduleTypeCode',
                ],
                'properties' => (object)[
                    'workShiftCode' => (object)[
                        '$ref' => '#/$defs/WorkShift',
                    ],
                    'workScheduleTypeCode' => (object)[
                        '$ref' => '#/$defs/WorkScheduleType',
                    ],
                    'weeklyWorkedHoursQuantity' => (object)[
                        'type' => 'number',
                    ],
                    'sundayWorkedHoursQuantity' => (object)[
                        'type' => 'number',
                    ],
                    'mondayWorkedHoursQuantity' => (object)[
                        'type' => 'number',
                    ],
                    'tuesdayWorkedHoursQuantity' => (object)[
                        'type' => 'number',
                    ],
                    'wednesdayWorkedHoursQuantity' => (object)[
                        'type' => 'number',
                    ],
                    'thursdayWorkedHoursQuantity' => (object)[
                        'type' => 'number',
                    ],
                    'fridayWorkedHoursQuantity' => (object)[
                        'type' => 'number',
                    ],
                    'saturdayWorkedHoursQuantity' => (object)[
                        'type' => 'number',
                    ],
                ],
                'type' => 'object',
            ],
            'WorkShift' => (object)[
                'enum' => [
                    'First',
                    'Second',
                    'Third',
                    'Fixed',
                    'On-Call',
                    'Rotate',
                    'Split',
                ],
                'type' => 'string',
            ],
            'WorkScheduleType' => (object)[
                'enum' => [
                    'Weekly',
                    'Holiday',
                    'Overtime',
                ],
                'type' => 'string',
            ],
        ];
        $ownerSchema->type = Schema::OBJECT;
        $ownerSchema->defs = (object)[
            'WorkHoursFrequency' => (object)[
                'enum' => [
                    'Annual',
                    'Monthly',
                    'Weekly',
                ],
                'type' => 'string',
            ],
            'WorkSchedule' => (object)[
                'required' => [
                    'workScheduleTypeCode',
                ],
                'properties' => (object)[
                    'workShiftCode' => (object)[
                        '$ref' => '#/$defs/WorkShift',
                    ],
                    'workScheduleTypeCode' => (object)[
                        '$ref' => '#/$defs/WorkScheduleType',
                    ],
                    'weeklyWorkedHoursQuantity' => (object)[
                        'type' => 'number',
                    ],
                    'sundayWorkedHoursQuantity' => (object)[
                        'type' => 'number',
                    ],
                    'mondayWorkedHoursQuantity' => (object)[
                        'type' => 'number',
                    ],
                    'tuesdayWorkedHoursQuantity' => (object)[
                        'type' => 'number',
                    ],
                    'wednesdayWorkedHoursQuantity' => (object)[
                        'type' => 'number',
                    ],
                    'thursdayWorkedHoursQuantity' => (object)[
                        'type' => 'number',
                    ],
                    'fridayWorkedHoursQuantity' => (object)[
                        'type' => 'number',
                    ],
                    'saturdayWorkedHoursQuantity' => (object)[
                        'type' => 'number',
                    ],
                ],
                'type' => 'object',
            ],
            'WorkShift' => (object)[
                'enum' => [
                    'First',
                    'Second',
                    'Third',
                    'Fixed',
                    'On-Call',
                    'Rotate',
                    'Split',
                ],
                'type' => 'string',
            ],
            'WorkScheduleType' => (object)[
                'enum' => [
                    'Weekly',
                    'Holiday',
                    'Overtime',
                ],
                'type' => 'string',
            ],
        ];
        $ownerSchema->setFromRef('#/$defs/EmploymentSchedule');
    }

    /**
     * @param float $scheduledHoursQuantity
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setScheduledHoursQuantity($scheduledHoursQuantity)
    {
        $this->scheduledHoursQuantity = $scheduledHoursQuantity;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $scheduledHoursFrequencyCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setScheduledHoursFrequencyCode($scheduledHoursFrequencyCode)
    {
        $this->scheduledHoursFrequencyCode = $scheduledHoursFrequencyCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $last12MonthsWorkHoursQuantity
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setLast12MonthsWorkHoursQuantity($last12MonthsWorkHoursQuantity)
    {
        $this->last12MonthsWorkHoursQuantity = $last12MonthsWorkHoursQuantity;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $perWeekWorkedHoursQuantity
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setPerWeekWorkedHoursQuantity($perWeekWorkedHoursQuantity)
    {
        $this->perWeekWorkedHoursQuantity = $perWeekWorkedHoursQuantity;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param DefsWorkSchedule[]|array $workSchedule
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setWorkSchedule($workSchedule)
    {
        $this->workSchedule = $workSchedule;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}