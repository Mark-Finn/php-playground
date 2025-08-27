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
 * Built from #/$defs/CoverageDeduction
 */
class DefsCoverageDeduction extends ClassStructure
{
    const MEDICAL = 'Medical';

    const DENTAL = 'Dental';

    const VISION = 'Vision';

    const ADOPTIVE_ASSISTANCE = 'AdoptiveAssistance';

    const ACCIDENTAL_DEATH_DISMEMBERMENT = 'AccidentalDeath&Dismemberment';

    const DEPENDENT_CARE_ASSISTANCE = 'DependentCareAssistance';

    const DISABILITY = 'Disability';

    const FREE_FORM = 'FreeForm';

    const HEALTH = 'Health';

    const HOSPITALIZATION = 'Hospitalization';

    const LEGAL_SERVICES = 'LegalServices';

    const LIFE = 'Life';

    const LOCALITY_TAX = 'LocalityTax';

    const REMIMBURSEMENT_HEALTHCARE_EXPENSES = 'RemimbursementHealthcareExpenses';

    const PENSION_CONTRIBUTION = 'PensionContribution';

    const STATE_INCOME_TAX = 'StateIncomeTax';

    const STATE_LEAVE_CONTRIBUTION = 'StateLeaveContribution';

    const SUPPLEMENTAL_LIFE = 'SupplementalLife';

    const UNEMPLOYMENT_TAX = 'UnemploymentTax';

    const CONST_401_K = '401(k)';

    const MULTIPLE401_K = 'Multiple401K';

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

    const POST_TAX = 'PostTax';

    const PRE_TAX = 'PreTax';

    /** @var string */
    public $deductionTypeCode;

    /** @var float */
    public $deductionAmount;

    /** @var int */
    public $deductionFrequencyQuantity;

    /** @var string */
    public $deductionTypeFreeFormValueString;

    /** @var string */
    public $deductionTypeStateProvinceCode;

    /** @var string */
    public $deductionTypePreTaxCode;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->deductionTypeCode = Schema::string();
        $properties->deductionTypeCode->enum = array(
            self::MEDICAL,
            self::DENTAL,
            self::VISION,
            self::ADOPTIVE_ASSISTANCE,
            self::ACCIDENTAL_DEATH_DISMEMBERMENT,
            self::DEPENDENT_CARE_ASSISTANCE,
            self::DISABILITY,
            self::FREE_FORM,
            self::HEALTH,
            self::HOSPITALIZATION,
            self::LEGAL_SERVICES,
            self::LIFE,
            self::LOCALITY_TAX,
            self::REMIMBURSEMENT_HEALTHCARE_EXPENSES,
            self::PENSION_CONTRIBUTION,
            self::STATE_INCOME_TAX,
            self::STATE_LEAVE_CONTRIBUTION,
            self::SUPPLEMENTAL_LIFE,
            self::UNEMPLOYMENT_TAX,
            self::CONST_401_K,
            self::MULTIPLE401_K,
        );
        $properties->deductionAmount = Schema::number();
        $properties->deductionFrequencyQuantity = Schema::integer();
        $properties->deductionTypeFreeFormValueString = Schema::string();
        $properties->deductionTypeStateProvinceCode = Schema::string();
        $properties->deductionTypeStateProvinceCode->enum = array(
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
        $properties->deductionTypeStateProvinceCode->setFromRef('#/$defs/StateProvince');
        $properties->deductionTypePreTaxCode = Schema::string();
        $properties->deductionTypePreTaxCode->enum = array(
            self::POST_TAX,
            self::PRE_TAX,
        );
        $properties->deductionTypePreTaxCode->setFromRef('#/$defs/PreTax');
        $ownerSchema->type = Schema::OBJECT;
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
            'PreTax' => (object)[
                'enum' => [
                    'PostTax',
                    'PreTax',
                ],
                'type' => 'string',
            ],
        ];
        $ownerSchema->setFromRef('#/$defs/CoverageDeduction');
    }

    /**
     * @param string $deductionTypeCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setDeductionTypeCode($deductionTypeCode)
    {
        $this->deductionTypeCode = $deductionTypeCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $deductionAmount
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setDeductionAmount($deductionAmount)
    {
        $this->deductionAmount = $deductionAmount;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param int $deductionFrequencyQuantity
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setDeductionFrequencyQuantity($deductionFrequencyQuantity)
    {
        $this->deductionFrequencyQuantity = $deductionFrequencyQuantity;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $deductionTypeFreeFormValueString
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setDeductionTypeFreeFormValueString($deductionTypeFreeFormValueString)
    {
        $this->deductionTypeFreeFormValueString = $deductionTypeFreeFormValueString;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $deductionTypeStateProvinceCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setDeductionTypeStateProvinceCode($deductionTypeStateProvinceCode)
    {
        $this->deductionTypeStateProvinceCode = $deductionTypeStateProvinceCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $deductionTypePreTaxCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setDeductionTypePreTaxCode($deductionTypePreTaxCode)
    {
        $this->deductionTypePreTaxCode = $deductionTypePreTaxCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}