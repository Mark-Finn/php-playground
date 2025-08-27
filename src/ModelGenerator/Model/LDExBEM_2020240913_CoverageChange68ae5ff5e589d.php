<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_CoverageChange68ae5ff5e589d

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_CoverageChange68ae5ff5e589d implements JSONModelInterface
{
    

    
        /** @var string|null */
        protected $changeCoverageTierCode;
    
        /** @var string|null */
        protected $changeBenefitCalculationMethodCode;
    
        /** @var float|null */
        protected $changeBenefitAmount;
    
        /** @var float|null */
        protected $changeBenefitFactor;
    
        /** @var string|null */
        protected $changeEmployeeContributionCode;
    
        /** @var float|null */
        protected $changeEmployeePremiumContributionAmount;
    
        /** @var float|null */
        protected $changeEmployerPremiumContributionAmount;
    
        /** @var float|null */
        protected $changeTotalPlanPremiumAmount;
    
        /** @var string|null */
        protected $priorCoverageTierCode;
    
        /** @var string|null */
        protected $priorBenefitCalculationMethodCode;
    
        /** @var float|null */
        protected $priorBenefitAmount;
    
        /** @var float|null */
        protected $priorBenefitFactor;
    
        /** @var string|null */
        protected $priorEmployeeContributionCode;
    
        /** @var float|null */
        protected $priorEmployeePremiumContributionAmount;
    
        /** @var float|null */
        protected $priorEmployerPremiumContributionAmount;
    
        /** @var float|null */
        protected $priorTotalPlanPremiumAmount;
    
        /** @var LDExBEM_2020240913_ItemofarrayelectedCoverageInsured68ae5ff5e3e6c[]|null */
        protected $priorCoverageInsured;
    
        /** @var LDExBEM_2020240913_ItemofarrayelectedCoverageRider68ae5ff5e4436[]|null */
        protected $priorCoverageRider;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_CoverageChange68ae5ff5e589d constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processChangeCoverageTierCode($rawModelDataInput);
            
        
            
                $this->processChangeBenefitCalculationMethodCode($rawModelDataInput);
            
        
            
                $this->processChangeBenefitAmount($rawModelDataInput);
            
        
            
                $this->processChangeBenefitFactor($rawModelDataInput);
            
        
            
                $this->processChangeEmployeeContributionCode($rawModelDataInput);
            
        
            
                $this->processChangeEmployeePremiumContributionAmount($rawModelDataInput);
            
        
            
                $this->processChangeEmployerPremiumContributionAmount($rawModelDataInput);
            
        
            
                $this->processChangeTotalPlanPremiumAmount($rawModelDataInput);
            
        
            
                $this->processPriorCoverageTierCode($rawModelDataInput);
            
        
            
                $this->processPriorBenefitCalculationMethodCode($rawModelDataInput);
            
        
            
                $this->processPriorBenefitAmount($rawModelDataInput);
            
        
            
                $this->processPriorBenefitFactor($rawModelDataInput);
            
        
            
                $this->processPriorEmployeeContributionCode($rawModelDataInput);
            
        
            
                $this->processPriorEmployeePremiumContributionAmount($rawModelDataInput);
            
        
            
                $this->processPriorEmployerPremiumContributionAmount($rawModelDataInput);
            
        
            
                $this->processPriorTotalPlanPremiumAmount($rawModelDataInput);
            
        
            
                $this->processPriorCoverageInsured($rawModelDataInput);
            
        
            
                $this->processPriorCoverageRider($rawModelDataInput);
            
        

        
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
             * Get the value of changeCoverageTierCode.
             *
             * 
             *
             * @return string|null
             */
            public function getChangeCoverageTierCode()
                : ?string
            {
                

                return $this->changeCoverageTierCode;
            }

            

            /**
             * Extract the value, perform validations and set the property changeCoverageTierCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processChangeCoverageTierCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('changeCoverageTierCode', $modelData) && $this->changeCoverageTierCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('changeCoverageTierCode', $modelData) ? $modelData['changeCoverageTierCode'] : $this->changeCoverageTierCode;

                

                $this->changeCoverageTierCode = $this->validateChangeCoverageTierCode($value, $modelData);
            }

            /**
             * Execute all validators for the property changeCoverageTierCode
             */
            protected function validateChangeCoverageTierCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'changeCoverageTierCode',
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
  0 => 'changeCoverageTierCode',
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
             * Get the value of changeBenefitCalculationMethodCode.
             *
             * 
             *
             * @return string|null
             */
            public function getChangeBenefitCalculationMethodCode()
                : ?string
            {
                

                return $this->changeBenefitCalculationMethodCode;
            }

            

            /**
             * Extract the value, perform validations and set the property changeBenefitCalculationMethodCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processChangeBenefitCalculationMethodCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('changeBenefitCalculationMethodCode', $modelData) && $this->changeBenefitCalculationMethodCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('changeBenefitCalculationMethodCode', $modelData) ? $modelData['changeBenefitCalculationMethodCode'] : $this->changeBenefitCalculationMethodCode;

                

                $this->changeBenefitCalculationMethodCode = $this->validateChangeBenefitCalculationMethodCode($value, $modelData);
            }

            /**
             * Execute all validators for the property changeBenefitCalculationMethodCode
             */
            protected function validateChangeBenefitCalculationMethodCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'changeBenefitCalculationMethodCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'FlatAmount',
   'MultipleOfSalary',
   'Percentage',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'changeBenefitCalculationMethodCode',
  1 => 
  array (
    0 => 'FlatAmount',
    1 => 'MultipleOfSalary',
    2 => 'Percentage',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of changeBenefitAmount.
             *
             * 
             *
             * @return float|null
             */
            public function getChangeBenefitAmount()
                : ?float
            {
                

                return $this->changeBenefitAmount;
            }

            

            /**
             * Extract the value, perform validations and set the property changeBenefitAmount
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processChangeBenefitAmount(array $modelData): void
            {
                
                    
                        if (!array_key_exists('changeBenefitAmount', $modelData) && $this->changeBenefitAmount === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('changeBenefitAmount', $modelData) ? $modelData['changeBenefitAmount'] : $this->changeBenefitAmount;

                $value = is_int($value) ? (float) $value : $value;

                $this->changeBenefitAmount = $this->validateChangeBenefitAmount($value, $modelData);
            }

            /**
             * Execute all validators for the property changeBenefitAmount
             */
            protected function validateChangeBenefitAmount($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'changeBenefitAmount',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of changeBenefitFactor.
             *
             * 
             *
             * @return float|null
             */
            public function getChangeBenefitFactor()
                : ?float
            {
                

                return $this->changeBenefitFactor;
            }

            

            /**
             * Extract the value, perform validations and set the property changeBenefitFactor
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processChangeBenefitFactor(array $modelData): void
            {
                
                    
                        if (!array_key_exists('changeBenefitFactor', $modelData) && $this->changeBenefitFactor === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('changeBenefitFactor', $modelData) ? $modelData['changeBenefitFactor'] : $this->changeBenefitFactor;

                $value = is_int($value) ? (float) $value : $value;

                $this->changeBenefitFactor = $this->validateChangeBenefitFactor($value, $modelData);
            }

            /**
             * Execute all validators for the property changeBenefitFactor
             */
            protected function validateChangeBenefitFactor($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'changeBenefitFactor',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of changeEmployeeContributionCode.
             *
             * 
             *
             * @return string|null
             */
            public function getChangeEmployeeContributionCode()
                : ?string
            {
                

                return $this->changeEmployeeContributionCode;
            }

            

            /**
             * Extract the value, perform validations and set the property changeEmployeeContributionCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processChangeEmployeeContributionCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('changeEmployeeContributionCode', $modelData) && $this->changeEmployeeContributionCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('changeEmployeeContributionCode', $modelData) ? $modelData['changeEmployeeContributionCode'] : $this->changeEmployeeContributionCode;

                

                $this->changeEmployeeContributionCode = $this->validateChangeEmployeeContributionCode($value, $modelData);
            }

            /**
             * Execute all validators for the property changeEmployeeContributionCode
             */
            protected function validateChangeEmployeeContributionCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'changeEmployeeContributionCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'EmployeePaid',
   'EmployeePartial',
   'EmployerPaid',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'changeEmployeeContributionCode',
  1 => 
  array (
    0 => 'EmployeePaid',
    1 => 'EmployeePartial',
    2 => 'EmployerPaid',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of changeEmployeePremiumContributionAmount.
             *
             * 
             *
             * @return float|null
             */
            public function getChangeEmployeePremiumContributionAmount()
                : ?float
            {
                

                return $this->changeEmployeePremiumContributionAmount;
            }

            

            /**
             * Extract the value, perform validations and set the property changeEmployeePremiumContributionAmount
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processChangeEmployeePremiumContributionAmount(array $modelData): void
            {
                
                    
                        if (!array_key_exists('changeEmployeePremiumContributionAmount', $modelData) && $this->changeEmployeePremiumContributionAmount === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('changeEmployeePremiumContributionAmount', $modelData) ? $modelData['changeEmployeePremiumContributionAmount'] : $this->changeEmployeePremiumContributionAmount;

                $value = is_int($value) ? (float) $value : $value;

                $this->changeEmployeePremiumContributionAmount = $this->validateChangeEmployeePremiumContributionAmount($value, $modelData);
            }

            /**
             * Execute all validators for the property changeEmployeePremiumContributionAmount
             */
            protected function validateChangeEmployeePremiumContributionAmount($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'changeEmployeePremiumContributionAmount',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of changeEmployerPremiumContributionAmount.
             *
             * 
             *
             * @return float|null
             */
            public function getChangeEmployerPremiumContributionAmount()
                : ?float
            {
                

                return $this->changeEmployerPremiumContributionAmount;
            }

            

            /**
             * Extract the value, perform validations and set the property changeEmployerPremiumContributionAmount
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processChangeEmployerPremiumContributionAmount(array $modelData): void
            {
                
                    
                        if (!array_key_exists('changeEmployerPremiumContributionAmount', $modelData) && $this->changeEmployerPremiumContributionAmount === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('changeEmployerPremiumContributionAmount', $modelData) ? $modelData['changeEmployerPremiumContributionAmount'] : $this->changeEmployerPremiumContributionAmount;

                $value = is_int($value) ? (float) $value : $value;

                $this->changeEmployerPremiumContributionAmount = $this->validateChangeEmployerPremiumContributionAmount($value, $modelData);
            }

            /**
             * Execute all validators for the property changeEmployerPremiumContributionAmount
             */
            protected function validateChangeEmployerPremiumContributionAmount($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'changeEmployerPremiumContributionAmount',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of changeTotalPlanPremiumAmount.
             *
             * 
             *
             * @return float|null
             */
            public function getChangeTotalPlanPremiumAmount()
                : ?float
            {
                

                return $this->changeTotalPlanPremiumAmount;
            }

            

            /**
             * Extract the value, perform validations and set the property changeTotalPlanPremiumAmount
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processChangeTotalPlanPremiumAmount(array $modelData): void
            {
                
                    
                        if (!array_key_exists('changeTotalPlanPremiumAmount', $modelData) && $this->changeTotalPlanPremiumAmount === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('changeTotalPlanPremiumAmount', $modelData) ? $modelData['changeTotalPlanPremiumAmount'] : $this->changeTotalPlanPremiumAmount;

                $value = is_int($value) ? (float) $value : $value;

                $this->changeTotalPlanPremiumAmount = $this->validateChangeTotalPlanPremiumAmount($value, $modelData);
            }

            /**
             * Execute all validators for the property changeTotalPlanPremiumAmount
             */
            protected function validateChangeTotalPlanPremiumAmount($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'changeTotalPlanPremiumAmount',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of priorCoverageTierCode.
             *
             * 
             *
             * @return string|null
             */
            public function getPriorCoverageTierCode()
                : ?string
            {
                

                return $this->priorCoverageTierCode;
            }

            

            /**
             * Extract the value, perform validations and set the property priorCoverageTierCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processPriorCoverageTierCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('priorCoverageTierCode', $modelData) && $this->priorCoverageTierCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('priorCoverageTierCode', $modelData) ? $modelData['priorCoverageTierCode'] : $this->priorCoverageTierCode;

                

                $this->priorCoverageTierCode = $this->validatePriorCoverageTierCode($value, $modelData);
            }

            /**
             * Execute all validators for the property priorCoverageTierCode
             */
            protected function validatePriorCoverageTierCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'priorCoverageTierCode',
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
  0 => 'priorCoverageTierCode',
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
             * Get the value of priorBenefitCalculationMethodCode.
             *
             * 
             *
             * @return string|null
             */
            public function getPriorBenefitCalculationMethodCode()
                : ?string
            {
                

                return $this->priorBenefitCalculationMethodCode;
            }

            

            /**
             * Extract the value, perform validations and set the property priorBenefitCalculationMethodCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processPriorBenefitCalculationMethodCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('priorBenefitCalculationMethodCode', $modelData) && $this->priorBenefitCalculationMethodCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('priorBenefitCalculationMethodCode', $modelData) ? $modelData['priorBenefitCalculationMethodCode'] : $this->priorBenefitCalculationMethodCode;

                

                $this->priorBenefitCalculationMethodCode = $this->validatePriorBenefitCalculationMethodCode($value, $modelData);
            }

            /**
             * Execute all validators for the property priorBenefitCalculationMethodCode
             */
            protected function validatePriorBenefitCalculationMethodCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'priorBenefitCalculationMethodCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'FlatAmount',
   'MultipleOfSalary',
   'Percentage',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'priorBenefitCalculationMethodCode',
  1 => 
  array (
    0 => 'FlatAmount',
    1 => 'MultipleOfSalary',
    2 => 'Percentage',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of priorBenefitAmount.
             *
             * 
             *
             * @return float|null
             */
            public function getPriorBenefitAmount()
                : ?float
            {
                

                return $this->priorBenefitAmount;
            }

            

            /**
             * Extract the value, perform validations and set the property priorBenefitAmount
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processPriorBenefitAmount(array $modelData): void
            {
                
                    
                        if (!array_key_exists('priorBenefitAmount', $modelData) && $this->priorBenefitAmount === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('priorBenefitAmount', $modelData) ? $modelData['priorBenefitAmount'] : $this->priorBenefitAmount;

                $value = is_int($value) ? (float) $value : $value;

                $this->priorBenefitAmount = $this->validatePriorBenefitAmount($value, $modelData);
            }

            /**
             * Execute all validators for the property priorBenefitAmount
             */
            protected function validatePriorBenefitAmount($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'priorBenefitAmount',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of priorBenefitFactor.
             *
             * 
             *
             * @return float|null
             */
            public function getPriorBenefitFactor()
                : ?float
            {
                

                return $this->priorBenefitFactor;
            }

            

            /**
             * Extract the value, perform validations and set the property priorBenefitFactor
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processPriorBenefitFactor(array $modelData): void
            {
                
                    
                        if (!array_key_exists('priorBenefitFactor', $modelData) && $this->priorBenefitFactor === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('priorBenefitFactor', $modelData) ? $modelData['priorBenefitFactor'] : $this->priorBenefitFactor;

                $value = is_int($value) ? (float) $value : $value;

                $this->priorBenefitFactor = $this->validatePriorBenefitFactor($value, $modelData);
            }

            /**
             * Execute all validators for the property priorBenefitFactor
             */
            protected function validatePriorBenefitFactor($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'priorBenefitFactor',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of priorEmployeeContributionCode.
             *
             * 
             *
             * @return string|null
             */
            public function getPriorEmployeeContributionCode()
                : ?string
            {
                

                return $this->priorEmployeeContributionCode;
            }

            

            /**
             * Extract the value, perform validations and set the property priorEmployeeContributionCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processPriorEmployeeContributionCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('priorEmployeeContributionCode', $modelData) && $this->priorEmployeeContributionCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('priorEmployeeContributionCode', $modelData) ? $modelData['priorEmployeeContributionCode'] : $this->priorEmployeeContributionCode;

                

                $this->priorEmployeeContributionCode = $this->validatePriorEmployeeContributionCode($value, $modelData);
            }

            /**
             * Execute all validators for the property priorEmployeeContributionCode
             */
            protected function validatePriorEmployeeContributionCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'priorEmployeeContributionCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'EmployeePaid',
   'EmployeePartial',
   'EmployerPaid',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'priorEmployeeContributionCode',
  1 => 
  array (
    0 => 'EmployeePaid',
    1 => 'EmployeePartial',
    2 => 'EmployerPaid',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of priorEmployeePremiumContributionAmount.
             *
             * 
             *
             * @return float|null
             */
            public function getPriorEmployeePremiumContributionAmount()
                : ?float
            {
                

                return $this->priorEmployeePremiumContributionAmount;
            }

            

            /**
             * Extract the value, perform validations and set the property priorEmployeePremiumContributionAmount
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processPriorEmployeePremiumContributionAmount(array $modelData): void
            {
                
                    
                        if (!array_key_exists('priorEmployeePremiumContributionAmount', $modelData) && $this->priorEmployeePremiumContributionAmount === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('priorEmployeePremiumContributionAmount', $modelData) ? $modelData['priorEmployeePremiumContributionAmount'] : $this->priorEmployeePremiumContributionAmount;

                $value = is_int($value) ? (float) $value : $value;

                $this->priorEmployeePremiumContributionAmount = $this->validatePriorEmployeePremiumContributionAmount($value, $modelData);
            }

            /**
             * Execute all validators for the property priorEmployeePremiumContributionAmount
             */
            protected function validatePriorEmployeePremiumContributionAmount($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'priorEmployeePremiumContributionAmount',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of priorEmployerPremiumContributionAmount.
             *
             * 
             *
             * @return float|null
             */
            public function getPriorEmployerPremiumContributionAmount()
                : ?float
            {
                

                return $this->priorEmployerPremiumContributionAmount;
            }

            

            /**
             * Extract the value, perform validations and set the property priorEmployerPremiumContributionAmount
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processPriorEmployerPremiumContributionAmount(array $modelData): void
            {
                
                    
                        if (!array_key_exists('priorEmployerPremiumContributionAmount', $modelData) && $this->priorEmployerPremiumContributionAmount === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('priorEmployerPremiumContributionAmount', $modelData) ? $modelData['priorEmployerPremiumContributionAmount'] : $this->priorEmployerPremiumContributionAmount;

                $value = is_int($value) ? (float) $value : $value;

                $this->priorEmployerPremiumContributionAmount = $this->validatePriorEmployerPremiumContributionAmount($value, $modelData);
            }

            /**
             * Execute all validators for the property priorEmployerPremiumContributionAmount
             */
            protected function validatePriorEmployerPremiumContributionAmount($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'priorEmployerPremiumContributionAmount',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of priorTotalPlanPremiumAmount.
             *
             * 
             *
             * @return float|null
             */
            public function getPriorTotalPlanPremiumAmount()
                : ?float
            {
                

                return $this->priorTotalPlanPremiumAmount;
            }

            

            /**
             * Extract the value, perform validations and set the property priorTotalPlanPremiumAmount
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processPriorTotalPlanPremiumAmount(array $modelData): void
            {
                
                    
                        if (!array_key_exists('priorTotalPlanPremiumAmount', $modelData) && $this->priorTotalPlanPremiumAmount === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('priorTotalPlanPremiumAmount', $modelData) ? $modelData['priorTotalPlanPremiumAmount'] : $this->priorTotalPlanPremiumAmount;

                $value = is_int($value) ? (float) $value : $value;

                $this->priorTotalPlanPremiumAmount = $this->validatePriorTotalPlanPremiumAmount($value, $modelData);
            }

            /**
             * Execute all validators for the property priorTotalPlanPremiumAmount
             */
            protected function validatePriorTotalPlanPremiumAmount($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'priorTotalPlanPremiumAmount',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of priorCoverageInsured.
             *
             * 
             *
             * @return LDExBEM_2020240913_ItemofarrayelectedCoverageInsured68ae5ff5e3e6c[]|null
             */
            public function getPriorCoverageInsured()
                : ?array
            {
                

                return $this->priorCoverageInsured;
            }

            

            /**
             * Extract the value, perform validations and set the property priorCoverageInsured
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processPriorCoverageInsured(array $modelData): void
            {
                
                    
                        if (!array_key_exists('priorCoverageInsured', $modelData) && $this->priorCoverageInsured === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('priorCoverageInsured', $modelData) ? $modelData['priorCoverageInsured'] : $this->priorCoverageInsured;

                

                $this->priorCoverageInsured = $this->validatePriorCoverageInsured($value, $modelData);
            }

            /**
             * Execute all validators for the property priorCoverageInsured
             */
            protected function validatePriorCoverageInsured($value, array $modelData)
            {
                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'priorCoverageInsured',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 0) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'priorCoverageInsured',
  1 => 0,
)));
}

                
                    $this->validatePriorCoverageInsured_ArrayItem_68ae5ff5e5f79($value, $modelData);
                

                return $value;
            }
        
    
        
            /**
             * Get the value of priorCoverageRider.
             *
             * 
             *
             * @return LDExBEM_2020240913_ItemofarrayelectedCoverageRider68ae5ff5e4436[]|null
             */
            public function getPriorCoverageRider()
                : ?array
            {
                

                return $this->priorCoverageRider;
            }

            

            /**
             * Extract the value, perform validations and set the property priorCoverageRider
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processPriorCoverageRider(array $modelData): void
            {
                
                    
                        if (!array_key_exists('priorCoverageRider', $modelData) && $this->priorCoverageRider === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('priorCoverageRider', $modelData) ? $modelData['priorCoverageRider'] : $this->priorCoverageRider;

                

                $this->priorCoverageRider = $this->validatePriorCoverageRider($value, $modelData);
            }

            /**
             * Execute all validators for the property priorCoverageRider
             */
            protected function validatePriorCoverageRider($value, array $modelData)
            {
                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'priorCoverageRider',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 0) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'priorCoverageRider',
  1 => 0,
)));
}

                
                    $this->validatePriorCoverageRider_ArrayItem_68ae5ff5e603a($value, $modelData);
                

                return $value;
            }
        
    

    private function validatePriorCoverageInsured_ArrayItem_68ae5ff5e5f79(&$value, $modelData): void {
                    $invalidItems_67416b9733693bf27aba7210884102d2 = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_67416b9733693bf27aba7210884102d2, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_ItemofarrayelectedCoverageInsured68ae5ff5e3e6c($value) : $value;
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
  0 => 'item of array priorCoverageInsured',
  1 => 'object',
)));
}

            
                

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_ItemofarrayelectedCoverageInsured68ae5ff5e3e6c)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'item of array priorCoverageInsured',
  1 => 'LDExBEM_2020240913_ItemofarrayelectedCoverageInsured68ae5ff5e3e6c',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_67416b9733693bf27aba7210884102d2[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_67416b9733693bf27aba7210884102d2[$index])
                ? $invalidItems_67416b9733693bf27aba7210884102d2[$index][] = $e
                : $invalidItems_67416b9733693bf27aba7210884102d2[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_67416b9733693bf27aba7210884102d2);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'priorCoverageInsured',
  1 => $invalidItems_67416b9733693bf27aba7210884102d2,
)));
                    }
                }

private function validatePriorCoverageRider_ArrayItem_68ae5ff5e603a(&$value, $modelData): void {
                    $invalidItems_7c9935762e8afaffdb143a97676da5ad = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_7c9935762e8afaffdb143a97676da5ad, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_ItemofarrayelectedCoverageRider68ae5ff5e4436($value) : $value;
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
  0 => 'item of array priorCoverageRider',
  1 => 'object',
)));
}

            
                

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_ItemofarrayelectedCoverageRider68ae5ff5e4436)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'item of array priorCoverageRider',
  1 => 'LDExBEM_2020240913_ItemofarrayelectedCoverageRider68ae5ff5e4436',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_7c9935762e8afaffdb143a97676da5ad[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_7c9935762e8afaffdb143a97676da5ad[$index])
                ? $invalidItems_7c9935762e8afaffdb143a97676da5ad[$index][] = $e
                : $invalidItems_7c9935762e8afaffdb143a97676da5ad[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_7c9935762e8afaffdb143a97676da5ad);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'priorCoverageRider',
  1 => $invalidItems_7c9935762e8afaffdb143a97676da5ad,
)));
                    }
                }


}

// @codeCoverageIgnoreEnd
