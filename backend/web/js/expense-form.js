
(function() {
    'use strict';
    
    const ExpenseFormHandler = {
        // Expense type categories
        CLIENT_TYPES: ['5', '6'], // BLS Training, Other
        INTERNAL_TYPES: ['0', '1', '2', '3', '4', '6'], // License, Malpractice, DEA, Shipping, QIC CME, Other
        
        init: function(options) {
            this.options = options || {};
            this.billableToEl = $('#expense-billable_to');
            this.typeEl = $('#expense-type');
            this.contractWrapper = $('#contract-wrapper');
            this.contractEl = $('#expense-contract_id');
            this.clientIdEl = $('#expense-client_id');
            this.providerField = $('.expense-expense_report_by_user');
            
            // Store all contract options for filtering
            this.allContracts = [];
            this.storeContractOptions();
            
            this.bindEvents();
            this.initializeTypeOptions();
        },
        
        storeContractOptions: function() {
            const self = this;
            this.contractEl.find('option').each(function() {
                const $option = $(this);
                if ($option.val()) {
                    self.allContracts.push({
                        value: $option.val(),
                        text: $option.text(),
                        clientId: $option.data('client-id'),
                        providerId: $option.data('provider-id')
                    });
                }
            });
        },
        
        initializeTypeOptions: function() {
            const currentBillableTo = this.billableToEl.val();
            if (currentBillableTo) {
                this.filterTypeOptions(currentBillableTo);
            }
            
            // Filter contracts on initial load based on selected provider
            const currentProviderId = this.providerField.val();
            if (currentProviderId) {
                this.filterContractsByProvider(currentProviderId);
            }
        },
        
        filterTypeOptions: function(billableTo) {
            const self = this;
            const currentValue = this.typeEl.val();
            const allowedTypes = billableTo === 'client' ? this.CLIENT_TYPES : this.INTERNAL_TYPES;
            
            // Hide/show options based on billable_to
            this.typeEl.find('option').each(function() {
                const $option = $(this);
                const optionValue = $option.val();
                
                if (!optionValue) {
                    // Keep the prompt option
                    $option.show();
                } else if (allowedTypes.indexOf(optionValue) !== -1) {
                    $option.show();
                } else {
                    $option.hide();
                }
            });
            
            // Reset selection if current value is not allowed
            if (currentValue && allowedTypes.indexOf(currentValue) === -1) {
                this.typeEl.val('');
            }
        },
        
        bindEvents: function() {
            const self = this;
            
            // Toggle contract visibility and filter types based on billable_to
            this.billableToEl.on('change', function() {
                const billableTo = $(this).val();
                
                if (billableTo === 'client') {
                    self.contractWrapper.show();
                } else {
                    self.contractWrapper.hide();
                    self.contractEl.val('');
                    self.clientIdEl.val('');
                }
                
                // Filter expense types based on billable_to
                self.filterTypeOptions(billableTo);
            });
            
            // Update client_id when contract changes
            this.contractEl.on('change', function() {
                const selectedOption = $(this).find(':selected');
                const clientId = selectedOption.data('client-id') || '';
                self.clientIdEl.val(clientId);
            });
            
            // Load provider-specific contracts
            this.providerField.on('change', function() {
                const providerId = $(this).val();
                
                if (!providerId) {
                    self.resetContractOptions();
                    return;
                }
                
                self.filterContractsByProvider(providerId);
            });
        },
        
        filterContractsByProvider: function(providerId) {
            const currentValue = this.contractEl.val();
            this.contractEl.empty().append($('<option>').val('').text('Select Contract'));
            
            const providerContracts = this.allContracts.filter(function(contract) {
                return contract.providerId == providerId;
            });
            
            if (providerContracts.length === 0) {
                this.contractEl.append($('<option>').val('').text('No contracts available for this provider').prop('disabled', true));
                return;
            }
            
            providerContracts.forEach(function(contract) {
                const $option = $('<option>')
                    .val(contract.value)
                    .text(contract.text)
                    .attr('data-client-id', contract.clientId)
                    .attr('data-provider-id', contract.providerId);
                
                if (contract.value == currentValue) {
                    $option.prop('selected', true);
                }
                
                this.contractEl.append($option);
            }, this);
        },
        
        resetContractOptions: function() {
            const currentValue = this.contractEl.val();
            this.contractEl.empty().append($('<option>').val('').text('Select Contract'));
            
            this.allContracts.forEach(function(contract) {
                const $option = $('<option>')
                    .val(contract.value)
                    .text(contract.text)
                    .attr('data-client-id', contract.clientId)
                    .attr('data-provider-id', contract.providerId);
                
                if (contract.value === currentValue) {
                    $option.prop('selected', true);
                }
                
                this.contractEl.append($option);
            }, this);
        }
    };
    
    // Auto-initialize when DOM is ready
    $(document).ready(function() {
        if ($('#expense-form').length > 0) {
            ExpenseFormHandler.init(window.expenseFormConfig || {});
        }
    });
    
    // Expose to global scope if needed
    window.ExpenseFormHandler = ExpenseFormHandler;
    
})();