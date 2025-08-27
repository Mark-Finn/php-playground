<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_ElectedCoverage68ae5ff5e3a36

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_ElectedCoverage68ae5ff5e3a36 implements JSONModelInterface
{
    

    
        /** @var string|null */
        protected $electedCoverageTierCode;
    
        /** @var string|null */
        protected $electedBenefitCalculationMethodCode;
    
        /** @var float|null */
        protected $electedBenefitAmount;
    
        /** @var float|null */
        protected $electedBenefitFactor;
    
        /** @var string|null */
        protected $electedEmployeeContributionCode;
    
        /** @var float|null */
        protected $electedEmployeePremiumContributionAmount;
    
        /** @var float|null */
        protected $electedEmployerPremiumContributionAmount;
    
        /** @var float|null */
        protected $electedTotalPlanPremiumAmount;
    
        /** @var LDExBEM_2020240913_ItemofarrayelectedCoverageInsured68ae5ff5e3e6c[]|null */
        protected $electedCoverageInsured;
    
        /** @var LDExBEM_2020240913_ItemofarrayelectedCoverageRider68ae5ff5e4436[]|null */
        protected $electedCoverageRider;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_ElectedCoverage68ae5ff5e3a36 constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processElectedCoverageTierCode($rawModelDataInput);
            
        
            
                $this->processElectedBenefitCalculationMethodCode($rawModelDataInput);
            
        
            
                $this->processElectedBenefitAmount($rawModelDataInput);
            
        
            
                $this->processElectedBenefitFactor($rawModelDataInput);
            
        
            
                $this->processElectedEmployeeContributionCode($rawModelDataInput);
            
        
            
                $this->processElectedEmployeePremiumContributionAmount($rawModelDataInput);
            
        
            
                $this->processElectedEmployerPremiumContributionAmount($rawModelDataInput);
            
        
            
                $this->processElectedTotalPlanPremiumAmount($rawModelDataInput);
            
        
            
                $this->processElectedCoverageInsured($rawModelDataInput);
            
        
            
                $this->processElectedCoverageRider($rawModelDataInput);
            
        

        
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
             * Get the value of electedCoverageTierCode.
             *
             * 
             *
             * @return string|null
             */
            public function getElectedCoverageTierCode()
                : ?string
            {
                

                return $this->electedCoverageTierCode;
            }

            

            /**
             * Extract the value, perform validations and set the property electedCoverageTierCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processElectedCoverageTierCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('electedCoverageTierCode', $modelData) && $this->electedCoverageTierCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('electedCoverageTierCode', $modelData) ? $modelData['electedCoverageTierCode'] : $this->electedCoverageTierCode;

                

                $this->electedCoverageTierCode = $this->validateElectedCoverageTierCode($value, $modelData);
            }

            /**
             * Execute all validators for the property electedCoverageTierCode
             */
            protected function validateElectedCoverageTierCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'electedCoverageTierCode',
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
  0 => 'electedCoverageTierCode',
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
             * Get the value of electedBenefitCalculationMethodCode.
             *
             * 
             *
             * @return string|null
             */
            public function getElectedBenefitCalculationMethodCode()
                : ?string
            {
                

                return $this->electedBenefitCalculationMethodCode;
            }

            

            /**
             * Extract the value, perform validations and set the property electedBenefitCalculationMethodCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processElectedBenefitCalculationMethodCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('electedBenefitCalculationMethodCode', $modelData) && $this->electedBenefitCalculationMethodCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('electedBenefitCalculationMethodCode', $modelData) ? $modelData['electedBenefitCalculationMethodCode'] : $this->electedBenefitCalculationMethodCode;

                

                $this->electedBenefitCalculationMethodCode = $this->validateElectedBenefitCalculationMethodCode($value, $modelData);
            }

            /**
             * Execute all validators for the property electedBenefitCalculationMethodCode
             */
            protected function validateElectedBenefitCalculationMethodCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'electedBenefitCalculationMethodCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'FlatAmount',
   'MultipleOfSalary',
   'Percentage',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'electedBenefitCalculationMethodCode',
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
             * Get the value of electedBenefitAmount.
             *
             * 
             *
             * @return float|null
             */
            public function getElectedBenefitAmount()
                : ?float
            {
                

                return $this->electedBenefitAmount;
            }

            

            /**
             * Extract the value, perform validations and set the property electedBenefitAmount
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processElectedBenefitAmount(array $modelData): void
            {
                
                    
                        if (!array_key_exists('electedBenefitAmount', $modelData) && $this->electedBenefitAmount === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('electedBenefitAmount', $modelData) ? $modelData['electedBenefitAmount'] : $this->electedBenefitAmount;

                $value = is_int($value) ? (float) $value : $value;

                $this->electedBenefitAmount = $this->validateElectedBenefitAmount($value, $modelData);
            }

            /**
             * Execute all validators for the property electedBenefitAmount
             */
            protected function validateElectedBenefitAmount($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'electedBenefitAmount',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of electedBenefitFactor.
             *
             * 
             *
             * @return float|null
             */
            public function getElectedBenefitFactor()
                : ?float
            {
                

                return $this->electedBenefitFactor;
            }

            

            /**
             * Extract the value, perform validations and set the property electedBenefitFactor
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processElectedBenefitFactor(array $modelData): void
            {
                
                    
                        if (!array_key_exists('electedBenefitFactor', $modelData) && $this->electedBenefitFactor === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('electedBenefitFactor', $modelData) ? $modelData['electedBenefitFactor'] : $this->electedBenefitFactor;

                $value = is_int($value) ? (float) $value : $value;

                $this->electedBenefitFactor = $this->validateElectedBenefitFactor($value, $modelData);
            }

            /**
             * Execute all validators for the property electedBenefitFactor
             */
            protected function validateElectedBenefitFactor($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'electedBenefitFactor',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of electedEmployeeContributionCode.
             *
             * 
             *
             * @return string|null
             */
            public function getElectedEmployeeContributionCode()
                : ?string
            {
                

                return $this->electedEmployeeContributionCode;
            }

            

            /**
             * Extract the value, perform validations and set the property electedEmployeeContributionCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processElectedEmployeeContributionCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('electedEmployeeContributionCode', $modelData) && $this->electedEmployeeContributionCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('electedEmployeeContributionCode', $modelData) ? $modelData['electedEmployeeContributionCode'] : $this->electedEmployeeContributionCode;

                

                $this->electedEmployeeContributionCode = $this->validateElectedEmployeeContributionCode($value, $modelData);
            }

            /**
             * Execute all validators for the property electedEmployeeContributionCode
             */
            protected function validateElectedEmployeeContributionCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'electedEmployeeContributionCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'EmployeePaid',
   'EmployeePartial',
   'EmployerPaid',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'electedEmployeeContributionCode',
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
             * Get the value of electedEmployeePremiumContributionAmount.
             *
             * 
             *
             * @return float|null
             */
            public function getElectedEmployeePremiumContributionAmount()
                : ?float
            {
                

                return $this->electedEmployeePremiumContributionAmount;
            }

            

            /**
             * Extract the value, perform validations and set the property electedEmployeePremiumContributionAmount
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processElectedEmployeePremiumContributionAmount(array $modelData): void
            {
                
                    
                        if (!array_key_exists('electedEmployeePremiumContributionAmount', $modelData) && $this->electedEmployeePremiumContributionAmount === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('electedEmployeePremiumContributionAmount', $modelData) ? $modelData['electedEmployeePremiumContributionAmount'] : $this->electedEmployeePremiumContributionAmount;

                $value = is_int($value) ? (float) $value : $value;

                $this->electedEmployeePremiumContributionAmount = $this->validateElectedEmployeePremiumContributionAmount($value, $modelData);
            }

            /**
             * Execute all validators for the property electedEmployeePremiumContributionAmount
             */
            protected function validateElectedEmployeePremiumContributionAmount($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'electedEmployeePremiumContributionAmount',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of electedEmployerPremiumContributionAmount.
             *
             * 
             *
             * @return float|null
             */
            public function getElectedEmployerPremiumContributionAmount()
                : ?float
            {
                

                return $this->electedEmployerPremiumContributionAmount;
            }

            

            /**
             * Extract the value, perform validations and set the property electedEmployerPremiumContributionAmount
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processElectedEmployerPremiumContributionAmount(array $modelData): void
            {
                
                    
                        if (!array_key_exists('electedEmployerPremiumContributionAmount', $modelData) && $this->electedEmployerPremiumContributionAmount === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('electedEmployerPremiumContributionAmount', $modelData) ? $modelData['electedEmployerPremiumContributionAmount'] : $this->electedEmployerPremiumContributionAmount;

                $value = is_int($value) ? (float) $value : $value;

                $this->electedEmployerPremiumContributionAmount = $this->validateElectedEmployerPremiumContributionAmount($value, $modelData);
            }

            /**
             * Execute all validators for the property electedEmployerPremiumContributionAmount
             */
            protected function validateElectedEmployerPremiumContributionAmount($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'electedEmployerPremiumContributionAmount',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of electedTotalPlanPremiumAmount.
             *
             * 
             *
             * @return float|null
             */
            public function getElectedTotalPlanPremiumAmount()
                : ?float
            {
                

                return $this->electedTotalPlanPremiumAmount;
            }

            

            /**
             * Extract the value, perform validations and set the property electedTotalPlanPremiumAmount
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processElectedTotalPlanPremiumAmount(array $modelData): void
            {
                
                    
                        if (!array_key_exists('electedTotalPlanPremiumAmount', $modelData) && $this->electedTotalPlanPremiumAmount === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('electedTotalPlanPremiumAmount', $modelData) ? $modelData['electedTotalPlanPremiumAmount'] : $this->electedTotalPlanPremiumAmount;

                $value = is_int($value) ? (float) $value : $value;

                $this->electedTotalPlanPremiumAmount = $this->validateElectedTotalPlanPremiumAmount($value, $modelData);
            }

            /**
             * Execute all validators for the property electedTotalPlanPremiumAmount
             */
            protected function validateElectedTotalPlanPremiumAmount($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'electedTotalPlanPremiumAmount',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of electedCoverageInsured.
             *
             * 
             *
             * @return LDExBEM_2020240913_ItemofarrayelectedCoverageInsured68ae5ff5e3e6c[]|null
             */
            public function getElectedCoverageInsured()
                : ?array
            {
                

                return $this->electedCoverageInsured;
            }

            

            /**
             * Extract the value, perform validations and set the property electedCoverageInsured
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processElectedCoverageInsured(array $modelData): void
            {
                
                    
                        if (!array_key_exists('electedCoverageInsured', $modelData) && $this->electedCoverageInsured === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('electedCoverageInsured', $modelData) ? $modelData['electedCoverageInsured'] : $this->electedCoverageInsured;

                

                $this->electedCoverageInsured = $this->validateElectedCoverageInsured($value, $modelData);
            }

            /**
             * Execute all validators for the property electedCoverageInsured
             */
            protected function validateElectedCoverageInsured($value, array $modelData)
            {
                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'electedCoverageInsured',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 0) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'electedCoverageInsured',
  1 => 0,
)));
}

                
                    $this->validateElectedCoverageInsured_ArrayItem_68ae5ff5e4354($value, $modelData);
                

                return $value;
            }
        
    
        
            /**
             * Get the value of electedCoverageRider.
             *
             * 
             *
             * @return LDExBEM_2020240913_ItemofarrayelectedCoverageRider68ae5ff5e4436[]|null
             */
            public function getElectedCoverageRider()
                : ?array
            {
                

                return $this->electedCoverageRider;
            }

            

            /**
             * Extract the value, perform validations and set the property electedCoverageRider
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processElectedCoverageRider(array $modelData): void
            {
                
                    
                        if (!array_key_exists('electedCoverageRider', $modelData) && $this->electedCoverageRider === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('electedCoverageRider', $modelData) ? $modelData['electedCoverageRider'] : $this->electedCoverageRider;

                

                $this->electedCoverageRider = $this->validateElectedCoverageRider($value, $modelData);
            }

            /**
             * Execute all validators for the property electedCoverageRider
             */
            protected function validateElectedCoverageRider($value, array $modelData)
            {
                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'electedCoverageRider',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 0) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'electedCoverageRider',
  1 => 0,
)));
}

                
                    $this->validateElectedCoverageRider_ArrayItem_68ae5ff5e49b6($value, $modelData);
                

                return $value;
            }
        
    

    private function validateElectedCoverageInsured_ArrayItem_68ae5ff5e4354(&$value, $modelData): void {
                    $invalidItems_7c02009770405f169673c4bab90f6fbb = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_7c02009770405f169673c4bab90f6fbb, $modelData) {
    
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
  0 => 'item of array electedCoverageInsured',
  1 => 'object',
)));
}

            
                

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_ItemofarrayelectedCoverageInsured68ae5ff5e3e6c)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'item of array electedCoverageInsured',
  1 => 'LDExBEM_2020240913_ItemofarrayelectedCoverageInsured68ae5ff5e3e6c',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_7c02009770405f169673c4bab90f6fbb[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_7c02009770405f169673c4bab90f6fbb[$index])
                ? $invalidItems_7c02009770405f169673c4bab90f6fbb[$index][] = $e
                : $invalidItems_7c02009770405f169673c4bab90f6fbb[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_7c02009770405f169673c4bab90f6fbb);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'electedCoverageInsured',
  1 => $invalidItems_7c02009770405f169673c4bab90f6fbb,
)));
                    }
                }

private function validateElectedCoverageRider_ArrayItem_68ae5ff5e49b6(&$value, $modelData): void {
                    $invalidItems_06e628836b4b901b517880ef8a62084d = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_06e628836b4b901b517880ef8a62084d, $modelData) {
    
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
  0 => 'item of array electedCoverageRider',
  1 => 'object',
)));
}

            
                

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_ItemofarrayelectedCoverageRider68ae5ff5e4436)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'item of array electedCoverageRider',
  1 => 'LDExBEM_2020240913_ItemofarrayelectedCoverageRider68ae5ff5e4436',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_06e628836b4b901b517880ef8a62084d[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_06e628836b4b901b517880ef8a62084d[$index])
                ? $invalidItems_06e628836b4b901b517880ef8a62084d[$index][] = $e
                : $invalidItems_06e628836b4b901b517880ef8a62084d[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_06e628836b4b901b517880ef8a62084d);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'electedCoverageRider',
  1 => $invalidItems_06e628836b4b901b517880ef8a62084d,
)));
                    }
                }


}

// @codeCoverageIgnoreEnd
