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
 * LDExBEM
 * 2.0.2024.09.13
 */
class Transmission extends ClassStructure
{
    /** @var DefsTransmission */
    public $transmission;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->transmission = DefsTransmission::schema();
        $ownerSchema->type = Schema::OBJECT;
        $ownerSchema->schema = "http://json-schema.org/draft/2020-12/schema";
        $ownerSchema->title = "LDExBEM";
        $ownerSchema->description = "2.0.2024.09.13";
        $ownerSchema->defs = (object)[
            'Carrier' => (object)[
                'required' => [
                    'carrierID',
                    'carrierName',
                ],
                'properties' => (object)[
                    'carrierID' => (object)[
                        'type' => 'string',
                    ],
                    'carrierName' => (object)[
                        'type' => 'string',
                    ],
                ],
                'type' => 'object',
            ],
            'CarrierMasterAgreementNumber' => (object)[
                'required' => [
                    'carrierMasterAgreementNumberID',
                    'masterAgreementNumber',
                    'carrierID',
                ],
                'properties' => (object)[
                    'carrierMasterAgreementNumberID' => (object)[
                        'type' => 'string',
                    ],
                    'masterAgreementNumber' => (object)[
                        'type' => 'string',
                    ],
                    'carrierID' => (object)[
                        'type' => 'string',
                    ],
                ],
                'type' => 'object',
            ],
            'PostalAddress' => (object)[
                'required' => [
                    'firstLineAddress',
                    'cityName',
                    'postalCode',
                ],
                'properties' => (object)[
                    'firstLineAddress' => (object)[
                        'type' => 'string',
                    ],
                    'secondLineAddress' => (object)[
                        'type' => 'string',
                    ],
                    'thirdLineAddress' => (object)[
                        'type' => 'string',
                    ],
                    'cityName' => (object)[
                        'type' => 'string',
                    ],
                    'stateProvinceCode' => (object)[
                        '$ref' => '#/$defs/StateProvince',
                    ],
                    'postalCode' => (object)[
                        'type' => 'string',
                    ],
                    'countryCode' => (object)[
                        '$ref' => '#/$defs/Country',
                    ],
                ],
                'type' => 'object',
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
            'EmploymentInformation' => (object)[
                'required' => [
                    'originalHireDate',
                    'employmentTypeCode',
                    'employmentStatusCode',
                ],
                'properties' => (object)[
                    'originalHireDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                    'mostRecentHireDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                    'adjustedServiceDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                    'exemptCode' => (object)[
                        '$ref' => '#/$defs/Exempt',
                    ],
                    'employmentTypeCode' => (object)[
                        '$ref' => '#/$defs/EmploymentType',
                    ],
                    'employmentStatusCode' => (object)[
                        '$ref' => '#/$defs/EmploymentStatus',
                    ],
                    'terminationDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                    'terminationReasonCode' => (object)[
                        '$ref' => '#/$defs/TerminationReason',
                    ],
                    'jobTitleText' => (object)[
                        'type' => 'string',
                    ],
                    'occupationText' => (object)[
                        'type' => 'string',
                    ],
                    'workLocationText' => (object)[
                        'type' => 'string',
                    ],
                    'payrollDeductionFrequencyQuantity' => (object)[
                        'type' => 'integer',
                    ],
                    'payrollFrequencyQuantity' => (object)[
                        'type' => 'integer',
                    ],
                    'unionIndicator' => (object)[
                        'type' => 'boolean',
                    ],
                    'unionLocalName' => (object)[
                        'type' => 'string',
                    ],
                    'unionLocalNumber' => (object)[
                        'type' => 'string',
                    ],
                    'unionMemberNumber' => (object)[
                        'type' => 'string',
                    ],
                    'employmentIncome' => (object)[
                        'items' => (object)[
                            '$ref' => '#/$defs/EmploymentIncome',
                        ],
                        'minItems' => 0,
                        'type' => 'array',
                    ],
                    'employmentInformationUserDefinedCategory' => (object)[
                        'items' => (object)[
                            '$ref' => '#/$defs/EmploymentInformationUserDefinedCategory',
                        ],
                        'minItems' => 0,
                        'type' => 'array',
                    ],
                    'rule5075Indicator' => (object)[
                        'type' => 'boolean',
                    ],
                    'workStateCode' => (object)[
                        '$ref' => '#/$defs/StateProvince',
                    ],
                    'keyEmployeeIndicator' => (object)[
                        'type' => 'boolean',
                    ],
                    'employmentContact' => (object)[
                        'items' => (object)[
                            '$ref' => '#/$defs/EmploymentContact',
                        ],
                        'minItems' => 0,
                        'type' => 'array',
                    ],
                    'employmentSchedule' => (object)[
                        '$ref' => '#/$defs/EmploymentSchedule',
                    ],
                ],
                'type' => 'object',
            ],
            'EnrollmentInformation' => (object)[
                'required' => [
                    'enrollmentInformationID',
                ],
                'properties' => (object)[
                    'enrollmentInformationID' => (object)[
                        'type' => 'string',
                    ],
                    'enrollmentMethodCode' => (object)[
                        '$ref' => '#/$defs/EnrollmentMethod',
                    ],
                    'employeeEnrollmentLocationAddress' => (object)[
                        '$ref' => '#/$defs/PostalAddress',
                    ],
                    'enrollmentCityName' => (object)[
                        'type' => 'string',
                    ],
                    'enrollmentStateProvinceCode' => (object)[
                        '$ref' => '#/$defs/StateProvince',
                    ],
                ],
                'type' => 'object',
            ],
            'Event' => (object)[
                'required' => [
                    'eventID',
                    'eventTypeCode',
                    'eventTypeReasonCode',
                    'eventDate',
                ],
                'properties' => (object)[
                    'eventID' => (object)[
                        'type' => 'string',
                    ],
                    'eventTypeCode' => (object)[
                        '$ref' => '#/$defs/EventType',
                    ],
                    'eventTypeReasonCode' => (object)[
                        '$ref' => '#/$defs/EventTypeReason',
                    ],
                    'eventDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                    'transactionDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                    'enrollmentInformationID' => (object)[
                        'items' => (object)[
                            'type' => 'string',
                        ],
                        'minItems' => 0,
                        'type' => 'array',
                    ],
                ],
                'type' => 'object',
            ],
            'Dependent' => (object)[
                'required' => [
                    'dependentPartyID',
                    'dependentRelationshipTypeCode',
                    'dependentBirthDate',
                ],
                'properties' => (object)[
                    'dependentPartyID' => (object)[
                        'type' => 'string',
                    ],
                    'dependentIndividualTaxpayerIdentificationNumber' => (object)[
                        'type' => 'string',
                    ],
                    'dependentSocialSecurityNumber' => (object)[
                        'type' => 'string',
                    ],
                    'dependentIdentifier' => (object)[
                        'type' => 'string',
                    ],
                    'dependentName' => (object)[
                        '$ref' => '#/$defs/StructuredPersonName',
                    ],
                    'dependentRelationshipTypeCode' => (object)[
                        '$ref' => '#/$defs/DependentRelationshipType',
                    ],
                    'dependentGenderCode' => (object)[
                        '$ref' => '#/$defs/Gender',
                    ],
                    'dependentBirthDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                    'dependentHomePhone' => (object)[
                        'type' => 'string',
                    ],
                    'dependentWorkPhone' => (object)[
                        'type' => 'string',
                    ],
                    'dependentMobilePhone' => (object)[
                        'type' => 'string',
                    ],
                    'dependentMailingAddress' => (object)[
                        '$ref' => '#/$defs/PostalAddress',
                    ],
                    'dependentHomeEmail' => (object)[
                        'type' => 'string',
                    ],
                    'disabilityIndicator' => (object)[
                        'type' => 'boolean',
                    ],
                    'studentStatusCode' => (object)[
                        '$ref' => '#/$defs/StudentStatus',
                    ],
                    'dependentTobaccoUseCode' => (object)[
                        '$ref' => '#/$defs/TobaccoUse',
                    ],
                    'dependentEventID' => (object)[
                        'items' => (object)[
                            'type' => 'string',
                        ],
                        'minItems' => 0,
                        'type' => 'array',
                    ],
                ],
                'type' => 'object',
            ],
            'OtherParty' => (object)[
                'required' => [
                    'otherPartyID',
                    'otherPartyRelationshipTypeCode',
                    'otherPartyTypeCode',
                ],
                'properties' => (object)[
                    'otherPartyID' => (object)[
                        'type' => 'string',
                    ],
                    'otherPartyIndividualTaxpayerIdentificationNumber' => (object)[
                        'type' => 'string',
                    ],
                    'otherPartyFederalEmployerIdentificationNumber' => (object)[
                        'type' => 'string',
                    ],
                    'otherPartySocialSecurityNumber' => (object)[
                        'type' => 'string',
                    ],
                    'otherPartyOrganizationName' => (object)[
                        'type' => 'string',
                    ],
                    'otherPartyPersonName' => (object)[
                        '$ref' => '#/$defs/StructuredPersonName',
                    ],
                    'otherPartyRelationshipTypeCode' => (object)[
                        '$ref' => '#/$defs/BeneficiaryRelationshipType',
                    ],
                    'otherPartyTypeCode' => (object)[
                        '$ref' => '#/$defs/PartyType',
                    ],
                    'otherPartyGenderCode' => (object)[
                        '$ref' => '#/$defs/Gender',
                    ],
                    'otherPartyBirthDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                    'otherPartyHomePhone' => (object)[
                        'type' => 'string',
                    ],
                    'otherPartyWorkPhone' => (object)[
                        'type' => 'string',
                    ],
                    'otherPartyMobilePhone' => (object)[
                        'type' => 'string',
                    ],
                    'otherPartyMailingAddress' => (object)[
                        '$ref' => '#/$defs/PostalAddress',
                    ],
                    'otherPartyHomeAddress' => (object)[
                        '$ref' => '#/$defs/PostalAddress',
                    ],
                    'otherPartyHomeEmail' => (object)[
                        'type' => 'string',
                    ],
                    'otherPartyWorkEmail' => (object)[
                        'type' => 'string',
                    ],
                    'otherPartyEventID' => (object)[
                        'items' => (object)[
                            'type' => 'string',
                        ],
                        'minItems' => 0,
                        'type' => 'array',
                    ],
                ],
                'type' => 'object',
            ],
            'Beneficiary' => (object)[
                'required' => [
                    'beneficiaryPartyID',
                    'beneficiaryPartyTypeCode',
                    'beneficiaryPercent',
                    'beneficiaryTypeCode',
                ],
                'properties' => (object)[
                    'beneficiaryPartyID' => (object)[
                        'type' => 'string',
                    ],
                    'beneficiaryPartyTypeCode' => (object)[
                        '$ref' => '#/$defs/BeneficiaryPartyType',
                    ],
                    'beneficiaryPercent' => (object)[
                        'type' => 'number',
                    ],
                    'beneficiaryTypeCode' => (object)[
                        '$ref' => '#/$defs/BeneficiaryType',
                    ],
                ],
                'type' => 'object',
            ],
            'BeneficiaryGroup' => (object)[
                'required' => [
                    'beneficiaryGroupID',
                    'beneficiary',
                ],
                'properties' => (object)[
                    'beneficiaryGroupID' => (object)[
                        'type' => 'string',
                    ],
                    'beneficiary' => (object)[
                        'items' => (object)[
                            '$ref' => '#/$defs/Beneficiary',
                        ],
                        'minItems' => 1,
                        'type' => 'array',
                    ],
                ],
                'type' => 'object',
            ],
            'CarrierProducerNumber' => (object)[
                'required' => [
                    'carrierProducerNumberID',
                    'carrierID',
                    'carrierProducerNumber',
                ],
                'properties' => (object)[
                    'carrierProducerNumberID' => (object)[
                        'type' => 'string',
                    ],
                    'carrierID' => (object)[
                        'type' => 'string',
                    ],
                    'carrierProducerNumber' => (object)[
                        'type' => 'string',
                    ],
                ],
                'type' => 'object',
            ],
            'ProducerLicense' => (object)[
                'required' => [
                    'producerLicenseID',
                    'producerLicenseTypeCode',
                    'producerLicenseStateProvinceCode',
                    'producerLicenseNumber',
                ],
                'properties' => (object)[
                    'producerLicenseID' => (object)[
                        'type' => 'string',
                    ],
                    'producerLicenseTypeCode' => (object)[
                        '$ref' => '#/$defs/ProducerLicenseType',
                    ],
                    'producerLicenseStateProvinceCode' => (object)[
                        '$ref' => '#/$defs/StateProvince',
                    ],
                    'producerLicenseNumber' => (object)[
                        'type' => 'string',
                    ],
                ],
                'type' => 'object',
            ],
            'Producer' => (object)[
                'required' => [
                    'producerPartyID',
                ],
                'properties' => (object)[
                    'producerPartyID' => (object)[
                        'type' => 'string',
                    ],
                    'producerFirstName' => (object)[
                        'type' => 'string',
                    ],
                    'producerLastName' => (object)[
                        'type' => 'string',
                    ],
                    'carrierProducerNumber' => (object)[
                        'items' => (object)[
                            '$ref' => '#/$defs/CarrierProducerNumber',
                        ],
                        'minItems' => 0,
                        'type' => 'array',
                    ],
                    'producerLicense' => (object)[
                        'items' => (object)[
                            '$ref' => '#/$defs/ProducerLicense',
                        ],
                        'minItems' => 0,
                        'type' => 'array',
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
            'Coverage' => (object)[
                'required' => [
                    'coverageID',
                    'coverageEffectiveDate',
                    'carrierID',
                    'coverageInsured',
                ],
                'properties' => (object)[
                    'coverageID' => (object)[
                        'type' => 'string',
                    ],
                    'groupPolicyNumber' => (object)[
                        'type' => 'string',
                    ],
                    'individualPolicyNumber' => (object)[
                        'type' => 'string',
                    ],
                    'productTypeCode' => (object)[
                        '$ref' => '#/$defs/ProductType',
                    ],
                    'benefitPlanIdentifier' => (object)[
                        'type' => 'string',
                    ],
                    'benefitClassIdentifier' => (object)[
                        'type' => 'string',
                    ],
                    'benefitSubClassIdentifier' => (object)[
                        'type' => 'string',
                    ],
                    'billGroupIdentifier' => (object)[
                        'type' => 'string',
                    ],
                    'billSubGroupIdentifier' => (object)[
                        'type' => 'string',
                    ],
                    'claimGroupIdentifier' => (object)[
                        'type' => 'string',
                    ],
                    'claimSubGroupIdentifier' => (object)[
                        'type' => 'string',
                    ],
                    'originalCoverageEffectiveDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                    'coverageEffectiveDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                    'coverageTerminationDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                    'coverageTierCode' => (object)[
                        '$ref' => '#/$defs/CoverageTier',
                    ],
                    'benefitCalculationMethodCode' => (object)[
                        '$ref' => '#/$defs/BenefitCalculationMethod',
                    ],
                    'benefitAmount' => (object)[
                        'type' => 'number',
                    ],
                    'benefitFactor' => (object)[
                        'type' => 'number',
                    ],
                    'employeeContributionCode' => (object)[
                        '$ref' => '#/$defs/EmployeeContribution',
                    ],
                    'employeePremiumContributionAmount' => (object)[
                        'type' => 'number',
                    ],
                    'employerPremiumContributionAmount' => (object)[
                        'type' => 'number',
                    ],
                    'totalPlanPremiumAmount' => (object)[
                        'type' => 'number',
                    ],
                    'benefitEarningsAmount' => (object)[
                        'type' => 'number',
                    ],
                    'benefitEarningsEffectiveDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                    'benefitModeQuantity' => (object)[
                        'type' => 'integer',
                    ],
                    'paymentMethodCode' => (object)[
                        '$ref' => '#/$defs/PaymentMethod',
                    ],
                    'premiumModeQuantity' => (object)[
                        'type' => 'integer',
                    ],
                    'preTaxCode' => (object)[
                        '$ref' => '#/$defs/PreTax',
                    ],
                    'issueAgeQuantity' => (object)[
                        'type' => 'integer',
                    ],
                    'tobaccoUseIndicator' => (object)[
                        'type' => 'boolean',
                    ],
                    'takeOverCoverageIndicator' => (object)[
                        'type' => 'boolean',
                    ],
                    'enrollerProducerPartyID' => (object)[
                        'type' => 'string',
                    ],
                    'beneficiaryGroupID' => (object)[
                        'type' => 'string',
                    ],
                    'carrierID' => (object)[
                        'type' => 'string',
                    ],
                    'electedCoverage' => (object)[
                        '$ref' => '#/$defs/ElectedCoverage',
                    ],
                    'coverageInsured' => (object)[
                        'items' => (object)[
                            '$ref' => '#/$defs/CoverageInsured',
                        ],
                        'minItems' => 1,
                        'type' => 'array',
                    ],
                    'coverageEventID' => (object)[
                        'items' => (object)[
                            'type' => 'string',
                        ],
                        'minItems' => 0,
                        'type' => 'array',
                    ],
                    'coverageQuestionAnswer' => (object)[
                        'items' => (object)[
                            '$ref' => '#/$defs/CoverageQuestionAnswer',
                        ],
                        'minItems' => 0,
                        'type' => 'array',
                    ],
                    'coverageDeduction' => (object)[
                        'items' => (object)[
                            '$ref' => '#/$defs/CoverageDeduction',
                        ],
                        'minItems' => 0,
                        'type' => 'array',
                    ],
                    'coverageRider' => (object)[
                        'items' => (object)[
                            '$ref' => '#/$defs/CoverageRider',
                        ],
                        'minItems' => 0,
                        'type' => 'array',
                    ],
                    'coverageCommissionSplit' => (object)[
                        'items' => (object)[
                            '$ref' => '#/$defs/CoverageCompensationSplit',
                        ],
                        'minItems' => 0,
                        'type' => 'array',
                    ],
                    'signatureDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                    'coverageTransactionDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                    'cobraIndicator' => (object)[
                        'type' => 'boolean',
                    ],
                    'enrollmentInformationID' => (object)[
                        'type' => 'string',
                    ],
                    'coverageChange' => (object)[
                        '$ref' => '#/$defs/CoverageChange',
                    ],
                    'coverageContribution' => (object)[
                        '$ref' => '#/$defs/CoverageContribution',
                    ],
                    'cobraEffectiveDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                    'cobraPaidThroughDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                ],
                'type' => 'object',
            ],
            'FormSignature' => (object)[
                'required' => [
                    'formSignatureID',
                    'formSignatureDate',
                    'formSignatureDataTypeCode',
                ],
                'properties' => (object)[
                    'formSignatureID' => (object)[
                        'type' => 'string',
                    ],
                    'formSignatureDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                    'formSignatureDataTypeCode' => (object)[
                        '$ref' => '#/$defs/FormSignatureDataType',
                    ],
                    'formSignatureData' => (object)[
                        'items' => (object)[
                            'type' => 'integer',
                        ],
                        'type' => 'array',
                    ],
                    'signedByEmployeePartyID' => (object)[
                        'type' => 'string',
                    ],
                    'signedByDependentPartyID' => (object)[
                        'type' => 'string',
                    ],
                    'signedByProducerPartyID' => (object)[
                        'type' => 'string',
                    ],
                ],
                'type' => 'object',
            ],
            'Form' => (object)[
                'required' => [
                    'formID',
                    'formName',
                    'formCreationDate',
                    'formCompletionDate',
                    'formTypeCode',
                    'formDataTypeCode',
                    'formCoverageID',
                ],
                'properties' => (object)[
                    'formID' => (object)[
                        'type' => 'string',
                    ],
                    'formName' => (object)[
                        'type' => 'string',
                    ],
                    'formNumber' => (object)[
                        'type' => 'string',
                    ],
                    'formCreationDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                    'formCompletionDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                    'formTypeCode' => (object)[
                        '$ref' => '#/$defs/FormType',
                    ],
                    'formDataTypeCode' => (object)[
                        '$ref' => '#/$defs/FormDataType',
                    ],
                    'formData' => (object)[
                        'items' => (object)[
                            'type' => 'integer',
                        ],
                        'type' => 'array',
                    ],
                    'formDataGUID' => (object)[
                        'type' => 'string',
                    ],
                    'formSignature' => (object)[
                        'items' => (object)[
                            '$ref' => '#/$defs/FormSignature',
                        ],
                        'minItems' => 0,
                        'type' => 'array',
                    ],
                    'formCoverageID' => (object)[
                        'items' => (object)[
                            'type' => 'string',
                        ],
                        'minItems' => 1,
                        'type' => 'array',
                    ],
                ],
                'type' => 'object',
            ],
            'Employee' => (object)[
                'required' => [
                    'employeePartyID',
                    'employeeName',
                    'employeeGenderCode',
                    'employeeBirthDate',
                    'employeeMailingAddress',
                ],
                'properties' => (object)[
                    'employeePartyID' => (object)[
                        'type' => 'string',
                    ],
                    'employeeIndividualTaxpayerIdentificationNumber' => (object)[
                        'type' => 'string',
                    ],
                    'employeeSocialSecurityNumber' => (object)[
                        'type' => 'string',
                    ],
                    'employeeIdentifier' => (object)[
                        'type' => 'string',
                    ],
                    'employeeName' => (object)[
                        '$ref' => '#/$defs/StructuredPersonName',
                    ],
                    'employeeGenderCode' => (object)[
                        '$ref' => '#/$defs/Gender',
                    ],
                    'employeeBirthDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                    'maritalStatusCode' => (object)[
                        '$ref' => '#/$defs/MaritalStatus',
                    ],
                    'employeeTobaccoUseCode' => (object)[
                        '$ref' => '#/$defs/TobaccoUse',
                    ],
                    'employeeHomePhone' => (object)[
                        'type' => 'string',
                    ],
                    'employeeWorkPhone' => (object)[
                        'type' => 'string',
                    ],
                    'employeeMobilePhone' => (object)[
                        'type' => 'string',
                    ],
                    'employeeMailingAddress' => (object)[
                        '$ref' => '#/$defs/PostalAddress',
                    ],
                    'employeeHomeAddress' => (object)[
                        '$ref' => '#/$defs/PostalAddress',
                    ],
                    'employeeWorkAddress' => (object)[
                        '$ref' => '#/$defs/PostalAddress',
                    ],
                    'employeeEmail' => (object)[
                        'type' => 'string',
                    ],
                    'employeeAlternateEmail' => (object)[
                        'type' => 'string',
                    ],
                    'employmentInformation' => (object)[
                        '$ref' => '#/$defs/EmploymentInformation',
                    ],
                    'enrollmentInformation' => (object)[
                        'items' => (object)[
                            '$ref' => '#/$defs/EnrollmentInformation',
                        ],
                        'minItems' => 0,
                        'type' => 'array',
                    ],
                    'event' => (object)[
                        'items' => (object)[
                            '$ref' => '#/$defs/Event',
                        ],
                        'minItems' => 0,
                        'type' => 'array',
                    ],
                    'employeeEventID' => (object)[
                        'items' => (object)[
                            'type' => 'string',
                        ],
                        'minItems' => 0,
                        'type' => 'array',
                    ],
                    'dependent' => (object)[
                        'items' => (object)[
                            '$ref' => '#/$defs/Dependent',
                        ],
                        'minItems' => 0,
                        'type' => 'array',
                    ],
                    'otherParty' => (object)[
                        'items' => (object)[
                            '$ref' => '#/$defs/OtherParty',
                        ],
                        'minItems' => 0,
                        'type' => 'array',
                    ],
                    'beneficiaryGroup' => (object)[
                        'items' => (object)[
                            '$ref' => '#/$defs/BeneficiaryGroup',
                        ],
                        'minItems' => 0,
                        'type' => 'array',
                    ],
                    'producer' => (object)[
                        'items' => (object)[
                            '$ref' => '#/$defs/Producer',
                        ],
                        'minItems' => 0,
                        'type' => 'array',
                    ],
                    'coverage' => (object)[
                        'items' => (object)[
                            '$ref' => '#/$defs/Coverage',
                        ],
                        'minItems' => 0,
                        'type' => 'array',
                    ],
                    'employeeForm' => (object)[
                        'items' => (object)[
                            '$ref' => '#/$defs/Form',
                        ],
                        'minItems' => 0,
                        'type' => 'array',
                    ],
                    'disabilityIndicator' => (object)[
                        'type' => 'boolean',
                    ],
                ],
                'type' => 'object',
            ],
            'Employer' => (object)[
                'required' => [
                    'employerPartyID',
                    'carrierMasterAgreementNumber',
                    'employerName',
                    'employee',
                ],
                'properties' => (object)[
                    'employerPartyID' => (object)[
                        'type' => 'string',
                    ],
                    'federalEmployerIdentificationNumber' => (object)[
                        'type' => 'string',
                    ],
                    'carrierMasterAgreementNumber' => (object)[
                        'items' => (object)[
                            '$ref' => '#/$defs/CarrierMasterAgreementNumber',
                        ],
                        'minItems' => 1,
                        'type' => 'array',
                    ],
                    'employerName' => (object)[
                        'type' => 'string',
                    ],
                    'employerAddress' => (object)[
                        '$ref' => '#/$defs/PostalAddress',
                    ],
                    'employee' => (object)[
                        'items' => (object)[
                            '$ref' => '#/$defs/Employee',
                        ],
                        'minItems' => 1,
                        'type' => 'array',
                    ],
                ],
                'type' => 'object',
            ],
            'Audit' => (object)[
                'properties' => (object)[
                    'auditID' => (object)[
                        'type' => 'string',
                    ],
                    'carrierRecordQuantity' => (object)[
                        'type' => 'integer',
                    ],
                    'employerRecordQuantity' => (object)[
                        'type' => 'integer',
                    ],
                    'employeeRecordQuantity' => (object)[
                        'type' => 'integer',
                    ],
                    'dependentRecordQuantity' => (object)[
                        'type' => 'integer',
                    ],
                    'otherPartyRecordQuantity' => (object)[
                        'type' => 'integer',
                    ],
                    'beneficiaryGroupRecordQuantity' => (object)[
                        'type' => 'integer',
                    ],
                    'eventRecordQuantity' => (object)[
                        'type' => 'integer',
                    ],
                    'coverageRecordQuantity' => (object)[
                        'type' => 'integer',
                    ],
                    'coverageRiderRecordQuantity' => (object)[
                        'type' => 'integer',
                    ],
                    'employeeFormRecordQuantity' => (object)[
                        'type' => 'integer',
                    ],
                ],
                'type' => 'object',
            ],
            'Transmission' => (object)[
                'required' => [
                    'transmissionGUID',
                    'senderName',
                    'senderPlatformName',
                    'receiverName',
                    'creationDateTime',
                    'testProductionCode',
                    'transmissionTypeCode',
                    'schemaVersionIdentifier',
                    'carrier',
                    'employer',
                ],
                'properties' => (object)[
                    'transmissionGUID' => (object)[
                        'type' => 'string',
                    ],
                    'senderName' => (object)[
                        'type' => 'string',
                    ],
                    'senderPlatformName' => (object)[
                        'type' => 'string',
                    ],
                    'receiverName' => (object)[
                        'type' => 'string',
                    ],
                    'creationDateTime' => (object)[
                        'type' => 'string',
                        'format' => 'date-time',
                    ],
                    'testProductionCode' => (object)[
                        '$ref' => '#/$defs/TestProduction',
                    ],
                    'transmissionTypeCode' => (object)[
                        '$ref' => '#/$defs/TransmissionType',
                    ],
                    'schemaVersionIdentifier' => (object)[
                        'type' => 'string',
                    ],
                    'carrier' => (object)[
                        'items' => (object)[
                            '$ref' => '#/$defs/Carrier',
                        ],
                        'minItems' => 1,
                        'type' => 'array',
                    ],
                    'employer' => (object)[
                        'items' => (object)[
                            '$ref' => '#/$defs/Employer',
                        ],
                        'minItems' => 1,
                        'type' => 'array',
                    ],
                    'audit' => (object)[
                        '$ref' => '#/$defs/Audit',
                    ],
                ],
                'type' => 'object',
            ],
            'TestProduction' => (object)[
                'enum' => [
                    'Production',
                    'Test',
                ],
                'type' => 'string',
            ],
            'TransmissionType' => (object)[
                'enum' => [
                    'ActivesOnly',
                    'ChangesOnly',
                    'FullFile',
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
            'Country' => (object)[
                'enum' => [
                    'AF',
                    'AL',
                    'DZ',
                    'AD',
                    'AO',
                    'AG',
                    'AR',
                    'AM',
                    'AU',
                    'AT',
                    'AZ',
                    'BS',
                    'BH',
                    'BD',
                    'BB',
                    'BY',
                    'BE',
                    'BZ',
                    'BJ',
                    'BT',
                    'BO',
                    'BA',
                    'BW',
                    'BR',
                    'BN',
                    'BG',
                    'BF',
                    'BI',
                    'CV',
                    'KH',
                    'CM',
                    'CA',
                    'CF',
                    'TD',
                    'CL',
                    'CN',
                    'CO',
                    'KM',
                    'CG',
                    'CD',
                    'CR',
                    'CI',
                    'HR',
                    'CU',
                    'CY',
                    'CZ',
                    'DK',
                    'DJ',
                    'DM',
                    'DO',
                    'EC',
                    'EG',
                    'SV',
                    'GQ',
                    'ER',
                    'EE',
                    'SZ',
                    'ET',
                    'FJ',
                    'FI',
                    'FR',
                    'GA',
                    'GM',
                    'GE',
                    'DE',
                    'GH',
                    'GR',
                    'GD',
                    'GT',
                    'GN',
                    'GW',
                    'GY',
                    'HT',
                    'VA',
                    'HN',
                    'HU',
                    'IS',
                    'IN',
                    'ID',
                    'IR',
                    'IQ',
                    'IE',
                    'IL',
                    'IT',
                    'JM',
                    'JP',
                    'JO',
                    'KZ',
                    'KE',
                    'KI',
                    'KP',
                    'KR',
                    'KW',
                    'KG',
                    'LA',
                    'LV',
                    'LB',
                    'LS',
                    'LR',
                    'LY',
                    'LI',
                    'LT',
                    'LU',
                    'MG',
                    'MW',
                    'MY',
                    'MV',
                    'ML',
                    'MT',
                    'MH',
                    'MR',
                    'MU',
                    'MX',
                    'FM',
                    'MD',
                    'MC',
                    'MN',
                    'ME',
                    'MA',
                    'MZ',
                    'MM',
                    'NA',
                    'NR',
                    'NP',
                    'NL',
                    'NZ',
                    'NI',
                    'NE',
                    'NG',
                    'MK',
                    'NO',
                    'OM',
                    'PK',
                    'PW',
                    'PA',
                    'PG',
                    'PY',
                    'PE',
                    'PH',
                    'PL',
                    'PT',
                    'QA',
                    'RO',
                    'RU',
                    'RW',
                    'KN',
                    'LC',
                    'VC',
                    'WS',
                    'SM',
                    'ST',
                    'SA',
                    'SN',
                    'RS',
                    'SC',
                    'SL',
                    'SG',
                    'SK',
                    'SI',
                    'SB',
                    'SO',
                    'ZA',
                    'SS',
                    'ES',
                    'LK',
                    'SD',
                    'SR',
                    'SE',
                    'CH',
                    'SY',
                    'TJ',
                    'TZ',
                    'TH',
                    'TL',
                    'TG',
                    'TO',
                    'TT',
                    'TN',
                    'TR',
                    'TM',
                    'TV',
                    'UG',
                    'UA',
                    'AE',
                    'GB',
                    'US',
                    'UY',
                    'UZ',
                    'VU',
                    'VE',
                    'VN',
                    'YE',
                    'ZM',
                    'ZW',
                ],
                'type' => 'string',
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
            'Gender' => (object)[
                'enum' => [
                    'AllGenders',
                    'Female',
                    'Male',
                    'NonBinary',
                    'NotSpecified',
                ],
                'type' => 'string',
            ],
            'MaritalStatus' => (object)[
                'enum' => [
                    'Divorced',
                    'DomesticPartner',
                    'LegallySeparated',
                    'Married',
                    'Single',
                    'Widowed',
                    'Unknown',
                ],
                'type' => 'string',
            ],
            'TobaccoUse' => (object)[
                'enum' => [
                    'N',
                    'Y',
                ],
                'type' => 'string',
            ],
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
            'CategoryType' => (object)[
                'enum' => [
                    'GroupStructure',
                    'Reporting',
                ],
                'type' => 'string',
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
            'WorkHoursFrequency' => (object)[
                'enum' => [
                    'Annual',
                    'Monthly',
                    'Weekly',
                ],
                'type' => 'string',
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
            'EnrollmentMethod' => (object)[
                'enum' => [
                    'CallCenter',
                    'HumanResources',
                    'InternetOrSelfService',
                    'Mobile',
                    'OneOnOne',
                    'Paper',
                ],
                'type' => 'string',
            ],
            'EventType' => (object)[
                'enum' => [
                    'Coverage',
                    'Demographic',
                    'Employment',
                ],
                'type' => 'string',
            ],
            'EventTypeReason' => (object)[
                'enum' => [
                    'AdministrativeCorrection',
                    'Cancellation',
                    'ChildNoLongerEligible',
                    'ClientTermination',
                    'COBRAActivation',
                    'COBRAEndCoverage',
                    'InitialEnrollment',
                    'LateEntrant',
                    'LossOfSpousesBenefitEligibility',
                    'New',
                    'NewHireEnrollment',
                    'NewRetireeEnrollment',
                    'NonPaymentOfContributions',
                    'OpenEnrollment',
                    'QualifyingLifeEventEnrollment',
                    'Reenrollment',
                    'Reinstatement',
                    'RetirementEndCoverage',
                    'Rollover',
                    'CoverageChange',
                    'VoluntaryCancel',
                    'BirthAdoption',
                    'DependentDeath',
                    'DependentRegainsEligibility',
                    'Death',
                    'DemographicChange',
                    'DivorceLegalSeparation',
                    'Marriage',
                    'TobaccoChange',
                    'ZipLocationChange',
                    'BenefitClassChange',
                    'CommencePaidFMLALeave',
                    'CommencePaidNonFMLALeave',
                    'LossOfBenefitStatus',
                    'Rehire',
                    'Retirement',
                    'ReturnFromFMLALeave',
                    'IncreaseInCoverage',
                    'ReductionInCoverage',
                    'Termination',
                    'LongTermDisability',
                    'NewHire',
                    'Unknown',
                    'ShortTermDisability',
                    'CommenceUnpaidFMLALeave',
                    'GainOfBenefitStatus',
                    'ReturnFromNonFMLALeave',
                    'AgeLimitAttained',
                    'AgeRelatedReductionInCoverage',
                    'BeneficiaryChange',
                    'BenefitSelection',
                ],
                'type' => 'string',
            ],
            'DependentRelationshipType' => (object)[
                'enum' => [
                    'AdultDependent',
                    'Child',
                    'CollateralDependent',
                    'CustodialGrandchild',
                    'FormerSpouseOrPartner',
                    'Grandchild',
                    'Partner',
                    'Spouse',
                    'Stepchild',
                    'Other',
                ],
                'type' => 'string',
            ],
            'StudentStatus' => (object)[
                'enum' => [
                    'FullTime',
                    'PartTime',
                    'NonStudent',
                ],
                'type' => 'string',
            ],
            'BeneficiaryRelationshipType' => (object)[
                'enum' => [
                    'Child',
                    'Spouse',
                    'Sibling',
                    'Parent',
                    'Grandparent',
                    'Grandchild',
                    'Fiance',
                    'DomesticPartner',
                    'Friend',
                    'Other',
                    'Trust',
                    'Husband',
                    'Wife',
                    'Sister',
                    'Brother',
                    'Son',
                    'Daughter',
                    'Uncle',
                    'Aunt',
                    'MotherInLaw',
                    'FatherInLaw',
                    'CivilUnionPartner',
                    'Father',
                    'Mother',
                    'Estate',
                    'Charity',
                    'Cousin',
                    'OtherRelative',
                    'Self',
                    'ExSpouse',
                    'Employer',
                    'Girlfriend',
                    'Boyfriend',
                    'Stepdaughter',
                    'Stepson',
                    'Corporation',
                ],
                'type' => 'string',
            ],
            'PartyType' => (object)[
                'enum' => [
                    'Charity',
                    'Estate',
                    'Person',
                    'Trust',
                    'Other',
                ],
                'type' => 'string',
            ],
            'BeneficiaryPartyType' => (object)[
                'enum' => [
                    'Dependent',
                    'Employee',
                    'OtherParty',
                ],
                'type' => 'string',
            ],
            'BeneficiaryType' => (object)[
                'enum' => [
                    'Primary',
                    'Secondary',
                ],
                'type' => 'string',
            ],
            'ProducerLicenseType' => (object)[
                'enum' => [
                    'LifeHealth',
                    'Health',
                ],
                'type' => 'string',
            ],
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
            'ContributionLimitType' => (object)[
                'enum' => [
                    'Single',
                    'Family',
                ],
                'type' => 'string',
            ],
            'FormType' => (object)[
                'enum' => [
                    'Application',
                    'BeneficiaryDesignation',
                    'CoverageOutline',
                    'DependentStatusDeclaration',
                    'Disclosure',
                    'EmployeeConsent',
                    'EnrollmentConfirmation',
                    'LeaveAuthorization',
                    'PaidTimeOffAuthorization',
                    'PaymentAuthorization',
                    'Replacement',
                    'SpousalConsent',
                    'Other',
                ],
                'type' => 'string',
            ],
            'FormDataType' => (object)[
                'enum' => [
                    'PDF',
                    'Image',
                ],
                'type' => 'string',
            ],
            'FormSignatureDataType' => (object)[
                'enum' => [
                    'ClickToSign',
                    'Image',
                    'Password',
                    'Recording',
                    'ThirdPartySignature',
                    'Topaz',
                    'VoicePrint',
                ],
                'type' => 'string',
            ],
        ];
    }

    /**
     * @param DefsTransmission $transmission
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setTransmission(DefsTransmission $transmission)
    {
        $this->transmission = $transmission;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}