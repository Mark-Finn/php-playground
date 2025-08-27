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
 * Built from #/$defs/OtherParty
 */
class DefsOtherParty extends ClassStructure
{
    const CHILD = 'Child';

    const SPOUSE = 'Spouse';

    const SIBLING = 'Sibling';

    const PARENT = 'Parent';

    const GRANDPARENT = 'Grandparent';

    const GRANDCHILD = 'Grandchild';

    const FIANCE = 'Fiance';

    const DOMESTIC_PARTNER = 'DomesticPartner';

    const FRIEND = 'Friend';

    const OTHER = 'Other';

    const TRUST = 'Trust';

    const HUSBAND = 'Husband';

    const WIFE = 'Wife';

    const SISTER = 'Sister';

    const BROTHER = 'Brother';

    const SON = 'Son';

    const DAUGHTER = 'Daughter';

    const UNCLE = 'Uncle';

    const AUNT = 'Aunt';

    const MOTHER_IN_LAW = 'MotherInLaw';

    const FATHER_IN_LAW = 'FatherInLaw';

    const CIVIL_UNION_PARTNER = 'CivilUnionPartner';

    const FATHER = 'Father';

    const MOTHER = 'Mother';

    const ESTATE = 'Estate';

    const CHARITY = 'Charity';

    const COUSIN = 'Cousin';

    const OTHER_RELATIVE = 'OtherRelative';

    const SELF = 'Self';

    const EX_SPOUSE = 'ExSpouse';

    const EMPLOYER = 'Employer';

    const GIRLFRIEND = 'Girlfriend';

    const BOYFRIEND = 'Boyfriend';

    const STEPDAUGHTER = 'Stepdaughter';

    const STEPSON = 'Stepson';

    const CORPORATION = 'Corporation';

    const PERSON = 'Person';

    const ALL_GENDERS = 'AllGenders';

    const FEMALE = 'Female';

    const MALE = 'Male';

    const NON_BINARY = 'NonBinary';

    const NOT_SPECIFIED = 'NotSpecified';

    /** @var string */
    public $otherPartyID;

    /** @var string */
    public $otherPartyIndividualTaxpayerIdentificationNumber;

    /** @var string */
    public $otherPartyFederalEmployerIdentificationNumber;

    /** @var string */
    public $otherPartySocialSecurityNumber;

    /** @var string */
    public $otherPartyOrganizationName;

    /** @var DefsStructuredPersonName */
    public $otherPartyPersonName;

    /** @var string */
    public $otherPartyRelationshipTypeCode;

    /** @var string */
    public $otherPartyTypeCode;

    /** @var string */
    public $otherPartyGenderCode;

    /** @var string */
    public $otherPartyBirthDate;

    /** @var string */
    public $otherPartyHomePhone;

    /** @var string */
    public $otherPartyWorkPhone;

    /** @var string */
    public $otherPartyMobilePhone;

    /** @var DefsPostalAddress */
    public $otherPartyMailingAddress;

    /** @var DefsPostalAddress */
    public $otherPartyHomeAddress;

    /** @var string */
    public $otherPartyHomeEmail;

    /** @var string */
    public $otherPartyWorkEmail;

    /** @var string[]|array */
    public $otherPartyEventID;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->otherPartyID = Schema::string();
        $properties->otherPartyIndividualTaxpayerIdentificationNumber = Schema::string();
        $properties->otherPartyFederalEmployerIdentificationNumber = Schema::string();
        $properties->otherPartySocialSecurityNumber = Schema::string();
        $properties->otherPartyOrganizationName = Schema::string();
        $properties->otherPartyPersonName = DefsStructuredPersonName::schema();
        $properties->otherPartyRelationshipTypeCode = Schema::string();
        $properties->otherPartyRelationshipTypeCode->enum = array(
            self::CHILD,
            self::SPOUSE,
            self::SIBLING,
            self::PARENT,
            self::GRANDPARENT,
            self::GRANDCHILD,
            self::FIANCE,
            self::DOMESTIC_PARTNER,
            self::FRIEND,
            self::OTHER,
            self::TRUST,
            self::HUSBAND,
            self::WIFE,
            self::SISTER,
            self::BROTHER,
            self::SON,
            self::DAUGHTER,
            self::UNCLE,
            self::AUNT,
            self::MOTHER_IN_LAW,
            self::FATHER_IN_LAW,
            self::CIVIL_UNION_PARTNER,
            self::FATHER,
            self::MOTHER,
            self::ESTATE,
            self::CHARITY,
            self::COUSIN,
            self::OTHER_RELATIVE,
            self::SELF,
            self::EX_SPOUSE,
            self::EMPLOYER,
            self::GIRLFRIEND,
            self::BOYFRIEND,
            self::STEPDAUGHTER,
            self::STEPSON,
            self::CORPORATION,
        );
        $properties->otherPartyRelationshipTypeCode->setFromRef('#/$defs/BeneficiaryRelationshipType');
        $properties->otherPartyTypeCode = Schema::string();
        $properties->otherPartyTypeCode->enum = array(
            self::CHARITY,
            self::ESTATE,
            self::PERSON,
            self::TRUST,
            self::OTHER,
        );
        $properties->otherPartyTypeCode->setFromRef('#/$defs/PartyType');
        $properties->otherPartyGenderCode = Schema::string();
        $properties->otherPartyGenderCode->enum = array(
            self::ALL_GENDERS,
            self::FEMALE,
            self::MALE,
            self::NON_BINARY,
            self::NOT_SPECIFIED,
        );
        $properties->otherPartyGenderCode->setFromRef('#/$defs/Gender');
        $properties->otherPartyBirthDate = Schema::string();
        $properties->otherPartyBirthDate->format = "date";
        $properties->otherPartyHomePhone = Schema::string();
        $properties->otherPartyWorkPhone = Schema::string();
        $properties->otherPartyMobilePhone = Schema::string();
        $properties->otherPartyMailingAddress = DefsPostalAddress::schema();
        $properties->otherPartyHomeAddress = DefsPostalAddress::schema();
        $properties->otherPartyHomeEmail = Schema::string();
        $properties->otherPartyWorkEmail = Schema::string();
        $properties->otherPartyEventID = Schema::arr();
        $properties->otherPartyEventID->items = Schema::string();
        $properties->otherPartyEventID->minItems = 0;
        $ownerSchema->type = Schema::OBJECT;
        $ownerSchema->required = array(
            self::names()->otherPartyID,
            self::names()->otherPartyRelationshipTypeCode,
            self::names()->otherPartyTypeCode,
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
        ];
        $ownerSchema->setFromRef('#/$defs/OtherParty');
    }

    /**
     * @param string $otherPartyID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setOtherPartyID($otherPartyID)
    {
        $this->otherPartyID = $otherPartyID;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $otherPartyIndividualTaxpayerIdentificationNumber
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setOtherPartyIndividualTaxpayerIdentificationNumber($otherPartyIndividualTaxpayerIdentificationNumber)
    {
        $this->otherPartyIndividualTaxpayerIdentificationNumber = $otherPartyIndividualTaxpayerIdentificationNumber;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $otherPartyFederalEmployerIdentificationNumber
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setOtherPartyFederalEmployerIdentificationNumber($otherPartyFederalEmployerIdentificationNumber)
    {
        $this->otherPartyFederalEmployerIdentificationNumber = $otherPartyFederalEmployerIdentificationNumber;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $otherPartySocialSecurityNumber
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setOtherPartySocialSecurityNumber($otherPartySocialSecurityNumber)
    {
        $this->otherPartySocialSecurityNumber = $otherPartySocialSecurityNumber;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $otherPartyOrganizationName
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setOtherPartyOrganizationName($otherPartyOrganizationName)
    {
        $this->otherPartyOrganizationName = $otherPartyOrganizationName;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param DefsStructuredPersonName $otherPartyPersonName
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setOtherPartyPersonName(DefsStructuredPersonName $otherPartyPersonName)
    {
        $this->otherPartyPersonName = $otherPartyPersonName;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $otherPartyRelationshipTypeCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setOtherPartyRelationshipTypeCode($otherPartyRelationshipTypeCode)
    {
        $this->otherPartyRelationshipTypeCode = $otherPartyRelationshipTypeCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $otherPartyTypeCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setOtherPartyTypeCode($otherPartyTypeCode)
    {
        $this->otherPartyTypeCode = $otherPartyTypeCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $otherPartyGenderCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setOtherPartyGenderCode($otherPartyGenderCode)
    {
        $this->otherPartyGenderCode = $otherPartyGenderCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $otherPartyBirthDate
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setOtherPartyBirthDate($otherPartyBirthDate)
    {
        $this->otherPartyBirthDate = $otherPartyBirthDate;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $otherPartyHomePhone
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setOtherPartyHomePhone($otherPartyHomePhone)
    {
        $this->otherPartyHomePhone = $otherPartyHomePhone;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $otherPartyWorkPhone
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setOtherPartyWorkPhone($otherPartyWorkPhone)
    {
        $this->otherPartyWorkPhone = $otherPartyWorkPhone;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $otherPartyMobilePhone
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setOtherPartyMobilePhone($otherPartyMobilePhone)
    {
        $this->otherPartyMobilePhone = $otherPartyMobilePhone;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param DefsPostalAddress $otherPartyMailingAddress
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setOtherPartyMailingAddress(DefsPostalAddress $otherPartyMailingAddress)
    {
        $this->otherPartyMailingAddress = $otherPartyMailingAddress;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param DefsPostalAddress $otherPartyHomeAddress
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setOtherPartyHomeAddress(DefsPostalAddress $otherPartyHomeAddress)
    {
        $this->otherPartyHomeAddress = $otherPartyHomeAddress;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $otherPartyHomeEmail
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setOtherPartyHomeEmail($otherPartyHomeEmail)
    {
        $this->otherPartyHomeEmail = $otherPartyHomeEmail;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $otherPartyWorkEmail
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setOtherPartyWorkEmail($otherPartyWorkEmail)
    {
        $this->otherPartyWorkEmail = $otherPartyWorkEmail;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string[]|array $otherPartyEventID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setOtherPartyEventID($otherPartyEventID)
    {
        $this->otherPartyEventID = $otherPartyEventID;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}