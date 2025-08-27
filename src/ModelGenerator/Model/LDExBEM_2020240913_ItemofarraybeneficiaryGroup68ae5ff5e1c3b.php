<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_ItemofarraybeneficiaryGroup68ae5ff5e1c3b

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_ItemofarraybeneficiaryGroup68ae5ff5e1c3b implements JSONModelInterface
{
    

    
        /** @var string */
        protected $beneficiaryGroupId;
    
        /** @var LDExBEM_2020240913_Itemofarraybeneficiary68ae5ff5e1df6[] */
        protected $beneficiary;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_ItemofarraybeneficiaryGroup68ae5ff5e1c3b constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processBeneficiaryGroupId($rawModelDataInput);
            
        
            
                $this->processBeneficiary($rawModelDataInput);
            
        

        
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
             * Get the value of beneficiaryGroupID.
             *
             * 
             *
             * @return string
             */
            public function getBeneficiaryGroupId()
                : string
            {
                

                return $this->beneficiaryGroupId;
            }

            

            /**
             * Extract the value, perform validations and set the property beneficiaryGroupId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processBeneficiaryGroupId(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('beneficiaryGroupID', $modelData) ? $modelData['beneficiaryGroupID'] : $this->beneficiaryGroupId;

                

                $this->beneficiaryGroupId = $this->validateBeneficiaryGroupId($value, $modelData);
            }

            /**
             * Execute all validators for the property beneficiaryGroupId
             */
            protected function validateBeneficiaryGroupId($value, array $modelData)
            {
                
                    

if (!array_key_exists('beneficiaryGroupID', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'beneficiaryGroupID',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'beneficiaryGroupID',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of beneficiary.
             *
             * 
             *
             * @return LDExBEM_2020240913_Itemofarraybeneficiary68ae5ff5e1df6[]
             */
            public function getBeneficiary()
                : array
            {
                

                return $this->beneficiary;
            }

            

            /**
             * Extract the value, perform validations and set the property beneficiary
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processBeneficiary(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('beneficiary', $modelData) ? $modelData['beneficiary'] : $this->beneficiary;

                

                $this->beneficiary = $this->validateBeneficiary($value, $modelData);
            }

            /**
             * Execute all validators for the property beneficiary
             */
            protected function validateBeneficiary($value, array $modelData)
            {
                
                    

if (!array_key_exists('beneficiary', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'beneficiary',
)));
}

                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'beneficiary',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 1) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'beneficiary',
  1 => 1,
)));
}

                
                    $this->validateBeneficiary_ArrayItem_68ae5ff5e20fa($value, $modelData);
                

                return $value;
            }
        
    

    private function validateBeneficiary_ArrayItem_68ae5ff5e20fa(&$value, $modelData): void {
                    $invalidItems_5ca2dbb369f3bb3d00fd861ac68d16fc = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_5ca2dbb369f3bb3d00fd861ac68d16fc, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_Itemofarraybeneficiary68ae5ff5e1df6($value) : $value;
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
  0 => 'item of array beneficiary',
  1 => 'object',
)));
}

            
                

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_Itemofarraybeneficiary68ae5ff5e1df6)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'item of array beneficiary',
  1 => 'LDExBEM_2020240913_Itemofarraybeneficiary68ae5ff5e1df6',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_5ca2dbb369f3bb3d00fd861ac68d16fc[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_5ca2dbb369f3bb3d00fd861ac68d16fc[$index])
                ? $invalidItems_5ca2dbb369f3bb3d00fd861ac68d16fc[$index][] = $e
                : $invalidItems_5ca2dbb369f3bb3d00fd861ac68d16fc[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_5ca2dbb369f3bb3d00fd861ac68d16fc);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'beneficiary',
  1 => $invalidItems_5ca2dbb369f3bb3d00fd861ac68d16fc,
)));
                    }
                }


}

// @codeCoverageIgnoreEnd
