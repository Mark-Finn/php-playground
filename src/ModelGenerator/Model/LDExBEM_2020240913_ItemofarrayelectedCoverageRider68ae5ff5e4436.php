<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_ItemofarrayelectedCoverageRider68ae5ff5e4436

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_ItemofarrayelectedCoverageRider68ae5ff5e4436 implements JSONModelInterface
{
    

    
        /** @var string */
        protected $coverageRiderId;
    
        /** @var string */
        protected $riderIdentifier;
    
        /** @var string|null */
        protected $riderName;
    
        /** @var string|null */
        protected $coverageTierCode;
    
        /** @var float|null */
        protected $benefitAmount;
    
        /** @var float|null */
        protected $riderUnitQuantity;
    
        /** @var string|null */
        protected $riderOptionIdentifier;
    
        /** @var string|null */
        protected $preTaxCode;
    
        /** @var float|null */
        protected $employeePremiumContributionAmount;
    
        /** @var float|null */
        protected $employerPremiumContributionAmount;
    
        /** @var string|null */
        protected $riderEffectiveDate;
    
        /** @var string|null */
        protected $riderTerminationDate;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_ItemofarrayelectedCoverageRider68ae5ff5e4436 constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processCoverageRiderId($rawModelDataInput);
            
        
            
                $this->processRiderIdentifier($rawModelDataInput);
            
        
            
                $this->processRiderName($rawModelDataInput);
            
        
            
                $this->processCoverageTierCode($rawModelDataInput);
            
        
            
                $this->processBenefitAmount($rawModelDataInput);
            
        
            
                $this->processRiderUnitQuantity($rawModelDataInput);
            
        
            
                $this->processRiderOptionIdentifier($rawModelDataInput);
            
        
            
                $this->processPreTaxCode($rawModelDataInput);
            
        
            
                $this->processEmployeePremiumContributionAmount($rawModelDataInput);
            
        
            
                $this->processEmployerPremiumContributionAmount($rawModelDataInput);
            
        
            
                $this->processRiderEffectiveDate($rawModelDataInput);
            
        
            
                $this->processRiderTerminationDate($rawModelDataInput);
            
        

        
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
             * Get the value of coverageRiderID.
             *
             * 
             *
             * @return string
             */
            public function getCoverageRiderId()
                : string
            {
                

                return $this->coverageRiderId;
            }

            

            /**
             * Extract the value, perform validations and set the property coverageRiderId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCoverageRiderId(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('coverageRiderID', $modelData) ? $modelData['coverageRiderID'] : $this->coverageRiderId;

                

                $this->coverageRiderId = $this->validateCoverageRiderId($value, $modelData);
            }

            /**
             * Execute all validators for the property coverageRiderId
             */
            protected function validateCoverageRiderId($value, array $modelData)
            {
                
                    

if (!array_key_exists('coverageRiderID', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'coverageRiderID',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'coverageRiderID',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of riderIdentifier.
             *
             * 
             *
             * @return string
             */
            public function getRiderIdentifier()
                : string
            {
                

                return $this->riderIdentifier;
            }

            

            /**
             * Extract the value, perform validations and set the property riderIdentifier
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processRiderIdentifier(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('riderIdentifier', $modelData) ? $modelData['riderIdentifier'] : $this->riderIdentifier;

                

                $this->riderIdentifier = $this->validateRiderIdentifier($value, $modelData);
            }

            /**
             * Execute all validators for the property riderIdentifier
             */
            protected function validateRiderIdentifier($value, array $modelData)
            {
                
                    

if (!array_key_exists('riderIdentifier', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'riderIdentifier',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'riderIdentifier',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of riderName.
             *
             * 
             *
             * @return string|null
             */
            public function getRiderName()
                : ?string
            {
                

                return $this->riderName;
            }

            

            /**
             * Extract the value, perform validations and set the property riderName
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processRiderName(array $modelData): void
            {
                
                    
                        if (!array_key_exists('riderName', $modelData) && $this->riderName === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('riderName', $modelData) ? $modelData['riderName'] : $this->riderName;

                

                $this->riderName = $this->validateRiderName($value, $modelData);
            }

            /**
             * Execute all validators for the property riderName
             */
            protected function validateRiderName($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'riderName',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of coverageTierCode.
             *
             * 
             *
             * @return string|null
             */
            public function getCoverageTierCode()
                : ?string
            {
                

                return $this->coverageTierCode;
            }

            

            /**
             * Extract the value, perform validations and set the property coverageTierCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCoverageTierCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('coverageTierCode', $modelData) && $this->coverageTierCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('coverageTierCode', $modelData) ? $modelData['coverageTierCode'] : $this->coverageTierCode;

                

                $this->coverageTierCode = $this->validateCoverageTierCode($value, $modelData);
            }

            /**
             * Execute all validators for the property coverageTierCode
             */
            protected function validateCoverageTierCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'coverageTierCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'ChildOnly',
   'Employee',
   'EmployeeChildren',
   'EmployeeDependent',
   'EmployeeFamily',
   'EmployeeSpouse',
   'Employee2Dependents',
   'SpouseChildren',
   'SpouseDependent',
   'SpouseOnly',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'coverageTierCode',
  1 => 
  array (
    0 => 'ChildOnly',
    1 => 'Employee',
    2 => 'EmployeeChildren',
    3 => 'EmployeeDependent',
    4 => 'EmployeeFamily',
    5 => 'EmployeeSpouse',
    6 => 'Employee2Dependents',
    7 => 'SpouseChildren',
    8 => 'SpouseDependent',
    9 => 'SpouseOnly',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of benefitAmount.
             *
             * 
             *
             * @return float|null
             */
            public function getBenefitAmount()
                : ?float
            {
                

                return $this->benefitAmount;
            }

            

            /**
             * Extract the value, perform validations and set the property benefitAmount
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processBenefitAmount(array $modelData): void
            {
                
                    
                        if (!array_key_exists('benefitAmount', $modelData) && $this->benefitAmount === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('benefitAmount', $modelData) ? $modelData['benefitAmount'] : $this->benefitAmount;

                $value = is_int($value) ? (float) $value : $value;

                $this->benefitAmount = $this->validateBenefitAmount($value, $modelData);
            }

            /**
             * Execute all validators for the property benefitAmount
             */
            protected function validateBenefitAmount($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'benefitAmount',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of riderUnitQuantity.
             *
             * 
             *
             * @return float|null
             */
            public function getRiderUnitQuantity()
                : ?float
            {
                

                return $this->riderUnitQuantity;
            }

            

            /**
             * Extract the value, perform validations and set the property riderUnitQuantity
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processRiderUnitQuantity(array $modelData): void
            {
                
                    
                        if (!array_key_exists('riderUnitQuantity', $modelData) && $this->riderUnitQuantity === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('riderUnitQuantity', $modelData) ? $modelData['riderUnitQuantity'] : $this->riderUnitQuantity;

                $value = is_int($value) ? (float) $value : $value;

                $this->riderUnitQuantity = $this->validateRiderUnitQuantity($value, $modelData);
            }

            /**
             * Execute all validators for the property riderUnitQuantity
             */
            protected function validateRiderUnitQuantity($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'riderUnitQuantity',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of riderOptionIdentifier.
             *
             * 
             *
             * @return string|null
             */
            public function getRiderOptionIdentifier()
                : ?string
            {
                

                return $this->riderOptionIdentifier;
            }

            

            /**
             * Extract the value, perform validations and set the property riderOptionIdentifier
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processRiderOptionIdentifier(array $modelData): void
            {
                
                    
                        if (!array_key_exists('riderOptionIdentifier', $modelData) && $this->riderOptionIdentifier === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('riderOptionIdentifier', $modelData) ? $modelData['riderOptionIdentifier'] : $this->riderOptionIdentifier;

                

                $this->riderOptionIdentifier = $this->validateRiderOptionIdentifier($value, $modelData);
            }

            /**
             * Execute all validators for the property riderOptionIdentifier
             */
            protected function validateRiderOptionIdentifier($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'riderOptionIdentifier',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of preTaxCode.
             *
             * 
             *
             * @return string|null
             */
            public function getPreTaxCode()
                : ?string
            {
                

                return $this->preTaxCode;
            }

            

            /**
             * Extract the value, perform validations and set the property preTaxCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processPreTaxCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('preTaxCode', $modelData) && $this->preTaxCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('preTaxCode', $modelData) ? $modelData['preTaxCode'] : $this->preTaxCode;

                

                $this->preTaxCode = $this->validatePreTaxCode($value, $modelData);
            }

            /**
             * Execute all validators for the property preTaxCode
             */
            protected function validatePreTaxCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'preTaxCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'PostTax',
   'PreTax',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'preTaxCode',
  1 => 
  array (
    0 => 'PostTax',
    1 => 'PreTax',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of employeePremiumContributionAmount.
             *
             * 
             *
             * @return float|null
             */
            public function getEmployeePremiumContributionAmount()
                : ?float
            {
                

                return $this->employeePremiumContributionAmount;
            }

            

            /**
             * Extract the value, perform validations and set the property employeePremiumContributionAmount
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmployeePremiumContributionAmount(array $modelData): void
            {
                
                    
                        if (!array_key_exists('employeePremiumContributionAmount', $modelData) && $this->employeePremiumContributionAmount === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('employeePremiumContributionAmount', $modelData) ? $modelData['employeePremiumContributionAmount'] : $this->employeePremiumContributionAmount;

                $value = is_int($value) ? (float) $value : $value;

                $this->employeePremiumContributionAmount = $this->validateEmployeePremiumContributionAmount($value, $modelData);
            }

            /**
             * Execute all validators for the property employeePremiumContributionAmount
             */
            protected function validateEmployeePremiumContributionAmount($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employeePremiumContributionAmount',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of employerPremiumContributionAmount.
             *
             * 
             *
             * @return float|null
             */
            public function getEmployerPremiumContributionAmount()
                : ?float
            {
                

                return $this->employerPremiumContributionAmount;
            }

            

            /**
             * Extract the value, perform validations and set the property employerPremiumContributionAmount
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmployerPremiumContributionAmount(array $modelData): void
            {
                
                    
                        if (!array_key_exists('employerPremiumContributionAmount', $modelData) && $this->employerPremiumContributionAmount === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('employerPremiumContributionAmount', $modelData) ? $modelData['employerPremiumContributionAmount'] : $this->employerPremiumContributionAmount;

                $value = is_int($value) ? (float) $value : $value;

                $this->employerPremiumContributionAmount = $this->validateEmployerPremiumContributionAmount($value, $modelData);
            }

            /**
             * Execute all validators for the property employerPremiumContributionAmount
             */
            protected function validateEmployerPremiumContributionAmount($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employerPremiumContributionAmount',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of riderEffectiveDate.
             *
             * 
             *
             * @return string|null
             */
            public function getRiderEffectiveDate()
                : ?string
            {
                

                return $this->riderEffectiveDate;
            }

            

            /**
             * Extract the value, perform validations and set the property riderEffectiveDate
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processRiderEffectiveDate(array $modelData): void
            {
                
                    
                        if (!array_key_exists('riderEffectiveDate', $modelData) && $this->riderEffectiveDate === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('riderEffectiveDate', $modelData) ? $modelData['riderEffectiveDate'] : $this->riderEffectiveDate;

                

                $this->riderEffectiveDate = $this->validateRiderEffectiveDate($value, $modelData);
            }

            /**
             * Execute all validators for the property riderEffectiveDate
             */
            protected function validateRiderEffectiveDate($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'riderEffectiveDate',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of riderTerminationDate.
             *
             * 
             *
             * @return string|null
             */
            public function getRiderTerminationDate()
                : ?string
            {
                

                return $this->riderTerminationDate;
            }

            

            /**
             * Extract the value, perform validations and set the property riderTerminationDate
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processRiderTerminationDate(array $modelData): void
            {
                
                    
                        if (!array_key_exists('riderTerminationDate', $modelData) && $this->riderTerminationDate === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('riderTerminationDate', $modelData) ? $modelData['riderTerminationDate'] : $this->riderTerminationDate;

                

                $this->riderTerminationDate = $this->validateRiderTerminationDate($value, $modelData);
            }

            /**
             * Execute all validators for the property riderTerminationDate
             */
            protected function validateRiderTerminationDate($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'riderTerminationDate',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    

    
}

// @codeCoverageIgnoreEnd
