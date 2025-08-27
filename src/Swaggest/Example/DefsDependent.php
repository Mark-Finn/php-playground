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
 * Built from #/$defs/Dependent
 */
class DefsDependent extends ClassStructure
{
    const ADULT_DEPENDENT = 'AdultDependent';

    const CHILD = 'Child';

    const COLLATERAL_DEPENDENT = 'CollateralDependent';

    const CUSTODIAL_GRANDCHILD = 'CustodialGrandchild';

    const FORMER_SPOUSE_OR_PARTNER = 'FormerSpouseOrPartner';

    const GRANDCHILD = 'Grandchild';

    const PARTNER = 'Partner';

    const SPOUSE = 'Spouse';

    const STEPCHILD = 'Stepchild';

    const OTHER = 'Other';

    const ALL_GENDERS = 'AllGenders';

    const FEMALE = 'Female';

    const MALE = 'Male';

    const NON_BINARY = 'NonBinary';

    const NOT_SPECIFIED = 'NotSpecified';

    const FULL_TIME = 'FullTime';

    const PART_TIME = 'PartTime';

    const NON_STUDENT = 'NonStudent';

    const N = 'N';

    const Y = 'Y';

    /** @var string */
    public $dependentPartyID;

    /** @var string */
    public $dependentIndividualTaxpayerIdentificationNumber;

    /** @var string */
    public $dependentSocialSecurityNumber;

    /** @var string */
    public $dependentIdentifier;

    /** @var DefsStructuredPersonName */
    public $dependentName;

    /** @var string */
    public $dependentRelationshipTypeCode;

    /** @var string */
    public $dependentGenderCode;

    /** @var string */
    public $dependentBirthDate;

    /** @var string */
    public $dependentHomePhone;

    /** @var string */
    public $dependentWorkPhone;

    /** @var string */
    public $dependentMobilePhone;

    /** @var DefsPostalAddress */
    public $dependentMailingAddress;

    /** @var string */
    public $dependentHomeEmail;

    /** @var bool */
    public $disabilityIndicator;

    /** @var string */
    public $studentStatusCode;

    /** @var string */
    public $dependentTobaccoUseCode;

    /** @var string[]|array */
    public $dependentEventID;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->dependentPartyID = Schema::string();
        $properties->dependentIndividualTaxpayerIdentificationNumber = Schema::string();
        $properties->dependentSocialSecurityNumber = Schema::string();
        $properties->dependentIdentifier = Schema::string();
        $properties->dependentName = DefsStructuredPersonName::schema();
        $properties->dependentRelationshipTypeCode = Schema::string();
        $properties->dependentRelationshipTypeCode->enum = array(
            self::ADULT_DEPENDENT,
            self::CHILD,
            self::COLLATERAL_DEPENDENT,
            self::CUSTODIAL_GRANDCHILD,
            self::FORMER_SPOUSE_OR_PARTNER,
            self::GRANDCHILD,
            self::PARTNER,
            self::SPOUSE,
            self::STEPCHILD,
            self::OTHER,
        );
        $properties->dependentRelationshipTypeCode->setFromRef('#/$defs/DependentRelationshipType');
        $properties->dependentGenderCode = Schema::string();
        $properties->dependentGenderCode->enum = array(
            self::ALL_GENDERS,
            self::FEMALE,
            self::MALE,
            self::NON_BINARY,
            self::NOT_SPECIFIED,
        );
        $properties->dependentGenderCode->setFromRef('#/$defs/Gender');
        $properties->dependentBirthDate = Schema::string();
        $properties->dependentBirthDate->format = "date";
        $properties->dependentHomePhone = Schema::string();
        $properties->dependentWorkPhone = Schema::string();
        $properties->dependentMobilePhone = Schema::string();
        $properties->dependentMailingAddress = DefsPostalAddress::schema();
        $properties->dependentHomeEmail = Schema::string();
        $properties->disabilityIndicator = Schema::boolean();
        $properties->studentStatusCode = Schema::string();
        $properties->studentStatusCode->enum = array(
            self::FULL_TIME,
            self::PART_TIME,
            self::NON_STUDENT,
        );
        $properties->studentStatusCode->setFromRef('#/$defs/StudentStatus');
        $properties->dependentTobaccoUseCode = Schema::string();
        $properties->dependentTobaccoUseCode->enum = array(
            self::N,
            self::Y,
        );
        $properties->dependentTobaccoUseCode->setFromRef('#/$defs/TobaccoUse');
        $properties->dependentEventID = Schema::arr();
        $properties->dependentEventID->items = Schema::string();
        $properties->dependentEventID->minItems = 0;
        $ownerSchema->type = Schema::OBJECT;
        $ownerSchema->required = array(
            self::names()->dependentPartyID,
            self::names()->dependentRelationshipTypeCode,
            self::names()->dependentBirthDate,
        );
        $ownerSchema->defs = (object)[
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
            'StudentStatus' => (object)[
                'enum' => [
                    'FullTime',
                    'PartTime',
                    'NonStudent',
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
        ];
        $ownerSchema->setFromRef('#/$defs/Dependent');
    }

    /**
     * @param string $dependentPartyID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setDependentPartyID($dependentPartyID)
    {
        $this->dependentPartyID = $dependentPartyID;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $dependentIndividualTaxpayerIdentificationNumber
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setDependentIndividualTaxpayerIdentificationNumber($dependentIndividualTaxpayerIdentificationNumber)
    {
        $this->dependentIndividualTaxpayerIdentificationNumber = $dependentIndividualTaxpayerIdentificationNumber;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $dependentSocialSecurityNumber
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setDependentSocialSecurityNumber($dependentSocialSecurityNumber)
    {
        $this->dependentSocialSecurityNumber = $dependentSocialSecurityNumber;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $dependentIdentifier
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setDependentIdentifier($dependentIdentifier)
    {
        $this->dependentIdentifier = $dependentIdentifier;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param DefsStructuredPersonName $dependentName
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setDependentName(DefsStructuredPersonName $dependentName)
    {
        $this->dependentName = $dependentName;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $dependentRelationshipTypeCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setDependentRelationshipTypeCode($dependentRelationshipTypeCode)
    {
        $this->dependentRelationshipTypeCode = $dependentRelationshipTypeCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $dependentGenderCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setDependentGenderCode($dependentGenderCode)
    {
        $this->dependentGenderCode = $dependentGenderCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $dependentBirthDate
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setDependentBirthDate($dependentBirthDate)
    {
        $this->dependentBirthDate = $dependentBirthDate;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $dependentHomePhone
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setDependentHomePhone($dependentHomePhone)
    {
        $this->dependentHomePhone = $dependentHomePhone;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $dependentWorkPhone
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setDependentWorkPhone($dependentWorkPhone)
    {
        $this->dependentWorkPhone = $dependentWorkPhone;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $dependentMobilePhone
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setDependentMobilePhone($dependentMobilePhone)
    {
        $this->dependentMobilePhone = $dependentMobilePhone;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param DefsPostalAddress $dependentMailingAddress
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setDependentMailingAddress(DefsPostalAddress $dependentMailingAddress)
    {
        $this->dependentMailingAddress = $dependentMailingAddress;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $dependentHomeEmail
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setDependentHomeEmail($dependentHomeEmail)
    {
        $this->dependentHomeEmail = $dependentHomeEmail;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param bool $disabilityIndicator
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setDisabilityIndicator($disabilityIndicator)
    {
        $this->disabilityIndicator = $disabilityIndicator;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $studentStatusCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setStudentStatusCode($studentStatusCode)
    {
        $this->studentStatusCode = $studentStatusCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $dependentTobaccoUseCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setDependentTobaccoUseCode($dependentTobaccoUseCode)
    {
        $this->dependentTobaccoUseCode = $dependentTobaccoUseCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string[]|array $dependentEventID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setDependentEventID($dependentEventID)
    {
        $this->dependentEventID = $dependentEventID;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}