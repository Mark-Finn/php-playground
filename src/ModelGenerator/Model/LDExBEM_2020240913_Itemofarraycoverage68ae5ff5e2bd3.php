<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_Itemofarraycoverage68ae5ff5e2bd3

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_Itemofarraycoverage68ae5ff5e2bd3 implements JSONModelInterface
{
    

    
        /** @var string */
        protected $coverageId;
    
        /** @var string|null */
        protected $groupPolicyNumber;
    
        /** @var string|null */
        protected $individualPolicyNumber;
    
        /** @var string|null */
        protected $productTypeCode;
    
        /** @var string|null */
        protected $benefitPlanIdentifier;
    
        /** @var string|null */
        protected $benefitClassIdentifier;
    
        /** @var string|null */
        protected $benefitSubClassIdentifier;
    
        /** @var string|null */
        protected $billGroupIdentifier;
    
        /** @var string|null */
        protected $billSubGroupIdentifier;
    
        /** @var string|null */
        protected $claimGroupIdentifier;
    
        /** @var string|null */
        protected $claimSubGroupIdentifier;
    
        /** @var string|null */
        protected $originalCoverageEffectiveDate;
    
        /** @var string */
        protected $coverageEffectiveDate;
    
        /** @var string|null */
        protected $coverageTerminationDate;
    
        /** @var string|null */
        protected $coverageTierCode;
    
        /** @var string|null */
        protected $benefitCalculationMethodCode;
    
        /** @var float|null */
        protected $benefitAmount;
    
        /** @var float|null */
        protected $benefitFactor;
    
        /** @var string|null */
        protected $employeeContributionCode;
    
        /** @var float|null */
        protected $employeePremiumContributionAmount;
    
        /** @var float|null */
        protected $employerPremiumContributionAmount;
    
        /** @var float|null */
        protected $totalPlanPremiumAmount;
    
        /** @var float|null */
        protected $benefitEarningsAmount;
    
        /** @var string|null */
        protected $benefitEarningsEffectiveDate;
    
        /** @var int|null */
        protected $benefitModeQuantity;
    
        /** @var string|null */
        protected $paymentMethodCode;
    
        /** @var int|null */
        protected $premiumModeQuantity;
    
        /** @var string|null */
        protected $preTaxCode;
    
        /** @var int|null */
        protected $issueAgeQuantity;
    
        /** @var bool|null */
        protected $tobaccoUseIndicator;
    
        /** @var bool|null */
        protected $takeOverCoverageIndicator;
    
        /** @var string|null */
        protected $enrollerProducerPartyId;
    
        /** @var string|null */
        protected $beneficiaryGroupId;
    
        /** @var string */
        protected $carrierId;
    
        /** @var LDExBEM_2020240913_ElectedCoverage68ae5ff5e3a36|null */
        protected $electedCoverage;
    
        /** @var LDExBEM_2020240913_ItemofarrayelectedCoverageInsured68ae5ff5e3e6c[] */
        protected $coverageInsured;
    
        /** @var string[]|null */
        protected $coverageEventId;
    
        /** @var LDExBEM_2020240913_ItemofarraycoverageQuestionAnswer68ae5ff5e4c89[]|null */
        protected $coverageQuestionAnswer;
    
        /** @var LDExBEM_2020240913_ItemofarraycoverageDeduction68ae5ff5e5052[]|null */
        protected $coverageDeduction;
    
        /** @var LDExBEM_2020240913_ItemofarrayelectedCoverageRider68ae5ff5e4436[]|null */
        protected $coverageRider;
    
        /** @var LDExBEM_2020240913_ItemofarraycoverageCommissionSplit68ae5ff5e5548[]|null */
        protected $coverageCommissionSplit;
    
        /** @var string|null */
        protected $signatureDate;
    
        /** @var string|null */
        protected $coverageTransactionDate;
    
        /** @var bool|null */
        protected $cobraIndicator;
    
        /** @var string|null */
        protected $enrollmentInformationId;
    
        /** @var LDExBEM_2020240913_CoverageChange68ae5ff5e589d|null */
        protected $coverageChange;
    
        /** @var LDExBEM_2020240913_CoverageContribution68ae5ff5e6105|null */
        protected $coverageContribution;
    
        /** @var string|null */
        protected $cobraEffectiveDate;
    
        /** @var string|null */
        protected $cobraPaidThroughDate;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_Itemofarraycoverage68ae5ff5e2bd3 constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processCoverageId($rawModelDataInput);
            
        
            
                $this->processGroupPolicyNumber($rawModelDataInput);
            
        
            
                $this->processIndividualPolicyNumber($rawModelDataInput);
            
        
            
                $this->processProductTypeCode($rawModelDataInput);
            
        
            
                $this->processBenefitPlanIdentifier($rawModelDataInput);
            
        
            
                $this->processBenefitClassIdentifier($rawModelDataInput);
            
        
            
                $this->processBenefitSubClassIdentifier($rawModelDataInput);
            
        
            
                $this->processBillGroupIdentifier($rawModelDataInput);
            
        
            
                $this->processBillSubGroupIdentifier($rawModelDataInput);
            
        
            
                $this->processClaimGroupIdentifier($rawModelDataInput);
            
        
            
                $this->processClaimSubGroupIdentifier($rawModelDataInput);
            
        
            
                $this->processOriginalCoverageEffectiveDate($rawModelDataInput);
            
        
            
                $this->processCoverageEffectiveDate($rawModelDataInput);
            
        
            
                $this->processCoverageTerminationDate($rawModelDataInput);
            
        
            
                $this->processCoverageTierCode($rawModelDataInput);
            
        
            
                $this->processBenefitCalculationMethodCode($rawModelDataInput);
            
        
            
                $this->processBenefitAmount($rawModelDataInput);
            
        
            
                $this->processBenefitFactor($rawModelDataInput);
            
        
            
                $this->processEmployeeContributionCode($rawModelDataInput);
            
        
            
                $this->processEmployeePremiumContributionAmount($rawModelDataInput);
            
        
            
                $this->processEmployerPremiumContributionAmount($rawModelDataInput);
            
        
            
                $this->processTotalPlanPremiumAmount($rawModelDataInput);
            
        
            
                $this->processBenefitEarningsAmount($rawModelDataInput);
            
        
            
                $this->processBenefitEarningsEffectiveDate($rawModelDataInput);
            
        
            
                $this->processBenefitModeQuantity($rawModelDataInput);
            
        
            
                $this->processPaymentMethodCode($rawModelDataInput);
            
        
            
                $this->processPremiumModeQuantity($rawModelDataInput);
            
        
            
                $this->processPreTaxCode($rawModelDataInput);
            
        
            
                $this->processIssueAgeQuantity($rawModelDataInput);
            
        
            
                $this->processTobaccoUseIndicator($rawModelDataInput);
            
        
            
                $this->processTakeOverCoverageIndicator($rawModelDataInput);
            
        
            
                $this->processEnrollerProducerPartyId($rawModelDataInput);
            
        
            
                $this->processBeneficiaryGroupId($rawModelDataInput);
            
        
            
                $this->processCarrierId($rawModelDataInput);
            
        
            
                $this->processElectedCoverage($rawModelDataInput);
            
        
            
                $this->processCoverageInsured($rawModelDataInput);
            
        
            
                $this->processCoverageEventId($rawModelDataInput);
            
        
            
                $this->processCoverageQuestionAnswer($rawModelDataInput);
            
        
            
                $this->processCoverageDeduction($rawModelDataInput);
            
        
            
                $this->processCoverageRider($rawModelDataInput);
            
        
            
                $this->processCoverageCommissionSplit($rawModelDataInput);
            
        
            
                $this->processSignatureDate($rawModelDataInput);
            
        
            
                $this->processCoverageTransactionDate($rawModelDataInput);
            
        
            
                $this->processCobraIndicator($rawModelDataInput);
            
        
            
                $this->processEnrollmentInformationId($rawModelDataInput);
            
        
            
                $this->processCoverageChange($rawModelDataInput);
            
        
            
                $this->processCoverageContribution($rawModelDataInput);
            
        
            
                $this->processCobraEffectiveDate($rawModelDataInput);
            
        
            
                $this->processCobraPaidThroughDate($rawModelDataInput);
            
        

        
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
             * Get the value of coverageID.
             *
             * 
             *
             * @return string
             */
            public function getCoverageId()
                : string
            {
                

                return $this->coverageId;
            }

            

            /**
             * Extract the value, perform validations and set the property coverageId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCoverageId(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('coverageID', $modelData) ? $modelData['coverageID'] : $this->coverageId;

                

                $this->coverageId = $this->validateCoverageId($value, $modelData);
            }

            /**
             * Execute all validators for the property coverageId
             */
            protected function validateCoverageId($value, array $modelData)
            {
                
                    

if (!array_key_exists('coverageID', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'coverageID',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'coverageID',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of groupPolicyNumber.
             *
             * 
             *
             * @return string|null
             */
            public function getGroupPolicyNumber()
                : ?string
            {
                

                return $this->groupPolicyNumber;
            }

            

            /**
             * Extract the value, perform validations and set the property groupPolicyNumber
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processGroupPolicyNumber(array $modelData): void
            {
                
                    
                        if (!array_key_exists('groupPolicyNumber', $modelData) && $this->groupPolicyNumber === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('groupPolicyNumber', $modelData) ? $modelData['groupPolicyNumber'] : $this->groupPolicyNumber;

                

                $this->groupPolicyNumber = $this->validateGroupPolicyNumber($value, $modelData);
            }

            /**
             * Execute all validators for the property groupPolicyNumber
             */
            protected function validateGroupPolicyNumber($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'groupPolicyNumber',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of individualPolicyNumber.
             *
             * 
             *
             * @return string|null
             */
            public function getIndividualPolicyNumber()
                : ?string
            {
                

                return $this->individualPolicyNumber;
            }

            

            /**
             * Extract the value, perform validations and set the property individualPolicyNumber
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processIndividualPolicyNumber(array $modelData): void
            {
                
                    
                        if (!array_key_exists('individualPolicyNumber', $modelData) && $this->individualPolicyNumber === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('individualPolicyNumber', $modelData) ? $modelData['individualPolicyNumber'] : $this->individualPolicyNumber;

                

                $this->individualPolicyNumber = $this->validateIndividualPolicyNumber($value, $modelData);
            }

            /**
             * Execute all validators for the property individualPolicyNumber
             */
            protected function validateIndividualPolicyNumber($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'individualPolicyNumber',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of productTypeCode.
             *
             * 
             *
             * @return string|null
             */
            public function getProductTypeCode()
                : ?string
            {
                

                return $this->productTypeCode;
            }

            

            /**
             * Extract the value, perform validations and set the property productTypeCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processProductTypeCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('productTypeCode', $modelData) && $this->productTypeCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('productTypeCode', $modelData) ? $modelData['productTypeCode'] : $this->productTypeCode;

                

                $this->productTypeCode = $this->validateProductTypeCode($value, $modelData);
            }

            /**
             * Execute all validators for the property productTypeCode
             */
            protected function validateProductTypeCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'productTypeCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'Accident',
   'AD&D',
   'Cancer',
   'CriticalIllness',
   'Dental',
   'Hospital',
   'Life',
   'LifestyleBenefits',
   'LTD',
   'Medical',
   'PFL',
   'Pharmacy',
   'STD',
   'SavingsSpendingAccounts',
   'StateDI',
   'Vision',
   'Wellness',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'productTypeCode',
  1 => 
  array (
    0 => 'Accident',
    1 => 'AD&D',
    2 => 'Cancer',
    3 => 'CriticalIllness',
    4 => 'Dental',
    5 => 'Hospital',
    6 => 'Life',
    7 => 'LifestyleBenefits',
    8 => 'LTD',
    9 => 'Medical',
    10 => 'PFL',
    11 => 'Pharmacy',
    12 => 'STD',
    13 => 'SavingsSpendingAccounts',
    14 => 'StateDI',
    15 => 'Vision',
    16 => 'Wellness',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of benefitPlanIdentifier.
             *
             * 
             *
             * @return string|null
             */
            public function getBenefitPlanIdentifier()
                : ?string
            {
                

                return $this->benefitPlanIdentifier;
            }

            

            /**
             * Extract the value, perform validations and set the property benefitPlanIdentifier
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processBenefitPlanIdentifier(array $modelData): void
            {
                
                    
                        if (!array_key_exists('benefitPlanIdentifier', $modelData) && $this->benefitPlanIdentifier === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('benefitPlanIdentifier', $modelData) ? $modelData['benefitPlanIdentifier'] : $this->benefitPlanIdentifier;

                

                $this->benefitPlanIdentifier = $this->validateBenefitPlanIdentifier($value, $modelData);
            }

            /**
             * Execute all validators for the property benefitPlanIdentifier
             */
            protected function validateBenefitPlanIdentifier($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'benefitPlanIdentifier',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of benefitClassIdentifier.
             *
             * 
             *
             * @return string|null
             */
            public function getBenefitClassIdentifier()
                : ?string
            {
                

                return $this->benefitClassIdentifier;
            }

            

            /**
             * Extract the value, perform validations and set the property benefitClassIdentifier
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processBenefitClassIdentifier(array $modelData): void
            {
                
                    
                        if (!array_key_exists('benefitClassIdentifier', $modelData) && $this->benefitClassIdentifier === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('benefitClassIdentifier', $modelData) ? $modelData['benefitClassIdentifier'] : $this->benefitClassIdentifier;

                

                $this->benefitClassIdentifier = $this->validateBenefitClassIdentifier($value, $modelData);
            }

            /**
             * Execute all validators for the property benefitClassIdentifier
             */
            protected function validateBenefitClassIdentifier($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'benefitClassIdentifier',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of benefitSubClassIdentifier.
             *
             * 
             *
             * @return string|null
             */
            public function getBenefitSubClassIdentifier()
                : ?string
            {
                

                return $this->benefitSubClassIdentifier;
            }

            

            /**
             * Extract the value, perform validations and set the property benefitSubClassIdentifier
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processBenefitSubClassIdentifier(array $modelData): void
            {
                
                    
                        if (!array_key_exists('benefitSubClassIdentifier', $modelData) && $this->benefitSubClassIdentifier === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('benefitSubClassIdentifier', $modelData) ? $modelData['benefitSubClassIdentifier'] : $this->benefitSubClassIdentifier;

                

                $this->benefitSubClassIdentifier = $this->validateBenefitSubClassIdentifier($value, $modelData);
            }

            /**
             * Execute all validators for the property benefitSubClassIdentifier
             */
            protected function validateBenefitSubClassIdentifier($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'benefitSubClassIdentifier',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of billGroupIdentifier.
             *
             * 
             *
             * @return string|null
             */
            public function getBillGroupIdentifier()
                : ?string
            {
                

                return $this->billGroupIdentifier;
            }

            

            /**
             * Extract the value, perform validations and set the property billGroupIdentifier
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processBillGroupIdentifier(array $modelData): void
            {
                
                    
                        if (!array_key_exists('billGroupIdentifier', $modelData) && $this->billGroupIdentifier === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('billGroupIdentifier', $modelData) ? $modelData['billGroupIdentifier'] : $this->billGroupIdentifier;

                

                $this->billGroupIdentifier = $this->validateBillGroupIdentifier($value, $modelData);
            }

            /**
             * Execute all validators for the property billGroupIdentifier
             */
            protected function validateBillGroupIdentifier($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'billGroupIdentifier',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of billSubGroupIdentifier.
             *
             * 
             *
             * @return string|null
             */
            public function getBillSubGroupIdentifier()
                : ?string
            {
                

                return $this->billSubGroupIdentifier;
            }

            

            /**
             * Extract the value, perform validations and set the property billSubGroupIdentifier
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processBillSubGroupIdentifier(array $modelData): void
            {
                
                    
                        if (!array_key_exists('billSubGroupIdentifier', $modelData) && $this->billSubGroupIdentifier === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('billSubGroupIdentifier', $modelData) ? $modelData['billSubGroupIdentifier'] : $this->billSubGroupIdentifier;

                

                $this->billSubGroupIdentifier = $this->validateBillSubGroupIdentifier($value, $modelData);
            }

            /**
             * Execute all validators for the property billSubGroupIdentifier
             */
            protected function validateBillSubGroupIdentifier($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'billSubGroupIdentifier',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of claimGroupIdentifier.
             *
             * 
             *
             * @return string|null
             */
            public function getClaimGroupIdentifier()
                : ?string
            {
                

                return $this->claimGroupIdentifier;
            }

            

            /**
             * Extract the value, perform validations and set the property claimGroupIdentifier
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processClaimGroupIdentifier(array $modelData): void
            {
                
                    
                        if (!array_key_exists('claimGroupIdentifier', $modelData) && $this->claimGroupIdentifier === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('claimGroupIdentifier', $modelData) ? $modelData['claimGroupIdentifier'] : $this->claimGroupIdentifier;

                

                $this->claimGroupIdentifier = $this->validateClaimGroupIdentifier($value, $modelData);
            }

            /**
             * Execute all validators for the property claimGroupIdentifier
             */
            protected function validateClaimGroupIdentifier($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'claimGroupIdentifier',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of claimSubGroupIdentifier.
             *
             * 
             *
             * @return string|null
             */
            public function getClaimSubGroupIdentifier()
                : ?string
            {
                

                return $this->claimSubGroupIdentifier;
            }

            

            /**
             * Extract the value, perform validations and set the property claimSubGroupIdentifier
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processClaimSubGroupIdentifier(array $modelData): void
            {
                
                    
                        if (!array_key_exists('claimSubGroupIdentifier', $modelData) && $this->claimSubGroupIdentifier === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('claimSubGroupIdentifier', $modelData) ? $modelData['claimSubGroupIdentifier'] : $this->claimSubGroupIdentifier;

                

                $this->claimSubGroupIdentifier = $this->validateClaimSubGroupIdentifier($value, $modelData);
            }

            /**
             * Execute all validators for the property claimSubGroupIdentifier
             */
            protected function validateClaimSubGroupIdentifier($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'claimSubGroupIdentifier',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of originalCoverageEffectiveDate.
             *
             * 
             *
             * @return string|null
             */
            public function getOriginalCoverageEffectiveDate()
                : ?string
            {
                

                return $this->originalCoverageEffectiveDate;
            }

            

            /**
             * Extract the value, perform validations and set the property originalCoverageEffectiveDate
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processOriginalCoverageEffectiveDate(array $modelData): void
            {
                
                    
                        if (!array_key_exists('originalCoverageEffectiveDate', $modelData) && $this->originalCoverageEffectiveDate === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('originalCoverageEffectiveDate', $modelData) ? $modelData['originalCoverageEffectiveDate'] : $this->originalCoverageEffectiveDate;

                

                $this->originalCoverageEffectiveDate = $this->validateOriginalCoverageEffectiveDate($value, $modelData);
            }

            /**
             * Execute all validators for the property originalCoverageEffectiveDate
             */
            protected function validateOriginalCoverageEffectiveDate($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'originalCoverageEffectiveDate',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of coverageEffectiveDate.
             *
             * 
             *
             * @return string
             */
            public function getCoverageEffectiveDate()
                : string
            {
                

                return $this->coverageEffectiveDate;
            }

            

            /**
             * Extract the value, perform validations and set the property coverageEffectiveDate
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCoverageEffectiveDate(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('coverageEffectiveDate', $modelData) ? $modelData['coverageEffectiveDate'] : $this->coverageEffectiveDate;

                

                $this->coverageEffectiveDate = $this->validateCoverageEffectiveDate($value, $modelData);
            }

            /**
             * Execute all validators for the property coverageEffectiveDate
             */
            protected function validateCoverageEffectiveDate($value, array $modelData)
            {
                
                    

if (!array_key_exists('coverageEffectiveDate', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'coverageEffectiveDate',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'coverageEffectiveDate',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of coverageTerminationDate.
             *
             * 
             *
             * @return string|null
             */
            public function getCoverageTerminationDate()
                : ?string
            {
                

                return $this->coverageTerminationDate;
            }

            

            /**
             * Extract the value, perform validations and set the property coverageTerminationDate
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCoverageTerminationDate(array $modelData): void
            {
                
                    
                        if (!array_key_exists('coverageTerminationDate', $modelData) && $this->coverageTerminationDate === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('coverageTerminationDate', $modelData) ? $modelData['coverageTerminationDate'] : $this->coverageTerminationDate;

                

                $this->coverageTerminationDate = $this->validateCoverageTerminationDate($value, $modelData);
            }

            /**
             * Execute all validators for the property coverageTerminationDate
             */
            protected function validateCoverageTerminationDate($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'coverageTerminationDate',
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
             * Get the value of benefitCalculationMethodCode.
             *
             * 
             *
             * @return string|null
             */
            public function getBenefitCalculationMethodCode()
                : ?string
            {
                

                return $this->benefitCalculationMethodCode;
            }

            

            /**
             * Extract the value, perform validations and set the property benefitCalculationMethodCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processBenefitCalculationMethodCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('benefitCalculationMethodCode', $modelData) && $this->benefitCalculationMethodCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('benefitCalculationMethodCode', $modelData) ? $modelData['benefitCalculationMethodCode'] : $this->benefitCalculationMethodCode;

                

                $this->benefitCalculationMethodCode = $this->validateBenefitCalculationMethodCode($value, $modelData);
            }

            /**
             * Execute all validators for the property benefitCalculationMethodCode
             */
            protected function validateBenefitCalculationMethodCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'benefitCalculationMethodCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'FlatAmount',
   'MultipleOfSalary',
   'Percentage',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'benefitCalculationMethodCode',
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
             * Get the value of benefitFactor.
             *
             * 
             *
             * @return float|null
             */
            public function getBenefitFactor()
                : ?float
            {
                

                return $this->benefitFactor;
            }

            

            /**
             * Extract the value, perform validations and set the property benefitFactor
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processBenefitFactor(array $modelData): void
            {
                
                    
                        if (!array_key_exists('benefitFactor', $modelData) && $this->benefitFactor === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('benefitFactor', $modelData) ? $modelData['benefitFactor'] : $this->benefitFactor;

                $value = is_int($value) ? (float) $value : $value;

                $this->benefitFactor = $this->validateBenefitFactor($value, $modelData);
            }

            /**
             * Execute all validators for the property benefitFactor
             */
            protected function validateBenefitFactor($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'benefitFactor',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of employeeContributionCode.
             *
             * 
             *
             * @return string|null
             */
            public function getEmployeeContributionCode()
                : ?string
            {
                

                return $this->employeeContributionCode;
            }

            

            /**
             * Extract the value, perform validations and set the property employeeContributionCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmployeeContributionCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('employeeContributionCode', $modelData) && $this->employeeContributionCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('employeeContributionCode', $modelData) ? $modelData['employeeContributionCode'] : $this->employeeContributionCode;

                

                $this->employeeContributionCode = $this->validateEmployeeContributionCode($value, $modelData);
            }

            /**
             * Execute all validators for the property employeeContributionCode
             */
            protected function validateEmployeeContributionCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employeeContributionCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'EmployeePaid',
   'EmployeePartial',
   'EmployerPaid',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'employeeContributionCode',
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
             * Get the value of totalPlanPremiumAmount.
             *
             * 
             *
             * @return float|null
             */
            public function getTotalPlanPremiumAmount()
                : ?float
            {
                

                return $this->totalPlanPremiumAmount;
            }

            

            /**
             * Extract the value, perform validations and set the property totalPlanPremiumAmount
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processTotalPlanPremiumAmount(array $modelData): void
            {
                
                    
                        if (!array_key_exists('totalPlanPremiumAmount', $modelData) && $this->totalPlanPremiumAmount === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('totalPlanPremiumAmount', $modelData) ? $modelData['totalPlanPremiumAmount'] : $this->totalPlanPremiumAmount;

                $value = is_int($value) ? (float) $value : $value;

                $this->totalPlanPremiumAmount = $this->validateTotalPlanPremiumAmount($value, $modelData);
            }

            /**
             * Execute all validators for the property totalPlanPremiumAmount
             */
            protected function validateTotalPlanPremiumAmount($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'totalPlanPremiumAmount',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of benefitEarningsAmount.
             *
             * 
             *
             * @return float|null
             */
            public function getBenefitEarningsAmount()
                : ?float
            {
                

                return $this->benefitEarningsAmount;
            }

            

            /**
             * Extract the value, perform validations and set the property benefitEarningsAmount
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processBenefitEarningsAmount(array $modelData): void
            {
                
                    
                        if (!array_key_exists('benefitEarningsAmount', $modelData) && $this->benefitEarningsAmount === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('benefitEarningsAmount', $modelData) ? $modelData['benefitEarningsAmount'] : $this->benefitEarningsAmount;

                $value = is_int($value) ? (float) $value : $value;

                $this->benefitEarningsAmount = $this->validateBenefitEarningsAmount($value, $modelData);
            }

            /**
             * Execute all validators for the property benefitEarningsAmount
             */
            protected function validateBenefitEarningsAmount($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'benefitEarningsAmount',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of benefitEarningsEffectiveDate.
             *
             * 
             *
             * @return string|null
             */
            public function getBenefitEarningsEffectiveDate()
                : ?string
            {
                

                return $this->benefitEarningsEffectiveDate;
            }

            

            /**
             * Extract the value, perform validations and set the property benefitEarningsEffectiveDate
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processBenefitEarningsEffectiveDate(array $modelData): void
            {
                
                    
                        if (!array_key_exists('benefitEarningsEffectiveDate', $modelData) && $this->benefitEarningsEffectiveDate === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('benefitEarningsEffectiveDate', $modelData) ? $modelData['benefitEarningsEffectiveDate'] : $this->benefitEarningsEffectiveDate;

                

                $this->benefitEarningsEffectiveDate = $this->validateBenefitEarningsEffectiveDate($value, $modelData);
            }

            /**
             * Execute all validators for the property benefitEarningsEffectiveDate
             */
            protected function validateBenefitEarningsEffectiveDate($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'benefitEarningsEffectiveDate',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of benefitModeQuantity.
             *
             * 
             *
             * @return int|null
             */
            public function getBenefitModeQuantity()
                : ?int
            {
                

                return $this->benefitModeQuantity;
            }

            

            /**
             * Extract the value, perform validations and set the property benefitModeQuantity
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processBenefitModeQuantity(array $modelData): void
            {
                
                    
                        if (!array_key_exists('benefitModeQuantity', $modelData) && $this->benefitModeQuantity === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('benefitModeQuantity', $modelData) ? $modelData['benefitModeQuantity'] : $this->benefitModeQuantity;

                

                $this->benefitModeQuantity = $this->validateBenefitModeQuantity($value, $modelData);
            }

            /**
             * Execute all validators for the property benefitModeQuantity
             */
            protected function validateBenefitModeQuantity($value, array $modelData)
            {
                
                    

if (!is_int($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'benefitModeQuantity',
  1 => 'int',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of paymentMethodCode.
             *
             * 
             *
             * @return string|null
             */
            public function getPaymentMethodCode()
                : ?string
            {
                

                return $this->paymentMethodCode;
            }

            

            /**
             * Extract the value, perform validations and set the property paymentMethodCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processPaymentMethodCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('paymentMethodCode', $modelData) && $this->paymentMethodCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('paymentMethodCode', $modelData) ? $modelData['paymentMethodCode'] : $this->paymentMethodCode;

                

                $this->paymentMethodCode = $this->validatePaymentMethodCode($value, $modelData);
            }

            /**
             * Execute all validators for the property paymentMethodCode
             */
            protected function validatePaymentMethodCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'paymentMethodCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'DirectBill',
   'PayrollDeduction',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'paymentMethodCode',
  1 => 
  array (
    0 => 'DirectBill',
    1 => 'PayrollDeduction',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of premiumModeQuantity.
             *
             * 
             *
             * @return int|null
             */
            public function getPremiumModeQuantity()
                : ?int
            {
                

                return $this->premiumModeQuantity;
            }

            

            /**
             * Extract the value, perform validations and set the property premiumModeQuantity
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processPremiumModeQuantity(array $modelData): void
            {
                
                    
                        if (!array_key_exists('premiumModeQuantity', $modelData) && $this->premiumModeQuantity === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('premiumModeQuantity', $modelData) ? $modelData['premiumModeQuantity'] : $this->premiumModeQuantity;

                

                $this->premiumModeQuantity = $this->validatePremiumModeQuantity($value, $modelData);
            }

            /**
             * Execute all validators for the property premiumModeQuantity
             */
            protected function validatePremiumModeQuantity($value, array $modelData)
            {
                
                    

if (!is_int($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'premiumModeQuantity',
  1 => 'int',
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
             * Get the value of issueAgeQuantity.
             *
             * 
             *
             * @return int|null
             */
            public function getIssueAgeQuantity()
                : ?int
            {
                

                return $this->issueAgeQuantity;
            }

            

            /**
             * Extract the value, perform validations and set the property issueAgeQuantity
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processIssueAgeQuantity(array $modelData): void
            {
                
                    
                        if (!array_key_exists('issueAgeQuantity', $modelData) && $this->issueAgeQuantity === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('issueAgeQuantity', $modelData) ? $modelData['issueAgeQuantity'] : $this->issueAgeQuantity;

                

                $this->issueAgeQuantity = $this->validateIssueAgeQuantity($value, $modelData);
            }

            /**
             * Execute all validators for the property issueAgeQuantity
             */
            protected function validateIssueAgeQuantity($value, array $modelData)
            {
                
                    

if (!is_int($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'issueAgeQuantity',
  1 => 'int',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of tobaccoUseIndicator.
             *
             * 
             *
             * @return bool|null
             */
            public function getTobaccoUseIndicator()
                : ?bool
            {
                

                return $this->tobaccoUseIndicator;
            }

            

            /**
             * Extract the value, perform validations and set the property tobaccoUseIndicator
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processTobaccoUseIndicator(array $modelData): void
            {
                
                    
                        if (!array_key_exists('tobaccoUseIndicator', $modelData) && $this->tobaccoUseIndicator === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('tobaccoUseIndicator', $modelData) ? $modelData['tobaccoUseIndicator'] : $this->tobaccoUseIndicator;

                

                $this->tobaccoUseIndicator = $this->validateTobaccoUseIndicator($value, $modelData);
            }

            /**
             * Execute all validators for the property tobaccoUseIndicator
             */
            protected function validateTobaccoUseIndicator($value, array $modelData)
            {
                
                    

if (!is_bool($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'tobaccoUseIndicator',
  1 => 'bool',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of takeOverCoverageIndicator.
             *
             * 
             *
             * @return bool|null
             */
            public function getTakeOverCoverageIndicator()
                : ?bool
            {
                

                return $this->takeOverCoverageIndicator;
            }

            

            /**
             * Extract the value, perform validations and set the property takeOverCoverageIndicator
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processTakeOverCoverageIndicator(array $modelData): void
            {
                
                    
                        if (!array_key_exists('takeOverCoverageIndicator', $modelData) && $this->takeOverCoverageIndicator === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('takeOverCoverageIndicator', $modelData) ? $modelData['takeOverCoverageIndicator'] : $this->takeOverCoverageIndicator;

                

                $this->takeOverCoverageIndicator = $this->validateTakeOverCoverageIndicator($value, $modelData);
            }

            /**
             * Execute all validators for the property takeOverCoverageIndicator
             */
            protected function validateTakeOverCoverageIndicator($value, array $modelData)
            {
                
                    

if (!is_bool($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'takeOverCoverageIndicator',
  1 => 'bool',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of enrollerProducerPartyID.
             *
             * 
             *
             * @return string|null
             */
            public function getEnrollerProducerPartyId()
                : ?string
            {
                

                return $this->enrollerProducerPartyId;
            }

            

            /**
             * Extract the value, perform validations and set the property enrollerProducerPartyId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEnrollerProducerPartyId(array $modelData): void
            {
                
                    
                        if (!array_key_exists('enrollerProducerPartyID', $modelData) && $this->enrollerProducerPartyId === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('enrollerProducerPartyID', $modelData) ? $modelData['enrollerProducerPartyID'] : $this->enrollerProducerPartyId;

                

                $this->enrollerProducerPartyId = $this->validateEnrollerProducerPartyId($value, $modelData);
            }

            /**
             * Execute all validators for the property enrollerProducerPartyId
             */
            protected function validateEnrollerProducerPartyId($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'enrollerProducerPartyID',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of beneficiaryGroupID.
             *
             * 
             *
             * @return string|null
             */
            public function getBeneficiaryGroupId()
                : ?string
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
                
                    
                        if (!array_key_exists('beneficiaryGroupID', $modelData) && $this->beneficiaryGroupId === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('beneficiaryGroupID', $modelData) ? $modelData['beneficiaryGroupID'] : $this->beneficiaryGroupId;

                

                $this->beneficiaryGroupId = $this->validateBeneficiaryGroupId($value, $modelData);
            }

            /**
             * Execute all validators for the property beneficiaryGroupId
             */
            protected function validateBeneficiaryGroupId($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'beneficiaryGroupID',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of carrierID.
             *
             * 
             *
             * @return string
             */
            public function getCarrierId()
                : string
            {
                

                return $this->carrierId;
            }

            

            /**
             * Extract the value, perform validations and set the property carrierId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCarrierId(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('carrierID', $modelData) ? $modelData['carrierID'] : $this->carrierId;

                

                $this->carrierId = $this->validateCarrierId($value, $modelData);
            }

            /**
             * Execute all validators for the property carrierId
             */
            protected function validateCarrierId($value, array $modelData)
            {
                
                    

if (!array_key_exists('carrierID', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'carrierID',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'carrierID',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of electedCoverage.
             *
             * 
             *
             * @return LDExBEM_2020240913_ElectedCoverage68ae5ff5e3a36|null
             */
            public function getElectedCoverage()
                : ?LDExBEM_2020240913_ElectedCoverage68ae5ff5e3a36
            {
                

                return $this->electedCoverage;
            }

            

            /**
             * Extract the value, perform validations and set the property electedCoverage
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processElectedCoverage(array $modelData): void
            {
                
                    
                        if (!array_key_exists('electedCoverage', $modelData) && $this->electedCoverage === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('electedCoverage', $modelData) ? $modelData['electedCoverage'] : $this->electedCoverage;

                $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_ElectedCoverage68ae5ff5e3a36($value) : $value;
    } catch (\Exception $instantiationException) {
        
            $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\NestedObjectException($value ?? null, ...array (
  0 => 'electedCoverage',
  1 => $instantiationException,
)));
        

        
            return $instantiationException;
        
    }
})($value)
;

                $this->electedCoverage = $this->validateElectedCoverage($value, $modelData);
            }

            /**
             * Execute all validators for the property electedCoverage
             */
            protected function validateElectedCoverage($value, array $modelData)
            {
                
                    

if (!is_object($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'electedCoverage',
  1 => 'object',
)));
}

                
                    

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_ElectedCoverage68ae5ff5e3a36)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'electedCoverage',
  1 => 'LDExBEM_2020240913_ElectedCoverage68ae5ff5e3a36',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of coverageInsured.
             *
             * 
             *
             * @return LDExBEM_2020240913_ItemofarrayelectedCoverageInsured68ae5ff5e3e6c[]
             */
            public function getCoverageInsured()
                : array
            {
                

                return $this->coverageInsured;
            }

            

            /**
             * Extract the value, perform validations and set the property coverageInsured
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCoverageInsured(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('coverageInsured', $modelData) ? $modelData['coverageInsured'] : $this->coverageInsured;

                

                $this->coverageInsured = $this->validateCoverageInsured($value, $modelData);
            }

            /**
             * Execute all validators for the property coverageInsured
             */
            protected function validateCoverageInsured($value, array $modelData)
            {
                
                    

if (!array_key_exists('coverageInsured', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'coverageInsured',
)));
}

                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'coverageInsured',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 1) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'coverageInsured',
  1 => 1,
)));
}

                
                    $this->validateCoverageInsured_ArrayItem_68ae5ff5e4adf($value, $modelData);
                

                return $value;
            }
        
    
        
            /**
             * Get the value of coverageEventID.
             *
             * 
             *
             * @return string[]|null
             */
            public function getCoverageEventId()
                : ?array
            {
                

                return $this->coverageEventId;
            }

            

            /**
             * Extract the value, perform validations and set the property coverageEventId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCoverageEventId(array $modelData): void
            {
                
                    
                        if (!array_key_exists('coverageEventID', $modelData) && $this->coverageEventId === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('coverageEventID', $modelData) ? $modelData['coverageEventID'] : $this->coverageEventId;

                

                $this->coverageEventId = $this->validateCoverageEventId($value, $modelData);
            }

            /**
             * Execute all validators for the property coverageEventId
             */
            protected function validateCoverageEventId($value, array $modelData)
            {
                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'coverageEventID',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 0) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'coverageEventID',
  1 => 0,
)));
}

                
                    $this->validateCoverageEventId_ArrayItem_68ae5ff5e4ba7($value, $modelData);
                

                return $value;
            }
        
    
        
            /**
             * Get the value of coverageQuestionAnswer.
             *
             * 
             *
             * @return LDExBEM_2020240913_ItemofarraycoverageQuestionAnswer68ae5ff5e4c89[]|null
             */
            public function getCoverageQuestionAnswer()
                : ?array
            {
                

                return $this->coverageQuestionAnswer;
            }

            

            /**
             * Extract the value, perform validations and set the property coverageQuestionAnswer
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCoverageQuestionAnswer(array $modelData): void
            {
                
                    
                        if (!array_key_exists('coverageQuestionAnswer', $modelData) && $this->coverageQuestionAnswer === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('coverageQuestionAnswer', $modelData) ? $modelData['coverageQuestionAnswer'] : $this->coverageQuestionAnswer;

                

                $this->coverageQuestionAnswer = $this->validateCoverageQuestionAnswer($value, $modelData);
            }

            /**
             * Execute all validators for the property coverageQuestionAnswer
             */
            protected function validateCoverageQuestionAnswer($value, array $modelData)
            {
                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'coverageQuestionAnswer',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 0) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'coverageQuestionAnswer',
  1 => 0,
)));
}

                
                    $this->validateCoverageQuestionAnswer_ArrayItem_68ae5ff5e4f79($value, $modelData);
                

                return $value;
            }
        
    
        
            /**
             * Get the value of coverageDeduction.
             *
             * 
             *
             * @return LDExBEM_2020240913_ItemofarraycoverageDeduction68ae5ff5e5052[]|null
             */
            public function getCoverageDeduction()
                : ?array
            {
                

                return $this->coverageDeduction;
            }

            

            /**
             * Extract the value, perform validations and set the property coverageDeduction
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCoverageDeduction(array $modelData): void
            {
                
                    
                        if (!array_key_exists('coverageDeduction', $modelData) && $this->coverageDeduction === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('coverageDeduction', $modelData) ? $modelData['coverageDeduction'] : $this->coverageDeduction;

                

                $this->coverageDeduction = $this->validateCoverageDeduction($value, $modelData);
            }

            /**
             * Execute all validators for the property coverageDeduction
             */
            protected function validateCoverageDeduction($value, array $modelData)
            {
                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'coverageDeduction',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 0) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'coverageDeduction',
  1 => 0,
)));
}

                
                    $this->validateCoverageDeduction_ArrayItem_68ae5ff5e53a5($value, $modelData);
                

                return $value;
            }
        
    
        
            /**
             * Get the value of coverageRider.
             *
             * 
             *
             * @return LDExBEM_2020240913_ItemofarrayelectedCoverageRider68ae5ff5e4436[]|null
             */
            public function getCoverageRider()
                : ?array
            {
                

                return $this->coverageRider;
            }

            

            /**
             * Extract the value, perform validations and set the property coverageRider
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCoverageRider(array $modelData): void
            {
                
                    
                        if (!array_key_exists('coverageRider', $modelData) && $this->coverageRider === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('coverageRider', $modelData) ? $modelData['coverageRider'] : $this->coverageRider;

                

                $this->coverageRider = $this->validateCoverageRider($value, $modelData);
            }

            /**
             * Execute all validators for the property coverageRider
             */
            protected function validateCoverageRider($value, array $modelData)
            {
                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'coverageRider',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 0) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'coverageRider',
  1 => 0,
)));
}

                
                    $this->validateCoverageRider_ArrayItem_68ae5ff5e5462($value, $modelData);
                

                return $value;
            }
        
    
        
            /**
             * Get the value of coverageCommissionSplit.
             *
             * 
             *
             * @return LDExBEM_2020240913_ItemofarraycoverageCommissionSplit68ae5ff5e5548[]|null
             */
            public function getCoverageCommissionSplit()
                : ?array
            {
                

                return $this->coverageCommissionSplit;
            }

            

            /**
             * Extract the value, perform validations and set the property coverageCommissionSplit
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCoverageCommissionSplit(array $modelData): void
            {
                
                    
                        if (!array_key_exists('coverageCommissionSplit', $modelData) && $this->coverageCommissionSplit === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('coverageCommissionSplit', $modelData) ? $modelData['coverageCommissionSplit'] : $this->coverageCommissionSplit;

                

                $this->coverageCommissionSplit = $this->validateCoverageCommissionSplit($value, $modelData);
            }

            /**
             * Execute all validators for the property coverageCommissionSplit
             */
            protected function validateCoverageCommissionSplit($value, array $modelData)
            {
                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'coverageCommissionSplit',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 0) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'coverageCommissionSplit',
  1 => 0,
)));
}

                
                    $this->validateCoverageCommissionSplit_ArrayItem_68ae5ff5e56fd($value, $modelData);
                

                return $value;
            }
        
    
        
            /**
             * Get the value of signatureDate.
             *
             * 
             *
             * @return string|null
             */
            public function getSignatureDate()
                : ?string
            {
                

                return $this->signatureDate;
            }

            

            /**
             * Extract the value, perform validations and set the property signatureDate
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processSignatureDate(array $modelData): void
            {
                
                    
                        if (!array_key_exists('signatureDate', $modelData) && $this->signatureDate === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('signatureDate', $modelData) ? $modelData['signatureDate'] : $this->signatureDate;

                

                $this->signatureDate = $this->validateSignatureDate($value, $modelData);
            }

            /**
             * Execute all validators for the property signatureDate
             */
            protected function validateSignatureDate($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'signatureDate',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of coverageTransactionDate.
             *
             * 
             *
             * @return string|null
             */
            public function getCoverageTransactionDate()
                : ?string
            {
                

                return $this->coverageTransactionDate;
            }

            

            /**
             * Extract the value, perform validations and set the property coverageTransactionDate
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCoverageTransactionDate(array $modelData): void
            {
                
                    
                        if (!array_key_exists('coverageTransactionDate', $modelData) && $this->coverageTransactionDate === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('coverageTransactionDate', $modelData) ? $modelData['coverageTransactionDate'] : $this->coverageTransactionDate;

                

                $this->coverageTransactionDate = $this->validateCoverageTransactionDate($value, $modelData);
            }

            /**
             * Execute all validators for the property coverageTransactionDate
             */
            protected function validateCoverageTransactionDate($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'coverageTransactionDate',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of cobraIndicator.
             *
             * 
             *
             * @return bool|null
             */
            public function getCobraIndicator()
                : ?bool
            {
                

                return $this->cobraIndicator;
            }

            

            /**
             * Extract the value, perform validations and set the property cobraIndicator
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCobraIndicator(array $modelData): void
            {
                
                    
                        if (!array_key_exists('cobraIndicator', $modelData) && $this->cobraIndicator === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('cobraIndicator', $modelData) ? $modelData['cobraIndicator'] : $this->cobraIndicator;

                

                $this->cobraIndicator = $this->validateCobraIndicator($value, $modelData);
            }

            /**
             * Execute all validators for the property cobraIndicator
             */
            protected function validateCobraIndicator($value, array $modelData)
            {
                
                    

if (!is_bool($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'cobraIndicator',
  1 => 'bool',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of enrollmentInformationID.
             *
             * 
             *
             * @return string|null
             */
            public function getEnrollmentInformationId()
                : ?string
            {
                

                return $this->enrollmentInformationId;
            }

            

            /**
             * Extract the value, perform validations and set the property enrollmentInformationId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEnrollmentInformationId(array $modelData): void
            {
                
                    
                        if (!array_key_exists('enrollmentInformationID', $modelData) && $this->enrollmentInformationId === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('enrollmentInformationID', $modelData) ? $modelData['enrollmentInformationID'] : $this->enrollmentInformationId;

                

                $this->enrollmentInformationId = $this->validateEnrollmentInformationId($value, $modelData);
            }

            /**
             * Execute all validators for the property enrollmentInformationId
             */
            protected function validateEnrollmentInformationId($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'enrollmentInformationID',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of coverageChange.
             *
             * 
             *
             * @return LDExBEM_2020240913_CoverageChange68ae5ff5e589d|null
             */
            public function getCoverageChange()
                : ?LDExBEM_2020240913_CoverageChange68ae5ff5e589d
            {
                

                return $this->coverageChange;
            }

            

            /**
             * Extract the value, perform validations and set the property coverageChange
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCoverageChange(array $modelData): void
            {
                
                    
                        if (!array_key_exists('coverageChange', $modelData) && $this->coverageChange === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('coverageChange', $modelData) ? $modelData['coverageChange'] : $this->coverageChange;

                $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_CoverageChange68ae5ff5e589d($value) : $value;
    } catch (\Exception $instantiationException) {
        
            $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\NestedObjectException($value ?? null, ...array (
  0 => 'coverageChange',
  1 => $instantiationException,
)));
        

        
            return $instantiationException;
        
    }
})($value)
;

                $this->coverageChange = $this->validateCoverageChange($value, $modelData);
            }

            /**
             * Execute all validators for the property coverageChange
             */
            protected function validateCoverageChange($value, array $modelData)
            {
                
                    

if (!is_object($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'coverageChange',
  1 => 'object',
)));
}

                
                    

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_CoverageChange68ae5ff5e589d)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'coverageChange',
  1 => 'LDExBEM_2020240913_CoverageChange68ae5ff5e589d',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of coverageContribution.
             *
             * 
             *
             * @return LDExBEM_2020240913_CoverageContribution68ae5ff5e6105|null
             */
            public function getCoverageContribution()
                : ?LDExBEM_2020240913_CoverageContribution68ae5ff5e6105
            {
                

                return $this->coverageContribution;
            }

            

            /**
             * Extract the value, perform validations and set the property coverageContribution
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCoverageContribution(array $modelData): void
            {
                
                    
                        if (!array_key_exists('coverageContribution', $modelData) && $this->coverageContribution === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('coverageContribution', $modelData) ? $modelData['coverageContribution'] : $this->coverageContribution;

                $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_CoverageContribution68ae5ff5e6105($value) : $value;
    } catch (\Exception $instantiationException) {
        
            $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\NestedObjectException($value ?? null, ...array (
  0 => 'coverageContribution',
  1 => $instantiationException,
)));
        

        
            return $instantiationException;
        
    }
})($value)
;

                $this->coverageContribution = $this->validateCoverageContribution($value, $modelData);
            }

            /**
             * Execute all validators for the property coverageContribution
             */
            protected function validateCoverageContribution($value, array $modelData)
            {
                
                    

if (!is_object($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'coverageContribution',
  1 => 'object',
)));
}

                
                    

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_CoverageContribution68ae5ff5e6105)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'coverageContribution',
  1 => 'LDExBEM_2020240913_CoverageContribution68ae5ff5e6105',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of cobraEffectiveDate.
             *
             * 
             *
             * @return string|null
             */
            public function getCobraEffectiveDate()
                : ?string
            {
                

                return $this->cobraEffectiveDate;
            }

            

            /**
             * Extract the value, perform validations and set the property cobraEffectiveDate
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCobraEffectiveDate(array $modelData): void
            {
                
                    
                        if (!array_key_exists('cobraEffectiveDate', $modelData) && $this->cobraEffectiveDate === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('cobraEffectiveDate', $modelData) ? $modelData['cobraEffectiveDate'] : $this->cobraEffectiveDate;

                

                $this->cobraEffectiveDate = $this->validateCobraEffectiveDate($value, $modelData);
            }

            /**
             * Execute all validators for the property cobraEffectiveDate
             */
            protected function validateCobraEffectiveDate($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'cobraEffectiveDate',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of cobraPaidThroughDate.
             *
             * 
             *
             * @return string|null
             */
            public function getCobraPaidThroughDate()
                : ?string
            {
                

                return $this->cobraPaidThroughDate;
            }

            

            /**
             * Extract the value, perform validations and set the property cobraPaidThroughDate
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCobraPaidThroughDate(array $modelData): void
            {
                
                    
                        if (!array_key_exists('cobraPaidThroughDate', $modelData) && $this->cobraPaidThroughDate === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('cobraPaidThroughDate', $modelData) ? $modelData['cobraPaidThroughDate'] : $this->cobraPaidThroughDate;

                

                $this->cobraPaidThroughDate = $this->validateCobraPaidThroughDate($value, $modelData);
            }

            /**
             * Execute all validators for the property cobraPaidThroughDate
             */
            protected function validateCobraPaidThroughDate($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'cobraPaidThroughDate',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    

    private function validateCoverageInsured_ArrayItem_68ae5ff5e4adf(&$value, $modelData): void {
                    $invalidItems_7ffde010ef7406c6d6dde703f441bf58 = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_7ffde010ef7406c6d6dde703f441bf58, $modelData) {
    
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
  0 => 'item of array coverageInsured',
  1 => 'object',
)));
}

            
                

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_ItemofarrayelectedCoverageInsured68ae5ff5e3e6c)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'item of array coverageInsured',
  1 => 'LDExBEM_2020240913_ItemofarrayelectedCoverageInsured68ae5ff5e3e6c',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_7ffde010ef7406c6d6dde703f441bf58[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_7ffde010ef7406c6d6dde703f441bf58[$index])
                ? $invalidItems_7ffde010ef7406c6d6dde703f441bf58[$index][] = $e
                : $invalidItems_7ffde010ef7406c6d6dde703f441bf58[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_7ffde010ef7406c6d6dde703f441bf58);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'coverageInsured',
  1 => $invalidItems_7ffde010ef7406c6d6dde703f441bf58,
)));
                    }
                }

private function validateCoverageEventId_ArrayItem_68ae5ff5e4ba7(&$value, $modelData): void {
                    $invalidItems_fe32b2f6edb823fb93a2c5f1f00e75bc = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_fe32b2f6edb823fb93a2c5f1f00e75bc, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            

            
                

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'item of array coverageEventID',
  1 => 'string',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_fe32b2f6edb823fb93a2c5f1f00e75bc[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_fe32b2f6edb823fb93a2c5f1f00e75bc[$index])
                ? $invalidItems_fe32b2f6edb823fb93a2c5f1f00e75bc[$index][] = $e
                : $invalidItems_fe32b2f6edb823fb93a2c5f1f00e75bc[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_fe32b2f6edb823fb93a2c5f1f00e75bc);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'coverageEventID',
  1 => $invalidItems_fe32b2f6edb823fb93a2c5f1f00e75bc,
)));
                    }
                }

private function validateCoverageQuestionAnswer_ArrayItem_68ae5ff5e4f79(&$value, $modelData): void {
                    $invalidItems_9b4918e91dc7b4e29a7acec5b545271d = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_9b4918e91dc7b4e29a7acec5b545271d, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_ItemofarraycoverageQuestionAnswer68ae5ff5e4c89($value) : $value;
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
  0 => 'item of array coverageQuestionAnswer',
  1 => 'object',
)));
}

            
                

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_ItemofarraycoverageQuestionAnswer68ae5ff5e4c89)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'item of array coverageQuestionAnswer',
  1 => 'LDExBEM_2020240913_ItemofarraycoverageQuestionAnswer68ae5ff5e4c89',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_9b4918e91dc7b4e29a7acec5b545271d[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_9b4918e91dc7b4e29a7acec5b545271d[$index])
                ? $invalidItems_9b4918e91dc7b4e29a7acec5b545271d[$index][] = $e
                : $invalidItems_9b4918e91dc7b4e29a7acec5b545271d[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_9b4918e91dc7b4e29a7acec5b545271d);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'coverageQuestionAnswer',
  1 => $invalidItems_9b4918e91dc7b4e29a7acec5b545271d,
)));
                    }
                }

private function validateCoverageDeduction_ArrayItem_68ae5ff5e53a5(&$value, $modelData): void {
                    $invalidItems_418dfb238b7a6b8385081896b7077b47 = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_418dfb238b7a6b8385081896b7077b47, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_ItemofarraycoverageDeduction68ae5ff5e5052($value) : $value;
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
  0 => 'item of array coverageDeduction',
  1 => 'object',
)));
}

            
                

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_ItemofarraycoverageDeduction68ae5ff5e5052)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'item of array coverageDeduction',
  1 => 'LDExBEM_2020240913_ItemofarraycoverageDeduction68ae5ff5e5052',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_418dfb238b7a6b8385081896b7077b47[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_418dfb238b7a6b8385081896b7077b47[$index])
                ? $invalidItems_418dfb238b7a6b8385081896b7077b47[$index][] = $e
                : $invalidItems_418dfb238b7a6b8385081896b7077b47[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_418dfb238b7a6b8385081896b7077b47);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'coverageDeduction',
  1 => $invalidItems_418dfb238b7a6b8385081896b7077b47,
)));
                    }
                }

private function validateCoverageRider_ArrayItem_68ae5ff5e5462(&$value, $modelData): void {
                    $invalidItems_1102e560f6073eb5b9c76424d928ebbd = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_1102e560f6073eb5b9c76424d928ebbd, $modelData) {
    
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
  0 => 'item of array coverageRider',
  1 => 'object',
)));
}

            
                

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_ItemofarrayelectedCoverageRider68ae5ff5e4436)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'item of array coverageRider',
  1 => 'LDExBEM_2020240913_ItemofarrayelectedCoverageRider68ae5ff5e4436',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_1102e560f6073eb5b9c76424d928ebbd[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_1102e560f6073eb5b9c76424d928ebbd[$index])
                ? $invalidItems_1102e560f6073eb5b9c76424d928ebbd[$index][] = $e
                : $invalidItems_1102e560f6073eb5b9c76424d928ebbd[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_1102e560f6073eb5b9c76424d928ebbd);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'coverageRider',
  1 => $invalidItems_1102e560f6073eb5b9c76424d928ebbd,
)));
                    }
                }

private function validateCoverageCommissionSplit_ArrayItem_68ae5ff5e56fd(&$value, $modelData): void {
                    $invalidItems_3a3e01188e860131c34bd1e4ee182e5b = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_3a3e01188e860131c34bd1e4ee182e5b, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_ItemofarraycoverageCommissionSplit68ae5ff5e5548($value) : $value;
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
  0 => 'item of array coverageCommissionSplit',
  1 => 'object',
)));
}

            
                

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_ItemofarraycoverageCommissionSplit68ae5ff5e5548)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'item of array coverageCommissionSplit',
  1 => 'LDExBEM_2020240913_ItemofarraycoverageCommissionSplit68ae5ff5e5548',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_3a3e01188e860131c34bd1e4ee182e5b[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_3a3e01188e860131c34bd1e4ee182e5b[$index])
                ? $invalidItems_3a3e01188e860131c34bd1e4ee182e5b[$index][] = $e
                : $invalidItems_3a3e01188e860131c34bd1e4ee182e5b[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_3a3e01188e860131c34bd1e4ee182e5b);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'coverageCommissionSplit',
  1 => $invalidItems_3a3e01188e860131c34bd1e4ee182e5b,
)));
                    }
                }


}

// @codeCoverageIgnoreEnd
