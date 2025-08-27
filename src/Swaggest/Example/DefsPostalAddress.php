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
 * Built from #/$defs/PostalAddress
 */
class DefsPostalAddress extends ClassStructure
{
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

    const AF = 'AF';

    const DZ = 'DZ';

    const AD = 'AD';

    const AO = 'AO';

    const AM = 'AM';

    const AU = 'AU';

    const AT = 'AT';

    const BH = 'BH';

    const BD = 'BD';

    const BB = 'BB';

    const BY = 'BY';

    const BE = 'BE';

    const BZ = 'BZ';

    const BJ = 'BJ';

    const BT = 'BT';

    const BO = 'BO';

    const BA = 'BA';

    const BW = 'BW';

    const BR = 'BR';

    const BN = 'BN';

    const BG = 'BG';

    const BF = 'BF';

    const BI = 'BI';

    const CV = 'CV';

    const KH = 'KH';

    const CF = 'CF';

    const TD = 'TD';

    const CN = 'CN';

    const KM = 'KM';

    const CG = 'CG';

    const CD = 'CD';

    const CR = 'CR';

    const CI = 'CI';

    const HR = 'HR';

    const CU = 'CU';

    const CY = 'CY';

    const CZ = 'CZ';

    const DK = 'DK';

    const DJ = 'DJ';

    const DM = 'DM';

    const _DO = 'DO';

    const EC = 'EC';

    const EG = 'EG';

    const SV = 'SV';

    const GQ = 'GQ';

    const ER = 'ER';

    const EE = 'EE';

    const SZ = 'SZ';

    const ET = 'ET';

    const FJ = 'FJ';

    const FI = 'FI';

    const FR = 'FR';

    const GM = 'GM';

    const GE = 'GE';

    const GH = 'GH';

    const GD = 'GD';

    const GN = 'GN';

    const GW = 'GW';

    const GY = 'GY';

    const HT = 'HT';

    const HN = 'HN';

    const HU = 'HU';

    const IS = 'IS';

    const IR = 'IR';

    const IQ = 'IQ';

    const IE = 'IE';

    const IT = 'IT';

    const JM = 'JM';

    const JP = 'JP';

    const JO = 'JO';

    const KZ = 'KZ';

    const KE = 'KE';

    const KI = 'KI';

    const KP = 'KP';

    const KR = 'KR';

    const KW = 'KW';

    const KG = 'KG';

    const LV = 'LV';

    const LB = 'LB';

    const LS = 'LS';

    const LR = 'LR';

    const LY = 'LY';

    const LI = 'LI';

    const LT = 'LT';

    const LU = 'LU';

    const MG = 'MG';

    const MW = 'MW';

    const MY = 'MY';

    const MV = 'MV';

    const ML = 'ML';

    const MH = 'MH';

    const MR = 'MR';

    const MU = 'MU';

    const MX = 'MX';

    const FM = 'FM';

    const MC = 'MC';

    const MZ = 'MZ';

    const MM = 'MM';

    const NR = 'NR';

    const NP = 'NP';

    const NZ = 'NZ';

    const NI = 'NI';

    const NG = 'NG';

    const MK = 'MK';

    const NO = 'NO';

    const OM = 'OM';

    const PK = 'PK';

    const PW = 'PW';

    const PG = 'PG';

    const PY = 'PY';

    const PH = 'PH';

    const PL = 'PL';

    const PT = 'PT';

    const QA = 'QA';

    const RO = 'RO';

    const RU = 'RU';

    const RW = 'RW';

    const KN = 'KN';

    const LC = 'LC';

    const VC = 'VC';

    const WS = 'WS';

    const SM = 'SM';

    const ST = 'ST';

    const SA = 'SA';

    const SN = 'SN';

    const RS = 'RS';

    const SG = 'SG';

    const SB = 'SB';

    const SS = 'SS';

    const ES = 'ES';

    const LK = 'LK';

    const SR = 'SR';

    const SE = 'SE';

    const SY = 'SY';

    const TJ = 'TJ';

    const TZ = 'TZ';

    const TH = 'TH';

    const TG = 'TG';

    const TO = 'TO';

    const TT = 'TT';

    const TR = 'TR';

    const TV = 'TV';

    const UG = 'UG';

    const UA = 'UA';

    const GB = 'GB';

    const US = 'US';

    const UY = 'UY';

    const UZ = 'UZ';

    const VU = 'VU';

    const VN = 'VN';

    const YE = 'YE';

    const ZM = 'ZM';

    const ZW = 'ZW';

    /** @var string */
    public $firstLineAddress;

    /** @var string */
    public $secondLineAddress;

    /** @var string */
    public $thirdLineAddress;

    /** @var string */
    public $cityName;

    /** @var string */
    public $stateProvinceCode;

    /** @var string */
    public $postalCode;

    /** @var string */
    public $countryCode;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->firstLineAddress = Schema::string();
        $properties->secondLineAddress = Schema::string();
        $properties->thirdLineAddress = Schema::string();
        $properties->cityName = Schema::string();
        $properties->stateProvinceCode = Schema::string();
        $properties->stateProvinceCode->enum = array(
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
        $properties->stateProvinceCode->setFromRef('#/$defs/StateProvince');
        $properties->postalCode = Schema::string();
        $properties->countryCode = Schema::string();
        $properties->countryCode->enum = array(
            self::AF,
            self::AL,
            self::DZ,
            self::AD,
            self::AO,
            self::AG,
            self::AR,
            self::AM,
            self::AU,
            self::AT,
            self::AZ,
            self::BS,
            self::BH,
            self::BD,
            self::BB,
            self::BY,
            self::BE,
            self::BZ,
            self::BJ,
            self::BT,
            self::BO,
            self::BA,
            self::BW,
            self::BR,
            self::BN,
            self::BG,
            self::BF,
            self::BI,
            self::CV,
            self::KH,
            self::CM,
            self::CA,
            self::CF,
            self::TD,
            self::CL,
            self::CN,
            self::CO,
            self::KM,
            self::CG,
            self::CD,
            self::CR,
            self::CI,
            self::HR,
            self::CU,
            self::CY,
            self::CZ,
            self::DK,
            self::DJ,
            self::DM,
            self::_DO,
            self::EC,
            self::EG,
            self::SV,
            self::GQ,
            self::ER,
            self::EE,
            self::SZ,
            self::ET,
            self::FJ,
            self::FI,
            self::FR,
            self::GA,
            self::GM,
            self::GE,
            self::DE,
            self::GH,
            self::GR,
            self::GD,
            self::GT,
            self::GN,
            self::GW,
            self::GY,
            self::HT,
            self::VA,
            self::HN,
            self::HU,
            self::IS,
            self::IN,
            self::ID,
            self::IR,
            self::IQ,
            self::IE,
            self::IL,
            self::IT,
            self::JM,
            self::JP,
            self::JO,
            self::KZ,
            self::KE,
            self::KI,
            self::KP,
            self::KR,
            self::KW,
            self::KG,
            self::LA,
            self::LV,
            self::LB,
            self::LS,
            self::LR,
            self::LY,
            self::LI,
            self::LT,
            self::LU,
            self::MG,
            self::MW,
            self::MY,
            self::MV,
            self::ML,
            self::MT,
            self::MH,
            self::MR,
            self::MU,
            self::MX,
            self::FM,
            self::MD,
            self::MC,
            self::MN,
            self::ME,
            self::MA,
            self::MZ,
            self::MM,
            self::NA,
            self::NR,
            self::NP,
            self::NL,
            self::NZ,
            self::NI,
            self::NE,
            self::NG,
            self::MK,
            self::NO,
            self::OM,
            self::PK,
            self::PW,
            self::PA,
            self::PG,
            self::PY,
            self::PE,
            self::PH,
            self::PL,
            self::PT,
            self::QA,
            self::RO,
            self::RU,
            self::RW,
            self::KN,
            self::LC,
            self::VC,
            self::WS,
            self::SM,
            self::ST,
            self::SA,
            self::SN,
            self::RS,
            self::SC,
            self::SL,
            self::SG,
            self::SK,
            self::SI,
            self::SB,
            self::SO,
            self::ZA,
            self::SS,
            self::ES,
            self::LK,
            self::SD,
            self::SR,
            self::SE,
            self::CH,
            self::SY,
            self::TJ,
            self::TZ,
            self::TH,
            self::TL,
            self::TG,
            self::TO,
            self::TT,
            self::TN,
            self::TR,
            self::TM,
            self::TV,
            self::UG,
            self::UA,
            self::AE,
            self::GB,
            self::US,
            self::UY,
            self::UZ,
            self::VU,
            self::VE,
            self::VN,
            self::YE,
            self::ZM,
            self::ZW,
        );
        $properties->countryCode->setFromRef('#/$defs/Country');
        $ownerSchema->type = Schema::OBJECT;
        $ownerSchema->required = array(
            self::names()->firstLineAddress,
            self::names()->cityName,
            self::names()->postalCode,
        );
        $ownerSchema->defs = (object)[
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
        $ownerSchema->setFromRef('#/$defs/PostalAddress');
    }

    /**
     * @param string $firstLineAddress
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setFirstLineAddress($firstLineAddress)
    {
        $this->firstLineAddress = $firstLineAddress;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $secondLineAddress
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setSecondLineAddress($secondLineAddress)
    {
        $this->secondLineAddress = $secondLineAddress;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $thirdLineAddress
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setThirdLineAddress($thirdLineAddress)
    {
        $this->thirdLineAddress = $thirdLineAddress;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $cityName
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCityName($cityName)
    {
        $this->cityName = $cityName;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $stateProvinceCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setStateProvinceCode($stateProvinceCode)
    {
        $this->stateProvinceCode = $stateProvinceCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $postalCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setPostalCode($postalCode)
    {
        $this->postalCode = $postalCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $countryCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCountryCode($countryCode)
    {
        $this->countryCode = $countryCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}