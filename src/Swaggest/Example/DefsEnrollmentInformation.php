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
 * Built from #/$defs/EnrollmentInformation
 */
class DefsEnrollmentInformation extends ClassStructure
{
    const CALL_CENTER = 'CallCenter';

    const HUMAN_RESOURCES = 'HumanResources';

    const INTERNET_OR_SELF_SERVICE = 'InternetOrSelfService';

    const MOBILE = 'Mobile';

    const ONE_ON_ONE = 'OneOnOne';

    const PAPER = 'Paper';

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
    public $enrollmentInformationID;

    /** @var string */
    public $enrollmentMethodCode;

    /** @var DefsPostalAddress */
    public $employeeEnrollmentLocationAddress;

    /** @var string */
    public $enrollmentCityName;

    /** @var string */
    public $enrollmentStateProvinceCode;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->enrollmentInformationID = Schema::string();
        $properties->enrollmentMethodCode = Schema::string();
        $properties->enrollmentMethodCode->enum = array(
            self::CALL_CENTER,
            self::HUMAN_RESOURCES,
            self::INTERNET_OR_SELF_SERVICE,
            self::MOBILE,
            self::ONE_ON_ONE,
            self::PAPER,
        );
        $properties->enrollmentMethodCode->setFromRef('#/$defs/EnrollmentMethod');
        $properties->employeeEnrollmentLocationAddress = DefsPostalAddress::schema();
        $properties->enrollmentCityName = Schema::string();
        $properties->enrollmentStateProvinceCode = Schema::string();
        $properties->enrollmentStateProvinceCode->enum = array(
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
        $properties->enrollmentStateProvinceCode->setFromRef('#/$defs/StateProvince');
        $ownerSchema->type = Schema::OBJECT;
        $ownerSchema->required = array(
            self::names()->enrollmentInformationID,
        );
        $ownerSchema->defs = (object)[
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
        $ownerSchema->setFromRef('#/$defs/EnrollmentInformation');
    }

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
     * @param string $enrollmentMethodCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setEnrollmentMethodCode($enrollmentMethodCode)
    {
        $this->enrollmentMethodCode = $enrollmentMethodCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param DefsPostalAddress $employeeEnrollmentLocationAddress
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setEmployeeEnrollmentLocationAddress(DefsPostalAddress $employeeEnrollmentLocationAddress)
    {
        $this->employeeEnrollmentLocationAddress = $employeeEnrollmentLocationAddress;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $enrollmentCityName
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setEnrollmentCityName($enrollmentCityName)
    {
        $this->enrollmentCityName = $enrollmentCityName;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $enrollmentStateProvinceCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setEnrollmentStateProvinceCode($enrollmentStateProvinceCode)
    {
        $this->enrollmentStateProvinceCode = $enrollmentStateProvinceCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}