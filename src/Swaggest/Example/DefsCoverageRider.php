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
 * Built from #/$defs/CoverageRider
 */
class DefsCoverageRider extends ClassStructure
{
    const CHILD_ONLY = 'ChildOnly';

    const EMPLOYEE = 'Employee';

    const EMPLOYEE_CHILDREN = 'EmployeeChildren';

    const EMPLOYEE_DEPENDENT = 'EmployeeDependent';

    const EMPLOYEE_FAMILY = 'EmployeeFamily';

    const EMPLOYEE_SPOUSE = 'EmployeeSpouse';

    const EMPLOYEE2_DEPENDENTS = 'Employee2Dependents';

    const SPOUSE_CHILDREN = 'SpouseChildren';

    const SPOUSE_DEPENDENT = 'SpouseDependent';

    const SPOUSE_ONLY = 'SpouseOnly';

    const POST_TAX = 'PostTax';

    const PRE_TAX = 'PreTax';

    /** @var string */
    public $coverageRiderID;

    /** @var string */
    public $riderIdentifier;

    /** @var string */
    public $riderName;

    /** @var string */
    public $coverageTierCode;

    /** @var float */
    public $benefitAmount;

    /** @var float */
    public $riderUnitQuantity;

    /** @var string */
    public $riderOptionIdentifier;

    /** @var string */
    public $preTaxCode;

    /** @var float */
    public $employeePremiumContributionAmount;

    /** @var float */
    public $employerPremiumContributionAmount;

    /** @var string */
    public $riderEffectiveDate;

    /** @var string */
    public $riderTerminationDate;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->coverageRiderID = Schema::string();
        $properties->riderIdentifier = Schema::string();
        $properties->riderName = Schema::string();
        $properties->coverageTierCode = Schema::string();
        $properties->coverageTierCode->enum = array(
            self::CHILD_ONLY,
            self::EMPLOYEE,
            self::EMPLOYEE_CHILDREN,
            self::EMPLOYEE_DEPENDENT,
            self::EMPLOYEE_FAMILY,
            self::EMPLOYEE_SPOUSE,
            self::EMPLOYEE2_DEPENDENTS,
            self::SPOUSE_CHILDREN,
            self::SPOUSE_DEPENDENT,
            self::SPOUSE_ONLY,
        );
        $properties->coverageTierCode->setFromRef('#/$defs/CoverageTier');
        $properties->benefitAmount = Schema::number();
        $properties->riderUnitQuantity = Schema::number();
        $properties->riderOptionIdentifier = Schema::string();
        $properties->preTaxCode = Schema::string();
        $properties->preTaxCode->enum = array(
            self::POST_TAX,
            self::PRE_TAX,
        );
        $properties->preTaxCode->setFromRef('#/$defs/PreTax');
        $properties->employeePremiumContributionAmount = Schema::number();
        $properties->employerPremiumContributionAmount = Schema::number();
        $properties->riderEffectiveDate = Schema::string();
        $properties->riderEffectiveDate->format = "date";
        $properties->riderTerminationDate = Schema::string();
        $properties->riderTerminationDate->format = "date";
        $ownerSchema->type = Schema::OBJECT;
        $ownerSchema->required = array(
            self::names()->coverageRiderID,
            self::names()->riderIdentifier,
        );
        $ownerSchema->defs = (object)[
            'CoverageTier' => (object)[
                'enum' => [
                    'ChildOnly',
                    'Employee',
                    'EmployeeChildren',
                    'EmployeeDependent',
                    'EmployeeFamily',
                    'EmployeeSpouse',
                    'Employee2Dependents',
                    'SpouseChildren',
                    'SpouseDependent',
                    'SpouseOnly',
                ],
                'type' => 'string',
            ],
            'PreTax' => (object)[
                'enum' => [
                    'PostTax',
                    'PreTax',
                ],
                'type' => 'string',
            ],
        ];
        $ownerSchema->setFromRef('#/$defs/CoverageRider');
    }

    /**
     * @param string $coverageRiderID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCoverageRiderID($coverageRiderID)
    {
        $this->coverageRiderID = $coverageRiderID;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $riderIdentifier
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setRiderIdentifier($riderIdentifier)
    {
        $this->riderIdentifier = $riderIdentifier;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $riderName
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setRiderName($riderName)
    {
        $this->riderName = $riderName;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $coverageTierCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCoverageTierCode($coverageTierCode)
    {
        $this->coverageTierCode = $coverageTierCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $benefitAmount
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setBenefitAmount($benefitAmount)
    {
        $this->benefitAmount = $benefitAmount;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $riderUnitQuantity
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setRiderUnitQuantity($riderUnitQuantity)
    {
        $this->riderUnitQuantity = $riderUnitQuantity;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $riderOptionIdentifier
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setRiderOptionIdentifier($riderOptionIdentifier)
    {
        $this->riderOptionIdentifier = $riderOptionIdentifier;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $preTaxCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setPreTaxCode($preTaxCode)
    {
        $this->preTaxCode = $preTaxCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $employeePremiumContributionAmount
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setEmployeePremiumContributionAmount($employeePremiumContributionAmount)
    {
        $this->employeePremiumContributionAmount = $employeePremiumContributionAmount;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $employerPremiumContributionAmount
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setEmployerPremiumContributionAmount($employerPremiumContributionAmount)
    {
        $this->employerPremiumContributionAmount = $employerPremiumContributionAmount;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $riderEffectiveDate
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setRiderEffectiveDate($riderEffectiveDate)
    {
        $this->riderEffectiveDate = $riderEffectiveDate;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $riderTerminationDate
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setRiderTerminationDate($riderTerminationDate)
    {
        $this->riderTerminationDate = $riderTerminationDate;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}