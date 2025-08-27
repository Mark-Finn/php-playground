<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_CoverageContribution68ae5ff5e6105

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_CoverageContribution68ae5ff5e6105 implements JSONModelInterface
{
    

    
        /** @var string|null */
        protected $contributionLimitTypeCode;
    
        /** @var float|null */
        protected $planYearEmployeeContributionAmount;
    
        /** @var float|null */
        protected $planYearEmployerContributionAmount;
    
        /** @var float|null */
        protected $toDateEmployeeContributionAmount;
    
        /** @var float|null */
        protected $toDateEmployerContributionAmount;
    
        /** @var int|null */
        protected $contributionsRemainingQuantity;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_CoverageContribution68ae5ff5e6105 constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processContributionLimitTypeCode($rawModelDataInput);
            
        
            
                $this->processPlanYearEmployeeContributionAmount($rawModelDataInput);
            
        
            
                $this->processPlanYearEmployerContributionAmount($rawModelDataInput);
            
        
            
                $this->processToDateEmployeeContributionAmount($rawModelDataInput);
            
        
            
                $this->processToDateEmployerContributionAmount($rawModelDataInput);
            
        
            
                $this->processContributionsRemainingQuantity($rawModelDataInput);
            
        

        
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
             * Get the value of contributionLimitTypeCode.
             *
             * 
             *
             * @return string|null
             */
            public function getContributionLimitTypeCode()
                : ?string
            {
                

                return $this->contributionLimitTypeCode;
            }

            

            /**
             * Extract the value, perform validations and set the property contributionLimitTypeCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processContributionLimitTypeCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('contributionLimitTypeCode', $modelData) && $this->contributionLimitTypeCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('contributionLimitTypeCode', $modelData) ? $modelData['contributionLimitTypeCode'] : $this->contributionLimitTypeCode;

                

                $this->contributionLimitTypeCode = $this->validateContributionLimitTypeCode($value, $modelData);
            }

            /**
             * Execute all validators for the property contributionLimitTypeCode
             */
            protected function validateContributionLimitTypeCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'contributionLimitTypeCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'Single',
   'Family',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'contributionLimitTypeCode',
  1 => 
  array (
    0 => 'Single',
    1 => 'Family',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of planYearEmployeeContributionAmount.
             *
             * 
             *
             * @return float|null
             */
            public function getPlanYearEmployeeContributionAmount()
                : ?float
            {
                

                return $this->planYearEmployeeContributionAmount;
            }

            

            /**
             * Extract the value, perform validations and set the property planYearEmployeeContributionAmount
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processPlanYearEmployeeContributionAmount(array $modelData): void
            {
                
                    
                        if (!array_key_exists('planYearEmployeeContributionAmount', $modelData) && $this->planYearEmployeeContributionAmount === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('planYearEmployeeContributionAmount', $modelData) ? $modelData['planYearEmployeeContributionAmount'] : $this->planYearEmployeeContributionAmount;

                $value = is_int($value) ? (float) $value : $value;

                $this->planYearEmployeeContributionAmount = $this->validatePlanYearEmployeeContributionAmount($value, $modelData);
            }

            /**
             * Execute all validators for the property planYearEmployeeContributionAmount
             */
            protected function validatePlanYearEmployeeContributionAmount($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'planYearEmployeeContributionAmount',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of planYearEmployerContributionAmount.
             *
             * 
             *
             * @return float|null
             */
            public function getPlanYearEmployerContributionAmount()
                : ?float
            {
                

                return $this->planYearEmployerContributionAmount;
            }

            

            /**
             * Extract the value, perform validations and set the property planYearEmployerContributionAmount
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processPlanYearEmployerContributionAmount(array $modelData): void
            {
                
                    
                        if (!array_key_exists('planYearEmployerContributionAmount', $modelData) && $this->planYearEmployerContributionAmount === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('planYearEmployerContributionAmount', $modelData) ? $modelData['planYearEmployerContributionAmount'] : $this->planYearEmployerContributionAmount;

                $value = is_int($value) ? (float) $value : $value;

                $this->planYearEmployerContributionAmount = $this->validatePlanYearEmployerContributionAmount($value, $modelData);
            }

            /**
             * Execute all validators for the property planYearEmployerContributionAmount
             */
            protected function validatePlanYearEmployerContributionAmount($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'planYearEmployerContributionAmount',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of toDateEmployeeContributionAmount.
             *
             * 
             *
             * @return float|null
             */
            public function getToDateEmployeeContributionAmount()
                : ?float
            {
                

                return $this->toDateEmployeeContributionAmount;
            }

            

            /**
             * Extract the value, perform validations and set the property toDateEmployeeContributionAmount
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processToDateEmployeeContributionAmount(array $modelData): void
            {
                
                    
                        if (!array_key_exists('toDateEmployeeContributionAmount', $modelData) && $this->toDateEmployeeContributionAmount === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('toDateEmployeeContributionAmount', $modelData) ? $modelData['toDateEmployeeContributionAmount'] : $this->toDateEmployeeContributionAmount;

                $value = is_int($value) ? (float) $value : $value;

                $this->toDateEmployeeContributionAmount = $this->validateToDateEmployeeContributionAmount($value, $modelData);
            }

            /**
             * Execute all validators for the property toDateEmployeeContributionAmount
             */
            protected function validateToDateEmployeeContributionAmount($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'toDateEmployeeContributionAmount',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of toDateEmployerContributionAmount.
             *
             * 
             *
             * @return float|null
             */
            public function getToDateEmployerContributionAmount()
                : ?float
            {
                

                return $this->toDateEmployerContributionAmount;
            }

            

            /**
             * Extract the value, perform validations and set the property toDateEmployerContributionAmount
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processToDateEmployerContributionAmount(array $modelData): void
            {
                
                    
                        if (!array_key_exists('toDateEmployerContributionAmount', $modelData) && $this->toDateEmployerContributionAmount === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('toDateEmployerContributionAmount', $modelData) ? $modelData['toDateEmployerContributionAmount'] : $this->toDateEmployerContributionAmount;

                $value = is_int($value) ? (float) $value : $value;

                $this->toDateEmployerContributionAmount = $this->validateToDateEmployerContributionAmount($value, $modelData);
            }

            /**
             * Execute all validators for the property toDateEmployerContributionAmount
             */
            protected function validateToDateEmployerContributionAmount($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'toDateEmployerContributionAmount',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of contributionsRemainingQuantity.
             *
             * 
             *
             * @return int|null
             */
            public function getContributionsRemainingQuantity()
                : ?int
            {
                

                return $this->contributionsRemainingQuantity;
            }

            

            /**
             * Extract the value, perform validations and set the property contributionsRemainingQuantity
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processContributionsRemainingQuantity(array $modelData): void
            {
                
                    
                        if (!array_key_exists('contributionsRemainingQuantity', $modelData) && $this->contributionsRemainingQuantity === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('contributionsRemainingQuantity', $modelData) ? $modelData['contributionsRemainingQuantity'] : $this->contributionsRemainingQuantity;

                

                $this->contributionsRemainingQuantity = $this->validateContributionsRemainingQuantity($value, $modelData);
            }

            /**
             * Execute all validators for the property contributionsRemainingQuantity
             */
            protected function validateContributionsRemainingQuantity($value, array $modelData)
            {
                
                    

if (!is_int($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'contributionsRemainingQuantity',
  1 => 'int',
)));
}

                

                return $value;
            }
        
    

    
}

// @codeCoverageIgnoreEnd
