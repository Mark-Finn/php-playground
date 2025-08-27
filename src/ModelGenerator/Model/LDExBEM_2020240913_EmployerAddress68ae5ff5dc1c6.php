<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6 implements JSONModelInterface
{
    

    
        /** @var string */
        protected $firstLineAddress;
    
        /** @var string|null */
        protected $secondLineAddress;
    
        /** @var string|null */
        protected $thirdLineAddress;
    
        /** @var string */
        protected $cityName;
    
        /** @var string|null */
        protected $stateProvinceCode;
    
        /** @var string */
        protected $postalCode;
    
        /** @var string|null */
        protected $countryCode;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6 constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processFirstLineAddress($rawModelDataInput);
            
        
            
                $this->processSecondLineAddress($rawModelDataInput);
            
        
            
                $this->processThirdLineAddress($rawModelDataInput);
            
        
            
                $this->processCityName($rawModelDataInput);
            
        
            
                $this->processStateProvinceCode($rawModelDataInput);
            
        
            
                $this->processPostalCode($rawModelDataInput);
            
        
            
                $this->processCountryCode($rawModelDataInput);
            
        

        
            if (count($this->_errorRegistry->getErrors())) {
                throw $this->_errorRegistry;
            }
        

        $this->_rawModelDataInput = $rawModelDataInput;

        
    }

    

    /**
     * Get the raw input used to set up the model
     *
     * @return array
     */
    public function getRawModelDataInput(): array
    {
        return $this->_rawModelDataInput;
    }

    
        
            /**
             * Get the value of firstLineAddress.
             *
             * 
             *
             * @return string
             */
            public function getFirstLineAddress()
                : string
            {
                

                return $this->firstLineAddress;
            }

            

            /**
             * Extract the value, perform validations and set the property firstLineAddress
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processFirstLineAddress(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('firstLineAddress', $modelData) ? $modelData['firstLineAddress'] : $this->firstLineAddress;

                

                $this->firstLineAddress = $this->validateFirstLineAddress($value, $modelData);
            }

            /**
             * Execute all validators for the property firstLineAddress
             */
            protected function validateFirstLineAddress($value, array $modelData)
            {
                
                    

if (!array_key_exists('firstLineAddress', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'firstLineAddress',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'firstLineAddress',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of secondLineAddress.
             *
             * 
             *
             * @return string|null
             */
            public function getSecondLineAddress()
                : ?string
            {
                

                return $this->secondLineAddress;
            }

            

            /**
             * Extract the value, perform validations and set the property secondLineAddress
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processSecondLineAddress(array $modelData): void
            {
                
                    
                        if (!array_key_exists('secondLineAddress', $modelData) && $this->secondLineAddress === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('secondLineAddress', $modelData) ? $modelData['secondLineAddress'] : $this->secondLineAddress;

                

                $this->secondLineAddress = $this->validateSecondLineAddress($value, $modelData);
            }

            /**
             * Execute all validators for the property secondLineAddress
             */
            protected function validateSecondLineAddress($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'secondLineAddress',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of thirdLineAddress.
             *
             * 
             *
             * @return string|null
             */
            public function getThirdLineAddress()
                : ?string
            {
                

                return $this->thirdLineAddress;
            }

            

            /**
             * Extract the value, perform validations and set the property thirdLineAddress
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processThirdLineAddress(array $modelData): void
            {
                
                    
                        if (!array_key_exists('thirdLineAddress', $modelData) && $this->thirdLineAddress === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('thirdLineAddress', $modelData) ? $modelData['thirdLineAddress'] : $this->thirdLineAddress;

                

                $this->thirdLineAddress = $this->validateThirdLineAddress($value, $modelData);
            }

            /**
             * Execute all validators for the property thirdLineAddress
             */
            protected function validateThirdLineAddress($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'thirdLineAddress',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of cityName.
             *
             * 
             *
             * @return string
             */
            public function getCityName()
                : string
            {
                

                return $this->cityName;
            }

            

            /**
             * Extract the value, perform validations and set the property cityName
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCityName(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('cityName', $modelData) ? $modelData['cityName'] : $this->cityName;

                

                $this->cityName = $this->validateCityName($value, $modelData);
            }

            /**
             * Execute all validators for the property cityName
             */
            protected function validateCityName($value, array $modelData)
            {
                
                    

if (!array_key_exists('cityName', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'cityName',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'cityName',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of stateProvinceCode.
             *
             * 
             *
             * @return string|null
             */
            public function getStateProvinceCode()
                : ?string
            {
                

                return $this->stateProvinceCode;
            }

            

            /**
             * Extract the value, perform validations and set the property stateProvinceCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processStateProvinceCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('stateProvinceCode', $modelData) && $this->stateProvinceCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('stateProvinceCode', $modelData) ? $modelData['stateProvinceCode'] : $this->stateProvinceCode;

                

                $this->stateProvinceCode = $this->validateStateProvinceCode($value, $modelData);
            }

            /**
             * Execute all validators for the property stateProvinceCode
             */
            protected function validateStateProvinceCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'stateProvinceCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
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
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'stateProvinceCode',
  1 => 
  array (
    0 => 'AL',
    1 => 'AK',
    2 => 'AZ',
    3 => 'AR',
    4 => 'CA',
    5 => 'CO',
    6 => 'CT',
    7 => 'DE',
    8 => 'FL',
    9 => 'GA',
    10 => 'HI',
    11 => 'ID',
    12 => 'IL',
    13 => 'IN',
    14 => 'IA',
    15 => 'KS',
    16 => 'KY',
    17 => 'LA',
    18 => 'ME',
    19 => 'MD',
    20 => 'MA',
    21 => 'MI',
    22 => 'MN',
    23 => 'MS',
    24 => 'MO',
    25 => 'MT',
    26 => 'NE',
    27 => 'NV',
    28 => 'NH',
    29 => 'NJ',
    30 => 'NM',
    31 => 'NY',
    32 => 'NC',
    33 => 'ND',
    34 => 'OH',
    35 => 'OK',
    36 => 'OR',
    37 => 'PA',
    38 => 'RI',
    39 => 'SC',
    40 => 'SD',
    41 => 'TN',
    42 => 'TX',
    43 => 'UT',
    44 => 'VT',
    45 => 'VA',
    46 => 'WA',
    47 => 'WV',
    48 => 'WI',
    49 => 'WY',
    50 => 'DC',
    51 => 'AS',
    52 => 'GU',
    53 => 'MP',
    54 => 'PR',
    55 => 'UM',
    56 => 'VI',
    57 => 'AB',
    58 => 'BC',
    59 => 'MB',
    60 => 'NB',
    61 => 'NL',
    62 => 'NS',
    63 => 'ON',
    64 => 'PE',
    65 => 'QC',
    66 => 'SK',
    67 => 'NT',
    68 => 'NU',
    69 => 'YT',
    70 => 'AG',
    71 => 'BS',
    72 => 'CM',
    73 => 'CS',
    74 => 'CH',
    75 => 'CL',
    76 => 'DF',
    77 => 'DG',
    78 => 'GT',
    79 => 'GR',
    80 => 'HG',
    81 => 'JA',
    82 => 'EM',
    83 => 'NA',
    84 => 'OA',
    85 => 'PU',
    86 => 'QT',
    87 => 'QR',
    88 => 'SL',
    89 => 'SI',
    90 => 'SO',
    91 => 'TB',
    92 => 'TM',
    93 => 'TL',
    94 => 'VE',
    95 => 'YU',
    96 => 'ZA',
    97 => 'AA',
    98 => 'AE',
    99 => 'AP',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of postalCode.
             *
             * 
             *
             * @return string
             */
            public function getPostalCode()
                : string
            {
                

                return $this->postalCode;
            }

            

            /**
             * Extract the value, perform validations and set the property postalCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processPostalCode(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('postalCode', $modelData) ? $modelData['postalCode'] : $this->postalCode;

                

                $this->postalCode = $this->validatePostalCode($value, $modelData);
            }

            /**
             * Execute all validators for the property postalCode
             */
            protected function validatePostalCode($value, array $modelData)
            {
                
                    

if (!array_key_exists('postalCode', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'postalCode',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'postalCode',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of countryCode.
             *
             * 
             *
             * @return string|null
             */
            public function getCountryCode()
                : ?string
            {
                

                return $this->countryCode;
            }

            

            /**
             * Extract the value, perform validations and set the property countryCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCountryCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('countryCode', $modelData) && $this->countryCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('countryCode', $modelData) ? $modelData['countryCode'] : $this->countryCode;

                

                $this->countryCode = $this->validateCountryCode($value, $modelData);
            }

            /**
             * Execute all validators for the property countryCode
             */
            protected function validateCountryCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'countryCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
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
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'countryCode',
  1 => 
  array (
    0 => 'AF',
    1 => 'AL',
    2 => 'DZ',
    3 => 'AD',
    4 => 'AO',
    5 => 'AG',
    6 => 'AR',
    7 => 'AM',
    8 => 'AU',
    9 => 'AT',
    10 => 'AZ',
    11 => 'BS',
    12 => 'BH',
    13 => 'BD',
    14 => 'BB',
    15 => 'BY',
    16 => 'BE',
    17 => 'BZ',
    18 => 'BJ',
    19 => 'BT',
    20 => 'BO',
    21 => 'BA',
    22 => 'BW',
    23 => 'BR',
    24 => 'BN',
    25 => 'BG',
    26 => 'BF',
    27 => 'BI',
    28 => 'CV',
    29 => 'KH',
    30 => 'CM',
    31 => 'CA',
    32 => 'CF',
    33 => 'TD',
    34 => 'CL',
    35 => 'CN',
    36 => 'CO',
    37 => 'KM',
    38 => 'CG',
    39 => 'CD',
    40 => 'CR',
    41 => 'CI',
    42 => 'HR',
    43 => 'CU',
    44 => 'CY',
    45 => 'CZ',
    46 => 'DK',
    47 => 'DJ',
    48 => 'DM',
    49 => 'DO',
    50 => 'EC',
    51 => 'EG',
    52 => 'SV',
    53 => 'GQ',
    54 => 'ER',
    55 => 'EE',
    56 => 'SZ',
    57 => 'ET',
    58 => 'FJ',
    59 => 'FI',
    60 => 'FR',
    61 => 'GA',
    62 => 'GM',
    63 => 'GE',
    64 => 'DE',
    65 => 'GH',
    66 => 'GR',
    67 => 'GD',
    68 => 'GT',
    69 => 'GN',
    70 => 'GW',
    71 => 'GY',
    72 => 'HT',
    73 => 'VA',
    74 => 'HN',
    75 => 'HU',
    76 => 'IS',
    77 => 'IN',
    78 => 'ID',
    79 => 'IR',
    80 => 'IQ',
    81 => 'IE',
    82 => 'IL',
    83 => 'IT',
    84 => 'JM',
    85 => 'JP',
    86 => 'JO',
    87 => 'KZ',
    88 => 'KE',
    89 => 'KI',
    90 => 'KP',
    91 => 'KR',
    92 => 'KW',
    93 => 'KG',
    94 => 'LA',
    95 => 'LV',
    96 => 'LB',
    97 => 'LS',
    98 => 'LR',
    99 => 'LY',
    100 => 'LI',
    101 => 'LT',
    102 => 'LU',
    103 => 'MG',
    104 => 'MW',
    105 => 'MY',
    106 => 'MV',
    107 => 'ML',
    108 => 'MT',
    109 => 'MH',
    110 => 'MR',
    111 => 'MU',
    112 => 'MX',
    113 => 'FM',
    114 => 'MD',
    115 => 'MC',
    116 => 'MN',
    117 => 'ME',
    118 => 'MA',
    119 => 'MZ',
    120 => 'MM',
    121 => 'NA',
    122 => 'NR',
    123 => 'NP',
    124 => 'NL',
    125 => 'NZ',
    126 => 'NI',
    127 => 'NE',
    128 => 'NG',
    129 => 'MK',
    130 => 'NO',
    131 => 'OM',
    132 => 'PK',
    133 => 'PW',
    134 => 'PA',
    135 => 'PG',
    136 => 'PY',
    137 => 'PE',
    138 => 'PH',
    139 => 'PL',
    140 => 'PT',
    141 => 'QA',
    142 => 'RO',
    143 => 'RU',
    144 => 'RW',
    145 => 'KN',
    146 => 'LC',
    147 => 'VC',
    148 => 'WS',
    149 => 'SM',
    150 => 'ST',
    151 => 'SA',
    152 => 'SN',
    153 => 'RS',
    154 => 'SC',
    155 => 'SL',
    156 => 'SG',
    157 => 'SK',
    158 => 'SI',
    159 => 'SB',
    160 => 'SO',
    161 => 'ZA',
    162 => 'SS',
    163 => 'ES',
    164 => 'LK',
    165 => 'SD',
    166 => 'SR',
    167 => 'SE',
    168 => 'CH',
    169 => 'SY',
    170 => 'TJ',
    171 => 'TZ',
    172 => 'TH',
    173 => 'TL',
    174 => 'TG',
    175 => 'TO',
    176 => 'TT',
    177 => 'TN',
    178 => 'TR',
    179 => 'TM',
    180 => 'TV',
    181 => 'UG',
    182 => 'UA',
    183 => 'AE',
    184 => 'GB',
    185 => 'US',
    186 => 'UY',
    187 => 'UZ',
    188 => 'VU',
    189 => 'VE',
    190 => 'VN',
    191 => 'YE',
    192 => 'ZM',
    193 => 'ZW',
  ),
)));
}

                

                return $value;
            }
        
    

    
}

// @codeCoverageIgnoreEnd
