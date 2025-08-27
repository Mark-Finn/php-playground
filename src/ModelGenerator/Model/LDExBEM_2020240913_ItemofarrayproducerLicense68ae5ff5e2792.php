<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_ItemofarrayproducerLicense68ae5ff5e2792

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_ItemofarrayproducerLicense68ae5ff5e2792 implements JSONModelInterface
{
    

    
        /** @var string */
        protected $producerLicenseId;
    
        /** @var string */
        protected $producerLicenseTypeCode;
    
        /** @var string */
        protected $producerLicenseStateProvinceCode;
    
        /** @var string */
        protected $producerLicenseNumber;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_ItemofarrayproducerLicense68ae5ff5e2792 constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processProducerLicenseId($rawModelDataInput);
            
        
            
                $this->processProducerLicenseTypeCode($rawModelDataInput);
            
        
            
                $this->processProducerLicenseStateProvinceCode($rawModelDataInput);
            
        
            
                $this->processProducerLicenseNumber($rawModelDataInput);
            
        

        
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
             * Get the value of producerLicenseID.
             *
             * 
             *
             * @return string
             */
            public function getProducerLicenseId()
                : string
            {
                

                return $this->producerLicenseId;
            }

            

            /**
             * Extract the value, perform validations and set the property producerLicenseId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processProducerLicenseId(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('producerLicenseID', $modelData) ? $modelData['producerLicenseID'] : $this->producerLicenseId;

                

                $this->producerLicenseId = $this->validateProducerLicenseId($value, $modelData);
            }

            /**
             * Execute all validators for the property producerLicenseId
             */
            protected function validateProducerLicenseId($value, array $modelData)
            {
                
                    

if (!array_key_exists('producerLicenseID', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'producerLicenseID',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'producerLicenseID',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of producerLicenseTypeCode.
             *
             * 
             *
             * @return string
             */
            public function getProducerLicenseTypeCode()
                : string
            {
                

                return $this->producerLicenseTypeCode;
            }

            

            /**
             * Extract the value, perform validations and set the property producerLicenseTypeCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processProducerLicenseTypeCode(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('producerLicenseTypeCode', $modelData) ? $modelData['producerLicenseTypeCode'] : $this->producerLicenseTypeCode;

                

                $this->producerLicenseTypeCode = $this->validateProducerLicenseTypeCode($value, $modelData);
            }

            /**
             * Execute all validators for the property producerLicenseTypeCode
             */
            protected function validateProducerLicenseTypeCode($value, array $modelData)
            {
                
                    

if (!array_key_exists('producerLicenseTypeCode', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'producerLicenseTypeCode',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'producerLicenseTypeCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'LifeHealth',
   'Health',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'producerLicenseTypeCode',
  1 => 
  array (
    0 => 'LifeHealth',
    1 => 'Health',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of producerLicenseStateProvinceCode.
             *
             * 
             *
             * @return string
             */
            public function getProducerLicenseStateProvinceCode()
                : string
            {
                

                return $this->producerLicenseStateProvinceCode;
            }

            

            /**
             * Extract the value, perform validations and set the property producerLicenseStateProvinceCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processProducerLicenseStateProvinceCode(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('producerLicenseStateProvinceCode', $modelData) ? $modelData['producerLicenseStateProvinceCode'] : $this->producerLicenseStateProvinceCode;

                

                $this->producerLicenseStateProvinceCode = $this->validateProducerLicenseStateProvinceCode($value, $modelData);
            }

            /**
             * Execute all validators for the property producerLicenseStateProvinceCode
             */
            protected function validateProducerLicenseStateProvinceCode($value, array $modelData)
            {
                
                    

if (!array_key_exists('producerLicenseStateProvinceCode', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'producerLicenseStateProvinceCode',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'producerLicenseStateProvinceCode',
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
  0 => 'producerLicenseStateProvinceCode',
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
             * Get the value of producerLicenseNumber.
             *
             * 
             *
             * @return string
             */
            public function getProducerLicenseNumber()
                : string
            {
                

                return $this->producerLicenseNumber;
            }

            

            /**
             * Extract the value, perform validations and set the property producerLicenseNumber
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processProducerLicenseNumber(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('producerLicenseNumber', $modelData) ? $modelData['producerLicenseNumber'] : $this->producerLicenseNumber;

                

                $this->producerLicenseNumber = $this->validateProducerLicenseNumber($value, $modelData);
            }

            /**
             * Execute all validators for the property producerLicenseNumber
             */
            protected function validateProducerLicenseNumber($value, array $modelData)
            {
                
                    

if (!array_key_exists('producerLicenseNumber', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'producerLicenseNumber',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'producerLicenseNumber',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    

    
}

// @codeCoverageIgnoreEnd
