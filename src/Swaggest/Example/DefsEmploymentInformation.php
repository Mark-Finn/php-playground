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
 * Built from #/$defs/EmploymentInformation
 */
class DefsEmploymentInformation extends ClassStructure
{
    const EXEMPT = 'Exempt';

    const NONEXEMPT = 'Nonexempt';

    const CONTRACT = 'Contract';

    const FULL_TIME = 'FullTime';

    const PART_TIME = 'PartTime';

    const PER_DIEM = 'PerDiem';

    const SEASONAL = 'Seasonal';

    const ACTIVE = 'Active';

    const LEAVE_OF_ABSENCE_PAID = 'LeaveOfAbsencePaid';

    const LEAVE_OF_ABSENCE_UNPAID = 'LeaveOfAbsenceUnpaid';

    const MILITARY_LEAVE = 'MilitaryLeave';

    const ON_DI = 'OnDI';

    const RETIREE = 'Retiree';

    const TERMINATED = 'Terminated';

    const CLIENT_TERMINATION_NOT_COBRA_ELIGIBLE = 'ClientTermination-NotCOBRAEligible';

    const CONTRACT_ENDED_NOT_COBRA_ELIGIBLE = 'ContractEnded-NotCOBRAEligible';

    const DEATH = 'Death';

    const DIRECT_HIRE_NOT_COBRA_ELIGIBLE = 'DirectHire-NotCOBRAEligible';

    const LAYOFF = 'Layoff';

    const LEAVE_OF_ABSENCE = 'LeaveOfAbsence';

    const LONG_TERM_DISABILITY = 'LongTermDisability';

    const MEDICARE_TERMINATION = 'Medicare/Termination';

    const RETIREMENT = 'Retirement';

    const SEASONAL_NOT_COBRA_ELIGIBLE = 'Seasonal-NotCOBRAEligible';

    const TERMINATION = 'Termination';

    const TERMINATION_DECLINED = 'Termination-Declined';

    const TERMINATION_DISSATISFACTION = 'Termination-Dissatisfaction';

    const TERMINATION_ELIGIBLE_FOR_REHIRE = 'Termination-EligibleForRehire';

    const TERMINATED_GROSS_MISCONDUCT = 'Terminated-GrossMisconduct';

    const TERMINATION_INELIGIBLE_FOR_REHIRE = 'Termination-IneligibleForRehire';

    const TERMINATION_INVOLUNTARY_SEPARATION = 'Termination-InvoluntarySeparation';

    const TERMINATED_JOB_ABANDONMENT = 'Terminated-JobAbandonment';

    const TERMINATION_MUTUAL = 'Termination-Mutual';

    const TERMINATED_NO_CALL_NO_SHOW = 'Terminated-NoCall/NoShow';

    const TERMINATION_NOT_COBRA_ELIGIBLE = 'Termination-NotCOBRAEligible';

    const TERMINATION_OTHER_EMPLOYMENT = 'Termination-OtherEmployment';

    const TERMINATION_PERFORMANCE = 'Termination-Performance';

    const TERMINATION_POSITION_ELIMINATED = 'Termination-PositionEliminated';

    const TERMINATION_RELOCATION = 'Termination-Relocation';

    const TERMINATION_SEVERANCE_OPTION = 'Termination-SeveranceOption';

    const TERMINATION_VOLUNTARY = 'Termination-Voluntary';

    const OTHER = 'Other';

    const AL = 'AL';

    const AK = 'AK';

    const AZ = 'AZ';

    const AR = 'AR';

    const CA = 'CA';

    const CO = 'CO';

    const CT = 'CT';

    const DE = 'DE';

    const FL = 'FL';

    const GA = 'GA';

    const HI = 'HI';

    const ID = 'ID';

    const IL = 'IL';

    const IN = 'IN';

    const IA = 'IA';

    const KS = 'KS';

    const KY = 'KY';

    const LA = 'LA';

    const ME = 'ME';

    const MD = 'MD';

    const MA = 'MA';

    const MI = 'MI';

    const MN = 'MN';

    const MS = 'MS';

    const MO = 'MO';

    const MT = 'MT';

    const NE = 'NE';

    const NV = 'NV';

    const NH = 'NH';

    const NJ = 'NJ';

    const NM = 'NM';

    const NY = 'NY';

    const NC = 'NC';

    const ND = 'ND';

    const OH = 'OH';

    const OK = 'OK';

    const _OR = 'OR';

    const PA = 'PA';

    const RI = 'RI';

    const SC = 'SC';

    const SD = 'SD';

    const TN = 'TN';

    const TX = 'TX';

    const UT = 'UT';

    const VT = 'VT';

    const VA = 'VA';

    const WA = 'WA';

    const WV = 'WV';

    const WI = 'WI';

    const WY = 'WY';

    const DC = 'DC';

    const _AS = 'AS';

    const GU = 'GU';

    const MP = 'MP';

    const PR = 'PR';

    const UM = 'UM';

    const VI = 'VI';

    const AB = 'AB';

    const BC = 'BC';

    const MB = 'MB';

    const NB = 'NB';

    const NL = 'NL';

    const NS = 'NS';

    const ON = 'ON';

    const PE = 'PE';

    const QC = 'QC';

    const SK = 'SK';

    const NT = 'NT';

    const NU = 'NU';

    const YT = 'YT';

    const AG = 'AG';

    const BS = 'BS';

    const CM = 'CM';

    const CS = 'CS';

    const CH = 'CH';

    const CL = 'CL';

    const DF = 'DF';

    const DG = 'DG';

    const GT = 'GT';

    const GR = 'GR';

    const HG = 'HG';

    const JA = 'JA';

    const EM = 'EM';

    const NA = 'NA';

    const OA = 'OA';

    const PU = 'PU';

    const QT = 'QT';

    const QR = 'QR';

    const SL = 'SL';

    const SI = 'SI';

    const SO = 'SO';

    const TB = 'TB';

    const TM = 'TM';

    const TL = 'TL';

    const VE = 'VE';

    const YU = 'YU';

    const ZA = 'ZA';

    const AA = 'AA';

    const AE = 'AE';

    const AP = 'AP';

    /** @var string */
    public $originalHireDate;

    /** @var string */
    public $mostRecentHireDate;

    /** @var string */
    public $adjustedServiceDate;

    /** @var string */
    public $exemptCode;

    /** @var string */
    public $employmentTypeCode;

    /** @var string */
    public $employmentStatusCode;

    /** @var string */
    public $terminationDate;

    /** @var string */
    public $terminationReasonCode;

    /** @var string */
    public $jobTitleText;

    /** @var string */
    public $occupationText;

    /** @var string */
    public $workLocationText;

    /** @var int */
    public $payrollDeductionFrequencyQuantity;

    /** @var int */
    public $payrollFrequencyQuantity;

    /** @var bool */
    public $unionIndicator;

    /** @var string */
    public $unionLocalName;

    /** @var string */
    public $unionLocalNumber;

    /** @var string */
    public $unionMemberNumber;

    /** @var DefsEmploymentIncome[]|array */
    public $employmentIncome;

    /** @var DefsEmploymentInformationUserDefinedCategory[]|array */
    public $employmentInformationUserDefinedCategory;

    /** @var bool */
    public $rule5075Indicator;

    /** @var string */
    public $workStateCode;

    /** @var bool */
    public $keyEmployeeIndicator;

    /** @var DefsEmploymentContact[]|array */
    public $employmentContact;

    /** @var DefsEmploymentSchedule */
    public $employmentSchedule;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->originalHireDate = Schema::string();
        $properties->originalHireDate->format = "date";
        $properties->mostRecentHireDate = Schema::string();
        $properties->mostRecentHireDate->format = "date";
        $properties->adjustedServiceDate = Schema::string();
        $properties->adjustedServiceDate->format = "date";
        $properties->exemptCode = Schema::string();
        $properties->exemptCode->enum = array(
            self::EXEMPT,
            self::NONEXEMPT,
        );
        $properties->exemptCode->setFromRef('#/$defs/Exempt');
        $properties->employmentTypeCode = Schema::string();
        $properties->employmentTypeCode->enum = array(
            self::CONTRACT,
            self::FULL_TIME,
            self::PART_TIME,
            self::PER_DIEM,
            self::SEASONAL,
        );
        $properties->employmentTypeCode->setFromRef('#/$defs/EmploymentType');
        $properties->employmentStatusCode = Schema::string();
        $properties->employmentStatusCode->enum = array(
            self::ACTIVE,
            self::LEAVE_OF_ABSENCE_PAID,
            self::LEAVE_OF_ABSENCE_UNPAID,
            self::MILITARY_LEAVE,
            self::ON_DI,
            self::RETIREE,
            self::TERMINATED,
        );
        $properties->employmentStatusCode->setFromRef('#/$defs/EmploymentStatus');
        $properties->terminationDate = Schema::string();
        $properties->terminationDate->format = "date";
        $properties->terminationReasonCode = Schema::string();
        $properties->terminationReasonCode->enum = array(
            self::CLIENT_TERMINATION_NOT_COBRA_ELIGIBLE,
            self::CONTRACT_ENDED_NOT_COBRA_ELIGIBLE,
            self::DEATH,
            self::DIRECT_HIRE_NOT_COBRA_ELIGIBLE,
            self::LAYOFF,
            self::LEAVE_OF_ABSENCE,
            self::LONG_TERM_DISABILITY,
            self::MEDICARE_TERMINATION,
            self::MILITARY_LEAVE,
            self::RETIREMENT,
            self::SEASONAL_NOT_COBRA_ELIGIBLE,
            self::TERMINATION,
            self::TERMINATION_DECLINED,
            self::TERMINATION_DISSATISFACTION,
            self::TERMINATION_ELIGIBLE_FOR_REHIRE,
            self::TERMINATED_GROSS_MISCONDUCT,
            self::TERMINATION_INELIGIBLE_FOR_REHIRE,
            self::TERMINATION_INVOLUNTARY_SEPARATION,
            self::TERMINATED_JOB_ABANDONMENT,
            self::TERMINATION_MUTUAL,
            self::TERMINATED_NO_CALL_NO_SHOW,
            self::TERMINATION_NOT_COBRA_ELIGIBLE,
            self::TERMINATION_OTHER_EMPLOYMENT,
            self::TERMINATION_PERFORMANCE,
            self::TERMINATION_POSITION_ELIMINATED,
            self::TERMINATION_RELOCATION,
            self::TERMINATION_SEVERANCE_OPTION,
            self::TERMINATION_VOLUNTARY,
            self::OTHER,
        );
        $properties->terminationReasonCode->setFromRef('#/$defs/TerminationReason');
        $properties->jobTitleText = Schema::string();
        $properties->occupationText = Schema::string();
        $properties->workLocationText = Schema::string();
        $properties->payrollDeductionFrequencyQuantity = Schema::integer();
        $properties->payrollFrequencyQuantity = Schema::integer();
        $properties->unionIndicator = Schema::boolean();
        $properties->unionLocalName = Schema::string();
        $properties->unionLocalNumber = Schema::string();
        $properties->unionMemberNumber = Schema::string();
        $properties->employmentIncome = Schema::arr();
        $properties->employmentIncome->items = DefsEmploymentIncome::schema();
        $properties->employmentIncome->minItems = 0;
        $properties->employmentIncome->defs = (object)[
            'EmploymentIncome' => (object)[
                'properties' => (object)[
                    'incomeTypeCode' => (object)[
                        '$ref' => '#/$defs/IncomeType',
                    ],
                    'incomeAmount' => (object)[
                        'type' => 'number',
                    ],
                    'incomeModeCode' => (object)[
                        'enum' => [
                            'Hourly',
                            'Annual',
                            'Monthly12PerYear',
                            'BiWeekly26PerYear',
                            'SemiMonthly24PerYear',
                            'SemiMonthly21PerYear',
                            'Weekly52PerYear',
                            'Weekly48PerYear',
                            'Quarterly',
                            'SemiAnnual',
                            '9thly',
                            '10thly',
                        ],
                        'type' => 'string',
                    ],
                    'incomeEffectiveDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                ],
                'type' => 'object',
            ],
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
        $properties->employmentInformationUserDefinedCategory = Schema::arr();
        $properties->employmentInformationUserDefinedCategory->items = DefsEmploymentInformationUserDefinedCategory::schema();
        $properties->employmentInformationUserDefinedCategory->minItems = 0;
        $properties->employmentInformationUserDefinedCategory->defs = (object)[
            'EmploymentInformationUserDefinedCategory' => (object)[
                'required' => [
                    'categoryName',
                ],
                'properties' => (object)[
                    'categoryName' => (object)[
                        'type' => 'string',
                    ],
                    'categoryValueString' => (object)[
                        'type' => 'string',
                    ],
                    'categoryTypeCode' => (object)[
                        '$ref' => '#/$defs/CategoryType',
                    ],
                ],
                'type' => 'object',
            ],
            'CategoryType' => (object)[
                'enum' => [
                    'GroupStructure',
                    'Reporting',
                ],
                'type' => 'string',
            ],
        ];
        $properties->rule5075Indicator = Schema::boolean();
        $properties->workStateCode = Schema::string();
        $properties->workStateCode->enum = array(
            self::AL,
            self::AK,
            self::AZ,
            self::AR,
            self::CA,
            self::CO,
            self::CT,
            self::DE,
            self::FL,
            self::GA,
            self::HI,
            self::ID,
            self::IL,
            self::IN,
            self::IA,
            self::KS,
            self::KY,
            self::LA,
            self::ME,
            self::MD,
            self::MA,
            self::MI,
            self::MN,
            self::MS,
            self::MO,
            self::MT,
            self::NE,
            self::NV,
            self::NH,
            self::NJ,
            self::NM,
            self::NY,
            self::NC,
            self::ND,
            self::OH,
            self::OK,
            self::_OR,
            self::PA,
            self::RI,
            self::SC,
            self::SD,
            self::TN,
            self::TX,
            self::UT,
            self::VT,
            self::VA,
            self::WA,
            self::WV,
            self::WI,
            self::WY,
            self::DC,
            self::_AS,
            self::GU,
            self::MP,
            self::PR,
            self::UM,
            self::VI,
            self::AB,
            self::BC,
            self::MB,
            self::NB,
            self::NL,
            self::NS,
            self::ON,
            self::PE,
            self::QC,
            self::SK,
            self::NT,
            self::NU,
            self::YT,
            self::AG,
            self::BS,
            self::CM,
            self::CS,
            self::CH,
            self::CL,
            self::DF,
            self::DG,
            self::GT,
            self::GR,
            self::HG,
            self::JA,
            self::EM,
            self::NA,
            self::OA,
            self::PU,
            self::QT,
            self::QR,
            self::SL,
            self::SI,
            self::SO,
            self::TB,
            self::TM,
            self::TL,
            self::VE,
            self::YU,
            self::ZA,
            self::AA,
            self::AE,
            self::AP,
        );
        $properties->workStateCode->setFromRef('#/$defs/StateProvince');
        $properties->keyEmployeeIndicator = Schema::boolean();
        $properties->employmentContact = Schema::arr();
        $properties->employmentContact->items = DefsEmploymentContact::schema();
        $properties->employmentContact->minItems = 0;
        $properties->employmentContact->defs = (object)[
            'EmploymentContact' => (object)[
                'required' => [
                    'contactTypeCode',
                    'contactName',
                ],
                'properties' => (object)[
                    'contactTypeCode' => (object)[
                        '$ref' => '#/$defs/ContactType',
                    ],
                    'contactName' => (object)[
                        '$ref' => '#/$defs/StructuredPersonName',
                    ],
                    'contactSocialSecurityNumber' => (object)[
                        'type' => 'string',
                    ],
                    'contactIdentifier' => (object)[
                        'type' => 'string',
                    ],
                    'contactEmail' => (object)[
                        'type' => 'string',
                    ],
                    'contactOrganizationName' => (object)[
                        'type' => 'string',
                    ],
                    'contactPhone' => (object)[
                        'type' => 'string',
                    ],
                ],
                'type' => 'object',
            ],
            'ContactType' => (object)[
                'enum' => [
                    'AdditionalReportingContact',
                    'BenefitsCoordinator',
                    'ReportingManager',
                    'UnionContact',
                ],
                'type' => 'string',
            ],
            'StructuredPersonName' => (object)[
                'properties' => (object)[
                    'prefixCode' => (object)[
                        '$ref' => '#/$defs/Prefix',
                    ],
                    'firstName' => (object)[
                        'type' => 'string',
                    ],
                    'middleName' => (object)[
                        'type' => 'string',
                    ],
                    'lastName' => (object)[
                        'type' => 'string',
                    ],
                    'suffixCode' => (object)[
                        '$ref' => '#/$defs/Suffix',
                    ],
                ],
                'type' => 'object',
            ],
            'Prefix' => (object)[
                'enum' => [
                    'Dr',
                    'Mr',
                    'Mrs',
                    'Ms',
                    'Rev',
                ],
                'type' => 'string',
            ],
            'Suffix' => (object)[
                'enum' => [
                    'Jr',
                    'Sr',
                    'II',
                    'III',
                    'IV',
                    'V',
                    'VI',
                    'MD',
                    'DDS',
                    'PHD',
                    'Other',
                ],
                'type' => 'string',
            ],
        ];
        $properties->employmentSchedule = DefsEmploymentSchedule::schema();
        $ownerSchema->type = Schema::OBJECT;
        $ownerSchema->required = array(
            self::names()->originalHireDate,
            self::names()->employmentTypeCode,
            self::names()->employmentStatusCode,
        );
        $ownerSchema->defs = (object)[
            'Exempt' => (object)[
                'enum' => [
                    'Exempt',
                    'Nonexempt',
                ],
                'type' => 'string',
            ],
            'EmploymentType' => (object)[
                'enum' => [
                    'Contract',
                    'FullTime',
                    'PartTime',
                    'PerDiem',
                    'Seasonal',
                ],
                'type' => 'string',
            ],
            'EmploymentStatus' => (object)[
                'enum' => [
                    'Active',
                    'LeaveOfAbsencePaid',
                    'LeaveOfAbsenceUnpaid',
                    'MilitaryLeave',
                    'OnDI',
                    'Retiree',
                    'Terminated',
                ],
                'type' => 'string',
            ],
            'TerminationReason' => (object)[
                'enum' => [
                    'ClientTermination-NotCOBRAEligible',
                    'ContractEnded-NotCOBRAEligible',
                    'Death',
                    'DirectHire-NotCOBRAEligible',
                    'Layoff',
                    'LeaveOfAbsence',
                    'LongTermDisability',
                    'Medicare/Termination',
                    'MilitaryLeave',
                    'Retirement',
                    'Seasonal-NotCOBRAEligible',
                    'Termination',
                    'Termination-Declined',
                    'Termination-Dissatisfaction',
                    'Termination-EligibleForRehire',
                    'Terminated-GrossMisconduct',
                    'Termination-IneligibleForRehire',
                    'Termination-InvoluntarySeparation',
                    'Terminated-JobAbandonment',
                    'Termination-Mutual',
                    'Terminated-NoCall/NoShow',
                    'Termination-NotCOBRAEligible',
                    'Termination-OtherEmployment',
                    'Termination-Performance',
                    'Termination-PositionEliminated',
                    'Termination-Relocation',
                    'Termination-SeveranceOption',
                    'Termination-Voluntary',
                    'Other',
                ],
                'type' => 'string',
            ],
            'EmploymentIncome' => (object)[
                'properties' => (object)[
                    'incomeTypeCode' => (object)[
                        '$ref' => '#/$defs/IncomeType',
                    ],
                    'incomeAmount' => (object)[
                        'type' => 'number',
                    ],
                    'incomeModeCode' => (object)[
                        'enum' => [
                            'Hourly',
                            'Annual',
                            'Monthly12PerYear',
                            'BiWeekly26PerYear',
                            'SemiMonthly24PerYear',
                            'SemiMonthly21PerYear',
                            'Weekly52PerYear',
                            'Weekly48PerYear',
                            'Quarterly',
                            'SemiAnnual',
                            '9thly',
                            '10thly',
                        ],
                        'type' => 'string',
                    ],
                    'incomeEffectiveDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                ],
                'type' => 'object',
            ],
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
            'EmploymentInformationUserDefinedCategory' => (object)[
                'required' => [
                    'categoryName',
                ],
                'properties' => (object)[
                    'categoryName' => (object)[
                        'type' => 'string',
                    ],
                    'categoryValueString' => (object)[
                        'type' => 'string',
                    ],
                    'categoryTypeCode' => (object)[
                        '$ref' => '#/$defs/CategoryType',
                    ],
                ],
                'type' => 'object',
            ],
            'CategoryType' => (object)[
                'enum' => [
                    'GroupStructure',
                    'Reporting',
                ],
                'type' => 'string',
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
            'EmploymentContact' => (object)[
                'required' => [
                    'contactTypeCode',
                    'contactName',
                ],
                'properties' => (object)[
                    'contactTypeCode' => (object)[
                        '$ref' => '#/$defs/ContactType',
                    ],
                    'contactName' => (object)[
                        '$ref' => '#/$defs/StructuredPersonName',
                    ],
                    'contactSocialSecurityNumber' => (object)[
                        'type' => 'string',
                    ],
                    'contactIdentifier' => (object)[
                        'type' => 'string',
                    ],
                    'contactEmail' => (object)[
                        'type' => 'string',
                    ],
                    'contactOrganizationName' => (object)[
                        'type' => 'string',
                    ],
                    'contactPhone' => (object)[
                        'type' => 'string',
                    ],
                ],
                'type' => 'object',
            ],
            'ContactType' => (object)[
                'enum' => [
                    'AdditionalReportingContact',
                    'BenefitsCoordinator',
                    'ReportingManager',
                    'UnionContact',
                ],
                'type' => 'string',
            ],
            'StructuredPersonName' => (object)[
                'properties' => (object)[
                    'prefixCode' => (object)[
                        '$ref' => '#/$defs/Prefix',
                    ],
                    'firstName' => (object)[
                        'type' => 'string',
                    ],
                    'middleName' => (object)[
                        'type' => 'string',
                    ],
                    'lastName' => (object)[
                        'type' => 'string',
                    ],
                    'suffixCode' => (object)[
                        '$ref' => '#/$defs/Suffix',
                    ],
                ],
                'type' => 'object',
            ],
            'Prefix' => (object)[
                'enum' => [
                    'Dr',
                    'Mr',
                    'Mrs',
                    'Ms',
                    'Rev',
                ],
                'type' => 'string',
            ],
            'Suffix' => (object)[
                'enum' => [
                    'Jr',
                    'Sr',
                    'II',
                    'III',
                    'IV',
                    'V',
                    'VI',
                    'MD',
                    'DDS',
                    'PHD',
                    'Other',
                ],
                'type' => 'string',
            ],
            'EmploymentSchedule' => (object)[
                'properties' => (object)[
                    'scheduledHoursQuantity' => (object)[
                        'type' => 'number',
                    ],
                    'scheduledHoursFrequencyCode' => (object)[
                        '$ref' => '#/$defs/WorkHoursFrequency',
                    ],
                    'last12MonthsWorkHoursQuantity' => (object)[
                        'type' => 'number',
                    ],
                    'perWeekWorkedHoursQuantity' => (object)[
                        'type' => 'number',
                    ],
                    'workSchedule' => (object)[
                        'items' => (object)[
                            '$ref' => '#/$defs/WorkSchedule',
                        ],
                        'minItems' => 0,
                        'type' => 'array',
                    ],
                ],
                'type' => 'object',
            ],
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
        $ownerSchema->setFromRef('#/$defs/EmploymentInformation');
    }

    /**
     * @param string $originalHireDate
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setOriginalHireDate($originalHireDate)
    {
        $this->originalHireDate = $originalHireDate;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $mostRecentHireDate
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setMostRecentHireDate($mostRecentHireDate)
    {
        $this->mostRecentHireDate = $mostRecentHireDate;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $adjustedServiceDate
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setAdjustedServiceDate($adjustedServiceDate)
    {
        $this->adjustedServiceDate = $adjustedServiceDate;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $exemptCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setExemptCode($exemptCode)
    {
        $this->exemptCode = $exemptCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $employmentTypeCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setEmploymentTypeCode($employmentTypeCode)
    {
        $this->employmentTypeCode = $employmentTypeCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $employmentStatusCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setEmploymentStatusCode($employmentStatusCode)
    {
        $this->employmentStatusCode = $employmentStatusCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $terminationDate
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setTerminationDate($terminationDate)
    {
        $this->terminationDate = $terminationDate;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $terminationReasonCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setTerminationReasonCode($terminationReasonCode)
    {
        $this->terminationReasonCode = $terminationReasonCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $jobTitleText
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setJobTitleText($jobTitleText)
    {
        $this->jobTitleText = $jobTitleText;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $occupationText
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setOccupationText($occupationText)
    {
        $this->occupationText = $occupationText;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $workLocationText
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setWorkLocationText($workLocationText)
    {
        $this->workLocationText = $workLocationText;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param int $payrollDeductionFrequencyQuantity
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setPayrollDeductionFrequencyQuantity($payrollDeductionFrequencyQuantity)
    {
        $this->payrollDeductionFrequencyQuantity = $payrollDeductionFrequencyQuantity;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param int $payrollFrequencyQuantity
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setPayrollFrequencyQuantity($payrollFrequencyQuantity)
    {
        $this->payrollFrequencyQuantity = $payrollFrequencyQuantity;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param bool $unionIndicator
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setUnionIndicator($unionIndicator)
    {
        $this->unionIndicator = $unionIndicator;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $unionLocalName
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setUnionLocalName($unionLocalName)
    {
        $this->unionLocalName = $unionLocalName;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $unionLocalNumber
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setUnionLocalNumber($unionLocalNumber)
    {
        $this->unionLocalNumber = $unionLocalNumber;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $unionMemberNumber
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setUnionMemberNumber($unionMemberNumber)
    {
        $this->unionMemberNumber = $unionMemberNumber;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param DefsEmploymentIncome[]|array $employmentIncome
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setEmploymentIncome($employmentIncome)
    {
        $this->employmentIncome = $employmentIncome;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param DefsEmploymentInformationUserDefinedCategory[]|array $employmentInformationUserDefinedCategory
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setEmploymentInformationUserDefinedCategory($employmentInformationUserDefinedCategory)
    {
        $this->employmentInformationUserDefinedCategory = $employmentInformationUserDefinedCategory;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param bool $rule5075Indicator
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setRule5075Indicator($rule5075Indicator)
    {
        $this->rule5075Indicator = $rule5075Indicator;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $workStateCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setWorkStateCode($workStateCode)
    {
        $this->workStateCode = $workStateCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param bool $keyEmployeeIndicator
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setKeyEmployeeIndicator($keyEmployeeIndicator)
    {
        $this->keyEmployeeIndicator = $keyEmployeeIndicator;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param DefsEmploymentContact[]|array $employmentContact
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setEmploymentContact($employmentContact)
    {
        $this->employmentContact = $employmentContact;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param DefsEmploymentSchedule $employmentSchedule
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setEmploymentSchedule(DefsEmploymentSchedule $employmentSchedule)
    {
        $this->employmentSchedule = $employmentSchedule;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}