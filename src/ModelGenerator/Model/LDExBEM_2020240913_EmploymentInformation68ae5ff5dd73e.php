<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_EmploymentInformation68ae5ff5dd73e

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_EmploymentInformation68ae5ff5dd73e implements JSONModelInterface
{
    

    
        /** @var string */
        protected $originalHireDate;
    
        /** @var string|null */
        protected $mostRecentHireDate;
    
        /** @var string|null */
        protected $adjustedServiceDate;
    
        /** @var string|null */
        protected $exemptCode;
    
        /** @var string */
        protected $employmentTypeCode;
    
        /** @var string */
        protected $employmentStatusCode;
    
        /** @var string|null */
        protected $terminationDate;
    
        /** @var string|null */
        protected $terminationReasonCode;
    
        /** @var string|null */
        protected $jobTitleText;
    
        /** @var string|null */
        protected $occupationText;
    
        /** @var string|null */
        protected $workLocationText;
    
        /** @var int|null */
        protected $payrollDeductionFrequencyQuantity;
    
        /** @var int|null */
        protected $payrollFrequencyQuantity;
    
        /** @var bool|null */
        protected $unionIndicator;
    
        /** @var string|null */
        protected $unionLocalName;
    
        /** @var string|null */
        protected $unionLocalNumber;
    
        /** @var string|null */
        protected $unionMemberNumber;
    
        /** @var LDExBEM_2020240913_ItemofarrayemploymentIncome68ae5ff5de627[]|null */
        protected $employmentIncome;
    
        /** @var LDExBEM_2020240913_ItemofarrayemploymentInformationUserDefinedCategory68ae5ff5ded84[]|null */
        protected $employmentInformationUserDefinedCategory;
    
        /** @var bool|null */
        protected $rule5075Indicator;
    
        /** @var string|null */
        protected $workStateCode;
    
        /** @var bool|null */
        protected $keyEmployeeIndicator;
    
        /** @var LDExBEM_2020240913_ItemofarrayemploymentContact68ae5ff5df176[]|null */
        protected $employmentContact;
    
        /** @var LDExBEM_2020240913_EmploymentSchedule68ae5ff5df562|null */
        protected $employmentSchedule;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_EmploymentInformation68ae5ff5dd73e constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processOriginalHireDate($rawModelDataInput);
            
        
            
                $this->processMostRecentHireDate($rawModelDataInput);
            
        
            
                $this->processAdjustedServiceDate($rawModelDataInput);
            
        
            
                $this->processExemptCode($rawModelDataInput);
            
        
            
                $this->processEmploymentTypeCode($rawModelDataInput);
            
        
            
                $this->processEmploymentStatusCode($rawModelDataInput);
            
        
            
                $this->processTerminationDate($rawModelDataInput);
            
        
            
                $this->processTerminationReasonCode($rawModelDataInput);
            
        
            
                $this->processJobTitleText($rawModelDataInput);
            
        
            
                $this->processOccupationText($rawModelDataInput);
            
        
            
                $this->processWorkLocationText($rawModelDataInput);
            
        
            
                $this->processPayrollDeductionFrequencyQuantity($rawModelDataInput);
            
        
            
                $this->processPayrollFrequencyQuantity($rawModelDataInput);
            
        
            
                $this->processUnionIndicator($rawModelDataInput);
            
        
            
                $this->processUnionLocalName($rawModelDataInput);
            
        
            
                $this->processUnionLocalNumber($rawModelDataInput);
            
        
            
                $this->processUnionMemberNumber($rawModelDataInput);
            
        
            
                $this->processEmploymentIncome($rawModelDataInput);
            
        
            
                $this->processEmploymentInformationUserDefinedCategory($rawModelDataInput);
            
        
            
                $this->processRule5075Indicator($rawModelDataInput);
            
        
            
                $this->processWorkStateCode($rawModelDataInput);
            
        
            
                $this->processKeyEmployeeIndicator($rawModelDataInput);
            
        
            
                $this->processEmploymentContact($rawModelDataInput);
            
        
            
                $this->processEmploymentSchedule($rawModelDataInput);
            
        

        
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
             * Get the value of originalHireDate.
             *
             * 
             *
             * @return string
             */
            public function getOriginalHireDate()
                : string
            {
                

                return $this->originalHireDate;
            }

            

            /**
             * Extract the value, perform validations and set the property originalHireDate
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processOriginalHireDate(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('originalHireDate', $modelData) ? $modelData['originalHireDate'] : $this->originalHireDate;

                

                $this->originalHireDate = $this->validateOriginalHireDate($value, $modelData);
            }

            /**
             * Execute all validators for the property originalHireDate
             */
            protected function validateOriginalHireDate($value, array $modelData)
            {
                
                    

if (!array_key_exists('originalHireDate', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'originalHireDate',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'originalHireDate',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of mostRecentHireDate.
             *
             * 
             *
             * @return string|null
             */
            public function getMostRecentHireDate()
                : ?string
            {
                

                return $this->mostRecentHireDate;
            }

            

            /**
             * Extract the value, perform validations and set the property mostRecentHireDate
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processMostRecentHireDate(array $modelData): void
            {
                
                    
                        if (!array_key_exists('mostRecentHireDate', $modelData) && $this->mostRecentHireDate === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('mostRecentHireDate', $modelData) ? $modelData['mostRecentHireDate'] : $this->mostRecentHireDate;

                

                $this->mostRecentHireDate = $this->validateMostRecentHireDate($value, $modelData);
            }

            /**
             * Execute all validators for the property mostRecentHireDate
             */
            protected function validateMostRecentHireDate($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'mostRecentHireDate',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of adjustedServiceDate.
             *
             * 
             *
             * @return string|null
             */
            public function getAdjustedServiceDate()
                : ?string
            {
                

                return $this->adjustedServiceDate;
            }

            

            /**
             * Extract the value, perform validations and set the property adjustedServiceDate
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processAdjustedServiceDate(array $modelData): void
            {
                
                    
                        if (!array_key_exists('adjustedServiceDate', $modelData) && $this->adjustedServiceDate === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('adjustedServiceDate', $modelData) ? $modelData['adjustedServiceDate'] : $this->adjustedServiceDate;

                

                $this->adjustedServiceDate = $this->validateAdjustedServiceDate($value, $modelData);
            }

            /**
             * Execute all validators for the property adjustedServiceDate
             */
            protected function validateAdjustedServiceDate($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'adjustedServiceDate',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of exemptCode.
             *
             * 
             *
             * @return string|null
             */
            public function getExemptCode()
                : ?string
            {
                

                return $this->exemptCode;
            }

            

            /**
             * Extract the value, perform validations and set the property exemptCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processExemptCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('exemptCode', $modelData) && $this->exemptCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('exemptCode', $modelData) ? $modelData['exemptCode'] : $this->exemptCode;

                

                $this->exemptCode = $this->validateExemptCode($value, $modelData);
            }

            /**
             * Execute all validators for the property exemptCode
             */
            protected function validateExemptCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'exemptCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'Exempt',
   'Nonexempt',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'exemptCode',
  1 => 
  array (
    0 => 'Exempt',
    1 => 'Nonexempt',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of employmentTypeCode.
             *
             * 
             *
             * @return string
             */
            public function getEmploymentTypeCode()
                : string
            {
                

                return $this->employmentTypeCode;
            }

            

            /**
             * Extract the value, perform validations and set the property employmentTypeCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmploymentTypeCode(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('employmentTypeCode', $modelData) ? $modelData['employmentTypeCode'] : $this->employmentTypeCode;

                

                $this->employmentTypeCode = $this->validateEmploymentTypeCode($value, $modelData);
            }

            /**
             * Execute all validators for the property employmentTypeCode
             */
            protected function validateEmploymentTypeCode($value, array $modelData)
            {
                
                    

if (!array_key_exists('employmentTypeCode', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'employmentTypeCode',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employmentTypeCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'Contract',
   'FullTime',
   'PartTime',
   'PerDiem',
   'Seasonal',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'employmentTypeCode',
  1 => 
  array (
    0 => 'Contract',
    1 => 'FullTime',
    2 => 'PartTime',
    3 => 'PerDiem',
    4 => 'Seasonal',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of employmentStatusCode.
             *
             * 
             *
             * @return string
             */
            public function getEmploymentStatusCode()
                : string
            {
                

                return $this->employmentStatusCode;
            }

            

            /**
             * Extract the value, perform validations and set the property employmentStatusCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmploymentStatusCode(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('employmentStatusCode', $modelData) ? $modelData['employmentStatusCode'] : $this->employmentStatusCode;

                

                $this->employmentStatusCode = $this->validateEmploymentStatusCode($value, $modelData);
            }

            /**
             * Execute all validators for the property employmentStatusCode
             */
            protected function validateEmploymentStatusCode($value, array $modelData)
            {
                
                    

if (!array_key_exists('employmentStatusCode', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'employmentStatusCode',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employmentStatusCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'Active',
   'LeaveOfAbsencePaid',
   'LeaveOfAbsenceUnpaid',
   'MilitaryLeave',
   'OnDI',
   'Retiree',
   'Terminated',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'employmentStatusCode',
  1 => 
  array (
    0 => 'Active',
    1 => 'LeaveOfAbsencePaid',
    2 => 'LeaveOfAbsenceUnpaid',
    3 => 'MilitaryLeave',
    4 => 'OnDI',
    5 => 'Retiree',
    6 => 'Terminated',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of terminationDate.
             *
             * 
             *
             * @return string|null
             */
            public function getTerminationDate()
                : ?string
            {
                

                return $this->terminationDate;
            }

            

            /**
             * Extract the value, perform validations and set the property terminationDate
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processTerminationDate(array $modelData): void
            {
                
                    
                        if (!array_key_exists('terminationDate', $modelData) && $this->terminationDate === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('terminationDate', $modelData) ? $modelData['terminationDate'] : $this->terminationDate;

                

                $this->terminationDate = $this->validateTerminationDate($value, $modelData);
            }

            /**
             * Execute all validators for the property terminationDate
             */
            protected function validateTerminationDate($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'terminationDate',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of terminationReasonCode.
             *
             * 
             *
             * @return string|null
             */
            public function getTerminationReasonCode()
                : ?string
            {
                

                return $this->terminationReasonCode;
            }

            

            /**
             * Extract the value, perform validations and set the property terminationReasonCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processTerminationReasonCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('terminationReasonCode', $modelData) && $this->terminationReasonCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('terminationReasonCode', $modelData) ? $modelData['terminationReasonCode'] : $this->terminationReasonCode;

                

                $this->terminationReasonCode = $this->validateTerminationReasonCode($value, $modelData);
            }

            /**
             * Execute all validators for the property terminationReasonCode
             */
            protected function validateTerminationReasonCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'terminationReasonCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'ClientTermination-NotCOBRAEligible',
   'ContractEnded-NotCOBRAEligible',
   'Death',
   'DirectHire-NotCOBRAEligible',
   'Layoff',
   'LeaveOfAbsence',
   'LongTermDisability',
   'Medicare/Termination',
   'MilitaryLeave',
   'Retirement',
   'Seasonal-NotCOBRAEligible',
   'Termination',
   'Termination-Declined',
   'Termination-Dissatisfaction',
   'Termination-EligibleForRehire',
   'Terminated-GrossMisconduct',
   'Termination-IneligibleForRehire',
   'Termination-InvoluntarySeparation',
   'Terminated-JobAbandonment',
   'Termination-Mutual',
   'Terminated-NoCall/NoShow',
   'Termination-NotCOBRAEligible',
   'Termination-OtherEmployment',
   'Termination-Performance',
   'Termination-PositionEliminated',
   'Termination-Relocation',
   'Termination-SeveranceOption',
   'Termination-Voluntary',
   'Other',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'terminationReasonCode',
  1 => 
  array (
    0 => 'ClientTermination-NotCOBRAEligible',
    1 => 'ContractEnded-NotCOBRAEligible',
    2 => 'Death',
    3 => 'DirectHire-NotCOBRAEligible',
    4 => 'Layoff',
    5 => 'LeaveOfAbsence',
    6 => 'LongTermDisability',
    7 => 'Medicare/Termination',
    8 => 'MilitaryLeave',
    9 => 'Retirement',
    10 => 'Seasonal-NotCOBRAEligible',
    11 => 'Termination',
    12 => 'Termination-Declined',
    13 => 'Termination-Dissatisfaction',
    14 => 'Termination-EligibleForRehire',
    15 => 'Terminated-GrossMisconduct',
    16 => 'Termination-IneligibleForRehire',
    17 => 'Termination-InvoluntarySeparation',
    18 => 'Terminated-JobAbandonment',
    19 => 'Termination-Mutual',
    20 => 'Terminated-NoCall/NoShow',
    21 => 'Termination-NotCOBRAEligible',
    22 => 'Termination-OtherEmployment',
    23 => 'Termination-Performance',
    24 => 'Termination-PositionEliminated',
    25 => 'Termination-Relocation',
    26 => 'Termination-SeveranceOption',
    27 => 'Termination-Voluntary',
    28 => 'Other',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of jobTitleText.
             *
             * 
             *
             * @return string|null
             */
            public function getJobTitleText()
                : ?string
            {
                

                return $this->jobTitleText;
            }

            

            /**
             * Extract the value, perform validations and set the property jobTitleText
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processJobTitleText(array $modelData): void
            {
                
                    
                        if (!array_key_exists('jobTitleText', $modelData) && $this->jobTitleText === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('jobTitleText', $modelData) ? $modelData['jobTitleText'] : $this->jobTitleText;

                

                $this->jobTitleText = $this->validateJobTitleText($value, $modelData);
            }

            /**
             * Execute all validators for the property jobTitleText
             */
            protected function validateJobTitleText($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'jobTitleText',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of occupationText.
             *
             * 
             *
             * @return string|null
             */
            public function getOccupationText()
                : ?string
            {
                

                return $this->occupationText;
            }

            

            /**
             * Extract the value, perform validations and set the property occupationText
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processOccupationText(array $modelData): void
            {
                
                    
                        if (!array_key_exists('occupationText', $modelData) && $this->occupationText === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('occupationText', $modelData) ? $modelData['occupationText'] : $this->occupationText;

                

                $this->occupationText = $this->validateOccupationText($value, $modelData);
            }

            /**
             * Execute all validators for the property occupationText
             */
            protected function validateOccupationText($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'occupationText',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of workLocationText.
             *
             * 
             *
             * @return string|null
             */
            public function getWorkLocationText()
                : ?string
            {
                

                return $this->workLocationText;
            }

            

            /**
             * Extract the value, perform validations and set the property workLocationText
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processWorkLocationText(array $modelData): void
            {
                
                    
                        if (!array_key_exists('workLocationText', $modelData) && $this->workLocationText === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('workLocationText', $modelData) ? $modelData['workLocationText'] : $this->workLocationText;

                

                $this->workLocationText = $this->validateWorkLocationText($value, $modelData);
            }

            /**
             * Execute all validators for the property workLocationText
             */
            protected function validateWorkLocationText($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'workLocationText',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of payrollDeductionFrequencyQuantity.
             *
             * 
             *
             * @return int|null
             */
            public function getPayrollDeductionFrequencyQuantity()
                : ?int
            {
                

                return $this->payrollDeductionFrequencyQuantity;
            }

            

            /**
             * Extract the value, perform validations and set the property payrollDeductionFrequencyQuantity
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processPayrollDeductionFrequencyQuantity(array $modelData): void
            {
                
                    
                        if (!array_key_exists('payrollDeductionFrequencyQuantity', $modelData) && $this->payrollDeductionFrequencyQuantity === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('payrollDeductionFrequencyQuantity', $modelData) ? $modelData['payrollDeductionFrequencyQuantity'] : $this->payrollDeductionFrequencyQuantity;

                

                $this->payrollDeductionFrequencyQuantity = $this->validatePayrollDeductionFrequencyQuantity($value, $modelData);
            }

            /**
             * Execute all validators for the property payrollDeductionFrequencyQuantity
             */
            protected function validatePayrollDeductionFrequencyQuantity($value, array $modelData)
            {
                
                    

if (!is_int($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'payrollDeductionFrequencyQuantity',
  1 => 'int',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of payrollFrequencyQuantity.
             *
             * 
             *
             * @return int|null
             */
            public function getPayrollFrequencyQuantity()
                : ?int
            {
                

                return $this->payrollFrequencyQuantity;
            }

            

            /**
             * Extract the value, perform validations and set the property payrollFrequencyQuantity
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processPayrollFrequencyQuantity(array $modelData): void
            {
                
                    
                        if (!array_key_exists('payrollFrequencyQuantity', $modelData) && $this->payrollFrequencyQuantity === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('payrollFrequencyQuantity', $modelData) ? $modelData['payrollFrequencyQuantity'] : $this->payrollFrequencyQuantity;

                

                $this->payrollFrequencyQuantity = $this->validatePayrollFrequencyQuantity($value, $modelData);
            }

            /**
             * Execute all validators for the property payrollFrequencyQuantity
             */
            protected function validatePayrollFrequencyQuantity($value, array $modelData)
            {
                
                    

if (!is_int($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'payrollFrequencyQuantity',
  1 => 'int',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of unionIndicator.
             *
             * 
             *
             * @return bool|null
             */
            public function getUnionIndicator()
                : ?bool
            {
                

                return $this->unionIndicator;
            }

            

            /**
             * Extract the value, perform validations and set the property unionIndicator
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processUnionIndicator(array $modelData): void
            {
                
                    
                        if (!array_key_exists('unionIndicator', $modelData) && $this->unionIndicator === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('unionIndicator', $modelData) ? $modelData['unionIndicator'] : $this->unionIndicator;

                

                $this->unionIndicator = $this->validateUnionIndicator($value, $modelData);
            }

            /**
             * Execute all validators for the property unionIndicator
             */
            protected function validateUnionIndicator($value, array $modelData)
            {
                
                    

if (!is_bool($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'unionIndicator',
  1 => 'bool',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of unionLocalName.
             *
             * 
             *
             * @return string|null
             */
            public function getUnionLocalName()
                : ?string
            {
                

                return $this->unionLocalName;
            }

            

            /**
             * Extract the value, perform validations and set the property unionLocalName
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processUnionLocalName(array $modelData): void
            {
                
                    
                        if (!array_key_exists('unionLocalName', $modelData) && $this->unionLocalName === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('unionLocalName', $modelData) ? $modelData['unionLocalName'] : $this->unionLocalName;

                

                $this->unionLocalName = $this->validateUnionLocalName($value, $modelData);
            }

            /**
             * Execute all validators for the property unionLocalName
             */
            protected function validateUnionLocalName($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'unionLocalName',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of unionLocalNumber.
             *
             * 
             *
             * @return string|null
             */
            public function getUnionLocalNumber()
                : ?string
            {
                

                return $this->unionLocalNumber;
            }

            

            /**
             * Extract the value, perform validations and set the property unionLocalNumber
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processUnionLocalNumber(array $modelData): void
            {
                
                    
                        if (!array_key_exists('unionLocalNumber', $modelData) && $this->unionLocalNumber === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('unionLocalNumber', $modelData) ? $modelData['unionLocalNumber'] : $this->unionLocalNumber;

                

                $this->unionLocalNumber = $this->validateUnionLocalNumber($value, $modelData);
            }

            /**
             * Execute all validators for the property unionLocalNumber
             */
            protected function validateUnionLocalNumber($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'unionLocalNumber',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of unionMemberNumber.
             *
             * 
             *
             * @return string|null
             */
            public function getUnionMemberNumber()
                : ?string
            {
                

                return $this->unionMemberNumber;
            }

            

            /**
             * Extract the value, perform validations and set the property unionMemberNumber
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processUnionMemberNumber(array $modelData): void
            {
                
                    
                        if (!array_key_exists('unionMemberNumber', $modelData) && $this->unionMemberNumber === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('unionMemberNumber', $modelData) ? $modelData['unionMemberNumber'] : $this->unionMemberNumber;

                

                $this->unionMemberNumber = $this->validateUnionMemberNumber($value, $modelData);
            }

            /**
             * Execute all validators for the property unionMemberNumber
             */
            protected function validateUnionMemberNumber($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'unionMemberNumber',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of employmentIncome.
             *
             * 
             *
             * @return LDExBEM_2020240913_ItemofarrayemploymentIncome68ae5ff5de627[]|null
             */
            public function getEmploymentIncome()
                : ?array
            {
                

                return $this->employmentIncome;
            }

            

            /**
             * Extract the value, perform validations and set the property employmentIncome
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmploymentIncome(array $modelData): void
            {
                
                    
                        if (!array_key_exists('employmentIncome', $modelData) && $this->employmentIncome === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('employmentIncome', $modelData) ? $modelData['employmentIncome'] : $this->employmentIncome;

                

                $this->employmentIncome = $this->validateEmploymentIncome($value, $modelData);
            }

            /**
             * Execute all validators for the property employmentIncome
             */
            protected function validateEmploymentIncome($value, array $modelData)
            {
                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employmentIncome',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 0) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'employmentIncome',
  1 => 0,
)));
}

                
                    $this->validateEmploymentIncome_ArrayItem_68ae5ff5dec76($value, $modelData);
                

                return $value;
            }
        
    
        
            /**
             * Get the value of employmentInformationUserDefinedCategory.
             *
             * 
             *
             * @return LDExBEM_2020240913_ItemofarrayemploymentInformationUserDefinedCategory68ae5ff5ded84[]|null
             */
            public function getEmploymentInformationUserDefinedCategory()
                : ?array
            {
                

                return $this->employmentInformationUserDefinedCategory;
            }

            

            /**
             * Extract the value, perform validations and set the property employmentInformationUserDefinedCategory
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmploymentInformationUserDefinedCategory(array $modelData): void
            {
                
                    
                        if (!array_key_exists('employmentInformationUserDefinedCategory', $modelData) && $this->employmentInformationUserDefinedCategory === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('employmentInformationUserDefinedCategory', $modelData) ? $modelData['employmentInformationUserDefinedCategory'] : $this->employmentInformationUserDefinedCategory;

                

                $this->employmentInformationUserDefinedCategory = $this->validateEmploymentInformationUserDefinedCategory($value, $modelData);
            }

            /**
             * Execute all validators for the property employmentInformationUserDefinedCategory
             */
            protected function validateEmploymentInformationUserDefinedCategory($value, array $modelData)
            {
                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employmentInformationUserDefinedCategory',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 0) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'employmentInformationUserDefinedCategory',
  1 => 0,
)));
}

                
                    $this->validateEmploymentInformationUserDefinedCategory_ArrayItem_68ae5ff5defb8($value, $modelData);
                

                return $value;
            }
        
    
        
            /**
             * Get the value of rule5075Indicator.
             *
             * 
             *
             * @return bool|null
             */
            public function getRule5075Indicator()
                : ?bool
            {
                

                return $this->rule5075Indicator;
            }

            

            /**
             * Extract the value, perform validations and set the property rule5075Indicator
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processRule5075Indicator(array $modelData): void
            {
                
                    
                        if (!array_key_exists('rule5075Indicator', $modelData) && $this->rule5075Indicator === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('rule5075Indicator', $modelData) ? $modelData['rule5075Indicator'] : $this->rule5075Indicator;

                

                $this->rule5075Indicator = $this->validateRule5075Indicator($value, $modelData);
            }

            /**
             * Execute all validators for the property rule5075Indicator
             */
            protected function validateRule5075Indicator($value, array $modelData)
            {
                
                    

if (!is_bool($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'rule5075Indicator',
  1 => 'bool',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of workStateCode.
             *
             * 
             *
             * @return string|null
             */
            public function getWorkStateCode()
                : ?string
            {
                

                return $this->workStateCode;
            }

            

            /**
             * Extract the value, perform validations and set the property workStateCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processWorkStateCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('workStateCode', $modelData) && $this->workStateCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('workStateCode', $modelData) ? $modelData['workStateCode'] : $this->workStateCode;

                

                $this->workStateCode = $this->validateWorkStateCode($value, $modelData);
            }

            /**
             * Execute all validators for the property workStateCode
             */
            protected function validateWorkStateCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'workStateCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'AL',
   'AK',
   'AZ',
   'AR',
   'CA',
   'CO',
   'CT',
   'DE',
   'FL',
   'GA',
   'HI',
   'ID',
   'IL',
   'IN',
   'IA',
   'KS',
   'KY',
   'LA',
   'ME',
   'MD',
   'MA',
   'MI',
   'MN',
   'MS',
   'MO',
   'MT',
   'NE',
   'NV',
   'NH',
   'NJ',
   'NM',
   'NY',
   'NC',
   'ND',
   'OH',
   'OK',
   'OR',
   'PA',
   'RI',
   'SC',
   'SD',
   'TN',
   'TX',
   'UT',
   'VT',
   'VA',
   'WA',
   'WV',
   'WI',
   'WY',
   'DC',
   'AS',
   'GU',
   'MP',
   'PR',
   'UM',
   'VI',
   'AB',
   'BC',
   'MB',
   'NB',
   'NL',
   'NS',
   'ON',
   'PE',
   'QC',
   'SK',
   'NT',
   'NU',
   'YT',
   'AG',
   'BS',
   'CM',
   'CS',
   'CH',
   'CL',
   'DF',
   'DG',
   'GT',
   'GR',
   'HG',
   'JA',
   'EM',
   'NA',
   'OA',
   'PU',
   'QT',
   'QR',
   'SL',
   'SI',
   'SO',
   'TB',
   'TM',
   'TL',
   'VE',
   'YU',
   'ZA',
   'AA',
   'AE',
   'AP',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'workStateCode',
  1 => 
  array (
    0 => 'AL',
    1 => 'AK',
    2 => 'AZ',
    3 => 'AR',
    4 => 'CA',
    5 => 'CO',
    6 => 'CT',
    7 => 'DE',
    8 => 'FL',
    9 => 'GA',
    10 => 'HI',
    11 => 'ID',
    12 => 'IL',
    13 => 'IN',
    14 => 'IA',
    15 => 'KS',
    16 => 'KY',
    17 => 'LA',
    18 => 'ME',
    19 => 'MD',
    20 => 'MA',
    21 => 'MI',
    22 => 'MN',
    23 => 'MS',
    24 => 'MO',
    25 => 'MT',
    26 => 'NE',
    27 => 'NV',
    28 => 'NH',
    29 => 'NJ',
    30 => 'NM',
    31 => 'NY',
    32 => 'NC',
    33 => 'ND',
    34 => 'OH',
    35 => 'OK',
    36 => 'OR',
    37 => 'PA',
    38 => 'RI',
    39 => 'SC',
    40 => 'SD',
    41 => 'TN',
    42 => 'TX',
    43 => 'UT',
    44 => 'VT',
    45 => 'VA',
    46 => 'WA',
    47 => 'WV',
    48 => 'WI',
    49 => 'WY',
    50 => 'DC',
    51 => 'AS',
    52 => 'GU',
    53 => 'MP',
    54 => 'PR',
    55 => 'UM',
    56 => 'VI',
    57 => 'AB',
    58 => 'BC',
    59 => 'MB',
    60 => 'NB',
    61 => 'NL',
    62 => 'NS',
    63 => 'ON',
    64 => 'PE',
    65 => 'QC',
    66 => 'SK',
    67 => 'NT',
    68 => 'NU',
    69 => 'YT',
    70 => 'AG',
    71 => 'BS',
    72 => 'CM',
    73 => 'CS',
    74 => 'CH',
    75 => 'CL',
    76 => 'DF',
    77 => 'DG',
    78 => 'GT',
    79 => 'GR',
    80 => 'HG',
    81 => 'JA',
    82 => 'EM',
    83 => 'NA',
    84 => 'OA',
    85 => 'PU',
    86 => 'QT',
    87 => 'QR',
    88 => 'SL',
    89 => 'SI',
    90 => 'SO',
    91 => 'TB',
    92 => 'TM',
    93 => 'TL',
    94 => 'VE',
    95 => 'YU',
    96 => 'ZA',
    97 => 'AA',
    98 => 'AE',
    99 => 'AP',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of keyEmployeeIndicator.
             *
             * 
             *
             * @return bool|null
             */
            public function getKeyEmployeeIndicator()
                : ?bool
            {
                

                return $this->keyEmployeeIndicator;
            }

            

            /**
             * Extract the value, perform validations and set the property keyEmployeeIndicator
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processKeyEmployeeIndicator(array $modelData): void
            {
                
                    
                        if (!array_key_exists('keyEmployeeIndicator', $modelData) && $this->keyEmployeeIndicator === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('keyEmployeeIndicator', $modelData) ? $modelData['keyEmployeeIndicator'] : $this->keyEmployeeIndicator;

                

                $this->keyEmployeeIndicator = $this->validateKeyEmployeeIndicator($value, $modelData);
            }

            /**
             * Execute all validators for the property keyEmployeeIndicator
             */
            protected function validateKeyEmployeeIndicator($value, array $modelData)
            {
                
                    

if (!is_bool($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'keyEmployeeIndicator',
  1 => 'bool',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of employmentContact.
             *
             * 
             *
             * @return LDExBEM_2020240913_ItemofarrayemploymentContact68ae5ff5df176[]|null
             */
            public function getEmploymentContact()
                : ?array
            {
                

                return $this->employmentContact;
            }

            

            /**
             * Extract the value, perform validations and set the property employmentContact
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmploymentContact(array $modelData): void
            {
                
                    
                        if (!array_key_exists('employmentContact', $modelData) && $this->employmentContact === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('employmentContact', $modelData) ? $modelData['employmentContact'] : $this->employmentContact;

                

                $this->employmentContact = $this->validateEmploymentContact($value, $modelData);
            }

            /**
             * Execute all validators for the property employmentContact
             */
            protected function validateEmploymentContact($value, array $modelData)
            {
                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employmentContact',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 0) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'employmentContact',
  1 => 0,
)));
}

                
                    $this->validateEmploymentContact_ArrayItem_68ae5ff5df4e0($value, $modelData);
                

                return $value;
            }
        
    
        
            /**
             * Get the value of employmentSchedule.
             *
             * 
             *
             * @return LDExBEM_2020240913_EmploymentSchedule68ae5ff5df562|null
             */
            public function getEmploymentSchedule()
                : ?LDExBEM_2020240913_EmploymentSchedule68ae5ff5df562
            {
                

                return $this->employmentSchedule;
            }

            

            /**
             * Extract the value, perform validations and set the property employmentSchedule
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmploymentSchedule(array $modelData): void
            {
                
                    
                        if (!array_key_exists('employmentSchedule', $modelData) && $this->employmentSchedule === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('employmentSchedule', $modelData) ? $modelData['employmentSchedule'] : $this->employmentSchedule;

                $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_EmploymentSchedule68ae5ff5df562($value) : $value;
    } catch (\Exception $instantiationException) {
        
            $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\NestedObjectException($value ?? null, ...array (
  0 => 'employmentSchedule',
  1 => $instantiationException,
)));
        

        
            return $instantiationException;
        
    }
})($value)
;

                $this->employmentSchedule = $this->validateEmploymentSchedule($value, $modelData);
            }

            /**
             * Execute all validators for the property employmentSchedule
             */
            protected function validateEmploymentSchedule($value, array $modelData)
            {
                
                    

if (!is_object($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employmentSchedule',
  1 => 'object',
)));
}

                
                    

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_EmploymentSchedule68ae5ff5df562)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'employmentSchedule',
  1 => 'LDExBEM_2020240913_EmploymentSchedule68ae5ff5df562',
)));
}

                

                return $value;
            }
        
    

    private function validateEmploymentIncome_ArrayItem_68ae5ff5dec76(&$value, $modelData): void {
                    $invalidItems_f6b73048115cd34a8c2fd2faae4d0ef8 = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_f6b73048115cd34a8c2fd2faae4d0ef8, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_ItemofarrayemploymentIncome68ae5ff5de627($value) : $value;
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
  0 => 'item of array employmentIncome',
  1 => 'object',
)));
}

            
                

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_ItemofarrayemploymentIncome68ae5ff5de627)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'item of array employmentIncome',
  1 => 'LDExBEM_2020240913_ItemofarrayemploymentIncome68ae5ff5de627',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_f6b73048115cd34a8c2fd2faae4d0ef8[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_f6b73048115cd34a8c2fd2faae4d0ef8[$index])
                ? $invalidItems_f6b73048115cd34a8c2fd2faae4d0ef8[$index][] = $e
                : $invalidItems_f6b73048115cd34a8c2fd2faae4d0ef8[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_f6b73048115cd34a8c2fd2faae4d0ef8);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'employmentIncome',
  1 => $invalidItems_f6b73048115cd34a8c2fd2faae4d0ef8,
)));
                    }
                }

private function validateEmploymentInformationUserDefinedCategory_ArrayItem_68ae5ff5defb8(&$value, $modelData): void {
                    $invalidItems_ee2f247b0698cef4a728540003ee6cf1 = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_ee2f247b0698cef4a728540003ee6cf1, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_ItemofarrayemploymentInformationUserDefinedCategory68ae5ff5ded84($value) : $value;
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
  0 => 'item of array employmentInformationUserDefinedCategory',
  1 => 'object',
)));
}

            
                

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_ItemofarrayemploymentInformationUserDefinedCategory68ae5ff5ded84)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'item of array employmentInformationUserDefinedCategory',
  1 => 'LDExBEM_2020240913_ItemofarrayemploymentInformationUserDefinedCategory68ae5ff5ded84',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_ee2f247b0698cef4a728540003ee6cf1[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_ee2f247b0698cef4a728540003ee6cf1[$index])
                ? $invalidItems_ee2f247b0698cef4a728540003ee6cf1[$index][] = $e
                : $invalidItems_ee2f247b0698cef4a728540003ee6cf1[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_ee2f247b0698cef4a728540003ee6cf1);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'employmentInformationUserDefinedCategory',
  1 => $invalidItems_ee2f247b0698cef4a728540003ee6cf1,
)));
                    }
                }

private function validateEmploymentContact_ArrayItem_68ae5ff5df4e0(&$value, $modelData): void {
                    $invalidItems_edff4f724c2474ae88854790af151461 = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_edff4f724c2474ae88854790af151461, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_ItemofarrayemploymentContact68ae5ff5df176($value) : $value;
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
  0 => 'item of array employmentContact',
  1 => 'object',
)));
}

            
                

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_ItemofarrayemploymentContact68ae5ff5df176)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'item of array employmentContact',
  1 => 'LDExBEM_2020240913_ItemofarrayemploymentContact68ae5ff5df176',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_edff4f724c2474ae88854790af151461[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_edff4f724c2474ae88854790af151461[$index])
                ? $invalidItems_edff4f724c2474ae88854790af151461[$index][] = $e
                : $invalidItems_edff4f724c2474ae88854790af151461[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_edff4f724c2474ae88854790af151461);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'employmentContact',
  1 => $invalidItems_edff4f724c2474ae88854790af151461,
)));
                    }
                }


}

// @codeCoverageIgnoreEnd
