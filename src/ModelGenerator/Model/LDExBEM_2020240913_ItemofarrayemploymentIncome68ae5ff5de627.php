<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_ItemofarrayemploymentIncome68ae5ff5de627

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_ItemofarrayemploymentIncome68ae5ff5de627 implements JSONModelInterface
{
    

    
        /** @var string|null */
        protected $incomeTypeCode;
    
        /** @var float|null */
        protected $incomeAmount;
    
        /** @var string|null */
        protected $incomeModeCode;
    
        /** @var string|null */
        protected $incomeEffectiveDate;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_ItemofarrayemploymentIncome68ae5ff5de627 constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processIncomeTypeCode($rawModelDataInput);
            
        
            
                $this->processIncomeAmount($rawModelDataInput);
            
        
            
                $this->processIncomeModeCode($rawModelDataInput);
            
        
            
                $this->processIncomeEffectiveDate($rawModelDataInput);
            
        

        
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
             * Get the value of incomeTypeCode.
             *
             * 
             *
             * @return string|null
             */
            public function getIncomeTypeCode()
                : ?string
            {
                

                return $this->incomeTypeCode;
            }

            

            /**
             * Extract the value, perform validations and set the property incomeTypeCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processIncomeTypeCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('incomeTypeCode', $modelData) && $this->incomeTypeCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('incomeTypeCode', $modelData) ? $modelData['incomeTypeCode'] : $this->incomeTypeCode;

                

                $this->incomeTypeCode = $this->validateIncomeTypeCode($value, $modelData);
            }

            /**
             * Execute all validators for the property incomeTypeCode
             */
            protected function validateIncomeTypeCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'incomeTypeCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'AdditionalCompensation',
   'BenefitSalary',
   'Bonus',
   'Commission',
   'DifferentialPay',
   'FrozenPay',
   'Salary',
   'TotalCompensation',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'incomeTypeCode',
  1 => 
  array (
    0 => 'AdditionalCompensation',
    1 => 'BenefitSalary',
    2 => 'Bonus',
    3 => 'Commission',
    4 => 'DifferentialPay',
    5 => 'FrozenPay',
    6 => 'Salary',
    7 => 'TotalCompensation',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of incomeAmount.
             *
             * 
             *
             * @return float|null
             */
            public function getIncomeAmount()
                : ?float
            {
                

                return $this->incomeAmount;
            }

            

            /**
             * Extract the value, perform validations and set the property incomeAmount
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processIncomeAmount(array $modelData): void
            {
                
                    
                        if (!array_key_exists('incomeAmount', $modelData) && $this->incomeAmount === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('incomeAmount', $modelData) ? $modelData['incomeAmount'] : $this->incomeAmount;

                $value = is_int($value) ? (float) $value : $value;

                $this->incomeAmount = $this->validateIncomeAmount($value, $modelData);
            }

            /**
             * Execute all validators for the property incomeAmount
             */
            protected function validateIncomeAmount($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'incomeAmount',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of incomeModeCode.
             *
             * 
             *
             * @return string|null
             */
            public function getIncomeModeCode()
                : ?string
            {
                

                return $this->incomeModeCode;
            }

            

            /**
             * Extract the value, perform validations and set the property incomeModeCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processIncomeModeCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('incomeModeCode', $modelData) && $this->incomeModeCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('incomeModeCode', $modelData) ? $modelData['incomeModeCode'] : $this->incomeModeCode;

                

                $this->incomeModeCode = $this->validateIncomeModeCode($value, $modelData);
            }

            /**
             * Execute all validators for the property incomeModeCode
             */
            protected function validateIncomeModeCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'incomeModeCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'Hourly',
   'Annual',
   'Monthly12PerYear',
   'BiWeekly26PerYear',
   'SemiMonthly24PerYear',
   'SemiMonthly21PerYear',
   'Weekly52PerYear',
   'Weekly48PerYear',
   'Quarterly',
   'SemiAnnual',
   '9thly',
   '10thly',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'incomeModeCode',
  1 => 
  array (
    0 => 'Hourly',
    1 => 'Annual',
    2 => 'Monthly12PerYear',
    3 => 'BiWeekly26PerYear',
    4 => 'SemiMonthly24PerYear',
    5 => 'SemiMonthly21PerYear',
    6 => 'Weekly52PerYear',
    7 => 'Weekly48PerYear',
    8 => 'Quarterly',
    9 => 'SemiAnnual',
    10 => '9thly',
    11 => '10thly',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of incomeEffectiveDate.
             *
             * 
             *
             * @return string|null
             */
            public function getIncomeEffectiveDate()
                : ?string
            {
                

                return $this->incomeEffectiveDate;
            }

            

            /**
             * Extract the value, perform validations and set the property incomeEffectiveDate
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processIncomeEffectiveDate(array $modelData): void
            {
                
                    
                        if (!array_key_exists('incomeEffectiveDate', $modelData) && $this->incomeEffectiveDate === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('incomeEffectiveDate', $modelData) ? $modelData['incomeEffectiveDate'] : $this->incomeEffectiveDate;

                

                $this->incomeEffectiveDate = $this->validateIncomeEffectiveDate($value, $modelData);
            }

            /**
             * Execute all validators for the property incomeEffectiveDate
             */
            protected function validateIncomeEffectiveDate($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'incomeEffectiveDate',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    

    
}

// @codeCoverageIgnoreEnd
