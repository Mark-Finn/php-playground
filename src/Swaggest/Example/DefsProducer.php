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
 * Built from #/$defs/Producer
 */
class DefsProducer extends ClassStructure
{
    /** @var string */
    public $producerPartyID;

    /** @var string */
    public $producerFirstName;

    /** @var string */
    public $producerLastName;

    /** @var DefsCarrierProducerNumber[]|array */
    public $carrierProducerNumber;

    /** @var DefsProducerLicense[]|array */
    public $producerLicense;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->producerPartyID = Schema::string();
        $properties->producerFirstName = Schema::string();
        $properties->producerLastName = Schema::string();
        $properties->carrierProducerNumber = Schema::arr();
        $properties->carrierProducerNumber->items = DefsCarrierProducerNumber::schema();
        $properties->carrierProducerNumber->minItems = 0;
        $properties->carrierProducerNumber->defs = (object)[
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
        ];
        $properties->producerLicense = Schema::arr();
        $properties->producerLicense->items = DefsProducerLicense::schema();
        $properties->producerLicense->minItems = 0;
        $properties->producerLicense->defs = (object)[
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
        $ownerSchema->type = Schema::OBJECT;
        $ownerSchema->required = array(
            self::names()->producerPartyID,
        );
        $ownerSchema->defs = (object)[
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
        $ownerSchema->setFromRef('#/$defs/Producer');
    }

    /**
     * @param string $producerPartyID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setProducerPartyID($producerPartyID)
    {
        $this->producerPartyID = $producerPartyID;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $producerFirstName
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setProducerFirstName($producerFirstName)
    {
        $this->producerFirstName = $producerFirstName;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $producerLastName
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setProducerLastName($producerLastName)
    {
        $this->producerLastName = $producerLastName;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param DefsCarrierProducerNumber[]|array $carrierProducerNumber
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCarrierProducerNumber($carrierProducerNumber)
    {
        $this->carrierProducerNumber = $carrierProducerNumber;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param DefsProducerLicense[]|array $producerLicense
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setProducerLicense($producerLicense)
    {
        $this->producerLicense = $producerLicense;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}