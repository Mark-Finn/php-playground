<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_Itemofarrayevent68ae5ff5e0280

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_Itemofarrayevent68ae5ff5e0280 implements JSONModelInterface
{
    

    
        /** @var string */
        protected $eventId;
    
        /** @var string */
        protected $eventTypeCode;
    
        /** @var string */
        protected $eventTypeReasonCode;
    
        /** @var string */
        protected $eventDate;
    
        /** @var string|null */
        protected $transactionDate;
    
        /** @var string[]|null */
        protected $enrollmentInformationId;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_Itemofarrayevent68ae5ff5e0280 constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processEventId($rawModelDataInput);
            
        
            
                $this->processEventTypeCode($rawModelDataInput);
            
        
            
                $this->processEventTypeReasonCode($rawModelDataInput);
            
        
            
                $this->processEventDate($rawModelDataInput);
            
        
            
                $this->processTransactionDate($rawModelDataInput);
            
        
            
                $this->processEnrollmentInformationId($rawModelDataInput);
            
        

        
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
             * Get the value of eventID.
             *
             * 
             *
             * @return string
             */
            public function getEventId()
                : string
            {
                

                return $this->eventId;
            }

            

            /**
             * Extract the value, perform validations and set the property eventId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEventId(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('eventID', $modelData) ? $modelData['eventID'] : $this->eventId;

                

                $this->eventId = $this->validateEventId($value, $modelData);
            }

            /**
             * Execute all validators for the property eventId
             */
            protected function validateEventId($value, array $modelData)
            {
                
                    

if (!array_key_exists('eventID', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'eventID',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'eventID',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of eventTypeCode.
             *
             * 
             *
             * @return string
             */
            public function getEventTypeCode()
                : string
            {
                

                return $this->eventTypeCode;
            }

            

            /**
             * Extract the value, perform validations and set the property eventTypeCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEventTypeCode(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('eventTypeCode', $modelData) ? $modelData['eventTypeCode'] : $this->eventTypeCode;

                

                $this->eventTypeCode = $this->validateEventTypeCode($value, $modelData);
            }

            /**
             * Execute all validators for the property eventTypeCode
             */
            protected function validateEventTypeCode($value, array $modelData)
            {
                
                    

if (!array_key_exists('eventTypeCode', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'eventTypeCode',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'eventTypeCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'Coverage',
   'Demographic',
   'Employment',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'eventTypeCode',
  1 => 
  array (
    0 => 'Coverage',
    1 => 'Demographic',
    2 => 'Employment',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of eventTypeReasonCode.
             *
             * 
             *
             * @return string
             */
            public function getEventTypeReasonCode()
                : string
            {
                

                return $this->eventTypeReasonCode;
            }

            

            /**
             * Extract the value, perform validations and set the property eventTypeReasonCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEventTypeReasonCode(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('eventTypeReasonCode', $modelData) ? $modelData['eventTypeReasonCode'] : $this->eventTypeReasonCode;

                

                $this->eventTypeReasonCode = $this->validateEventTypeReasonCode($value, $modelData);
            }

            /**
             * Execute all validators for the property eventTypeReasonCode
             */
            protected function validateEventTypeReasonCode($value, array $modelData)
            {
                
                    

if (!array_key_exists('eventTypeReasonCode', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'eventTypeReasonCode',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'eventTypeReasonCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'AdministrativeCorrection',
   'Cancellation',
   'ChildNoLongerEligible',
   'ClientTermination',
   'COBRAActivation',
   'COBRAEndCoverage',
   'InitialEnrollment',
   'LateEntrant',
   'LossOfSpousesBenefitEligibility',
   'New',
   'NewHireEnrollment',
   'NewRetireeEnrollment',
   'NonPaymentOfContributions',
   'OpenEnrollment',
   'QualifyingLifeEventEnrollment',
   'Reenrollment',
   'Reinstatement',
   'RetirementEndCoverage',
   'Rollover',
   'CoverageChange',
   'VoluntaryCancel',
   'BirthAdoption',
   'DependentDeath',
   'DependentRegainsEligibility',
   'Death',
   'DemographicChange',
   'DivorceLegalSeparation',
   'Marriage',
   'TobaccoChange',
   'ZipLocationChange',
   'BenefitClassChange',
   'CommencePaidFMLALeave',
   'CommencePaidNonFMLALeave',
   'LossOfBenefitStatus',
   'Rehire',
   'Retirement',
   'ReturnFromFMLALeave',
   'IncreaseInCoverage',
   'ReductionInCoverage',
   'Termination',
   'LongTermDisability',
   'NewHire',
   'Unknown',
   'ShortTermDisability',
   'CommenceUnpaidFMLALeave',
   'GainOfBenefitStatus',
   'ReturnFromNonFMLALeave',
   'AgeLimitAttained',
   'AgeRelatedReductionInCoverage',
   'BeneficiaryChange',
   'BenefitSelection',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'eventTypeReasonCode',
  1 => 
  array (
    0 => 'AdministrativeCorrection',
    1 => 'Cancellation',
    2 => 'ChildNoLongerEligible',
    3 => 'ClientTermination',
    4 => 'COBRAActivation',
    5 => 'COBRAEndCoverage',
    6 => 'InitialEnrollment',
    7 => 'LateEntrant',
    8 => 'LossOfSpousesBenefitEligibility',
    9 => 'New',
    10 => 'NewHireEnrollment',
    11 => 'NewRetireeEnrollment',
    12 => 'NonPaymentOfContributions',
    13 => 'OpenEnrollment',
    14 => 'QualifyingLifeEventEnrollment',
    15 => 'Reenrollment',
    16 => 'Reinstatement',
    17 => 'RetirementEndCoverage',
    18 => 'Rollover',
    19 => 'CoverageChange',
    20 => 'VoluntaryCancel',
    21 => 'BirthAdoption',
    22 => 'DependentDeath',
    23 => 'DependentRegainsEligibility',
    24 => 'Death',
    25 => 'DemographicChange',
    26 => 'DivorceLegalSeparation',
    27 => 'Marriage',
    28 => 'TobaccoChange',
    29 => 'ZipLocationChange',
    30 => 'BenefitClassChange',
    31 => 'CommencePaidFMLALeave',
    32 => 'CommencePaidNonFMLALeave',
    33 => 'LossOfBenefitStatus',
    34 => 'Rehire',
    35 => 'Retirement',
    36 => 'ReturnFromFMLALeave',
    37 => 'IncreaseInCoverage',
    38 => 'ReductionInCoverage',
    39 => 'Termination',
    40 => 'LongTermDisability',
    41 => 'NewHire',
    42 => 'Unknown',
    43 => 'ShortTermDisability',
    44 => 'CommenceUnpaidFMLALeave',
    45 => 'GainOfBenefitStatus',
    46 => 'ReturnFromNonFMLALeave',
    47 => 'AgeLimitAttained',
    48 => 'AgeRelatedReductionInCoverage',
    49 => 'BeneficiaryChange',
    50 => 'BenefitSelection',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of eventDate.
             *
             * 
             *
             * @return string
             */
            public function getEventDate()
                : string
            {
                

                return $this->eventDate;
            }

            

            /**
             * Extract the value, perform validations and set the property eventDate
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEventDate(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('eventDate', $modelData) ? $modelData['eventDate'] : $this->eventDate;

                

                $this->eventDate = $this->validateEventDate($value, $modelData);
            }

            /**
             * Execute all validators for the property eventDate
             */
            protected function validateEventDate($value, array $modelData)
            {
                
                    

if (!array_key_exists('eventDate', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'eventDate',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'eventDate',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of transactionDate.
             *
             * 
             *
             * @return string|null
             */
            public function getTransactionDate()
                : ?string
            {
                

                return $this->transactionDate;
            }

            

            /**
             * Extract the value, perform validations and set the property transactionDate
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processTransactionDate(array $modelData): void
            {
                
                    
                        if (!array_key_exists('transactionDate', $modelData) && $this->transactionDate === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('transactionDate', $modelData) ? $modelData['transactionDate'] : $this->transactionDate;

                

                $this->transactionDate = $this->validateTransactionDate($value, $modelData);
            }

            /**
             * Execute all validators for the property transactionDate
             */
            protected function validateTransactionDate($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'transactionDate',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of enrollmentInformationID.
             *
             * 
             *
             * @return string[]|null
             */
            public function getEnrollmentInformationId()
                : ?array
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
                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'enrollmentInformationID',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 0) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'enrollmentInformationID',
  1 => 0,
)));
}

                
                    $this->validateEnrollmentInformationId_ArrayItem_68ae5ff5e062d($value, $modelData);
                

                return $value;
            }
        
    

    private function validateEnrollmentInformationId_ArrayItem_68ae5ff5e062d(&$value, $modelData): void {
                    $invalidItems_ccab114de5b05848dd70bb3cc495e1a2 = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_ccab114de5b05848dd70bb3cc495e1a2, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            

            
                

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'item of array enrollmentInformationID',
  1 => 'string',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_ccab114de5b05848dd70bb3cc495e1a2[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_ccab114de5b05848dd70bb3cc495e1a2[$index])
                ? $invalidItems_ccab114de5b05848dd70bb3cc495e1a2[$index][] = $e
                : $invalidItems_ccab114de5b05848dd70bb3cc495e1a2[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_ccab114de5b05848dd70bb3cc495e1a2);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'enrollmentInformationID',
  1 => $invalidItems_ccab114de5b05848dd70bb3cc495e1a2,
)));
                    }
                }


}

// @codeCoverageIgnoreEnd
