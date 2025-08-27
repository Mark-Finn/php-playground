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
 * Built from #/$defs/CoverageContribution
 */
class DefsCoverageContribution extends ClassStructure
{
    const SINGLE = 'Single';

    const FAMILY = 'Family';

    /** @var string */
    public $contributionLimitTypeCode;

    /** @var float */
    public $planYearEmployeeContributionAmount;

    /** @var float */
    public $planYearEmployerContributionAmount;

    /** @var float */
    public $toDateEmployeeContributionAmount;

    /** @var float */
    public $toDateEmployerContributionAmount;

    /** @var int */
    public $contributionsRemainingQuantity;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->contributionLimitTypeCode = Schema::string();
        $properties->contributionLimitTypeCode->enum = array(
            self::SINGLE,
            self::FAMILY,
        );
        $properties->contributionLimitTypeCode->setFromRef('#/$defs/ContributionLimitType');
        $properties->planYearEmployeeContributionAmount = Schema::number();
        $properties->planYearEmployerContributionAmount = Schema::number();
        $properties->toDateEmployeeContributionAmount = Schema::number();
        $properties->toDateEmployerContributionAmount = Schema::number();
        $properties->contributionsRemainingQuantity = Schema::integer();
        $ownerSchema->type = Schema::OBJECT;
        $ownerSchema->defs = (object)[
            'ContributionLimitType' => (object)[
                'enum' => [
                    'Single',
                    'Family',
                ],
                'type' => 'string',
            ],
        ];
        $ownerSchema->setFromRef('#/$defs/CoverageContribution');
    }

    /**
     * @param string $contributionLimitTypeCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setContributionLimitTypeCode($contributionLimitTypeCode)
    {
        $this->contributionLimitTypeCode = $contributionLimitTypeCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $planYearEmployeeContributionAmount
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setPlanYearEmployeeContributionAmount($planYearEmployeeContributionAmount)
    {
        $this->planYearEmployeeContributionAmount = $planYearEmployeeContributionAmount;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $planYearEmployerContributionAmount
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setPlanYearEmployerContributionAmount($planYearEmployerContributionAmount)
    {
        $this->planYearEmployerContributionAmount = $planYearEmployerContributionAmount;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $toDateEmployeeContributionAmount
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setToDateEmployeeContributionAmount($toDateEmployeeContributionAmount)
    {
        $this->toDateEmployeeContributionAmount = $toDateEmployeeContributionAmount;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $toDateEmployerContributionAmount
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setToDateEmployerContributionAmount($toDateEmployerContributionAmount)
    {
        $this->toDateEmployerContributionAmount = $toDateEmployerContributionAmount;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param int $contributionsRemainingQuantity
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setContributionsRemainingQuantity($contributionsRemainingQuantity)
    {
        $this->contributionsRemainingQuantity = $contributionsRemainingQuantity;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}