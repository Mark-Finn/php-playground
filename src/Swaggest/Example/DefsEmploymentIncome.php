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
 * Built from #/$defs/EmploymentIncome
 */
class DefsEmploymentIncome extends ClassStructure
{
    const ADDITIONAL_COMPENSATION = 'AdditionalCompensation';

    const BENEFIT_SALARY = 'BenefitSalary';

    const BONUS = 'Bonus';

    const COMMISSION = 'Commission';

    const DIFFERENTIAL_PAY = 'DifferentialPay';

    const FROZEN_PAY = 'FrozenPay';

    const SALARY = 'Salary';

    const TOTAL_COMPENSATION = 'TotalCompensation';

    const HOURLY = 'Hourly';

    const ANNUAL = 'Annual';

    const MONTHLY12_PER_YEAR = 'Monthly12PerYear';

    const BI_WEEKLY26_PER_YEAR = 'BiWeekly26PerYear';

    const SEMI_MONTHLY24_PER_YEAR = 'SemiMonthly24PerYear';

    const SEMI_MONTHLY21_PER_YEAR = 'SemiMonthly21PerYear';

    const WEEKLY52_PER_YEAR = 'Weekly52PerYear';

    const WEEKLY48_PER_YEAR = 'Weekly48PerYear';

    const QUARTERLY = 'Quarterly';

    const SEMI_ANNUAL = 'SemiAnnual';

    const CONST_9_THLY = '9thly';

    const CONST_10_THLY = '10thly';

    /** @var string */
    public $incomeTypeCode;

    /** @var float */
    public $incomeAmount;

    /** @var string */
    public $incomeModeCode;

    /** @var string */
    public $incomeEffectiveDate;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->incomeTypeCode = Schema::string();
        $properties->incomeTypeCode->enum = array(
            self::ADDITIONAL_COMPENSATION,
            self::BENEFIT_SALARY,
            self::BONUS,
            self::COMMISSION,
            self::DIFFERENTIAL_PAY,
            self::FROZEN_PAY,
            self::SALARY,
            self::TOTAL_COMPENSATION,
        );
        $properties->incomeTypeCode->setFromRef('#/$defs/IncomeType');
        $properties->incomeAmount = Schema::number();
        $properties->incomeModeCode = Schema::string();
        $properties->incomeModeCode->enum = array(
            self::HOURLY,
            self::ANNUAL,
            self::MONTHLY12_PER_YEAR,
            self::BI_WEEKLY26_PER_YEAR,
            self::SEMI_MONTHLY24_PER_YEAR,
            self::SEMI_MONTHLY21_PER_YEAR,
            self::WEEKLY52_PER_YEAR,
            self::WEEKLY48_PER_YEAR,
            self::QUARTERLY,
            self::SEMI_ANNUAL,
            self::CONST_9_THLY,
            self::CONST_10_THLY,
        );
        $properties->incomeEffectiveDate = Schema::string();
        $properties->incomeEffectiveDate->format = "date";
        $ownerSchema->type = Schema::OBJECT;
        $ownerSchema->defs = (object)[
            'IncomeType' => (object)[
                'enum' => [
                    'AdditionalCompensation',
                    'BenefitSalary',
                    'Bonus',
                    'Commission',
                    'DifferentialPay',
                    'FrozenPay',
                    'Salary',
                    'TotalCompensation',
                ],
                'type' => 'string',
            ],
        ];
        $ownerSchema->setFromRef('#/$defs/EmploymentIncome');
    }

    /**
     * @param string $incomeTypeCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setIncomeTypeCode($incomeTypeCode)
    {
        $this->incomeTypeCode = $incomeTypeCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $incomeAmount
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setIncomeAmount($incomeAmount)
    {
        $this->incomeAmount = $incomeAmount;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $incomeModeCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setIncomeModeCode($incomeModeCode)
    {
        $this->incomeModeCode = $incomeModeCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $incomeEffectiveDate
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setIncomeEffectiveDate($incomeEffectiveDate)
    {
        $this->incomeEffectiveDate = $incomeEffectiveDate;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}