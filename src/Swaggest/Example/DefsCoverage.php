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
 * Built from #/$defs/Coverage
 */
class DefsCoverage extends ClassStructure
{
    const ACCIDENT = 'Accident';

    const A_D_D = 'AD&D';

    const CANCER = 'Cancer';

    const CRITICAL_ILLNESS = 'CriticalIllness';

    const DENTAL = 'Dental';

    const HOSPITAL = 'Hospital';

    const LIFE = 'Life';

    const LIFESTYLE_BENEFITS = 'LifestyleBenefits';

    const LTD = 'LTD';

    const MEDICAL = 'Medical';

    const PFL = 'PFL';

    const PHARMACY = 'Pharmacy';

    const STD = 'STD';

    const SAVINGS_SPENDING_ACCOUNTS = 'SavingsSpendingAccounts';

    const STATE_DI = 'StateDI';

    const VISION = 'Vision';

    const WELLNESS = 'Wellness';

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

    const DIRECT_BILL = 'DirectBill';

    const PAYROLL_DEDUCTION = 'PayrollDeduction';

    const POST_TAX = 'PostTax';

    const PRE_TAX = 'PreTax';

    /** @var string */
    public $coverageID;

    /** @var string */
    public $groupPolicyNumber;

    /** @var string */
    public $individualPolicyNumber;

    /** @var string */
    public $productTypeCode;

    /** @var string */
    public $benefitPlanIdentifier;

    /** @var string */
    public $benefitClassIdentifier;

    /** @var string */
    public $benefitSubClassIdentifier;

    /** @var string */
    public $billGroupIdentifier;

    /** @var string */
    public $billSubGroupIdentifier;

    /** @var string */
    public $claimGroupIdentifier;

    /** @var string */
    public $claimSubGroupIdentifier;

    /** @var string */
    public $originalCoverageEffectiveDate;

    /** @var string */
    public $coverageEffectiveDate;

    /** @var string */
    public $coverageTerminationDate;

    /** @var string */
    public $coverageTierCode;

    /** @var string */
    public $benefitCalculationMethodCode;

    /** @var float */
    public $benefitAmount;

    /** @var float */
    public $benefitFactor;

    /** @var string */
    public $employeeContributionCode;

    /** @var float */
    public $employeePremiumContributionAmount;

    /** @var float */
    public $employerPremiumContributionAmount;

    /** @var float */
    public $totalPlanPremiumAmount;

    /** @var float */
    public $benefitEarningsAmount;

    /** @var string */
    public $benefitEarningsEffectiveDate;

    /** @var int */
    public $benefitModeQuantity;

    /** @var string */
    public $paymentMethodCode;

    /** @var int */
    public $premiumModeQuantity;

    /** @var string */
    public $preTaxCode;

    /** @var int */
    public $issueAgeQuantity;

    /** @var bool */
    public $tobaccoUseIndicator;

    /** @var bool */
    public $takeOverCoverageIndicator;

    /** @var string */
    public $enrollerProducerPartyID;

    /** @var string */
    public $beneficiaryGroupID;

    /** @var string */
    public $carrierID;

    /** @var DefsElectedCoverage */
    public $electedCoverage;

    /** @var DefsCoverageInsured[]|array */
    public $coverageInsured;

    /** @var string[]|array */
    public $coverageEventID;

    /** @var DefsCoverageQuestionAnswer[]|array */
    public $coverageQuestionAnswer;

    /** @var DefsCoverageDeduction[]|array */
    public $coverageDeduction;

    /** @var DefsCoverageRider[]|array */
    public $coverageRider;

    /** @var DefsCoverageCompensationSplit[]|array */
    public $coverageCommissionSplit;

    /** @var string */
    public $signatureDate;

    /** @var string */
    public $coverageTransactionDate;

    /** @var bool */
    public $cobraIndicator;

    /** @var string */
    public $enrollmentInformationID;

    /** @var DefsCoverageChange */
    public $coverageChange;

    /** @var DefsCoverageContribution */
    public $coverageContribution;

    /** @var string */
    public $cobraEffectiveDate;

    /** @var string */
    public $cobraPaidThroughDate;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->coverageID = Schema::string();
        $properties->groupPolicyNumber = Schema::string();
        $properties->individualPolicyNumber = Schema::string();
        $properties->productTypeCode = Schema::string();
        $properties->productTypeCode->enum = array(
            self::ACCIDENT,
            self::A_D_D,
            self::CANCER,
            self::CRITICAL_ILLNESS,
            self::DENTAL,
            self::HOSPITAL,
            self::LIFE,
            self::LIFESTYLE_BENEFITS,
            self::LTD,
            self::MEDICAL,
            self::PFL,
            self::PHARMACY,
            self::STD,
            self::SAVINGS_SPENDING_ACCOUNTS,
            self::STATE_DI,
            self::VISION,
            self::WELLNESS,
        );
        $properties->productTypeCode->setFromRef('#/$defs/ProductType');
        $properties->benefitPlanIdentifier = Schema::string();
        $properties->benefitClassIdentifier = Schema::string();
        $properties->benefitSubClassIdentifier = Schema::string();
        $properties->billGroupIdentifier = Schema::string();
        $properties->billSubGroupIdentifier = Schema::string();
        $properties->claimGroupIdentifier = Schema::string();
        $properties->claimSubGroupIdentifier = Schema::string();
        $properties->originalCoverageEffectiveDate = Schema::string();
        $properties->originalCoverageEffectiveDate->format = "date";
        $properties->coverageEffectiveDate = Schema::string();
        $properties->coverageEffectiveDate->format = "date";
        $properties->coverageTerminationDate = Schema::string();
        $properties->coverageTerminationDate->format = "date";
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
        $properties->benefitCalculationMethodCode = Schema::string();
        $properties->benefitCalculationMethodCode->enum = array(
            self::FLAT_AMOUNT,
            self::MULTIPLE_OF_SALARY,
            self::PERCENTAGE,
        );
        $properties->benefitCalculationMethodCode->setFromRef('#/$defs/BenefitCalculationMethod');
        $properties->benefitAmount = Schema::number();
        $properties->benefitFactor = Schema::number();
        $properties->employeeContributionCode = Schema::string();
        $properties->employeeContributionCode->enum = array(
            self::EMPLOYEE_PAID,
            self::EMPLOYEE_PARTIAL,
            self::EMPLOYER_PAID,
        );
        $properties->employeeContributionCode->setFromRef('#/$defs/EmployeeContribution');
        $properties->employeePremiumContributionAmount = Schema::number();
        $properties->employerPremiumContributionAmount = Schema::number();
        $properties->totalPlanPremiumAmount = Schema::number();
        $properties->benefitEarningsAmount = Schema::number();
        $properties->benefitEarningsEffectiveDate = Schema::string();
        $properties->benefitEarningsEffectiveDate->format = "date";
        $properties->benefitModeQuantity = Schema::integer();
        $properties->paymentMethodCode = Schema::string();
        $properties->paymentMethodCode->enum = array(
            self::DIRECT_BILL,
            self::PAYROLL_DEDUCTION,
        );
        $properties->paymentMethodCode->setFromRef('#/$defs/PaymentMethod');
        $properties->premiumModeQuantity = Schema::integer();
        $properties->preTaxCode = Schema::string();
        $properties->preTaxCode->enum = array(
            self::POST_TAX,
            self::PRE_TAX,
        );
        $properties->preTaxCode->setFromRef('#/$defs/PreTax');
        $properties->issueAgeQuantity = Schema::integer();
        $properties->tobaccoUseIndicator = Schema::boolean();
        $properties->takeOverCoverageIndicator = Schema::boolean();
        $properties->enrollerProducerPartyID = Schema::string();
        $properties->beneficiaryGroupID = Schema::string();
        $properties->carrierID = Schema::string();
        $properties->electedCoverage = DefsElectedCoverage::schema();
        $properties->coverageInsured = Schema::arr();
        $properties->coverageInsured->items = DefsCoverageInsured::schema();
        $properties->coverageInsured->minItems = 1;
        $properties->coverageInsured->defs = (object)[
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
        $properties->coverageEventID = Schema::arr();
        $properties->coverageEventID->items = Schema::string();
        $properties->coverageEventID->minItems = 0;
        $properties->coverageQuestionAnswer = Schema::arr();
        $properties->coverageQuestionAnswer->items = DefsCoverageQuestionAnswer::schema();
        $properties->coverageQuestionAnswer->minItems = 0;
        $properties->coverageQuestionAnswer->defs = (object)[
            'CoverageQuestionAnswer' => (object)[
                'required' => [
                    'coverageQuestionAnswerID',
                    'questionIdentifier',
                    'answerPartyID',
                ],
                'properties' => (object)[
                    'coverageQuestionAnswerID' => (object)[
                        'type' => 'string',
                    ],
                    'questionIdentifier' => (object)[
                        'type' => 'string',
                    ],
                    'answerIndicator' => (object)[
                        'type' => 'boolean',
                    ],
                    'answerText' => (object)[
                        'type' => 'string',
                    ],
                    'answerPartyID' => (object)[
                        'type' => 'string',
                    ],
                    'coverageRiderID' => (object)[
                        'type' => 'string',
                    ],
                ],
                'type' => 'object',
            ],
        ];
        $properties->coverageDeduction = Schema::arr();
        $properties->coverageDeduction->items = DefsCoverageDeduction::schema();
        $properties->coverageDeduction->minItems = 0;
        $properties->coverageDeduction->defs = (object)[
            'CoverageDeduction' => (object)[
                'properties' => (object)[
                    'deductionTypeCode' => (object)[
                        'enum' => [
                            'Medical',
                            'Dental',
                            'Vision',
                            'AdoptiveAssistance',
                            'AccidentalDeath&Dismemberment',
                            'DependentCareAssistance',
                            'Disability',
                            'FreeForm',
                            'Health',
                            'Hospitalization',
                            'LegalServices',
                            'Life',
                            'LocalityTax',
                            'RemimbursementHealthcareExpenses',
                            'PensionContribution',
                            'StateIncomeTax',
                            'StateLeaveContribution',
                            'SupplementalLife',
                            'UnemploymentTax',
                            '401(k)',
                            'Multiple401K',
                        ],
                        'type' => 'string',
                    ],
                    'deductionAmount' => (object)[
                        'type' => 'number',
                    ],
                    'deductionFrequencyQuantity' => (object)[
                        'type' => 'integer',
                    ],
                    'deductionTypeFreeFormValueString' => (object)[
                        'type' => 'string',
                    ],
                    'deductionTypeStateProvinceCode' => (object)[
                        '$ref' => '#/$defs/StateProvince',
                    ],
                    'deductionTypePreTaxCode' => (object)[
                        '$ref' => '#/$defs/PreTax',
                    ],
                ],
                'type' => 'object',
            ],
            'StateProvince' => (object)[
                'enum' => [
                    'AL',
                    'AK',
                    'AZ',
                    'AR',
                    'CA',
                    'CO',
                    'CT',
                    'DE',
                    'FL',
                    'GA',
                    'HI',
                    'ID',
                    'IL',
                    'IN',
                    'IA',
                    'KS',
                    'KY',
                    'LA',
                    'ME',
                    'MD',
                    'MA',
                    'MI',
                    'MN',
                    'MS',
                    'MO',
                    'MT',
                    'NE',
                    'NV',
                    'NH',
                    'NJ',
                    'NM',
                    'NY',
                    'NC',
                    'ND',
                    'OH',
                    'OK',
                    'OR',
                    'PA',
                    'RI',
                    'SC',
                    'SD',
                    'TN',
                    'TX',
                    'UT',
                    'VT',
                    'VA',
                    'WA',
                    'WV',
                    'WI',
                    'WY',
                    'DC',
                    'AS',
                    'GU',
                    'MP',
                    'PR',
                    'UM',
                    'VI',
                    'AB',
                    'BC',
                    'MB',
                    'NB',
                    'NL',
                    'NS',
                    'ON',
                    'PE',
                    'QC',
                    'SK',
                    'NT',
                    'NU',
                    'YT',
                    'AG',
                    'BS',
                    'CM',
                    'CS',
                    'CH',
                    'CL',
                    'DF',
                    'DG',
                    'GT',
                    'GR',
                    'HG',
                    'JA',
                    'EM',
                    'NA',
                    'OA',
                    'PU',
                    'QT',
                    'QR',
                    'SL',
                    'SI',
                    'SO',
                    'TB',
                    'TM',
                    'TL',
                    'VE',
                    'YU',
                    'ZA',
                    'AA',
                    'AE',
                    'AP',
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
        $properties->coverageRider = Schema::arr();
        $properties->coverageRider->items = DefsCoverageRider::schema();
        $properties->coverageRider->minItems = 0;
        $properties->coverageRider->defs = (object)[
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
        $properties->coverageCommissionSplit = Schema::arr();
        $properties->coverageCommissionSplit->items = DefsCoverageCompensationSplit::schema();
        $properties->coverageCommissionSplit->minItems = 0;
        $properties->coverageCommissionSplit->defs = (object)[
            'CoverageCompensationSplit' => (object)[
                'required' => [
                    'carrierProducerNumberID',
                    'compensationSplitPercent',
                ],
                'properties' => (object)[
                    'carrierProducerNumberID' => (object)[
                        'type' => 'string',
                    ],
                    'compensationSplitPercent' => (object)[
                        'type' => 'number',
                    ],
                ],
                'type' => 'object',
            ],
        ];
        $properties->signatureDate = Schema::string();
        $properties->signatureDate->format = "date";
        $properties->coverageTransactionDate = Schema::string();
        $properties->coverageTransactionDate->format = "date";
        $properties->cobraIndicator = Schema::boolean();
        $properties->enrollmentInformationID = Schema::string();
        $properties->coverageChange = DefsCoverageChange::schema();
        $properties->coverageContribution = DefsCoverageContribution::schema();
        $properties->cobraEffectiveDate = Schema::string();
        $properties->cobraEffectiveDate->format = "date";
        $properties->cobraPaidThroughDate = Schema::string();
        $properties->cobraPaidThroughDate->format = "date";
        $ownerSchema->type = Schema::OBJECT;
        $ownerSchema->required = array(
            self::names()->coverageID,
            self::names()->coverageEffectiveDate,
            self::names()->carrierID,
            self::names()->coverageInsured,
        );
        $ownerSchema->defs = (object)[
            'ProductType' => (object)[
                'enum' => [
                    'Accident',
                    'AD&D',
                    'Cancer',
                    'CriticalIllness',
                    'Dental',
                    'Hospital',
                    'Life',
                    'LifestyleBenefits',
                    'LTD',
                    'Medical',
                    'PFL',
                    'Pharmacy',
                    'STD',
                    'SavingsSpendingAccounts',
                    'StateDI',
                    'Vision',
                    'Wellness',
                ],
                'type' => 'string',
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
            'PaymentMethod' => (object)[
                'enum' => [
                    'DirectBill',
                    'PayrollDeduction',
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
            'ElectedCoverage' => (object)[
                'properties' => (object)[
                    'electedCoverageTierCode' => (object)[
                        '$ref' => '#/$defs/CoverageTier',
                    ],
                    'electedBenefitCalculationMethodCode' => (object)[
                        '$ref' => '#/$defs/BenefitCalculationMethod',
                    ],
                    'electedBenefitAmount' => (object)[
                        'type' => 'number',
                    ],
                    'electedBenefitFactor' => (object)[
                        'type' => 'number',
                    ],
                    'electedEmployeeContributionCode' => (object)[
                        '$ref' => '#/$defs/EmployeeContribution',
                    ],
                    'electedEmployeePremiumContributionAmount' => (object)[
                        'type' => 'number',
                    ],
                    'electedEmployerPremiumContributionAmount' => (object)[
                        'type' => 'number',
                    ],
                    'electedTotalPlanPremiumAmount' => (object)[
                        'type' => 'number',
                    ],
                    'electedCoverageInsured' => (object)[
                        'items' => (object)[
                            '$ref' => '#/$defs/CoverageInsured',
                        ],
                        'minItems' => 0,
                        'type' => 'array',
                    ],
                    'electedCoverageRider' => (object)[
                        'items' => (object)[
                            '$ref' => '#/$defs/CoverageRider',
                        ],
                        'minItems' => 0,
                        'type' => 'array',
                    ],
                ],
                'type' => 'object',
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
            'CoverageQuestionAnswer' => (object)[
                'required' => [
                    'coverageQuestionAnswerID',
                    'questionIdentifier',
                    'answerPartyID',
                ],
                'properties' => (object)[
                    'coverageQuestionAnswerID' => (object)[
                        'type' => 'string',
                    ],
                    'questionIdentifier' => (object)[
                        'type' => 'string',
                    ],
                    'answerIndicator' => (object)[
                        'type' => 'boolean',
                    ],
                    'answerText' => (object)[
                        'type' => 'string',
                    ],
                    'answerPartyID' => (object)[
                        'type' => 'string',
                    ],
                    'coverageRiderID' => (object)[
                        'type' => 'string',
                    ],
                ],
                'type' => 'object',
            ],
            'CoverageDeduction' => (object)[
                'properties' => (object)[
                    'deductionTypeCode' => (object)[
                        'enum' => [
                            'Medical',
                            'Dental',
                            'Vision',
                            'AdoptiveAssistance',
                            'AccidentalDeath&Dismemberment',
                            'DependentCareAssistance',
                            'Disability',
                            'FreeForm',
                            'Health',
                            'Hospitalization',
                            'LegalServices',
                            'Life',
                            'LocalityTax',
                            'RemimbursementHealthcareExpenses',
                            'PensionContribution',
                            'StateIncomeTax',
                            'StateLeaveContribution',
                            'SupplementalLife',
                            'UnemploymentTax',
                            '401(k)',
                            'Multiple401K',
                        ],
                        'type' => 'string',
                    ],
                    'deductionAmount' => (object)[
                        'type' => 'number',
                    ],
                    'deductionFrequencyQuantity' => (object)[
                        'type' => 'integer',
                    ],
                    'deductionTypeFreeFormValueString' => (object)[
                        'type' => 'string',
                    ],
                    'deductionTypeStateProvinceCode' => (object)[
                        '$ref' => '#/$defs/StateProvince',
                    ],
                    'deductionTypePreTaxCode' => (object)[
                        '$ref' => '#/$defs/PreTax',
                    ],
                ],
                'type' => 'object',
            ],
            'StateProvince' => (object)[
                'enum' => [
                    'AL',
                    'AK',
                    'AZ',
                    'AR',
                    'CA',
                    'CO',
                    'CT',
                    'DE',
                    'FL',
                    'GA',
                    'HI',
                    'ID',
                    'IL',
                    'IN',
                    'IA',
                    'KS',
                    'KY',
                    'LA',
                    'ME',
                    'MD',
                    'MA',
                    'MI',
                    'MN',
                    'MS',
                    'MO',
                    'MT',
                    'NE',
                    'NV',
                    'NH',
                    'NJ',
                    'NM',
                    'NY',
                    'NC',
                    'ND',
                    'OH',
                    'OK',
                    'OR',
                    'PA',
                    'RI',
                    'SC',
                    'SD',
                    'TN',
                    'TX',
                    'UT',
                    'VT',
                    'VA',
                    'WA',
                    'WV',
                    'WI',
                    'WY',
                    'DC',
                    'AS',
                    'GU',
                    'MP',
                    'PR',
                    'UM',
                    'VI',
                    'AB',
                    'BC',
                    'MB',
                    'NB',
                    'NL',
                    'NS',
                    'ON',
                    'PE',
                    'QC',
                    'SK',
                    'NT',
                    'NU',
                    'YT',
                    'AG',
                    'BS',
                    'CM',
                    'CS',
                    'CH',
                    'CL',
                    'DF',
                    'DG',
                    'GT',
                    'GR',
                    'HG',
                    'JA',
                    'EM',
                    'NA',
                    'OA',
                    'PU',
                    'QT',
                    'QR',
                    'SL',
                    'SI',
                    'SO',
                    'TB',
                    'TM',
                    'TL',
                    'VE',
                    'YU',
                    'ZA',
                    'AA',
                    'AE',
                    'AP',
                ],
                'type' => 'string',
            ],
            'CoverageCompensationSplit' => (object)[
                'required' => [
                    'carrierProducerNumberID',
                    'compensationSplitPercent',
                ],
                'properties' => (object)[
                    'carrierProducerNumberID' => (object)[
                        'type' => 'string',
                    ],
                    'compensationSplitPercent' => (object)[
                        'type' => 'number',
                    ],
                ],
                'type' => 'object',
            ],
            'CoverageChange' => (object)[
                'properties' => (object)[
                    'changeCoverageTierCode' => (object)[
                        '$ref' => '#/$defs/CoverageTier',
                    ],
                    'changeBenefitCalculationMethodCode' => (object)[
                        '$ref' => '#/$defs/BenefitCalculationMethod',
                    ],
                    'changeBenefitAmount' => (object)[
                        'type' => 'number',
                    ],
                    'changeBenefitFactor' => (object)[
                        'type' => 'number',
                    ],
                    'changeEmployeeContributionCode' => (object)[
                        '$ref' => '#/$defs/EmployeeContribution',
                    ],
                    'changeEmployeePremiumContributionAmount' => (object)[
                        'type' => 'number',
                    ],
                    'changeEmployerPremiumContributionAmount' => (object)[
                        'type' => 'number',
                    ],
                    'changeTotalPlanPremiumAmount' => (object)[
                        'type' => 'number',
                    ],
                    'priorCoverageTierCode' => (object)[
                        '$ref' => '#/$defs/CoverageTier',
                    ],
                    'priorBenefitCalculationMethodCode' => (object)[
                        '$ref' => '#/$defs/BenefitCalculationMethod',
                    ],
                    'priorBenefitAmount' => (object)[
                        'type' => 'number',
                    ],
                    'priorBenefitFactor' => (object)[
                        'type' => 'number',
                    ],
                    'priorEmployeeContributionCode' => (object)[
                        '$ref' => '#/$defs/EmployeeContribution',
                    ],
                    'priorEmployeePremiumContributionAmount' => (object)[
                        'type' => 'number',
                    ],
                    'priorEmployerPremiumContributionAmount' => (object)[
                        'type' => 'number',
                    ],
                    'priorTotalPlanPremiumAmount' => (object)[
                        'type' => 'number',
                    ],
                    'priorCoverageInsured' => (object)[
                        'items' => (object)[
                            '$ref' => '#/$defs/CoverageInsured',
                        ],
                        'minItems' => 0,
                        'type' => 'array',
                    ],
                    'priorCoverageRider' => (object)[
                        'items' => (object)[
                            '$ref' => '#/$defs/CoverageRider',
                        ],
                        'minItems' => 0,
                        'type' => 'array',
                    ],
                ],
                'type' => 'object',
            ],
            'CoverageContribution' => (object)[
                'properties' => (object)[
                    'contributionLimitTypeCode' => (object)[
                        '$ref' => '#/$defs/ContributionLimitType',
                    ],
                    'planYearEmployeeContributionAmount' => (object)[
                        'type' => 'number',
                    ],
                    'planYearEmployerContributionAmount' => (object)[
                        'type' => 'number',
                    ],
                    'toDateEmployeeContributionAmount' => (object)[
                        'type' => 'number',
                    ],
                    'toDateEmployerContributionAmount' => (object)[
                        'type' => 'number',
                    ],
                    'contributionsRemainingQuantity' => (object)[
                        'type' => 'integer',
                    ],
                ],
                'type' => 'object',
            ],
            'ContributionLimitType' => (object)[
                'enum' => [
                    'Single',
                    'Family',
                ],
                'type' => 'string',
            ],
        ];
        $ownerSchema->setFromRef('#/$defs/Coverage');
    }

    /**
     * @param string $coverageID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCoverageID($coverageID)
    {
        $this->coverageID = $coverageID;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $groupPolicyNumber
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setGroupPolicyNumber($groupPolicyNumber)
    {
        $this->groupPolicyNumber = $groupPolicyNumber;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $individualPolicyNumber
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setIndividualPolicyNumber($individualPolicyNumber)
    {
        $this->individualPolicyNumber = $individualPolicyNumber;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $productTypeCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setProductTypeCode($productTypeCode)
    {
        $this->productTypeCode = $productTypeCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $benefitPlanIdentifier
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setBenefitPlanIdentifier($benefitPlanIdentifier)
    {
        $this->benefitPlanIdentifier = $benefitPlanIdentifier;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $benefitClassIdentifier
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setBenefitClassIdentifier($benefitClassIdentifier)
    {
        $this->benefitClassIdentifier = $benefitClassIdentifier;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $benefitSubClassIdentifier
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setBenefitSubClassIdentifier($benefitSubClassIdentifier)
    {
        $this->benefitSubClassIdentifier = $benefitSubClassIdentifier;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $billGroupIdentifier
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setBillGroupIdentifier($billGroupIdentifier)
    {
        $this->billGroupIdentifier = $billGroupIdentifier;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $billSubGroupIdentifier
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setBillSubGroupIdentifier($billSubGroupIdentifier)
    {
        $this->billSubGroupIdentifier = $billSubGroupIdentifier;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $claimGroupIdentifier
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setClaimGroupIdentifier($claimGroupIdentifier)
    {
        $this->claimGroupIdentifier = $claimGroupIdentifier;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $claimSubGroupIdentifier
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setClaimSubGroupIdentifier($claimSubGroupIdentifier)
    {
        $this->claimSubGroupIdentifier = $claimSubGroupIdentifier;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $originalCoverageEffectiveDate
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setOriginalCoverageEffectiveDate($originalCoverageEffectiveDate)
    {
        $this->originalCoverageEffectiveDate = $originalCoverageEffectiveDate;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $coverageEffectiveDate
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCoverageEffectiveDate($coverageEffectiveDate)
    {
        $this->coverageEffectiveDate = $coverageEffectiveDate;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $coverageTerminationDate
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCoverageTerminationDate($coverageTerminationDate)
    {
        $this->coverageTerminationDate = $coverageTerminationDate;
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
     * @param string $benefitCalculationMethodCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setBenefitCalculationMethodCode($benefitCalculationMethodCode)
    {
        $this->benefitCalculationMethodCode = $benefitCalculationMethodCode;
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
     * @param float $benefitFactor
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setBenefitFactor($benefitFactor)
    {
        $this->benefitFactor = $benefitFactor;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $employeeContributionCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setEmployeeContributionCode($employeeContributionCode)
    {
        $this->employeeContributionCode = $employeeContributionCode;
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
     * @param float $totalPlanPremiumAmount
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setTotalPlanPremiumAmount($totalPlanPremiumAmount)
    {
        $this->totalPlanPremiumAmount = $totalPlanPremiumAmount;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $benefitEarningsAmount
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setBenefitEarningsAmount($benefitEarningsAmount)
    {
        $this->benefitEarningsAmount = $benefitEarningsAmount;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $benefitEarningsEffectiveDate
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setBenefitEarningsEffectiveDate($benefitEarningsEffectiveDate)
    {
        $this->benefitEarningsEffectiveDate = $benefitEarningsEffectiveDate;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param int $benefitModeQuantity
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setBenefitModeQuantity($benefitModeQuantity)
    {
        $this->benefitModeQuantity = $benefitModeQuantity;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $paymentMethodCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setPaymentMethodCode($paymentMethodCode)
    {
        $this->paymentMethodCode = $paymentMethodCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param int $premiumModeQuantity
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setPremiumModeQuantity($premiumModeQuantity)
    {
        $this->premiumModeQuantity = $premiumModeQuantity;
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
     * @param int $issueAgeQuantity
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setIssueAgeQuantity($issueAgeQuantity)
    {
        $this->issueAgeQuantity = $issueAgeQuantity;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param bool $tobaccoUseIndicator
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setTobaccoUseIndicator($tobaccoUseIndicator)
    {
        $this->tobaccoUseIndicator = $tobaccoUseIndicator;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param bool $takeOverCoverageIndicator
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setTakeOverCoverageIndicator($takeOverCoverageIndicator)
    {
        $this->takeOverCoverageIndicator = $takeOverCoverageIndicator;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $enrollerProducerPartyID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setEnrollerProducerPartyID($enrollerProducerPartyID)
    {
        $this->enrollerProducerPartyID = $enrollerProducerPartyID;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $beneficiaryGroupID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setBeneficiaryGroupID($beneficiaryGroupID)
    {
        $this->beneficiaryGroupID = $beneficiaryGroupID;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $carrierID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCarrierID($carrierID)
    {
        $this->carrierID = $carrierID;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param DefsElectedCoverage $electedCoverage
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setElectedCoverage(DefsElectedCoverage $electedCoverage)
    {
        $this->electedCoverage = $electedCoverage;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param DefsCoverageInsured[]|array $coverageInsured
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCoverageInsured($coverageInsured)
    {
        $this->coverageInsured = $coverageInsured;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string[]|array $coverageEventID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCoverageEventID($coverageEventID)
    {
        $this->coverageEventID = $coverageEventID;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param DefsCoverageQuestionAnswer[]|array $coverageQuestionAnswer
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCoverageQuestionAnswer($coverageQuestionAnswer)
    {
        $this->coverageQuestionAnswer = $coverageQuestionAnswer;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param DefsCoverageDeduction[]|array $coverageDeduction
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCoverageDeduction($coverageDeduction)
    {
        $this->coverageDeduction = $coverageDeduction;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param DefsCoverageRider[]|array $coverageRider
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCoverageRider($coverageRider)
    {
        $this->coverageRider = $coverageRider;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param DefsCoverageCompensationSplit[]|array $coverageCommissionSplit
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCoverageCommissionSplit($coverageCommissionSplit)
    {
        $this->coverageCommissionSplit = $coverageCommissionSplit;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $signatureDate
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setSignatureDate($signatureDate)
    {
        $this->signatureDate = $signatureDate;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $coverageTransactionDate
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCoverageTransactionDate($coverageTransactionDate)
    {
        $this->coverageTransactionDate = $coverageTransactionDate;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param bool $cobraIndicator
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCobraIndicator($cobraIndicator)
    {
        $this->cobraIndicator = $cobraIndicator;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $enrollmentInformationID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setEnrollmentInformationID($enrollmentInformationID)
    {
        $this->enrollmentInformationID = $enrollmentInformationID;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param DefsCoverageChange $coverageChange
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCoverageChange(DefsCoverageChange $coverageChange)
    {
        $this->coverageChange = $coverageChange;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param DefsCoverageContribution $coverageContribution
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCoverageContribution(DefsCoverageContribution $coverageContribution)
    {
        $this->coverageContribution = $coverageContribution;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $cobraEffectiveDate
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCobraEffectiveDate($cobraEffectiveDate)
    {
        $this->cobraEffectiveDate = $cobraEffectiveDate;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $cobraPaidThroughDate
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCobraPaidThroughDate($cobraPaidThroughDate)
    {
        $this->cobraPaidThroughDate = $cobraPaidThroughDate;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}