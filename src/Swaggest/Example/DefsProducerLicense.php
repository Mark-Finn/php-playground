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
 * Built from #/$defs/ProducerLicense
 */
class DefsProducerLicense extends ClassStructure
{
    const LIFE_HEALTH = 'LifeHealth';

    const HEALTH = 'Health';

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
    public $producerLicenseID;

    /** @var string */
    public $producerLicenseTypeCode;

    /** @var string */
    public $producerLicenseStateProvinceCode;

    /** @var string */
    public $producerLicenseNumber;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->producerLicenseID = Schema::string();
        $properties->producerLicenseTypeCode = Schema::string();
        $properties->producerLicenseTypeCode->enum = array(
            self::LIFE_HEALTH,
            self::HEALTH,
        );
        $properties->producerLicenseTypeCode->setFromRef('#/$defs/ProducerLicenseType');
        $properties->producerLicenseStateProvinceCode = Schema::string();
        $properties->producerLicenseStateProvinceCode->enum = array(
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
        $properties->producerLicenseStateProvinceCode->setFromRef('#/$defs/StateProvince');
        $properties->producerLicenseNumber = Schema::string();
        $ownerSchema->type = Schema::OBJECT;
        $ownerSchema->required = array(
            self::names()->producerLicenseID,
            self::names()->producerLicenseTypeCode,
            self::names()->producerLicenseStateProvinceCode,
            self::names()->producerLicenseNumber,
        );
        $ownerSchema->defs = (object)[
            'ProducerLicenseType' => (object)[
                'enum' => [
                    'LifeHealth',
                    'Health',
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
        ];
        $ownerSchema->setFromRef('#/$defs/ProducerLicense');
    }

    /**
     * @param string $producerLicenseID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setProducerLicenseID($producerLicenseID)
    {
        $this->producerLicenseID = $producerLicenseID;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $producerLicenseTypeCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setProducerLicenseTypeCode($producerLicenseTypeCode)
    {
        $this->producerLicenseTypeCode = $producerLicenseTypeCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $producerLicenseStateProvinceCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setProducerLicenseStateProvinceCode($producerLicenseStateProvinceCode)
    {
        $this->producerLicenseStateProvinceCode = $producerLicenseStateProvinceCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $producerLicenseNumber
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setProducerLicenseNumber($producerLicenseNumber)
    {
        $this->producerLicenseNumber = $producerLicenseNumber;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}