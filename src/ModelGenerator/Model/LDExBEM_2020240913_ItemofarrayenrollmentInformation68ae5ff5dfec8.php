<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_ItemofarrayenrollmentInformation68ae5ff5dfec8

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_ItemofarrayenrollmentInformation68ae5ff5dfec8 implements JSONModelInterface
{
    

    
        /** @var string */
        protected $enrollmentInformationId;
    
        /** @var string|null */
        protected $enrollmentMethodCode;
    
        /** @var LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6|null */
        protected $employeeEnrollmentLocationAddress;
    
        /** @var string|null */
        protected $enrollmentCityName;
    
        /** @var string|null */
        protected $enrollmentStateProvinceCode;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_ItemofarrayenrollmentInformation68ae5ff5dfec8 constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processEnrollmentInformationId($rawModelDataInput);
            
        
            
                $this->processEnrollmentMethodCode($rawModelDataInput);
            
        
            
                $this->processEmployeeEnrollmentLocationAddress($rawModelDataInput);
            
        
            
                $this->processEnrollmentCityName($rawModelDataInput);
            
        
            
                $this->processEnrollmentStateProvinceCode($rawModelDataInput);
            
        

        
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
             * Get the value of enrollmentInformationID.
             *
             * 
             *
             * @return string
             */
            public function getEnrollmentInformationId()
                : string
            {
                

                return $this->enrollmentInformationId;
            }

            

            /**
             * Extract the value, perform validations and set the property enrollmentInformationId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEnrollmentInformationId(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('enrollmentInformationID', $modelData) ? $modelData['enrollmentInformationID'] : $this->enrollmentInformationId;

                

                $this->enrollmentInformationId = $this->validateEnrollmentInformationId($value, $modelData);
            }

            /**
             * Execute all validators for the property enrollmentInformationId
             */
            protected function validateEnrollmentInformationId($value, array $modelData)
            {
                
                    

if (!array_key_exists('enrollmentInformationID', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'enrollmentInformationID',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'enrollmentInformationID',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of enrollmentMethodCode.
             *
             * 
             *
             * @return string|null
             */
            public function getEnrollmentMethodCode()
                : ?string
            {
                

                return $this->enrollmentMethodCode;
            }

            

            /**
             * Extract the value, perform validations and set the property enrollmentMethodCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEnrollmentMethodCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('enrollmentMethodCode', $modelData) && $this->enrollmentMethodCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('enrollmentMethodCode', $modelData) ? $modelData['enrollmentMethodCode'] : $this->enrollmentMethodCode;

                

                $this->enrollmentMethodCode = $this->validateEnrollmentMethodCode($value, $modelData);
            }

            /**
             * Execute all validators for the property enrollmentMethodCode
             */
            protected function validateEnrollmentMethodCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'enrollmentMethodCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'CallCenter',
   'HumanResources',
   'InternetOrSelfService',
   'Mobile',
   'OneOnOne',
   'Paper',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'enrollmentMethodCode',
  1 => 
  array (
    0 => 'CallCenter',
    1 => 'HumanResources',
    2 => 'InternetOrSelfService',
    3 => 'Mobile',
    4 => 'OneOnOne',
    5 => 'Paper',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of employeeEnrollmentLocationAddress.
             *
             * 
             *
             * @return LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6|null
             */
            public function getEmployeeEnrollmentLocationAddress()
                : ?LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6
            {
                

                return $this->employeeEnrollmentLocationAddress;
            }

            

            /**
             * Extract the value, perform validations and set the property employeeEnrollmentLocationAddress
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmployeeEnrollmentLocationAddress(array $modelData): void
            {
                
                    
                        if (!array_key_exists('employeeEnrollmentLocationAddress', $modelData) && $this->employeeEnrollmentLocationAddress === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('employeeEnrollmentLocationAddress', $modelData) ? $modelData['employeeEnrollmentLocationAddress'] : $this->employeeEnrollmentLocationAddress;

                $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6($value) : $value;
    } catch (\Exception $instantiationException) {
        
            $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\NestedObjectException($value ?? null, ...array (
  0 => 'employeeEnrollmentLocationAddress',
  1 => $instantiationException,
)));
        

        
            return $instantiationException;
        
    }
})($value)
;

                $this->employeeEnrollmentLocationAddress = $this->validateEmployeeEnrollmentLocationAddress($value, $modelData);
            }

            /**
             * Execute all validators for the property employeeEnrollmentLocationAddress
             */
            protected function validateEmployeeEnrollmentLocationAddress($value, array $modelData)
            {
                
                    

if (!is_object($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employeeEnrollmentLocationAddress',
  1 => 'object',
)));
}

                
                    

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'employeeEnrollmentLocationAddress',
  1 => 'LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of enrollmentCityName.
             *
             * 
             *
             * @return string|null
             */
            public function getEnrollmentCityName()
                : ?string
            {
                

                return $this->enrollmentCityName;
            }

            

            /**
             * Extract the value, perform validations and set the property enrollmentCityName
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEnrollmentCityName(array $modelData): void
            {
                
                    
                        if (!array_key_exists('enrollmentCityName', $modelData) && $this->enrollmentCityName === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('enrollmentCityName', $modelData) ? $modelData['enrollmentCityName'] : $this->enrollmentCityName;

                

                $this->enrollmentCityName = $this->validateEnrollmentCityName($value, $modelData);
            }

            /**
             * Execute all validators for the property enrollmentCityName
             */
            protected function validateEnrollmentCityName($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'enrollmentCityName',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of enrollmentStateProvinceCode.
             *
             * 
             *
             * @return string|null
             */
            public function getEnrollmentStateProvinceCode()
                : ?string
            {
                

                return $this->enrollmentStateProvinceCode;
            }

            

            /**
             * Extract the value, perform validations and set the property enrollmentStateProvinceCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEnrollmentStateProvinceCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('enrollmentStateProvinceCode', $modelData) && $this->enrollmentStateProvinceCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('enrollmentStateProvinceCode', $modelData) ? $modelData['enrollmentStateProvinceCode'] : $this->enrollmentStateProvinceCode;

                

                $this->enrollmentStateProvinceCode = $this->validateEnrollmentStateProvinceCode($value, $modelData);
            }

            /**
             * Execute all validators for the property enrollmentStateProvinceCode
             */
            protected function validateEnrollmentStateProvinceCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'enrollmentStateProvinceCode',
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
  0 => 'enrollmentStateProvinceCode',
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
        
    

    
}

// @codeCoverageIgnoreEnd
