<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_Audit68ae5ff5e72ef

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_Audit68ae5ff5e72ef implements JSONModelInterface
{
    

    
        /** @var string|null */
        protected $auditId;
    
        /** @var int|null */
        protected $carrierRecordQuantity;
    
        /** @var int|null */
        protected $employerRecordQuantity;
    
        /** @var int|null */
        protected $employeeRecordQuantity;
    
        /** @var int|null */
        protected $dependentRecordQuantity;
    
        /** @var int|null */
        protected $otherPartyRecordQuantity;
    
        /** @var int|null */
        protected $beneficiaryGroupRecordQuantity;
    
        /** @var int|null */
        protected $eventRecordQuantity;
    
        /** @var int|null */
        protected $coverageRecordQuantity;
    
        /** @var int|null */
        protected $coverageRiderRecordQuantity;
    
        /** @var int|null */
        protected $employeeFormRecordQuantity;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_Audit68ae5ff5e72ef constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processAuditId($rawModelDataInput);
            
        
            
                $this->processCarrierRecordQuantity($rawModelDataInput);
            
        
            
                $this->processEmployerRecordQuantity($rawModelDataInput);
            
        
            
                $this->processEmployeeRecordQuantity($rawModelDataInput);
            
        
            
                $this->processDependentRecordQuantity($rawModelDataInput);
            
        
            
                $this->processOtherPartyRecordQuantity($rawModelDataInput);
            
        
            
                $this->processBeneficiaryGroupRecordQuantity($rawModelDataInput);
            
        
            
                $this->processEventRecordQuantity($rawModelDataInput);
            
        
            
                $this->processCoverageRecordQuantity($rawModelDataInput);
            
        
            
                $this->processCoverageRiderRecordQuantity($rawModelDataInput);
            
        
            
                $this->processEmployeeFormRecordQuantity($rawModelDataInput);
            
        

        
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
             * Get the value of auditID.
             *
             * 
             *
             * @return string|null
             */
            public function getAuditId()
                : ?string
            {
                

                return $this->auditId;
            }

            

            /**
             * Extract the value, perform validations and set the property auditId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processAuditId(array $modelData): void
            {
                
                    
                        if (!array_key_exists('auditID', $modelData) && $this->auditId === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('auditID', $modelData) ? $modelData['auditID'] : $this->auditId;

                

                $this->auditId = $this->validateAuditId($value, $modelData);
            }

            /**
             * Execute all validators for the property auditId
             */
            protected function validateAuditId($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'auditID',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of carrierRecordQuantity.
             *
             * 
             *
             * @return int|null
             */
            public function getCarrierRecordQuantity()
                : ?int
            {
                

                return $this->carrierRecordQuantity;
            }

            

            /**
             * Extract the value, perform validations and set the property carrierRecordQuantity
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCarrierRecordQuantity(array $modelData): void
            {
                
                    
                        if (!array_key_exists('carrierRecordQuantity', $modelData) && $this->carrierRecordQuantity === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('carrierRecordQuantity', $modelData) ? $modelData['carrierRecordQuantity'] : $this->carrierRecordQuantity;

                

                $this->carrierRecordQuantity = $this->validateCarrierRecordQuantity($value, $modelData);
            }

            /**
             * Execute all validators for the property carrierRecordQuantity
             */
            protected function validateCarrierRecordQuantity($value, array $modelData)
            {
                
                    

if (!is_int($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'carrierRecordQuantity',
  1 => 'int',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of employerRecordQuantity.
             *
             * 
             *
             * @return int|null
             */
            public function getEmployerRecordQuantity()
                : ?int
            {
                

                return $this->employerRecordQuantity;
            }

            

            /**
             * Extract the value, perform validations and set the property employerRecordQuantity
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmployerRecordQuantity(array $modelData): void
            {
                
                    
                        if (!array_key_exists('employerRecordQuantity', $modelData) && $this->employerRecordQuantity === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('employerRecordQuantity', $modelData) ? $modelData['employerRecordQuantity'] : $this->employerRecordQuantity;

                

                $this->employerRecordQuantity = $this->validateEmployerRecordQuantity($value, $modelData);
            }

            /**
             * Execute all validators for the property employerRecordQuantity
             */
            protected function validateEmployerRecordQuantity($value, array $modelData)
            {
                
                    

if (!is_int($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employerRecordQuantity',
  1 => 'int',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of employeeRecordQuantity.
             *
             * 
             *
             * @return int|null
             */
            public function getEmployeeRecordQuantity()
                : ?int
            {
                

                return $this->employeeRecordQuantity;
            }

            

            /**
             * Extract the value, perform validations and set the property employeeRecordQuantity
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmployeeRecordQuantity(array $modelData): void
            {
                
                    
                        if (!array_key_exists('employeeRecordQuantity', $modelData) && $this->employeeRecordQuantity === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('employeeRecordQuantity', $modelData) ? $modelData['employeeRecordQuantity'] : $this->employeeRecordQuantity;

                

                $this->employeeRecordQuantity = $this->validateEmployeeRecordQuantity($value, $modelData);
            }

            /**
             * Execute all validators for the property employeeRecordQuantity
             */
            protected function validateEmployeeRecordQuantity($value, array $modelData)
            {
                
                    

if (!is_int($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employeeRecordQuantity',
  1 => 'int',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of dependentRecordQuantity.
             *
             * 
             *
             * @return int|null
             */
            public function getDependentRecordQuantity()
                : ?int
            {
                

                return $this->dependentRecordQuantity;
            }

            

            /**
             * Extract the value, perform validations and set the property dependentRecordQuantity
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processDependentRecordQuantity(array $modelData): void
            {
                
                    
                        if (!array_key_exists('dependentRecordQuantity', $modelData) && $this->dependentRecordQuantity === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('dependentRecordQuantity', $modelData) ? $modelData['dependentRecordQuantity'] : $this->dependentRecordQuantity;

                

                $this->dependentRecordQuantity = $this->validateDependentRecordQuantity($value, $modelData);
            }

            /**
             * Execute all validators for the property dependentRecordQuantity
             */
            protected function validateDependentRecordQuantity($value, array $modelData)
            {
                
                    

if (!is_int($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'dependentRecordQuantity',
  1 => 'int',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of otherPartyRecordQuantity.
             *
             * 
             *
             * @return int|null
             */
            public function getOtherPartyRecordQuantity()
                : ?int
            {
                

                return $this->otherPartyRecordQuantity;
            }

            

            /**
             * Extract the value, perform validations and set the property otherPartyRecordQuantity
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processOtherPartyRecordQuantity(array $modelData): void
            {
                
                    
                        if (!array_key_exists('otherPartyRecordQuantity', $modelData) && $this->otherPartyRecordQuantity === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('otherPartyRecordQuantity', $modelData) ? $modelData['otherPartyRecordQuantity'] : $this->otherPartyRecordQuantity;

                

                $this->otherPartyRecordQuantity = $this->validateOtherPartyRecordQuantity($value, $modelData);
            }

            /**
             * Execute all validators for the property otherPartyRecordQuantity
             */
            protected function validateOtherPartyRecordQuantity($value, array $modelData)
            {
                
                    

if (!is_int($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'otherPartyRecordQuantity',
  1 => 'int',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of beneficiaryGroupRecordQuantity.
             *
             * 
             *
             * @return int|null
             */
            public function getBeneficiaryGroupRecordQuantity()
                : ?int
            {
                

                return $this->beneficiaryGroupRecordQuantity;
            }

            

            /**
             * Extract the value, perform validations and set the property beneficiaryGroupRecordQuantity
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processBeneficiaryGroupRecordQuantity(array $modelData): void
            {
                
                    
                        if (!array_key_exists('beneficiaryGroupRecordQuantity', $modelData) && $this->beneficiaryGroupRecordQuantity === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('beneficiaryGroupRecordQuantity', $modelData) ? $modelData['beneficiaryGroupRecordQuantity'] : $this->beneficiaryGroupRecordQuantity;

                

                $this->beneficiaryGroupRecordQuantity = $this->validateBeneficiaryGroupRecordQuantity($value, $modelData);
            }

            /**
             * Execute all validators for the property beneficiaryGroupRecordQuantity
             */
            protected function validateBeneficiaryGroupRecordQuantity($value, array $modelData)
            {
                
                    

if (!is_int($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'beneficiaryGroupRecordQuantity',
  1 => 'int',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of eventRecordQuantity.
             *
             * 
             *
             * @return int|null
             */
            public function getEventRecordQuantity()
                : ?int
            {
                

                return $this->eventRecordQuantity;
            }

            

            /**
             * Extract the value, perform validations and set the property eventRecordQuantity
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEventRecordQuantity(array $modelData): void
            {
                
                    
                        if (!array_key_exists('eventRecordQuantity', $modelData) && $this->eventRecordQuantity === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('eventRecordQuantity', $modelData) ? $modelData['eventRecordQuantity'] : $this->eventRecordQuantity;

                

                $this->eventRecordQuantity = $this->validateEventRecordQuantity($value, $modelData);
            }

            /**
             * Execute all validators for the property eventRecordQuantity
             */
            protected function validateEventRecordQuantity($value, array $modelData)
            {
                
                    

if (!is_int($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'eventRecordQuantity',
  1 => 'int',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of coverageRecordQuantity.
             *
             * 
             *
             * @return int|null
             */
            public function getCoverageRecordQuantity()
                : ?int
            {
                

                return $this->coverageRecordQuantity;
            }

            

            /**
             * Extract the value, perform validations and set the property coverageRecordQuantity
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCoverageRecordQuantity(array $modelData): void
            {
                
                    
                        if (!array_key_exists('coverageRecordQuantity', $modelData) && $this->coverageRecordQuantity === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('coverageRecordQuantity', $modelData) ? $modelData['coverageRecordQuantity'] : $this->coverageRecordQuantity;

                

                $this->coverageRecordQuantity = $this->validateCoverageRecordQuantity($value, $modelData);
            }

            /**
             * Execute all validators for the property coverageRecordQuantity
             */
            protected function validateCoverageRecordQuantity($value, array $modelData)
            {
                
                    

if (!is_int($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'coverageRecordQuantity',
  1 => 'int',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of coverageRiderRecordQuantity.
             *
             * 
             *
             * @return int|null
             */
            public function getCoverageRiderRecordQuantity()
                : ?int
            {
                

                return $this->coverageRiderRecordQuantity;
            }

            

            /**
             * Extract the value, perform validations and set the property coverageRiderRecordQuantity
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCoverageRiderRecordQuantity(array $modelData): void
            {
                
                    
                        if (!array_key_exists('coverageRiderRecordQuantity', $modelData) && $this->coverageRiderRecordQuantity === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('coverageRiderRecordQuantity', $modelData) ? $modelData['coverageRiderRecordQuantity'] : $this->coverageRiderRecordQuantity;

                

                $this->coverageRiderRecordQuantity = $this->validateCoverageRiderRecordQuantity($value, $modelData);
            }

            /**
             * Execute all validators for the property coverageRiderRecordQuantity
             */
            protected function validateCoverageRiderRecordQuantity($value, array $modelData)
            {
                
                    

if (!is_int($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'coverageRiderRecordQuantity',
  1 => 'int',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of employeeFormRecordQuantity.
             *
             * 
             *
             * @return int|null
             */
            public function getEmployeeFormRecordQuantity()
                : ?int
            {
                

                return $this->employeeFormRecordQuantity;
            }

            

            /**
             * Extract the value, perform validations and set the property employeeFormRecordQuantity
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmployeeFormRecordQuantity(array $modelData): void
            {
                
                    
                        if (!array_key_exists('employeeFormRecordQuantity', $modelData) && $this->employeeFormRecordQuantity === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('employeeFormRecordQuantity', $modelData) ? $modelData['employeeFormRecordQuantity'] : $this->employeeFormRecordQuantity;

                

                $this->employeeFormRecordQuantity = $this->validateEmployeeFormRecordQuantity($value, $modelData);
            }

            /**
             * Execute all validators for the property employeeFormRecordQuantity
             */
            protected function validateEmployeeFormRecordQuantity($value, array $modelData)
            {
                
                    

if (!is_int($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employeeFormRecordQuantity',
  1 => 'int',
)));
}

                

                return $value;
            }
        
    

    
}

// @codeCoverageIgnoreEnd
