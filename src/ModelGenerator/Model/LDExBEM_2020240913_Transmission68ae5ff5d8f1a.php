<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_Transmission68ae5ff5d8f1a

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_Transmission68ae5ff5d8f1a implements JSONModelInterface
{
    

    
        /** @var string */
        protected $transmissionGuid;
    
        /** @var string */
        protected $senderName;
    
        /** @var string */
        protected $senderPlatformName;
    
        /** @var string */
        protected $receiverName;
    
        /** @var string */
        protected $creationDateTime;
    
        /** @var string */
        protected $testProductionCode;
    
        /** @var string */
        protected $transmissionTypeCode;
    
        /** @var string */
        protected $schemaVersionIdentifier;
    
        /** @var LDExBEM_2020240913_Itemofarraycarrier68ae5ff5da8dd[] */
        protected $carrier;
    
        /** @var LDExBEM_2020240913_Itemofarrayemployer68ae5ff5dbc6e[] */
        protected $employer;
    
        /** @var LDExBEM_2020240913_Audit68ae5ff5e72ef|null */
        protected $audit;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_Transmission68ae5ff5d8f1a constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processTransmissionGuid($rawModelDataInput);
            
        
            
                $this->processSenderName($rawModelDataInput);
            
        
            
                $this->processSenderPlatformName($rawModelDataInput);
            
        
            
                $this->processReceiverName($rawModelDataInput);
            
        
            
                $this->processCreationDateTime($rawModelDataInput);
            
        
            
                $this->processTestProductionCode($rawModelDataInput);
            
        
            
                $this->processTransmissionTypeCode($rawModelDataInput);
            
        
            
                $this->processSchemaVersionIdentifier($rawModelDataInput);
            
        
            
                $this->processCarrier($rawModelDataInput);
            
        
            
                $this->processEmployer($rawModelDataInput);
            
        
            
                $this->processAudit($rawModelDataInput);
            
        

        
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
             * Get the value of transmissionGUID.
             *
             * 
             *
             * @return string
             */
            public function getTransmissionGuid()
                : string
            {
                

                return $this->transmissionGuid;
            }

            

            /**
             * Extract the value, perform validations and set the property transmissionGuid
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processTransmissionGuid(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('transmissionGUID', $modelData) ? $modelData['transmissionGUID'] : $this->transmissionGuid;

                

                $this->transmissionGuid = $this->validateTransmissionGuid($value, $modelData);
            }

            /**
             * Execute all validators for the property transmissionGuid
             */
            protected function validateTransmissionGuid($value, array $modelData)
            {
                
                    

if (!array_key_exists('transmissionGUID', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'transmissionGUID',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'transmissionGUID',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of senderName.
             *
             * 
             *
             * @return string
             */
            public function getSenderName()
                : string
            {
                

                return $this->senderName;
            }

            

            /**
             * Extract the value, perform validations and set the property senderName
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processSenderName(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('senderName', $modelData) ? $modelData['senderName'] : $this->senderName;

                

                $this->senderName = $this->validateSenderName($value, $modelData);
            }

            /**
             * Execute all validators for the property senderName
             */
            protected function validateSenderName($value, array $modelData)
            {
                
                    

if (!array_key_exists('senderName', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'senderName',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'senderName',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of senderPlatformName.
             *
             * 
             *
             * @return string
             */
            public function getSenderPlatformName()
                : string
            {
                

                return $this->senderPlatformName;
            }

            

            /**
             * Extract the value, perform validations and set the property senderPlatformName
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processSenderPlatformName(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('senderPlatformName', $modelData) ? $modelData['senderPlatformName'] : $this->senderPlatformName;

                

                $this->senderPlatformName = $this->validateSenderPlatformName($value, $modelData);
            }

            /**
             * Execute all validators for the property senderPlatformName
             */
            protected function validateSenderPlatformName($value, array $modelData)
            {
                
                    

if (!array_key_exists('senderPlatformName', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'senderPlatformName',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'senderPlatformName',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of receiverName.
             *
             * 
             *
             * @return string
             */
            public function getReceiverName()
                : string
            {
                

                return $this->receiverName;
            }

            

            /**
             * Extract the value, perform validations and set the property receiverName
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processReceiverName(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('receiverName', $modelData) ? $modelData['receiverName'] : $this->receiverName;

                

                $this->receiverName = $this->validateReceiverName($value, $modelData);
            }

            /**
             * Execute all validators for the property receiverName
             */
            protected function validateReceiverName($value, array $modelData)
            {
                
                    

if (!array_key_exists('receiverName', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'receiverName',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'receiverName',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of creationDateTime.
             *
             * 
             *
             * @return string
             */
            public function getCreationDateTime()
                : string
            {
                

                return $this->creationDateTime;
            }

            

            /**
             * Extract the value, perform validations and set the property creationDateTime
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCreationDateTime(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('creationDateTime', $modelData) ? $modelData['creationDateTime'] : $this->creationDateTime;

                

                $this->creationDateTime = $this->validateCreationDateTime($value, $modelData);
            }

            /**
             * Execute all validators for the property creationDateTime
             */
            protected function validateCreationDateTime($value, array $modelData)
            {
                
                    

if (!array_key_exists('creationDateTime', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'creationDateTime',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'creationDateTime',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of testProductionCode.
             *
             * 
             *
             * @return string
             */
            public function getTestProductionCode()
                : string
            {
                

                return $this->testProductionCode;
            }

            

            /**
             * Extract the value, perform validations and set the property testProductionCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processTestProductionCode(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('testProductionCode', $modelData) ? $modelData['testProductionCode'] : $this->testProductionCode;

                

                $this->testProductionCode = $this->validateTestProductionCode($value, $modelData);
            }

            /**
             * Execute all validators for the property testProductionCode
             */
            protected function validateTestProductionCode($value, array $modelData)
            {
                
                    

if (!array_key_exists('testProductionCode', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'testProductionCode',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'testProductionCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'Production',
   'Test',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'testProductionCode',
  1 => 
  array (
    0 => 'Production',
    1 => 'Test',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of transmissionTypeCode.
             *
             * 
             *
             * @return string
             */
            public function getTransmissionTypeCode()
                : string
            {
                

                return $this->transmissionTypeCode;
            }

            

            /**
             * Extract the value, perform validations and set the property transmissionTypeCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processTransmissionTypeCode(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('transmissionTypeCode', $modelData) ? $modelData['transmissionTypeCode'] : $this->transmissionTypeCode;

                

                $this->transmissionTypeCode = $this->validateTransmissionTypeCode($value, $modelData);
            }

            /**
             * Execute all validators for the property transmissionTypeCode
             */
            protected function validateTransmissionTypeCode($value, array $modelData)
            {
                
                    

if (!array_key_exists('transmissionTypeCode', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'transmissionTypeCode',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'transmissionTypeCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'ActivesOnly',
   'ChangesOnly',
   'FullFile',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'transmissionTypeCode',
  1 => 
  array (
    0 => 'ActivesOnly',
    1 => 'ChangesOnly',
    2 => 'FullFile',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of schemaVersionIdentifier.
             *
             * 
             *
             * @return string
             */
            public function getSchemaVersionIdentifier()
                : string
            {
                

                return $this->schemaVersionIdentifier;
            }

            

            /**
             * Extract the value, perform validations and set the property schemaVersionIdentifier
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processSchemaVersionIdentifier(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('schemaVersionIdentifier', $modelData) ? $modelData['schemaVersionIdentifier'] : $this->schemaVersionIdentifier;

                

                $this->schemaVersionIdentifier = $this->validateSchemaVersionIdentifier($value, $modelData);
            }

            /**
             * Execute all validators for the property schemaVersionIdentifier
             */
            protected function validateSchemaVersionIdentifier($value, array $modelData)
            {
                
                    

if (!array_key_exists('schemaVersionIdentifier', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'schemaVersionIdentifier',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'schemaVersionIdentifier',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of carrier.
             *
             * 
             *
             * @return LDExBEM_2020240913_Itemofarraycarrier68ae5ff5da8dd[]
             */
            public function getCarrier()
                : array
            {
                

                return $this->carrier;
            }

            

            /**
             * Extract the value, perform validations and set the property carrier
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCarrier(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('carrier', $modelData) ? $modelData['carrier'] : $this->carrier;

                

                $this->carrier = $this->validateCarrier($value, $modelData);
            }

            /**
             * Execute all validators for the property carrier
             */
            protected function validateCarrier($value, array $modelData)
            {
                
                    

if (!array_key_exists('carrier', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'carrier',
)));
}

                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'carrier',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 1) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'carrier',
  1 => 1,
)));
}

                
                    $this->validateCarrier_ArrayItem_68ae5ff5dbb65($value, $modelData);
                

                return $value;
            }
        
    
        
            /**
             * Get the value of employer.
             *
             * 
             *
             * @return LDExBEM_2020240913_Itemofarrayemployer68ae5ff5dbc6e[]
             */
            public function getEmployer()
                : array
            {
                

                return $this->employer;
            }

            

            /**
             * Extract the value, perform validations and set the property employer
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmployer(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('employer', $modelData) ? $modelData['employer'] : $this->employer;

                

                $this->employer = $this->validateEmployer($value, $modelData);
            }

            /**
             * Execute all validators for the property employer
             */
            protected function validateEmployer($value, array $modelData)
            {
                
                    

if (!array_key_exists('employer', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'employer',
)));
}

                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employer',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 1) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'employer',
  1 => 1,
)));
}

                
                    $this->validateEmployer_ArrayItem_68ae5ff5e726d($value, $modelData);
                

                return $value;
            }
        
    
        
            /**
             * Get the value of audit.
             *
             * 
             *
             * @return LDExBEM_2020240913_Audit68ae5ff5e72ef|null
             */
            public function getAudit()
                : ?LDExBEM_2020240913_Audit68ae5ff5e72ef
            {
                

                return $this->audit;
            }

            

            /**
             * Extract the value, perform validations and set the property audit
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processAudit(array $modelData): void
            {
                
                    
                        if (!array_key_exists('audit', $modelData) && $this->audit === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('audit', $modelData) ? $modelData['audit'] : $this->audit;

                $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_Audit68ae5ff5e72ef($value) : $value;
    } catch (\Exception $instantiationException) {
        
            $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\NestedObjectException($value ?? null, ...array (
  0 => 'audit',
  1 => $instantiationException,
)));
        

        
            return $instantiationException;
        
    }
})($value)
;

                $this->audit = $this->validateAudit($value, $modelData);
            }

            /**
             * Execute all validators for the property audit
             */
            protected function validateAudit($value, array $modelData)
            {
                
                    

if (!is_object($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'audit',
  1 => 'object',
)));
}

                
                    

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_Audit68ae5ff5e72ef)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'audit',
  1 => 'LDExBEM_2020240913_Audit68ae5ff5e72ef',
)));
}

                

                return $value;
            }
        
    

    private function validateCarrier_ArrayItem_68ae5ff5dbb65(&$value, $modelData): void {
                    $invalidItems_3325f05f5e46958cd068f05a85cb1726 = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_3325f05f5e46958cd068f05a85cb1726, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_Itemofarraycarrier68ae5ff5da8dd($value) : $value;
    } catch (\Exception $instantiationException) {
        
            
                foreach($instantiationException->getErrors() as $nestedValidationError) {
                    $this->_errorRegistry->addError($nestedValidationError);
                }
            
        

        
            return $instantiationException;
        
    }
})($value)
;

            
                

if (!is_object($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'item of array carrier',
  1 => 'object',
)));
}

            
                

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_Itemofarraycarrier68ae5ff5da8dd)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'item of array carrier',
  1 => 'LDExBEM_2020240913_Itemofarraycarrier68ae5ff5da8dd',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_3325f05f5e46958cd068f05a85cb1726[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_3325f05f5e46958cd068f05a85cb1726[$index])
                ? $invalidItems_3325f05f5e46958cd068f05a85cb1726[$index][] = $e
                : $invalidItems_3325f05f5e46958cd068f05a85cb1726[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_3325f05f5e46958cd068f05a85cb1726);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'carrier',
  1 => $invalidItems_3325f05f5e46958cd068f05a85cb1726,
)));
                    }
                }

private function validateEmployer_ArrayItem_68ae5ff5e726d(&$value, $modelData): void {
                    $invalidItems_852db7e04a8bf05ded2cec04e974fe3d = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_852db7e04a8bf05ded2cec04e974fe3d, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_Itemofarrayemployer68ae5ff5dbc6e($value) : $value;
    } catch (\Exception $instantiationException) {
        
            
                foreach($instantiationException->getErrors() as $nestedValidationError) {
                    $this->_errorRegistry->addError($nestedValidationError);
                }
            
        

        
            return $instantiationException;
        
    }
})($value)
;

            
                

if (!is_object($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'item of array employer',
  1 => 'object',
)));
}

            
                

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_Itemofarrayemployer68ae5ff5dbc6e)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'item of array employer',
  1 => 'LDExBEM_2020240913_Itemofarrayemployer68ae5ff5dbc6e',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_852db7e04a8bf05ded2cec04e974fe3d[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_852db7e04a8bf05ded2cec04e974fe3d[$index])
                ? $invalidItems_852db7e04a8bf05ded2cec04e974fe3d[$index][] = $e
                : $invalidItems_852db7e04a8bf05ded2cec04e974fe3d[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_852db7e04a8bf05ded2cec04e974fe3d);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'employer',
  1 => $invalidItems_852db7e04a8bf05ded2cec04e974fe3d,
)));
                    }
                }


}

// @codeCoverageIgnoreEnd
