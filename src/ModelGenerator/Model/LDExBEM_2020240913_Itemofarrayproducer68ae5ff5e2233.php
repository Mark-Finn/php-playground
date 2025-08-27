<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_Itemofarrayproducer68ae5ff5e2233

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_Itemofarrayproducer68ae5ff5e2233 implements JSONModelInterface
{
    

    
        /** @var string */
        protected $producerPartyId;
    
        /** @var string|null */
        protected $producerFirstName;
    
        /** @var string|null */
        protected $producerLastName;
    
        /** @var LDExBEM_2020240913_ItemofarraycarrierProducerNumber68ae5ff5e24b3[]|null */
        protected $carrierProducerNumber;
    
        /** @var LDExBEM_2020240913_ItemofarrayproducerLicense68ae5ff5e2792[]|null */
        protected $producerLicense;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_Itemofarrayproducer68ae5ff5e2233 constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processProducerPartyId($rawModelDataInput);
            
        
            
                $this->processProducerFirstName($rawModelDataInput);
            
        
            
                $this->processProducerLastName($rawModelDataInput);
            
        
            
                $this->processCarrierProducerNumber($rawModelDataInput);
            
        
            
                $this->processProducerLicense($rawModelDataInput);
            
        

        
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
             * Get the value of producerPartyID.
             *
             * 
             *
             * @return string
             */
            public function getProducerPartyId()
                : string
            {
                

                return $this->producerPartyId;
            }

            

            /**
             * Extract the value, perform validations and set the property producerPartyId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processProducerPartyId(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('producerPartyID', $modelData) ? $modelData['producerPartyID'] : $this->producerPartyId;

                

                $this->producerPartyId = $this->validateProducerPartyId($value, $modelData);
            }

            /**
             * Execute all validators for the property producerPartyId
             */
            protected function validateProducerPartyId($value, array $modelData)
            {
                
                    

if (!array_key_exists('producerPartyID', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'producerPartyID',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'producerPartyID',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of producerFirstName.
             *
             * 
             *
             * @return string|null
             */
            public function getProducerFirstName()
                : ?string
            {
                

                return $this->producerFirstName;
            }

            

            /**
             * Extract the value, perform validations and set the property producerFirstName
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processProducerFirstName(array $modelData): void
            {
                
                    
                        if (!array_key_exists('producerFirstName', $modelData) && $this->producerFirstName === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('producerFirstName', $modelData) ? $modelData['producerFirstName'] : $this->producerFirstName;

                

                $this->producerFirstName = $this->validateProducerFirstName($value, $modelData);
            }

            /**
             * Execute all validators for the property producerFirstName
             */
            protected function validateProducerFirstName($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'producerFirstName',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of producerLastName.
             *
             * 
             *
             * @return string|null
             */
            public function getProducerLastName()
                : ?string
            {
                

                return $this->producerLastName;
            }

            

            /**
             * Extract the value, perform validations and set the property producerLastName
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processProducerLastName(array $modelData): void
            {
                
                    
                        if (!array_key_exists('producerLastName', $modelData) && $this->producerLastName === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('producerLastName', $modelData) ? $modelData['producerLastName'] : $this->producerLastName;

                

                $this->producerLastName = $this->validateProducerLastName($value, $modelData);
            }

            /**
             * Execute all validators for the property producerLastName
             */
            protected function validateProducerLastName($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'producerLastName',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of carrierProducerNumber.
             *
             * 
             *
             * @return LDExBEM_2020240913_ItemofarraycarrierProducerNumber68ae5ff5e24b3[]|null
             */
            public function getCarrierProducerNumber()
                : ?array
            {
                

                return $this->carrierProducerNumber;
            }

            

            /**
             * Extract the value, perform validations and set the property carrierProducerNumber
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCarrierProducerNumber(array $modelData): void
            {
                
                    
                        if (!array_key_exists('carrierProducerNumber', $modelData) && $this->carrierProducerNumber === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('carrierProducerNumber', $modelData) ? $modelData['carrierProducerNumber'] : $this->carrierProducerNumber;

                

                $this->carrierProducerNumber = $this->validateCarrierProducerNumber($value, $modelData);
            }

            /**
             * Execute all validators for the property carrierProducerNumber
             */
            protected function validateCarrierProducerNumber($value, array $modelData)
            {
                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'carrierProducerNumber',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 0) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'carrierProducerNumber',
  1 => 0,
)));
}

                
                    $this->validateCarrierProducerNumber_ArrayItem_68ae5ff5e26a9($value, $modelData);
                

                return $value;
            }
        
    
        
            /**
             * Get the value of producerLicense.
             *
             * 
             *
             * @return LDExBEM_2020240913_ItemofarrayproducerLicense68ae5ff5e2792[]|null
             */
            public function getProducerLicense()
                : ?array
            {
                

                return $this->producerLicense;
            }

            

            /**
             * Extract the value, perform validations and set the property producerLicense
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processProducerLicense(array $modelData): void
            {
                
                    
                        if (!array_key_exists('producerLicense', $modelData) && $this->producerLicense === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('producerLicense', $modelData) ? $modelData['producerLicense'] : $this->producerLicense;

                

                $this->producerLicense = $this->validateProducerLicense($value, $modelData);
            }

            /**
             * Execute all validators for the property producerLicense
             */
            protected function validateProducerLicense($value, array $modelData)
            {
                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'producerLicense',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 0) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'producerLicense',
  1 => 0,
)));
}

                
                    $this->validateProducerLicense_ArrayItem_68ae5ff5e2a82($value, $modelData);
                

                return $value;
            }
        
    

    private function validateCarrierProducerNumber_ArrayItem_68ae5ff5e26a9(&$value, $modelData): void {
                    $invalidItems_c1de0b5b5b62df0b73c2e7a3ef160415 = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_c1de0b5b5b62df0b73c2e7a3ef160415, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_ItemofarraycarrierProducerNumber68ae5ff5e24b3($value) : $value;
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
  0 => 'item of array carrierProducerNumber',
  1 => 'object',
)));
}

            
                

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_ItemofarraycarrierProducerNumber68ae5ff5e24b3)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'item of array carrierProducerNumber',
  1 => 'LDExBEM_2020240913_ItemofarraycarrierProducerNumber68ae5ff5e24b3',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_c1de0b5b5b62df0b73c2e7a3ef160415[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_c1de0b5b5b62df0b73c2e7a3ef160415[$index])
                ? $invalidItems_c1de0b5b5b62df0b73c2e7a3ef160415[$index][] = $e
                : $invalidItems_c1de0b5b5b62df0b73c2e7a3ef160415[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_c1de0b5b5b62df0b73c2e7a3ef160415);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'carrierProducerNumber',
  1 => $invalidItems_c1de0b5b5b62df0b73c2e7a3ef160415,
)));
                    }
                }

private function validateProducerLicense_ArrayItem_68ae5ff5e2a82(&$value, $modelData): void {
                    $invalidItems_657770e81fac4bbe8ce474c50815751d = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_657770e81fac4bbe8ce474c50815751d, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_ItemofarrayproducerLicense68ae5ff5e2792($value) : $value;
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
  0 => 'item of array producerLicense',
  1 => 'object',
)));
}

            
                

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_ItemofarrayproducerLicense68ae5ff5e2792)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'item of array producerLicense',
  1 => 'LDExBEM_2020240913_ItemofarrayproducerLicense68ae5ff5e2792',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_657770e81fac4bbe8ce474c50815751d[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_657770e81fac4bbe8ce474c50815751d[$index])
                ? $invalidItems_657770e81fac4bbe8ce474c50815751d[$index][] = $e
                : $invalidItems_657770e81fac4bbe8ce474c50815751d[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_657770e81fac4bbe8ce474c50815751d);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'producerLicense',
  1 => $invalidItems_657770e81fac4bbe8ce474c50815751d,
)));
                    }
                }


}

// @codeCoverageIgnoreEnd
