<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_ItemofarrayformSignature68ae5ff5e6bd4

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_ItemofarrayformSignature68ae5ff5e6bd4 implements JSONModelInterface
{
    

    
        /** @var string */
        protected $formSignatureId;
    
        /** @var string */
        protected $formSignatureDate;
    
        /** @var string */
        protected $formSignatureDataTypeCode;
    
        /** @var int[]|null */
        protected $formSignatureData;
    
        /** @var string|null */
        protected $signedByEmployeePartyId;
    
        /** @var string|null */
        protected $signedByDependentPartyId;
    
        /** @var string|null */
        protected $signedByProducerPartyId;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_ItemofarrayformSignature68ae5ff5e6bd4 constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processFormSignatureId($rawModelDataInput);
            
        
            
                $this->processFormSignatureDate($rawModelDataInput);
            
        
            
                $this->processFormSignatureDataTypeCode($rawModelDataInput);
            
        
            
                $this->processFormSignatureData($rawModelDataInput);
            
        
            
                $this->processSignedByEmployeePartyId($rawModelDataInput);
            
        
            
                $this->processSignedByDependentPartyId($rawModelDataInput);
            
        
            
                $this->processSignedByProducerPartyId($rawModelDataInput);
            
        

        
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
             * Get the value of formSignatureID.
             *
             * 
             *
             * @return string
             */
            public function getFormSignatureId()
                : string
            {
                

                return $this->formSignatureId;
            }

            

            /**
             * Extract the value, perform validations and set the property formSignatureId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processFormSignatureId(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('formSignatureID', $modelData) ? $modelData['formSignatureID'] : $this->formSignatureId;

                

                $this->formSignatureId = $this->validateFormSignatureId($value, $modelData);
            }

            /**
             * Execute all validators for the property formSignatureId
             */
            protected function validateFormSignatureId($value, array $modelData)
            {
                
                    

if (!array_key_exists('formSignatureID', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'formSignatureID',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'formSignatureID',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of formSignatureDate.
             *
             * 
             *
             * @return string
             */
            public function getFormSignatureDate()
                : string
            {
                

                return $this->formSignatureDate;
            }

            

            /**
             * Extract the value, perform validations and set the property formSignatureDate
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processFormSignatureDate(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('formSignatureDate', $modelData) ? $modelData['formSignatureDate'] : $this->formSignatureDate;

                

                $this->formSignatureDate = $this->validateFormSignatureDate($value, $modelData);
            }

            /**
             * Execute all validators for the property formSignatureDate
             */
            protected function validateFormSignatureDate($value, array $modelData)
            {
                
                    

if (!array_key_exists('formSignatureDate', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'formSignatureDate',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'formSignatureDate',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of formSignatureDataTypeCode.
             *
             * 
             *
             * @return string
             */
            public function getFormSignatureDataTypeCode()
                : string
            {
                

                return $this->formSignatureDataTypeCode;
            }

            

            /**
             * Extract the value, perform validations and set the property formSignatureDataTypeCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processFormSignatureDataTypeCode(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('formSignatureDataTypeCode', $modelData) ? $modelData['formSignatureDataTypeCode'] : $this->formSignatureDataTypeCode;

                

                $this->formSignatureDataTypeCode = $this->validateFormSignatureDataTypeCode($value, $modelData);
            }

            /**
             * Execute all validators for the property formSignatureDataTypeCode
             */
            protected function validateFormSignatureDataTypeCode($value, array $modelData)
            {
                
                    

if (!array_key_exists('formSignatureDataTypeCode', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'formSignatureDataTypeCode',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'formSignatureDataTypeCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'ClickToSign',
   'Image',
   'Password',
   'Recording',
   'ThirdPartySignature',
   'Topaz',
   'VoicePrint',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'formSignatureDataTypeCode',
  1 => 
  array (
    0 => 'ClickToSign',
    1 => 'Image',
    2 => 'Password',
    3 => 'Recording',
    4 => 'ThirdPartySignature',
    5 => 'Topaz',
    6 => 'VoicePrint',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of formSignatureData.
             *
             * 
             *
             * @return int[]|null
             */
            public function getFormSignatureData()
                : ?array
            {
                

                return $this->formSignatureData;
            }

            

            /**
             * Extract the value, perform validations and set the property formSignatureData
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processFormSignatureData(array $modelData): void
            {
                
                    
                        if (!array_key_exists('formSignatureData', $modelData) && $this->formSignatureData === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('formSignatureData', $modelData) ? $modelData['formSignatureData'] : $this->formSignatureData;

                

                $this->formSignatureData = $this->validateFormSignatureData($value, $modelData);
            }

            /**
             * Execute all validators for the property formSignatureData
             */
            protected function validateFormSignatureData($value, array $modelData)
            {
                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'formSignatureData',
  1 => 'array',
)));
}

                
                    $this->validateFormSignatureData_ArrayItem_68ae5ff5e6e8d($value, $modelData);
                

                return $value;
            }
        
    
        
            /**
             * Get the value of signedByEmployeePartyID.
             *
             * 
             *
             * @return string|null
             */
            public function getSignedByEmployeePartyId()
                : ?string
            {
                

                return $this->signedByEmployeePartyId;
            }

            

            /**
             * Extract the value, perform validations and set the property signedByEmployeePartyId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processSignedByEmployeePartyId(array $modelData): void
            {
                
                    
                        if (!array_key_exists('signedByEmployeePartyID', $modelData) && $this->signedByEmployeePartyId === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('signedByEmployeePartyID', $modelData) ? $modelData['signedByEmployeePartyID'] : $this->signedByEmployeePartyId;

                

                $this->signedByEmployeePartyId = $this->validateSignedByEmployeePartyId($value, $modelData);
            }

            /**
             * Execute all validators for the property signedByEmployeePartyId
             */
            protected function validateSignedByEmployeePartyId($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'signedByEmployeePartyID',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of signedByDependentPartyID.
             *
             * 
             *
             * @return string|null
             */
            public function getSignedByDependentPartyId()
                : ?string
            {
                

                return $this->signedByDependentPartyId;
            }

            

            /**
             * Extract the value, perform validations and set the property signedByDependentPartyId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processSignedByDependentPartyId(array $modelData): void
            {
                
                    
                        if (!array_key_exists('signedByDependentPartyID', $modelData) && $this->signedByDependentPartyId === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('signedByDependentPartyID', $modelData) ? $modelData['signedByDependentPartyID'] : $this->signedByDependentPartyId;

                

                $this->signedByDependentPartyId = $this->validateSignedByDependentPartyId($value, $modelData);
            }

            /**
             * Execute all validators for the property signedByDependentPartyId
             */
            protected function validateSignedByDependentPartyId($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'signedByDependentPartyID',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of signedByProducerPartyID.
             *
             * 
             *
             * @return string|null
             */
            public function getSignedByProducerPartyId()
                : ?string
            {
                

                return $this->signedByProducerPartyId;
            }

            

            /**
             * Extract the value, perform validations and set the property signedByProducerPartyId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processSignedByProducerPartyId(array $modelData): void
            {
                
                    
                        if (!array_key_exists('signedByProducerPartyID', $modelData) && $this->signedByProducerPartyId === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('signedByProducerPartyID', $modelData) ? $modelData['signedByProducerPartyID'] : $this->signedByProducerPartyId;

                

                $this->signedByProducerPartyId = $this->validateSignedByProducerPartyId($value, $modelData);
            }

            /**
             * Execute all validators for the property signedByProducerPartyId
             */
            protected function validateSignedByProducerPartyId($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'signedByProducerPartyID',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    

    private function validateFormSignatureData_ArrayItem_68ae5ff5e6e8d(&$value, $modelData): void {
                    $invalidItems_3068b2592e053052a17e0a6752ebc173 = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_3068b2592e053052a17e0a6752ebc173, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            

            
                

if (!is_int($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'item of array formSignatureData',
  1 => 'int',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_3068b2592e053052a17e0a6752ebc173[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_3068b2592e053052a17e0a6752ebc173[$index])
                ? $invalidItems_3068b2592e053052a17e0a6752ebc173[$index][] = $e
                : $invalidItems_3068b2592e053052a17e0a6752ebc173[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_3068b2592e053052a17e0a6752ebc173);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'formSignatureData',
  1 => $invalidItems_3068b2592e053052a17e0a6752ebc173,
)));
                    }
                }


}

// @codeCoverageIgnoreEnd
