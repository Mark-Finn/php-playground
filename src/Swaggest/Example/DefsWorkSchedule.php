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
 * Built from #/$defs/WorkSchedule
 */
class DefsWorkSchedule extends ClassStructure
{
    const FIRST = 'First';

    const SECOND = 'Second';

    const THIRD = 'Third';

    const FIXED = 'Fixed';

    const ON_CALL = 'On-Call';

    const ROTATE = 'Rotate';

    const SPLIT = 'Split';

    const WEEKLY = 'Weekly';

    const HOLIDAY = 'Holiday';

    const OVERTIME = 'Overtime';

    /** @var string */
    public $workShiftCode;

    /** @var string */
    public $workScheduleTypeCode;

    /** @var float */
    public $weeklyWorkedHoursQuantity;

    /** @var float */
    public $sundayWorkedHoursQuantity;

    /** @var float */
    public $mondayWorkedHoursQuantity;

    /** @var float */
    public $tuesdayWorkedHoursQuantity;

    /** @var float */
    public $wednesdayWorkedHoursQuantity;

    /** @var float */
    public $thursdayWorkedHoursQuantity;

    /** @var float */
    public $fridayWorkedHoursQuantity;

    /** @var float */
    public $saturdayWorkedHoursQuantity;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->workShiftCode = Schema::string();
        $properties->workShiftCode->enum = array(
            self::FIRST,
            self::SECOND,
            self::THIRD,
            self::FIXED,
            self::ON_CALL,
            self::ROTATE,
            self::SPLIT,
        );
        $properties->workShiftCode->setFromRef('#/$defs/WorkShift');
        $properties->workScheduleTypeCode = Schema::string();
        $properties->workScheduleTypeCode->enum = array(
            self::WEEKLY,
            self::HOLIDAY,
            self::OVERTIME,
        );
        $properties->workScheduleTypeCode->setFromRef('#/$defs/WorkScheduleType');
        $properties->weeklyWorkedHoursQuantity = Schema::number();
        $properties->sundayWorkedHoursQuantity = Schema::number();
        $properties->mondayWorkedHoursQuantity = Schema::number();
        $properties->tuesdayWorkedHoursQuantity = Schema::number();
        $properties->wednesdayWorkedHoursQuantity = Schema::number();
        $properties->thursdayWorkedHoursQuantity = Schema::number();
        $properties->fridayWorkedHoursQuantity = Schema::number();
        $properties->saturdayWorkedHoursQuantity = Schema::number();
        $ownerSchema->type = Schema::OBJECT;
        $ownerSchema->required = array(
            self::names()->workScheduleTypeCode,
        );
        $ownerSchema->defs = (object)[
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
        $ownerSchema->setFromRef('#/$defs/WorkSchedule');
    }

    /**
     * @param string $workShiftCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setWorkShiftCode($workShiftCode)
    {
        $this->workShiftCode = $workShiftCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $workScheduleTypeCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setWorkScheduleTypeCode($workScheduleTypeCode)
    {
        $this->workScheduleTypeCode = $workScheduleTypeCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $weeklyWorkedHoursQuantity
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setWeeklyWorkedHoursQuantity($weeklyWorkedHoursQuantity)
    {
        $this->weeklyWorkedHoursQuantity = $weeklyWorkedHoursQuantity;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $sundayWorkedHoursQuantity
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setSundayWorkedHoursQuantity($sundayWorkedHoursQuantity)
    {
        $this->sundayWorkedHoursQuantity = $sundayWorkedHoursQuantity;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $mondayWorkedHoursQuantity
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setMondayWorkedHoursQuantity($mondayWorkedHoursQuantity)
    {
        $this->mondayWorkedHoursQuantity = $mondayWorkedHoursQuantity;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $tuesdayWorkedHoursQuantity
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setTuesdayWorkedHoursQuantity($tuesdayWorkedHoursQuantity)
    {
        $this->tuesdayWorkedHoursQuantity = $tuesdayWorkedHoursQuantity;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $wednesdayWorkedHoursQuantity
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setWednesdayWorkedHoursQuantity($wednesdayWorkedHoursQuantity)
    {
        $this->wednesdayWorkedHoursQuantity = $wednesdayWorkedHoursQuantity;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $thursdayWorkedHoursQuantity
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setThursdayWorkedHoursQuantity($thursdayWorkedHoursQuantity)
    {
        $this->thursdayWorkedHoursQuantity = $thursdayWorkedHoursQuantity;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $fridayWorkedHoursQuantity
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setFridayWorkedHoursQuantity($fridayWorkedHoursQuantity)
    {
        $this->fridayWorkedHoursQuantity = $fridayWorkedHoursQuantity;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $saturdayWorkedHoursQuantity
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setSaturdayWorkedHoursQuantity($saturdayWorkedHoursQuantity)
    {
        $this->saturdayWorkedHoursQuantity = $saturdayWorkedHoursQuantity;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}