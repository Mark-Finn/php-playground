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
 * Built from #/$defs/ElectedCoverage
 */
class DefsElectedCoverage extends ClassStructure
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

    const FLAT_AMOUNT = 'FlatAmount';

    const MULTIPLE_OF_SALARY = 'MultipleOfSalary';

    const PERCENTAGE = 'Percentage';

    const EMPLOYEE_PAID = 'EmployeePaid';

    const EMPLOYEE_PARTIAL = 'EmployeePartial';

    const EMPLOYER_PAID = 'EmployerPaid';

    /** @var string */
    public $electedCoverageTierCode;

    /** @var string */
    public $electedBenefitCalculationMethodCode;

    /** @var float */
    public $electedBenefitAmount;

    /** @var float */
    public $electedBenefitFactor;

    /** @var string */
    public $electedEmployeeContributionCode;

    /** @var float */
    public $electedEmployeePremiumContributionAmount;

    /** @var float */
    public $electedEmployerPremiumContributionAmount;

    /** @var float */
    public $electedTotalPlanPremiumAmount;

    /** @var DefsCoverageInsured[]|array */
    public $electedCoverageInsured;

    /** @var DefsCoverageRider[]|array */
    public $electedCoverageRider;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->electedCoverageTierCode = Schema::string();
        $properties->electedCoverageTierCode->enum = array(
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
        $properties->electedCoverageTierCode->setFromRef('#/$defs/CoverageTier');
        $properties->electedBenefitCalculationMethodCode = Schema::string();
        $properties->electedBenefitCalculationMethodCode->enum = array(
            self::FLAT_AMOUNT,
            self::MULTIPLE_OF_SALARY,
            self::PERCENTAGE,
        );
        $properties->electedBenefitCalculationMethodCode->setFromRef('#/$defs/BenefitCalculationMethod');
        $properties->electedBenefitAmount = Schema::number();
        $properties->electedBenefitFactor = Schema::number();
        $properties->electedEmployeeContributionCode = Schema::string();
        $properties->electedEmployeeContributionCode->enum = array(
            self::EMPLOYEE_PAID,
            self::EMPLOYEE_PARTIAL,
            self::EMPLOYER_PAID,
        );
        $properties->electedEmployeeContributionCode->setFromRef('#/$defs/EmployeeContribution');
        $properties->electedEmployeePremiumContributionAmount = Schema::number();
        $properties->electedEmployerPremiumContributionAmount = Schema::number();
        $properties->electedTotalPlanPremiumAmount = Schema::number();
        $properties->electedCoverageInsured = Schema::arr();
        $properties->electedCoverageInsured->items = DefsCoverageInsured::schema();
        $properties->electedCoverageInsured->minItems = 0;
        $properties->electedCoverageInsured->defs = (object)[
            'CoverageInsured' => (object)[
                'required' => [
                    'insuredPartyID',
                    'primaryInsuredIndicator',
                    'insuredCoverageEffectiveDate',
                ],
                'properties' => (object)[
                    'insuredPartyID' => (object)[
                        'type' => 'string',
                    ],
                    'primaryInsuredIndicator' => (object)[
                        'type' => 'boolean',
                    ],
                    'tobaccoUseIndicator' => (object)[
                        'type' => 'boolean',
                    ],
                    'insuredCoverageEffectiveDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                    'insuredCoverageTerminationDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                    'provider' => (object)[
                        '$ref' => '#/$defs/Provider',
                    ],
                ],
                'type' => 'object',
            ],
            'Provider' => (object)[
                'properties' => (object)[
                    'providerIdentificationNumberText' => (object)[
                        'type' => 'string',
                    ],
                    'providerName' => (object)[
                        'type' => 'string',
                    ],
                    'existingPatientIndicator' => (object)[
                        'type' => 'boolean',
                    ],
                ],
                'type' => 'object',
            ],
        ];
        $properties->electedCoverageRider = Schema::arr();
        $properties->electedCoverageRider->items = DefsCoverageRider::schema();
        $properties->electedCoverageRider->minItems = 0;
        $properties->electedCoverageRider->defs = (object)[
            'CoverageRider' => (object)[
                'required' => [
                    'coverageRiderID',
                    'riderIdentifier',
                ],
                'properties' => (object)[
                    'coverageRiderID' => (object)[
                        'type' => 'string',
                    ],
                    'riderIdentifier' => (object)[
                        'type' => 'string',
                    ],
                    'riderName' => (object)[
                        'type' => 'string',
                    ],
                    'coverageTierCode' => (object)[
                        '$ref' => '#/$defs/CoverageTier',
                    ],
                    'benefitAmount' => (object)[
                        'type' => 'number',
                    ],
                    'riderUnitQuantity' => (object)[
                        'type' => 'number',
                    ],
                    'riderOptionIdentifier' => (object)[
                        'type' => 'string',
                    ],
                    'preTaxCode' => (object)[
                        '$ref' => '#/$defs/PreTax',
                    ],
                    'employeePremiumContributionAmount' => (object)[
                        'type' => 'number',
                    ],
                    'employerPremiumContributionAmount' => (object)[
                        'type' => 'number',
                    ],
                    'riderEffectiveDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                    'riderTerminationDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                ],
                'type' => 'object',
            ],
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
        $ownerSchema->type = Schema::OBJECT;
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
            'BenefitCalculationMethod' => (object)[
                'enum' => [
                    'FlatAmount',
                    'MultipleOfSalary',
                    'Percentage',
                ],
                'type' => 'string',
            ],
            'EmployeeContribution' => (object)[
                'enum' => [
                    'EmployeePaid',
                    'EmployeePartial',
                    'EmployerPaid',
                ],
                'type' => 'string',
            ],
            'CoverageInsured' => (object)[
                'required' => [
                    'insuredPartyID',
                    'primaryInsuredIndicator',
                    'insuredCoverageEffectiveDate',
                ],
                'properties' => (object)[
                    'insuredPartyID' => (object)[
                        'type' => 'string',
                    ],
                    'primaryInsuredIndicator' => (object)[
                        'type' => 'boolean',
                    ],
                    'tobaccoUseIndicator' => (object)[
                        'type' => 'boolean',
                    ],
                    'insuredCoverageEffectiveDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                    'insuredCoverageTerminationDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                    'provider' => (object)[
                        '$ref' => '#/$defs/Provider',
                    ],
                ],
                'type' => 'object',
            ],
            'Provider' => (object)[
                'properties' => (object)[
                    'providerIdentificationNumberText' => (object)[
                        'type' => 'string',
                    ],
                    'providerName' => (object)[
                        'type' => 'string',
                    ],
                    'existingPatientIndicator' => (object)[
                        'type' => 'boolean',
                    ],
                ],
                'type' => 'object',
            ],
            'CoverageRider' => (object)[
                'required' => [
                    'coverageRiderID',
                    'riderIdentifier',
                ],
                'properties' => (object)[
                    'coverageRiderID' => (object)[
                        'type' => 'string',
                    ],
                    'riderIdentifier' => (object)[
                        'type' => 'string',
                    ],
                    'riderName' => (object)[
                        'type' => 'string',
                    ],
                    'coverageTierCode' => (object)[
                        '$ref' => '#/$defs/CoverageTier',
                    ],
                    'benefitAmount' => (object)[
                        'type' => 'number',
                    ],
                    'riderUnitQuantity' => (object)[
                        'type' => 'number',
                    ],
                    'riderOptionIdentifier' => (object)[
                        'type' => 'string',
                    ],
                    'preTaxCode' => (object)[
                        '$ref' => '#/$defs/PreTax',
                    ],
                    'employeePremiumContributionAmount' => (object)[
                        'type' => 'number',
                    ],
                    'employerPremiumContributionAmount' => (object)[
                        'type' => 'number',
                    ],
                    'riderEffectiveDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                    'riderTerminationDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                ],
                'type' => 'object',
            ],
            'PreTax' => (object)[
                'enum' => [
                    'PostTax',
                    'PreTax',
                ],
                'type' => 'string',
            ],
        ];
        $ownerSchema->setFromRef('#/$defs/ElectedCoverage');
    }

    /**
     * @param string $electedCoverageTierCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setElectedCoverageTierCode($electedCoverageTierCode)
    {
        $this->electedCoverageTierCode = $electedCoverageTierCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $electedBenefitCalculationMethodCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setElectedBenefitCalculationMethodCode($electedBenefitCalculationMethodCode)
    {
        $this->electedBenefitCalculationMethodCode = $electedBenefitCalculationMethodCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $electedBenefitAmount
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setElectedBenefitAmount($electedBenefitAmount)
    {
        $this->electedBenefitAmount = $electedBenefitAmount;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $electedBenefitFactor
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setElectedBenefitFactor($electedBenefitFactor)
    {
        $this->electedBenefitFactor = $electedBenefitFactor;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $electedEmployeeContributionCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setElectedEmployeeContributionCode($electedEmployeeContributionCode)
    {
        $this->electedEmployeeContributionCode = $electedEmployeeContributionCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $electedEmployeePremiumContributionAmount
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setElectedEmployeePremiumContributionAmount($electedEmployeePremiumContributionAmount)
    {
        $this->electedEmployeePremiumContributionAmount = $electedEmployeePremiumContributionAmount;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $electedEmployerPremiumContributionAmount
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setElectedEmployerPremiumContributionAmount($electedEmployerPremiumContributionAmount)
    {
        $this->electedEmployerPremiumContributionAmount = $electedEmployerPremiumContributionAmount;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $electedTotalPlanPremiumAmount
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setElectedTotalPlanPremiumAmount($electedTotalPlanPremiumAmount)
    {
        $this->electedTotalPlanPremiumAmount = $electedTotalPlanPremiumAmount;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param DefsCoverageInsured[]|array $electedCoverageInsured
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setElectedCoverageInsured($electedCoverageInsured)
    {
        $this->electedCoverageInsured = $electedCoverageInsured;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param DefsCoverageRider[]|array $electedCoverageRider
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setElectedCoverageRider($electedCoverageRider)
    {
        $this->electedCoverageRider = $electedCoverageRider;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}