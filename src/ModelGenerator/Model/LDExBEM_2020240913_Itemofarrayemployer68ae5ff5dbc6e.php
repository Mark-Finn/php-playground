<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_Itemofarrayemployer68ae5ff5dbc6e

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_Itemofarrayemployer68ae5ff5dbc6e implements JSONModelInterface
{
    

    
        /** @var string */
        protected $employerPartyId;
    
        /** @var string|null */
        protected $federalEmployerIdentificationNumber;
    
        /** @var LDExBEM_2020240913_ItemofarraycarrierMasterAgreementNumber68ae5ff5dbee0[] */
        protected $carrierMasterAgreementNumber;
    
        /** @var string */
        protected $employerName;
    
        /** @var LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6|null */
        protected $employerAddress;
    
        /** @var LDExBEM_2020240913_Itemofarrayemployee68ae5ff5dc68d[] */
        protected $employee;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_Itemofarrayemployer68ae5ff5dbc6e constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processEmployerPartyId($rawModelDataInput);
            
        
            
                $this->processFederalEmployerIdentificationNumber($rawModelDataInput);
            
        
            
                $this->processCarrierMasterAgreementNumber($rawModelDataInput);
            
        
            
                $this->processEmployerName($rawModelDataInput);
            
        
            
                $this->processEmployerAddress($rawModelDataInput);
            
        
            
                $this->processEmployee($rawModelDataInput);
            
        

        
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
             * Get the value of employerPartyID.
             *
             * 
             *
             * @return string
             */
            public function getEmployerPartyId()
                : string
            {
                

                return $this->employerPartyId;
            }

            

            /**
             * Extract the value, perform validations and set the property employerPartyId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmployerPartyId(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('employerPartyID', $modelData) ? $modelData['employerPartyID'] : $this->employerPartyId;

                

                $this->employerPartyId = $this->validateEmployerPartyId($value, $modelData);
            }

            /**
             * Execute all validators for the property employerPartyId
             */
            protected function validateEmployerPartyId($value, array $modelData)
            {
                
                    

if (!array_key_exists('employerPartyID', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'employerPartyID',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employerPartyID',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of federalEmployerIdentificationNumber.
             *
             * 
             *
             * @return string|null
             */
            public function getFederalEmployerIdentificationNumber()
                : ?string
            {
                

                return $this->federalEmployerIdentificationNumber;
            }

            

            /**
             * Extract the value, perform validations and set the property federalEmployerIdentificationNumber
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processFederalEmployerIdentificationNumber(array $modelData): void
            {
                
                    
                        if (!array_key_exists('federalEmployerIdentificationNumber', $modelData) && $this->federalEmployerIdentificationNumber === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('federalEmployerIdentificationNumber', $modelData) ? $modelData['federalEmployerIdentificationNumber'] : $this->federalEmployerIdentificationNumber;

                

                $this->federalEmployerIdentificationNumber = $this->validateFederalEmployerIdentificationNumber($value, $modelData);
            }

            /**
             * Execute all validators for the property federalEmployerIdentificationNumber
             */
            protected function validateFederalEmployerIdentificationNumber($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'federalEmployerIdentificationNumber',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of carrierMasterAgreementNumber.
             *
             * 
             *
             * @return LDExBEM_2020240913_ItemofarraycarrierMasterAgreementNumber68ae5ff5dbee0[]
             */
            public function getCarrierMasterAgreementNumber()
                : array
            {
                

                return $this->carrierMasterAgreementNumber;
            }

            

            /**
             * Extract the value, perform validations and set the property carrierMasterAgreementNumber
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCarrierMasterAgreementNumber(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('carrierMasterAgreementNumber', $modelData) ? $modelData['carrierMasterAgreementNumber'] : $this->carrierMasterAgreementNumber;

                

                $this->carrierMasterAgreementNumber = $this->validateCarrierMasterAgreementNumber($value, $modelData);
            }

            /**
             * Execute all validators for the property carrierMasterAgreementNumber
             */
            protected function validateCarrierMasterAgreementNumber($value, array $modelData)
            {
                
                    

if (!array_key_exists('carrierMasterAgreementNumber', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'carrierMasterAgreementNumber',
)));
}

                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'carrierMasterAgreementNumber',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 1) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'carrierMasterAgreementNumber',
  1 => 1,
)));
}

                
                    $this->validateCarrierMasterAgreementNumber_ArrayItem_68ae5ff5dc0e7($value, $modelData);
                

                return $value;
            }
        
    
        
            /**
             * Get the value of employerName.
             *
             * 
             *
             * @return string
             */
            public function getEmployerName()
                : string
            {
                

                return $this->employerName;
            }

            

            /**
             * Extract the value, perform validations and set the property employerName
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmployerName(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('employerName', $modelData) ? $modelData['employerName'] : $this->employerName;

                

                $this->employerName = $this->validateEmployerName($value, $modelData);
            }

            /**
             * Execute all validators for the property employerName
             */
            protected function validateEmployerName($value, array $modelData)
            {
                
                    

if (!array_key_exists('employerName', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'employerName',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employerName',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of employerAddress.
             *
             * 
             *
             * @return LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6|null
             */
            public function getEmployerAddress()
                : ?LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6
            {
                

                return $this->employerAddress;
            }

            

            /**
             * Extract the value, perform validations and set the property employerAddress
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmployerAddress(array $modelData): void
            {
                
                    
                        if (!array_key_exists('employerAddress', $modelData) && $this->employerAddress === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('employerAddress', $modelData) ? $modelData['employerAddress'] : $this->employerAddress;

                $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6($value) : $value;
    } catch (\Exception $instantiationException) {
        
            $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\NestedObjectException($value ?? null, ...array (
  0 => 'employerAddress',
  1 => $instantiationException,
)));
        

        
            return $instantiationException;
        
    }
})($value)
;

                $this->employerAddress = $this->validateEmployerAddress($value, $modelData);
            }

            /**
             * Execute all validators for the property employerAddress
             */
            protected function validateEmployerAddress($value, array $modelData)
            {
                
                    

if (!is_object($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employerAddress',
  1 => 'object',
)));
}

                
                    

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'employerAddress',
  1 => 'LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of employee.
             *
             * 
             *
             * @return LDExBEM_2020240913_Itemofarrayemployee68ae5ff5dc68d[]
             */
            public function getEmployee()
                : array
            {
                

                return $this->employee;
            }

            

            /**
             * Extract the value, perform validations and set the property employee
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmployee(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('employee', $modelData) ? $modelData['employee'] : $this->employee;

                

                $this->employee = $this->validateEmployee($value, $modelData);
            }

            /**
             * Execute all validators for the property employee
             */
            protected function validateEmployee($value, array $modelData)
            {
                
                    

if (!array_key_exists('employee', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'employee',
)));
}

                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employee',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 1) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'employee',
  1 => 1,
)));
}

                
                    $this->validateEmployee_ArrayItem_68ae5ff5e71fd($value, $modelData);
                

                return $value;
            }
        
    

    private function validateCarrierMasterAgreementNumber_ArrayItem_68ae5ff5dc0e7(&$value, $modelData): void {
                    $invalidItems_9d75f9827e0c10736a4fbfbe605165d4 = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_9d75f9827e0c10736a4fbfbe605165d4, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_ItemofarraycarrierMasterAgreementNumber68ae5ff5dbee0($value) : $value;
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
  0 => 'item of array carrierMasterAgreementNumber',
  1 => 'object',
)));
}

            
                

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_ItemofarraycarrierMasterAgreementNumber68ae5ff5dbee0)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'item of array carrierMasterAgreementNumber',
  1 => 'LDExBEM_2020240913_ItemofarraycarrierMasterAgreementNumber68ae5ff5dbee0',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_9d75f9827e0c10736a4fbfbe605165d4[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_9d75f9827e0c10736a4fbfbe605165d4[$index])
                ? $invalidItems_9d75f9827e0c10736a4fbfbe605165d4[$index][] = $e
                : $invalidItems_9d75f9827e0c10736a4fbfbe605165d4[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_9d75f9827e0c10736a4fbfbe605165d4);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'carrierMasterAgreementNumber',
  1 => $invalidItems_9d75f9827e0c10736a4fbfbe605165d4,
)));
                    }
                }

private function validateEmployee_ArrayItem_68ae5ff5e71fd(&$value, $modelData): void {
                    $invalidItems_5edd9d228f64c4fe009b85e2cb9a203f = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_5edd9d228f64c4fe009b85e2cb9a203f, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_Itemofarrayemployee68ae5ff5dc68d($value) : $value;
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
  0 => 'item of array employee',
  1 => 'object',
)));
}

            
                

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_Itemofarrayemployee68ae5ff5dc68d)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'item of array employee',
  1 => 'LDExBEM_2020240913_Itemofarrayemployee68ae5ff5dc68d',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_5edd9d228f64c4fe009b85e2cb9a203f[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_5edd9d228f64c4fe009b85e2cb9a203f[$index])
                ? $invalidItems_5edd9d228f64c4fe009b85e2cb9a203f[$index][] = $e
                : $invalidItems_5edd9d228f64c4fe009b85e2cb9a203f[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_5edd9d228f64c4fe009b85e2cb9a203f);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'employee',
  1 => $invalidItems_5edd9d228f64c4fe009b85e2cb9a203f,
)));
                    }
                }


}

// @codeCoverageIgnoreEnd
