<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_ItemofarraycoverageDeduction68ae5ff5e5052

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_ItemofarraycoverageDeduction68ae5ff5e5052 implements JSONModelInterface
{
    

    
        /** @var string|null */
        protected $deductionTypeCode;
    
        /** @var float|null */
        protected $deductionAmount;
    
        /** @var int|null */
        protected $deductionFrequencyQuantity;
    
        /** @var string|null */
        protected $deductionTypeFreeFormValueString;
    
        /** @var string|null */
        protected $deductionTypeStateProvinceCode;
    
        /** @var string|null */
        protected $deductionTypePreTaxCode;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_ItemofarraycoverageDeduction68ae5ff5e5052 constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processDeductionTypeCode($rawModelDataInput);
            
        
            
                $this->processDeductionAmount($rawModelDataInput);
            
        
            
                $this->processDeductionFrequencyQuantity($rawModelDataInput);
            
        
            
                $this->processDeductionTypeFreeFormValueString($rawModelDataInput);
            
        
            
                $this->processDeductionTypeStateProvinceCode($rawModelDataInput);
            
        
            
                $this->processDeductionTypePreTaxCode($rawModelDataInput);
            
        

        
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
             * Get the value of deductionTypeCode.
             *
             * 
             *
             * @return string|null
             */
            public function getDeductionTypeCode()
                : ?string
            {
                

                return $this->deductionTypeCode;
            }

            

            /**
             * Extract the value, perform validations and set the property deductionTypeCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processDeductionTypeCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('deductionTypeCode', $modelData) && $this->deductionTypeCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('deductionTypeCode', $modelData) ? $modelData['deductionTypeCode'] : $this->deductionTypeCode;

                

                $this->deductionTypeCode = $this->validateDeductionTypeCode($value, $modelData);
            }

            /**
             * Execute all validators for the property deductionTypeCode
             */
            protected function validateDeductionTypeCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'deductionTypeCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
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
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'deductionTypeCode',
  1 => 
  array (
    0 => 'Medical',
    1 => 'Dental',
    2 => 'Vision',
    3 => 'AdoptiveAssistance',
    4 => 'AccidentalDeath&Dismemberment',
    5 => 'DependentCareAssistance',
    6 => 'Disability',
    7 => 'FreeForm',
    8 => 'Health',
    9 => 'Hospitalization',
    10 => 'LegalServices',
    11 => 'Life',
    12 => 'LocalityTax',
    13 => 'RemimbursementHealthcareExpenses',
    14 => 'PensionContribution',
    15 => 'StateIncomeTax',
    16 => 'StateLeaveContribution',
    17 => 'SupplementalLife',
    18 => 'UnemploymentTax',
    19 => '401(k)',
    20 => 'Multiple401K',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of deductionAmount.
             *
             * 
             *
             * @return float|null
             */
            public function getDeductionAmount()
                : ?float
            {
                

                return $this->deductionAmount;
            }

            

            /**
             * Extract the value, perform validations and set the property deductionAmount
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processDeductionAmount(array $modelData): void
            {
                
                    
                        if (!array_key_exists('deductionAmount', $modelData) && $this->deductionAmount === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('deductionAmount', $modelData) ? $modelData['deductionAmount'] : $this->deductionAmount;

                $value = is_int($value) ? (float) $value : $value;

                $this->deductionAmount = $this->validateDeductionAmount($value, $modelData);
            }

            /**
             * Execute all validators for the property deductionAmount
             */
            protected function validateDeductionAmount($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'deductionAmount',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of deductionFrequencyQuantity.
             *
             * 
             *
             * @return int|null
             */
            public function getDeductionFrequencyQuantity()
                : ?int
            {
                

                return $this->deductionFrequencyQuantity;
            }

            

            /**
             * Extract the value, perform validations and set the property deductionFrequencyQuantity
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processDeductionFrequencyQuantity(array $modelData): void
            {
                
                    
                        if (!array_key_exists('deductionFrequencyQuantity', $modelData) && $this->deductionFrequencyQuantity === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('deductionFrequencyQuantity', $modelData) ? $modelData['deductionFrequencyQuantity'] : $this->deductionFrequencyQuantity;

                

                $this->deductionFrequencyQuantity = $this->validateDeductionFrequencyQuantity($value, $modelData);
            }

            /**
             * Execute all validators for the property deductionFrequencyQuantity
             */
            protected function validateDeductionFrequencyQuantity($value, array $modelData)
            {
                
                    

if (!is_int($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'deductionFrequencyQuantity',
  1 => 'int',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of deductionTypeFreeFormValueString.
             *
             * 
             *
             * @return string|null
             */
            public function getDeductionTypeFreeFormValueString()
                : ?string
            {
                

                return $this->deductionTypeFreeFormValueString;
            }

            

            /**
             * Extract the value, perform validations and set the property deductionTypeFreeFormValueString
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processDeductionTypeFreeFormValueString(array $modelData): void
            {
                
                    
                        if (!array_key_exists('deductionTypeFreeFormValueString', $modelData) && $this->deductionTypeFreeFormValueString === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('deductionTypeFreeFormValueString', $modelData) ? $modelData['deductionTypeFreeFormValueString'] : $this->deductionTypeFreeFormValueString;

                

                $this->deductionTypeFreeFormValueString = $this->validateDeductionTypeFreeFormValueString($value, $modelData);
            }

            /**
             * Execute all validators for the property deductionTypeFreeFormValueString
             */
            protected function validateDeductionTypeFreeFormValueString($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'deductionTypeFreeFormValueString',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of deductionTypeStateProvinceCode.
             *
             * 
             *
             * @return string|null
             */
            public function getDeductionTypeStateProvinceCode()
                : ?string
            {
                

                return $this->deductionTypeStateProvinceCode;
            }

            

            /**
             * Extract the value, perform validations and set the property deductionTypeStateProvinceCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processDeductionTypeStateProvinceCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('deductionTypeStateProvinceCode', $modelData) && $this->deductionTypeStateProvinceCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('deductionTypeStateProvinceCode', $modelData) ? $modelData['deductionTypeStateProvinceCode'] : $this->deductionTypeStateProvinceCode;

                

                $this->deductionTypeStateProvinceCode = $this->validateDeductionTypeStateProvinceCode($value, $modelData);
            }

            /**
             * Execute all validators for the property deductionTypeStateProvinceCode
             */
            protected function validateDeductionTypeStateProvinceCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'deductionTypeStateProvinceCode',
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
  0 => 'deductionTypeStateProvinceCode',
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
             * Get the value of deductionTypePreTaxCode.
             *
             * 
             *
             * @return string|null
             */
            public function getDeductionTypePreTaxCode()
                : ?string
            {
                

                return $this->deductionTypePreTaxCode;
            }

            

            /**
             * Extract the value, perform validations and set the property deductionTypePreTaxCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processDeductionTypePreTaxCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('deductionTypePreTaxCode', $modelData) && $this->deductionTypePreTaxCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('deductionTypePreTaxCode', $modelData) ? $modelData['deductionTypePreTaxCode'] : $this->deductionTypePreTaxCode;

                

                $this->deductionTypePreTaxCode = $this->validateDeductionTypePreTaxCode($value, $modelData);
            }

            /**
             * Execute all validators for the property deductionTypePreTaxCode
             */
            protected function validateDeductionTypePreTaxCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'deductionTypePreTaxCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'PostTax',
   'PreTax',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'deductionTypePreTaxCode',
  1 => 
  array (
    0 => 'PostTax',
    1 => 'PreTax',
  ),
)));
}

                

                return $value;
            }
        
    

    
}

// @codeCoverageIgnoreEnd
