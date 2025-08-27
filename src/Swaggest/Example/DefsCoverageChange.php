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
 * Built from #/$defs/CoverageChange
 */
class DefsCoverageChange extends ClassStructure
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
    public $changeCoverageTierCode;

    /** @var string */
    public $changeBenefitCalculationMethodCode;

    /** @var float */
    public $changeBenefitAmount;

    /** @var float */
    public $changeBenefitFactor;

    /** @var string */
    public $changeEmployeeContributionCode;

    /** @var float */
    public $changeEmployeePremiumContributionAmount;

    /** @var float */
    public $changeEmployerPremiumContributionAmount;

    /** @var float */
    public $changeTotalPlanPremiumAmount;

    /** @var string */
    public $priorCoverageTierCode;

    /** @var string */
    public $priorBenefitCalculationMethodCode;

    /** @var float */
    public $priorBenefitAmount;

    /** @var float */
    public $priorBenefitFactor;

    /** @var string */
    public $priorEmployeeContributionCode;

    /** @var float */
    public $priorEmployeePremiumContributionAmount;

    /** @var float */
    public $priorEmployerPremiumContributionAmount;

    /** @var float */
    public $priorTotalPlanPremiumAmount;

    /** @var DefsCoverageInsured[]|array */
    public $priorCoverageInsured;

    /** @var DefsCoverageRider[]|array */
    public $priorCoverageRider;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->changeCoverageTierCode = Schema::string();
        $properties->changeCoverageTierCode->enum = array(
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
        $properties->changeCoverageTierCode->setFromRef('#/$defs/CoverageTier');
        $properties->changeBenefitCalculationMethodCode = Schema::string();
        $properties->changeBenefitCalculationMethodCode->enum = array(
            self::FLAT_AMOUNT,
            self::MULTIPLE_OF_SALARY,
            self::PERCENTAGE,
        );
        $properties->changeBenefitCalculationMethodCode->setFromRef('#/$defs/BenefitCalculationMethod');
        $properties->changeBenefitAmount = Schema::number();
        $properties->changeBenefitFactor = Schema::number();
        $properties->changeEmployeeContributionCode = Schema::string();
        $properties->changeEmployeeContributionCode->enum = array(
            self::EMPLOYEE_PAID,
            self::EMPLOYEE_PARTIAL,
            self::EMPLOYER_PAID,
        );
        $properties->changeEmployeeContributionCode->setFromRef('#/$defs/EmployeeContribution');
        $properties->changeEmployeePremiumContributionAmount = Schema::number();
        $properties->changeEmployerPremiumContributionAmount = Schema::number();
        $properties->changeTotalPlanPremiumAmount = Schema::number();
        $properties->priorCoverageTierCode = Schema::string();
        $properties->priorCoverageTierCode->enum = array(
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
        $properties->priorCoverageTierCode->setFromRef('#/$defs/CoverageTier');
        $properties->priorBenefitCalculationMethodCode = Schema::string();
        $properties->priorBenefitCalculationMethodCode->enum = array(
            self::FLAT_AMOUNT,
            self::MULTIPLE_OF_SALARY,
            self::PERCENTAGE,
        );
        $properties->priorBenefitCalculationMethodCode->setFromRef('#/$defs/BenefitCalculationMethod');
        $properties->priorBenefitAmount = Schema::number();
        $properties->priorBenefitFactor = Schema::number();
        $properties->priorEmployeeContributionCode = Schema::string();
        $properties->priorEmployeeContributionCode->enum = array(
            self::EMPLOYEE_PAID,
            self::EMPLOYEE_PARTIAL,
            self::EMPLOYER_PAID,
        );
        $properties->priorEmployeeContributionCode->setFromRef('#/$defs/EmployeeContribution');
        $properties->priorEmployeePremiumContributionAmount = Schema::number();
        $properties->priorEmployerPremiumContributionAmount = Schema::number();
        $properties->priorTotalPlanPremiumAmount = Schema::number();
        $properties->priorCoverageInsured = Schema::arr();
        $properties->priorCoverageInsured->items = DefsCoverageInsured::schema();
        $properties->priorCoverageInsured->minItems = 0;
        $properties->priorCoverageInsured->defs = (object)[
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
        $properties->priorCoverageRider = Schema::arr();
        $properties->priorCoverageRider->items = DefsCoverageRider::schema();
        $properties->priorCoverageRider->minItems = 0;
        $properties->priorCoverageRider->defs = (object)[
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
        $ownerSchema->setFromRef('#/$defs/CoverageChange');
    }

    /**
     * @param string $changeCoverageTierCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setChangeCoverageTierCode($changeCoverageTierCode)
    {
        $this->changeCoverageTierCode = $changeCoverageTierCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $changeBenefitCalculationMethodCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setChangeBenefitCalculationMethodCode($changeBenefitCalculationMethodCode)
    {
        $this->changeBenefitCalculationMethodCode = $changeBenefitCalculationMethodCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $changeBenefitAmount
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setChangeBenefitAmount($changeBenefitAmount)
    {
        $this->changeBenefitAmount = $changeBenefitAmount;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $changeBenefitFactor
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setChangeBenefitFactor($changeBenefitFactor)
    {
        $this->changeBenefitFactor = $changeBenefitFactor;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $changeEmployeeContributionCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setChangeEmployeeContributionCode($changeEmployeeContributionCode)
    {
        $this->changeEmployeeContributionCode = $changeEmployeeContributionCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $changeEmployeePremiumContributionAmount
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setChangeEmployeePremiumContributionAmount($changeEmployeePremiumContributionAmount)
    {
        $this->changeEmployeePremiumContributionAmount = $changeEmployeePremiumContributionAmount;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $changeEmployerPremiumContributionAmount
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setChangeEmployerPremiumContributionAmount($changeEmployerPremiumContributionAmount)
    {
        $this->changeEmployerPremiumContributionAmount = $changeEmployerPremiumContributionAmount;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $changeTotalPlanPremiumAmount
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setChangeTotalPlanPremiumAmount($changeTotalPlanPremiumAmount)
    {
        $this->changeTotalPlanPremiumAmount = $changeTotalPlanPremiumAmount;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $priorCoverageTierCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setPriorCoverageTierCode($priorCoverageTierCode)
    {
        $this->priorCoverageTierCode = $priorCoverageTierCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $priorBenefitCalculationMethodCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setPriorBenefitCalculationMethodCode($priorBenefitCalculationMethodCode)
    {
        $this->priorBenefitCalculationMethodCode = $priorBenefitCalculationMethodCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $priorBenefitAmount
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setPriorBenefitAmount($priorBenefitAmount)
    {
        $this->priorBenefitAmount = $priorBenefitAmount;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $priorBenefitFactor
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setPriorBenefitFactor($priorBenefitFactor)
    {
        $this->priorBenefitFactor = $priorBenefitFactor;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $priorEmployeeContributionCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setPriorEmployeeContributionCode($priorEmployeeContributionCode)
    {
        $this->priorEmployeeContributionCode = $priorEmployeeContributionCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $priorEmployeePremiumContributionAmount
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setPriorEmployeePremiumContributionAmount($priorEmployeePremiumContributionAmount)
    {
        $this->priorEmployeePremiumContributionAmount = $priorEmployeePremiumContributionAmount;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $priorEmployerPremiumContributionAmount
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setPriorEmployerPremiumContributionAmount($priorEmployerPremiumContributionAmount)
    {
        $this->priorEmployerPremiumContributionAmount = $priorEmployerPremiumContributionAmount;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $priorTotalPlanPremiumAmount
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setPriorTotalPlanPremiumAmount($priorTotalPlanPremiumAmount)
    {
        $this->priorTotalPlanPremiumAmount = $priorTotalPlanPremiumAmount;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param DefsCoverageInsured[]|array $priorCoverageInsured
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setPriorCoverageInsured($priorCoverageInsured)
    {
        $this->priorCoverageInsured = $priorCoverageInsured;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param DefsCoverageRider[]|array $priorCoverageRider
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setPriorCoverageRider($priorCoverageRider)
    {
        $this->priorCoverageRider = $priorCoverageRider;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}